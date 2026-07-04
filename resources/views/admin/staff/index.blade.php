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
          <h1 class="page-header"><a href="{{url('admin/staff/add')}}" class="btn btn-primary">Add Staff</a></h1>
         <div class="row" id="user_list">

            <table class="table table-bordered table-striped" id="dtable_user_list">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <!-- <th>Phone</th>
                        <th>Address</th>
                        <th>Postcade</th> -->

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

<link  href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css" rel="stylesheet">


<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>

<script>

   $(document).ready( function () {
   $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
  });

$('#dtable_user_list').DataTable({
       processing: true,
       serverSide: true,
       ajax: {
        url: "{{ url('admin/staff-list') }}",
        type: 'GET',
       },
       columns: [
                { data: 'id', name: 'id', 'visible': false},
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
               /* { data: 'phone', name: 'phone' },
                { data: 'address', name: 'address' },
                { data: 'postcode', name: 'postcode' },*/
                {data: 'action', name: 'action', orderable: false},
               /* { data: 'created_at', name: 'created_at' },*/
               

             ],
      order: [[0, 'desc']]
});
})
 
</script>

@endsection