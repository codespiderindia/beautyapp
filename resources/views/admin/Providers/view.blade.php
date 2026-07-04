@extends('admin.layouts.adminlte')


@section('content')
<!--------------------------- Start --------------------------->
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
         <!--  <div class="col-sm-6">
            <h1>Provider Account Details</h1>
          </div> -->
          <div class="col-sm-6">
            <!-- <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Blank Page</li>
            </ol> -->
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Provider Account Details</h3>

          <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
              <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
              <i class="fas fa-times"></i>
            </button>
          </div>
        </div>
        <div class="card-body">
         <div class="row">
           <div class="col-lg-6">
            <p><strong>Name: </strong> {{$provider->name}}</p>
            <p><strong>Email: </strong> {{$provider->email}}</p>
            <p><strong>Phone: </strong> {{$provider->phone}}</p>
            <p><strong>Credit: </strong> {{$provider->credit_points}}</p>
            <h3><strong>Documents</strong></h3>
            </div>
            <div class="col-lg-6">
              <a href="{{ url()->previous() }}" class="btn btn-default">Back</a>
            </div>
            <!-- <div class="col-lg-6">
            <h1 class="page-header update_status"><a href="{{url('admin/verify-document/'.$provider->id)}}" onclick="return confirm('Are you sure?')" class="btn btn-primary">Verify Document</a></h1>
            </div> -->
        </div>

        <!-- -------------------------------------- -->
        <div class="col-12">
            <div class="card card-primary card-tabs">
              <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#custom-tabs-leads" role="tab" aria-controls="custom-tabs-one-home" aria-selected="false">Leads</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#custom-tabs-one-profile" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">Appointments</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-one-messages-tab" data-toggle="pill" href="#custom-tabs-one-messages" role="tab" aria-controls="custom-tabs-one-messages" aria-selected="false">Legal Documents</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#custom-tabs-one-settings" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="true">Availability</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="services-tab" data-toggle="pill" href="#services-tab-content" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="true">Services Offered</a>
                  </li>
                </ul>

              </div>
              <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                  <div class="tab-pane fade" id="custom-tabs-leads" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                     <select id="lead_timescale" onchange="loadLeadList()">
                            <option value="">Select type</option>
                            <option value="today">Today</option>
                            <!-- <option value="current_week">Current Week</option> -->
                            
                            <option value="current_month">This Month</option>
                            <option value="last_week">Last Week</option>
                            <option value="last_month">Last Month</option>
                            <option value="lifetime">Lifetime</option>
                            </select>
                            <div class="row" id="lead_list"></div>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-one-profile" role="tabpanel" aria-labelledby="custom-tabs-one-profile-tab">
                     
                     <select id="appointment_timescale" onchange="loadAppointmentList()">
                            <option value="">Select type</option>
                            <option value="today">Today</option>
                            <option value="current_week">This Week</option>                           
                            <option value="current_month">This Month</option>
                            <option value="lifetime">Lifetime</option>
                            </select>
                            <div class="row" id="appointment_list"></div>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-one-messages" role="tabpanel" aria-labelledby="custom-tabs-one-messages-tab">
                     <h1 class="page-header update_status"><a href="{{url('admin/verify-document/'.$provider->id)}}" onclick="return confirm('Are you sure?')" class="btn btn-primary">Verify Document</a></h1>
                     <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Type</th>
                                <th>Change/Upload</th>
                                <th>Document</th>
                            </tr>
                            </thead>
                            <tbody>

                            <tr>
                                <td><strong>Identify:</strong></td>
                                <td>
<form method="post" class="FrmImgUpload" action="javascript:void(0)" enctype="multipart/form-data">
@csrf
<div class="form-group">
<input type="hidden" value="identity_proof" name="document_type">
<select id="document_name" name="document_name">
  <option value="Passport">Passport</option>
  <option value="Driving License">Driving License</option>                           
  <option value="Utility Bill">Utility Bill</option>
  <option value="Bank Statement">Bank Statement</option>
