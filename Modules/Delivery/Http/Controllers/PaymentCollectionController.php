<?php

namespace Modules\Delivery\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use JavaScript;
use Modules\Accounting\Entities\EndoffDays;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\Client;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\Core\Entities\PaymentType;
use Modules\Delivery\Entities\Delivery;
use Modules\Delivery\Entities\DeliveryPaymentPickup;
use Modules\Delivery\Entities\DeliveryProduct;
use Modules\Delivery\Entities\DeliveryTransaction;
use Modules\Delivery\Entities\DeliveryTransactionCommission;
use Modules\Delivery\Entities\DeliveryTransactionDetail;
use Modules\Delivery\Entities\PaymentMethod;
// member delivery
use Modules\Delivery\Entities\PaymentTransactionDetail;
use Modules\Delivery\Entities\StaffClearPayment;
use Modules\Delivery\Entities\StaffClearPaymentDetail;
use Modules\Setting\Entities\ExchangeRate;
use Modules\User\Entities\User;

class PaymentCollectionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */

    // clear payment staff
    public function staff(Request $request)
    {

        $perPage = $request->per_page ?: 50;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $delivery_officer_id = $request->delivery_officer_id;

        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $branch_id = Auth::user()->branch_id;
        // user list
        $is_report_asign = 0;
        if (Auth::user()->roles[0]->id != 3 && Auth::user()->roles[0]->id != 1) {
            $is_report_asign = 1;
        }
        $payment_types = PaymentType::where('active', 1)->get();
        $currencies = Currency::orderBy('name')->get();

        $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn ($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'name' => $row->first_name.' '.$row->last_name,
                'id' => $row->id,
            ];
            array_push($users, $d);
        }
        $data = Delivery::join('clients', 'clients.id', 'delivery.client_id')
            ->join('branches', 'branches.id', 'delivery.branch_id')
            ->Leftjoin('users', 'users.id', 'delivery.delivery_officer_id')
            ->Leftjoin('zone', 'zone.id', 'delivery.zone_id')
            ->when($delivery_officer_id, function ($query) use ($delivery_officer_id) {
                $query->where('delivery.delivery_officer_id', $delivery_officer_id);
            })
            ->selectRaw("concat(clients.first_name, ' ', clients.last_name) as client,
                    concat(users.first_name, ' ', users.last_name) as delivery_by,
                    delivery.id,
                    delivery.delivery_officer_id,
                    delivery.client_id,
                    delivery.remark_id,
                    delivery.cod,
                    delivery.service_fee,
                    delivery.delivery_number,
                    delivery.zone_id,
                    delivery.barcode_number,
                    delivery.destination_phone,
                    delivery.currency_id,
                    delivery.submitted_on_date,
                    delivery.date,
                    delivery.status, 
                    delivery.decimals,
                    branches.name as branch,
                    zone.zone_name_kh as zone_name,
                    delivery.account_number,
                    clients.client_code,
                    delivery.auto_num,
                    clients.photo,
                    clients.gis_code")
            ->where('delivery.status', 'Completed')
            ->where('delivery.branch_id', $branch_id)
            ->orderBy('delivery.id', 'DESC')->get();
        // $data = $query->paginate($perPage)->appends($request->except('page'));
        JavaScript::put([
            'data' => $data,
            'users' => $users,
        ]);

        return theme_view('delivery::delivery.payment.payment_staff.index', compact('currencies', 'payment_types', 'data', 'users', 'delivery_officer_id'));
    }

    public function list_invoicestaff(Request $request)
    {

        $is_check = explode(',', str_replace(' ', '', $request->delivery_id_all));
        DB::beginTransaction();
        try {
            $transaction_number = uniqid();
            $service_fee = 0;
            $driver_id = 0;
            foreach ($is_check as $row) {
                $delivery = Delivery::where('id', $row)->first();
                $deliveryTransaction = DeliveryTransaction::where('delivery_id', $row)->where('delivery_transaction_type_id', 5)->where('reversed', 2)->first();

                $amountkhr = $deliveryTransaction->amount_khr;
                $amountusd = $deliveryTransaction->amount_usd;
                $service_fee = $service_fee + $deliveryTransaction->service_fee;
                $driver_id = $deliveryTransaction->driver_id;
                $deliveryTransaction->payment_at = date('Y-m-d H:s:i');
                $deliveryTransaction->payment_by_id = Auth::user()->id;
                $deliveryTransaction->reversed = 0;
                $deliveryTransaction->save();
                $delivery->status = 'closed';

                $delivery->closed_date = date('Y-m-d');
                $delivery->closed_amount = $deliveryTransaction->amount;
                $delivery->total_collection_amount = ($amountkhr / 4000) + $amountusd;
                $delivery->total_collection_amount_kh = $amountkhr;
                $delivery->total_collection_amount_usd = $amountusd;
                $delivery->save();

                $delivery_transaction = new DeliveryTransaction;
                $delivery_transaction->created_by_id = Auth::id();
                $delivery_transaction->delivery_id = $delivery->id;
                $delivery_transaction->driver_id = $deliveryTransaction->driver_id;
                $delivery_transaction->client_id = $deliveryTransaction->client_id;
                $delivery_transaction->remark_id = $deliveryTransaction->remark_id;
                $delivery_transaction->branch_id = $delivery->branch_id;
                $delivery_transaction->payment_type_id = $deliveryTransaction->payment_type_id;
                $delivery_transaction->payment_detail_id = $deliveryTransaction->payment_detail_id;
                $delivery_transaction->delivery_transaction_type_id = 15;
                $delivery_transaction->name = 'ទូទាត់ជាមួយអ្នកដឹក';
                $delivery_transaction->date = $delivery->created_on;
                $delivery_transaction->created_on = date('Y-m-d');
                $delivery_transaction->amount_khr = $amountkhr;
                $delivery_transaction->amount_usd = $amountusd;
                $delivery_transaction->reference = $transaction_number;
                $delivery_transaction->service_fee = $deliveryTransaction->service_fee;
                $delivery_transaction->amount = $amountusd + $amountkhr / 4000;
                $delivery_transaction->debit = $amountusd + $amountkhr / 4000;
                $delivery_transaction->reversed = 0;
                $delivery_transaction->save();

                // // Insert data Commission
                // $amountcommission = 3500;
                // $delivery_transaction_commission = new DeliveryTransactionCommission;
                // $delivery_transaction_commission->created_by_id = Auth::id();
                // $delivery_transaction_commission->delivery_id = $delivery->id;
                // $delivery_transaction_commission->zone_id = $delivery->zone_id;
                // $delivery_transaction_commission->driver_id = $deliveryTransaction->driver_id;
                // $delivery_transaction_commission->client_id = $deliveryTransaction->client_id;
                // $delivery_transaction_commission->branch_id = $delivery->branch_id;
                // $delivery_transaction_commission->payment_type_id = $deliveryTransaction->payment_type_id;
                // $delivery_transaction_commission->payment_detail_id = $deliveryTransaction->payment_detail_id;
                // $delivery_transaction_commission->delivery_transaction_type_id = 15;
                // $delivery_transaction_commission->name = 'ទូទាត់កម្រៃជើងសារជាមួយអ្នកដឹក';
                // $delivery_transaction_commission->date = $delivery->created_on;
                // $delivery_transaction_commission->created_on = date('Y-m-d');
                // $delivery_transaction_commission->amount_khr = $amountkhr;
                // $delivery_transaction_commission->amount_usd = $amountusd;
                // $delivery_transaction_commission->reference = $transaction_number;
                // $delivery_transaction_commission->service_fee = $deliveryTransaction->service_fee;
                // $delivery_transaction_commission->amount = $amountusd + $amountkhr / 4000;
                // $delivery_transaction_commission->commission_amount = $amountcommission;
                // $delivery_transaction_commission->debit = $amountusd + $amountkhr / 4000;
                // $delivery_transaction_commission->reversed = 0;
                // $delivery_transaction_commission->save();
                // End insert Commission
            }
            $payment_detail = new PaymentDetail;
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->created_date = date('Y-m-d');
            $payment_detail->branch_id = Auth::user()->branch_id;
            $payment_detail->amount_khr = preg_replace('/[ ,]+/', '', trim($request->confirm_amount_khr));
            $payment_detail->amount_usd = preg_replace('/[ ,]+/', '', trim($request->confirm_amount_usd));
            $payment_detail->total_commision = preg_replace('/[ ,]+/', '', trim($request->total_commision));
            $payment_detail->transaction_type = 'ទូទាត់ជាមួយអ្នកដឹក';
            $payment_detail->service_fee = $service_fee;
            $payment_detail->buy_rate = 0;
            $payment_detail->sale_rate = 0;
            $payment_detail->reference = $transaction_number;
            $payment_detail->driver_id = $driver_id;
            $payment_detail->save();

            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
            DB::commit();

            return redirect()->back()->with('success', trans('message.save_successfully'));
        } catch (\Exception $e) {
            // dd($e);
            DB::rollback();

            return back()->with('warning', 'Something Went Wrong!');
        }

    }

    public function store_clearpaymentstaff(Request $request)
    {

        if (empty($request->delivery)) {
            return redirect()->back()->withErrors('សូមពិនិត្យប្រតិបត្តិការម្តងទៀត!');
        }
        $number = StaffClearPayment::count();
        if ($number > 0) {
            $invoice_number = $number + 1;
        } else {
            $invoice_number = 1;
        }
        $payment_staff = new StaffClearPayment;
        $payment_staff->invoice_number = 'INV'.date('Y').'-'.sprintf("%'.01d", $number);
        $payment_staff->created_by_id = Auth::id();
        $payment_staff->branch_id = Auth::user()->branch_id;
        $payment_staff->payment_method_id = 1;
        $payment_staff->delivery_officer_id = $request->delivery_officer_id;
        $payment_staff->amount_comfirm_usd = $request->amount_comfirm_usd;
        $payment_staff->amount_comfirm_khr = $request->amount_comfirm_khr;
        $payment_staff->date = date('Y-m-d');
        $payment_staff->save();

        foreach ($request->delivery as $key => $keys) {
            $update = Delivery::where('id', $request->delivery[$key])->first();
            $update->delivery_status = 'Pendding';
            $update->save();
            $payment_amount = PaymentDetail::where('id', $request->payment_id[$key])->first();
            // insert delivery trnsaction
            $loan_transaction = new DeliveryTransaction;
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->delivery_id = $request->delivery[$key];
            $loan_transaction->branch_id = $update->branch_id;
            $loan_transaction->payment_detail_id = $request->payment_id[$key];
            $loan_transaction->name = trans_choice('delivery::general.staff_pendding', 1);
            $loan_transaction->delivery_transaction_type_id = 8;
            $loan_transaction->date = date('Y-m-d');
            $loan_transaction->created_on = date('Y-m-d');
            $loan_transaction->service_fee = $update->service_fee;
            $loan_transaction->amount_khr = $payment_amount->amount_khr;
            $loan_transaction->amount_usd = $payment_amount->amount_usd;
            $loan_transaction->qrbank_khr = $payment_amount->qrbank_khr;
            $loan_transaction->qrbank_usd = $payment_amount->qrbank_usd;
            $loan_transaction->save();

            $payment_staff_detail = new StaffClearPaymentDetail;
            $payment_staff_detail->created_by_id = Auth::id();
            $payment_staff_detail->delivery_id = $keys;
            $payment_staff_detail->staff_payment_id = $payment_staff->id;
            $payment_staff_detail->payment_type_id = $payment_amount->payment_type_id;
            $payment_staff_detail->amount_khr = $payment_amount->amount_khr;
            $payment_staff_detail->amount_usd = $payment_amount->amount_usd;
            $payment_staff_detail->qrbank_khr = $payment_amount->qrbank_khr;
            $payment_staff_detail->qrbank_usd = $payment_amount->qrbank_usd;
            $payment_staff_detail->qr_code_type = $payment_amount->qr_code_type;
            $payment_staff_detail->paid_date = $payment_amount->created_date;
            $payment_staff_detail->collect_by_id = Auth::id();
            $payment_staff_detail->date = date('Y-m-d');
            $payment_staff_detail->save();
            // transcation delivery
        }
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->to('/delivery/payment/staff')->with('success', trans('message.save_successfully'));
    }

    // staff confirm Payment
    public function staff_confirm_payment(Request $request)
    {

        // payment
        if (empty($request->client_check)) {
            return redirect()->back()->withErrors('សូមជ្រើសរើសប្រតិបត្តិការ ត្រូវទូទាត់!');
        }
        foreach ($request->client_check as $key => $keys) {

            $amount_confirmkhr = preg_replace('/[ ,]+/', '', trim($request->amount_confirmkhr[$key]));
            $amount_confirmusd = preg_replace('/[ ,]+/', '', trim($request->amount_confirmusd[$key]));

            $payment_detail = new PaymentDetail;
            $payment_detail->payment_method_id = $request->payment_methods[$key];
            $payment_detail->amount_khr = $amount_confirmkhr;
            $payment_detail->amount_usd = $amount_confirmusd;
            $payment_detail->transaction_type = 'staff_paid';
            $payment_detail->created_date = date('Y-m-d');
            $payment_detail->date = date('Y-m-d');
            $payment_detail->buy_rate = 0;
            $payment_detail->sale_rate = 0;
            $payment_detail->penalty_usd = 0;
            $payment_detail->penalty_khr = 0;
            $payment_detail->cheque_number = 0;
            $payment_detail->receipt = 0;
            $payment_detail->account_number = 0;
            $payment_detail->bank_name = 0;
            $payment_detail->routing_code = 0;
            $payment_detail->collect_by_id = Auth::id();
            $payment_detail->save();

            // update
            $payment_staff = StaffClearPayment::where('id', $keys)->first();
            $payment_staff->payment_detail_id = $payment_detail->id;
            $payment_staff->payment_method_id = $request->payment_methods[$key];
            $payment_staff->amount_paid_usd = $amount_confirmusd;
            $payment_staff->amount_paid_khr = $amount_confirmkhr;
            $payment_staff->paid_date = date('Y-m-d');
            $payment_staff->status = 'Paid';
            $payment_staff->paid_by = Auth::id();
            $payment_staff->save();

            $updateDelivery = StaffClearPaymentDetail::where('staff_payment_id', $keys)->get();
            foreach ($updateDelivery as $item) {
                $update = Delivery::where('id', $item->delivery_id)->first();
                $update->delivery_status = 'Paid';

                $update->save();
                // insert transaction delivery
                $loan_transaction = new DeliveryTransaction;
                $loan_transaction->created_by_id = Auth::id();
                $loan_transaction->delivery_id = $item->delivery_id;
                $loan_transaction->branch_id = $update->branch_id;
                $loan_transaction->payment_detail_id = $item->payment_type_id;
                $loan_transaction->name = trans_choice('delivery::general.staff_paid', 1);
                $loan_transaction->delivery_transaction_type_id = 9;
                $loan_transaction->date = date('Y-m-d');
                $loan_transaction->created_on = date('Y-m-d');
                $loan_transaction->service_fee = $update->service_fee;
                $loan_transaction->amount_khr = $item->amount_khr;
                $loan_transaction->amount_usd = $item->amount_usd;
                $loan_transaction->qrbank_khr = $item->qrbank_khr;
                $loan_transaction->qrbank_usd = $item->qrbank_usd;
                $loan_transaction->save();
            }
            // Link Gl KHR
            if ($amount_confirmkhr > 0) {
                $transaction_number_kh = uniqid();
                // debit account
                $products_kh = DeliveryProduct::where('currency_id', 2)->first();
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number_kh;
                $journal_entry->client_id = $payment_staff->id;
                $journal_entry->branch_id = Auth::user()->branch_id;
                $journal_entry->currency_id = 1;
                $journal_entry->chart_of_account_id = $products_kh->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'staff_paid';
                $journal_entry->date = date('Y-m-d');
                $journal_entry->created_at = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $amount_confirmkhr;
                $journal_entry->reference = $payment_staff->id;
                $journal_entry->reversed = 0;
                $journal_entry->unpost_transaction = $transaction_number_kh;
                $journal_entry->save();

                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number_kh;
                $journal_entry->client_id = $payment_staff->id;
                $journal_entry->branch_id = Auth::user()->branch_id;
                $journal_entry->currency_id = 1;
                $journal_entry->chart_of_account_id = $products_kh->income_from_fees_chart_of_account_id;
                $journal_entry->transaction_type = 'staff_paid';
                $journal_entry->date = date('Y-m-d');
                $journal_entry->created_at = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $amount_confirmkhr;
                $journal_entry->reference = $payment_staff->id;
                $journal_entry->reversed = 0;
                $journal_entry->unpost_transaction = $transaction_number_kh;
                $journal_entry->save();
            }
            // Link Gl USD
            if ($amount_confirmusd > 0) {
                $transaction_number_us = uniqid();
                // debit account
                $products_us = DeliveryProduct::where('currency_id', 1)->first();

                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number_us;
                $journal_entry->client_id = $payment_staff->id;
                $journal_entry->branch_id = Auth::user()->branch_id;
                $journal_entry->currency_id = 1;
                $journal_entry->chart_of_account_id = $products_us->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'staff_paid';
                $journal_entry->date = date('Y-m-d');
                $journal_entry->created_at = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $amount_confirmusd;
                $journal_entry->reference = $payment_staff->id;
                $journal_entry->reversed = 0;
                $journal_entry->unpost_transaction = $transaction_number_us;
                $journal_entry->save();

                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number_us;
                $journal_entry->client_id = $payment_staff->id;
                $journal_entry->branch_id = Auth::user()->branch_id;
                $journal_entry->currency_id = 1;
                $journal_entry->chart_of_account_id = $products_us->income_from_fees_chart_of_account_id;
                $journal_entry->transaction_type = 'staff_paid';
                $journal_entry->date = date('Y-m-d');
                $journal_entry->created_at = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $amount_confirmusd;
                $journal_entry->reference = $payment_staff->id;
                $journal_entry->reversed = 0;
                $journal_entry->unpost_transaction = $transaction_number_us;
                $journal_entry->save();
            }
        }
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->to('/delivery/payment/view_payment_staff')->with('success', trans('message.save_successfully'));
    }

    public function view_payment_staff(Request $request)
    {

        $branch_id = $request->branch_id;
        $delivery_officer_id = $request->delivery_officer_id;
        $branch_id = Auth::user()->branch_id;
        $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn ($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'name' => $row->first_name.' '.$row->last_name,
                'id' => $row->id,
            ];
            array_push($users, $d);
        }
        $data = StaffClearPayment::join('delivery', 'delivery.delivery_officer_id', 'staff_clear_payment.delivery_officer_id')
            ->join('branches', 'branches.id', 'delivery.branch_id')
            ->Leftjoin('users', 'users.id', 'staff_clear_payment.delivery_officer_id')
            ->selectRaw("DISTINCT staff_clear_payment.id,
           concat(users.first_name, ' ', users.last_name) as delivery_by,
           staff_clear_payment.id,
           staff_clear_payment.invoice_number,
           staff_clear_payment.date,
           staff_clear_payment.status,
           staff_clear_payment.payment_method_id,
           staff_clear_payment.delivery_officer_id,
           staff_clear_payment.created_by_id,
           staff_clear_payment.amount_comfirm_khr,
           staff_clear_payment.amount_comfirm_usd,
           delivery.delivery_status")
            ->wherenotNull('delivery.delivery_status')
            ->when($delivery_officer_id, function ($query) use ($delivery_officer_id) {
                $query->where('delivery.delivery_officer_id', $delivery_officer_id);
            })
            ->orderBy('staff_clear_payment.id', 'DESC')
            ->get();
        $paymentmethods = PaymentMethod::where('status', 1)->get();
        // $data = $query->paginate($perPage)->appends($request->except('page'));
        JavaScript::put([
            'data' => $data,
            'users' => $users,
        ]);

        return theme_view('delivery::delivery.payment.payment_staff.view_payment', compact('data', 'users', 'paymentmethods'));
    }

    public function detail_payment_staff($id, Request $request)
    {

        $branch_id = $request->branch_id;
        $delivery_officer_id = $request->delivery_officer_id;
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

        // $staff = User::where('id',$delivery_officer_id)->first();
        $paymentmethods = PaymentMethod::where('status', 1)->get();

        $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn ($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'name' => $row->first_name.' '.$row->last_name,
                'id' => $row->id,
            ];
            array_push($users, $d);
        }

        $data = DB::table('staff_clear_payment')
            ->join('staff_clear_payment_detail as s', 's.staff_payment_id', 'staff_clear_payment.id')
            ->join('delivery', 'delivery.id', 's.delivery_id')
            ->join('branches', 'branches.id', 'delivery.branch_id')
            ->join('clients', 'clients.id', 'delivery.client_id')
            ->Leftjoin('zone', 'zone.id', 'delivery.zone_id')
            ->selectRaw("s.id,
                    concat(clients.first_name, ' ', clients.last_name) as client,
                    concat(users.first_name, ' ', users.last_name) as delivery_by,
                    zone.zone_name_kh as zone_name,
                    s.amount_usd,
                    s.amount_khr,
                    s.qrbank_usd,
                    s.qrbank_khr,
                    delivery.date,
                    s.complet_date,
                    s.staff_payment_id,
                    s.payment_type_id,
                    s.qr_code_type,
                    staff_clear_payment.delivery_officer_id,
                    staff_clear_payment.invoice_number,
                    staff_clear_payment.amount_comfirm_khr,
                    staff_clear_payment.amount_comfirm_usd,
                    staff_clear_payment.date,
                    delivery.delivery_number,
                    delivery.destination_phone,
                    delivery.date,
                    delivery.status
                ")
            ->orderBy('s.id', 'DESC')
            ->get();

        return theme_view('delivery::delivery.payment.payment_staff.detail_payment_pdf', compact('paymentmethods', 'data', 'users'));
    }

    // clear payment shop
    public function shop(Request $request)
    {

        // $perPage = $request->input('per_page', 5);
        $branch_id = $request->branch_id;
        $client_id = $request->client_id;
        $perPage = $request->input('per_page', 5);
        $orderBy = $request->input('orderBy', 'loans.id');
        $orderByDir = $request->input('orderByDir', 'DESC');

        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }

        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), 'id')
            ->where('status', 'active')
            ->whereIn('id', function ($query) {
                $query->select('client_id')
                    ->from('delivery')
                    ->whereIn('status', ['closed', 'ReturnToShop']);
            })
            ->where('branch_id', Auth::user()->branch_id)
            ->orderBy('id', 'desc')->get();

        $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn ($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();

        $query = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), 'id', 'mobile', 'telegram', 'link_qrcode_khr', 'link_qrcode_usd')
            ->where('status', 'active')
            ->when($client_id, function ($query) use ($client_id) {
                $query->where('id', $client_id);
            })
            ->whereIn('id', function ($query) {
                $query->select('client_id')
                    ->from('delivery')
                    ->where('status', '!=', 'inactive');
            })
            ->whereIn('id', function ($query) {
                $query->select('delivery.client_id')
                    ->from('delivery')
                    ->whereIn('status', ['closed', 'ReturnToShop']);
            })
            ->where('branch_id', Auth::user()->branch_id)
            ->distinct()
            ->orderBy('id', 'desc');
        $shop_list = $query->paginate($perPage)->appends($request->except('page'));
        JavaScript::put([
            'shop_list' => $shop_list,
            'clients' => $clients,
        ]);

        return theme_view('delivery::delivery.payment.payment_shop.index', compact('shop_list', 'clients', 'client_id'));
    }

    public function modify_amount(Request $request)
    {

        DB::beginTransaction();
        try {

            $delivery = Delivery::findOrFail($request->delivery_id);

            $delivery->total_collection_amount_kh = $request->amount_khr;
            $delivery->total_collection_amount_usd = $request->amount_usd;
            $delivery->cod = $request->cod;
            $delivery->service_fee = $request->service_fee;
            if ($request->currencies == 'USD') {
                $ccy = 1;
            } elseif ($request->currencies == 'KHR') {
                $CCY = 2;
            } else {
                $ccy = $request->currencies;
            }
            $delivery->currency_id = $ccy;

            $delivery->save();



            $payment_by_id = @getPaymentByID($request->payment_by);

            $transaction = DeliveryTransaction::where('delivery_id', $request->delivery_id)->where('delivery_transaction_type_id', 5)->where('reversed', 2)->first();
            $transaction->delivery_transaction_type_id = 13;
            $transaction->name = 'កែប្រែ(ជោគជ័យ)';
            $transaction->reversed = 0;
            $transaction->save();
            // **Check ccy */
            if ($delivery->currency_id == 1) {
                $currency = 1;
            } else {
                $currency = 2;
            }
            $amountkhr = $request->amount_khr;
            $amountusd = $request->amount_usd;
            $transaction_number = uniqid();

            // KHR
            // payment details
            $payment_detail = new PaymentDetail;
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->payment_type_id = $payment_by_id;
            $payment_detail->date = $delivery->created_on;
            $payment_detail->created_date = date('Y-m-d');
            $payment_detail->amount_khr = $amountkhr;
            $payment_detail->amount_usd = $amountusd;
            $payment_detail->delivery_id = $request->delivery_id;
            $payment_detail->transaction_type = 'Completed';
            $payment_detail->service_fee = $request->service_fee;
            $payment_detail->buy_rate = 0;
            $payment_detail->sale_rate = 0;
            $payment_detail->collect_by_id = Auth::id();
            $payment_detail->save();

            $delivery_transaction = new DeliveryTransaction;
            $delivery_transaction->created_by_id = Auth::id();
            $delivery_transaction->delivery_id = $delivery->id;
            $delivery_transaction->driver_id = $delivery->delivery_officer_id;
            $delivery_transaction->client_id = $delivery->client_id;
            $delivery_transaction->pickup_id = $delivery->pickup_id;
            $delivery_transaction->branch_id = $delivery->branch_id;
            $delivery_transaction->payment_type_id = $payment_by_id;
            $delivery_transaction->payment_detail_id = $payment_detail->id;
            $delivery_transaction->name = trans_choice('delivery::general.completed', 1);
            $delivery_transaction->delivery_transaction_type_id = 5;
            $delivery_transaction->date = $delivery->created_on;
            $delivery_transaction->created_on = date('Y-m-d');
            $delivery_transaction->amount_khr = $amountkhr;
            $delivery_transaction->amount_usd = $amountusd;
            $delivery_transaction->service_fee = $request->service_fee;
            $delivery_transaction->amount = $amountusd + $amountkhr / 4000;
            $delivery_transaction->debit = $amountusd + $amountkhr / 4000;
            $delivery_transaction->reversed = 2;
            $delivery_transaction->save();

            $commission = DeliveryTransactionCommission::where('delivery_id', $delivery->id)
                ->where('delivery_transaction_type_id', 15)
                ->first();
            if ($commission) {
                $driver = User::find($delivery->delivery_officer_id);
                $percentage = $driver->percentage ?? 0;
                $new_commission_amount = ($delivery->service_fee * $percentage) / 100;
                $commission->service_fee = $delivery->service_fee;
                $commission->commission_amount = $new_commission_amount;
                $commission->amount_khr = $delivery->total_collection_amount_kh;
                $commission->amount_usd = $delivery->total_collection_amount_usd;
                $commission->amount = $delivery->total_collection_amount_usd + ($delivery->total_collection_amount_kh / 4000);
                $commission->debit = $commission->amount;
                $commission->save();
            }

            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
            DB::commit();

            return redirect()->back()->with('success', trans('message.save_successfully'));
        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('warning', 'Something Went Wrong!');
        }
    }

    public function invoice_shop(Request $request)
    {

        $is_check = explode(',', str_replace(' ', '', $request->client_id_all));
        $shop_id = $request->client_check;
        $shop = Client::where('id', $shop_id)->first();
        $paymentmethods = PaymentMethod::where('status', 1)->get();
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), 'id')->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy('id', 'desc')->get();

        $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn ($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];

        foreach ($user as $row) {
            $d = [
                'name' => $row->first_name.' '.$row->last_name,
                'id' => $row->id,
            ];
            array_push($users, $d);
        }

        $data = Delivery::join('payment_details', 'payment_details.delivery_id', 'delivery.id')
            ->join('clients', 'clients.id', 'delivery.client_id')
            ->join('branches', 'branches.id', 'delivery.branch_id')
            ->Leftjoin('users', 'users.id', 'delivery.delivery_officer_id')
            ->Leftjoin('zone', 'zone.id', 'delivery.zone_id')
            ->selectRaw("concat(clients.first_name, ' ', clients.last_name) as client,
            concat(users.first_name, ' ', users.last_name) as delivery_by,
            delivery.id,
            delivery.cod,
            delivery.service_fee,
            delivery.zone_id,
            delivery.barcode_number,
            delivery.destination_phone,
            delivery.currency_id,
            delivery.date,
            delivery.status,
            payment_details.transaction_type,
            FORMAT(payment_details.amount_usd,2) as amount_usd,
            FORMAT(payment_details.amount_khr,2) as amount_khr,
            FORMAT(payment_details.qrbank_usd,2) as qrbank_usd,
            FORMAT(payment_details.qrbank_khr,2) as qrbank_khr,
            FORMAT(payment_details.service_fee,2) as service_fee,
            payment_details.amount_usd as amount_usds,
            payment_details.amount_khr as amount_khrs,
            payment_details.qrbank_usd as qrbank_usds,
            payment_details.qrbank_khr as qrbank_khrs,
            payment_details.service_fee as service_fees,
            payment_details.payment_type_id,
            payment_details.qr_code_type,
            payment_details.id as payment_details_id,
            delivery.decimals,
            branches.name as branch,
            zone.zone_name_kh as zone_name,
            delivery.id, 
            delivery.delivery_officer_id,
            delivery.client_id,
            delivery.delivery_status,
            delivery.delivery_number,
            delivery.account_number,
            clients.client_code, 
            delivery.auto_num,
            clients.photo, 
            clients.gis_code")
            ->whereIn('payment_details.transaction_type', ['Completed'])
            ->whereIn('delivery.id', $is_check)
            ->where('delivery_status', 'Paid')
            ->get();
        $data_list = [];
        foreach ($data as $row) {
            $data_list[] = $row;
        }
        JavaScript::put([
            'data_list' => $data_list,
        ]);

        return theme_view('delivery::delivery.payment.payment_shop.list_invoice_shop', compact('data', 'users', 'data_list', 'paymentmethods', 'clients', 'shop'));
    }

    public function shopClearPayment(Request $request)
    {
        // dd($request->all());
        $transaction_number = uniqid();
        $json_data = PaymentCollectionController::PrepareJsonData($request->client_id,
            $request->diffKHR,
            $request->diffUSD);
        $client_ids = explode(',', str_replace(' ', '', $request->client_id));
        PaymentCollectionController::sendtotalagramCustomer($request->client_id, $transaction_number);
        DB::beginTransaction();
        try {

            $service_fee = 0;
            $client_id = 0;

            $is_check = Delivery::whereIn('client_id', $client_ids)
                ->where('status', 'closed') // Optional filter
                ->pluck('id');
            $all = Delivery::whereIn('client_id', $client_ids)
                ->where('update_status_date', '<=', date('Y-m-d'))
                ->whereNotIn('status', ['inactive', 'CloseReturn'])
                ->get();
            Delivery::whereIn('client_id', $client_ids)
                ->where('status', 'ReturnToShop')
                ->update(['status' => 'CloseReturn', 'flag' => 0]);

            foreach ($is_check as $row) {

                $delivery = Delivery::where('id', $row)->first();

                $deliveryTransaction = DeliveryTransaction::where('delivery_id', $row)->whereIn('delivery_transaction_type_id', [15, 5])
                // ->where('reversed',0)
                    ->first();
                $service_fee = $service_fee + $deliveryTransaction->service_fee;
                $deliveryTransaction->payment_at = date('Y-m-d H:s:i');
                $deliveryTransaction->payment_by_id = Auth::user()->id;
                $deliveryTransaction->reversed = 0;
                $deliveryTransaction->save();
                $delivery->status = 'inactive';
                $delivery->closed_date = date('Y-m-d');
                $delivery->update_status_date = date('Y-m-d');
                $delivery->closed_amount = $deliveryTransaction->amount;
                $delivery->flag = 0;
                $delivery->save();

                $amountkhr = $deliveryTransaction->amount_khr;
                $amountusd = $deliveryTransaction->amount_usd;

                $delivery_transaction = new DeliveryTransaction;
                $delivery_transaction->created_by_id = Auth::id();
                $delivery_transaction->delivery_id = $delivery->id;
                $delivery_transaction->client_id = $delivery->client_id;
                $delivery_transaction->branch_id = $delivery->branch_id;
                $delivery_transaction->payment_type_id = $deliveryTransaction->payment_type_id;
                $delivery_transaction->payment_detail_id = $deliveryTransaction->payment_detail_id;
                $delivery_transaction->delivery_transaction_type_id = 16;
                $delivery_transaction->name = 'បានធ្វើការទូទាត់ជាមួយហាង';
                $delivery_transaction->created_on = date('Y-m-d');
                $delivery_transaction->amount_khr = $amountkhr;
                $delivery_transaction->amount_usd = $amountusd;
                $delivery_transaction->reference = $transaction_number;
                $delivery_transaction->service_fee = $deliveryTransaction->service_fee;
                $delivery_transaction->amount = $amountusd + $amountkhr / 4000;
                $delivery_transaction->debit = $amountusd + $amountkhr / 4000;
                $delivery_transaction->reversed = 0;
                $delivery_transaction->save();
            }
            $payment_detail = new PaymentDetail;
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->branch_id = Auth::user()->branch_id;
            $payment_detail->created_date = date('Y-m-d');
            $payment_detail->amount_khr = $request->diffKHR;
            $payment_detail->amount_usd = $request->diffUSD;
            $payment_detail->transaction_type = 'បានធ្វើការទូទាត់ជាមួយហាង';
            $payment_detail->transaction_type_en = 'paided_shop';
            $payment_detail->service_fee = $service_fee;
            $payment_detail->buy_rate = 0;
            $payment_detail->sale_rate = 0;
            $payment_detail->reference = $transaction_number;
            $payment_detail->client_id = $client_ids[0];
            $payment_detail->json_data = $json_data;
            $payment_detail->save();

            foreach ($all as $row) {

                $lastTransaction = DeliveryTransaction::where('delivery_id', $row->id)->where('reversed', '!=', 1)->latest()->first();
                // $driverId = $row->driver_id ?? $lastTransaction->driver_id;
                $delivery_transaction_detail = new DeliveryTransactionDetail;
                $delivery_transaction_detail->delivery_transaction_id = $lastTransaction->id;
                $delivery_transaction_detail->delivery_id = $row->id;
                $delivery_transaction_detail->branch_id = Auth::user()->branch_id;

                $delivery_transaction_detail->amount_khr = $lastTransaction->amount_khr;
                $delivery_transaction_detail->amount_usd = $lastTransaction->amount_usd;
                $delivery_transaction_detail->service_fee = $row->service_fee;
                $delivery_transaction_detail->amount = $lastTransaction->amount;
                $delivery_transaction_detail->debit = $lastTransaction->debit;
                $delivery_transaction_detail->name = 'បានធ្វើការទូទាត់ជាមួយហាង';
                $delivery_transaction_detail->payment_at = date('Y-m-d H:s:i');
                $delivery_transaction_detail->payment_by_id = Auth::user()->id;
                $delivery_transaction_detail->closed_date = date('Y-m-d');
                $delivery_transaction_detail->update_status_date = date('Y-m-d');
                $delivery_transaction_detail->zone_name_kh = $row->zone_name_kh;
                $delivery_transaction_detail->delivery_number = $row->delivery_number;
                $delivery_transaction_detail->notes = $row->notes;
                $delivery_transaction_detail->zone_id = $row->zone_id;
                $delivery_transaction_detail->remark_id = $row->remark_id;
                $delivery_transaction_detail->reason_id = $row->reason_id;
                $delivery_transaction_detail->destination_phone = $row->destination_phone;
                $delivery_transaction_detail->driver_id = $row->delivery_officer_id;
                $delivery_transaction_detail->reversed = $lastTransaction->reversed;
                $delivery_transaction_detail->created_on = $lastTransaction->created_on;
                $delivery_transaction_detail->created_by_id = Auth::id();
                $delivery_transaction_detail->delivery_transaction_type_id = $lastTransaction->delivery_transaction_type_id;
                $delivery_transaction_detail->client_id = $row->client_id;
                $delivery_transaction_detail->reversed = $lastTransaction->reversed;
                $delivery_transaction_detail->reference = $transaction_number;
                $delivery_transaction_detail->submitted_on_date = $row->submitted_on_date;
                $delivery_transaction_detail->status = $row->status;
                $delivery_transaction_detail->payment_type_id = $lastTransaction->payment_type_id;
                $delivery_transaction_detail->save();
            }

            $payment_transaction_detail = new PaymentTransactionDetail;
            $payment_transaction_detail->reference = $transaction_number;
            $payment_transaction_detail->client_id = $request->client_id;
            $payment_transaction_detail->branch_id = Auth::user()->branch_id;
            $payment_transaction_detail->created_date = date('Y-m-d');
            $payment_transaction_detail->khr = (float) $request->diffKHR;
            $payment_transaction_detail->usd = (float) $request->diffUSD;
            $payment_transaction_detail->save();

            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
            DB::commit();

            return redirect()->back()->with('success', trans('message.save_successfully'));
        } catch (\Exception $e) {

            DB::rollback();

            return back()->with('warning', 'Something Went Wrong!');
        }
    }

    public function PrepareJsonData($client_id, $khrAmount = 0, $usdAmount = 0)
    {
        $shop_success = Delivery::join('delivery_transactions', 'delivery_transactions.delivery_id', 'delivery.id')
            ->leftJoin('zone', 'zone.id', 'delivery.zone_id')
            ->where('delivery.client_id', $client_id)
            // ->where('delivery_transactions.reversed',0)
            ->selectRaw('delivery_transactions.id,
                                    delivery_transactions.delivery_id,
                                    delivery_transactions.amount,
                                    delivery_transactions.amount_khr,
                                    delivery_transactions.amount_usd,
                                    delivery_transactions.branch_id,
                                    delivery_transactions.client_id,
                                    delivery_transactions.closed_date,
                                    delivery_transactions.created_at,
                                    delivery_transactions.created_by_id,
                                    delivery_transactions.created_on,
                                    delivery_transactions.credit, 
                                    delivery_transactions.delivery_transaction_type_id,
                                    delivery_transactions.description,
                                    delivery_transactions.driver_id,
                                    delivery_transactions.name,
                                    delivery_transactions.payment_at,
                                    delivery_transactions.payment_by_id,
                                    delivery_transactions.reason_id,
                                    delivery_transactions.reference,
                                    delivery_transactions.reversed,
                                    delivery_transactions.service_fee,
                                    delivery_transactions.remark_id,
                                    delivery.destination_phone,delivery.status,delivery.submitted_on_date,delivery.notes,zone.zone_name_kh,delivery.update_status_date,delivery.delivery_number,delivery_transactions.payment_type_id')
            ->where('delivery_transactions.delivery_transaction_type_id', 15)
            ->where('delivery.status', 'closed')
            ->get();

        $inprogress = Delivery::join('delivery_transactions', 'delivery_transactions.delivery_id', 'delivery.id')
            ->leftJoin('zone', 'zone.id', 'delivery.zone_id')
            ->where('delivery_transactions.delivery_transaction_type_id', 4)
            ->where('delivery.client_id', $client_id)
            ->where('delivery_transactions.reversed', 0)
            ->selectRaw('delivery_transactions.id,
                                delivery_transactions.delivery_id,
                                delivery_transactions.amount,
                                delivery_transactions.amount_khr,
                                delivery_transactions.amount_usd,
                                delivery_transactions.branch_id,
                                delivery_transactions.client_id,
                                delivery_transactions.closed_date,
                                delivery_transactions.created_at,
                                delivery_transactions.created_by_id,
                                delivery_transactions.created_on,
                                delivery_transactions.credit, 
                                delivery_transactions.delivery_transaction_type_id,
                                delivery_transactions.description,
                                delivery_transactions.driver_id,
                                delivery_transactions.name,
                                delivery_transactions.payment_at,
                                delivery_transactions.payment_by_id,
                                delivery_transactions.reason_id,
                                delivery_transactions.reference,
                                delivery_transactions.reversed,
                                delivery_transactions.service_fee,
                                delivery_transactions.remark_id,
                                delivery.destination_phone,delivery.status,delivery.submitted_on_date,delivery.notes,zone.zone_name_kh,delivery.update_status_date,delivery.delivery_number')
            ->where('delivery.status', 'Delivery')->get();
        $cancel = Delivery::join('delivery_transactions', 'delivery_transactions.delivery_id', 'delivery.id')
            ->leftJoin('zone', 'zone.id', 'delivery.zone_id')
            ->where('delivery.client_id', $client_id)
            ->where('delivery_transactions.delivery_transaction_type_id', 6)
            ->where('delivery_transactions.reversed', 0)
            ->selectRaw('delivery_transactions.id,
                                delivery_transactions.delivery_id,
                                delivery_transactions.amount,
                                delivery_transactions.amount_khr,
                                delivery_transactions.amount_usd,
                                delivery_transactions.branch_id,
                                delivery_transactions.client_id,
                                delivery_transactions.closed_date,
                                delivery_transactions.created_at,
                                delivery_transactions.created_by_id,
                                delivery_transactions.created_on,
                                delivery_transactions.credit, 
                                delivery_transactions.delivery_transaction_type_id,
                                delivery_transactions.description,
                                delivery_transactions.driver_id,
                                delivery_transactions.name,
                                delivery_transactions.payment_at,
                                delivery_transactions.payment_by_id,
                                delivery_transactions.reason_id,
                                delivery_transactions.reference,
                                delivery_transactions.reversed,
                                delivery_transactions.service_fee,
                                delivery_transactions.remark_id,
                                delivery.destination_phone,delivery.status,delivery.submitted_on_date,delivery.notes,zone.zone_name_kh,delivery.update_status_date,delivery.delivery_number')
            ->whereIn('delivery.status', ['Cancel', 'ReturnToStock'])->get();

        $return = Delivery::join('delivery_transactions', 'delivery_transactions.delivery_id', 'delivery.id')
            ->leftJoin('zone', 'zone.id', 'delivery.zone_id')
            ->where('delivery.client_id', $client_id)
            ->where('delivery_transactions.reversed', 0)
            ->selectRaw('delivery_transactions.id,
                                delivery_transactions.delivery_id,
                                delivery_transactions.amount,
                                delivery_transactions.amount_khr,
                                delivery_transactions.amount_usd,
                                delivery_transactions.branch_id,
                                delivery_transactions.client_id,
                                delivery_transactions.closed_date,
                                delivery_transactions.created_at,
                                delivery_transactions.created_by_id,
                                delivery_transactions.created_on,
                                delivery_transactions.credit, 
                                delivery_transactions.delivery_transaction_type_id,
                                delivery_transactions.description,
                                delivery_transactions.driver_id,
                                delivery_transactions.name,
                                delivery_transactions.payment_at,
                                delivery_transactions.payment_by_id,
                                delivery_transactions.reason_id,
                                delivery_transactions.reference,
                                delivery_transactions.reversed,
                                delivery_transactions.service_fee,
                                delivery_transactions.remark_id,
                                delivery.destination_phone,delivery.status,delivery.submitted_on_date,delivery.notes,zone.zone_name_kh,delivery.update_status_date,delivery.delivery_number')
            ->where('delivery_transactions.delivery_transaction_type_id', 14)
            ->where('delivery.status', 'ReturnToShop')->get();
        $instock = Delivery::join('delivery_transactions', 'delivery_transactions.delivery_id', 'delivery.id')
            ->leftJoin('zone', 'zone.id', 'delivery.zone_id')
            ->where('delivery.client_id', $client_id)
            ->where('delivery_transactions.reversed', 0)
            ->selectRaw('delivery_transactions.id,
                                delivery_transactions.delivery_id,
                                delivery_transactions.amount,
                                delivery_transactions.amount_khr,
                                delivery_transactions.amount_usd,
                                delivery_transactions.branch_id,
                                delivery_transactions.client_id,
                                delivery_transactions.closed_date,
                                delivery_transactions.created_at,
                                delivery_transactions.created_by_id,
                                delivery_transactions.created_on,
                                delivery_transactions.credit, 
                                delivery_transactions.delivery_transaction_type_id,
                                delivery_transactions.description,
                                delivery_transactions.driver_id,
                                delivery_transactions.name,
                                delivery_transactions.payment_at,
                                delivery_transactions.payment_by_id,
                                delivery_transactions.reason_id,
                                delivery_transactions.reference,
                                delivery_transactions.reversed,
                                delivery_transactions.service_fee,
                                delivery_transactions.remark_id,
                                delivery.destination_phone,delivery.status,delivery.submitted_on_date,delivery.notes,zone.zone_name_kh,delivery.update_status_date,delivery.delivery_number')
            ->whereIn('delivery.status', ['Booking', 'Booking', 'active', 'Dispatch'])->get();
        $data =
        [
            'shop_success' => $shop_success,
            'inprogress' => $inprogress,
            'cancel' => $cancel,
            'return' => $return,
            'instock' => $instock,
            'total_amounts' => [
                'khr' => $khrAmount,
                'usd' => $usdAmount,
            ],
        ];

        return json_encode($data);
    }

    public function sendtotalagramCustomer($client_id, $reference)
    {

        $end_date = '';
        $telegram = DB::table('telegram_setting')->where('branch_id', Auth::user()->branch_id)->where('flag', 3)->first();

        $botToken = $telegram->telegram_token;
        $chatId = $telegram->chart_id;
        $shop_list = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), 'id', 'mobile', 'telegram', 'link_qrcode_khr', 'link_qrcode_usd')
            ->where('status', 'active')
            ->when($client_id, function ($query) use ($client_id) {
                $query->where('id', $client_id);
            })
            ->whereIn('id', function ($query) {
                $query->select('client_id')
                    ->from('delivery')
                    ->where('status', '!=', 'inactive');
            })
            ->where('branch_id', Auth::user()->branch_id)
            ->distinct()
            ->orderBy('id', 'desc')->get();

        $currentDate = 'ពេលវេលា: '.date('Y-m-d H:i:s');
        $booking_date = 'កាលបរិច្ឆេទ '.date('Y-m-d');

        $text = "📦 របាយការណ៍ដឹកជញ្ជូនប្រចាំថ្ងៃ \n\n";

        $i = 1;
        foreach ($shop_list as $shop) {
            $text .= "- ឈ្មោះហាង {$shop->names}\n";
            $text .= '- កាលបរិច្ចេទ: '.now()->format('d/m/Y')."\n";
            $text .= "- លេខទូរស័ព្ទ: {$shop->mobile}\n";
            $text .= '- សរុបចំនួនកញ្ចប់ (ថ្មី/ចាស់): '
                .getTotalPackegeOld(now(), $shop->id).' / '
                .getTotalPackegeNew(now(), $shop->id)."\n";

            $text .= '- ដឹកជោគជ័យ: '.getTotalCompletePackege(now(), $shop->id)." កញ្ចប់\n";
            $text .= '- កំពុងដឹក: '.getTotalDeliveryPackege(now(), $shop->id)." កញ្ចប់\n";
            $text .= '- មានបញ្ហា: '.getTotalCancelPackege(now(), $shop->id)." កញ្ចប់\n";
            $text .= '- ឥវ៉ានត្រឡប់: '.getTotalReturnPackege(now(), $shop->id)." កញ្ចប់\n";
            $text .= '- នៅក្នុងស្តុក: '.getTotalInStcokPackege(now(), $shop->id)." កញ្ចប់\n";

            $text .= '🚛 សេវាដឹកត្រូវទទួល: $ '.number_format(getTotalSevericeFee(date('Y-m-d'), $shop->id), 2)."\n";

            $text .= "\n💵 Total Amount: $".number_format(getTotalAmount(now(), $shop->id, 'All'), 2)."\n";

            $usd = getTotalInPOD(date('Y-m-d'), $shop->id, 'USD');
            $khr = getTotalInPOD(date('Y-m-d'), $shop->id, 'KHR');
            $serviceFee = getTotalSevericeFee(date('Y-m-d'), $shop->id);
            // Calculate amounts
            $totalReceive = TotalAmountReviceToCustomer($usd, $khr, $serviceFee, 4000);
            // USD and KHR values
            $usdAmount = $totalReceive[0];
            $khrAmount = $totalReceive[1];
            $text .= 'USD: $'.number_format($usdAmount, 2)." USD\n";
            $text .= 'KHR: '.number_format($khrAmount, 0)." រៀល\n";

            // $text .= "USD: $" . number_format(getTotalAmount(now(), $shop->id, "USD"), 2) . "\n";
            // $text .= "KHR: " . number_format(getTotalAmount(now(), $shop->id, "KHR"), 0) . "រៀល\n";

            $text .= "------------------------------\n";
            // $text .= 'របាយការណ៍លំអិត ចុចត្រងនេះ <a href="' . url('report_customer?client_id='.$client_id.'&referance='.$referance) . '">Click Detail</a>' . "\n";
            $text .= 'របាយការណ៍លំអិត ចុចត្រងនេះ <a href="'.url('report_payment_customer?download=1&type=pdf&end_date='.$end_date.'&client_id='.$client_id.'&reference='.$reference).'">Click Detail</a>'."\n";
             $text .= 'ទាញយក​ ចុចត្រងនេះ <a href="'.url('report_payment_customer?download=1&type=excel&end_date='.$end_date.'&client_id='.$client_id.'&reference='.$reference).'">Export Excel</a>'."\n";
            $i++;
        }

        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ]);
        // \flash(trans_choice("successfully for send to telegram shop", 1))->success()->important();

    }

    // clear payment  pickup with shop
    public function pickupPayment(Request $request)
    {

        // $perPage = $request->input('per_page', 5);
        $branch_id = $request->branch_id;
        $client_id = $request->client_id;
        $perPage = $request->input('per_page', 5);
        $orderBy = $request->input('orderBy', 'loans.id');
        $orderByDir = $request->input('orderByDir', 'DESC');

        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }

        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), 'id')
            ->where('status', 'active')
            ->whereIn('id', function ($query) {
                $query->select('client_id')
                    ->from('delivery')
                    ->where('pickuppay', 0)
                    ->whereIn('status', ['closed', 'ReturnToShop']);
            })
            ->where('branch_id', Auth::user()->branch_id)
            ->orderBy('id', 'desc')->get();

        $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn ($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();

        $query = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), 'id', 'mobile', 'telegram', 'link_qrcode_khr', 'link_qrcode_usd')
            ->where('status', 'active')
            ->when($client_id, function ($query) use ($client_id) {
                $query->where('id', $client_id);
            })
            ->whereIn('id', function ($query) {
                $query->select('delivery.client_id')
                    ->from('delivery')
                    ->where('pickuppay', 0)
                    ->whereNotIn('status', ['inactive', 'Deleted', 'CloseReturn']);
            })
            ->where('branch_id', Auth::user()->branch_id)
            ->distinct()
            ->orderBy('id', 'desc');

        $shop_list = $query->paginate($perPage)->appends($request->except('page'));

        JavaScript::put([
            'shop_list' => $shop_list,
            'clients' => $clients,
        ]);

        return theme_view('delivery::delivery.payment.payment_shop.pickup', compact('shop_list', 'clients', 'client_id'));
    }

    public function shopPaymentPickup(Request $request)
    {

        $transaction_number = uniqid();
        // $invoice_number = 'INV-' . now()->format('Ymd') . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
        $client_ids = explode(',', str_replace(' ', '', $request->client_id));
        $this->sendtotalagramCustomerPickup($request->client_id, $transaction_number);

        DB::beginTransaction();
        try {
            $all = Delivery::whereIn('client_id', $client_ids)
                ->where('update_status_date', '<=', date('Y-m-d'))
                ->whereNotIn('status', ['inactive', 'CloseReturn'])
                ->get();
            foreach ($all as $row) {
                $row->pickuppay = 1;
                $row->save();

                // relationship  hasOne  on model
                $lastTransaction = $row->latestTransaction;

                $delivery_transaction_detail = new DeliveryPaymentPickup;

                $delivery_transaction_detail->delivery_transaction_id = $lastTransaction->id;
                $delivery_transaction_detail->delivery_id = $row->id;
                $delivery_transaction_detail->branch_id = Auth::user()->branch_id;

                $delivery_transaction_detail->amount_khr = $lastTransaction->amount_khr;
                $delivery_transaction_detail->amount_usd = $lastTransaction->amount_usd;
                $delivery_transaction_detail->service_fee = $row->service_fee;
                $delivery_transaction_detail->amount = $lastTransaction->amount;
                $delivery_transaction_detail->debit = $lastTransaction->debit;
                $delivery_transaction_detail->name = 'បានធ្វើការទូទាត់ជាមួយហាង';
                $delivery_transaction_detail->payment_at = date('Y-m-d H:s:i');
                $delivery_transaction_detail->payment_by_id = Auth::user()->id;
                $delivery_transaction_detail->closed_date = date('Y-m-d');
                $delivery_transaction_detail->update_status_date = date('Y-m-d');
                $delivery_transaction_detail->zone_name_kh = $row->zone_name_kh;
                $delivery_transaction_detail->delivery_number = $row->delivery_number;
                $delivery_transaction_detail->notes = $row->notes;
                $delivery_transaction_detail->zone_id = $row->zone_id;
                $delivery_transaction_detail->remark_id = $row->remark_id;
                $delivery_transaction_detail->reason_id = $row->reason_id;
                $delivery_transaction_detail->destination_phone = $row->destination_phone;
                $delivery_transaction_detail->driver_id = $row->delivery_officer_id;
                $delivery_transaction_detail->reversed = $lastTransaction->reversed;
                $delivery_transaction_detail->created_on = $lastTransaction->created_on;
                $delivery_transaction_detail->created_by_id = Auth::id();
                $delivery_transaction_detail->delivery_transaction_type_id = $lastTransaction->delivery_transaction_type_id;
                $delivery_transaction_detail->client_id = $row->client_id;
                $delivery_transaction_detail->reversed = $lastTransaction->reversed;
                $delivery_transaction_detail->reference = $transaction_number;
                $delivery_transaction_detail->submitted_on_date = $row->submitted_on_date;
                $delivery_transaction_detail->status = $row->status;
                $delivery_transaction_detail->payment_type_id = $lastTransaction->payment_type_id;
                $delivery_transaction_detail->save();
            }

            $payment_transaction_detail = new PaymentTransactionDetail;
            $payment_transaction_detail->reference = $transaction_number;
            $payment_transaction_detail->client_id = $request->client_id;
            $payment_transaction_detail->branch_id = Auth::user()->branch_id;
            $payment_transaction_detail->created_date  = date('Y-m-d');
            $payment_transaction_detail->created_date = date('Y-m-d');
            $payment_transaction_detail->khr = (float) $request->khrAmount;
            $payment_transaction_detail->usd = (float) $request->usdAmount;
            $payment_transaction_detail->save();
            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
            DB::commit();

            return redirect()->back()->with('success', trans('message.save_successfully'));
        } catch (\Exception $e) {
            DB::rollback();
            dd([
                'Message' => $e->getMessage(),
                'File' => $e->getFile(),
                'Line' => $e->getLine(),
            ]);

            // This will show you the ACTUAL error instead of "Something Went Wrong"
            return back()->with('warning', 'Error: '.$e->getMessage());
        }
    }

    public function sendtotalagramCustomerPickup($client_id, $reference)
    {

        $telegram = DB::table('telegram_setting')->where('id', 3)->where('branch_id', Auth::user()->branch_id)->where('flag', 1)->first();
        $botToken = $telegram->telegram_token;
        $chatId = $telegram->chart_id;
        $shop_list = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), 'id', 'mobile', 'telegram', 'link_qrcode_khr', 'link_qrcode_usd')
            ->where('status', 'active')
            ->when($client_id, function ($query) use ($client_id) {
                $query->where('id', $client_id);
            })
            ->whereIn('id', function ($query) {
                $query->select('client_id')
                    ->from('delivery')
                    ->where('status', '!=', 'inactive');
            })
            ->where('branch_id', Auth::user()->branch_id)
            ->distinct()
            ->orderBy('id', 'desc')->get();

        $currentDate = 'ពេលវេលា: '.date('Y-m-d H:i:s');
        $booking_date = 'កាលបរិច្ឆេទ '.date('Y-m-d');
        $text = "📦 របាយការណ៍Pickupប្រចាំថ្ងៃ \n\n";
        $i = 1;

        foreach ($shop_list as $shop) {
            $text .= "- ឈ្មោះហាង {$shop->names}\n";
            $text .= '- កាលបរិច្ចេទ: '.now()->format('d/m/Y')."\n";
            $text .= "- លេខទូរស័ព្ទ: {$shop->mobile}\n";
            $text .= '- សរុបចំនួនកញ្ចប់ (ចាស់/ថ្មី): '
                .getTotalPackegeNew(now(), $shop->id).' / '
                .getTotalPackegeOld(now(), $shop->id)."\n";

            $text .= '- ដឹកជោគជ័យ: '.getTotalCompletePackege(now(), $shop->id)." កញ្ចប់\n";
            $text .= '- កំពុងដឹក: '.getTotalDeliveryPackege(now(), $shop->id)." កញ្ចប់\n";
            $text .= '- មានបញ្ហា: '.getTotalCancelPackege(now(), $shop->id)." កញ្ចប់\n";
            $text .= '- ឥវ៉ានត្រឡប់: '.getTotalReturnPackege(now(), $shop->id)." កញ្ចប់\n";
            $text .= '- នៅក្នុងស្តុក: '.getTotalInStcokPackege(now(), $shop->id)." កញ្ចប់\n";

            $text .= '🚛 តម្លៃសេវា: $ '.number_format(getTotalSevericeFeePickup(date('Y-m-d'), $shop->id), 2)."\n";

            // $text .= "\n💵 Total Amount: $" . number_format(getTotalAmount(now(), $shop->id, "All"), 2) . "\n";

            // Get totals
            $usd = getTotalInPickup(date('Y-m-d'), $shop->id, 'USD');
            $khr = getTotalInPickup(date('Y-m-d'), $shop->id, 'KHR');
            $serviceFee = getTotalSevericeFeePickup(date('Y-m-d'), $shop->id);

            // Calculate amounts
            $totalReceive = TotalAmountRevicePickupCustomer($usd, $khr, $serviceFee, 4000);
            // USD and KHR values
            $usdAmount = $totalReceive[0];
            $khrAmount = $totalReceive[1];

            $text .= 'USD: $'.number_format($usdAmount, 2)." USD\n";
            $text .= 'KHR: '.number_format($khrAmount, 0)." រៀល\n";

            $text .= "------------------------------\n";
            $text .= 'របាយការណ៍លំអិត ចុចត្រងនេះ <a href="'.url('report_customer_pickup/'.$client_id.'/'.$reference).'">Click Detail</a>'."\n";
        }
        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ]);
        \flash(trans_choice('successfully for send to telegram shop', 1))->success()->important();

        return back();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {

        $branches = Branch::where('id', Auth::user()->branch_id)->get();

        return theme_view('delivery::delivery.zonetype.create', compact('branches'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([

        ]);
        $zonetype = new ZoneType;
        $zonetype->created_by = Auth::id();
        $zonetype->branch_id = $request->branch_id;
        $zonetype->zone_type_en = $request->zone_type_en;
        $zonetype->zone_type_kh = $request->zone_type_kh;
        $zonetype->service_fee = $request->service_fee;
        $zonetype->save();
        custom_fields_save_form('add_zonetype', $request, $zonetype->id);
        activity()->on($zonetype)
            ->withProperties(['id' => $zonetype->id])
            ->log('Create Zonetype');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('delivery/zone_type/');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $loan_note = LoanNote::find($id);

        return theme_view('delivery::loan_note.show', compact('loan_note'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $zonetype = ZoneType::find($id);
        $branches = Branch::where('id', Auth::user()->branch_id)->get();

        return theme_view('delivery::delivery.zonetype.edit', compact('zonetype', 'branches'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            // 'description' => ['required'],
        ]);
        $zonetype = ZoneType::find($id);
        $zonetype->updated_by = Auth::id();
        $zonetype->branch_id = $request->branch_id;
        $zonetype->zone_type_en = $request->zone_type_en;
        $zonetype->zone_type_kh = $request->zone_type_kh;
        $zonetype->service_fee = $request->service_fee;
        $zonetype->save();

        custom_fields_save_form('update_zonetype', $request, $zonetype->id);
        activity()->on($zonetype)
            ->withProperties(['id' => $zonetype->id])
            ->log('Create Zonetype');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('delivery/zone_type/');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $zonetype = ZoneType::find($id);
        $zonetype->status = 0;
        $zonetype->save();
        activity()->on($zonetype)
            ->withProperties(['id' => $zonetype->id])
            ->log('Delete Zone Type');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect('delivery/zone_type/');
    }

    // Transation EOD
    public function endofdays(Request $request)
    {
        $end_date = $request->end_date;
        $branch_id = Auth::user()->branch_id;
        // data
        $summaryDelivery=[];
        if(!empty($end_date)){
        $summaryDelivery = User::join('delivery', 'delivery.delivery_officer_id', 'users.id')
            ->selectRaw("
            users.id,
            users.staff_code,
            CONCAT(users.first_name, ' ', users.last_name) as names,
            (SELECT COUNT(DISTINCT d.client_id) FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as client_all,
            (SELECT COUNT(DISTINCT d.delivery_officer_id) FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as driver_all,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date') as package_all,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status='Dispatch'  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as package_instock,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status='Delivery'  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as package_delivery,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status in('closed','inactive','Completed')  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as package_Completed,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status='Cancel'  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as package_Cancel,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status in('closed','inactive')  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as package_inactive,
            (SELECT IFNULL(SUM(d.service_fee),0)  FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND d.update_status_date BETWEEN '$end_date' AND '$end_date' ) as ServiceFee,
            (SELECT IFNULL(SUM(d.cod),0)  FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND d.update_status_date BETWEEN '$end_date' AND '$end_date' AND d.currency_id='1' ) as CODAmount_USD,
            (SELECT IFNULL(SUM(d.cod),0)  FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND d.update_status_date BETWEEN '$end_date' AND '$end_date' AND d.currency_id='2' ) as CODAmount_khr
        ")
            ->where('delivery.branch_id', $branch_id)
            ->GroupBy('delivery.branch_id')
            ->first();
        }
        $summaryPickup=[];
        if(!empty($end_date)){
       $summaryPickup = Delivery::selectRaw("
                (SELECT COUNT(DISTINCT d.client_id) FROM delivery d 
                    WHERE d.branch_id = $branch_id
                    AND DATE(d.update_status_date) = '$end_date') as Client_all,
                (SELECT IFNULL(SUM(ptd.khr), 0) 
                    FROM payment_transactions_details ptd WHERE ptd.reference IN (
                    SELECT dpp.reference FROM delivery_payment_pickup dpp 
                    WHERE dpp.branch_id = $branch_id 
                    AND dpp.status IN ('Delivery','Completed','closed')
                    AND DATE(dpp.update_status_date) = '$end_date'
                )) as Amount_Payment_KHR,
                (SELECT IFNULL(SUM(ptd.usd), 0) 
                    FROM payment_transactions_details ptd
                    WHERE ptd.reference IN (
                    SELECT dpp.reference FROM delivery_payment_pickup dpp 
                    WHERE dpp.branch_id = $branch_id 
                    AND dpp.status IN ('Delivery','Completed','closed')
                    AND DATE(dpp.update_status_date) = '$end_date'
                )) as Amount_Payment_USD
            ")
            ->where('delivery.branch_id', $branch_id)
            ->whereDate('delivery.update_status_date', $end_date)
            ->groupBy('delivery.branch_id')
            ->first();
        }

        // Summart by driver
        $summaryStaff=[];
        if(!empty($end_date)){
        $summaryStaff = Delivery::selectRaw("
                delivery.delivery_officer_id,
            (SELECT COUNT(DISTINCT d.delivery_officer_id) FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as driver_all,
            (SELECT IFNULL(SUM(d.service_fee),0)  FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND d.update_status_date BETWEEN '$end_date' AND '$end_date' ) as ServiceFee,
            SUM(total_collection_amount_kh) as Amount_khr,
            SUM(total_collection_amount_usd) as Amount_usd,
            (SELECT SUM(t.amount_khr)  FROM delivery_transactions t WHERE t.delivery_transaction_type_id='15' AND t.reversed='0' 
            AND  t.created_on BETWEEN '$end_date' AND '$end_date' AND t.branch_id = $branch_id ) as Amount_clearKHR,
            (SELECT SUM(t.amount_usd)  FROM delivery_transactions t WHERE t.delivery_transaction_type_id='15' AND t.reversed='0' 
            AND  t.created_on BETWEEN '$end_date' AND '$end_date' AND t.branch_id = $branch_id ) as Amount_clearUSD,
           (SELECT SUM(unique_commissions.commission_amount) 
            FROM ( SELECT DISTINCT delivery_id, commission_amount FROM delivery_transactions_commission 
            WHERE delivery_transaction_type_id = '15' AND reversed = '0' AND created_on BETWEEN '$end_date' AND '$end_date' AND branch_id = $branch_id
                ) AS unique_commissions) AS Amount_Commission
             ")
            ->when($end_date, function ($query) use ($end_date) {
                $query->where('delivery.update_status_date', $end_date);
            })
            ->where('delivery.branch_id', $branch_id)
            ->GroupBy('delivery.branch_id')
            ->first();

        
        }
            
        
        // Summart by Shop
        $summaryShop= [];
         if(!empty($end_date)){
                // $summaryShop = Delivery::selectRaw("
                //     (SELECT COUNT(DISTINCT d.client_id) FROM delivery  d  WHERE  d.branch_id = $branch_id
                //         AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as Client_all,
                //     (SELECT IFNULL(SUM(d.service_fee),0)  FROM delivery  d  WHERE  d.branch_id = $branch_id
                //         AND d.update_status_date BETWEEN '$end_date' AND '$end_date' ) as ServiceFee,
                //      SUM(total_collection_amount_kh) as Amount_khr,
                //      SUM(total_collection_amount_usd) as Amount_usd,
                //     (SELECT SUM(t.amount_khr)  FROM delivery_transactions t WHERE t.delivery_transaction_type_id='16' AND t.reversed='0' 
                //     AND  t.created_on BETWEEN '$end_date' AND '$end_date' AND t.branch_id = $branch_id ) as Amount_clearKHR,
                //     (SELECT SUM(t.amount_usd)  FROM delivery_transactions t WHERE t.delivery_transaction_type_id='16' AND t.reversed='0' 
                //     AND  t.created_on BETWEEN '$end_date' AND '$end_date' AND t.branch_id = $branch_id ) as Amount_clearUSD
                // ")
                //     ->when($end_date, function ($query) use ($end_date) {
                //         $query->where('delivery.update_status_date', $end_date);
                //     })
                //     ->where('delivery.branch_id', $branch_id)
                //     ->GroupBy('delivery.branch_id')
                //     ->first();

                $summaryShop = Delivery::selectRaw("
                (SELECT COUNT(DISTINCT d.client_id) FROM delivery d WHERE d.branch_id = $branch_id AND DATE(d.update_status_date) = '$end_date') as Client_all,
                    /* SUM from delivery_transactions_detail table */
                (SELECT IFNULL(SUM(dtd.amount_khr), 0) FROM delivery_transactions_detail dtd WHERE dtd.branch_id = $branch_id 
                    AND DATE(dtd.update_status_date) = '$end_date'
                    AND dtd.status IN ('Completed','closed')) as Amount_khr,
                (SELECT IFNULL(SUM(dtd.amount_usd), 0) FROM delivery_transactions_detail dtd WHERE dtd.branch_id = $branch_id AND DATE(dtd.update_status_date) = '$end_date'
                        AND dtd.status IN ('Completed','closed')) as Amount_usd,

                (SELECT IFNULL(SUM(dtd.service_fee), 0) FROM delivery_transactions_detail dtd 
                    WHERE dtd.branch_id = $branch_id AND DATE(dtd.update_status_date) = '$end_date'
                    AND dtd.status IN ('Completed','closed')) as ServiceFee, 

                (SELECT IFNULL(SUM(ptd.khr), 0) FROM payment_transactions_details ptd WHERE ptd.reference IN (SELECT dpp.reference FROM delivery_transactions_detail dpp WHERE dpp.branch_id = $branch_id AND dpp.status IN ('Completed','closed')
                    AND DATE(dpp.update_status_date) = '$end_date'
                )) as Amount_clearKHR,
                (SELECT IFNULL(SUM(ptd.usd), 0) 
                    FROM payment_transactions_details ptd WHERE ptd.reference IN (SELECT dpp.reference FROM delivery_transactions_detail dpp WHERE dpp.branch_id = $branch_id 
                    AND dpp.status IN ('Completed','closed')
                    AND DATE(dpp.update_status_date) = '$end_date'
                )) as Amount_clearUSD
            ")
            ->where('delivery.branch_id', $branch_id)
            ->whereDate('delivery.update_status_date', $end_date)
            ->groupBy('delivery.branch_id')
            ->first();
        
         }
        if ($request->download) {
            if ($request->type == 'pdf') {
                return theme_view('delivery::delivery.payment.endofdays.endofday_pdf', compact('summaryPickup','summaryDelivery', 'summaryStaff', 'summaryShop', 'end_date', 'branch_id'));
            }
        }
        // Prepare JavaScript variables

        // Render view with data
        $viewData = compact('summaryPickup','summaryDelivery', 'summaryStaff', 'summaryShop', 'end_date', 'branch_id');

        return theme_view('delivery::delivery.payment.endofdays.index', $viewData);
    }

    public function storeendofdays(Request $request)
    {

        $end_off_days = new EndoffDays;
        $end_off_days->end_off_day_date = date('Y-m-d', strtotime($request->end_date));
        $end_off_days->branch_id = Auth::user()->branch_id;
        $end_off_days->save();
        $date = $request->end_date;
        $user = DB::select("
            update users set eod_enable=1 where branch_id='".Auth::user()->branch_id."'
        ");

        return redirect()->route('end_of_days.print_eod', ['date' => $date]);

    }

    public function openday_store(Request $request)
    {
        $ExchangeRate = new ExchangeRate;
        $ExchangeRate->created_by_id = Auth::user()->id;
        $ExchangeRate->rate_buy = $request->rate_bid;
        $ExchangeRate->rate_sale = $request->rate_Ask;
        $ExchangeRate->nbc_rate = $request->rate_nbc;
        $ExchangeRate->rate_date = $request->rate_date;
        $ExchangeRate->branch_id = Auth::user()->branch_id;
        $ExchangeRate->save();
        $user = DB::select("
            update users set eod_enable=0 where branch_id='".Auth::user()->branch_id."'
        ");
        activity()->log('create Open Days');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('/');

    }

    public function printeod(Request $request, $date)
    {

        $end_date = $date;
        $branch_id = Auth::user()->branch_id;
        // data

        $summaryDelivery = User::join('delivery', 'delivery.delivery_officer_id', 'users.id')
            ->selectRaw("
            users.id,
            users.staff_code,
            CONCAT(users.first_name, ' ', users.last_name) as names,
            (SELECT COUNT(DISTINCT d.client_id) FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as client_all,
            (SELECT COUNT(DISTINCT d.delivery_officer_id) FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as driver_all,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date') as package_all,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status='Dispatch'  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as package_instock,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status='Delivery'  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as package_delivery,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status in('closed','inactive','Completed')  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as package_Completed,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status='Cancel'  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as package_Cancel,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status in('closed','inactive')  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as package_inactive,
            (SELECT IFNULL(SUM(d.service_fee),0)  FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND d.update_status_date BETWEEN '$end_date' AND '$end_date' ) as ServiceFee,
            (SELECT IFNULL(SUM(d.cod),0)  FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND d.update_status_date BETWEEN '$end_date' AND '$end_date' AND d.currency_id='1' ) as CODAmount_USD,
            (SELECT IFNULL(SUM(d.cod),0)  FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND d.update_status_date BETWEEN '$end_date' AND '$end_date' AND d.currency_id='2' ) as CODAmount_khr
        ")
            ->where('delivery.branch_id', $branch_id)
            ->GroupBy('delivery.branch_id')
            ->first();
        // Summart by driver
        $summaryStaff = Delivery::selectRaw("
            (SELECT COUNT(DISTINCT d.delivery_officer_id) FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as driver_all,
            (SELECT IFNULL(SUM(d.service_fee),0)  FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND d.update_status_date BETWEEN '$end_date' AND '$end_date' ) as ServiceFee,
            SUM(total_collection_amount_kh) as Amount_khr,
            SUM(total_collection_amount_usd) as Amount_usd,
            (SELECT SUM(t.amount_khr)  FROM delivery_transactions t WHERE t.delivery_transaction_type_id='15' AND t.reversed='0' 
            AND  t.created_on BETWEEN '$end_date' AND '$end_date' AND t.branch_id = $branch_id ) as Amount_clearKHR,
            (SELECT SUM(t.amount_usd)  FROM delivery_transactions t WHERE t.delivery_transaction_type_id='15' AND t.reversed='0' 
            AND  t.created_on BETWEEN '$end_date' AND '$end_date' AND t.branch_id = $branch_id ) as Amount_clearUSD
        ")
            ->when($end_date, function ($query) use ($end_date) {
                $query->where('delivery.update_status_date', $end_date);
            })
            ->where('delivery.branch_id', $branch_id)
            ->GroupBy('delivery.branch_id')
            ->first();
        // Summart by Shop
        $summaryShop = Delivery::selectRaw("
            (SELECT COUNT(DISTINCT d.client_id) FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$end_date' AND '$end_date' ) as Client_all,
            (SELECT IFNULL(SUM(d.service_fee),0)  FROM delivery  d  WHERE  d.branch_id = $branch_id
                AND d.update_status_date BETWEEN '$end_date' AND '$end_date' ) as ServiceFee,
             SUM(total_collection_amount_kh) as Amount_khr,
             SUM(total_collection_amount_usd) as Amount_usd,
            (SELECT SUM(t.amount_khr)  FROM delivery_transactions t WHERE t.delivery_transaction_type_id='16' AND t.reversed='0' 
            AND  t.created_on BETWEEN '$end_date' AND '$end_date' AND t.branch_id = $branch_id ) as Amount_clearKHR,
            (SELECT SUM(t.amount_usd)  FROM delivery_transactions t WHERE t.delivery_transaction_type_id='16' AND t.reversed='0' 
            AND  t.created_on BETWEEN '$end_date' AND '$end_date' AND t.branch_id = $branch_id ) as Amount_clearUSD
        ")
            ->when($end_date, function ($query) use ($end_date) {
                $query->where('delivery.update_status_date', $end_date);
            })
            ->where('delivery.branch_id', $branch_id)
            ->GroupBy('delivery.branch_id')
            ->first();

        return theme_view('delivery::delivery.payment.endofdays.endofday_pdf', compact('summaryDelivery', 'summaryStaff', 'summaryShop', 'end_date', 'branch_id'));

    }

    public function start_days(Request $request)
    {
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = ExchangeRate::join('users', 'users.id', 'exchange_rate_history.created_by_id')
            ->join('branches', 'users.branch_id', 'branches.id')
            ->where('users.branch_id', $branch_id)
            ->orderBy('rate_date', 'DESC')
            ->get();

        return theme_view('delivery::delivery.payment.endofdays.open_days',compact('data'));
    }
}
