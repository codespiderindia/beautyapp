<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use DB;
use App\User;
use App\Service;
use App\ProviderService;
use App\Appointment;
use App\ProviderLead;
use App\EmergencyAlerts;
use Carbon\Carbon;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
       

        $result = [];

       $awaitingProviders = User::with(['user_role','user_role.role'])->whereHas('user_role.role',function($q){
        $q->where('name','provider');
        })->where('all_document_uploaded',0)->count();
        $result['awaitingProviders'] = $awaitingProviders;

       $verifiedProviders = User::with(['user_role','user_role.role'])->whereHas('user_role.role',function($q){
            $q->where('name','provider');
            })->where('all_document_uploaded',1)->count();
        $result['verifiedProviders'] = $verifiedProviders;

       $temporarayPostCode = User::with(['providerLocation','user_role.role'])->whereHas('providerLocation',function($q){
                  $q->where('status','active');
                })->count();
        $result['temporarayPostCode'] = $temporarayPostCode;

        $blockedProviders = User::with(['user_role','user_role.role'])->whereHas('user_role.role',function($q){
        $q->where('name','provider');
        })->where('block',1)->count();
        $result['blockedProviders'] = $blockedProviders;

        $category = [];

        $services = Service::where('status',1)->get();
        foreach($services as $value){
            $category[$value->service_name] = ProviderService::where('category_id',$value->id)->count();

        }
        $result['category'] = $category;

        $rescheduledByUser = Appointment::with(['recheduledBy.user_role.role'])->whereHas('recheduledBy.user_role.role',function($q){
            $q->where('name','client');
        })->where('is_rescheduled',1)->count();
        $result['rescheduledByUser'] = $rescheduledByUser;

        $rescheduledByProvider = Appointment::with(['recheduledBy.user_role.role'])->whereHas('recheduledBy.user_role.role',function($q){
            $q->where('name','provider');
        })->where('is_rescheduled',1)->count();
        $result['rescheduledByProvider'] = $rescheduledByProvider;

        $canceldByProvider = Appointment::with(['canceledBy.user_role.role'])->whereHas('canceledBy.user_role.role',function($q){
            $q->where('name','provider');
        })->count();
        $result['canceldByProvider'] = $canceldByProvider;

        $emergencyAlerts = EmergencyAlerts::count();
        $result['emergencyAlerts'] = $emergencyAlerts;

       /* Appointments*/
       $now = Carbon::now()->format('Y-m-d H:i:s');
       $plusTenMins = Carbon::now()->addMinutes(10)->format('Y-m-d H:i:s');
       $plusThirtyMins = Carbon::now()->addMinutes(30)->format('Y-m-d H:i:s');
       $plusSixtyMins = Carbon::now()->addMinutes(60)->format('Y-m-d H:i:s');

       $appointment_in_10_mins = Appointment::whereBetween('appointment_datetime',[$now,$plusTenMins])->count();
       $appointment_in_30_mins = Appointment::whereBetween('appointment_datetime',[$now,$plusThirtyMins])->count();
       $appointment_in_60_mins = Appointment::whereBetween('appointment_datetime',[$now,$plusSixtyMins])->count();
       $appointment_over_60_mins = Appointment::where('appointment_datetime', '>',$plusSixtyMins)->count();

        $result['appointment_in_10_mins'] = $appointment_in_10_mins;     
        $result['appointment_in_30_mins'] = $appointment_in_30_mins;     
        $result['appointment_in_60_mins'] = $appointment_in_60_mins;     
        $result['appointment_over_60_mins'] = $appointment_over_60_mins;     


       return view('admin.dashboard',['result'=>$result]);
    }

    public function getAppointments(Request $request){

         // today
         if($request->type == 'today'){
         $appointments = Appointment::whereDate('date', Carbon::today())->count();
         }

         // yesteday
         if($request->type == 'yesterday'){
           $appointments = Appointment::whereDate('date', Carbon::yesterday())->count();
         }
         
         // current week
         if($request->type == 'current_week'){
             $appointments = Appointment::whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
         }
         //last week
         if($request->type == 'last_week'){
            $AgoDate=Carbon::today()->subDays(13);  
            $NowDate=Carbon::today()->subDays(7);  
            $appointments = Appointment::whereBetween('date', array($AgoDate,$NowDate))->count();
         }
             //current month
         if($request->type == 'current_month'){
           $appointments = Appointment::whereMonth('date', date('m'))->whereYear('date', date('Y'))->count();
          }
         // last month
         if($request->type == 'last_month'){
            $firstDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonth()->toDateString();
            $lastDayofPreviousMonth = Carbon::now()->subMonth()->endOfMonth()->toDateString();
            $appointments = Appointment::whereBetween('date', array($firstDayofPreviousMonth,$lastDayofPreviousMonth))->count();
         }
         // last 6 month
         if($request->type == 'last_six_month'){
            $firstDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonth(6)->toDateString();
            $lastDayofPreviousMonth = Carbon::now()->subMonth()->endOfMonth()->toDateString();
            $appointments = Appointment::whereBetween('date', array($firstDayofPreviousMonth,$lastDayofPreviousMonth))->count();
         }

       return  response()->json(['success'=>true,'count'=> $appointments]);
    }

    public function getLeadsCount(Request $request)
    {

          if($request->type == 'today'){
            $providerLeads = ProviderLead::whereDate('created_at', Carbon::today())->count();
          }
 
          // yesteday
          if($request->type == 'yesterday'){
            $providerLeads = ProviderLead::whereDate('created_at', Carbon::yesterday())->count();
          }
          
          // current week
          if($request->type == 'current_week'){
              $providerLeads = ProviderLead::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
          }
          //last week
          if($request->type == 'last_week'){
             $AgoDate=Carbon::today()->subDays(13);  
             $NowDate=Carbon::today()->subDays(7);  
             $providerLeads = ProviderLead::whereBetween('created_at', array($AgoDate,$NowDate))->count();
          }
              //current month
          if($request->type == 'current_month'){
            $providerLeads = ProviderLead::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
           }
          // last month
          if($request->type == 'last_month'){
             $firstDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonth()->toDateString();
             $lastDayofPreviousMonth = Carbon::now()->subMonth()->endOfMonth()->toDateString();
             $providerLeads = ProviderLead::whereBetween('created_at', array($firstDayofPreviousMonth,$lastDayofPreviousMonth))->count();
          }
          // last 6 month
          if($request->type == 'last_six_month'){
             $firstDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonth(6)->toDateString();
             $lastDayofPreviousMonth = Carbon::now()->subMonth()->endOfMonth()->toDateString();
             $providerLeads = ProviderLead::whereBetween('created_at', array($firstDayofPreviousMonth,$lastDayofPreviousMonth))->count();
          }

       return  response()->json(['success'=>true,'count'=> $providerLeads]);
    }
}