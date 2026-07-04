
<div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Provider List
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <tr>
                            <!-- <th>Id</th> -->
                            <th>Provider Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Email Verified</th>
                            <th>Mobile verified</th>
                            <th>Account Status</th>
                            <th>Call Verification</th>
                            <th>Service Category</th>
                            <th>Address</th>
                            <th>Postcade</th>
                            <th>Location</th>
                            <th>Booking/Leads</th>
                            <th>Action</th>
                        </tr>
                    <?php
// echo "<pre>";
// print_r($serviceList);die;
                    ?>
                   @if(isset($providerList) && !empty($providerList))
                                
                                @foreach($providerList as $single) 
                                <tr>
                                    <!-- <td>{{ $single->id }}</td> -->
                                    <td>{{ $single->name }}</td>
                                    <td>{{ $single->email }}</td>
                                    <td>{{ $single->phone }}</td>
                                    
                                    <td>
                                        @if(isset($single->email_verified) && ($single->email_verified))
                                        Yes
                                        @else
                                        No
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($single->phone_verified) && ($single->phone_verified))
                                        Yes
                                        @else
                                        No
                                        @endif
                                        
                                    </td>
                                    <td>
                                        @if(isset($single->account_status) && ($single->account_status))
                                        Verified
                                        @else
                                        Pending
                                        @endif
                                        
                                    </td>
                                    <td>
                                        {{ $single->vcall_verification }} - <br>
                                        {{ $single->vcall_remark }}<br>
                                        <a href="{{url('admin/provider-vcall-verification/'.$single->id)}}">Edit</a>
                                    </td>

                                    <td>{{ get_category_name($single->pcat) }}</td>
                                    <td>{{ $single->address }}</td>
                                    <td>{{ $single->postcode }}</td>
                                    <td>{{ $single->location_type }}</td>
                                    

                                    <td>
                                    
                                    <a href="{{url('admin/booking/appointment/'.$single->id)}}" class="btn btn-primary">Bookings
                                         <span style="color: yellow;">{{count($single->bookings)}}</span>
                                    </a>
                                  
                                    <a href="{{url('admin/booking/lead/'.$single->id)}}" class="btn btn-primary">Leads  <span style="color: yellow;"> 
                                    {{count($single->leads)}} </span>
                                    </a>
                                  
                                    </td>
                                    <td>
                                        <a href="{{url('admin/delete-provider/'.$single->id)}}" onclick="return confirm('Are you sure?')">Delete</a>
                                        <a href="{{url('admin/view-provider/'.$single->id)}}" >View</a>
                                    </td>
                                    
                                </tr>
                                
                                @endforeach
                            @endif
                  
          </table>
                                 <div class="d-flex justify-content-center">
                                {{$providerList->links()}}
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



