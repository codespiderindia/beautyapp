
<div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Leads List
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <tr>
                            <!-- <th>Id</th> -->
                            <th>Lead Detail</th>
                            <th>Client Name</th>
                            <th>Service Category</th>
                            <th>Location</th>
                            <th>Post Code</th>
                            <th>Lead Age</th>
                            <th>Price</th>
                            <th>Video Call</th>
                            <th>Submitted</th>
                            <th>Action</th>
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
                                    <td>{{ $single->client->name }}</td>
                                     <td>{{ $single->category->service_name }}</td>
                                     <td>{{ $single->location }}</td>
                                     <td>
                                        <a href="https://www.google.com/maps?q={{ $single->postal_code }}" target="_blank">{{ $single->postal_code }}</a>
                                        
                                    </td>

                                     <td>
                                       

                                        <?php
                                            if($single->diff_minutes<=10){
                                                echo "under 10 mins";
                                            }
                                        if($single->diff_minutes>10 && $single->diff_minutes<=30){
                                                echo "under 30 mins";
                                            }

                                            if($single->diff_minutes>30 && $single->diff_minutes<=60){
                                                echo "under 60 mins";
                                            }

                                            if($single->diff_minutes>60){
                                                echo "Over 60 mins";
                                            }

                                        ?>
                                        

                                        
                                    </td>
                                    <th>{{ $single->price }} <a href="{{url('admin/lead/edit/'.$single->id)}}">Edit</a></th>
                                    <td>{{ $single->vcall_status }}</td>

                                     
                                     <td><?php
$date1 = new DateTime($single->created_at);
$date2 = new DateTime("now");
$interval = $date1->diff($date2);
echo $interval->days . " days ". $interval->h . " Hours ". $interval->i. " minutes";


                                        
?>
                                    </td>

                                   
                                    <td>
                                        <!-- <a href="javascript:void(0)" onclick="return confirm('Are you sure?')">Delete</a> -->
                                        <!-- <a href="{{url('admin/lead/edit/'.$single->id)}}">Edit</a> -->
                                    </td>
                                    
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
                loadServiceList(pageLink);
                });
            </script>




