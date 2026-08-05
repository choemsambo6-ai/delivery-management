<?php

namespace Modules\Accounting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Accounting\Entities\Supplier;
use Modules\Branch\Entities\Branch;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $data = Supplier::Join('branches', 'branches.id', 'supplier.branch_id')
            ->selectRaw('supplier.full_name,supplier.description,branches.name_kh as branches,supplier.id,supplier.status,supplier.phone')
            ->where('status', 1)
            ->paginate($perPage)->appends($request->input());

        return theme_view('accounting::supplier.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $branches = Branch::where('id', Auth::user()->branch_id)->get();

        return theme_view('accounting::supplier.create', compact('branches'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => ['required'],
        ]);
        $supplier = new Supplier;
        $supplier->full_name = $request->full_name;
        $supplier->phone = $request->phone;
        $supplier->type = $request->type;
        $supplier->contract_date = $request->contract_date;
        $supplier->contract_end = $request->contract_end;
        $supplier->description = $request->description;
        $supplier->branch_id = $request->branch_id;
        $supplier->save();

        custom_fields_save_form('add_supplier', $request, $supplier->id);
        activity()->on($supplier)
            ->withProperties(['id' => $supplier->id])
            ->log('Create Supplier');
        // if client, add client to database
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/supplier');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id) {}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $supplier = Supplier::find($id);
        $branches = Branch::where('id', Auth::user()->branch_id)->get();

        return theme_view('accounting::supplier.edit', compact('branches', 'supplier'));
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
            'full_name' => ['required'],
            'branch_id' => ['required'],
        ]);
        $supplier = Supplier::find($id);
        $supplier->full_name = $request->full_name;
        $supplier->phone = $request->phone;
        $supplier->type = $request->type;
        $supplier->contract_date = $request->contract_date;
        $supplier->contract_end = $request->contract_end;
        $supplier->description = $request->description;
        $supplier->branch_id = $request->branch_id;
        $supplier->save();
        custom_fields_save_form('add_supplier', $request, $supplier->id);
        activity()->on($supplier)
            ->withProperties(['id' => $supplier->id])
            ->log('Update Supplier');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/supplier');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $supplier = Supplier::find($id);
        if ($supplier->id == Auth::id()) {
            \flash(trans_choice('core::general.You cannot inactive your account', 1))->error()->important();

            return redirect()->back();
        }
        $supplier->status = '0';
        $supplier->save();
        activity()->on($supplier)
            ->withProperties(['id' => $supplier->id])
            ->log('inactive Supplier');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect('accounting/supplier');
    }
}
