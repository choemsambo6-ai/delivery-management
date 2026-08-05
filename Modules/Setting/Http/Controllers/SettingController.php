<?php

namespace Modules\Setting\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Laracasts\Flash\Flash;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Loan\Exports\LoanExport;
use Modules\Setting\Entities\ExchangeRate;
use Modules\Setting\Entities\Setting;
use Nwidart\Modules\Facades\Module;
use Modules\Branch\Entities\Branch;
use Modules\Delivery\Entities\BookingType;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Core\Entities\PaymentDetail;

class SettingController extends Controller
{
    /**
     * SettingController constructor.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(['permission:setting.setting.index'])->only(['index', 'show']);
        $this->middleware(['permission:setting.setting.create'])->only(['create', 'store']);
        $this->middleware(['permission:setting.setting.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:setting.setting.destroy'])->only(['destroy']);

    }

    public function organization()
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

        return theme_view('setting::setting.organization', compact('data'));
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
    public function bookingtype(Request $request){

        $branches =  Branch::all();
        $bookingtype = BookingType::where('branch_id',Auth::user()->branch_id)->get();
        return theme_view('setting::setting.bookingtype',compact('bookingtype','branches'));
    }
    public function StoreBookingType(Request $request){
      
        $booking = new BookingType();
        $booking->name      = $request->name;
        $booking->branch_id = $request->branch_id;
        $booking->date      = $request->date;
        $booking->created_by      = Auth::id();;
        $booking->save();
        activity()->log('Update Settings');
        Flash::success(trans_choice('core::general.successfully_saved', 1));

        return redirect()->back();
    }
    public function general()
    {

        $data = Setting::where('category', 'general')->where('displayed', 1)->get();

        return theme_view('setting::setting.general', compact('data'));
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
    public function exchangerate(Request $request)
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
        $ExchangeRate->begin_balance = $request->opening_balance;
        $ExchangeRate->is_open_day = 1;
        $ExchangeRate->save();
        $user = DB::select("
            update users set eod_enable=0 where branch_id='".Auth::user()->branch_id."'
        ");


            // Create Payment Detail
            $paymentDetail = PaymentDetail::create([
                'created_by_id' => Auth::id(),
                'payment_type_id' => 1,
                'transaction_type' => 'journal_manual_entry',
                'cheque_number' => '',
                'receipt' => '',
                'account_number' => '',
                'bank_name' => '',
                'routing_code' => '',
            ]);

            $transactionNumber = uniqid();

            // Create Debit Journal Entry
            JournalEntry::create([
                'created_by_id' => Auth::id(),
                'payment_detail_id' => $paymentDetail->id,
                'transaction_number' => $transactionNumber,
                'branch_id' => Auth::user()->branch_id,
                'currency_id' => 1,
                'chart_of_account_id' => 8,
                'transaction_type' => 'manual_entry',
                'date' => $request->rate_date,
                'debit' => $request->opening_balance,
                'manual_entry' => 1,
                'notes' => 'បើកប្រតិបត្ដិការថ្ងៃថ្មី',
            ]);

            // Create Credit Journal Entry
            JournalEntry::create([
                'created_by_id' => Auth::id(),
                'payment_detail_id' => $paymentDetail->id,
                'transaction_number' => $transactionNumber,
                'branch_id' => Auth::user()->branch_id,
                'currency_id' => 1,
                'chart_of_account_id' => 13,
                'transaction_type' => 'manual_entry',
                'date' => $request->rate_date,
                'credit' => $request->opening_balance,
                'manual_entry' => 1,
                'notes' => 'បើកប្រតិបត្ដិការថ្ងៃថ្មី',
            ]);



        activity()->log('create exchangerate Settings');
        Flash::success(trans_choice('core::general.successfully_saved', 1));

        return redirect('/');
    }

    public function holidaylist(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $status = $request->status;
        if (! empty($request->year_id)) {
            $year = $request->year_id;
        } else {
            $year = date('Y');
        }
        $yearselect = DB::table('calendar')->whereBetween('YearNumber', ['2024', $year + 2])->groupBy('YearNumber')->get();
        $yearstart = ''.$year.'-01-01';
        $yearend = ''.$year.'-12-31';

        $query = DB::table('calendar1')
            ->whereBetween('calendar1.Workdate', [$yearstart, $yearend])
            ->where('calendar1.HolidayTF', 'T')
            ->where('calendar1.DateType', '0')
            ->where('calendar1.WeekEndTF', 'T')
            ->selectRaw('calendar1.Workdate,
        calendar1.name ')
            ->orderBy('calendar1.Workdate', 'asc');
        $data = $query->paginate($perPage)->appends($request->input());

        return theme_view('setting::holiday.index', compact('data', 'yearselect', 'year'));
    }

    public function holidayexcel(Request $request)
    {
        if (! empty($request->year_id)) {
            $year = $request->year_id;
        } else {
            $year = date('Y');
        }
        $yearselect = DB::table('calendar')->whereBetween('YearNumber', ['2024', $year + 2])->groupBy('YearNumber')->get();
        $yearstart = ''.$year.'-01-01';
        $yearend = ''.$year.'-12-31';

        $data = DB::table('calendar1')
            ->whereBetween('calendar1.Workdate', [$yearstart, $yearend])
            ->where('calendar1.HolidayTF', 'T')
            ->where('calendar1.DateType', '0')
            ->where('calendar1.WeekEndTF', 'T')
            ->selectRaw('calendar1.Workdate,
        calendar1.name ')
            ->orderBy('calendar1.Workdate', 'asc')->get();
        $view = theme_view('setting::holiday.excel',
            compact('data', 'yearselect', 'year'));

        return Excel::download(new LoanExport($view), trans_choice('Calendar-holiday-', 1).'('.$year.').xls');

    }

    public function holidaystore(Request $request)
    {

        $checkday = DB::table('calendar1')
            ->where('Workdate', $request->date)
            ->where('HolidayTF', 'T')
            ->where('WeekEndTF', 'T')
            ->where('DateType', 0)
            ->count();
        if ($checkday > 0) {
            \flash(trans_choice('ថ្ងៃ '.$request->date.' បានកំណត់រួចហើយ', 1))->warning()->important();

            return redirect('setting/holiday');
        } else {
            DB::table('calendar1')->where(['Workdate' => $request->date])
                ->update(['name' => $request->name, 'HolidayTF' => 'T', 'WeekEndTF' => 'T', 'DateType' => 0]);
            activity()->log('Set Holiday '.$request->date.'');
            Flash::success(trans_choice('core::general.successfully_saved', 1));

            return redirect('setting/holiday');

        }

    }

    public function holidayedit(Request $request, $date)
    {

        DB::table('calendar1')->where(['Workdate' => $date])
            ->update(['HolidayTF' => 'F', 'WeekEndTF' => 'F', 'DateType' => 1]);
        activity()->log('Set Holiday '.$date.'');
        Flash::success(trans_choice('core::general.successfully_saved', 1));

        return redirect('setting/holiday');
    }

    public function checkerror(Request $request)
    {

        $date = $request->start_date;
        if (! empty($request->start_date)) {
            $typeErrod = $request->check_value;

            if ($typeErrod == 'repayment') {
                $data = DB::select('CALL check_tb(?, ?)', [$date, Auth::user()->branch_id]);

                return theme_view('setting::checkerror.index', compact('data', 'date', 'typeErrod'));
            } elseif ($typeErrod == 'account') {
                $data = DB::select('CALL check_tb_miss_tran(?, ?)', [Auth::user()->branch_id, $date]);

                return theme_view('setting::checkerror.index', compact('data', 'date', 'typeErrod'));
            } else {
                $teller = DB::select("
                                    SELECT 
                                       j.`reference` AS loan_id,
                                        CONCAT(c.first_name,' ',c.last_name) AS client_name,
                                        IFNULL(GetRepaymentIntBalance(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS IntTran,
                                        IFNULL(GetRepaymentFeeCollection(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS FeeTran,
                                        IFNULL(GetRepaymentPrincipal(j.reference,c.id,DATE_FORMAT(j.date,'%Y-%m-%d')),0) AS PrincipalTran
                                    FROM `journal_entries` j
                                    INNER JOIN clients c ON c.id = j.client_id
                                    WHERE 
                                    j.transaction_type='Repayment' 
                                    AND DATE_FORMAT(j.date,'%Y-%m-%d') ='".$date."'
                                    AND j.currency_id = '2' AND j.reversed=0
                                    AND j.branch_id='".Auth::user()->branch_id."'
                                    AND j.reversed=0
                                    GROUP BY j.reference");

                return theme_view('setting::checkerror.index', compact('date', 'typeErrod', 'teller'));
            }

        } else {
            return theme_view('setting::checkerror.index', compact('date'));
        }
    }
}
