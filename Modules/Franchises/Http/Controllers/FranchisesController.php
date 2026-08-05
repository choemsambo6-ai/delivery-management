<?php

namespace Modules\Franchises\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\CustomField\Entities\CustomField;
use Modules\Franchises\Entities\Franchises;

class FranchisesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        if (Auth::user()->is_allow_full == 1) {
            $data = Franchises::where('active', 1)
                ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                    $query->orderBy($orderBy, $orderByDir);
                })
                ->when($search, function (Builder $query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                })
                ->paginate($perPage)
                ->appends($request->input());
        } else {
            $data = Franchises::where('id', Auth::user()->franchises_id)
                ->where('active', 1)
                ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                    $query->orderBy($orderBy, $orderByDir);
                })
                ->when($search, function (Builder $query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                })
                ->paginate($perPage)
                ->appends($request->input());
        }

        return theme_view('franchises::franchises.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $custom_fields = CustomField::where('category', 'add_branch')->where('active', 1)->get();

        return theme_view('franchises::franchises.create', compact('custom_fields'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'active' => ['required'],
        ]);
        $franchises = new Franchises;
        $franchises->name_kh = $request->name_kh;
        $franchises->name = $request->name;
        $franchises->brshort = $request->brshort;
        $franchises->brcode = $request->brcode;
        $franchises->open_date = $request->open_date;
        $franchises->active = $request->active;
        $franchises->notes = $request->notes;
        $franchises->branch_number = $request->branch_number;
        $franchises->address = $request->address;
        $franchises->save();
        custom_fields_save_form('add_franchises', $request, $franchises->id);
        activity()->on($franchises)
            ->withProperties(['id' => $franchises->id])
            ->log('Create franchises');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('franchises');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $franchises = Franchises::with('users')->find($id);
        $custom_fields = CustomField::where('category', 'add_franchises')->where('active', 1)->get();

        return theme_view('franchises::franchises.show', compact('franchises', 'custom_fields'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $franchises = Franchises::find($id);
        $custom_fields = CustomField::where('category', 'add_franchises')->where('active', 1)->get();

        return theme_view('franchises::franchises.edit', compact('franchises', 'custom_fields'));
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
            'name' => ['required'],
            'active' => ['required'],
        ]);
        $franchises = Franchises::find($id);
        $franchises->name = $request->name;
        $franchises->name_kh = $request->name_kh;
        $franchises->open_date = $request->open_date;
        $franchises->active = $request->active;
        $franchises->notes = $request->notes;
        $franchises->brshort = $request->brshort;
        $franchises->brcode = $request->brcode;
        $franchises->address = $request->address;
        $franchises->branch_number = $request->branch_number;
        $franchises->save();
        custom_fields_save_form('add_franchises', $request, $franchises->id);
        activity()->on($franchises)
            ->withProperties(['id' => $franchises->id])
            ->log('Update franchises');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('franchises');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $franchises = Franchises::find($id);
        if ($franchises->is_system == 1) {
            \flash(trans_choice('core::general.cannot_delete_system_branch', 1))->error()->important();

            return redirect()->back();
        }
        $franchises->active = 0;
        $franchises->update();
        activity()->on($franchises)
            ->withProperties(['id' => $franchises->id])
            ->log('Delete Franchises');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }
}
