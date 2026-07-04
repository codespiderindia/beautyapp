
<div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                  Appointment List
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <tr>
                           
                            <th>Provider Name</th>
                            <th>Email</th>
                            <th>Total Earning</th>
                            
                            <!-- <th>Action</th> -->
                        </tr>
                    <?php

                    ?>
                   @if(isset($bookings) && !empty($bookings))
                                
                                @foreach($bookings as $single) 
                                <tr>
                                    
                                    <td>{{ $single->provider->name }}</td>
                                    <td>{{ $single->provider->email }}</td>
                                    <td>{{ number_format($single->totEarning,2) }}</td>
                                    <!-- <td>
                                        <a href="{{url('admin/view-booking/'.$single->id)}}" >View</a>
                                    </td> -->
                                    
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
                loadProviderEarnings(pageLink);
                });
            </script>



