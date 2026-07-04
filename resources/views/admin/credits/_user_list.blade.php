
<div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Users List
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <tr>
                            <!-- <th>Id</th> -->
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Postcade</th>
                            <th>Available Credit</th>

                            <th>Action</th>
                        </tr>
                    <?php
// echo "<pre>";
// print_r($serviceList);die;
                    ?>
                   @if(isset($providerList) && !empty($providerList))
                                
                                @foreach($providerList as $single) 
                                <tr>
                                    <td>{{ $single->name }}</td>
                                    <td>{{ $single->email }}</td>
                                    <td>{{ $single->phone }}</td>
                                    <td>{{ $single->address }}</td>
                                    <td>{{ $single->postcode }}</td>
                                    <td>{{ $single->credit_points }}</td>
                                    <td>
                                        <a href="{{url('admin/credit/edit/'.$single->id)}}">Update Credit</a>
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



