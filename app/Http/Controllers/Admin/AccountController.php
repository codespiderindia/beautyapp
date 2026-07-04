<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Admin;
use Response;
use Validator;
use Auth;
use File;
class AccountController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    
    public function changeProfilePicture()
    {
       $userId =  Auth::user()->id;
       $user = Admin::where('id',$userId)->first();
        return view('admin.myaccount.change_profile_picture',['user'=>$user]);
    }

    public function uploadProfilePicture(Request $request){
        $validator = Validator::make($request->all(), [
            'profile_picture' => 'required',
        ]
        );
        if ($validator->fails()) {
            $error_messages = $validator->messages()->all();
            return response()->json(['status'=> false, 'error' => $error_messages], 200);
        }

        $path = public_path() . '/images/admin_profile_picture';
                File::makeDirectory($path, $mode = 0777, true, true);
                if ($request->hasFile('profile_picture')) {
                    $image = $request->profile_picture;
                    $name = time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/images/admin_profile_picture/');
                    $image->move($destinationPath, $name);
                    $userImg = $name;
                }

                $uid =  Auth::user()->id;
                $user = Admin::where('id',$uid)->first();
                $user->profile_picture = $userImg;
                $user->save();

                return response()->json(['status' => true, 'data' => $user]);
    }
  

}
