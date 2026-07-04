@extends('admin.layouts.adminlte')


@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Provider Credit Purchase</h1>
            </div>
            
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
       
        <select id="select_provider" onchange="loadProviderCreditPurchase()">
                            <option value="">Select Provider</option>
                            @if(isset($providers) && !empty($providers))
                                
                                @foreach($providers as $single) 
                               <option value="{{ $single->user->id }}">{{ $single->user->name }}</option>
                                
                                @endforeach
                            @endif
                            </select>

        <select id="appointment_timescale" onchange="loadProviderCreditPurchase()">
                            <option value="">Select type</option>
                            <option value="today">Today</option>
                            <option value="current_week">This Week</option>                           
                            <option value="last_week">Last Week</option> 
                            <option value="current_month">This Month</option>
                            <option value="last_month">Last Month</option>

                            <option value="lifetime">Lifetime</option>
                            </select>
        <div class="row" id="provider_earning_list">
            
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

    </div>
    <!-- /.container-fluid -->
</div>
@endsection

@section('scripts')
<script>

     $(document).ready(function ()
    {
       
        loadProviderCreditPurchase();
    });

     function loadProviderCreditPurchase(url){
        var url = url || "{{ url('admin/load-provider-credit-purchase-list') }}";
        var search_filter = $("#search_form").serializeArray(); 
        search_filter.push('_token', '{{ csrf_token() }}');
        var timescale = $("#appointment_timescale").val();    
        var provider = $("#select_provider").val();    

        $.ajax({
            type: "get", // send post type data
            url: url , // send data on this url.
            //data: {search:search_filter,timescale:timescale,user_id:"{{ request()->id }}"}, 
            data: {search:search_filter,timescale:timescale,providerId:provider}, 
            success: function (response)
            {
                // if (response.success) {
                    $("#provider_earning_list").html(response.html); // Show category list content.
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