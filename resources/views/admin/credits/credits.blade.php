@extends('admin.layouts.adminlte')


@section('content')
<!--------------------------- Start --------------------------->
<!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Credit Report - Service Providers</h1>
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
          <h3 class="card-title">Credit Report - Service Providers</h3>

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
         
         <div class="row" id="user_list">

            <table class="table table-bordered table-striped" id="dtable_user_list">
                <thead>
                    <tr>
                        <th>#</th>
                        <th><input type="checkbox" name="chkAll" id="chkAll" class="chkAll chk"></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Postcode</th>
                        <th>Available Credit</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
            <!-- /.col-lg-12 -->
        </div>

        </div>
        <!-- /.card-body -->
        <div class="card-footer">
          <button type="button" class="btn btn-primary send_message disabled" id="send_message" disabled = "disabled">Send Message</button>
        </div>
        <!-- /.card-footer-->
      </div>
      <!-- /.card -->

    </section>
    <!-- /.content -->

<!--------------------------- End --------------------------->


<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Send Bonus Credit</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form>
          <div class="form-group">
                <label for="exampleInputEmail1">Credit Amount</label>
                <input type="text" class="form-control" name="credit_amt" id="credit_amt">
                <!-- <span class="text-danger">{{ $errors->first('discount_amt') }}</span> -->
              </div>

          <!-- <div class="form-group">
            <label for="message-text" class="col-form-label">Message:</label>
            <textarea class="form-control" id="message-text"></textarea>
          </div> -->
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="submit_send_message">Send</button>
      </div>
    </div>
  </div>
</div>
<!-- ///////////////////////////////////////////////////////// -->
@endsection

@section('scripts')

<script>
/*
     $(document).ready(function ()
    {
       
        loadServiceList();
    });

     function loadServiceList(url){
        var url = url || "{{ url('admin/credit-user-list') }}";
        var search_filter = $("#search_form").serializeArray(); // get form data.
        search_filter.push('_token', '{{ csrf_token() }}');
        $.ajax({
            type: "get", // send post type data
            url: url , // send data on this url.
            data: search_filter, // send form data on server side.
            success: function (response)
            {
                // if (response.success) {
                    $("#user_list").html(response.html); // Show category list content.
                // }
            },
            error: function (err) {
                var obj = jQuery.parseJSON(err.responseText);
                for (var x in obj) {
                   
                }
            }
        });
     }

     */
</script>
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
        url: "{{ url('admin/credit-user-list') }}",
        type: 'GET',
       },
       columns: [
                { data: 'id', name: 'id', 'visible': false},
                { data: 'chk', name: 'chk',orderable: false},
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'phone', name: 'phone' },
                { data: 'address', name: 'address' },
                { data: 'postcode', name: 'postcode' },
                { data: 'credit_points', name: 'credit_points' },
                
                {data: 'action', name: 'action', orderable: false},
               
               

             ],
      order: [[0, 'desc']]
});


// Check all 
   $('#chkAll').click(function(){
      if($(this).is(':checked')){
         $('.cbselected').prop('checked', true);
      }else{
         $('.cbselected').prop('checked', false);
      }
   });

   

   $(document).on('change', '.chk',function() {
//const checked = $(this).is(':checked'); 

        var count = $('input[name="chkRow[]"]:checked').length;
        if(count>0){
            $('#send_message').removeClass('disabled');
            $('#send_message').prop('disabled', false);
        }else{
          $('#send_message').addClass('disabled');
         // $('#send_message').prop('disabled', true);
        }

});


    $('#send_message').click(function(){
      $('#exampleModal').modal('show');
    });
   $('#submit_send_message').click(function(){

    //$('#exampleModal').modal('hide');

      var deleteids_arr = [];
      // Read all checked checkboxes
     // $("input:checkbox[class=cbselected]:checked").each(function () {
       $(".cbselected:checkbox:checked").each(function () {
         deleteids_arr.push($(this).val());
      });

      // Check checkbox checked or not
     /* if(deleteids_arr.length > 0){

         // Confirm alert
         var confirmdelete = confirm("Do you really want to Delete records?");
         if (confirmdelete == true) {

            $.ajax({

   
      
  
               url: "{{ url('admin/credit-send-invite') }}",
               type: 'post',
               data: {"_token": "{{ csrf_token() }}",request: 2,deleteids_arr: deleteids_arr},
               success: function(response){
                  
                  alert(response);
               }
            });
         } 
      }*/

      $.ajax({

   
      
  
               url: "{{ url('admin/credit-send-invite') }}",
               type: 'post',
               data: {"_token": "{{ csrf_token() }}",request: 2,deleteids_arr: deleteids_arr},
               success: function(data){
                  
                  //alert(response.msg);
                  if (data.success) {
                    toastr.success(data.msg); 
                    
                 
                } else {
                    toastr.error(data.msg); 
                }

               }
            });

   });

})
 
</script>

@endsection