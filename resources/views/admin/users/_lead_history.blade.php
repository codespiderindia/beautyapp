
<div class="col-lg-12">
                            <div class="panel panel-default">
                               <!--  <div class="panel-heading">
                                    Leads List
                                </div> -->
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <tr>
                            <!-- <th>Id</th> -->
                            <th>Detail</th>
                            <!-- <th>Status</th> -->
                            <th>Provider</th>
                            <th>Address/Location</th>
                            <th>Post Code</th>
                            <!-- <th>Action</th> -->
                        </tr>
                    <?php
// echo "<pre>";
// print_r($serviceList);die;
                    ?>
                    
                   @if(isset($leads) && !empty($leads))
                                
                                @foreach($leads as $single) 
                                <tr>
                                    <!-- <td>{{ $single->id }}</td> -->
                                    <td>{{ $single->detail }}</td>
                                    <!-- <td></td> -->
                                    <td>
                                        @if($single->provider_name != "")
                                        {{ $single->provider_name }}
                                        @else
                                        Provider not found!
                                        @endif
                                    </td>
                                     <!-- <td>{{ $single->category->service_name }}</td> -->
                                     <td>{{ $single->address }}</td>
                                     <td>{{ $single->postal_code }}</td>

                                   
                                    <!-- <td>
                                        <a href="javascript:void(0)" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td> -->
                                    
                                </tr>
                                
                                @endforeach
                            @endif
                  
          </table>
                                 <div class="d-flex justify-content-center">
                                {{$leads->links()}}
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
                var uid = "{{$uid}}";
                loadLeadHistory(uid,pageLink);
                });
            </script>




