@extends('admin.layouts.adminlte')


@section('content')


<!--------------------------- Start --------------------------->
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Update Credit Points</h1>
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
          <h3 class="card-title">Update Credit Points</h3>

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
         <form role="form" method="post" action="{{url('admin/credit/update')}}">
                {{ csrf_field() }}
                    <div class="form-group has-success">
                        <input type="hidden" name="id" value="{{$user->id}}">
                        <!-- <label class="control-label" for="inputSuccess">Input with success</label> -->
                        <input type="text" name="credit_points" value="{{$user->credit_points}}" class="form-control" id="credit_points">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{url('admin/credits')}}" class="btn btn-warning">Cancel</a>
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