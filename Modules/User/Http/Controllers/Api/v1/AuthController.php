<?php

/**
 * Created by PhpStorm.
 * User: tj
 * Date: 6/15/19
 * Time: 11:45 AM
 */

namespace Modules\User\Http\Controllers\Api\v1;

use GuzzleHttp\Exception\BadResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Modules\Client\Entities\ClientUser;
use Modules\User\Entities\User;
use Modules\User\Entities\UserToken;
use Nwidart\Modules\Routing\Controller;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function login(Request $request)
    {

        $token = $request->token;

        // $token = Str::random(60);
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $field = '';
        $login = $request->username;
        if (str_contains($login, 'DL')) {
            $field = 'staff_code';

        } elseif (is_numeric($login)) {
            $field = 'phone';

        } elseif (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $field = 'email';
        } else {
            $field = 'name';
        }

        // $field ='';
        //  $login = $request->username;
        // if(str_contains($login, 'DL')){
        //     $field = "staff_code";
        // }
        // elseif (filter_var($login, FILTER_VALIDATE_EMAIL)) {
        //     $field = "email";
        // } else {
        //     $field = "name";
        // }

        if (Auth::attempt([$field => $login, 'password' => $request->password])) {

            try {
                $user = Auth::user();
                $hashedToken = $token;
                // hash('sha256', $token);

                $existingToken = UserToken::where('token', $hashedToken)->first();
                if (! $existingToken) {
                    UserToken::create([
                        'user_id' => $user->id,
                        'token' => $hashedToken,
                        'device_name' => $request->header('User-Agent') ?? 'unknown',
                    ]);
                }
                if (Auth::user()->roles[0]->id == 5) {
                    $permission = 'driver';
                }elseif(Auth::user()->roles[0]->id == 1){
                    $permission = 'admin';
                }
                 else {
                    $permission = 'customer';
                }

                if (Auth::user()->status == 'active') {
                    $response = [
                        'success' => true,
                        'statusCode' => 200,
                        'message' => 'Successfully Login',
                        'data' => [
                            'permission' => $permission,
                            // 'grant_type' => 'password',
                            'token' => $token,
                            // 'username' => $request->username ? $request->username : $request->email,
                            'user_id' => (int) $user->id,
                            'branch_id' => (int) $user->branch_id,
                            // 'otp_expiry_date' => $user->otp_expiry_date,
                            'name' => $user->first_name.' '.$user->last_name,
                            // 'photo'    => '/storage/uploads/'.$user->photo
                        ],

                    ];

                    return $response;
                } else {
                    return response()->json('Invalid login details', 'User Disable');
                }

            } catch (BadResponseException $e) {
                if ($e->getCode() == 400) {
                    return response()->json('Invalid request, please enter username or password', $e->getCode());
                } elseif ($e->getCode() == 401) {
                    return response()->json('Invalid login details', $e->getCode());
                } else {
                    return response()->json('Something went wrong on our server', $e->getCode());
                }
            }
        } else {
            return $response = [
                'success' => false,
                'statusCode' => 200,
                'message' => 'Error Login',
                'error' => 'Unauthorised',
            ];
        }
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'phone' => 'required',
            'last_name' => 'required',
            'branch_id' => 'required',
            'gender' => ['required'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 400);
        } else {
            // $google2fa = app('pragmarx.google2fa');
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'email' => $request->email,
                // "google2fa_secret" => $google2fa->generateSecretKey(),
                'password' => Hash::make($request->password),
                'email_verified_at' => date('Y-m-d H:i:s'),
            ]);
            $role = Role::findByName('client');
            $user->assignRole($role);
            $client = new \Modules\Client\Entities\Client;
            $client->first_name = $user->first_name;
            $client->last_name = $user->last_name;
            $client->created_by_id = Auth::id();
            $client->gender = $user->gender;
            $client->branch_id = $request->branch_id;
            $client->mobile = $user->phone;
            $client->email = $user->email;
            $client->created_date = date('Y-m-d');
            $client->save();
            $client_user = new ClientUser;
            $client_user->client_id = $client->id;
            $client_user->created_by_id = Auth::id();
            $client_user->user_id = $user->id;
            $client_user->save();

            // event(new UserRegistration($user));
            return response()->json(['data' => $user, 'message' => trans_choice('core::general.successfully_saved', 1), 'success' => true]);
        }
    }

    // public function logout()
    // {
    //     auth()->user()->tokens->each(function ($token, $key) {
    //         $token->delete();
    //     });
    //     return response()->json(["success" => true, "message" => "Successfully logged out"]);
    // }

    public function logout(Request $request)
    {
        $token = $request->token;
        $user_id = $request->user_id;
        if (! $token || ! $user_id) {
            return response()->json(['success' => false, 'message' => 'Token and user_id are required'], 400);
        }
        $existingToken = UserToken::where('user_id', $user_id)
            ->where('token', $token)
            ->first();

        if ($existingToken) {
            $existingToken->delete();

            return response()->json(['success' => true, 'message' => 'Successfully logged out']);
        } else {
            return response()->json(['success' => false, 'message' => 'Token not found or already logged out'], 404);
        }
    }

    public function get_user(Request $request)
    {
        $user = User::where('branch_id', $request->branch_id)
            ->selectRaw("id,concat(first_name,' ',last_name) as name,
    email,name as profile,
    phone,
    gender,
    cast(status as nchar(255)) as status,
    cast(branch_id as nchar(255)) as branch_id,
    created_at,
    updated_at,
    cast(photo as nchar(255)) as profilePath,
    '' as policy,
    '' as type ")
            ->get();

        return response()->json(['data' => $user], 200);
    }
}
