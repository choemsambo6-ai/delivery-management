<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Modules\Loan\Exports\LoanExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use JavaScript;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\Client;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function CustomerReport(Request $request)
    {
        $client_id = $request->client_id;
        $referance = $request->referance;
        $branches = Branch::where('id', 1)->orderBy('id', 'ASC')->get();

        return theme_view('delivery::delivery.report.report_customer', compact('branches', 'client_id', 'referance'));
    }

    public function CustomerReportDetail(Request $request)
    {
        $client_id = $request->client_id;
        $branches = Branch::where('id', 1)->orderBy('id', 'ASC')->get();

        return theme_view('delivery::delivery.report.report_customer_detail', compact('branches', 'client_id'));
    }

    public function report_payment_customer(Request $request)
    {

        $client_id = $request->client_id;
        $start_date = $request->input('start_date', date('Y-m-d'));
        $end_date = $request->input('end_date', date('Y-m-d'));
        
        $reference = $request->reference;
        $branches = Branch::where('id', 1)->orderBy('id', 'ASC')->get();
        $clients = Client::select(DB::raw("CONCAT(auto_num,'-',first_name,' ',last_name) as names"), 'id')->where('status', 'active')
            ->orderBy('id', 'desc')->get();

        $selected_client = $clients->where('id', $client_id)->first();
        $client_name = $selected_client ? $selected_client->names : 'All Clients';
        
        if ($request->download) {
            if ($request->type == 'pdf') {
                return theme_view('delivery::delivery.report.report_payment_customer_pdf', compact('reference', 'clients', 'branches', 'client_id', 'end_date', 'client_id'));
            }
                $view = theme_view('delivery::delivery.report.report_payment_customer_excel', compact('reference', 'clients', 'branches', 'client_id', 'end_date', 'client_id'));

            if ($request->type == 'excel_2007') {
              
                $filename = 'របាយការណ៍ដឹកជញ្ជូនរបស់_' . $client_name . '(' . $start_date . ' to ' . $end_date . ').xlsx';
                return Excel::download(new LoanExport($view), $filename);
            }
            if ($request->type == 'excel') {

                $filename = 'របាយការណ៍ដឹកជញ្ជូនរបស់_' . $client_name . '(' . $start_date . ' to ' . $end_date . ').xls';
                return Excel::download(new LoanExport($view), $filename);
            }
            if ($request->type == 'csv') {

                $filename = 'របាយការណ៍ដឹកជញ្ជូនរបស់_' . $client_name . '(' . $start_date . ' to ' . $end_date . ').xlsx';
                return Excel::download(new LoanExport($view), $filename);
            
            }
        }
        JavaScript::put([
            'branches' => $branches,
            'clients' => $clients,
        ]);

        return theme_view('delivery::delivery.report.report_payment_customer', compact('reference', 'clients', 'branches', 'client_id', 'end_date', 'client_id'));
    }

    public function report_customer_pickup(Request $request)
    {

        $client_id = $request->client_id;
        $branches = Branch::where('id', 1)->orderBy('id', 'ASC')->get();

        return theme_view('delivery::delivery.report.report_pickup_view', compact('branches', 'client_id'));
    }

    public function sendtotalagramCustomerpickup(Request $request)
    {

        $client_id = $request->client_id;
        $reference = $request->reference;

        return theme_view('delivery::delivery.report.report_customer_pickup', compact('client_id', 'reference'));
    }

    public function policy(Request $request)
    {

        return view('policy');
    }
}
