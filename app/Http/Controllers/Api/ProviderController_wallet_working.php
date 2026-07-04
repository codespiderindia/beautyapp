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
use App\Notification;
use App\ProviderLocation;
use App\Faq;
use Validator;
use App\Service;
use App\UserAvailabilitiy;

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
           $leads =  Appointment::with(['user','provider'])->where('id', $request->id)->first();
            return response()->json(['status' => true, 'data' => $leads]);
          } catch (\Exception $ex) {
          }
    }

    public function leadConfirm(Request $request){
        

        try {
            // print_r($request->all());die;
            $userId =  Auth::user()->id;
            // $leads =  ProviderLead::where('id', $request->id)->first();
            $status = ($request->status == 'accept')?'confirm':'request';
            $leads = Lead::where('id', $request->lead_id)->first();
            // print_r($leads->status);die;
            if(!empty($leads) && $leads->status == 'confirm' && $request->status == 'accept'){
                return response()->json(['status' => false,'message'=>'Lead already accepted by another one.', 'data' => []]);              
            }
            $leads->status = $status;
            $leads->save();

            $providerLead =  new ProviderLead();
            $providerLead->lead_id = $request->lead_id;
            $providerLead->provider_id = $userId;
            $providerLead->status = ($request->status == 'accept')?'accept':'decline';
            if($providerLead->save()){
                $from_id = $userId;
                $to_id =  $leads->client_id;
                $message = 'Your lead has been accepted by provider';
                $data = [];
                $data['provider'] = Auth::user()->name;
                $data['lead_id'] = $leads->id;
                $data['provider_id'] = $userId;
                $data['client_id'] = $leads->client_id;
                Notification::saveNotification($from_id,$to_id,$message,$data);
            }

             return response()->json(['status' => true,'message'=>'Lead status changed successfully.', 'data' => $providerLead]);
           } catch (\Exception $ex) {
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' => []]);              
           }
    }

    public function clientLeadUpdate(Request $request)
    {
        
        try {
          
            if($request->status == 'close'){
               $leads = Lead::where('id', $request->lead_id)->delete();
            }else{
                $leads = Lead::where('id', $request->lead_id)->update(['status'=>'request']);
            }
             return response()->json(['status' => true,'message'=>'Lead status changed successfully.', 'data' => $leads]);
           } catch (\Exception $ex) {
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' => []]);              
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
        if($lead){
        $latitude = $request->latitude;
        // $latitude = 22.7196;
        $longitude = $request->longitude;
        // $longitude = 75.8577;
        $radius = 35;

        $providers = ProviderLocation::with('provider.providerServices')->selectRaw("*,
                    ( 6371 * acos( cos( radians(" . $latitude . ") ) *
                    cos( radians(latitude) ) *
                    cos( radians(longitude) - radians(" . $longitude . ") ) + 
                    sin( radians(" . $latitude . ") ) *
                    sin( radians(latitude) ) ) ) 
                    AS distance")
        ->whereHas('provider.providerServices',function($q) use ($request){
            $q->where('category_id',$request->category_id);
        })            
        ->having("distance", "<", $radius)
        ->where('status','active')
        ->orderBy("distance")
        ->get();
        if(!empty($providers)){
            foreach($providers as $provider){
            $from_id = Auth::user()->id;
            $to_id = $provider->provider_id;
            $message = 'You have recieved a service request';
            $data = [];
            $data['client'] = Auth::user()->name;
            $data['lead_id'] = $lead->id;
            $data['provider_id'] = $provider->provider_id;
            $data['client_id'] = Auth::user()->id;
            Notification::saveNotification($from_id,$to_id,$message,$data);
            }
        }
      }
        // if(!empty($lead)){
        //     $ids =[]; 
        //     $providers = ProviderService::select('user_id')->where('category_id',$request->category_id)->groupBy('user_id')->get();
        //     foreach($providers as $value){
        //       $provider_lead = new ProviderLead();
        //       $provider_lead->provider_id = $value->user_id;
        //       $provider_lead->lead_id = $lead->id;
        //       $provider_lead->save();
        //     }

        // }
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

    public function leadProvider(Request $request)
    {
        try{
            $provider_lead = ProviderLead::with(['provider','lead'])->where('status','accept')->where('lead_id',$request->lead_id)->first();
           if(!empty($provider_lead)){
             return response()->json(['status' => true,'message'=>'', 'data' =>$provider_lead]);
           }else{
             return response()->json(['status' => true,'message'=>'Lead not accepted', 'data' =>[]]);
           }
           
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
          
            $lead = Lead::where('id',$request->lead_id)->update(['status'=>'booked']);
            $lead = Lead::where('id',$request->lead_id)->first();
            $appointment = new Appointment();
            $appointment->lead_id = $request->lead_id;
            $appointment->reference_id = rand(10000,99999);
            // $appointment->service_id = $request->service_id;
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
            return response()->json(['status' => true,'message'=>'Confirm lead successfully', 'data' =>[]]);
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

    public function notificationList(Request $request)
    {
        try{
            // print_r($_SERVER['REMOTE_ADDR']);die;
             $userId =  Auth::user()->id;
             $lists = Notification::where('to_id',$userId)->paginate(10);
            return response()->json(['status' => true,'message'=>'', 'data' =>$lists]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }

    // Update client profile picture
    public function uploadClientProfilePicture(Request $request){
        try{
            $userId =  Auth::user()->id;
            $user = User::where('id',$userId)->first();
            $path = public_path() . '/images/client_profile_picture';
            File::makeDirectory($path, $mode = 0777, true, true);
            if ($request->hasFile('profile_picture')) {
                $image = $request->profile_picture;
                $name = $userId . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('/images/client_profile_picture/');
                $image->move($destinationPath, $name);
                $user->profile_picture = $name;
                $user->save();
                return response()->json(['status' => true,'message'=>'Profile picture updated successfully.', 'data' =>$user]);
            }
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
        

    }

    // Update Location Picture
    public function uploadLeadLocationPicture(Request $request){
        try{
            $lead = Lead::where('id',$request->lead_id)->first();
            $lead_id = $request->lead_id;
            $path = public_path() . '/images/lead_location';
            File::makeDirectory($path, $mode = 0777, true, true);
            if ($request->hasFile('lead_location_picture')) {
                $image = $request->lead_location_picture;
                $name = $lead_id . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('/images/lead_location/');
                $image->move($destinationPath, $name);
                $lead->location_picture = $name;
                $lead->save();
                return response()->json(['status' => true,'message'=>'Location picture updated successfully.', 'data' =>$lead]);
                }
            }catch(\Exception $ex){
                return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }

    }


    // Update lead info.
    public function updateLeadInfo(Request $request){
        try{
            $lead = Lead::where('id',$request->lead_id)->first();
            $lead->detail = $request->detail;
            $lead->save();
            return response()->json(['status' => true,'message'=>'', 'data' =>$lead]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }


    }

    // Update appointment info.
    public function updateAppointmentInfo(Request $request){
        try{
            $appointment = Appointment::where('id',$request->appointment_id)->first();
            $appointment->description = $request->description;
            $appointment->save();
            return response()->json(['status' => true,'message'=>'', 'data' =>$appointment]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }


    // FAQ Client Side
    public function faqClient(Request $request){
        try{

            $faq = Faq::where('type','client')->get();
            return response()->json(['status' => true,'message'=>'', 'data' =>$faq]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }

    // FAQ Provider Side
    public function faqProvider(Request $request){
        try{

            $faq = Faq::where('type','provider')->get();
            return response()->json(['status' => true,'message'=>'', 'data' =>$faq]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }

    // Uploads appointment before after image
    public function uploadBeforeAfterImage(Request $request){
        try{
            $appointment = Appointment::where('id',$request->appointment_id)->first();
            $appointment_id = $request->appointment_id;
            $path = public_path() . '/images/appointment_before_after';
            File::makeDirectory($path, $mode = 0777, true, true);
            if ($request->hasFile('before_image') && $request->hasFile('after_image')) {
                $before_image = $request->before_image;
                $after_image = $request->after_image;

                $before_image_name = $appointment_id.'_before' . '.' . $before_image->getClientOriginalExtension();
                $after_image_name = $appointment_id.'_after' . '.' . $after_image->getClientOriginalExtension();

                $destinationPath = public_path('/images/appointment_before_after/');

                $before_image->move($destinationPath, $before_image_name);
                $after_image->move($destinationPath, $after_image_name);
                
                $appointment->before_image = $before_image_name;
                $appointment->after_image = $after_image_name;
                $appointment->save();
                
                return response()->json(['status' => true,'message'=>'Image uploaded successfully.', 'data' =>[]]);
            }else{
                return response()->json(['status' => false,'message'=>"Please select image.", 'data' =>[]]);
            }
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }

    // Add service category
    public function addServiceCategory(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]
        );
        if ($validator->fails()) {
            $error_messages = $validator->messages()->all();
            return response()->json(['status'=> false, 'error' => $error_messages], 200);
        }

        try{
            $service = new Service();
            $service->service_name = $request->name;
            $service->save();
            return response()->json(['status' => true,'message'=>'Service created successfully.', 'data' =>$service]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
        
    }

    // Update provider postcode
    public function updateProviderPostcode(Request $request){
        try{
            $userId =  Auth::user()->id;
            $user = User::where('id',$userId)->first();
            $user->postcode = $request->postcode;
            $user->save();
            return response()->json(['status' => true,'message'=>'', 'data' =>$user]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }

    // Update provider phone    
    public function updateProviderPhoneNumber(Request $request){
        try{
            $userId =  Auth::user()->id;
            $user = User::where('id',$userId)->first();
            $user->phone = $request->phone;
            $user->phone_verified = 0;
            $user->user_verified = 0;
            $user->save();
            return response()->json(['status' => true,'message'=>'', 'data' =>$user]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    }

    // Update provider email
    public function updateProviderEmail(Request $request){
        try{
            $userId =  Auth::user()->id;
            $user = User::where('id',$userId)->first();
            $user->email = $request->email;
            $user->email_verified = 0;
            $user->user_verified = 0;
            $user->save();
            return response()->json(['status' => true,'message'=>'', 'data' =>$user]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    } 

    // Update provider paypal
    public function updateProviderPaypal(Request $request){
        try{
            $userId =  Auth::user()->id;
            $user = User::where('id',$userId)->first();
            $user->paypal_email = $request->paypal_email;
            $user->save();
            return response()->json(['status' => true,'message'=>'', 'data' =>$user]);
        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
    } 

    // Update provider availability
    public function updateProviderAvailability(Request $request){
        
        try{

            $uid =  Auth::user()->id;
            $availability_arr = $request->user_availability;
            if(!empty($availability_arr)) {
                foreach ($availability_arr as $key => $value) {
                    $arr = array();
                    $arr['user_id'] = $uid;
                    $arr['day'] = $key;
                    $availability_arr = array();
                    $availability_arr['user_id'] = $uid;
                    $availability_arr['day'] = $key;
                    $availability_arr['start_time'] = $value['start'];
                    $availability_arr['end_time'] = $value['end'];
                    $availability_arr['working'] = $value['working'];

                    UserAvailabilitiy::updateOrCreate($arr,$availability_arr);
                }
            }

            return response()->json(['status' => true,'message'=>'User availability updated.', 'data' =>$availability_arr]);

        }catch(\Exception $ex){
            return response()->json(['status' => false,'message'=>$ex->getMessage(), 'data' =>[]]);
        }
        


    }

    // Upload document single
    public function upoadDocumentSingle(Request $request){

        $validator = Validator::make($request->all(), [
            'document_type' => 'required',
        ]
        );
        if ($validator->fails()) {
            $error_messages = $validator->messages()->all();
            return response()->json(['status'=> false, 'error' => $error_messages], 200);
        }

        $document_type = $request->document_type;

        switch ($document_type) {
            case 'identity_proof':
                // Validation
                $validator = Validator::make($request->all(), [
                'identity_proof' => 'required',
                ]
                );
                if ($validator->fails()) {
                $error_messages = $validator->messages()->all();
                return response()->json(['status'=> false, 'error' => $error_messages], 200);
                }


                $path = public_path() . '/images/identity_proof';
                File::makeDirectory($path, $mode = 0777, true, true);
                if ($request->hasFile('identity_proof')) {
                    $image = $request->identity_proof;
                    $name = time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/images/identity_proof/');
                    $image->move($destinationPath, $name);
                    $post['identity_proof'] = $name;
                }

                $uid['user_id'] =  Auth::user()->id;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);
                return response()->json(['status' => true, 'data' => $provider]);
                break;
            case 'address_proof':
                // Validation
                $validator = Validator::make($request->all(), [
                'address_proof' => 'required',
                ]
                );
                if ($validator->fails()) {
                $error_messages = $validator->messages()->all();
                return response()->json(['status'=> false, 'error' => $error_messages], 200);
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

                $uid['user_id'] =  Auth::user()->id;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);
                return response()->json(['status' => true, 'data' => $provider]);
                break;

            case 'right_to_work_proof':
                // Validation
                $validator = Validator::make($request->all(), [
                'right_to_work_proof' => 'required',
                ]
                );
                if ($validator->fails()) {
                $error_messages = $validator->messages()->all();
                return response()->json(['status'=> false, 'error' => $error_messages], 200);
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

                $uid['user_id'] =  Auth::user()->id;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);
                return response()->json(['status' => true, 'data' => $provider]);
                break;

            case 'qualification':
                // Validation
                $validator = Validator::make($request->all(), [
                'qualification' => 'required',
                ]
                );
                if ($validator->fails()) {
                $error_messages = $validator->messages()->all();
                return response()->json(['status'=> false, 'error' => $error_messages], 200);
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

                $uid['user_id'] =  Auth::user()->id;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);
                return response()->json(['status' => true, 'data' => $provider]);
                break;

            case 'insurance_certificate':
                // Validation
                $validator = Validator::make($request->all(), [
                'insurance_certificate' => 'required',
                ]
                );
                if ($validator->fails()) {
                $error_messages = $validator->messages()->all();
                return response()->json(['status'=> false, 'error' => $error_messages], 200);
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

                $uid['user_id'] =  Auth::user()->id;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);
                return response()->json(['status' => true, 'data' => $provider]);
                break;
            
            case 'incorporation_certificate':
                // Validation
                $validator = Validator::make($request->all(), [
                'incorporation_certificate' => 'required',
                ]
                );
                if ($validator->fails()) {
                $error_messages = $validator->messages()->all();
                return response()->json(['status'=> false, 'error' => $error_messages], 200);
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

                $uid['user_id'] =  Auth::user()->id;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);
                return response()->json(['status' => true, 'data' => $provider]);
                break;

            default:
                # code...
                break;
        }

    }

    /* -----Wallet Functions----- */
    /* --------------------------- */

    /*
      Description: To add data into user wallet
     */
    function addToWallet($Input = array(), $UserID, $StatusID = 5)
    {
        //$this->db->trans_start();
        $OpeningWalletAmount = $this->getUserWalletOpeningBalance($UserID, 'ClosingWalletAmount');
       // $OpeningWinningAmount = $this->getUserWalletOpeningBalance($UserID, 'ClosingWinningAmount');
        $OpeningCashBonus = $this->getUserWalletOpeningBalance($UserID, 'ClosingCashBonus');
        $InsertData = array_filter(array(
            "UserID" => $UserID,
            "Amount" => @$Input['Amount'],
            "OpeningWalletAmount" => $OpeningWalletAmount,
           // "OpeningWinningAmount" => $OpeningWinningAmount,
            "OpeningCashBonus" => $OpeningCashBonus,
            "WalletAmount" => @$Input['WalletAmount'],
          //  "WinningAmount" => @$Input['WinningAmount'],
            "CashBonus" => @$Input['CashBonus'],
            "ClosingWalletAmount" => ($StatusID == 5) ? (($OpeningWalletAmount != 0) ? ((@$Input['TransactionType'] == 'Cr') ? $OpeningWalletAmount + @$Input['WalletAmount'] : $OpeningWalletAmount - @$Input['WalletAmount']) : @$Input['WalletAmount']) : $OpeningWalletAmount,
           // "ClosingWinningAmount" => ($StatusID == 5) ? (($OpeningWinningAmount != 0) ? ((@$Input['TransactionType'] == 'Cr') ? $OpeningWinningAmount + @$Input['WinningAmount'] : $OpeningWinningAmount - @$Input['WinningAmount']) : @$Input['WinningAmount']) : $OpeningWinningAmount,
            "ClosingCashBonus" => ($StatusID == 5) ? (($OpeningCashBonus != 0) ? ((@$Input['TransactionType'] == 'Cr') ? $OpeningCashBonus + @$Input['CashBonus'] : $OpeningCashBonus - @$Input['CashBonus']) : @$Input['CashBonus']) : $OpeningCashBonus,
            "Currency" => @$Input['Currency'],
            "CouponCode" => @$Input['CouponCode'],
            "PaymentGateway" => @$Input['PaymentGateway'],
            "TransactionType" => @$Input['TransactionType'],
            "TransactionID" => (!empty($Input['TransactionID'])) ? $Input['TransactionID'] : substr(hash('sha256', mt_rand() . microtime()), 0, 20),
            "Narration" => @$Input['Narration'],
           // "EntityID" => @$Input['EntityID'],
           // "UserTeamID" => @$Input['UserTeamID'],
            "CouponDetails" => @$Input['CouponDetails'],
            "PaymentGatewayResponse" => @$Input['PaymentGatewayResponse'],
            "EntryDate" => date("Y-m-d H:i:s"),
            "StatusID" => $StatusID
        ));
       
        $WalletID = DB::table('users_wallet')->insertGetId($InsertData);
        //$this->db->insert('users_wallet', $InsertData);
        //$WalletID = $this->db->insert_id();

        /* Update User Balance */
        $user = User::where('id',$UserID)->first();
        
        

        if ($StatusID == 5) {
            switch (@$Input['Narration']) {
                case 'Deposit Money':
                case 'Admin Deposit Money':
                    //$this->db->set('WalletAmount', 'WalletAmount+' . @$Input['Amount'], FALSE);
                $user->WalletAmount = $user->WalletAmount + @$Input['Amount'];
                    break;
                case 'Lead Purchase':
                    $user->WalletAmount = $user->WalletAmount - @$Input['Amount'];
                    /*$this->db->set('WinningAmount', 'WinningAmount-' . @$Input['WinningAmount'], FALSE);
                    if (@$Input['WithdrawalStatus'] == 1) {
                        $this->db->set('WithdrawalHoldAmount', 'WithdrawalHoldAmount+' . @$Input['WinningAmount'], FALSE);
                    }*/
                    break;
               /* case 'Join Contest Winning':
                    $this->db->set('WinningAmount', 'WinningAmount+' . @$Input['WinningAmount'], FALSE);
                    break;
                case 'Join Contest':
                    $this->db->set('WalletAmount', 'WalletAmount-' . @$Input['WalletAmount'], FALSE);
                    $this->db->set('WinningAmount', 'WinningAmount-' . @$Input['WinningAmount'], FALSE);
                    $this->db->set('CashBonus', 'CashBonus-' . @$Input['CashBonus'], FALSE);
                    break;
                case 'Cancel Contest':
                    $this->db->set('WalletAmount', 'WalletAmount+' . @$Input['WalletAmount'], FALSE);
                    $this->db->set('WinningAmount', 'WinningAmount+' . @$Input['WinningAmount'], FALSE);
                    $this->db->set('CashBonus', 'CashBonus+' . @$Input['CashBonus'], FALSE);
                    break;
                case 'Wrong Winning Distribution':
                    $this->db->set('WinningAmount', 'WinningAmount-' . @$Input['WinningAmount'], FALSE);
                    break;

                case 'Signup Bonus':
                case 'Verification Bonus':
                case 'First Deposit Bonus':
                case 'Referral Bonus':
                case 'Admin Cash Bonus':
                case 'Coupon Discount':
                    $this->db->set('CashBonus', 'CashBonus+' . @$Input['Amount'], FALSE);
                    break;
                case 'Withdrawal Request':
                    $this->db->set('WinningAmount', 'WinningAmount-' . @$Input['WinningAmount'], FALSE);
                    if (@$Input['WithdrawalStatus'] == 1) {
                        $this->db->set('WithdrawalHoldAmount', 'WithdrawalHoldAmount+' . @$Input['WinningAmount'], FALSE);
                    }
                    break;
                case 'Withdrawal Reject':
                    $this->db->set('WinningAmount', 'WinningAmount+' . @$Input['WinningAmount'], FALSE);
                    $this->db->set('WithdrawalHoldAmount', 'WithdrawalHoldAmount-' . @$Input['WinningAmount'], FALSE);
                    break;*/
                default:
                    break;
            }
            /*$this->db->where('UserID', $UserID);
            $this->db->limit(1);
            $this->db->update('tbl_users');*/
            $user->save();
        }

        /*$this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
            return FALSE;
        }*/
        return $WalletID;
    }

    /*
      Description: To get user wallet opening balance
     */

    function getUserWalletOpeningBalance($UserID, $Field)
    {

        $Query = DB::table('users_wallet')
                ->select(DB::raw('IF(' . $Field . ' IS NULL,0,' . $Field . ') Amount'))
                ->where('UserID',$UserID)
                ->orderBy('WalletID','desc')
                ->limit(1)
                ->first();

        if ($Query) {
             return $Query->Amount;
        } else {
           
            $Query = DB::table('users_wallet')
                ->select(DB::raw(str_replace("Closing", "", $Field) . ' Amount'))
                ->where('UserID',$UserID)
                ->orderBy('WalletID','desc')
                ->limit(1)
                ->first();
           return $Query->Amount; 
        }

        
    }

    function testWallet(){
        $res=$this->getUserWalletOpeningBalance('941','ClosingWalletAmount');
        var_dump($res);

        /* Add Wallet Pre Request */
        
    }

   // function creditWallet($Input = array(), $UserID, $CouponID = NULL){
     function creditWallet(){
        $TransactionID = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
        $InsertData = array(
            "Amount" => 100,
            "WalletAmount" => 100,
            //"PaymentGateway" => $Input['PaymentGateway'],
           // "CouponDetails" => (!empty($CouponID)) ? json_encode($CouponDetailsArr) : NULL,
          //  "CouponCode" => (!empty($CouponID)) ? $CouponDetailsArr['CouponCode'] : NULL,
            "TransactionType" => 'Cr',
            "TransactionID" => $TransactionID,
            "Narration" => 'Deposit Money',
            "EntryDate" => date("Y-m-d H:i:s")
        );
       echo  $WalletID = $this->addToWallet($InsertData, 36);
    }

    function debitWallet(){
        /*$WalletData = array(
                "Amount" => @$Input['Amount'],
                "WalletAmount" => @$Input['Amount'],
                "TransactionType" => 'Dr',
                "Narration" => 'Lead Purchase',
                "EntryDate" => date("Y-m-d H:i:s"),
                //"WithdrawalStatus" => 1
            );*/
            $WalletData = array(
                "Amount" => 25,
                "WalletAmount" => 25,
                "TransactionType" => 'Dr',
                "Narration" => 'Lead Purchase',
                "EntryDate" => date("Y-m-d H:i:s"),
                //"WithdrawalStatus" => 1
            );
            //$this->addToWallet($WalletData, $UserID, 5);
            $this->addToWallet($WalletData, 36);
    }
   


}
