<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
// Model Zone
use Modules\Branch\Entities\Branch;
use Modules\Loan\Entities\HrSetup;

class ManagementHRController extends Controller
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

    // Manage HR Leave
    public function listofleave(Request $request)
    {
        return theme_view('loan::delivery.manage-hr.leave.list_of_leave');
    }

    public function requestleave(Request $request)
    {

        return theme_view('loan::delivery.manage-hr.leave.request_leave');
    }

    public function qrcodelist(Request $request)
    {
        $data = HrSetup::Join('branches', 'branches.id', 'hr_setting.branch_id')->where('hr_setting.branch_id', Auth::user()->branch_id)
            ->where('hr_setting.active', 1)
            ->select('hr_setting.id',
                'hr_setting.lat_qrcode',
                'hr_setting.lng_qrcode',
                'hr_setting.qrcode_id',
                'hr_setting.on_duty_time_moring as on_duty_time',
                'hr_setting.off_duty_time_evening as off_duty_time',
                'branches.name')
            ->first();

        return theme_view('loan::delivery.manage-hr.qrcode.index', compact('data'));
    }

    public function printqrcode(Request $request, $id)
    {
        $data = HrSetup::Join('branches', 'branches.id', 'hr_setting.branch_id')->where('hr_setting.branch_id', Auth::user()->branch_id)
            ->where('hr_setting.active', 1)
            ->select('hr_setting.id',
                'hr_setting.lat_qrcode',
                'hr_setting.lng_qrcode',
                'hr_setting.qrcode_id',
                'hr_setting.on_duty_time_moring as on_duty_time',
                'hr_setting.off_duty_time_evening as off_duty_time',
                'hr_setting.branch_id',
                'branches.name')
            ->first();

        return theme_view('loan::delivery.manage-hr.qrcode.printqrcode', compact('data'));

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

        return theme_view('loan::delivery.banner.edit', compact('banner', 'branches'));
    }

    public function update(Request $request, $id) {}

    public function destroy($id) {}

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
