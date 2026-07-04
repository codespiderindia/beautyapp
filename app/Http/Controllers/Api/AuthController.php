<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\User;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;
use App\Service;
use App\Country;
use App\UserAvailabilitiy;
use App\OfferedService;

class AuthController extends Controller
{
    public $successStatus = 200;

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'c_password' => 'required|same:password',
        ], 
        ['c_password.same'=> 'Password and confirm password should be same.']
        );
        if ($validator->fails()) {
            $error_messages = $validator->messages()->all();
            return response()->json(['status'=> false, 'error' => $error_messages], 200);
        }
        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);
        if ($user) {
            $userRole = UserRole::create(['user_id'=> $user->id, 'role_id' => $input['role_id']]);
        }
        $token = $user->createToken('AppName')->accessToken;
        return response()->json(['status'=> true, 'token' => $token, 'data' => $user], $this->successStatus);
    }

    
    public function clienRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'c_password' => 'required|same:password',
        ], 
        ['c_password.same'=> 'Password and confirm password should be same.']
        );
        if ($validator->fails()) {
            $error_messages = $validator->messages()->all();
            return response()->json(['status'=> false, 'error' => $error_messages], 200);
        }
        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);
        if ($user) {
            $userRole = UserRole::create(['user_id'=> $user->id, 'role_id' => $input['role_id']]);
        }
        $token = $user->createToken('AppName')->accessToken;
        return response()->json(['status'=> true, 'token' => $token, 'data' => $user], $this->successStatus);
    }

    public function login()
    {
        if (Auth::attempt(['email' => request('email'), 'password' => request('password')])) {
            $user = Auth::user();
            $token = $user->createToken('AppName')->accessToken;
            return response()->json(['status'=> true, 'token' => $token, 'data' => $user], $this->successStatus);
        } else {
            return response()->json(['status'=> false, 'error' => 'Unauthorised'], 401);
        }
    }

    public function getUser()
    {
        $user = Auth::user()->load('user_role');
        $user->role_name = $user->user_role->role->name;
        //print_r($user);die;
        return response()->json(['status'=> true, 'data' => $user], $this->successStatus);
    }

    public function client_profile_update(Request $request)
    {
        $user = User::find($request->user_id);
        $step = $request->last_step;
        
        if ($step == 1) {
            $user->address = $request->address;
            $user->postcode = $request->postcode;
            $user->city = $request->city;
            $user->country = $request->country;
            $user->last_step = 2;
        }

        if ($step == 2) {
            $user->phone = $request->phone_number;
            $n = 6;

            $action = $request->action;
            switch ($action) {
                /*case "resend":
                    $otp = $this->generateNumericOTP($n, $user->id);
                    $user->otp = $otp;
                    $user->last_step = 5;
                    break;*/
                case "verify":
                    $otp = $user->mobile_otp;
                    if ($otp != $request->mobile_otp) {
                    return response()->json(['status'=> false, 'msg' => 'Invalid mobile otp'], 200);
                    }
                    $user->phone_verified = 1;
                    $user->last_step = 3;
                    $user->mobile_otp = '';
                    break;
                default:
                    $otp = $this->generateNumericOTP($n, $user->id);
                    $user->mobile_otp = $otp;
                    $user->last_step = 2;
                    break;

            }
        }

        if ($step == 3) {
           // $user->phone = $request->phone_number;
            $n = 6;

            $action = $request->action;
            switch ($action) {
                case "verify":
                    $otp = $user->email_otp;
                    if ($otp != $request->email_otp) {
                    return response()->json(['status'=> false, 'msg' => 'Invalid email otp'], 200);
                    }
                    $user->email_verified = 1;
                    $user->last_step = 4;
                    $user->email_otp = '';
                    break;
                default:
                    $otp = $this->generateNumericOTP($n, $user->id);
                    $user->email_otp = $otp;
                    $user->last_step = 3;
                    break;

            }

        }
        $user->save();
        //print_r($user);die;
        return response()->json(['status'=> true, 'msg' => 'OTP invalid', 'data' => $user], 200);
    }

    public function profile_update(Request $request)
    {
        $user = User::find($request->user_id);
        //print_r($user);die;
        $step = $request->last_step;
        
        if ($step == 1) {
            $user->address = $request->address;
            $user->postcode = $request->postcode;
            $user->city = $request->city;
            $user->country = $request->country;
            $user->last_step = 2;
        }

        if ($step == 2) {
            $user->travel_radius = $request->travel_radius;
            $user->last_step = 3;
        }

        if ($step == 3) {
            $user->last_step = 4;
            $services_input = $request->offered_services;
            if (!empty($services_input)) {
                $arr = explode(',', $services_input);
                foreach ($arr as $key => $value) {
                    $offered_services= new OfferedService;
                    $offered_services->user_id = $user->id;
                    $offered_services->service_id = $value;
                    $offered_services->save();
                }
            }
        }

        if ($step == 4) {
            
            $availability_arr = $request->user_availability;
            $arr = [];
            if(!empty($availability_arr)) {
                foreach ($availability_arr as $key => $value) {
                    $user_availability= new UserAvailabilitiy;
                    $user_availability->user_id = $user->id;
                    $user_availability->day = $key;
                    $user_availability->start_time = $value['start'];
                    $user_availability->end_time = $value['end'];
                    $user_availability->save();
                }
            }
            $user->last_step = 5;
        }

        if ($step == 5) {
            $user->phone = $request->phone_number;
            $n = 6;

            $action = $request->action;
            switch ($action) {
                /*case "resend":
                    $otp = $this->generateNumericOTP($n, $user->id);
                    $user->otp = $otp;
                    $user->last_step = 5;
                    break;*/
                case "verify":
                    $otp = $user->mobile_otp;
                    if ($otp != $request->mobile_otp) {
                    return response()->json(['status'=> false, 'msg' => 'Invalid mobile otp'], 200);
                    }
                    $user->phone_verified = 1;
                    $user->last_step = 6;
                    break;
                default:
                    $otp = $this->generateNumericOTP($n, $user->id);
                    $user->mobile_otp = $otp;
                    $user->last_step = 5;
                    break;

            }

        }

        if ($step == 6) {
           // $user->phone = $request->phone_number;
            $n = 6;

            $action = $request->action;
            switch ($action) {
                case "verify":
                    $otp = $user->email_otp;
                    if ($otp != $request->email_otp) {
                    return response()->json(['status'=> false, 'msg' => 'Invalid email otp'], 200);
                    }
                    $user->email_verified = 1;
                    $user->last_step = 7;
                    break;
                default:
                    $otp = $this->generateNumericOTP($n, $user->id);
                    $user->email_otp = $otp;
                    $user->last_step = 6;
                    break;

            }

        }

        /*if ($step == 6) {
            $otp = $user->otp;

            if ($otp != $request->otp) {
                return response()->json(['status'=> false, 'msg' => 'OTP invalid'], 200);
            }
            $user->user_verified = 1;
            $user->last_step = 7;
        }*/

        $user->save();
        //print_r($user);die;
        return response()->json(['status'=> true, 'msg' => 'OTP invalid', 'data' => $user], 200);
    }

    // Function to generate OTP 
    public function generateNumericOTP($n, $user_id) { 
          
        // Take a generator string which consist of 
        // all numeric digits 
        $generator = "1357902468"; 
      
        $result = ""; 
      
        for ($i = 1; $i <= $n; $i++) { 
            $result .= substr($generator, (rand()%(strlen($generator))), 1); 
        } 
        /*$user_otp = User::find($user_id);
        $user_otp->otp = $result;
        $user_otp->save();*/
        // Return result 
        return $result; 
    } 

    public function socialLogin(Request $request)
    {
//echo $request->provider;
        //echo $request->provider_id;

        $user = User::where('provider_id', $request->provider_id)->first();
        if (!$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'provider' => $request->provider,
                'provider_id' => $request->provider_id,
            ]);
        }
        //$success['token'] = $user->createToken('AppName')->accessToken;
        //return response()->json(['success' => $success], $this->successStatus);
        $token = $user->createToken('AppName')->accessToken;
        return response()->json(['status'=> true, 'token' => $token, 'data' => $user], $this->successStatus);
        

