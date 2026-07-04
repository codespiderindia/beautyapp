<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use Response;
use App\Lead;

class UserController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    
    public function users()
    {
        return view('admin.users.index');
    }

    public function userList_old(Request $request){

        $providers = User::with('user_role.role')->orderBy('id', 'DESC');
        $providers = $providers->whereHas('user_role.role', function ($q) {
            $q->where('name', 'client');
         })->paginate(10);
        
        $html = \View::make('admin.users._user_list', ['providerList' =>$providers ])->render();
        return Response::json(['html' => $html]);
    }


public function userList(Request $request){

        if(request()->ajax())
            {
                    $providers = User::with('user_role.role');
                    $providers = $providers->whereHas('user_role.role', function ($q) {
                    $q->where('name', 'client');
                    });

                return datatables()->of($providers)
                        ->addColumn('action', function($data){
                        $button = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$data->id.'" data-original-title="Edit" class="edit btn btn-success edit-post">Edit</a>';
                        $button .= '&nbsp;&nbsp;';
                        $button .= '<a href="javascript:void(0);" id="delete-post" data-toggle="tooltip" data-original-title="Delete" data-id="'.$data->id.'" class="delete btn btn-danger">   Delete</a>';
                        return $button;
                        })
                        ->addColumn('bookings', function($data){
                        
                        $button = '<a href="javascript:void(0);" data-toggle="tooltip" data-original-title="Delete" data-id="'.$data->id.'" class="vbooking btn btn-danger">View</a>';
                        return $button;
                        })
                        ->rawColumns(['action','bookings'])
                        ->make(true);
            }
    }



public function loadLeadHistory(Request $request){
        $leads = Lead::with(['category','client'])->select("*", "users.name as provider_name")->where('client_id',$request->user_id)->leftJoin('appointments', 'appointments.lead_id', '=', 'leads.id')->leftJoin('users', 'users.id', '=', 'appointments.provider_id')->orderBy('leads.id', 'DESC')->paginate(2);

        //$bookings = Appointment::where('provider_id',$request->user_id)->orderBy('id', 'DESC');
       // $bookings = $bookings->paginate(10);

        $html = \View::make('admin.users._lead_history', ['leads' =>$leads,'uid' => $request->user_id])->render();
        return Response::json(['html' => $html]);
    }

}
