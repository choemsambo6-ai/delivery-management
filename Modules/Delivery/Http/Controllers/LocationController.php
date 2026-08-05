<?php

namespace Modules\Delivery\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
// Model Zone
use JavaScript;
use Modules\Branch\Entities\Branch;
use Modules\Delivery\Entities\Location;

class LocationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function getlocationview(Request $request)
    {
        $locations = Location::join('users', 'users.id', 'locationmap.driver_id')
            ->selectRaw("
            concat(users.first_name,' ',users.last_name) as delivery_name,
            users.phone as delivery_phone,
            users.staff_code as staff_code,
            CONCAT('".asset('storage/uploads/')."/', users.photo) AS photo,
            locationmap.lat,
            locationmap.lng")
            ->where('locationmap.date', date('Y-m-d'))->get();
        JavaScript::put([
            'locations' => $locations,
        ]);

        return theme_view('delivery::location.tracking', compact('locations'));
    }

    public function updateLocation(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $location = Location::updateOrCreate(
            ['user_id' => $validated['user_id']],
            ['lat' => $validated['lat'], 'lng' => $validated['lng']]
        );

        broadcast(new LocationUpdated($location))->toOthers();

        return response()->json(['success' => true]);
    }

    public function store(Request $request)
    {
        $banner = new Banner;
        $banner->created_by = Auth::id();
        $banner->branch_id = Auth::user()->branch_id;
        // $banner->gallery                  = $request->gallery;
        $banner->date = $request->date;
        $banner->title = $request->title;
        $banner->description = $request->description;

        if ($request->hasFile('gallery')) {
            $file = $request->file('gallery');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/uploads/clients', $filename);
            $banner->gallery = $filename;
        } else {
            dd('No file uploaded');
        }

        $banner->save();
        custom_fields_save_form('banner', $request, $banner->id);
        activity()->on($banner)
            ->withProperties(['id' => $banner->id])
            ->log('Create Banner');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('delivery/banner/');
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        $branches = Branch::where('id', Auth::user()->branch_id)->get();

        return theme_view('delivery::delivery.banner.edit', compact('banner', 'branches'));
    }

    public function update(Request $request, $id)
    {

        $banner = Banner::findOrFail($id);
        $banner->date = $request->date;
        $banner->title = $request->title;
        $banner->description = $request->description;

        if ($request->hasFile('gallery')) {
            if ($banner->gallery && Storage::exists('public/uploads/clients/'.$banner->gallery)) {
                Storage::delete('public/uploads/clients/'.$banner->gallery);
            }
            $file = $request->file('gallery');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/uploads/clients', $filename);
            $banner->gallery = $filename;
        }

        $banner->save();
        custom_fields_save_form('banner', $request, $banner->id);
        activity()->on($banner)
            ->withProperties(['id' => $banner->id])
            ->log('Update Banner');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->to('delivery/banner');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);
        if ($banner->gallery && Storage::exists('public/uploads/clients/'.$banner->gallery)) {
            Storage::delete('public/uploads/clients/'.$banner->gallery);
        }
        $banner->delete();
        activity()->on($banner)
            ->withProperties(['id' => $banner->id])
            ->log('Delete Banner');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->to('delivery/banner');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return Response
     */

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */

    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return Response
     */

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
}
