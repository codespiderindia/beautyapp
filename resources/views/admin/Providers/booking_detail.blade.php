@extends('admin.layouts.adminlte')


@section('content')
<div id="page-wrapper">

    <div class="container-fluid">
    
        <div class="row">
            <div class="col-lg-6">
                <h1 class="page-header">booking Detail</h1>
            </div>
            <div class="col-lg-6">
              
            </div>
        </div>
        <!-- /.row -->
        <div class="row" id="service_list">
        @if (\Session::has('success'))
                    <div class="alert alert-success fade in alert-dismissible">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
                        <ul>
                            <li>{!! \Session::get('success') !!}</li>
                        </ul>
                    </div>
                    
                @endif
        <div class="row">
            <div class="col-lg-6">
            <p><strong>Refrence Id:</strong>#{{$booking->reference_id}}</p>
            <p><strong>User:</strong>{{$booking->user->name}}</p>
            <p><strong>Provider:</strong>{{$booking->provider->name}}</p>
            <p><strong>Provider Note:</strong>{{$booking->provider_note}}</p>
            <p><strong>Description:</strong>{{$booking->description}}</p>
            <p><strong>Date:</strong>{{$booking->date}}</p>
            <p><strong>Time:</strong>{{$booking->time}}</p>
            <p><strong>Address:</strong>{{$booking->address}}</p>
            <p><strong>Status:</strong>{{$booking->status}}</p>
            </div>
            <div class="col-lg-6">
            <h1 class="page-header update_status"><a href="{{url('admin/providers')}}"  class="btn btn-primary">Back</a></h1>
            </div>
        </div>
            
        </div>
        <!-- /.row -->

    </div>
    <!-- /.container-fluid -->
</div>
<style>
h1.page-header.update_status {
    float: right;
}
</style>

@endsection