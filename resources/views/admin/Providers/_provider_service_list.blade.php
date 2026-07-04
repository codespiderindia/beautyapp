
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
                        </tr>
                    <?php
// echo "<pre>";
// print_r($serviceList);die;
                    ?>
                   @if(isset($services) && !empty($services))
                                
                                @foreach($services as $single) 
                                <tr>
                                    <!-- <td>{{ $single->id }}</td> -->
                                    <td>{{ $single->service_name }}</td>
                                    <td>{{ $single->category->service_name }}</td>
                                    <td>{{ $single->frequency }}</td>
                                    <td>{{ $single->price }}</td>
                                    
                                </tr>
                                
                                @endforeach
                            @endif
                  

          </table>
                                 <div class="d-flex justify-content-center">
                                {{$services->links()}}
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



