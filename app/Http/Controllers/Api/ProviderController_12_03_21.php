<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AddProviderService;
use App\Http\Requests\DocumentRequest;
use File;
use App\ProviderDocument;
use App\ProviderService;
use App\Appointment;
use Auth;
use DB;
use App\Http\Requests\CreateAppointmentRequest;
use App\User;
use App\Lead;
use App\ProviderLead;
use App\AppointmentRating;

class ProviderController extends Controller
{

    public function upoadDocument(DocumentRequest $request)
    {

        $path = public_path() . '/images/identity_proof';
        File::makeDirectory($path, $mode = 0777, true, true);
        if ($request->hasFile('identity_proof')) {
            $image = $request->identity_proof;
            $name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/images/identity_proof/');
            $image->move($destinationPath, $name);
            $post['identity_proof'] = $name;
        }
        $path = public_path() . '/images/address_proof';
        File::makeDirectory($path, $mode = 0777, true, true);
        if ($request->hasFile('address_proof')) {
            $image = $request->address_proof;
            $name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/images/address_proof/');
            $image->move($destinationPath, $name);
            $post['address_proof'] = $name;
        }


        $path = public_path() . '/images/right_to_work_proof';
        File::makeDirectory($path, $mode = 0777, true, true);
        if ($request->hasFile('right_to_work_proof')) {
            $image = $request->right_to_work_proof;
            $name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/images/right_to_work_proof/');
            $image->move($destinationPath, $name);
            $post['right_to_work_proof'] = $name;
        }
        $path = public_path() . '/images/qualification';
        File::makeDirectory($path, $mode = 0777, true, true);
        if ($request->hasFile('qualification')) {
            $image = $request->qualification;
            $name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/images/qualification/');
            $image->move($destinationPath, $name);
            $post['qualification'] = $name;
        }
        $path = public_path() . '/images/insurance_certificate';
        File::makeDirectory($path, $mode = 0777, true, true);
        if ($request->hasFile('insurance_certificate')) {
            $image = $request->insurance_certificate;
            $name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/images/insurance_certificate/');
            $image->move($destinationPath, $name);
            $post['insurance_certificate'] = $name;
        }

        $path = public_path() . '/images/incorporation_certificate';
        File::makeDirectory($path, $mode = 0777, true, true);
        if ($request->hasFile('incorporation_certificate')) {
            $image = $request->incorporation_certificate;
            $name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/images/incorporation_certificate/');
            $image->move($destinationPath, $name);
            $post['incorporation_certificate'] = $name;
        }
        $post['user_id'] =  Auth::user()->id;
        $provider =  ProviderDocument::create($post);
        return response()->json(['status' => true, 'data' => $provider]);
    }

    public function addProviderService(AddProviderService $request)
    {
        $post = $request->all();
        $post['user_id'] =  Auth::user()->id;
        $provider =  ProviderService::create($post);
        return response()->json(['status' => true, 'data' => $provider]);
    }

    public function leadList(Request $request)
    {
        try {
            $userId =  Auth::user()->id;
            $leades =  ProviderLead::with('lead')->where('provider_id', $userId)->paginate(10);
           
            return response()->json(['status' => true, 'data' => $leades]);
            } catch (\Exception $ex) {
             return response()->json(['status' => true, 'data' => [],'message'=>$ex->getMessage()]);
        }
    }

    public function appointmentList(Request $request){

        try {
            $userId =  Auth::user()->id;
            $user = User::where('id',$userId)->first();
            // $providers =  ProviderService::where('user_id', $userId)->get();
            // $service = [];
            // foreach ($providers as $row) {
            //     $service[] = $row->category_id;
            // }
            $userRole = $user->user_role->role->name;
            if($userRole == 'client'){
                $leads =  Appointment::with(['provider','user'])->where('user_id', $userId)->paginate(10);    
            }else{
                $leads =  Appointment::with(['provider','user'])->where('provider_id', $userId)->paginate(10);
            }
            return response()->json(['status' => true, 'data' => $leads]);
        } catch (\Exception $ex) {
            return response()->json(['status' => true, 'data' => [],'message'=>$ex->getMessage()]);
        }
    }

