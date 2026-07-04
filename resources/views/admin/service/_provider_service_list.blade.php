
<div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Provider Services
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                            <thead>
                        <tr>
                            <!-- <th>Id</th> -->
                            <th>Service Name</th>
                            <th>Category</th>
                            <th>Booking Frequency</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    <?php
// echo "<pre>";
// print_r($serviceList);die;
                    ?>
                   @if(isset($providerServiceList) && !empty($providerServiceList))
                                
                                @foreach($providerServiceList as $single) 
                                <tr>
                                    <!-- <td>{{ $single->id }}</td> -->
                                    <td>{{ $single->service_name }}</td>
                                    <td>{{ $single->category->service_name }}</td>
                                    <td>{{ $single->frequency }}</td>
                                    <td>{{ $single->price }}</td>
                                    <td>
                                        <a href="{{url('admin/provider-service/edit/'.$single->id)}}">Edit</a>
                                        <!-- <a href="{{url('admin/delete-provider-service/'.$single->id)}}" onclick="return confirm('Are you sure?')">Delete</a> -->
                                    </td>
                                    
                                </tr>
                                
                                @endforeach
                            @endif
                  

          </table>
                                 <div class="d-flex justify-content-center">
                                {{$providerServiceList->links()}}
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
                loadProviderServiceList(pageLink);
                });
            </script>



