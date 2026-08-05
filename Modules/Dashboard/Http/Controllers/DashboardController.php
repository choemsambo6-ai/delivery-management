<?php

namespace Modules\Dashboard\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laracasts\Flash\Flash;
use Modules\Dashboard\Entities\Widget;
use Nwidart\Modules\Facades\Module;
use Modules\User\Entities\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:dashboard.edit'])->only(['create', 'store_widget', 'edit', 'update', 'update_widget_positions']);
        $this->middleware(['permission:dashboard.destroy'])->only(['destroy']);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {

        $branch_id = Auth::user()->branch_id;
        if (! empty($request->end_date)) {
            $start_date = $request->end_date;
            $end_date = $request->end_date;

        } else {
            $start_date = '2025-01-01';
            $end_date = date('Y-m-d');
        }

          $user = User::with('roles')->where('users.status','active')->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn ($user) => $user->roles->whereIn('name', ['Delivery Officer'])->toArray()
            )->all();
            $users = [];
        $driverlist = DB::table('delivery')->selectRaw("
            (SELECT COUNT(*) FROM delivery  d  WHERE d.branch_id = $branch_id and d.status !='Deleted'
                AND DATE(d.update_status_date) BETWEEN '$start_date' AND '$end_date' ) as package_all,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status='Delivery'  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$start_date' AND '$end_date' ) as package_delivery,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status in('Completed','closed','inactive')  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$start_date' AND '$end_date' ) as package_success,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status in('Cancel', 'ReturnToStock')  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$start_date' AND '$end_date' ) as package_Cancel,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status in('ReturnToshop')  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$start_date' AND '$end_date' ) as package_return
        ")
            ->where('delivery.branch_id', $branch_id)
            ->GroupBy('delivery.branch_id')
            ->first();

        $serviceFee = DB::table('delivery')->selectRaw('SUM(delivery.service_fee) as service_fee')
            ->where('delivery.branch_id', $branch_id)
            ->whereIn('delivery.status', ['Delivery', 'Completed', 'closed', 'inactive'])
            ->whereBetween(DB::raw('DATE(delivery.update_status_date)'), [$start_date, $end_date])->GroupBy('delivery.branch_id')
            ->first();

            $chartStartDate = Carbon::parse($end_date)->startOfMonth()->startOfDay()->toDateTimeString(); // YYYY-MM-01 00:00:00
            $chartEndDate   = Carbon::parse($end_date)->endOfMonth()->endOfDay()->toDateTimeString();   // YYYY-MM-31 23:59:59
            // ២. Query សម្រាប់ Driver
            $monthlyEarningsData = DB::table('delivery')
                ->join('users', 'delivery.delivery_officer_id', '=', 'users.id')
                ->selectRaw("
                    CONCAT_WS(' ', users.first_name, users.last_name) as driver_name, 
                    DATE_FORMAT(delivery.update_status_date, '%Y-%m') as month, 
                    SUM(delivery.service_fee) as total_earnings
                ")
                ->where('delivery.branch_id', $branch_id)
                ->whereIn('delivery.status', ['Completed', 'closed', 'inactive'])
                // 💡 ប្តូរមកប្រើ Date ពេញមួយខែសម្រាប់ Chart នៅត្រង់នេះ
                ->whereBetween('delivery.update_status_date', [$chartStartDate, $chartEndDate])
                ->groupBy(
                    'delivery.delivery_officer_id', 
                    DB::raw("CONCAT_WS(' ', users.first_name, users.last_name)"), 
                    DB::raw("DATE_FORMAT(delivery.update_status_date, '%Y-%m')")
                )
                ->orderBy('month', 'asc')
                ->get();
              

            $chartLabels = $monthlyEarningsData->map(function($row) {
                return $row->driver_name . ' (' . $row->month . ')';
            })->toArray(); 

            $chartDatadriver = $monthlyEarningsData->pluck('total_earnings')->toArray();


            // ៣. Query សម្រាប់ Client
            $customerIncomeChart = DB::table('delivery')
                ->join('clients', 'delivery.client_id', '=', 'clients.id')
                ->selectRaw("
                    clients.first_name as client_name, 
                    DATE_FORMAT(delivery.update_status_date, '%Y-%m') as month, 
                    SUM(delivery.service_fee) as total_earnings
                ")
                ->where('delivery.branch_id', $branch_id)
                ->whereIn('delivery.status', ['Completed', 'closed', 'inactive'])
                // 💡 ប្តូរមកប្រើ Date ពេញមួយខែសម្រាប់ Chart ដូចគ្នា
                ->whereBetween('delivery.update_status_date', [$chartStartDate, $chartEndDate])
                ->groupBy(
                    'delivery.client_id', 
                    'clients.first_name', 
                    DB::raw("DATE_FORMAT(delivery.update_status_date, '%Y-%m')")
                )
                ->orderBy('month', 'asc')
                ->get();

            $chartLabelsClient = $customerIncomeChart->map(function($row) {
                return $row->client_name . ' (' . $row->month . ')';
            })->toArray(); 

            $chartDataclient = $customerIncomeChart->pluck('total_earnings')->toArray();
        $Amount = DB::table('delivery')->selectRaw('SUM(delivery.total_collection_amount_kh) as amount_khr, SUM(delivery.total_collection_amount_usd) as amount_usd')
            ->where('delivery.branch_id', $branch_id)
            ->whereIn('delivery.status', ['Completed', 'closed', 'inactive'])->GroupBy('delivery.branch_id')->first();

        return theme_view('dashboard::dashboard', compact('chartDataclient','chartLabelsClient','chartDatadriver','chartLabels','driverlist', 'serviceFee', 'Amount'));
    }

    public function getdashboard(Request $request)
    {

        $branch_id = Auth::user()->branch_id;
        if (! empty($request->end_date)) {
            $start_date = $request->end_date;
            $end_date = $request->end_date;

        } else {
            $start_date = '2025-01-01';
            $end_date = date('Y-m-d');
        }
        $driverlist = DB::table('delivery')->selectRaw("
            (SELECT COUNT(*) FROM delivery  d  WHERE d.branch_id = $branch_id and d.status !='Deleted'
                AND DATE(d.update_status_date) BETWEEN '$start_date' AND '$end_date' ) as package_all,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status='Delivery'  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$start_date' AND '$end_date' ) as package_delivery,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status in('Completed','closed','inactive')  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$start_date' AND '$end_date' ) as package_success,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status in('Cancel', 'ReturnToStock')  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$start_date' AND '$end_date' ) as package_Cancel,
            (SELECT COUNT(*) FROM delivery  d  WHERE  d.status in('ReturnToshop')  AND d.branch_id = $branch_id
                AND DATE(d.update_status_date) BETWEEN '$start_date' AND '$end_date' ) as package_return
        ")
            ->where('delivery.branch_id', $branch_id)
            ->GroupBy('delivery.branch_id')
            ->first();

        $serviceFee = DB::table('delivery')->selectRaw('SUM(delivery.service_fee) as service_fee')
            ->where('delivery.branch_id', $branch_id)
            ->whereIn('delivery.status', ['Delivery', 'Completed', 'closed', 'inactive'])
            ->whereBetween(DB::raw('DATE(delivery.update_status_date)'), [$start_date, $end_date])->GroupBy('delivery.branch_id')
            ->first();

        $amount = DB::table('delivery')->selectRaw('SUM(delivery.total_collection_amount_kh) as amount_khr, SUM(delivery.total_collection_amount_usd) as amount_usd')
            ->where('delivery.branch_id', $branch_id)
            ->whereBetween(DB::raw('DATE(delivery.update_status_date)'), [$start_date, $end_date])
            ->whereIn('delivery.status', ['Completed', 'closed', 'inactive'])->GroupBy('delivery.branch_id')->first();


         

// ១. កំណត់ថ្ងៃខែឱ្យចំទម្រង់ Datetime 00:00:00 ដល់ 23:59:59
// ប្រសិនបើ $end_date ជាថ្ងៃទី 2026-05-28 នោះ $chartStartDate និង $chartEndDate គឺរត់ពេញខែ ០៥ តែម្តង
$chartStartDate = Carbon::parse($end_date)->startOfMonth()->startOfDay()->toDateTimeString(); // 2026-05-01 00:00:00
$chartEndDate   = Carbon::parse($end_date)->endOfMonth()->endOfDay()->toDateTimeString();   // 2026-05-31 23:59:59

// ២. Query Driver (លឿនបំផុត)
$monthlyEarningsData = DB::table('delivery')
    ->join('users', 'delivery.delivery_officer_id', '=', 'users.id')
    ->selectRaw("
        CONCAT_WS(' ', users.first_name, users.last_name) as driver_name, 
        SUM(delivery.service_fee) as total_earnings
    ")
    ->where('delivery.branch_id', $branch_id)
    ->whereIn('delivery.status', ['Completed', 'closed', 'inactive'])
    // 💡 ប្រើលក្ខខណ្ឌនេះផ្ទាល់ គឺលឿនបំផុតព្រោះវាជិះលើ Index ចំៗ
    ->whereBetween('delivery.update_status_date', [$chartStartDate, $chartEndDate])
    ->groupBy('delivery.delivery_officer_id', 'users.first_name', 'users.last_name')
    ->get();

$chartLabels = $monthlyEarningsData->pluck('driver_name')->toArray();
$chartDatadriver = $monthlyEarningsData->map(function($row) { return (float) $row->total_earnings; })->toArray();


// ៣. Query Client (លឿនបំផុត)
$customerIncomeChart = DB::table('delivery')
    ->join('clients', 'delivery.client_id', '=', 'clients.id')
    ->selectRaw("
        clients.first_name as client_name, 
        SUM(delivery.service_fee) as total_earnings
    ")
    ->where('delivery.branch_id', $branch_id)
    ->whereIn('delivery.status', ['Completed', 'closed', 'inactive'])
    ->whereBetween('delivery.update_status_date', [$chartStartDate, $chartEndDate])
    ->groupBy('delivery.client_id', 'clients.first_name')
    ->get();

$chartLabelsClient = $customerIncomeChart->pluck('client_name')->toArray();
$chartDataclient = $customerIncomeChart->map(function($row) { return (float) $row->total_earnings; })->toArray();

       if ($request->ajax()) {
            return response()->json([
                'driverlist'        => $driverlist,
                'serviceFee'        => $serviceFee,
                'amount'            => $amount,
                'chartLabels'       => $chartLabels,
                'chartDatadriver'   => $chartDatadriver,  
                'chartLabelsClient' => $chartLabelsClient,
                'chartDataclient'   => $chartDataclient
            ]);
            }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return theme_view('dashboard::create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store_widget(Request $request)
    {
        $available_widgets = [];
        $modules = Module::allEnabled();
        foreach ($modules as $module) {
            if (file_exists(Module::getPath($module).'/'.$module.'/Config/widgets.php')) {
                foreach (config($module->getLowerName().'.widgets') as $key => $value) {
                    $available_widgets[$key] = $value;
                }
            }
        }
        $widgets = [];
        $user_widgets = Widget::where('user_id', Auth::id())->first();
        if (! empty($user_widgets)) {
            $widgets = json_decode($user_widgets->widgets, true);
            if (! array_key_exists($request->widget_id, $widgets)) {
                $widgets[$request->widget_id] = $available_widgets[$request->widget_id];
            }
            $user_widgets->widgets = json_encode($widgets);
            $user_widgets->save();

        } else {
            $widgets[$request->widget_id] = $available_widgets[$request->widget_id];
            $user_widgets = new Widget;
            $user_widgets->user_id = Auth::id();
            $user_widgets->widgets = json_encode($widgets);
            $user_widgets->save();
        }
        Flash::success(trans_choice('core::general.successfully_saved', 1));

        return redirect()->back();
    }

    public function update_widget_positions(Request $request)
    {

        $available_widgets = [];
        $modules = Module::allEnabled();
        foreach ($modules as $module) {
            if (file_exists(Module::getPath($module).'/'.$module.'/Config/widgets.php')) {
                foreach (config($module->getLowerName().'.widgets') as $key => $value) {
                    $available_widgets[$key] = $value;
                }
            }
        }
        $widgets = [];
        $user_widgets = Widget::where('user_id', Auth::id())->first();
        if (! empty($user_widgets)) {
            $widgets = json_decode($user_widgets->widgets, true);
            foreach ($request->input('widgets') as $widget) {
                if (! array_key_exists($widget['id'], $widgets)) {
                    $available_widgets[$widget['id']]['x'] = $widget['x'];
                    $available_widgets[$widget['id']]['y'] = $widget['y'];
                    $available_widgets[$widget['id']]['width'] = $widget['width'];
                    $available_widgets[$widget['id']]['height'] = $widget['height'];
                    $widgets[$widget['id']] = $available_widgets[$widget['id']];
                } else {
                    $widgets[$widget['id']]['x'] = $widget['x'];
                    $widgets[$widget['id']]['y'] = $widget['y'];
                    $widgets[$widget['id']]['width'] = $widget['width'];
                    $widgets[$widget['id']]['height'] = $widget['height'];
                }
            }
            $user_widgets->widgets = json_encode($widgets);
            $user_widgets->save();

        }

        return response()->json(['success' => 1, 'msg' => trans_choice('core::general.successfully_saved', 1)]);
    }

    public function remove_widget(Request $request)
    {

        $widgets = [];
        $user_widgets = Widget::where('user_id', Auth::id())->first();
        if (! empty($user_widgets)) {
            $widgets = json_decode($user_widgets->widgets, true);
            unset($widgets[$request->id]);
            $user_widgets->widgets = json_encode($widgets);
            $user_widgets->save();

        }

        return response()->json(['success' => 1, 'msg' => trans_choice('core::general.successfully_saved', 1)]);
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        return theme_view('dashboard::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        return theme_view('dashboard::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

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
}
