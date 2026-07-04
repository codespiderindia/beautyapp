<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Response;
use Validator;
use File;
use App\ProviderDocument;
use App\Service;
use App\ProviderService;
class ProviderController extends Controller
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
    public function providers()
    {
        return view('admin.Providers.index');
    }

    public function providerList(Request $request){

        /*$providers = User::with('user_role.role')->orderBy('id', 'DESC');
        $providers = $providers->whereHas('user_role.role', function ($q) {
            $q->where('name', 'provider');
         })->paginate(10);
        
        $html = \View::make('admin.Providers._provider_list', ['providerList' =>$providers ])->render();
        return Response::json(['html' => $html]);*/

        if(request()->ajax())
            {
                $providers = User::with('user_role.role');
                $providers = $providers->whereHas('user_role.role', function ($q) {
                $q->where('name', 'provider');
                });

                return datatables()->of($providers)
                        ->editColumn('email_verified', function(User $user) {
                             if(isset($user->email_verified) && ($user->email_verified)){
                                return "Yes";
                             }else{
                                return "No";
                             }
                        })
                        ->editColumn('phone_verified', function(User $user) {
                             if(isset($user->phone_verified) && ($user->phone_verified)){
                                return "Yes";
                             }else{
                                return "No";
                             }
                        })

                        ->editColumn('account_status', function(User $user) {
                             if(isset($user->account_status) && ($user->account_status)){
                                return "Verified";
                             }else{
                                return "Pending";
                             }
                        })

                        ->editColumn('vcall_verification', function(User $user) {
                             /*if(isset($user->account_status) && ($user->account_status)){
                                return "Verified";
                             }else{
                                return "Pending";
                             }*/

                              $editUrl = url('admin/provider-vcall-verification/'.$user->id);
                        
                             $str = $user->vcall_verification."<br>";
                             return $str .= '<a href="'.$editUrl.'">View Comment</a>';
                        })
                        ->editColumn('pcat', function(User $user) {
                             /*if(isset($user->account_status) && ($user->account_status)){
                                return "Verified";
                             }else{
                                return "Pending";
                             }*/

                              
                            return get_category_name($user->pcat);
                        })
                       ->addColumn('action', function($data){
                         $editUrl = url('admin/view-provider/'.$data->id);
                         $button = '<a href="'.$editUrl.'">Edit</a>';

                        return $button;
                        })
                        ->rawColumns(['vcall_verification','action'])
                        ->make(true);
            }
    }

    public function delete(Request $request){
        $service = User::where('id',$request->id)->delete();
        return redirect()->to('/admin/providers');
    }

    public function detail(Request $request){

      $provider =  User::with(['provider_document','user_availabilities','providerServices'])->where('id',$request->id)->first();

      $docs = ProviderDocument::where('user_id',$request->id)->get();
      foreach($docs as $single) {
        $providerDocs[$single->document_type] = $single->document_attachment;
      }
      
      $services = Service::all('id','service_name');

    //   echo "<pre>";
    //   print_r($provider);die;
      return view('admin.Providers.view',['provider'=>$provider,'scats' => $services,'providerDocs'=>$providerDocs]);
    }

    public function verifyDocument(Request $request){
        $provider =  User::where('id',$request->id)->first();
        $provider->all_document_uploaded = 1;
        $provider->save();
        return redirect()->back()->with('success', 'Document verified successfully.');
    }

    public function editCallVerification(Request $request){
        $provider = User::where('id',$request->id)->first();
        return view('admin.Providers.edit_call_verification',['provider'=>$provider]);
    }

    

    public function updateCallVerification(Request $request){

        /*$validator = Validator::make($request->all(), [
                'service_name' => 'required',
                
            ]);
        $validator->validate();*/

        $provider = User::where('id',$request->id)->first();
        $provider->vcall_verification = $request->vcall_verification;

        //if(isset($request->vcall_remark) && !empty($request->vcall_remark)){
            $provider->vcall_remark = $request->vcall_remark;
        //}

        /*$service->frequency = $request->service_frequency;
        $service->price = $request->service_price;*/
        $provider->save();
        return redirect()->to('/admin/providers');
    }

    public function changeUploadDocument(Request $request){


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
                    
                    $post['document_name'] = $request->document_name;
                    $post['document_attachment'] = $name;
                    

                }

                $userDoc['user_id'] =  $request->uid;
                $userDoc['document_type'] = "identity_proof";
                $provider =  ProviderDocument::updateOrCreate($userDoc,$post);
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
                   // $post['address_proof'] = $name;
                    $post['document_name'] = $request->document_name;
                    $post['document_attachment'] = $name;
                }

                /*$uid['user_id'] =  $request->uid;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);*/
                $userDoc['user_id'] =  $request->uid;
                $userDoc['document_type'] = "address_proof";
                $provider =  ProviderDocument::updateOrCreate($userDoc,$post);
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
                    //$post['right_to_work_proof'] = $name;
                    $post['document_name'] = $request->document_name;
                    $post['document_attachment'] = $name;
                }

                /*$uid['user_id'] =  $request->uid;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);*/
                $userDoc['user_id'] =  $request->uid;
                $userDoc['document_type'] = "right_to_work_proof";
                $provider =  ProviderDocument::updateOrCreate($userDoc,$post);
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
                    //$post['qualification'] = $name;
                    $post['document_name'] = $request->document_name;
                    $post['document_attachment'] = $name;
                }

                /*$uid['user_id'] =  $request->uid;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);*/
                $userDoc['user_id'] =  $request->uid;
                $userDoc['document_type'] = "qualification";
                $provider =  ProviderDocument::updateOrCreate($userDoc,$post);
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
                    //$post['insurance_certificate'] = $name;
                    $post['document_name'] = $request->document_name;
                    $post['document_attachment'] = $name;
                }

                /*$uid['user_id'] =  $request->uid;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);*/
                $userDoc['user_id'] =  $request->uid;
                $userDoc['document_type'] = "insurance_certificate";
                $provider =  ProviderDocument::updateOrCreate($userDoc,$post);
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
                    //$post['incorporation_certificate'] = $name;
                    $post['document_name'] = $request->document_name;
                    $post['document_attachment'] = $name;
                }

                /*$uid['user_id'] =  $request->uid;
                $provider =  ProviderDocument::updateOrCreate($uid,$post);*/
                $userDoc['user_id'] =  $request->uid;
                $userDoc['document_type'] = "incorporation_certificate";
                $provider =  ProviderDocument::updateOrCreate($userDoc,$post);
                return response()->json(['status' => true, 'data' => $provider]);
                break;

            default:
                # code...
                break;
        }

    
    }

     public function addProviderService(Request $request){


        $validator = Validator::make($request->all(), [
            'service_name' => 'required',
            'service_price' => 'required|numeric',
            'uid' => 'required|numeric',
            'service_duration' => 'required|numeric',
            
        ]
        );
        if ($validator->fails()) {
            $error_messages = $validator->messages()->all();
            $error_messages = implode("<br>", $error_messages);
            return response()->json(['status'=> false, 'error' => $error_messages], 200);
        }

        $service = new ProviderService();
        $service->service_name = $request->service_name;
        $service->category_id = $request->service_category;
        $service->user_id = $request->uid;
        $service->duration = $request->service_duration;
        $service->price = $request->service_price;
        $service->save();

        return response()->json(['status'=> true, 'data' => $service, 'msg' => "Provider service created!"], 200);
        



    }

    public function getProviderServiceList(Request $request){

        $services = ProviderService::where('user_id',$request->user_id)->orderBy('id', 'DESC')->paginate(1);

        $html = \View::make('admin.Providers._provider_service_list', ['services' =>$services])->render();
        return Response::json(['html' => $html]);
    }



    
    

}