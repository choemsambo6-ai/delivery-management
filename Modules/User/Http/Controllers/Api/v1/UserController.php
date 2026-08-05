<?php

namespace Modules\User\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\CustomField\Entities\CustomField;
use Modules\User\Entities\User;
use Modules\Client\Entities\Client;

use Modules\User\Transformers\UsersListCollection;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * UserController constructor.
     */
    // public function __construct()
    // {
    //     $this->middleware('auth:api');
    //     $this->middleware(['permission:user.users.index'])->only(['index', 'show', 'get_users']);
    //     $this->middleware(['permission:user.users.create'])->only(['create', 'store']);
    //     $this->middleware(['permission:user.users.edit'])->only(['edit', 'update']);
    //     $this->middleware(['permission:user.users.destroy'])->only(['destroy']);

    // }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $limit = $request->limit ? $request->limit : 20;
        $data = User::paginate($limit);

        return response()->json([$data]);
    }

    public function get_users(Request $request)
    {
        if ($request->limit) {
            $limit = $request->limit;
        } else {
            $limit = '';
        }
        if ($request->offset) {
            $offset = $request->offset;
        } else {
            $offset = '';
        }
        $data = User::when($offset, function ($query) use ($offset) {
            $query->offest($offset);
        })->when($limit, function ($query) use ($limit) {
            $query->limit($limit);
        })->get();

        return new UsersListCollection($data);
    }

    public function get_custom_fields()
    {
        $custom_fields = CustomField::where('category', 'add_user')->where('active', 1)->get();

        return response()->json(['data' => $custom_fields]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'gender' => ['required'],
            'phone' => ['numeric'],
            'roles' => ['required', 'array'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
            'photo' => ['image', 'mimes:jpg,jpeg,png'],
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 400);
        } else {
            $credentials = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'email' => $request->email,
                'notes' => $request->notes,
                'address' => $request->address,
                'password' => Hash::make($request->password),
                'email_verified_at' => date('Y-m-d H:i:s'),
            ];
            if ($request->hasFile('photo')) {
                $file_name = $request->file('photo')->store('public/uploads');
                $credentials['photo'] = basename($file_name);
            }
            if ($request->is_allow_full == 'on') {
                $credentials['is_allow_full'] = 1;
            } else {
                $credentials['is_allow_full'] = 0;
            }
            $user = User::create($credentials);
            // attach client role
            $user->syncRoles($request->roles);
            custom_fields_save_form('add_user', $request, $user->id);

            // if client, add client to database
            return response()->json(['data' => $user, 'message' => trans_choice('core::general.successfully_saved', 1), 'success' => true]);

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
        $user = User::find($id);
        $custom_fields = custom_fields_build_data_for_json(CustomField::where('category', 'add_user')->where('active', 1)->get(), $user);
        $user->custom_fields = $custom_fields;

        return response()->json(['data' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        $custom_fields = custom_fields_build_data_for_json(CustomField::where('category', 'add_user')->where('active', 1)->get(), $user);
        $user->custom_fields = $custom_fields;

        return response()->json(['data' => $user]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        $validator = Validator::make($request->all(), [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'gender' => ['required'],
            'phone' => ['numeric'],
            'roles' => ['required', 'array'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'photo' => ['image', 'mimes:jpg,jpeg,png'],
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 400);
        } else {
            $credentials = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'email' => $request->email,
                'notes' => $request->notes,
                'address' => $request->address,
            ];
            if (! empty($request->password)) {
                $credentials['password'] = Hash::make($request->password);
            }
            if ($request->hasFile('photo')) {
                $file_name = $request->file('photo')->store('public/uploads');
                if ($user->photo) {
                    Storage::delete('public/uploads/'.$user->photo);
                }
                $credentials['photo'] = basename($file_name);
            }
            if ($request->is_allow_full == 'on') {
                $credentials['is_allow_full'] = 1;
            } else {
                $credentials['is_allow_full'] = 0;
            }
            $user->syncRoles($request->roles);
            $user->update($credentials);
            custom_fields_save_form('add_user', $request, $user->id);

            return response()->json(['data' => $user, 'message' => trans_choice('core::general.successfully_saved', 1), 'success' => true]);

        }
    }

    public function edit_profile()
    {
        $user = Auth::user();

        return response()->json(['data' => $user]);
    }

    public function profile(Request $request)
    {
       
        if($request->id !='null'){
            
        $user = User::
        selectRaw("
        id,
        concat(first_name,' ',last_name) as name,
        email,
        concat(first_name,' ',last_name) as profile,
        phone,
        gender,
        status,
        branch_id,
        created_at,
        photo,
        'null' as profile_path,
        updated_at
        ,'' as policy,
        'driver' as type,
        '' as emailVerifiedAt
       
         ")
         
        ->where('id',$request->id)->first();
        if ($user && $user->photo) {
                $user->profile_path = asset('public/uploads/' . $user->photo);
            }
        //$contract_us = DB::table("settings")->where('name','Telegram')->first();

         $contract_us = \Modules\Setting\Entities\Setting::whereIn('setting_key', [
            'core.company_logo',
            'core.company_name',
            'core.company_name_eng',
            'core.company_address_khr',
            'core.company_email',
            'core.company_address',
            'core.telegram',
            'core.company_phone'
        ])->pluck('setting_value', 'setting_key');
        $contract_us = $contract_us->toArray();
        if (!empty($contract_us['core.company_logo'])) {
            $contract_us['core.company_logo'] =
                asset('uploads/' . $contract_us['core.company_logo']);
        }
        $usertest = User::where('id',$request->id)->first();
        $roles = Role::all();

        $selected_roles = $usertest->roles->map(function ($item) {
                    return $item->id;
                })->toArray();

        if(!empty($usertest->client_id)){
               $type = "customer";
        }else{
             if($usertest->roles[0]->id ==5){
                $type = "driver";
            }else{
                $type = "customer";
            }

        }
        // Clients telegram 2 conditions URL and Username for API
        $telegram = null;
        if (!empty($usertest->client_id)) {
            $client = Client::select('telegram')->where('id', $usertest->client_id)->first();
            $telegramValue = trim((string) ($client->telegram ?? ''));

            if ($telegramValue !== '') {
                if (Str::startsWith($telegramValue, '@')) {
                    $telegramUsername = ltrim($telegramValue, '@');
                    $telegram = $telegramUsername !== '' ? 'https://t.me/' . $telegramUsername : null;
                } elseif (Str::startsWith($telegramValue, ['http://', 'https://'])) {
                    $telegram = $telegramValue;
                } else {
                    $telegram = 'https://' . ltrim($telegramValue, '/');
                }
            }
        }

        $user->telegram = $telegram;

        $data = [
           "contract_us"=>$contract_us,
            "user" => $user,
            "type" => $type
        ];
        }else{
            $data = [
            "contract_us"=>[],
            "user" => [],
            "type" => []
        ];
        }
        return response()->json($data);
    }

    //  public function yourProfileUpdated(Request $request)
    //         {

    //         $userId = $request->user_id;
    //         $user = User::find($userId);

    //         $rules = [];

    //          if ($request->hasFile('photo')) {
    //             $rules['photo'] = 'nullable|image|mimes:jpg,jpeg,png|max:2048';
    //         }
    //         if ($request->filled('old_password')) {
    //             $rules['old_password']     = 'required|string';
    //             $rules['password']         = 'required|string|min:6|different:old_password';
    //             $rules['confirm_password'] = 'required_with:password|same:password|string|min:6';
    //         }
    //         $validator = Validator::make($request->all(), $rules);
    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'errors'  => $validator->errors()
    //             ], 422);
    //         }
    //         // =========================
    //         // UPDATE PHOTO
    //      if ($request->hasFile('photo')) {
    //         \Log::info('Photo detected in request.');
    //         // Delete old photo if it exists
    //         if (!empty($user->photo) && Storage::exists('public/uploads/' . $user->photo)) {
    //             Storage::delete('public/uploads/' . $user->photo);
    //             \Log::info('Old photo deleted: ' . $user->photo);
    //         }
    //         // Store new photo
    //         $filePath = $request->file('photo')->store('public/uploads'); // stored in storage/app/public/uploads
    //         $filename = basename($filePath);
    //         $user->photo = $filename;

    //         \Log::info('New photo stored as: ' . $filename);
    //     } else {
    //         \Log::warning('No file detected for "photo" field.');
    //     }
    //         // =========================
    //         // UPDATE PASSWORD
    //         // =========================
    //         if ($request->filled('old_password')) {
    //             if (!Hash::check($request->old_password, $user->password)) {
    //                 return response()->json([
    //                     'success' => false,
    //                     'message' => 'Wrong old password.'
    //                 ], 400);
    //             }

    //             $user->password = Hash::make($request->password);
    //         }

    //         // Save updates

    //         $user->save();
    //        $photoUrl = $user->photo ? asset('storage/uploads/' . $user->photo) : null;
    //         // =========================
    //         // RESPONSE WITH FULL PHOTO PATH
    //         // =========================

    //      return response()->json([
    //             'success' => true,
    //             'message' => 'Profile updated successfully.',
    //             'data'    => [
    //                 'id'       => $user->id,
    //                 'name'     => $user->name,
    //                 'email'    => $user->email,
    //                 'photoUrl' => $photoUrl

    //             ]
    //         ]);
    //     }
    public function yourProfileUpdated(Request $request)
    {
        $userId = $request->user_id;
        $user = User::find($userId);

        $rules = [
            // 'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        if ($request->filled('old_password')) {
            $rules['old_password'] = 'required|string';
            $rules['password'] = 'required|string|min:6|different:old_password';
            $rules['confirm_password'] = 'required_with:password|same:password|string|min:6';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // =========================
        // UPDATE PHOTO
        // =========================
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if (! empty($user->photo) && Storage::exists('public/uploads/'.$user->photo)) {
                Storage::delete('public/uploads/'.$user->photo);
            }

            // Store new photo
            $filePath = $request->file('photo')->store('public/uploads');
            $user->photo = basename($filePath);

        }

        // =========================
        // UPDATE PASSWORD
        // =========================
        if ($request->filled('old_password')) {
            if (! Hash::check($request->old_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Wrong old password.',
                ], 400);
            }

            $user->password = Hash::make($request->password);
        }

        // Save updates
        $user->save();

        // =========================
        // RESPONSE WITH FULL PHOTO PATH
        // =========================
        $photoUrl = $user->photo ? asset('storage/uploads/'.$user->photo) : null;

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'photoUrl' => $photoUrl,
            ],
        ]);
    }

    public function update_profile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'email' => 'required|unique:users,email,'.$user->id,
            'first_name' => 'required',
            'last_name' => 'required',
            'gender' => 'required',
            'photo' => ['image', 'mimes:jpg,jpeg,png'],
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 400);
        } else {
            $credentials = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'address' => $request->address,
                'phone' => $request->phone,
                'gender' => $request->gender,

            ];
            if ($request->hasFile('photo')) {
                $file_name = $request->file('photo')->store('public/uploads');
                if ($user->photo) {
                    Storage::delete('public/uploads/'.$user->photo);
                }
                $credentials['photo'] = basename($file_name);
            }
            if (! empty($request->password)) {
                $credentials['password'] = Hash::make($request->password);
            }

            $user->update($credentials);

            return response()->json(['data' => $user, 'message' => trans_choice('core::general.successfully_saved', 1), 'success' => true]);
        }
    }

    public function get_user_clients()
    {
        return response()->json(['data' => auth()->user()], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        User::destroy($id);

        return response()->json(['success' => true, 'message' => trans_choice('core::general.successfully_deleted', 1)]);
    }
}
