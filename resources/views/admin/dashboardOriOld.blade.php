@extends('admin.layouts.adminlte')

@section('content')

<div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h1 class="page-header">Dashboard</h1>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <!-- /.row -->
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-9 text-center">
                                            <div class="huge">{{$result['awaitingProviders']}}</div>
                                            <div>Awaiting Providers</div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-green">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-9 text-center">
                                            <div class="huge">{{$result['verifiedProviders']}}</div>
                                            <div>Verified Providers</div>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-yellow">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-9 text-center">
                                            <div class="huge">{{$result['temporarayPostCode']}}</div>
                                            <div>Temporary Providers</div>
                                        </div>
                                    </div>
                                </div>
                             
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-red">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-9 text-center">
                                            <div class="huge">{{$result['blockedProviders']}}</div>
                                            <div>Blocked Providers</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-9 text-center">
                                            <div class="huge">{{$result['rescheduledByUser']}}</div>
                                            <div>Rescheduled Appointment by User</div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-green">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-9 text-center">
                                            <div class="huge">{{$result['rescheduledByProvider']}}</div>
                                            <div>Rescheduled Appointment by Providers</div>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-yellow">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-9 text-center">
                                            <div class="huge">{{$result['canceldByProvider']}}</div>
                                            <div>Appointment Cancled By Providers</div>
                                        </div>
                                    </div>
                                </div>
                             
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-red">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-9 text-center">
                                            <div class="huge">{{$result['emergencyAlerts']}}</div>
                                            <div>Total Emergency Alerts</div>
                                        </div>
                                    </div>
                                </div>
                             
                            </div>
                        </div>
                        
                    </div>
                    <div class="row">
                       
                        <div class="col-lg-3 col-md-6">
                            <select onchange="getAppointmentCount(this.value)">
                            <option value="">Select type</option>
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="current_week">Current Week</option>
                            <option value="last_week">Last Week</option>
                            <option value="current_month">Current Month</option>
                            <option value="last_month">Last Month</option>
                            <option value="last_six_month">Last Six Month</option>
                            </select>
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-9 text-center">
                                            <div class="huge" id="time_wise_count"></div>
                                            <div>Rescheduled Appointment by User!</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <select onchange="getLeadCount(this.value)">
                            <option value="">Select type</option>
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="current_week">Current Week</option>
                            <option value="last_week">Last Week</option>
                            <option value="current_month">Current Month</option>
                            <option value="last_month">Last Month</option>
                            <option value="last_six_month">Last Six Month</option>
                            </select>
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-9 text-center">
                                            <div class="huge" id="lead_count"></div>
                                            <div>Provider Leads Count!</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                  
                </div>
             
            </div>
@endsection
@section('scripts')
           <script>

            $(document).ready(function(){
                getAppointmentCount('today')
                getLeadCount('today')
            });
           function getAppointmentCount(type){
            $.ajax({
                type: "get", 
                url: "{{url('admin/appointment-count')}}" , 
                data: {type:type}, 
                success: function (response)
                {
                  $("#time_wise_count").text(response.count); 
                }
          
             });
           }
            function getLeadCount(type){
            $.ajax({
                type: "get", 
                url: "{{url('admin/provider-lead-count')}}" , 
                data: {type:type}, 
                success: function (response)
                {
                  $("#lead_count").text(response.count); 
                }
          
             });
           }
           </script> 
@endsection