<?php

namespace Modules\Client\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use JavaScript;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\ClientIdentificationType;
use Modules\Client\Entities\ClientNextOfKin;
use Modules\Client\Entities\ClientRelationship;
use Modules\Client\Entities\Commune;
use Modules\Client\Entities\District;
use Modules\Client\Entities\Profession;
use Modules\Client\Entities\Province;
use Modules\Client\Entities\Title;
use Modules\Client\Entities\Villages;
use Modules\Core\Entities\Country;

class ClientNextOfKinController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:client.clients.next_of_kin.index'])->only(['index', 'show']);
        $this->middleware(['permission:client.clients.next_of_kin.create'])->only(['create', 'store']);
        $this->middleware(['permission:client.clients.next_of_kin.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:client.clients.next_of_kin.destroy'])->only(['destroy']);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return theme_view('client::client_next_of_kin.index');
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
        $client_relationships = ClientRelationship::all();
        $countries = Country::all();
        $province = Province::get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $client_identification_types = ClientIdentificationType::all();
        JavaScript::put([
            'province' => $province,
        ]);

        return theme_view('client::client_next_of_kin.create', compact('client_identification_types', 'branches', 'titles', 'professions', 'client_relationships', 'countries', 'id', 'coborrower', 'guarantor', 'coguarantor', 'collateral'));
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
            'first_name' => ['required'],
            'gender' => ['required'],
            // 'mobile' => ['numeric'],
            'client_relationship_id' => ['required'],
            // 'email' => ['string', 'email', 'max:255'],
            // 'photo' => ['nullable','image', 'mimes:jpg,jpeg,png'],
        ]);
        $client_next_of_kin = new ClientNextOfKin;

        // $client_next_of_kin->first_name = $request->first_name;
        // $client_next_of_kin->last_name = $request->last_name;

        // $client_next_of_kin->created_by_id = Auth::id();
        // $client_next_of_kin->gender = $request->gender;
        // $client_next_of_kin->country_id = $request->country_id;

        // $client_next_of_kin->title_id = $request->title_id;
        // $client_next_of_kin->profession_id = $request->profession_id;
        // $client_next_of_kin->marital_status = $request->marital_status;
        // $client_next_of_kin->mobile = $request->mobile;
        // $client_next_of_kin->notes = $request->notes;
        // $client_next_of_kin->email = $request->email;
        // $client_next_of_kin->address = $request->address;

        // $request->dob ? $client_next_of_kin->dob = $request->dob : '';
        $client_next_of_kin->branch_id = $request->branch_id;
        $client_next_of_kin->client_id = $id;
        $client_next_of_kin->first_name = $request->first_name;
        $client_next_of_kin->last_name = '';
        $client_next_of_kin->external_id = $request->external_id;
        $client_next_of_kin->gis_code = $request->gis_code;
        $client_next_of_kin->facebook = $request->facebook;
        $client_next_of_kin->created_by_id = Auth::id();
        $client_next_of_kin->gender = $request->gender;
        $client_next_of_kin->client_relationship_id = $request->client_relationship_id;
        $client_next_of_kin->country_id = $request->country_id;
        $client_next_of_kin->title_id = $request->title_id;
        $client_next_of_kin->branch_id = $request->branch_id;
        // $client_next_of_kin->client_type_id = $request->client_type_id;
        $client_next_of_kin->profession_id = $request->profession_id;

        $client_next_of_kin->province_id = $request->province_id;
        $client_next_of_kin->district_id = $request->district_id;
        $client_next_of_kin->commune_id = $request->commune_id;
        $client_next_of_kin->village_id = $request->village_id;

        $client_next_of_kin->mobile = $request->mobile;
        $client_next_of_kin->notes = $request->notes;
        $client_next_of_kin->email = $request->email;
        $client_next_of_kin->address = $request->address;
        $client_next_of_kin->marital_status = $request->marital_status;

        $client_next_of_kin->name_eng = '';
        $client_next_of_kin->middle_name = '';
        $client_next_of_kin->member = $request->member;
        $client_next_of_kin->monthly_income = $request->monthly_income;
        $client_next_of_kin->duration = $request->duration;
        $client_next_of_kin->client_identification_type_id = $request->client_identification_type_id;

        $request->dob ? $client_next_of_kin->dob = $request->dob : '';

        if ($request->hasFile('photo')) {
            $file_name = $request->file('photo')->store('public/uploads/clients');

            $client_next_of_kin->photo = basename($file_name);
        }
        $client_next_of_kin->save();

        activity()->on($client_next_of_kin)
            ->withProperties(['id' => $client_next_of_kin->id])
            ->log('Create Client Next Of Kin');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
        if ($request->has_guarantor == 'on') {

            return redirect('client/guarantor/'.$id.'/create?coborrower='.$request->has_coborrower.'&guarantor='.$request->has_guarantor.'&coguarantor='.$request->has_coguarantor.'&collateral='.$request->has_collateral.'');

        } elseif ($request->has_coguarantor == 'on') {

            return redirect('client/guarantor/'.$id.'/create_sub?coborrower='.$request->has_coborrower.'&guarantor='.$request->has_guarantor.'&coguarantor='.$request->has_coguarantor.'&collateral='.$request->has_collateral.'');

        } elseif ($request->has_collateral == 'on') {

            return redirect('client/collateral/'.$id.'/create?coborrower='.$request->has_coborrower.'&guarantor='.$request->has_guarantor.'&coguarantor='.$request->has_coguarantor.'&collateral='.$request->has_collateral.'');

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
        $client_next_of_kin = ClientNextOfKin::find($id);

        return theme_view('client::client_next_of_kin.show', compact('client_next_of_kin'));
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
        $client_relationships = ClientRelationship::all();
        $countries = Country::all();
        $client_next_of_kin = ClientNextOfKin::find($id);
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $client_identification_types = ClientIdentificationType::all();
        $province = Province::get();
        $district = District::where('province_code', $client_next_of_kin->province_id)->get();
        $commune = Commune::where('district_code', $client_next_of_kin->district_id)->get();
        $village = Villages::where('commune_code', $client_next_of_kin->commune_id)->get();
        JavaScript::put([
            'province' => $province,
            'district' => $district,
            'commune' => $commune,
            'village' => $village,
        ]);

        return theme_view('client::client_next_of_kin.edit', compact('titles', 'client_identification_types', 'branches', 'professions', 'client_relationships', 'countries', 'client_next_of_kin'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'first_name' => ['required'],

            'gender' => ['required'],
            // 'mobile' => ['numeric'],
            'client_relationship_id' => ['required'],
            // 'email' => ['string', 'email', 'max:255'],

        ]);
        $client_next_of_kin = ClientNextOfKin::find($id);
        $client_next_of_kin->first_name = $request->first_name;
        $client_next_of_kin->last_name = '';
        $client_next_of_kin->gender = $request->gender;
        $client_next_of_kin->country_id = $request->country_id;
        $client_next_of_kin->client_relationship_id = $request->client_relationship_id;
        $client_next_of_kin->title_id = $request->title_id;
        $client_next_of_kin->profession_id = $request->profession_id;
        $client_next_of_kin->mobile = $request->mobile;
        $client_next_of_kin->marital_status = $request->marital_status;
        $client_next_of_kin->notes = $request->notes;
        $client_next_of_kin->email = $request->email;
        $client_next_of_kin->address = $request->address;

        $client_next_of_kin->external_id = $request->external_id;
        $client_next_of_kin->branch_id = $request->branch_id;
        $client_next_of_kin->name_eng = '';
        $client_next_of_kin->middle_name = '';
        $client_next_of_kin->member = $request->member;
        $client_next_of_kin->monthly_income = $request->monthly_income;
        $client_next_of_kin->duration = $request->duration;
        $client_next_of_kin->client_identification_type_id = $request->client_identification_type_id;

        $request->dob ? $client_next_of_kin->dob = $request->dob : '';
        if ($request->hasFile('photo')) {
            $file_name = $request->file('photo')->store('public/uploads/clients');
            if ($client_next_of_kin->photo) {
                Storage::delete('public/uploads/clients/'.$client_next_of_kin->photo);
            }
            $client_next_of_kin->photo = basename($file_name);
        }
        $client_next_of_kin->save();
        activity()->on($client_next_of_kin)
            ->withProperties(['id' => $client_next_of_kin->id])
            ->log('Update Client Next Of Kin');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();
        if ($request->has_coborrower == 'on') {
            return redirect('client/'.$client->id.'/client_next_of_kin/create');
        } elseif ($request->has_guarantor == 'on') {
            return redirect('loan/'.$client->id.'/guarantor/create?from_client=1');
        } elseif ($request->has_coguarantor == 'on') {
            return redirect('loan/'.$client->id.'/guarantor/create?from_client=1');
        } elseif ($request->has_collateral == 'on') {
            return redirect('loan/'.$client->id.'/collateral/create?from_client=1');
        } else {
            return redirect('client/'.$client_next_of_kin->client_id.'/show');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $client_next_of_kin = ClientNextOfKin::find($id);
        if ($client_next_of_kin->photo) {
            Storage::delete('public/uploads/clients/'.$client_next_of_kin->photo);
        }
        $client_next_of_kin->delete();
        activity()->on($client_next_of_kin)
            ->withProperties(['id' => $client_next_of_kin->id])
            ->log('Delete Client Next Of Kin');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }
}
