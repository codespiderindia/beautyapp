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
                                    Update Lead Price
                                </div>
                                <div class="panel-body">
        <div class="row" id="service_list">
            <div class="col-lg-6">
            <form role="form" method="post" action="{{url('admin/lead/update')}}">
                {{ csrf_field() }}
                    <div class="form-group has-success">
                        <input type="hidden" name="id" value="{{$lead->id}}">
                        <!-- <label class="control-label" for="inputSuccess">Input with success</label> -->
                        <input type="text" name="lead_price" value="{{$lead->price}}" class="form-control" id="lead_price">
                    </div>
                    <div class="form-group">
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                  <input type="checkbox" class="custom-control-input" value="1" name="discount_flag" id="discount_flag" @if(old('discount_flg',$lead->discounted)==1) checked @endif>
                  <label class="custom-control-label" for="discount_flag">Discounted(Yes/No)</label>
                </div>
              </div>
                    
              <div class="form-group">
                <label for="exampleInputEmail1">Discount Credit Amount</label>
                <input type="text" class="form-control" name="discount_amt" id="discount_amt" value="{{number_format($lead->discountCredit,2)}}" value="{{old('discountCredit') }}">
                <span class="text-danger">{{ $errors->first('discount_amt') }}</span>
              </div>
                    
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{url('admin/leads')}}" class="btn btn-warning">Cancel</a>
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