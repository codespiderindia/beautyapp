@extends('admin.layouts.adminlte')


@section('content')
<!--------------------------- Start --------------------------->
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Service Provider Directory</h1>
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
          <h3 class="card-title">Service Provider Directory</h3>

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
         <div class="row" id="provider_service_list">

            <table class="table table-bordered table-striped" id="provider_service_dtable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Provider Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Email Verified</th>
                        <th>Mobile verified</th>
                        <th>Account Status</th>
                        <th>Call Verification</th>
                        <!-- <th>Service Category</th> -->
                        <th>Address</th>
                        <th>Postcode</th>
                        <th>Location</th>
                        <th>Account Details</th>
                    </tr>
                </thead>
            </table>
            <!-- /.col-lg-12 -->
        </div>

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
/*
     $(document).ready(function ()
    {
       
        loadServiceList();
    });

     function loadServiceList(url){
        var url = url || "{{ url('admin/provider-list') }}";
        var search_filter = $("#search_form").serializeArray(); // get form data.
        search_filter.push('_token', '{{ csrf_token() }}');
        $.ajax({
            type: "get", // send post type data
            url: url , // send data on this url.
            data: search_filter, // send form data on server side.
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

     */
</script>
<link  href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css" rel="stylesheet">
<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>

<script>

   $(document).ready( function () {
   $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
  });

$('#provider_service_dtable').DataTable({
       processing: true,
       serverSide: true,
       ajax: {
        url: "{{ url('admin/provider-list') }}",
        type: 'GET',
       },
       columns: [
                { data: 'id', name: 'id', 'visible': false},
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'phone', name: 'phone' },
                { data: 'email_verified', name: 'email_verified' },
                { data: 'phone_verified', name: 'phone_verified' },
                { data: 'account_status', name: 'account_status' },
                { data: 'vcall_verification', name: 'vcall_verification' },
                /*{ data: 'pcat', name: 'pcat' },*/
                { data: 'address', name: 'address' },
                { data: 'postcode', name: 'postcode' },
                { data: 'location_type', name: 'location_type' },
                { data: 'action', name: 'action' },
            ],
      order: [[0, 'desc']]
})
})
 
</script>

@endsection