@extends('admin.layouts.adminlte')


@section('content')
<!--------------------------- Start --------------------------->
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Lead List</h1>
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
          <h3 class="card-title">Lead List</h3>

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
                        <th>Lead Detail</th>
                        <th>Client Name</th>
                        <th>Service Category</th>
                        <th>Location</th>
                        <th>Post Code</th>
                        <th>Lead Age</th>
                        <th>Price</th>
                        <th>Video Call</th>
                        <th>Submitted</th>
                        <th>Action</th>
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
        var url = url || "{{ url('admin/lead-list') }}";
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
        url: "{{ url('admin/lead-list') }}",
        type: 'GET',
       },
       columns: [
                { data: 'id', name: 'id', 'visible': false},
                { data: 'detail', name: 'detail' },
                { data: 'client.name', name: 'client.name' },
                { data: 'category.service_name', name: 'category.service_name' },
                { data: 'location', name: 'location' },
                { data: 'postal_code', name: 'postal_code' },
                { data: 'diff_minutes', name: 'diff_minutes' },
                { data: 'price', name: 'price' },
                { data: 'vcall_status', name: 'vcall_status' },
                { data: 'created_at', name: 'created_at' },
                /*{ data: 'address', name: 'address' },
                { data: 'postcode', name: 'postcode' },
                { data: 'location_type', name: 'location_type' },*/
                { data: 'action', name: 'action' }
            ],
      order: [[0, 'desc']]
})
})
 
</script>

@endsection