</select>
<input type="file" name="identity_proof" class="form-control">
<input type="hidden" name="uid" value="{{ request()->id }}">
<button type="submit" class="btn btn-success" style="margin-top:10px">Upload Image</button>
</div>
</form>

                                </td>
                                <td>
                      <a id="lb_identity_proof" href="{{!empty($providerDocs['identity_proof'])? asset('public/images/identity_proof').'/'.$providerDocs['identity_proof']:''}}" data-toggle="lightbox" data-title="sample 2 - black" data-gallery="gallery">

                      <img id="img_identity_proof" width="80px" height="60px" src="{{!empty($providerDocs['identity_proof'])? asset('public/images/identity_proof').'/'.$providerDocs['identity_proof']:''}}">

                      </a>
                                  

                                </td>
                              -
                            </tr>
                            <tr>
                                <td><strong>Address Proof:</strong></td>
                                <td>
<form method="post" class="FrmImgUpload" action="javascript:void(0)" enctype="multipart/form-data">
@csrf
<div class="form-group">
<input type="hidden" value="address_proof" name="document_type">
<select id="document_name" name="document_name">
  <option value="Passport">Passport</option>
  <option value="Driving License">Driving License</option>                           
  <option value="Utility Bill">Utility Bill</option>
  <option value="Bank Statement">Bank Statement</option>
</select>
<input type="file" name="address_proof" class="form-control">
<input type="hidden" name="uid" value="{{ request()->id }}">
<button type="submit" class="btn btn-success" style="margin-top:10px">Upload Image</button>
</div>
</form>
                                </td>
                                <td>
<a id="lb_address_proof" href="{{!empty($providerDocs['address_proof'])? asset('public/images/address_proof').'/'.$providerDocs['address_proof']:''}}" data-toggle="lightbox" data-title="sample 2 - black" data-gallery="gallery">
  
                                  <img id="{{!empty($providerDocs['address_proof'])? asset('public/images/address_proof').'/'.$providerDocs['address_proof']:''}}">
</a>
                                </td>
                             
                            </tr>
                            <tr>
                                <td><strong>Work Proof:</strong></td>
                                <td>
<form method="post" class="FrmImgUpload" action="javascript:void(0)" enctype="multipart/form-data">
@csrf
<div class="form-group">
<input type="hidden" value="right_to_work_proof" name="document_type">
<select id="document_name" name="document_name">
  <option value="Passport">Passport</option>
  <option value="Driving License">Driving License</option>                           
  <option value="Utility Bill">Utility Bill</option>
  <option value="Bank Statement">Bank Statement</option>
</select>
<input type="file" name="right_to_work_proof" class="form-control">
<input type="hidden" name="uid" value="{{ request()->id }}">
<button type="submit" class="btn btn-success" style="margin-top:10px">Upload Image</button>
</div>
</form>                                  
                                </td>
                                <td>
<a id="lb_right_to_work_proof" href="{{!empty($providerDocs['right_to_work_proof'])? asset('public/images/right_to_work_proof').'/'.$providerDocs['right_to_work_proof']:''}}" data-toggle="lightbox" data-title="sample 2 - black" data-gallery="gallery">
                                  <img id="img_right_to_work_proof" width="80px" height="60px" src="{{!empty($providerDocs['right_to_work_proof'])? asset('public/images/right_to_work_proof').'/'.$providerDocs['right_to_work_proof']:''}}">
</a>
                                </td>

                            </tr>
                            <tr>
                                <td><strong>Qualifiation:</strong></td>
                                <td>
<form method="post" class="FrmImgUpload" action="javascript:void(0)" enctype="multipart/form-data">
@csrf
<div class="form-group">
<input type="hidden" value="qualification" name="document_type">
<select id="document_name" name="document_name">
  <option value="Passport">Passport</option>
  <option value="Driving License">Driving License</option>                           
  <option value="Utility Bill">Utility Bill</option>
  <option value="Bank Statement">Bank Statement</option>
</select>
<input type="file" name="qualification" class="form-control">
<input type="hidden" name="uid" value="{{ request()->id }}">
<button type="submit" class="btn btn-success" style="margin-top:10px">Upload Image</button>
</div>
</form>                                  
                                </td>
                                <td>
