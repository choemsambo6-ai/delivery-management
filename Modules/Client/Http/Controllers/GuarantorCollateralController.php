<?php

namespace Modules\Client\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use JavaScript;
use Modules\Client\Entities\Client;
use Modules\Client\Entities\ClientIdentificationType;
use Modules\Client\Entities\ClientRelationship;
use Modules\Client\Entities\ClientType;
use Modules\Client\Entities\Commune;
use Modules\Client\Entities\District;
use Modules\Client\Entities\Profession;
use Modules\Client\Entities\Province;
use Modules\Client\Entities\Title;
use Modules\Client\Entities\Villages;
use Modules\Core\Entities\Country;
use Modules\Loan\Entities\LoanGuarantor;

class GuarantorCollateralController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:loan.loans.guarantors.index'])->only(['index', 'show']);
        $this->middleware(['permission:loan.loans.guarantors.create'])->only(['create', 'store']);
        $this->middleware(['permission:loan.loans.guarantors.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:loan.loans.guarantors.destroy'])->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return theme_view('loan::guarantor.index');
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

        $titles = Title::all();
        $professions = Profession::all();
        $client_types = ClientType::all();
        $client_relationships = ClientRelationship::all();
        $clients = Client::where('id', $id)->first();

        $clients1 = Client::select(DB::raw("CONCAT(id,'-',first_name,' ',last_name) as names"), 'id')->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy('id', 'desc')->get();

        $province = Province::get();
        $countries = Country::all();
        $client_identification_types = ClientIdentificationType::all();
        JavaScript::put([
            'province' => $province,
        ]);

        return theme_view('client::guarantor.create', compact('id', 'client_identification_types', 'titles', 'professions', 'client_types', 'clients', 'countries', 'client_relationships', 'coborrower', 'guarantor', 'coguarantor', 'collateral', 'clients1'));
    }

    public function create_sub(Request $request, $id)
    {
        $coborrower = $request->coborrower;
        $guarantor = $request->guarantor;
        $coguarantor = $request->coguarantor;
        $collateral = $request->collateral;

        $titles = Title::all();
        $professions = Profession::all();
        $client_types = ClientType::all();
        $client_relationships = ClientRelationship::all();
        $clients = Client::where('id', $id)->first();

        $clients1 = Client::select(DB::raw("CONCAT(id,'-',first_name,' ',last_name) as names"), 'id')->where('status', 'active')->where('branch_id', Auth::user()->branch_id)
            ->orderBy('id', 'desc')->get();

        $province = Province::get();
        $countries = Country::all();
        $client_identification_types = ClientIdentificationType::all();
        JavaScript::put([
            'province' => $province,
        ]);

        return theme_view('client::guarantor.create_sub', compact('id', 'client_identification_types', 'titles', 'professions', 'client_types', 'clients', 'countries', 'client_relationships', 'coborrower', 'guarantor', 'coguarantor', 'collateral', 'clients1'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request, $id)
    {

        $request->validate([
            'first_name' => ['required_if:is_client,0'],
            'last_name' => ['required_if:is_client,0'],
            'gender' => ['required_if:is_client,0'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'dob' => ['required_if:is_client,0', 'date'],
            'client_relationship_id' => ['required_if:is_client,0'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
        ]);
        $client = Client::find($request->client_id);
        $loan_guarantor = new LoanGuarantor;
        $loan_guarantor->created_by_id = Auth::id();
        $loan_guarantor->client_id = $id;
        $loan_guarantor->is_client = $request->is_client;
        $loan_guarantor->client_relationship_id = $request->client_relationship_id;
        (! empty($client)) ? $loan_guarantor->first_name = $client->first_name : $loan_guarantor->first_name = $request->first_name;
        (! empty($client)) ? $loan_guarantor->last_name = $client->last_name : $loan_guarantor->last_name = $request->last_name;
        (! empty($client)) ? $loan_guarantor->gender = $client->gender : $loan_guarantor->gender = $request->gender;
        (! empty($client)) ? $loan_guarantor->country_id = $client->country_id : $loan_guarantor->country_id = $request->country_id;
        (! empty($client)) ? $loan_guarantor->title_id = $client->title_id : $loan_guarantor->title_id = $request->title_id;
        (! empty($client)) ? $loan_guarantor->profession_id = $client->profession_id : $loan_guarantor->profession_id = $request->profession_id;
        (! empty($client)) ? $loan_guarantor->mobile = $client->mobile : $loan_guarantor->mobile = $request->mobile;
        (! empty($client)) ? $loan_guarantor->notes = $client->notes : $loan_guarantor->notes = $request->notes;
        (! empty($client)) ? $loan_guarantor->email = $client->email : $loan_guarantor->email = $request->email;
        (! empty($client)) ? $loan_guarantor->address = $client->address : $loan_guarantor->address = $request->address;
        (! empty($client)) ? $loan_guarantor->marital_status = $client->marital_status : $loan_guarantor->marital_status = $request->marital_status;
        (! empty($client)) ? $loan_guarantor->dob = $client->dob : $loan_guarantor->dob = $request->dob;

        $loan_guarantor->name_eng = $request->name_eng;
        $loan_guarantor->middle_name = $request->middle_name;
        $loan_guarantor->member = $request->member;
        $loan_guarantor->monthly_income = $request->monthly_income;
        $loan_guarantor->duration = $request->duration;
        $loan_guarantor->client_identification_type_id = $request->client_identification_type_id;

        $loan_guarantor->external_id = $request->external_id;
        $loan_guarantor->gis_code = $request->gis_code;
        $loan_guarantor->facebook = $request->facebook;

        $loan_guarantor->province_id = $request->province_id;
        $loan_guarantor->district_id = $request->district_id;
        $loan_guarantor->commune_id = $request->commune_id;
        $loan_guarantor->village_id = $request->village_id;
        $loan_guarantor->village_id = $request->village_id;
        $loan_guarantor->gurantors_type = $request->gurantors_type;

        if ($request->hasFile('photo')) {
            $file_name = $request->file('photo')->store('public/uploads/loans');
            $loan_guarantor->photo = basename($file_name);
        }

        $loan_guarantor->save();
        activity()->on($loan_guarantor)
            ->withProperties(['id' => $loan_guarantor->id])
            ->log('Create Loan Guarantor');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        if ($request->has_coborrower == 'on') {

            return redirect('client/'.$client->id.'/client_next_of_kin/create?coborrower='.$request->has_coborrower.'&guarantor='.$request->has_guarantor.'&coguarantor='.$request->has_coguarantor.'&collateral='.$request->has_collateral.'');

        } elseif ($request->has_coguarantor == 'on') {

            return redirect('client/guarantor/'.$id.'/create_sub?coborrower='.$request->has_coborrower.'&guarantor='.$request->has_guarantor.'&coguarantor='.$request->has_coguarantor.'&collateral='.$request->has_collateral.'');

        } elseif ($request->has_collateral == 'on') {

            return redirect('client/collateral/'.$id.'/create?coborrower='.$request->has_coborrower.'&guarantor='.$request->has_guarantor.'&coguarantor='.$request->has_coguarantor.'&collateral='.$request->has_collateral.'');

        } else {

            return redirect('client');
        }

    }

    public function store_sub(Request $request, $id)
    {

        $request->validate([
            'first_name' => ['required_if:is_client,0'],
            'last_name' => ['required_if:is_client,0'],
            'gender' => ['required_if:is_client,0'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'dob' => ['required_if:is_client,0', 'date'],
            'client_relationship_id' => ['required_if:is_client,0'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
        ]);
        $client = Client::find($request->client_id);
        $loan_guarantor = new LoanGuarantor;
        $loan_guarantor->created_by_id = Auth::id();
        $loan_guarantor->client_id = $id;
        $loan_guarantor->is_client = $request->is_client;
        $loan_guarantor->client_relationship_id = $request->client_relationship_id;
        (! empty($client)) ? $loan_guarantor->first_name = $client->first_name : $loan_guarantor->first_name = $request->first_name;
        (! empty($client)) ? $loan_guarantor->last_name = $client->last_name : $loan_guarantor->last_name = $request->last_name;
        (! empty($client)) ? $loan_guarantor->gender = $client->gender : $loan_guarantor->gender = $request->gender;
        (! empty($client)) ? $loan_guarantor->country_id = $client->country_id : $loan_guarantor->country_id = $request->country_id;
        (! empty($client)) ? $loan_guarantor->title_id = $client->title_id : $loan_guarantor->title_id = $request->title_id;
        (! empty($client)) ? $loan_guarantor->profession_id = $client->profession_id : $loan_guarantor->profession_id = $request->profession_id;
        (! empty($client)) ? $loan_guarantor->mobile = $client->mobile : $loan_guarantor->mobile = $request->mobile;
        (! empty($client)) ? $loan_guarantor->notes = $client->notes : $loan_guarantor->notes = $request->notes;
        (! empty($client)) ? $loan_guarantor->email = $client->email : $loan_guarantor->email = $request->email;
        (! empty($client)) ? $loan_guarantor->address = $client->address : $loan_guarantor->address = $request->address;
        (! empty($client)) ? $loan_guarantor->marital_status = $client->marital_status : $loan_guarantor->marital_status = $request->marital_status;
        (! empty($client)) ? $loan_guarantor->dob = $client->dob : $loan_guarantor->dob = $request->dob;

        $loan_guarantor->name_eng = $request->name_eng;
        $loan_guarantor->middle_name = $request->middle_name;
        $loan_guarantor->member = $request->member;
        $loan_guarantor->monthly_income = $request->monthly_income;
        $loan_guarantor->duration = $request->duration;
        $loan_guarantor->client_identification_type_id = $request->client_identification_type_id;

        $loan_guarantor->external_id = $request->external_id;
        $loan_guarantor->gis_code = $request->gis_code;
        $loan_guarantor->facebook = $request->facebook;

        $loan_guarantor->province_id = $request->province_id;
        $loan_guarantor->district_id = $request->district_id;
        $loan_guarantor->commune_id = $request->commune_id;
        $loan_guarantor->village_id = $request->village_id;
        $loan_guarantor->village_id = $request->village_id;
        $loan_guarantor->gurantors_type = $request->gurantors_type;

        if ($request->hasFile('photo')) {
            $file_name = $request->file('photo')->store('public/uploads/loans');
            $loan_guarantor->photo = basename($file_name);
        }

        $loan_guarantor->save();
        activity()->on($loan_guarantor)
            ->withProperties(['id' => $loan_guarantor->id])
            ->log('Create Loan Guarantor');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        if ($request->has_collateral == 'on') {

            return redirect('client/collateral/'.$request->client_id.'/create?coborrower='.$request->has_coborrower.'&guarantor='.$request->has_guarantor.'&coguarantor='.$request->has_coguarantor.'&collateral='.$request->has_collateral.'');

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
    public function show($id)
    {
        $loan_guarantor = LoanGuarantor::where('client_id', $id)->first();
        $client = Client::where('id', $id)->first();

        return theme_view('client::guarantor.show', compact('loan_guarantor', 'client'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $titles = Title::all();
        $professions = Profession::all();
        $client_types = ClientType::all();
        $client_relationships = ClientRelationship::all();
        $clients = Client::where('status', 'active')->get();
        $countries = Country::all();
        $loan_guarantor = LoanGuarantor::where('id', $id)->first();

        $province = Province::get();

        $district = District::where('province_code', $loan_guarantor->province_id)->get();
        $commune = Commune::where('district_code', $loan_guarantor->district_id)->get();
        $village = Villages::where('commune_code', $loan_guarantor->commune_id)->get();
        $client_identification_types = ClientIdentificationType::all();
        JavaScript::put([
            'province' => $province,
            'district' => $district,
            'commune' => $commune,
            'village' => $village,
        ]);

        return theme_view('loan::guarantor.edit', compact('titles', 'client_identification_types', 'professions', 'client_types', 'client_relationships', 'clients', 'countries', 'loan_guarantor'));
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
            'first_name' => ['required_if:is_client,0'],
            'last_name' => ['required_if:is_client,0'],
            'gender' => ['required_if:is_client,0'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'dob' => ['required_if:is_client,0', 'date'],
            'client_relationship_id' => ['required_if:is_client,0'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
        ]);
        $client = Client::find($request->client_id);
        $loan_guarantor = LoanGuarantor::find($id);
        $loan_guarantor->client_id = $request->client_id;
        $loan_guarantor->client_relationship_id = $request->client_relationship_id;
        (! empty($client)) ? $loan_guarantor->first_name = $client->first_name : $loan_guarantor->first_name = $request->first_name;
        (! empty($client)) ? $loan_guarantor->last_name = $client->last_name : $loan_guarantor->last_name = $request->last_name;
        (! empty($client)) ? $loan_guarantor->gender = $client->gender : $loan_guarantor->gender = $request->gender;
        (! empty($client)) ? $loan_guarantor->country_id = $client->country_id : $loan_guarantor->country_id = $request->country_id;
        (! empty($client)) ? $loan_guarantor->title_id = $client->title_id : $loan_guarantor->title_id = $request->title_id;
        (! empty($client)) ? $loan_guarantor->profession_id = $client->profession_id : $loan_guarantor->profession_id = $request->profession_id;
        (! empty($client)) ? $loan_guarantor->mobile = $client->mobile : $loan_guarantor->mobile = $request->mobile;
        (! empty($client)) ? $loan_guarantor->notes = $client->notes : $loan_guarantor->notes = $request->notes;
        (! empty($client)) ? $loan_guarantor->email = $client->email : $loan_guarantor->email = $request->email;
        (! empty($client)) ? $loan_guarantor->address = $client->address : $loan_guarantor->address = $request->address;
        (! empty($client)) ? $loan_guarantor->marital_status = $client->marital_status : $loan_guarantor->marital_status = $request->marital_status;
        (! empty($client)) ? $loan_guarantor->dob = $client->dob : $loan_guarantor->dob = $request->dob;
        $loan_guarantor->guaranteed_amount = $request->guaranteed_amount;
        $loan_guarantor->name_eng = $request->name_eng;
        $loan_guarantor->middle_name = $request->middle_name;
        $loan_guarantor->member = $request->member;
        $loan_guarantor->monthly_income = $request->monthly_income;
        $loan_guarantor->duration = $request->duration;
        $loan_guarantor->client_identification_type_id = $request->client_identification_type_id;

        $loan_guarantor->external_id = $request->external_id;
        $loan_guarantor->gis_code = $request->gis_code;
        $loan_guarantor->facebook = $request->facebook;

        $loan_guarantor->province_id = $request->province_id;
        $loan_guarantor->district_id = $request->district_id;
        $loan_guarantor->commune_id = $request->commune_id;
        $loan_guarantor->village_id = $request->village_id;

        if ($request->hasFile('photo')) {
            $file_name = $request->file('photo')->store('public/uploads/loans');
            $loan_guarantor->photo = basename($file_name);
        }
        $loan_guarantor->save();
        activity()->on($loan_guarantor)
            ->withProperties(['id' => $loan_guarantor->id])
            ->log('Update Loan Guarantor');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $loan_guarantor = LoanGuarantor::find($id);
        $loan_guarantor->delete();
        activity()->on($loan_guarantor)
            ->withProperties(['id' => $loan_guarantor->id])
            ->log('Delete Loan Guarantor');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }
}
