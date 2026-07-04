
<div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Service List
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                            <thead>
                        <tr>
                            <!-- <th>Id</th> -->
                            <th>Service Name</th>
                            <th>Action</th>
                        </tr>
                    <?php
// echo "<pre>";
// print_r($serviceList);die;
                    ?>
                   @if(isset($serviceList) && !empty($serviceList))
                                
                                @foreach($serviceList as $single) 
                                <tr>
                                    <!-- <td>{{ $single->id }}</td> -->
                                    <td>{{ $single->service_name }}</td>
                                    <td>
                                        <a href="{{url('admin/service/edit/'.$single->id)}}">Edit</a>
                                        <a href="{{url('admin/delete-service/'.$single->id)}}" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                    
                                </tr>
                                
                                @endforeach
                            @endif
                  

          </table>
                                 <div class="d-flex justify-content-center">
                                {{$serviceList->links()}}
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



