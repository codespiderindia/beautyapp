@extends('admin.layouts.adminlte')


@section('content')
<!-- Start -->
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <!-- <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Service</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Blank Page</li>
            </ol>
          </div>
        </div> -->
      </div>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Add Staff</h3>

          <!-- <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
              <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
              <i class="fas fa-times"></i>
            </button>
          </div> -->
        </div>
        <div class="card-body">
         
            <form role="form" method="post" action="{{url('admin/staff/save')}}">
                {{ csrf_field() }}
                   

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="staff_name" class="form-control" id="staff_name" value="{{old('staff_name') }}">

                       <span class="text-danger">{{ $errors->first('staff_name') }}</span>


                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="staff_email" class="form-control" id="staff_email" value="{{old('staff_email') }}" placeholder="Enter valid email">

                       <span class="text-danger">{{ $errors->first('staff_email') }}</span>


                    </div>
                    
                    
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{url('admin/staff')}}" class="btn btn-warning">Cancel</a>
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
<!-- End -->
@endsection