<a id="lb_qualification"  href="{{!empty($providerDocs['qualification'])? asset('public/images/qualification').'/'.$providerDocs['qualification']:''}}" data-toggle="lightbox" data-title="sample 2 - black" data-gallery="gallery">
                                  <img id="img_qualification" width="80px" height="60px" src="{{!empty($providerDocs['qualification'])? asset('public/images/qualification').'/'.$providerDocs['qualification']:''}}">
</a>
                                </td>
                               
                            </tr>
                            <tr>
                                <td><strong>Insurance Certification:</strong></td>
                                <td>
<form method="post" class="FrmImgUpload" action="javascript:void(0)" enctype="multipart/form-data">
@csrf
<div class="form-group">
<input type="hidden" value="insurance_certificate" name="document_type">
<select id="document_name" name="document_name">
  <option value="Passport">Passport</option>
  <option value="Driving License">Driving License</option>                           
  <option value="Utility Bill">Utility Bill</option>
  <option value="Bank Statement">Bank Statement</option>
</select>
<input type="file" name="insurance_certificate" class="form-control">
<input type="hidden" name="uid" value="{{ request()->id }}">
<button type="submit" class="btn btn-success" style="margin-top:10px">Upload Image</button>
</div>
</form>                                  
                                </td>
                                <td>
<a id="lb_insurance_certificate" href="{{!empty($providerDocs['insurance_certificate'])? asset('public/images/insurance_certificate').'/'.$providerDocs['insurance_certificate']:''}}" data-toggle="lightbox" data-title="sample 2 - black" data-gallery="gallery">
                                  <img id="img_insurance_certificate" width="80px" height="60px" src="{{!empty($providerDocs['insurance_certificate'])? asset('public/images/insurance_certificate').'/'.$providerDocs['insurance_certificate']:''}}">
</a>
                                </td>
                               
                            </tr>
                            <tr>
                                <td><strong>Incorporation Certification:</strong></td>
                                <td>
<form method="post" class="FrmImgUpload" action="javascript:void(0)" enctype="multipart/form-data">
@csrf
<div class="form-group">
<input type="hidden" value="incorporation_certificate" name="document_type">
<select id="document_name" name="document_name">
  <option value="Passport">Passport</option>
  <option value="Driving License">Driving License</option>                           
  <option value="Utility Bill">Utility Bill</option>
  <option value="Bank Statement">Bank Statement</option>
</select>
<input type="file" name="incorporation_certificate" class="form-control">
<input type="hidden" name="uid" value="{{ request()->id }}">
<button type="submit" class="btn btn-success" style="margin-top:10px">Upload Image</button>
</div>
</form>                                    
                                </td>
                                <td>
<a id="lb_incorporation_certificate" href="{{!empty($providerDocs['incorporation_certificate'])? asset('public/images/incorporation_certificate').'/'.$providerDocs['incorporation_certificate']:''}}" data-toggle="lightbox" data-title="sample 2 - black" data-gallery="gallery">
                                  <img id="img_incorporation_certificate" width="80px" height="60px" src="{{!empty($providerDocs['incorporation_certificate'])? asset('public/images/incorporation_certificate').'/'.$providerDocs['incorporation_certificate']:''}}">
</a>
                                </td>
                             
                            </tr>
                            </tbody>
                            </table>
                  </div>
                  <div class="tab-pane fade" id="custom-tabs-one-settings" role="tabpanel" aria-labelledby="custom-tabs-one-settings-tab">
                     <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <tr>
                            <!-- <th>Id</th> -->
                            <th>Day</th>
                            <th>Start</th>
                            <th>End</th>
                            
                        </tr>

                         @foreach($provider->user_availabilities as $single) 

                            <tr>
                                <td>{{ ucfirst($single->day) }}</td>
                                <td>{{ $single->start_time }}</td>
                                <td>{{ $single->end_time }}</td>
                            </tr>

                         @endforeach

                     </table>
                  </div>

                  <div class="tab-pane fade" id="services-tab-content" role="tabpanel" aria-labelledby="services-tab">
                     <button type="button" class="btn btn-primary add_service" id="add_service" >Add Service</button><br>

                     <div class="row" id="service_list">
                     <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <tr>
                            <!-- <th>Id</th> -->
                            <th>Service</th>
                            <th>Category</th>
                            <th>Duration</th>
                            <th>Price</th>
                            
                        </tr>

                         @foreach($provider->providerServices as $single) 

                            <tr>
                                <td>{{ $single->service_name }}</td>
                                <td>{{ get_category_name($single->category_id) }}</td>
                                <td>{{ $single->duration }}</td>
                                <td>{{ $single->price }}</td>
                            </tr>

                         @endforeach

                     </table>
                     </div>
                     
                  </div>


                </div>
              </div>
              <!-- /.card -->
            </div>
          </div>
        <!-- ------------------------------------------ -->

        </div>
        <!-- /.card-body -->
       <!--  <div class="card-footer">
          Footer
        </div> -->
        <!-- /.card-footer-->
      </div>
      <!-- /.card -->

    </section>
    <!-- /.content -->

