<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use JavaScript;
use Laracasts\Flash\Flash;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\Client;
use Modules\Client\Entities\ClientsAssets;
use Modules\Client\Entities\ClientsCashFlow;
use Modules\Client\Entities\ClientsDebt;
use Modules\Client\Entities\ClientsExpenses;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\Core\Entities\PaymentType;
use Modules\CustomField\Entities\CustomField;
use Modules\Loan\Entities\Fund;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanApplication;
use Modules\Loan\Entities\LoanCharge;
use Modules\Loan\Entities\LoanContract;
use Modules\Loan\Entities\LoanContractType;
use Modules\Loan\Entities\LoanGroup;
use Modules\Loan\Entities\LoanGuarantor;
use Modules\Loan\Entities\LoanHistory;
use Modules\Loan\Entities\LoanLinkedCharge;
use Modules\Loan\Entities\LoanNote;
use Modules\Loan\Entities\LoanOfficerHistory;
use Modules\Loan\Entities\LoanProduct;
use Modules\Loan\Entities\LoanPurpose;
use Modules\Loan\Entities\LoanRepaymentSchedule;
use Modules\Loan\Entities\LoanTransaction;
use Modules\Loan\Entities\QrCodeBank;
use Modules\Loan\Events\LoanStatusChanged;
use Modules\Loan\Events\TransactionUpdated;
use Modules\Loan\Exports\LoanExcelExport;
use Modules\Loan\Exports\LoanExport;
use Modules\Loan\Exports\LoanWrittenOffExcelExport;
use Modules\User\Entities\User;
use PDF;
use Yajra\DataTables\Facades\DataTables;

