<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\User;
use App\Appointment;
use App\Lead;
use Illuminate\Http\Request;
use Response;
use App\ProviderLead;
use Carbon\Carbon;
use Validator;
use App\UserWallet;

class AppointmentController extends Controller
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
    public function leads()
    {
        return view('admin.leads.leads');
    }

    public function leadList(Request $request){
        /*$leads = Lead::with(['category','client'])->select('*')->selectRaw('TIMESTAMPDIFF(MINUTE, `created_at`, NOW()) AS diff_minutes')->orderBy('id', 'DESC')->paginate(5);

        $html = \View::make('admin.leads._lead_list', ['leads' =>$leads ])->render();
        return Response::json(['html' => $html]);*/

        if(request()->ajax())
            {
                    $leads = Lead::with(['category','client'])->select('*')->selectRaw('TIMESTAMPDIFF(MINUTE, `created_at`, NOW()) AS diff_minutes');

                return datatables()->of($leads)
                        ->addIndexColumn()
                        ->editColumn('postal_code', function($leads) {
                             return '<a href="https://www.google.com/maps?q='.$leads->postal_code.'" target="_blank">'.$leads->postal_code.'</a>';
                        })
                        ->editColumn('diff_minutes', function($leads) {
                            if($leads->diff_minutes<=10){
                            return "under 10 mins";
                            }
                            if($leads->diff_minutes>10 && $leads->diff_minutes<=30){
                            return "under 30 mins";
                            }

                            if($leads->diff_minutes>30 && $leads->diff_minutes<=60){
                            return "under 60 mins";
                            }

                            if($leads->diff_minutes>60){
                            return "Over 60 mins";
                            }
                        })
                        ->editColumn('action', function($leads) {
                            $editUrl = url('admin/lead/edit/'.$leads->id);
                        //$deleteUrl = url('admin/delete-service/'.$data->id);
                        $button = '<a href="'.$editUrl.'">Discount</a>';

                        return $button;
                        })

                        
                        /*->addColumn('action', function($data){
                        $button = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$data->id.'" data-original-title="Edit" class="edit btn btn-success edit-post">Edit</a>';
                        $button .= '&nbsp;&nbsp;';
                        $button .= '<a href="javascript:void(0);" id="delete-post" data-toggle="tooltip" data-original-title="Delete" data-id="'.$data->id.'" class="delete btn btn-danger">   Delete</a>';
                        return $button;
                        })*/
                        ->rawColumns(['postal_code','action'])
                        ->make(true);

                        
            }
    }

    
    public function editLead(Request $request){

        $lead = Lead::where('id',$request->id)->first();
        return view('admin.leads.edit_lead',['lead'=>$lead]);
    }

    public function updateLead(Request $request){
        $validator = Validator::make($request->all(), [
                'discount_flag' => 'boolean',
                'discount_amt' => 'required_if:discount_flag,1',
              
            ]);
        if(!$validator->passes()){
            $notification = array(
                'message' => 'Please correct errors to save changes.', 
                'type' => 'error'
            );
            return back()->withErrors($validator)->withInput()->with($notification);
        }

        $lead = Lead::where('id',$request->id)->first();
        $lead->price = $request->lead_price;
        $lead->discounted = $request->discount_flag ? 1 : 0;
        $lead->discountCredit = $request->discount_amt ? $request->discount_amt : 0;

        $lead->save();
        return redirect()->to('/admin/leads');
    }


    public function delete(Request $request){
        $service = User::where('id',$request->id)->delete();
        return redirect()->to('/admin/providers');
    }

    public function booking(Request $request)
    {
        return view('admin.Providers.booking',['type'=>$request->type , 'user_id'=>$request->user_id]);
    }

    public function bookingList(Request $request){
        $bookings = Appointment::where('provider_id',$request->user_id)->orderBy('id', 'DESC');
        $bookings = $bookings->paginate(10);
        $html = \View::make('admin.Providers._booking', ['bookings' =>$bookings ,'type'=>$request->type])->render();
        return Response::json(['html' => $html]);
    }

    public function bookingDetail(Request $request){
        $booking =  Appointment::where('id',$request->id)->first();
        // echo "<pre>";
        // print_r($booking);die;
        return view('admin.Providers.booking_detail',['booking'=>$booking]);
      }
    
    public function financeReports()
    {
    return view('admin.finance-reports.reports');
    }

    /*public function credits()
    {
    return view('admin.credits.credits');
    }*/


    public function providerLeadList(Request $request){
        $leads="";
        
        if($request->timescale == 'today'){
            $leads =  ProviderLead::with(['lead','lead.category','lead.client'])->where('provider_id', $request->user_id)->where('status', 'accept')->whereDate('updated_at', Carbon::today())->paginate(5);
        }

        //last week
        if($request->timescale == 'last_week'){

            $AgoDate=Carbon::today()->subDays(13);  
            $NowDate=Carbon::today()->subDays(7);  
            $leads =  ProviderLead::with(['lead','lead.category','lead.client'])->where('provider_id', $request->user_id)->where('status', 'accept')->whereBetween('updated_at', array($AgoDate,$NowDate))->paginate(5);
        }
        //current month
        if($request->timescale == 'current_month'){
            $leads =  ProviderLead::with(['lead','lead.category','lead.client'])->where('provider_id', $request->user_id)->where('status', 'accept')->whereMonth('updated_at', date('m'))->whereYear('updated_at', date('Y'))
            ->paginate(5);
        }
        // last month
        if($request->timescale == 'last_month'){
            $firstDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonth()->toDateString();
            $lastDayofPreviousMonth = Carbon::now()->subMonth()->endOfMonth()->toDateString();
            $leads =  ProviderLead::with(['lead','lead.category','lead.client'])->where('provider_id', $request->user_id)->where('status', 'accept')->whereBetween('updated_at', array($firstDayofPreviousMonth,$lastDayofPreviousMonth))->paginate(5);
        }

        if($request->timescale == 'lifetime' || $request->timescale == ''){
            $leads =  ProviderLead::with(['lead','lead.category','lead.client'])->where('provider_id', $request->user_id)->where('status', 'accept')->paginate(2);
        }

        $html = \View::make('admin.Providers._provider_lead_list', ['leads' =>$leads ])->render();
        return Response::json(['html' => $html]);
    }


    public function providerAppointmentList(Request $request){

        $bookings="";
        
        if($request->timescale == 'today'){
            $bookings =  Appointment::where('provider_id',$request->user_id)->whereDate('date', Carbon::today())->paginate(5);
        }

        // current week
         if($request->timescale == 'current_week'){
             $bookings = Appointment::where('provider_id',$request->user_id)->whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->orderBy('id', 'DESC')->paginate(2);
         }

        //current month
        if($request->timescale == 'current_month'){
            $bookings =  Appointment::where('provider_id',$request->user_id)->whereMonth('date', date('m'))->whereYear('date', date('Y'))->orderBy('id', 'DESC')->paginate(2);
        }

        if($request->timescale == 'lifetime' || $request->timescale == ''){
            $bookings =  Appointment::where('provider_id',$request->user_id)->orderBy('id', 'DESC')->paginate(2);
        }
        
       // $bookings = Appointment::where('provider_id',$request->user_id)->orderBy('id', 'DESC');
       // $bookings = $bookings->paginate(5);
        $html = \View::make('admin.Providers._provider_appointment_list', ['bookings' =>$bookings])->render();
        return Response::json(['html' => $html]);
    }

    function providerEarning(Request $request){
        $providers = User::with('user_role.role');
        $providers = $providers->whereHas('user_role.role', function ($q) {
        $q->where('name', 'provider');
        })->get();

        return view('admin.finance-reports.provider-earning',['providers'=>$providers]);
    }

    function loadProviderEarningList(Request $request){
        $bookings="";

        $Query = Appointment::with('provider')->select('*');
        $Query = $Query->selectRaw('sum(price) as totEarning');


         $timescale = (!empty($_GET["timescale"])) ? ($_GET["timescale"]) : ('');
        $providerId = (!empty($_GET["providerId"])) ? ($_GET["providerId"]) : ('');

       // if(isset($request->providerId) && !empty($request->providerId)){
         if(isset($providerId) && !empty($providerId)){
            $Query = $Query->where('provider_id',$providerId);    
        }

        // Today
        if($timescale == 'today'){
            $Query = $Query->whereDate('date', Carbon::today())->groupBy('date');
        }

        // current week
         if($timescale == 'current_week'){
             $Query = $Query->whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
          }

        // last week
        if($timescale == 'last_week'){

            $AgoDate=Carbon::today()->subDays(13);  
            $NowDate=Carbon::today()->subDays(7);  
           
            $Query = $Query->whereBetween('date',array($AgoDate,$NowDate));
        }
        
            
        // current month
        if($timescale == 'current_month'){
            $Query =  $Query->whereMonth('date', date('m'))->whereYear('date', date('Y'));
        }

        // last month
        if($timescale == 'last_month'){
            $firstDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonth()->toDateString();
            $lastDayofPreviousMonth = Carbon::now()->subMonth()->endOfMonth()->toDateString();
            
            $Query = $Query->whereBetween('date', array($firstDayofPreviousMonth,$lastDayofPreviousMonth));
        }

        if($timescale == 'lifetime' || $timescale == ''){
          //  $Query = $Query->selectRaw('sum(price) as totEarning')->groupBy('provider_id');

        }

        $Query = $Query->groupBy('provider_id');
        $bookings = $Query->paginate(2);
        
        /*$html = \View::make('admin.finance-reports._provider_earning_list', ['bookings' =>$bookings])->render();
        return Response::json(['html' => $html]);*/

        if(request()->ajax())
            {
                    

                return datatables()->of($Query)
                        ->addIndexColumn()
                        ->editColumn('totEarning', function($Query) {
                            return number_format($Query->totEarning,2);
                             
                        })
                        /*->editColumn('diff_minutes', function($leads) {
                            if($leads->diff_minutes<=10){
                            return "under 10 mins";
                            }
                            if($leads->diff_minutes>10 && $leads->diff_minutes<=30){
                            return "under 30 mins";
                            }

                            if($leads->diff_minutes>30 && $leads->diff_minutes<=60){
                            return "under 60 mins";
                            }

                            if($leads->diff_minutes>60){
                            return "Over 60 mins";
                            }
                        })
                        ->editColumn('action', function($leads) {
                            $editUrl = url('admin/lead/edit/'.$leads->id);
                        //$deleteUrl = url('admin/delete-service/'.$data->id);
                        $button = '<a href="'.$editUrl.'">Discount</a>';

                        return $button;
                        })

                        
                        
                        ->rawColumns(['postal_code','action'])*/
                        ->make(true);

                        
            }
    }

    function ProviderCreditPurchase(Request $request){
        $providers = UserWallet::with('user');
       // $providers = User::with('user_role.role');
        $providers = $providers->whereHas('user.user_role.role', function ($q) {
        $q->where('name', 'provider');
        })->groupBy('UserID')->get();

        return view('admin.finance-reports.provider-credit-purchase',['providers'=>$providers]);
    }
    function loadProviderCreditPurchase(Request $request){
        $bookings="";

        $Query = UserWallet::select('*');
        $Query = $Query->selectRaw('sum(Amount) as totPurchase');

       
        if(isset($request->providerId) && !empty($request->providerId)){
            $Query = $Query->where('UserID',$request->providerId);    
        }

        // Today
        if($request->timescale == 'today'){
            $Query = $Query->whereDate('EntryDate', Carbon::today())->groupBy('EntryDate');
        }

        // current week
         if($request->timescale == 'current_week'){
             $Query = $Query->whereBetween('EntryDate', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
          }

        // last week
        if($request->timescale == 'last_week'){

            $AgoDate=Carbon::today()->subDays(13);  
            $NowDate=Carbon::today()->subDays(7);  
           
            $Query = $Query->whereBetween('EntryDate',array($AgoDate,$NowDate));
        }
        
            
        // current month
        if($request->timescale == 'current_month'){
            $Query =  $Query->whereMonth('EntryDate', date('m'))->whereYear('EntryDate', date('Y'));
        }

        // last month
        if($request->timescale == 'last_month'){
            $firstDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonth()->toDateString();
            $lastDayofPreviousMonth = Carbon::now()->subMonth()->endOfMonth()->toDateString();
            
            $Query = $Query->whereBetween('EntryDate', array($firstDayofPreviousMonth,$lastDayofPreviousMonth));
        }

        if($request->timescale == 'lifetime' || $request->timescale == ''){
          //  $Query = $Query->selectRaw('sum(price) as totEarning')->groupBy('provider_id');

        }

        

        $Query = $Query->groupBy('UserID');
        $userWallet = $Query->paginate(2);
        
        $html = \View::make('admin.finance-reports._provider_credit_purchase_list', ['userWallet' =>$userWallet])->render();
        return Response::json(['html' => $html]);
    }

}