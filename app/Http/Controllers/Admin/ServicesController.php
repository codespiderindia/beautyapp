<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Service;
use App\ProviderService;
use Illuminate\Http\Request;
use Response;
use Validator;
use App\User;


class ServicesController extends Controller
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
        $services = Service::all('id','service_name');
        return view('admin.service.services', compact('services'));
    }

    public function serviceList(Request $request){

        if(request()->ajax())
            {
                    $services = Service::where('status',1);

                return datatables()->of($services)
                        ->addColumn('verified_providers', function($data){
                            $providers = User::with('user_role.role');
                            $providers = $providers->whereHas('user_role.role', function ($q) {
                            $q->where('name', 'provider');
                            })->where('pcat',$data->id)->where('user_verified',1)->groupBy('pcat')->count();
                            return $providers;
                        })
                        ->addColumn('unverified_providers', function($data){
                            $providers = User::with('user_role.role');
                            $providers = $providers->whereHas('user_role.role', function ($q) {
                            $q->where('name', 'provider');
                            })->where('pcat',$data->id)->where('user_verified',0)->groupBy('pcat')->count();
                            return $providers;
                        })

                        ->addColumn('total_providers', function($data){
                            $providers = User::with('user_role.role');
                            $providers = $providers->whereHas('user_role.role', function ($q) {
                            $q->where('name', 'provider');
                            })->where('pcat',$data->id)->groupBy('pcat')->count();
                            return $providers;
                        })
                        ->addColumn('blocked_providers', function($data){
                            $providers = User::with('user_role.role');
                            $providers = $providers->whereHas('user_role.role', function ($q) {
                            $q->where('name', 'provider');
                            })->where('pcat',$data->id)->where('block',1)->groupBy('pcat')->count();
                            return $providers;
                        })
                        ->addColumn('action', function($data){
                        /*$button = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$data->id.'" data-original-title="Edit" class="edit btn btn-success edit-post">Edit</a>';
                        $button .= '&nbsp;&nbsp;';
                        $button .= '<a href="javascript:void(0);" id="delete-post" data-toggle="tooltip" data-original-title="Delete" data-id="'.$data->id.'" class="delete btn btn-danger">   Delete</a>';*/
                        $editUrl = url("admin/service/edit/".$data->id);
                        $deleteUrl = url('admin/delete-service/'.$data->id);
                        $button = '<a href="'.$editUrl.'">Edit</a>';
                       // $button .= '<a href="#" id="delBtn">Delete</a>';
                                        
                        return $button;
                        })
                        ->rawColumns(['action','verified_providers','unverified_providers','blocked_providers','total_providers'])
                        ->make(true);
            }
    }

    public function addService(Request $request)
    {
        return view('admin.service.add');
    }

    public function saveService(Request $request){

         $validator = Validator::make($request->all(), [
                'service_name' => 'required',
               
            ]);
        $validator->validate();

        $service = new Service();
        $service->service_name = $request->service_name;
        $service->save();
        return redirect()->to('/admin/services');
    }

    public function getService(Request $request){
        $service = Service::where('id',$request->id)->first();

        return view('admin.service.edit',['service'=>$service]);
    }

    public function updateService(Request $request){
        $validator = Validator::make($request->all(), [
                'service_name' => 'required',
               
            ]);
        $validator->validate();

        $service = Service::where('id',$request->id)->first();
        $service->service_name = $request->service_name;
        $service->save();
        return redirect()->to('/admin/services');
    }

    public function deleteService(Request $request){
        $service = Service::where('id',$request->id)->delete();
        return redirect()->to('/admin/services');
    }


    public function providerService()
    {
        return view('admin.service.provider_services');
    }

    public function providerServiceList(Request $request){
        /*$services = ProviderService::with('category')->orderBy('id', 'DESC')->paginate(1);
        $html = \View::make('admin.service._provider_service_list', ['providerServiceList' =>$services ])->render();
        return Response::json(['html' => $html]);*/

        if(request()->ajax())
            {
                   // $services = Service::where('status',1);
                $services = ProviderService::with('category');

                return datatables()->of($services)
                        ->addColumn('action', function($data){
                        /*$button = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$data->id.'" data-original-title="Edit" class="edit btn btn-success edit-post">Edit</a>';
                        $button .= '&nbsp;&nbsp;';
                        $button .= '<a href="javascript:void(0);" id="delete-post" data-toggle="tooltip" data-original-title="Delete" data-id="'.$data->id.'" class="delete btn btn-danger">   Delete</a>';*/
                        $editUrl = url('admin/provider-service/edit/'.$data->id);
                        $deleteUrl = url('admin/delete-service/'.$data->id);
                        $button = '<a href="'.$editUrl.'">Edit</a>';
                       // $button .= '<a href="#" id="delBtn">Delete</a>';
                                        
                        return $button;
                        })
                        ->rawColumns(['action'])
                        ->make(true);
            }

    }

    public function getProviderService(Request $request){
        $service = ProviderService::where('id',$request->id)->first();
        return view('admin.service.provider_service_edit',['service'=>$service]);
    }
    
    public function updateProviderService(Request $request){

        $validator = Validator::make($request->all(), [
                'service_name' => 'required',
                'service_price' => 'required|numeric',
                
            ]);
        $validator->validate();

        $service = ProviderService::where('id',$request->id)->first();
        $service->service_name = $request->service_name;
        $service->frequency = $request->service_frequency;
        $service->price = $request->service_price;
        $service->save();
        return redirect()->to('/admin/provider-services');
    }

}