    public function leadDetail(Request $request){
        try {
           $leads =  Lead::with(['client','category'])->where('id', $request->id)->first();
            return response()->json(['status' => true, 'data' => $leads]);
          } catch (\Exception $ex) {
          }
    }

    public function appointmentDetail(Request $request){
        try {
           $leads =  Appointment::with(['user','service','provider'])->where('id', $request->id)->first();
            return response()->json(['status' => true, 'data' => $leads]);
          } catch (\Exception $ex) {
          }
    }

    public function leadConfirm(Request $request){
        

        try {
            // print_r($request->all());die;
            $userId =  Auth::user()->id;
            $leads =  ProviderLead::where('id', $request->id)->first();
            $leads->status = $request->status;
            $leads->save();
             return response()->json(['status' => true,'message'=>'Lead status changed successfully.', 'data' => $leads]);
           } catch (\Exception $ex) {
            return response()->json(['status' => true,'message'=>$ex->getMessage(), 'data' => []]);              
           }
    }

    public function updateStatus(Request $request){
        try {
            // print_r($request->all());die;
            $userId =  Auth::user()->id;
            $leads =  Appointment::with('user')->where('id', $request->id)->first();
            $leads->status = $request->status;
            $leads->save();
             return response()->json(['status' => true,'message'=>'Status updated successfully.', 'data' =>[]]);
           } catch (\Exception $ex) {
            return response()->json(['status' => true,'message'=>$ex->getMessage(), 'data' => []]);              
           }
    }


    public function getAppointmentGraph(Request $request){
        $userId =  Auth::user()->id;
        $date = date('Y-m-d');
        $date = strtotime($date);
        $date = strtotime("-7 day", $date);
        $fromDate = date('Y-m-d', $date);
        $result = [];
        
        $weakall = [];
        $monthAll = [];
        for($i=1;$i<=7;$i++){
            $weak = [];
           $count =  Appointment::where('provider_id',$userId)->whereDate('created_at', $fromDate)->count();
           $weak[$fromDate] = $count; 
           $weakall[] = $weak;
           $fromDate = strtotime($fromDate);
            $fromDate = strtotime("+1 day", $fromDate);
            $fromDate = date('Y-m-d', $fromDate);
            
        }
        
        for($i=1;$i<=30;$i++){
            $month = [];
            $count =  Appointment::where('provider_id',$userId)->whereDate('created_at', $fromDate)->count();
            $month[$fromDate] = $count;
            $monthAll[] = $month;
            $fromDate = strtotime($fromDate);
            $fromDate = strtotime("+1 day", $fromDate);
            $fromDate = date('Y-m-d', $fromDate);
            
        }
        $result['weak'] = $weakall;
        $result['month'] = $monthAll;
        return response()->json(['status' => true,'message'=>'', 'data' =>$result]);
       
    }

