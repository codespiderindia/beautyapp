<?php

namespace App\Http\Controllers;

// use Tymon\JWTAuth\JWTAuth;

use App\Http\Requests\AccountVerifictionRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\User;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterAuthRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\SocilaLoginRequest;
use Tymon\JWTAuth\Exceptions\JWTException;
use Symfony\Component\HttpFoundation\Response;
use JWTAuthException;
use App\UserDevice;
use Illuminate\Auth\Notifications\ResetPassword;

class AccountController extends Controller
{

    public function register(RegisterAuthRequest $request)
    {
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->username = $request->username;
        $user->mobile_no = $request->mobile;
        $user->password = bcrypt($request->password);
        $user->country_code = $request->country_code;
        $user->save();
        return response()->json([
            'success' => true,
            'data' => $user
        ], Response::HTTP_OK);
    }

    public function login(LoginRequest $request)
    {

        
        $input = $request->only('email', 'password');
        $jwt_token = null;

        if (!$jwt_token = JWTAuth::attempt($input)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or Password',
            ], Response::HTTP_UNAUTHORIZED);
        }

        if ($jwt_token) {
            $user = User::where('email', $request->email)->first();
        }

        if ($user['status'] == 'inactive') {
            return response()->json(['success' => false, 'data' => [], 'error' => ['message' => 'Account is inactive.']]);
        }

        $post = $request->all();
        $post['access_token'] = $jwt_token;
        if (!empty($user)) {
            $result = UserDevice::addUserDevice($post);
        }
        $user['access_token'] = $jwt_token;
        if (!empty($user)) {
            // $user->profile_image = checkUserImage($user->profile_image, 'users');
            return response()->json(['success' => true, 'data' => $user]);
        }
    }

    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate($request['access-token']);
            return response()->json([
                'success' => true,
                'message' => 'User logged out successfully'
            ]);
        } catch (JWTException $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, the user cannot be logged out'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getAuthUser(Request $request)
    {
        $token = request()->header('access-token');
        $user = JWTAuth::toUser($token);
        return response()->json(['success' => true, 'data' => $user]);
    }

    public function socialLogin(SocilaLoginRequest $request)
    {

        $post = $request->all();
        $user = User::where(['provider_id' => $post['source_id']])->first(); // check if this user already signup by this id
        if (empty($user)) {
            $user = new User(); // create class model object and create if this user not exist
            $user->profile = $post['profile_image'];
            $user->provider = $post['type'];
            $user->email = $post['email'];
            $user->name = $post['first_name'] . ' ' . $post['last_name'];
            $user->provider_id = $post['source_id'];
            if ($user->save()) {
                $token = JWTAuth::fromUser($user);
                if ($token) {
                    $post['access_token'] = $token;
                    $post['user_id'] = $user->id;
                    $user = User::find($user->id); // new signup user detail
                    UserDevice::addUserDevice($post); // save device detail as device id,type etc.
                    $user->access_token = $token;
                }
                return response()->json(['success' => true, 'data' => $user, 'message' => '']);
            }
        } else {
            if ($user['status'] == 'inactive') { //restrict user if not active
                return response()->json(['success' => false, 'data' => [], 'error' => ['message' => 'Your account  is not active.']]);
            }
            $token = JWTAuth::fromUser($user); // generate authenticate token
            if ($token) {
                $post['access_token'] = $token;
                $post['user_id'] = $user->id;
                UserDevice::addUserDevice($post); // save device detail as id ,type etc.
                $user['access_token'] = $token;
                // $user['profile_image'] = (!empty($user->profile_image))? checkUserImage($user->profile_image,'users'):$user->social_image;
            }
            return response()->json(['success' => true, 'data' => $user, 'message' => '']);
        }
    }

    public function changePassword(ChangePasswordRequest $request)
    {

        try {
            $token = request()->header('access-token');
            $user = JWTAuth::toUser($token);
            $user->password = bcrypt($request->new_password);
            $user->save();
            $json = ['success' => true, 'data' => [], 'message' => 'Password changed successfully.'];
            return $json;
            // if any error occurs catch will return exception
        } catch (\Exception $e) {
            $json = ['success' => false, 'error' => ['message' => $e->getMessage()]];
            return $json;
        }
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        try {
            $user = User::where('mobile_no', $request->mobile_no)->first();
            if (!empty($user)) {
                $user->password = bcrypt($request->password);
                if ($user->save())
                    return response()->json(['success' => true, 'data' => [], 'message' => 'Password reset successfully.']);
            }
            return response()->json(['success' => FALSE, 'data' => [], 'error' => ['message' => 'Account does not exist.']]);
        } catch (\Exception $e) {
            $json = ['success' => false, 'error' => ['message' => $e->getMessage()]];
            return $json;
        }
    }

    public function verifyMobileUsername(Request $request)
    {

        try {
            if ($request->type == 'mobile') {
                $user = User::where('mobile_no', $request->value)->first();
            } else {
                $user = User::where('username', $request->value)->first();
            }
            if (!empty($user)) {
                if ($request->type == 'mobile') {
                    return response()->json(['success' => FALSE, 'data' => [], 'error' => ['message' => 'Mobile number already has been taken by another user.']]);
                } else {
                    return response()->json(['success' => FALSE, 'data' => [], 'error' => ['message' => 'Username already has been taken by another user']]);
                }
            }
            return response()->json(['success' => true, 'data' => [], 'message' => '']);
        } catch (\Exception $e) {
            $json = ['success' => false, 'error' => ['message' => $e->getMessage()]];
            return $json;
        }
    }

    public function accountVerification(AccountVerifictionRequest $request)
    {

        echo "<pre>";
        print_r($request->all());
        die;
    }
}
