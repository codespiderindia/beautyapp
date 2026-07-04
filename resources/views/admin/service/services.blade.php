@extends('admin.layouts.adminlte')

@section('content')

<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Service Category</h1>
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
          <h3 class="card-title">Service Category</h3>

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
            <h1 class="page-header"><a href="{{url('admin/add-service')}}" class="btn btn-primary">Add Service</a></h1>
         <div class="row" id="service_list">
            <table class="table table-bordered table-striped" id="laravel_datatable">
   <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Verified Providers</th>
        <th>Unverified Providers</th>
        <th>Total Providers</th>
        <th>Blocked Providers</th>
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


@endsection
@section('scripts')
<script>
/*
     $(document).ready(function ()
    {
       
        loadServiceList();
    });

     function loadServiceList(url){
        var url = url || "{{ url('admin/service-list') }}";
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

    $('#laravel_datatable').DataTable({
           processing: true,
           serverSide: true,
           ajax: {
            url: "{{ url('admin/service-list') }}",
            type: 'GET',
           },
           columns: [
                    { data: 'id', name: 'id', 'visible': false},
                    { data: 'service_name', name: 'service_name' },
                    { data: 'verified_providers', name: 'verified_providers' },
                    { data: 'unverified_providers', name: 'unverified_providers' },
                    { data: 'total_providers', name: 'total_providers' },
                    { data: 'blocked_providers', name: 'blocked_providers' },
                    {data: 'action', name: 'action', orderable: false},
                 ],
          order: [[0, 'desc']]
    })
})
 
</script>

@endsection