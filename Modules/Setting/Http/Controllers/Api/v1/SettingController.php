<?php

namespace Modules\Setting\Http\Controllers\Api\v1;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Laracasts\Flash\Flash;
use Modules\Setting\Entities\ExchangeRate;
use Modules\Setting\Entities\Setting;
use Nwidart\Modules\Facades\Module;

class SettingController extends Controller
{
    /**
     * SettingController constructor.
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    //     $this->middleware(['permission:setting.setting.index'])->only(['index','show']);
    //     $this->middleware(['permission:setting.setting.create'])->only(['create','store']);
    //     $this->middleware(['permission:setting.setting.edit'])->only(['edit','update']);
    //     $this->middleware(['permission:setting.setting.destroy'])->only(['destroy']);

    // }
    public function organisation()
    {
        $data = [];
        $modules = Module::collections();
        foreach ($modules as $module) {
            if (file_exists(Module::getPath($module).'/'.$module.'/Settings/SettingsLinks.php')) {
                $class = '\\Modules\\'.$module.'\\Settings\\SettingsLinks';
                $class = new $class($data);
                $data[] = $class->get_links();

            }
        }

        return theme_view('setting::setting.organisation', compact('data'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $data = Setting::get();

        return theme_view('setting::setting.index', compact('data'));
    }

    public function general()
    {

        $data = Setting::where('category', 'general')->where('displayed', 1)
            ->where('setting_key', 'core.company_name_eng')->first();
        $data_kh = Setting::where('category', 'general')->where('displayed', 1)
            ->where('setting_key', 'core.company_name')->first();
        $data_info = Setting::where('category', 'general')->where('displayed', 1)
            ->where('setting_key', 'core.company_email')->first();
        $data_addree = Setting::where('category', 'general')->where('displayed', 1)
            ->where('setting_key', 'core.company_address')->first();

        $response = [
            'success' => true,
            'statusCode' => 200,
            'message' => 'Successfully Login',
            'data' => [
                'name_en' => $data->setting_value,
                'name_kh' => $data_kh->setting_value,
                'email' => $data_info->setting_value,
                'address' => $data_addree->setting_value,
            ],

        ];

        return response()->json($response);

    }

    public function email()
    {
        $data = Setting::where('category', 'email')->where('displayed', 1)->get();

        return theme_view('setting::setting.email', compact('data'));
    }

    public function sms()
    {
        $data = Setting::where('category', 'sms')->where('displayed', 1)->get();

        return theme_view('setting::setting.sms', compact('data'));
    }

    public function system()
    {
        $data = Setting::where('category', 'system')->where('displayed', 1)->get();

        return theme_view('setting::setting.system', compact('data'));
    }

    public function other()
    {
        $data = Setting::where('category', 'other')->where('displayed', 1)->get();

        return theme_view('setting::setting.other', compact('data'));
    }

    public function system_update()
    {
        $data = Setting::where('category', 'update')->where('displayed', 1)->get();

        return theme_view('setting::setting.update', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request)
    {

        foreach (Setting::where('category', $request->category)->where('displayed', 1)->get() as $key) {
            $field = 'field_'.$key->id;
            if ($key->rules) {
                $rules = [$field => $key->rules];
                $request->validate($rules, [], [$field => $key->name]);
            }
            $key->setting_value = $request->$field;
            if ($key->type == 'file') {
                if ($request->hasFile($field)) {

                    $file_name = $request->file($field)->getClientOriginalName();
                    $request->file($field)->move(public_path('uploads'), $file_name);
                    // $file->move(public_path($folder), $imageName);
                    $key->setting_value = basename($file_name);
                }
            }
            $key->save();
        }
        activity()->log('Update Settings');
        Flash::success(trans_choice('core::general.successfully_saved', 1));

        return redirect()->back();
    }

    /**Add module exchange rate */
    public function exchangerate()
    {
        $data = ExchangeRate::join('users', 'users.id', 'exchange_rate_history.created_by_id')
            ->orderBy('rate_date', 'DESC')
            ->get();

        return theme_view('setting::setting.exchangerate', compact('data'));
    }

    /**Stock module exchange rate */
    public function exchangerate_store(Request $request)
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
        $penalty_update = DB::select("
        UPDATE loan_repayment_schedules 
SET loan_repayment_schedules.penalties = 4000 * GetAgeOfLoanBR('".date('Y-m-d', strtotime($request->rate_date))."',loan_repayment_schedules.loan_id,0)
   WHERE loan_repayment_schedules.due_date=GetMaxDueDate(loan_repayment_schedules.loan_id,'".date('Y-m-d', strtotime($request->rate_date))."')
        AND loan_repayment_schedules.total_due>0 AND  GetAgeOfLoanBR('".date('Y-m-d', strtotime($request->rate_date))."',loan_repayment_schedules.loan_id,0)>0
        and loan_repayment_schedules.`branch_id`='".Auth::user()->branch_id."'
    ");
        activity()->log('create exchangerate Settings');
        Flash::success(trans_choice('core::general.successfully_saved', 1));

        return redirect('/');
    }
}