//var_dump(request('provider'));
        //var_dump(request('provider_id'));
        //  var_dump(request('test'));die;
        //var_dump($request->all());

        //$uInfo = Socialite::driver($provider)->user();
        // $user = $this->findOrCreate($uInfo,$provider);
        // auth()->login($user);

        // function findOrCreate($uInfo,$provider){
        /* $user = User::where('provider_id', request('provider_id'))->first();
        if (!$user) {
        $user = User::create([
        'name'     => $uInfo->name,
        'email'    => $uInfo->email,
        'provider' => $provider,
        'provider_id' => $uInfo->id
        ]);
        }
        return $user;*/
        // }

    }

    public function logout(Request $request)
    {
        if (Auth::user()) {
            $user = Auth::user()->token();
            $user->revoke();

            return response()->json([
                'status' => true,
                'message' => 'Logout successfully',
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Unable to Logout',
            ]);
        }
    }

    public function services_list(){
        $services = Service::all('id','service_name');
        return response()->json([
                'success' => true,
                'data' => $services,
                'message' => 'Services retrieved successfully.'
            ],200);

    }

    public function country_list(){
        $countries = Country::all();
        return response()->json([
                'success' => true,
                'data' => $countries,
                'message' => 'Countries retrieved successfully.'
            ],200);

    }
}
