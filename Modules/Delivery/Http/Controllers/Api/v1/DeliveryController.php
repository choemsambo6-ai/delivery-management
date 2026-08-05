<?php

namespace Modules\Delivery\Http\Controllers\Api\v1;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Client\Entities\Client;
use Modules\Delivery\Entities\AssignPickup;
use Modules\Delivery\Entities\Booking;
use Modules\Delivery\Entities\ChatSupport;
use Modules\Delivery\Entities\Delivery;
use Modules\Delivery\Entities\DeliveryTransaction;
use Modules\Delivery\Entities\DeliveryTransactionCommission;
use Modules\Delivery\Entities\HrAttendences;
use Modules\Delivery\Entities\HrAttendencesTransaction;
use Modules\Delivery\Entities\HrSetup;
use Modules\Delivery\Entities\Location;
use Modules\Delivery\Entities\LocationHistroy;
use Modules\Delivery\Entities\PaymentType;
use Modules\Delivery\Entities\Remark;
use Modules\Delivery\Entities\Zone;
use Modules\Loan\Entities\Loan;
use Modules\Delivery\Entities\Banner;
use Modules\Loan\Services\FirebaseService;
use Modules\User\Entities\User;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class DeliveryController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('asia/phnom_penh');
        // $this->middleware('auth:api');
        // $this->middleware(['permission:loan.loans.index'])->only(['index', 'get_loans', 'show', 'show_application', 'get_applications']);
        // $this->middleware(['permission:loan.loans.create'])->only(['create', 'create_client_loan', 'store_client_loan', 'store']);
        // $this->middleware(['permission:loan.loans.edit'])->only(['edit', 'edit_client_loan', 'update', 'update_client_loan', 'change_loan_officer']);
        // $this->middleware(['permission:loan.loans.destroy'])->only(['destroy']);
        // $this->middleware(['permission:loan.loans.approve_loan'])->only(['approve_loan', 'undo_approval', 'reject_loan', 'undo_rejection', 'approve_application', 'store_approve_application']);
        // $this->middleware(['permission:loan.loans.disburse_loan'])->only(['disburse_loan', 'undo_disbursement']);
        // $this->middleware(['permission:loan.loans.withdraw_loan'])->only(['withdraw_loan', 'undo_withdrawn']);
        // $this->middleware(['permission:loan.loans.write_off_loan'])->only(['write_off_loan', 'undo_write_off']);
        // $this->middleware(['permission:loan.loans.reschedule_loan'])->only(['reschedule_loan']);
        // $this->middleware(['permission:loan.loans.close_loan'])->only(['close_loan', 'undo_close']);
        // $this->middleware(['permission:loan.loans.calculator'])->only(['calculator']);
        // $this->middleware(['permission:loan.loans.transactions.create'])->only(['create_repayment', 'store_repayment', 'create_loan_linked_charge', 'store_loan_linked_charge']);
        // $this->middleware(['permission:loan.loans.transactions.edit'])->only(['edit_repayment', 'reverse_repayment', 'update_repayment', 'waive_interest', 'waive_charge']);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {

        $limit = $request->limit ? $request->limit : 200;
        $status = $request->status;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $role = $request->roles;
        $delivery_officer_id = '';
        $customer_id = '';
        if ($role == 'driver') {
            $delivery_officer_id = $request->user_id;
        } else {
            $customer_id = $request->user_id;
        }
        $branch_id = $request->branch_id;
        $data = DB::table('delivery')
            ->Join('clients', 'clients.id', 'delivery.client_id')
            ->join('zone', 'zone.id', 'delivery.zone_id')
            ->Leftjoin('reason', 'reason.id', 'delivery.reason_id')
            ->Leftjoin('remark', 'remark.id', 'delivery.remark_id')
            ->Leftjoin('payment_types', 'payment_types.id', 'delivery.payment_type_id')
            ->leftJoin('users', 'users.id', 'delivery.delivery_officer_id')
            ->selectRaw("
            delivery.id,
            delivery.delivery_number as code_number,
            delivery.qrcode_number as delivery_number,
            concat(clients.first_name,' ',clients.last_name) shop,
            concat(users.first_name,' ',users.last_name) as delivery_name,
            delivery.destination_phone,
            users.phone as delivery_phone,
            case when delivery.currency_id=1 then delivery.cod else 0 end as total_amount_usd,
            case when delivery.currency_id=2 then delivery.cod else 0 end as total_amount_khr,
            delivery.total_collection_amount_usd as total_receive_usd,
            delivery.total_collection_amount_kh as total_receive_khr,
            delivery.created_at as created_at,
            delivery.payment_type_id,
            delivery.update_status_date as completed_at,
            users.id as driver_id,
            clients.id as customer_id,
            remark.name_kh as remark,
            clients.mobile as shop_phone,
            delivery.status as delivery_status,
            zone.zone_name_en as zone_name,
            reason.name_kh as reason,
            payment_types.name as payment_type,
            '' as barcode_number,
            '' as images,
            '' as telegram,
            case when delivery.status='Completed' then 'false'
                  when delivery.status='closed' then 'false' else 'true' 
            end as toggleStatus,
            delivery.gallary as gallary,
            delivery.picture as picture
            ")
            // ->when($status, function ($query) use ($status) {
            //     $query->where("delivery.status", $status);
            // })
            ->when($start_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween('delivery.update_status_date', [$start_date, $end_date]);
            })
            ->when($customer_id, function ($query) use ($customer_id) {
                $query->where('delivery.client_id', $customer_id);
            })->when($delivery_officer_id, function ($query) use ($delivery_officer_id) {
                $query->where('delivery.delivery_officer_id', $delivery_officer_id);
            })->when($branch_id, function ($query) use ($branch_id) {
                $query->where('delivery.branch_id', $branch_id);
            })
            ->whereIn('delivery.status', ['Delivery', 'Cancel', 'Completed', 'ReturnToStock'])
            ->where('delivery.delivery_officer_id', $request->user_id)
            ->paginate($limit);
        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
            'data' => $data,
        ];

        return response()->json($data);

    }

    public function search(Request $request)
    {

        $deliveryNo = $request->deliveryNo;
        $data = DB::table('delivery')
            ->Join('clients', 'clients.id', 'delivery.client_id')
            ->join('zone', 'zone.id', 'delivery.zone_id')
            ->leftJoin('users', 'users.id', 'delivery.delivery_officer_id')
            ->selectRaw("
                delivery.id,
                delivery.delivery_number,
                concat(clients.first_name,' ',clients.last_name) shop,
                concat(users.first_name,' ',users.last_name) as delivery_name,
                delivery.destination_phone,
                users.phone as delivery_phone,
                case when delivery.currency_id=1 then delivery.cod else 0 end as total_amount_usd,
                case when delivery.currency_id=2 then delivery.cod else 0 end as total_amount_khr,
                fnTotalReceiveUsd(delivery.id) as total_receive_usd,
                fnTotalReceiveKhr(delivery.id) as total_receive_khr,
                delivery.created_at as created_at,
                fnCompletedAt(delivery.id) as completed_at,
                users.id as driver_id,
                delivery.transfer_id,
                clients.id as customer_id,
                clients.mobile as shop_phone,
                delivery.status as delivery_status,
                zone.zone_name_en as zone_name,
                '' as reason,
                '' as payment_type,
                '' as barcode_number,
                '' as images,
                '' as telegram,
                case when delivery.status='Completed' then 'false'
                    when delivery.status='inactive' then 'false'
                    when delivery.status='ReturnToShop' then 'false'
                    when delivery.status='Deleted' then 'false'
                    when delivery.status='CloseReturn' then 'false'
                    when delivery.status='closed' then 'false' else 'true' 
                end as toggleStatus,
                delivery.gallary as gallary,
                delivery.picture as picture
            ")
            ->whereIn('delivery.status', ['Delivery', 'Cancel', 'ReturnToStock'])
            ->where('delivery.destination_phone', 'like', "%$deliveryNo%")
            ->orwhere('delivery.delivery_number', 'like', "%$deliveryNo%")
            ->orwhere('delivery.qrcode_number', 'like', "%$deliveryNo%")
            ->get();
        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
            'data' => $data,
        ];

        return response()->json($data);

    }

    public function searchDelivery(Request $request)
    {

        $deliveryNo = $request->deliveryNo;
        if (Str::startsWith($deliveryNo, 'TE')) {
          //  $deliveryNo = preg_replace('/^TE/', '', $deliveryNo);
            $whereColumn = 'delivery.qrcode_number';
        } elseif (Str::startsWith($deliveryNo, 'DO')) {
            $deliveryNo = preg_replace('/^DO/', '', $deliveryNo);
            $whereColumn = 'delivery.id';
        } else {
            $whereColumn = 'delivery.qrcode_number';
        }
        $data = DB::table('delivery')
            ->Join('clients', 'clients.id', 'delivery.client_id')
            ->join('zone', 'zone.id', 'delivery.zone_id')
            ->leftJoin('users', 'users.id', 'delivery.delivery_officer_id')
            ->selectRaw("
            delivery.id,
            delivery.delivery_number,
            concat(clients.first_name,' ',clients.last_name) shop,
            concat(users.first_name,' ',users.last_name) as delivery_name,
            delivery.destination_phone,
            users.phone as delivery_phone,
            case when delivery.currency_id=1 then delivery.cod else 0 end as total_amount_usd,
            case when delivery.currency_id=2 then delivery.cod else 0 end as total_amount_khr,
            fnTotalReceiveUsd(delivery.id) as total_receive_usd,
            fnTotalReceiveKhr(delivery.id) as total_receive_khr,
            delivery.created_at as created_at,
            fnCompletedAt(delivery.id) as completed_at,
            users.id as driver_id,
            delivery.transfer_id,
            clients.id as customer_id,
            clients.mobile as shop_phone,
            delivery.status as delivery_status,
            zone.zone_name_en as zone_name,
            '' as reason,
            '' as payment_type,
            '' as barcode_number,
            '' as images,
            '' as telegram,
             case when delivery.status='Completed' then 'false'
                  when delivery.status='inactive' then 'false'
                  when delivery.status='ReturnToShop' then 'false'
                  when delivery.status='Deleted' then 'false'
                  when delivery.status='CloseReturn' then 'false'
                  when delivery.status='closed' then 'false' else 'true' 
            end as toggleStatus,
            delivery.gallary as gallary,
            delivery.picture as picture
            ")
            ->whereIn('delivery.status', ['Delivery', 'Cancel'])
            ->where($whereColumn, $deliveryNo)
            ->get();
        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
            'data' => $data,
        ];

        return response()->json($data);

    }

    // recive package
    public function transferDriver(Request $request)
    {

        $deliveryNo = $request->deliveryNo;

        // If starts with DLP → replace it with THOR
        // if (preg_match('/^DLP/', $deliveryNo)) {
        //     $deliveryNo = preg_replace('/^DLP/', 'THOR', $deliveryNo);
        // }

        $delivery = Delivery::where('delivery_number', $deliveryNo)->first();
        $driver_id_old = $delivery->delivery_officer_id;
        $driver_id_now = $request->driver_id;
        $delivery->delivery_officer_id = $driver_id_now;
        $delivery->transfer_id = 0;
        $delivery->update_status_date = date('Y-m-d');
        $delivery->save();

        $deliveryTransaction = DeliveryTransaction::where('delivery_id', $delivery->id)
            ->where('reversed', 0)
            ->orderBy('id', 'desc')
            ->first();

        $amountkhr = $deliveryTransaction->amount_khr;
        $amountusd = $deliveryTransaction->amount_usd;

        $deliveryTransaction->name = $deliveryTransaction->name.' (ផ្ទេរកញ្ចប់ឥវ៉ាន់)';
        if ($deliveryTransaction->delivery_transaction_type_id == 5) {
            $deliveryTransaction->delivery_transaction_type_id = 17;
        }
        $deliveryTransaction->save();

        $delivery_transaction = new DeliveryTransaction;
        $delivery_transaction->created_by_id = $driver_id_now;
        $delivery_transaction->delivery_id = $delivery->id;
        $delivery_transaction->driver_id = $driver_id_now;
        $delivery_transaction->branch_id = $delivery->branch_id;
        $delivery_transaction->name = 'ផ្ទេរកញ្ចប់ឥវ៉ាន';
        $delivery_transaction->delivery_transaction_type_id = 8;
        $delivery_transaction->created_on = date('Y-m-d');
        $delivery_transaction->amount_khr = $amountkhr;
        $delivery_transaction->amount_usd = $amountusd;
        $delivery_transaction->service_fee = $delivery->service_fee;
        $delivery_transaction->client_id = $delivery->client_id;
        $delivery_transaction->amount = $amountusd + $amountkhr / 4000;
        $delivery_transaction->debit = $amountusd + $amountkhr / 4000;
        $delivery_transaction->reversed = 0;
        $delivery_transaction->save();
        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
        ];

        return response()->json($json);
    }

    // transfer package
    public function transferDelivery(Request $request)
    {

        $deliveryNo = $request->id;
        $delivery = Delivery::where('id', $deliveryNo)->first();

        $delivery->transfer_id = 1;
        $delivery->update_status_date = date('Y-m-d');
        $delivery->save();
        $deliveryTransaction = DeliveryTransaction::where('delivery_id', $delivery->id)
            ->where('reversed', 0)
            ->orderBy('id', 'desc')
            ->first();
        $amountkhr = $deliveryTransaction->amount_khr;
        $amountusd = $deliveryTransaction->amount_usd;
        $delivery_transaction = new DeliveryTransaction;
        $delivery_transaction->created_by_id = $delivery->delivery_officer_id;
        $delivery_transaction->delivery_id = $delivery->id;
        $delivery_transaction->driver_id = $delivery->delivery_officer_id;
        $delivery_transaction->branch_id = $delivery->branch_id;
        $delivery_transaction->name = 'កំណត់កញ្ចប់អាចផ្ទេរបាន';
        $delivery_transaction->delivery_transaction_type_id = 10;
        $delivery_transaction->created_on = date('Y-m-d');
        $delivery_transaction->amount_khr = $amountkhr;
        $delivery_transaction->amount_usd = $amountusd;
        $delivery_transaction->service_fee = $delivery->service_fee;
        $delivery_transaction->client_id = $delivery->client_id;
        $delivery_transaction->amount = $amountusd + $amountkhr / 4000;
        $delivery_transaction->debit = $amountusd + $amountkhr / 4000;
        $delivery_transaction->reversed = 0;
        $delivery_transaction->save();

        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
        ];

        return response()->json($json);
    }

    public function reason(Request $request)
    {
        $data = DB::table('reason')->selectRaw('id,concat(name_en) as name')->where('status', 1)->get();
        $remark = DB::table('remark')->selectRaw('id, concat(name_en) as name')->get();
        $payment_type = DB::table('payment_types')->selectRaw("id, CONCAT(id, ' ', name) as name")->where('active', 1)->get();
        $booking_type = DB::table('booking_type')->selectRaw("id, CONCAT(id, ' ', name) as name")->where('status', 1)->get();
        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
            'data' => $data,
            'booking_type'=> $booking_type,
            'payment_type' => $payment_type,
            'remark' => $remark,
        ];

        return response()->json($json);
    }
    // chat suuport 
   public function chatsupport(Request $request) {
    $id = $request->id;
    $request->validate([
        'sender_id' => 'required',
        'text'      => 'required|string',
    ]);
    $chat = new ChatSupport;
    $chat->delivery_id = $id; 
    $chat->sender_id   = $request->sender_id; 
    $chat->branch_id   = $request->branch_id; 
    $chat->date         = now(); 
    $chat->text        = $request->text; 
    $chat->save();
    return response()->json([
        'status'     => 'success',
        'statusCode' => 200,
        'message'    => 'Chat sent successfully', // ប្ដូរពី Login successful មកវិញ
        'data'       => $chat,
    ], 200);
}
public function getChatsupport(Request $request) {
    
    $delivery_id = $request->id;
    $branch_id = $request->branch_id;
    $data = DB::table('chat_support')
        ->leftJoin('users', 'chat_support.sender_id', '=', 'users.id')
        ->select(
            'chat_support.*', 
            'users.name as sender_name'
        )
        ->where('chat_support.delivery_id', $delivery_id)
        ->where('chat_support.branch_id', $branch_id)
        ->orderBy('chat_support.created_at', 'desc') 
        ->get();
    return response()->json([
        'status' => 'success',
        'message' => 'Chat sent successfully',
        'data'   => $data
    ], 200);
}

    public function payment(Request $request)
    {

        $delivery_officer_id = '';
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $customer_id = '';
        $role = $request->roles;
        $branch_id = $request->branch_id;
        if ($role == 'driver') {
            $delivery_officer_id = $request->user_id;
        } else {
            $customer_id = $request->user_id;
        }
        $data = DB::table('delivery')
            ->join('delivery_transactions', 'delivery_transactions.delivery_id', 'delivery.id')
            ->Join('clients', 'clients.id', 'delivery.client_id')
            ->join('delivery_transactions_commission', 'delivery_transactions_commission.delivery_id', 'delivery.id')
            ->leftJoin('users', 'users.id', 'delivery.delivery_officer_id')
            ->selectRaw("
                delivery_transactions.id,
                delivery_transactions.reference as transaction_id,
                concat(users.first_name,' ',users.last_name) as delivery_name,
                users.phone as delivery_phone,
                sum(delivery_transactions.amount) as total_usd,
                sum(delivery_transactions.amount_usd) as total_amount_usd,
                sum(delivery_transactions.amount_khr) as total_amount_khr,
                sum(delivery_transactions_commission.commission_amount) as total_commission,
                delivery_transactions.created_on as cod_date,
                fnPaymentBy(delivery_transactions.payment_by_id) as verify_by
            ")
            ->where('delivery_transactions.delivery_transaction_type_id', 15)
            ->where('delivery_transactions.reversed', 0)
            ->groupBy('delivery_transactions_commission.delivery_id')
            ->when($start_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween('delivery.update_status_date', [$start_date, $end_date]);
            })
            ->when($customer_id, function ($query) use ($customer_id) {
                $query->where('delivery.client_id', $customer_id);
            })->when($delivery_officer_id, function ($query) use ($delivery_officer_id) {
                $query->where('delivery.delivery_officer_id', $delivery_officer_id);
            })->when($branch_id, function ($query) use ($branch_id) {
                $query->where('delivery.branch_id', $branch_id);
            })->groupBy('delivery_transactions.created_on')->get();

        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
            'data' => $data,
        ];

        return response()->json($data);
    }

    public function dashboard(Request $request)
    {
       
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $driver_id = $request->driver_id;

       

        $db_dashboard = DB::select("
            SELECT `fn_totalPackage`('".$driver_id."','".$end_date."') AS total_package,
            `fn_totalPackageComplete`('".$driver_id."','".$end_date."') AS  total_delivery,
            `fn_totalPackageCollectKH`('".$driver_id."','".$end_date."') AS total_amount_khr,
            `fn_totalPackageCollectUSD`('".$driver_id."','".$end_date."') AS total_amount_usd,
            `fn_totalPackageCancel`('".$driver_id."','".$end_date."') AS total_problem,
            `fn_totalAmountCommission`('".$driver_id."','".$end_date."') AS total_commission,
            `fn_totalPackage`('".$driver_id."','".$end_date."') - `fn_totalPackageComplete`('".$driver_id."','".$end_date."') AS total_stock,
            `fn_totalPackageBooking`('".$driver_id."','".$end_date."') AS total_booking
            ");
        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
            'data' => $db_dashboard,
        ];

        return response()->json($json);
    }

    public function paymentDetail(Request $request)
    {

        $status = $request->status;
        $delivery_officer_id = '';
        $customer_id = '';
        $role = $request->roles;
        $branch_id = $request->branch_id;
        $transaction_id = $request->transaction_id;
        if ($role == 'driver') {
            $delivery_officer_id = $request->user_id;
        } else {
            $customer_id = $request->user_id;
        }
        $data = DB::table('delivery')
            ->Join('clients', 'clients.id', 'delivery.client_id')
            ->join('zone', 'zone.id', 'delivery.zone_id')
            ->join('delivery_transactions', 'delivery_transactions.delivery_id', 'delivery.id')
            ->leftJoin('users', 'users.id', 'delivery.delivery_officer_id')
            ->selectRaw("
            delivery_transactions.id,
            delivery_transactions.reference as invoice_number,
            concat(clients.first_name,' ',clients.last_name) shop_name,
            zone.zone_name_en as zone_name,
            fnCompletedAt(delivery.id) as completed_at,
            delivery.destination_phone,
            delivery.service_fee,
            delivery.service_fee as return_fee,
            concat(users.first_name,' ',users.last_name) as driver_name,
            delivery_transactions.amount_khr,
            delivery_transactions.amount_usd,
            delivery_transactions.delivery_transaction_type_id,
            delivery.delivery_officer_id,
            delivery_transactions.amount,
            '' as payment_by,
            delivery.status
            ")
            ->whereIn('delivery.status',['closed','inactive'])
            ->where('delivery.delivery_officer_id', $request->user_id)
            ->where('delivery_transactions.reference', $transaction_id)
            ->get();

        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
            'data' => $data,
        ];

        return response()->json($data);
    }

    public function storePaymentConfirm(Request $request)
    {

        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $file->move(public_path('storage/uploads/clients'), $filename);
                // push filename into array
                $galleryPaths[] = $filename;
            }
        }

        if (! empty($request->new_remark)) {
            $remark = new Remark;
            $remark->name_en = $request->new_remark;
            $remark->name_kh = $request->new_remark;
            $remark->status = 1;
            $remark->save();
            $request->remark_id = $remark->id;
        }

        if (! empty($request->reason_id)) {
            $delivery = Delivery::with('delivery_product')
                ->where('id', $request->delivery_id)
                ->first();
            $delivery->reason_id = $request->reason_id;
            $delivery->status = 'Cancel';
            $delivery->images = json_encode($galleryPaths);
            $delivery->update_status_date = date('Y-m-d');
            $delivery->save();
            $delivery_transaction = new DeliveryTransaction;
            $delivery_transaction->created_by_id = $request->driver_id;
            $delivery_transaction->delivery_id = $delivery->id;
            $delivery_transaction->service_fee = $delivery->service_fee;
            $delivery_transaction->reason_id = $request->reason_id;
            $delivery_transaction->client_id = $request->client_id;
            $delivery_transaction->remark_id = $request->remark_id;
            $delivery_transaction->branch_id = $delivery->branch_id;
            $delivery_transaction->driver_id = $request->driver_id;
            $delivery_transaction->name = trans_choice('loan::general.cancel', 1);
            $delivery_transaction->delivery_transaction_type_id = 6;
            $delivery_transaction->created_on = date('Y-m-d');
            $delivery_transaction->amount_khr = ($delivery->currency_id == 2) ? $delivery->cod : 0;
            $delivery_transaction->amount_usd = ($delivery->currency_id == 1) ? $delivery->cod : 0;
            $delivery_transaction->amount = $delivery->cod;
            $delivery_transaction->debit = $delivery->cod;
            $delivery_transaction->reversed = 0;
            $delivery_transaction->save();

        } else {
            $request->validate([
                'delivery_id' => ['required'],
                'driver_id' => ['required'],
                'cod_amount_usd' => ['required'],
                'cod_amount_khr' => ['required'],
            ]);
            // $payment_type_id = 1;
            // $payment_type_id = 1;
            $amount_cod_usd = 0;
            $amount_cod_khr = 0;
            $amount_sell_usd = 0;
            $amount_sell_khr = 0;
            $amount_com_usd = 0;
            $amount_com_khr = 0;
            $amountkhr = 0;
            $amountusd = 0;
            $nbc_rate = 4000;
            $otheramountkhr = 0;
            $otheramountusd = 0;

            if ($request->payment_type_id == 4) {
                $amount_cod_khr = $request->staff_amount_kh ?? 0;
                $amount_cod_usd = $request->staff_amount ?? 0;
                $amount_sell_khr = $request->seller_amount_kh ?? 0;
                $amount_sell_usd = $request->seller_amount ?? 0;
                $amount_com_khr = $request->company_amount_kh ?? 0;
                $amount_com_usd = $request->company_amount;
                $amountkhr = $request->staff_amount_kh ?? 0;
                $amountusd = $request->staff_amount ?? 0;
                $otheramountkhr = $request->staff_amount_kh + $request->seller_amount_kh + $request->company_amount_kh ?? 0;
                $otheramountusd = $request->staff_amount + $request->seller_amount + $request->company_amount ?? 0;
            } else {
                $amount_cod_usd = $request->cod_amount_usd ?? 0;
                $amount_cod_khr = $request->cod_amount_khr ?? 0;
                $amountkhr = $request->cod_amount_khr ?? 0;
                $amountusd = $request->cod_amount_usd ?? 0;
                $otheramountkhr = $request->cod_amount_khr ?? 0;
                $otheramountusd = $request->cod_amount_usd ?? 0;

            }

            $delivery = Delivery::with('delivery_product')
                ->where('id', $request->delivery_id)
                ->first();
            if ($delivery->delivery_officer_id == $request->driver_id) {
                if ($delivery->status === 'Completed') {
                    return response()->json([
                        'status' => 'error',
                        'statusCode' => '404',
                        'message' => 'បានធ្វើការបញ្ចប់ពី System រួចរាល់ហើយ! សូមធ្វើការ Refresh មុនពេលធ្វើការបញ្ចប់',
                    ], 404);
                }
                $delivery->status = 'Completed';
                $delivery->update_status_date = date('Y-m-d');
                $delivery->total_collection_amount = ($amountkhr / $nbc_rate) + $amountusd;
                $delivery->total_collection_amount_kh = $amountkhr;
                $delivery->total_collection_amount_usd = $amountusd;
                $delivery->images = json_encode($galleryPaths);
                $delivery->other_collection_amount = ($otheramountkhr / $nbc_rate) + $otheramountusd;
                $delivery->other_collection_amount_kh = $otheramountkhr;
                $delivery->other_collection_amount_usd = $otheramountusd;
                $delivery->payment_type_id = $request->payment_type_id;
                $delivery->remark_id = $request->remark_id;

                $delivery->save();
                DeliveryTransaction::where('delivery_id', $delivery->id)->where('delivery_transaction_type_id', 5)->delete();

                if ($request->payment_type_id == 4) {
                    if ($amount_cod_usd != 0 || $amount_cod_khr != 0) {
                        // Insert data COD Received by Type
                        $delivery_transaction = new DeliveryTransaction;
                        $delivery_transaction->created_by_id = $request->driver_id;
                        $delivery_transaction->delivery_id = $delivery->id;
                        $delivery_transaction->branch_id = $delivery->branch_id;
                        $delivery_transaction->driver_id = $request->driver_id;
                        $delivery_transaction->remark_id = $request->remark_id;
                        $delivery_transaction->payment_type_id = 1;
                        $delivery_transaction->name = trans_choice('loan::general.completed', 1).' by app';
                        $delivery_transaction->delivery_transaction_type_id = 5;
                        $delivery_transaction->created_on = date('Y-m-d');
                        $delivery_transaction->amount_khr = $amount_cod_khr;
                        $delivery_transaction->amount_usd = $amount_cod_usd;
                        $delivery_transaction->service_fee = $delivery->service_fee;
                        $delivery_transaction->client_id = $delivery->client_id;
                        $delivery_transaction->amount = $amount_cod_usd + $amount_cod_khr / 4000;
                        $delivery_transaction->debit = $amount_cod_usd + $amount_cod_khr / 4000;
                        $delivery_transaction->reversed = 2;
                        $delivery_transaction->save();

                    }
                    if ($amount_sell_khr != 0 || $amount_sell_usd != 0) {

                        // Insert data Seller Received
                        $delivery_transaction = new DeliveryTransaction;
                        $delivery_transaction->created_by_id = $request->driver_id;
                        $delivery_transaction->delivery_id = $delivery->id;
                        $delivery_transaction->branch_id = $delivery->branch_id;
                        $delivery_transaction->driver_id = $request->driver_id;
                        $delivery_transaction->remark_id = $request->remark_id;
                        $delivery_transaction->payment_type_id = 2;
                        $delivery_transaction->name = trans_choice('loan::general.completed', 1).' by app';
                        $delivery_transaction->delivery_transaction_type_id = 5;
                        $delivery_transaction->created_on = date('Y-m-d');
                        $delivery_transaction->amount_khr = $amount_sell_khr;
                        $delivery_transaction->amount_usd = $amount_sell_usd;
                        $delivery_transaction->service_fee = $delivery->service_fee;
                        $delivery_transaction->client_id = $delivery->client_id;
                        $delivery_transaction->amount = $amount_sell_usd + $amount_sell_khr / 4000;
                        $delivery_transaction->debit = $amount_sell_usd + $amount_sell_khr / 4000;
                        $delivery_transaction->reversed = 2;
                        $delivery_transaction->save();

                    }
                    if ($amount_com_khr != 0 || $amount_com_usd != 0) {

                        // Insert data Seller Received
                        $delivery_transaction = new DeliveryTransaction;
                        $delivery_transaction->created_by_id = $request->driver_id;
                        $delivery_transaction->delivery_id = $delivery->id;
                        $delivery_transaction->branch_id = $delivery->branch_id;
                        $delivery_transaction->driver_id = $request->driver_id;
                        $delivery_transaction->remark_id = $request->remark_id;
                        $delivery_transaction->payment_type_id = 3;
                        $delivery_transaction->name = trans_choice('loan::general.completed', 1).' by app';
                        $delivery_transaction->delivery_transaction_type_id = 5;
                        $delivery_transaction->created_on = date('Y-m-d');
                        $delivery_transaction->amount_khr = $amount_com_khr;
                        $delivery_transaction->amount_usd = $amount_com_usd;
                        $delivery_transaction->service_fee = $delivery->service_fee;
                        $delivery_transaction->client_id = $delivery->client_id;
                        $delivery_transaction->amount = $amount_com_usd + $amount_com_khr / 4000;
                        $delivery_transaction->debit = $amount_com_usd + $amount_com_khr / 4000;
                        $delivery_transaction->reversed = 2;
                        $delivery_transaction->save();

                    }
                } else {
                    // Insert data COD Received by Type
                    $delivery_transaction = new DeliveryTransaction;
                    $delivery_transaction->created_by_id = $request->driver_id;
                    $delivery_transaction->delivery_id = $delivery->id;
                    $delivery_transaction->branch_id = $delivery->branch_id;
                    $delivery_transaction->driver_id = $request->driver_id;
                    $delivery_transaction->remark_id = $request->remark_id;
                    $delivery_transaction->payment_type_id = $request->payment_type_id;
                    $delivery_transaction->name = trans_choice('loan::general.completed', 1).' by app';
                    $delivery_transaction->delivery_transaction_type_id = 5;
                    $delivery_transaction->created_on = date('Y-m-d');
                    $delivery_transaction->amount_khr = $amount_cod_khr;
                    $delivery_transaction->amount_usd = $amount_cod_usd;
                    $delivery_transaction->service_fee = $delivery->service_fee;
                    $delivery_transaction->client_id = $delivery->client_id;
                    $delivery_transaction->amount = $amount_cod_usd + $amount_cod_khr / 4000;
                    $delivery_transaction->debit = $amount_cod_usd + $amount_cod_khr / 4000;
                    $delivery_transaction->reversed = 2;
                    $delivery_transaction->save();

                }
                
                // Insert data Commission
                $driver_commission = User::find($delivery->delivery_officer_id);
                $percentage = $driver_commission->percentage ?? 0;
                $total_commission = ($delivery->service_fee * $percentage) / 100;

                DeliveryTransactionCommission::where('delivery_id', $delivery->id)
                            ->where('delivery_transaction_type_id', 15) // ប្រភេទ Commission
                            ->delete();

                $delivery_transaction_commission = new DeliveryTransactionCommission;
                $delivery_transaction_commission->created_by_id = Auth::id();
                $delivery_transaction_commission->delivery_id = $delivery->id;
                $delivery_transaction_commission->zone_id = $delivery->zone_id;
                $delivery_transaction_commission->driver_id = $delivery_transaction->driver_id;
                $delivery_transaction_commission->client_id = $delivery_transaction->client_id;
                $delivery_transaction_commission->branch_id = $delivery->branch_id;
                $delivery_transaction_commission->payment_type_id = $delivery_transaction->payment_type_id;
                $delivery_transaction_commission->payment_detail_id = $delivery_transaction->payment_detail_id;
                $delivery_transaction_commission->delivery_transaction_type_id = 15;
                $delivery_transaction_commission->name = 'ទូទាត់កម្រៃជើងសារជាមួយអ្នកដឹក';
                $delivery_transaction_commission->date = $delivery->created_on;
                $delivery_transaction_commission->created_on = date('Y-m-d');
                $delivery_transaction_commission->amount_khr = $amountkhr;
                $delivery_transaction_commission->amount_usd = $amountusd;
                $delivery_transaction_commission->service_fee = $delivery_transaction->service_fee;
                $delivery_transaction_commission->amount = $amountusd + $amountkhr / 4000;
                $delivery_transaction_commission->commission_amount = $total_commission;
                $delivery_transaction_commission->debit = $amountusd + $amountkhr / 4000;
                $delivery_transaction_commission->reversed = 0;
                $delivery_transaction_commission->save();

            } else {
                return response()->json([
                    'status' => 'error',
                    'statusCode' => '404',
                    'message' => 'កញ្ចប់នៅ បុគ្គិលិកផ្សេង អ្នកគ្មានសិទ្ទបញ្ចប់',
                ], 404);

            }
        }
        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
        ];

        return response()->json($json);
    }

    public function scanProduct(Request $request)
    {

        $delivery_id = $request->id;
        if (Str::startsWith($delivery_id, 'TE')) {
            //$delivery_id = preg_replace('/^TE/', '', $delivery_id);
            $whereColumn = 'delivery.qrcode_number';
        } elseif (Str::startsWith($delivery_id, 'DO')) {
           $delivery_id = preg_replace('/^DO/', '', $delivery_id);
            $whereColumn = 'delivery.id';
        } else {
            $whereColumn = 'delivery.qrcode_number';
        }
        $delivery = DB::table('delivery')
            ->Join('clients', 'clients.id', 'delivery.client_id')
            ->join('zone', 'zone.id', 'delivery.zone_id')
            ->leftJoin('users', 'users.id', 'delivery.delivery_officer_id')
            ->selectRaw("
            delivery.id,
            delivery.delivery_number,
            concat(clients.first_name,' ',clients.last_name) shop,
            concat(users.first_name,' ',users.last_name) as delivery_name,
            delivery.destination_phone,
            users.phone as delivery_phone,
            case when delivery.currency_id=1 then delivery.cod else 0 end as total_amount_usd,
            case when delivery.currency_id=2 then delivery.cod else 0 end as total_amount_khr,
            fnTotalReceiveUsd(delivery.id) as total_receive_usd,
            fnTotalReceiveKhr(delivery.id) as total_receive_khr,
            delivery.created_at as created_at,
            fnCompletedAt(delivery.id) as completed_at,
            users.id as driver_id,
            delivery.transfer_id,
            clients.id as customer_id,
            clients.mobile as shop_phone,
            delivery.status as delivery_status,
            zone.zone_name_en as zone_name,
            '' as reason,
            '' as payment_type,
            '' as barcode_number,
            '' as images,
            '' as telegram,
             case when delivery.status='Completed' then 'false'
                  when delivery.status='inactive' then 'false'
                  when delivery.status='ReturnToShop' then 'false'
                  when delivery.status='Deleted' then 'false'
                  when delivery.status='CloseReturn' then 'false'
                  when delivery.status='closed' then 'false' else 'true' 
            end as toggleStatus,
            delivery.gallary as gallary,
            delivery.picture as picture
            ")
            ->whereIn('delivery.status', ['Dispatch', 'PickUp', 'Delivery','ReturnToStock'])
            ->where($whereColumn, $delivery_id)
            ->get();

        if ($delivery[0]->delivery_status == 'Dispatch' || $delivery[0]->delivery_status == 'PickUp' ||  $delivery[0]->delivery_status == 'ReturnToStock' ) {

            $deliveryupdate = Delivery::where($whereColumn, $delivery_id)->first();
            $deliveryupdate->delivery_officer_id = $request->driver_id;
            $deliveryupdate->update_status_date = date('Y-m-d');
            $deliveryupdate->status = 'Delivery';
            $deliveryupdate->save();

            $deliveryTransaction = DeliveryTransaction::where('delivery_id', $deliveryupdate->id)
            // ->where('reversed',0)
                ->orderBy('id', 'desc')
                ->first();
            $amountkhr = $deliveryTransaction->amount_khr;
            $amountusd = $deliveryTransaction->amount_usd;

            $delivery_transaction = new DeliveryTransaction;
            $delivery_transaction->created_by_id = $request->driver_id;
            $delivery_transaction->delivery_id = $deliveryupdate->id;
            $delivery_transaction->driver_id = $request->driver_id;
            $delivery_transaction->branch_id = $deliveryupdate->branch_id;
            $delivery_transaction->name = trans_choice('loan::general.delivery', 1).' by app';
            $delivery_transaction->delivery_transaction_type_id = 4;
            $delivery_transaction->created_on = date('Y-m-d');
            $delivery_transaction->amount_khr = $amountkhr;
            $delivery_transaction->amount_usd = $amountusd;
            $delivery_transaction->service_fee = $deliveryupdate->service_fee;
            $delivery_transaction->client_id = $deliveryupdate->client_id;
            $delivery_transaction->amount = $amountusd + $amountkhr / 4000;
            $delivery_transaction->debit = $amountusd + $amountkhr / 4000;
            $delivery_transaction->save();
            $json = [
                'status' => 'Receive Package',
                'statusCode' => '200',
                'message' => 'បានទទួលឥវ៉ាន់ដោយជោគជ័យ',
            ];

            return response()->json($json);
        }
        $data = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
            'data' => $delivery,
        ];

        return response()->json($data);
    }

    // now not use it
    public function getProduct(Request $request)
    {
        // dd($request->all());
        $delivery_id = $request->id;
        if (Str::startsWith($delivery_id, 'TE')) {
            //$delivery_id = preg_replace('/^TE/', '', $delivery_id);
            $delivery = Delivery::where('qrcode_number', $delivery_id)->first();
        } elseif (Str::startsWith($delivery_id, 'DO')) {
            $delivery_id = preg_replace('/^DO/', '', $delivery_id);
            $delivery = Delivery::where('id', $delivery_id)->first();
        } else {
            $delivery = Delivery::where('qrcode_number', $delivery_id)->first();
        }
        $delivery->delivery_officer_id = $request->driver_id;
        $delivery->update_status_date = date('Y-m-d');
        $delivery->status = 'Delivery';
        $delivery->save();

        $deliveryTransaction = DeliveryTransaction::where('delivery_id', $delivery->id)
        // ->where('reversed',0)
            ->orderBy('id', 'desc')
            ->first();
        $amountkhr = $deliveryTransaction->amount_khr;
        $amountusd = $deliveryTransaction->amount_usd;

        $delivery_transaction = new DeliveryTransaction;
        $delivery_transaction->created_by_id = $request->driver_id;
        $delivery_transaction->delivery_id = $delivery->id;
        $delivery_transaction->driver_id = $request->driver_id;
        $delivery_transaction->branch_id = $delivery->branch_id;
        $delivery_transaction->name = trans_choice('loan::general.delivery', 1).' by app';
        $delivery_transaction->delivery_transaction_type_id = 4;
        $delivery_transaction->created_on = date('Y-m-d');
        $delivery_transaction->amount_khr = $amountkhr;
        $delivery_transaction->amount_usd = $amountusd;
        $delivery_transaction->service_fee = $delivery->service_fee;
        $delivery_transaction->client_id = $delivery->client_id;
        $delivery_transaction->amount = $amountusd + $amountkhr / 4000;
        $delivery_transaction->debit = $amountusd + $amountkhr / 4000;
        $delivery_transaction->save();
        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'បានទទួលឥវ៉ាន់ដោយជោគជ័យ',
        ];

        return response()->json($json);
    }

    // Costumer App
    public function clientdashboard(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $customer_id = DB::table('users')->where('id', $request->customer_id)->value('client_id');
        $roleCheck = $request->permission;

        if ($roleCheck == 'customer' && ! empty($customer_id)) {
            $db_dashboard = DB::select("
                SELECT `fn_totalPackageClient`('".$customer_id."','".$end_date."') AS total_package,
                `fn_totalPackageCompleteClient`('".$customer_id."','".$end_date."') AS  package_complete,
                `fn_totalPackageCollectClientKH`('".$customer_id."','".$end_date."') AS total_amount_khr,
                `fn_totalPackageCollectClientUSD`('".$customer_id."','".$end_date."') AS total_amount_usd,
                `fn_totalPackageCancelClient`('".$customer_id."','".$end_date."') AS package_problem,
                `fn_totalPackageProcessClient`('".$customer_id."','".$end_date."') AS package_process,
                `fn_totalPackageInstockClient`('".$customer_id."','".$end_date."') AS package_stock,
                `fn_totalPackageBookingClient`('".$customer_id."','".$end_date."') AS package_booking,
                `fn_totalPackageReturnClient`('".$customer_id."','".$end_date."') AS package_return
                
                ");
            $json = [
                'status' => 'success',
                'statusCode' => '200',
                'message' => 'Login successful',
                'data' => $db_dashboard,
            ];

            return response()->json($json);
        } else {
            $json = [
                'status' => 'error',
                'statusCode' => 401, // លេខ 401 គឺសម្រាប់ Unauthorized
                'message' => 'Invalid login details or Not Customer Permission',
                'data' => null,
            ];
        return response()->json($json, 401); 

        }
    }

    public function clientlistdelivery(Request $request)
    {
        $limit = $request->limit ? $request->limit : 200;
        $status = ucfirst($request->status);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $role = $request->roles;
        $branch_id = $request->branch_id;
        $customer_id = DB::table('users')->where('id', $request->customer_id)->value('client_id');

        if ($role == 'customer' && ! empty($customer_id)) {
            $data1 = DB::table('delivery')
                ->Join('clients', 'clients.id', 'delivery.client_id')
                ->join('zone', 'zone.id', 'delivery.zone_id')
                ->Leftjoin('reason', 'reason.id', 'delivery.reason_id')
                ->Leftjoin('remark', 'remark.id', 'delivery.remark_id')
                ->Leftjoin('payment_types', 'payment_types.id', 'delivery.payment_type_id')
                ->leftJoin('users', 'users.id', 'delivery.delivery_officer_id')
                ->selectRaw("
                    delivery.id,
                    delivery.qrcode_number as delivery_number,
                    concat(clients.first_name,' ',clients.last_name) shop,
                    concat(users.first_name,' ',users.last_name) as delivery_name,
                    delivery.destination_phone,
                    users.phone as delivery_phone,
                    case when delivery.currency_id=1 then delivery.cod else 0 end as total_amount_usd,
                    case when delivery.currency_id=2 then delivery.cod else 0 end as total_amount_khr,
                    delivery.total_collection_amount_usd as total_receive_usd,
                    delivery.total_collection_amount_kh as total_receive_khr,
                    delivery.created_at as created_at,
                    delivery.payment_type_id,
                    delivery.update_status_date as completed_at,
                    users.id as driver_id,
                    clients.id as customer_id,
                    remark.name_kh as remark,
                    clients.mobile as shop_phone,
                    delivery.status as delivery_status,
                    zone.zone_name_en as zone_name,
                    reason.name_kh as reason,
                    payment_types.name as payment_type,
                    '' as barcode_number,
                    '' as images,
                    '' as telegram,
                    case when delivery.status='Completed' then 'false'
                        when delivery.status='closed' then 'false' else 'true' 
                    end as toggleStatus,
                    delivery.gallary as gallary,
                    delivery.picture as picture
                ")
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('delivery.update_status_date', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('delivery.branch_id', $branch_id);
                })
                ->when($status, function ($query) use ($status) {
                    if ($status != 'All') {
                            if ($status == 'ReturnToShop') {
                                $query->where('delivery.status', ['ReturnToShop']);
                            }elseif($status == 'Cancel') {
                                $query->whereIn('delivery.status', ['Cancel', 'ReturnToStock']);
                            } elseif ($status == 'Completed') {
                                $query->whereIn('delivery.status', ['Completed', 'closed']);
                            } elseif ($status == 'Delivery') {
                                $query->where('delivery.status', ['Delivery']);
                            } elseif ($status == 'Dispatch') {
                                $query->whereIn('delivery.status', [ 'Booking', 'active', 'Dispatch']);
                            }
                    }
                    else {
                        $query->whereIn('delivery.status', ['Cancel', 'ReturnToStock', 'Completed', 'closed', 'Booking', 'active', 'Dispatch', 'Delivery']);
                    }
                })
                ->where('delivery.client_id', $customer_id);
            // data 2
            $data2 = DB::table('delivery')
                ->Join('clients', 'clients.id', 'delivery.client_id')
                ->join('zone', 'zone.id', 'delivery.zone_id')
                ->Leftjoin('reason', 'reason.id', 'delivery.reason_id')
                ->Leftjoin('remark', 'remark.id', 'delivery.remark_id')
                ->Leftjoin('payment_types', 'payment_types.id', 'delivery.payment_type_id')
                ->leftJoin('users', 'users.id', 'delivery.delivery_officer_id')
                ->selectRaw("
                    delivery.id,
                    delivery.qrcode_number as delivery_number,
                    concat(clients.first_name,' ',clients.last_name) shop,
                    concat(users.first_name,' ',users.last_name) as delivery_name,
                    delivery.destination_phone,
                    users.phone as delivery_phone,
                    case when delivery.currency_id=1 then delivery.cod else 0 end as total_amount_usd,
                    case when delivery.currency_id=2 then delivery.cod else 0 end as total_amount_khr,
                    delivery.total_collection_amount_usd as total_receive_usd,
                    delivery.total_collection_amount_kh as total_receive_khr,
                    delivery.created_at as created_at,
                    delivery.payment_type_id,
                    delivery.update_status_date as completed_at,
                    users.id as driver_id,
                    clients.id as customer_id,
                    remark.name_kh as remark,
                    clients.mobile as shop_phone,
                    delivery.status as delivery_status,
                    zone.zone_name_en as zone_name,
                    reason.name_kh as reason,
                    payment_types.name as payment_type,
                    '' as barcode_number,
                    '' as images,
                    '' as telegram,
                    case when delivery.status='Completed' then 'false'
                        when delivery.status='closed' then 'false' else 'true' 
                    end as toggleStatus,
                    delivery.gallary as gallary,
                    delivery.picture as picture
                    ")
                ->where('delivery.update_status_date', '<', $end_date)
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('delivery.branch_id', $branch_id);
                })
                ->when($status, function ($query) use ($status) {
                    if ($status != 'All') {
                        if ($status == 'ReturnToShop') {
                            $query->where('delivery.status', ['ReturnToShop']);
                        }elseif($status == 'Cancel') {
                          $query->whereIn('delivery.status', ['Cancel', 'ReturnToStock']);
                        } elseif ($status == 'Completed') {
                            $query->whereIn('delivery.status', ['Completed', 'closed']);
                        } elseif ($status == 'Delivery') {
                            $query->where('delivery.status', ['Delivery']);
                        } elseif ($status == 'Dispatch') {
                            $query->whereIn('delivery.status', [ 'Booking', 'active', 'Dispatch']);
                        }
                    } else {
                        $query->whereIn('delivery.status', ['Cancel', 'ReturnToStock', 'Completed', 'closed', 'Booking', 'active', 'Dispatch', 'Delivery']);

                    }
                })
                ->where('delivery.client_id', $customer_id);

            $data = $data1->unionAll($data2)->paginate($limit);

            if (count($data) == 0) {
                $json = [
                    'data' => $data,
                ];

                return response()->json($data);

            } else {
                $json = [
                    'status' => 'success',
                    'statusCode' => '200',
                    'message' => 'Login successful',
                    'data' => $data,
                ];

                return response()->json($data);

            }

        } else {
            return response()->json('Invalid login details', 'Not Customer Permission');
        }
    }

    public function clientpayment(Request $request)
    {

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $role = $request->roles;
        $branch_id = $request->branch_id;
        $customer_id = DB::table('users')->where('id', $request->customer_id)->value('client_id');

        if ($role == 'customer' && ! empty($customer_id)) {
            $data = DB::table('payment_details')
                ->Join('clients', 'clients.id', 'payment_details.client_id')
                ->selectRaw("
                payment_details.id,
                payment_details.reference as transaction_id,
                concat(clients.first_name,' ',clients.last_name) as  client_name,
                clients.mobile as client_phone,
                sum(payment_details.amount_usd) as total_amount_usd,
                sum(payment_details.amount_khr) as total_amount_khr,
                sum(payment_details.service_fee) as total_amount_fee,
                payment_details.created_date as paid_date
            ")
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('payment_details.created_date', [$start_date, $end_date]);
                })
                ->where('payment_details.client_id', $customer_id)
                ->where('payment_details.branch_id', $branch_id)
                ->groupBy('payment_details.reference')->orderBy('payment_details.created_date', 'DESC')->get();

            if (count($data) == 0) {
                $json = [
                    'data' => $data,
                ];

                return response()->json($data);

            } else {
                $json = [
                    'status' => 'success',
                    'statusCode' => '200',
                    'message' => 'Login successful',
                    'data' => $data,
                ];

                return response()->json($data);

            }

        } else {
            return response()->json('Invalid login details', 'Not Customer Permission');
        }
    }

    public function clientpaymentDetail(Request $request)
    {

        $transaction_id = $request->transaction_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $role = $request->roles;
        $branch_id = $request->branch_id;
        $customer_id = DB::table('users')->where('id', $request->customer_id)->value('client_id');

        if ($role == 'customer' && ! empty($customer_id)) {
            $data = DB::table('delivery')
                ->Join('clients', 'clients.id', 'delivery.client_id')
                ->join('zone', 'zone.id', 'delivery.zone_id')
                ->join('delivery_transactions', 'delivery_transactions.delivery_id', 'delivery.id')
                ->leftJoin('users', 'users.id', 'delivery.delivery_officer_id')
                ->selectRaw("
                delivery_transactions.id,
                delivery_transactions.reference as invoice_number,
                concat(clients.first_name,' ',clients.last_name) shop_name,
                zone.zone_name_en as zone_name,
                fnCompletedAt(delivery.id) as completed_at,
                delivery.destination_phone,
                delivery.service_fee,
                delivery.service_fee as return_fee,
                concat(users.first_name,' ',users.last_name) as driver_name,
                delivery_transactions.amount_khr,
                delivery_transactions.amount_usd,
                delivery_transactions.delivery_transaction_type_id,
                delivery.delivery_officer_id,
                delivery.client_id,
                delivery_transactions.service_fee,
                '' as payment_by,
                delivery.status
                ")
                ->where('delivery.client_id', $customer_id)
                ->where('delivery_transactions.reference', $transaction_id)
                ->get();

            if (count($data) == 0) {
                $json = [
                    'data' => $data,
                ];

                return response()->json($data);
            } else {
                $json = [
                    'status' => 'success',
                    'statusCode' => '200',
                    'message' => 'Login successful',
                    'data' => $data,
                ];

                return response()->json($data);
            }
        } else {
            return response()->json('Invalid login details', 'Not Customer Permission');
        }
    }

     public function listClientbooking(Request $request){

        $limit = $request->limit ? $request->limit : 200;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $role = $request->roles;
        $branch_id = $request->branch_id;
        $customer_id = DB::table('users')->where('id', $request->customer_id)->value('client_id');
        if ($role == 'customer' && ! empty($customer_id)) {
        $data = DB::table('booking')
            ->join('clients', 'clients.id', '=', 'booking.client_id')
            ->leftJoin('users', 'users.id', '=', 'booking.pickup_id')
            ->selectRaw("
                booking.id,
                booking.booking_date,
                booking.address,
                booking.noted,
                booking.status,
                booking.qty_package,
                concat(clients.first_name,' ',clients.last_name) shop,
                concat(users.first_name,' ',users.last_name) as pickup_name,
                users.phone as delivery_phone,
                clients.id as customer_id,
                clients.mobile as shop_phone
            ")
            ->where('booking.branch_id',$branch_id)
            ->where('booking.client_id',$customer_id)
            ->whereIn('booking.status',['booked','pending','confirmed'])
            ->when($start_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween('booking.booking_date', [$start_date, $end_date]);
            })
         ->paginate($limit);
          return response()->json([
            'status' => 'success',
            'statusCode' => 200,
            'message' => 'Data retrieved successfully',
            'data' => $data,
        ]);
    }
    return response()->json([
        'status' => 'error',
        'message' => 'Unauthorized or Customer not found',
    ], 403);
    }

    public function clientpaymentprint(Request $request)
    {

        $transaction_id = $request->transaction_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $role = $request->roles;
        $branch_id = $request->branch_id;
        $customer_id = DB::table('users')->where('id', $request->customer_id)->value('client_id');

        if ($role == 'customer' && ! empty($customer_id)) {
            return theme_view('loan::delivery.report.report_customer_detail_app', compact('customer_id', 'transaction_id'));

        } else {
            return response()->json('Invalid login details', 'Not Customer Permission');
        }
    }

    // Get Location Map in system
    public function getupdatelocation(Request $request)
    {

        // update locatin History
        if (Location::where('driver_id', $request->user_id)->where('date', $request->date)->count() > 0) {
            $data = Location::where('driver_id', $request->user_id)->where('date', $request->date)->first();
            $data->lat = $request->lat_id;
            $data->lng = $request->lng_id;
            $data->date = $request->date;
            $data->date_time = Carbon::now('Asia/Phnom_Penh')->format('Y-m-d H:i:s');
            $data->driver_id = $request->user_id;
            $data->branch_id = $request->branch_id;
            $data->save();

        } else {
            $data = new Location;
            $data->lat = $request->lat_id;
            $data->lng = $request->lng_id;
            $data->date = $request->date;
            $data->date_time = Carbon::now('Asia/Phnom_Penh')->format('Y-m-d H:i:s');
            $data->driver_id = $request->user_id;
            $data->branch_id = $request->branch_id;
            $data->save();
        }

        $date_histroy = new LocationHistroy;
        $date_histroy->locationmap_id = $data->id;
        $date_histroy->lat = $request->lat_id;
        $date_histroy->lng = $request->lng_id;
        $date_histroy->date = $request->date;
        $date_histroy->date_time = Carbon::now('Asia/Phnom_Penh')->format('Y-m-d H:i:s');
        $date_histroy->driver_id = $request->user_id;
        $date_histroy->branch_id = $request->branch_id;
        $date_histroy->save();

        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'កែប្រែរទីតាំងជោគជ័យ!',
        ];

        return response()->json($json);
    }

    // Get Update Scan Qr Code
    public function getupdatescanqrcode(Request $request)
    {

        $date_time = Carbon::now('Asia/Phnom_Penh')->format('Y-m-d H:i:s');
        $time = Carbon::now('Asia/Phnom_Penh');

        $dataSetup = HrSetup::where('branch_id', $request->branch_id)->where('active', 1)->first();

        // Insert Data
        if (HrAttendences::where('staff_id', $request->user_id)->where('date', $request->date)->count() > 0) {
            $att = HrAttendences::where('staff_id', $request->user_id)->where('date', $request->date)->first();
            $att->staff_id = $request->user_id;
            $att->branch_id = $request->branch_id;
            $att->on_duty_time = $dataSetup->on_duty_time_moring;
            $att->off_duty_time = $dataSetup->off_duty_time_evening;
            if ($request->type == 'check_in') {
                $att->check_in = $time->format('H:i:s');
            } else {
                $att->check_out = $time->format('H:i:s');
            }
            $att->att_time = $time->format('H:i:s');
            $att->date = date('Y-m-d');
            $att->date_time = $date_time;
            $att->scan_check_type = $request->type;
            $att->attendence_type = 'present';
            $att->save();
        } else {
            $att = new HrAttendences;
            $att->staff_id = $request->user_id;
            $att->branch_id = $request->branch_id;
            $att->on_duty_time = $dataSetup->on_duty_time_moring;
            $att->off_duty_time = $dataSetup->off_duty_time_evening;
            if ($request->type == 'check_in') {
                $att->check_in = $time->format('H:i:s');
            } else {
                $att->check_out = $time->format('H:i:s');
            }
            $att->att_time = $time->format('H:i:s');
            $att->date = date('Y-m-d');
            $att->date_time = $date_time;
            $att->scan_check_type = $request->type;
            $att->attendence_type = 'present';
            $att->save();
        }
        $att_transaction = new HrAttendencesTransaction;
        $att_transaction->attendence_id = $att->id;
        $att_transaction->staff_id = $request->user_id;
        $att_transaction->branch_id = $request->branch_id;

        $onMorning = Carbon::parse($dataSetup->on_duty_time_moring);
        $offMorning = Carbon::parse($dataSetup->off_duty_time_moring);
        $onEvening = Carbon::parse($dataSetup->on_duty_time_evening);
        $offEvening = Carbon::parse($dataSetup->off_duty_time_evening);

        $checkTime = $time;

        if ($request->type == 'check_in') {
            $att_transaction->check_in = $checkTime->format('H:i:s');
            if ($checkTime >= $onMorning && $checkTime <= $offMorning) {
                // Late if check-in after on-duty time
                $att_transaction->late_time = max(0, $onMorning->diffInMinutes($checkTime, false));
                // 🌇 EVENING CHECK-IN (between 13:00 and 17:00)
            } elseif ($checkTime >= $onEvening && $checkTime <= $offEvening) {
                $att_transaction->late_time = max(0, $onEvening->diffInMinutes($checkTime, false));
            }
        } else {
            $att_transaction->check_out = $checkTime->format('H:i:s');
            if ($checkTime >= $onMorning && $checkTime <= $offMorning) {
                $checkIn = Carbon::parse($att_transaction->check_in);
                $att_transaction->work_time = $checkIn->diffInMinutes($checkTime);

                // 🌆 EVENING CHECK-OUT (13:00–17:00)
            } elseif ($checkTime >= $onEvening && $checkTime <= $offEvening) {
                $checkIn = Carbon::parse($att_transaction->check_in);
                $att_transaction->work_time = $checkIn->diffInMinutes($checkTime);
            }
        }
        $att_transaction->att_time = $time->format('H:i:s');
        $att_transaction->date = date('Y-m-d');
        $att_transaction->date_time = $date_time;
        $att_transaction->qrcode_id = $request->qrcode_id;
        $att_transaction->lenght_location = $request->lenght_location;
        $att_transaction->lat = $request->lat_id;
        $att_transaction->lng = $request->lng_id;
        $att_transaction->save();

        $att->late_time = $att_transaction->late_time;
        $att->save();

        $json = [
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'ជោគជ័យ!',
        ];

        return response()->json($json);

    }

    // Manage Process Booking
    public function booking_list(Request $request){

        $limit = $request->limit ? $request->limit : 200;
        $status = $request->status;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $role = $request->roles;
        $pickup_id = '';
        $customer_id = '';
        if ($role == 'driver') {
            $pickup_id = $request->pickup_id;
        } else {
            $customer_id = $request->pickup_id;
        }
        $branch_id = $request->branch_id;
        $data = DB::table('booking')
            ->join('clients', 'clients.id', '=', 'booking.client_id')
            ->leftJoin('users', 'users.id', '=', 'booking.pickup_id')
            ->selectRaw("
                booking.id,
                booking.booking_date,
                booking.address,
                booking.noted,
                booking.status,
                booking.qty_package,
                concat(clients.first_name,' ',clients.last_name) shop,
                concat(users.first_name,' ',users.last_name) as pickup_name,
                users.phone as delivery_phone,
                clients.id as customer_id,
                clients.mobile as shop_phone
            ")
            ->orderBy('booking.id','desc')
            ->when($start_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween('booking.booking_date', [$start_date, $end_date]);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where('booking.branch_id', $branch_id);
            })
           ->where(function ($query) use ($role, $request) {
                $query->where('booking.status', '=', 'booked')
                ->orWhere(function ($subQuery) use ($role, $request) {
                    if ($role == 'driver') {
                        $subQuery->whereIn('booking.status', ['pending', 'confirmed'])
                                ->where('booking.pickup_id', $request->pickup_id);
                    } else {
                        $subQuery->where('booking.client_id', $request->pickup_id);
                    }
                });
            })
            ->paginate($limit);
            $json = [
                'status' => 'success',
                'statusCode' => '200',
                'message' => 'Login successful',
                'data' => $data,
            ];

        return response()->json($data);
    }
     public function acceptbooking(Request $request) {
            $id = $request->id;
            $role = $request->roles;
            $branch_id = $request->branch_id;
    
        if ($role == 'driver') {
            $pickup_id = $request->pickup_id;
            $booking = Booking::where('id', $id)->where('branch_id', $branch_id)->first();
            $booking->status = 'pending'; 
            $booking->pickup_id = $pickup_id; 
            $booking->end_time  = now(); 
            $booking->save();
            return response()->json([
                'status' => 'success',
                'statusCode' => '200',
                'message' => 'បានទទួលការកក់រួចរាល់ (Accepted)',
                'data' => $booking
            ]);
        
        return response()->json([
            'status' => 'error',
            'message' => 'រកមិនឃើញការកក់នេះក្នុងសាខារបស់អ្នកទេ'
        ], 404);
    }
    return response()->json([
        'status' => 'error',
        'message' => 'មានតែ Driver ទេ ទើបអាចទទួលការកក់បាន'
    ], 403);
}
    public function booking(Request $request)
    {

        $role = $request->roles;
        $branch_id = $request->branch_id;
        $customer_id = DB::table('users')->where('id', $request->customer_id)->value('client_id');
        $clients = [];
        if ($role == 'customer' && ! empty($customer_id)) {
            $clients = Client::select(
                DB::raw("CONCAT(auto_num, '-', first_name, ' ', last_name) as names"),
                'id', 'mobile','address'
            )->where('id', $customer_id)->where('status', 'active')->where('branch_id', $branch_id)
                ->orderBy('id', 'desc')
                ->get();
        }

        return response()->json([
            'status' => 'success',
            'statusCode' => '200',
            'message' => 'Login successful',
            'clients' => $clients,
        ], 200);
    }
    public function storebooking(Request $request)
    {

        $galleryPaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $file->move(public_path('storage/uploads/clients/'), $filename);
                // push filename into array
                $galleryPaths[] = $filename;

            }
        }

        $request->validate([
            'phone_number' => ['required', 'string'],
           
        ]);
        $role = $request->roles;
        $customer_id = DB::table('users')->where('id', $request->customer_id)->value('client_id');

        try {
            if ($role == 'customer' && ! empty($customer_id)) {
                $booking = new Booking;
                $booking->client_id         = $customer_id;
                $booking->phone_number      = $request->phone_number;
                $booking->address           = $request->address;
                $booking->booking_date      = $request->booking_date;
                $booking->booking_date_time = now();
                $booking->noted             = $request->noted;
                $booking->branch_id         = $request->branch_id;
                $booking->booking_type_id   = $request->booking_type_id;
                $booking->qty_package       = $request->qty_package;
                $booking->images            = json_encode($galleryPaths);
                $booking->save();

                // Telegram bot
                $client = Client::find($booking->client_id);

                $telegram = DB::table('telegram_setting')->where('id', 4)->where('branch_id', $booking->branch_id)->where('flag', 1)->first();

                if ($telegram) {
                    $botToken = $telegram->telegram_token;
                    $chatId = $telegram->chart_id;
                    $text = "📦 <b> Booking </b>\n\n";
                    $text .= 'កាលបរិច្ឆេទ: '.date('d/m/Y')."\n";
                    $text .= "ឈ្មោះហាង: {$client->name}\n";
                    $text .= "ឈ្មោះហាង: {$client->mobile}\n";
                    $text .= "ទីតាំង Pickup: {$booking->address}\n";
                    $text .= "ចំនួនកញ្ចប់: {$booking->qty_package} កញ្ចប់\n";
                    $images = is_array($booking->images) ? $booking->images : json_decode($booking->images, true);
                    if (! empty($images) && is_array($images)) {
                        $media = [];
                        $request = Http::asMultipart();
                        foreach ($images as $index => $image) {
                            $photoPath = public_path('storage/uploads/clients/'.$image);
                            if (file_exists($photoPath)) {
                                $fileFieldName = 'file_'.$index;
                                // ភ្ជាប់ File ទៅក្នុង Request
                                $request->attach($fileFieldName, file_get_contents($photoPath), $image);
                                // បង្កើត Structure សម្រាប់ sendMediaGroup
                                $mediaData = [
                                    'type' => 'photo',
                                    'media' => "attach://{$fileFieldName}",
                                ];
                                // ដាក់ Caption តែលើរូបភាពដំបូងគេបង្អស់ (ដើម្បីកុំឱ្យ Caption លោតស្ទួន)
                                if ($index === 0) {
                                    $mediaData['caption'] = $text;
                                    $mediaData['parse_mode'] = 'HTML';
                                }
                                $media[] = $mediaData;
                            }
                        }
                        if (! empty($media)) {
                            // ផ្ញើជា Album
                            $request->post("https://api.telegram.org/bot{$botToken}/sendMediaGroup", [
                                'chat_id' => $chatId,
                                'media' => json_encode($media),
                            ]);
                        } else {
                            // បើរក File រូបភាពមិនឃើញក្នុង Server ផ្ញើតែអត្ថបទ
                            Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                                'chat_id' => $chatId,
                                'text' => $text,
                                'parse_mode' => 'HTML',
                            ]);
                        }
                    } else {
                        // បើគ្មានរូបភាពក្នុង Database ផ្ញើតែអត្ថបទ
                        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                            'chat_id' => $chatId,
                            'text' => $text,
                            'parse_mode' => 'HTML',
                        ]);
                    }
                }
                $assignments = AssignPickup::where('client_id', $customer_id)
                                            ->get();
                if ($assignments->isNotEmpty()) {
                    foreach ($assignments as $assign) {
                        
                        // ក្នុងករណីរបស់អ្នក pickup_id គឺជា user_id របស់ Driver
                        $driver = User::find($assign->pickup_id); 

                        if ($driver && $driver->tokens()->exists()) {
                            $tokens = $driver->tokens()->pluck('token');

                            $firebaseService = new FirebaseService();
                            $title = 'ការកក់ថ្មីពីអតិថិជន';
                            $body = "មានអតិថិជនកក់ឥវ៉ាន់ថ្មី! សូមពិនិត្យមើលក្នុងប្រព័ន្ធ។";
                            $data = [
                                'booking_id' => (string)$booking->id,
                                'client_id'  => (string)$customer_id,
                                'pickup_id'  => (string)$assign->pickup_id
                            ];
                            foreach ($tokens as $token) {
                                $firebaseService->sendNotification($token, $title, $body, $data);
                            }
                            \Log::info("Notification sent to Driver (Pickup ID): {$assign->pickup_id}");
                        }
                    }
                } else {
                    \Log::warning("No drivers assigned to Client ID: {$customer_id} in assign_pickup table.");
                }
            }

            return response()->json([
                'status' => 'success',
                'statusCode' => '200',
                'message' => 'Login successful',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create booking',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
public function confirmedPickup(Request $request)
{
    DB::beginTransaction();
    // ១. បង្កើនពេលវេលាសម្រាប់ដំណើរការ (ការពារ Connection Reset)
    set_time_limit(300); 

    // ២. រៀបចំ Manager សម្រាប់បង្រួមរូបភាព
    $manager = new ImageManager(new Driver());
    $galleryPaths = [];
    $destinationPath = public_path('storage/uploads/clients/');

    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
    }

    // ៣. ចាប់ផ្ដើម Upload និងបង្រួមរូបភាព
    if ($request->hasFile('images')) {
        $files = array_values($request->file('images'));
        foreach ($files as $key => $file) {
            try {
                $filename = time() . '_' . $key . '_' . uniqid() . '.webp';
                $path = $destinationPath . $filename;

                $image = $manager->read($file);
                $image->scale(width: 1200); // បង្រួមទំហំ
                $image->toWebp(70)->save($path); // ប្តូរជា WebP គុណភាព 70%

                $galleryPaths[$key] = $filename;
            } catch (\Exception $e) {
                \Log::error("Image Processing Error: " . $e->getMessage());
            }
        }
    }

    // ៤. រៀបចំ Barcode
    $barcodeInput = $request->barcode_numbers;
    if (is_string($barcodeInput)) {
        $barcodeInput = str_replace(['[', ']', ' '], '', $barcodeInput);
        $barcodes = explode(',', $barcodeInput);
    } else {
        $barcodes = $barcodeInput ?? [];
    }
   
    // ៥. រកមើល Booking
    $confirmed = Booking::find($request->id);
    if (!$confirmed) {
        return response()->json(['message' => 'រកមិនឃើញទិន្នន័យកក់ (Booking not found)'], 404);
    }

    $lastDelivery = null;

    try {
        DB::transaction(function () use ($request, $confirmed, $galleryPaths, $barcodes, &$lastDelivery) {
            $branch = DB::table('branches')->find($request->branch_id);
            
            if (!$branch) throw new \Exception("រកមិនឃើញសាខាឡើយ។");

            $maxAutoNum = Delivery::where('branch_id', $branch->id)
                ->lockForUpdate()
                ->max('auto_num') ?? 0;

            // ប្រើចំនួនរូបភាពដែល upload បានពិតប្រាកដ ឬប្រើ real_package ពី request
            // $packageCount = (int) $request->real_package;
            $packageCount = count($barcodes);
            // add count barcode for has scan
           // $packageCount = count($galleryPaths);
            
            if ($packageCount === 0) {
                throw new \Exception('ចំនួនកញ្ចប់អីវ៉ាន់មិនអាចស្មើ ០ ទេ។');
            }

            for ($i = 0; $i < $packageCount; $i++) {
                $currentBarcode = $barcodes[$i] ?? null;
                
                // លក្ខខណ្ឌឆែក Barcode
                if ($currentBarcode) {
                    $barcodeForCheck = str_ireplace('TE', '', $currentBarcode);
                    if (!DB::table('qrcode_blankitem')->where('number_qrcode', $barcodeForCheck)->exists()) {
                        throw new \Exception("Barcode $currentBarcode មិនមានក្នុងប្រព័ន្ធទេ។");
                    }
                    if (Delivery::where('qrcode_number', $currentBarcode)->exists()) {
                        throw new \Exception("Barcode $currentBarcode ត្រូវបានប្រើរួចហើយ។");
                    }
                }

                $maxAutoNum++;
                $zoneId = $request->zone_id[$i] ?? null;
                $getDeliveryID = DB::table('zone')
                    ->leftJoin('zone_type', 'zone_type.id', 'zone.zone_type_id')
                    ->where('zone.id', $zoneId)
                    ->first();

                // បង្កើត Delivery
                $delivery = new Delivery;
                $delivery->branch_id         = $branch->id;
                $delivery->auto_num          = $maxAutoNum;
                $delivery->delivery_number   = $branch->brshort . $branch->id . sprintf('%04d', $maxAutoNum);
                $delivery->client_id         = $request->client_id;
                $delivery->qrcode_number     = $currentBarcode; 
                $delivery->images            = $galleryPaths[$i] ?? null; // យករូបភាពតាមលំដាប់ Loop
                $delivery->booking_id        = $confirmed->id;
                $delivery->zone_id           = $zoneId;
                $delivery->date              = $request->date ?? date('Y-m-d');
                $delivery->created_by_id     = $request->pickup_id;
                $delivery->pickup_by_id      = $request->pickup_id;
                
                $codAmount = $request->cod_amount[$i] ?? 0;
                $delivery->cod_orig          = $codAmount;
                $delivery->cod               = $codAmount;
                $delivery->currency_id       = $request->currency_id[$i] ?? 1;
                $delivery->service_fee       = $request->service_fee ?? 0;
                $delivery->decimals          = 2;
                $delivery->delivery_officer_id = $request->delivery_officer_id[$i] ?? ($getDeliveryID?->driver_id ?? null);
                
                $delivery->status = 'PickUp';
                $delivery->pickup_date = date('Y-m-d');
                $delivery->update_status_date = date('Y-m-d');
                
                if ($delivery->delivery_officer_id) {
                    $delivery->status = 'Delivery';
                }

                $delivery->save();

                // បង្កើត Transactions (ត្រូវប្រាកដថា Function នេះមានក្នុង Controller)
                if (method_exists($this, 'createDeliveryTransactions')) {
                    $this->createDeliveryTransactions($delivery, $request, $confirmed, $i);
                }

                $lastDelivery = $delivery;
            }

            // Update ស្ថានភាព Booking ក្រោយពេល Loop បញ្ចប់ជោគជ័យ
            $confirmed->real_package = $confirmed->real_package + $packageCount;
            $confirmed->branch_id    = $request->branch_id;
            $confirmed->client_id    = $request->client_id;
            $confirmed->status       = "confirmed";
            $confirmed->pickup_id    = $request->pickup_id;
            $confirmed->end_time     = now();
            $confirmed->images       = json_encode(array_values($galleryPaths));
            $confirmed->save();
        });

        if ($lastDelivery) {
            activity()->on($lastDelivery)->withProperties(['id' => $lastDelivery->id])->log('Create Delivery');
        }
        DB::commit();
        return response()->json(['message' => 'ការបញ្ជាក់ការទទួលទំនិញបានជោគជ័យ!'], 200);

    } catch (\Exception $e) {
        // dd($e);
        DB::rollBack();
        // បើមាន Error វានឹង Rollback ទិន្នន័យទាំងអស់ក្នុង Transaction
        \Log::error("Confirmed Pickup Error: " . $e->getMessage());
        return response()->json(['message' => 'បរាជ័យ៖ ' . $e->getMessage()], 400); 
    }
}
/**
 * មុខងារជំនួយសម្រាប់បង្កើត Transaction ដើម្បីឱ្យកូដខាងលើមើលទៅស្អាត (Clean Code)
 */
private function createDeliveryTransactions($delivery, $request, $confirmed, $index)
{
    $total_amount = $delivery->cod;
    $amount_usd = ($delivery->currency_id == 1) ? $total_amount : 0;
    $amount_khr = ($delivery->currency_id == 2) ? $total_amount : 0;

    // 1. Transaction Type 1 (Booking)
    $dt1 = new DeliveryTransaction;
    $dt1->delivery_id = $delivery->id;
    $dt1->branch_id = $delivery->branch_id;
    $dt1->name = "Booking";
    $dt1->delivery_transaction_type_id = 1;
    $dt1->amount = $total_amount;
    $dt1->debit = $total_amount;
    $dt1->amount_usd = $amount_usd;
    $dt1->amount_khr = $amount_khr;
    $dt1->date = $delivery->date;
    $dt1->created_by_id = $request->pickup_id;
    $dt1->save();

    // 2. Transaction Type 2 (Pickup)
    if (!empty($confirmed->pickup_id)) {
        $dt2 = new DeliveryTransaction;
        $dt2->created_by_id = $confirmed->pickup_id;
        $dt2->pickup_id = $confirmed->pickup_id;
        $dt2->delivery_id = $delivery->id;
        $dt2->branch_id = $delivery->branch_id;
        $dt2->driver_id = $delivery->delivery_officer_id;
        $dt2->name = trans_choice('delivery::general.pickup', 1);
        $dt2->delivery_transaction_type_id = 2;
        $dt2->date = $delivery->date;
        $dt2->client_id = $request->client_id;
        $dt2->created_on = date('Y-m-d');
        $dt2->amount_usd = $amount_usd;
        $dt2->amount_khr = $amount_khr;
        $dt2->amount = $total_amount;
        $dt2->debit = $total_amount;
        $dt2->service_fee = $request->service_fee ?? 0;
        $dt2->save();
    }
}

    // scan product for scan in by user admin 
    public function ScangetProduct(Request $request){

        $delivery_id = $request->id;
        if (Str::startsWith($delivery_id, 'TE')) {
            $whereColumn = 'delivery.qrcode_number';
        } elseif (Str::startsWith($delivery_id, 'DO')) {
           $delivery_id = preg_replace('/^DO/', '', $delivery_id);
            $whereColumn = 'delivery.id';
        } else {
            $whereColumn = 'delivery.qrcode_number';
        }
        $branch_id = $request->branch_id;
        $roleCheck = $request->roles;
        if ($roleCheck == 'admin') {
            $data = DB::table('delivery')
                ->Join('clients', 'clients.id', 'delivery.client_id')
                ->join('zone', 'zone.id', 'delivery.zone_id')
                ->join('users', 'users.id', 'delivery.delivery_officer_id')
                ->Leftjoin('reason', 'reason.id', 'delivery.reason_id')
                ->Leftjoin('remark', 'remark.id', 'delivery.remark_id')
                ->selectRaw("
                        delivery.id,
                        delivery.delivery_number,
                        concat(clients.first_name,' ',clients.last_name) shop,
                        concat(users.first_name,' ',users.last_name) as delivery_name,
                        delivery.destination_phone,
                        users.phone as delivery_phone,
                        case when delivery.currency_id=1 then delivery.cod else 0 end as total_amount_usd,
                        case when delivery.currency_id=2 then delivery.cod else 0 end as total_amount_khr,
                        delivery.total_collection_amount_usd as total_receive_usd,
                        delivery.total_collection_amount_kh as total_receive_khr,
                        delivery.created_at as created_at,
                        delivery.update_status_date as completed_at,
                        users.id as driver_id,
                        clients.id as customer_id,
                        clients.mobile as shop_phone,
                        delivery.status as delivery_status,
                        zone.zone_name_en as zone_name,
                        reason.name_kh as reason,
                        '' as barcode_number,
                        '' as images,
                        '' as telegram,
                        case when delivery.status='Completed' then 'false'
                            when delivery.status='closed' then 'false' else 'true' 
                        end as toggleStatus,
                        delivery.gallary as gallary,
                        delivery.picture as picture
                ")
                ->where('delivery.branch_id',$branch_id)
                ->where('delivery.status','Cancel')
                ->where($whereColumn, $delivery_id)
                ->get();
            }
            $json = [
                'status' => 'success',
                'statusCode' => 200,
                'message' => 'Delivery details retrieved successfully', // Updated for clarity
                'data' => $data,
            ];

            return response()->json($json);
    }
public function getlistbanner(Request $request)
    {
        try {
            $paginate = $request->paginate ?? 10;
            $data = Banner::select(['gallery'])
                ->where('status', 1)
                ->orderBy('id', 'DESC')
                ->paginate($paginate);

            // Transform output to full URL
            $data->getCollection()->transform(function ($v) {
                $filename = $v->gallery;

                // If empty, return null
                if (!$filename) {
                    return null;
                }
                return url('storage/uploads/clients/' . $filename);
            });

            return response()->json([
                "status" => "success",
                "statusCode" => 200,
                "message" => "Success",
                "data" => $data,
            ]);

        } catch (\Exception $e) {
            return $this->sendError('warning', 'Something Went Wrong!');
        }
    }
 

public function StoreScanIn(Request $request) {
    
    // 1. Validation
    if (!$request->has('id') || !is_array($request->id)) {
        return response()->json([
            'status' => 'error',
            'message' => 'No delivery IDs provided'
        ], 400);
    }

    // 2. Role & Permission Check
    // Assuming you are passing 'role' in the request or using auth()
    $isAdmin = ($request->roles === 'admin'); 
    $userBranchId = $request->branch_id;

    try {
        DB::beginTransaction();

        foreach ($request->id as $deliveryId) {
            $update = Delivery::find($deliveryId);
            
           

            // Update Delivery Status
            $update->delivery_officer_id = null;
            $update->status = 'ReturnToStock';
            $update->save();

            // Financial Logic
            $total_amount = $update->cod ?? 0;
            $amount_usd = ($update->currency_id == 1) ? $total_amount : 0;
            $amount_khr = ($update->currency_id == 2) ? $total_amount : 0;

            // Create Delivery Transaction
            $delivery_transaction = new DeliveryTransaction;
            $delivery_transaction->created_by_id = $request->user_id;
            $delivery_transaction->driver_id     = null;
            $delivery_transaction->pickup_id     = $update->pickup_by_id ?? null;
            $delivery_transaction->delivery_id   = $update->id;
            $delivery_transaction->branch_id     = $request->branch_id;
            $delivery_transaction->service_fee   = $update->service_fee;
            $delivery_transaction->client_id     = $update->client_id;
            $delivery_transaction->name          = "ស្កេនចូលស្តុកវិញ";
            $delivery_transaction->delivery_transaction_type_id = 7;
            $delivery_transaction->date          = now()->format('Y-m-d');
            $delivery_transaction->created_on    = now()->format('Y-m-d');
            $delivery_transaction->amount_usd    = $amount_usd;
            $delivery_transaction->amount_khr    = $amount_khr;
            $delivery_transaction->amount        = $total_amount;
            $delivery_transaction->debit         = $total_amount;
            $delivery_transaction->save();

            // Activity Log - Tagging if an Admin performed the action
            $logMessage = $isAdmin ? 'Admin: Return to Stock Scan In' : 'Staff: Return to Stock Scan In';
            
            activity()->on($update)
                ->withProperties(['id' => $update->id, 'role' => $request->role])
                ->log($logMessage);
        }

        DB::commit();

        return response()->json([
            'status' => 'success',
            'statusCode' => 200,
            'message' => 'Items scanned back to stock successfully'
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Scan In Error: " . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'statusCode' => 500,
            'message' => 'Internal Server Error'
        ], 500);
    }
}

}
