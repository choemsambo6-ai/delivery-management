<?php

namespace Modules\Client\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use JavaScript;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Client\Entities\Client;
use Modules\Client\Entities\ClientCollateral;
use Modules\Client\Entities\ClientRelationship;
use Modules\Client\Entities\ClientType;
use Modules\Client\Entities\ClientUser;
use Modules\Client\Entities\Commune;
use Modules\Client\Entities\District;
use Modules\Client\Entities\Profession;
use Modules\Client\Entities\Province;
use Modules\Client\Entities\Title;
use Modules\Client\Entities\Villages;
use Modules\Client\Exports\CustomerExport;
use Modules\Core\Entities\Country;
use Modules\CustomField\Entities\CustomField;
use Modules\Loan\Entities\LoanCollateral;
use Modules\Loan\Entities\LoanCollateralType;
use Modules\User\Entities\User;
use Spatie\Permission\Models\Role;

class ClientCollateralController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:client.clients.index'])->only(['index', 'show', 'get_clients']);
        $this->middleware(['permission:client.clients.create'])->only(['create', 'store']);
        $this->middleware(['permission:client.clients.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:client.clients.destroy'])->only(['destroy']);
        $this->middleware(['permission:client.clients.user.create'])->only(['store_user', 'create_user']);
        $this->middleware(['permission:client.clients.user.destroy'])->only(['destroy_user']);
        $this->middleware(['permission:client.clients.activate'])->only(['change_status']);
    }

    /**
     * Export
     */
    public function export(request $request)
    {
        return Excel::download(new CustomerExport, 'customer-'.Carbon::now().'.xlsx');
    }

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
        $status = $request->status;

        $data = Client::leftJoin('branches', 'branches.id', 'clients.branch_id')
            ->leftJoin('users', 'users.id', 'clients.loan_officer_id')
            ->where('clients.branch_id', Auth::user()->branch_id)
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('clients.id', 'like', "%$search");
                $query->orWhere('clients.first_name', 'like', "%$search");
                $query->orWhere('clients.last_name', 'like', "%$search");
                $query->orWhere('clients.account_number', 'like', "%$search%");
                $query->orWhere('clients.mobile', 'like', "%$search%");
                $query->orWhere('clients.external_id', 'like', "%$search%");
                $query->orWhere('clients.email', 'like', "%$search%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('clients.status', $status);
            })
            ->selectRaw("branches.name branch,concat(users.first_name,' ',users.last_name) staff,clients.id,clients.loan_officer_id,clients.first_name,clients.last_name,clients.gender,clients.mobile,clients.email,clients.external_id,clients.status")
            ->orderBy('clients.id', 'desc')
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('client::client.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request, $id)
    {
        $coborrower = $request->coborrower;
        $guarantor = $request->guarantor;
        $coguarantor = $request->coguarantor;
        $collateral = $request->collateral;

        $loan_collateral_types = LoanCollateralType::selectRaw("concat(id,'-',name) as name,types,id")->whereIn('id', [23, 24, 25])->get();

        $loan_collateral_types_two = LoanCollateralType::selectRaw("concat(id,'-',name) as name,types,id")->whereIn('id', [10, 12, 11, 13, 15, 17, 20])->get();

        $client = client::find($id);
        $custom_fields = CustomField::where('category', 'add_collateral')->where('active', 1)->get();

        $titles = Title::all();
        $professions = Profession::all();
        $client_types = ClientType::all();
        $client_relationships = ClientRelationship::all();
        $countries = Country::all();
        $province = Province::get();
        JavaScript::put([
            'province' => $province,
        ]);

        return theme_view('client::collateral.create', compact('titles', 'professions', 'client_types', 'client_relationships', 'countries', 'loan_collateral_types', 'id', 'custom_fields', 'client', 'loan_collateral_types_two', 'coborrower', 'guarantor', 'coguarantor', 'collateral'));

    }

    public function get_district($sid, $id)
    {

        $district = District::where('province_code', $id)->get();

        return $district;
    }

    public function get_commune($sid, $id)
    {
        $commune = Commune::where('district_code', $id)->get();

        return $commune;
    }

    public function get_village($sid, $id)
    {
        $Villages = Villages::where('commune_code', $id)->get();

        return $Villages;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'loan_collateral_type_id' => ['required'],
            'file' => ['file', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,ods,csv'],
        ]);

        $loan_collateral = new ClientCollateral;
        $loan_collateral->created_by_id = Auth::id();
        $loan_collateral->loan_id = $id;
        $loan_collateral->collateral_owe = $request->collateral_owe;
        $loan_collateral->loan_collateral_type_id = isset($request->loan_collateral_types_two_id) ? $request->loan_collateral_types_two_id : $request->loan_collateral_type_id;
        $loan_collateral->value = $request->value;
        $loan_collateral->collateral_number = $request->collateral_number;
        $loan_collateral->description = $request->description;
        $loan_collateral->collateral_date_create = $request->collateral_date_create;
        $loan_collateral->collateral_expiry_date = $request->collateral_expiry_date;
        $loan_collateral->client_id = $request->client_id;
        $loan_collateral->gis_code = $request->gis_code;

        $loan_collateral->collateral_owe_1 = $request->collateral_owe_1;
        $loan_collateral->dob_1 = $request->dob_1;
        $loan_collateral->client_relationship_id_1 = $request->client_relationship_id_1;
        $loan_collateral->external_id_1 = $request->external_id_1;
        $loan_collateral->external_date_1 = $request->external_date_1;
        $loan_collateral->gender_1 = $request->gender_1;
        $loan_collateral->marital_status_1 = $request->marital_status_1;
        $loan_collateral->mobile_1 = $request->mobile_1;

        $loan_collateral->dob = $request->dob;
        $loan_collateral->client_relationship_id = $request->client_relationship_id;
        $loan_collateral->external_id = $request->external_id;
        $loan_collateral->external_date = $request->external_date;
        $loan_collateral->gender = $request->gender;
        $loan_collateral->marital_status = $request->marital_status;
        $loan_collateral->mobile = $request->mobile;
        $loan_collateral->profession_id = $request->profession_id;
        $loan_collateral->province_id = $request->province_id;
        $loan_collateral->district_id = $request->district_id;
        $loan_collateral->commune_id = $request->commune_id;
        $loan_collateral->village_id = $request->village_id;

        // Object of the contract
        $loan_collateral->type_of_collateral_1 = $request->type_of_collateral_1;
        $loan_collateral->type_of_collateral_2 = $request->type_of_collateral_2;
        $loan_collateral->proof_of_ownership_1 = $request->proof_of_ownership_1;
        $loan_collateral->proof_of_ownership_2 = $request->proof_of_ownership_2;
        $loan_collateral->proof_of_ownership_num_1 = $request->proof_of_ownership_num_1;
        $loan_collateral->proof_of_ownership_num_2 = $request->proof_of_ownership_num_2;
        $loan_collateral->date_of_issue_1 = $request->date_of_issue_1;
        $loan_collateral->date_of_issue_2 = $request->date_of_issue_2;
        $loan_collateral->issue_by_1 = $request->issue_by_1;
        $loan_collateral->issue_by_2 = $request->issue_by_2;
        $loan_collateral->area_size_1 = $request->area_size_1;
        $loan_collateral->area_size_2 = $request->area_size_2;
        $loan_collateral->north_vs_1 = $request->north_vs_1;
        $loan_collateral->north_vs_2 = $request->north_vs_2;
        $loan_collateral->south_vs_1 = $request->south_vs_1;
        $loan_collateral->south_vs_2 = $request->south_vs_2;
        $loan_collateral->east_vs_1 = $request->east_vs_1;
        $loan_collateral->east_vs_2 = $request->east_vs_2;
        $loan_collateral->west_vs_1 = $request->west_vs_1;
        $loan_collateral->west_vs_2 = $request->west_vs_2;
        $loan_collateral->purchase_price_1 = $request->purchase_price_1;
        $loan_collateral->purchase_price_2 = $request->purchase_price_2;
        $loan_collateral->purchase_date_1 = $request->purchase_date_1;
        $loan_collateral->purchase_date_2 = $request->purchase_date_2;

        $loan_collateral->property_location_1 = $request->property_location_1;
        $loan_collateral->property_location_2 = $request->property_location_2;
        $loan_collateral->area_width_1 = $request->area_width_1;
        $loan_collateral->area_width_2 = $request->area_width_2;
        $loan_collateral->area_length_1 = $request->area_length_1;
        $loan_collateral->area_length_2 = $request->area_length_2;
        $loan_collateral->property_market_price_1 = $request->property_market_price_1;
        $loan_collateral->property_hot_sale_1 = $request->property_hot_sale_1;
        $loan_collateral->property_pawn_amount_1 = $request->property_pawn_amount_1;

        // Property information and mortgage documents
        $loan_collateral->reo_certificate = $request->reo_certificate;
        $loan_collateral->land_deed = $request->land_deed;
        $loan_collateral->property_date_of_issue = $request->property_date_of_issue;
        $loan_collateral->property_issue_by = $request->property_issue_by;
        $loan_collateral->property_area = $request->property_area;
        $loan_collateral->property_north = $request->property_north;
        $loan_collateral->property_south = $request->property_south;
        $loan_collateral->property_east = $request->property_east;
        $loan_collateral->property_west = $request->property_west;
        $loan_collateral->property_market_price = $request->property_market_price;
        $loan_collateral->property_hot_sale = $request->property_hot_sale;
        $loan_collateral->property_pawn_amount = $request->property_pawn_amount;
        $loan_collateral->property_bank = $request->property_bank;
        $loan_collateral->property_price = $request->property_price;
        $loan_collateral->property_number = $request->property_number;
        $loan_collateral->property_expire_date = $request->property_expire_date;
        //
        $loan_collateral->property_torn = $request->property_torn;
        $loan_collateral->property_clamp = $request->property_clamp;
        $loan_collateral->property_scratch = $request->property_scratch;
        $loan_collateral->property_pierce = $request->property_pierce;
        $loan_collateral->property_troks = $request->property_troks;
        $loan_collateral->property_other = $request->property_other;
        //
        $loan_collateral->property_only_pawn = $request->property_only_pawn;
        $loan_collateral->property_all_pawn = $request->property_all_pawn;
        $loan_collateral->property_name_pawn = $request->property_name_pawn;

        // vehicle
        $loan_collateral->vehicles_type = $request->vehicles_type;
        $loan_collateral->vehicles = $request->vehicles;
        $loan_collateral->vehicles_plate = $request->vehicles_plate;
        $loan_collateral->vehicles_card = $request->vehicles_card;
        $loan_collateral->vehicles_year = $request->vehicles_year;
        $loan_collateral->vehicles_tax = $request->vehicles_tax;
        $loan_collateral->vehicles_color = $request->vehicles_color;
        $loan_collateral->vehicles_lorbat = $request->vehicles_lorbat;
        $loan_collateral->vehicles_engine = $request->vehicles_engine;
        $loan_collateral->vehicles_inspection = $request->vehicles_inspection;
        $loan_collateral->vehicles_frame_number = $request->vehicles_frame_number;
        $loan_collateral->vehicles_sale = $request->vehicles_sale;
        $loan_collateral->vehicles_cylinder = $request->vehicles_cylinder;
        $loan_collateral->vehicles_certificate = $request->vehicles_certificate;
        $loan_collateral->vehicles_passport = $request->vehicles_passport;
        $loan_collateral->vehicles_check = $request->vehicles_check;
        $loan_collateral->card_issuance_date = $request->card_issuance_date;
        $loan_collateral->has_name = $request->has_name;
        $loan_collateral->debt_guarantee = $request->debt_guarantee;

        if ($request->hasFile('file')) {
            $file_name = $request->file('file')->store('public/uploads/loans');
            $loan_collateral->link = basename($file_name);
        }
        $loan_collateral->save();
        activity()->on($loan_collateral)
            ->withProperties(['id' => $loan_collateral->id])
            ->log('Create Loan Collateral');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
        if ($request->has_coborrower == 'on') {

            return redirect('client/'.$id.'/client_next_of_kin/create?coborrower='.$request->has_coborrower.'&guarantor='.$request->has_guarantor.'&coguarantor='.$request->has_coguarantor.'&collateral='.$request->has_collateral.'');

        } elseif ($request->has_guarantor == 'on') {

            return redirect('client/guarantor/'.$id.'/create?coborrower='.$request->has_coborrower.'&guarantor='.$request->has_guarantor.'&coguarantor='.$request->has_coguarantor.'&collateral='.$request->has_collateral.'');

        } elseif ($request->has_coguarantor == 'on') {

            return redirect('client/guarantor/'.$id.'/create_sub?coborrower='.$request->has_coborrower.'&guarantor='.$request->has_guarantor.'&coguarantor='.$request->has_coguarantor.'&collateral='.$request->has_collateral.'');

        } else {

            return redirect('client');
        }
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
        $loan_collateral_types = LoanCollateralType::whereIn('id', [23, 24, 25])->get();
        $loan_collateral = ClientCollateral::with('collateral_type')->find($id);

        // dd($loan);
        $client = client::where('id', $loan_collateral->client_id)->first();

        $professions = Profession::all();
        $client_types = ClientType::all();
        $client_relationships = ClientRelationship::all();
        $clients = Client::where('status', 'active')->get();

        $province = Province::get();
        $district = District::where('province_code', $loan_collateral->province_id)->get();
        $commune = Commune::where('district_code', $loan_collateral->district_id)->get();
        $village = Villages::where('commune_code', $loan_collateral->commune_id)->get();
        JavaScript::put([
            'province' => $province,
            'district' => $district,
            'commune' => $commune,
            'village' => $village,
            'professions' => $professions,
        ]);

        $custom_fields = CustomField::where('category', 'add_collateral')->where('active', 1)->get();

        return theme_view('client::collateral.edit', compact('district', 'commune', 'village', 'professions', 'client_types', 'client_relationships', 'province', 'loan_collateral_types', 'loan_collateral', 'custom_fields', 'client'));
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
            'loan_collateral_type_id' => ['required'],
            'file' => ['file', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,ods,csv'],
        ]);
        $loan_collateral = LoanCollateral::where('client_id', $id)->first();

        $loan_collateral->loan_collateral_type_id = $request->loan_collateral_type_id;

        $loan_collateral->value = $request->value;
        $loan_collateral->collateral_number = $request->collateral_number;
        $loan_collateral->description = $request->description;
        // $loan_collateral->client_id = $request->client_id;
        $loan_collateral->gis_code = $request->gis_code;

        $loan_collateral->collateral_owe_1 = $request->collateral_owe_1;
        $loan_collateral->dob_1 = $request->dob_1;
        $loan_collateral->client_relationship_id_1 = $request->client_relationship_id_1;
        $loan_collateral->external_id_1 = $request->external_id_1;
        $loan_collateral->external_date_1 = $request->external_date_1;
        $loan_collateral->gender_1 = $request->gender_1;
        $loan_collateral->marital_status_1 = $request->marital_status_1;
        $loan_collateral->mobile_1 = $request->mobile_1;

        $loan_collateral->dob = $request->dob;
        $loan_collateral->client_relationship_id = $request->client_relationship_id;
        $loan_collateral->external_id = $request->external_id;
        $loan_collateral->external_date = $request->external_date;
        $loan_collateral->gender = $request->gender;
        $loan_collateral->marital_status = $request->marital_status;
        $loan_collateral->mobile = $request->mobile;
        $loan_collateral->profession_id = $request->profession_id;
        $loan_collateral->province_id = $request->province_id;
        $loan_collateral->district_id = $request->district_id;
        $loan_collateral->commune_id = $request->commune_id;
        $loan_collateral->village_id = $request->village_id;

        // Object of the contract
        $loan_collateral->type_of_collateral_1 = $request->type_of_collateral_1;
        $loan_collateral->type_of_collateral_2 = $request->type_of_collateral_2;
        $loan_collateral->proof_of_ownership_1 = $request->proof_of_ownership_1;
        $loan_collateral->proof_of_ownership_2 = $request->proof_of_ownership_2;
        $loan_collateral->proof_of_ownership_num_1 = $request->proof_of_ownership_num_1;
        $loan_collateral->proof_of_ownership_num_2 = $request->proof_of_ownership_num_2;
        $loan_collateral->date_of_issue_1 = $request->date_of_issue_1;
        $loan_collateral->date_of_issue_2 = $request->date_of_issue_2;
        $loan_collateral->issue_by_1 = $request->issue_by_1;
        $loan_collateral->issue_by_2 = $request->issue_by_2;
        $loan_collateral->area_size_1 = $request->area_size_1;
        $loan_collateral->area_size_2 = $request->area_size_2;
        $loan_collateral->north_vs_1 = $request->north_vs_1;
        $loan_collateral->north_vs_2 = $request->north_vs_2;
        $loan_collateral->south_vs_1 = $request->south_vs_1;
        $loan_collateral->south_vs_2 = $request->south_vs_2;
        $loan_collateral->east_vs_1 = $request->east_vs_1;
        $loan_collateral->east_vs_2 = $request->east_vs_2;
        $loan_collateral->west_vs_1 = $request->west_vs_1;
        $loan_collateral->west_vs_2 = $request->west_vs_2;
        $loan_collateral->purchase_price_1 = $request->purchase_price_1;
        $loan_collateral->purchase_price_2 = $request->purchase_price_2;
        $loan_collateral->purchase_date_1 = $request->purchase_date_1;
        $loan_collateral->purchase_date_2 = $request->purchase_date_2;

        $loan_collateral->property_location_1 = $request->property_location_1;
        $loan_collateral->property_location_2 = $request->property_location_2;
        $loan_collateral->area_width_1 = $request->area_width_1;
        $loan_collateral->area_width_2 = $request->area_width_2;
        $loan_collateral->area_length_1 = $request->area_length_1;
        $loan_collateral->area_length_2 = $request->area_length_2;
        $loan_collateral->property_market_price_1 = $request->property_market_price_1;
        $loan_collateral->property_hot_sale_1 = $request->property_hot_sale_1;
        $loan_collateral->property_pawn_amount_1 = $request->property_pawn_amount_1;

        // Property information and mortgage documents
        $loan_collateral->reo_certificate = $request->reo_certificate;
        $loan_collateral->land_deed = $request->land_deed;
        $loan_collateral->property_date_of_issue = $request->property_date_of_issue;
        $loan_collateral->property_issue_by = $request->property_issue_by;
        $loan_collateral->property_area = $request->property_area;
        $loan_collateral->property_north = $request->property_north;
        $loan_collateral->property_south = $request->property_south;
        $loan_collateral->property_east = $request->property_east;
        $loan_collateral->property_west = $request->property_west;
        $loan_collateral->property_market_price = $request->property_market_price;
        $loan_collateral->property_hot_sale = $request->property_hot_sale;
        $loan_collateral->property_pawn_amount = $request->property_pawn_amount;
        $loan_collateral->property_bank = $request->property_bank;
        $loan_collateral->property_price = $request->property_price;
        $loan_collateral->property_number = $request->property_number;
        $loan_collateral->property_expire_date = $request->property_expire_date;
        //
        $loan_collateral->property_torn = $request->property_torn;
        $loan_collateral->property_clamp = $request->property_clamp;
        $loan_collateral->property_scratch = $request->property_scratch;
        $loan_collateral->property_pierce = $request->property_pierce;
        $loan_collateral->property_troks = $request->property_troks;
        $loan_collateral->property_other = $request->property_other;
        //
        $loan_collateral->property_only_pawn = $request->property_only_pawn;
        $loan_collateral->property_all_pawn = $request->property_all_pawn;
        $loan_collateral->property_name_pawn = $request->property_name_pawn;

        // vehicle
        $loan_collateral->vehicles_type = $request->vehicles_type;
        $loan_collateral->vehicles = $request->vehicles;
        $loan_collateral->vehicles_plate = $request->vehicles_plate;
        $loan_collateral->vehicles_card = $request->vehicles_card;
        $loan_collateral->vehicles_year = $request->vehicles_year;
        $loan_collateral->vehicles_tax = $request->vehicles_tax;
        $loan_collateral->vehicles_color = $request->vehicles_color;
        $loan_collateral->vehicles_lorbat = $request->vehicles_lorbat;
        $loan_collateral->vehicles_engine = $request->vehicles_engine;
        $loan_collateral->vehicles_inspection = $request->vehicles_inspection;
        $loan_collateral->vehicles_frame_number = $request->vehicles_frame_number;
        $loan_collateral->vehicles_sale = $request->vehicles_sale;
        $loan_collateral->vehicles_cylinder = $request->vehicles_cylinder;
        $loan_collateral->vehicles_certificate = $request->vehicles_certificate;
        $loan_collateral->vehicles_passport = $request->vehicles_passport;
        $loan_collateral->vehicles_check = $request->vehicles_check;
        $loan_collateral->card_issuance_date = $request->card_issuance_date;
        $loan_collateral->has_name = $request->has_name;
        $loan_collateral->debt_guarantee = $request->debt_guarantee;

        if ($request->hasFile('file')) {
            $file_name = $request->file('file')->store('public/uploads/loans');
            $loan_collateral->link = basename($file_name);
        }
        $loan_collateral->save();
        activity()->on($loan_collateral)
            ->withProperties(['id' => $loan_collateral->id])
            ->log('Update Loan Collateral');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('client/'.$loan_collateral->client_id.'/show');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $client = Client::find($id);
        $client->delete();
        activity()->on($client)
            ->withProperties(['id' => $client->id])
            ->log('Delete Client');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }

    public function create_user($id)
    {
        $users = User::role('client')->get();
        $client = Client::find($id);

        return theme_view('client::client.create_user', compact('users', 'client'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store_user(Request $request, $id)
    {
        if ($request->existing == 1) {
            $request->validate([
                'user_id' => ['required'],
            ]);
            if (ClientUser::where('client_id', $id)->where('user_id', $request->user_id)->get()->count() > 0) {
                \flash(trans_choice('client::general.user_already_added', 1))->error()->important();

                return redirect()->back();
            }
            $client_user = new ClientUser;
            $client_user->client_id = $id;
            $client_user->created_by_id = Auth::id();
            $client_user->user_id = $request->user_id;
            $client_user->save();
        } else {
            $request->validate([
                'first_name' => ['required'],
                'last_name' => ['required'],
                'gender' => ['required'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
            ]);
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'email' => $request->email,
                'notes' => $request->notes,
                'address' => $request->address,
                'password' => Hash::make($request->password),
                'email_verified_at' => date('Y-m-d H:i:s'),
            ]);
            // attach client role
            $role = Role::findByName('client');
            $user->assignRole($role);
            $client_user = new ClientUser;
            $client_user->client_id = $id;
            $client_user->created_by_id = Auth::id();
            $client_user->user_id = $user->id;
            $client_user->save();
        }
        activity()->log('Create Client User');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('client/'.$id.'/show');
    }

    public function destroy_user($id)
    {
        ClientUser::destroy($id);
        activity()->log('Delete Client User');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }

    public function change_status(Request $request, $id)
    {
        $request->validate([
            'status' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $client = Client::find($id);
        $client->status = $request->status;
        $client->save();
        activity()->on($client)
            ->withProperties(['id' => $client->id])
            ->log('Update Client Status');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }
}