<!--------------------------- End --------------------------->
<!--------------------------- End --------------------------->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Service</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" >
        <form method="post" class="FrmAddService" action="javascript:void(0)" >
                {{ csrf_field() }}
                    <div class="form-group has-success">
                        <input type="hidden" name="uid" value="{{ request()->id }}">
                    </div>

                    <div class="form-group">
                        <label>Service Name</label>
                        <input type="text" name="service_name" class="form-control" id="service_name">

                       <span class="text-danger">{{ $errors->first('service_name') }}</span>


                    </div>

                    <div class="form-group">
                        <label>Service Category</label>
                        
                          @if(isset($scats) && !empty($scats))   
                        <select class="form-control" name="service_category">
                         
                                
                                @foreach($scats as $single) 
                                <option value="{{$single->id}}">{{$single->service_name}}</option>
                                
                                @endforeach
                            
                        </select>
                        @endif

                    </div>

                    <div class="form-group">
                        <label>Duration</label>
                        <input type="text" name="service_duration"  class="form-control" >
                    </div>

                    <div class="form-group">
                        <label>Price</label>
                        <input type="text" name="service_price"  class="form-control" >
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="submit_send_message">Send</button>
      </div> -->
    </div>
  </div>
</div>
<!-- ///////////////////////////////////////////////////////// -->

@endsection

@section('scripts')

<style>
h1.page-header.update_status {
    float: right;
}
</style>

