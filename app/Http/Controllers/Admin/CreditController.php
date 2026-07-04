<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use Response;
use Validator;

class CreditController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    /*public function users()
    {
        return view('admin.users.index');
    }

    public function userList(Request $request){

        $providers = User::with('user_role.role')->orderBy('id', 'DESC');
        $providers = $providers->whereHas('user_role.role', function ($q) {
            $q->where('name', 'client');
         })->paginate(10);
        
        $html = \View::make('admin.users._user_list', ['providerList' =>$providers ])->render();
        return Response::json(['html' => $html]);
    }*/

    public function index(){
        return view('admin.credits.credits');
    }

    public function getUserList(){
        /*$providers = User::with('user_role.role')->orderBy('id', 'DESC');
        $providers = $providers->whereHas('user_role.role', function ($q) {
            $q->where('name', 'client');
         })->paginate(10);
        
        $html = \View::make('admin.credits._user_list', ['providerList' =>$providers ])->render();
        return Response::json(['html' => $html]);*/

        if(request()->ajax())
            {

                $providers = User::with('user_role.role');
                $providers = $providers->whereHas('user_role.role', function ($q) {
                $q->where('name', 'client');
                });

                return datatables()->of($providers)
                         ->addColumn('chk', function ($leads) {
                            return '<input type="checkbox" class="chk cbselected" name="chkRow[]" value="'.$leads->id.'"/>';
                        })
                        ->addColumn('action', function($data){
                        /*$button = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$data->id.'" data-original-title="Edit" class="edit btn btn-success edit-post">Edit</a>';
                        $button .= '&nbsp;&nbsp;';
                        $button .= '<a href="javascript:void(0);" id="delete-post" data-toggle="tooltip" data-original-title="Delete" data-id="'.$data->id.'" class="delete btn btn-danger">   Delete</a>';*/
                        $editUrl = url('admin/credit/edit/'.$data->id);
                        //$deleteUrl = url('admin/delete-service/'.$data->id);
                        $button = '<a href="'.$editUrl.'">Update Credit</a>';
                       // $button .= '<a href="#" id="delBtn">Delete</a>';
                                        
                        return $button;
                        })
                        ->rawColumns(['action','chk'])
                        ->make(true);
            }
    }


    public function editCredit(Request $request){

        $user = User::where('id',$request->id)->first();
        return view('admin.credits.edit_credit',['user'=>$user]);
    }

    public function updateCredit(Request $request){
        $user = User::where('id',$request->id)->first();
        $user->credit_points = $request->credit_points;
        $user->save();
        return redirect()->to('/admin/credits');
    }

    public function sendInvite(Request $request){
       // echo implode(",",$request->deleteids_arr);
       // var_dump($request->deleteids_arr);

        $validator = Validator::make($request->all(), [
            'deleteids_arr' => 'required',

        ]);

        $arr = array('msg' => 'Something went wrong. Please try again!', 'success' => false);
        if($validator->passes()){ 
            $arr = array('msg' => 'Credit Sent Successfully!', 'success' => true);
        }
        return Response()->json($arr);

    }


}
