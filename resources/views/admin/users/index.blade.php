@extends('admin.layouts.adminlte')


@section('content')

<!--------------------------- Start --------------------------->
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>User List</h1>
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
          <h3 class="card-title">User List</h3>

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
         <div class="row" id="user_list">

            <table class="table table-bordered table-striped" id="dtable_user_list">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Postcode</th>
                        <th>Booking History</th>

                        <!-- <th>Action</th> -->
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
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">User Booking History</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="user_lead_history">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <!-- <button type="button" class="btn btn-primary" id="submit_send_message">Send</button> -->
      </div>
    </div>
  </div>
</div>
<!-- ///////////////////////////////////////////////////////// -->
@endsection
@section('scripts')

<link  href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css" rel="stylesheet">


<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>

<script>

   $(document).ready( function () {
    $(document).on('click','.vbooking', function(){

        var uid = $(this).data('id');
        loadLeadHistory(uid);



    });
   $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
  });

$('#dtable_user_list').DataTable({
       processing: true,
       serverSide: true,
       ajax: {
        url: "{{ url('admin/user-list') }}",
        type: 'GET',
       },
       columns: [
                { data: 'id', name: 'id', 'visible': false},
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'phone', name: 'phone' },
                { data: 'address', name: 'address' },
                { data: 'postcode', name: 'postcode' },
                { data: 'bookings', name: 'bookings' },
                
                /*{data: 'action', name: 'action', orderable: false},*/
               /* { data: 'created_at', name: 'created_at' },*/
               

             ],
      order: [[0, 'desc']]
});
})

   function loadLeadHistory(uid,url){
       // var uid = uid;

        var url = url || "{{ url('admin/user-lead-history') }}";
        var search_filter = $("#search_form").serializeArray(); // get form data.
        search_filter.push('_token', '{{ csrf_token() }}');
        $.ajax({
            type: "get", // send post type data
            url: url , // send data on this url.
            //data: search_filter, // send form data on server side.
            data: {search:search_filter,user_id: uid}, // send form data on server side.
            success: function (response)
            {
                
             // alert(response.html);
                //if (response.success) {
                   $("#user_lead_history").html(response.html); // Show category list content.
                   $('#exampleModal').modal('show');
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