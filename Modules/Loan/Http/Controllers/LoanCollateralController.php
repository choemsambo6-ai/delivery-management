<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use JavaScript;
use Modules\Client\Entities\Client;
use Modules\Client\Entities\ClientRelationship;
use Modules\Client\Entities\ClientType;
use Modules\Client\Entities\Commune;
use Modules\Client\Entities\District;
use Modules\Client\Entities\Profession;
use Modules\Client\Entities\Province;
use Modules\Client\Entities\Title;
use Modules\Client\Entities\Villages;
use Modules\Core\Entities\Country;
use Modules\CustomField\Entities\CustomField;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanCollateral;
use Modules\Loan\Entities\LoanCollateralType;

class LoanCollateralController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:loan.loans.collateral.index'])->only(['index', 'show']);
        $this->middleware(['permission:loan.loans.collateral.create'])->only(['create', 'store']);
        $this->middleware(['permission:loan.loans.collateral.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:loan.loans.collateral.destroy'])->only(['destroy']);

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
        $data = LoanCollateral::join('loan_collateral_types', 'loan_collateral_types.id', 'loan_collateral.loan_collateral_type_id')
            ->join('clients', 'clients.id', 'loan_collateral.client_id')
            ->join('loans', 'loans.id', 'loan_collateral.loan_id')
            ->select('loan_collateral.*', 'loan_collateral_types.name', 'clients.first_name', 'clients.last_name')
        // ->where('loan_collateral.status',"active")
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('name', 'like', "%$search%");
                $query->orWhere('clients.first_name', 'like', "%$search%");
                $query->orWhere('clients.last_name', 'like', "%$search%");
                $query->orWhere('collateral_owe', 'like', "%$search%");
            })
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('loan::loan_collateral.index', compact('data'));
    }

    public function createCollateral()
    {
        $loan_collateral_types = LoanCollateralType::selectRaw("concat(id,'-',name) as name,types,id")->whereIn('id', [23, 24, 25])->get();
        $loan_collateral_types_two = LoanCollateralType::selectRaw("concat(id,'-',name) as name,types,id")->whereIn('id', [10, 12, 11, 13, 15, 17, 20])->get();

        $client = client::get();
        $custom_fields = CustomField::where('category', 'add_collateral')->where('active', 1)->get();

        $titles = Title::all();
        $professions = Profession::all();
        $client_types = ClientType::all();
        $client_relationships = ClientRelationship::all();
        $clients = Client::where('status', 'active')->get();
        $countries = Country::all();

        $province = Province::get();
        JavaScript::put([
            'province' => $province,
        ]);

        return theme_view('loan::loan_collateral.create_new', compact('titles', 'client', 'professions', 'client_types', 'client_relationships', 'clients', 'countries', 'loan_collateral_types', 'custom_fields', 'client', 'loan_collateral_types_two'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create($id)
    {
        $loan_collateral_types = LoanCollateralType::selectRaw("concat(id,'-',name) as name,types,id")->whereIn('id', [23, 24, 25])->get();
        $loan_collateral_types_two = LoanCollateralType::selectRaw("concat(id,'-',name) as name,types,id")->whereIn('id', [10, 12, 11, 13, 15, 17, 20])->get();
        if (@$_GET['from_client'] == 1) {
            $client = client::find($id);
        } else {
            $loan = loan::find($id);
            $client = client::find($loan->client_id);
        }

        $custom_fields = CustomField::where('category', 'add_collateral')->where('active', 1)->get();

        $titles = Title::all();
        $professions = Profession::all();
        $client_types = ClientType::all();
        $client_relationships = ClientRelationship::all();
        $clients = Client::where('status', 'active')->get();
        $countries = Country::all();

        $province = Province::get();
        JavaScript::put([
            'province' => $province,
        ]);

        return theme_view('loan::loan_collateral.create', compact('titles', 'professions', 'client_types', 'client_relationships', 'clients', 'countries', 'loan_collateral_types', 'id', 'custom_fields', 'client', 'loan_collateral_types_two'));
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
        $loan_collateral = new LoanCollateral;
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

        // if(@$_GET['from_client']!=1){
        //     return redirect('loan/' . $id . '/show');
        // }else{

        // }
        return redirect()->back();
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $loan_collateral = LoanCollateral::find($id);
        $custom_fields = CustomField::where('category', 'add_collateral')->where('active', 1)->get();

        return theme_view('loan::loan_collateral.show', compact('loan_collateral', 'custom_fields'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $loan_collateral_types = LoanCollateralType::whereIn('id', [23, 24, 25])->get();
        $loan_collateral = LoanCollateral::with('collateral_type')->find($id);

        $loan = loan::find($loan_collateral->loan_id);
        // dd($loan);
        $client = client::find($loan->client_id);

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

        return theme_view('loan::loan_collateral.edit', compact('district', 'commune', 'village', 'professions', 'client_types', 'client_relationships', 'province', 'loan_collateral_types', 'loan_collateral', 'custom_fields', 'client'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function withdrawal($id)
    {
        $loan_collateral_types = LoanCollateralType::get();
        $loan_collateral = LoanCollateral::find($id);
        $loan = loan::find($loan_collateral->loan_id);
        $client = client::selectRaw("concat(clients.first_name,'-',clients.last_name) as names")->find($loan->client_id);

        $custom_fields = CustomField::where('category', 'add_collateral')->where('active', 1)->get();

        return theme_view('loan::loan_collateral.widthdrawal', compact('loan_collateral_types', 'loan_collateral', 'custom_fields', 'client'));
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
        $loan_collateral = LoanCollateral::find($id);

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

        return redirect('loan/'.$loan_collateral->loan_id.'/show');
    }

    /**
     * withdrawal the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function withdrawalStore(Request $request, $id)
    {
        $request->validate([
            'withdrawal_by' => ['required'],
            'provide_by' => ['required'],
            'received_by' => ['required'],
        ]);

        $loan_collateral = LoanCollateral::find($id);

        $loan_collateral->withdrawal_by = $request->withdrawal_by;
        $loan_collateral->provide_by = $request->provide_by;
        $loan_collateral->received_by = $request->received_by;
        $loan_collateral->status = 'closed';
        $loan_collateral->save();

        activity()->on($loan_collateral)
            ->withProperties(['id' => $loan_collateral->id])
            ->log('Update Loan Collateral');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('loan/'.$loan_collateral->loan_id.'/show');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $loan_collateral = LoanCollateral::find($id);
        if ($loan_collateral->link) {
            Storage::delete('public/uploads/loans/'.$loan_collateral->link);
        }
        $loan_collateral->delete();
        activity()->on($loan_collateral)
            ->withProperties(['id' => $loan_collateral->id])
            ->log('Delete Loan Collateral');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }
}