class LoanController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('asia/phnom_penh');
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:loan.loans.index'])->only(['index', 'get_loans', 'get_loancycle', 'show', 'show_application', 'get_applications']);
        $this->middleware(['permission:loan.loans.create'])->only(['create', 'create_client_loan', 'store_client_loan', 'store']);
        $this->middleware(['permission:loan.loans.edit'])->only(['edit', 'edit_client_loan', 'update', 'update_client_loan', 'change_loan_officer']);
        $this->middleware(['permission:loan.loans.destroy'])->only(['destroy']);
        $this->middleware(['permission:loan.loans.approve_loan'])->only(['approval_repaymentAll', 'approve_loan', 'approval_loanAll', 'undo_approval', 'reject_loan', 'undo_rejection', 'approve_application', 'store_approve_application']);
        $this->middleware(['permission:loan.loans.disburse_loan'])->only(['disburse_loan', 'undo_disbursement']);
        $this->middleware(['permission:loan.loans.withdraw_loan'])->only(['withdraw_loan', 'undo_withdrawn']);
        $this->middleware(['permission:loan.loans.write_off_loan'])->only(['write_off_loan', 'undo_write_off']);
        $this->middleware(['permission:loan.loans.reschedule_loan'])->only(['reschedule_loan']);
        $this->middleware(['permission:loan.loans.close_loan'])->only(['close_loan', 'undo_close']);
        $this->middleware(['permission:loan.loans.calculator'])->only(['calculator']);
        $this->middleware(['permission:loan.loans.transactions.create'])->only(['create_repayment', 'store_repayment', 'create_loan_linked_charge', 'store_loan_linked_charge']);
        $this->middleware(['permission:loan.loans.transactions.edit'])->only(['edit_repayment', 'reverse_repayment', 'update_repayment', 'waive_interest', 'waive_charge']);
    }

    /**
     * Export
     */
    public function exportLoan(request $request)
    {

        return Excel::download(new LoanExcelExport, 'List of loan detail -'.Carbon::now().'.xlsx');
    }

    public function exportListOffloan(request $request)
    {
        $data = DB::table('list_off_loan_detail')->where('branch_id', Auth::user()->branch_id)->get();

        $view = theme_view('loan::loan.list_of_loan_excel', compact('data'));

        return Excel::download(new LoanExport($view), 'List of loan detail -'.Carbon::now().'.xlsx');
    }

    /**Export written off */
    public function export_written_off_loan()
    {
        return Excel::download(new LoanWrittenOffExcelExport, 'List of loan written off-'.Carbon::now().'.xlsx');
    }

    // disbursementList
    public function disbursementList(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $status = 'approved';
        $client_id = $request->client_id;
        $loan_officer_id = $request->loan_officer_id;
        $branch_id = $request->branch_id;
        $payment_types = PaymentType::where('active', 1)->get();
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        $data = Loan::Join('clients', 'clients.id', 'loans.client_id')
            ->leftJoin('client_next_of_kin', 'client_next_of_kin.client_id', 'clients.id')
            ->leftJoin('loan_repayment_schedules', 'loan_repayment_schedules.loan_id', 'loans.id')
            ->leftJoin('loan_products', 'loan_products.id', 'loans.loan_product_id')
            ->Join('branches', 'branches.id', 'loans.branch_id')
            ->leftJoin('users', 'users.id', 'loans.loan_officer_id')
            ->leftJoin('loan_group', 'loan_group.id', 'loans.group_id')
            ->leftJoin('villages', 'villages.village_id', 'clients.village_id')
            ->where('loans.branch_id', Auth::user()->branch_id)
            ->when($client_id, function ($query) use ($client_id) {
                $query->where('loans.client_id', $client_id);
            })
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('loans.loan_officer_id', $loan_officer_id);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where('loans.branch_id', $branch_id);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('loans.status', $status);
            })
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            // ->whereIn('loans.status',['active','closed'])
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,villages.name_kh as villages_name,concat(users.first_name,' ',users.last_name) loan_officer,loans.id,loans.client_id,loans.applied_amount,loans.principal,loans.disbursed_on_date,loans.first_payment_date,loans.expected_maturity_date,loan_products.name loan_product,loans.status,loans.decimals,branches.name branch, SUM(loan_repayment_schedules.principal) total_principal, SUM(loan_repayment_schedules.principal_written_off_derived) principal_written_off_derived, SUM(loan_repayment_schedules.principal_repaid_derived) principal_repaid_derived, SUM(loan_repayment_schedules.interest) total_interest, SUM(loan_repayment_schedules.interest_waived_derived) interest_waived_derived,SUM(loan_repayment_schedules.interest_written_off_derived) interest_written_off_derived,  SUM(loan_repayment_schedules.interest_repaid_derived) interest_repaid_derived,SUM(loan_repayment_schedules.fees) total_fees, SUM(loan_repayment_schedules.fees_waived_derived) fees_waived_derived, SUM(loan_repayment_schedules.fees_written_off_derived) fees_written_off_derived, SUM(loan_repayment_schedules.fees_repaid_derived) fees_repaid_derived,SUM(loan_repayment_schedules.penalties) total_penalties, SUM(loan_repayment_schedules.penalties_waived_derived) penalties_waived_derived, SUM(loan_repayment_schedules.penalties_written_off_derived) penalties_written_off_derived,loan_group.group_name_kh as group_name_kh, SUM(loan_repayment_schedules.penalties_repaid_derived) penalties_repaid_derived,
            concat(client_next_of_kin.first_name,' ',client_next_of_kin.last_name) client_coborrower,
            loans.account_number,clients.client_code,loans.auto_num,loans.expected_first_payment_date,loans.expected_disbursement_date
            ")
            ->orderBy('loans.id', 'DESC')
            ->groupBy('loans.id')
            ->get();
        JavaScript::put([
            'data' => $data,
        ]);

        return theme_view('loan::loan.loan_disbursement', compact('data'));
    }

    // approvalPaymentList
    public function approvalPaymentList(Request $request)
    {
        $perPage = $request->per_page ?: 50;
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
            ->whereHas('loans.loanTransactions', function ($query) {
                $query->where('reversed', 2);
            })
            ->when($is_report_asign, function ($query) use ($is_report_asign, $assignMemberIds) {
                if ($is_report_asign != 1) {
                    $query->whereIn('loans.loan_officer_id', $assignMemberIds);
                }
            })
            ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
            ->distinct()
            ->get();

        $data = LoanTransaction::Join('users', 'users.id', 'loan_transactions.created_by_id')
            ->Join('branches', 'branches.id', 'loan_transactions.branch_id')
            ->Join('loans', 'loans.id', 'loan_transactions.loan_id')
            ->Join('clients', 'clients.id', 'loans.client_id')
            ->where('loan_transactions.reversed', 2)
            ->where('loan_transactions.loan_transaction_type_id', '!=', '8')
            ->where('loans.loan_officer_id', $loan_officer_id)
            ->where('loans.branch_id', Auth::user()->branch_id)
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })

            ->selectRaw("
            loan_transactions.name as transaction_name,
            loans.id as loan_id,
            0 as amount_usd,
            clients.id as client_id,
            loan_transactions.submitted_on AS collect_date,
            loan_transactions.reversed,
            loan_transactions.unpost_transaction as transaction_number,
            loan_transactions.unpost_transaction,
            loan_transactions.created_at,
            loan_transactions.submitted_on,
            CONCAT(users.first_name,' ',users.last_name) AS created_by,
            branches.name as branch_name,
            sum(loan_transactions.amount) AS amount,
            '' AS collected_by,
            fu_checkMissTransactionApproal(loan_transactions.loan_id,loan_transactions.submitted_on) as is_missTran,
            CONCAT(clients.first_name,' ',clients.last_name) AS client_name")
            ->orderBy('loan_transactions.submitted_on', 'asc')

            ->groupBy('loan_transactions.id', 'loan_transactions.submitted_on')
            ->paginate($perPage)
            ->appends($request->input());

        JavaScript::put([
            'data' => $data,
            'users' => $users,
        ]);

        return theme_view('loan::loan.approval_payment', compact('data', 'users'));
    }

    // approvalPaymentList
    public function approvalPaidOffList(Request $request)
    {

        $perPage = $request->per_page ?: 20;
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

        $data = LoanTransaction::Join('journal_entries', 'journal_entries.payment_detail_id', 'loan_transactions.payment_detail_id')
            ->Join('users', 'users.id', 'journal_entries.created_by_id')
            ->Join('branches', 'branches.id', 'loan_transactions.branch_id')
            ->Join('payment_details', 'payment_details.id', 'loan_transactions.payment_detail_id')

            ->Join('loans', 'loans.id', 'journal_entries.reference')
            ->leftJoin('clients', 'clients.id', 'loans.client_id')
            ->leftJoin('users as cc', 'cc.id', 'payment_details.collect_by_id')
            ->where('loan_transactions.reversed', 2)
            ->where('loans.status', 'closed')
            // ->where('loan_transactions.reference','paidoff')
            ->where('journal_entries.reversed', 2)
            ->where('journal_entries.transaction_type', 'Repayment')
            ->where('loan_transactions.loan_transaction_type_id', '!=', '8')
            ->where('loans.branch_id', $branch_id)
            ->where('journal_entries.transaction_type', 'Repayment')
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })

            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('loans.loan_officer_id', $loan_officer_id);
            })

            ->selectRaw("
            DISTINCT(loan_transactions.payment_detail_id) as payment_detail_id,
            loan_transactions.name as transaction_name,
            loans.id as loan_id,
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
            journal_entries.reversed,
            journal_entries.transaction_number,
            loan_transactions.unpost_transaction,
            CONCAT(users.first_name,' ',users.last_name) AS created_by,
            branches.name as branch_name,
            case 
                when loan_transactions.penalties_repaid_derived>0 then 
                    loan_transactions.amount
                else
                    loan_transactions.amount + IFNULL(GetRepaymentPenalty(loans.id,clients.id,DATE_FORMAT(journal_entries.created_at,'%Y-%m-%d')),0)
                end
             AS amount,
            loans.loan_officer_id,
            CONCAT(cc.first_name,' ',cc.last_name) AS collected_by,
            CONCAT(clients.first_name,' ',clients.last_name) AS client_name")
            ->orderBy('journal_entries.id', 'desc')
            ->get();

        $userIds = $data->pluck('loan_officer_id')->unique();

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
            ->where('loans.status', 'closed')
            ->whereHas('loans.loanTransactions', function ($query) {
                $query->where('reversed', 2);
            })
            ->when($is_report_asign, function ($query) use ($is_report_asign, $assignMemberIds) {
                if ($is_report_asign != 1) {
                    $query->whereIn('loans.loan_officer_id', $assignMemberIds);
                }
            })
            ->where('loans.status', 'closed')
            ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
            ->distinct()
            ->get();
        JavaScript::put([
            'data' => $data,
            'users' => $users,
        ]);

        return theme_view('loan::loan.approval_paidoff', compact('data', 'users'));
    }

    // approvalList
    public function approvalList(Request $request)
    {

        $perPage = $request->per_page ?: 50;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $status = 'submitted';
        $client_id = $request->client_id;
        $users = User::where('users.branch_id', auth::user()->branch_id)
            ->join('loans', 'loans.loan_officer_id', 'users.id')
            ->where('loans.status', 'active')
            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
            ->distinct()->get();

        $loan_officer_id = $request->loan_officer_id;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        $data = Loan::Join('clients', 'clients.id', 'loans.client_id')
            ->leftJoin('client_next_of_kin', 'client_next_of_kin.client_id', 'clients.id')
            ->leftJoin('loan_repayment_schedules', 'loan_repayment_schedules.loan_id', 'loans.id')
            ->leftJoin('loan_products', 'loan_products.id', 'loans.loan_product_id')
            ->Join('branches', 'branches.id', 'loans.branch_id')
            ->leftJoin('users', 'users.id', 'loans.loan_officer_id')
            ->leftJoin('loan_group', 'loan_group.id', 'loans.group_id')
            ->leftJoin('villages', 'villages.village_id', 'clients.village_id')
            ->where('loans.branch_id', Auth::user()->branch_id)
            ->when($client_id, function ($query) use ($client_id) {
                $query->where('loans.client_id', $client_id);
            })
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('loans.loan_officer_id', $loan_officer_id);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where('loans.branch_id', $branch_id);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('loans.status', $status);
            })
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            // ->whereIn('loans.status',['active','closed'])
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
            villages.name_kh as villages_name,
            concat(users.first_name,' ',users.last_name) loan_officer,loans.id,loans.client_id,loans.applied_amount,loans.principal,loans.disbursed_on_date,loans.expected_maturity_date,loan_products.name loan_product,loans.status,loans.decimals,branches.name branch, SUM(loan_repayment_schedules.principal) total_principal, SUM(loan_repayment_schedules.principal_written_off_derived) principal_written_off_derived, SUM(loan_repayment_schedules.principal_repaid_derived) principal_repaid_derived, SUM(loan_repayment_schedules.interest) total_interest, SUM(loan_repayment_schedules.interest_waived_derived) interest_waived_derived,SUM(loan_repayment_schedules.interest_written_off_derived) interest_written_off_derived,  SUM(loan_repayment_schedules.interest_repaid_derived) interest_repaid_derived,SUM(loan_repayment_schedules.fees) total_fees, SUM(loan_repayment_schedules.fees_waived_derived) fees_waived_derived, SUM(loan_repayment_schedules.fees_written_off_derived) fees_written_off_derived, SUM(loan_repayment_schedules.fees_repaid_derived) fees_repaid_derived,SUM(loan_repayment_schedules.penalties) total_penalties, SUM(loan_repayment_schedules.penalties_waived_derived) penalties_waived_derived, SUM(loan_repayment_schedules.penalties_written_off_derived) penalties_written_off_derived,loan_group.group_name_kh as group_name_kh, SUM(loan_repayment_schedules.penalties_repaid_derived) penalties_repaid_derived,
            concat(client_next_of_kin.first_name,' ',client_next_of_kin.last_name) client_coborrower,
            loans.account_number,clients.client_code,loans.auto_num
            ")
            ->orderBy('loans.id', 'DESC')
            ->groupBy('loans.id')
            ->get();

        JavaScript::put([
            'data' => $data,
            'users' => $users,
        ]);

        return theme_view('loan::loan.loan_approval', compact('data', 'users', 'loan_officer_id'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('s');
        $status = $request->input('status');
        $client_id = $request->input('client_id');
        $branch_id = $request->input('branch_id', Auth::user()->branch_id);
        $loan_officer_id = Auth::user()->roles[0]->id == 5 ? Auth::user()->id : $request->input('loan_officer_id');
        $branch_id = $request->branch_id;
        if (! empty($request->branch_id)) {
            $branch_id = $request->branch_id;
        } else {
            $branch_id = auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        if (! empty($brArra)) {
            $assignBranchIds = $brArra;
        } else {
            $assignBranchIds[] = $branch_id;
        }

        $perPage = $request->input('per_page', 10);
        $orderBy = $request->input('orderBy', 'loans.id');
        $orderByDir = $request->input('orderByDir', 'DESC');

        $query = Loan::join('clients', 'clients.id', 'loans.client_id')
            ->leftJoin('client_next_of_kin', 'client_next_of_kin.client_id', 'clients.id')
            ->leftJoin('loan_products', 'loan_products.id', 'loans.loan_product_id')
            ->join('branches', 'branches.id', 'loans.branch_id')
            ->join('users', 'users.id', 'loans.loan_officer_id')
            ->leftJoin('loan_group', 'loan_group.id', 'loans.group_id')
            ->leftJoin('villages', 'villages.village_id', 'clients.village_id')
            ->whereIn('loans.branch_id', $assignBranchIds)
            ->whereIn('clients.branch_id', $assignBranchIds)
            ->whereIn('branches.id', $assignBranchIds)
            ->whereIn('users.branch_id', $assignBranchIds)
            ->where('clients.branch_id', $branch_id)
            ->where('loans.branch_id', $branch_id);
        if (! empty($client_id)) {
            $query->where('loans.client_id', $client_id);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('clients.first_name', 'like', "%$search%")
                    ->orWhere('clients.last_name', 'like', "%$search%")
                    ->orWhere('loans.account_number', 'like', "%$search%");
            });
        }

        if (! empty($status)) {
            $query->where('loans.status', $status);
        } else {
            $query->whereIn('loans.status', ['active', 'rejected', 'closed']);
        }

        // Select statement and grouping
        $query->selectRaw("concat(clients.first_name, ' ', clients.last_name) as client,
                villages.name_kh as villages_name,
                concat(users.first_name, ' ', users.last_name) as loan_officer,
                loans.id, loans.client_id, loans.applied_amount,
                loans.principal, loans.disbursed_on_date,
                loans.expected_maturity_date, loan_products.name as loan_product,
                loans.status, loans.decimals, branches.name as branch,
                sum(GetBalAmt(loans.id)) as balAmt,
                concat(client_next_of_kin.first_name, ' ', client_next_of_kin.last_name) as client_coborrower,
                loans.account_number, clients.client_code, loans.auto_num, loans.group_id, clients.photo, clients.gis_code")
            ->orderBy($request->input('orderBy', 'loans.id'), $request->input('orderByDir', 'DESC'))
            ->groupBy('loans.id');

        // Paginate results
        $data = $query->paginate($perPage)->appends($request->except('page'));

        return theme_view('loan::loan.index', compact('data'));
    }

    public function written_off(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $status = $request->status;
        $client_id = $request->client_id;
        $loan_officer_id = $request->loan_officer_id;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        $data = Loan::leftJoin('clients', 'clients.id', 'loans.client_id')
            ->leftJoin('loan_repayment_schedules', 'loan_repayment_schedules.loan_id', 'loans.id')
            ->leftJoin('loan_products', 'loan_products.id', 'loans.loan_product_id')
            ->leftJoin('branches', 'branches.id', 'loans.branch_id')
            ->leftJoin('users', 'users.id', 'loans.loan_officer_id')
            ->leftJoin('villages', 'villages.village_id', 'clients.village_id')
            ->when($client_id, function ($query) use ($client_id) {
                $query->where('loans.client_id', $client_id);
            })
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('loans.loan_officer_id', $loan_officer_id);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where('loans.branch_id', $branch_id);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('loan_products.name', 'like', "%$search%");
                $query->orWhere('clients.first_name', 'like', "%$search%");
                $query->orWhere('clients.last_name', 'like', "%$search%");
                $query->orWhere('loans.id', 'like', "%$search%");
                $query->orWhere('loans.account_number', 'like', "%$search%");
                $query->orWhere('loans.external_id', 'like', "%$search%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('loans.status', $status);
            })
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->where('loans.status', 'written_off')
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,GetEndingBalanceWrittenOff(loans.id) as writtenoff_balance,villages.name_kh as villages_name,concat(users.first_name,' ',users.last_name) loan_officer,loans.id,loans.client_id,loans.applied_amount,loans.principal,loans.disbursed_on_date,loans.expected_maturity_date,loan_products.name loan_product,loans.status,loans.decimals,branches.name branch, SUM(loan_repayment_schedules.principal) total_principal, SUM(loan_repayment_schedules.principal_written_off_derived) principal_written_off_derived, SUM(loan_repayment_schedules.principal_repaid_derived) principal_repaid_derived, SUM(loan_repayment_schedules.interest) total_interest, SUM(loan_repayment_schedules.interest_waived_derived) interest_waived_derived,SUM(loan_repayment_schedules.interest_written_off_derived) interest_written_off_derived,  SUM(loan_repayment_schedules.interest_repaid_derived) interest_repaid_derived,SUM(loan_repayment_schedules.fees) total_fees, SUM(loan_repayment_schedules.fees_waived_derived) fees_waived_derived, SUM(loan_repayment_schedules.fees_written_off_derived) fees_written_off_derived, SUM(loan_repayment_schedules.fees_repaid_derived) fees_repaid_derived,SUM(loan_repayment_schedules.penalties) total_penalties, SUM(loan_repayment_schedules.penalties_waived_derived) penalties_waived_derived, SUM(loan_repayment_schedules.penalties_written_off_derived) penalties_written_off_derived, SUM(loan_repayment_schedules.penalties_repaid_derived) penalties_repaid_derived")
            ->orderBy('loans.id', 'DESC')
            ->groupBy('loans.id')
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('loan::loan_written_off.index', compact('data'));
    }

    public function application(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $status = $request->status;
        $client_id = $request->client_id;
        $loan_officer_id = $request->loan_officer_id;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        $data = LoanApplication::leftJoin('clients', 'clients.id', 'loan_applications.client_id')
            ->leftJoin('loan_products', 'loan_products.id', 'loan_applications.loan_product_id')
            ->leftJoin('branches', 'branches.id', 'loan_applications.branch_id')
            ->leftJoin('users', 'users.id', 'loan_applications.created_by_id')
            ->when($status, function ($query) use ($status) {
                $query->where('loan_applications.status', $status);
            })->when($client_id, function ($query) use ($client_id) {
                $query->where('loan_applications.client_id', $client_id);
            })->when($branch_id, function ($query) use ($branch_id) {
                $query->where('loan_applications.branch_id', $branch_id);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('loan_products.name', 'like', "%$search%");
                $query->orWhere('clients.first_name', 'like', "%$search%");
                $query->orWhere('clients.last_name', 'like', "%$search%");
                $query->orWhere('loan_applications.id', 'like', "%$search%");
            })
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,concat(users.first_name,' ',users.last_name) created_by,loan_applications.id,loan_applications.client_id,loan_products.name loan_product,loan_applications.status,loan_applications.loan_id,branches.name branch,loan_applications.amount,loan_applications.created_at")
            ->groupBy('loan_applications.id')
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('loan::application.index', compact('data'));
    }

    public function get_loans(Request $request)
    {

        $status = $request->status;
        $client_id = $request->client_id;
        $loan_officer_id = $request->loan_officer_id;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        $query = DB::table('loans')
            ->Join('clients', 'clients.id', 'loans.client_id')
            ->leftJoin('loan_repayment_schedules', 'loan_repayment_schedules.loan_id', 'loans.id')
            ->leftJoin('loan_products', 'loan_products.id', 'loans.loan_product_id')
            ->leftJoin('branches', 'branches.id', 'loans.branch_id')
            ->leftJoin('users', 'users.id', 'loans.loan_officer_id')
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
            concat(users.first_name,' ',users.last_name) loan_officer,loans.id,
            loans.client_id,loans.applied_amount,loans.principal,
            loans.disbursed_on_date,loans.expected_maturity_date,
            loan_products.name loan_product,loans.status,loans.decimals,branches.name branch, 
            SUM(loan_repayment_schedules.principal) total_principal, 
            SUM(loan_repayment_schedules.principal_written_off_derived) principal_written_off_derived, 
            SUM(loan_repayment_schedules.principal_repaid_derived) principal_repaid_derived, 
            SUM(loan_repayment_schedules.interest) total_interest, 
            SUM(loan_repayment_schedules.interest_waived_derived) interest_waived_derived,
            SUM(loan_repayment_schedules.interest_written_off_derived) interest_written_off_derived,  
            SUM(loan_repayment_schedules.interest_repaid_derived) interest_repaid_derived,
            SUM(loan_repayment_schedules.fees) total_fees,
            SUM(loan_repayment_schedules.fees_waived_derived) fees_waived_derived, 
            SUM(loan_repayment_schedules.fees_written_off_derived) fees_written_off_derived, 
            SUM(loan_repayment_schedules.fees_repaid_derived) fees_repaid_derived,
            SUM(loan_repayment_schedules.penalties) total_penalties, 
            SUM(loan_repayment_schedules.penalties_waived_derived) penalties_waived_derived, 
            SUM(loan_repayment_schedules.penalties_written_off_derived) penalties_written_off_derived, 
            SUM(loan_repayment_schedules.penalties_repaid_derived) penalties_repaid_derived")
            ->when($status, function ($query) use ($status) {
                $query->where('loans.status', $status);
            })->when($client_id, function ($query) use ($client_id) {
                $query->where('loans.client_id', $client_id);
            })->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('loans.loan_officer_id', $loan_officer_id);
            })->when($branch_id, function ($query) use ($branch_id) {
                $query->where('loans.branch_id', $branch_id);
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
        })
            // ->editColumn('balance', function ($data) {
            //     return number_format(($data->total_principal - $data->principal_repaid_derived - $data->principal_written_off_derived) + ($data->total_interest - $data->interest_repaid_derived - $data->interest_written_off_derived - $data->interest_waived_derived) + ($data->total_fees - $data->fees_repaid_derived - $data->fees_written_off_derived - $data->fees_waived_derived) + ($data->total_penalties - $data->penalties_repaid_derived - $data->penalties_written_off_derived - $data->penalties_waived_derived), $data->decimals);
            // })
            ->editColumn('status', function ($data) {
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

                $action = '<a href="'.url('loan/'.$data->id.'/show').'" class="btn btn-primary btn-xs">Detail</a>';

                return $action;
            })->editColumn('id', function ($data) {
                return '<a href="'.url('loan/'.$data->id.'/show').'" class="">'.$data->id.'</a>';
            })->rawColumns(['id', 'client', 'action', 'status'])->make(true);
    }

    public function get_loancycle($client_id)
    {

        $cycle = DB::table('loans')
            ->where('loans.client_id', $client_id)
            ->whereNotIN('status', ['rejected'])
            ->count();

        $loan_close = DB::table('loans')
            ->where('loans.client_id', $client_id)
            ->where('status', 'active')
            ->count();

        return ['is_cycle' => $cycle + 1, 'is_closed' => $loan_close];
    }

    public function getTotalRequiredToClose($id, $client_id)
    {

        $loan = loan::selectRaw('GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding,GetBalanceWrittenOff(loans.id) as total_writtenoff')
            ->where('client_id', $client_id)
            ->where('status', 'active')
            ->first();

        return ['total_outstanding' => $loan->total_outstanding, 'total_writtenoff' => number_format($loan->total_writtenoff, 2)];
    }

    public function getTotalRequiredToClose_detail($id, $client_id)
    {

        $loan = DB::select(
            "
            SELECT 
                l.id,
                CONCAT(u.first_name,' ',u.last_name) AS loan_offer,
                `GetBalAmt`(`l`.`id`) AS `BalAmt`,
                `GetIntAmt`(`l`.`id`) AS `IntBalAmt`,
                `GetPenAmt`(`l`.`id`) AS `PenBalAmt`,
                `GetChangBalAmt`(`l`.`id`) AS `ChangBalAmt`,
                (`GetBalAmt`(`l`.`id`) + `GetIntAmt`(`l`.`id`) + `GetPenAmt`(`l`.`id`) + `GetChangBalAmt`(`l`.`id`)) AS total_outstanding
                FROM loans l
            INNER JOIN users u ON u.id = l.loan_officer_id
            where l.client_id=".$client_id." and l.status='active'"
        );

        $data = [
            'principal' => number_format($loan[0]->BalAmt, 2),
            'fees' => number_format($loan[0]->ChangBalAmt, 2),
            'loan_officer' => $loan[0]->loan_offer,
            'interest' => number_format($loan[0]->IntBalAmt, 2),
            'penalties' => number_format($loan[0]->PenBalAmt, 2),
            'total_outstanding' => $loan[0]->total_outstanding,
            'loan_id' => $loan[0]->id,
        ];

        return $data;
    }

    public function getAmountDue($id, $client_id)
    {
        $loan = loan::where('client_id', $client_id)->where('status', 'active')->first();

        $loan_officer = $loan->loan_officer_id;
        $repayment = loan::selectRaw('GetTotalPaidDue('.$loan->id.",'".date('Y-m-d', strtotime(Now()))."') as total_due,GetEndingBalanceWrittenOff(".$loan->id.') as total_written_off_amt')->where('client_id', $client_id)->first();

        return ['total_due' => number_format($repayment->total_due, 2), 'total_written_off_amt' => number_format($repayment->total_written_off_amt, 2), 'loan_officer' => $loan_officer];
    }

    public function get_applications(Request $request)
    {

        $status = $request->status;
        $client_id = $request->client_id;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        $query = DB::table('loan_applications')
            ->leftJoin('clients', 'clients.id', 'loan_applications.client_id')
            ->leftJoin('loan_products', 'loan_products.id', 'loan_applications.loan_product_id')
            ->leftJoin('branches', 'branches.id', 'loan_applications.branch_id')
            ->leftJoin('users', 'users.id', 'loan_applications.created_by_id')
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,concat(users.first_name,' ',users.last_name) created_by,loan_applications.id,loan_applications.client_id,loan_products.name loan_product,loan_applications.status,loan_applications.loan_id,branches.name branch,loan_applications.amount,loan_applications.created_at")
            ->when($status, function ($query) use ($status) {
                $query->where('loan_applications.status', $status);
            })->when($client_id, function ($query) use ($client_id) {
                $query->where('loan_applications.client_id', $client_id);
            })->when($branch_id, function ($query) use ($branch_id) {
                $query->where('loan_applications.branch_id', $branch_id);
            });

        return DataTables::of($query)->editColumn('client', function ($data) {
            return '<a href="'.url('client/'.$data->client_id.'/show').'">'.$data->client.'</a>';
        })->editColumn('amount', function ($data) {
            return number_format($data->amount, 2);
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
                return '<span class="label label-success">'.trans_choice('loan::general.approved', 1).'</span>';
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
        })->editColumn('action', function ($data) {

            $action = '<a href="'.url('loan/application/'.$data->id.'/show').'" class="btn btn-info">'.trans_choice('general.detail', 2).'</a>';

            return $action;
        })->editColumn('id', function ($data) {
            return '<a href="'.url('loan/application/'.$data->id.'/show').'" class="">'.$data->id.'</a>';
        })->rawColumns(['id', 'client', 'action', 'status'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {

        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), 'id')->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy('id', 'desc')->get();
        $loan_products = LoanProduct::with('charges')->with('charges.charge')->where('active', 1)->where('use_app', null)->where('branch_id', Auth::user()->branch_id)->orderBy('name', 'ASC')->get();
        $funds = Fund::all();
        $loan_purposes = LoanPurpose::get();
        // $users = User::where('branch_id',Auth::user()->branch_id)->get();
        $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn ($user) => $user->roles->whereIn('name', ['Credit Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];

        foreach ($user as $row) {
            $d = [
                'full_name' => $row->first_name.' '.$row->last_name,
                'id' => $row->id,
            ];
            array_push($users, $d);
        }

        $term_loan_type = DB::table('term_loan_type')->where('default', 1)->get();
        $repayment_frequency_types = DB::table('repayment_frequency_type')->where('flag', 1)->orderBy('orders', 'asc')->get();
        $LoanGroup = LoanGroup::select('group_name_kh as name', 'id')->where('branch_id', Auth::user()->branch_id)->get();
        $custom_fields = CustomField::where('branch_id', Auth::user()->branch_id)
            ->where('category', 'add_loan')->where('active', 1)->get();
        $product_type = DB::table('product_type')->get();
        $currencies = Currency::orderBy('name')->get();

        JavaScript::put([
            'clients' => $clients,
            'loan_products' => $loan_products,
            'loan_charges' => LoanCharge::get(),
            'funds' => $funds,
            'loan_purposes' => $loan_purposes,
            'users' => $users,
            'LoanGroup' => $LoanGroup,
            'term_loan_type' => $term_loan_type,
            'currencies' => $currencies,
            'repayment_frequency_types' => $repayment_frequency_types,
            'product_type' => $product_type,
        ]);

        return theme_view('loan::delivery.create', compact('term_loan_type', 'product_type', 'repayment_frequency_types', 'currencies', 'clients', 'loan_products', 'funds', 'loan_purposes', 'users', 'custom_fields'));
    }

    /**
     * Stock a new group referance
     */
    public function get_group_referance()
    {
        $LoanGroup = LoanGroup::where('branch_id', Auth::user()->branch_id)->max('id');

        return sprintf("%'.04d", $LoanGroup + 1);
    }

    /**Stock add new group */
    public function addGroup(Request $request)
    {

        $loanGroup = new LoanGroup;
        $loanGroup->group_name_en = $request->group_name_en;
        $loanGroup->group_name_kh = $request->group_name_kh;
        $loanGroup->branch_id = Auth::user()->branch_id;
        $loanGroup->save();
    }

    public function getGroupName()
    {
        $loanGroup = LoanGroup::where('branch_id', Auth::user()->branch_id)->select('group_name_kh as name', 'id')->get();

        return $loanGroup;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {

        $request->applied_amount = preg_replace('/[ ,]+/', '', trim($request->applied_amount));
        if ($request->client_type == 'group') {
            $request->validate([
                'fund_id' => ['required'],
                'loan_product_id' => ['required'],
                'client_id_group' => ['required'],
                'applied_amount' => ['required'],
                'loan_term' => ['required', 'numeric'],
                'repayment_frequency' => ['required', 'numeric'],
                'repayment_frequency_type' => ['required'],
                'interest_rate' => ['required', 'numeric'],
                'expected_disbursement_date' => ['required', 'date'],
                'loan_officer_id' => ['required'],
                'principal_frequency' => ['required'],
                'expected_first_payment_date' => ['required', 'date'],
            ]);
        } else {
            $request->validate([
                'fund_id' => ['required'],
                'loan_product_id' => ['required'],
                'client_id' => ['required'],
                'applied_amount' => ['required'],
                'loan_term' => ['required', 'numeric'],
                'repayment_frequency' => ['required', 'numeric'],
                'repayment_frequency_type' => ['required'],
                'interest_rate' => ['required', 'numeric'],
                'expected_disbursement_date' => ['required', 'date'],
                'loan_officer_id' => ['required'],

                'principal_frequency' => ['required'],
                'expected_first_payment_date' => ['required', 'date'],
            ]);
        }

        if ($request->client_type == 'group') {

            $loanGroup = new LoanGroup;
            $loanGroup->group_name_en = 'Group Number';
            $loanGroup->group_name_kh = 'ក្រុមទី';
            $loanGroup->branch_id = Auth::user()->branch_id;
            $loanGroup->save();

            $client_id_array = [];
            $client_id_array = explode(',', $request->client_id_group);
            foreach ($client_id_array as $key => $value) {
                $loan_product = LoanProduct::find($request->loan_product_id);
                $client = Client::find($value);

                $cycle = DB::table('loans')
                    ->where('loans.client_id', $value)
                    ->whereNotIN('status', ['pending', 'rejected'])
                    ->count();

                $product_cycle = Loan::where('loan_product_id', $request->loan_product_id)->count();
                $loan = new Loan;
                $loan->currency_id = $loan_product->currency_id;
                $loan->loan_product_id = $loan_product->id;
                $loan->client_id = $client->id;
                if ($loan_product->currency_id == 1) {
                    $loan->decimals = 2;
                }

                if ($request->loan_purpose_id == '' || $request->loan_purpose_id == null) {
                    $request->loan_purpose_id = 1;
                }
                $loan->branch_id = $client->branch_id;
                $loan->loan_transaction_processing_strategy_id = $loan_product->loan_transaction_processing_strategy_id;
                $loan->loan_purpose_id = $request->loan_purpose_id;
                $loan->loan_officer_id = $request->loan_officer_id;
                $loan->expected_disbursement_date = $request->expected_disbursement_date;
                $loan->expected_first_payment_date = $request->expected_first_payment_date;
                $loan->second_payment_date = $request->second_payment_date;
                $loan->fund_id = $request->fund_id;
                $loan->product_cycle = $product_cycle + 1;
                $loan->group_id = $request->group_code;
                $loan->cycle = $cycle + 1;
                $loan->principal_frequency = $request->principal_frequency;
                $loan->second_payment_date = $request->second_payment_date;
                $loan->created_by_id = Auth::id();
                $loan->applied_amount = $request->applied_amount;

                if ($loan->repayment_frequency > 1 && $request->repayment_frequency == 'weeks') {
                    $loan->loan_term = $request->loan_term * $loan->repayment_frequency;
                } else {
                    $loan->loan_term = $request->loan_term;
                }

                $loan->repayment_frequency = $request->repayment_frequency;
                $loan->repayment_frequency_type = $request->repayment_frequency_type;
                if ($loan->repayment_frequency == '1' && $request->repayment_frequency_type == 'weeks') {
                    $loan->interest_rate = $request->interest_rate * 4;
                } elseif ($loan->repayment_frequency == '2' && $request->repayment_frequency_type == 'weeks') {
                    $loan->interest_rate = $request->interest_rate * 2;
                } elseif ($loan->repayment_frequency == '1' && $request->repayment_frequency_type == 'days') {
                    $loan->interest_rate = $request->interest_rate * 30;
                } else {
                    $loan->interest_rate = $request->interest_rate;
                }

                $loan->interest_rate_type = $loan_product->interest_rate_type;
                $loan->grace_on_principal_paid = $loan_product->grace_on_principal_paid;
                $loan->grace_on_interest_paid = $loan_product->grace_on_interest_paid;
                $loan->grace_on_interest_charged = $loan_product->grace_on_interest_charged;
                $loan->interest_methodology = $loan_product->interest_methodology;
                $loan->amortization_method = $loan_product->amortization_method;
                $loan->auto_disburse = $loan_product->auto_disburse;
                $loan->submitted_on_date = date('Y-m-d');
                if ($loan_product->product_type == 'Semi-Balloon') {
                    $loan->principal_frequency = 6;
                }

                $loan->submitted_by_user_id = Auth::id();
                $loan->save();
                // save charges
                if (! empty($request->charges)) {
                    foreach ($request->charges as $key => $value) {
                        $loan_charge = LoanCharge::find($key);

                        $loan_linked_charge = new LoanLinkedCharge;
                        $loan_linked_charge->loan_id = $loan->id;
                        $loan_linked_charge->name = $loan_charge->name;
                        $loan_linked_charge->loan_charge_id = $key;

                        if ($loan_charge->allow_override == 1) {
                            $loan_linked_charge->amount = $value;
                        } else {
                            $loan_linked_charge->amount = $loan_charge->amount;
                        }
                        $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
                        $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
                        $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
                        if ($loan_charge->type == 'fix amount') {
                            $loan_linked_charge->type = 'fix amount';
                        } else {
                            $loan_linked_charge->type = 'percentage';
                        }

                        $loan_linked_charge->is_calu_principal = $loan_charge->is_calu_principal;
                        $loan_linked_charge->save();
                    }
                }

                $loan_history = new LoanHistory;
                $loan_history->loan_id = $loan->id;
                $loan_history->created_by_id = Auth::id();
                $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
                $loan_history->action = 'Loan Created';
                $loan_history->save();
                $loan_officer_history = new LoanOfficerHistory;
                $loan_officer_history->loan_id = $loan->id;
                $loan_officer_history->created_by_id = Auth::id();
                $loan_officer_history->loan_officer_id = $request->loan_officer_id;
                $loan_officer_history->start_date = date('Y-m-d');
                $loan_officer_history->save();

                // save contract
                $contract_no = LoanContract::where('contract_type_id', 1)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
                $contract = new LoanContract;
                $contract->contract_type_id = 1;
                $contract->contract_no = $contract_no + 1;
                $contract->name = 'កិច្ចសន្យាកម្ចីបរិភោគ';
                $contract->branch_id = $client->branch_id;
                $contract->created_by_id = Auth::id();
                $contract->client_id = $client->id;
                $contract->loan_id = $loan->id;
                $contract->loan_product_id = $loan_product->id;
                $contract->status = 1;
                $contract->save();

                $contract_no = LoanContract::where('contract_type_id', 2)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
                $contract = new LoanContract;
                $contract->contract_type_id = 2;
                $contract->name = 'កិច្ចសន្យាដាក់បញ្ចាំ';
                $contract->branch_id = $client->branch_id;
                $contract->contract_no = $contract_no + 1;
                $contract->created_by_id = Auth::id();
                $contract->client_id = $client->id;
                $contract->loan_id = $loan->id;
                $contract->loan_product_id = $loan_product->id;
                $contract->status = 1;
                $contract->save();

                custom_fields_save_form('add_loan', $request, $loan->id);
                DB::table('custom_fields_meta')
                    ->where('parent_id', $loan->id)
                    ->update(['branch_id' => $client->branch_id]);

                activity()->on($loan)
                    ->withProperties(['id' => $loan->id])
                    ->log('Create Loan');
                // fire loan status changed event
                event(new LoanStatusChanged($loan));
            }
            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

            return redirect('loan/approval');
        } else {

            $loan_product = LoanProduct::find($request->loan_product_id);
            $client = Client::find($request->client_id);
            $product_cycle = Loan::where('loan_product_id', $request->loan_product_id)->count();
            $loan = new Loan;
            $loan->currency_id = $loan_product->currency_id;
            $loan->loan_product_id = $loan_product->id;
            $loan->client_id = $client->id;
            if ($loan_product->currency_id == 1) {
                $loan->decimals = 2;
            }
            if ($request->loan_purpose_id == '' || $request->loan_purpose_id == null) {
                $request->loan_purpose_id = 1;
            }
            $loan->branch_id = $client->branch_id;
            $loan->loan_transaction_processing_strategy_id = $loan_product->loan_transaction_processing_strategy_id;
            $loan->loan_purpose_id = $request->loan_purpose_id;
            $loan->loan_officer_id = $request->loan_officer_id;
            $loan->expected_disbursement_date = $request->expected_disbursement_date;
            $loan->second_payment_date = $request->second_payment_date;

            $loan->expected_first_payment_date = $request->expected_first_payment_date;
            $loan->fund_id = $request->fund_id;
            $loan->product_cycle = $product_cycle + 1;
            $loan->auto_num = get_loan_num(Auth::user()->branch_id);
            $loan->cycle = $request->cycle;
            $loan->principal_frequency = $request->principal_frequency;

            $loan->created_by_id = Auth::id();
            $loan->applied_amount = $request->applied_amount;
            if ($loan->repayment_frequency > 1 && $request->repayment_frequency == 'weeks') {
                $loan->loan_term = $request->loan_term * $loan->repayment_frequency;
            } else {
                $loan->loan_term = $request->loan_term;
            }

            $loan->repayment_frequency = $request->repayment_frequency;
            $loan->repayment_frequency_type = $request->repayment_frequency_type;
            if ($loan->repayment_frequency == '1' && $request->repayment_frequency_type == 'weeks') {
                $loan->interest_rate = $request->interest_rate * 4;
            } elseif ($loan->repayment_frequency == '2' && $request->repayment_frequency_type == 'weeks') {
                $loan->interest_rate = $request->interest_rate * 2;
            } elseif ($loan->repayment_frequency == '1' && $request->repayment_frequency_type == 'days') {
                $loan->interest_rate = $request->interest_rate * 30;
            } else {
                $loan->interest_rate = $request->interest_rate;
            }
            if ($loan_product->product_type == 'Semi-Balloon') {
                $loan->principal_frequency = 6;
            }
            // $loan->interest_rate = $request->interest_rate;
            $loan->interest_rate_type = $loan_product->interest_rate_type;
            $loan->grace_on_principal_paid = $loan_product->grace_on_principal_paid;
            $loan->grace_on_interest_paid = $loan_product->grace_on_interest_paid;
            $loan->grace_on_interest_charged = $loan_product->grace_on_interest_charged;
            $loan->interest_methodology = $loan_product->interest_methodology;
            $loan->amortization_method = $loan_product->amortization_method;
            $loan->auto_disburse = $loan_product->auto_disburse;
            $loan->submitted_on_date = date('Y-m-d');
            $loan->submitted_by_user_id = Auth::id();

            $loan->save();
            // save charges
            if (! empty($request->charges)) {
                foreach ($request->charges as $key => $value) {
                    $loan_charge = LoanCharge::find($key);

                    $loan_linked_charge = new LoanLinkedCharge;
                    $loan_linked_charge->loan_id = $loan->id;
                    $loan_linked_charge->name = $loan_charge->name;
                    $loan_linked_charge->loan_charge_id = $key;

                    if ($loan_charge->allow_override == 1) {
                        $loan_linked_charge->amount = $value;
                    } else {
                        $loan_linked_charge->amount = $loan_charge->amount;
                    }
                    $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
                    $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
                    $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
                    if ($loan_charge->type == 'fix amount') {
                        $loan_linked_charge->type = 'fix amount';
                    } else {
                        $loan_linked_charge->type = 'percentage';
                    }

                    $loan_linked_charge->is_calu_principal = $loan_charge->is_calu_principal;
                    $loan_linked_charge->save();
                }
            }
            $loan_history = new LoanHistory;
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
            $loan_history->action = 'Loan Created';
            $loan_history->save();
            $loan_officer_history = new LoanOfficerHistory;
            $loan_officer_history->loan_id = $loan->id;
            $loan_officer_history->created_by_id = Auth::id();
            $loan_officer_history->loan_officer_id = $request->loan_officer_id;
            $loan_officer_history->start_date = date('Y-m-d');
            $loan_officer_history->save();
            // save contract
            $contract_no = LoanContract::where('contract_type_id', 1)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
            $contract = new LoanContract;
            $contract->contract_type_id = 1;
            $contract->contract_no = $contract_no + 1;
            $contract->name = 'កិច្ចសន្យាកម្ចីបរិភោគ';
            $contract->branch_id = $client->branch_id;
            $contract->created_by_id = Auth::id();
            $contract->client_id = $client->id;
            $contract->loan_id = $loan->id;
            $contract->loan_product_id = $loan_product->id;
            $contract->status = 1;
            $contract->save();

            $contract_no = LoanContract::where('contract_type_id', 2)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
            $contract = new LoanContract;
            $contract->contract_type_id = 2;
            $contract->name = 'កិច្ចសន្យាដាក់បញ្ចាំ';
            $contract->branch_id = $client->branch_id;
            $contract->contract_no = $contract_no + 1;
            $contract->created_by_id = Auth::id();
            $contract->client_id = $client->id;
            $contract->loan_id = $loan->id;
            $contract->loan_product_id = $loan_product->id;
            $contract->status = 1;
            $contract->save();

            custom_fields_save_form('add_loan', $request, $loan->id);
            DB::table('custom_fields_meta')
                ->where('parent_id', $loan->id)
                ->update(['branch_id' => $client->branch_id]);

            activity()->on($loan)
                ->withProperties(['id' => $loan->id])
                ->log('Create Loan');
            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
            // fire loan status changed event
            event(new LoanStatusChanged($loan));

            return redirect('loan/'.$loan->id.'/show');
        }
    }

    public function upload_qrcode(Request $request)
    {
        // $branches = Branch::where('id',auth::user()->branch_id)->get();
        $qrcode = QrCodeBank::where('branch_id', auth::user()->branch_id)->first();

        if (! empty($qrcode)) {
            return theme_view('loan::loan_file.uploadedit', compact('qrcode'));
        } else {
            return theme_view('loan::loan_file.uploadcreate');
        }
    }

    public function storeqrcode(Request $request)
    {

        $qrcode = new QrCodeBank;
        $qrcode->created_by_id = Auth::id();
        $qrcode->branch_id = auth::user()->branch_id;
        $qrcode->name_kh = $request->name_kh;
        $qrcode->name_en = $request->name_en;
        $qrcode->account_kh = $request->account_kh;
        $qrcode->account_en = $request->account_en;
        if ($request->hasFile('qr_kh')) {

            $file = $request->qr_kh;
            $file_name = $file->getClientOriginalName();
            $file->move(public_path('uploads'), $file_name);
            $qrcode->qr_kh = basename($file_name);
        }
        if ($request->hasFile('qr_en')) {
            $file = $request->qr_en;
            $file_name = $file->getClientOriginalName();
            $file->move(public_path('uploads'), $file_name);
            $qrcode->qr_en = basename($file_name);
        }
        $qrcode->save();
        activity()->on($qrcode)
            ->withProperties(['id' => $qrcode->id])
            ->log('Create QR Code');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/upload_qrcode');
    }

    public function updateqrcode(Request $request, $id)
    {

        $qrcode = QrCodeBank::find($id);
        $qrcode->created_by_id = Auth::id();
        $qrcode->branch_id = auth::user()->branch_id;
        $qrcode->name_kh = $request->name_kh;
        $qrcode->name_en = $request->name_en;
        $qrcode->account_kh = $request->account_kh;
        $qrcode->account_en = $request->account_en;

        if ($request->hasFile('qr_kh')) {

            $file = $request->qr_kh;
            $file_name = $file->getClientOriginalName();
            $file->move(public_path('uploads'), $file_name);
            $qrcode->qr_kh = basename($file_name);
        }
        if ($request->hasFile('qr_en')) {
            $file = $request->qr_en;
            $file_name = $file->getClientOriginalName();
            $file->move(public_path('uploads'), $file_name);
            $qrcode->qr_en = basename($file_name);
        }
        $qrcode->save();
        activity()->on($qrcode)
            ->withProperties(['id' => $qrcode->id])
            ->log('Create QR Code');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/upload_qrcode');
    }

    /**
     * Store a newly created resource in storate.
     *
     * @return Respone
     */
    public function restructure_loan(Request $request, $id)
    {
        $loans = loan::find($id);
        $clients = Client::where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy('id', 'desc')->get();
        $loan_products = LoanProduct::with('charges')->with('charges.charge')->where('active', 1)->where('branch_id', Auth::user()->branch_id)->get();
        $funds = Fund::all();
        $loan_purposes = LoanPurpose::where('branch_id', Auth::user()->branch_id)->get();
        $users = User::where('branch_id', Auth::user()->branch_id)->get();
        $total_toclose = LoanController::getTotalRequiredToClose($id, $loans->client_id);

        $custom_fields = CustomField::where('branch_id', Auth::user()->branch_id)
            ->where('category', 'add_loan')->where('active', 1)->get();

        JavaScript::put([
            'clients' => $clients,
            'loan_products' => $loan_products,
            'loan_charges' => LoanCharge::get(),
            'funds' => $funds,
            'loan_purposes' => $loan_purposes,
            'users' => $users,

        ]);

        return theme_view('loan::loan_restructure.create', compact('loans', 'clients', 'total_toclose', 'loan_products', 'funds', 'loan_purposes', 'users', 'custom_fields'));
    }

    public function client_assets(Request $request, $id)
    {
        foreach ($request->clients_asset_types as $key => $value) {
            if ($request->clients_asset_types[$key] != '' || $request->units[$key] != '' || $request->qty_units[$key] != '' || $request->price_in_units[$key] != '' || $request->total_price[$key] != '') {

                $ClientsAssets = ClientsAssets::where('clients_asset_types_id', $key);
                if ($ClientsAssets->count() > 0) {

                    $ClientsAssets = $ClientsAssets->first();
                    $ClientsAssets->loan_id = $id;
                    $ClientsAssets->clients_asset_types = @$request->clients_asset_types[$key];
                    $ClientsAssets->clients_asset_types_id = @$key;
                    $ClientsAssets->units = @$request->units[$key];
                    $ClientsAssets->qty_units = @$request->qty_units[$key];
                    $ClientsAssets->price_in_units = @$request->price_in_units[$key];
                    $ClientsAssets->total_price = @$request->total_price[$key];
                    $ClientsAssets->branch_id = auth::user()->branch_id;
                    $ClientsAssets->created_at = date('Y-m-d');
                    $ClientsAssets->notes = @$request->notes[$key];
                    $ClientsAssets->save();
                } else {

                    $ClientsAssets = new ClientsAssets;
                    $ClientsAssets->loan_id = $id;
                    $ClientsAssets->clients_asset_types_id = $key;
                    $ClientsAssets->clients_asset_types = @$request->clients_asset_types[$key];
                    $ClientsAssets->units = @$request->units[$key];
                    $ClientsAssets->qty_units = @$request->qty_units[$key];
                    $ClientsAssets->price_in_units = @$request->price_in_units[$key];
                    $ClientsAssets->total_price = @$request->total_price[$key];
                    $ClientsAssets->branch_id = auth::user()->branch_id;
                    $ClientsAssets->notes = @$request->notes[$key];
                    $ClientsAssets->created_at = date('Y-m-d');
                    $ClientsAssets->save();
                }
            }
        }

        return redirect('loan/'.$id.'/show');
    }

    public function cash_flow(Request $request, $id)
    {

        foreach ($request->jobs_title as $key => $value) {
            if ($request->jobs_title[$key] != '' || $request->units[$key] != '' || $request->total_price[$key] != '' || $request->notes[$key] != '') {

                $ClientsCashFlow = ClientsCashFlow::where('jobs_title_id', $key);
                if ($ClientsCashFlow->count() > 0) {

                    $ClientsCashFlow = $ClientsCashFlow->first();
                    $ClientsCashFlow->loan_id = $id;
                    $ClientsCashFlow->jobs_title = $request->jobs_title[$key];
                    $ClientsCashFlow->jobs_title_id = $key;
                    $ClientsCashFlow->units = $request->units[$key];
                    $ClientsCashFlow->total_price = $request->total_price[$key];
                    $ClientsCashFlow->branch_id = auth::user()->branch_id;
                    $ClientsCashFlow->created_at = date('Y-m-d');
                    $ClientsCashFlow->notes = $request->notes[$key];
                    $ClientsCashFlow->save();
                } else {

                    $ClientsCashFlow = new ClientsCashFlow;
                    $ClientsCashFlow->loan_id = $id;
                    $ClientsCashFlow->jobs_title = $request->jobs_title[$key];
                    $ClientsCashFlow->jobs_title_id = $key;
                    $ClientsCashFlow->units = $request->units[$key];
                    $ClientsCashFlow->total_price = $request->total_price[$key];
                    $ClientsCashFlow->branch_id = auth::user()->branch_id;
                    $ClientsCashFlow->created_at = date('Y-m-d');
                    $ClientsCashFlow->notes = $request->notes[$key];
                    $ClientsCashFlow->save();
                }
            }
        }

        return redirect('loan/'.$id.'/show');
    }

    public function client_exspance(Request $request, $id)
    {
        foreach ($request->exspance_title as $key => $value) {
            if ($request->exspance_title[$key] != '' || $request->units[$key] != '' || $request->total_price[$key] != '') {

                $ClientsAssets_Expenses = ClientsExpenses::where('exspance_title_id', $key);
                if ($ClientsAssets_Expenses->count() > 0) {

                    $ClientsAssets_Expenses = $ClientsAssets_Expenses->first();
                    $ClientsAssets_Expenses->loan_id = $id;
                    $ClientsAssets_Expenses->exspance_title = $request->exspance_title[$key];
                    $ClientsAssets_Expenses->exspance_title_id = $key;
                    $ClientsAssets_Expenses->units = $request->units[$key];
                    $ClientsAssets_Expenses->total_price = $request->total_price[$key];
                    $ClientsAssets_Expenses->branch_id = auth::user()->branch_id;
                    $ClientsAssets_Expenses->created_at = date('Y-m-d');
                    $ClientsAssets_Expenses->notes = $request->notes[$key];
                    $ClientsAssets_Expenses->save();
                } else {

                    $ClientsAssets_Expenses = new ClientsExpenses;
                    $ClientsAssets_Expenses->loan_id = $id;
                    $ClientsAssets_Expenses->exspance_title = $request->exspance_title[$key];
                    $ClientsAssets_Expenses->exspance_title_id = $key;
                    $ClientsAssets_Expenses->units = $request->units[$key];
                    $ClientsAssets_Expenses->total_price = $request->total_price[$key];
                    $ClientsAssets_Expenses->branch_id = auth::user()->branch_id;
                    $ClientsAssets_Expenses->created_at = date('Y-m-d');
                    $ClientsAssets_Expenses->notes = $request->notes[$key];
                    $ClientsAssets_Expenses->save();
                }
            }
        }

        return redirect('loan/'.$id.'/show');
    }

    public function client_debt(Request $request, $id)
    {
        foreach ($request->rows as $key => $value) {
            if ($request->monthly_payment[$key] != '' || $request->company[$key] != '' || $request->amount_aproval[$key] != '' || $request->balance[$key] != '' || $request->inst_ending[$key] != '' || $request->noted[$key] != '') {

                $ClientsDebt = ClientsDebt::where('rows', $key);
                if ($ClientsDebt->count() > 0) {

                    $ClientsDebt = $ClientsDebt->first();
                    $ClientsDebt->loan_id = $id;
                    $ClientsDebt->company = $request->company[$key];
                    $ClientsDebt->amount_aproval = $request->amount_aproval[$key];
                    $ClientsDebt->balance = $request->balance[$key];
                    $ClientsDebt->inst_ending = $request->inst_ending[$key];
                    $ClientsDebt->monthly_payment = $request->monthly_payment[$key];
                    $ClientsDebt->noted = $request->noted[$key];
                    $ClientsDebt->rows = $key;
                    $ClientsDebt->branch_id = auth::user()->branch_id;
                    $ClientsDebt->created_at = date('Y-m-d');
                    $ClientsDebt->save();
                } else {

                    $ClientsDebt = new ClientsDebt;
                    $ClientsDebt->loan_id = $id;
                    $ClientsDebt->company = $request->company[$key];
                    $ClientsDebt->amount_aproval = $request->amount_aproval[$key];
                    $ClientsDebt->balance = $request->balance[$key];
                    $ClientsDebt->inst_ending = $request->inst_ending[$key];
                    $ClientsDebt->monthly_payment = $request->monthly_payment[$key];
                    $ClientsDebt->noted = $request->noted[$key];
                    $ClientsDebt->rows = $key;
                    $ClientsDebt->branch_id = auth::user()->branch_id;
                    $ClientsDebt->created_at = date('Y-m-d');
                    $ClientsDebt->save();
                }
            }
        }

        return redirect('loan/'.$id.'/show');
    }

    public function restructure_store(Request $request, $id)
    {

        $request->validate([
            'fund_id' => ['required'],
            'loan_product_id' => ['required'],
            'applied_amount' => ['required', 'numeric'],
            'loan_term' => ['required', 'numeric'],
            'repayment_frequency' => ['required', 'numeric'],
            'repayment_frequency_type' => ['required'],
            'interest_rate' => ['required', 'numeric'],
            'expected_disbursement_date' => ['required', 'date'],
            'loan_officer_id' => ['required'],
            'loan_purpose_id' => ['required'],
            'principal_frequency' => ['required'],
            'expected_first_payment_date' => ['required', 'date'],
        ]);
        $loan = Loan::find($id);

        $total_toclose = LoanController::getTotalRequiredToClose($id, $loan->client_id);
        $transaction_number = uniqid();

        // payment details
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = 1;
        $payment_detail->transaction_type = 'loan_transaction';
        $payment_detail->cheque_number = 0;
        $payment_detail->receipt = 0;
        $payment_detail->account_number = 0;
        $payment_detail->bank_name = 0;
        $payment_detail->routing_code = 0;
        $payment_detail->save();

        // check if accounting is enabled
        if ($loan->loan_product->accounting_rule == 'cash' || $loan->loan_product->accounting_rule == 'accrual_periodic' || $loan->loan_product->accounting_rule == 'accrual_upfront') {
            // loan disbursal
            // credit account
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->client_id = $loan->client_id;
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->branch_id = $loan->branch_id;
            $journal_entry->currency_id = $loan->currency_id;
            $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
            $journal_entry->transaction_type = 'loan_disbursement';
            $journal_entry->date = $loan->disbursed_on_date;
            $date = explode('-', $loan->disbursed_on_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $total_toclose['total_outstanding'];
            $journal_entry->reference = $loan->id;
            $journal_entry->save();

            // debit account
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->client_id = $loan->client_id;
            $journal_entry->branch_id = $loan->branch_id;
            $journal_entry->currency_id = $loan->currency_id;
            $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
            $journal_entry->transaction_type = 'loan_disbursement';
            $journal_entry->date = $loan->disbursed_on_date;
            $date = explode('-', $loan->disbursed_on_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->debit = $total_toclose['total_outstanding'];
            $journal_entry->reference = $loan->id;
            $journal_entry->save();
        }

        if ($request->applied_amount < $total_toclose['total_outstanding']) {
            $request->validate([
                'applied_amount' => ['required'],
            ]);

            return redirect()->back()->withErrors('អតិថិជននេះមិនអាចធ្វើការ Restructure បានទេ។ សូមធ្វើការត្រួតពិនិត្យទឹកប្រាក់ស្នើរសុំធ្វើ Restructure ជាមុនសិន ទឹកប្រាក់នៅជំពាក់ត្រូវតែធំជាង ឬស្មើរទឹកប្រាក់ស្នើរសុំធ្វើRestructure អរគុណ!');
        }
        $loan_repayment_schedule = LoanRepaymentSchedule::where('loan_id', $id)->get();
        foreach ($loan_repayment_schedule as $key) {

            $loan_repayment_schedules = LoanRepaymentSchedule::where('id', $key->id)->first();
            $loan_repayment_schedules->loan_id = 0;
            $loan_repayment_schedules->orig_loan_id = $id;
            $loan_repayment_schedules->save();
        }

        $loan_product = LoanProduct::find($request->loan_product_id);
        $client = Client::find($loan->client_id);
        $product_cycle = Loan::where('loan_product_id', $request->loan_product_id)->count();

        $loan->currency_id = $loan_product->currency_id;
        $loan->loan_product_id = $loan_product->id;
        $loan->client_id = $client->id;

        $loan->branch_id = $client->branch_id;
        $loan->loan_transaction_processing_strategy_id = $loan_product->loan_transaction_processing_strategy_id;
        $loan->loan_purpose_id = $request->loan_purpose_id;
        $loan->loan_officer_id = $request->loan_officer_id;
        $loan->expected_disbursement_date = $request->expected_disbursement_date;
        $loan->expected_first_payment_date = $request->expected_first_payment_date;
        $loan->fund_id = $request->fund_id;
        $loan->product_cycle = $product_cycle + 1;

        $loan->restructure_on_date = date('Y-m-d');
        $loan->restructure_amount = $request->applied_amount;
        $loan->restructure_by_user_id = Auth::id();
        $loan->restructure_status = 'active';

        $loan->cycle = $request->cycle;
        $loan->principal_frequency = $request->principal_frequency;

        $loan->created_by_id = Auth::id();
        $loan->applied_amount = $request->applied_amount;
        if ($loan->repayment_frequency > 1 && $request->repayment_frequency == 'weeks') {
            $loan->loan_term = $request->loan_term * $loan->repayment_frequency;
        } else {
            $loan->loan_term = $request->loan_term;
        }

        $loan->principal_orig = $loan->principal;
        $loan->repayment_frequency = $request->repayment_frequency;
        $loan->repayment_frequency_type = $request->repayment_frequency_type;
        $loan->interest_rate = $request->interest_rate;
        $loan->interest_rate_type = $loan_product->interest_rate_type;
        $loan->grace_on_principal_paid = $loan_product->grace_on_principal_paid;
        $loan->grace_on_interest_paid = $loan_product->grace_on_interest_paid;
        $loan->grace_on_interest_charged = $loan_product->grace_on_interest_charged;
        $loan->interest_methodology = $loan_product->interest_methodology;
        $loan->amortization_method = $loan_product->amortization_method;
        $loan->auto_disburse = $loan_product->auto_disburse;
        $loan->approved_amount = $request->applied_amount;
        $loan->principal = $request->applied_amount;
        $loan->submitted_on_date = date('Y-m-d');
        $loan->submitted_by_user_id = Auth::id();
        $loan->save();
        // save charges
        if (! empty($request->charges)) {
            foreach ($request->charges as $key => $value) {
                $loan_charge = LoanCharge::find($key);
                $loan_linked_charge = LoanLinkedCharge::where('loan_id', $id)->first();
                $loan_linked_charge->loan_id = $loan->id;
                $loan_linked_charge->name = $loan_charge->name;
                $loan_linked_charge->loan_charge_id = $key;
                $loan_linked_charge->type = $loan_charge->type;
                if ($loan_charge->allow_override == 1) {
                    $loan_linked_charge->amount = $value;
                } else {
                    $loan_linked_charge->amount = $loan_charge->amount;
                }
                $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
                $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
                $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
                $loan_linked_charge->type = $loan_charge->type;
                $loan_linked_charge->save();
            }
        } else {
            $check_ha_charge = LoanLinkedCharge::where('loan_id', $loan->id)->count();
            if ($check_ha_charge > 0) {
                $loan_linked_charge = LoanLinkedCharge::where('loan_id', $loan->id)->first();
                $loan_linked_charge->loan_id = 0;
                $loan_linked_charge->orig_loan_id = $loan->id;
                $loan_linked_charge->save();
            }
        }
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Created';
        $loan_history->save();
        $loan_officer_history = new LoanOfficerHistory;
        $loan_officer_history->loan_id = $loan->id;
        $loan_officer_history->created_by_id = Auth::id();
        $loan_officer_history->loan_officer_id = $request->loan_officer_id;
        $loan_officer_history->start_date = date('Y-m-d');
        $loan_officer_history->save();
        // save contract
        $contract_no = LoanContract::where('contract_type_id', 1)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
        $contract = new LoanContract;
        $contract->contract_type_id = 1;
        $contract->contract_no = $contract_no + 1;
        $contract->name = 'កិច្ចសន្យាកម្ចីបរិភោគ';
        $contract->branch_id = $client->branch_id;
        $contract->created_by_id = Auth::id();
        $contract->client_id = $client->id;
        $contract->loan_id = $loan->id;
        $contract->loan_product_id = $loan_product->id;
        $contract->status = 1;
        $contract->save();

        $contract_no = LoanContract::where('contract_type_id', 2)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
        $contract = new LoanContract;
        $contract->contract_type_id = 2;
        $contract->name = 'កិច្ចសន្យាដាក់បញ្ចាំ';
        $contract->branch_id = $client->branch_id;
        $contract->contract_no = $contract_no + 1;
        $contract->created_by_id = Auth::id();
        $contract->client_id = $client->id;
        $contract->loan_id = $loan->id;
        $contract->loan_product_id = $loan_product->id;
        $contract->status = 1;
        $contract->save();

        LoanController::restructure_disburse_loan($request->expected_disbursement_date, $request->expected_first_payment_date, 1, $id);

        custom_fields_save_form('add_loan', $request, $loan->id);
        DB::table('custom_fields_meta')
            ->where('parent_id', $loan->id)
            ->update(['branch_id' => $client->branch_id]);

        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Create Loan');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
        // fire loan status changed event
        event(new LoanStatusChanged($loan));

        return redirect('loan/'.$loan->id.'/show');
    }

    public static function restructure_disburse_loan($disbursed_on_date, $first_payment_date, $payment_type_id, $id)
    {

        // $request->validate([
        //     'disbursed_on_date' => ['required', 'date'],
        //     'first_payment_date' => ['required', 'date', 'after:disbursed_on_date'],
        //     'payment_type_id' => ['required'],
        // ]);

        $loan = Loan::find($id);
        $charges_option = LoanLinkedCharge::where('loan_id', $id)->first();
        // if ($loan->status != 'approved') {
        //     \flash(trans_choice('loan::general.loan', 1) . ' ' . trans_choice('core::general.not', 1) . ' ' . trans_choice('loan::general.approved', 1))->warning()->important();
        //     return redirect()->back();
        // }

        // payment details
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $payment_type_id;
        $payment_detail->transaction_type = 'loan_transaction';
        $payment_detail->cheque_number = 0;
        $payment_detail->receipt = 0;
        $payment_detail->account_number = 0;
        $payment_detail->bank_name = 0;
        $payment_detail->routing_code = 0;
        $payment_detail->save();
        $previous_status = $loan->status;
        $loan->disbursed_by_user_id = Auth::id();
        $loan->disbursed_on_date = $disbursed_on_date;
        $loan->first_payment_date = $first_payment_date;
        $loan->principal = $loan->approved_amount;
        $loan->status = 'active';

        // prepare loan schedule
        // determine interest rate

        $method_days = 0;

        $balance = round($loan->principal, $loan->decimals);
        if ($loan->repayment_frequency > 1 && $loan->repayment_frequency_type == 'weeks') {
            $period = $loan->loan_term;
        } else {
            $period = ($loan->loan_term / $loan->repayment_frequency);
        }

        $payment_from_date = $disbursed_on_date;
        $next_payment_date = $first_payment_date;
        $total_principal = 0;
        $total_interest = 0;
        $num_days = 0;
        $j = 0;
        for ($i = 1; $i <= $period; $i++) {

            $j++;
            $loan_repayment_schedule = new LoanRepaymentSchedule;
            $loan_repayment_schedule->created_by_id = Auth::id();
            $loan_repayment_schedule->loan_id = $loan->id;
            $loan_repayment_schedule->installment = $i;
            $loan_repayment_schedule->orig_due_date = $next_payment_date;
            $orig_due_date = $next_payment_date;
            // CHECK HOLIDAY
            if (get_checkholiday($next_payment_date) == true) {
                $num = get_nextpayment_num($next_payment_date, get_nextpayment_date($next_payment_date));
                $next_payment_date = get_nextpayment_date($next_payment_date);
                $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                if ($i > 1) {
                    $num_days = $num_days + 1;
                }
            } else {
                $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                if ($i > 1) {
                    $num_days = $num_days + 1;
                }
            }

            $loan_repayment_schedule->due_date = $next_payment_date;
            $loan_repayment_schedule->from_date = $payment_from_date;

            $date = explode('-', $next_payment_date);
            $loan_repayment_schedule->month = $date[1];
            $loan_repayment_schedule->year = $date[0];

            $loan_repayment_schedule->num_days = $num_days;
            $loan_repayment_schedule->name_days = Carbon::parse($next_payment_date)->format('l');

            // determine which method to use
            // flat  method
            if ($loan->interest_methodology == 'flat') {
                $interest_rate = determine_period_interest_rate($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;
                if ($loan->principal_frequency > 1) {
                    if ($j == $loan->principal_frequency) {
                        $j = 0;
                        $principal = round($loan->principal / $period, $loan->decimals);
                    } else {
                        $principal = 0;
                    }
                } else {
                    $principal = round($loan->principal / $period, $loan->decimals);
                }

                $interest = round($interest_rate * $loan->principal, $loan->decimals);
                if ($loan->grace_on_interest_charged >= $i) {
                    $loan_repayment_schedule->interest = 0;
                } else {
                    $loan_repayment_schedule->interest = $interest;
                }
                if ($i == $period) {
                    // account for values lost during rounding
                    $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                } else {
                    $loan_repayment_schedule->principal = $principal;
                }
                // determine next balance
                $balance = ($balance - $principal);
            }
            // reducing balance
            if ($loan->interest_methodology == 'declining_balance') {
                if ($loan->amortization_method == 'equal_installments') {

                    $interest_rate = determine_period_interest_rate_equal_installments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;
                    $amortized_payment = round(determine_amortized_payment($interest_rate, $loan->principal, $period), $loan->decimals);

                    // $amortized_payment_fee = round(determine_amortized_payment_fee($charges_option->amount/100, 180740, $period), $loan->decimals);
                    // if($i==1){
                    //     $Fee = ($charges_option->amount/100) * $loan->principal;
                    // }else{
                    //     $Fee = ($charges_option->amount/100) * $balance;
                    // }

                    // determine if we have grace period for interest
                    $interest = round($interest_rate * $balance, $loan->decimals);

                    if ($loan->principal_frequency > 1) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round(($amortized_payment - $interest), $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } else {
                        $principal = round(($amortized_payment - $interest), $loan->decimals);
                    }

                    if ($loan->grace_on_interest_charged >= $i) {
                        $loan_repayment_schedule->interest = 0;
                    } else {
                        $loan_repayment_schedule->interest = $interest;
                    }

                    if ($i == $period) {
                        // account for values lost during rounding
                        $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                    } else {
                        $loan_repayment_schedule->principal = $principal;
                    }

                    // $loan_repayment_schedule->principal_repaid_derived = $amortized_payment_fee;
                    // $loan_repayment_schedule->principal_written_off_derived = $amortized_payment_fee-$Fee;
                    // $loan_repayment_schedule->interest_repaid_derived = $amortized_payment;

                    // determine next balance
                    $balance = ($balance - $principal);
                }

                if ($loan->amortization_method == 'equal_principal_payments') {
                    $interest_rate = determine_period_interest_rate_equal_principal_payments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;

                    if ($loan->principal_frequency > 1) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round($loan->principal / $period, $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } else {
                        $principal = round($loan->principal / $period, $loan->decimals);
                    }
                    // determine if we have grace period for interest
                    $interest = round(($interest_rate * $balance) * $num_days, $loan->decimals);

                    if ($loan->grace_on_interest_charged >= $i) {
                        $loan_repayment_schedule->interest = 0;
                    } else {
                        $loan_repayment_schedule->interest = $interest;
                    }
                    if ($i == $period) {
                        // account for values lost during rounding
                        $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                    } else {
                        $loan_repayment_schedule->principal = $principal;
                    }
                    // determine next balance
                    $balance = ($balance - $principal);
                }
            }
            if ($loan->repayment_frequency_type == 'months') {
                $payment_from_date = Carbon::parse($orig_due_date)->add(1, 'day')->format('Y-m-d');
                if ($loan->repayment_frequency_type == 'months') {
                    $next_payment_date = Carbon::parse($orig_due_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                } else {
                    $next_payment_date = Carbon::parse($orig_due_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                }
            } else {
                $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');
                if ($loan->repayment_frequency_type == 'months') {
                    $next_payment_date = Carbon::parse($next_payment_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                } else {
                    $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                }
            }
            $total_principal = $total_principal + $loan_repayment_schedule->principal;
            $total_interest = $total_interest + $loan_repayment_schedule->interest;
            $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest;
            $loan_repayment_schedule->balance = $loan->principal - $total_principal;
            $loan_repayment_schedule->save();
        }

        $loan->expected_maturity_date = $next_payment_date;
        $loan->principal_disbursed_derived = $total_principal;
        $loan->interest_disbursed_derived = $total_interest;

        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Disbursed';
        $loan_history->save();
        // add disbursal transaction
        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->payment_detail_id = $payment_detail->id;
        $loan_transaction->name = trans_choice('loan::general.disbursement', 1);
        $loan_transaction->loan_transaction_type_id = 1;
        $loan_transaction->submitted_on = $loan->disbursed_on_date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $loan->principal;
        $loan_transaction->debit = $loan->principal;
        $disbursal_transaction_id = $loan_transaction->id;
        $loan_transaction->save();
        // add interest transaction
        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->name = trans_choice('loan::general.interest', 1).' '.$loan_transaction->name = trans_choice('loan::general.applied', 1);
        $loan_transaction->loan_transaction_type_id = 11;
        $loan_transaction->submitted_on = $loan->disbursed_on_date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $total_interest;
        $loan_transaction->debit = $total_interest;
        $loan_transaction->save();
        $installment_fees = 0;
        $disbursement_fees = 0;
        foreach ($loan->charges as $key) {
            // disbursement

            if ($key->loan_charge_type_id == 1) {
                if ($key->loan_charge_option_id == 1) {
                    $key->calculated_amount = $key->amount;
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 2) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 3) {
                    $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 4) {
                    $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 5) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 6) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 7) {
                    if ($key->type == 'fix amount') {
                        $key->calculated_amount = round(($key->amount), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    } else {
                        $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    }
                }
            }
            // installment_fee
            if ($key->loan_charge_type_id == 3) {
                if ($key->loan_charge_option_id == 1) {
                    $key->calculated_amount = $key->amount;
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 2) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 3) {
                    $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 4) {
                    $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 5) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 6) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 7) {
                    $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                // create transaction
                $loan_transaction = new LoanTransaction;
                $loan_transaction->created_by_id = Auth::id();
                $loan_transaction->loan_id = $loan->id;
                $loan_transaction->branch_id = $loan->branch_id;
                $loan_transaction->name = trans_choice('loan::general.fee', 1).' '.$loan_transaction->name = trans_choice('loan::general.applied', 1);
                $loan_transaction->loan_transaction_type_id = 10;
                $loan_transaction->submitted_on = $loan->disbursed_on_date;
                $loan_transaction->created_on = date('Y-m-d');
                $loan_transaction->amount = $key->calculated_amount;
                $loan_transaction->debit = $key->calculated_amount;
                $loan_transaction->reversible = 1;
                $loan_transaction->save();
                $key->loan_transaction_id = $loan_transaction->id;
                $key->save();

                // add the charges to the schedule
                foreach ($loan->repayment_schedules as $loan_repayment_schedule) {

                    if ($key->loan_charge_option_id == 2) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->principal / 100), $loan->decimals);
                    } elseif ($key->loan_charge_option_id == 3) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * ($loan_repayment_schedule->interest + $loan_repayment_schedule->principal) / 100), $loan->decimals);
                    } elseif ($key->loan_charge_option_id == 4) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->interest / 100), $loan->decimals);
                    }
                    // elseif($key->loan_charge_option_id == 5) {
                    //     if($loan_repayment_schedule->installment==1){
                    //         $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan->principal / 100), $loan->decimals);
                    //     }else{
                    //         $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->balance / 100), $loan->decimals);
                    //     }

                    // }
                    else {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + $key->calculated_amount;
                    }

                    $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest + $loan_repayment_schedule->fees;
                    $loan_repayment_schedule->save();
                }
            }
        }
        if ($disbursement_fees > 0) {
            $loan_transaction = new LoanTransaction;
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->branch_id = $loan->branch_id;
            $loan_transaction->name = trans_choice('loan::general.disbursement', 1).' '.$loan_transaction->name = trans_choice('loan::general.charge', 2);
            $loan_transaction->loan_transaction_type_id = 5;
            $loan_transaction->submitted_on = $loan->disbursed_on_date;
            $loan_transaction->created_on = date('Y-m-d');
            $loan_transaction->amount = $disbursement_fees;
            $loan_transaction->credit = $disbursement_fees;
            $loan_transaction->fees_repaid_derived = $disbursement_fees;
            $loan_transaction->save();
            $disbursement_fees_transaction_id = $loan_transaction->id;
        }
        $loan->disbursement_charges = $disbursement_fees;
        $loan->save();

        $transaction_number = uniqid();
        // check if accounting is enabled
        if ($loan->loan_product->accounting_rule == 'cash' || $loan->loan_product->accounting_rule == 'accrual_periodic' || $loan->loan_product->accounting_rule == 'accrual_upfront') {
            // loan disbursal
            // credit account
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->client_id = $loan->client_id;
            $journal_entry->branch_id = $loan->branch_id;
            $journal_entry->currency_id = $loan->currency_id;
            $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
            $journal_entry->transaction_type = 'loan_disbursement';
            $journal_entry->date = $loan->disbursed_on_date;
            $date = explode('-', $loan->disbursed_on_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $loan->principal;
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
            $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
            $journal_entry->transaction_type = 'loan_disbursement';
            $journal_entry->date = $loan->disbursed_on_date;
            $date = explode('-', $loan->disbursed_on_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->debit = $loan->principal;
            $journal_entry->reference = $loan->id;
            $journal_entry->save();
            //
            if ($disbursement_fees > 0) {
                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                $journal_entry->transaction_type = 'repayment_at_disbursement';
                $journal_entry->date = $loan->disbursed_on_date;
                $date = explode('-', $loan->disbursed_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $disbursement_fees;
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
                $journal_entry->transaction_type = 'repayment_at_disbursement';
                $journal_entry->date = $loan->disbursed_on_date;
                $date = explode('-', $loan->disbursed_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $disbursement_fees;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }
        }
        $is_contract_loan = LoanContract::where('loan_id', $loan->id)->where('contract_type_id', 1)->count();
        $is_contract_collateral = LoanContract::where('loan_id', $loan->id)->where('contract_type_id', 2)->count();
        if ($is_contract_loan == 0) {
            // save contract
            $contract_no = LoanContract::where('contract_type_id', 1)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
            $contract = new LoanContract;
            $contract->contract_type_id = 1;
            $contract->contract_no = $contract_no + 1;
            $contract->name = 'កិច្ចសន្យាកម្ចីបរិភោគ';
            $contract->branch_id = $loan->branch_id;
            $contract->created_by_id = Auth::id();
            $contract->client_id = $loan->client_id;
            $contract->loan_id = $loan->id;
            $contract->loan_product_id = $loan->loan_product->id;
            $contract->status = 1;
            $contract->save();
        }
        if ($is_contract_collateral == 0) {
            $contract_no = LoanContract::where('contract_type_id', 2)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
            $contract = new LoanContract;
            $contract->contract_type_id = 2;
            $contract->name = 'កិច្ចសន្យាដាក់បញ្ចាំ';
            $contract->branch_id = $loan->branch_id;
            $contract->contract_no = $contract_no + 1;
            $contract->created_by_id = Auth::id();
            $contract->client_id = $loan->client_id;
            $contract->loan_id = $loan->id;
            $contract->loan_product_id = $loan->loan_product->id;
            $contract->status = 1;
            $contract->save();
        }
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Disburse Loan');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        // \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        // return redirect('loan/' . $loan->id . '/show');
    }

    public function reschedule_loan(Request $request, $id)
    {
        $request->validate([
            'rescheduled_from_date' => ['required', 'date'],
            'rescheduled_on_date' => ['required', 'date'],
            'rescheduled_first_payment_date' => ['required_if:reschedule_first_payment_date,on', 'date'],
            'reschedule_grace_on_principal_paid' => ['nullable', 'numeric'],
            'reschedule_grace_on_interest_paid' => ['nullable', 'numeric'],
            'reschedule_extra_installments' => ['required_if:reschedule_add_extra_installments,on', 'numeric'],
            'reschedule_interest_rate' => ['required_if:reschedule_adjust_loan_interest_rate,on', 'numeric'],
        ]);
        $loan = Loan::find($id);

        if (empty($loan->repayment_schedules->where('due_date', $request->rescheduled_from_date)->first())) {
            \flash(trans_choice('loan::general.no_installment_schedule_found', 1))->warning()->important();

            return redirect()->back();
        }
        $reschedule_principal = $loan->repayment_schedules->sum('principal') - $loan->repayment_schedules->where('due_date', '<', $request->rescheduled_from_date)->sum('principal');
        LoanRepaymentSchedule::where('due_date', '>=', $request->rescheduled_from_date)->where('loan_id', $loan->id)->delete();
        $loan_product = $loan->loan_product;
        $client = $loan->client;
        $interest_rate = determine_period_interest_rate($request->reschedule_interest_rate ?: $loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type);

        $balance = round($reschedule_principal, $loan->decimals);
        $period = $loan->repayment_schedules->where('due_date', '>=', $request->rescheduled_from_date)->count() + $request->reschedule_extra_installments;
        $payment_from_date = $request->rescheduled_on_date;
        $next_payment_date = $request->rescheduled_first_payment_date ?: $loan->repayment_schedules->where('due_date', '>=', $request->rescheduled_from_date)->first()->due_date;

        $total_principal = 0;
        $total_interest = 0;
        $num_days = 0;
        $j = 0;
        for ($i = 1; $i <= $period; $i++) {
            $j++;
            $loan_repayment_schedule = new LoanRepaymentSchedule;
            $loan_repayment_schedule->created_by_id = Auth::id();
            $loan_repayment_schedule->loan_id = $loan->id;
            $loan_repayment_schedule->installment = $i;
            $loan_repayment_schedule->due_date = $next_payment_date;
            $loan_repayment_schedule->from_date = $payment_from_date;
            $loan_repayment_schedule->orig_due_date = $next_payment_date;
            $orig_due_date = $next_payment_date;

            if ($loan->repayment_frequency_type != 'days') {
                if (Carbon::parse($next_payment_date)->format('l') == 'Sunday') {

                    $next_payment_date = Carbon::parse($next_payment_date)->addDay(1);
                }
            }
            // else if(Carbon::parse($next_payment_date)->format('l')=="Saturday"){
            //     $next_payment_date = Carbon::parse($next_payment_date)->addDay(2);
            // }

            $loan_repayment_schedule->due_date = $next_payment_date;
            $loan_repayment_schedule->from_date = $payment_from_date;

            $date = explode('-', $next_payment_date);
            $loan_repayment_schedule->month = $date[1];
            $loan_repayment_schedule->year = $date[0];
            if ($loan->repayment_frequency_type != 'days') {
                if (Carbon::parse($next_payment_date)->format('l') == 'Sunday') {
                    $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                    if ($i > 1) {
                        $num_days = $num_days + 2;
                    } else {
                        $num_days + 1;
                    }
                }

                // else if(Carbon::parse($next_payment_date)->format('l')=="Saturday"){
                //     $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                //     if($i>1){
                //         $num_days = $num_days+3;
                //     }else{
                //         $num_days+1;
                //     }

                // }
                else {
                    $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                    if ($i > 1) {
                        $num_days = $num_days + 1;
                    }
                }
            } else {
                $num_days = 1;
            }
            $loan_repayment_schedule->num_days = $num_days;
            $loan_repayment_schedule->name_days = Carbon::parse($next_payment_date)->format('l');

            // determine which method to use
            // flat  method
            // determine which method to use
            // flat  method
            if ($loan->interest_methodology == 'flat') {
                $interest_rate = determine_period_interest_rate($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;

                // if($loan->principal_frequency>1){
                //    if($j==$loan->principal_frequency){
                //         $j = 0;
                //         $principal = round($loan->principal / $period, $loan->decimals) * $period;
                //     }

                //     else{
                //         $principal = 0;
                //     }
                // }
                // else{
                //         $principal = round($loan->principal / $period, $loan->decimals);
                // }

                if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                    if ($j == $loan->principal_frequency) {
                        $j = 0;
                        $principal = round(($loan->principal / $period), $loan->decimals);
                    } else {
                        $principal = 0;
                    }
                } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                    if ($j == $loan->principal_frequency) {
                        $j = 0;
                        $principal = round(($loan->principal / $period) * $loan->principal_frequency, $loan->decimals);
                    } else {
                        $principal = 0;
                    }
                } else {
                    $principal = round($loan->principal / $period, $loan->decimals);
                }

                $interest = round($interest_rate * $loan->principal, $loan->decimals);
                if ($loan->grace_on_interest_charged >= $i) {
                    $loan_repayment_schedule->interest = 0;
                } else {
                    $loan_repayment_schedule->interest = $interest;
                }
                if ($i == $period) {
                    // account for values lost during rounding
                    $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                } else {
                    $loan_repayment_schedule->principal = $principal;
                }
                // determine next balance
                $balance = ($balance - $principal);
            }
            // reducing balance
            if ($loan->interest_methodology == 'declining_balance') {
                if ($loan->amortization_method == 'equal_installments') {
                    if ($loan->repayment_frequency == 2) {
                        $interest_rate = determine_period_interest_rate_equal_installments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency);
                    } else {
                        $interest_rate = determine_period_interest_rate_equal_installments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;
                    }
                    $amortized_payment = round(determine_amortized_payment($interest_rate, $loan->principal, $period), $loan->decimals);

                    // $amortized_payment_fee = round(determine_amortized_payment_fee($charges_option->amount/100, 180740, $period), $loan->decimals);
                    // if($i==1){
                    //     $Fee = ($charges_option->amount/100) * $loan->principal;
                    // }else{
                    //     $Fee = ($charges_option->amount/100) * $balance;
                    // }

                    // determine if we have grace period for interest
                    $interest = round($interest_rate * $balance, $loan->decimals);

                    if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round(($amortized_payment - $interest), $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round(($amortized_payment - $interest) * $loan->principal_frequency, $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } else {
                        $principal = round(($amortized_payment - $interest), $loan->decimals);
                    }

                    if ($loan->grace_on_interest_charged >= $i) {
                        $loan_repayment_schedule->interest = 0;
                    } else {
                        $loan_repayment_schedule->interest = $interest;
                    }

                    if ($i == $period) {
                        // account for values lost during rounding
                        $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                    } else {
                        $loan_repayment_schedule->principal = $principal;
                    }

                    // $loan_repayment_schedule->principal_repaid_derived = $amortized_payment_fee;
                    // $loan_repayment_schedule->principal_written_off_derived = $amortized_payment_fee-$Fee;
                    // $loan_repayment_schedule->interest_repaid_derived = $amortized_payment;

                    // determine next balance
                    $balance = ($balance - $principal);
                }

                if ($loan->amortization_method == 'equal_principal_payments') {
                    $interest_rate = determine_period_interest_rate_equal_principal_payments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;

                    if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round($loan->principal / $period, $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round(($loan->principal / $period) * $loan->principal_frequency, $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } else {
                        $principal = round($loan->principal / $period, $loan->decimals);
                    }
                    // determine if we have grace period for interest
                    if ($loan->repayment_frequency == 2) {
                        $interest = round(($interest_rate * $balance) * $num_days * $loan->repayment_frequency, $loan->decimals);
                    } else {
                        $interest = round(($interest_rate * $balance) * $num_days, $loan->decimals);
                    }

                    if ($loan->grace_on_interest_charged >= $i) {
                        $loan_repayment_schedule->interest = 0;
                    } else {
                        $loan_repayment_schedule->interest = $interest;
                    }
                    if ($i == $period) {
                        // account for values lost during rounding
                        $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                    } else {
                        $loan_repayment_schedule->principal = $principal;
                    }
                    // determine next balance
                    $balance = ($balance - $principal);
                }
            }
            if ($loan->repayment_frequency_type == 'months') {
                $payment_from_date = Carbon::parse($orig_due_date)->add(1, 'day')->format('Y-m-d');
                if ($loan->repayment_frequency_type == 'months') {
                    $next_payment_date = Carbon::parse($orig_due_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                } else {
                    $next_payment_date = Carbon::parse($orig_due_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                }
            } else {
                $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');
                if ($loan->repayment_frequency_type == 'months') {
                    $next_payment_date = Carbon::parse($next_payment_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                } else {
                    $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                }
            }

            $total_principal = $total_principal + $loan_repayment_schedule->principal;
            $total_interest = $total_interest + $loan_repayment_schedule->interest;
            $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest;
            $loan_repayment_schedule->balance = $loan->principal - $total_principal;
            $loan_repayment_schedule->branch_id = $loan->branch_id;
            $loan_repayment_schedule->save();
        }

        $loan->load('repayment_schedules');
        $total_principal = $loan->repayment_schedules->sum('principal');
        $total_interest = $loan->repayment_schedules->sum('interest');
        foreach ($loan->charges->whereIn('loan_charge_type_id', [3, 2]) as $key) {
            // installment_fee
            $total_calculated_amount = 0;
            if ($key->loan_charge_type_id == 3) {
                if ($key->loan_charge_option_id == 1) {
                    $key->calculated_amount = $key->amount;
                }
                if ($key->loan_charge_option_id == 2) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                }
                if ($key->loan_charge_option_id == 3) {
                    $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                }
                if ($key->loan_charge_option_id == 4) {
                    $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                }
                if ($key->loan_charge_option_id == 5) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                }
                if ($key->loan_charge_option_id == 6) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                }
                if ($key->loan_charge_option_id == 7) {
                    $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                }

                // reverse and create new transaction
                if (! empty($key->transaction)) {
                    $key->transaction->credit = $key->transaction->amount;
                    $key->transaction->debit = $key->transaction->amount;
                    $key->transaction->reversed = 1;
                    $key->transaction->save();
                }

                $loan_transaction = new LoanTransaction;
                $loan_transaction->created_by_id = Auth::id();
                $loan_transaction->loan_id = $loan->id;
                $loan_transaction->branch_id = $loan->branch_id;
                $loan_transaction->name = trans_choice('loan::general.fee', 1).' '.$loan_transaction->name = trans_choice('loan::general.applied', 1);
                $loan_transaction->loan_transaction_type_id = 10;
                $loan_transaction->submitted_on = $loan->disbursed_on_date;
                $loan_transaction->created_on = date('Y-m-d');
                $loan_transaction->amount = $key->calculated_amount;
                $loan_transaction->debit = $key->calculated_amount;
                $loan_transaction->reversible = 1;
                $loan_transaction->save();
                $key->loan_transaction_id = $loan_transaction->id;
                $key->save();
                foreach ($loan->repayment_schedules->where('due_date', '>=', $request->rescheduled_from_date) as $loan_repayment_schedule) {
                    if ($key->loan_charge_option_id == 2) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->principal / 100), $loan->decimals);
                    } elseif ($key->loan_charge_option_id == 3) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * ($loan_repayment_schedule->interest + $loan_repayment_schedule->principal) / 100), $loan->decimals);
                    } elseif ($key->loan_charge_option_id == 4) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->interest / 100), $loan->decimals);
                    } else {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + $key->calculated_amount;
                    }
                    $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest + $loan_repayment_schedule->fees;
                    $loan_repayment_schedule->save();
                }
            }
        }

        $loan->save();

        $loan->expected_maturity_date = $next_payment_date;
        $loan->rescheduled_on_date = $request->rescheduled_on_date;
        $loan->rescheduled_notes = $request->rescheduled_notes;
        $loan->rescheduled_by_user_id = Auth::id();
        $loan->save();
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Rescheduled';
        $loan_history->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Reschedule Loan');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show_application($id)
    {
        $users = User::whereHas('roles', function ($query) {
            return $query->where('name', '!=', 'client');
        })->get();
        $payment_types = PaymentType::where('active', 1)->get();
        $loan_application = LoanApplication::with('client')->with('loan_product')->find($id);

        return theme_view('loan::application.show', compact('loan_application', 'users', 'payment_types'));
    }

    public function show($id)
    {
        $users = User::where('branch_id', Auth::user()->branch_id)->get();
        $payment_types = PaymentType::where('active', 1)->get();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('loan_officer')->with('charges')->with('client')->with('loan_product')->with('notes')
            ->with('guarantors')->with('files')->with('collateral')->with('collateral.collateral_type')->with('notes.created_by')
            ->find($id);
        // if (!$loan) {
        //     return redirect()->back()->with('error', 'Loan not found.');
        // }

        $custom_fields = CustomField::where('category', 'add_loan')->where('active', 1)->get();
        $client_gurantor = LoanGuarantor::with('client_relationship')->where('client_id', $loan->client_id)->where('status', 'active')->orderBy('id', 'desc')->get();

        $client_assets = ClientsAssets::where('loan_id', $id)->get();
        $ClientsCashFlow = ClientsCashFlow::where('loan_id', $id)->get();
        $ClientsDebt = ClientsDebt::where('loan_id', $id)->get();
        $ClientsExpenses = ClientsExpenses::where('loan_id', $id)->get();
        $qrcode = QrCodeBank::where('branch_id', auth::user()->branch_id)->first();

        return theme_view('loan::loan.show', compact('loan', 'users', 'client_gurantor', 'payment_types', 'custom_fields', 'client_assets', 'ClientsCashFlow', 'ClientsDebt', 'ClientsExpenses', 'qrcode'));
    }

    public function edit($id)
    {
        $loan = Loan::with('charges')->with('client')->with('loan_product')->find($id);
        $loan_products = LoanProduct::with('charges')->with('charges.charge')
            ->where('active', 1)->where('branch_id', Auth::user()->branch_id)
            ->where('loan_products.id', $loan->loan_product_id)
            ->first();
        $client = $loan->client;
        $loan_product = $loan->loan_product;
        $funds = Fund::all();
        $loan_purposes = LoanPurpose::get();
        $users = User::where('branch_id', Auth::user()->branch_id)->get();
        $charges = [];
        $charges_list = [];
        $temp_charges = [];
        foreach ($loan->charges as $key) {
            $temp_charges[] = $key->loan_charge_id;
        }
        foreach ($loan_product->charges as $key) {
            if (! empty($key->charge)) {
                // charge type
                if ($key->charge->loan_charge_type_id == 1) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.disbursement', 1);
                }
                if ($key->charge->loan_charge_type_id == 2) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.specified_due_date', 1);
                }
                if ($key->charge->loan_charge_type_id == 3) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.installment', 1).' '.trans_choice('loan::general.fee', 2);
                }
                if ($key->charge->loan_charge_type_id == 4) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.overdue', 1).' '.trans_choice('loan::general.installment', 1).' '.trans_choice('loan::general.fee', 2);
                }
                if ($key->charge->loan_charge_type_id == 5) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.disbursement_paid_with_repayment', 1);
                }
                if ($key->charge->loan_charge_type_id == 6) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.loan_rescheduling_fee', 1);
                }
                if ($key->charge->loan_charge_type_id == 7) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.overdue_on_loan_maturity', 1);
                }
                if ($key->charge->loan_charge_type_id == 8) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.last_installment_fee', 1);
                }
                // charge option
                if ($key->charge->loan_charge_option_id == 1) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.flat', 1);
                }
                if ($key->charge->loan_charge_option_id == 2) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.principal_due_on_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 3) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.principal_interest_due_on_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 4) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.interest_due_on_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 5) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.total_outstanding_loan_principal', 1);
                }
                if ($key->charge->loan_charge_option_id == 6) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.percentage_of_original_loan_principal_per_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 7) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.original_loan_principal', 1);
                }
                if ($key->charge->loan_charge_option_id == 8) {
                    $key->charge->loan_charge_option_id = trans_choice('ថ្លៃសេវារដ្ឋបាលប្រចាំខែប្រាក់ដុល្លាថយតាមប្រាក់ដើមនៅសល់', 1);
                }
                $charges[$key->charge->id] = $key;
            }
        }
        foreach ($loan->charges as $key) {
            if (! empty($key->charge)) {
                // charge type
                if ($key->charge->loan_charge_type_id == 1) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.disbursement', 1);
                }
                if ($key->charge->loan_charge_type_id == 2) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.specified_due_date', 1);
                }
                if ($key->charge->loan_charge_type_id == 3) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.installment', 1).' '.trans_choice('loan::general.fee', 2);
                }
                if ($key->charge->loan_charge_type_id == 4) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.overdue', 1).' '.trans_choice('loan::general.installment', 1).' '.trans_choice('loan::general.fee', 2);
                }
                if ($key->charge->loan_charge_type_id == 5) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.disbursement_paid_with_repayment', 1);
                }
                if ($key->charge->loan_charge_type_id == 6) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.loan_rescheduling_fee', 1);
                }
                if ($key->charge->loan_charge_type_id == 7) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.overdue_on_loan_maturity', 1);
                }
                if ($key->charge->loan_charge_type_id == 8) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.last_installment_fee', 1);
                }
                // charge option
                if ($key->charge->loan_charge_option_id == 1) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.flat', 1);
                }
                if ($key->charge->loan_charge_option_id == 2) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.principal_due_on_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 3) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.principal_interest_due_on_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 4) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.interest_due_on_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 5) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.total_outstanding_loan_principal', 1);
                }
                if ($key->charge->loan_charge_option_id == 6) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.percentage_of_original_loan_principal_per_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 7) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.original_loan_principal', 1);
                }
                if ($key->charge->loan_charge_option_id == 8) {
                    $key->charge->loan_charge_option_id = trans_choice('ថ្លៃសេវារដ្ឋបាលប្រចាំខែប្រាក់ដុល្លាថយតាមប្រាក់ដើមនៅសល់', 1);
                }

                // $charges[$key->charge->id] = $key;
                if (in_array($key->charge->id, $temp_charges)) {
                    $charges_list[] = $key;
                }
            }
        }
        $loan_charge = [];
        foreach ($loan_products->charges as $row) {
            $loan_charge[] = $row->charge;
        }

        JavaScript::put([
            'loan_product' => $loan_product,
            'charges' => $charges,
            'original_charges' => $charges,
            'charges_list' => $charges_list,
            'users' => $users,
            'funds' => $funds,
            'loan_purposes' => $loan_purposes,
            'loan_product_charges' => $loan_charge,
        ]);
        $custom_fields = CustomField::where('category', 'add_loan')->where('active', 1)->get();

        return theme_view('loan::loan.edit', compact('client', 'loan_product', 'users', 'loan_purposes', 'funds', 'loan', 'custom_fields'));
    }

    public function update(Request $request, $id)
    {
        $request->applied_amount = preg_replace('/[ ,]+/', '', trim($request->applied_amount));
        $request->validate([
            'fund_id' => ['required'],
            'loan_product_id' => ['required'],
            'client_id' => ['required'],
            'applied_amount' => ['required'],
            'loan_term' => ['required', 'numeric'],
            'repayment_frequency' => ['required', 'numeric'],
            'repayment_frequency_type' => ['required'],
            'interest_rate' => ['required', 'numeric'],
            'expected_disbursement_date' => ['required', 'date'],
            'loan_officer_id' => ['required'],
            'loan_purpose_id' => ['required'],
            'expected_first_payment_date' => ['required', 'date'],
        ]);
        $loan_product = LoanProduct::find($request->loan_product_id);
        $loan = Loan::find($id);
        $loan->loan_purpose_id = $request->loan_purpose_id;
        $loan->loan_officer_id = $request->loan_officer_id;
        $loan->expected_disbursement_date = $request->expected_disbursement_date;
        $loan->expected_first_payment_date = $request->expected_first_payment_date;
        $loan->second_payment_date = $request->second_payment_date;
        $loan->fund_id = $request->fund_id;
        $loan->applied_amount = $request->applied_amount;
        $loan->loan_term = $request->loan_term;
        $loan->repayment_frequency = $request->repayment_frequency;
        $loan->repayment_frequency_type = $request->repayment_frequency_type;

        if ($loan->repayment_frequency > 1 && $request->repayment_frequency == 'weeks') {
            $loan->loan_term = $request->loan_term * $loan->repayment_frequency;
        } else {
            $loan->loan_term = $request->loan_term;
        }
        $loan->repayment_frequency = $request->repayment_frequency;
        $loan->repayment_frequency_type = $request->repayment_frequency_type;
        if ($loan->repayment_frequency == '1' && $request->repayment_frequency_type == 'weeks') {
            $loan->interest_rate = $request->interest_rate * 4;
        } elseif ($loan->repayment_frequency == '2' && $request->repayment_frequency_type == 'weeks') {
            $loan->interest_rate = $request->interest_rate * 2;
        } elseif ($loan->repayment_frequency == '1' && $request->repayment_frequency_type == 'days') {
            $loan->interest_rate = $request->interest_rate * 30;
        } else {
            $loan->interest_rate = $request->interest_rate;
        }
        $loan->interest_rate_type = $loan_product->interest_rate_type;
        $loan->principal_frequency = $request->principal_frequency;
        $loan->save();
        // update custom_fields
        $custom_fields_meta = DB::table('custom_fields_meta')
            ->where('category', 'add_loan')
            ->where('parent_id', $id)
            ->update(['value' => $request->field_1]);
        // save charges
        LoanLinkedCharge::where('loan_id', $id)->delete();
        if (! empty($request->charges)) {
            foreach ($request->charges as $key => $value) {
                $loan_charge = LoanCharge::find($key);
                $loan_linked_charge = new LoanLinkedCharge;
                $loan_linked_charge->loan_id = $loan->id;
                $loan_linked_charge->name = $loan_charge->name;
                $loan_linked_charge->loan_charge_id = $key;
                if ($loan_charge->allow_override == 1) {
                    $loan_linked_charge->amount = $value;
                } else {
                    $loan_linked_charge->amount = $loan_charge->amount;
                }
                $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
                $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
                $loan_linked_charge->is_penalty = $loan_charge->is_penalty;

                if ($loan_charge->type == 'fix amount') {
                    $loan_linked_charge->type = 'fix amount';
                } else {
                    $loan_linked_charge->type = 'percentage';
                }
                $loan_linked_charge->is_calu_principal = $loan_charge->is_calu_principal;
                $loan_linked_charge->save();
            }
        }
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Update Loan');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function approval_loanAll(Request $request)
    {

        $is_check = explode(',', str_replace(' ', '', $request->loan_id_all));

        DB::beginTransaction();

        try {
            foreach ($is_check as $key => $keys) {

                $loan = Loan::find($keys);

                $previous_status = $loan->status;
                $loan->approved_by_user_id = Auth::id();
                $loan->approved_amount = $loan->applied_amount;
                $loan->approved_on_date = date('Y-m-d');
                $loan->status = 'approved';
                $loan->save();

                $loan_history = new LoanHistory;
                $loan_history->loan_id = $loan->id;
                $loan_history->created_by_id = Auth::id();
                $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
                $loan_history->action = 'Loan Approved';
                $loan_history->save();
                activity()->on($loan)
                    ->withProperties(['id' => $loan->id])
                    ->log('Approve Loan');
                // fire loan status changed event
                event(new LoanStatusChanged($loan, $previous_status));
                // $this->sendtotalagramApproval($loan->client_id,$loan->id,$loan->approved_amount,$loan->approved_on_date);
            }

            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
            DB::commit();

            return redirect()->back()->with('success', trans('message.save_successfully'));
        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('warning', 'Something Went Wrong!');
        }
    }

    public function approval_repaymentAll(Request $request)
    {
        // Extract and sanitize loan_ids and corresponding unpost_transaction values
        $loan_ids = array_map('trim', explode(',', $request->loan_id_all));
        $unpost_transaction = [];

        foreach ($loan_ids as $key => $loan_id) {
            if ($request->has("unpost_transaction.$key")) {
                $unpost_transaction[] = $request->input("unpost_transaction.$key");
                $loan = LoanTransaction::join('loans', 'loans.id', 'loan_transactions.loan_id')
                    ->where('loans.id', $loan_id)
                    ->where('unpost_transaction', $request->input("unpost_transaction.$key"))
                    ->first();
                // $this->sendtotalagramRepaymentApproval($loan->client_id,$loan->id,$loan->amount,$loan->submitted_on);
            }
        }

        // Update 'reversed' field in loan_transactions and journal_entries tables
        if (! empty($unpost_transaction)) {
            DB::table('loan_transactions')
                ->whereIn('unpost_transaction', $unpost_transaction)
                ->update(['reversed' => 0]);

            DB::table('journal_entries')
                ->whereIn('unpost_transaction', $unpost_transaction)
                ->update(['reversed' => 0]);
        }
        // Flash success message and redirect back
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function sendtotalagramPaidoffApproval($client_id, $loan_id, $amount, $tran_on)
    {

        $telegram = DB::table('telegram_setting')->where('branch_id', Auth::user()->branch_id)->where('flag', 2)->first();

        $botToken = $telegram->telegram_token;
        $chatId = $telegram->chart_id;

        $client = Client::where('id', $client_id)->first();
        $loan = Loan::find($loan_id);
        $user = User::where('id', $loan->loan_officer_id)->first();
        $currentDate = 'ពេលវេលា: '.date('Y-m-d H:i:s');
        $booking_date = 'កាលបរិច្ឆេទ '.date('Y-m-d');
        $loanofficer = 'អតិថិជនរបស់លោកគ្រូ '.$user->first_name.' '.$user->last_name;
        $reversed_transaction = 'កាលបរិច្ឆេទបង់ផ្ដាច់ '.$tran_on;
        $declare = 'អតិថិជន:'.$client->first_name.' '.$client->last_name."(លេខគណនី $loan_id)";
        $pho = 'ធ្វើប្រតិបត្ដិការដោយ:'.Auth::user()->first_name.' '.Auth::user()->last_name;
        $total_amount = 'ទឹកប្រាក់បង់ផ្ដាច់ '.number_format($amount, 0);

        $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;

        $text = "+ $declare\n"
            ."- $loanofficer\n"
            ."- $booking_date\n"
            ."- $currentDate\n"
            ."- $reversed_transaction\n"
            ."- $total_amount\n"
            ."- $pho\n"
            ."- $branch_name\n";

        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
        ]);
    }

    public function approval_PaidoffAll(Request $request)
    {
        // Extract and sanitize loan_ids and corresponding unpost_transaction values
        $loan_ids = array_map('trim', explode(',', $request->loan_id_all));
        $unpost_transaction = [];

        foreach ($loan_ids as $key => $loan_id) {
            if ($request->has("unpost_transaction.$key")) {
                $unpost_transaction[] = $request->input("unpost_transaction.$key");

                $loans = LoanTransaction::join('loans', 'loans.id', 'loan_transactions.loan_id')
                    ->where('loan_transactions.loan_id', $loan_id)
                    ->where('unpost_transaction', $request->input("unpost_transaction.$key"))
                    ->first();
                $cleint = Loan::where('id', $loan_id)->first();
                $this->sendtotalagramPaidoffApproval($cleint->client_id, $cleint->id, $loans->amount, $loans->submitted_on);
            }
        }

        // Update 'reversed' field in loan_transactions and journal_entries tables
        if (! empty($unpost_transaction)) {
            DB::table('loan_transactions')
                ->whereIn('unpost_transaction', $unpost_transaction)
                ->update(['reversed' => 0]);

            DB::table('journal_entries')
                ->whereIn('unpost_transaction', $unpost_transaction)
                ->update(['reversed' => 0]);
        }

        // Flash success message and redirect back
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function approval_repayment($id, $trn)
    {
        DB::beginTransaction();
        try {
            LoanTransaction::where('loan_id', $id)
                ->where('unpost_transaction', $trn)->update(
                    [
                        'reversed' => 0,
                    ]
                );

            JournalEntry::where('reference', $id)->where('unpost_transaction', $trn)->update(
                [
                    'reversed' => 0,
                ]
            );

            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
            DB::commit();

            return redirect()->back()->with('success', trans('message.save_successfully'));
        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('warning', 'Something Went Wrong!');
        }
    }

    public function reject_repayment($id, $trn)
    {
        $loan_transaction = LoanTransaction::where('loan_id', $id)->where('unpost_transaction', $trn)->first();
        $loan = $loan_transaction->loan;
        $loan_transaction->amount = 0;
        $loan_transaction->debit = $loan_transaction->credit;
        $loan_transaction->reversed = 1;
        $loan_transaction->save();

        JournalEntry::where('payment_detail_id', $loan_transaction->payment_detail_id)->update(['reversed' => 1, 'reversible' => 0]);
        // create new transactions to reverse these
        $transaction_number = uniqid();

        activity()->on($loan_transaction)
            ->withProperties(['id' => $loan_transaction->id])
            ->log('Reverse Loan Repayment');
        // fire transaction updated event
        event(new TransactionUpdated($loan));

        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function approval_paidoff($id, $trn)
    {

        LoanTransaction::where('loan_id', $id)

            ->where('unpost_transaction', $trn)->update(
                [
                    'reversed' => 0,
                ]
            );

        JournalEntry::where('reference', $id)->where('unpost_transaction', $trn)->update(
            [
                'reversed' => 0,
            ]
        );

        $amount = LoanTransaction::where('loan_id', $id)->where('unpost_transaction', $trn)->first();
        DB::table('loans')->where('id', $id)
            ->update(
                [
                    'status' => 'closed',
                    'paidoff_date' => date('Y-m-d'),
                    'paidoff_amount' => $amount->amount,
                ]
            );
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function reject_paidoff($id, $trn)
    {
        $loan_transaction = LoanTransaction::where('loan_id', $id)->where('unpost_transaction', $trn)->first();
        $loan = $loan_transaction->loan;

        $loan_transaction->amount = 0;
        $loan_transaction->debit = $loan_transaction->credit;
        $loan_transaction->reversed = -1;
        $loan_transaction->save();

        JournalEntry::where('payment_detail_id', $loan_transaction->payment_detail_id)->update(['reversed' => -1, 'reversible' => 0]);
        // create new transactions to reverse these
        $transaction_number = uniqid();

        foreach (JournalEntry::where('payment_detail_id', $loan_transaction->payment_detail_id)->get() as $key) {
            if (empty($key->debit)) {
                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->payment_detail_id = $key->payment_detail_id;
                $journal_entry->client_id = $key->client_id;
                $journal_entry->branch_id = $key->branch_id;
                $journal_entry->currency_id = $key->currency_id;
                $journal_entry->chart_of_account_id = $key->chart_of_account_id;
                $journal_entry->transaction_type = $key->transaction_type;
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $key->credit;
                $journal_entry->reference = $key->reference;
                $journal_entry->manual_entry = $key->manual_entry;
                $journal_entry->notes = $key->notes;
                $journal_entry->save();
            } else {
                // debit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->payment_detail_id = $key->payment_detail_id;
                $journal_entry->client_id = $key->client_id;
                $journal_entry->branch_id = $key->branch_id;
                $journal_entry->currency_id = $key->currency_id;
                $journal_entry->chart_of_account_id = $key->chart_of_account_id;
                $journal_entry->transaction_type = $key->transaction_type;
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $key->debit;
                $journal_entry->reference = $key->reference;
                $journal_entry->manual_entry = $key->manual_entry;
                $journal_entry->notes = $key->notes;
                $journal_entry->save();
            }
        }

        activity()->on($loan_transaction)
            ->withProperties(['id' => $loan_transaction->id])
            ->log('Reverse Loan paidoff');
        // fire transaction updated event
        event(new TransactionUpdated($loan));

        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function approve_loan(Request $request, $id)
    {

        $request->validate([
            'approved_on_date' => ['required', 'date'],
            'approved_amount' => ['required', 'numeric'],
        ]);
        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->approved_by_user_id = Auth::id();
        $loan->approved_amount = $request->approved_amount;
        $loan->approved_on_date = $request->approved_on_date;
        $loan->status = 'approved';
        $loan->approved_notes = $request->approved_notes;
        $loan->save();
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Approved';
        $loan_history->save();

        if (! empty($request->approved_notes)) {
            $loan_note = new LoanNote;
            $loan_note->created_by_id = Auth::id();
            $loan_note->loan_id = $loan->id;
            $loan_note->description = $request->approved_notes;
            $loan_note->save();
        }

        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Approve Loan');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        // LoanController::pre_disburse_loan($request, $id);
        // $this->sendtotalagramApproval($loan->client_id,$loan->id,$loan->approved_amount,$loan->approved_on_date);
        return redirect('loan/'.$loan->id.'/show');
    }

    public function undo_approval(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->approved_by_user_id = null;
        $loan->approved_amount = null;
        $loan->approved_on_date = null;
        $loan->status = 'submitted';
        $loan->approved_notes = null;
        $loan->save();
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Unapproved';
        $loan_history->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Undo Loan Approval');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function reject_loan(Request $request, $id)
    {
        $request->validate([
            'rejected_notes' => ['required'],
        ]);
        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->rejected_by_user_id = Auth::id();
        $loan->rejected_on_date = date('Y-m-d');
        $loan->status = 'rejected';
        $loan->account_number = null;
        $loan->rejected_notes = $request->rejected_notes;
        $loan->save();
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Rejected';
        $loan_history->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Reject Loan');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function undo_rejection(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->rejected_by_user_id = null;
        $loan->rejected_on_date = null;
        $loan->status = 'submitted';
        $loan->rejected_notes = null;
        $loan->save();
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Unrejected';
        $loan_history->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Undo Loan Rejection');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function withdraw_loan(Request $request, $id)
    {

        $request->validate([
            'withdrawn_notes' => ['required'],
        ]);
        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->withdrawn_by_user_id = Auth::id();
        $loan->withdrawn_on_date = date('Y-m-d');
        $loan->status = 'withdrawn';
        $loan->withdrawn_notes = $request->withdrawn_notes;
        $loan->save();
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Withdrawn';
        $loan_history->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Withdraw Loan');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function undo_withdrawn(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->withdrawn_by_user_id = null;
        $loan->withdrawn_on_date = null;
        $loan->status = 'submitted';
        $loan->withdrawn_notes = null;
        $loan->save();
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Unwithdrawn';
        $loan_history->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Undo Loan Withdrawal');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function write_off_loan(Request $request, $id)
    {
        $request->validate([
            'written_off_on_date' => ['required'],
            'written_off_notes' => ['required'],
        ]);
        $loan = Loan::with('repayment_schedules')->find($id);
        $principal = $loan->repayment_schedules->sum('principal') - $loan->repayment_schedules->sum('principal_written_off_derived') - $loan->repayment_schedules->sum('principal_repaid_derived');
        $interest = $loan->repayment_schedules->sum('interest') - $loan->repayment_schedules->sum('interest_written_off_derived') - $loan->repayment_schedules->sum('interest_repaid_derived') - $loan->repayment_schedules->sum('interest_waived_derived');
        $fees = $loan->repayment_schedules->sum('fees') - $loan->repayment_schedules->sum('fees_written_off_derived') - $loan->repayment_schedules->sum('fees_repaid_derived') - $loan->repayment_schedules->sum('fees_waived_derived');
        $penalties = $loan->repayment_schedules->sum('penalties') - $loan->repayment_schedules->sum('penalties_written_off_derived') - $loan->repayment_schedules->sum('penalties_repaid_derived') - $loan->repayment_schedules->sum('penalties_waived_derived');
        $balance = $principal + $interest + $fees + $penalties;

        $previous_status = $loan->status;
        $loan->written_off_by_user_id = Auth::id();
        $loan->written_off_on_date = date('Y-m-d');
        $loan->status = 'written_off';
        $loan->written_off_notes = $request->written_off_notes;
        $loan->save();

        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->name = trans_choice('loan::general.write_off', 1);
        $loan_transaction->loan_transaction_type_id = 6;
        $loan_transaction->submitted_on = $loan->written_off_on_date;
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
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function undo_write_off(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->written_off_by_user_id = null;
        $loan->written_off_on_date = null;
        $loan->status = 'active';
        $loan->written_off_notes = null;
        $loan->save();

        foreach (LoanTransaction::where('loan_id', $loan->id)->where('loan_transaction_type_id', 6)->where('reversed', 0)->get() as $key) {
            $key->amount = 0;
            $key->debit = $key->credit;
            $key->reversed = 1;
            $key->save();
        }
        // reverse journal entries
        JournalEntry::whereIn('transaction_type', ['loan_write_off', 'loan_repayment'])->where('reference', $loan->id)->update(['reversed' => 1]);

        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Unwritten off';
        $loan_history->save();

        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Undo Loan writeoff');
        event(new TransactionUpdated($loan));
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function change_loan_officer(Request $request, $id)
    {
        $request->validate([
            'loan_officer_id' => ['required'],
        ]);
        $loan = Loan::find($id);
        $previous_loan_officer_id = $loan->loan_officer_id;
        $loan->loan_officer_id = $request->loan_officer_id;
        $loan->save();
        if ($previous_loan_officer_id != $request->loan_officer_id) {
            $previous_loan_officer = LoanOfficerHistory::where('loan_id', $loan->id)->where('loan_officer_id', $request->loan_officer_id)->where('end_date', '')->first();
            if (! empty($previous_loan_officer)) {
                $previous_loan_officer->end_date = date('Y-m-d');
                $previous_loan_officer->save();
            }
            $loan_officer_history = new LoanOfficerHistory;
            $loan_officer_history->loan_id = $loan->id;
            $loan_officer_history->created_by_id = Auth::id();
            $loan_officer_history->loan_officer_id = $request->loan_officer_id;
            $loan_officer_history->start_date = date('Y-m-d');
            $loan_officer_history->save();
        }
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Change Loan Officer');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function disburse_loans_all(Request $request)
    {

        $is_check = explode(',', str_replace(' ', '', $request->loan_id_all));

        $value_loan_id = [];
        $value_disburmentAmt = [];
        $value_disburmentDate = [];

        DB::beginTransaction();
        try {
            foreach ($is_check as $key => $keys) {
                if (in_array($keys, $is_check, true)) {
                    // $request->disbursed_on_date = $request->disbursed_on_date[$key];
                    // $request->first_payment_date = $request->first_payment_date[$key];
                    $request->payment_type_id = 1;

                    $loan = Loan::find($keys);

                    $id = $keys;
                    $client = Client::where('id', $loan->client_id)->first();

                    $charges_option = LoanLinkedCharge::where('loan_id', $id)->first();

                    // if ($loan->status!= 'approved') {
                    //     \flash(trans_choice('loan::general.loan', 1) . ' ' . trans_choice('core::general.not', 1) . ' ' . trans_choice('loan::general.approved', 1))->warning()->important();
                    //     return redirect()->back();
                    // }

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
                    $payment_detail->save();

                    $previous_status = $loan->status;
                    $loan->disbursed_by_user_id = Auth::id();
                    $loan->disbursed_on_date = $request->disbursed_on_date[$key];
                    $loan->first_payment_date = $request->first_payment_date[$key];
                    $loan->principal = $request->applied_amount[$key];
                    $loan->status = 'active';
                    $loan->account_number = get_branchName($loan->branch_id)->brcode.'-'.$client->client_code.'-'.sprintf("%'.01d", $loan->cycle);

                    // prepare loan schedule
                    // determine interest rate

                    $method_days = 0;

                    $balance = round($loan->principal, $loan->decimals);
                    if ($loan->repayment_frequency > 1 && $loan->repayment_frequency_type == 'weeks') {
                        $period = $loan->loan_term;
                    } else {
                        $period = ($loan->loan_term / $loan->repayment_frequency);
                    }

                    $payment_from_date = $request->disbursed_on_date[$key];
                    $next_payment_date = $request->first_payment_date[$key];
                    $orig_payment_from_date = $request->disbursed_on_date[$key];
                    $total_principal = 0;
                    $total_interest = 0;
                    $num_days = 0;
                    $j = 0;
                    $first_payment_date = '';
                    $second_payment_date = $loan->second_payment_date;
                    $num_pre = 0;

                    for ($i = 1; $i <= $period; $i++) {
                        $j++;
                        $loan_repayment_schedule = new LoanRepaymentSchedule;
                        $loan_repayment_schedule->created_by_id = Auth::id();
                        $loan_repayment_schedule->loan_id = $loan->id;
                        $loan_repayment_schedule->installment = $i;
                        $loan_repayment_schedule->orig_due_date = $next_payment_date;
                        $orig_due_date = $next_payment_date;

                        $num = 0;
                        if (get_checkholiday($next_payment_date) == true) {
                            $num = get_nextpayment_num($next_payment_date, get_nextpayment_date($next_payment_date));
                            if ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                                $next_payment_date = get_nextpayment_LastHolidaydate($next_payment_date);
                            } else {
                                $next_payment_date = get_nextpayment_date($next_payment_date);
                            }

                            // $next_payment_date = get_nextpayment_date($next_payment_date);
                            $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                            if ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                                if ($num_days < 5) {
                                    $next_payment_date = get_nextpayment_date($orig_due_date);
                                } else {
                                    $next_payment_date = get_nextpayment_LastHolidaydate($next_payment_date);
                                }
                            } else {
                                $next_payment_date = get_nextpayment_date($next_payment_date);
                            }
                            $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));

                            if ($num > 0) {
                                $num_days = $num_days + 1;
                            } else {
                                if ($i > 1) {
                                    $num_days = $num_days + 1;
                                }
                            }
                        } else {
                            $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                            if ($i > 1) {
                                $num_days = $num_days + 1;
                            }
                            // dd($next_payment_date);
                        }
                        // if($i>1){
                        //    dd($num_days);
                        // }

                        $loan_repayment_schedule->orig_from_date = $orig_payment_from_date;
                        $loan_repayment_schedule->due_date = $next_payment_date;

                        if ($i == 1) {
                            $first_payment_date = $next_payment_date;
                        }

                        $loan_repayment_schedule->from_date = $payment_from_date;
                        $date = explode('-', $next_payment_date);
                        $loan_repayment_schedule->month = $date[1];
                        $loan_repayment_schedule->year = $date[0];
                        $loan_repayment_schedule->over_num_days = $num;
                        $loan_repayment_schedule->num_days = $num_days;
                        $loan_repayment_schedule->name_days = Carbon::parse($next_payment_date)->format('l');

                        // determine which method to use
                        // flat  method
                        if ($loan->interest_methodology == 'flat') {
                            $interest_rate = determine_period_interest_rate($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;
                            // if($loan->repayment_frequency==2){
                            //     $interest_rate = $interest_rate * 2;
                            // }

                            if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                                if ($j == $loan->principal_frequency) {
                                    $j = 0;
                                    $principal = round(($loan->principal / $period), $loan->decimals);
                                } else {
                                    $principal = 0;
                                }
                            } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                                if ($j == $loan->principal_frequency) {
                                    $j = 0;
                                    $principal = round(($loan->principal / $period) * $loan->principal_frequency, $loan->decimals);
                                } else {
                                    $principal = 0;
                                }
                            } else {
                                $principal = round($loan->principal / $period, $loan->decimals);
                            }

                            $interest = round($interest_rate * $loan->principal, $loan->decimals);
                            if ($loan->grace_on_interest_charged >= $i) {
                                $loan_repayment_schedule->interest = 0;
                            } else {
                                $loan_repayment_schedule->interest = $interest;
                            }
                            if ($i == $period) {
                                // account for values lost during rounding
                                $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                            } else {
                                $loan_repayment_schedule->principal = $principal;
                            }
                            // determine next balance
                            $balance = ($balance - $principal);
                        }

                        // reducing balance
                        if ($loan->interest_methodology == 'declining_balance') {
                            if ($loan->amortization_method == 'equal_installments') {
                                if ($loan->repayment_frequency == 2) {
                                    $interest_rate = determine_period_interest_rate_equal_installments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency);
                                    // $interest_rate = $interest_rate * 2;
                                } else {
                                    $interest_rate = determine_period_interest_rate_equal_installments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;
                                }
                                $amortized_payment = round(determine_amortized_payment($interest_rate, $loan->principal, $period), $loan->decimals);

                                // $amortized_payment_fee = round(determine_amortized_payment_fee($charges_option->amount/100, 180740, $period), $loan->decimals);
                                // if($i==1){
                                //     $Fee = ($charges_option->amount/100) * $loan->principal;
                                // }else{
                                //     $Fee = ($charges_option->amount/100) * $balance;
                                // }

                                // determine if we have grace period for interest
                                $interest = round(round($interest_rate * $balance, $loan->decimals), $loan->decimals);

                                if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                                    if ($j == $loan->principal_frequency) {
                                        $j = 0;
                                        $principal = round(($amortized_payment - $interest), $loan->decimals);
                                    } else {
                                        $principal = 0;
                                    }
                                } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                                    if ($j == $loan->principal_frequency) {
                                        $j = 0;
                                        $principal = round(($amortized_payment - $interest) * $loan->principal_frequency, $loan->decimals);
                                    } else {
                                        $principal = 0;
                                    }
                                } else {
                                    $principal = round(($amortized_payment - $interest), $loan->decimals);
                                }

                                if ($loan->grace_on_interest_charged >= $i) {
                                    $loan_repayment_schedule->interest = 0;
                                } else {
                                    $loan_repayment_schedule->interest = $interest;
                                }

                                if ($i == $period) {
                                    // account for values lost during rounding
                                    $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                                } else {
                                    $loan_repayment_schedule->principal = $principal;
                                }

                                // $loan_repayment_schedule->principal_repaid_derived = $amortized_payment_fee;
                                // $loan_repayment_schedule->principal_written_off_derived = $amortized_payment_fee-$Fee;
                                // $loan_repayment_schedule->interest_repaid_derived = $amortized_payment;

                                // determine next balance
                                $balance = ($balance - $principal);
                            }

                            if ($loan->amortization_method == 'equal_principal_payments') {
                                $interest_rate = determine_period_interest_rate_equal_principal_payments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;

                                // if($loan->repayment_frequency=="2"){
                                //     $interest_rate = $interest_rate*2;
                                // }
                                if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                                    if ($j == $loan->principal_frequency) {
                                        $j = 0;
                                        $principal = round($loan->principal / $period, $loan->decimals);
                                    } else {
                                        $principal = 0;
                                    }
                                } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                                    if ($j == $loan->principal_frequency) {
                                        $j = 0;
                                        $principal = round(($loan->principal / $period) * $loan->principal_frequency, $loan->decimals);
                                    } else {
                                        $principal = 0;
                                    }
                                } else {
                                    $principal = round($loan->principal / $period, $loan->decimals);
                                }
                                // determine if we have grace period for interest
                                // if($loan->repayment_frequency==2){
                                //     $interest = round(round(($interest_rate * $balance) * $num_days * $loan->repayment_frequency, $loan->decimals), $loan->decimals);

                                // }else{

                                // }

                                $interest = round(round(($interest_rate * $balance) * $num_days, $loan->decimals), $loan->decimals);
                                if ($loan->grace_on_interest_charged >= $i) {
                                    $loan_repayment_schedule->interest = 0;
                                } else {
                                    $loan_repayment_schedule->interest = $interest;
                                }
                                if ($i == $period) {
                                    // account for values lost during rounding
                                    $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                                } else {
                                    $loan_repayment_schedule->principal = $principal;
                                }
                                // determine next balance
                                $balance = ($balance - $principal);
                            }
                        }

                        if ($loan->repayment_frequency_type == 'months') {

                            $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');

                            if ($loan->repayment_frequency_type == 'months') {
                                $next_payment_date = Carbon::parse($orig_due_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                                // dd($payment_from_date);
                            } else {
                                $next_payment_date = Carbon::parse($orig_due_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                            }
                        } elseif ($loan->repayment_frequency_type == 'weeks') {

                            $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');
                            $orig_payment_from_date = Carbon::parse($orig_due_date)->add(0, 'day')->format('Y-m-d');

                            if ($loan->repayment_frequency_type == 'months') {
                                $next_payment_date = Carbon::parse($next_payment_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                            } else {

                                if ($loan->loan_product->fix_payment_day == 1) {

                                    if ($loan->repayment_frequency == '2' && $loan->repayment_frequency_type == 'weeks') {

                                        $numofdays = \Carbon\Carbon::parse($first_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($second_payment_date));
                                        $first_day = date('d', strtotime($first_payment_date));
                                        $second_day = date('d', strtotime($second_payment_date));
                                        $step = get_stepFor2Weekly($loan->id, $i);

                                        if ($i <= 1) {
                                            $next_payment_date = Carbon::parse($next_payment_date)->add($numofdays, 'Day')->format('Y-m-d');
                                        }
                                        if ($i > 1) {

                                            echo $next_payment_date = Carbon::parse($next_payment_date)->add($numofdays, 'Day')->format('Y-m-d');
                                            echo '<br/>';
                                            $numofdays = get_FirstAndNextPaymentDate($first_payment_date, $second_payment_date, $next_payment_date, $step, $i);
                                        }
                                    } elseif ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                                        $next_payment_date = Carbon::parse($orig_due_date)->add(7, 'Day')->format('Y-m-d');
                                    } else {
                                        $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                                    }
                                    // if($loan->repayment_frequency=="1" && $loan->repayment_frequency_type=='weeks'){
                                    //     $next_payment_date = Carbon::parse($orig_due_date)->add(7+$num, 'Day')->format("Y-m-d");

                                    // }
                                }
                            }
                        } else {

                            if ($loan->repayment_frequency_type == 'months') {
                                $payment_from_date = Carbon::parse($payment_from_date)->add(1, 'day')->format('Y-m-d');
                                if ($loan->repayment_frequency_type == 'months') {
                                    $next_payment_date = Carbon::parse($payment_from_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                                } else {
                                    $next_payment_date = Carbon::parse($orig_due_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                                }
                            } else {
                                $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');

                                if ($loan->repayment_frequency_type == 'months') {
                                    $next_payment_date = Carbon::parse($next_payment_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                                } else {

                                    if ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                                        $next_payment_date = Carbon::parse($orig_due_date)->add(7, 'Day')->format('Y-m-d');
                                    } else {
                                        $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                                    }
                                    // $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format("Y-m-d");

                                }
                            }
                        }

                        // if($i==$period){
                        //     $over_amount = $loan->principal-$total_principal;
                        //     $loan_repayment_schedule->principal = $principal - ($loan_repayment_schedule->principal - $over_amount);
                        //     dd($loan_repayment_schedule->principal);
                        // }

                        $total_principal = $total_principal + $loan_repayment_schedule->principal;
                        $total_interest = $total_interest + $loan_repayment_schedule->interest;
                        $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest;
                        $loan_repayment_schedule->balance = $loan->principal - $total_principal;
                        $loan_repayment_schedule->branch_id = $loan->branch_id;
                        $loan_repayment_schedule->step = get_stepFor2Weekly($loan->id, $loan_repayment_schedule->installment);
                        $loan_repayment_schedule->save();
                        // $loan->repayment_frequency_type = "days";

                    }

                    $loan->expected_maturity_date = $next_payment_date;
                    $loan->principal_disbursed_derived = $total_principal;
                    $loan->interest_disbursed_derived = $total_interest;

                    $loan_history = new LoanHistory;
                    $loan_history->loan_id = $loan->id;
                    $loan_history->created_by_id = Auth::id();
                    $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
                    $loan_history->action = 'Loan Disbursed';
                    $loan_history->save();

                    // add disbursal transaction
                    $loan_transaction = new LoanTransaction;
                    $loan_transaction->created_by_id = Auth::id();
                    $loan_transaction->loan_id = $loan->id;
                    $loan_transaction->branch_id = $loan->branch_id;
                    $loan_transaction->payment_detail_id = $payment_detail->id;
                    $loan_transaction->name = trans_choice('loan::general.disbursement', 1);
                    $loan_transaction->loan_transaction_type_id = 1;
                    $loan_transaction->submitted_on = $loan->disbursed_on_date;
                    $loan_transaction->created_on = date('Y-m-d');
                    $loan_transaction->amount = $total_principal;
                    $loan_transaction->debit = $total_principal;
                    $disbursal_transaction_id = $loan_transaction->id;
                    $loan_transaction->save();

                    // add interest transaction
                    $loan_transaction = new LoanTransaction;
                    $loan_transaction->created_by_id = Auth::id();
                    $loan_transaction->loan_id = $loan->id;
                    $loan_transaction->branch_id = $loan->branch_id;
                    $loan_transaction->name = trans_choice('loan::general.interest', 1).' '.$loan_transaction->name = trans_choice('loan::general.applied', 1);
                    $loan_transaction->loan_transaction_type_id = 11;
                    $loan_transaction->submitted_on = $loan->disbursed_on_date;
                    $loan_transaction->created_on = date('Y-m-d');
                    $loan_transaction->amount = $total_interest;
                    $loan_transaction->debit = $total_interest;
                    $loan_transaction->save();

                    $installment_fees = 0;
                    $disbursement_fees = 0;

                    foreach ($loan->charges as $key) {
                        // disbursement

                        if ($key->loan_charge_type_id == 1) {
                            if ($key->loan_charge_option_id == 1) {
                                $key->calculated_amount = $key->amount;
                                $key->amount_paid_derived = $key->calculated_amount;
                                $key->is_paid = 1;
                                $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 2) {
                                $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                                $key->amount_paid_derived = $key->calculated_amount;
                                $key->is_paid = 1;
                                $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 3) {
                                $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                                $key->amount_paid_derived = $key->calculated_amount;
                                $key->is_paid = 1;
                                $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 4) {
                                $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                                $key->amount_paid_derived = $key->calculated_amount;
                                $key->is_paid = 1;
                                $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 5) {
                                $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                                $key->amount_paid_derived = $key->calculated_amount;
                                $key->is_paid = 1;
                                $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 6) {
                                $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                                $key->amount_paid_derived = $key->calculated_amount;
                                $key->is_paid = 1;
                                $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 7) {
                                if ($key->type == 'fix amount') {
                                    $key->calculated_amount = round(($key->amount), $loan->decimals);
                                    $key->amount_paid_derived = $key->calculated_amount;
                                    $key->is_paid = 1;
                                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                                } else {
                                    $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                                    $key->amount_paid_derived = $key->calculated_amount;
                                    $key->is_paid = 1;
                                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                                }
                            }
                        }
                        // installment_fee
                        if ($key->loan_charge_type_id == 3) {
                            if ($key->loan_charge_option_id == 1) {
                                $key->calculated_amount = $key->amount;
                                $installment_fees = $installment_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 2) {
                                $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                                $installment_fees = $installment_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 3) {
                                $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                                $installment_fees = $installment_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 4) {
                                $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                                $installment_fees = $installment_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 5) {
                                $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                                $installment_fees = $installment_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 6) {
                                $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                                $installment_fees = $installment_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 7) {
                                $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                                $installment_fees = $installment_fees + $key->calculated_amount;
                            }
                            if ($key->loan_charge_option_id == 8) {

                                $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                                $installment_fees = $installment_fees + $key->calculated_amount;
                            }
                            // create transaction
                            $loan_transaction = new LoanTransaction;
                            $loan_transaction->created_by_id = Auth::id();
                            $loan_transaction->loan_id = $loan->id;
                            $loan_transaction->branch_id = $loan->branch_id;
                            $loan_transaction->name = trans_choice('loan::general.fee', 1).' '.$loan_transaction->name = trans_choice('loan::general.applied', 1);
                            $loan_transaction->loan_transaction_type_id = 10;
                            $loan_transaction->submitted_on = $loan->disbursed_on_date;
                            $loan_transaction->created_on = date('Y-m-d');
                            $loan_transaction->amount = $key->calculated_amount;
                            $loan_transaction->debit = $key->calculated_amount;
                            $loan_transaction->reversible = 1;
                            $loan_transaction->save();
                            $key->loan_transaction_id = $loan_transaction->id;
                            $key->save();

                            // add the charges to the schedule
                            foreach ($loan->repayment_schedules as $loan_repayment_schedule) {

                                if ($key->loan_charge_option_id == 2) {
                                    $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->principal / 100), $loan->decimals);
                                } elseif ($key->loan_charge_option_id == 3) {
                                    $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * ($loan_repayment_schedule->interest + $loan_repayment_schedule->principal) / 100), $loan->decimals);
                                } elseif ($key->loan_charge_option_id == 4) {
                                    $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->interest / 100), $loan->decimals);
                                }
                                // elseif($key->loan_charge_option_id == 5) {
                                //     if($loan_repayment_schedule->installment==1){
                                //         $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan->principal / 100), $loan->decimals);
                                //     }else{
                                //         $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->balance / 100), $loan->decimals);
                                //     }

                                // }
                                elseif ($key->loan_charge_option_id == 5 && $key->is_calu_principal == 1) {
                                    if ($loan->amortization_method == 'equal_principal_payments' && $loan->interest_methodology == 'declining_balance') {
                                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * ($loan_repayment_schedule->balance + $loan_repayment_schedule->principal) / 100), $loan->decimals);
                                    } else {
                                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->balance / 100), $loan->decimals);
                                    }
                                } elseif ($key->loan_charge_option_id == 8 && $key->is_calu_principal == 1) {
                                    if ($loan->amortization_method == 'equal_principal_payments' && $loan->interest_methodology == 'declining_balance') {
                                        $total_fee = $key->amount * ($loan_repayment_schedule->balance + $loan_repayment_schedule->principal) / 100;

                                        $fee = determine_period_fee_installments_days(round($total_fee, 0), $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency);

                                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round($fee * $loan_repayment_schedule->num_days, 0);
                                    } else {
                                        $total_fee = $key->amount * ($loan_repayment_schedule->balance + $loan_repayment_schedule->principal) / 100;
                                        $fee = determine_period_fee_installments_days(round($total_fee, 0), $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency);
                                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + $fee * $num_days;
                                    }
                                } else {
                                    $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round($key->calculated_amount, $loan->decimals);
                                }

                                $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest + $loan_repayment_schedule->fees;
                                $loan_repayment_schedule->save();
                            }
                        }
                    }
                    if ($disbursement_fees > 0) {
                        $loan_transaction = new LoanTransaction;
                        $loan_transaction->created_by_id = Auth::id();
                        $loan_transaction->loan_id = $loan->id;
                        $loan_transaction->branch_id = $loan->branch_id;
                        $loan_transaction->name = trans_choice('loan::general.disbursement', 1).' '.$loan_transaction->name = trans_choice('loan::general.charge', 2);
                        $loan_transaction->loan_transaction_type_id = 5;
                        $loan_transaction->submitted_on = $loan->disbursed_on_date;
                        $loan_transaction->created_on = date('Y-m-d');
                        $loan_transaction->amount = $disbursement_fees;
                        $loan_transaction->credit = $disbursement_fees;
                        $loan_transaction->fees_repaid_derived = $disbursement_fees;
                        $loan_transaction->save();
                        $disbursement_fees_transaction_id = $loan_transaction->id;
                    }

                    $loan->disbursement_charges = $disbursement_fees;
                    $loan->save();
                    $transaction_number = uniqid();

                    // check if accounting is enabled
                    if ($loan->loan_product->accounting_rule == 'cash' || $loan->loan_product->accounting_rule == 'accrual_periodic' || $loan->loan_product->accounting_rule == 'accrual_upfront') {
                        // loan disbursal
                        // credit account
                        $journal_entry = new JournalEntry;
                        $journal_entry->created_by_id = Auth::id();
                        $journal_entry->payment_detail_id = $payment_detail->id;
                        $journal_entry->transaction_number = $transaction_number;
                        $journal_entry->client_id = $loan->client_id;
                        $journal_entry->branch_id = $loan->branch_id;
                        $journal_entry->currency_id = $loan->currency_id;
                        $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                        $journal_entry->transaction_type = 'loan_disbursement';
                        $journal_entry->date = $loan->disbursed_on_date;
                        $date = explode('-', $loan->disbursed_on_date);
                        $journal_entry->month = $date[1];
                        $journal_entry->year = $date[0];
                        $journal_entry->credit = $loan->principal;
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
                        $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
                        $journal_entry->transaction_type = 'loan_disbursement';
                        $journal_entry->date = $loan->disbursed_on_date;
                        $date = explode('-', $loan->disbursed_on_date);
                        $journal_entry->month = $date[1];
                        $journal_entry->year = $date[0];
                        $journal_entry->debit = $loan->principal;
                        $journal_entry->reference = $loan->id;
                        $journal_entry->save();
                        //
                        if ($disbursement_fees > 0) {
                            // credit account
                            $journal_entry = new JournalEntry;
                            $journal_entry->created_by_id = Auth::id();
                            $journal_entry->payment_detail_id = $payment_detail->id;
                            $journal_entry->transaction_number = $transaction_number;
                            $journal_entry->client_id = $loan->client_id;
                            $journal_entry->branch_id = $loan->branch_id;
                            $journal_entry->currency_id = $loan->currency_id;
                            $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                            $journal_entry->transaction_type = 'repayment_at_disbursement';
                            $journal_entry->date = $loan->disbursed_on_date;
                            $date = explode('-', $loan->disbursed_on_date);
                            $journal_entry->month = $date[1];
                            $journal_entry->year = $date[0];
                            // $journal_entry->credit = $loan->principal;
                            $journal_entry->credit = $disbursement_fees;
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
                            $journal_entry->transaction_type = 'repayment_at_disbursement';
                            $journal_entry->date = $loan->disbursed_on_date;
                            $date = explode('-', $loan->disbursed_on_date);
                            $journal_entry->month = $date[1];
                            $journal_entry->year = $date[0];
                            $journal_entry->debit = $disbursement_fees;
                            $journal_entry->reference = $loan->id;
                            $journal_entry->save();
                        }
                    }
                    $is_contract_loan = LoanContract::where('loan_id', $loan->id)->where('contract_type_id', 1)->count();
                    $is_contract_collateral = LoanContract::where('loan_id', $loan->id)->where('contract_type_id', 2)->count();
                    if ($is_contract_loan == 0) {
                        // save contract
                        $contract_no = LoanContract::where('contract_type_id', 1)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
                        $contract = new LoanContract;
                        $contract->contract_type_id = 1;
                        $contract->contract_no = $contract_no + 1;
                        $contract->name = 'កិច្ចសន្យាកម្ចីបរិភោគ';
                        $contract->branch_id = $loan->branch_id;
                        $contract->created_by_id = Auth::id();
                        $contract->client_id = $loan->client_id;
                        $contract->loan_id = $loan->id;
                        $contract->loan_product_id = $loan->loan_product->id;
                        $contract->status = 1;
                        $contract->save();
                    }
                    if ($is_contract_collateral == 0) {
                        $contract_no = LoanContract::where('contract_type_id', 2)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
                        $contract = new LoanContract;
                        $contract->contract_type_id = 2;
                        $contract->name = 'កិច្ចសន្យាដាក់បញ្ចាំ';
                        $contract->branch_id = $loan->branch_id;
                        $contract->contract_no = $contract_no + 1;
                        $contract->created_by_id = Auth::id();
                        $contract->client_id = $loan->client_id;
                        $contract->loan_id = $loan->id;
                        $contract->loan_product_id = $loan->loan_product->id;
                        $contract->status = 1;
                        $contract->save();
                    }
                    activity()->on($loan)
                        ->withProperties(['id' => $loan->id])
                        ->log('Disburse Loan');
                    // fire loan status changed event
                    event(new LoanStatusChanged($loan, $previous_status));
                }
            }
            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
            DB::commit();

            return redirect()->back()->with('success', trans('message.save_successfully'));
        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('warning', 'Something Went Wrong!');
        }
    }

    public function disburse_loans(Request $request, $id)
    {

        // LoanController::undo_disbursement($request, $id);
        $request->validate([
            'disbursed_on_date' => ['required', 'date'],
            'first_payment_date' => ['required', 'date', 'after:disbursed_on_date'],
            'payment_type_id' => ['required'],
        ]);

        $loan = Loan::find($id);
        $client = Client::where('id', $loan->client_id)->first();
        $charges_option = LoanLinkedCharge::where('loan_id', $id)->first();
        if ($loan->status != 'approved') {
            \flash(trans_choice('loan::general.loan', 1).' '.trans_choice('core::general.not', 1).' '.trans_choice('loan::general.approved', 1))->warning()->important();

            return redirect()->back();
        }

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
        $payment_detail->save();

        $previous_status = $loan->status;
        $loan->disbursed_by_user_id = Auth::id();
        $loan->disbursed_on_date = $request->disbursed_on_date;
        $loan->first_payment_date = $request->first_payment_date;
        $loan->principal = $loan->approved_amount;
        $loan->status = 'active';
        // $loan->account_number = get_branchName($loan->branch_id)->brcode.'-'.$client->client_code.'-'.sprintf("%'.01d",$loan->cycle);

        // prepare loan schedule
        // determine interest rate

        $method_days = 0;

        $balance = round($loan->principal, $loan->decimals);
        if ($loan->repayment_frequency > 1 && $loan->repayment_frequency_type == 'weeks') {
            $period = $loan->loan_term;
        } else {
            $period = ($loan->loan_term / $loan->repayment_frequency);
        }

        $payment_from_date = $request->disbursed_on_date;
        $next_payment_date = $request->first_payment_date;
        $orig_payment_from_date = $request->disbursed_on_date;
        $total_principal = 0;
        $total_interest = 0;
        $num_days = 0;
        $j = 0;
        $first_payment_date = '';
        $second_payment_date = $loan->second_payment_date;
        $num_pre = 0;

        for ($i = 1; $i <= $period; $i++) {

            $j++;
            $loan_repayment_schedule = new LoanRepaymentSchedule;
            $loan_repayment_schedule->created_by_id = Auth::id();
            $loan_repayment_schedule->loan_id = $loan->id;
            $loan_repayment_schedule->installment = $i;
            $loan_repayment_schedule->orig_due_date = $next_payment_date;
            $orig_due_date = $next_payment_date;

            $num = 0;
            if (get_checkholiday($next_payment_date) == true) {
                $num = get_nextpayment_num($next_payment_date, get_nextpayment_date($next_payment_date));
                if ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                    $next_payment_date = get_nextpayment_LastHolidaydate($next_payment_date);
                } else {
                    $next_payment_date = get_nextpayment_date($next_payment_date);
                }

                // $next_payment_date = get_nextpayment_date($next_payment_date);
                $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                if ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                    if ($num_days < 5) {
                        $next_payment_date = get_nextpayment_date($orig_due_date);
                    } else {
                        $next_payment_date = get_nextpayment_LastHolidaydate($next_payment_date);
                    }
                } else {
                    $next_payment_date = get_nextpayment_date($next_payment_date);
                }
                $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));

                if ($num > 0) {
                    $num_days = $num_days + 1;
                } else {
                    if ($i > 1) {
                        $num_days = $num_days + 1;
                    }
                }
            } else {
                $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                if ($i > 1) {
                    $num_days = $num_days + 1;
                }
                // dd($next_payment_date);
            }
            // if($i>1){
            //    dd($num_days);
            // }

            $loan_repayment_schedule->orig_from_date = $orig_payment_from_date;
            $loan_repayment_schedule->due_date = $next_payment_date;

            if ($i == 1) {
                $first_payment_date = $next_payment_date;
            }

            $loan_repayment_schedule->from_date = $payment_from_date;
            $date = explode('-', $next_payment_date);
            $loan_repayment_schedule->month = $date[1];
            $loan_repayment_schedule->year = $date[0];
            $loan_repayment_schedule->over_num_days = $num;
            $loan_repayment_schedule->num_days = $num_days;
            $loan_repayment_schedule->name_days = Carbon::parse($next_payment_date)->format('l');

            // determine which method to use
            // flat  method
            if ($loan->interest_methodology == 'flat') {
                $interest_rate = determine_period_interest_rate($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;
                // if($loan->repayment_frequency==2){
                //     $interest_rate = $interest_rate * 2;
                // }

                if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                    if ($j == $loan->principal_frequency) {
                        $j = 0;
                        $principal = round(($loan->principal / $period), $loan->decimals);
                    } else {
                        $principal = 0;
                    }
                } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                    if ($j == $loan->principal_frequency) {
                        $j = 0;
                        $principal = round(($loan->principal / $period) * $loan->principal_frequency, $loan->decimals);
                    } else {
                        $principal = 0;
                    }
                } else {
                    $principal = round($loan->principal / $period, $loan->decimals);
                }

                $interest = round($interest_rate * $loan->principal, $loan->decimals);
                if ($loan->grace_on_interest_charged >= $i) {
                    $loan_repayment_schedule->interest = 0;
                } else {
                    $loan_repayment_schedule->interest = $interest;
                }
                if ($i == $period) {
                    // account for values lost during rounding
                    $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                } else {
                    $loan_repayment_schedule->principal = $principal;
                }
                // determine next balance
                $balance = ($balance - $principal);
            }

            // reducing balance
            if ($loan->interest_methodology == 'declining_balance') {
                if ($loan->amortization_method == 'equal_installments') {
                    if ($loan->repayment_frequency == 2) {
                        $interest_rate = determine_period_interest_rate_equal_installments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency);
                        // $interest_rate = $interest_rate * 2;
                    } else {
                        $interest_rate = determine_period_interest_rate_equal_installments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;
                    }
                    $amortized_payment = round(determine_amortized_payment($interest_rate, $loan->principal, $period), $loan->decimals);

                    // $amortized_payment_fee = round(determine_amortized_payment_fee($charges_option->amount/100, 180740, $period), $loan->decimals);
                    // if($i==1){
                    //     $Fee = ($charges_option->amount/100) * $loan->principal;
                    // }else{
                    //     $Fee = ($charges_option->amount/100) * $balance;
                    // }

                    // determine if we have grace period for interest
                    $interest = round(round($interest_rate * $balance, $loan->decimals), $loan->decimals);

                    if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round(($amortized_payment - $interest), $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round(($amortized_payment - $interest) * $loan->principal_frequency, $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } else {
                        $principal = round(($amortized_payment - $interest), $loan->decimals);
                    }

                    if ($loan->grace_on_interest_charged >= $i) {
                        $loan_repayment_schedule->interest = 0;
                    } else {
                        $loan_repayment_schedule->interest = $interest;
                    }

                    if ($i == $period) {
                        // account for values lost during rounding
                        $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                    } else {
                        $loan_repayment_schedule->principal = $principal;
                    }

                    // $loan_repayment_schedule->principal_repaid_derived = $amortized_payment_fee;
                    // $loan_repayment_schedule->principal_written_off_derived = $amortized_payment_fee-$Fee;
                    // $loan_repayment_schedule->interest_repaid_derived = $amortized_payment;

                    // determine next balance
                    $balance = ($balance - $principal);
                }

                if ($loan->amortization_method == 'equal_principal_payments') {
                    $interest_rate = determine_period_interest_rate_equal_principal_payments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;

                    // if($loan->repayment_frequency=="2"){
                    //     $interest_rate = $interest_rate*2;
                    // }
                    if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round($loan->principal / $period, $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round(($loan->principal / $period) * $loan->principal_frequency, $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } else {
                        $principal = round($loan->principal / $period, $loan->decimals);
                    }
                    // determine if we have grace period for interest
                    // if($loan->repayment_frequency==2){
                    //     $interest = round(round(($interest_rate * $balance) * $num_days * $loan->repayment_frequency, $loan->decimals), $loan->decimals);

                    // }else{

                    // }

                    $interest = round(round(($interest_rate * $balance) * $num_days, $loan->decimals), $loan->decimals);
                    if ($loan->grace_on_interest_charged >= $i) {
                        $loan_repayment_schedule->interest = 0;
                    } else {
                        $loan_repayment_schedule->interest = $interest;
                    }
                    if ($i == $period) {
                        // account for values lost during rounding
                        $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                    } else {
                        $loan_repayment_schedule->principal = $principal;
                    }
                    // determine next balance
                    $balance = ($balance - $principal);
                }
            }

            if ($loan->repayment_frequency_type == 'months') {

                $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');

                if ($loan->repayment_frequency_type == 'months') {
                    $next_payment_date = Carbon::parse($orig_due_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                    // dd($payment_from_date);
                } else {
                    $next_payment_date = Carbon::parse($orig_due_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                }
            } elseif ($loan->repayment_frequency_type == 'weeks') {

                $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');
                $orig_payment_from_date = Carbon::parse($orig_due_date)->add(0, 'day')->format('Y-m-d');

                if ($loan->repayment_frequency_type == 'months') {
                    $next_payment_date = Carbon::parse($next_payment_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                } else {

                    if ($loan->loan_product->fix_payment_day == 1) {

                        if ($loan->repayment_frequency == '2' && $loan->repayment_frequency_type == 'weeks') {

                            $numofdays = \Carbon\Carbon::parse($first_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($second_payment_date));
                            $first_day = date('d', strtotime($first_payment_date));
                            $second_day = date('d', strtotime($second_payment_date));
                            $step = get_stepFor2Weekly($loan->id, $i);

                            if ($i <= 1) {
                                $next_payment_date = Carbon::parse($next_payment_date)->add($numofdays, 'Day')->format('Y-m-d');
                            }
                            if ($i > 1) {

                                echo $next_payment_date = Carbon::parse($next_payment_date)->add($numofdays, 'Day')->format('Y-m-d');
                                echo '<br/>';
                                $numofdays = get_FirstAndNextPaymentDate($first_payment_date, $second_payment_date, $next_payment_date, $step, $i);
                            }
                        } elseif ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                            $next_payment_date = Carbon::parse($orig_due_date)->add(7, 'Day')->format('Y-m-d');
                        } else {
                            $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                        }
                        // if($loan->repayment_frequency=="1" && $loan->repayment_frequency_type=='weeks'){
                        //     $next_payment_date = Carbon::parse($orig_due_date)->add(7+$num, 'Day')->format("Y-m-d");

                        // }
                    }
                }
            } else {

                if ($loan->repayment_frequency_type == 'months') {
                    $payment_from_date = Carbon::parse($payment_from_date)->add(1, 'day')->format('Y-m-d');
                    if ($loan->repayment_frequency_type == 'months') {
                        $next_payment_date = Carbon::parse($payment_from_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                    } else {
                        $next_payment_date = Carbon::parse($orig_due_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                    }
                } else {
                    $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');

                    if ($loan->repayment_frequency_type == 'months') {
                        $next_payment_date = Carbon::parse($next_payment_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                    } else {

                        if ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                            $next_payment_date = Carbon::parse($orig_due_date)->add(7, 'Day')->format('Y-m-d');
                        } else {
                            $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                        }
                        // $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format("Y-m-d");

                    }
                }
            }

            // if($i==$period){
            //     $over_amount = $loan->principal-$total_principal;
            //     $loan_repayment_schedule->principal = $principal - ($loan_repayment_schedule->principal - $over_amount);
            //     dd($loan_repayment_schedule->principal);
            // }

            $total_principal = $total_principal + $loan_repayment_schedule->principal;
            $total_interest = $total_interest + $loan_repayment_schedule->interest;
            $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest;
            $loan_repayment_schedule->balance = $loan->principal - $total_principal;
            $loan_repayment_schedule->branch_id = $loan->branch_id;
            $loan_repayment_schedule->step = get_stepFor2Weekly($loan->id, $loan_repayment_schedule->installment);
            $loan_repayment_schedule->save();
            // $loan->repayment_frequency_type = "days";

        }

        $loan->expected_maturity_date = $next_payment_date;
        $loan->principal_disbursed_derived = $total_principal;
        $loan->interest_disbursed_derived = $total_interest;

        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Disbursed';
        $loan_history->save();

        // add disbursal transaction
        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->payment_detail_id = $payment_detail->id;
        $loan_transaction->name = trans_choice('loan::general.disbursement', 1);
        $loan_transaction->loan_transaction_type_id = 1;
        $loan_transaction->submitted_on = $loan->disbursed_on_date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $total_principal;
        $loan_transaction->debit = $total_principal;
        $disbursal_transaction_id = $loan_transaction->id;
        $loan_transaction->save();

        // add interest transaction
        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->name = trans_choice('loan::general.interest', 1).' '.$loan_transaction->name = trans_choice('loan::general.applied', 1);
        $loan_transaction->loan_transaction_type_id = 11;
        $loan_transaction->submitted_on = $loan->disbursed_on_date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $total_interest;
        $loan_transaction->debit = $total_interest;
        $loan_transaction->save();

        $installment_fees = 0;
        $disbursement_fees = 0;

        foreach ($loan->charges as $key) {
            // disbursement

            if ($key->loan_charge_type_id == 1) {
                if ($key->loan_charge_option_id == 1) {
                    $key->calculated_amount = $key->amount;
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 2) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 3) {
                    $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 4) {
                    $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 5) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 6) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 7) {
                    if ($key->type == 'fix amount') {
                        $key->calculated_amount = round(($key->amount), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    } else {
                        $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    }
                }
            }
            // installment_fee
            if ($key->loan_charge_type_id == 3) {
                if ($key->loan_charge_option_id == 1) {
                    $key->calculated_amount = $key->amount;
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 2) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 3) {
                    $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 4) {
                    $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 5) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 6) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 7) {
                    $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 8) {

                    $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                // create transaction
                $loan_transaction = new LoanTransaction;
                $loan_transaction->created_by_id = Auth::id();
                $loan_transaction->loan_id = $loan->id;
                $loan_transaction->branch_id = $loan->branch_id;
                $loan_transaction->name = trans_choice('loan::general.fee', 1).' '.$loan_transaction->name = trans_choice('loan::general.applied', 1);
                $loan_transaction->loan_transaction_type_id = 10;
                $loan_transaction->submitted_on = $loan->disbursed_on_date;
                $loan_transaction->created_on = date('Y-m-d');
                $loan_transaction->amount = $key->calculated_amount;
                $loan_transaction->debit = $key->calculated_amount;
                $loan_transaction->reversible = 1;
                $loan_transaction->save();
                $key->loan_transaction_id = $loan_transaction->id;
                $key->save();

                // add the charges to the schedule
                foreach ($loan->repayment_schedules as $loan_repayment_schedule) {

                    if ($key->loan_charge_option_id == 2) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->principal / 100), $loan->decimals);
                    } elseif ($key->loan_charge_option_id == 3) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * ($loan_repayment_schedule->interest + $loan_repayment_schedule->principal) / 100), $loan->decimals);
                    } elseif ($key->loan_charge_option_id == 4) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->interest / 100), $loan->decimals);
                    }
                    // elseif($key->loan_charge_option_id == 5) {
                    //     if($loan_repayment_schedule->installment==1){
                    //         $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan->principal / 100), $loan->decimals);
                    //     }else{
                    //         $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->balance / 100), $loan->decimals);
                    //     }

                    // }
                    elseif ($key->loan_charge_option_id == 5 && $key->is_calu_principal == 1) {
                        if ($loan->amortization_method == 'equal_principal_payments' && $loan->interest_methodology == 'declining_balance') {
                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * ($loan_repayment_schedule->balance + $loan_repayment_schedule->principal) / 100), $loan->decimals);
                        } else {
                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->balance / 100), $loan->decimals);
                        }
                    } elseif ($key->loan_charge_option_id == 8 && $key->is_calu_principal == 1) {
                        if ($loan->amortization_method == 'equal_principal_payments' && $loan->interest_methodology == 'declining_balance') {
                            $total_fee = $key->amount * ($loan_repayment_schedule->balance + $loan_repayment_schedule->principal) / 100;

                            $fee = determine_period_fee_installments_days(round($total_fee, 0), $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency);

                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round($fee * $loan_repayment_schedule->num_days, 0);
                        } else {
                            $total_fee = $key->amount * ($loan_repayment_schedule->balance + $loan_repayment_schedule->principal) / 100;
                            $fee = determine_period_fee_installments_days(round($total_fee, 0), $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency);
                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + $fee * $num_days;
                        }
                    } else {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round($key->calculated_amount, $loan->decimals);
                    }

                    $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest + $loan_repayment_schedule->fees;
                    $loan_repayment_schedule->save();
                }
            }
        }
        if ($disbursement_fees > 0) {
            $loan_transaction = new LoanTransaction;
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->branch_id = $loan->branch_id;
            $loan_transaction->name = trans_choice('loan::general.disbursement', 1).' '.$loan_transaction->name = trans_choice('loan::general.charge', 2);
            $loan_transaction->loan_transaction_type_id = 5;
            $loan_transaction->submitted_on = $loan->disbursed_on_date;
            $loan_transaction->created_on = date('Y-m-d');
            $loan_transaction->amount = $disbursement_fees;
            $loan_transaction->credit = $disbursement_fees;
            $loan_transaction->fees_repaid_derived = $disbursement_fees;
            $loan_transaction->save();
            $disbursement_fees_transaction_id = $loan_transaction->id;
        }

        $loan->disbursement_charges = $disbursement_fees;
        $loan->save();
        $transaction_number = uniqid();
        // check if accounting is enabled
        if ($loan->loan_product->accounting_rule == 'cash' || $loan->loan_product->accounting_rule == 'accrual_periodic' || $loan->loan_product->accounting_rule == 'accrual_upfront') {
            // loan disbursal
            // credit account
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->client_id = $loan->client_id;
            $journal_entry->branch_id = $loan->branch_id;
            $journal_entry->currency_id = $loan->currency_id;
            $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
            $journal_entry->transaction_type = 'loan_disbursement';
            $journal_entry->date = $loan->disbursed_on_date;
            $date = explode('-', $loan->disbursed_on_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $loan->principal;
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
            $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
            $journal_entry->transaction_type = 'loan_disbursement';
            $journal_entry->date = $loan->disbursed_on_date;
            $date = explode('-', $loan->disbursed_on_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->debit = $loan->principal;
            $journal_entry->reference = $loan->id;
            $journal_entry->save();
            //
            if ($disbursement_fees > 0) {
                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                $journal_entry->transaction_type = 'repayment_at_disbursement';
                $journal_entry->date = $loan->disbursed_on_date;
                $date = explode('-', $loan->disbursed_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $disbursement_fees;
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
                $journal_entry->transaction_type = 'repayment_at_disbursement';
                $journal_entry->date = $loan->disbursed_on_date;
                $date = explode('-', $loan->disbursed_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $disbursement_fees;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }
        }
        $is_contract_loan = LoanContract::where('loan_id', $loan->id)->where('contract_type_id', 1)->count();
        $is_contract_collateral = LoanContract::where('loan_id', $loan->id)->where('contract_type_id', 2)->count();
        if ($is_contract_loan == 0) {
            // save contract
            $contract_no = LoanContract::where('contract_type_id', 1)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
            $contract = new LoanContract;
            $contract->contract_type_id = 1;
            $contract->contract_no = $contract_no + 1;
            $contract->name = 'កិច្ចសន្យាកម្ចីបរិភោគ';
            $contract->branch_id = $loan->branch_id;
            $contract->created_by_id = Auth::id();
            $contract->client_id = $loan->client_id;
            $contract->loan_id = $loan->id;
            $contract->loan_product_id = $loan->loan_product->id;
            $contract->status = 1;
            $contract->save();
        }
        if ($is_contract_collateral == 0) {
            $contract_no = LoanContract::where('contract_type_id', 2)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
            $contract = new LoanContract;
            $contract->contract_type_id = 2;
            $contract->name = 'កិច្ចសន្យាដាក់បញ្ចាំ';
            $contract->branch_id = $loan->branch_id;
            $contract->contract_no = $contract_no + 1;
            $contract->created_by_id = Auth::id();
            $contract->client_id = $loan->client_id;
            $contract->loan_id = $loan->id;
            $contract->loan_product_id = $loan->loan_product->id;
            $contract->status = 1;
            $contract->save();
        }
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Disburse Loan');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));

        // return redirect('loan/' . $loan->id . '/show');
    }

    public function disburse_loan(Request $request, $id)
    {

        // LoanController::undo_disbursement($request, $id);
        $request->validate([
            'disbursed_on_date' => ['required', 'date'],
            'first_payment_date' => ['required', 'date', 'after:disbursed_on_date'],
            'payment_type_id' => ['required'],
        ]);

        $loan = Loan::find($id);
        $client = Client::where('id', $loan->client_id)->first();
        $charges_option = LoanLinkedCharge::where('loan_id', $id)->first();
        if ($loan->status != 'approved') {
            \flash(trans_choice('loan::general.loan', 1).' '.trans_choice('core::general.not', 1).' '.trans_choice('loan::general.approved', 1))->warning()->important();

            return redirect()->back();
        }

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
        $payment_detail->save();

        $previous_status = $loan->status;
        $loan->disbursed_by_user_id = Auth::id();
        $loan->disbursed_on_date = $request->disbursed_on_date;
        $loan->first_payment_date = $request->first_payment_date;
        $loan->principal = $loan->approved_amount;
        $loan->status = 'active';
        $loan->account_number = get_branchName($loan->branch_id)->brcode.'-'.$client->client_code.'-'.sprintf("%'.01d", $loan->cycle);

        // prepare loan schedule
        // determine interest rate

        $method_days = 0;

        $balance = round($loan->principal, $loan->decimals);
        if ($loan->repayment_frequency > 1 && $loan->repayment_frequency_type == 'weeks') {
            $period = $loan->loan_term;
        } else {
            $period = ($loan->loan_term / $loan->repayment_frequency);
        }

        $payment_from_date = $request->disbursed_on_date;
        $next_payment_date = $request->first_payment_date;
        $orig_payment_from_date = $request->disbursed_on_date;
        $total_principal = 0;
        $total_interest = 0;
        $num_days = 0;
        $j = 0;
        $first_payment_date = '';
        $second_payment_date = $loan->second_payment_date;
        $num_pre = 0;

        for ($i = 1; $i <= $period; $i++) {

            $j++;
            $loan_repayment_schedule = new LoanRepaymentSchedule;
            $loan_repayment_schedule->created_by_id = Auth::id();
            $loan_repayment_schedule->loan_id = $loan->id;
            $loan_repayment_schedule->installment = $i;
            $loan_repayment_schedule->orig_due_date = $next_payment_date;
            $orig_due_date = $next_payment_date;

            $num = 0;
            if (get_checkholiday($next_payment_date) == true) {
                $num = get_nextpayment_num($next_payment_date, get_nextpayment_date($next_payment_date));
                if ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                    $next_payment_date = get_nextpayment_LastHolidaydate($next_payment_date);
                } else {
                    $next_payment_date = get_nextpayment_date($next_payment_date);
                }

                // $next_payment_date = get_nextpayment_date($next_payment_date);
                $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                if ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                    if ($num_days < 5) {
                        $next_payment_date = get_nextpayment_date($orig_due_date);
                    } else {
                        $next_payment_date = get_nextpayment_LastHolidaydate($next_payment_date);
                    }
                } else {
                    $next_payment_date = get_nextpayment_date($next_payment_date);
                }
                $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));

                if ($num > 0) {
                    $num_days = $num_days + 1;
                } else {
                    if ($i > 1) {
                        $num_days = $num_days + 1;
                    }
                }
            } else {
                $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
                if ($i > 1) {
                    $num_days = $num_days + 1;
                }
                // dd($next_payment_date);
            }
            // if($i>1){
            //    dd($num_days);
            // }

            $loan_repayment_schedule->orig_from_date = $orig_payment_from_date;
            $loan_repayment_schedule->due_date = $next_payment_date;

            if ($i == 1) {
                $first_payment_date = $next_payment_date;
            }

            $loan_repayment_schedule->from_date = $payment_from_date;
            $date = explode('-', $next_payment_date);
            $loan_repayment_schedule->month = $date[1];
            $loan_repayment_schedule->year = $date[0];
            $loan_repayment_schedule->over_num_days = $num;
            $loan_repayment_schedule->num_days = $num_days;
            $loan_repayment_schedule->name_days = Carbon::parse($next_payment_date)->format('l');

            // determine which method to use
            // flat  method
            if ($loan->interest_methodology == 'flat') {
                $interest_rate = determine_period_interest_rate($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;
                // if($loan->repayment_frequency==2){
                //     $interest_rate = $interest_rate * 2;
                // }

                if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                    if ($j == $loan->principal_frequency) {
                        $j = 0;
                        $principal = round(($loan->principal / $period), $loan->decimals);
                    } else {
                        $principal = 0;
                    }
                } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                    if ($j == $loan->principal_frequency) {
                        $j = 0;
                        $principal = round(($loan->principal / $period) * $loan->principal_frequency, $loan->decimals);
                    } else {
                        $principal = 0;
                    }
                } else {
                    $principal = round($loan->principal / $period, $loan->decimals);
                }

                $interest = round($interest_rate * $loan->principal, $loan->decimals);
                if ($loan->grace_on_interest_charged >= $i) {
                    $loan_repayment_schedule->interest = 0;
                } else {
                    $loan_repayment_schedule->interest = $interest;
                }
                if ($i == $period) {
                    // account for values lost during rounding
                    $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                } else {
                    $loan_repayment_schedule->principal = $principal;
                }
                // determine next balance
                $balance = ($balance - $principal);
            }

            // reducing balance
            if ($loan->interest_methodology == 'declining_balance') {
                if ($loan->amortization_method == 'equal_installments') {
                    if ($loan->repayment_frequency == 2) {
                        $interest_rate = determine_period_interest_rate_equal_installments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency);
                        // $interest_rate = $interest_rate * 2;
                    } else {
                        $interest_rate = determine_period_interest_rate_equal_installments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;
                    }
                    $amortized_payment = round(determine_amortized_payment($interest_rate, $loan->principal, $period), $loan->decimals);

                    // $amortized_payment_fee = round(determine_amortized_payment_fee($charges_option->amount/100, 180740, $period), $loan->decimals);
                    // if($i==1){
                    //     $Fee = ($charges_option->amount/100) * $loan->principal;
                    // }else{
                    //     $Fee = ($charges_option->amount/100) * $balance;
                    // }

                    // determine if we have grace period for interest
                    $interest = round(round($interest_rate * $balance, $loan->decimals), $loan->decimals);

                    if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round(($amortized_payment - $interest), $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round(($amortized_payment - $interest) * $loan->principal_frequency, $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } else {
                        $principal = round(($amortized_payment - $interest), $loan->decimals);
                    }

                    if ($loan->grace_on_interest_charged >= $i) {
                        $loan_repayment_schedule->interest = 0;
                    } else {
                        $loan_repayment_schedule->interest = $interest;
                    }

                    if ($i == $period) {
                        // account for values lost during rounding
                        $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                    } else {
                        $loan_repayment_schedule->principal = $principal;
                    }

                    // $loan_repayment_schedule->principal_repaid_derived = $amortized_payment_fee;
                    // $loan_repayment_schedule->principal_written_off_derived = $amortized_payment_fee-$Fee;
                    // $loan_repayment_schedule->interest_repaid_derived = $amortized_payment;

                    // determine next balance
                    $balance = ($balance - $principal);
                }

                if ($loan->amortization_method == 'equal_principal_payments') {
                    $interest_rate = determine_period_interest_rate_equal_principal_payments($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency) / $loan->repayment_frequency;

                    // if($loan->repayment_frequency=="2"){
                    //     $interest_rate = $interest_rate*2;
                    // }
                    if ($loan->principal_frequency > 1 && $loan->principal_frequency == $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round($loan->principal / $period, $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } elseif ($loan->principal_frequency > 1 && $loan->principal_frequency != $period) {
                        if ($j == $loan->principal_frequency) {
                            $j = 0;
                            $principal = round(($loan->principal / $period) * $loan->principal_frequency, $loan->decimals);
                        } else {
                            $principal = 0;
                        }
                    } else {
                        $principal = round($loan->principal / $period, $loan->decimals);
                    }
                    // determine if we have grace period for interest
                    // if($loan->repayment_frequency==2){
                    //     $interest = round(round(($interest_rate * $balance) * $num_days * $loan->repayment_frequency, $loan->decimals), $loan->decimals);

                    // }else{

                    // }

                    $interest = round(round(($interest_rate * $balance) * $num_days, $loan->decimals), $loan->decimals);
                    if ($loan->grace_on_interest_charged >= $i) {
                        $loan_repayment_schedule->interest = 0;
                    } else {
                        $loan_repayment_schedule->interest = $interest;
                    }
                    if ($i == $period) {
                        // account for values lost during rounding
                        $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                    } else {
                        $loan_repayment_schedule->principal = $principal;
                    }
                    // determine next balance
                    $balance = ($balance - $principal);
                }
            }

            if ($loan->repayment_frequency_type == 'months') {

                $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');

                if ($loan->repayment_frequency_type == 'months') {
                    $next_payment_date = Carbon::parse($orig_due_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                    // dd($payment_from_date);
                } else {
                    $next_payment_date = Carbon::parse($orig_due_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                }
            } elseif ($loan->repayment_frequency_type == 'weeks') {

                $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');
                $orig_payment_from_date = Carbon::parse($orig_due_date)->add(0, 'day')->format('Y-m-d');

                if ($loan->repayment_frequency_type == 'months') {
                    $next_payment_date = Carbon::parse($next_payment_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                } else {

                    if ($loan->loan_product->fix_payment_day == 1) {

                        if ($loan->repayment_frequency == '2' && $loan->repayment_frequency_type == 'weeks') {

                            $numofdays = \Carbon\Carbon::parse($first_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($second_payment_date));
                            $first_day = date('d', strtotime($first_payment_date));
                            $second_day = date('d', strtotime($second_payment_date));
                            $step = get_stepFor2Weekly($loan->id, $i);

                            if ($i <= 1) {
                                $next_payment_date = Carbon::parse($next_payment_date)->add($numofdays, 'Day')->format('Y-m-d');
                            }
                            if ($i > 1) {

                                echo $next_payment_date = Carbon::parse($next_payment_date)->add($numofdays, 'Day')->format('Y-m-d');
                                echo '<br/>';
                                $numofdays = get_FirstAndNextPaymentDate($first_payment_date, $second_payment_date, $next_payment_date, $step, $i);
                            }
                        } elseif ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                            $next_payment_date = Carbon::parse($orig_due_date)->add(7, 'Day')->format('Y-m-d');
                        } else {
                            $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                        }
                        // if($loan->repayment_frequency=="1" && $loan->repayment_frequency_type=='weeks'){
                        //     $next_payment_date = Carbon::parse($orig_due_date)->add(7+$num, 'Day')->format("Y-m-d");

                        // }
                    }
                }
            } else {

                if ($loan->repayment_frequency_type == 'months') {
                    $payment_from_date = Carbon::parse($payment_from_date)->add(1, 'day')->format('Y-m-d');
                    if ($loan->repayment_frequency_type == 'months') {
                        $next_payment_date = Carbon::parse($payment_from_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                    } else {
                        $next_payment_date = Carbon::parse($orig_due_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                    }
                } else {
                    $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');

                    if ($loan->repayment_frequency_type == 'months') {
                        $next_payment_date = Carbon::parse($next_payment_date)->addMonthsNoOverflow($loan->repayment_frequency)->format('Y-m-d');
                    } else {

                        if ($loan->repayment_frequency == '1' && $loan->repayment_frequency_type == 'weeks') {
                            $next_payment_date = Carbon::parse($orig_due_date)->add(7, 'Day')->format('Y-m-d');
                        } else {
                            $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format('Y-m-d');
                        }
                        // $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format("Y-m-d");

                    }
                }
            }

            // if($i==$period){
            //     $over_amount = $loan->principal-$total_principal;
            //     $loan_repayment_schedule->principal = $principal - ($loan_repayment_schedule->principal - $over_amount);
            //     dd($loan_repayment_schedule->principal);
            // }

            $total_principal = $total_principal + $loan_repayment_schedule->principal;
            $total_interest = $total_interest + $loan_repayment_schedule->interest;
            $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest;
            $loan_repayment_schedule->balance = $loan->principal - $total_principal;
            $loan_repayment_schedule->branch_id = $loan->branch_id;
            $loan_repayment_schedule->step = get_stepFor2Weekly($loan->id, $loan_repayment_schedule->installment);
            $loan_repayment_schedule->save();
            // $loan->repayment_frequency_type = "days";

        }

        $loan->expected_maturity_date = $next_payment_date;
        $loan->principal_disbursed_derived = $total_principal;
        $loan->interest_disbursed_derived = $total_interest;

        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Disbursed';
        $loan_history->save();

        // add disbursal transaction
        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->payment_detail_id = $payment_detail->id;
        $loan_transaction->name = trans_choice('loan::general.disbursement', 1);
        $loan_transaction->loan_transaction_type_id = 1;
        $loan_transaction->submitted_on = $loan->disbursed_on_date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $total_principal;
        $loan_transaction->debit = $total_principal;
        $disbursal_transaction_id = $loan_transaction->id;
        $loan_transaction->save();

        // add interest transaction
        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->name = trans_choice('loan::general.interest', 1).' '.$loan_transaction->name = trans_choice('loan::general.applied', 1);
        $loan_transaction->loan_transaction_type_id = 11;
        $loan_transaction->submitted_on = $loan->disbursed_on_date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $total_interest;
        $loan_transaction->debit = $total_interest;
        $loan_transaction->save();

        $installment_fees = 0;
        $disbursement_fees = 0;

        foreach ($loan->charges as $key) {
            // disbursement

            if ($key->loan_charge_type_id == 1) {
                if ($key->loan_charge_option_id == 1) {
                    $key->calculated_amount = $key->amount;
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 2) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 3) {
                    $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 4) {
                    $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 5) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 6) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $key->amount_paid_derived = $key->calculated_amount;
                    $key->is_paid = 1;
                    $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 7) {
                    if ($key->type == 'fix amount') {
                        $key->calculated_amount = round(($key->amount), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    } else {
                        $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    }
                }
            }
            // installment_fee
            if ($key->loan_charge_type_id == 3) {
                if ($key->loan_charge_option_id == 1) {
                    $key->calculated_amount = $key->amount;
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 2) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 3) {
                    $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 4) {
                    $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 5) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 6) {
                    $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 7) {
                    $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                if ($key->loan_charge_option_id == 8) {

                    $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                    $installment_fees = $installment_fees + $key->calculated_amount;
                }
                // create transaction
                $loan_transaction = new LoanTransaction;
                $loan_transaction->created_by_id = Auth::id();
                $loan_transaction->loan_id = $loan->id;
                $loan_transaction->branch_id = $loan->branch_id;
                $loan_transaction->name = trans_choice('loan::general.fee', 1).' '.$loan_transaction->name = trans_choice('loan::general.applied', 1);
                $loan_transaction->loan_transaction_type_id = 10;
                $loan_transaction->submitted_on = $loan->disbursed_on_date;
                $loan_transaction->created_on = date('Y-m-d');
                $loan_transaction->amount = $key->calculated_amount;
                $loan_transaction->debit = $key->calculated_amount;
                $loan_transaction->reversible = 1;
                $loan_transaction->save();
                $key->loan_transaction_id = $loan_transaction->id;
                $key->save();

                // add the charges to the schedule
                foreach ($loan->repayment_schedules as $loan_repayment_schedule) {

                    if ($key->loan_charge_option_id == 2) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->principal / 100), $loan->decimals);
                    } elseif ($key->loan_charge_option_id == 3) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * ($loan_repayment_schedule->interest + $loan_repayment_schedule->principal) / 100), $loan->decimals);
                    } elseif ($key->loan_charge_option_id == 4) {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->interest / 100), $loan->decimals);
                    }
                    // elseif($key->loan_charge_option_id == 5) {
                    //     if($loan_repayment_schedule->installment==1){
                    //         $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan->principal / 100), $loan->decimals);
                    //     }else{
                    //         $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->balance / 100), $loan->decimals);
                    //     }

                    // }
                    elseif ($key->loan_charge_option_id == 5 && $key->is_calu_principal == 1) {
                        if ($loan->amortization_method == 'equal_principal_payments' && $loan->interest_methodology == 'declining_balance') {
                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * ($loan_repayment_schedule->balance + $loan_repayment_schedule->principal) / 100), $loan->decimals);
                        } else {
                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->balance / 100), $loan->decimals);
                        }
                    } elseif ($key->loan_charge_option_id == 8 && $key->is_calu_principal == 1) {
                        if ($loan->amortization_method == 'equal_principal_payments' && $loan->interest_methodology == 'declining_balance') {
                            $total_fee = $key->amount * ($loan_repayment_schedule->balance + $loan_repayment_schedule->principal) / 100;

                            $fee = determine_period_fee_installments_days(round($total_fee, 0), $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency);

                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round($fee * $loan_repayment_schedule->num_days, 0);
                        } else {
                            $total_fee = $key->amount * ($loan_repayment_schedule->balance + $loan_repayment_schedule->principal) / 100;
                            $fee = determine_period_fee_installments_days(round($total_fee, 0), $loan->repayment_frequency_type, $loan->interest_rate_type, $loan->repayment_frequency);
                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + $fee * $num_days;
                        }
                    } else {
                        $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round($key->calculated_amount, $loan->decimals);
                    }

                    $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest + $loan_repayment_schedule->fees;
                    $loan_repayment_schedule->save();
                }
            }
        }
        if ($disbursement_fees > 0) {
            $loan_transaction = new LoanTransaction;
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->branch_id = $loan->branch_id;
            $loan_transaction->name = trans_choice('loan::general.disbursement', 1).' '.$loan_transaction->name = trans_choice('loan::general.charge', 2);
            $loan_transaction->loan_transaction_type_id = 5;
            $loan_transaction->submitted_on = $loan->disbursed_on_date;
            $loan_transaction->created_on = date('Y-m-d');
            $loan_transaction->amount = $disbursement_fees;
            $loan_transaction->credit = $disbursement_fees;
            $loan_transaction->fees_repaid_derived = $disbursement_fees;
            $loan_transaction->save();
            $disbursement_fees_transaction_id = $loan_transaction->id;
        }

        $loan->disbursement_charges = $disbursement_fees;
        $loan->save();
        $transaction_number = uniqid();
        // check if accounting is enabled
        if ($loan->loan_product->accounting_rule == 'cash' || $loan->loan_product->accounting_rule == 'accrual_periodic' || $loan->loan_product->accounting_rule == 'accrual_upfront') {
            // loan disbursal
            // credit account
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->client_id = $loan->client_id;
            $journal_entry->branch_id = $loan->branch_id;
            $journal_entry->currency_id = $loan->currency_id;
            $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
            $journal_entry->transaction_type = 'loan_disbursement';
            $journal_entry->date = $loan->disbursed_on_date;
            $date = explode('-', $loan->disbursed_on_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $loan->principal;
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
            $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
            $journal_entry->transaction_type = 'loan_disbursement';
            $journal_entry->date = $loan->disbursed_on_date;
            $date = explode('-', $loan->disbursed_on_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->debit = $loan->principal;
            $journal_entry->reference = $loan->id;
            $journal_entry->save();
            //
            if ($disbursement_fees > 0) {
                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                $journal_entry->transaction_type = 'repayment_at_disbursement';
                $journal_entry->date = $loan->disbursed_on_date;
                $date = explode('-', $loan->disbursed_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $disbursement_fees;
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
                $journal_entry->transaction_type = 'repayment_at_disbursement';
                $journal_entry->date = $loan->disbursed_on_date;
                $date = explode('-', $loan->disbursed_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $disbursement_fees;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }
        }
        $is_contract_loan = LoanContract::where('loan_id', $loan->id)->where('contract_type_id', 1)->count();
        $is_contract_collateral = LoanContract::where('loan_id', $loan->id)->where('contract_type_id', 2)->count();
        if ($is_contract_loan == 0) {
            // save contract
            $contract_no = LoanContract::where('contract_type_id', 1)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
            $contract = new LoanContract;
            $contract->contract_type_id = 1;
            $contract->contract_no = $contract_no + 1;
            $contract->name = 'កិច្ចសន្យាកម្ចីបរិភោគ';
            $contract->branch_id = $loan->branch_id;
            $contract->created_by_id = Auth::id();
            $contract->client_id = $loan->client_id;
            $contract->loan_id = $loan->id;
            $contract->loan_product_id = $loan->loan_product->id;
            $contract->status = 1;
            $contract->save();
        }
        if ($is_contract_collateral == 0) {
            $contract_no = LoanContract::where('contract_type_id', 2)->where('branch_id', Auth::user()->branch_id)->max('contract_no');
            $contract = new LoanContract;
            $contract->contract_type_id = 2;
            $contract->name = 'កិច្ចសន្យាដាក់បញ្ចាំ';
            $contract->branch_id = $loan->branch_id;
            $contract->contract_no = $contract_no + 1;
            $contract->created_by_id = Auth::id();
            $contract->client_id = $loan->client_id;
            $contract->loan_id = $loan->id;
            $contract->loan_product_id = $loan->loan_product->id;
            $contract->status = 1;
            $contract->save();
        }
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Disburse Loan');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function undo_disbursement(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->disbursed_by_user_id = null;
        $loan->disbursed_on_date = null;
        $loan->status = 'approved';
        $loan->disbursed_notes = null;
        $loan->save();
        // destroy loan repayment schedules
        LoanLinkedCharge::where('loan_id', $loan->id)->update(['loan_transaction_id' => null]);
        LoanRepaymentSchedule::where('loan_id', $loan->id)->delete();
        LoanTransaction::where('loan_id', $loan->id)->delete();
        // LoanContract::where('loan_id',$loan->id)->delete();

        // reverse journal entries
        JournalEntry::whereIn('transaction_type', ['repayment_at_disbursement', 'loan_disbursement', 'loan_repayment', 'Repayment'])->where('reference', $loan->id)->update(['reversed' => 1]);
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Undisbursed';
        $loan_history->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Undo Loan Disbursement');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function undo_restructure(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->disbursed_by_user_id = null;
        $loan->disbursed_on_date = null;
        $loan->status = 'approved';
        $loan->disbursed_notes = null;
        $loan->save();
        // destroy loan repayment schedules
        LoanLinkedCharge::where('loan_id', $loan->id)->update(['loan_transaction_id' => null]);
        LoanRepaymentSchedule::where('loan_id', $loan->id)->delete();
        LoanTransaction::where('loan_id', $loan->id)->delete();
        LoanContract::where('loan_id', $loan->id)->delete();

        // reverse journal entries
        JournalEntry::whereIn('transaction_type', ['repayment_at_disbursement', 'loan_disbursement', 'loan_repayment'])->where('reference', $loan->id)->update(['reversed' => 1]);
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Undisbursed';
        $loan_history->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Undo Loan Disbursement');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return Response
     */

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }

    // transactions
    public function show_transaction($id)
    {
        $loan_transaction = LoanTransaction::with('payment_detail')->with('loan')->find($id);

        return theme_view('loan::loan_transaction.show', compact('loan_transaction'));
    }

    public function pdf_transaction($id)
    {
        $loan_transaction = LoanTransaction::with('payment_detail')->with('loan')->find($id);
        $pdf = PDF::loadView(theme_view_file('loan::loan_transaction.pdf'), compact('loan_transaction'));

        return $pdf->download(trans_choice('loan::general.transaction', 1).' '.trans_choice('loan::general.detail', 2).'.pdf');
    }

    public function print_transaction($id)
    {
        $loan_transaction = LoanTransaction::with('payment_detail')->with('loan')->find($id);

        return theme_view('loan::loan_transaction.print', compact('loan_transaction'));
    }

    // schedules
    public function email_schedule($id)
    {
        $loan = Loan::with('repayment_schedules')->find($id);
        // return theme_view('loan::loan_schedule.email', compact('loan'));
    }

    public function pdf_schedule($id)
    {
        $loan = Loan::with('repayment_schedules')->find($id);
        $pdf = PDF::loadView(theme_view_file('loan::loan_schedule.pdf'), compact('loan'))->setPaper('a4', 'landscape');

        return $pdf->download(trans_choice('loan::general.repayment', 1).' '.trans_choice('loan::general.schedule', 1).'.pdf');
    }

    public function print_schedule($id)
    {
        $loan = Loan::with('repayment_schedules', 'group', 'loan_contract', 'next_of_kins')
            ->find($id);
        $qrcode = QrCodeBank::where('branch_id', auth::user()->branch_id)->first();
        if ($loan->repayment_frequency_type != 'days') {
            return theme_view('loan::loan_schedule.print_w_m', compact('loan', 'qrcode'));
        } else {
            return theme_view('loan::loan_schedule.print', compact('loan', 'qrcode'));
        }
    }

    public function printschedule_list(Request $request)
    {
        $print = $request->print;

        if ($print == 1) {

            return redirect('loan/'.$request->loan_id.'/schedule/print');
        }
        if ($print == 2) {
            return redirect('loan/contract/'.$request->loan_id.'/print_receipt');
        }
        $clients = loan::join('clients', 'loans.client_id', 'clients.id')
            ->select(DB::raw("CONCAT(clients.first_name,' ',clients.last_name,'-(CID',clients.client_code,')') as names"), 'loans.id')
            ->where('loans.branch_id', Auth::user()->branch_id)
            ->whereIn('loans.status', ['active', 'closed'])
            ->orderBy('loans.id', 'desc')
            ->get();
        JavaScript::put([
            'clients' => $clients,
        ]);

        return theme_view('loan::loan_schedule.index', compact('clients'));
    }

    public function print_office($id)
    {
        $loan = Loan::with('repayment_schedules', 'group', 'loan_contract', 'next_of_kins')
            ->find($id);

        if ($loan->repayment_frequency_type != 'days') {
            return theme_view('loan::loan_schedule.print_w_m_office', compact('loan'));
        } else {
            return theme_view('loan::loan_schedule.print', compact('loan'));
        }

        // if(Auth::user()->branch_id==2){

        // }else{
        //     return theme_view('loan::loan_schedule.print_realestate', compact('loan'));
        // }
    }

    public function print_history($id)
    {
        $loan = Loan::with('repayment_schedules')->find($id);

        return theme_view('loan::loan_schedule.history_print', compact('loan'));
    }

    // repayments
    public function create_repayment($id)
    {

        $payment_types = PaymentType::where('active', 1)->get();
        $loan = loan::find($id);

        $clients = Client::select(DB::raw("CONCAT(first_name,' ',last_name,'-(CID',client_code,')') as names"), 'id')->where('branch_id', Auth::user()->branch_id)->where('id', $loan->client_id)->get();
        $client_id = $clients[0]->id;
        $custom_fields = CustomField::where('category', 'add_repayment')->where('active', 1)->get();
        $users = User::where('branch_id', Auth::user()->branch_id)
            ->select(DB::raw("CONCAT(id,'-',first_name,' ',last_name) as name"), 'id')
            ->get();
        JavaScript::put([
            'clients' => $clients,
            'users' => $users,
        ]);

        return theme_view('loan::loan_repayment.create', compact('id', 'payment_types', 'custom_fields', 'client_id'));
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
        $tranType = 'ប្រតិបត្ដិការចេញពីប្រព័ន្ធ';
        $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;

        $text = "+ $declare\n"
            ."- $loanofficer\n"
            ."- $booking_date\n"
            ."- $currentDate\n"
            ."- $reversed_transaction\n"
            ."- $total_amount\n"
            ."- $pho\n"
            ."- $branch_name\n"
            ."- $tranType\n";

        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
        ]);
    }

    public function sendtotalagramRepaymentApproval($client_id, $loan_id, $amount, $tran_on)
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
        $tranType = 'ប្រតិបត្ដិការអនុម័ត';
        $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;

        $text = "+ $declare\n"
            ."- $loanofficer\n"
            ."- $booking_date\n"
            ."- $currentDate\n"
            ."- $reversed_transaction\n"
            ."- $total_amount\n"
            ."- $pho\n"
            ."- $branch_name\n"
            ."- $tranType\n";

        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
        ]);
    }

    public function store_repayment(Request $request, $id)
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
            $amount = $amount + ($request->amount_kh);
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
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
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

            if ($request->penalties_amount_usd || $request->penalties_amount_kh > 0) {
                $amount_penalties = 0;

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
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->credit = $amount_penalties;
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
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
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
                $journal_entry->credit = $loan_transaction_je->interest_repaid_derived;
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
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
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
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $loan_transaction_je->fees_repaid_derived;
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
                $journal_entry->debit = $loan_transaction_je->fees_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
            }
            //
            // check amount payment > totoal requrid to closed
            if ($amount > $TotalRequiredToClose->total_outstanding) {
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
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }
        }

        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function edit_repayment($id)
    {
        $loan_transaction = LoanTransaction::find($id);
        $payment_types = PaymentType::where('active', 1)->get();
        $custom_fields = CustomField::where('category', 'add_repayment')->where('active', 1)->get();

        return theme_view('loan::loan_repayment.edit', compact('loan_transaction', 'payment_types', 'custom_fields'));
    }

    public function update_repayment(Request $request, $id)
    {
        $request->validate([
            'amount' => ['required', 'numeric'],
            'date' => ['required', 'date'],
            'payment_type_id' => ['required'],
        ]);
        $loan_transaction = LoanTransaction::find($id);
        $loan = $loan_transaction->loan;
        // payment details
        $payment_detail = PaymentDetail::find($loan_transaction->payment_detail_id);
        $payment_detail->payment_type_id = $request->payment_type_id;
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number = $request->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->description = $request->description;
        $payment_detail->save();
        $loan_transaction->submitted_on = $request->date;
        $loan_transaction->amount = $request->amount;
        $loan_transaction->credit = $request->amount;
        $loan_transaction->save();

        activity()->on($loan_transaction)
            ->withProperties(['id' => $loan_transaction->id])
            ->log('Update Loan Repayment');
        // fire transaction updated event
        event(new TransactionUpdated($loan));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function getTotalRequiredToWritenoff_detail($id, $client_id)
    {

        $loan = DB::select(
            "
            SELECT 
                l.id,
                CONCAT(u.first_name,' ',u.last_name) AS loan_offer,
                `GetBalAmt`(`l`.`id`) AS `BalAmt`,
                `GetIntAmt`(`l`.`id`) AS `IntBalAmt`,
                `GetPenAmt`(`l`.`id`) AS `PenBalAmt`,
                `GetChangBalAmt`(`l`.`id`) AS `ChangBalAmt`,
                GetEndingBalanceWrittenOff(l.id) AS total_outstanding
                FROM loans l
            INNER JOIN users u ON u.id = l.loan_officer_id
            where l.client_id=".$client_id." and l.status='written_off'"
        );

        $data = [
            'principal' => number_format($loan[0]->BalAmt, 2),
            'fees' => number_format($loan[0]->ChangBalAmt, 2),
            'loan_officer' => $loan[0]->loan_offer,
            'interest' => number_format($loan[0]->IntBalAmt, 2),
            'penalties' => number_format($loan[0]->PenBalAmt, 2),
            'total_outstanding' => $loan[0]->total_outstanding,
            'loan_id' => $loan[0]->id,
        ];

        return $data;
    }

    public function waive_charge(Request $request, $id)
    {
        $loan_linked_charge = LoanLinkedCharge::with('loan')->with('transaction')->find($id);
        $loan_linked_charge->waived = 1;
        $loan_linked_charge->save();
        $loan = $loan_linked_charge->loan;
        $loan_transaction = $loan_linked_charge->transaction;
        $loan_transaction->credit = $loan_transaction->amount;
        $loan_transaction->debit = $loan_transaction->amount;
        $loan_transaction->reversed = 1;
        $loan_transaction->save();
        if ($loan_linked_charge->loan_charge_type_id == 2 || $loan_linked_charge->loan_charge_type_id == 4 || $loan_linked_charge->loan_charge_type_id == 6 || $loan_linked_charge->loan_charge_type_id == 2 || $loan_linked_charge->loan_charge_type_id == 7 || $loan_linked_charge->loan_charge_type_id == 8) {
            $repayment_schedule = LoanRepaymentSchedule::where('loan_id', $loan->id)->where('due_date', $loan_transaction->due_date)->first();
            if ($loan_linked_charge->is_penalty == 1) {
                $repayment_schedule->penalties_waived_derived = $repayment_schedule->penalties_waived_derived + $loan_linked_charge->calculated_amount;
            } else {
                $repayment_schedule->fees_waived_derived = $repayment_schedule->fees_waived_derived + $loan_linked_charge->calculated_amount;
            }
            $repayment_schedule->save();
        }
        if ($loan_linked_charge->loan_charge_type_id == 3) {
            $amount = 0;
            foreach ($loan->repayment_schedules as $repayment_schedule) {
                if ($loan_linked_charge->loan_charge_option_id == 1) {
                    $amount = $loan_linked_charge->calculated_amount;
                }
                if ($loan_linked_charge->loan_charge_option_id == 2) {
                    $amount = round(($loan_linked_charge->amount * $repayment_schedule->principal / 100), $loan->decimals);
                }
                if ($loan_linked_charge->loan_charge_option_id == 3) {
                    $amount = round(($loan_linked_charge->amount * ($repayment_schedule->interest + $repayment_schedule->principal) / 100), $loan->decimals);
                }
                if ($loan_linked_charge->loan_charge_option_id == 4) {
                    $amount = round(($loan_linked_charge->amount * $repayment_schedule->interest / 100), $loan->decimals);
                }
                if ($loan_linked_charge->loan_charge_option_id == 5) {
                    $amount = round(($loan_linked_charge->amount * $loan->principal / 100), $loan->decimals);
                }
                if ($loan_linked_charge->loan_charge_option_id == 6) {
                    $amount = round(($loan_linked_charge->amount * $loan->principal / 100), $loan->decimals);
                }
                if ($loan_linked_charge->loan_charge_option_id == 7) {
                    $amount = round(($loan_linked_charge->amount * $loan->principal / 100), $loan->decimals);
                }
                $repayment_schedule->fees_waived_derived = $repayment_schedule->fees_waived_derived + $amount;
                $repayment_schedule->save();
            }
        }
        activity()->on($loan_linked_charge)
            ->withProperties(['id' => $loan_linked_charge->id])
            ->log('Waive Loan Charge');
        // fire transaction updated event
        event(new TransactionUpdated($loan));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan->id.'/show');
    }

    public function create_loan_linked_charge($id)
    {
        $loan = Loan::with('loan_product')->with('loan_product.charges')->with('loan_product.charges.charge')->find($id);

        $charges = [];
        foreach ($loan->loan_product->charges as $key) {
            if ($key->charge->loan_charge_type_id == 2) {
                $charges[$key->charge->id] = $key->charge;
            } elseif ($key->charge->loan_charge_type_id == 4) {
                $charges[$key->charge->id] = $key->charge;
            }
        }
        JavaScript::put([
            'charges' => $charges,
        ]);

        return theme_view('loan::loan_linked_charge.create', compact('loan', 'charges'));
    }

    public function store_loan_linked_charge(Request $request, $id)
    {
        $loan = Loan::with('repayment_schedules')->find($id);

        $request->validate([
            'amount' => ['required'],
            'loan_charge_id' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $loan_charge = LoanCharge::find($request->loan_charge_id);
        $loan_linked_charge = new LoanLinkedCharge;
        $loan_linked_charge->loan_id = $loan->id;
        $loan_linked_charge->name = $loan_charge->name;
        $loan_linked_charge->loan_charge_id = $loan_charge->id;
        if ($loan_charge->allow_override == 1) {
            $loan_linked_charge->amount = $request->amount;
        } else {
            $loan_linked_charge->amount = $loan_charge->amount;
        }
        $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
        $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
        $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
        $loan_linked_charge->save();
        // find schedule to apply this charge
        $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $request->date)->where('from_date', '<=', $request->date)->first();
        if (empty($repayment_schedule)) {
            if (Carbon::parse($request->date)->lessThan($loan->first_payment_date)) {
                $repayment_schedule = $loan->repayment_schedules->first();
            } else {
                $repayment_schedule = $loan->repayment_schedules->last();
            }
        }
        // calculate the amount
        if ($loan_linked_charge->loan_charge_option_id == 1) {
            $amount = $loan_linked_charge->amount;
        }
        if ($loan_linked_charge->loan_charge_option_id == 2) {
            $amount = round(($loan_linked_charge->amount * ($repayment_schedule->principal - $repayment_schedule->principal_repaid_derived - $repayment_schedule->principal_written_off_derived) / 100), $loan->decimals);
        }
        if ($loan_linked_charge->loan_charge_option_id == 3) {

            if ($loan_charge->type == 'fix amount') {
                $amount = round(($loan_linked_charge->amount), $loan->decimals);
            } else {
                $amount = round(($loan_linked_charge->amount * (($repayment_schedule->interest - $repayment_schedule->interest_repaid_derived - $repayment_schedule->interest_waived_derived - $repayment_schedule->interest_written_off_derived) + ($repayment_schedule->principal - $repayment_schedule->principal_repaid_derived - $repayment_schedule->principal_written_off_derived)) / 100), $loan->decimals);
            }
        }
        if ($loan_linked_charge->loan_charge_option_id == 4) {
            $amount = round(($loan_linked_charge->amount * ($repayment_schedule->interest - $repayment_schedule->interest_repaid_derived - $repayment_schedule->interest_waived_derived - $repayment_schedule->interest_written_off_derived) / 100), $loan->decimals);
        }
        if ($loan_linked_charge->loan_charge_option_id == 5) {
            $amount = round(($loan_linked_charge->amount * ($loan->repayment_schedules->sum('principal') - $loan->repayment_schedules->sum('principal_repaid_derived') - $loan->repayment_schedules->sum('principal_written_off_derived')) / 100), $loan->decimals);
        }
        if ($loan_linked_charge->loan_charge_option_id == 6) {
            $amount = round(($loan_linked_charge->amount * $loan->principal / 100), $loan->decimals);
        }
        if ($loan_linked_charge->loan_charge_option_id == 7) {
            $amount = round(($loan_linked_charge->amount * $loan->principal / 100), $loan->decimals);
        }
        $repayment_schedule->fees = $repayment_schedule->fees + $amount;
        $repayment_schedule->save();
        $loan_linked_charge->calculated_amount = $amount;
        $loan_linked_charge->due_date = $repayment_schedule->due_date;
        // create transaction
        $loan_transaction = new LoanTransaction;
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->name = trans_choice('loan::general.fee', 1).' '.$loan_transaction->name = trans_choice('loan::general.applied', 1);
        $loan_transaction->loan_transaction_type_id = 10;
        $loan_transaction->submitted_on = $repayment_schedule->due_date;
        $loan_transaction->created_on = date('Y-m-d');
        $loan_transaction->amount = $loan_linked_charge->calculated_amount;
        $loan_transaction->due_date = $repayment_schedule->due_date;
        $loan_transaction->debit = $loan_linked_charge->calculated_amount;
        $loan_transaction->reversible = 1;
        $loan_transaction->save();
        $loan_linked_charge->loan_transaction_id = $loan_transaction->id;
        $loan_linked_charge->save();
        activity()->on($loan_charge)
            ->withProperties(['id' => $loan_charge->id])
            ->log('Create Loan Charge');
        // fire transaction updated event
        event(new TransactionUpdated($loan));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$id.'/show');
    }

    public function waive_interest(Request $request, $id)
    {
        $loan = Loan::with('repayment_schedules')->find($id);
        $request->validate([
            'interest_waived_amount' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $min_due_date = $loan->repayment_schedules->where('paid_by_date', '=', '')->min();
        // find schedule to apply this charge
        $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $min_due_date->due_date)->where('paid_by_date', '=', '')->first();
        // find schedule to apply this charge
        // $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $request->date)->where('from_date', '<=', $request->date)->first();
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
        $loan_transaction->branch_id = Auth::user()->branch_id;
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

        return redirect('loan/'.$id.'/show');
    }

    public function sendtotalagram($client_id, $loan_id, $amount, $tran_on)
    {

        $botToken = '7377473598:AAH6QD5IJhZRYAlwbVJzmXPnfbqHvvehaAg';
        $chatId = '-4592328155';

        $client = Client::where('id', $client_id)->first();

        $currentDate = 'ពេលវេលា: '.date('Y-m-d H:i:s');
        $booking_date = 'កាលបរិច្ឆេទ '.date('Y-m-d');
        $reversed_transaction = 'កាលបរិច្ឆេទត្រូវបាន Reversed '.$tran_on;
        $declare = 'អតិថិជន:'.$client->first_name.' '.$client->last_name."(លេខគណនី $loan_id)";
        $pho = 'ធ្វើប្រតិបត្ដិការ Reversed ដោយ:'.Auth::user()->first_name.' '.Auth::user()->last_name;
        $total_amount = "ទឹកប្រាក់ $amount";

        $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;

        $text = "+ $declare\n"
            ."- $booking_date\n"
            ."- $currentDate\n"
            ."- $reversed_transaction\n"
            ."- $total_amount\n"
            ."- $pho\n"
            ."- $branch_name\n";

        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
        ]);
    }

    public function reverse_repayment(Request $request, $id)
    {
        try {
            // Find the loan transaction by ID
            $loan_transaction = LoanTransaction::findOrFail($id);
            $loan = $loan_transaction->loan;

            // Reverse the loan transaction
            $loan_transaction->amount = 0;
            $loan_transaction->debit = $loan_transaction->credit;
            $loan_transaction->reversed = 1;
            $loan_transaction->reversed_by = Auth::user()->first_name.' '.Auth::user()->last_name;
            $loan_transaction->reversed_by_id = Auth::user()->id;
            $loan_transaction->save();

            // Find all journal entries related to the payment detail ID
            $journal_entries = JournalEntry::where('payment_detail_id', $loan_transaction->payment_detail_id)->get();

            // Ensure there are journal entries to process
            if ($journal_entries->isNotEmpty()) {
                // Create a new transaction number for the reverse entries
                $transaction_number = uniqid();

                // Process each journal entry
                foreach ($journal_entries as $entry) {
                    // Create a new reversed journal entry based on the original entry
                    $reversed_entry = new JournalEntry([
                        'created_by_id' => Auth::id(),
                        'transaction_number' => $transaction_number,
                        'payment_detail_id' => $entry->payment_detail_id,
                        'client_id' => $entry->client_id,
                        'branch_id' => $entry->branch_id,
                        'currency_id' => $entry->currency_id,
                        'chart_of_account_id' => $entry->chart_of_account_id,
                        'transaction_type' => $entry->transaction_type,
                        'date' => date('Y-m-d'),
                        'month' => date('m'),
                        'year' => date('Y'),
                        'debit' => $entry->credit ?? 0, // Reverse credit as debit
                        'credit' => $entry->debit ?? 0, // Reverse debit as credit
                        'reference' => $entry->reference,
                        'manual_entry' => $entry->manual_entry,
                        'notes' => $entry->notes,
                    ]);

                    // Save the reversed entry
                    $reversed_entry->save();
                }
            }

            // Log activity
            activity()->on($loan)->log('Reverse Loan Repayment');

            // Fire transaction updated event
            event(new TransactionUpdated($loan));

            // Success message
            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
            // if(Auth::user()->branch_id!=10){
            //     $this->sendtotalagram($loan->client_id,$loan->id,$loan_transaction->credit,$loan_transaction->submitted_on);
            // }
            // $this->sendtotalagram($loan->client_id,$loan->id,$loan_transaction->credit,$loan_transaction->submitted_on);

            // Redirect to loan show page
            return redirect()->route('loan.show', ['id' => $loan_transaction->loan->id]);
        } catch (\Exception $e) {
            // Handle any exceptions
            \flash('Error occurred: '.$e->getMessage())->error()->important();

            return redirect()->back();
        }
    }

    public function create_loan_calculator()
    {
        $loan_products = LoanProduct::where('active', 1)->get();
        JavaScript::put([
            'loan_products' => $loan_products,
        ]);

        return theme_view('loan::loan_calculator.create', compact('loan_products'));
    }

    public function process_loan_calculator(Request $request)
    {
        $loan_product = LoanProduct::with('charges')->with('charges.charge')->find($request->loan_product_id);
        $loan_details = [];
        $loan_details['principal'] = $request->applied_amount;
        $loan_details['disbursement_date'] = $request->expected_disbursement_date;

        $schedules = [];
        $loan_principal = $request->applied_amount;
        $interest_rate = determine_period_interest_rate($request->interest_rate, $request->repayment_frequency_type, $request->interest_rate_type);

        $balance = round($loan_principal, $loan_product->decimals);
        $period = ($request->loan_term / $request->repayment_frequency);
        $payment_from_date = $request->expected_disbursement_date;
        $next_payment_date = $request->expected_first_payment_date;
        $num_days = 0;
        $total_principal = 0;
        $total_interest = 0;
        for ($i = 1; $i <= $period; $i++) {
            $schedule = [];

            $schedule['installment'] = $i;
            $schedule['due_date'] = $next_payment_date;
            $schedule['from_date'] = $payment_from_date;
            $schedule['fees'] = 0;
            $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
            if ($i > 1) {
                $num_days = $num_days + 1;
            }
            // flat  method
            if ($loan_product->interest_methodology == 'flat') {
                $principal = round($loan_principal / $period, $loan_product->decimals);
                $interest = round($interest_rate * $loan_principal, $loan_product->decimals);
                if ($loan_product->grace_on_interest_charged >= $i) {
                    $schedule['interest'] = 0;
                } else {
                    $schedule['interest'] = $interest;
                }
                if ($i == $period) {
                    // account for values lost during rounding
                    $schedule['principal'] = round($balance, $loan_product->decimals);
                } else {
                    $schedule['principal'] = $principal;
                }
                // determine next balance
                $balance = ($balance - $principal);
            }
            // reducing balance
            if ($loan_product->interest_methodology == 'declining_balance') {
                if ($loan_product->amortization_method == 'equal_installments') {
                    $interest_rate = determine_period_interest_rate_equal_installments($request->interest_rate, $request->repayment_frequency_type, $request->interest_rate_type);
                    $amortized_payment = round(determine_amortized_payment($interest_rate, $loan_principal, $period), $loan_product->decimals);
                    // determine if we have grace period for interest
                    $interest = round($interest_rate * $balance, $loan_product->decimals);
                    $principal = round(($amortized_payment - $interest), $loan_product->decimals);
                    if ($loan_product->grace_on_interest_charged >= $i) {
                        $schedule['interest'] = 0;
                    } else {
                        $schedule['interest'] = $interest;
                    }
                    if ($i == $period) {
                        // account for values lost during rounding
                        $schedule['principal'] = round($balance, $loan_product->decimals);
                    } else {
                        $schedule['principal'] = $principal;
                    }
                    // determine next balance
                    $balance = ($balance - $principal);
                }
                if ($loan_product->amortization_method == 'equal_principal_payments') {
                    $principal = round($loan_principal / $period, $loan_product->decimals);
                    // determine if we have grace period for interest
                    $interest = round(($interest_rate * $balance) * $num_days, $loan_product->decimals);
                    if ($loan_product->grace_on_interest_charged >= $i) {
                        $schedule['interest'] = 0;
                    } else {
                        $schedule['interest'] = $interest;
                    }
                    if ($i == $period) {
                        // account for values lost during rounding
                        $schedule['principal'] = round($balance, $loan_product->decimals);
                    } else {
                        $schedule['principal'] = $principal;
                    }
                    // determine next balance
                    $balance = ($balance - $principal);
                }
            }
            $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format('Y-m-d');
            $next_payment_date = Carbon::parse($next_payment_date)->add($loan_product->repayment_frequency, $loan_product->repayment_frequency_type)->format('Y-m-d');
            $total_principal = $total_principal + $schedule['principal'];
            $total_interest = $total_interest + $schedule['interest'];
            $schedules[] = $schedule;
        }

        $installment_fees = 0;
        $disbursement_fees = 0;
        foreach ($loan_product->charges as $key) {
            // disbursement

            if ($key->charge->loan_charge_type_id == 1) {
                $amount = 0;
                if ($key->charge->loan_charge_option_id == 1) {
                    $amount = $key->charge->amount;
                }
                if ($key->charge->loan_charge_option_id == 2) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 3) {
                    $amount = round(($key->charge->amount * ($total_interest + $total_principal) / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 4) {
                    $amount = round(($key->charge->amount * $total_interest / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 5) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 6) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 7) {
                    $amount = round(($key->charge->amount * $loan_principal / 100), $loan_product->decimals);
                }
                $disbursement_fees = $disbursement_fees + $amount;
            }
            // installment_fee
            if ($key->charge->loan_charge_type_id == 3) {
                $amount = 0;
                if ($key->charge->loan_charge_option_id == 1) {
                    $amount = $key->charge->amount;
                }
                if ($key->charge->loan_charge_option_id == 2) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 3) {
                    $amount = round(($key->charge->amount * ($total_interest + $total_principal) / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 4) {
                    $amount = round(($key->charge->amount * $total_interest / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 5) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 6) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 7) {
                    $amount = round(($key->charge->amount * $loan_principal / 100), $loan_product->decimals);
                }
                $installment_fees = $installment_fees + $amount;
                // add the charges to the schedule
                foreach ($schedules as &$temp) {
                    if ($key->charge->loan_charge_option_id == 2) {
                        $temp['fees'] = $temp['fees'] + round(($key->charge->amount * $temp['principal'] / 100), $loan_product->decimals);
                    } elseif ($key->charge->loan_charge_option_id == 3) {
                        $temp['fees'] = $temp['fees'] + round(($key->charge->amount * ($temp['interest'] + $temp['principal']) / 100), $loan_product->decimals);
                    } elseif ($key->charge->loan_charge_option_id == 4) {
                        $temp['fees'] = $temp['fees'] + round(($key->charge->amount * $temp['interest'] / 100), $loan_product->decimals);
                    } else {
                        $temp['fees'] = $temp['fees'] + $key->charge->amount;
                    }
                }
            }
        }
        $loan_details['total_interest'] = $total_interest;
        $loan_details['decimals'] = $loan_product->decimals;
        $loan_details['disbursement_fees'] = $disbursement_fees;
        $loan_details['total_fees'] = $disbursement_fees + $installment_fees;
        $loan_details['total_due'] = $disbursement_fees + $installment_fees + $total_interest + $total_principal;
        $loan_details['maturity_date'] = $next_payment_date;
        activity()->log('Use Loan Calculator');

        return theme_view('loan::loan_calculator.show', compact('loan_details', 'schedules'));
    }

    public function approve_application(Request $request)
    {
        $loan_application = LoanApplication::with('loan_product')->with('client')->first();
        $client = $loan_application->client;
        $loan_product = $loan_application->loan_product;
        $funds = Fund::all();
        $loan_purposes = LoanPurpose::get();
        $users = User::whereHas('roles', function ($query) {
            return $query->where('name', '!=', 'client');
        })->get();
        $charges = [];
        $charges_list = [];
        foreach ($loan_product->charges as $key) {
            if (! empty($key->charge)) {
                // charge type
                array_push($charges_list, ['id' => $key->charge->id, 'text' => $key->charge->name]);
                if ($key->charge->loan_charge_type_id == 1) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.disbursement', 1);
                }
                if ($key->charge->loan_charge_type_id == 2) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.specified_due_date', 1);
                }
                if ($key->charge->loan_charge_type_id == 3) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.installment', 1).' '.trans_choice('loan::general.fee', 2);
                }
                if ($key->charge->loan_charge_type_id == 4) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.overdue', 1).' '.trans_choice('loan::general.installment', 1).' '.trans_choice('loan::general.fee', 2);
                }
                if ($key->charge->loan_charge_type_id == 5) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.disbursement_paid_with_repayment', 1);
                }
                if ($key->charge->loan_charge_type_id == 6) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.loan_rescheduling_fee', 1);
                }
                if ($key->charge->loan_charge_type_id == 7) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.overdue_on_loan_maturity', 1);
                }
                if ($key->charge->loan_charge_type_id == 8) {
                    $key->charge->loan_charge_type_id = trans_choice('loan::general.last_installment_fee', 1);
                }
                // charge option
                if ($key->charge->loan_charge_option_id == 1) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.flat', 1);
                }
                if ($key->charge->loan_charge_option_id == 2) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.principal_due_on_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 3) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.principal_interest_due_on_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 4) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.interest_due_on_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 5) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.total_outstanding_loan_principal', 1);
                }
                if ($key->charge->loan_charge_option_id == 6) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.percentage_of_original_loan_principal_per_installment', 1);
                }
                if ($key->charge->loan_charge_option_id == 7) {
                    $key->charge->loan_charge_option_id = trans_choice('loan::general.original_loan_principal', 1);
                }
                $charges[$key->charge->id] = $key;
            }
        }
        JavaScript::put([
            'loan_product' => $loan_product,
            'charges' => $charges,
            'original_charges' => $charges,
            'charges_list' => $charges_list,

        ]);

        return theme_view('loan::application.approve', compact('client', 'loan_product', 'users', 'loan_purposes', 'funds', 'loan_application'));
    }

    public function store_approve_application(Request $request, $id)
    {

        $request->validate([
            'fund_id' => ['required'],
            'loan_product_id' => ['required'],
            'client_id' => ['required'],
            'applied_amount' => ['required', 'numeric'],
            'loan_term' => ['required', 'numeric'],
            'repayment_frequency' => ['required', 'numeric'],
            'repayment_frequency_type' => ['required'],
            'interest_rate' => ['required', 'numeric'],
            'expected_disbursement_date' => ['required', 'date'],
            'loan_officer_id' => ['required'],
            'loan_purpose_id' => ['required'],
            'expected_first_payment_date' => ['required', 'date'],
        ]);
        $loan_product = LoanProduct::find($request->loan_product_id);
        $client = Client::find($request->client_id);
        $loan = new Loan;
        $loan->currency_id = $loan_product->currency_id;
        $loan->loan_product_id = $loan_product->id;
        $loan->client_id = $client->id;
        $loan->branch_id = $client->branch_id;
        $loan->loan_transaction_processing_strategy_id = $loan_product->loan_transaction_processing_strategy_id;
        $loan->loan_purpose_id = $request->loan_purpose_id;
        $loan->loan_officer_id = $request->loan_officer_id;
        $loan->expected_disbursement_date = $request->expected_disbursement_date;
        $loan->expected_first_payment_date = $request->expected_first_payment_date;
        $loan->fund_id = $request->fund_id;
        $loan->created_by_id = Auth::id();
        $loan->applied_amount = $request->applied_amount;
        $loan->loan_term = $request->loan_term;
        $loan->repayment_frequency = $request->repayment_frequency;
        $loan->repayment_frequency_type = $request->repayment_frequency_type;
        $loan->interest_rate = $request->interest_rate;
        $loan->interest_rate_type = $loan_product->interest_rate_type;
        $loan->grace_on_principal_paid = $loan_product->grace_on_principal_paid;
        $loan->grace_on_interest_paid = $loan_product->grace_on_interest_paid;
        $loan->grace_on_interest_charged = $loan_product->grace_on_interest_charged;
        $loan->interest_methodology = $loan_product->interest_methodology;
        $loan->amortization_method = $loan_product->amortization_method;
        $loan->auto_disburse = $loan_product->auto_disburse;
        $loan->submitted_on_date = date('Y-m-d');
        $loan->submitted_by_user_id = Auth::id();
        $loan->save();
        // save charges
        if (! empty($request->charges)) {
            foreach ($request->charges as $key => $value) {
                $loan_charge = LoanCharge::find($key);
                $loan_linked_charge = new LoanLinkedCharge;
                $loan_linked_charge->loan_id = $loan->id;
                $loan_linked_charge->name = $loan_charge->name;
                $loan_linked_charge->loan_charge_id = $key;
                if ($loan_charge->allow_override == 1) {
                    $loan_linked_charge->amount = $value;
                } else {
                    $loan_linked_charge->amount = $loan_charge->amount;
                }
                $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
                $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
                $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
                $loan_linked_charge->save();
            }
        }
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Created';
        $loan_history->save();
        $loan_officer_history = new LoanOfficerHistory;
        $loan_officer_history->loan_id = $loan->id;
        $loan_officer_history->created_by_id = Auth::id();
        $loan_officer_history->loan_officer_id = $request->loan_officer_id;
        $loan_officer_history->start_date = date('Y-m-d');
        $loan_officer_history->save();
        // update loan application
        $loan_application = LoanApplication::find($id);
        $loan_application->status = 'approved';
        $loan_application->loan_id = $loan->id;
        $loan_application->save();
        activity()->on($loan_application)
            ->withProperties(['id' => $loan_application->id])
            ->log('Approve Loan Application');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
        // fire loan status changed event
        event(new LoanStatusChanged($loan));

        return redirect('loan/'.$loan->id.'/show');
    }

    public function reject_application(Request $request, $id)
    {

        $loan_application = LoanApplication::find($id);
        $loan_application->status = 'rejected';
        $loan_application->save();
        activity()->on($loan_application)
            ->withProperties(['id' => $loan_application->id])
            ->log('Reject Loan Application');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function undo_reject_application(Request $request, $id)
    {

        $loan_application = LoanApplication::find($id);
        $loan_application->status = 'pending';
        $loan_application->save();
        activity()->on($loan_application)
            ->withProperties(['id' => $loan_application->id])
            ->log('Undo Loan Application Rejection');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function create_contract(Request $request, $id)
    {
        $loan_contract_type = LoanContractType::where('active', 1)->get();
        \JavaScript::put([
            'loan_contract_type' => $loan_contract_type,
        ]);

        return theme_view('loan::loan_contract.create', compact('loan_contract_type'));
    }

    // ================================>>> approve_loans <<<================================
    public function sendtotalagramApproval($client_id, $loan_id, $amount, $tran_on)
    {

        $telegram = DB::table('telegram_setting')->where('branch_id', Auth::user()->branch_id)->where('flag', 1)->first();

        $botToken = $telegram->telegram_token;
        $chatId = $telegram->chart_id;

        $client = Client::where('id', $client_id)->first();
        $loan = Loan::find($loan_id);
        $user = User::where('id', $loan->loan_officer_id)->first();
        $currentDate = 'ពេលវេលា: '.date('Y-m-d H:i:s');
        $booking_date = 'កាលបរិច្ឆេទ '.date('Y-m-d');
        $loanofficer = 'អតិថិជនរបស់លោកគ្រូ '.$user->first_name.' '.$user->last_name;
        $reversed_transaction = 'កាលបរិច្ឆេទអនុម័ត '.$tran_on;
        $declare = 'អតិថិជន:'.$client->first_name.' '.$client->last_name."(លេខគណនី $loan_id)";
        $pho = 'ធ្វើប្រតិបត្ដិការដោយ:'.Auth::user()->first_name.' '.Auth::user()->last_name;
        $total_amount = 'ទឹកប្រាក់កម្ចី '.number_format($amount, 0);
        $cycle = 'វដ្ដទី '.$loan->cycle;
        $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;

        $text = "+ $declare\n"
            ."- $loanofficer\n"
            ."- $booking_date\n"
            ."- $currentDate\n"
            ."- $reversed_transaction\n"
            ."- $cycle\n"
            ."- $total_amount\n"
            ."- $pho\n"
            ."- $branch_name\n";

        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
        ]);
    }

    // use route approval by module approval list
    public function approve_loans(Request $request)
    {
        $request->validate([
            'approved_on_date' => ['required', 'date'],
            'approved_amount' => ['required', 'numeric'],
        ]);
        $loan = Loan::find($request->loan_id);
        $previous_status = $loan->status;
        $loan->approved_by_user_id = Auth::id();
        $loan->approved_amount = $request->approved_amount;
        $loan->approved_on_date = $request->approved_on_date;
        $loan->status = 'approved';
        $loan->approved_notes = $request->approved_notes;
        $loan->save();
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Approved';
        // dd($loan);
        $loan_history->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Approve Loan');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        // $this->sendtotalagramApproval($loan->client_id,$loan->id,$loan->approved_amount,$loan->approved_on_date);
        // LoanController::pre_disburse_loan($request, $id);
        return redirect()->back();
    }
    // ================================>>> reject_loans <<<================================

    // use route reject by module reject list
    public function reject_loans(Request $request)
    {

        $request->validate([
            'rejected_notes' => ['required'],
        ]);
        $loan = Loan::find($request->loan_id);
        $previous_status = $loan->status;
        $loan->rejected_by_user_id = Auth::id();
        $loan->rejected_on_date = date('Y-m-d');
        $loan->status = 'rejected';
        $loan->account_number = null;
        $loan->rejected_notes = $request->rejected_notes;
        $loan->save();
        $loan_history = new LoanHistory;
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name.' '.Auth::user()->last_name;
        $loan_history->action = 'Loan Rejected';
        $loan_history->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Reject Loan');
        // fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }
}