    public function createAppointment(Request $request)
    {
        try{
        $post = $request->all();
        // print_r($post);die;
        $post['client_id'] =  Auth::user()->id;
        // $post['reference_id'] = rand(10000,99999);
        $lead = Lead::create($post);
        if(!empty($lead)){
            $ids =[]; 
            $providers = ProviderService::select('user_id')->where('category_id',$request->category_id)->groupBy('user_id')->get();
            foreach($providers as $value){
              $provider_lead = new ProviderLead();
              $provider_lead->provider_id = $value->user_id;
              $provider_lead->lead_id = $lead->id;
              $provider_lead->save();
            }

        }
        return response()->json(['status' => true,'message'=>'Request sent successfully.', 'data' =>$lead]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }


    }

    public function requestList(Request $request)
    {
           try{
                $post = $request->all();
                $client_id =  Auth::user()->id;
                $lead = Lead::with(['category','providerLeads']);
                // $lead = $lead->whereHas('providerLeads',function($q){
                //     return $q->where('status','accept');
                // });
                $lead = $lead->where('client_id',$client_id)->where('status','!=','booked')->paginate(10);
                return response()->json(['status' => true,'message'=>'', 'data' =>$lead]);
            }catch(\Exception $ex){
                return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
            }
    }

    public function providerList(Request $request)
    {
        try{

            $post = $request->all();
            $client_id =  Auth::user()->id;
            $leadModel = Lead::where('id',$request->lead_id)->first();
            $latitude = $leadModel->latitude;
            $longitude = $leadModel->longitude;
            $coordinates = [];
            $coordinates['latitude'] = $latitude;
            $coordinates['longitude'] = $longitude;
            $radius = $request->distance;
            $lead = ProviderService::select('user_id')->with(['provider','provider.providerLeads','provider.providerLocation']);
            $lead = $lead->whereHas('provider.providerLeads',function($q){
                    return $q->where('status','accept');
                });
            $lead = $lead->whereHas('provider.providerLocation',function($q) use($coordinates , $radius){
                $q->isWithinMaxDistance($coordinates, $radius);
            });
            $lead = $lead->where('category_id',$leadModel->category_id)
            ->groupBY('user_id')->paginate(10);
            return response()->json(['status' => true,'message'=>'', 'data' =>$lead]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }

    public function providerDetail(Request $request)
    {
        try{
            $user = User::with('providerServices')->where('id',$request->provider_id)->first();
            return response()->json(['status' => true,'message'=>'', 'data' =>$user]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }

    public function clientAppointmentRating(Request $request){
        try{
            $rating = new AppointmentRating();
            $rating->client_id = Auth::user()->id;
            $rating->appointment_id = $request->appointment_id;
            $rating->provider_id = $request->provider_id;
            $rating->review = $request->review;
            $rating->rating = $request->rating;
            $rating->save();
            return response()->json(['status' => true,'message'=>'Rating given', 'data' =>[]]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }

    public function confirmAppointment(Request $request)
    {
        try{
          
            $lead = Lead::where('id',$request->request_id)->update(['status'=>'confirm']);
            $lead = Lead::where('id',$request->request_id)->first();
            $appointment = new Appointment();
            $appointment->lead_id = $request->request_id;
            $appointment->reference_id = rand(10000,99999);
            $appointment->service_id = $request->service_id;
            $appointment->user_id = $lead->client_id;
            $appointment->provider_id = $request->provider_id;
            $appointment->description = $lead->detail;
            $appointment->date = $lead->date;
            $appointment->time = $lead->time;
            $appointment->city = $lead->city;
            $appointment->address = $lead->address;
            $appointment->country = $lead->country;
            $appointment->latitude = $lead->latitude;
            $appointment->longitude = $lead->longitude;
            $appointment->save();
            return response()->json(['status' => true,'message'=>'Confirm lead successfuly', 'data' =>[]]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }

    public static function saveFile($request, $folder)
    {

        $path = public_path() . '/images/' . $folder;
        if ($folder == 'identity_proof') {
            $destinationPath = public_path('/images/identity_proof/');
        } elseif ($folder == 'address_proof') {
            $destinationPath = public_path('/images/address_proof/');
        } elseif ($folder == 'right_to_work_proof') {
            $destinationPath = public_path('/images/right_to_work_proof/');
        } elseif ($folder == 'qualification') {
            $destinationPath = public_path('/images/qualification/');
        } elseif ($folder == 'insurance_certificate') {
            $destinationPath = public_path('/images/insurance_certificate/');
        } else {
            $destinationPath = public_path('/images/incorporation_certificate/');
        }
        File::makeDirectory($path, $mode = 0777, true, true);
        if ($request->hasFile('identity_proof')) {
            $image = $request->add_picture;
            $name = time() . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $name);
            return $name;
        }
    }
}
