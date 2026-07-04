@extends('admin.layouts.adminlte')


@section('content')
<div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h1 class="page-header">Edit</h1>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <!-- /.row -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Call  Verfication
                                </div>
                                <div class="panel-body">
        <div class="row" id="service_list">
            <div class="col-lg-6">
            <form role="form" method="post" action="{{url('admin/update-call-verification')}}">
                {{ csrf_field() }}
                    <div class="form-group has-success">
                        <input type="hidden" name="id" value="{{$provider->id}}">
                    </div>

                   

                    <div class="form-group">
                        <label>Status</label>
                        <select name="vcall_verification">
                        <option {{old('vcall_verification',$provider->vcall_verification)=="Pending"? 'selected':''}}  value="Pending">Pending</option>
                        <option {{old('vcall_verification',$provider->vcall_verification)=="Verified"? 'selected':''}} value="Verified">Verified</option>
                        </select>
                    </div>

                     <div class="form-group">
                        <label>Remark</label>
                        <input type="text" name="vcall_remark" value="{{$provider->vcall_remark}}" class="form-control" id="vcall_remark" value="{{old('vcall_remark') }}">

                       <!-- <span class="text-danger">{{ $errors->first('vcall_remark') }}</span> -->


                    </div>



                    
                    
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{url('admin/providers')}}" class="btn btn-warning">Cancel</a>
                </form>
            </div>
        </div>
                      </div>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.container-fluid -->
            </div>
        <!-- /.row -->

    </div>
    <!-- /.container-fluid -->
</div>



@endsection