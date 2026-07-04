@extends('admin.layouts.adminlte')


@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Provider Earning</h1>
            </div>
            
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
       
        <select id="select_provider" onchange="loadProviderEarnings()">
                            <option value="">Select Provider</option>
                            @if(isset($providers) && !empty($providers))
                                
                                @foreach($providers as $single) 
                               <option value="{{ $single->id }}">{{ $single->name }}</option>
                                
                                @endforeach
                            @endif
                            </select>

        <select id="appointment_timescale" onchange="loadProviderEarnings()">
                            <option value="">Select type</option>
                            <option value="today">Today</option>
                            <option value="current_week">This Week</option>                           
                            <option value="last_week">Last Week</option> 
                            <option value="current_month">This Month</option>
                            <option value="last_month">Last Month</option>

                            <option value="lifetime">Lifetime</option>
                            </select>
        <div class="row" id="provider_earning_list">

            <table class="table table-bordered table-striped" id="provider_earning_dtable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Provider Name</th>
                        <th>Email</th>
                        <th>Total Earning</th>
                    </tr>
                </thead>
            </table>
            
            <!-- /.col-lg-12 -->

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

     $(document).ready(function ()
    {
       $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
  });

var timescale = $("#appointment_timescale").val();    
        var provider = $("#select_provider").val();   

$('#provider_earning_dtable').DataTable({
       processing: true,
       serverSide: true,
       ajax: {
        url: "{{ url('admin/load-provider-earning-list') }}",
        type: 'GET',
        data: function (d) {
          d.timescale = $("#appointment_timescale").val();   
          d.providerId = $("#select_provider").val(); 
          }
       },
       
       columns: [
                { data: 'id', name: 'id', 'visible': false},
                { data: 'provider.name', name: 'provider.name' },
                { data: 'provider.email', name: 'provider.email' },
                { data: 'totEarning', name: 'totEarning', searchable: false},
            ],
      order: [[0, 'desc']]
})

        //loadProviderEarnings();

        $(document).on('change','#select_provider, #appointment_timescale',function(){
        $('#provider_earning_dtable').DataTable().draw(true);
        }); 


    });

     function loadProviderEarnings(url){
        var url = url || "{{ url('admin/load-provider-earning-list') }}";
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