@extends('admin.layouts.adminlte')


@section('content')


<!--------------------------- Start --------------------------->
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Change Profile Picture</h1>
          </div>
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
          <h3 class="card-title">Change Profile Picture</h3>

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
        	<div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle" id="img_profile" src="{{ asset('public/images/admin_profile_picture') }}/{{$user->profile_picture}}" alt="User profile picture">
                </div>

                
              </div>
         <form method="post" class="FrmImgUpload" action="javascript:void(0)" enctype="multipart/form-data">
@csrf
<div class="form-group">

<input type="file" name="profile_picture" class="form-control">

<button type="submit" class="btn btn-success" style="margin-top:10px">Upload Image</button>
</div>
</form>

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

@endsection


@section('scripts')
<script>

     $(document).ready(function ()
    {
       
       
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
            //var img = "#img_"+formData.get('document_type');
            $.ajax({
             
               type:'POST',
             
               url: "{{url('admin/myaccount/upload-profile-image')}}",
             
               data:formData,
             
               cache:false,
             
               contentType: false,
             
               processData: false,
             
               success:function(data){
             
                       $("#img_profile").attr('src', "{{ asset('public/images/admin_profile_picture') }}"+"/"+ data.data.profile_picture);

                },

                error: function(data){

                   console.log(data);

                }
             
            });
         
        }));
        /*End*/

        


    });

     


     

     

</script>
@endsection