<?php

namespace Modules\Accounting\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use JavaScript;
use Laracasts\Flash\Flash;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\Client;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\Core\Entities\PaymentType;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanHistory;
use Modules\Loan\Entities\LoanTransaction;
use Modules\Loan\Events\LoanStatusChanged;
use Modules\Loan\Events\TransactionUpdated;
use Modules\Loan\Exports\LoanExport;
use Modules\User\Entities\User;
use Yajra\DataTables\Facades\DataTables;

class RepaymentLoanController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('asia/phnom_penh');
    }

    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $chart_of_account_id = $request->chart_of_account_id;

        $data = LoanTransaction::Join('journal_entries', 'journal_entries.payment_detail_id', 'loan_transactions.payment_detail_id')
            ->Join('clients', 'clients.id', 'journal_entries.client_id')
            ->Join('users', 'users.id', 'journal_entries.created_by_id')
            ->Join('branches', 'branches.id', 'loan_transactions.branch_id')
            ->Join('payment_details', 'payment_details.id', 'loan_transactions.payment_detail_id')
            ->Join('loans', 'loans.id', 'journal_entries.reference')
            ->Join('users as cc', 'cc.id', 'payment_details.collect_by_id')
            ->where('journal_entries.branch_id', $branch_id)

            ->where('loan_transactions.reversed', 0)
            ->where('journal_entries.reversed', 0)
            ->where('journal_entries.transaction_type', 'Repayment')
            ->where('loan_transactions.loan_transaction_type_id', '!=', '8')
            ->where('journal_entries.date', '>=', date('Y-m-d'))
            ->where('loan_transactions.created_on', '>=', date('Y-m-d'))
            ->where('journal_entries.transaction_type', 'Repayment')
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($end_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
            })
            // ->when($branch_id, function ($query) use ($branch_id) {
            //     $query->where("journal_entries.branch_id", $branch_id);
            // })
            ->when($chart_of_account_id, function ($query) use ($chart_of_account_id) {
                $query->where('journal_entries.chart_of_account_id', $chart_of_account_id);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('journal_entries.name', 'like', "%$search%");
                $query->orWhere('journal_entries.id', 'like', "%$search%");
                $query->orWhere('journal_entries.transaction_number', 'like', "%$search%");
                $query->orWhere('branches.name', 'like', "%$search%");
                $query->orWhere('users.first_name', 'like', "%$search%");
                $query->orWhere('users.last_name', 'like', "%$search%");
            })
            ->selectRaw("
            DISTINCT(loan_transactions.payment_detail_id) as payment_detail_id,
            loan_transactions.name as transaction_name,
            case when journal_entries.currency_id=1 then 
                case when loan_transactions.penalties_repaid_derived>0 then 
                     loan_transactions.amount
                else
                    loan_transactions.amount + IFNULL(GetRepaymentPenalty(loans.id,clients.id,DATE_FORMAT(journal_entries.created_at,'%Y-%m-%d')),0)
                end 
            end as amount_usd,
            case when journal_entries.currency_id=2 then 
                case when loan_transactions.penalties_repaid_derived>0 then 
                    loan_transactions.amount
                    else
                        loan_transactions.amount + IFNULL(GetRepaymentPenalty(loans.id,clients.id,DATE_FORMAT(journal_entries.created_at,'%Y-%m-%d')),0)
                    end
                end as amount_khr,
            journal_entries.client_id,
            journal_entries.date AS collect_date,
            journal_entries.reference,
            journal_entries.currency_id,
            journal_entries.transaction_number,
            CONCAT(users.first_name,' ',users.last_name) AS created_by,
            branches.name as branch_name,
            case 
                when loan_transactions.penalties_repaid_derived>0 then 
                    loan_transactions.amount
                else
                    loan_transactions.amount + IFNULL(GetRepaymentPenalty(loans.id,clients.id,DATE_FORMAT(journal_entries.created_at,'%Y-%m-%d')),0)
                end
             AS amount,
            CONCAT(cc.first_name,' ',cc.last_name) AS collected_by,
            CONCAT(clients.first_name,' ',clients.last_name) AS client_name")
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('accounting::repayment.index', compact('data'));

    }

    public function sendtotalagramRepayment($client_id, $loan_id, $amount, $tran_on)
    {

        $telegram = DB::table('telegram_setting')->where('branch_id', Auth::user()->branch_id)->where('flag', 3)->first();

        $botToken = $telegram->telegram_token;
        $chatId = $telegram->chart_id;

        $client = Client::where('id', $client_id)->first();
        $loan = Loan::find($loan_id);
        $user = User::where('id', $loan->loan_officer_id)->first();
        $currentDate = 'ពេលវេលា: '.date('Y-m-d H:i:s');
        $booking_date = 'កាលបរិច្ឆេទ '.date('Y-m-d');
        $loanofficer = 'អតិថិជនរបស់លោកគ្រូ '.$user->first_name.' '.$user->last_name;
        $reversed_transaction = 'កាលបរិច្ឆេទបង់ប្រាក់ '.$tran_on;
        $declare = 'អតិថិជន:'.$client->first_name.' '.$client->last_name."(លេខគណនី $loan_id)";
        $pho = 'ធ្វើប្រតិបត្ដិការដោយ:'.Auth::user()->first_name.' '.Auth::user()->last_name;
        $total_amount = 'ទឹកប្រាក់បានបង់ '.number_format($amount, 0);

        $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;
        $trn = 'ប្រតិបត្ដិការចេញពីប្រព័ន្ធ';
        $text = "+ $declare\n"
        ."- $loanofficer\n"
        ."- $booking_date\n"
        ."- $currentDate\n"
        ."- $reversed_transaction\n"
        ."- $total_amount\n"
        ."- $pho\n"
        ."- $branch_name\n"
        ."- $trn\n";
        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
        ]);

    }

    public function get_loans(Request $request)
    {

        $loan_officer_id = $request->loan_officer_id;
        $query = DB::table('loans')
            ->leftJoin('clients', 'clients.id', 'loans.client_id')
            ->leftJoin('loan_repayment_schedules', 'loan_repayment_schedules.loan_id', 'loans.id')
            ->leftJoin('loan_products', 'loan_products.id', 'loans.loan_product_id')
            ->leftJoin('branches', 'branches.id', 'loans.branch_id')
            ->leftJoin('users', 'users.id', 'loans.loan_officer_id')
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,concat(users.first_name,' ',users.last_name) loan_officer,loans.id,loans.client_id,loans.applied_amount,loans.principal,loans.disbursed_on_date,loans.expected_maturity_date,loan_products.name loan_product,loans.status,loans.decimals,branches.name branch, SUM(loan_repayment_schedules.principal) total_principal, SUM(loan_repayment_schedules.principal_written_off_derived) principal_written_off_derived, SUM(loan_repayment_schedules.principal_repaid_derived) principal_repaid_derived, SUM(loan_repayment_schedules.interest) total_interest, SUM(loan_repayment_schedules.interest_waived_derived) interest_waived_derived,SUM(loan_repayment_schedules.interest_written_off_derived) interest_written_off_derived,  SUM(loan_repayment_schedules.interest_repaid_derived) interest_repaid_derived,SUM(loan_repayment_schedules.fees) total_fees, SUM(loan_repayment_schedules.fees_waived_derived) fees_waived_derived, SUM(loan_repayment_schedules.fees_written_off_derived) fees_written_off_derived, SUM(loan_repayment_schedules.fees_repaid_derived) fees_repaid_derived,SUM(loan_repayment_schedules.penalties) total_penalties, SUM(loan_repayment_schedules.penalties_waived_derived) penalties_waived_derived, SUM(loan_repayment_schedules.penalties_written_off_derived) penalties_written_off_derived, SUM(loan_repayment_schedules.penalties_repaid_derived) penalties_repaid_derived")
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('loans.loan_officer_id', $loan_officer_id);
            })->groupBy('loans.id');

        return DataTables::of($query)->editColumn('client', function ($data) {
            return '<a href="'.url('client/'.$data->client_id.'/show').'">'.$data->client.'</a>';
        })->editColumn('principal', function ($data) {
            return number_format($data->principal, $data->decimals);
        })->editColumn('total_principal', function ($data) {
            return number_format($data->total_principal, $data->decimals);
        })->editColumn('total_interest', function ($data) {
            return number_format($data->total_interest, $data->decimals);
        })->editColumn('total_fees', function ($data) {
            return number_format($data->total_fees, $data->decimals);
        })->editColumn('total_penalties', function ($data) {
            return number_format($data->total_penalties, $data->decimals);
        })->editColumn('due', function ($data) {
            return number_format($data->total_principal + $data->total_interest + $data->total_fees + $data->total_penalties, $data->decimals);
        })->editColumn('balance', function ($data) {
            return number_format(($data->total_principal - $data->principal_repaid_derived - $data->principal_written_off_derived) + ($data->total_interest - $data->interest_repaid_derived - $data->interest_written_off_derived - $data->interest_waived_derived) + ($data->total_fees - $data->fees_repaid_derived - $data->fees_written_off_derived - $data->fees_waived_derived) + ($data->total_penalties - $data->penalties_repaid_derived - $data->penalties_written_off_derived - $data->penalties_waived_derived), $data->decimals);
        })->editColumn('status', function ($data) {
            if ($data->status == 'pending') {
                return '<span class="label label-warning">'.trans_choice('loan::general.pending', 1).' '.trans_choice('general.approval', 1).'</span>';
            }
            if ($data->status == 'submitted') {
                return '<span class="label label-warning">'.trans_choice('loan::general.pending_approval', 1).'</span>';
            }
            if ($data->status == 'overpaid') {
                return '<span class="label label-warning">'.trans_choice('loan::general.overpaid', 1).'</span>';
            }
            if ($data->status == 'approved') {
                return '<span class="label label-warning">'.trans_choice('loan::general.awaiting_disbursement', 1).'</span>';
            }
            if ($data->status == 'active') {
                return '<span class="label label-info">'.trans_choice('loan::general.active', 1).'</span>';
            }
            if ($data->status == 'rejected') {
                return '<span class="label label-danger">'.trans_choice('loan::general.rejected', 1).'</span>';
            }
            if ($data->status == 'withdrawn') {
                return '<span class="label label-danger">'.trans_choice('loan::general.withdrawn', 1).'</span>';
            }
            if ($data->status == 'written_off') {
                return '<span class="label label-danger">'.trans_choice('loan::general.written_off', 1).'</span>';
            }
            if ($data->status == 'closed') {
                return '<span class="label label-success">'.trans_choice('loan::general.closed', 1).'</span>';
            }
            if ($data->status == 'pending_reschedule') {
                return '<span class="label label-warning">'.trans_choice('loan::general.pending_reschedule', 1).'</span>';
            }
            if ($data->status == 'rescheduled') {
                return '<span class="label label-info">'.trans_choice('loan::general.rescheduled', 1).'</span>';
            }

        })->editColumn('action', function ($data) {

            $action = '<a href="'.url('loan/'.$data->id.'/show').'" class="btn btn-info">'.trans_choice('general.detail', 2).'</a>';

            return $action;
        })->editColumn('id', function ($data) {
            return '<a href="'.url('loan/'.$data->id.'/show').'" class="">'.$data->id.'</a>';

        })->rawColumns(['id', 'client', 'action', 'status'])->make(true);
    }

    public function writtenoff_index(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $chart_of_account_id = $request->chart_of_account_id;
        $data = LoanTransaction::Join('journal_entries', 'journal_entries.payment_detail_id', 'loan_transactions.payment_detail_id')
            ->Join('clients', 'clients.id', 'journal_entries.client_id')
            ->Join('users', 'users.id', 'journal_entries.created_by_id')
            ->Join('branches', 'branches.id', 'loan_transactions.branch_id')
            ->Join('payment_details', 'payment_details.id', 'loan_transactions.payment_detail_id')
            ->leftJoin('users as cc', 'cc.id', 'payment_details.collect_by_id')
            ->where('loan_transactions.reversed', 0)
            ->where('journal_entries.reversed', 0)
            ->where('loan_transactions.loan_transaction_type_id', '8')
            ->where('journal_entries.date', '>=', date('Y-m-d'))
            ->where('loan_transactions.created_on', '>=', date('Y-m-d'))
            ->where('journal_entries.branch_id', $branch_id)
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($end_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where('journal_entries.branch_id', $branch_id);
            })
            ->when($chart_of_account_id, function ($query) use ($chart_of_account_id) {
                $query->where('journal_entries.chart_of_account_id', $chart_of_account_id);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('journal_entries.name', 'like', "%$search%");
                $query->orWhere('journal_entries.id', 'like', "%$search%");
                $query->orWhere('journal_entries.transaction_number', 'like', "%$search%");
                $query->orWhere('branches.name', 'like', "%$search%");
                $query->orWhere('users.first_name', 'like', "%$search%");
                $query->orWhere('users.last_name', 'like', "%$search%");
            })
            ->selectRaw("
            DISTINCT(loan_transactions.payment_detail_id) as payment_detail_id,
            loan_transactions.name as transaction_name,
            loan_transactions.amount,
            journal_entries.client_id,
            journal_entries.date AS collect_date,
            journal_entries.reference,
            journal_entries.transaction_number,
            CONCAT(users.first_name,' ',users.last_name) AS created_by,
            branches.name as branch_name,
            loan_transactions.amount,
            CONCAT(cc.first_name,' ',cc.last_name) AS collected_by,
            CONCAT(clients.first_name,' ',clients.last_name) AS client_name")
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('accounting::repayment.written_off_list', compact('data'));
    }

    // approvalPaymentList
    public function writtenoffcreate(Request $request)
    {

        $perPage = $request->per_page ?: 1000;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->loan_officer_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        // user list
        $is_report_asign = 0;
        if (Auth::user()->roles[0]->id != 3 && Auth::user()->roles[0]->id != 1) {
            $is_report_asign = 1;
        }
        $assignMemberIds = DB::table('assign_member')
            ->where('menager_id', Auth::user()->id) // Ensure column name is correct
            ->pluck('member_id')
            ->toArray(); // Convert to an array

        $users = User::where('users.branch_id', $branch_id)
            ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
            ->where('loans.status', 'active')

            ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
            ->distinct()
            ->get();
        $data = Loan::Join('clients', 'clients.id', 'loans.client_id')
            ->leftJoin('client_next_of_kin', 'client_next_of_kin.client_id', 'clients.id')
            ->leftJoin('loan_repayment_schedules', 'loan_repayment_schedules.loan_id', 'loans.id')
            ->Join('branches', 'branches.id', 'loans.branch_id')
            ->Join('users', 'users.id', 'loans.loan_officer_id')
            ->where('loans.loan_officer_id', $loan_officer_id)
            ->where('loans.branch_id', Auth::user()->branch_id)
            ->where('loans.status', 'active')
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->selectRaw("
            loans.id,
            clients.id as client_id,
            CONCAT(users.first_name,' ',users.last_name) AS created_by,
            branches.name as branch_name,
            CONCAT(clients.first_name,' ',clients.last_name) AS client_name,
            IFNULL(GetAgeOfLoanBR('".date('Y-m-d')."',loans.id,0),0) as age,
            loans.principal,
            loans.disbursed_on_date,
             GetBalAmt(loans.id) as balance,
             GetIntAmt(loans.id) interest,
             GetPenAmt(loans.id) as penalty,
             GetChangBalAmt(loans.id) fee
            ")
            ->orderBy('loans.id', 'asc')
            ->groupBy('loans.id')
            ->paginate($perPage)
            ->appends($request->input());

        JavaScript::put([
            'data' => $data,
            'users' => $users,
        ]);

        return theme_view('accounting::repayment.written_off_create', compact('data', 'users'));
    }

    public function approvalwritten(Request $request)
    {

        $loan_ids = array_map('trim', explode(',', $request->loan_id_all));
        $unpost_transaction = [];
        foreach ($loan_ids as $key => $loan_id) {
            $loan = Loan::with('repayment_schedules')->find($loan_id);
            $principal = $loan->repayment_schedules->sum('principal') - $loan->repayment_schedules->sum('principal_written_off_derived') - $loan->repayment_schedules->sum('principal_repaid_derived');
            $interest = $loan->repayment_schedules->sum('interest') - $loan->repayment_schedules->sum('interest_written_off_derived') - $loan->repayment_schedules->sum('interest_repaid_derived') - $loan->repayment_schedules->sum('interest_waived_derived');
            $fees = $loan->repayment_schedules->sum('fees') - $loan->repayment_schedules->sum('fees_written_off_derived') - $loan->repayment_schedules->sum('fees_repaid_derived') - $loan->repayment_schedules->sum('fees_waived_derived');
            $penalties = $loan->repayment_schedules->sum('penalties') - $loan->repayment_schedules->sum('penalties_written_off_derived') - $loan->repayment_schedules->sum('penalties_repaid_derived') - $loan->repayment_schedules->sum('penalties_waived_derived');
            $balance = $principal + $interest + $fees + $penalties;

            $previous_status = $loan->status;
            $loan->written_off_by_user_id = Auth::id();
            $loan->written_off_on_date = date('Y-m-d');
            $loan->status = 'written_off';
            $loan->written_off_notes = 'written_off';
            $loan->save();

            $loan_transaction = new LoanTransaction;
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->name = trans_choice('loan::general.write_off', 1);
            $loan_transaction->loan_transaction_type_id = 6;
            $loan_transaction->submitted_on = date('Y-m-d');
            $loan_transaction->created_on = date('Y-m-d');
            $loan_transaction->amount = $balance;
            $loan_transaction->credit = $balance;
            $loan_transaction->save();
            $transaction_number = uniqid();
            // check if accounting is enabled
            if ($loan->loan_product->accounting_rule == 'cash' || $loan->loan_product->accounting_rule == 'accrual_periodic' || $loan->loan_product->accounting_rule == 'accrual_upfront') {
                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;

                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
                $journal_entry->transaction_type = 'loan_write_off';
                $journal_entry->date = $loan->written_off_on_date;
                $date = explode('-', $loan->written_off_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $balance;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                // debit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->losses_written_off_chart_of_account_id;
                $journal_entry->transaction_type = 'loan_write_off';
                $journal_entry->date = $loan->written_off_on_date;
                $date = explode('-', $loan->written_off_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $balance;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();

            }
            $loan_history = new LoanHistory;
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
            $loan_history->action = 'Loan Written off';
            $loan_history->save();
            activity()->on($loan)
                ->withProperties(['id' => $loan->id])
                ->log('Writeoff Loan');
            event(new TransactionUpdated($loan));
            // fire loan status changed event
            event(new LoanStatusChanged($loan, $previous_status));
        }

        // Flash success message and redirect back
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public static function getTotalRequiredToClose($client_id)
    {

        $loan = loan::with('client')
            ->selectRaw('loans.id as id,GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding,GetBalAmt(loans.id) as printcipal,GetIntAmt(loans.id) as interest,GetChangBalAmt(loans.id) as fee,GetBalanceWrittenOff(loans.id) as total_writtenoff')
            ->where('status', 'active')
            ->where('client_id', $client_id)
            ->first();
        $client_name = @$loan->client->last_name.' '.@$loan->client->name_eng;

        return ['total_outstanding' => number_format(@$loan->total_outstanding, 2), 'loanid' => @$loan->id, 'interest' => number_format(@$loan->interest, 2), 'fee' => number_format(@$loan->fee, 2), 'printcipal' => number_format(@$loan->printcipal, 2), 'amount_close' => @$loan->total_outstanding, 'total_writtenoff' => number_format(@$loan->total_writtenoff, 2), 'client_name' => $client_name];
    }
    // public static function getTotalRequiredToClose($client_id){

    //     $loan = loan::with('client')
    //     ->selectRaw("loans.id as id,GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding,GetBalAmt(loans.id) as printcipal,GetIntAmt(loans.id) as interest,GetChangBalAmt(loans.id) as fee,GetBalanceWrittenOff(loans.id) as total_writtenoff")
    //     ->where('status','active')
    //     ->where('id',$client_id)
    //     ->first();
    //      $client_name = @$loan->client->last_name.' '.@$loan->client->name_eng;

    //     return ["total_outstanding"=>number_format(@$loan->total_outstanding,2),"loanid"=>@$loan->id,"interest"=>number_format(@$loan->interest,2),"fee"=>number_format(@$loan->fee,2),"printcipal"=>number_format(@$loan->printcipal,2),"amount_close"=>@$loan->total_outstanding,"total_writtenoff"=>number_format(@$loan->total_writtenoff,2),'client_name'=>$client_name];
    // }
    // public function getAmountDue($client_id){
    //     $loan = loan::
    //     where('id',$client_id)
    //     ->where('status','active')
    //     ->first();

    //     $loan_officer = @$loan->loan_officer_id;
    //     $coName = User::
    //     where('id',$loan->loan_officer_id)
    //     ->select(DB::raw("CONCAT(first_name,' ',last_name) as name"),"id")
    //     ->first();
    //     $repayment = loan::selectRaw("GetTotalPaidDue(".@$loan->id.",'".date('Y-m-d',strtotime(Now()))."') as total_due,GetEndingBalanceWrittenOff(".@$loan->id.") as total_written_off_amt,GetPenalty_due(".@$loan->id.",'".Date("Y-m-d")."') as total_penalty,id as loan_id")->where('client_id',@$client_id)->first();

    //     return ["total_due"=>number_format($repayment->total_due,2),"coname"=>$coName->name,"total_written_off_amt"=> number_format($repayment->total_written_off_amt,2),"loan_officer"=>$loan_officer,"total_penalty"=>number_format($repayment->total_penalty,2),"loan_id"=>$loan->id,"account_number"=>$loan->account_number];

    // }
    // public function getAmountDue($client_id){
    //     $loan = loan::
    //     where('id',$client_id)
    //     ->where('status','active')
    //     ->first();

    //     $loan_officer = @$loan->loan_officer_id;
    //     $coName = User::
    //     where('id',$loan->loan_officer_id)
    //     ->select(DB::raw("CONCAT(first_name,' ',last_name) as name"),"id")
    //     ->first();
    //     $repayment = loan::selectRaw("GetTotalPaidDue(".@$loan->id.",'".date('Y-m-d',strtotime(Now()))."') as total_due,GetEndingBalanceWrittenOff(".@$loan->id.") as total_written_off_amt,GetPenalty_due(".@$loan->id.",'".Date("Y-m-d")."') as total_penalty,id as loan_id")->where('client_id',@$client_id)->first();

    //     return ["total_due"=>number_format($repayment->total_due,2),"coname"=>$coName->name,"total_written_off_amt"=> number_format($repayment->total_written_off_amt,2),"loan_officer"=>$loan_officer,"total_penalty"=>number_format($repayment->total_penalty,2),"loan_id"=>$loan->id,"account_number"=>$loan->account_number];

    // }
    public static function getTotalRequiredToCloseWO($client_id)
    {

        $loan = loan::with('client')
            ->selectRaw('GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding,GetBalanceWrittenOff(loans.id) as total_writtenoff')
            ->where('loans.id', $client_id)
            ->first();
        $client_name = @$loan->client->last_name.' '.@$loan->client->name_eng;

        return ['total_outstanding' => number_format(@$loan->total_outstanding, 2), 'amount_close' => @$loan->total_outstanding, 'total_writtenoff' => number_format(@$loan->total_writtenoff, 2), 'client_name' => $client_name];
    }

    public function getAmountDue($client_id)
    {

        $loan = loan::where('client_id', $client_id)
            ->where('status', 'active')
            ->first();

        $loan_officer = @$loan->loan_officer_id;

        $repayment = loan::selectRaw('
        GetTotalPaidDue('.@$loan->id.",'".date('Y-m-d', strtotime(Now()))."') as total_due,
        GetEndingBalanceWrittenOff(".@$loan->id.') as total_written_off_amt,
        GetPenalty_due('.@$loan->id.",'".date('Y-m-d')."') as total_penalty,
        GetIntAmt(".@$loan->id.') as interest,
        GetBalAmt('.@$loan->id.') as principal,
        GetChangBalAmt('.@$loan->id.') as fees,
        id as loan_id')->where('client_id', @$client_id)->first();
        $coName = User::where('id', $loan->loan_officer_id)
            ->select(DB::raw("CONCAT(first_name,' ',last_name) as name"), 'id')
            ->first();

        return ['total_due' => number_format($repayment->total_due, 2), 'coname' => $coName->name, 'total_written_off_amt' => number_format($repayment->total_written_off_amt, 2), 'loan_officer' => $loan_officer, 'total_penalty' => number_format($repayment->total_penalty, 2), 'loan_id' => $loan->id, 'account_number' => $loan->account_number];
        // return ["total_due"=>number_format($repayment->total_due,2),"total_written_off_amt"=> number_format($repayment->total_written_off_amt,2),"loan_officer"=>$loan_officer,"principal"=>number_format($repayment->principal,2),"fees"=>number_format($repayment->fees,2),"total_penalty"=>number_format($repayment->total_penalty,2),"interest"=>number_format($repayment->interest,2),"loan_id"=>$loan->id,"account_number"=>$loan->account_number];

    }

    public function getAmountDueWO($client_id)
    {
        $loan = loan::where('id', $client_id)
            ->first();
        $loan_officer = @$loan->loan_officer_id;
        $repayment = loan::selectRaw('0 as total_due,GetEndingBalanceWrittenOff('.@$loan->id.') as total_written_off_amt,0 as total_penalty,id as loan_id')->where('id', @$client_id)->first();

        return ['total_due' => number_format($repayment->total_due, 2), 'total_written_off_amt' => number_format($repayment->total_written_off_amt, 2), 'loan_officer' => $loan_officer, 'total_penalty' => number_format($repayment->total_penalty, 2), 'loan_id' => $loan->id, 'account_number' => $loan->account_number];
    }

    public function waive_payoff(Request $request)
    {
        $id = $request->loan_id;
        $loan = Loan::with('repayment_schedules')->find($id);
        $request->validate([
            'waived_amount_payoff' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $is_amount_waived = DB::select('SELECT `GetIntAmt`(`l`.`id`) AS `IntBalAmt`,`GetChangBalAmt`(`l`.`id`) AS `fee`,GetPenalty_due('.@$loan->id.",'".date('Y-m-d')."') AS penalty FROM loans l INNER JOIN users u ON u.id = l.loan_officer_id WHERE l.id='".$id."'");
        $Intwaive = $is_amount_waived[0]->IntBalAmt * $request->waived_amount_payoff / 100;
        $Feeswaive = $is_amount_waived[0]->fee * $request->waived_amount_payoff / 100;
        $Penaltywaive = $is_amount_waived[0]->penalty * $request->waived_amount_payoff / 100;

        if ($Intwaive > $is_amount_waived[0]->IntBalAmt) {
            $request->validate([
                'interest_waived_amount' => ['required'],
            ]);

            return redirect()->back()->withErrors('ការប្រាក់ដែលត្រូវស្នើរសុំការ (Waive Int) ច្រើនជាទឹកប្រាក់ប្រព័ន្ធតម្រូវ។អរគុណ!');
        }
        if ($Feeswaive > $is_amount_waived[0]->fee) {
            return redirect()->back()->withErrors('សេវារដ្ឋបាលដែលត្រូវស្នើរសុំការ (Waive Fee) ច្រើនជាទឹកប្រាក់ប្រព័ន្ធតម្រូវ។ អរគុណ!');
        }
        if ($Penaltywaive > $is_amount_waived[0]->penalty) {
            return redirect()->back()->withErrors('ប្រាក់ពិន័យដែលត្រូវស្នើរសុំការ (Waive Penalty) ច្រើនជាទឹកប្រាក់ប្រព័ន្ធតម្រូវ។ អរគុណ!');
        }
        $min_due_date = $loan->repayment_schedules->where('total_due', '>', 0)->min('due_date');
        // find schedule to apply this charge

        $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $min_due_date)->where('total_due', '>', 0)->first();

        if (empty($repayment_schedule)) {
            if (Carbon::parse($request->date)->lessThan($loan->first_payment_date)) {
                $repayment_schedule = $loan->repayment_schedules->first();
            } else {
                $repayment_schedule = $loan->repayment_schedules->last();
            }

        }
        if (! empty($Intwaive)) {
            $amount = $Intwaive;
            foreach ($loan->repayment_schedules->where('due_date', '>=', $repayment_schedule->due_date) as $repayment_schedule) {
                $interest = $repayment_schedule->interest - $repayment_schedule->interest_written_off_derived - $repayment_schedule->interest_repaid_derived - $repayment_schedule->interest_waived_derived;
                if ($interest <= 0) {
                    continue;
                }
                if ($amount >= $interest) {
                    $repayment_schedule->interest_waived_derived = $repayment_schedule->interest_waived_derived + $interest;
                    $amount = $amount - $interest;
                } else {
                    $repayment_schedule->interest_waived_derived = $repayment_schedule->interest_waived_derived + $amount;
                    $amount = 0;
                }
                $repayment_schedule->save();
                if ($amount <= 0) {
                    break;
                }
            }
            $repayment_schedule->fees = $repayment_schedule->fees + $amount;
            $repayment_schedule->save();

            // create transaction
            $loan_transaction = new LoanTransaction;
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->name = trans_choice('loan::general.waive', 1).' '.$loan_transaction->name = trans_choice('loan::general.interest', 1);
            $loan_transaction->loan_transaction_type_id = 4;
            $loan_transaction->submitted_on = $request->date;
            $loan_transaction->created_on = date('Y-m-d');
            $loan_transaction->amount = $Intwaive;
            $loan_transaction->credit = $Intwaive;
            $loan_transaction->reversible = 0;
            $loan_transaction->save();

        }
        if (! empty($Feeswaive)) {
            $amount = $Feeswaive;
            foreach ($loan->repayment_schedules->where('due_date', '>=', $repayment_schedule->due_date) as $repayment_schedule) {
                $fee = $repayment_schedule->fees - $repayment_schedule->fees_written_off_derived - $repayment_schedule->fees_repaid_derived - $repayment_schedule->fees_waived_derived;
                if ($fee <= 0) {
                    continue;
                }
                if ($amount >= $fee) {
                    $repayment_schedule->fees_waived_derived = $repayment_schedule->fees_waived_derived + $fee;
                    $amount = $amount - $fee;
                } else {
                    $repayment_schedule->fees_waived_derived = $repayment_schedule->fees_waived_derived + $amount;
                    $amount = 0;
                }
                $repayment_schedule->save();
                if ($amount <= 0) {
                    break;
                }
            }
            $repayment_schedule->fees = $repayment_schedule->fees + $amount;
            $repayment_schedule->save();

            // create transaction
            $loan_transaction = new LoanTransaction;
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->name = trans_choice('loan::general.waive', 1).' '.$loan_transaction->name = trans_choice('loan::general.interest', 1);
            $loan_transaction->loan_transaction_type_id = 4;
            $loan_transaction->submitted_on = $request->date;
            $loan_transaction->created_on = date('Y-m-d');
            $loan_transaction->amount = $request->fee_waived_amount;
            $loan_transaction->credit = $request->fee_waived_amount;
            $loan_transaction->reversible = 0;
            $loan_transaction->save();

        }
        if (! empty($Penaltywaive)) {
            $amount = $Penaltywaive;
            foreach ($loan->repayment_schedules->where('due_date', '>=', $repayment_schedule->due_date) as $repayment_schedule) {
                $penalties = $repayment_schedule->penalties - $repayment_schedule->penalties_written_off_derived - $repayment_schedule->penalties_repaid_derived - $repayment_schedule->penalties_waived_derived;
                if ($penalties <= 0) {
                    continue;
                }
                if ($amount >= $penalties) {
                    $repayment_schedule->penalties_waived_derived = $repayment_schedule->penalties_waived_derived + $penalties;
                    $amount = $amount - $penalties;
                } else {
                    $repayment_schedule->penalties_waived_derived = $repayment_schedule->penalties_waived_derived + $amount;
                    $amount = 0;
                }
                $repayment_schedule->save();
                if ($amount <= 0) {
                    break;
                }
            }
            $repayment_schedule->penalties = $repayment_schedule->penalties + $amount;
            $repayment_schedule->save();

            // create transaction
            $loan_transaction = new LoanTransaction;
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->name = trans_choice('loan::general.waive', 1).' '.$loan_transaction->name = trans_choice('loan::general.interest', 1);
            $loan_transaction->loan_transaction_type_id = 4;
            $loan_transaction->submitted_on = $request->date;
            $loan_transaction->created_on = date('Y-m-d');
            $loan_transaction->amount = $request->fee_waived_amount;
            $loan_transaction->credit = $request->fee_waived_amount;
            $loan_transaction->reversible = 0;
            $loan_transaction->save();
        }

        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Waive Loan Interest');
        // fire transaction updated event
        event(new TransactionUpdated($loan));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/repayment_loan/create');

    }

    public function waive_interest(Request $request)
    {
        $id = $request->loan_id;
        $loan = Loan::with('repayment_schedules')->find($id);
        $request->validate([
            'interest_waived_amount' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $is_interest_waived = DB::select("SELECT `GetIntAmt`(`l`.`id`) AS `IntBalAmt` FROM loans l INNER JOIN users u ON u.id = l.loan_officer_id WHERE l.id='".$id."'");
        if ($request->interest_waived_amount > $is_interest_waived[0]->IntBalAmt) {
            $request->validate([
                'interest_waived_amount' => ['required'],
            ]);

            return redirect()->back()->withErrors('ការប្រាក់ដែលត្រូវស្នើរសុំការ (Waive Int) ច្រើនជាទឹកប្រាក់ប្រព័ន្ធតម្រូវ។អរគុណ!');
        }
        $min_due_date = $loan->repayment_schedules->where('total_due', '>', 0)->min('due_date');
        // find schedule to apply this charge

        $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $min_due_date)->where('total_due', '>', 0)->first();

        if (empty($repayment_schedule)) {
            if (Carbon::parse($request->date)->lessThan($loan->first_payment_date)) {
                $repayment_schedule = $loan->repayment_schedules->first();
            } else {
                $repayment_schedule = $loan->repayment_schedules->last();
            }

        }
        $amount = $request->interest_waived_amount;
        foreach ($loan->repayment_schedules->where('due_date', '>=', $repayment_schedule->due_date) as $repayment_schedule) {
            $interest = $repayment_schedule->interest - $repayment_schedule->interest_written_off_derived - $repayment_schedule->interest_repaid_derived - $repayment_schedule->interest_waived_derived;
            if ($interest <= 0) {
                continue;
            }
            if ($amount >= $interest) {
                $repayment_schedule->interest_waived_derived = $repayment_schedule->interest_waived_derived + $interest;
                $amount = $amount - $interest;
            } else {
                $repayment_schedule->interest_waived_derived = $repayment_schedule->interest_waived_derived + $amount;
                $amount = 0;
            }
            $repayment_schedule->save();
            if ($amount <= 0) {
                break;
            }
        }
        $repayment_schedule->fees = $repayment_schedule->fees + $amount;
        $repayment_schedule->save();

        // create transaction
        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->name = trans_choice('loan::general.waive', 1).' '.$loan_transaction->name = trans_choice('loan::general.interest', 1);
        $loan_transaction->loan_transaction_type_id = 4;
        $loan_transaction->submitted_on = $request->date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $request->interest_waived_amount;
        $loan_transaction->credit = $request->interest_waived_amount;
        $loan_transaction->reversible = 0;
        $loan_transaction->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Waive Loan Interest');
        // fire transaction updated event
        event(new TransactionUpdated($loan));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/repayment_loan/create');
    }

    public function waive_Fee(Request $request)
    {
        $id = $request->loan_id;
        $loan = Loan::with('repayment_schedules')->find($id);
        $request->validate([
            'fee_waived_amount' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $is_interest_waived = DB::select("SELECT `GetChangBalAmt`(`l`.`id`) AS `fee` FROM loans l INNER JOIN users u ON u.id = l.loan_officer_id WHERE l.id='".$id."'");

        if ($request->fee_waived_amount > $is_interest_waived[0]->fee) {
            $request->validate([
                'fee_waived_amount' => ['required'],
            ]);

            return redirect()->back()->withErrors('សេវារដ្ឋបាលដែលត្រូវស្នើរសុំការ (Waive Fee) ច្រើនជាទឹកប្រាក់ប្រព័ន្ធតម្រូវ។ អរគុណ!');
        }
        $min_due_date = $loan->repayment_schedules->where('total_due', '>', 0)->min('due_date');
        // find schedule to apply this charge

        $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $min_due_date)->where('total_due', '>', 0)->first();

        if (empty($repayment_schedule)) {
            if (Carbon::parse($request->date)->lessThan($loan->first_payment_date)) {
                $repayment_schedule = $loan->repayment_schedules->first();
            } else {
                $repayment_schedule = $loan->repayment_schedules->last();
            }

        }
        $amount = $request->fee_waived_amount;
        foreach ($loan->repayment_schedules->where('due_date', '>=', $repayment_schedule->due_date) as $repayment_schedule) {
            $fee = $repayment_schedule->fees - $repayment_schedule->fees_written_off_derived - $repayment_schedule->fees_repaid_derived - $repayment_schedule->fees_waived_derived;
            if ($fee <= 0) {
                continue;
            }
            if ($amount >= $fee) {
                $repayment_schedule->fees_waived_derived = $repayment_schedule->fees_waived_derived + $fee;
                $amount = $amount - $fee;
            } else {
                $repayment_schedule->fees_waived_derived = $repayment_schedule->fees_waived_derived + $amount;
                $amount = 0;
            }
            $repayment_schedule->save();
            if ($amount <= 0) {
                break;
            }
        }
        $repayment_schedule->fees = $repayment_schedule->fees + $amount;
        $repayment_schedule->save();

        // create transaction
        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->name = trans_choice('loan::general.waive', 1).' '.$loan_transaction->name = trans_choice('loan::general.interest', 1);
        $loan_transaction->loan_transaction_type_id = 4;
        $loan_transaction->submitted_on = $request->date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $request->fee_waived_amount;
        $loan_transaction->credit = $request->fee_waived_amount;
        $loan_transaction->reversible = 0;
        $loan_transaction->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Waive Loan Interest');
        // fire transaction updated event
        event(new TransactionUpdated($loan));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/repayment_loan/create');
    }

    public function waive_penalty(Request $request)
    {

        $id = $request->loan_id;
        $loan = Loan::with('repayment_schedules')->find($id);
        $request->validate([
            'fee_waived_amount' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $is_interest_waived = DB::select('SELECT GetPenalty_due('.@$loan->id.",'".date('Y-m-d')."') AS penalty FROM loans l INNER JOIN users u ON u.id = l.loan_officer_id WHERE l.id='".$id."'");

        if ($request->fee_waived_amount > $is_interest_waived[0]->penalty) {
            $request->validate([
                'fee_waived_amount' => ['required'],
            ]);

            return redirect()->back()->withErrors('សេវារដ្ឋបាលដែលត្រូវស្នើរសុំការ (Waive Penalty) ច្រើនជាទឹកប្រាក់ប្រព័ន្ធតម្រូវ។ អរគុណ!');
        }
        $min_due_date = $loan->repayment_schedules->where('total_due', '>', 0)->min('due_date');
        // find schedule to apply this charge

        $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $min_due_date)->where('total_due', '>', 0)->first();

        if (empty($repayment_schedule)) {
            if (Carbon::parse($request->date)->lessThan($loan->first_payment_date)) {
                $repayment_schedule = $loan->repayment_schedules->first();
            } else {
                $repayment_schedule = $loan->repayment_schedules->last();
            }
        }
        $amount = $request->fee_waived_amount;
        foreach ($loan->repayment_schedules->where('due_date', '>=', $repayment_schedule->due_date) as $repayment_schedule) {
            $penalties = $repayment_schedule->penalties - $repayment_schedule->penalties_written_off_derived - $repayment_schedule->penalties_repaid_derived - $repayment_schedule->penalties_waived_derived;
            if ($penalties <= 0) {
                continue;
            }
            if ($amount >= $penalties) {
                $repayment_schedule->penalties_waived_derived = $repayment_schedule->penalties_waived_derived + $penalties;
                $amount = $amount - $penalties;
            } else {
                $repayment_schedule->penalties_waived_derived = $repayment_schedule->penalties_waived_derived + $amount;
                $amount = 0;
            }
            $repayment_schedule->save();
            if ($amount <= 0) {
                break;
            }
        }
        $repayment_schedule->penalties = $repayment_schedule->penalties + $amount;
        $repayment_schedule->save();

        // create transaction
        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->name = trans_choice('loan::general.waive', 1).' '.$loan_transaction->name = trans_choice('loan::general.interest', 1);
        $loan_transaction->loan_transaction_type_id = 4;
        $loan_transaction->submitted_on = $request->date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $request->fee_waived_amount;
        $loan_transaction->credit = $request->fee_waived_amount;
        $loan_transaction->reversible = 0;
        $loan_transaction->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Waive Loan Interest');
        // fire transaction updated event
        event(new TransactionUpdated($loan));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/repayment_loan/create');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Renderable
     */
    public function create()
    {
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('active', 1)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code')->get();
        $currencies = Currency::all();
        $payment_types = PaymentType::where('active', 1)->get();
        $clients = Client::join('loans', 'loans.client_id', 'clients.id')
            ->where('loans.status', 'active')
            ->where('clients.branch_id', Auth::user()->branch_id)
            ->where('loans.branch_id', Auth::user()->branch_id)
            ->select(DB::raw("CONCAT(clients.id,'-',clients.first_name,' ',clients.last_name) as names"), 'clients.id')
            ->distinct('clients.id')
            ->get();

        $users = User::where('branch_id', Auth::user()->branch_id)
            ->select(DB::raw("CONCAT(id,'-',first_name,' ',last_name) as name"), 'id')
            ->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
            'clients' => $clients,
            'users' => $users,
        ]);

        return theme_view('accounting::repayment.create', compact('chart_of_accounts', 'currencies', 'payment_types', 'branches'));

    }
    // public function create()
    // {
    //     $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"),"id")->where('active', 1)->where('branch_id',Auth::user()->branch_id)->orderBy('gl_code')->get();
    //     $currencies = Currency::all();
    //     $payment_types = PaymentType::where('active', 1)->get();
    //     $loan_officer_id = "";
    //     if(Auth::user()->roles[0]->id==5){
    //         $loan_officer_id = Auth::user()->id;
    //     }

    //     $clients = Client::
    //     join("loans","loans.client_id","clients.id")
    //     ->where('loans.status', 'active')
    //     ->where('clients.branch_id',Auth::user()->branch_id)
    //     ->where('loans.branch_id',Auth::user()->branch_id)

    //     ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
    //         $query->where("loans.loan_officer_id", $loan_officer_id);
    //     })

    //     ->select(DB::raw("CONCAT(clients.auto_num,'-',clients.first_name,' ',clients.last_name,' (វដ្តទី ',case when loans.cycle=0 then 1 else loans.cycle end,')') as names"),"loans.cycle","loans.id")
    //     ->distinct("clients.id")
    //     ->get();
    //     $users = User::
    //     where('branch_id',Auth::user()->branch_id)
    //     ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
    //         $query->where("id", $loan_officer_id);
    //     })
    //     ->select(DB::raw("CONCAT(id,'-',first_name,' ',last_name) as name"),"id")
    //     ->get();
    //     $branches = Branch::where('id',Auth::user()->branch_id)->get();
    //     JavaScript::put([
    //         'chart_of_accounts' => $chart_of_accounts,
    //         'clients' => $clients,
    //         'users'=> $users
    //     ]);
    //     return theme_view('accounting::repayment.create',compact('chart_of_accounts', 'currencies', 'payment_types', 'branches'));
    // }
    public function create_batch_posting(Request $request)
    {
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('active', 1)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code')->get();
        $currencies = Currency::all();
        $payment_types = PaymentType::where('active', 1)->get();
        $frequency_types_id = $request->frequency_types_id;
        $loan_officer_id = '';
        $loan_frequency_types = DB::table('repayment_frequency_type')->select('name', 'id')->get();
        if (Auth::user()->roles[0]->id == 5) {
            $loan_officer_id = Auth::user()->id;
        }
        $clients = Client::join('loans', 'loans.client_id', 'clients.id')
            ->where('loans.status', 'active')
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('loans.loan_officer_id', $loan_officer_id);
            })
            ->where('clients.branch_id', Auth::user()->branch_id)
            ->select('clients.*')
            ->get();
        $users = User::where('users.branch_id', auth::user()->branch_id)
            ->join('loans', 'loans.loan_officer_id', 'users.id')
            ->where('loans.status', 'active')
            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('users.id', $loan_officer_id);
            })
            ->distinct()->get();
        $user_Array = [];
        if (Auth::user()->roles[0]->id != 5) {
            $user_add_all = [
                'name' => 'All',
                'id' => 'All',
            ];
            array_push($user_Array, $user_add_all);
        }
        foreach ($users as $row) {
            $d = [
                'name' => $row->name,
                'id' => $row->id,
            ];
            array_push($user_Array, $d);
        }
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
            'clients' => $clients,
            'users' => $user_Array,
        ]);
        $date = @$request->date;
        $loan_officer_id = @$request->loan_officer_id;
        $branch_id = @$request->branch_id;
        $frequency_types_id = 'All';
        // $view = theme_view('accounting::repayment.post_batch_repayment_create_excel',compact('frequency_types_id','date','loan_officer_id','frequency_types_id','loan_frequency_types','chart_of_accounts', 'currencies', 'payment_types', 'branches'));
        if ($request->download == 'excel') {
            $view = theme_view('accounting::repayment.post_batch_repayment_create_excel', compact('date', 'loan_officer_id', 'branch_id', 'frequency_types_id', 'loan_frequency_types', 'chart_of_accounts', 'currencies', 'payment_types', 'branches'));

            return Excel::download(new LoanExport($view), 'Excel Download Repayment Daily.xlsx');
        }

        return theme_view('accounting::repayment.post_batch_repayment_create', compact('frequency_types_id', 'loan_frequency_types', 'chart_of_accounts', 'currencies', 'payment_types', 'branches'));
    }
    // public function store_batch_posting(Request $request){
    //     $is_check = explode(',', str_replace(" ","",$request->is_checked));
    //     $value_arra = [];
    //     $value_penalty = [];

    //     foreach($request->loan_id as  $key=>$keys){
    //         if (in_array($keys, $is_check, true)) {
    //             array_push($value_arra,$request->amount_paid[$key]);
    //             array_push($value_penalty,$request->penalty[$key]);
    //         }
    //     }

    //     if(count($value_arra)<=0){
    //         return redirect()->back()->withErrors("សូមធ្វើការជ្រើសរើសអតិថិជនដែលត្រូវបង់ប្រាក់ជាមុនសិន (Checkbox)");
    //     }
    //     $request->validate([

    //         'date' => ['required', 'date'],
    //         // 'payment_type_id' => ['required'],
    //     ]);

    //     foreach($is_check as $key=>$keys){

    //             $loan_id = (int)$keys;
    //             $key_value = array_search($loan_id, $request->loan_id); // $key = 2;

    //             $loan = Loan::with('loan_product')
    //             ->where('loans.id',$loan_id)
    //             ->where('loans.status','active')
    //             ->first();
    //             // if($loan->status=="written_off"){
    //             //     $request->validate([
    //             //         'amount' => ['required'],
    //             //     ]);
    //             //     return redirect()->back()->withErrors("អតិថិជននេះមិនអាចធ្វើការ Post Repayment បានទេ។ ដោយសារអតិថិជនខ្មៅ (Written Off) អរគុណ!");
    //             // }

    //             $TotalRequiredToClose = loan::
    //                 selectRaw("GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding")
    //                 ->where('status','active')
    //                 ->where('client_id',$loan->client_id)
    //                 ->first();

    //             //**Check ccy */
    //             if($loan->currency_id==1){
    //                 $currency = 1;
    //             }else{
    //                 $currency = 2;
    //             }

    //             $rate = DB::table("exchange_rate_history")->latest('id')->first();

    //             $buys_rate = $rate->rate_buy;
    //             $sale_rate = $rate->rate_sale;

    //             // $usd_base = 1;
    //             // $khr_base = 4000;

    //             $amount = $request->amount_paid[$key_value];

    //             // if($amount_paid[$key]>0 && $currency==1){
    //             //     $amount=$amount_paid[$key];
    //             // }
    //             // if($request->amount_kh>0 && $currency==1){
    //             //     $amount=$amount+($request->amount_kh / $sale_rate);
    //             // }

    //             // if($request->amount_usd>0 && $currency==2){
    //             //     $amount=$request->amount_usd * $buys_rate;
    //             // }
    //             // if($request->amount_kh>0 && $currency==2){
    //             //     $amount=$amount+$request->amount_kh;
    //             // }

    //             $transaction_number = uniqid();
    //             //payment details
    //             $payment_detail = new PaymentDetail();
    //             $payment_detail->created_by_id = Auth::id();
    //             $payment_detail->payment_type_id = 1;

    //             $payment_detail->amount_usd = 0;
    //             $payment_detail->amount_khr = 0;
    //             $payment_detail->buy_rate = $buys_rate;
    //             $payment_detail->sale_rate = $sale_rate;

    //             $payment_detail->penalty_usd = 0;
    //             $payment_detail->penalty_khr = 0;

    //             $payment_detail->transaction_type = 'loan_transaction';
    //             $payment_detail->cheque_number = $request->cheque_number;
    //             $payment_detail->receipt = $request->receipt;
    //             $payment_detail->account_number =$loan->account_number;
    //             $payment_detail->bank_name = $request->bank_name;
    //             $payment_detail->routing_code = $request->routing_code;
    //             $payment_detail->description = $request->description;
    //             $payment_detail->collect_by_id = $request->users_id;
    //             $payment_detail->save();

    //             $loan_transaction = new LoanTransaction();
    //             $loan_transaction->created_by_id = Auth::id();
    //             $loan_transaction->loan_id = $loan->id;
    //             $loan_transaction->payment_detail_id = $payment_detail->id;
    //             $loan_transaction->name = trans_choice('loan::general.repayment', 1);
    //             $loan_transaction->loan_transaction_type_id = 2;
    //             $loan_transaction->submitted_on = $request->date;
    //             $loan_transaction->created_on = date("Y-m-d");
    //             $loan_transaction->amount = $amount;
    //             $loan_transaction->credit = $amount;
    //             $loan_transaction->branch_id = $loan->branch_id;
    //             $loan_transaction->reversed = 2;
    //             $loan_transaction->unpost_transaction = $transaction_number;
    //             $loan_transaction->save();

    //             activity()->on($loan_transaction)
    //                 ->withProperties(['id' => $loan_transaction->id])
    //                 ->log('Create Loan Repayment');

    //             //fire transaction updated event
    //             event(new TransactionUpdated($loan));

    //             // //check if accounting is enabled
    //             $loan_transaction_je = LoanTransaction::where('loan_id',$loan->id)->where('payment_detail_id',$payment_detail->id)->first();

    //             if ($loan->loan_product->accounting_rule == "cash" || $loan->loan_product->accounting_rule == "accrual_periodic" || $loan->loan_product->accounting_rule == "accrual_upfront") {
    //                 //loan disbursal
    //                 //credit account
    //                 if($loan_transaction_je->principal_repaid_derived>0){
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id = $loan->client_id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;

    //                     $date = explode('-', $request->date);
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];
    //                     $journal_entry->credit = $loan_transaction_je->principal_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     $journal_entry->save();

    //                     //debit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id = $loan->client_id;
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];
    //                     $journal_entry->debit = $loan_transaction_je->principal_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->save();
    //                 }

    //                 //
    //                 // check amount payment > totoal requrid to closed
    //                 if($request->amount > $TotalRequiredToClose->total_outstanding){
    //                     $amount = $amount - $TotalRequiredToClose->total_outstanding;
    //                     //credit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id = $loan->client_id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];
    //                     $journal_entry->credit =  $amount;
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;

    //                     //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->save();
    //                     //debit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id = $loan->client_id;
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];

    //                     $journal_entry->debit =  $amount;
    //                     //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     $journal_entry->save();
    //                 }

    //                 if($request->penalties_amount_usd>0 ||  $request->penalties_amount_kh> 0){
    //                     $amount_penalties = 0;
    //                     // if($request->amount_kh>0 && $currency==2){
    //                     //     $amount=$amount+($request->amount_kh);
    //                     // }
    //                     if($request->penalties_amount_usd>0 && $currency==1){
    //                         $amount_penalties=$request->penalties_amount_usd;
    //                     }

    //                     if($request->penalties_amount_kh>0 && $currency==1){
    //                         $amount_penalties=$amount_penalties + ($request->penalties_amount_kh / $sale_rate);
    //                     }

    //                     if($request->penalties_amount_usd>0 && $currency==2){
    //                         $amount_penalties=$amount_penalties + ($request->penalties_amount_kh * $buys_rate);
    //                     }

    //                     if($request->penalties_amount_kh>0 && $currency==2){
    //                         $amount_penalties=$amount_penalties + $request->penalties_amount_kh;
    //                     }

    //                     // $amount = $request->penalties_amount;
    //                     //credit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id =$loan->client_id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];
    //                     $journal_entry->credit =  $amount_penalties;
    //                     //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     $journal_entry->save();
    //                     //debit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id =$loan->client_id;
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];
    //                     $journal_entry->debit =  $amount_penalties;
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->save();
    //                 }
    //                 if ($loan_transaction_je->interest_repaid_derived > 0) {
    //                     //credit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id = $loan->client_id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->income_from_interest_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     // $journal_entry->credit = $loan->principal;
    //                     $journal_entry->credit = $loan_transaction_je->interest_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->save();
    //                     //debit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id = $loan->client_id;
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     $journal_entry->year = $date[0];
    //                     $journal_entry->debit = $loan_transaction_je->interest_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->save();
    //                 }

    //                 if ($loan_transaction_je->penalties_repaid_derived > 0) {
    //                     //credit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id = $loan->client_id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];

    //                     // $journal_entry->credit = $loan->principal;
    //                     // if($repayment->penalties_amount>0){
    //                     //     $journal_entry->credit =  $repayment->penalties_amount;
    //                     // }
    //                     $journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->save();
    //                     //debit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id = $loan->client_id;
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];

    //                     // if($repayment->penalties_amount>0){
    //                     //     $journal_entry->credit =  $repayment->penalties_amount;
    //                     // }
    //                     $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->save();
    //                 }

    //                 if ($loan_transaction_je->fees_repaid_derived > 0) {
    //                     //credit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id = $loan->client_id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];
    //                     // $journal_entry->credit = $loan->principal;
    //                     $journal_entry->credit = $loan_transaction_je->fees_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->save();
    //                     //debit account
    //                     $journal_entry = new JournalEntry();
    //                     $journal_entry->created_by_id = Auth::id();
    //                     $journal_entry->transaction_number = $transaction_number;
    //                     $journal_entry->client_id =$loan->client_id;
    //                     $journal_entry->payment_detail_id = $payment_detail->id;
    //                     $journal_entry->branch_id = $loan->branch_id;
    //                     $journal_entry->currency_id = $loan->currency_id;
    //                     $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
    //                     $journal_entry->transaction_type = 'Repayment';
    //                     $journal_entry->date = $request->date;
    //                     $date = explode('-', $request->date);
    //                     $journal_entry->month = $date[1];
    //                     $journal_entry->year = $date[0];
    //                     $journal_entry->reversed = 2;
    //                     $journal_entry->unpost_transaction = $transaction_number;
    //                     $journal_entry->debit = $loan_transaction_je->fees_repaid_derived;
    //                     $journal_entry->reference = $loan->id;
    //                     $journal_entry->save();
    //                 }
    //             }
    //     }
    //         \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();

    //         return redirect()->back()->with('success',trans('message.save_successfully'));

    // }
    public function store_batch_posting(Request $request)
    {

        $is_check = explode(',', str_replace(' ', '', $request->is_checked));
        $value_arra = [];
        $value_penalty = [];

        // foreach($request->loan_id as  $key=>$keys){
        //     if (in_array($keys, $is_check, true)) {
        //         $amount_paid = preg_replace('/[ ,]+/', '', trim($request->amount_paid[$key]));
        //         $penalty = preg_replace('/[ ,]+/', '', trim($request->penalty[$key]));
        //         array_push($value_arra,$amount_paid);
        //         array_push($value_penalty,$penalty);
        //     }
        // }

        // if(count($value_arra)<=0){
        //     return redirect()->back()->withErrors("សូមធ្វើការជ្រើសរើសអតិថិជនដែលត្រូវបង់ប្រាក់ជាមុនសិន (Checkbox)");
        // }
        $request->validate([

            'date' => ['required', 'date'],
            // 'payment_type_id' => ['required'],
        ]);

        foreach ($is_check as $key => $keys) {

            $loan_id = (int) $keys;
            $key_value = array_search($loan_id, $request->loan_id); // $key = 2;

            $loan = Loan::with('loan_product')
                ->where('loans.id', $loan_id)
                ->where('loans.status', 'active')
                ->first();

            $TotalRequiredToClose = loan::selectRaw('GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding')
                ->where('status', 'active')
                ->where('client_id', $loan->client_id)
                ->first();

            // **Check ccy */
            if ($loan->currency_id == 1) {
                $currency = 1;
            } else {
                $currency = 2;
            }

            $rate = DB::table('exchange_rate_history')->latest('id')->first();

            $buys_rate = $rate->rate_buy;
            $sale_rate = $rate->rate_sale;

            // $usd_base = 1;
            // $khr_base = 4000;

            $amount = preg_replace('/[ ,]+/', '', trim($request->amount_paid[$key_value]));

            // if($amount_paid[$key]>0 && $currency==1){
            //     $amount=$amount_paid[$key];
            // }
            // if($request->amount_kh>0 && $currency==1){
            //     $amount=$amount+($request->amount_kh / $sale_rate);
            // }

            // if($request->amount_usd>0 && $currency==2){
            //     $amount=$request->amount_usd * $buys_rate;
            // }
            // if($request->amount_kh>0 && $currency==2){
            //     $amount=$amount+$request->amount_kh;
            // }

            $transaction_number = uniqid();
            // payment details
            $payment_detail = new PaymentDetail;
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->payment_type_id = 1;

            $payment_detail->amount_usd = 0;
            $payment_detail->amount_khr = 0;
            $payment_detail->buy_rate = $buys_rate;
            $payment_detail->sale_rate = $sale_rate;

            $payment_detail->penalty_usd = 0;
            $payment_detail->penalty_khr = 0;

            $payment_detail->transaction_type = 'loan_transaction';
            $payment_detail->cheque_number = $request->cheque_number;
            $payment_detail->receipt = $request->receipt;
            $payment_detail->account_number = $loan->account_number;
            $payment_detail->bank_name = $request->bank_name;
            $payment_detail->routing_code = $request->routing_code;
            $payment_detail->description = $request->description;
            $payment_detail->collect_by_id = $request->users_id;
            $payment_detail->save();

            $loan_transaction = new LoanTransaction;
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->payment_detail_id = $payment_detail->id;
            $loan_transaction->name = trans_choice('loan::general.repayment', 1);
            $loan_transaction->loan_transaction_type_id = 2;
            $loan_transaction->submitted_on = $request->date;
            $loan_transaction->created_on = date('Y-m-d');
            $loan_transaction->amount = $amount;
            $loan_transaction->credit = $amount;
            $loan_transaction->reference = $request->receiptno[$key_value];
            $loan_transaction->branch_id = $loan->branch_id;
            $loan_transaction->reversed = 2;
            $loan_transaction->unpost_transaction = $transaction_number;
            $loan_transaction->save();

            activity()->on($loan_transaction)
                ->withProperties(['id' => $loan_transaction->id])
                ->log('Create Loan Repayment');

            // fire transaction updated event
            event(new TransactionUpdated($loan));

            // //check if accounting is enabled
            $loan_transaction_je = LoanTransaction::where('loan_id', $loan->id)->where('payment_detail_id', $payment_detail->id)->first();

            if ($loan->loan_product->accounting_rule == 'cash' || $loan->loan_product->accounting_rule == 'accrual_periodic' || $loan->loan_product->accounting_rule == 'accrual_upfront') {
                // loan disbursal
                // credit account
                if ($loan_transaction_je->principal_repaid_derived > 0) {
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;

                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->credit = $loan_transaction_je->principal_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->save();

                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->debit = $loan_transaction_je->principal_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();

                    // income
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $request->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_interest_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    // $journal_entry->credit = $loan->principal;
                    $journal_entry->credit = $loan_transaction_je->principal_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();

                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $request->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->suspended_income_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->debit = $loan_transaction_je->principal_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }

                //
                // check amount payment > totoal requrid to closed
                if ($request->amount > $TotalRequiredToClose->total_outstanding) {
                    $amount = $amount - $TotalRequiredToClose->total_outstanding;
                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->credit = $amount;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;

                    // $journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];

                    $journal_entry->debit = $amount;
                    // $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->save();
                }

                // if($request->penalties_amount_usd>0 ||  $request->penalties_amount_kh> 0){
                //     $amount_penalties = 0;
                //     // if($request->amount_kh>0 && $currency==2){
                //     //     $amount=$amount+($request->amount_kh);
                //     // }
                //     if($request->penalties_amount_usd>0 && $currency==1){
                //         $amount_penalties=$request->penalties_amount_usd;
                //     }

                //     if($request->penalties_amount_kh>0 && $currency==1){
                //         $amount_penalties=$amount_penalties + ($request->penalties_amount_kh / $sale_rate);
                //     }

                //     if($request->penalties_amount_usd>0 && $currency==2){
                //         $amount_penalties=$amount_penalties + ($request->penalties_amount_kh * $buys_rate);
                //     }

                //     if($request->penalties_amount_kh>0 && $currency==2){
                //         $amount_penalties=$amount_penalties + $request->penalties_amount_kh;
                //     }

                //     // $amount = $request->penalties_amount;
                //     //credit account
                //     $journal_entry = new JournalEntry();
                //     $journal_entry->created_by_id = Auth::id();
                //     $journal_entry->payment_detail_id = $payment_detail->id;
                //     $journal_entry->transaction_number = $transaction_number;
                //     $journal_entry->client_id =$loan->client_id;
                //     $journal_entry->branch_id = $loan->branch_id;
                //     $journal_entry->currency_id = $loan->currency_id;
                //     $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                //     $journal_entry->transaction_type = 'Repayment';
                //     $journal_entry->date = $request->date;
                //     $date = explode('-', $request->date);
                //     $journal_entry->month = $date[1];
                //     $journal_entry->year = $date[0];
                //     $journal_entry->credit =  $amount_penalties;
                //     //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                //     $journal_entry->reference = $loan->id;
                //     $journal_entry->reversed = 2;
                //     $journal_entry->unpost_transaction = $transaction_number;
                //     $journal_entry->save();
                //     //debit account
                //     $journal_entry = new JournalEntry();
                //     $journal_entry->created_by_id = Auth::id();
                //     $journal_entry->transaction_number = $transaction_number;
                //     $journal_entry->client_id =$loan->client_id;
                //     $journal_entry->payment_detail_id = $payment_detail->id;
                //     $journal_entry->branch_id = $loan->branch_id;
                //     $journal_entry->currency_id = $loan->currency_id;
                //     $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                //     $journal_entry->transaction_type = 'Repayment';
                //     $journal_entry->date = $request->date;
                //     $date = explode('-', $request->date);
                //     $journal_entry->month = $date[1];
                //     $journal_entry->year = $date[0];
                //     $journal_entry->debit =  $amount_penalties;
                //     $journal_entry->reversed = 2;
                //     $journal_entry->unpost_transaction = $transaction_number;
                //     //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                //     $journal_entry->reference = $loan->id;
                //     $journal_entry->save();
                // }
                if (preg_replace('/[ ,]+/', '', trim($request->penalty[$key_value])) > 0) {

                    // if($request->amount_kh>0 && $currency==2){
                    //     $amount=$amount+($request->amount_kh);
                    // }

                    if (preg_replace('/[ ,]+/', '', trim($request->penalty[$key_value])) > 0 && $currency == 1) {
                        $amount_penalties = preg_replace('/[ ,]+/', '', trim($request->penalty[$key_value]));
                    }

                    if (preg_replace('/[ ,]+/', '', trim($request->penalty[$key_value])) > 0 && $currency == 1) {
                        $amount_penalties = $amount_penalties + (preg_replace('/[ ,]+/', '', trim($request->penalty[$key_value])) / $sale_rate);
                    }

                    if ($request->penalties_amount_usd > 0 && $currency == 2) {
                        $amount_penalties = $amount_penalties + (preg_replace('/[ ,]+/', '', trim($request->penalty[$key_value])) * $buys_rate);
                    }

                    if (preg_replace('/[ ,]+/', '', trim($request->penalty[$key_value])) > 0 && $currency == 2) {
                        $amount_penalties = $amount_penalties + preg_replace('/[ ,]+/', '', trim($request->penalty[$key_value]));
                    }

                    // $amount = $request->penalties_amount;
                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->credit = $amount_penalties;
                    // $journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->debit = $amount_penalties;
                    // $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }
                if ($loan_transaction_je->interest_repaid_derived > 0) {
                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_interest_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    // $journal_entry->credit = $loan->principal;
                    $journal_entry->credit = $loan_transaction_je->interest_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->year = $date[0];
                    $journal_entry->debit = $loan_transaction_je->interest_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }

                if ($loan_transaction_je->penalties_repaid_derived > 0) {
                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];

                    // $journal_entry->credit = $loan->principal;
                    // if($repayment->penalties_amount>0){
                    //     $journal_entry->credit =  $repayment->penalties_amount;
                    // }
                    $journal_entry->credit = $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];

                    // if($repayment->penalties_amount>0){
                    //     $journal_entry->credit =  $repayment->penalties_amount;
                    // }
                    $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }

                if ($loan_transaction_je->fees_repaid_derived > 0) {
                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    // $journal_entry->credit = $loan->principal;
                    $journal_entry->credit = $loan_transaction_je->fees_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->debit = $loan_transaction_je->fees_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }
            }

            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

            // return redirect('accounting/repayment_loan/create');
            // $this->sendtotalagramRepayment($loan->client_id,$loan->id,$amount,$request->date);
        }

        return redirect()->back()->with('success', trans('message.save_successfully'));

    }

    /**Loan Written off */
    public function written_off()
    {
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('active', 1)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code')->get();
        $currencies = Currency::all();
        $payment_types = PaymentType::where('active', 1)->get();

        $clients = Client::join('loans', 'loans.client_id', 'clients.id')
            ->select(DB::raw("CONCAT(clients.id,'-',clients.first_name,' ',clients.last_name) as names"), 'loans.id')
            ->where('loans.status', 'written_off')
            ->where('loans.branch_id', Auth::user()->branch_id)->get();
        $users = User::where('branch_id', Auth::user()->branch_id)
            ->select(DB::raw("CONCAT(id,'-',first_name,' ',last_name) as name"), 'id')
            ->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
            'clients' => $clients,
            'users' => $users,
        ]);

        return theme_view('accounting::repayment.written_off', compact('chart_of_accounts', 'currencies', 'payment_types', 'branches'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Renderable
     */
    public function writtenoff_store(Request $request)
    {
        $request->validate([
            'amount' => ['required', 'numeric'],
            'date' => ['required', 'date'],
            'payment_type_id' => ['required'],
        ]);
        $loan = Loan::with('loan_product')
            ->where('id', $request->client_id)
            ->where('status', 'written_off')
            ->first();

        $transaction_number = uniqid();
        // payment details
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $request->payment_type_id;
        $payment_detail->transaction_type = 'loan_transaction';
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number = $request->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->description = $request->description;
        $payment_detail->collect_by_id = $request->users_id;
        $payment_detail->save();

        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->payment_detail_id = $payment_detail->id;
        $loan_transaction->name = trans_choice('loan::general.repayment', 1);
        $loan_transaction->loan_transaction_type_id = 8;
        $loan_transaction->submitted_on = $request->date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $request->amount;
        $loan_transaction->credit = $request->amount;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->save();

        activity()->on($loan_transaction)
            ->withProperties(['id' => $loan_transaction->id])
            ->log('Create Loan Repayment');

        // fire transaction updated event
        event(new TransactionUpdated($loan));

        // //check if accounting is enabled
        $loan_transaction_je = LoanTransaction::where('loan_id', $loan->id)->where('payment_detail_id', $payment_detail->id)->first();

        if ($loan->loan_product->accounting_rule == 'cash' || $loan->loan_product->accounting_rule == 'accrual_periodic' || $loan->loan_product->accounting_rule == 'accrual_upfront') {

            // credit account
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->client_id = $loan->client_id;
            $journal_entry->branch_id = $loan->branch_id;
            $journal_entry->currency_id = $loan->currency_id;
            $journal_entry->chart_of_account_id = $loan->loan_product->income_from_recovery_chart_of_account_id;
            $journal_entry->transaction_type = 'Repayment';
            $journal_entry->date = $request->date;
            $date = explode('-', $request->date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $request->amount;
            $journal_entry->reference = $loan->id;
            $journal_entry->save();
            // debit account
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->client_id = $loan->client_id;
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->branch_id = $loan->branch_id;
            $journal_entry->currency_id = $loan->currency_id;
            $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
            $journal_entry->transaction_type = 'Repayment';
            $journal_entry->date = $request->date;
            $date = explode('-', $request->date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->debit = $request->amount;
            $journal_entry->reference = $loan->id;
            $journal_entry->save();
        }
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/repayment_loan/written_off');

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Renderable
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => ['required', 'date'],
            'payment_type_id' => ['required'],
        ]);
        $loan = Loan::with('loan_product')
            ->where('client_id', $request->client_id)
            ->where('status', 'active')
            ->first();

        if ($loan->status == 'written_off') {
            $request->validate([
                'amount' => ['required'],
            ]);

            return redirect()->back()->withErrors('អតិថិជននេះមិនអាចធ្វើការ Post Repayment បានទេ។ ដោយសារអតិថិជនខ្មៅ (Written Off) អរគុណ!');
        }

        $TotalRequiredToClose = loan::selectRaw('GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding')
            ->where('status', 'active')
            ->where('client_id', $request->client_id)
            ->first();

        // **Check ccy */
        if ($loan->currency_id == 1) {
            $currency = 1;
        } else {
            $currency = 2;
        }

        $rate = DB::table('exchange_rate_history')->latest('id')->first();
        $buys_rate = $rate->rate_buy;
        $sale_rate = $rate->rate_sale;

        // $usd_base = 1;
        // $khr_base = 4000;

        $amount = 0;
        if ($request->amount_usd > 0 && $currency == 1) {
            $amount = $request->amount_usd;
        }

        if ($request->amount_kh > 0 && $currency == 1) {
            $amount = $amount + ($request->amount_kh / $sale_rate);
        }

        if ($request->amount_usd > 0 && $currency == 2) {
            $amount = $request->amount_usd * $buys_rate;
        }
        if ($request->amount_kh > 0 && $currency == 2) {
            $amount = $amount + $request->amount_kh;
        }

        $transaction_number = uniqid();
        // payment details
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $request->payment_type_id;

        $payment_detail->amount_usd = $request->amount_usd;
        $payment_detail->amount_khr = $request->amount_kh;
        $payment_detail->buy_rate = $buys_rate;
        $payment_detail->sale_rate = $sale_rate;

        $payment_detail->penalty_usd = $request->penalties_amount_usd;
        $payment_detail->penalty_khr = $request->penalties_amount_kh;
        $payment_detail->transaction_type = 'loan_transaction';
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number = $loan->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->description = $request->description;
        $payment_detail->collect_by_id = $request->users_id;
        $payment_detail->save();

        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->payment_detail_id = $payment_detail->id;
        $loan_transaction->name = trans_choice('loan::general.repayment', 1);
        $loan_transaction->loan_transaction_type_id = 2;
        $loan_transaction->submitted_on = $request->date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $amount;
        $loan_transaction->credit = $amount;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->reversed = 2;
        $loan_transaction->unpost_transaction = $transaction_number;
        $loan_transaction->save();

        activity()->on($loan_transaction)
            ->withProperties(['id' => $loan_transaction->id])
            ->log('Create Loan Repayment');

        // fire transaction updated event
        event(new TransactionUpdated($loan));

        // //check if accounting is enabled
        $loan_transaction_je = LoanTransaction::where('loan_id', $loan->id)->where('payment_detail_id', $payment_detail->id)->first();

        if ($loan->loan_product->accounting_rule == 'cash' || $loan->loan_product->accounting_rule == 'accrual_periodic' || $loan->loan_product->accounting_rule == 'accrual_upfront') {
            // loan disbursal
            // credit account

            if ($loan_transaction_je->principal_repaid_derived > 0) {
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $loan_transaction_je->principal_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();

                // debit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $loan_transaction_je->principal_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();

                // income
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_interest_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $loan_transaction_je->principal_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();

                // debit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->suspended_income_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->debit = $loan_transaction_je->principal_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();

            }
            //
            if ($request->penalties_amount_usd > 0 || $request->penalties_amount_kh > 0) {
                $amount_penalties = 0;

                // if($request->amount_kh>0 && $currency==2){
                //     $amount=$amount+($request->amount_kh);
                // }

                if ($request->penalties_amount_usd > 0 && $currency == 1) {
                    $amount_penalties = $request->penalties_amount_usd;
                }

                if ($request->penalties_amount_kh > 0 && $currency == 1) {
                    $amount_penalties = $amount_penalties + ($request->penalties_amount_kh / $sale_rate);
                }

                if ($request->penalties_amount_usd > 0 && $currency == 2) {
                    $amount_penalties = $amount_penalties + ($request->penalties_amount_kh * $buys_rate);
                }

                if ($request->penalties_amount_kh > 0 && $currency == 2) {
                    $amount_penalties = $amount_penalties + $request->penalties_amount_kh;
                }

                // $amount = $request->penalties_amount;
                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $amount_penalties;
                // $journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
                // debit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $amount_penalties;
                // $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
            }

            if ($loan_transaction_je->interest_repaid_derived > 0) {
                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_interest_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $loan_transaction_je->interest_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
                // debit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $loan_transaction_je->interest_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
            }

            if ($loan_transaction_je->penalties_repaid_derived > 0) {
                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // $journal_entry->credit = $loan->principal;
                // if($repayment->penalties_amount>0){
                //     $journal_entry->credit =  $repayment->penalties_amount;
                // }
                $journal_entry->credit = $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                // debit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // if($repayment->penalties_amount>0){
                //     $journal_entry->credit =  $repayment->penalties_amount;
                // }
                $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }

            if ($loan_transaction_je->fees_repaid_derived > 0) {
                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $loan_transaction_je->fees_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
                // debit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $loan_transaction_je->fees_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
            }
            // check amount payment > totoal requrid to closed
            if ($request->amount > $TotalRequiredToClose->total_outstanding) {
                $amount = $amount - $TotalRequiredToClose->total_outstanding;
                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $amount;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // $journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                // debit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $amount;
                // $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
            }
        }
        $this->sendtotalagramRepayment($loan->client_id, $loan->id, $amount, $request->date);
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/repayment_loan/create');
    }

    public function create_prepayment_posting(Request $request)
    {
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('active', 1)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code')->get();
        $currencies = Currency::all();
        $payment_types = PaymentType::where('active', 1)->get();
        $frequency_types_id = $request->frequency_types_id;
        $loan_officer_id = '';
        $loan_frequency_types = DB::table('repayment_frequency_type')->select('name', 'id')->get();
        if (Auth::user()->roles[0]->id == 5) {
            $loan_officer_id = Auth::user()->id;
        }
        $clients = Client::join('loans', 'loans.client_id', 'clients.id')
            ->where('loans.status', 'active')
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('loans.loan_officer_id', $loan_officer_id);
            })
            ->where('clients.branch_id', Auth::user()->branch_id)
            ->select('clients.*')
            ->get();
        $users = User::where('users.branch_id', auth::user()->branch_id)
            ->join('loans', 'loans.loan_officer_id', 'users.id')
            ->where('loans.status', 'active')
            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('users.id', $loan_officer_id);
            })
            ->distinct()->get();
        $user_Array = [];
        if (Auth::user()->roles[0]->id != 5) {
            $user_add_all = [
                'name' => 'All',
                'id' => 'All',
            ];
            array_push($user_Array, $user_add_all);
        }
        foreach ($users as $row) {
            $d = [
                'name' => $row->name,
                'id' => $row->id,
            ];
            array_push($user_Array, $d);
        }
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
            'clients' => $clients,
            'users' => $user_Array,
        ]);
        $date = @$request->date;
        $loan_officer_id = @$request->loan_officer_id;
        $branch_id = @$request->branch_id;
        $frequency_types_id = 'All';
        // $view = theme_view('accounting::repayment.post_batch_repayment_create_excel',compact('frequency_types_id','date','loan_officer_id','frequency_types_id','loan_frequency_types','chart_of_accounts', 'currencies', 'payment_types', 'branches'));
        if ($request->download == 'excel') {
            $view = theme_view('accounting::repayment.post_prepayment_create_excel', compact('date', 'loan_officer_id', 'branch_id', 'frequency_types_id', 'loan_frequency_types', 'chart_of_accounts', 'currencies', 'payment_types', 'branches'));

            return Excel::download(new LoanExport($view), 'Excel Download Repayment Daily.xlsx');
        }

        return theme_view('accounting::repayment.post_prepayment_create', compact('frequency_types_id', 'loan_frequency_types', 'clients', 'chart_of_accounts', 'currencies', 'payment_types', 'branches'));
    }

    // / store_prepayment_posting
    public function store_prepayment_posting(Request $request)
    {
        $is_check = explode(',', str_replace(' ', '', $request->is_checked));
        $value_arra = [];
        $value_penalty = [];

        foreach ($request->loan_id as $key => $keys) {
            if (in_array($keys, $is_check, true)) {
                array_push($value_arra, $request->amount_paid[$key]);
                array_push($value_penalty, $request->penalty[$key]);
            }
        }

        if (count($value_arra) <= 0) {
            return redirect()->back()->withErrors('សូមធ្វើការជ្រើសរើសអតិថិជនដែលត្រូវបង់ប្រាក់ជាមុនសិន (Checkbox)');
        }
        $request->validate([

            'date' => ['required', 'date'],
            // 'payment_type_id' => ['required'],
        ]);
        foreach ($is_check as $key => $keys) {

            $loan_id = (int) $keys;
            $key_value = array_search($loan_id, $request->loan_id); // $key = 2;

            $loan = Loan::with('loan_product')
                ->where('loans.id', $loan_id)
                ->where('loans.status', 'active')
                ->first();
            // if($loan->status=="written_off"){
            //     $request->validate([
            //         'amount' => ['required'],
            //     ]);
            //     return redirect()->back()->withErrors("អតិថិជននេះមិនអាចធ្វើការ Post Repayment បានទេ។ ដោយសារអតិថិជនខ្មៅ (Written Off) អរគុណ!");
            // }

            $TotalRequiredToClose = loan::selectRaw('GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding')
                ->where('status', 'active')
                ->where('client_id', $loan->client_id)
                ->first();

            // **Check ccy */
            if ($loan->currency_id == 1) {
                $currency = 1;
            } else {
                $currency = 2;
            }

            $rate = DB::table('exchange_rate_history')->latest('id')->first();

            $buys_rate = $rate->rate_buy;
            $sale_rate = $rate->rate_sale;

            // $usd_base = 1;
            // $khr_base = 4000;

            $amount = $request->amount_paid[$key_value];

            // if($amount_paid[$key]>0 && $currency==1){
            //     $amount=$amount_paid[$key];
            // }
            // if($request->amount_kh>0 && $currency==1){
            //     $amount=$amount+($request->amount_kh / $sale_rate);
            // }

            // if($request->amount_usd>0 && $currency==2){
            //     $amount=$request->amount_usd * $buys_rate;
            // }
            // if($request->amount_kh>0 && $currency==2){
            //     $amount=$amount+$request->amount_kh;
            // }

            $transaction_number = uniqid();
            // payment details
            $payment_detail = new PaymentDetail;
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->payment_type_id = 1;

            $payment_detail->amount_usd = 0;
            $payment_detail->amount_khr = 0;
            $payment_detail->buy_rate = $buys_rate;
            $payment_detail->sale_rate = $sale_rate;

            $payment_detail->penalty_usd = 0;
            $payment_detail->penalty_khr = 0;

            $payment_detail->transaction_type = 'loan_transaction';
            $payment_detail->cheque_number = $request->cheque_number;
            $payment_detail->receipt = $request->receipt;
            $payment_detail->account_number = $loan->account_number;
            $payment_detail->bank_name = $request->bank_name;
            $payment_detail->routing_code = $request->routing_code;
            $payment_detail->description = $request->description;
            $payment_detail->collect_by_id = $request->users_id;
            $payment_detail->save();

            $loan_transaction = new LoanTransaction;
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->payment_detail_id = $payment_detail->id;
            $loan_transaction->name = trans_choice('loan::general.repayment', 1);
            $loan_transaction->loan_transaction_type_id = 2;
            $loan_transaction->submitted_on = $request->date;
            $loan_transaction->created_on = date('Y-m-d');
            $loan_transaction->amount = $amount;
            $loan_transaction->credit = $amount;
            $loan_transaction->branch_id = $loan->branch_id;
            $loan_transaction->reversed = 2;
            $loan_transaction->unpost_transaction = $transaction_number;
            $loan_transaction->save();

            activity()->on($loan_transaction)
                ->withProperties(['id' => $loan_transaction->id])
                ->log('Create Loan Repayment');

            // fire transaction updated event
            event(new TransactionUpdated($loan));

            // //check if accounting is enabled
            $loan_transaction_je = LoanTransaction::where('loan_id', $loan->id)->where('payment_detail_id', $payment_detail->id)->first();

            if ($loan->loan_product->accounting_rule == 'cash' || $loan->loan_product->accounting_rule == 'accrual_periodic' || $loan->loan_product->accounting_rule == 'accrual_upfront') {
                // loan disbursal
                // credit account
                if ($loan_transaction_je->principal_repaid_derived > 0) {
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;

                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->credit = $loan_transaction_je->principal_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->save();

                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->debit = $loan_transaction_je->principal_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();

                    // income
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $request->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_interest_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    // $journal_entry->credit = $loan->principal;
                    $journal_entry->credit = $loan_transaction_je->principal_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();

                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $request->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->suspended_income_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->debit = $loan_transaction_je->principal_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();

                }

                //
                // check amount payment > totoal requrid to closed
                if ($request->amount > $TotalRequiredToClose->total_outstanding) {
                    $amount = $amount - $TotalRequiredToClose->total_outstanding;
                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->credit = $amount;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;

                    // $journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];

                    $journal_entry->debit = $amount;
                    // $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->save();
                }

                if ($request->penalties_amount_usd > 0 || $request->penalties_amount_kh > 0) {
                    $amount_penalties = 0;
                    // if($request->amount_kh>0 && $currency==2){
                    //     $amount=$amount+($request->amount_kh);
                    // }
                    if ($request->penalties_amount_usd > 0 && $currency == 1) {
                        $amount_penalties = $request->penalties_amount_usd;
                    }

                    if ($request->penalties_amount_kh > 0 && $currency == 1) {
                        $amount_penalties = $amount_penalties + ($request->penalties_amount_kh / $sale_rate);
                    }

                    if ($request->penalties_amount_usd > 0 && $currency == 2) {
                        $amount_penalties = $amount_penalties + ($request->penalties_amount_kh * $buys_rate);
                    }

                    if ($request->penalties_amount_kh > 0 && $currency == 2) {
                        $amount_penalties = $amount_penalties + $request->penalties_amount_kh;
                    }

                    // $amount = $request->penalties_amount;
                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->credit = $amount_penalties;
                    // $journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->save();
                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->debit = $amount_penalties;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    // $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }
                if ($loan_transaction_je->interest_repaid_derived > 0) {
                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_interest_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    // $journal_entry->credit = $loan->principal;
                    $journal_entry->credit = $loan_transaction_je->interest_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->year = $date[0];
                    $journal_entry->debit = $loan_transaction_je->interest_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }

                if ($loan_transaction_je->penalties_repaid_derived > 0) {
                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];

                    // $journal_entry->credit = $loan->principal;
                    // if($repayment->penalties_amount>0){
                    //     $journal_entry->credit =  $repayment->penalties_amount;
                    // }
                    $journal_entry->credit = $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];

                    // if($repayment->penalties_amount>0){
                    //     $journal_entry->credit =  $repayment->penalties_amount;
                    // }
                    $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }

                if ($loan_transaction_je->fees_repaid_derived > 0) {
                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    // $journal_entry->credit = $loan->principal;
                    $journal_entry->credit = $loan_transaction_je->fees_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    // debit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->client_id = $loan->client_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'Repayment';
                    $journal_entry->date = $request->date;
                    $date = explode('-', $request->date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    $journal_entry->debit = $loan_transaction_je->fees_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }
            }
            $this->sendtotalagramRepayment($loan->client_id, $loan->id, $amount, $request->date);
            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

            // return redirect('accounting/repayment_loan/create');

        }

        return redirect()->back();

    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('accounting::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('accounting::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
