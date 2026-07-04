
<div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                  <?php echo ucfirst($type);?>  List
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <tr>
                            <th>Id</th>
                            <th>RefrenceId</th>
                            <th>User Name</th>
                            <th>Provider Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Address</th>
                            <th>Action</th>
                        </tr>
                    <?php

                    ?>
                   @if(isset($bookings) && !empty($bookings))
                                
                                @foreach($bookings as $single) 
                                <tr>
                                    <td>{{ $single->id }}</td>
                                    <td>#{{ $single->reference_id}}</td>
                                    <td>{{ $single->user->name }}</td>
                                    <td>{{ $single->provider->name }}</td>
                                    <td>{{ $single->date }}</td>
                                    <td>{{ $single->time }}</td>
                                    <td>{{ $single->address }}</td>
                                    <td>
                                        <!-- <a href="{{url('admin/delete-delete/'.$single->id)}}" onclick="return confirm('Are you sure?')">Delete</a> -->
                                        <a href="{{url('admin/view-booking/'.$single->id)}}" >View</a>
                                    </td>
                                    
                                </tr>
                                
                                @endforeach
                            @endif
                  
          </table>
                                 <div class="d-flex justify-content-center">
                                {{$bookings->links()}}
        </div>                 </div>
                                    <!-- /.table-responsive -->
                                    
                                </div>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>

            <script>
                $(".pagination li a").on('click', function (e) {
                e.preventDefault();
                var $this = $(this);
                var pageLink = $this.attr('href');// to get url
                loadServiceList(pageLink);
                });
            </script>