<script>

     $(document).ready(function ()
    {
       
       /*Add Service*/

        $('#add_service').click(function(){
          $('#exampleModal').modal('show');
        });
        /*
          Change/Upload Image
        */

        $('.FrmAddService').on('submit',(function(e) {
         
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
             
            e.preventDefault();
           
            var formData = new FormData(this);
            
            $.ajax({
             
               type:'POST',
             
               url: "{{url('admin/add-provider-service')}}",
             
               data:formData,
             
               cache:false,
             
               contentType: false,
             
               processData: false,
             
               success:function(data){
                   // alert('sdfsdf');

                    if(!data.status){
                      toastr.error(data.error); 
                    }else{
                      toastr.success(data.msg); 
                      $('#exampleModal').modal('hide');
                      loadProviderServiceList();
                    }

                    
                   

                },

                error: function(data){

                   console.log(data);

                }
             
            });
         
        }));
        /*End*/
       /*End*/




        /*
          Change/Upload Image
        */

        $('.FrmImgUpload').on('submit',(function(e) {
         
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
             
            e.preventDefault();
           
            var formData = new FormData(this);
            var img = "#img_"+formData.get('document_type');
            $.ajax({
             
               type:'POST',
             
               url: "{{url('admin/provider-change-upload-document')}}",
             
               data:formData,
             
               cache:false,
             
               contentType: false,
             
               processData: false,
             
               success:function(data){
             
                       switch(formData.get('document_type')) {
                          case "identity_proof":
                            $(img).attr('src', "{{ asset('public/images/identity_proof') }}"+"/"+ data.data.document_attachment);
                            $("#lb_identity_proof").attr("href", "{{ asset('public/images/identity_proof') }}"+"/"+ data.data.document_attachment);
                            break;
                          case "address_proof":
                            $(img).attr('src', "{{ asset('public/images/address_proof') }}"+"/"+ data.data.document_attachment);
                            $("#lb_address_proof").attr("href", "{{ asset('public/images/address_proof') }}"+"/"+ data.data.document_attachment);
                            break;
                          case "right_to_work_proof":
                            $(img).attr('src', "{{ asset('public/images/right_to_work_proof') }}"+"/"+ data.data.document_attachment);
                            $("#lb_right_to_work_proof").attr("href", "{{ asset('public/images/right_to_work_proof') }}"+"/"+ data.data.document_attachment);
                            break;  
                          case "qualification":
                            $(img).attr('src', "{{ asset('public/images/qualification') }}"+"/"+ data.data.document_attachment);
                            $("#lb_qualification").attr("href", "{{ asset('public/images/qualification') }}"+"/"+ data.data.document_attachment);
                            break;
                          case "insurance_certificate":
                            $(img).attr('src', "{{ asset('public/images/insurance_certificate') }}"+"/"+ data.data.document_attachment);
                            $("#lb_insurance_certificate").attr("href", "{{ asset('public/images/insurance_certificate') }}"+"/"+ data.data.document_attachment);
                            break;
                          case "incorporation_certificate":
                            $(img).attr('src', "{{ asset('public/images/incorporation_certificate') }}"+"/"+ data.data.document_attachment);
                            $("#lb_incorporation_certificate").attr("href", "{{ asset('public/images/incorporation_certificate') }}"+"/"+ data.data.document_attachment);
                            break;
                          default:
                    // code block
                } 

                },

                error: function(data){

                   console.log(data);

                }
             
            });
         
        }));
        /*End*/

        loadAppointmentList();
        loadLeadList();
        loadProviderServiceList();

        $(document).on('click', '[data-toggle="lightbox"]', function(event) {
      event.preventDefault();
      $(this).ekkoLightbox({
        alwaysShowClose: true
      });
    });


    });

     function loadAppointmentList(url){
        var url = url || "{{ url('admin/provider-appointment-list') }}";
        var search_filter = $("#search_form").serializeArray(); // get form data.
        search_filter.push('_token', '{{ csrf_token() }}');
        var timescale = $("#appointment_timescale").val();    
        
        $.ajax({
            type: "get", // send post type data
            url: url , // send data on this url.
            data: {search:search_filter,timescale:timescale,user_id:"{{ request()->id }}"}, // send form data on server side.
            success: function (response)
            {
                // if (response.success) {
                    $("#appointment_list").html(response.html); // Show category list content.
                // }
            },
            error: function (err) {
                var obj = jQuery.parseJSON(err.responseText);
                for (var x in obj) {
                   
                }
            }
        });
     }


     function loadLeadList(url){
        var url = url || "{{ url('admin/provider-lead-list') }}";
        var search_filter = $("#search_form").serializeArray(); // get form data.
        search_filter.push('_token', '{{ csrf_token() }}');
        var timescale = $("#lead_timescale").val();

        $.ajax({
            type: "get", // send post type data
            url: url , // send data on this url.
            data: {search:search_filter,timescale:timescale,user_id:"{{ request()->id }}"}, // send form data on server side.
            success: function (response)
            {
                // if (response.success) {
                    $("#lead_list").html(response.html); // Show category list content.
                // }
            },
            error: function (err) {
                var obj = jQuery.parseJSON(err.responseText);
                for (var x in obj) {
                   
                }
            }
        });
     }

     function loadProviderServiceList(url){
        var url = url || "{{ url('admin/get-provider-service-list') }}";
        var search_filter = $("#search_form").serializeArray(); // get form data.
        search_filter.push('_token', '{{ csrf_token() }}');

        $.ajax({
            type: "get", // send post type data
            url: url , // send data on this url.
            data: {search:search_filter,user_id:"{{ request()->id }}"}, // send form data on server side.
            success: function (response)
            {
                // if (response.success) {
                    $("#service_list").html(response.html); // Show category list content.
                // }
            },
            error: function (err) {
                var obj = jQuery.parseJSON(err.responseText);
                for (var x in obj) {
                   
                }
            }
        });
     }

</script>

@endsection