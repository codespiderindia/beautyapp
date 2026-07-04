@extends('admin.layouts.adminlte')


@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo ucfirst($type);?>  List</h1>
            </div>
            
        </div>
        <!-- /.row -->
        <div class="row" id="service_list">
            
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
       
        loadServiceList();
    });

     function loadServiceList(url){
        var url = url || "{{ url('admin/booking-list') }}";
        var search_filter = $("#search_form").serializeArray(); // get form data.
        search_filter.push('_token', '{{ csrf_token() }}');
        $.ajax({
            type: "get", // send post type data
            url: url , // send data on this url.
            data: {search:search_filter,type:"{{$type}}",user_id:"{{$user_id}}"}, // send form data on server side.
            success: function (response)
            {
                // if (response.success) {
                    $("#service_list").html(response.html); // Show category list content.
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