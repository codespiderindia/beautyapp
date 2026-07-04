@extends('admin.layouts.adminlte')


@section('content')
<!--------------------------- Start --------------------------->
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Service</h1>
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
          <h3 class="card-title">Edit Service</h3>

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
         
            <form role="form" method="post" action="{{url('admin/update-provider-service')}}">
                {{ csrf_field() }}
                    <div class="form-group has-success">
                        <input type="hidden" name="id" value="{{$service->id}}">
                    </div>

                    <div class="form-group">
                        <label>Service Name</label>
                        <input type="text" name="service_name" value="{{$service->service_name}}" class="form-control" id="service_name" value="{{old('service_name') }}">

                       <span class="text-danger">{{ $errors->first('service_name') }}</span>


                    </div>

                    <div class="form-group">
                        <label>Booking Frequency</label>
                        <input type="text" name="service_frequency" value="{{$service->frequency}}"  class="form-control" id="service_frequency" value="{{old('service_frequency') }}">
                    </div>

                    <div class="form-group">
                        <label>Price</label>
                        <input type="text" name="service_price" value="{{$service->price}}" class="form-control" id="service_price" value="{{old('service_price') }}">
                        <span class="text-danger">{{ $errors->first('service_price') }}</span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{url('admin/provider-services')}}" class="btn btn-warning">Cancel</a>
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