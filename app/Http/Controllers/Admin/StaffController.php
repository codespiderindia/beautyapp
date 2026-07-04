<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Admin;
use Response;
use Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class StaffController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    
    public function index()
    {
        return view('admin.staff.index');
    }

    public function addStaff()
    {
        return view('admin.staff.add');
    }

    public function saveStaff(Request $request)
    {
        //return view('admin.staff.add');
        $validator = Validator::make($request->all(), [
                'staff_name' => 'required',
                'staff_email' => 'required|email|unique:admins,email',
               
            ]);
        $validator->validate();

        $staff = new Admin();
        $staff->name = $request->staff_name;
        $staff->email = $request->staff_email;
        //$password = generateRandomString(8);
        $password = "secret";
        $staff->password = Hash::make($password);
        $staff->utype = 'staff';
        if($staff->save()){

            $data = [];
        
        $data['name'] = $request->staff_name;
        $data['email'] = $request->staff_email;
        $data['password'] = $password;
        $data['subject'] = 'Staff Account Created';

            Mail::send('emails.staffAccountCreated', ['data' =>$data], function ($message) use ($data) {
                    $message->to('manojgorasya@gmail.com')
                    ->from('manoj.webcrushing@gmail.com', 'Beautyapp')
                    ->subject($data['subject']);
        });

        $notification = array(
        'message' => 'Staff added successfully!', 
        'alert-type' => 'success'
        );

        return redirect()->to('/admin/staff')->with($notification);
        }

         
    }


public function staffList(Request $request){

        if(request()->ajax())
            {
                    $staff = Admin::where('utype','staff')->where('deleted',0);
                   /* $providers = $providers->whereHas('user_role.role', function ($q) {
                    $q->where('name', 'client');
                    });*/

                return datatables()->of($staff)
                        ->addColumn('action', function($data){
                         $editUrl = url('admin/staff/edit/'.$data->id);
                         $button = '<a href="'.$editUrl.'">Edit</a> ';

                         $deleteUrl = url('admin/staff/delete/'.$data->id);
                        $button .= ' <a href="'.$deleteUrl.'">Delete</a>';
                       

                        return $button;
                        })
                        ->rawColumns(['action'])
                        ->make(true);
            }
    }


    public function editStaff(Request $request){
           
        $user = Admin::where('id',$request->id)->first();
        return view('admin.staff.edit',['staff'=>$user]);

    }

    public function updateStaff(Request $request){
           $validator = Validator::make($request->all(), [
                'staff_name' => 'required',
            
            ]);
        $validator->validate();

        $staff = Admin::where('id',$request->id)->first();
        $staff->name = $request->staff_name;
        $staff->save();
       
       $notification = array(
        'message' => 'Staff updated successfully!', 
        'alert-type' => 'success'
        );

        return redirect()->to('/admin/staff')->with($notification);

    }

    public function deleteStaff(Request $request){

        $staff = Admin::where('id',$request->id)->first();
        $staff->deleted = 1;
        $staff->save();
       
       $notification = array(
        'message' => 'Staff deleted successfully!', 
        'alert-type' => 'success'
        );

        return redirect()->to('/admin/staff')->with($notification);

    }





}
