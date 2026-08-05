<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laracasts\Flash\Flash;
use Illuminate\Support\Str;
use Modules\Loan\Entities\LoanContractType;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Client\Entities\Client;
use Modules\Core\Entities\PaymentDetail;
use Modules\Core\Entities\PaymentType;
use Modules\CustomField\Entities\CustomField;
use Illuminate\Support\Facades\Storage;
use Modules\Loan\Entities\Fund;
use Modules\Loan\Services\FirebaseService;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\ZoneType;
use Modules\Loan\Entities\Sale;
use Modules\Loan\Entities\Warehouse;
use Modules\Loan\Entities\Product;
use Modules\Loan\Entities\Unit;
use Modules\Loan\Entities\PaymentStatus;
use Modules\Loan\Entities\ProductSale;
use Modules\Loan\Entities\ProductWarehouse;
use QrCode;
use Modules\Loan\Entities\LoanNote;
use Modules\Loan\Entities\Reason;
use Modules\Loan\Entities\Returns;
use Modules\Loan\Entities\QrcodeBlank;
use Modules\Loan\Entities\QrcodeBlankItem;
use Modules\Accounting\Entities\Supplier;
use Modules\Loan\Entities\ReturnDetail;
use Modules\Loan\Entities\PaymentMethod;
use Modules\Loan\Entities\ReturnList;
use Modules\Loan\Entities\LoanApplication;
use Modules\Loan\Entities\LoanCharge;
use Modules\Loan\Entities\LoanHistory;
use Modules\Loan\Entities\LoanLinkedCharge;
use Modules\Loan\Entities\LoanOfficerHistory;
use Modules\Loan\Entities\LoanProduct;
use Modules\Loan\Entities\LoanPurpose;
use Modules\Loan\Entities\LoanContract;
use Modules\Loan\Entities\LoanRepaymentSchedule;
use Modules\Loan\Entities\LoanTransaction;
use Modules\Loan\Entities\LoanGroup;
use Modules\Loan\Events\LoanStatusChanged;
use Modules\Loan\Events\TransactionUpdated;
use Modules\User\Entities\User;
use Modules\Branch\Entities\Branch;
use Modules\Loan\Entities\LoanGuarantor;
use Modules\Loan\Entities\QrCodeBank;
use Modules\Core\Entities\Currency;
use Modules\User\Entities\UserToken;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\MulticastSendReport;
use JavaScript;
use PDF;
use Modules\Accounting\Entities\ChartOfAccount;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Loan\Exports\LoanExcelExport;
use Modules\Loan\Exports\LoanWrittenOffExcelExport;
use Modules\Loan\Exports\LoanExport;
use Modules\Client\Entities\ClientsAssets;
use Modules\Client\Entities\ClientsCashFlow;
use Modules\Client\Entities\ClientsExpenses;
use Modules\Client\Entities\ClientsDebt;
use Illuminate\Support\Facades\Http;
use Modules\User\Entities\AssignMember;
// use SimpleSoftwareIO\QrCode\Facades\QrCode;
// member delivery
use Modules\Loan\Entities\Delivery;
use Modules\Loan\Entities\DeliveryProduct;
use Modules\Loan\Entities\Zone;
use Modules\Loan\Entities\DeliveryTransaction;
use Modules\Loan\Entities\DeliveryTransactionType;

