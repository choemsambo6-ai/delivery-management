<?php

namespace Modules\Payroll\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laracasts\Flash\Flash;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\User\Entities\User;
use Yajra\DataTables\Facades\DataTables;
use Modules\Payroll\Entities\EmployeeModel;
use Modules\Payroll\Entities\PositionModel;


use App;
use PDF;
use Carbon\Carbon;

class PositionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:payroll.payroll.index'])->only(['index', 'show', 'get_payroll']);
        $this->middleware(['permission:payroll.payroll.create'])->only(['create', 'store']);
        $this->middleware(['permission:payroll.payroll.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:payroll.payroll.destroy'])->only(['destroy']);

    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $data = PositionModel::when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('name_en', 'like', "%$search%")
                      ->orWhere('name_kh', 'like', "%$search%");
            })
            ->selectRaw("id,name_en,name_kh")
            ->groupBy('id')
            ->where('active',1)
            ->paginate($perPage)
            ->appends($request->input());
        return theme_view('payroll::position.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return theme_view('payroll::position.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $request ->validate([
            'position_en'   => 'request',
            'position_kh'   => 'request',
        ]);
        $position = new PositionModel();
        $position-> name_en            = $request->name_en;
        $position-> name_kh          = $request->name_kh;
        $position->active               = 1;
        $position->save();
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return back();
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('payroll::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $position       = PositionModel::where('id',$id)->first();
        return theme_view('payroll::position.edit',compact('position'));

    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $request ->validate([
            'position_en'   => 'request',
            'position_kh'   => 'request',
        ]);
        $position = PositionModel::where('id',$id)->first();
        $position-> name_en            = $request->name_en;
        $position-> name_kh          = $request->name_kh;
        $position->active               = 1;
        $position->save();
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $em = PositionModel::where('id',$id)->first();
        $em->active = 0;
        $em->save();
        \flash(trans_choice("core::general.successfully_deleted", 1))->success()->important();
        return redirect()->back();
    }
}
