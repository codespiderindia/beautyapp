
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
                            <th>Total Credit Purchase</th>
                            
                            <!-- <th>Action</th> -->
                        </tr>
                    <?php

                    ?>
                   @if(isset($userWallet) && !empty($userWallet))
                                
                                @foreach($userWallet as $single) 
                                <tr>
                                    <td>{{ $single->user->name}}</td>
                                    <td>{{ $single->user->email }}</td>
                                    <td>{{ $single->totPurchase }}</td>
                                   
                                    
                                </tr>
                                
                                @endforeach
                            @endif
                  
          </table>
                                 <div class="d-flex justify-content-center">
                                {{$userWallet->links()}}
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
                loadProviderCreditPurchase(pageLink);
                });
            </script>



