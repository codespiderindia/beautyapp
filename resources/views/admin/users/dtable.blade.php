@extends('admin.layouts.adminlte')


@section('content')

<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">User List</h1>
            </div>
            
        </div>
        <!-- /.row -->
        <div class="row" id="service_list">
            
            <table class="table table-bordered table-striped" id="laravel_datatable">
   <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Postcade</th>

        <th>Action</th>
      </tr>
   </thead>
</table>

        </div>
        <!-- /.row -->

    </div>
    <!-- /.container-fluid -->
</div>
@endsection
@section('scripts')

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
                /*{data: 'action', name: 'action', orderable: false},*/
               /* { data: 'created_at', name: 'created_at' },*/
               

             ],
      order: [[0, 'desc']]
});
})
 
</script>

@endsection