class DeliveryController extends Controller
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
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {

        $perPage            = $request->input('per_page', 50);
        $search             = $request->input('s');
        $status             = $request->input('status');
        $branch_id          = $request->branch_id ?? Auth::user()->branch_id;
        $driver_id          = $request->users_id;
        $client_id          = $request->client_id;
        $start_date         = $request->start_date;
        $end_date           = $request->end_date;
        $pickup_id          = $request->pickup_id; 

    
        $perPage = $request->input('per_page', 10);
        $orderBy = $request->input('orderBy', 'loans.id');
        $orderByDir = $request->input('orderByDir', 'DESC');

        $user = User::with('roles')->where('status', 'active')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'name' => $row->first_name . ' ' . $row->last_name,
                'id'  => $row->id
            ];
            array_push($users, $d);
        }
        
        $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy("id", "ASC")->get();
        $delivery = Delivery::where('id')->where('branch_id', Auth::user()->branch_id)->get();

        $query = Delivery::join("clients", "clients.id", "delivery.client_id")
            ->join("branches", "branches.id", "delivery.branch_id")
            ->Leftjoin("users", "users.id", "delivery.delivery_officer_id")
           ->leftJoin("users as pickup_officer", "pickup_officer.id", "delivery.pickup_by_id")
            ->Leftjoin("zone", "zone.id", "delivery.zone_id")
            ->Leftjoin("reason", "reason.id", "delivery.reason_id")
            ->where("delivery.branch_id", $branch_id)
            ->whereNotIn("delivery.status", ['Booking','Deleted'])
            ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('delivery.update_status_date', [$start_date, $end_date]);
             })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('delivery.destination_phone', 'like', "%$search%")
                    ->orWhere('delivery.delivery_number', 'like', "%$search%")
                    ->orWhere('delivery.qrcode_number', 'like', "%$search%")
                    ->orWhere('clients.first_name', 'like', "%$search%")
                    ->orWhere('clients.last_name', 'like', "%$search%");
                });
            });
            if (!empty($client_id)) {
                $query->where("delivery.client_id", $client_id);
            }
            if (!empty($driver_id)) {
                $query->where("delivery.delivery_officer_id", $driver_id);
            }
             if (!empty($pickup_id)) {
                $query->where("delivery.pickup_by_id", $pickup_id);
            }
            if (!empty($status)) {
                $query->where("delivery.status", $status);
            } 
        // Select statement and grouping
        $query->selectRaw("concat(clients.first_name, ' ', clients.last_name) as client,
                concat(users.first_name, ' ', users.last_name) as delivery_by,
                concat(pickup_officer.first_name, ' ', pickup_officer.last_name) as pickup_by,
                delivery.id, delivery.client_id,delivery.cod,delivery.cod_usd,delivery.cod_khr,delivery.service_feekhr,
                delivery.service_fee,delivery.service_feecar,delivery.service_feecar_khr,delivery.delivery_number,
                delivery.zone_id,delivery.qrcode_number,delivery.barcode_number,delivery.destination_phone,delivery.currency_id,
                delivery.date,delivery.status,delivery.update_status_date,delivery.submitted_on_date, delivery.decimals, branches.name as branch,zone.zone_name_kh as zone_name,
                reason.name_kh,delivery.account_number, clients.client_code, delivery.auto_num,clients.photo, clients.gis_code")
            ->orderBy($request->input('orderBy', 'delivery.id'),
             $request->input('orderByDir', 'DESC'))
            ->groupBy("delivery.id")->get();
        // Paginate results
        $data = $query->paginate($perPage)->appends($request->except('page'));
        $reason_cancel = Reason::where('status', 1)->get();

            $statuses = [
            ['id' => 'Dispatch',       'names' => 'បញ្ចូលបុង'],
            // ['id' => 'Booking',        'names' => 'កក់ឥវ៉ាន់'],
            ['id' => 'PickUp',        'names' => 'pickup'],
            // ['id' => 'active',         'names' => 'សកម្ម'],
            ['id' => 'Delivery',       'names' => 'កំពុងដឹក'],
            ['id' => 'inactive',       'names' => 'បានទូទាត់រួចរាល់'],
            ['id' => 'closed',         'names' => 'Closed'],
            ['id' => 'CloseReturn',    'names' => 'ឥវ៉ាន់បានផ្ទេរទៅហាងរួច'],
            ['id' => 'Completed',      'names' => 'ជោគជ័យ'],
            ['id' => 'Cancel',         'names' => 'សល់'],
            ['id' => 'ReturnToStock',  'names' => 'ត្រឡប់ទៅស្តុក'],
            ['id' => 'ReturnToShop',   'names' => 'ឥវ៉ាន់បានត្រឡប់ទៅហាង'],
        ];
        // Delivery Officer
        JavaScript::put([
            'data' => $data,
            'branches'=>$branches,
            'clients' => $clients,
            'reason_cancel'=>$reason_cancel,
            'users'  =>$users,
            'delivery'=>$delivery
        ]);
        return theme_view('loan::delivery.index', compact('statuses','client_id','driver_id','delivery','data', 'users', 'reason_cancel','start_date','end_date', 'clients','branches','pickup_id'));
    }
    public function list_booking(Request $request){

        $start_date  = $request->start_date;
        $end_date  = $request->end_date;
        $search = $request->input('search');
            $allowedPerPage = [10, 20, 50, 100];
            $perPage = (int) $request->input('per_page', 10);
            if (!in_array($perPage, $allowedPerPage)) {
                $perPage = 10;
            }
            $user = User::with('roles')->where('status', 'active')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
                fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
            )->all();
            $users = [];
            foreach ($user as $row) {
                $d = [
                    'name' => $row->first_name . ' ' . $row->last_name,
                    'id'  => $row->id
                ];
                array_push($users, $d);
            }
            $query = DB::table('sales')
            ->join('clients','clients.id','sales.customer_id')
            ->Leftjoin('delivery','delivery.sale_id','sales.id')
            ->Leftjoin('users','users.id','delivery.delivery_officer_id')
            ->Leftjoin("zone", "zone.id", "delivery.zone_id")
                ->select(
                    'sales.id',
                    'sales.paid_amount',
                    'sales.grand_total',
                    'sales.sale_date',
                    'sales.sale_time',
                    'sales.due_date',
                    'sales.reference_no',
                    'sales.sale_note',
                    'sales.is_approval',
                    'sales.sale_status',
                    'sales.payment_status',
                    'sales.total_discount',
                    'delivery.id as delivery_id','delivery.destination_phone',
                    'delivery.delivery_officer_id',
                    'delivery.pickup_by_id','zone.zone_name_kh as zone_name',
                    'delivery.notes','delivery.delivery_number',
                    'delivery.cod_usd','delivery.cod_khr','delivery.service_fee','delivery.service_feekhr',
                    'delivery.service_feecar','delivery.service_feecar_khr',
                    'delivery.status as status',
                    DB::raw('users.first_name, users.last_name as delivery_by'),
                    'clients.first_name as client_name'
                )
            ->where('delivery.status','Booking')    
            ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('sales.sale_date', [$start_date, $end_date]);
             })
            ->orderby('sales.id','desc');
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('clients.first_name', 'like', "%$search%")
                        ->orWhere('sales.reference_no', 'like', "%$search%")
                        ->orWhere('delivery.delivery_number', 'like', "%$search%");
                });
            }
            $sales = $query->paginate($perPage)->appends($request->all());
            $countBooking = DB::table('delivery')->where('status', 'Booking')->count();
            $branches = Branch::where('active', 1)->get();
            return theme_view('loan::delivery.list_booking', compact('users','sales', 'branches','start_date','end_date','countBooking'));
    
    }
    
    public function edit_booking(Request $request ,$id){
     $Sale = Sale::find($id);
        if (!$Sale) {
            return redirect('delivery/list_booking')->with('error', 'Sale not found.');
        }

        if ($request->isMethod('post')) {
           
                $validated = $request->validate([
                    'warehouse_id'      => 'required|integer',
                    'client_id'         => 'required|integer',
                    'qty.*'             => 'required|numeric|min:0'
                ]);

                $documentPath = $Sale->document;
                if ($request->hasFile('document')) {
                    $documentPath = $request->file('document')->store('documents', 'public');
                }
                // reverse old transaction 
                $total_qty      = 0;
                $total_cost     = 0;
                $total_tax      = $request->tax ?? 0;
                $total_discount = 0;

                foreach ($request->qty as $key => $row) {
                    $total_tax = $request->tax ?? 0;
                    $subtotal = ($total_qty * $request->grand_total) - $total_discount + $total_tax;
                    $total_cost = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                }
                 
                
                // UPDATE SALE HEADER
                $Sale->user_id           = Auth::user()->id;
                $Sale->warehouse_id      = $request->warehouse_id;
                $Sale->branch_id         = Auth::user()->branch_id;
                $Sale->total_qty         = $total_qty;
                $Sale->customer_id       = $request->client_id;
                $Sale->total_discount    = $total_discount;
                $Sale->total_tax         = $total_tax;
                $Sale->total_price       = $total_cost;
                $Sale->order_tax_rate    = $request->order_tax_rate;
                $Sale->order_tax         = $request->order_tax;
                $Sale->order_discount    = $request->order_discount;
                $Sale->sale_date         = date("Y-m-d", strtotime($request->sale_date));
                $Sale->shipping_cost     = $request->shipping_cost;
                $Sale->grand_total       = preg_replace('/[ ,]+/', '', trim($request->cash_paid));
                $Sale->paid_amount       = preg_replace('/[ ,]+/', '', trim($request->cash_receive));
                $Sale->sale_status       = $request->purchase_status_id;
                $Sale->payment_status    = $request->payment_status_id;
                $Sale->sale_note         = $request->note;
                $Sale->Year              = date("Y");
                $Sale->updated_at        = now();
                $Sale->save();
                $transaction_number = uniqid();
                ProductSale::where('sale_id', $Sale->id)->delete();
                ProductWarehouse::where('sale_id', $Sale->id)->delete();
                 foreach ($request->qty as $key => $row) {
                        $product = Product::find($request->product_id[$key]);
                        $reference_no = $Sale->reference_no;
                        $ProductSale = new ProductSale();
                        $ProductSale->reference_no          = $reference_no;
                        $ProductSale->sale_id               = $Sale->id;
                        $ProductSale->product_id            = $request->product_id[$key];
                        $ProductSale->qty                   = $request->qty[$key];
                        $ProductSale->sale_unit_id          = $request->unit_id[$key];
                        $ProductSale->warehouse_id          = $request->warehouse_id;
                        $ProductSale->discount              = $request->discount[$key] ?? 0;
                        $ProductSale->net_unit_price_orig   = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                        $ProductSale->net_unit_price = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key])) 
                                        - preg_replace('/[ ,]+/', '', trim($request->discount[$key]?? 0 /$request->qty[$key]));
                        $ProductSale->total                 = $request->qty[$key] * preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                        $ProductSale->branch_id             = Auth::user()->branch_id;
                        $ProductSale->save();

                        // $ProductWarehouse = ProductWarehouse ::where('product_id',$request->product_id[$key])
                        // ->where('warehouse_id',$request->warehouse_id)
                        // ->first();
                        $ProductWarehouse = new ProductWarehouse();
                        $ProductWarehouse->product_id       = $request->product_id[$key];
                        $ProductWarehouse->warehouse_id     = $request->warehouse_id;
                        $ProductWarehouse->client_id        = $request->client_id;
                        $ProductWarehouse->qty_out          = $request->qty[$key];
                        $ProductWarehouse->unit_out         = $request->unit_id[$key];
                        $ProductWarehouse->price_out        = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key])); 
                        $ProductWarehouse->branch_id        = Auth::user()->branch_id;
                        $ProductWarehouse->sale_date        = date("Y-m-d",strtotime($request->sale_date));
                        $ProductWarehouse->created_at       = now();
                        $ProductWarehouse->updated_at       = now();
                        $ProductWarehouse->sale_id          = $Sale->id;
                        $ProductWarehouse->transaction_date = now();
                        $ProductWarehouse->save();
                        //
                    }
                    //update delivery
                $getDeliveryID = DB::table('zone')
                    ->leftJoin("zone_type","zone_type.id","zone.zone_type_id")
                    ->where('zone.id', $request->zone_id)->first(); 
                $client = Client::find($request->client_id);
                $delivery = Delivery::where('sale_id', $Sale->id)->firstOrFail();
                $delivery->currency_id          = $request->currency_id;
                $delivery->client_id            = $client->id;
                $delivery->sale_id              = $Sale->id;
                $delivery->zone_id              = $request->zone_id;
                $delivery->destination_phone    = $request->destination_phone;
                $delivery->notes                = $request->notes;
                $delivery->pickup_by_id         = $request->pickup_id;
                $delivery->branch_id            = $client->branch_id;
                $delivery->date                 = $request->date;
                $delivery->fund_id              = $request->fund_id ?? 1;
                $delivery->cycle                = $request->cycle;
                $delivery->service_fee          = $request->service_fee;
                $delivery->service_feekhr       = $request->service_feekhr;
                $delivery->service_feecar       = $request->service_feecar;
                $delivery->service_feecar_khr   = $request->service_feecar_khr;
                $delivery->currency_id          = $request->currency_id;
                // $delivery->cod_orig             = $request->cod_amount;
                $delivery->cod                  = $request->cod_amount;
                $delivery->cod_usd              = $request->cod_amount;
                $delivery->cod_khr              = $request->cod_amount_khr;
                 if (!empty($request->delivery_officer_id)) {
                    $delivery->delivery_officer_id = $request->delivery_officer_id;
                     $delivery->status = 'Delivery';
                } 
                $delivery->save();
                $total_amount = ($request->cod_amount ?? 0)+ (($request->cod_amount_khr ?? 0) / 4000);
                $loan_transaction = DeliveryTransaction::where('delivery_id', $delivery->id)
                    ->where('delivery_transaction_type_id', 1)
                    ->first() ?? new DeliveryTransaction();
                $loan_transaction->created_by_id        = Auth::id();
                $loan_transaction->delivery_id          = $delivery->id;
                $loan_transaction->branch_id            = $delivery->branch_id;
                $loan_transaction->client_id            = $client->id;
               if (!empty($request->delivery_officer_id)) {
                    $delivery->delivery_officer_id = $request->delivery_officer_id;
                } else {
                   
                }
                $delivery->save();
                $loan_transaction->name                 = trans_choice('loan::general.dispatch', 1);
                $loan_transaction->delivery_transaction_type_id = 1;
                $loan_transaction->date                 = $delivery->date;
                $loan_transaction->created_on           = date("Y-m-d");
                $loan_transaction->amount               = $total_amount;
                $loan_transaction->debit                = $total_amount;
                $loan_transaction->amount_usd           = $request->cod_amount;
                $loan_transaction->amount_khr           = $request->cod_amount_khr;
                $loan_transaction->save();

                // if(!empty($request->pickup_id)){
                //         $pickup_transaction = DeliveryTransaction::where('delivery_id', $delivery->id)
                //             ->where('delivery_transaction_type_id', 2)
                //             ->first() ?? new DeliveryTransaction();
                //         $pickup_transaction->created_by_id        = Auth::id();
                //         $pickup_transaction->delivery_id          = $delivery->id;
                //         $pickup_transaction->branch_id            = $delivery->branch_id;
                //         $pickup_transaction->client_id            = $client->id;
                //         $pickup_transaction->driver_id            = $request->delivery_officer_id;
                //         $pickup_transaction->name                 = trans_choice('loan::general.pickup', 1);
                //         $pickup_transaction->delivery_transaction_type_id = 3;
                //         $pickup_transaction->date                 = $delivery->date;
                //         $pickup_transaction->created_on           = date("Y-m-d");
                //         $pickup_transaction->amount               = $total_amount;
                //         $pickup_transaction->debit                = $total_amount;

                //         if ($request->currency_id == 1) {
                //             $pickup_transaction->amount_usd = $total_amount;
                //             $pickup_transaction->amount_khr = 0;
                //         } elseif ($request->currency_id == 2) {
                //             $pickup_transaction->amount_khr = $total_amount;
                //             $pickup_transaction->amount_usd = 0;
                //         }
                //     $pickup_transaction->save();
                //     $delivery->update_status_date               = date("Y-m-d");
                //     $delivery->status                           = 'PickUp';
                // }

                if (!empty($request->delivery_officer_id) || !empty($getDeliveryID?->driver_id)) {
                    $delivery_transaction = DeliveryTransaction::where('delivery_id', $delivery->id)
                        ->where('delivery_transaction_type_id',4)
                        ->first() ?? new DeliveryTransaction();
                     
                    $delivery_transaction->created_by_id     = Auth::id();
                    $delivery_transaction->delivery_id       = $delivery->id;
                    $delivery_transaction->client_id         = $client->id;
                    $delivery_transaction->branch_id         = $delivery->branch_id;
                    $delivery_transaction->delivery_id       = $delivery->id;
                    $delivery_transaction->name              = trans_choice('loan::general.delivery', 1) . ' បានធ្វើការកែប្រែ';
                    $delivery_transaction->delivery_transaction_type_id = 4;
                    $delivery_transaction->date              = $delivery->date;
                    $delivery_transaction->created_on        = date("Y-m-d");
                    $delivery_transaction->amount            = $total_amount;
                    $delivery_transaction->debit             = $total_amount;
                    $delivery_transaction->pickup_id         = $request->pickup_id;
                    $delivery_transaction->driver_id         = $delivery->delivery_officer_id;
                    $delivery_transaction->service_fee       = $delivery->service_fee;
                    $delivery_transaction->service_feekhr    = $delivery->service_feekhr;
                    $delivery_transaction->service_feecar    = $delivery->service_feecar;
                    $delivery_transaction->service_feecar_khr= $delivery->service_feecar_khr;
                    $delivery_transaction->amount_usd        = $request->cod_amount;
                    $delivery_transaction->amount_khr        = $request->cod_amount_khr;
                    $delivery_transaction->save();
                    }
            return redirect('delivery/list_booking')->with('success', 'Sale added successfully!');
        }
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('sales')
            ->join('branches', 'branches.id', '=', 'sales.branch_id')
            
           
            ->select(
                'sales.id',
                'branches.name as branch_name',

            );

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%$search%")
                    ->orWhere('expiry_date', 'like', "%$search%");
            });
        }

        $products = $query->paginate($perPage)->appends($request->all());

        $branches = Branch::where('active', 1)->get();
        $suppliers = DB::table('suppliers')->get();
        $purchase_status = DB::table('purchase_status')->get();
        $warehouse = Warehouse::where('branch_id',Auth::user()->branch_id)->get();
        $taxes      = DB::table('taxes')->get();
        $product_list = Product::join('units','units.id','products.sale_unit_id')
                        ->selectRaw("concat(code,'-',name) as name,products.id,units.unit_name,products.*")
                        ->where('branch_id',Auth::user()->branch_id)->get();
        $unit_list  = Unit::selectRaw('unit_name as name,id')->get();
        $payment_status = PaymentStatus::selectRaw("concat(id,'-',name) as name,id")->get();
        $pay_mentMethods = PaymentMethod::selectRaw("concat(id,'-',name) as name,id")->get();
        // update information delivery
        $delivery = Delivery::where('sale_id', $Sale->id)->firstOrFail();
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")
            ->where('status', 'active')
            ->where('branch_id', Auth::user()->branch_id)
            ->orderBy("id", "desc")
            ->get();
        $user = User::with('roles')
            ->where('users.branch_id', Auth::user()->branch_id)
            ->get()
            ->filter(
                fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
            )->all();
        $users = [];
        foreach ($user as $row) {
            $users[] = [
                'full_name' => $row->first_name . ' ' . $row->last_name,
                'id' => $row->id
            ];
        }
        $currencies = Currency::orderBy('name')->get();
        $zones = Zone::where('status', 1)->orderBy('id')->get();

        $product_sale = ProductSale::
         join("products","products.id","product_sales.product_id")
         ->selectRaw('product_id as id,products.code,products.name,product_sales.sale_unit_id as unit_id,FORMAT(product_sales.net_unit_price,2) as unit_price,0 as discount,product_sales.tax as tax,product_sales.total as subtotal,product_sales.qty')
         ->where('sale_id',$Sale->id)->get();

         JavaScript::put([
            'branches' => $branches,
            'warehouse' => $warehouse,
            'purchase_status'=> $purchase_status,
            'suppliers'=>$suppliers,
            'taxes' => $taxes,
            'unit_list'=> $unit_list,
            'payment_status'=>$payment_status,
            'product_list'=>$product_list,
            'pay_mentMethods'=>$pay_mentMethods,
            'product_sale'=>$product_sale,
            'currencies'=>$currencies,
            'delivery'=>$delivery,
            'users'=>$users,
            'clients'=>$clients,
            'zones'=>$zones
        ]);
        return theme_view('loan::delivery.edit_booking', compact('zones','clients','users','delivery','currencies','product_sale','Sale','pay_mentMethods','payment_status','branches','unit_list','taxes','product_list', 'suppliers','warehouse', 'purchase_status'));
        
    }
    public function saleApprove(Request $request)
    {
   
        $delivery_id = $request->delivery_id;
        $delivery = Delivery::with('delivery_product')->where('id', $delivery_id)->first();
        $client = Client::find($delivery->client_id);
        $delivery->status                   = 'Dispatch';
        $delivery->cod_usd                  = $request->cod_amount;
        $delivery->cod_khr                  = $request->cod_amountkhr;
        $delivery->delivery_officer_id      = $request->delivery_officer_id ?? null;
        $delivery->pickup_by_id             = $request->pickup_id ?? null;
        $delivery->notes                    = $request->description ?? null;
        $delivery->service_fee              = $request->service_fee;
        $delivery->service_feekhr           = $request->service_feekhr;
        $delivery->service_feecar           = $request->service_feecar;
        $delivery->service_feecar_khr       = $request->service_feecar_khr;
        $delivery->destination_phone        = $request->destination_phone;
        $delivery->update_status_date       = Date("Y-m-d");
        $delivery->save();
            $total_amount = $request->cod_amount + ($request->cod_amountkhr / 4000 )  ?? 0;
            $amount_usd = $request->cod_amount;
            $amount_khr = $request->cod_amountkhr;
        //**Check ccy */
        if ($delivery->currency_id == 1) {
            $currency = 1;
        } else {
            $currency = 2;
        }
            $delivery_transaction = new DeliveryTransaction();
            $delivery_transaction->created_by_id        = Auth::id();
            $delivery_transaction->delivery_id          = $delivery->id;
            $delivery_transaction->branch_id            = $delivery->branch_id;
            $delivery_transaction->client_id            = $delivery->client_id;
            $delivery_transaction->payment_detail_id    = null;
            $delivery_transaction->name                 = trans_choice('loan::general.dispatch', 1);
            $delivery_transaction->delivery_transaction_type_id = 3;
            $delivery_transaction->date                 = $delivery->date;
            $delivery_transaction->created_on           = date("Y-m-d");
            $delivery_transaction->amount               = $total_amount;
            $delivery_transaction->debit                = $total_amount;
            $delivery_transaction->amount_usd           = $amount_usd;
            $delivery_transaction->amount_khr           = $amount_khr;
            $delivery_transaction->service_fee          = $request->service_fee ?? 0;
            $delivery_transaction->service_feekhr       = $request->service_feekhr ?? 0;
            $delivery_transaction->service_feecar       = $request->service_feecar ?? 0;
            $delivery_transaction->service_feecar_khr   = $request->service_feecar_khr ?? 0;
            $delivery_transaction->save();
            if(!empty($request->pickup_id)){
                $delivery_transaction = new DeliveryTransaction();
                $delivery_transaction->created_by_id            = Auth::id();
                $delivery_transaction->pickup_id                = $request->pickup_id;
                $delivery_transaction->delivery_id              = $delivery->id;
                $delivery_transaction->branch_id                = $delivery->branch_id;
                $delivery_transaction->driver_id                = $request->delivery_officer_id ?? null;
                $delivery_transaction->payment_detail_id        = 0;
                $delivery_transaction->name                     = trans_choice('loan::general.pickup', 1);
                $delivery_transaction->delivery_transaction_type_id = 2;
                $delivery_transaction->date                     = $delivery->date;
                $delivery_transaction->client_id                = $request->client_id;
                $delivery_transaction->created_on               = date("Y-m-d");
                $delivery_transaction->amount_usd               = $amount_usd;
                $delivery_transaction->amount_khr               = $amount_khr;
                $delivery_transaction->amount                   = $total_amount;
                $delivery_transaction->debit                    = $total_amount;
                $delivery_transaction->service_fee              = $request->service_fee ?? 0;
                $delivery_transaction->service_feekhr           = $request->service_feekhr ?? 0;
                $delivery_transaction->service_feecar           = $request->service_feecar ?? 0;
                $delivery_transaction->service_feecar_khr       = $request->service_feecar_khr ?? 0;
                $delivery_transaction->save();

                $delivery->update_status_date                   = date("Y-m-d");
                $delivery->status                               = 'PickUp';
                $delivery->save();
            }
            if (!empty($request->delivery_officer_id)){
                    $delivery_transaction = new DeliveryTransaction();
                    $delivery_transaction->created_by_id            = Auth::id();
                    $delivery_transaction->delivery_id              = $delivery->id;
                    $delivery_transaction->branch_id                = $delivery->branch_id;
                    $delivery_transaction->client_id                = $delivery->client_id;
                    $delivery_transaction->driver_id                = $request->delivery_officer_id ?? null;
                    $delivery_transaction->payment_detail_id        = null;
                    $delivery_transaction->name                     =  trans_choice('loan::general.delivery', 1);
                    $delivery_transaction->delivery_transaction_type_id = 4;
                    $delivery_transaction->date                     = $delivery->date;
                    $delivery_transaction->created_on               = date("Y-m-d");
                    $delivery_transaction->amount                   = $total_amount;
                    $delivery_transaction->debit                    = $total_amount;
                    $delivery_transaction->amount_usd               = $amount_usd;
                    $delivery_transaction->amount_khr               = $amount_khr;
                    $delivery_transaction->service_fee              = $request->service_fee ?? 0;
                    $delivery_transaction->service_feekhr           = $request->service_feekhr ?? 0;
                    $delivery_transaction->service_feecar           = $request->service_feecar ?? 0;
                    $delivery_transaction->service_feecar_khr       = $request->service_feecar_khr ?? 0;
                    $delivery_transaction->save();
                    // update status
                    $delivery->update_status_date               = date("Y-m-d");
                    $delivery->status                           = 'Delivery';
                   
                    $delivery->save();
            }
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect()->back()->with('success', trans('message.save_successfully'));

    }
    public function saleReject($id)
    {
        DB::table('sales')->where('id', $id)->delete();
        DB::table('product_warehouse')->where('sale_id', $id)->delete();
        DB::table('product_sales')->where('sale_id', $id)->delete();
        DB::table('delivery')
            ->where('sale_id', $id)
            ->update([
                'status' => 'Reject',
                'update_status_date' => date('Y-m-d') 
            ]);
    return redirect()->back()->with('success', 'Sale reject successfully!');
}



    public  function listPrintqrcode(Request $request){
      

        $perPage                = $request->per_page ?: 50;
        $orderBy                = $request->order_by;
        $orderByDir             = $request->order_by_dir;
        $search                 = $request->s;
        $start_date             = $request->start_date;
        $end_date               = $request->end_date;
        $branch_id              = $request->branch_id;
        $users_id               = $request->users_id;
        $client_id               = $request->client_id;

        if ($branch_id == "") {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == "All") {
            $branch_id = 'All';
        }

        //user list
        $is_report_asign = 0;
        if (Auth::user()->roles[0]->id != 3 && Auth::user()->roles[0]->id != 1) {
            $is_report_asign = 1;
        }
        $assignMemberIds = DB::table('assign_member')
            ->where('menager_id', Auth::user()->id) // Ensure column name is correct
            ->pluck('zone_id')
            ->toArray(); // Convert to an array
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy("id", "desc")->get();
        $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'name' => $row->first_name . ' ' . $row->last_name,
                'id'  => $row->id
            ];
            array_push($users, $d);
        }

        $data = Delivery::join("clients", "clients.id", "delivery.client_id")
            ->join("branches", "branches.id", "delivery.branch_id")
            ->Leftjoin("users", "users.id", "delivery.delivery_officer_id")
            ->Leftjoin("zone", "zone.id", "delivery.zone_id")
            ->selectRaw("concat(clients.first_name, ' ', clients.last_name) as client,
                concat(users.first_name, ' ', users.last_name) as delivery_by,
                delivery.submitted_on_date,
                delivery.id,
                delivery.delivery_officer_id, 
                delivery.client_id,
                delivery.cod,
                delivery.service_fee,
                delivery.delivery_number,
                delivery.zone_id,
                delivery.barcode_number,
                delivery.destination_phone,
                delivery.currency_id,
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
            ->whereIn('delivery.status', ['cancel', 'Delivery','Dispatch'])
            ->where("delivery.branch_id", $branch_id)
            ->when($client_id, function ($query) use ($client_id) {
                $query->where("delivery.client_id", $client_id);
            })
            ->when($users_id, function ($query) use ($users_id) {
                $query->where("delivery.delivery_officer_id", $users_id);
            })
            //->where('delivery.is_print',0)
            ->orderBy('delivery.id', 'DESC')->get();
          

        JavaScript::put([
            'data' => $data,
            'users' => $users,
            'clients' => $clients
        ]);
        
        return theme_view('loan::delivery.list_print_qrcode', compact('data', 'users', 'clients'));

    }
    public function store_print_qrcode(Request $request)
    {
        $ids = explode(',', $request->delivery_id_all);
        $data = Delivery::Join('clients', 'clients.id', '=', 'delivery.client_id')
        ->leftjoin('zone','zone.id','=','delivery.zone_id')
        ->whereIn('delivery.id', $ids)
        ->select('delivery.*', 'clients.first_name', 
                'clients.last_name',
                'clients.mobile',
                'zone.zone_name_kh')
                ->get();
        DB::table('delivery')
        ->whereIn('id', $ids)
        ->update(['is_print' => 1]);
        
        return theme_view('loan::delivery.printqrcode', compact('data'));

        }

     public function modify_servicefee(Request $request){
       
            $delivery = Delivery::findOrFail($request->delivery_id);
            $delivery->service_fee                = $request->service_fee;
            $delivery->save();

            $transaction = DeliveryTransaction::where('delivery_id',$request->delivery_id)->where('delivery_transaction_type_id',15)->where('reversed',0)->first();
            $transaction->delivery_transaction_type_id = 19;
            $transaction->name = "កែប្រែទូទាត់ប្រាក់ជាមួយអ្នកដឹក";
            $transaction->reversed = 0;
            $transaction->save();

            $payment_detail = new PaymentDetail();
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->payment_type_id                 = $transaction->payment_type_id;
            $payment_detail->date                            = $delivery->created_on;
            $payment_detail->created_date                    = date('Y-m-d');
            $payment_detail->amount_khr                      = $transaction->amount_khr;
            $payment_detail->amount_usd                      = $transaction->amount_usd;
            $payment_detail->delivery_id                     = $request->delivery_id;
            $payment_detail->transaction_type                = 'កែប្រែទូទាត់ជាមួយអ្នកដឹក';
            $payment_detail->service_fee                     = $request->service_fee;
            $payment_detail->buy_rate                        = 0;
            $payment_detail->sale_rate                       = 0;
            $payment_detail->reference                       = $transaction->reference;
            $payment_detail->collect_by_id                   = Auth::id();
            $payment_detail->save();

            $delivery_transaction = new DeliveryTransaction();
            $delivery_transaction->created_by_id                = Auth::id();
            $delivery_transaction->delivery_id                  = $delivery->id;
            $delivery_transaction->branch_id                    = $delivery->branch_id;
            $delivery_transaction->payment_type_id              = $transaction->payment_type_id;
            $delivery_transaction->payment_detail_id            = $payment_detail->id;
            $delivery_transaction->name                         = 'ទូទាត់ជាមួយអ្នកដឹក';
            $delivery_transaction->delivery_transaction_type_id = 15;
            $delivery_transaction->date                         = $delivery->created_on;
            $delivery_transaction->created_on                   = date("Y-m-d");
            $delivery_transaction->amount_khr                   = $transaction->amount_khr;
            $delivery_transaction->amount_usd                   = $transaction->amount_usd;
            $delivery_transaction->service_fee                  = $request->service_fee;
            $delivery_transaction->amount                       = $transaction->amount_usd  + $transaction->amount_khr/4000;
            $delivery_transaction->debit                        = $transaction->amount_usd  + $transaction->amount_khr/4000;
            $delivery_transaction->reversed                     = 0;
            $delivery_transaction->client_id                    = $transaction->client_id;
            $delivery_transaction->reference                    = $transaction->reference;
            $delivery_transaction->driver_id                    = $transaction->driver_id;
            $delivery_transaction->pickup_id                    = $transaction->pickup_id;
            $delivery_transaction->save();

                \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            DB::commit();
            return redirect()->back()->with('success', trans('message.save_successfully'));
        
    }

    public function assigndeliveryby(Request $request)
    {

        $perPage                = $request->per_page ?: 50;
        $orderBy                = $request->order_by;
        $orderByDir             = $request->order_by_dir;
        $search                 = $request->s;
        $start_date             = $request->start_date;
        $end_date               = $request->end_date;
        $branch_id              = $request->branch_id;
        $users_id               = $request->users_id;
        $client_id               = $request->client_id;

        if ($branch_id == "") {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == "All") {
            $branch_id = 'All';
        }

        //user list
        $is_report_asign = 0;
        if (Auth::user()->roles[0]->id != 3 && Auth::user()->roles[0]->id != 1) {
            $is_report_asign = 1;
        }
        $assignMemberIds = DB::table('assign_member')
            ->where('menager_id', Auth::user()->id) // Ensure column name is correct
            ->pluck('zone_id')
            ->toArray(); // Convert to an array
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy("id", "desc")->get();
        $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'name' => $row->first_name . ' ' . $row->last_name,
                'id'  => $row->id
            ];
            array_push($users, $d);
        }

        $data = Delivery::join("clients", "clients.id", "delivery.client_id")
            ->join("branches", "branches.id", "delivery.branch_id")
            ->Leftjoin("users", "users.id", "delivery.delivery_officer_id")
            ->Leftjoin("zone", "zone.id", "delivery.zone_id")
            ->selectRaw("concat(clients.first_name, ' ', clients.last_name) as client,
                concat(users.first_name, ' ', users.last_name) as delivery_by,
                delivery.id, delivery.delivery_officer_id, delivery.submitted_on_date, delivery.client_id,delivery.cod,delivery.service_fee,delivery.delivery_number,
                delivery.zone_id,delivery.qrcode_number,delivery.barcode_number,delivery.destination_phone,delivery.currency_id,
                delivery.date,delivery.status, delivery.decimals, branches.name as branch,zone.zone_name_kh as zone_name,
                delivery.account_number, clients.client_code, delivery.auto_num,clients.photo, clients.gis_code")
            //->whereNotIn('delivery.status', ['Delivery','closed', 'inactive', 'ReturnToShop','Completed','CloseReturn','Deleted'])
            ->whereIn('delivery.status',['Dispatch','Delivery','Cancel'])
            ->where("delivery.branch_id", $branch_id)
            ->when($client_id, function ($query) use ($client_id) {
                $query->where("delivery.client_id", $client_id);
            })
            ->when($users_id, function ($query) use ($users_id) {
                $query->where("delivery.delivery_officer_id", $users_id);
            })
            ->orderBy('delivery.id', 'DESC')->get();

        JavaScript::put([
            'data' => $data,
            'users' => $users,
            'clients' => $clients
        ]);
        return theme_view('loan::delivery.assign_delivery', compact('data', 'users', 'clients'));
    }
    public function store_assigndelivery(Request $request)
    {
     
        if (empty($request->delivery_id_all)) {
            return redirect()->back()->withErrors("សូមជ្រើសរើសប្រតិបត្តិការ!");
        }
        $delivery_ids = array_map('trim', explode(',', $request->delivery_id_all));
        $request->validate([
            'delivery_officer_ids' => ['required'],
        ]);
        foreach ($delivery_ids as $key => $delivery) {
            $update = Delivery::where('id', $delivery)->first();
            $update->delivery_officer_id    = $request->delivery_officer_ids;
            $update->status                 = 'Delivery';
            $update->delivered_date         = date("Y-m-d"); 
            $update->save();
        
            // delivery transaction 
            if (!empty($update->cod)) {
                $total_amount = $update->cod;
            } else {
                $total_amount = 0;
            }

            $total_amount = $update->cod ?? 0;
            $amount_usd = ($update->currency_id == 1) ? $total_amount : 0;
            $amount_khr = ($update->currency_id == 2) ? $total_amount : 0;

            $loan_transaction = new DeliveryTransaction();
            $loan_transaction->created_by_id    = Auth::id();
            $loan_transaction->driver_id        = $request->delivery_officer_ids;
            $loan_transaction->pickup_id        = $update->pickup_by_id;
            $loan_transaction->delivery_id      = $update->id;
            $loan_transaction->branch_id        = $update->branch_id;
            $loan_transaction->service_fee      = $update->service_fee;
            $loan_transaction->client_id        = $update->client_id;
            $loan_transaction->name             = trans_choice('loan::general.delivery', 1);
            $loan_transaction->delivery_transaction_type_id = 4;
            $loan_transaction->date             = date("Y-m-d");
            $loan_transaction->created_on       = date("Y-m-d");
            $loan_transaction->amount_usd       = $amount_usd;
            $loan_transaction->amount_khr       = $amount_khr;
            $loan_transaction->amount           = $total_amount;
            $loan_transaction->debit            = $total_amount;
            $loan_transaction->save();
          
            activity()->on($update)
                ->withProperties(['id' => $update->id])
                ->log('Assign Delivery');
        }
        // Flash success message and redirect back
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect()->back();
    }

    public function scanAssign(Request $request) {

        $user = User::with('roles')->where('status', 'active')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'full_name' => $row->first_name . ' ' . $row->last_name,
                'id'  => $row->id
            ];
            array_push($users, $d);
        }
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'branches'          => $branches,
            'users'             => $users,
          
        ]);
        return theme_view('loan::delivery.scan_assigndelivery', compact('branches','users'));
    }

    public function store_scan_assign(Request $request){
       
        
       
        // $delivery_ids->$request->delivery_ids;

       foreach ($request->delivery_ids as $key => $delivery) {
            $update = Delivery::where('id', $delivery)->first();
            if($update->status == 'Delivery'){
                    $delivery = Delivery::where('id', $delivery)->first();
                    $delivery->delivery_officer_id = $request->driver_id;
                    $delivery->update_status_date = date("Y-m-d");
                    $delivery->delivered_date = date("Y-m-d");
                    $delivery->save();

                    $deliveryTransaction = DeliveryTransaction::where('delivery_id',$delivery->id)
                    ->where('reversed',0)
                    ->orderBy('id', 'desc')
                    ->first();
                    
                    $amountkhr = $deliveryTransaction->amount_khr;
                    $amountusd = $deliveryTransaction->amount_usd;

                    $deliveryTransaction->name = $deliveryTransaction->name.' (ផ្ទេរកញ្ចប់ឥវ៉ាន់)';
                    if($deliveryTransaction->delivery_transaction_type_id==5){
                        $deliveryTransaction->delivery_transaction_type_id = 17;
                    }
                    $deliveryTransaction->save();

                    $delivery_transaction = new DeliveryTransaction();
                    $delivery_transaction->created_by_id                = $request->driver_id;
                    $delivery_transaction->delivery_id                  = $delivery->id;
                    $delivery_transaction->driver_id                    = $request->driver_id;
                    $delivery_transaction->branch_id                    = $delivery->branch_id;
                    $delivery_transaction->name                         = "ផ្ទេរកញ្ចប់ឥវ៉ាន";
                    $delivery_transaction->delivery_transaction_type_id = 8;
                    $delivery_transaction->created_on                   = date("Y-m-d");
                    $delivery_transaction->amount_khr                   = $amountkhr;
                    $delivery_transaction->amount_usd                   = $amountusd;
                    $delivery_transaction->service_fee                  = $delivery->service_fee;
                    $delivery_transaction->client_id                    = $delivery->client_id;
                    $delivery_transaction->amount                       = $amountusd + $amountkhr/4000;
                    $delivery_transaction->debit                        = $amountusd + $amountkhr/4000;
                    $delivery_transaction->reversed                     = 0;
                    $delivery_transaction->save();

            }else{
                
                $update->delivery_officer_id = $request->driver_id;
                $update->status = 'Delivery';
                $update->update_status_date = date("Y-m-d");
                $update->delivered_date = date("Y-m-d");
                $update->save();
            
                // delivery transaction 
                // if (!empty($update->cod)) {
                //     $total_amount = $update->cod;
                // } else {
                //     $total_amount = 0;
                // }

               


                $total_amount = $update->cod_usd + ($update->cod_khr / 4000);
                $amount_usd = $update->cod_usd;
                $amount_khr = $update->cod_khr;
                $loan_transaction = new DeliveryTransaction();
                $loan_transaction->created_by_id    = Auth::id();
                $loan_transaction->driver_id        = $request->driver_id;
                $loan_transaction->pickup_id        = $update->pickup_by_id ?? 0;
                $loan_transaction->delivery_id      = $update->id;
                $loan_transaction->branch_id        = $update->branch_id;
                $loan_transaction->service_fee      = $update->service_fee;
                $loan_transaction->service_feekhr   = $update->service_feekhr;
                $loan_transaction->service_feecar   = $update->service_feecar;
                $loan_transaction->service_feecar_khr = $update->service_feecar_khr;
                $loan_transaction->client_id        = $update->client_id;
                $loan_transaction->name             = trans_choice('loan::general.delivery', 1);
                $loan_transaction->delivery_transaction_type_id = 4;
                $loan_transaction->date             = date("Y-m-d");
                $loan_transaction->created_on       = date("Y-m-d");
                $loan_transaction->amount_usd       = $amount_usd;
                $loan_transaction->amount_khr       = $amount_khr;
                $loan_transaction->amount           = $total_amount;
                $loan_transaction->debit            = $total_amount;
                $loan_transaction->save();
                activity()->on($update)
                ->withProperties(['id' => $update->id])
                ->log('Assign Delivery');
            }
        }
        // Flash success message and redirect back
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect()->back();
    }

    public function deliveryqrcode(Request $request, $code)
    {
      
        $code =strtoupper($code);
        if (Str::startsWith($code, 'PO')) {
                $code = preg_replace('/^PO/', '', $code);
                $whereColumn = 'delivery.qrcode_number';
            } elseif (Str::startsWith($code, 'KMR')) {
                // $code = preg_replace('/^KMR/', '',$code);
               
                $whereColumn = 'delivery.delivery_number';
            } else {
                $whereColumn = 'delivery.qrcode_number';
            }
        $branch_id = Auth::user()->branch_id;
        $data = Delivery::join("clients", "clients.id", "delivery.client_id")
            ->join("branches", "branches.id", "delivery.branch_id")
            ->Leftjoin("users", "users.id", "delivery.delivery_officer_id")
            ->Leftjoin("zone", "zone.id", "delivery.zone_id")
            ->where("delivery.branch_id", $branch_id)
            //->where("delivery.qrcode_number", $code)
            ->where($whereColumn, $code)
            ->whereIn("delivery.status",['Dispatch','pickUp','Delivery','Cancel'])
            ->selectRaw("concat(clients.first_name, ' ', clients.last_name) as client,
                concat(users.first_name, ' ', users.last_name) as delivery_by,
                delivery.id,
                delivery.cod_usd,
                delivery.cod_khr,
                delivery.delivery_officer_id, delivery.submitted_on_date, delivery.client_id,delivery.cod,delivery.service_fee,delivery.delivery_number,
                delivery.zone_id,delivery.qrcode_number,delivery.qrcode_number,delivery.barcode_number,delivery.destination_phone,delivery.currency_id,
                delivery.date,delivery.status, delivery.decimals, branches.name as branch,zone.zone_name_kh as zone_name,
                delivery.account_number, clients.client_code, delivery.auto_num,clients.photo, clients.gis_code")
             ->first();
            
           if (empty($data) || empty($data->delivery_number)) {
                return response()->json([
                    'numberqrcode'    => null,
                    'delivery_number' => null
                ]);
            }
            return response()->json([
                'numberqrcode'          => $data->qrcode_number,
                'zone_name'             => $data->zone_name,
                'cod'                   => $data->cod,
                'cod_usd'               => $data->cod_usd,
                'cod_khr'               => $data->cod_khr,
                'delivery_number'       => $data->delivery_number,
                'currency_id'           => $data->currency_id,
                'service_fee'           => $data->service_fee,
                'delivery_by'           => $data->delivery_by,
                'id'                    => $data->id,
                'status'                => $data->status,
                'client'                => $data->client,
                'destination_phone'     => $data->destination_phone,
                'submitted_on_date'     => $data->submitted_on_date,
            ]);
        }
    public function complete(Request $request)
    {
        $payment_types = PaymentType::where('active', 1)->get();
        $frequency_types_id = $request->frequency_types_id;
        $loan_officer_id = "";
        if (Auth::user()->roles[0]->id == 5) {
            $loan_officer_id = Auth::user()->id;
        }
        $user = User::with('roles')->where('status', 'active')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'name' => $row->first_name . ' ' . $row->last_name,
                'id'  => $row->id
            ];
            array_push($users, $d);
        }
        if (empty($request->date)) {
            $date = date('Y-m-d');
        } else {
            $date = $request->date;
        }
        $driver_id = $request->users_id;
        $branch_id = @$request->branch_id;

        $frequency_types_id = 'All';
        JavaScript::put([
            'payment_types'      => $payment_types,
            'users' => $users
        ]);

        return theme_view('loan::delivery.complete', compact('payment_types', 'driver_id', 'date'));
    }
    public function storecomplete(Request $request)
    {
        
        $rate = DB::table("exchange_rate_history")->latest('id')->first();
        if ($request->is_checked =='') {
            return redirect()->back()->withErrors("សូមជ្រើសរើសប្រតិបត្តិការ ត្រូវបញ្ចប់!");
        }
        $is_check = explode(',', str_replace(" ", "", $request->is_checked));
        foreach ($is_check as $key => $keys) {
            $delivery_id = $request->id_delivery[$keys];
            $amountkhr  = preg_replace('/[ ,]+/', '', trim($request->amount_khr[$keys]));
            $amountusd  = preg_replace('/[ ,]+/', '', trim($request->amount_usd[$keys]));
            $qrbankkhr  = preg_replace('/[ ,]+/', '', trim(@$request->qrbank_khr[$keys]));
            $qrbankusd  = preg_replace('/[ ,]+/', '', trim(@$request->qrbank_usd[$keys]));

            $delivery = Delivery::with('delivery_product')
                ->where('id', $delivery_id)
                ->first();
            $client = Client::find($delivery->client_id);
            $nbc_rate = ($client->client_exchange ?? 0) > 0 ? $client->client_exchange : $rate->nbc_rate;
           
            $delivery->status = 'Completed';
            $delivery->total_collection_amount = ($amountkhr/$nbc_rate) + $amountusd;
            $delivery->total_collection_amount_kh =  $amountkhr;
            $delivery->total_collection_amount_usd = $amountusd;
            $delivery->payment_type_id = $request->payment_at_id[$keys];
            $delivery->update_status_date = Date("Y-m-d");
           
            $delivery->save();

            //**Check ccy */
            if ($delivery->currency_id == 1) {
                $currency = 1;
            } else {
                $currency = 2;
            }
            $transaction_number = uniqid();
                $delivery_transaction = new DeliveryTransaction();
                $delivery_transaction->created_by_id                = Auth::id();
                $delivery_transaction->delivery_id                  = $delivery_id;
                $delivery_transaction->driver_id                    = @$request->users_id;
                $delivery_transaction->pickup_id                    = $delivery->pickup_by_id;
                $delivery_transaction->branch_id                    = $delivery->branch_id;
                $delivery_transaction->payment_type_id              = $request->payment_at_id[$keys];
                $delivery_transaction->name                         = trans_choice('loan::general.completed', 1) .  ' by system';;
                $delivery_transaction->delivery_transaction_type_id = 5;
                $delivery_transaction->date                         = $request->complete_date[$keys];
                $delivery_transaction->created_on                   = date("Y-m-d");
                $delivery_transaction->amount_khr                   = $amountkhr;
                $delivery_transaction->amount_usd                   = $amountusd;
                $delivery_transaction->client_id                    = $delivery->client_id;
                $delivery_transaction->service_fee                  = $delivery->service_fee;
                $delivery_transaction->service_feekhr               = $delivery->service_feekhr;
                $delivery_transaction->service_feecar               = $delivery->service_feecar;
                $delivery_transaction->service_feecar_khr           = $delivery->service_feecar_khr;
                $delivery_transaction->amount                       = $amountusd + $amountkhr/$nbc_rate;
                $delivery_transaction->debit                        = $amountusd + $amountkhr/$nbc_rate;
                $delivery_transaction->reversed                     = 2;
                $delivery_transaction->save();
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        }
        return redirect()->back()->with('success', trans('message.save_successfully'));
    }
  
    public function edit_delivery($id)
    {
        $delivery = Delivery::findOrFail($id);
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")
            ->where('status', 'active')
            ->where('branch_id', Auth::user()->branch_id)
            ->orderBy("id", "desc")
            ->get();
        $user = User::with('roles')
            ->where('users.branch_id', Auth::user()->branch_id)
            ->get()
            ->filter(
                fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
            )->all();
        $users = [];
        foreach ($user as $row) {
            $users[] = [
                'full_name' => $row->first_name . ' ' . $row->last_name,
                'id' => $row->id
            ];
        }
        $currencies = Currency::orderBy('name')->get();
        $zones = Zone::where('status', 1)->orderBy('id')->get();

        JavaScript::put([
            'clients' => $clients,
            'users' => $users,
            'zones' => $zones,
            'currencies' => $currencies,
            'delivery' => $delivery
        ]);

        return theme_view('loan::delivery.edit-delivery',compact('delivery', 'clients', 'users', 'zones', 'currencies'));
    }

    public function update_delivery(Request $request, $id)
    {
        $request->cod_amount = preg_replace('/[,]+/', '', trim($request->cod_amount));
        $request->cod_khr = preg_replace('/[,]+/', '', trim($request->cod_khr));
        $request->service_feekhr = preg_replace('/[,]+/', '', trim($request->service_feekhr));
        $request->service_feecar = preg_replace('/[,]+/', '', trim($request->service_feecar));
        $request->service_feecar_khr = preg_replace('/[,]+/', '', trim($request->service_feecar_khr));
        $request->applied_amount = preg_replace('/[ ,]+/', '', trim($request->applied_amount));
        $request->validate([
            'client_id' => ['required'],
            'currency_id' => ['required'],
            'applied_amount' => ['required'],
            'zone_id' => ['required'],
            'service_feekhr' => ['required'],
            'service_feecar' => ['required'],
            'service_feecar_khr' => ['required'],
            'cod_khr' => ['required'],
            'cod_amount' => ['required'],
        ]);

        $delivery = Delivery::findOrFail($id);
        $client = Client::find($request->client_id);
        $loan_product = DeliveryProduct::where('currency_id', $request->currency_id)->first();
        // $delivery->delivery_number = 'DLP' .Auth::user()->branch_id.sprintf("%04d", getMaxDNID(Auth::user()->branch_id));
        $delivery->currency_id          = $request->currency_id;
        $delivery->delivery_product_id  = $loan_product->id;
        $delivery->client_id            = $request->client_id;
        $delivery->zone_id              = $request->zone_id;
        $delivery->destination_phone    = $request->destination_phone;
        $delivery->notes                = $request->notes;
        $delivery->decimals             = $loan_product->currency_id == 1 ? 2 : 0;
        $delivery->branch_id            = $client->branch_id;
        $delivery->date                 = $request->date;
        $delivery->fund_id              = $request->fund_id ?? 1;
        $delivery->cycle                = $request->cycle;
        $delivery->service_fee          = $request->applied_amount;
        $delivery->service_feekhr       = $request->service_feekhr;
        $delivery->service_feecar       = $request->service_feecar;
        $delivery->service_feecar_khr   = $request->service_feecar_khr;
        $delivery->cod_usd              = $request->cod_amount;
        $delivery->cod_khr              = $request->cod_khr;
        $delivery->currency_id          = $request->currency_id;
        // $delivery->cod_orig          = $request->cod_amount;
        $delivery->cod                  = $request->cod_amount;

        if (!empty($request->delivery_officer_id)) {
            $delivery->delivery_officer_id = $request->delivery_officer_id;
            $delivery->status = 'Delivery';
        }

        $delivery->save();

        $total_amount = $request->cod_amount ?: 0;

        $payment_detail = PaymentDetail::where('delivery_id', $delivery->id)
            ->where('transaction_type', 'Dispatch')
            ->first() ?? new PaymentDetail();
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->delivery_id = $delivery->id;
        $payment_detail->currency_id = $request->currency_id;
        $payment_detail->payment_type_id = $request->payment_type_id;
        $payment_detail->transaction_type = 'Dispatch';
        $payment_detail->date = $request->date;
        $payment_detail->created_date = date("Y-m-d");
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number = $request->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->save();

        $loan_transaction = DeliveryTransaction::where('delivery_id', $delivery->id)
            ->where('delivery_transaction_type_id', 3)
            ->first() ?? new DeliveryTransaction();
        $loan_transaction->created_by_id        = Auth::id();
        $loan_transaction->delivery_id          = $delivery->id;
        $loan_transaction->branch_id            = $delivery->branch_id;
        $loan_transaction->client_id            = $request->client_id;
        $loan_transaction->payment_detail_id    = $payment_detail->id;
        $loan_transaction->driver_id            = $request->delivery_officer_id;
        $loan_transaction->name                 = trans_choice('loan::general.dispatch', 1);
        $loan_transaction->delivery_transaction_type_id = 3;
        $loan_transaction->date                 = $delivery->date;
        $loan_transaction->created_on           = date("Y-m-d");
        $loan_transaction->amount               = $delivery->cod_usd + ($delivery->cod_khr /4000);
        $loan_transaction->debit                = $delivery->cod_usd + ($delivery->cod_khr /4000);
        $loan_transaction->service_fee          = $delivery->service_fee;
        $loan_transaction->service_feekhr       = $delivery->service_feekhr;
        $loan_transaction->service_feecar       = $delivery->service_feecar;
        $loan_transaction->service_feecar_khr   = $delivery->service_feecar_khr;
        $loan_transaction->amount_usd           = $delivery->cod_usd;
        $loan_transaction->amount_khr           = $delivery->cod_khr;
        $loan_transaction->save();

        if (!empty($request->delivery_officer_id)) {
            $payment_detail_assign = PaymentDetail::where('delivery_id', $delivery->id)
                ->where('transaction_type', 'Delivery')
                ->first() ?? new PaymentDetail();
            $payment_detail_assign->created_by_id = Auth::id();
            $payment_detail_assign->currency_id = $request->currency_id;
           
            $payment_detail_assign->payment_type_id = $request->payment_type_id;
            $payment_detail_assign->transaction_type = 'Delivery';
            $payment_detail_assign->date = date("Y-m-d");
            $payment_detail_assign->created_date = date("Y-m-d");
            $payment_detail_assign->cheque_number = $request->cheque_number;
            $payment_detail_assign->receipt = $request->receipt;
            $payment_detail_assign->account_number = $request->account_number;
            $payment_detail_assign->bank_name = $request->bank_name;
            $payment_detail_assign->routing_code = $request->routing_code;
            $payment_detail_assign->save();

            $loan_transaction_assign = DeliveryTransaction::where('delivery_id', $delivery->id)
                ->where('delivery_transaction_type_id', 4)
                ->first() ?? new DeliveryTransaction();
            $loan_transaction_assign->created_by_id     = Auth::id();
            $loan_transaction_assign->delivery_id       = $delivery->id;
            $loan_transaction_assign->branch_id         = $delivery->branch_id;
            $loan_transaction_assign->delivery_id       = $delivery->id;
            $loan_transaction_assign->payment_detail_id = $payment_detail_assign->id;
            $loan_transaction_assign->name              = trans_choice('loan::general.delivery', 1) . ' បានធ្វើការកែប្រែ';
            $loan_transaction_assign->delivery_transaction_type_id = 4;
            $loan_transaction_assign->date              = $delivery->date;
            $loan_transaction_assign->created_on        = date("Y-m-d");
            $loan_transaction_assign->amount            = $delivery->cod_usd + ($delivery->cod_khr /4000);
            $loan_transaction_assign->debit             = $delivery->cod_usd + ($delivery->cod_khr /4000);
            $loan_transaction_assign->driver_id         = $delivery->delivery_officer_id;
            $loan_transaction_assign->client_id         = $delivery->client_id;
            $loan_transaction_assign->service_fee       = $delivery->service_fee;
            $loan_transaction_assign->service_feekhr    = $delivery->service_feekhr;
            $loan_transaction_assign->service_feecar    = $delivery->service_feecar;
            $loan_transaction_assign->service_feecar_khr= $delivery->service_feecar_khr;
            $loan_transaction_assign->amount_usd        = $delivery->cod_usd;
            $loan_transaction_assign->amount_khr        = $delivery->cod_khr;
            $loan_transaction_assign->save();
        }
        activity()->on($delivery)
            ->withProperties(['id' => $delivery->id])
            ->log('Update Delivery');

        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('/delivery');
    }


    public function tracking(Request $request){

        $delivery_number = $request->delivery_number;

        $data = DB::table('delivery_transactions')
            ->join('delivery', 'delivery.id', '=', 'delivery_transactions.delivery_id')
            ->join('clients', 'clients.id', '=', 'delivery.client_id')
            ->leftJoin('users', 'users.id', '=', 'delivery.delivery_officer_id')
            ->leftJoin('users as creators', 'creators.id', '=', 'delivery_transactions.created_by_id')
            ->when($delivery_number, function ($query) use ($delivery_number) {
                return $query->where('delivery.delivery_number', $delivery_number);
            })
            ->selectRaw("
                CONCAT(clients.first_name, ' ', clients.last_name) AS client,
                CONCAT(users.first_name, ' ', users.last_name) AS delivery_by,
                delivery.id,
                delivery.delivery_officer_id,
                delivery.delivery_number,
                delivery.zone_id,
                delivery_transactions.name as transactions_name,
                delivery_transactions.id as transaction_id,
                delivery_transactions.created_on,
                delivery_transactions.created_at,
                delivery_transactions.amount_usd,
                delivery_transactions.amount_khr,
                delivery_transactions.service_fee,
                delivery_transactions.service_feekhr,
                delivery_transactions.service_feecar,
                delivery_transactions.service_feecar_khr,
                delivery_transactions.delivery_transaction_type_id,
                delivery_transactions.created_by_id,
                CONCAT(creators.first_name, ' ', creators.last_name) AS create_name,
                delivery.barcode_number,
                delivery.destination_phone
            ") ->get();
            // $data = $query->paginate($perPage)->appends($request->except('page'));
            JavaScript::put([
                'data' => $data,
            ]);


        return theme_view('loan::delivery.tracking.index',compact('data','delivery_number'));
    }



    public function reasoncancel(Request $request)
    {
        DB::beginTransaction();
        try {
            $delivery = Delivery::findOrFail($request->delivery_id);
          
                $transaction = DeliveryTransaction::where('delivery_id',$request->delivery_id)->latest('id')->first();
                $delivery_transaction_name ="បានធ្វើការបោះបង់";
                $delivery_transaction_type_id = 6;
                $delivery->status = "Cancel";
                $delivery->reason_id                    = $request->reason;
                $delivery->update_status_date = Date("Y-m-d");
                // $delivery->reason_id = $request->reason;
                $delivery->save();
            
            //**Check ccy */
            if ($delivery->currency_id == 1) {
                $currency = 1;
            } else {
                $currency = 2;
            }
                $amountkhr = $transaction->amount_khr;
                $amountusd = $transaction->amount_usd;
                $delivery_transaction = new DeliveryTransaction();
                $delivery_transaction->created_by_id                = Auth::id();
                $delivery_transaction->delivery_id                  = $delivery->id;
                $delivery_transaction->driver_id                    = $transaction->driver_id;
                $delivery_transaction->pickup_id                    = $transaction->pickup_id;
                $delivery_transaction->branch_id                    = $delivery->branch_id;
                $delivery_transaction->reason_id                    = $request->reason;
                $delivery_transaction->name                         = $delivery_transaction_name;
                $delivery_transaction->delivery_transaction_type_id = $delivery_transaction_type_id;
                $delivery_transaction->created_on                   = date("Y-m-d");
                $delivery_transaction->amount_khr                   = $amountkhr;
                $delivery_transaction->amount_usd                   = $amountusd;
                $delivery_transaction->service_fee                  = $request->service_fee;
                $delivery_transaction->amount                       = $amountusd + $amountkhr/4000;
                $delivery_transaction->debit                        = $amountusd + $amountkhr/4000;
                $delivery_transaction->reversed                     = 0;
                $delivery_transaction->save();
               
                \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            DB::commit();
            return redirect()->back()->with('success', trans('message.save_successfully'));
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('warning', 'Something Went Wrong!');
        }
    }
   
    public function store_return(Request $request)
    {
        
        DB::beginTransaction();
        try {
            $delivery = Delivery::findOrFail($request->delivery_id);
          
            $transaction = DeliveryTransaction::where('delivery_id',$request->delivery_id)->latest('id')->first();
          
            $option = $request->option;
            if($option == 1){
                $delivery_transaction_name ="ត្រឡប់ទៅកាន់ស្តុកវិញ";
                $delivery_transaction_type_id = 7;
                $delivery->status = "ReturnToStock";
                $delivery->update_status_date = Date("Y-m-d");
                $delivery->save();
            }
            else if($option == 2){
                $delivery_transaction_name ="ត្រឡប់ទៅកាន់ហាង";
                $delivery_transaction_type_id = 14;
                $delivery->status = "ReturnToShop";
                $delivery->update_status_date = Date("Y-m-d");
                $delivery->return_date = Date("Y-m-d");
                $delivery->save();
            }
            else if($option == 3){
                $delivery_transaction_name ="ដំណើរការដឹកជញ្ជូនឡើងវិញ";
                $delivery_transaction_type_id = 4;
                $delivery->status = "Delivery";
                $delivery->update_status_date = Date("Y-m-d");
                $delivery->save();
            }else{
                 $delivery_transaction_name ="ដំណើរការដឹកជញ្ជូនឡើងវិញ";
                 $delivery_transaction_type_id = 4;
                 $delivery->status = "Delivery";
                 $delivery->update_status_date = Date("Y-m-d");
                 $delivery->save();
            }
            //**Check ccy */
            if ($delivery->currency_id == 1) {
                $currency = 1;
            } else {
                $currency = 2;
            }

                $amountkhr = $transaction->amount_khr;
                $amountusd = $transaction->amount_usd;

                $transaction->name = "ជោគជ័យ('".$delivery_transaction_name."')";
                $transaction->delivery_transaction_type_id = 17;
                $transaction->save();

                $delivery_transaction = new DeliveryTransaction();
                $delivery_transaction->created_by_id                = Auth::id();
                $delivery_transaction->delivery_id                  = $delivery->id;
                $delivery_transaction->branch_id                    = $delivery->branch_id;
                $delivery_transaction->client_id                    = $delivery->client_id;
                $delivery_transaction->driver_id                    = $delivery->delivery_officer_id;
                $delivery_transaction->pickup_id                    = $delivery->pickup_by_id;
                $delivery_transaction->name                         = $delivery_transaction_name;
                $delivery_transaction->delivery_transaction_type_id = $delivery_transaction_type_id;

                $delivery_transaction->date                         = $delivery->created_on;
                $delivery_transaction->created_on                   = date("Y-m-d");
                $delivery_transaction->amount_khr                   = $amountkhr;
                $delivery_transaction->amount_usd                   = $amountusd;
                if($option == 2){
                     $delivery_transaction->service_fee             = $request->service_fee;
                }else{
                     $delivery_transaction->service_fee             = $delivery->service_fee;
                }
                $delivery_transaction->amount                       = $amountusd + $amountkhr/4000;
                $delivery_transaction->debit                        = $amountusd + $amountkhr/4000;
                $delivery_transaction->reversed                     = 0;
                $delivery_transaction->save();
               
                \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            DB::commit();
            return redirect()->back()->with('success', trans('message.save_successfully'));
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('warning', 'Something Went Wrong!');
        }
    }
   
    public function entry_data_item(Request $request)
    {

        $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];

        foreach ($user as $row) {
            $d = [
                'full_name' => $row->first_name . ' ' . $row->last_name,
                'id'  => $row->id
            ];
            array_push($users, $d);
        }
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), "id")->where('allow_manual', 1)->where('active', 1)->where('ccy_type', 2)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();
        $currencies = Currency::all();
        $payment_types = PaymentType::where('active', 1)->get();
        $zone = Zone::selectRaw('zone_name_en as name,id')->where('status', 1)->get();
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy("id", "ASC")->get();
        $supplier = Supplier::where('status', 1)->where('branch_id', Auth::user()->branch_id)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $transtype = DB::table('typeoftransaction')->where('flag', 1)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
            'supplier'          => $supplier,
            'users'             => $users,
            'zone'              => $zone,
            'clients'           => $clients,

        ]);
        return theme_view('loan::delivery.entry_data_item', compact('clients', 'zone', 'users', 'transtype', 'chart_of_accounts', 'currencies', 'payment_types', 'branches', 'supplier'));
    }

    //scanner qrcode
    public function entryScanqrcode(Request $request){
        
     $user = User::with('roles')->where('status', 'active')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];

        foreach ($user as $row) {
            $d = [
                'full_name' => $row->first_name . ' ' . $row->last_name,
                'id'  => $row->id
            ];
            array_push($users, $d);
        }
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), "id")->where('allow_manual', 1)->where('active', 1)->where('ccy_type', 2)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();
        $currencies = Currency::all();
        $payment_types = PaymentType::where('active', 1)->get();
        $zone = Zone::selectRaw('zone_name_en as name,id')->where('status', 1)->get();
        $zone_type = ZoneType::selectRaw('zone_type_kh as name_zone_type,id')->where('status', 1)->get();
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy("id", "ASC")->get();
        $supplier = Supplier::where('status', 1)->where('branch_id', Auth::user()->branch_id)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $transtype = DB::table('typeoftransaction')->where('flag', 1)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
            'supplier'          => $supplier,
            'users'             => $users,
            'zone'              => $zone,
            'clients'           => $clients,
            'zone_type'         => $zone_type,
        ]);
    return theme_view('loan::delivery.entry_scanqrcode', compact('currencies','branches','chart_of_accounts','supplier','users','zone','clients'));
    }


    public function storeScanQrcode(Request $request){
        
        $items = $request->zone_id;
            if(is_array($items)){
                $filtered = array_filter($items, function ($value) {
                    return strpos($value, 'new-') !== 0; 
                });

            }

            $filtered_zone_ids = array_values($filtered);
            $filtered = array_filter($items, function ($item) {
                return str_starts_with($item, 'new-');
            });
            
            $filtered = array_values($filtered);
            $last_zone_id = [];
            foreach ($filtered as $item) {
            
                $name = str_replace('new-', '', $item);
                $zone = new Zone();
                $zone->created_by                = Auth::id();
                $zone->branch_id                 = Auth::user()->branch_id;
                $zone->zone_name_en              = $name;
                $zone->zone_name_kh              = $name;
                $zone->service_fee               = 0;
                $zone->zone_type_id              = 1;
           
                $zone->save();
                array_push($last_zone_id,$zone->id);
                $ZoneType = ZoneType::where('id',1)->first();
                $AssignMember = new AssignMember();
                $AssignMember->zone_id  = $zone->id;
                $AssignMember->menager_id = @$ZoneType->driver_id ?? 0;
                $AssignMember->save();
            }

            $reindexed_array = [];
            $new_zone_index = 0;  
            foreach ($items as $index => $zone_id) {
                
                if (strpos($zone_id, 'new-') === 0) {
                    
                    if ($new_zone_index < count($last_zone_id)) {
                        
                        $reindexed_array[$index] = $last_zone_id[$new_zone_index];
                        $new_zone_index++;  
                    } else {
                        
                        $reindexed_array[$index] = null; 
                    }
                } else {
                    
                    $reindexed_array[$index] = $zone_id;
                }
            }



        $request->validate([
            'client_id' => ['required'],
            'zone_id'           => ['required', 'array'],
            'zone_id.*'         => ['required'],
            'destination_phone' => ['required'],
            ]);

            $pickup_by_id = $request->input('pickup_by_id', []);
            $pickup_ids = collect((array) $pickup_by_id)
            ->flatMap(fn($item) => explode(',', $item))  // split "33,27" → ["33","27"]
            ->unique()
            ->filter()
            ->map(fn($id) => (int) $id)
            ->values()
            ->all();
        $qrcode = $request->qrcode;      
      
            $loan_product = DeliveryProduct::where('currency_id', 1)->first();
            foreach ($request->destination_phone as $key => $keys) {

                $storedGallery = [];
                $cleanedQrcode = preg_replace('/[A-Za-z]+/', '', $qrcode[$key]);
                $client = Client::find($request->client_id);
                $delivery = new Delivery();
                $delivery->delivery_number = 'KMR' .Auth::user()->branch_id.sprintf("%04d", getMaxDNID(Auth::user()->branch_id));
                $delivery->currency_id              = $request->currency_id[$key] ?? 1;
                $delivery->delivery_product_id      = $loan_product->id;
                $delivery->client_id                = $request->client_id;
                $delivery->qrcode_number            = $cleanedQrcode;
                $delivery->zone_id                  = $reindexed_array[$key] ?? 0;
                $delivery->delivery_officer_id      = $request->delivery_officer_id[$key] ?? null;
                // $delivery->pickup_by_id             = $pickup_ids[$key] ?? null;
                $delivery->pickup_by_id             = $request->pickup_id ?? 0;
                $delivery->notes                    = $request->description[$key] ?? null;
                $delivery->service_fee              = $request->service_fee[$key];
                $delivery->service_feekhr           = $request->service_feekhr[$key];
                $delivery->service_feecar           = $request->service_feecar[$key];
                $delivery->service_feecar_khr       = $request->service_feecar_khr[$key];
                $delivery->destination_phone        = $request->destination_phone[$key];
                $delivery->decimals            = 2;
                $delivery->branch_id                = $client->branch_id;
                $delivery->fund_id                  = 1;
                $delivery->auto_num                 = get_delivery_num(Auth::user()->branch_id);
                $delivery->cycle                    = $request->cycle;
                $delivery->created_by_id            = Auth::id();
                $delivery->cod_usd                 = $request->cod_amount[$key];
                $delivery->cod_khr                 = $request->cod_amountkhr[$key];
                $delivery->submitted_on_date        = date("Y-m-d");
                $delivery->update_status_date       = date("Y-m-d");
                $delivery->submitted_by_user_id     = Auth::id();
                $delivery->status                   ='Dispatch';
                $delivery->decimals            = 2;
                $delivery->dispatch_by_id = Auth::id();
                $delivery->save();
                // delivery transaction 

                $total_amount = $request->cod_amount[$key] + ($request->cod_amountkhr[$key] / 4000 )  ?? 0;
                $amount_usd = $request->cod_amount[$key];
                $amount_khr = $request->cod_amountkhr[$key];

                $loan_transaction = new DeliveryTransaction();
                $loan_transaction->created_by_id        = Auth::id();
                $loan_transaction->delivery_id          = $delivery->id;
                $loan_transaction->branch_id            = $delivery->branch_id;
                $loan_transaction->client_id            = $delivery->client_id;
                $loan_transaction->payment_detail_id    = null;
                $loan_transaction->name                 = trans_choice('loan::general.dispatch', 1);
                $loan_transaction->delivery_transaction_type_id = 3;
                $loan_transaction->date                 = $delivery->date;
                $loan_transaction->created_on           = date("Y-m-d");
                $loan_transaction->amount               = $total_amount;
                $loan_transaction->debit                = $total_amount;
                $loan_transaction->amount_usd           = $amount_usd;
                $loan_transaction->amount_khr           = $amount_khr;
                $loan_transaction->service_fee          = $request->service_fee[$key] ?? 0;
                $loan_transaction->service_feekhr       = $request->service_feekhr[$key] ?? 0;
                $loan_transaction->service_feecar       = $request->service_feecar[$key] ?? 0;
                $loan_transaction->service_feecar_khr   = $request->service_feecar_khr[$key] ?? 0;
                $loan_transaction->save();
                if(!empty($request->pickup_id)){
                    $loan_transaction = new DeliveryTransaction();
                    $loan_transaction->created_by_id            = Auth::id();
                    $loan_transaction->pickup_id                = $request->pickup_id;
                    $loan_transaction->delivery_id              = $delivery->id;
                    $loan_transaction->branch_id                = $delivery->branch_id;
                    $loan_transaction->driver_id                = $request->delivery_officer_id[$key] ?? null;
                    $loan_transaction->payment_detail_id        = 0;
                    $loan_transaction->name                     = trans_choice('loan::general.pickup', 1);
                    $loan_transaction->delivery_transaction_type_id = 2;
                    $loan_transaction->date                     = $delivery->date;
                    $loan_transaction->client_id                = $request->client_id;
                    $loan_transaction->created_on               = date("Y-m-d");
                    $loan_transaction->amount_usd               = $amount_usd;
                    $loan_transaction->amount_khr               = $amount_khr;
                    $loan_transaction->amount                   = $total_amount;
                    $loan_transaction->debit                    = $total_amount;
                    $loan_transaction->service_fee          = $request->service_fee[$key] ?? 0;
                    $loan_transaction->service_feekhr       = $request->service_feekhr[$key] ?? 0;
                    $loan_transaction->service_feecar       = $request->service_feecar[$key] ?? 0;
                    $loan_transaction->service_feecar_khr   = $request->service_feecar_khr[$key] ?? 0;
                    $loan_transaction->save();
                    $delivery->update_status_date               = date("Y-m-d");
                    $delivery->status                           = 'PickUp';
                    $delivery->save();
                }
                if (!empty($request->delivery_officer_id[$key])) {
                        $loan_transaction = new DeliveryTransaction();
                        $loan_transaction->created_by_id            = Auth::id();
                        $loan_transaction->delivery_id              = $delivery->id;
                        $loan_transaction->branch_id                = $delivery->branch_id;
                        $loan_transaction->client_id                = $delivery->client_id;
                        $loan_transaction->driver_id                = $request->delivery_officer_id[$key] ?? 0;
                        $loan_transaction->payment_detail_id        = null;
                        $loan_transaction->name                     =  trans_choice('loan::general.delivery', 1);
                        $loan_transaction->delivery_transaction_type_id = 4;
                        $loan_transaction->date                     = $delivery->date;
                        $loan_transaction->created_on               = date("Y-m-d");
                        $loan_transaction->amount                   = $total_amount;
                        $loan_transaction->debit                    = $total_amount;
                        $loan_transaction->amount_usd               = $amount_usd;
                        $loan_transaction->amount_khr               = $amount_khr;
                        $loan_transaction->service_fee              = $request->service_fee[$key] ?? 0;
                        $loan_transaction->service_feekhr           = $request->service_feekhr[$key] ?? 0;
                        $loan_transaction->service_feecar           = $request->service_feecar[$key] ?? 0;
                        $loan_transaction->service_feecar_khr       = $request->service_feecar_khr[$key] ?? 0;
                        $loan_transaction->save();
                        // update status
                        $delivery->update_status_date               = date("Y-m-d");
                        $delivery->status                           = 'Delivery';
                        $delivery->save();
                }
            }
              activity()->on($delivery)
            ->withProperties(['id' => $delivery->id])
            ->log('Create Delivery');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect()->back();
    }

    public function getqrcode(Request $request , $code){

        $cleanCode = preg_replace('/^[A-Za-z]+/', '', $code);
        $data = QrcodeBlankItem::where('number_qrcode',$cleanCode)->first();
      
        if(empty($data)){
            return ["numberqrcode" => '0'];
        }else{
            return ["numberqrcode" =>$data->number_qrcode];
        }
    } 
    public function checkingQrcode(Request $request , $code){

        $cleanCode = preg_replace('/^[A-Za-z]+/', '', $code);
        $data = Delivery::where('qrcode_number',$cleanCode)->first();
      
        if (!empty($data)) {
            // មានក្នុង database (ប្រើរួច)
            return ["numberqrcode" => '0'];
        } else {
            // មិនមានទេ → អាចប្រើបាន
            return ["numberqrcode" => $cleanCode];
        }

    }
   

    //list qrcode
    public function list_qrcode(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $qrlist = QrcodeBlank::join("clients", "clients.id", "qrcode_blank.client_id")
            ->join('users', 'users.id', '=', 'qrcode_blank.created_by')
            ->select(
                'qrcode_blank.id',
                'qrcode_blank.date',
                'qrcode_blank.quantity',
                'users.first_name as roles',
                'clients.first_name',
                'qrcode_blank.client_id',
            )
            ->orderBy('qrcode_blank.id', 'desc'); // or use a model
            $data = $qrlist->paginate($perPage)->appends($request->input());

            JavaScript::put([
                'data' => $data,
            ]);
        return theme_view('loan::delivery.print_qrcode.list_print_invoice', compact('data', 'perPage', 'orderBy', 'orderByDir'));
    }



    public function menu_print_qrcode(Request $request){

         $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
                ->orderBy("id", "desc")->get();
            $branches = Branch::where('id', Auth::user()->branch_id)->get();
            JavaScript::put([
                'clients' => $clients,
                'branches'=> $branches
            ]);
            return theme_view('loan::delivery.print_qrcode.qrcode_blank', compact('clients','branches'));

    }
    public function print_Qrcodeblank(Request $request)
        {
            $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
                ->orderBy("id", "desc")->get();
            $branches = Branch::where('id', Auth::user()->branch_id)->get();
            JavaScript::put([
                'clients' => $clients,
                'branches'=> $branches
            ]);
            return theme_view('loan::delivery.print_qrcode.qrcode_blank', compact('clients','branches'));
        }


   public function store_qrcodeblank(Request $request)
    {
        //dd($request->all());

        // $this->validate($request, [
        //     'qty'        => 'required',
        // ]);

        $qrcode = new QrcodeBlank();
        $qrcode->client_id                    = $request->client_id ?? 0;
        $qrcode->quantity                     = $request->quantity;
        $qrcode->date                         = date('Y-m-d');
        $qrcode->created_by                   = auth::user()->id;
        $qrcode->branch_id                    = Auth::user()->branch_id;
        $qrcode->save();

        for ($i = 1; $i <= $request->quantity; $i++) {
            $qrcodeItem = new QrcodeBlankItem();
            $qrcodeItem->qrcode_blank_id              = $qrcode->id;
            $qrcodeItem->client_id                    = $request->client_id ?? 0;
            $qrcodeItem->branch_id                    = $qrcode->branch_id;
            $qrcodeItem->branch_id                    = $qrcode->branch_id;
            $qrcodeItem->auto_num                     = getQrcodenum(Auth::user()->branch_id);
            $qrcodeItem->number_qrcode                = getQrcodenum(Auth::user()->branch_id);
            $qrcodeItem->created_by                   = auth::user()->id;
            $qrcodeItem->date                         = date('Y-m-d');
            $qrcodeItem->save();
        }
        if ($request->submit == 'print') {
            return redirect()->to('/delivery/qrcodeblank/' . $qrcode->id)
                ->with('success', trans('message.save_successfully'));
        } else {
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return back();
        }
    }

    public function list_history_qrocode(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $qrlist = QrcodeBlank::join('users', 'users.id', '=', 'qrcode_blank.created_by')
           ->leftjoin("clients", "clients.id", "qrcode_blank.client_id")
            ->select(
                'qrcode_blank.id',
                'qrcode_blank.date',
                'qrcode_blank.quantity',
                'users.first_name as roles',
                'clients.first_name',
                'qrcode_blank.client_id',
            )
            ->orderBy('qrcode_blank.id', 'desc'); // or use a model
            $data = $qrlist->paginate($perPage)->appends($request->input());

            JavaScript::put([
                'data' => $data,
            ]);
        return theme_view('loan::delivery.print_qrcode.list_qrcode', compact('data', 'perPage', 'orderBy', 'orderByDir'));
    }

    public function store_qrcodescanner(Request $request)
    {

        // $this->validate($request, [
        //     'qty'        => 'required',
        // ]);

        $qrcode = new QrcodeBlank();
        $qrcode->client_id                    = $request->client_id;
        $qrcode->quantity                     = $request->quantity;
        $qrcode->date                         = date('Y-m-d');
        $qrcode->created_by                   = auth::user()->id;
        $qrcode->save();

        for ($i = 1; $i <= $request->quantity; $i++) {
            $qrcodeItem = new QrcodeBlankItem();
            $qrcodeItem->qrcode_blank_id              = $qrcode->id;
            $qrcodeItem->client_id                    = $request->client_id;
            // $qrcodeItem->auto = $LogActivity->qocodeblank();
            // $qrcodeItem->number_qrcode   = sprintf('%06d',($LogActivity->qocodeblank()));
            $qrcodeItem->created_by                    = auth::user()->id;
            $qrcodeItem->date                          = date('Y-m-d');
            $qrcodeItem->save();
        }
        if ($request->submit == 'print') {
            return redirect()->to('/delivery/qrcodescanner/' . $qrcode->id)
                ->with('success', trans('message.save_successfully'));
        } else {
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return back();
        }
    }

    public function  qrcodeblank($id, Request $request)
    {

        $data = QrcodeBlankItem::where('qrcode_blank_id', $id)->get();

        // $company_delivery = CompanyModel::where('status',1)->first();
        $client = Client::where('status', 'active')
            // $client = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"),"id")->where('status', 'active')->where('branch_id',Auth::user()->branch_id)
            // ->orderBy("id","desc")->get();

            ->whereIn('id', QrcodeBlankItem::where('qrcode_blank_id', $id)->pluck('client_id'))
            ->first();

        return theme_view('loan::delivery.print_qrcode.print_qrcode_blank', compact('data', 'client'));
    }
    public function sendtotalagramCustomer($client_id)
        {
        
            $telegram = DB::table('telegram_setting')->where('branch_id', Auth::user()->branch_id)->where('flag', 3)->first();

            $botToken = $telegram->telegram_token;
            $chatId = $telegram->chart_id;
            $shop_list = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"),"id","mobile","telegram","link_qrcode_khr","link_qrcode_usd")
            ->where('status', 'active')
            ->when($client_id, function ($query) use ($client_id) {
                $query->where('id',$client_id);
            })
            ->whereIn('id', function ($query) {
            $query->select('client_id')
                ->from('delivery')
                ->where('status', '!=', 'inactive');
            })
            ->where('branch_id',Auth::user()->branch_id)
            ->distinct()
            ->orderBy("id","desc")->get();

            $currentDate = "ពេលវេលា: " . date('Y-m-d H:i:s');
            $booking_date = "កាលបរិច្ឆេទ " . date("Y-m-d");

            $text = "📦 របាយការណ៍ដឹកជញ្ជូនប្រចាំថ្ងៃ \n\n";

        $i = 1;
    
                                            
        foreach ($shop_list as $shop) {
            $text .= "- ឈ្មោះហាង {$shop->names}\n";
            $text .= "- កាលបរិច្ចេទ: " . now()->format('d/m/Y') . "\n";
            $text .= "- លេខទូរស័ព្ទ: {$shop->mobile}\n";
            $text .= "- សរុបចំនួនកញ្ចប់ (ថ្មី/ចាស់): " 
                . getTotalPackegeNew(now(), $shop->id) . " / " 
                . getTotalPackegeOld(now(), $shop->id) . "\n";

            $text .= "- ដឹកជោគជ័យ: " . getTotalCompletePackege(now(), $shop->id) .  " កញ្ចប់\n";
            $text .= "- កំពុងដឹក: " . getTotalDeliveryPackege(now(), $shop->id) . " កញ្ចប់\n";
            $text .= "- មានបញ្ហា: " . getTotalCancelPackege(now(), $shop->id) . " កញ្ចប់\n";
            $text .= "- ឥវ៉ានត្រឡប់: " . getTotalReturnPackege(now(), $shop->id) . " កញ្ចប់\n";
            $text .= "- នៅក្នុងស្តុក: " . getTotalInStcokPackege(now(), $shop->id) . " កញ្ចប់\n";

            $text .= "🚛 តម្លៃសេវា: $ " . number_format(getTotalSevericeFee(date("Y-m-d"), $shop->id), 2) . "\n";

            $text .= "\n💵 Total Amount: $" . number_format(getTotalAmount(now(), $shop->id, "All"), 2) . "\n";

            // Get totals
            $usd = getTotalInPOD(date("Y-m-d"), $shop->id, "USD");
            $khr = getTotalInPOD(date("Y-m-d"), $shop->id, "KHR");
            $serviceFee = getTotalSevericeFee(date("Y-m-d"), $shop->id);

            // Calculate amounts
            $totalReceive = TotalAmountReviceToCustomer($usd, $khr, $serviceFee, 4000);
            // USD and KHR values
            $usdAmount = $totalReceive[0];
            $khrAmount = $totalReceive[1];

            $text .= "USD: $" . number_format($usdAmount, 2) . " USD\n";
            $text .= "KHR: " . number_format($khrAmount, 0) . " រៀល\n";

            $text .= "------------------------------\n";
            $text .= 'របាយការណ៍លំអិត ចុចត្រងនេះ <a href="' . url('report_customer') . '">Click Detail</a>' . "\n";

            $i++;
        }
            Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ]);
            \flash(trans_choice("successfully for send to telegram shop", 1))->success()->important();
                return back();
        }
        // $this->sendtotalagramApproval($loan->client_id,$loan->id,$loan->approved_amount,$loan->approved_on_date);
        /**
         * Show the form for creating a new resource.
         * @return Response
         */
        public function create()
        {

            $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
                ->orderBy("id", "ASC")->get();
            $user = User::with('roles')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
                fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
            )->all();
            $users = [];

            foreach ($user as $row) {
                $d = [
                    'full_name' => $row->first_name . ' ' . $row->last_name,
                    'id'  => $row->id
                ];
                array_push($users, $d);
            }

            $currencies = Currency::orderBy('name')->get();
            $zone = Zone::where('status', 1)->orderBy('id')->get();
        
            JavaScript::put([
                'clients' => $clients,
                'users' => $users,
                'zone' => $zone,
                'currencies' => $currencies,
            ]);

            return theme_view('loan::delivery.create', compact('zone', 'currencies', 'clients', 'users'));
        }
    
        public function get_cycle($client_id)
        {
        
            $servicefee = DB::table("clients")
                ->where('id', $client_id)
                ->first();
            return ["is_fee" => $servicefee->service_fee];
        }
        public function get_cyclekhr($client_id)
        {
            $servicefee = DB::table("clients")
                ->where('id', $client_id)
                ->first();
            return ["is_fee" => $servicefee->service_feekhr];
        }
    
        public function store(Request $request)
        {
            $request->cod_amount = preg_replace('/[ ,]+/', '', trim($request->cod_amount));
            $request->applied_amount = preg_replace('/[ ,]+/', '', trim($request->applied_amount));
            $request->validate([
                'client_id' => ['required'],
                'currency_id' => ['required'],
                'applied_amount' => ['required'],
                'zone_id' => ['required'],
                'destination_phone' => ['required'],
                'date' => ['required'],
            ]);
            $loan_product = DeliveryProduct::where('currency_id', $request->currency_id)->first();
            $client = Client::find($request->client_id);
            $delivery = new Delivery();
            $delivery->delivery_number = 'KHMERA' .Auth::user()->branch_id.sprintf("%04d", getMaxDNID(Auth::user()->branch_id));
            $delivery->currency_id              = $request->currency_id[$key];

            if (!empty($request->delivery_officer_id[$key])) {
                    $delivery->delivery_officer_id = $request->delivery_officer_id[$key];
                } else {
                    $delivery->delivery_officer_id = $getDeliveryID?->driver_id ?? 0;
                }
            //$delivery->delivery_number = 'DN' . $client->client_code . '-' . sprintf("%'.01d", $request->cycle);
            $delivery->currency_id              = $request->currency_id;
            $delivery->delivery_product_id      = $loan_product->id;
            $delivery->client_id                = $request->client_id;
            $delivery->zone_id                  = $request->zone_id;
            $delivery->destination_phone        = $request->destination_phone;
            $delivery->notes                    = $request->notes;

            if ($loan_product->currency_id == 1) {
                $delivery->decimals = 2;
            }
            $delivery->branch_id                = $client->branch_id;
            $delivery->date                     = $request->date;
            $delivery->fund_id                  = 1;
            $delivery->auto_num                 = get_loan_num(Auth::user()->branch_id);
            $delivery->cycle                    = $request->cycle;
            $delivery->created_by_id            = Auth::id();
            $delivery->service_fee              = $request->applied_amount;
            $delivery->cod_orig                 = $request->cod_amount;
            $delivery->cod                      = $request->cod_amount;
            $delivery->submitted_on_date        = date("Y-m-d");
            $delivery->submitted_by_user_id     = Auth::id();
            $delivery->status                   = 'Dispatch';
            $delivery->dispatch_by_id = Auth::id();
            $delivery->save();
            // delivery transaction 
            if (!empty($request->cod_amount)) {
                $total_amount = $request->cod_amount;
            } else {
                $total_amount = 0;
            }
            //payment details
            $payment_detail = new PaymentDetail();
            $payment_detail->created_by_id      = Auth::id();
            $payment_detail->delivery_id        = $delivery->id;
            $payment_detail->currency_id        = $request->currency_id;
            $payment_detail->payment_type_id    = $request->payment_type_id;
            $payment_detail->transaction_type   = 'Dispatch';
            $payment_detail->date               = $request->date;
            $payment_detail->created_date       = date("Y-m-d");
            $payment_detail->cheque_number      = $request->cheque_number;
            $payment_detail->receipt            = $request->receipt;
            $payment_detail->account_number     = $request->account_number;
            $payment_detail->bank_name          = $request->bank_name;
            $payment_detail->routing_code       = $request->routing_code;
            $payment_detail->save();
            $loan_transaction = new DeliveryTransaction();
            $loan_transaction->created_by_id        = Auth::id();
            $loan_transaction->delivery_id          = $delivery->id;
            $loan_transaction->branch_id            = $delivery->branch_id;
            $loan_transaction->payment_detail_id    = $payment_detail->id;
            $loan_transaction->name                 = trans_choice('loan::general.dispatch', 1);
            $loan_transaction->delivery_transaction_type_id = 3;
            $loan_transaction->date                 = $delivery->date;
            $loan_transaction->created_on           = date("Y-m-d");
            $loan_transaction->amount               = $total_amount;
            $loan_transaction->debit                = $total_amount;
            $loan_transaction->save();
            if (!empty($request->delivery_officer_id)) {
                $payment_detail_assign = new PaymentDetail();
                $payment_detail_assign->created_by_id = Auth::id();
                $payment_detail_assign->currency_id = $request->currency_id;
                $payment_detail_assign->delivery_id = $delivery->id;
                $payment_detail_assign->payment_type_id = $request->payment_type_id;
                $payment_detail_assign->transaction_type = 'Delivery';
                $payment_detail_assign->date = date("Y-m-d");
                $payment_detail_assign->created_date = date("Y-m-d");
                $payment_detail_assign->cheque_number = $request->cheque_number;
                $payment_detail_assign->receipt = $request->receipt;
                $payment_detail_assign->account_number = $request->account_number;
                $payment_detail_assign->bank_name = $request->bank_name;
                $payment_detail_assign->routing_code = $request->routing_code;
                $payment_detail_assign->save();

                $loan_transaction = new DeliveryTranstore_scan_qrcodesaction();
                $loan_transaction->created_by_id = Auth::id();
                $loan_transaction->delivery_id = $delivery->id;

                $loan_transaction->branch_id = $delivery->branch_id;
                $loan_transaction->payment_detail_id = $payment_detail_assign->id;
                $loan_transaction->name = trans_choice('loan::general.delivery', 1);
                $loan_transaction->delivery_transaction_type_id = 4;
                $loan_transaction->date         = $delivery->date;
                $loan_transaction->created_on = date("Y-m-d");
                $loan_transaction->amount = $total_amount;
                $loan_transaction->debit = $total_amount;
                $loan_transaction->save();
                // update status
                $delivery->delivery_officer_id      = $request->delivery_officer_id;
                $delivery->status = 'Delivery';
                $delivery->save();
            }
            custom_fields_save_form('add_loan', $request, $delivery->id);
            DB::table("custom_fields_meta")
                ->where("parent_id", $delivery->id)
                ->update(["branch_id" => $client->branch_id]);
            activity()->on($delivery)
                ->withProperties(['id' => $delivery->id])
                ->log('Create Delivery');
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect('delivery/' . $delivery->id . '/print_delivery');
        }

        public function store_data_item(Request $request)
        {
       
                $items = $request->zone_id;
               
                if(is_array($items)){
                    $filtered = array_filter($items, function ($value) {
                        return strpos($value, 'new-') !== 0; // keep only values NOT starting with "new-"
                    });

                }

                $filtered_zone_ids = array_values($filtered);
                $filtered = array_filter($items, function ($item) {
                    return str_starts_with($item, 'new-');
                });
                // Optional: Reindex array (if needed)
                $filtered = array_values($filtered);
                $last_zone_id = [];
                foreach ($filtered as $item) {
                // Optional: Extract name (remove "new-" prefix)
                    $name = str_replace('new-', '', $item);
                    $zone = new Zone();
                    $zone->created_by                = Auth::id();
                    $zone->branch_id                 = $request->branch_id;
                    $zone->zone_name_en              = $name;
                    $zone->zone_name_kh              = $name;
                    $zone->service_fee               = $request->service_fee ?? 0;
                    $zone->zone_type_id              = 1;
                    $zone->save();
                    array_push($last_zone_id,$zone->id);
                    $ZoneType = ZoneType::where('id',1)->first();
                    $AssignMember = new AssignMember();
                    $AssignMember->zone_id  = $zone->id;
                    $AssignMember->menager_id = @$ZoneType->driver_id ?? 0;
                    $AssignMember->save();
                }

               $reindexed_array = [];
               $new_zone_index = 0;  // Initialize the index for the new zone IDs

                // Ensure that filtered_zone_ids is correctly initialized
              

                foreach ($items as $index => $zone_id) {
                    // If the zone_id starts with "new-", replace it with the new zone ID
                    if (strpos($zone_id, 'new-') === 0) {
                        // Ensure we have new zone IDs available to replace the "new-" IDs
                        if ($new_zone_index < count($last_zone_id)) {
                            // Replace "new-" prefixed zone ID with the next available new zone ID
                            $reindexed_array[$index] = $last_zone_id[$new_zone_index];
                            $new_zone_index++;  // Move to the next new zone ID
                        } else {
                            // Handle the case where there are more "new-" IDs than new zone IDs
                            $reindexed_array[$index] = null; // Or any default/fallback value you want
                        }
                    } else {
                        // If it's not "new-", keep the original zone ID
                        $reindexed_array[$index] = $zone_id;
                    }
                }

              
              

            $request->validate([
                'client_id' => ['required'],
                'currency_id' => ['required'],
                'zone_id'           => ['required', 'array'],
                'zone_id.*'         => ['required'],
                'destination_phone' => ['required'],
                'date' => ['required'],
            ]);

            $pickup_by_id = $request->input('pickup_by_id', []);
            $pickup_ids = collect((array) $pickup_by_id)
            ->flatMap(fn($item) => explode(',', $item))  // split "33,27" → ["33","27"]
            ->unique()
            ->filter()
            ->map(fn($id) => (int) $id)
            ->values()
            ->all();
        
            $loan_product = DeliveryProduct::where('currency_id', $request->currency_id)->first();
            // $client = Client::find($request->client_id);
            foreach ($request->destination_phone as $key => $keys) {
                
                $getDeliveryID = DB::table('zone')
                    ->leftJoin("zone_type","zone_type.id","zone.zone_type_id")
                    ->where('zone.id', $reindexed_array[$key])->first(); 
            
                $client = Client::find($request->client_id);
                $delivery = new Delivery();
                $delivery->delivery_number = 'KHMERA' .Auth::user()->branch_id.sprintf("%04d", getMaxDNID(Auth::user()->branch_id));
                $delivery->currency_id              = $request->currency_id[$key];

                
                $delivery->delivery_product_id      = $loan_product->id;
                $delivery->client_id                = $request->client_id;
                $delivery->pickup_by_id             = $pickup_ids[$key] ?? null;
                $delivery->zone_id                  = $reindexed_array[$key];
                $delivery->destination_phone        = $request->destination_phone[$key];
                $delivery->service_fee_type         = $request->service_fee_type_shop ?? $request->service_fee_type_client;
                $delivery->notes                    = $request->description[$key];

                if ($loan_product->currency_id == 1) {
                    $delivery->decimals = 2;
                }

                $delivery->branch_id                = $client->branch_id;
                $delivery->date                     = $request->date;
                $delivery->fund_id                  = 1;
                $delivery->auto_num                 = get_delivery_num(Auth::user()->branch_id);
                $delivery->cycle                    = $request->cycle;
                $delivery->created_by_id            = Auth::id();
                $delivery->service_fee              = $request->service_fee ?? 0;
                $delivery->cod_orig                 = $request->cod_amount[$key];
                $delivery->cod                      = $request->cod_amount[$key];
                $delivery->submitted_on_date        = date("Y-m-d");
                $delivery->update_status_date       = date("Y-m-d");
                $delivery->submitted_by_user_id     = Auth::id();
                $delivery->status                   = 'Dispatch';
                if($request->currency_id[$key]==1){
                $delivery->decimals            = 2;
                }else{
                $delivery->decimals            = 2;
                }
                $delivery->dispatch_by_id = Auth::id();
                $delivery->save();

                
                // delivery transaction 
                // if (!empty($request->cod_amount)) {
                //     $total_amount = $request->cod_amount;
                // } else {
                //     $total_amount = 0;
                // }
                $total_amount = $request->cod_amount[$key] ?? 0;
                $amount_usd = ($request->currency_id[$key] == 1) ? $total_amount : 0;
                $amount_khr = ($request->currency_id[$key] == 2) ? $total_amount : 0;
            
                $loan_transaction = new DeliveryTransaction();
                $loan_transaction->created_by_id        = Auth::id();
                $loan_transaction->delivery_id          = $delivery->id;
                $loan_transaction->branch_id            = $delivery->branch_id;
                $loan_transaction->payment_detail_id    = null;
                $loan_transaction->name                 = trans_choice('loan::general.dispatch', 1);
                $loan_transaction->delivery_transaction_type_id = 3;
                $loan_transaction->date                 = $delivery->date;
                $loan_transaction->client_id            = $request->client_id;
                $loan_transaction->service_fee          = $request->service_fee ?? 0 ;
                $loan_transaction->created_on           = date("Y-m-d");
                $loan_transaction->amount_usd           = $amount_usd;
                $loan_transaction->amount_khr           = $amount_khr;
                $loan_transaction->amount               = $total_amount;
                $loan_transaction->debit                = $total_amount;
                $loan_transaction->save();

                if(!empty($pickup_ids[$key])){
                        $loan_transaction = new DeliveryTransaction();
                        $loan_transaction->created_by_id            = Auth::id();
                        $loan_transaction->pickup_id                = $request->pickup_by_id[$key];
                        $loan_transaction->delivery_id              = $delivery->id;
                        $loan_transaction->branch_id                = $delivery->branch_id;
                        if (!empty($request->delivery_officer_id[$key])) {
                            
                            $loan_transaction->driver_id = $request->delivery_officer_id[$key];
                        } elseif (!empty($getDeliveryID?->driver_id)) {
                            
                            $loan_transaction->driver_id = $getDeliveryID->driver_id;
                        } else {
                        
                            $loan_transaction->driver_id = 0;
                        }
                        $loan_transaction->payment_detail_id        = null;
                        $loan_transaction->name                     = trans_choice('loan::general.pickup', 1);
                        $loan_transaction->delivery_transaction_type_id = 2;
                        $loan_transaction->date                     = $delivery->date;
                        $loan_transaction->client_id                = $request->client_id;
                        $loan_transaction->created_on               = date("Y-m-d");
                        $loan_transaction->amount_usd               = $amount_usd;
                        $loan_transaction->amount_khr               = $amount_khr;
                        $loan_transaction->amount                   = $total_amount;
                        $loan_transaction->debit                    = $total_amount;
                    
                        $loan_transaction->service_fee              = $request->service_fee ?? 0;
                        $loan_transaction->save();
                        $delivery->update_status_date               = date("Y-m-d");
                        $delivery->status                           = 'PickUp';
                    }

            if (!empty($request->delivery_officer_id[$key])) {

                    // if(@$getDeliveryID->driver_id!=""){
                        $loan_transaction = new DeliveryTransaction();
                        $loan_transaction->created_by_id            = Auth::id();
                        $loan_transaction->delivery_id              = $delivery->id;
                        $loan_transaction->branch_id                = $delivery->branch_id;

                        if (!empty($request->delivery_officer_id[$key])) {
                        
                            $loan_transaction->driver_id = $request->delivery_officer_id[$key];
                        } elseif (!empty($getDeliveryID?->driver_id)) {
                            
                            $loan_transaction->driver_id = $getDeliveryID->driver_id;
                        } else {
                        
                            $loan_transaction->driver_id = 0;
                        }
                        $loan_transaction->payment_detail_id        = null;
                        $loan_transaction->name                     = trans_choice('loan::general.delivery', 1);
                        $loan_transaction->delivery_transaction_type_id = 4;
                        $loan_transaction->date                     = $delivery->date;
                        $loan_transaction->client_id                = $request->client_id;
                        $loan_transaction->created_on               = date("Y-m-d");
                        $loan_transaction->amount_usd               = $amount_usd;
                        $loan_transaction->amount_khr               = $amount_khr;
                        $loan_transaction->amount                   = $total_amount;
                        $loan_transaction->debit                    = $total_amount;
                        $loan_transaction->pickup_id                = $request->pickup_by_id[$key];
                        $loan_transaction->service_fee              = $request->service_fee ?? 0;
                        $loan_transaction->save();
                        // update status
                        $delivery->update_status_date               = date("Y-m-d");
                        $delivery->status                           = 'Delivery';
                        if (!empty($request->delivery_officer_id[$key])) {
                        $delivery->delivery_officer_id = $request->delivery_officer_id[$key];
                        } elseif (!empty($getDeliveryID?->driver_id)) {
                            $delivery->delivery_officer_id = $getDeliveryID->driver_id;
                        } else {
                            $delivery->delivery_officer_id = 0;
                        }
                        $delivery->save();
                    }

                    // if (!empty($getDeliveryID?->driver_id)) {
                    //     $user = User::find($getDeliveryID->driver_id);

                    //     if ($user && $user->tokens()->exists()) {
                    //     $tokens = $user->tokens()->pluck('token'); // Get all tokens as a collection

                    //     \Log::info("Sending notification to user ID {$user->id} for delivery {$delivery->delivery_number}");
                        
                    //     $firebaseService = new FirebaseService();

                    //     $title = 'បានទទួលកញ្ចប់ឥវ៉ាន់';
                    //     $body = 'លេខកូដ ' . $delivery->delivery_number . ' ត្រូវបានបង្កើត';
                    //     $data = ['delivery_id' => $delivery->id];

                    //     foreach ($tokens as $token) {
                    //         $success = $firebaseService->sendNotification($token, $title, $body, $data);

                    //         if (!$success) {
                    //             \Log::warning("Notification failed to send to token: {$token} for user ID {$user->id}");
                    //         } else {
                    //             \Log::info("Notification sent to token: {$token} for user ID {$user->id} for delivery {$delivery->delivery_number}");
                    //         }
                    //     }
                    // } else {
                    // \Log::warning("No token found for driver ID {$getDeliveryID->driver_id}");
                    // }
                    //}

            }
            activity()->on($delivery)
                ->withProperties(['id' => $delivery->id])
                ->log('Create Delivery');
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect()->back();
        }
        public function upload_qrcode(Request $request)
        {
            // $branches = Branch::where('id',auth::user()->branch_id)->get();
            $qrcode = QrCodeBank::where('branch_id', auth::user()->branch_id)->first();

            if (!empty($qrcode)) {
                return theme_view('loan::loan_file.uploadedit', compact('qrcode'));
            } else {
                return theme_view('loan::loan_file.uploadcreate');
            }
        }
        public function storeqrcode(Request $request)
        {

            $qrcode = new QrCodeBank();
            $qrcode->created_by_id = Auth::id();
            $qrcode->branch_id = auth::user()->branch_id;
            $qrcode->name_kh = $request->name_kh;
            $qrcode->name_en = $request->name_en;
            $qrcode->account_kh = $request->account_kh;
            $qrcode->account_en = $request->account_en;
            if ($request->hasFile('qr_kh')) {

                $file               = $request->qr_kh;
                $file_name = $file->getClientOriginalName();
                $file->move(public_path('uploads'), $file_name);
                $qrcode->qr_kh = basename($file_name);
            }
            if ($request->hasFile('qr_en')) {
                $file               = $request->qr_en;
                $file_name = $file->getClientOriginalName();
                $file->move(public_path('uploads'), $file_name);
                $qrcode->qr_en = basename($file_name);
            }
            $qrcode->save();
            activity()->on($qrcode)
                ->withProperties(['id' => $qrcode->id])
                ->log('Create QR Code');
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect('loan/upload_qrcode');
        }

        /**
         * Show the specified resource.
         * @param int $id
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
            $data = Delivery::join("clients", "clients.id", "delivery.client_id")
            ->join("branches", "branches.id", "delivery.branch_id")
            ->Leftjoin("users", "users.id", "delivery.delivery_officer_id")
            ->leftJoin("users as pickup_officer", "pickup_officer.id", "delivery.pickup_by_id")
            ->Leftjoin("zone", "zone.id", "delivery.zone_id")
            ->Leftjoin("reason", "reason.id", "delivery.reason_id")
            ->where("delivery.id",$id)
            ->selectRaw("concat(clients.first_name, ' ', clients.last_name) as client,
                concat(users.first_name, ' ', users.last_name) as delivery_by,
                concat(pickup_officer.first_name, ' ', pickup_officer.last_name) as pickup_by,
                delivery.id, delivery.client_id,delivery.cod,delivery.cod_usd,delivery.cod_khr,delivery.service_feekhr,
                delivery.service_fee,delivery.service_feecar,delivery.service_feecar_khr,delivery.delivery_number,
                delivery.zone_id,delivery.qrcode_number,delivery.barcode_number,delivery.destination_phone,delivery.currency_id,
                delivery.date,delivery.status,delivery.update_status_date,delivery.submitted_on_date, delivery.decimals, branches.name as branch,zone.zone_name_kh as zone_name,
                reason.name_kh,delivery.account_number, clients.client_code, delivery.auto_num,clients.photo, clients.gis_code")
            ->groupBy("delivery.id")->first();
            // tracking history
            $tracking = DB::table('delivery_transactions')
            ->join('delivery', 'delivery.id', '=', 'delivery_transactions.delivery_id')
            ->join('clients', 'clients.id', '=', 'delivery.client_id')
            ->leftJoin('users', 'users.id', '=', 'delivery_transactions.driver_id')
            ->leftJoin('users as creators', 'creators.id', '=', 'delivery_transactions.created_by_id')
            ->leftJoin("users as pickup_officer", "pickup_officer.id", "delivery.pickup_by_id")
            ->where('delivery.id', $id)
            ->selectRaw("
                CONCAT(clients.first_name, ' ', clients.last_name) AS client,
                CONCAT(users.first_name, ' ', users.last_name) AS delivery_by,
                concat(pickup_officer.first_name, ' ', pickup_officer.last_name) as pickup_by,
                delivery.id,
                delivery.delivery_officer_id,
                delivery.delivery_number,
                delivery.zone_id,
                delivery_transactions.name as transactions_name,
                delivery_transactions.id as transaction_id,
                delivery_transactions.created_on,
                delivery_transactions.created_at,
                delivery_transactions.amount_usd,
                delivery_transactions.amount_khr,
                delivery_transactions.service_fee,
                delivery_transactions.delivery_transaction_type_id,
                delivery_transactions.created_by_id,
                CONCAT(creators.first_name, ' ', creators.last_name) AS create_name,
                delivery.barcode_number,
                delivery.destination_phone
            ")->get();
           
            return theme_view('loan::delivery.show',compact('data','tracking'));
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
            $users = User::where("branch_id", Auth::user()->branch_id)->get();
            $charges = [];
            $charges_list = [];
            $temp_charges = [];
            foreach ($loan->charges as $key) {
                $temp_charges[] = $key->loan_charge_id;
            }
            foreach ($loan_product->charges as $key) {
                if (!empty($key->charge)) {
                    //charge type
                    if ($key->charge->loan_charge_type_id == 1) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.disbursement', 1);
                    }
                    if ($key->charge->loan_charge_type_id == 2) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.specified_due_date', 1);
                    }
                    if ($key->charge->loan_charge_type_id == 3) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.installment', 1) . ' ' . trans_choice('loan::general.fee', 2);
                    }
                    if ($key->charge->loan_charge_type_id == 4) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.overdue', 1) . ' ' . trans_choice('loan::general.installment', 1) . ' ' . trans_choice('loan::general.fee', 2);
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
                    //charge option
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
                if (!empty($key->charge)) {
                    //charge type
                    if ($key->charge->loan_charge_type_id == 1) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.disbursement', 1);
                    }
                    if ($key->charge->loan_charge_type_id == 2) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.specified_due_date', 1);
                    }
                    if ($key->charge->loan_charge_type_id == 3) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.installment', 1) . ' ' . trans_choice('loan::general.fee', 2);
                    }
                    if ($key->charge->loan_charge_type_id == 4) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.overdue', 1) . ' ' . trans_choice('loan::general.installment', 1) . ' ' . trans_choice('loan::general.fee', 2);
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
                    //charge option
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
            $loan->second_payment_date         = $request->second_payment_date;
            $loan->fund_id = $request->fund_id;
            $loan->applied_amount = $request->applied_amount;
            $loan->loan_term = $request->loan_term;
            $loan->repayment_frequency = $request->repayment_frequency;
            $loan->repayment_frequency_type = $request->repayment_frequency_type;

            if ($loan->repayment_frequency > 1 && $request->repayment_frequency == "weeks") {
                $loan->loan_term = $request->loan_term * $loan->repayment_frequency;
            } else {
                $loan->loan_term = $request->loan_term;
            }
            $loan->repayment_frequency = $request->repayment_frequency;
            $loan->repayment_frequency_type = $request->repayment_frequency_type;
            if ($loan->repayment_frequency == "1" && $request->repayment_frequency_type == "weeks") {
                $loan->interest_rate = $request->interest_rate * 4;
            } elseif ($loan->repayment_frequency == "2" && $request->repayment_frequency_type == "weeks") {
                $loan->interest_rate = $request->interest_rate * 2;
            } elseif ($loan->repayment_frequency == "1" && $request->repayment_frequency_type == "days") {
                $loan->interest_rate = $request->interest_rate * 30;
            } else {
                $loan->interest_rate = $request->interest_rate;
            }
            $loan->interest_rate_type = $loan_product->interest_rate_type;
            $loan->principal_frequency = $request->principal_frequency;
            $loan->save();
            //update custom_fields
            $custom_fields_meta = DB::table('custom_fields_meta')
                ->where('category', 'add_loan')
                ->where('parent_id', $id)
                ->update(['value' => $request->field_1]);
            //save charges
            LoanLinkedCharge::where('loan_id', $id)->delete();
            if (!empty($request->charges)) {
                foreach ($request->charges as $key => $value) {
                    $loan_charge = LoanCharge::find($key);
                    $loan_linked_charge = new LoanLinkedCharge();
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

                    if ($loan_charge->type == "fix amount") {
                        $loan_linked_charge->type = "fix amount";
                    } else {
                        $loan_linked_charge->type = "percentage";
                    }
                    $loan_linked_charge->is_calu_principal = $loan_charge->is_calu_principal;
                    $loan_linked_charge->save();
                }
            }
            activity()->on($loan)
                ->withProperties(['id' => $loan->id])
                ->log('Update Loan');
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect('loan/' . $loan->id . '/show');
        }
        public function approval_loanAll(Request $request)
        {

            $is_check = explode(',', str_replace(" ", "", $request->loan_id_all));


            DB::beginTransaction();

            try {
                foreach ($is_check as  $key => $keys) {

                    $loan = Loan::find($keys);

                    $previous_status = $loan->status;
                    $loan->approved_by_user_id = Auth::id();
                    $loan->approved_amount = $loan->applied_amount;
                    $loan->approved_on_date = Date("Y-m-d");
                    $loan->status = 'approved';
                    $loan->save();

                    $loan_history = new LoanHistory();
                    $loan_history->loan_id = $loan->id;
                    $loan_history->created_by_id = Auth::id();
                    $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
                    $loan_history->action = 'Loan Approved';
                    $loan_history->save();
                    activity()->on($loan)
                        ->withProperties(['id' => $loan->id])
                        ->log('Approve Loan');
                    //fire loan status changed event
                    event(new LoanStatusChanged($loan, $previous_status));
                    // $this->sendtotalagramApproval($loan->client_id,$loan->id,$loan->approved_amount,$loan->approved_on_date);
                }

                \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
                DB::commit();
                return redirect()->back()->with('success', trans('message.save_successfully'));
            } catch (\Exception $e) {
                DB::rollback();
                return back()->with('warning', 'Something Went Wrong!');
            }
        }
        public function sendtotalagramPaidoffApproval($client_id, $loan_id, $amount, $tran_on)
        {

            $telegram = DB::table('telegram_setting')->where('branch_id', Auth::user()->branch_id)->where('flag', 2)->first();

            $botToken = $telegram->telegram_token;
            $chatId = $telegram->chart_id;

            $client = Client::where('id', $client_id)->first();
            $loan = Loan::find($loan_id);
            $user   = User::where('id', $loan->loan_officer_id)->first();
            $currentDate = "ពេលវេលា: " . date('Y-m-d H:i:s');
            $booking_date = "កាលបរិច្ឆេទ " . Date("Y-m-d");
            $loanofficer = "អតិថិជនរបស់លោកគ្រូ " . $user->first_name . ' ' . $user->last_name;
            $reversed_transaction = "កាលបរិច្ឆេទបង់ផ្ដាច់ " . $tran_on;
            $declare = "អតិថិជន:" . $client->first_name . ' ' . $client->last_name . "(លេខគណនី $loan_id)";
            $pho = "ធ្វើប្រតិបត្ដិការដោយ:" . Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $total_amount = "ទឹកប្រាក់បង់ផ្ដាច់ " . number_format($amount, 0);

            $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;

            $text = "+ $declare\n"
                . "- $loanofficer\n"
                . "- $booking_date\n"
                . "- $currentDate\n"
                . "- $reversed_transaction\n"
                . "- $total_amount\n"
                . "- $pho\n"
                . "- $branch_name\n";

            Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
            ]);
        }

        /**
         * Update the specified resource in storage.
         * @param Request $request
         * @param int $id
         * @return Response
         */


        /**
         * Remove the specified resource from storage.
         * @param int $id
         * @return Response
         */
        public function destroy($id)
        {
            
            {
            
            // DB::beginTransaction();
            // try {
                

                    $delivery = Delivery::findOrFail($id);

                    $transaction = DeliveryTransaction::where('delivery_id', $id)
                        ->latest('id')
                        ->first();
                    $delivery->status = 'Deleted';
                    $delivery->update_status_date = Date('Y-m-d');
                    $delivery->save();
                    if ($delivery->currency_id == 1) {
                        $currency = 1;
                    } else {
                        $currency = 2;
                    }

                
                    $amountkhr = $transaction->amount_khr;
                    $amountusd = $transaction->amount_usd;
                
                    $delivery_transaction = new DeliveryTransaction();
                    $delivery_transaction->created_by_id                = Auth::id();
                    $delivery_transaction->delivery_id                  = $delivery->id;
                    $delivery_transaction->branch_id                    = $delivery->branch_id;
                    $delivery_transaction->name                         = "បានធ្វើការលុប";
                    $delivery_transaction->delivery_transaction_type_id = 18;
                    $delivery_transaction->date                         = Date('Y-m-d');
                    $delivery_transaction->created_on                   = Date('Y-m-d');
                    $delivery_transaction->amount_khr                   = $amountkhr;
                    $delivery_transaction->amount_usd                   = $amountusd;
                    $delivery_transaction->service_fee                  = $delivery->service_fee;
                    $delivery_transaction->amount                       = $amountusd + $amountkhr / 4000;
                    $delivery_transaction->debit                        = $amountusd + $amountkhr / 4000;
                    $delivery_transaction->driver_id                    = $transaction->driver_id;
                    $delivery_transaction->reversed                     = 0;
                    $delivery_transaction->save();

                    \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
                DB::commit();
                return redirect()->back()->with('success', trans('message.save_successfully'));
                    \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
                DB::commit();
                return redirect()->back()->with('success', trans('message.save_successfully'));
            // } catch (\Exception $e) {
            //     DB::rollback();
            //     return back()->with('warning', 'Something Went Wrong!');
            // }
        }
        
        }

        //transactions
        public function show_transaction($id)
        {
            $loan_transaction = LoanTransaction::with('payment_detail')->with('loan')->find($id);
            return theme_view('loan::loan_transaction.show', compact('loan_transaction'));
        }

        public function pdf_transaction($id)
        {
            $loan_transaction = LoanTransaction::with('payment_detail')->with('loan')->find($id);
            $pdf = PDF::loadView(theme_view_file('loan::loan_transaction.pdf'), compact('loan_transaction'));
            return $pdf->download(trans_choice('loan::general.transaction', 1) . ' ' . trans_choice('loan::general.detail', 2) . ".pdf");
        }

        public function print_transaction($id)
        {
            $loan_transaction = LoanTransaction::with('payment_detail')->with('loan')->find($id);
            return theme_view('loan::loan_transaction.print', compact('loan_transaction'));
        }

        //schedules
        public function email_schedule($id)
        {
            $loan = Loan::with('repayment_schedules')->find($id);
            //return theme_view('loan::loan_schedule.email', compact('loan'));
        }

        public function pdf_schedule($id)
        {
            $loan = Loan::with('repayment_schedules')->find($id);
            $pdf = PDF::loadView(theme_view_file('loan::loan_schedule.pdf'), compact('loan'))->setPaper('a4', 'landscape');
            return $pdf->download(trans_choice('loan::general.repayment', 1) . ' ' . trans_choice('loan::general.schedule', 1) . ".pdf");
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

                return redirect('loan/' . $request->loan_id . '/schedule/print');
            }
            if ($print == 2) {
                return redirect('loan/contract/' . $request->loan_id . '/print_receipt');
            }
            $clients = loan::join("clients", "loans.client_id", "clients.id")
                ->select(DB::raw("CONCAT(clients.first_name,' ',clients.last_name,'-(CID',clients.client_code,')') as names"), "loans.id")
                ->where('loans.branch_id', Auth::user()->branch_id)
                ->whereIn('loans.status', ['active', 'closed'])
                ->orderBy("loans.id", "desc")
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
        //repayments
        public function create_repayment($id)
        {

            $payment_types = PaymentType::where('active', 1)->get();
            $loan = loan::find($id);

            $clients = Client::select(DB::raw("CONCAT(first_name,' ',last_name,'-(CID',client_code,')') as names"), "id")->where('branch_id', Auth::user()->branch_id)->where('id', $loan->client_id)->get();
            $client_id = $clients[0]->id;
            $custom_fields = CustomField::where('category', 'add_repayment')->where('active', 1)->get();
            $users = User::where('branch_id', Auth::user()->branch_id)
                ->select(DB::raw("CONCAT(id,'-',first_name,' ',last_name) as name"), "id")
                ->get();
            JavaScript::put([
                'clients' => $clients,
                'users' => $users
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
            $user   = User::where('id', $loan->loan_officer_id)->first();
            $currentDate = "ពេលវេលា: " . date('Y-m-d H:i:s');
            $booking_date = "កាលបរិច្ឆេទ " . Date("Y-m-d");
            $loanofficer = "អតិថិជនរបស់លោកគ្រូ " . $user->first_name . ' ' . $user->last_name;
            $reversed_transaction = "កាលបរិច្ឆេទបង់ប្រាក់ " . $tran_on;
            $declare = "អតិថិជន:" . $client->first_name . ' ' . $client->last_name . "(លេខគណនី $loan_id)";
            $pho = "ធ្វើប្រតិបត្ដិការដោយ:" . Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $total_amount = "ទឹកប្រាក់បានបង់ " . number_format($amount, 0);
            $tranType = "ប្រតិបត្ដិការចេញពីប្រព័ន្ធ";
            $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;

            $text = "+ $declare\n"
                . "- $loanofficer\n"
                . "- $booking_date\n"
                . "- $currentDate\n"
                . "- $reversed_transaction\n"
                . "- $total_amount\n"
                . "- $pho\n"
                . "- $branch_name\n"
                . "- $tranType\n";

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
            $user   = User::where('id', $loan->loan_officer_id)->first();
            $currentDate = "ពេលវេលា: " . date('Y-m-d H:i:s');
            $booking_date = "កាលបរិច្ឆេទ " . Date("Y-m-d");
            $loanofficer = "អតិថិជនរបស់លោកគ្រូ " . $user->first_name . ' ' . $user->last_name;
            $reversed_transaction = "កាលបរិច្ឆេទបង់ប្រាក់ " . $tran_on;
            $declare = "អតិថិជន:" . $client->first_name . ' ' . $client->last_name . "(លេខគណនី $loan_id)";
            $pho = "ធ្វើប្រតិបត្ដិការដោយ:" . Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $total_amount = "ទឹកប្រាក់បានបង់ " . number_format($amount, 0);
            $tranType = "ប្រតិបត្ដិការអនុម័ត";
            $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;

            $text = "+ $declare\n"
                . "- $loanofficer\n"
                . "- $booking_date\n"
                . "- $currentDate\n"
                . "- $reversed_transaction\n"
                . "- $total_amount\n"
                . "- $pho\n"
                . "- $branch_name\n"
                . "- $tranType\n";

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

            if ($loan->status == "written_off") {
                $request->validate([
                    'amount' => ['required'],
                ]);
                return redirect()->back()->withErrors("អតិថិជននេះមិនអាចធ្វើការ Post Repayment បានទេ។ ដោយសារអតិថិជនខ្មៅ (Written Off) អរគុណ!");
            }

            $TotalRequiredToClose = loan::selectRaw("GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding")
                ->where('status', 'active')
                ->where('client_id', $request->client_id)
                ->first();

            //**Check ccy */
            if ($loan->currency_id == 1) {
                $currency = 1;
            } else {
                $currency = 2;
            }

            $rate = DB::table("exchange_rate_history")->latest('id')->first();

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
            //payment details
            $payment_detail = new PaymentDetail();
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

            $loan_transaction = new LoanTransaction();
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->payment_detail_id = $payment_detail->id;
            $loan_transaction->name = trans_choice('loan::general.repayment', 1);
            $loan_transaction->loan_transaction_type_id = 2;
            $loan_transaction->submitted_on = $request->date;
            $loan_transaction->created_on = date("Y-m-d");
            $loan_transaction->amount = $amount;
            $loan_transaction->credit = $amount;
            $loan_transaction->branch_id = $loan->branch_id;
            $loan_transaction->reversed = 2;
            $loan_transaction->unpost_transaction = $transaction_number;
            $loan_transaction->save();


            activity()->on($loan_transaction)
                ->withProperties(['id' => $loan_transaction->id])
                ->log('Create Loan Repayment');

            //fire transaction updated event
            event(new TransactionUpdated($loan));

            // //check if accounting is enabled
            $loan_transaction_je = LoanTransaction::where('loan_id', $loan->id)->where('payment_detail_id', $payment_detail->id)->first();

            if ($loan->loan_product->accounting_rule == "cash" || $loan->loan_product->accounting_rule == "accrual_periodic" || $loan->loan_product->accounting_rule == "accrual_upfront") {
                //loan disbursal
                //credit account
                if ($loan_transaction_je->principal_repaid_derived > 0) {
                    $journal_entry = new JournalEntry();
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

                    //debit account
                    $journal_entry = new JournalEntry();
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

                    //income
                    $journal_entry = new JournalEntry();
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

                    //debit account
                    $journal_entry = new JournalEntry();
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



                if ($request->penalties_amount_usd ||  $request->penalties_amount_kh > 0) {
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
                    //credit account
                    $journal_entry = new JournalEntry();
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
                    $journal_entry->credit =  $amount_penalties;
                    //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    //debit account
                    $journal_entry = new JournalEntry();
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
                    $journal_entry->debit =  $amount_penalties;
                    //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }
                if ($loan_transaction_je->interest_repaid_derived > 0) {
                    //credit account
                    $journal_entry = new JournalEntry();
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
                    //debit account
                    $journal_entry = new JournalEntry();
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
                    //credit account
                    $journal_entry = new JournalEntry();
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
                    $journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();

                    //debit account
                    $journal_entry = new JournalEntry();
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
                    //credit account
                    $journal_entry = new JournalEntry();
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
                    //debit account
                    $journal_entry = new JournalEntry();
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
                    //credit account
                    $journal_entry = new JournalEntry();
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
                    $journal_entry->credit =  $amount;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    //debit account
                    $journal_entry = new JournalEntry();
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
                    $journal_entry->debit =  $amount;
                    $journal_entry->reversed = 2;
                    $journal_entry->unpost_transaction = $transaction_number;
                    //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }
            }

            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect('loan/' . $loan->id . '/show');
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
            //payment details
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
            //fire transaction updated event
            event(new TransactionUpdated($loan));
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect('loan/' . $loan->id . '/show');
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
                where l.client_id=" . $client_id . " and l.status='written_off'"
            );

            $data = [
                "principal" => number_format($loan[0]->BalAmt, 2),
                "fees" => number_format($loan[0]->ChangBalAmt, 2),
                "loan_officer" => $loan[0]->loan_offer,
                "interest" => number_format($loan[0]->IntBalAmt, 2),
                "penalties" => number_format($loan[0]->PenBalAmt, 2),
                "total_outstanding" => $loan[0]->total_outstanding,
                "loan_id" => $loan[0]->id,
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
            //fire transaction updated event
            event(new TransactionUpdated($loan));
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect('loan/' . $loan->id . '/show');
        }

        public function create_loan_linked_charge($id)
        {
            $loan = Loan::with('loan_product')->with('loan_product.charges')->with('loan_product.charges.charge')->find($id);

            $charges = [];
            foreach ($loan->loan_product->charges as $key) {
                if ($key->charge->loan_charge_type_id == 2) {
                    $charges[$key->charge->id] = $key->charge;
                } else if ($key->charge->loan_charge_type_id == 4) {
                    $charges[$key->charge->id] = $key->charge;
                }
            }
            JavaScript::put([
                'charges' => $charges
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
            $loan_linked_charge = new LoanLinkedCharge();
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
            //find schedule to apply this charge
            $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $request->date)->where('from_date', '<=', $request->date)->first();
            if (empty($repayment_schedule)) {
                if (Carbon::parse($request->date)->lessThan($loan->first_payment_date)) {
                    $repayment_schedule = $loan->repayment_schedules->first();
                } else {
                    $repayment_schedule = $loan->repayment_schedules->last();
                }
            }
            //calculate the amount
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
            //create transaction
            $loan_transaction = new LoanTransaction();
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->name = trans_choice('loan::general.fee', 1) . ' ' . $loan_transaction->name = trans_choice('loan::general.applied', 1);
            $loan_transaction->loan_transaction_type_id = 10;
            $loan_transaction->submitted_on = $repayment_schedule->due_date;
            $loan_transaction->created_on = date("Y-m-d");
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
            //fire transaction updated event
            event(new TransactionUpdated($loan));
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect('loan/' . $id . '/show');
        }

        public function waive_interest(Request $request, $id)
        {
            $loan = Loan::with('repayment_schedules')->find($id);
            $request->validate([
                'interest_waived_amount' => ['required'],
                'date' => ['required', 'date'],
            ]);
            $min_due_date = $loan->repayment_schedules->where('paid_by_date', '=', '')->min();
            //find schedule to apply this charge
            $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $min_due_date->due_date)->where('paid_by_date', '=', '')->first();
            //find schedule to apply this charge
            //$repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $request->date)->where('from_date', '<=', $request->date)->first();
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
            //create transaction
            $loan_transaction = new LoanTransaction();
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->name = trans_choice('loan::general.waive', 1) . ' ' . $loan_transaction->name = trans_choice('loan::general.interest', 1);
            $loan_transaction->loan_transaction_type_id = 4;
            $loan_transaction->branch_id = Auth::user()->branch_id;
            $loan_transaction->submitted_on = $request->date;
            $loan_transaction->created_on = date("Y-m-d");
            $loan_transaction->amount = $request->interest_waived_amount;
            $loan_transaction->credit = $request->interest_waived_amount;
            $loan_transaction->reversible = 0;
            $loan_transaction->save();
            activity()->on($loan)
                ->withProperties(['id' => $loan->id])
                ->log('Waive Loan Interest');
            //fire transaction updated event
            event(new TransactionUpdated($loan));
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect('loan/' . $id . '/show');
        }


        public function sendtotalagram($client_id, $loan_id, $amount, $tran_on)
        {

            $botToken = "7377473598:AAH6QD5IJhZRYAlwbVJzmXPnfbqHvvehaAg";
            $chatId = "-4592328155";

            $client = Client::where('id', $client_id)->first();

            $currentDate = "ពេលវេលា: " . date('Y-m-d H:i:s');
            $booking_date = "កាលបរិច្ឆេទ " . Date("Y-m-d");
            $reversed_transaction = "កាលបរិច្ឆេទត្រូវបាន Reversed " . $tran_on;
            $declare = "អតិថិជន:" . $client->first_name . ' ' . $client->last_name . "(លេខគណនី $loan_id)";
            $pho = "ធ្វើប្រតិបត្ដិការ Reversed ដោយ:" . Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $total_amount = "ទឹកប្រាក់ $amount";

            $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;

            $text = "+ $declare\n"
                . "- $booking_date\n"
                . "- $currentDate\n"
                . "- $reversed_transaction\n"
                . "- $total_amount\n"
                . "- $pho\n"
                . "- $branch_name\n";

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
                $loan_transaction->reversed_by = Auth::user()->first_name . ' ' . Auth::user()->last_name;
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
                            'date' => date("Y-m-d"),
                            'month' => date("m"),
                            'year' => date("Y"),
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
                \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
                // if(Auth::user()->branch_id!=10){
                //     $this->sendtotalagram($loan->client_id,$loan->id,$loan_transaction->credit,$loan_transaction->submitted_on);
                // }
                // $this->sendtotalagram($loan->client_id,$loan->id,$loan_transaction->credit,$loan_transaction->submitted_on);

                // Redirect to loan show page
                return redirect()->route('loan.show', ['id' => $loan_transaction->loan->id]);
            } catch (\Exception $e) {
                // Handle any exceptions
                \flash("Error occurred: " . $e->getMessage())->error()->important();
                return redirect()->back();
            }
        }
        public function create_loan_calculator()
        {
            $loan_products = LoanProduct::where('active', 1)->get();
            JavaScript::put([
                'loan_products' => $loan_products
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
                //flat  method
                if ($loan_product->interest_methodology == 'flat') {
                    $principal = round($loan_principal / $period, $loan_product->decimals);
                    $interest = round($interest_rate * $loan_principal, $loan_product->decimals);
                    if ($loan_product->grace_on_interest_charged >= $i) {
                        $schedule['interest'] = 0;
                    } else {
                        $schedule['interest'] = $interest;
                    }
                    if ($i == $period) {
                        //account for values lost during rounding
                        $schedule['principal'] = round($balance, $loan_product->decimals);
                    } else {
                        $schedule['principal'] = $principal;
                    }
                    //determine next balance
                    $balance = ($balance - $principal);
                }
                //reducing balance
                if ($loan_product->interest_methodology == 'declining_balance') {
                    if ($loan_product->amortization_method == 'equal_installments') {
                        $interest_rate = determine_period_interest_rate_equal_installments($request->interest_rate, $request->repayment_frequency_type, $request->interest_rate_type);
                        $amortized_payment = round(determine_amortized_payment($interest_rate, $loan_principal, $period), $loan_product->decimals);
                        //determine if we have grace period for interest
                        $interest = round($interest_rate * $balance, $loan_product->decimals);
                        $principal = round(($amortized_payment - $interest), $loan_product->decimals);
                        if ($loan_product->grace_on_interest_charged >= $i) {
                            $schedule['interest'] = 0;
                        } else {
                            $schedule['interest'] = $interest;
                        }
                        if ($i == $period) {
                            //account for values lost during rounding
                            $schedule['principal'] = round($balance, $loan_product->decimals);
                        } else {
                            $schedule['principal'] = $principal;
                        }
                        //determine next balance
                        $balance = ($balance - $principal);
                    }
                    if ($loan_product->amortization_method == 'equal_principal_payments') {
                        $principal = round($loan_principal / $period, $loan_product->decimals);
                        //determine if we have grace period for interest
                        $interest = round(($interest_rate * $balance) * $num_days, $loan_product->decimals);
                        if ($loan_product->grace_on_interest_charged >= $i) {
                            $schedule['interest'] = 0;
                        } else {
                            $schedule['interest'] = $interest;
                        }
                        if ($i == $period) {
                            //account for values lost during rounding
                            $schedule['principal'] = round($balance, $loan_product->decimals);
                        } else {
                            $schedule['principal'] = $principal;
                        }
                        //determine next balance
                        $balance = ($balance - $principal);
                    }
                }
                $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format("Y-m-d");
                $next_payment_date = Carbon::parse($next_payment_date)->add($loan_product->repayment_frequency, $loan_product->repayment_frequency_type)->format("Y-m-d");
                $total_principal = $total_principal + $schedule['principal'];
                $total_interest = $total_interest + $schedule['interest'];
                $schedules[] = $schedule;
            }

            $installment_fees = 0;
            $disbursement_fees = 0;
            foreach ($loan_product->charges as $key) {
                //disbursement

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
                //installment_fee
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
                    //add the charges to the schedule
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
                if (!empty($key->charge)) {
                    //charge type
                    array_push($charges_list, ['id' => $key->charge->id, 'text' => $key->charge->name]);
                    if ($key->charge->loan_charge_type_id == 1) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.disbursement', 1);
                    }
                    if ($key->charge->loan_charge_type_id == 2) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.specified_due_date', 1);
                    }
                    if ($key->charge->loan_charge_type_id == 3) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.installment', 1) . ' ' . trans_choice('loan::general.fee', 2);
                    }
                    if ($key->charge->loan_charge_type_id == 4) {
                        $key->charge->loan_charge_type_id = trans_choice('loan::general.overdue', 1) . ' ' . trans_choice('loan::general.installment', 1) . ' ' . trans_choice('loan::general.fee', 2);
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
                    //charge option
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
                'charges_list' => $charges_list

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
            $loan = new Loan();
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
            $loan->submitted_on_date = date("Y-m-d");
            $loan->submitted_by_user_id = Auth::id();
            $loan->save();
            //save charges
            if (!empty($request->charges)) {
                foreach ($request->charges as $key => $value) {
                    $loan_charge = LoanCharge::find($key);
                    $loan_linked_charge = new LoanLinkedCharge();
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
            $loan_history = new LoanHistory();
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $loan_history->action = 'Loan Created';
            $loan_history->save();
            $loan_officer_history = new LoanOfficerHistory();
            $loan_officer_history->loan_id = $loan->id;
            $loan_officer_history->created_by_id = Auth::id();
            $loan_officer_history->loan_officer_id = $request->loan_officer_id;
            $loan_officer_history->start_date = date("Y-m-d");
            $loan_officer_history->save();
            //update loan application
            $loan_application = LoanApplication::find($id);
            $loan_application->status = 'approved';
            $loan_application->loan_id = $loan->id;
            $loan_application->save();
            activity()->on($loan_application)
                ->withProperties(['id' => $loan_application->id])
                ->log('Approve Loan Application');
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            //fire loan status changed event
            event(new LoanStatusChanged($loan));
            return redirect('loan/' . $loan->id . '/show');
        }

        public function reject_application(Request $request, $id)
        {

            $loan_application = LoanApplication::find($id);
            $loan_application->status = 'rejected';
            $loan_application->save();
            activity()->on($loan_application)
                ->withProperties(['id' => $loan_application->id])
                ->log('Reject Loan Application');
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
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
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect()->back();
        }
        public function create_contract(Request $request, $id)
        {
            $loan_contract_type = LoanContractType::where('active', 1)->get();
            \JavaScript::put([
                'loan_contract_type' => $loan_contract_type
            ]);
            return theme_view('loan::loan_contract.create', compact('loan_contract_type'));
        }

        //================================>>> approve_loans <<<================================
        public function sendtotalagramApproval($client_id, $loan_id, $amount, $tran_on)
        {

            $telegram = DB::table('telegram_setting')->where('branch_id', Auth::user()->branch_id)->where('flag', 1)->first();

            $botToken = $telegram->telegram_token;
            $chatId = $telegram->chart_id;


            $client = Client::where('id', $client_id)->first();
            $loan = Loan::find($loan_id);
            $user   = User::where('id', $loan->loan_officer_id)->first();
            $currentDate = "ពេលវេលា: " . date('Y-m-d H:i:s');
            $booking_date = "កាលបរិច្ឆេទ " . Date("Y-m-d");
            $loanofficer = "អតិថិជនរបស់លោកគ្រូ " . $user->first_name . ' ' . $user->last_name;
            $reversed_transaction = "កាលបរិច្ឆេទអនុម័ត " . $tran_on;
            $declare = "អតិថិជន:" . $client->first_name . ' ' . $client->last_name . "(លេខគណនី $loan_id)";
            $pho = "ធ្វើប្រតិបត្ដិការដោយ:" . Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $total_amount = "ទឹកប្រាក់កម្ចី " . number_format($amount, 0);
            $cycle = "វដ្ដទី " . $loan->cycle;
            $branch_name = Branch::where('id', Auth::user()->branch_id)->first()->name_kh;

            $text = "+ $declare\n"
                . "- $loanofficer\n"
                . "- $booking_date\n"
                . "- $currentDate\n"
                . "- $reversed_transaction\n"
                . "- $cycle\n"
                . "- $total_amount\n"
                . "- $pho\n"
                . "- $branch_name\n";

            Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
            ]);
        }
        //use route approval by module approval list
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
            $loan_history = new LoanHistory();
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $loan_history->action = 'Loan Approved';
            // dd($loan);
            $loan_history->save();
            activity()->on($loan)
                ->withProperties(['id' => $loan->id])
                ->log('Approve Loan');
            //fire loan status changed event
            event(new LoanStatusChanged($loan, $previous_status));
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            // $this->sendtotalagramApproval($loan->client_id,$loan->id,$loan->approved_amount,$loan->approved_on_date);
            // LoanController::pre_disburse_loan($request, $id);
            return redirect()->back();
        }
        //================================>>> reject_loans <<<================================

        //use route reject by module reject list
        public function reject_loans(Request $request)
        {

            $request->validate([
                'rejected_notes' => ['required'],
            ]);
            $loan = Loan::find($request->loan_id);
            $previous_status = $loan->status;
            $loan->rejected_by_user_id = Auth::id();
            $loan->rejected_on_date = date("Y-m-d");
            $loan->status = 'rejected';
            $loan->account_number = null;
            $loan->rejected_notes = $request->rejected_notes;
            $loan->save();
            $loan_history = new LoanHistory();
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $loan_history->action = 'Loan Rejected';
            $loan_history->save();
            activity()->on($loan)
                ->withProperties(['id' => $loan->id])
                ->log('Reject Loan');
            //fire loan status changed event
            event(new LoanStatusChanged($loan, $previous_status));
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return redirect()->back();
        }

        public function print_delivery(Request $request, $id)
        {

            $delivery = Delivery::join("zone", "zone.id", "delivery.zone_id")
                ->join("clients", "clients.id", "delivery.client_id")
                ->join("currencies", "currencies.id", "delivery.currency_id")
                ->select(
                    'zone.zone_name_kh as zone_name_kh',
                    'clients.first_name as first_name',
                    'clients.mobile',
                    'delivery.submitted_on_date',
                    'delivery.delivery_number',
                    'delivery.destination_phone',
                    'delivery.currency_id',
                    'delivery.sale_id',
                    'delivery.cod_usd',
                    'delivery.cod_khr',
                    'delivery.service_fee',
                    'delivery.notes',
                    'delivery.cod',
                    'currencies.rate',
                    'currencies.symbol',
                )->where('delivery.id', $id)->first();

            return theme_view('loan::delivery.print_delivery', compact('delivery'));
        }


        public function print_cancelList($id)
        {
            $delivery = Delivery::join("zone", "zone.id", "delivery.zone_id")
                ->join("clients", "clients.id", "delivery.client_id")
                ->select(
                    'zone.zone_name_kh as zone_name',
                    'clients.first_name as client_name',
                    'clients.client_code',
                    'clients.mobile',
                    'delivery.delivery_number',
                    'delivery.destination_phone',
                    'delivery.service_fee',
                    'delivery.notes',
                    'delivery.cod',
                )->where('delivery.id', $id)->first();
            return theme_view('loan::delivery.return.print_cancel_list', compact('delivery'));
        }
    }
