<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Laracasts\Flash\Flash;
// Model Zone
use JavaScript;
use Modules\Loan\Entities\Inventory;
use Modules\Loan\Entities\ProductType;
use Modules\Branch\Entities\Branch;
use Modules\Loan\Entities\Categorie;
use Modules\Loan\Entities\Unit;
use Modules\Loan\Entities\Product;
use Modules\User\Entities\User;
use Modules\Loan\Entities\Warehouse;
use Modules\Loan\Entities\Purchase;
use Modules\Loan\Entities\PaymentStatus;
use Modules\Loan\Entities\PaymentMethod;
use Modules\Loan\Entities\ProductPurchase;
use Modules\Loan\Entities\ProductWarehouse;
use Modules\Loan\Entities\Transfer;
use Modules\Loan\Entities\ProductTransfer;
use Modules\Client\Entities\Client;
use Modules\Loan\Entities\Sale;
use Modules\Loan\Entities\ProductSale;
use Modules\Loan\Entities\Delivery;
use Modules\Loan\Entities\DeliveryProduct;
use Modules\Loan\Entities\Zone;
use Modules\Loan\Entities\DeliveryTransaction;
use Modules\Loan\Entities\DeliveryTransactionType;
use Modules\Core\Entities\Currency;
class InventoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function add_stock(Request $request)
    {
        $query = DB::table('item')
            ->leftJoin('item_group_category', 'item_group_category.id', '=', 'item.group_category_id')
            ->leftJoin('item_category', 'item_category.id', '=', 'item.item_category_id')
            ->select(
                'item.item_code',
                'item.quantity',
                'item.unit_price',
                'item_group_category.group as group_name',
                'item_category.item_category'
            );

        // Apply filters to the table
        if ($request->filled('item_category')) {
            $query->where('item.item_category_id', $request->item_category);
        }

        if ($request->filled('group')) {
            $query->where('item.group_category_id', $request->group);
        }

        if ($request->filled('item_code')) {
            $codes = is_array($request->item_code) ? $request->item_code : [$request->item_code];
            $query->whereIn('item.item_code', $codes);
        }

        $allowedPerPage = [10, 20, 50, 100];
        $perPage = $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $items = $query->paginate($perPage)->appends($request->except('page'));

        // Filter the Material Fee dropdown list based on selected Group/Category
        $allItemsQuery = DB::table('item')->select('item_code')->distinct();
        if ($request->filled('item_category')) {
            $allItemsQuery->where('item_category_id', $request->item_category);
        }
        if ($request->filled('group')) {
            $allItemsQuery->where('group_category_id', $request->group);
        }
        $allItems = $allItemsQuery->get();

        return theme_view('loan::inventory.add_stock', [
            'items' => $items,
            'itemGroupCategory' => DB::table('item_group_category')->get(),
            'itemCategory' => DB::table('item_category')->get(),
            'allItems' => $allItems
        ]);
    }
    public function add_stock_save(Request $request)
    {
        foreach ($request->item_codes as $index => $code) {
            DB::table('item')
                ->where('item_code', $code)
                ->update([
                    'quantity' => $request->quantities[$index],
                    'unit_price' => $request->prices[$index]
                ]);
        }
        return redirect()->back()->with('msg', 'Stock updated successfully!');
    }

    // Listing with filters + pagination
    public function add_stock_adjustment(Request $request)
    {
        $query = DB::table('item_stock')
            ->leftJoin('item_group_category', 'item_group_category.id', '=', 'item_stock.item_category_id')
            ->leftJoin('item_category', 'item_category.id', '=', 'item_stock.item_category_id')
            ->leftJoin('item', 'item.id', '=', 'item_stock.item_id')
            ->select(
                'item_stock.id',
                'item.item_code',
                'item_stock.quantity',
                'item_stock.description',
                'item_group_category.group as group_name',
                'item_category.item_category'
            );

        // Filters
        if ($request->filled('item_category')) {
            $query->where('item_stock.item_category_id', $request->item_category);
        }

        if ($request->filled('group')) {
            $query->where('item_stock.group_category_id', $request->group);
        }

        if ($request->filled('item_code')) {
            $codes = is_array($request->item_code) ? $request->item_code : [$request->item_code];
            $query->whereIn('item.item_code', $codes);
        }

        // Pagination limit
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $items = $query->paginate($perPage)->appends($request->except('page'));

        $itemCategories = DB::table('item_category')->get();
        $itemGroupCategories = DB::table('item_group_category')->get();

        $allItems = DB::table('item_stock')
            ->join('item', 'item.id', '=', 'item_stock.item_id')
            ->select('item.item_code')
            ->distinct()
            ->orderBy('item.item_code', 'asc')
            ->get();


        return theme_view('loan::inventory.add_stock_adjustment', [
            'items' => $items,
            'itemCategoryList' => $itemCategories,
            'itemGroupCategoryList' => $itemGroupCategories,
            'allItems' => $allItems,
        ]);
    }

    // Save/Update adjustments
    public function add_stock_adjustment_save(Request $request)
    {
        $request->validate([
            'item_codes' => 'required|array',
            'quantities' => 'required|array',
            'descriptions' => 'nullable|array',
            'stock_adjustment_ids' => 'required|array',
        ]);

        foreach ($request->stock_adjustment_ids as $index => $stockId) {
            DB::table('item_stock')
                ->where('id', $stockId)
                ->update([
                    'quantity' => $request->quantities[$index],
                    'description' => $request->descriptions[$index] ?? null,
                ]);
        }

        return redirect()->back()->with('msg', 'Stock adjustments updated successfully!');
    }

    // Delete adjustment by id
    public function add_stock_adjustment_delete($id)
    {
        DB::table('item_stock')->where('id', $id)->delete();

        return redirect()->back()->with('msg', 'Stock adjustment deleted successfully!');
    }


    public function stock_transaction(Request $request)
    {
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 20);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 20;
        }

        $sortDir = $request->input('order_by_dir', 'asc');
        if (!in_array(strtolower($sortDir), ['asc', 'desc'])) {
            $sortDir = 'asc';
        }

        $query = DB::table('item_stock')
            ->leftJoin('item_group_category', 'item_group_category.id', '=', 'item_stock.item_category_id')
            ->leftJoin('item', 'item.id', '=', 'item_stock.item_id')
            ->select(
                'item_stock.id',
                'item.item_code',
                'item.name',
                'item_stock.quantity',
                'item_stock.types',
                'item_stock.symbol',
                'item_stock.purchase_price',
                'item_stock.description',
                'item_stock.date',
                'item_group_category.group'
            );

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('item.item_code', 'like', "%{$search}%")
                    ->orWhere('item.name', 'like', "%{$search}%")
                    ->orWhere('item_group_category.group', 'like', "%{$search}%")
                    ->orWhere('item_stock.description', 'like', "%{$search}%");
            });
        }

        $query->orderBy('item_stock.date', $sortDir);

        // **Important**: use paginate instead of get
        $itemStock = $query->paginate($perPage)->appends($request->all());

        return theme_view('loan::inventory.stock_transaction', compact('itemStock'));
    }
    public function stock_transactionProduct()
    {
        return theme_view('loan::inventory.stock_transactionProduct');
    }
    // public function add_stock_transfer()
    // {

    //     return theme_view('loan::inventory.add_stock_transfer');
    // }

    // ✅ Create Stock Transfer
    public function add_stock_transferCreate(Request $request)
    {

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'warehouse_from_id'   => 'required|integer',
                'warehouse_to_id'     => 'required|integer|different:branch_from',
                'transfer_date'       => 'required|date',
                'product_id.*'        => 'nullable|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // Handle file upload
            $documentPath = null;
            if ($request->hasFile('document')) {
                $documentPath = $request->file('document')->store('stock_transfers', 'public');
            }

            $reference_no = "TR" . Date("Y") . sprintf("%'.04d", getTransferNum(Auth::user()->branch_id));
            $total_qty = 0;
            $total_discount = 0;
            $total_tax = 0;
            $total_cost = 0;
            foreach ($request->qty as $key => $row) {
                $total_qty = $total_qty + $request->qty[$key];
                $total_tax = $request->tax ?? 0;
                $subtotal = ($total_qty * $request->grand_total) - $total_discount + $total_tax;
                $total_cost = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
            }

            $Transfer = new Transfer();
            $Transfer->from_warehouse_id = $request->warehouse_from_id;
            $Transfer->to_warehouse_id   = $request->warehouse_to_id;
            $Transfer->auto_num          = getTransferNum(Auth::user()->branch_id);
            $Transfer->user_id           = Auth::user()->id;
            $Transfer->total_qty         = $total_qty;
            $Transfer->total_cost        = $total_cost;
            $Transfer->shipping_cost     = $request->shipping_cost;
            $Transfer->grand_total       = $total_qty * $total_cost;

            $Transfer->transfer_date     = Date('Y-m-d', strtotime($request->transfer_date));
            $Transfer->delivery_note     = $request->delivery_note;
            $Transfer->reference_no      = $reference_no;
            $Transfer->note              = $request->note;
            $Transfer->document          = $documentPath;
            $Transfer->Year              = Date("Y");
            $Transfer->branch_id         = getWarehousesName($request->warehouse_from_id)->branch_id;
            $Transfer->save();

            foreach ($request->qty as $key => $row) {

                $ProductTransfer = new ProductTransfer();
                $ProductTransfer->reference_no      = $reference_no;
                $ProductTransfer->transfer_id       = $Transfer->id;
                $ProductTransfer->product_id        = $request->product_id[$key];
                $ProductTransfer->qty               = $request->qty[$key];
                $ProductTransfer->purchase_unit_id  = $request->unit_id[$key];
                $ProductTransfer->net_unit_cost     = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductTransfer->total             = $request->qty[$key] * preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductTransfer->branch_id         = getWarehousesName($request->warehouse_from_id)->branch_id;
                $ProductTransfer->warehouse_id      = $request->warehouse_from_id;
                $ProductTransfer->save();

                $ProductWarehouse = new ProductWarehouse();
                $ProductWarehouse->product_id       = $request->product_id[$key];
                $ProductWarehouse->warehouse_id     = $request->warehouse_to_id;
                $ProductWarehouse->qty_in           = $request->qty[$key];
                $ProductWarehouse->price_in         = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductWarehouse->branch_id        = getWarehousesName($request->warehouse_to_id)->branch_id;
                $ProductWarehouse->purchase_date    = date("Y-m-d", strtotime($request->purchase_date));
                $ProductWarehouse->created_at       = now();
                $ProductWarehouse->updated_at       = now();
                $ProductWarehouse->transfer_id      = $Transfer->id;
                $ProductWarehouse->save();
            }


            return redirect('inventory/add_stock_transfer')
                ->with('success', 'Stock Transfer created successfully!');
        }

        $branches = Branch::where('active', 1)->get();
        $suppliers = DB::table('suppliers')->get();
        $purchase_status = DB::table('purchase_status')->get();
        $warehouse = Warehouse::join("branches", "branches.id", "warehouses.branch_id")
            ->selectRaw("concat(branches.name,'- ឃ្លាំង',warehouses.name) as name,warehouses.id")
            ->get();
        $taxes      = DB::table('taxes')->get();
        $product_list = Product::join('units', 'units.id', 'products.sale_unit_id')
            ->selectRaw("concat(code,'-',name) as name,products.id,units.unit_name,products.*")
            ->where('branch_id', Auth::user()->branch_id)->get();
        $unit_list  = Unit::selectRaw('unit_name as name,id')->get();
        $payment_status = PaymentStatus::selectRaw("concat(id,'-',name) as name,id")->get();
        $pay_mentMethods = PaymentMethod::selectRaw("concat(id,'-',name) as name,id")->get();
        JavaScript::put([
            'branches' => $branches,
            'warehouse' => $warehouse,
            'purchase_status' => $purchase_status,
            'suppliers' => $suppliers,
            'taxes' => $taxes,
            'unit_list' => $unit_list,
            'payment_status' => $payment_status,
            'product_list' => $product_list,
            'pay_mentMethods' => $pay_mentMethods
        ]);
        return theme_view('loan::inventory.add_stock_transferCreate', compact('pay_mentMethods', 'product_list', 'payment_status', 'unit_list', 'taxes', 'suppliers', 'branches', 'warehouse', 'purchase_status', 'purchase_status'));
    }


    // ✅ List Stock Transfers
    public function add_stock_transfer(Request $request)
    {
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = Transfer::select(
            'transfers.*'
        )
            ->orderBy('transfers.id', 'desc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('b_from.name', 'like', "%$search%")
                    ->orWhere('b_to.name', 'like', "%$search%")
                    ->orWhere('transfers.delivery_note', 'like', "%$search%");
            });
        }

        $items = $query->paginate($perPage)->appends($request->all());

        return theme_view('loan::inventory.add_stock_transfer', compact('items'));
    }


    public function addStockTransferEdit(Request $request, $id)
    {
        $transfer = Transfer::where('id', $id)->first();
        $branches = Branch::where('active', 1)->get();

        if (!$transfer) {
            return redirect('inventory/add_stock_transfer')
                ->with('error', 'Stock Transfer not found!');
        }

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'warehouse_from_id'   => 'required|integer',
                'warehouse_to_id'     => 'required|integer|different:branch_from',
                'transfer_date'       => 'required|date',
                'product_id.*'        => 'nullable|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // File upload if new one provided
            $documentPath = $transfer->document;
            if ($request->hasFile('document')) {
                $documentPath = $request->file('document')->store('stock_transfers', 'public');
            }

            $total_qty = 0;
            $total_discount = 0;
            $total_tax = 0;
            $total_cost = 0;
            foreach ($request->qty as $key => $row) {
                $total_qty = $total_qty + $request->qty[$key];
                $total_tax = $request->tax ?? 0;
                $subtotal = ($total_qty * $request->grand_total) - $total_discount + $total_tax;
                $total_cost = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
            }


            $transfer->from_warehouse_id = $request->warehouse_from_id;
            $transfer->to_warehouse_id   = $request->warehouse_to_id;
            $transfer->auto_num          = getTransferNum(Auth::user()->branch_id);
            $transfer->user_id           = Auth::user()->id;
            $transfer->total_qty         = $total_qty;
            $transfer->total_cost        = $total_cost;
            $transfer->shipping_cost     = $request->shipping_cost;
            $transfer->grand_total       = $total_qty * $total_cost;

            $transfer->transfer_date     = Date('Y-m-d', strtotime($request->transfer_date));
            $transfer->delivery_note     = $request->delivery_note;

            $transfer->note              = $request->note;
            $transfer->document          = $documentPath;
            $transfer->Year              = Date("Y");
            $transfer->branch_id         = getWarehousesName($request->warehouse_from_id)->branch_id;
            $transfer->save();

            ProductTransfer::where('transfer_id', $transfer->id)->delete();
            ProductWarehouse::where('transfer_id', $transfer->id)->delete();

            foreach ($request->qty as $key => $row) {

                $ProductTransfer = new ProductTransfer();
                $ProductTransfer->reference_no      = $transfer->reference_no;
                $ProductTransfer->transfer_id       = $transfer->id;
                $ProductTransfer->product_id        = $request->product_id[$key];
                $ProductTransfer->qty               = $request->qty[$key];
                $ProductTransfer->purchase_unit_id  = $request->unit_id[$key];
                $ProductTransfer->net_unit_cost     = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductTransfer->total             = $request->qty[$key] * preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductTransfer->branch_id         = getWarehousesName($request->warehouse_from_id)->branch_id;
                $ProductTransfer->warehouse_id      = $request->warehouse_from_id;
                $ProductTransfer->save();

                $ProductWarehouse = new ProductWarehouse();
                $ProductWarehouse->product_id       = $request->product_id[$key];
                $ProductWarehouse->warehouse_id     = $request->warehouse_to_id;
                $ProductWarehouse->qty_in           = $request->qty[$key];
                $ProductWarehouse->price_in         = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductWarehouse->branch_id        = getWarehousesName($request->warehouse_to_id)->branch_id;
                $ProductWarehouse->purchase_date    = date("Y-m-d", strtotime($request->purchase_date));
                $ProductWarehouse->created_at       = now();
                $ProductWarehouse->updated_at       = now();
                $ProductWarehouse->transfer_id      = $transfer->id;
                $ProductWarehouse->save();
            }

            return redirect('inventory/add_stock_transfer')
                ->with('success', 'Stock Transfer updated successfully!');
        }
        $branches = Branch::where('active', 1)->get();
        $suppliers = DB::table('suppliers')->get();
        $purchase_status = DB::table('purchase_status')->get();
        $warehouse = Warehouse::join("branches", "branches.id", "warehouses.branch_id")
            ->selectRaw("concat(branches.name,'- ឃ្លាំង',warehouses.name) as name,warehouses.id")
            ->get();
        $taxes      = DB::table('taxes')->get();
        $product_list = Product::join('units', 'units.id', 'products.sale_unit_id')
            ->selectRaw("concat(code,'-',name) as name,products.id,units.unit_name,products.*")
            ->where('branch_id', Auth::user()->branch_id)->get();
        $unit_list  = Unit::selectRaw('unit_name as name,id')->get();
        $payment_status = PaymentStatus::selectRaw("concat(id,'-',name) as name,id")->get();
        $pay_mentMethods = PaymentMethod::selectRaw("concat(id,'-',name) as name,id")->get();
        $product_transfter = ProductTransfer::join("products", "products.id", "product_transfer.product_id")
            ->selectRaw('product_id as id,products.code,products.name,product_transfer.purchase_unit_id as unit_id,FORMAT(product_transfer.net_unit_cost,2) as unit_price,0 as discount,product_transfer.tax as tax,product_transfer.total as subtotal,product_transfer.qty')
            ->where('transfer_id', $transfer->id)->get();

        JavaScript::put([
            'branches' => $branches,
            'warehouse' => $warehouse,
            'purchase_status' => $purchase_status,
            'suppliers' => $suppliers,
            'taxes' => $taxes,
            'unit_list' => $unit_list,
            'payment_status' => $payment_status,
            'product_list' => $product_list,
            'pay_mentMethods' => $pay_mentMethods,
            'product_transfter' => $product_transfter
        ]);
        return theme_view('loan::inventory.addStockTransferEdit', compact('product_transfter', 'pay_mentMethods', 'product_list', 'payment_status', 'unit_list', 'taxes', 'suppliers', 'transfer', 'branches', 'warehouse', 'purchase_status'));
    }

    // ✅ Delete Stock Transfer
    public function addStockTransferDelete($id)
    {
        DB::table('transfers')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Stock Transfer deleted successfully!');
    }



    public function issuse_item()
    {
        return theme_view('loan::inventory.issuse_item');
    }
    public function inventory_setup()
    {
        return theme_view('loan::inventory.inventory_setup');
    }
    public function item_supplier(Request $request)
    {
        $client_id = $request->customer_id;
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'item_supplier' => 'required|string|max:255',
                'phone' => 'required|string|max:255',
                'email' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'contact_person_name' => 'required|string|max:255',
                'contact_person_phone' => 'required|string|max:255',
                'contact_person_email' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('item_supplier')->insert([
                'item_supplier' => $request->input('item_supplier'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'address' => $request->input('address'),
                'client_id'=>$client_id,
                'contact_person_name' => $request->input('contact_person_name'),
                'contact_person_phone' => $request->input('contact_person_phone'),
                'contact_person_email' => $request->input('contact_person_email'),
                'description' => $request->input('description'),
            ]);

            return redirect()->back()->with('success', 'Item supplier added successfully!');
        }

        // Search & pagination
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('item_supplier')->where('client_id',$client_id);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_supplier', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('contact_person_name', 'like', "%$search%");
            });
        }

        $item_supplier = $query->paginate($perPage)->appends($request->all());

        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.item_supplier', compact('item_supplier', 'branches', 'search', 'perPage'));
    }

    public function item_supplier_edit(Request $request, $id)
    {
        $supplier = DB::table('item_supplier')->where('id', $id)->first();
        $client_id = $request->customer_id;
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'item_supplier' => 'required|string|max:255',
                'phone' => 'required|string|max:255',
                'email' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'contact_person_name' => 'required|string|max:255',
                'contact_person_phone' => 'required|string|max:255',
                'contact_person_email' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('item_supplier')->where('id', $id)->update([
                'item_supplier' => $request->input('item_supplier'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'address' => $request->input('address'),
                'contact_person_name' => $request->input('contact_person_name'),
                'contact_person_phone' => $request->input('contact_person_phone'),
                'contact_person_email' => $request->input('contact_person_email'),
                'description' => $request->input('description'),
            ]);

            return redirect('inventory/item_supplier')->with('success', 'Item supplier updated successfully!');
        }

        $branches = Branch::where('active', 1)->get();

        // For listing (with search + pagination)
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('item_supplier')->where('client_id',$client_id);
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_supplier', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('contact_person_name', 'like', "%$search%");
            });
        }

        $item_supplier = $query->paginate($perPage)->appends($request->all());

        return theme_view('loan::inventory.item_supplier_edit', compact('supplier', 'item_supplier', 'branches', 'search', 'perPage'));
    }


    public function item_supplier_delete($id)
    {
        DB::table('item_supplier')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Supplier deleted successfully!');
    }

    public function item_store(Request $request)
    {
        $client_id = $request->customer_id;
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'item_store' => 'required|string|max:255',
                'code' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $Warehouse = new Warehouse();
            $Warehouse->name = $request->input('item_store');
            $Warehouse->code = $request->input('code');
            $Warehouse->description = $request->input('description');
            $Warehouse->branch_id = Auth::user()->branch_id;
            $Warehouse->client_id = $client_id;
            $Warehouse->save();

            return redirect()->back()->with('success', 'Item store added successfully!');
        }

        // Search & pagination
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = Warehouse::query()->where('client_id',$client_id);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        $item_store = $query->paginate($perPage)->appends($request->all());

        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.item_store', compact('item_store', 'branches', 'search', 'perPage'));
    }

    public function item_store_edit(Request $request, $id)
    {
        $client_id = $request->customer_id;
        $store = Warehouse::find($id);

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'item_store' => 'required|string|max:255',
                'code' => 'required|string|max:255'
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $store->name = $request->input('item_store');
            $store->code = $request->input('code');
            $store->description = $request->input('description');
            $store->save();

            return redirect('inventory/item_store')->with('success', 'Item store updated successfully!');
        }

        // Search & pagination
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query =  Warehouse::query()->where('client_id',$client_id);
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        $item_store = $query->paginate($perPage)->appends($request->all());

        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.item_store_edit', compact('store', 'item_store', 'branches', 'search', 'perPage'));
    }


    public function item_store_delete($id)
    {
        $store = Warehouse::find($id);

        if (!$store) {
            return redirect()->back()->with('error', 'Item store not found!');
        }
        $store->delete();

        return redirect()->back()->with('success', 'Item store deleted successfully!');
    }

    public function category(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'item_category' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('item_category')->insert([
                'item_category' => $request->input('item_category'),
                'description' => $request->input('description'),
            ]);

            return redirect()->back()->with('success', 'Item category added successfully!');
        }

        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('item_category');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_category', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        $item_category = $query->paginate($perPage)->appends($request->all());

        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.category', compact('item_category', 'branches', 'search', 'perPage'));
    }

    public function category_edit(Request $request, $id)
    {
        $category = DB::table('item_category')->where('id', $id)->first();

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'item_category' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('item_category')->where('id', $id)->update([
                'item_category' => $request->input('item_category'),
                'description' => $request->input('description'),
            ]);

            return redirect('inventory/category')->with('success', 'Category updated successfully!');
        }

        // Search & pagination
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('item_category');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_category', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        $item_category = $query->paginate($perPage)->appends($request->all());

        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.category_edit', compact('category', 'item_category', 'branches', 'search', 'perPage'));
    }

    public function category_delete($id)
    {
        DB::table('item_category')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }
    public function group(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'group' => 'required|string|max:255',
                'category_id' => 'required|integer|exists:item_category,id',
                'description' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('item_group_category')->insert([
                'group' => $request->input('group'),
                'category_id' => $request->input('category_id'),
                'description' => $request->input('description'),
            ]);

            return redirect()->back()->with('success', 'Group added successfully!');
        }

        // Search & pagination
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('item_group_category')
            ->join('item_category', 'item_category.id', '=', 'item_group_category.category_id')
            ->select('item_group_category.*', 'item_category.item_category');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_group_category.group', 'like', "%$search%")
                    ->orWhere('item_group_category.description', 'like', "%$search%")
                    ->orWhere('item_category.item_category', 'like', "%$search%");
            });
        }

        $item_group_category = $query->paginate($perPage)->appends($request->all());
        $categories = DB::table('item_category')->get();
        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.group', compact('item_group_category', 'categories', 'branches', 'search', 'perPage'));
    }

    public function group_edit(Request $request, $id)
    {
        $group = DB::table('item_group_category')->where('id', $id)->first();

        if (!$group) {
            return redirect('inventory/group')->with('error', 'Group not found.');
        }

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'group' => 'required|string|max:255',
                'category_id' => 'required|integer|exists:item_category,id',
                'description' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('item_group_category')->where('id', $id)->update([
                'group' => $request->input('group'),
                'category_id' => $request->input('category_id'),
                'description' => $request->input('description'),
                'updated_at' => now(),
            ]);

            return redirect('inventory/group')->with('success', 'Group updated successfully!');
        }

        // Search & pagination
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('item_group_category')
            ->join('item_category', 'item_category.id', '=', 'item_group_category.category_id')
            ->select('item_group_category.*', 'item_category.item_category');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_group_category.group', 'like', "%$search%")
                    ->orWhere('item_group_category.description', 'like', "%$search%")
                    ->orWhere('item_category.item_category', 'like', "%$search%");
            });
        }

        $item_group_category = $query->paginate($perPage)->appends($request->all());
        $categories = DB::table('item_category')->get();
        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.group_edit', compact('group', 'categories', 'branches', 'item_group_category', 'search', 'perPage'));
    }



    public function group_delete($id)
    {
        DB::table('item_group_category')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Group deleted successfully!');
    }

    public function add_item(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'item_category_id' => 'required|integer|exists:item_category,id',
                'unit_id' => 'required|integer|exists:units,id',
                'unit_price' => 'required|numeric|min:0',
                'description' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('item')->insert([
                'name' => $request->input('name'),
                'item_category_id' => $request->input('item_category_id'),
                'unit_id' => $request->input('unit_id'),
                'unit_price' => $request->input('unit_price'),
                'description' => $request->input('description'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Item added successfully!');
        }

        // Search & pagination
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('item')
            ->join('item_group_category', 'item_group_category.id', '=', 'item.item_category_id')
            ->join('units', 'units.id', '=', 'item.unit_id')
            ->select('item.*', 'item_group_category.group', 'units.unit_name');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item.name', 'like', "%$search%")
                    ->orWhere('item_group_category.group', 'like', "%$search%")
                    ->orWhere('units.unit_name', 'like', "%$search%")
                    ->orWhere('item.description', 'like', "%$search%");
            });
        }

        $items = $query->paginate($perPage)->appends($request->all());
        $branches = Branch::where('active', 1)->get();
        $categories = DB::table('item_category')->get();
        $units = DB::table('units')->get();

        return theme_view('loan::inventory.add_item', compact('items', 'categories', 'units', 'branches', 'search', 'perPage'));
    }

    public function add_item_edit(Request $request, $id)
    {
        $item = DB::table('item')->where('id', $id)->first();

        if (!$item) {
            return redirect('inventory/add_item')->with('error', 'Item not found.');
        }

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'item_category_id' => 'required|integer|exists:item_category,id',
                'unit_id' => 'required|integer|exists:units,id',
                'unit_price' => 'required|numeric|min:0',
                'description' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('item')->where('id', $id)->update([
                'name' => $request->input('name'),
                'item_category_id' => $request->input('item_category_id'),
                'unit_id' => $request->input('unit_id'),
                'unit_price' => $request->input('unit_price'),
                'description' => $request->input('description'),
                'updated_at' => now(),
            ]);

            return redirect('inventory/add_item')->with('success', 'Item updated successfully!');
        }

        // Search & pagination
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('item')
            ->join('item_group_category', 'item_group_category.id', '=', 'item.item_category_id')
            ->join('units', 'units.id', '=', 'item.unit_id')
            ->select('item.*', 'item_group_category.group', 'units.unit_name');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item.name', 'like', "%$search%")
                    ->orWhere('item_group_category.group', 'like', "%$search%")
                    ->orWhere('units.unit_name', 'like', "%$search%")
                    ->orWhere('item.description', 'like', "%$search%");
            });
        }

        $items = $query->paginate($perPage)->appends($request->all());

        $branches = Branch::where('active', 1)->get();
        $categories = DB::table('item_category')->get();
        $units = DB::table('units')->get();

        return theme_view('loan::inventory.add_item_edit', compact('item', 'categories', 'units', 'items', 'branches', 'search', 'perPage'));
    }


    public function add_item_delete($id)
    {
        DB::table('item')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Item deleted successfully!');
    }


    public function add_item_batch(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'item_code' => 'required|string|max:255',
                'unit_price' => 'required|numeric',
                'unit_id' => 'required|integer|exists:units,id',
                'group_category_id' => 'required|integer|exists:item_group_category,id',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('item_batch')->insert([
                'name' => $request->name,
                'item_code' => $request->item_code,
                'unit_price' => $request->unit_price,
                'unit_id' => $request->unit_id,
                'group_category_id' => $request->group_category_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Item added successfully!');
        }

        // Search & pagination
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('item_batch')
            ->join('item_group_category', 'item_group_category.id', '=', 'item_batch.group_category_id')
            ->join('units', 'units.id', '=', 'item_batch.unit_id')
            ->select(
                'item_batch.*',
                'item_group_category.group as group_name',
                'units.unit_name'
            );

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_batch.name', 'like', "%$search%")
                    ->orWhere('item_batch.item_code', 'like', "%$search%")
                    ->orWhere('item_group_category.group', 'like', "%$search%")
                    ->orWhere('units.unit_name', 'like', "%$search%");
            });
        }

        $item_batches = $query->paginate($perPage)->appends($request->all());
        $branches = Branch::where('active', 1)->get();
        $categories = DB::table('item_group_category')->get();
        $units = DB::table('units')->get();

        return theme_view('loan::inventory.add_item_batch', compact('item_batches', 'categories', 'units', 'branches', 'search', 'perPage'));
    }

    public function add_item_batch_edit(Request $request, $id)
    {
        $item = DB::table('item_batch')->where('id', $id)->first();

        if (!$item) {
            return redirect('inventory/add_item_batch')->with('error', 'Item not found.');
        }

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'item_code' => 'required|string|max:255',
                'unit_price' => 'required|numeric',
                'unit_id' => 'required|integer|exists:units,id',
                'group_category_id' => 'required|integer|exists:item_group_category,id',
                'description' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('item_batch')->where('id', $id)->update([
                'name' => $request->name,
                'item_code' => $request->item_code,
                'unit_price' => $request->unit_price,
                'unit_id' => $request->unit_id,
                'group_category_id' => $request->group_category_id,
                'description' => $request->description,
                'updated_at' => now(),
            ]);

            return redirect('inventory/add_item_batch')->with('success', 'Item updated successfully!');
        }

        // Search & pagination for the table below
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('item_batch')
            ->join('item_group_category', 'item_group_category.id', '=', 'item_batch.group_category_id')
            ->join('units', 'units.id', '=', 'item_batch.unit_id')
            ->select(
                'item_batch.*',
                'item_group_category.group as group_name',
                'units.unit_name'
            );

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_batch.name', 'like', "%$search%")
                    ->orWhere('item_batch.item_code', 'like', "%$search%")
                    ->orWhere('item_group_category.group', 'like', "%$search%")
                    ->orWhere('units.unit_name', 'like', "%$search%");
            });
        }

        $item_batches = $query->paginate($perPage)->appends($request->all());
        $branches = Branch::where('active', 1)->get();
        $categories = DB::table('item_group_category')->get();
        $units = DB::table('units')->get();

        return theme_view('loan::inventory.add_item_batch_edit', compact('item', 'categories', 'units', 'item_batches', 'branches', 'search', 'perPage'));
    }

    public function add_item_batch_delete($id)
    {
        DB::table('item_batch')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Item deleted successfully!');
    }

    public function purchase_create(Request $request)
    {
       
       
        $branches = Branch::where('active', 1)->get();
        $suppliers = DB::table('item_supplier')->get();
        $purchase_status = DB::table('purchase_status')->get();
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")
            ->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->whereIn('id', function($query) {
                $query->select('client_id')
                    ->from('products');
            })
            ->orderBy("id", "ASC")->get();
        $taxes      = DB::table('taxes')->get();
        $product_list = Product::join('units', 'units.id', 'products.sale_unit_id')
            ->selectRaw("concat(code,'-',name) as name,products.id,units.unit_name,products.*")
            ->where('branch_id', Auth::user()->branch_id)->get();
         
        $unit_list  = Unit::selectRaw('unit_name as name,id,client_id')->get();
        $payment_status = PaymentStatus::selectRaw("concat(id,'-',name) as name,id")->get();
        $pay_mentMethods = PaymentMethod::selectRaw("concat(id,'-',name) as name,id")->get();
        $warehouse = Warehouse::where('branch_id',Auth::user()->branch_id)->get();
       
        JavaScript::put([
            'branches' => $branches,
            'clients' => $clients,
            'purchase_status' => $purchase_status,
            'suppliers' => $suppliers,
            'taxes' => $taxes,
            'unit_list' => $unit_list,
            'payment_status' => $payment_status,
            'product_list' => $product_list,
            'pay_mentMethods' => $pay_mentMethods,
            'warehouse' => $warehouse
        ]);

        return theme_view('loan::inventory.purchase_create', compact('pay_mentMethods','warehouse', 'payment_status', 'branches', 'unit_list', 'taxes', 'product_list', 'suppliers', 'clients', 'purchase_status'));
    }
    public function purchaseStore(Request $request)
    {
        
            $validated = $request->validate([
                'client_id'          => 'required|integer',
               
                'purchase_date'         => 'required|date',
                'qty.*'                 => 'required|numeric|min:0'
            ]);
          
            $reference_no = "PO".Date("Y").sprintf("%'.04d", getPurchaseNum(Auth::user()->branch_id));
           
            $total_qty = 0;
            $total_discount = 0;
            $total_tax = 0;
            $total_cost = 0;
            foreach ($request->qty as $key=>$row) {
                $total_qty = $total_qty+$request->qty[$key];
                $total_cost = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
            }
        
            $Purchase = new Purchase();
            $Purchase->auto_num  = getPurchaseNum(Auth::user()->branch_id);
            $Purchase->reference_no  = $reference_no;
            $Purchase->delivery_reference_no  = $request->delivery_reference_no;
            $Purchase->user_id  = Auth::user()->id;
            $Purchase->client_id  = $request->client_id;
            $Purchase->warehouse_id  = $request->warehouse_id;
            $Purchase->branch_id  = Auth::user()->branch_id;
            $Purchase->supplier_id  = $request->supplier_id ?? 1;
            $Purchase->total_qty  = $total_qty;
            $Purchase->total_discount  = $total_discount;
            $Purchase->total_tax  = $total_tax;
            $Purchase->total_cost  = $total_cost;
            $Purchase->order_tax_rate  = $request->order_tax_rate;
            $Purchase->order_tax  = $request->order_tax;
            $Purchase->order_discount  = $request->order_discount;
            $Purchase->purchase_date  = date("Y-m-d", strtotime($request->purchase_date));
            $Purchase->shipping_cost  = $request->shipping_cost;
            $Purchase->grand_total  = preg_replace('/[ ,]+/', '', trim($request->cash_paid));
            $Purchase->paid_amount  = preg_replace('/[ ,]+/', '', trim($request->cash_receive));
            $Purchase->status  = $request->purchase_status_id;
            $Purchase->payment_status  = 3;
            $Purchase->note  = $request->note;
            $Purchase->pay_mentMethod_id  = $request->pay_mentMethod_id;
           
            $Purchase->Year  = Date("Y");
            $Purchase->created_at = now();
            $Purchase->updated_at = now();
            $Purchase->save();


            foreach ($request->qty as $key => $row) {
              
               $lims_purchase_unit_data = Unit::where('id', $request->unit_id[$key])->first();
                if ($lims_purchase_unit_data->operator == '*') {
                    $quantity = $row * $lims_purchase_unit_data->operation_value;
                } else {
                    $quantity = $row / $lims_purchase_unit_data->operation_value;
                }

            
                $ProductPurchase = new ProductPurchase();
                $ProductPurchase->reference_no      = $reference_no;
                $ProductPurchase->purchase_id       = $Purchase->id;
                $ProductPurchase->product_id        = $request->product_id[$key];
                $ProductPurchase->qty               = $quantity;
                $ProductPurchase->purchase_unit_id  = $request->unit_id[$key];
                $ProductPurchase->net_unit_cost     = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductPurchase->total             = $request->qty[$key] * preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductPurchase->branch_id         = Auth::user()->branch_id;
                $ProductPurchase->save();

                $ProductWarehouse = new ProductWarehouse();
                $ProductWarehouse->product_id       = $request->product_id[$key];
                $ProductWarehouse->client_id        = $request->client_id;
                $ProductWarehouse->warehouse_id     = $request->warehouse_id;
                $ProductWarehouse->unit_in          = $request->unit_id[$key];
                $ProductWarehouse->qty_in           = $request->qty[$key];
                $ProductWarehouse->price_in         = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductWarehouse->branch_id        = Auth::user()->branch_id;
                $ProductWarehouse->purchase_date    = date("Y-m-d", strtotime($request->purchase_date));
                $ProductWarehouse->created_at       = now();
                $ProductWarehouse->updated_at       = now();
                $ProductWarehouse->client_id        = $request->client_id;
                $ProductWarehouse->purchase_id       = $Purchase->id;
                $ProductWarehouse->save();
            }
        
            return redirect('inventory/purchaseList')->with('success', 'Purchase added successfully!');


    }
    public function get_Products(Request $request, $id)
    {
        $data = Product::join('units', 'units.id', 'products.sale_unit_id')
            ->selectRaw("concat(code,'-',name) as name,products.id,units.unit_name,products.*")
            ->where('products.client_id',$id)->get();
        return $data;
    }
    public function purchase_edit(Request $request, $id)
    {
        $purchase = Purchase::where('id', $id)->first();
        if (!$purchase) {
            return redirect('inventory/purchase_list')->with('error', 'Purchase not found.');
        }
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'warehouse_id'          => 'required|integer',
                // 'supplier_id'           => 'required|integer',
                'purchase_status_id'    => 'required|integer',
                'purchase_date'         => 'required|date',
                'qty.*'                 => 'required|numeric|min:0'
            ]);

            $documentPath = $purchase->document;
            if ($request->hasFile('document')) {
                $documentPath = $request->file('document')->store('documents', 'public');
            }

            $total_qty = 0;
            $total_discount = 0;
            $total_tax = 0;
            $total_cost = 0;
            foreach ($request->qty as $key => $row) {
                $total_qty = $total_qty + $request->qty[$key];
                $total_cost = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
            }


            $purchase->auto_num               = getPurchaseNum(Auth::user()->branch_id);
            $purchase->reference_no           = $purchase->reference_no;
            $purchase->delivery_reference_no  = $request->delivery_reference_no;
            $purchase->user_id                = Auth::user()->id;
            $purchase->warehouse_id           = $request->warehouse_id;
            $purchase->client_id              = $request->client_id;
            $purchase->branch_id              = Auth::user()->branch_id;
            $purchase->supplier_id            = $request->supplier_id ?? 1;
            $purchase->total_qty              = $total_qty;
            $purchase->total_discount         = $total_discount;
            $purchase->total_tax              = $total_tax;
            $purchase->total_cost             = $total_cost;
            $purchase->order_tax_rate         = $request->order_tax_rate;
            $purchase->order_tax              = $request->order_tax;
            $purchase->order_discount         = $request->order_discount;
            $purchase->purchase_date          = date("Y-m-d", strtotime($request->purchase_date));
            $purchase->shipping_cost          = $request->shipping_cost;
            $purchase->grand_total            = preg_replace('/[ ,]+/', '', trim($request->cash_paid));
            $purchase->paid_amount            = preg_replace('/[ ,]+/', '', trim($request->cash_receive));
            $purchase->status                 = $request->purchase_status_id;
            $purchase->payment_status         = 3;
            $purchase->note                   = $request->note;
            $purchase->pay_mentMethod_id      = $request->pay_mentMethod_id;

            $purchase->Year                   = Date("Y");
            $purchase->created_at             = now();
            $purchase->updated_at             = now();
            $purchase->save();

            ProductPurchase::where('purchase_id', $purchase->id)->delete();
            ProductWarehouse::where('purchase_id', $purchase->id)->delete();

            foreach ($request->qty as $key => $row) {

                $ProductPurchase = new ProductPurchase();
                $ProductPurchase->reference_no      = $purchase->reference_no;
                $ProductPurchase->purchase_id       = $purchase->id;
                $ProductPurchase->product_id        = $request->product_id[$key];
                $ProductPurchase->qty               = $request->qty[$key];
                $ProductPurchase->purchase_unit_id  = $request->unit_id[$key];
                $ProductPurchase->net_unit_cost     = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductPurchase->total             = $request->qty[$key] * preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductPurchase->branch_id         = Auth::user()->branch_id;
                $ProductPurchase->save();

                $ProductWarehouse = new ProductWarehouse();
                $ProductWarehouse->product_id       = $request->product_id[$key];
                $ProductWarehouse->warehouse_id     = $request->warehouse_id;
                $ProductWarehouse->client_id        = $request->client_id;
                $ProductWarehouse->unit_in          = $request->unit_id[$key];
                $ProductWarehouse->qty_in           = $request->qty[$key];
                $ProductWarehouse->price_in         = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
                $ProductWarehouse->branch_id        = Auth::user()->branch_id;
                $ProductWarehouse->purchase_date    = date("Y-m-d", strtotime($request->purchase_date));
                $ProductWarehouse->created_at       = now();
                $ProductWarehouse->updated_at       = now();
                $ProductWarehouse->purchase_id      = $purchase->id;
                $ProductWarehouse->save();
            }

            return redirect('inventory/purchaseList')->with('success', 'Purchase updated successfully!');
        }
        $branches = Branch::where('active', 1)->get();
        $suppliers = DB::table('item_supplier')->get();
        $purchase_status = DB::table('purchase_status')->get();
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), "id")->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy("id", "ASC")->get();
        $warehouse = Warehouse::where('branch_id', Auth::user()->branch_id)->get();
        $taxes      = DB::table('taxes')->get();
        $product_list = Product::join('units', 'units.id', 'products.sale_unit_id')
            ->selectRaw("concat(code,'-',name) as name,products.id,units.unit_name,products.*")
            ->where('branch_id', Auth::user()->branch_id)->get();
        $unit_list  = Unit::selectRaw('unit_name as name,id,client_id')->get();
        $payment_status = PaymentStatus::selectRaw("concat(id,'-',name) as name,id")->get();
        $pay_mentMethods = PaymentMethod::selectRaw("concat(id,'-',name) as name,id")->get();

        $product_transfter = ProductPurchase::join("products", "products.id", "product_purchases.product_id")
            ->selectRaw('product_id as id,products.code,products.name,product_purchases.purchase_unit_id as unit_id,FORMAT(product_purchases.net_unit_cost,2) as unit_price,0 as discount,product_purchases.tax as tax,product_purchases.total as subtotal,product_purchases.qty')
            ->where('purchase_id', $purchase->id)->get();

        JavaScript::put([
            'branches' => $branches,
            'warehouse' => $warehouse,
            'clients' => $clients,
            'purchase_status' => $purchase_status,
            'suppliers' => $suppliers,
            'taxes' => $taxes,
            'unit_list' => $unit_list,
            'payment_status' => $payment_status,
            'product_list' => $product_list,
            'pay_mentMethods' => $pay_mentMethods,
            'product_transfter' => $product_transfter,
        ]);

        return theme_view('loan::inventory.purchase_edit', compact('product_transfter', 'purchase','clients', 'pay_mentMethods', 'payment_status', 'branches', 'unit_list', 'taxes', 'product_list', 'suppliers', 'warehouse', 'purchase_status'));
    }


    public function purchase_delete($id)
    {
        $purchase = DB::table('purchases')->where('id', $id)->first();

        if (!$purchase) {
            return redirect('inventory/purchase_list')->with('error', 'Purchase not found.');
        }

        // Delete document if exists
        if ($purchase->document && \Storage::disk('public')->exists($purchase->document)) {
            \Storage::disk('public')->delete($purchase->document);
        }

        DB::table('purchases')->where('id', $id)->delete();

        return redirect('inventory/purchase_list')->with('success', 'Purchase deleted successfully!');
    }
    public function purchaseList(Request $request)
    {
        // Search & pagination
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }
        $query = DB::table('purchases')
            ->join('branches', 'branches.id', '=', 'purchases.branch_id')
            ->join('purchase_status', 'purchase_status.id', '=', 'purchases.status')
            ->join('payment_status', 'payment_status.id', 'purchases.payment_status')
            ->join('warehouses', 'warehouses.id', 'purchases.warehouse_id')
            ->join('clients','clients.id','purchases.client_id')
            ->select(
                'purchases.id',
                'purchase_status.status',
                'purchases.purchase_date',
                'purchases.reference_no',
                'purchases.delivery_reference_no',
                'purchases.order_tax',
                'purchases.order_discount',
                'purchases.shipping_cost',
                'purchases.document',
                'purchases.note',
                'purchases.paid_amount',
                'purchases.total_cost',
                'purchases.grand_total',
                'purchases.note',
                'payment_status.id as payment_status_id',
                'payment_status.name as payemnt_status',
                'branches.name as branch_name',
                'warehouses.name as warehouse_name',
                'clients.first_name as client_name'
            );

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('suppliers.company_name', 'like', "%$search%")
                    ->orWhere('branches.name', 'like', "%$search%")
                    ->orWhere('purchases.delivery_reference_no', 'like', "%$search%");
            });
        }

        $items = $query->paginate($perPage)->appends($request->all());
        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.purchaseList', compact('items', 'branches'));
    }

    public function purchaseReturnCreate(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'branch_id'    => 'required|integer',
                'supplier_id'  => 'required|integer',
                'account_id'   => 'required|integer',
                'tax_order_id' => 'required|integer',
                'order_tax'    => 'nullable|numeric',
                'document'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'return_note'  => 'nullable|string',
                'staff_note'   => 'nullable|string',
                'items'        => 'required|array|min:1',
                'items.*.qty'  => 'required|numeric|min:1',
                'items.*.price' => 'required|numeric|min:0',
                'items.*.discount' => 'nullable|numeric|min:0',
                'items.*.tax'      => 'nullable|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $documentPath = null;
            if ($request->hasFile('document')) {
                $documentPath = $request->file('document')->store('purchase_returns', 'public');
            }

            // Initialize totals
            $totalQty = 0;
            $totalDiscount = 0;
            $totalTax = 0;
            $subTotal = 0;

            foreach ($request->items as $item) {
                $qty = (float) $item['qty'];
                $price = (float) $item['price'];
                $discount = (float) ($item['discount'] ?? 0);
                $tax = (float) ($item['tax'] ?? 0);

                $lineTotal = ($qty * $price) - $discount + $tax;

                $totalQty += $qty;
                $totalDiscount += $discount;
                $totalTax += $tax;
                $subTotal += $qty * $price;
            }

            $grandTotal = $subTotal - $totalDiscount + $totalTax;

            DB::table('return_purchases')->insert([
                'branch_id'      => $request->branch_id,
                'supplier_id'    => $request->supplier_id,
                'account_id'     => $request->account_id,
                'tax_order_id'   => $request->tax_order_id,
                'order_tax'      => $request->order_tax,
                'document'       => $documentPath,
                'return_note'    => $request->return_note,
                'staff_note'     => $request->staff_note,
                'items'          => json_encode($request->items),
                'total_qty'      => $totalQty,
                'total_discount' => $totalDiscount,
                'total_tax'      => $totalTax,
                'subtotal'       => $subTotal,
                'grand_total'    => $grandTotal,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            return redirect('inventory/purchaseReturnList')->with('success', 'Purchase Return added successfully!');
        }

        $branches   = Branch::where('active', 1)->get(['id', 'name']);
        $suppliers  = DB::table('suppliers')->get(['id', 'company_name']);
        $tax_orders = DB::table('tax_orders')->get(['id', 'tax_order']);
        $purchase_list = Purchase::where('branch_id', Auth::user()->branch_id)->get();
        $unit_list  = Unit::get();
        JavaScript::put([
            'branches' => $branches,
            'purchase_list' => $purchase_list,
            'suppliers' => $suppliers,
            'tax_orders' => $tax_orders,
            'unit_list' => $unit_list,
        ]);
        return theme_view('loan::inventory.purchaseReturnCreate', compact('branches', 'unit_list', 'suppliers', 'purchase_list', 'tax_orders'));
    }


    public function purchaseReturnList(Request $request)
    {
        $perPage = $request->get('per_page', 20); // default 20
        $search = $request->get('search');
        $orderDir = $request->get('order_by_dir', 'asc');

        $query = DB::table('return_purchases')
            ->leftJoin('branches', 'branches.id', '=', 'return_purchases.branch_id')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'return_purchases.supplier_id')
            ->select(
                'return_purchases.*',
                'branches.name as branch_name',
                'suppliers.company_name as supplier_name'
            );
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('branches.name', 'like', "%{$search}%")
                    ->orWhere('suppliers.company_name', 'like', "%{$search}%")
                    ->orWhere('return_purchases.return_note', 'like', "%{$search}%")
                    ->orWhere('return_purchases.staff_note', 'like', "%{$search}%");
            });
        }

        $returns = $query->orderBy('return_purchases.created_at', $orderDir)
            ->paginate($perPage)
            ->appends($request->all());

        return theme_view('loan::inventory.purchaseReturnLists', compact('returns'));
    }


    public function purchaseReturnDelete($id)
    {
        DB::table('return_purchases')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Purchase Return deleted successfully!');
    }

    public function purchaseReturnEdit(Request $request, $id)
    {
        $purchaseReturn = DB::table('return_purchases')->where('id', $id)->first();

        if (!$purchaseReturn) {
            return redirect('inventory/purchaseReturnList')->with('error', 'Purchase Return not found.');
        }

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'branch_id'    => 'required|integer',
                'supplier_id'  => 'required|integer',
                'account_id'   => 'required|integer',
                'tax_order_id' => 'required|integer',
                'order_tax'    => 'nullable|numeric',
                'document'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'return_note'  => 'nullable|string',
                'staff_note'   => 'nullable|string',
                'items'        => 'required|array|min:1',
                'items.*.qty'  => 'required|numeric|min:1',
                'items.*.price' => 'required|numeric|min:0',
                'items.*.discount' => 'nullable|numeric|min:0',
                'items.*.tax'      => 'nullable|numeric|min:0',
                'items.*.name'     => 'nullable|string',
                'items.*.code'     => 'nullable|string',
            ]);

            // Keep the existing document if no new file
            $documentPath = $purchaseReturn->document;
            if ($request->hasFile('document')) {
                $documentPath = $request->file('document')->store('purchase_returns', 'public');
            }

            // Delete old record
            DB::table('return_purchases')->where('id', $id)->delete();

            // For each item, insert a record (or if your design is to keep only one row with items JSON, you can adapt)
            // Here, like your earlier logic, we reinsert one record with all items JSON
            DB::table('return_purchases')->insert([
                'id'             => $id,
                'branch_id'      => $validated['branch_id'],
                'supplier_id'    => $validated['supplier_id'],
                'account_id'     => $validated['account_id'],
                'tax_order_id'   => $validated['tax_order_id'],
                'order_tax'      => $validated['order_tax'] ?? 0,
                'document'       => $documentPath,
                'return_note'    => $validated['return_note'] ?? null,
                'staff_note'     => $validated['staff_note'] ?? null,
                'items'          => json_encode($validated['items']),
                'total_qty'      => array_sum(array_column($validated['items'], 'qty')),
                'total_discount' => array_sum(array_map(fn($i) => $i['discount'] ?? 0, $validated['items'])),
                'total_tax'      => array_sum(array_map(fn($i) => $i['tax'] ?? 0, $validated['items'])),
                'subtotal'       => array_sum(array_map(fn($i) => $i['qty'] * $i['price'], $validated['items'])),
                'grand_total'    => array_sum(array_map(fn($i) => ($i['qty'] * $i['price'] - ($i['discount'] ?? 0) + ($i['tax'] ?? 0)), $validated['items'])),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            return redirect('inventory/purchaseReturnList')->with('success', 'Purchase Return updated successfully!');
        }

        // Prepare for view: decode the JSON items into an array
        $purchaseReturn->items = json_decode($purchaseReturn->items, true) ?: [];

        $branches   = Branch::where('active', 1)->get(['id', 'name']);
        $suppliers  = DB::table('suppliers')->get(['id', 'company_name']);
        $accounts   = DB::table('accounts')->get(['id', 'name']);
        $tax_orders = DB::table('tax_orders')->get(['id', 'tax_order']);

        return theme_view('loan::inventory.purchaseReturnEdit', compact(
            'purchaseReturn',
            'branches',
            'suppliers',
            'accounts',
            'tax_orders'
        ));
    }


    /**
     * Delete Purchase Return
     */
    // public function purchaseReturnDelete($id)
    // {
    //     $return = DB::table('return_purchases')->find($id);

    //     if (!$return) {
    //         return redirect('inventory/purchaseReturnList')->with('error', 'Purchase Return not found!');
    //     }

    //     if ($return->document && \Storage::disk('public')->exists($return->document)) {
    //         \Storage::disk('public')->delete($return->document);
    //     }

    //     DB::table('return_purchases')->where('id', $id)->delete();

    //     return redirect('inventory/purchaseReturnList')->with('success', 'Purchase Return deleted successfully!');
    // }

    // public function adjusmentList(Request $request)
    // {

    //     return theme_view('loan::inventory.adjusmentList');
    // }

    public function adjustmentList(Request $request)
    {
        $query = DB::table('product_adjustments')
            ->join('branches', 'branches.id', '=', 'product_adjustments.branch_id')
            ->select(
                'product_adjustments.id',
                'product_adjustments.adjustment_date',
                'product_adjustments.invoice_no',
                'product_adjustments.note',
                'product_adjustments.document',
                'branches.name as branch_name'
            );

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_adjustments.invoice_no', 'like', "%$search%")
                    ->orWhere('product_adjustments.note', 'like', "%$search%")
                    ->orWhere('branches.name', 'like', "%$search%");
            });
        }

        // Ordering
        $orderDir = $request->input('order_by_dir', 'desc');
        $query->orderBy('product_adjustments.adjustment_date', $orderDir);

        // Pagination
        $perPage = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;
        $adjustments = $query->paginate($perPage)->withQueryString();

        return theme_view('loan::inventory.adjustmentList', compact('adjustments'));
    }


    // public function adjusmentCreate(Request $request)
    // {
    //     if ($request->isMethod('post')) {
    //         $validator = Validator::make($request->all(), [
    //             'branch_id'       => 'required',
    //             'adjustment_date' => 'required|date',
    //             'document'        => 'nullable|file|mimes:pdf,jpg,png,doc,docx',
    //         ]);

    //         if ($validator->fails()) {
    //             return redirect()->back()->withErrors($validator)->withInput();
    //         }

    //         // Handle file upload
    //         $documentPath = null;
    //         if ($request->hasFile('document')) {
    //             $documentPath = $request->file('document')->store('adjustments', 'public');
    //         }

    //         $data = $request->except('document');
    //         $data['reference_no'] = 'ADR-' . date("Ymd") . '-' . date("His");
    //         $data['document']     = $documentPath;
    //         $data['branch_id']    = Auth::user()->branch_id;
    //         $data['adjustment_date'] = date("Y-m-d", strtotime($data['adjustment_date']));

    //         // Create adjustment
    //         $lims_adjustment_data = Adjustment::create($data);

    //         // Save product adjustments
    //         $product_id   = $request->product_id ?? [];
    //         $product_code = $request->product_code ?? [];
    //         $qty          = $request->qty ?? [];
    //         $action       = $request->action ?? [];

    //         foreach ($product_id as $key => $pro_id) {
    //             $lims_product_data = Product::find($pro_id);

    //             if (!$lims_product_data) continue;

    //             $variant_id = null;
    //             if ($lims_product_data->is_variant) {
    //                 $lims_product_variant_data = ProductVariant::FindExactProductWithCode($pro_id, $product_code[$key])->first();
    //                 $variant_id = $lims_product_variant_data->variant_id;
    //             }

    //             // update qty
    //             if ($action[$key] == '-') {
    //                 $lims_product_data->qty -= $qty[$key];
    //             } else {
    //                 $lims_product_data->qty += $qty[$key];
    //             }
    //             $lims_product_data->save();

    //             // record adjustment details
    //             DB::table('product_adjustments')->insert([
    //                 'adjustment_id' => $lims_adjustment_data->id,
    //                 'product_id'    => $pro_id,
    //                 'variant_id'    => $variant_id,
    //                 'qty'           => $qty[$key],
    //                 'action'        => $action[$key],
    //                 'warehouse_id'  => $data['warehouse_id'] ?? null,
    //                 'branch_id'     => $data['branch_id'],
    //                 'created_at'    => now(),
    //                 'updated_at'    => now(),
    //             ]);
    //         }

    //         return redirect('inventory/adjusmentList')->with('success', 'Adjustment added successfully!');
    //     }

    //     // GET request
    //     $branches = Branch::where('active', 1)->get();
    //     return theme_view('loan::inventory.adjusmentCreate', compact('branches'));
    // }

    // Edit Adjustment
    public function adjustmentEdit(Request $request, $id)
    {
        $adjustment = DB::table('product_adjustments')->where('id', $id)->first();

        if (!$adjustment) {
            return redirect('inventory/adjustmentList')->with('error', 'Adjustment not found!');
        }

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'branch_id'       => 'required|integer',
                'adjustment_date' => 'required|date',
                'invoice_no'      => 'nullable|string|max:255',
                'note'            => 'nullable|string',
                'document'        => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $documentPath = $adjustment->document; // keep old if no new file
            if ($request->hasFile('document')) {
                $documentPath = $request->file('document')->store('adjustments', 'public');
            }

            DB::table('product_adjustments')->where('id', $id)->update([
                'branch_id'       => $request->branch_id,
                'adjustment_date' => $request->adjustment_date,
                'invoice_no'      => $request->invoice_no,
                'note'            => $request->note,
                'document'        => $documentPath,
                'updated_at'      => now(),
            ]);

            return redirect('inventory/adjustmentList')->with('success', 'Adjustment updated successfully!');
        }

        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.adjustmentEdit', compact('adjustment', 'branches'));
    }

    // Delete Adjustment
    public function adjustmentDelete($id)
    {
        $adjustment = DB::table('product_adjustments')->where('id', $id)->first();

        if (!$adjustment) {
            return redirect('inventory/adjustmentList')->with('error', 'Adjustment not found!');
        }

        // Optionally delete the uploaded document
        if ($adjustment->document && Storage::disk('public')->exists($adjustment->document)) {
            Storage::disk('public')->delete($adjustment->document);
        }

        DB::table('product_adjustments')->where('id', $id)->delete();

        return redirect('inventory/adjustmentList')->with('success', 'Adjustment deleted successfully!');
    }


    public function adjustmentCreate(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'branch_id'       => 'required|integer',
                'adjustment_date' => 'required|date',
                'invoice_no'      => 'nullable|string|max:255',
                'note'            => 'nullable|string',
                'document'        => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // Handle file upload
            $documentPath = $request->hasFile('document')
                ? $request->file('document')->store('adjustments', 'public')
                : null;

            DB::table('product_adjustments')->insert([
                'branch_id'       => $request->branch_id,
                'adjustment_date' => $request->adjustment_date,
                'invoice_no'      => $request->invoice_no,
                'note'            => $request->note,
                'document'        => $documentPath,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            return redirect('inventory/adjustmentList')->with('success', 'Adjustment added successfully!');
        }

        $branches = Branch::where('active', 1)->get();

        $product_adjustments = DB::table('product_adjustments')
            ->select('adjustment_date', 'invoice_no', 'document', 'note')
            ->orderByDesc('adjustment_date')
            ->limit(10);

        return theme_view('loan::inventory.adjustmentCreate', compact('branches', 'product_adjustments'));
    }


    public function inventoryList(Request $request)
    {
        $client_id = $request->customer_id;
        $query = DB::table('products')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->leftJoin('units', 'units.id', '=', 'products.unit_id')
            ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
            ->select(
                'products.id',
                'products.name',
                'products.name_khr',
                'products.code',
                'products.image',
                'products.price',
                'products.cost',
                'products.qty',
                'brands.name as brand',
                'units.unit_name',
                'categories.name as item_category',
                'products.updated_at'
            )->where('products.client_id',$client_id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                    ->orWhere('products.name_khr', 'like', "%{$search}%")
                    ->orWhere('products.code', 'like', "%{$search}%");
            });
        }

        $orderDir = $request->input('order_by_dir', 'desc');
        $query->orderBy('products.updated_at', $orderDir);

        $perPage = in_array((int) $request->per_page, [10, 20, 50, 100])
            ? (int) $request->per_page
            : 20;

        $inventoryLists = $query->paginate($perPage)->withQueryString();

        return theme_view('loan::inventory.inventoryList.index', compact('inventoryLists'));
    }

    public function inventoryListCreate(Request $request)
    {
        $client_id = $request->customer_id;
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'product_type_id'        => 'required|integer',
                'name'                   => 'required|string|max:255',
                'code'                   => 'required|string|max:255|unique:products,code',
                // 'brand_id'               => 'required|integer',
                'category_id'            => 'required|integer',
                'unit_id'                => 'required|integer',
                'sale_unit_id'           => 'required|integer',
                'purchase_unit_id'       => 'required|integer',
                'cost'                   => 'required|numeric',
                'price'                  => 'required|numeric',
                'alert_quantity'         => 'required|integer',
                'tax_id'                 => 'required|integer',
                'tax_method'             => 'required|integer',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('Uploads'), $filename);
                $imagePath = 'Uploads/' . $filename;
            }

            $product = new Product();
            $product->product_type_id   = $request->product_type_id;
            $product->name              = $request->name;
            $product->name_khr          = $request->name_khr;
            $product->code              = $request->code;
            $product->brand_id          = $request->brand_id;
            $product->category_id       = $request->category_id;
            $product->unit_id           = $request->unit_id;
            $product->sale_unit_id      = $request->sale_unit_id;
            $product->branch_id         = Auth::user()->branch_id;
            $product->is_active         = 1;
            $product->purchase_unit_id  = $request->purchase_unit_id;
            $product->cost              = $request->cost;
            $product->price             = $request->price;
            $product->alert_quantity    = $request->alert_quantity;
            $product->tax_id            = $request->tax_id;
            $product->tax_method        = $request->tax_method;
            $product->image             = $imagePath;
            $product->created_at        = now();
            $product->updated_at        = now();
            $product->client_id         = $client_id ;
            $product->save();

            return redirect('inventory/inventoryList?customer_id=' . $client_id)->with('success', 'Product added successfully!');
        }

        $branches   = Branch::where('active', 1)->get();
        $categories = Categorie::selectRaw("concat(id,'-',name) as name,id")->where('categories.client_id',$client_id)->get();
        $units      = Unit::selectRaw("concat(id,'-',unit_name) as name,id")->where('units.client_id',$client_id)->get();
        $brands     = DB::table('brands')->selectRaw("concat(id,'-',name) as name,id")->where('brands.client_id',$client_id)->get();
        $taxes      = DB::table('taxes')->get();
        $product_typeList = ProductType::selectRaw("concat(id,'-',name) as name,id")->get();

        JavaScript::put([
            'branches' => $branches,
            'categories' => $categories,
            'units' => $units,
            'brands' => $brands,
            'taxes' => $taxes,
            'product_typeList' => $product_typeList,
        ]);
        return theme_view('loan::inventory.inventoryList.create', compact('product_typeList', 'branches', 'categories', 'units', 'brands', 'taxes'));
    }


    public function inventoryListEdit(Request $request, $id)
    {
        $client_id = $request->customer_id;

        $product = Product::find($id);
        if (!$product) {
            return redirect('inventory/inventoryList?customer_id=' . $client_id)->with('error', 'Product not found.');
        }

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'product_type_id'        => 'required|integer',
                'name'                   => 'required|string|max:255',
                'brand_id'               => 'required|integer',
                'category_id'            => 'required|integer',
                'unit_id'                => 'required|integer',
                'sale_unit_id'           => 'required|integer',
                'purchase_unit_id'       => 'required|integer',
                'cost'                   => 'required|numeric',
                'price'                  => 'required|numeric',
                'alert_quantity'         => 'required|integer',
                'tax_id'                 => 'required|integer',
                'tax_method'             => 'required|integer',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $imagePath = $product->image;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
            }

            $product->product_type_id   = $request->product_type_id;
            $product->name              = $request->name;
            $product->name_khr          = $request->name_khr;
            $product->code              = $request->code;
            $product->brand_id          = $request->brand_id;
            $product->category_id       = $request->category_id;
            $product->unit_id           = $request->unit_id;
            $product->sale_unit_id      = $request->sale_unit_id;
            $product->purchase_unit_id  = $request->purchase_unit_id;
            $product->cost              = $request->cost;
            $product->price             = $request->price;
            $product->alert_quantity    = $request->alert_quantity;
            $product->tax_id            = $request->tax_id;
            $product->tax_method        = $request->tax_method;
            $product->image             = $imagePath;
            $product->created_at        = now();
            $product->updated_at        = now();
            $product->save();

            return redirect('inventory/inventoryList?customer_id='.$client_id)->with('success', 'Product updated successfully!');
        }

        $branches   = Branch::where('active', 1)->get();
        $categories = Categorie::selectRaw("concat(id,'-',name) as name,id")->where('client_id',$client_id)->get();
        $units      = Unit::selectRaw("concat(id,'-',unit_name) as name,id")->where('client_id',$client_id)->get();
        $brands     = DB::table('brands')->selectRaw("concat(id,'-',name) as name,id")->where('client_id',$client_id)->get();
        $taxes      = DB::table('taxes')->get();
        $product_typeList = ProductType::selectRaw("concat(id,'-',name) as name,id")->get();

        JavaScript::put([
            'branches' => $branches,
            'categories' => $categories,
            'units' => $units,
            'brands' => $brands,
            'taxes' => $taxes,
            'product_typeList' => $product_typeList,
        ]);

        return theme_view('loan::inventory.inventoryList.edit', compact('branches', 'product_typeList', 'categories', 'units', 'brands', 'taxes', 'product'));
    }

    public function inventoryListDelete($id)
    {
        DB::table('products')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'products deleted successfully!');
    }

    public function categoryList(Request $request)
    {
        $client_id = $request->customer_id;
        $query = DB::table('categories')
            ->select(
                'categories.id',
                'categories.name as name',
                'categories.name_kh as name_kh',
                'categories.image'
            )
            ->where('is_active', 1)->where('categories.client_id',$client_id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('categories.category', 'like', "%{$search}%")
                    ->orWhere('categories.category_kh', 'like', "%{$search}%");
            });
        }

        $orderDir = $request->input('order_by_dir', 'desc');
        $query->orderBy('categories.updated_at', $orderDir);

        $perPage = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $categoryLists = $query->paginate($perPage)->withQueryString();
        $categories = DB::table('categories')->get();

        return theme_view('loan::inventory.categoryList.index', compact('categoryLists', 'categories'));
    }

    public function categoryListCreate(Request $request)
    {
        $client_id = $request->customer_id;
        $request->validate([
            'category'      => 'required|string|max:255',
            'category_kh'   => 'required|string|max:255',
            'categories_id' => 'nullable|integer|exists:categories,id',
            'image'         => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('Uploads'), $filename);
            $imagePath = 'Uploads/' . $filename;
        }

        DB::table('categories')->insert([
            'name'      => $request->category,
            'name_kh'   => $request->category_kh,
            'parent_id' => $request->categories_id,
            'image'         => $imagePath,
            'company_id'    => 1,
            'client_id'     => $client_id,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect()->back()->with('success', 'Category added successfully!');
    }

    public function categoryListEdit(Request $request, $id)
    {
        $request->validate([
            'category'      => 'required|string|max:255',
            'category_kh'   => 'required|string|max:255',
            'categories_id' => 'nullable|integer|exists:categories,id',
            'image'         => 'nullable|image|max:2048',
        ]);

        $category = DB::table('categories')->where('id', $id)->first();

        if (!$category) {
            return redirect()->back()->with('error', 'Category not found!');
        }

        $imagePath = $category->image;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('Uploads'), $filename);
            $imagePath = 'Uploads/' . $filename;
        }

        DB::table('categories')->where('id', $id)->update([
            'name'       => $request->category,
            'name_kh'    => $request->category_kh,
            'parent_id'  => $request->categories_id,
            'image'      => $imagePath,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Category edited successfully!');
    }


    public function categoryListDelete($id)
    {
        DB::table('categories')->where('id', $id)->update(['is_active' => 0]);
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    public function countStock(Request $request)
    {
        $query = DB::table('stock_counts')
            ->leftJoin('categories', 'categories.id', '=', 'stock_counts.category_id')
            ->leftJoin('branches', 'branches.id', '=', 'stock_counts.branch_id')
            ->leftJoin('brands', 'brands.id', '=', 'stock_counts.brand_id')
            ->select(
                'stock_counts.id',
                'stock_counts.reference_no',
                'stock_counts.type',
                'stock_counts.final_file',
                'stock_counts.initial_file',
                'stock_counts.created_at',
                'branches.company_name',
                'categories.category',
                'brands.brand',
            );

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('categories.category', 'like', "%{$search}%")
                    ->orWhere('stock_counts.type', 'like', "%{$search}%");
            });
        }

        $orderDir = $request->input('order_by_dir', 'desc');
        $query->orderBy('stock_counts.updated_at', $orderDir);

        $perPage = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $stockCounts = $query->paginate($perPage)->withQueryString();


        $branches   = DB::table('branches')->get();
        $categories = DB::table('categories')->get();
        $brands     = DB::table('brands')->get();

        return theme_view('loan::inventory.countStock.index', compact('stockCounts', 'branches', 'categories', 'brands'));
    }

    public function countStockCreate(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'branch_id'     => 'required|integer',
                'category_id'   => 'required|integer',
                'brand_id'      => 'nullable|integer',
                'type'          => 'required|string|max:255',
                'initial_file'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'final_file'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);

            $initialFilePath = $request->file('initial_file')
                ? $request->file('initial_file')->store('Uploads/stock_counts', 'public')
                : null;

            $finalFilePath = $request->file('final_file')
                ? $request->file('final_file')->store('Uploads/stock_counts', 'public')
                : null;

            $referenceNo = 'REF-' . strtoupper(uniqid());

            DB::table('stock_counts')->insert([
                'branch_id'     => $request->branch_id,
                'category_id'   => $request->category_id,
                'brand_id'      => $request->brand_id,
                'type'          => $request->type,
                'initial_file'  => $initialFilePath,
                'final_file'    => $finalFilePath,
                'reference_no'  => $referenceNo,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            return redirect()->back()->with('success', 'Stock Count added successfully!');
        }

        $branches   = DB::table('branches')->get();
        $categories = DB::table('categories')->get();
        $brands     = DB::table('brands')->get();

        return theme_view('loan::inventory.countStock.index', compact('branches', 'categories', 'brands'));
    }

    public function countStockEdit(Request $request, $id)
    {
        $stockCount = DB::table('stock_counts')->where('id', $id)->first();

        if ($request->isMethod('post')) {
            $request->validate([
                'branch_id'    => 'required|integer',
                'category_id'  => 'required|integer',
                'brand_id'     => 'nullable|integer',
                'type'         => 'required|string|max:255',
                'initial_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'final_file'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);

            $data = [
                'branch_id'   => $request->branch_id,
                'category_id' => $request->category_id,
                'brand_id'    => $request->brand_id,
                'type'        => $request->type,
                'updated_at'  => now(),
            ];

            if ($request->hasFile('initial_file')) {
                $data['initial_file'] = $request->file('initial_file')->store('Uploads/stock_counts', 'public');
            }

            if ($request->hasFile('final_file')) {
                $data['final_file'] = $request->file('final_file')->store('Uploads/stock_counts', 'public');
            }

            DB::table('stock_counts')->where('id', $id)->update($data);

            return redirect()->back()->with('success', 'Stock Count updated successfully!');
        }
    }

    public function countStockDelete($id)
    {
        DB::table('stock_counts')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Stock Count deleted successfully!');
    }

    public function setProductAlert()
    {
        return theme_view('loan::inventory.setProductAlert.index');
    }

    public function printBarcode()
    {
        return theme_view('loan::inventory.printBarcode.index');
    }

    public function printBarcodePDF()
    {
        return theme_view('loan::inventory.printBarcode.printBarcodePDF');
    }

    public function units(Request $request)
    {
        $client_id = $request->customer_id;
        $query = DB::table('units')

            ->select(
                'units.id',
                'units.unit_code',
                'units.unit_name',
                'base_unit',
                'operator',
                'operation_value'
            )->where('client_id',$client_id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('units.unit_code', 'like', "%{$search}%")
                    ->orWhere('units.unit_code', 'like', "%{$search}%");
            });
        }

        $orderDir = $request->input('order_by_dir', 'desc');
        $query->orderBy('units.updated_at', $orderDir);

        $perPage = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $units = $query->paginate($perPage)->withQueryString();
        $unit_list = DB::table('units')
            ->select(
                'units.id',
                'units.unit_code',
                'units.unit_name',
            )->where('client_id',$client_id)->get();

             JavaScript::put([
            'unit_list'  => $unit_list,
           
        ]);
        return theme_view('loan::inventory.units.index', compact('units','unit_list'));
    }

    public function unitsCreate(Request $request)
    {
        $client_id = $request->customer_id;
        if ($request->isMethod('post')) {
            $request->validate([
                'unit_code' => 'required|string|max:255',
                'unit_name' => 'required|string|max:255',
            ]);

            DB::table('units')->insert([
                'unit_code'  => $request->unit_code,
                'unit_name'  => $request->unit_name,
                'base_unit'  => $request->base_unit,
                'operator'  => $request->operator,
                'operation_value'  => $request->operation_value,
                'client_id'  => $client_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Unit added successfully!');
        }

        return theme_view('loan::inventory.units.index');
    }

    public function unitsEdit(Request $request, $id)
    {
        $request->validate([
            'unit_code' => 'required|string|max:255',
            'unit_name' => 'required|string|max:255',
        ]);

        DB::table('units')
            ->where('id', $id)
            ->update([
                'unit_code'  => $request->unit_code,
                'unit_name'  => $request->unit_name,
                'base_unit'  => $request->base_unit,
                'operator'  => $request->operator,
                'operation_value'  => $request->operation_value,
                'updated_at' => now(),
            ]);

        return redirect()->back()->with('success', 'Unit updated successfully!');
    }

    public function unitsDelete($id)
    {
        DB::table('units')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Units deleted successfully!');
    }
    public function discount(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'branch_id' => 'required|integer',
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:255',
                'amount' => 'required|numeric',
                'description' => 'required|string|max:255',
            ]);


            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('fees_discounts')->insert([
                'branch_id' => $request->input('branch_id'),
                'name' => $request->input('name'),
                'code' => $request->input('code'),
                'amount' => $request->input('amount'),
                'description' => $request->input('description'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);


            return redirect()->back()->with('success', 'Discount added successfully!');
        }

        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('fees_discounts');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        $feesDiscounts = $query->paginate($perPage)->appends($request->all());

        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.discount.index', compact('feesDiscounts', 'branches', 'search', 'perPage'));
    }

    public function discountEdit(Request $request, $id)
    {
        $feesDiscount = DB::table('fees_discounts')->where('id', $id)->first();
        if (!$feesDiscount) {
            return redirect('inventory/discount')->with('error', 'Discount not found.');
        }

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'branch_id' => 'required|integer',
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:255',
                'amount' => 'required|numeric',
                'description' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('fees_discounts')->where('id', $id)->update([
                'branch_id' => $request->input('branch_id'),
                'name' => $request->input('name'),
                'code' => $request->input('code'),
                'amount' => $request->input('amount'),
                'description' => $request->input('description'),
                'updated_at' => now(),
            ]);

            return redirect('inventory/discount')->with('success', 'Discount updated successfully!');
        }

        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('fees_discounts');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        $feesDiscounts = $query->paginate($perPage)->appends($request->all());
        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.discount.edit', compact(
            'feesDiscounts',
            'feesDiscount',
            'branches',
            'search',
            'perPage'
        ));
    }


    public function discountDelete($id)
    {
        DB::table('fees_discounts')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Discount deleted successfully!');
    }

    // public function setProductExpire()
    // {
    //     return theme_view('loan::inventory.setProductExpire.index');
    // }

    public function setProductExpire(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'branch_id'    => 'required|integer',
                'product_name' => 'required|string|max:255',
                'expiry_date'  => 'required|date|after_or_equal:today',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('product_expires')->insert([
                'branch_id'    => $request->input('branch_id'),
                'product_name' => $request->input('product_name'),
                'expiry_date'  => $request->input('expiry_date'),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            return redirect()->back()->with('success', 'Product expiry added successfully!');
        }

        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('product_expires')
            ->join('branches', 'branches.id', '=', 'product_expires.branch_id')
            ->select('product_expires.*', 'branches.name as branch_name');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%$search%")
                    ->orWhere('expiry_date', 'like', "%$search%");
            });
        }

        $products = $query->paginate($perPage)->appends($request->all());

        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.setProductExpire.index', compact('products', 'branches', 'search', 'perPage'));
    }

    public function setProductExpireEdit(Request $request, $id)
    {
        $product = DB::table('product_expires')
            ->join('branches', 'branches.id', '=', 'product_expires.branch_id')
            ->select('product_expires.*', 'branches.name as branch_name')
            ->where('product_expires.id', $id)
            ->first();

        if (!$product) {
            return redirect('inventory/setProductExpire')->with('error', 'Product Expiry not found.');
        }

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'branch_id'    => 'required|integer',
                'product_name' => 'required|string|max:255',
                'expiry_date'  => 'required|date|after_or_equal:today',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('product_expires')->where('id', $id)->update([
                'branch_id'    => $request->input('branch_id'),
                'product_name' => $request->input('product_name'),
                'expiry_date'  => $request->input('expiry_date'),
                'updated_at'   => now(),
            ]);

            return redirect('inventory/setProductExpire')->with('success', 'Product Expiry updated successfully!');
        }

        // Pagination + Search
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = DB::table('product_expires')
            ->join('branches', 'branches.id', '=', 'product_expires.branch_id')
            ->select('product_expires.*', 'branches.name as branch_name');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%$search%")
                    ->orWhere('expiry_date', 'like', "%$search%");
            });
        }

        $products = $query->paginate($perPage)->appends($request->all());

        $branches = Branch::where('active', 1)->get();

        return theme_view('loan::inventory.setProductExpire.edit', compact(
            'product',
            'products',
            'search',
            'perPage',
            'branches'
        ));
    }

    public function setProductExpireDelete($id)
    {
        DB::table('product_expires')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
    public function menu_sale(Request $request){
        $start_date  = $request->start_date;
        $end_date  = $request->end_date;
        $search = $request->input('search');
            $allowedPerPage = [10, 20, 50, 100];
            $perPage = (int) $request->input('per_page', 10);
            if (!in_array($perPage, $allowedPerPage)) {
                $perPage = 10;
            }
            $query = DB::table('sales')
            ->join('clients','clients.id','sales.customer_id')
            ->Leftjoin('delivery','delivery.sale_id','sales.id')
            ->Leftjoin('users','users.id','delivery.delivery_officer_id')
                ->select(
                    'sales.id',
                    'sales.paid_amount',
                    'sales.grand_total',
                    'sales.sale_date',
                    'sales.due_date',
                    'sales.reference_no',
                    'sales.is_approval',
                    'sales.sale_status',
                    'sales.payment_status',
                    'sales.total_discount',
                    'delivery.id as delivery_id',
                    'delivery.notes','delivery.delivery_number',
                    'delivery.cod_usd','delivery.cod_khr','delivery.service_fee','delivery.service_feekhr',
                    'delivery.service_feecar','delivery.service_feecar_khr',
                    'delivery.status as status',
                    DB::raw('users.first_name, users.last_name as delivery_by'),
                    'clients.first_name as client_name'
                )
            ->whereNotIn('delivery.status',['Booking','Deleted'])    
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
            $branches = Branch::where('active', 1)->get();

            return theme_view('loan::inventory.sale.index', compact('sales', 'branches','start_date','end_date'));
    }
     public function saleList(Request $request)
    {
        $start_date  = $request->start_date;
        $end_date  = $request->end_date;
        $search = $request->input('search');
        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }
        $query = DB::table('sales')
            ->join('clients','clients.id','sales.customer_id')
            ->Leftjoin('delivery','delivery.sale_id','sales.id')
            ->Leftjoin('users','users.id','delivery.delivery_officer_id')
                ->select(
                    'sales.id',
                    'sales.paid_amount',
                    'sales.grand_total',
                    'sales.sale_date',
                    'sales.due_date',
                    'sales.reference_no',
                    'sales.is_approval',
                    'sales.sale_status',
                    'sales.payment_status',
                    'sales.total_discount',
                    'delivery.id as delivery_id',
                    'delivery.notes','delivery.delivery_number',
                    'delivery.cod_usd','delivery.cod_khr','delivery.service_fee','delivery.service_feekhr',
                    'delivery.service_feecar','delivery.service_feecar_khr',
                    'delivery.status as status',
                    DB::raw('users.first_name, users.last_name as delivery_by'),
                    'clients.first_name as client_name'
                )
            ->whereNotIn('delivery.status',['Booking','Deleted'])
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
            $branches = Branch::where('active', 1)->get();
            return theme_view('loan::inventory.sale.index', compact('sales', 'branches','start_date','end_date'));
    
    }

    public function pos(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'branch_id'    => 'required|integer',
                '' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::table('sales')->insert([
                'branch_id'    => $request->input('branch_id'),
                'sale_date' => $request->input('sale_date'),
                'student_id'  => $request->input('student_id'),
                'order_tax'  => $request->input('order_tax'),
                'order_discount'  => $request->input('order_discount'),
                'total_qty'  => $request->input('total_qty'),
                'shipping_cost'  => $request->input('shipping_cost'),
                'sale_status'  => $request->input('sale_status'),
                'payment_status'  => $request->input('payment_status'),
                'grand_total'  => $request->input('grand_total'),
                'payment_term_id'  => $request->input('payment_term_id'),
                'discount_percentage'  => $request->input('discount_percentage'),
                'discount_fix_amount'  => $request->input('discount_fix_amount'),
                'document'  => $request->input('document'),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            return redirect()->back()->with('success', 'Product expiry added successfully!');
        }

        $categories = DB::table("categories")->get();
        $products = DB::table("products")->get();
        $cart = DB::table("products")->get();
        return theme_view('loan::inventory.sale.pos', compact('categories', 'products', 'cart'));
    }


  

// public function CheckProductStock(Request $request)
// {
//     $request->validate([
//         'product_id'       => 'required|integer',
//         'client_id'        => 'required|integer',
//         'sale_date'        => 'required|date',
//         'requested_units'  => 'required|array',
//     ]);

//     // make sure timezone is Cambodia
//     // config/app.php => 'timezone' => 'Asia/Phnom_Penh'

//     $sale_date = $request->sale_date;
//     $available = getAvailableStockInBaseUnit(
//         $request->product_id,
//         $request->client_id,
//         $sale_date
//     );

//     return response()->json([
//         'available' => $available
//     ]);
// }



    public function CheckProductStock(Request $request)
    {
        // ១. ការពិនិត្យទិន្នន័យដែលផ្ញើមក (Validation)
        $request->validate([
            'product_id' => 'required|integer',
            'client_id'  => 'required|integer',
            'sale_date'  => 'required|date',
        ]);

        $product_id = $request->product_id;
        $client_id  = $request->client_id;
        $sale_date  = $request->sale_date;

        try {
            // ២. ទាញយកឯកតា (Units) និងតម្លៃគុណបំប្លែង (Operation Value)
            $units = \Modules\Loan\Entities\Unit::where('client_id', $client_id)
                ->pluck('operation_value', 'id')
                ->toArray();

            // ៣. គណនា Stock ចូលសរុប (បំប្លែងទៅជាឯកតាតូចបំផុត - Base Unit)
            $stockIn = ProductWarehouse::where('client_id', $client_id)
                ->where('product_id', $product_id)
                ->where('purchase_date', '<=', $sale_date)
                ->get();

            $totalIn = 0;
            foreach ($stockIn as $item) {
                $multiplier = $units[$item->unit_in] ?? 1;
                $totalIn += ($item->qty_in * $multiplier);
            }

            // ៤. គណនា Stock ចេញសរុប (Join ជាមួយ delivery ដើម្បីឆែក Status)
            $stockOut = ProductWarehouse::join('delivery', 'delivery.sale_id', '=', 'product_warehouse.sale_id')
                ->where('product_warehouse.client_id', $client_id)
                ->where('product_warehouse.product_id', $product_id)
                ->where('product_warehouse.sale_date', '<=', $sale_date)
                ->whereNotIn('delivery.status', [
                    'Deleted', 'Booking', 'ReturnToStock', 'ReturnToShop', 'CloseReturn'
                ])
                ->select('product_warehouse.qty_out', 'product_warehouse.unit_out')
                ->get();
            $totalOut = 0;
            foreach ($stockOut as $item) {
                $multiplier = $units[$item->unit_out] ?? 1;
                $totalOut += ($item->qty_out * $multiplier);
            }
            // ៥. គណនាស្តុកដែលនៅសល់
            $available = $totalIn - $totalOut;

            return response()->json([
                'success'   => true,
                'available' => max(0, $available)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }




    public function addSale(Request $request)
    {
      
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'warehouse_id'          => 'required|integer',
                'customer_id'           => 'required|integer',
                'sale_date'         => 'required|date',
                'payment_status_id'     => 'required|integer',
                'qty.*'                 => 'required|numeric|min:0'
            ]);
           
            $documentPath = $request->file('document')
                ? $request->file('document')->store('documents', 'public')
                : null;
            
                $reference_no = "SO".Date("Y").sprintf("%'.04d", getSaleNum(Auth::user()->branch_id));
                $total_qty = 0;
                $total_discount = 0;
                $total_tax = 0;
                $total_cost = 0;
                foreach ($request->qty as $key=>$row) {
                    $total_qty = $total_qty+$request->qty[$key];
                    $total_tax = $request->tax ?? 0;
                    $subtotal = ($total_qty * $request->grand_total) - $total_discount + $total_tax;
                    $total_cost = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key] ));
                }

                $Sale = new Sale();
                $Sale->auto_num               = getSaleAutoNum(Auth::user()->branch_id);
                $Sale->reference_no           = $reference_no;
                $Sale->user_id                = Auth::user()->id;
                $Sale->warehouse_id           = $request->warehouse_id;
                $Sale->branch_id              = Auth::user()->branch_id;
                $Sale->customer_id            = $request->customer_id;
                $Sale->total_qty              = $total_qty;
                $Sale->total_discount         = $total_discount;
                $Sale->total_tax              = $total_tax;
                $Sale->total_price            = $total_cost;
                $Sale->order_tax_rate         = $request->order_tax_rate;
                $Sale->order_tax              = $request->order_tax;
                $Sale->order_discount         = $request->order_discount;
                $Sale->sale_date              = date("Y-m-d",strtotime($request->sale_date));
                $Sale->shipping_cost          = $request->shipping_cost;
                $Sale->grand_total            = preg_replace('/[ ,]+/', '', trim($request->cash_paid));
                $Sale->paid_amount            = preg_replace('/[ ,]+/', '', trim($request->cash_receive));
                $Sale->sale_status            = $request->purchase_status_id;
                $Sale->payment_status         = $request->payment_status_id;
                $Sale->sale_note              = $request->note;
                $Sale->pay_mentMethod_id      = $request->pay_mentMethod_id;
                $Sale->Year                   = Date("Y");
                $Sale->created_at             = now();
                $Sale->updated_at             = now();
                $Sale->save();
                

                foreach ($request->qty as $key=>$row) {

                    $lims_sale_unit_data = Unit::where('id', $request->unit_id[$key])->first();
                  

                    if ($lims_sale_unit_data) {
                        if ($lims_sale_unit_data->operator == '*') {
                            $converted_qty = $request->qty[$key] * $lims_sale_unit_data->operation_value;
                        } elseif ($lims_sale_unit_data->operator == '/') {
                            $converted_qty = $request->qty[$key] / $lims_sale_unit_data->operation_value;
                        } else {
                            $converted_qty = $request->qty[$key];
                        }
                    } else {
                        // fallback if unit not found
                        $converted_qty = $qty[$i];
                    }
                    $ProductSale = new ProductSale();
                    $ProductSale->reference_no          = $reference_no;
                    $ProductSale->sale_id               = $Sale->id;
                    $ProductSale->product_id            = $request->product_id[$key];
                    $ProductSale->qty                   = $converted_qty;
                    $ProductSale->sale_unit_id          = $request->unit_id[$key];
                    $ProductSale->warehouse_id          = $request->warehouse_id;
                    $ProductSale->net_unit_price_orig   = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key])); 
                    $ProductSale->net_unit_price        = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key])); 
                    $ProductSale->total                 = $request->qty[$key] * preg_replace('/[ ,]+/', '', trim($request->unit_price[$key])); 
                    $ProductSale->branch_id             = Auth::user()->branch_id;
                    $ProductSale->save();

                    $ProductWarehouse = new ProductWarehouse();
                    $ProductWarehouse->product_id       = $request->product_id[$key];
                    $ProductWarehouse->warehouse_id     = $request->warehouse_id;
                    $ProductWarehouse->qty_out          = $request->qty[$key];
                    $ProductWarehouse->unit_out         = $request->unit_id[$key];
                    $ProductWarehouse->price_out        = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key])); 
                    $ProductWarehouse->branch_id        = Auth::user()->branch_id;
                    $ProductWarehouse->sale_date        = date("Y-m-d",strtotime($request->sale_date));
                    $ProductWarehouse->created_at       = now();
                    $ProductWarehouse->updated_at       = now();
                    $ProductWarehouse->sale_id          = $Sale->id;
                    $ProductWarehouse->client_id        = $request->customer_id;
                    $ProductWarehouse->transaction_date = now();
                    $ProductWarehouse->save();
                }
                

                //add delivery
                // $getDeliveryID = DB::table('zone')
                //     ->leftJoin("zone_type","zone_type.id","zone.zone_type_id")
                //     ->where('zone.id', $request->zone_id)->first(); 
            
                $client = Client::find($request->customer_id);
                $delivery = new Delivery();
                $delivery->delivery_number = 'KMR' .Auth::user()->branch_id.sprintf("%04d", getMaxDNID(Auth::user()->branch_id));
                
                // if (!empty($request->delivery_officer_id)) {
                //     $delivery->delivery_officer_id = $request->delivery_officer_id[$key];
                // } else {
                //     $delivery->delivery_officer_id = $getDeliveryID?->driver_id ?? 0;
                // }
                $delivery->delivery_officer_id      = $request->delivery_officer_id ?? 0;
                $delivery->delivery_product_id      = 1;
                $delivery->client_id                = $request->customer_id;
                $delivery->pickup_by_id             = null;
                $delivery->sale_id                  = $Sale->id;
                $delivery->zone_id                  = $request->zone_id;
                $delivery->destination_phone        = $request->phone_receive;
                $delivery->currency_id              = 1;
                $delivery->service_fee_type         = $request->service_fee_type_shop ?? $request->service_fee_type_client;
                $delivery->notes                    = $request->notes;
                $delivery->branch_id                = $client->branch_id;
                $delivery->date                     = date("Y-m-d",strtotime($request->sale_date));
                $delivery->fund_id                  = 1;
                $delivery->auto_num                 = get_delivery_num(Auth::user()->branch_id);
                $delivery->cycle                    = 1;
                $delivery->created_by_id            = Auth::id();
                $delivery->service_fee              = $request->service_fee ?? 0;
                $delivery->service_feekhr           = $request->service_feekhr ?? 0;
                $delivery->service_feecar           = $request->service_feecar ?? 0;
                $delivery->service_feecar_khr       = $request->service_feecar_khr ?? 0;
                $delivery->cod_usd                  = $request->cash_receive_usd ?? 0;
                $delivery->cod_khr                  = $request->cash_receive ?? 0;
                $delivery->submitted_on_date        = date("Y-m-d");
                $delivery->update_status_date       = date("Y-m-d");
                $delivery->submitted_by_user_id     = Auth::id();
                $delivery->status                   = 'Dispatch';
                if($request->currency_id==1){
                $delivery->decimals            = 2;
                }else{
                $delivery->decimals            = 2;
                }
                $delivery->dispatch_by_id = Auth::id();
                $delivery->save();

                
              
                
                $total_amount = $request->cash_receive_usd + ($request->cash_receive / 4000 )  ?? 0;
                $amount_usd = $request->cash_receive_usd;
                $amount_khr = $request->cash_receive;

                $loan_transaction = new DeliveryTransaction();
                $loan_transaction->created_by_id        = Auth::id();
                $loan_transaction->delivery_id          = $delivery->id;
                $loan_transaction->branch_id            = $delivery->branch_id;
                $loan_transaction->payment_detail_id    = null;
                $loan_transaction->name                 = trans_choice('loan::general.dispatch', 1);
                $loan_transaction->delivery_transaction_type_id = 3;
                $loan_transaction->date                 = $delivery->date;
                $loan_transaction->client_id            = $request->client_id;
                $loan_transaction->service_fee          = $request->service_fee ?? 0;
                $loan_transaction->service_feekhr       = $request->service_feekhr ?? 0;
                $loan_transaction->service_feecar       = $request->service_feecar ?? 0;
                $loan_transaction->service_feecar_khr   = $request->service_feecar_khr ?? 0;
                $loan_transaction->created_on           = date("Y-m-d");
                $loan_transaction->amount_usd           = $amount_usd;
                $loan_transaction->amount_khr           = $amount_khr;
                $loan_transaction->amount               = $total_amount;
                $loan_transaction->debit                = $total_amount;
                $loan_transaction->save();

                if (!empty($request->delivery_officer_id)) {
                    $loan_transaction = new DeliveryTransaction();
                    $loan_transaction->created_by_id            = Auth::id();
                    $loan_transaction->delivery_id              = $delivery->id;
                    $loan_transaction->branch_id                = $delivery->branch_id;
                    $loan_transaction->driver_id                = $request->delivery_officer_id;

                    // if (!empty($request->delivery_officer_id)) {
                    //     $loan_transaction->driver_id = $request->delivery_officer_id;
                    // } elseif (!empty($getDeliveryID?->driver_id)) {
                    //     $loan_transaction->driver_id = $getDeliveryID->driver_id;
                    // } else {
                    //     $loan_transaction->driver_id = 0;
                    // }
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
                    $loan_transaction->pickup_id                = null;
                    $loan_transaction->service_fee              = $request->service_fee ?? 0;
                    $loan_transaction->service_feekhr           = $request->service_feekhr ?? 0;
                    $loan_transaction->service_feecar           = $request->service_feecar ?? 0;
                    $loan_transaction->service_feecar_khr       = $request->service_feecar_khr ?? 0;
                    $loan_transaction->save();
                    // update status
                    $delivery->update_status_date               = date("Y-m-d");
                    $delivery->status                           = 'Delivery';
                    $delivery->save();
                }
            return redirect('delivery/saleList')->with('success', 'Sale added successfully!');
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
        $unit_list  = Unit::selectRaw('unit_name as name,id,client_id')->get();
        $payment_status = PaymentStatus::selectRaw("concat(id,'-',name) as name,id")->get();
        $pay_mentMethods = PaymentMethod::selectRaw("concat(id,'-',name) as name,id")->get();
        $customerList = Client::selectRaw("concat(id,'-',first_name) as names,id,service_fee")
                ->whereIn('id', function($query) {
                    $query->select('client_id')
                        ->from('products');
                })
                ->where('flag','1')->get();
        $zone_list = Zone::selectRaw("concat(id,'-',zone_name_en) as name,id")->get();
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
         JavaScript::put([
            'branches'  => $branches,
            'warehouse' => $warehouse,
            'currencies'=> $currencies,
            'purchase_status'=> $purchase_status,
            'suppliers'=>$suppliers,
            'taxes' => $taxes,
            'users' => $users,
            'unit_list'=> $unit_list,
            'payment_status'=>$payment_status,
            'product_list'=>$product_list,
            'pay_mentMethods'=>$pay_mentMethods,
            'customerList'=>$customerList,
            'zone_list'=>$zone_list
        ]);

        return theme_view('loan::inventory.sale.create', compact('users','currencies','zone_list','customerList','pay_mentMethods','payment_status','branches','unit_list','taxes','product_list', 'suppliers','warehouse', 'purchase_status'));
    }

    

    // public function saleEdit(Request $request, $id)
    // {
    //     $Sale = Sale::find($id);
    //     if (!$Sale) {
    //         return redirect('inventory/saleList')->with('error', 'Sale not found.');
    //     }
    //     if ($request->isMethod('post')) {
    //         $validated = $request->validate([
    //             'warehouse_id'          => 'required|integer',
    //             'student_id'           => 'required|integer',
    //             'sale_date'         => 'required|date',
    //             'payment_status_id'     => 'required|integer',
    //             'qty.*'                 => 'required|numeric|min:0'
    //         ]);

    //         $documentPath = $request->file('document')
    //             ? $request->file('document')->store('documents', 'public')
    //             : null;
            
    //             $reference_no = "SO".Date("Y").sprintf("%'.04d", getSaleNum(Auth::user()->branch_id));
    //             $total_qty = 0;
    //             $total_discount = 0;
    //             $total_tax = 0;
    //             $total_cost = 0;
    //             foreach ($request->qty as $key=>$row) {
    //                 $total_qty = $total_qty+$request->qty[$key];
    //                 $total_tax = $request->tax ?? 0;
    //                 $subtotal = ($total_qty * $request->grand_total) - $total_discount + $total_tax;
    //                 $total_cost = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key]));
    //             }

             
    //             $Sale->auto_num               = getPurchaseNum(Auth::user()->branch_id);
    //             $Sale->reference_no           = $reference_no;
    //             $Sale->user_id                = Auth::user()->id;
    //             $Sale->warehouse_id           = $request->warehouse_id;
    //             $Sale->branch_id              = Auth::user()->branch_id;
    //             $Sale->customer_id            = $request->student_id;
    //             $Sale->total_qty              = $total_qty;
    //             $Sale->total_discount         = $total_discount;
    //             $Sale->total_tax              = $total_tax;
    //             $Sale->total_price            = $total_cost;
    //             $Sale->order_tax_rate         = $request->order_tax_rate;
    //             $Sale->order_tax              = $request->order_tax;
    //             $Sale->order_discount         = $request->order_discount;
    //             $Sale->sale_date              = date("Y-m-d",strtotime($request->sale_date));
    //             $Sale->shipping_cost          = $request->shipping_cost;
    //             $Sale->grand_total            = preg_replace('/[ ,]+/', '', trim($request->cash_paid));
    //             $Sale->paid_amount            = preg_replace('/[ ,]+/', '', trim($request->cash_receive));
    //             $Sale->sale_status            = $request->purchase_status_id;
    //             $Sale->payment_status         = $request->payment_status_id;
    //             $Sale->sale_note              = $request->note;
    //             $Sale->pay_mentMethod_id      = $request->pay_mentMethod_id;
                
    //             $Sale->Year                   = Date("Y");
    //             $Sale->created_at             = now();
    //             $Sale->updated_at             = now();
    //             $Sale->save();
                
    //             ProductSale::where('sale_id', $Sale->id)->delete();
    //             ProductWarehouse::where('sale_id', $Sale->id)->delete();

    //             foreach ($request->qty as $key=>$row) {
                    
    //                 $ProductSale = new ProductSale();
    //                 $ProductSale->reference_no          = $reference_no;
    //                 $ProductSale->sale_id               = $Sale->id;
    //                 $ProductSale->product_id            = $request->product_id[$key];
    //                 $ProductSale->qty                   = $request->qty[$key];
    //                 $ProductSale->sale_unit_id          = $request->unit_id[$key];
    //                 $ProductSale->warehouse_id          = $request->warehouse_id;
    //                 $ProductSale->net_unit_price_orig   = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key])); 
    //                 $ProductSale->net_unit_price        = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key])); 
    //                 $ProductSale->total                 = $request->qty[$key] * preg_replace('/[ ,]+/', '', trim($request->unit_price[$key])); 
    //                 $ProductSale->branch_id             = Auth::user()->branch_id;
    //                 $ProductSale->save();

    //                 $ProductWarehouse = new ProductWarehouse();
    //                 $ProductWarehouse->product_id       = $request->product_id[$key];
    //                 $ProductWarehouse->warehouse_id     = $request->warehouse_id;
    //                 $ProductWarehouse->qty_out          = $request->qty[$key];
    //                 $ProductWarehouse->price_out        = preg_replace('/[ ,]+/', '', trim($request->unit_price[$key])); 
    //                 $ProductWarehouse->branch_id        = Auth::user()->branch_id;
    //                 $ProductWarehouse->sale_date        = date("Y-m-d",strtotime($request->sale_date));
    //                 $ProductWarehouse->created_at       = now();
    //                 $ProductWarehouse->updated_at       = now();
    //                 $ProductWarehouse->sale_id          = $Sale->id;
    //                 $ProductWarehouse->transaction_date = now();
    //                 $ProductWarehouse->save();
    //             }
            

    //         return redirect('inventory/saleList')->with('success', 'Sale added successfully!');
    //     }

    //     $search = $request->input('search');
    //     $allowedPerPage = [10, 20, 50, 100];
    //     $perPage = (int) $request->input('per_page', 10);
    //     if (!in_array($perPage, $allowedPerPage)) {
    //         $perPage = 10;
    //     }

    //     $query = DB::table('sales')
    //         ->join('branches', 'branches.id', '=', 'sales.branch_id')
            
           
    //         ->select(
    //             'sales.id',
    //             'branches.name as branch_name',

    //         );

    //     if (!empty($search)) {
    //         $query->where(function ($q) use ($search) {
    //             $q->where('product_name', 'like', "%$search%")
    //                 ->orWhere('expiry_date', 'like', "%$search%");
    //         });
    //     }

    //     $products = $query->paginate($perPage)->appends($request->all());

    //     $branches = Branch::where('active', 1)->get();
    //     $suppliers = DB::table('suppliers')->get();
    //     $purchase_status = DB::table('purchase_status')->get();
    //     $warehouse = Warehouse::where('branch_id',Auth::user()->branch_id)->get();
    //     $taxes      = DB::table('taxes')->get();
    //     $product_list = Product::join('units','units.id','products.sale_unit_id')
    //                     ->selectRaw("concat(code,'-',name) as name,products.id,units.unit_name,products.*")
    //                     ->where('branch_id',Auth::user()->branch_id)->get();
    //     $unit_list  = Unit::selectRaw('unit_name as name,id')->get();
    //     $payment_status = PaymentStatus::selectRaw("concat(id,'-',name) as name,id")->get();
    //     $pay_mentMethods = PaymentMethod::selectRaw("concat(id,'-',name) as name,id")->get();
    //     $student = Student::selectRaw("concat(id,'-',firstname) as name,id")->where('is_active','yes')->get();

    //     $product_sale = ProductSale::
    //      join("products","products.id","product_sales.product_id")
    //      ->selectRaw('product_id as id,products.code,products.name,product_sales.sale_unit_id as unit_id,FORMAT(product_sales.net_unit_price,2) as unit_price,0 as discount,product_sales.tax as tax,product_sales.total as subtotal,product_sales.qty')
    //      ->where('sale_id',$Sale->id)->get();

    //      JavaScript::put([
    //         'branches' => $branches,
    //         'warehouse' => $warehouse,
    //         'purchase_status'=> $purchase_status,
    //         'suppliers'=>$suppliers,
    //         'taxes' => $taxes,
    //         'unit_list'=> $unit_list,
    //         'payment_status'=>$payment_status,
    //         'product_list'=>$product_list,
    //         'pay_mentMethods'=>$pay_mentMethods,
    //         'student'=>$student,
    //         'product_sale'=>$product_sale
    //     ]);

    //     return theme_view('loan::inventory.sale.edit', compact('product_sale','student','Sale','pay_mentMethods','payment_status','branches','unit_list','taxes','product_list', 'suppliers','warehouse', 'purchase_status'));
        
    // }

     public function saleEdit(Request $request,$id){
       
  
        $Sale = Sale::find($id);
        if (!$Sale) {
            return redirect('inventory/saleList')->with('error', 'Sale not found.');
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
                $delivery->service_fee          = $request->service_fee ?? 0;
                $delivery->service_feekhr       = $request->service_feekhr ?? 0;
                $delivery->service_feecar       = $request->service_feecar ?? 0;
                $delivery->service_feecar_khr   = $request->service_feecar_khr ?? 0;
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
                $total_amount = (preg_replace('/[ ,]+/', '', trim($request->cod_amount)) ?? 0) + (preg_replace('/[ ,]+/', '', trim($request->cod_amount_khr ?? 0)) / 4000);
                $loan_transaction = DeliveryTransaction::where('delivery_id', $delivery->id)
                    ->where('delivery_transaction_type_id', 3)
                    ->first() ?? new DeliveryTransaction();
                $loan_transaction->created_by_id        = Auth::id();
                $loan_transaction->delivery_id          = $delivery->id;
                $loan_transaction->branch_id            = $delivery->branch_id;
                $loan_transaction->client_id            = $client->id;
               if (!empty($request->delivery_officer_id)) {
                    $delivery->delivery_officer_id = $request->delivery_officer_id;
                } else {
                    $delivery->delivery_officer_id = $getDeliveryID?->driver_id ?? 0;
                }
                $delivery->save();
                $loan_transaction->name                 = trans_choice('loan::general.dispatch', 1);
                $loan_transaction->delivery_transaction_type_id = 3;
                $loan_transaction->date                 = $delivery->date;
                $loan_transaction->created_on           = date("Y-m-d");
                $loan_transaction->amount               = $total_amount;
                $loan_transaction->debit                = $total_amount;
                $loan_transaction->amount_usd           = $request->cod_amount;
                $loan_transaction->amount_khr           = $request->cod_amount_khr;
                $loan_transaction->service_fee          = $delivery->service_fee;
                $loan_transaction->service_feekhr       = $delivery->service_feekhr;
                $loan_transaction->service_feecar       = $delivery->service_feecar;
                $loan_transaction->service_feecar_khr   = $delivery->service_feecar_khr;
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
            return redirect('delivery/saleList')->with('success', 'Sale added successfully!');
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
    

        return theme_view('loan::inventory.sale.edit', compact('zones','clients','users','delivery','currencies','product_sale','Sale','pay_mentMethods','payment_status','branches','unit_list','taxes','product_list', 'suppliers','warehouse', 'purchase_status'));
    }
    public function saleDelete($id)
    {
        DB::table('sales')->where('id', $id)->delete();
        DB::table('product_warehouse')->where('sale_id', $id)->delete();
        DB::table('product_sales')->where('sale_id', $id)->delete();
        DB::table('delivery')
            ->where('sale_id', $id)
            ->update([
                'status' => 'Deleted',
                'update_status_date' => date('Y-m-d') 
            ]);
    return redirect()->back()->with('success', 'Sale deleted successfully!');
}

 
}
