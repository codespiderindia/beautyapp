<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>{{ $pageTitle ?? config('app.name', 'Admin') }}</title>

        <!-- Bootstrap Core CSS -->
        <!-- <link href="../css/bootstrap.min.css" rel="stylesheet"> -->
        <link href="{{ asset('startmin-master/css/bootstrap.min.css') }}" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <!-- <link href="../css/metisMenu.min.css" rel="stylesheet"> -->
        <link href="{{ asset('startmin-master/css/metisMenu.min.css') }}" rel="stylesheet">
        <!-- Custom CSS -->
        <!-- <link href="../css/startmin.css" rel="stylesheet"> -->
        <link href="{{ asset('startmin-master/css/startmin.css') }}" rel="stylesheet">

        <!-- Custom Fonts -->
        <!-- <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css"> -->
        <link href="{{ asset('startmin-master/css/font-awesome.min.css') }}" rel="stylesheet">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <div class="navbar-header">
                    <a class="navbar-brand" style="padding:8px 15px;" href="index.html"><img src="{{asset('images/my-stylists.png')}}" alt="My Stylists" style="width:100%;max-width:130px;"/></a>
                </div>

                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>

                <!-- <ul class="nav navbar-nav navbar-left navbar-top-links">
                    <li><a href="#"><i class="fa fa-home fa-fw"></i> Website</a></li>
                </ul> -->

                <ul class="nav navbar-right navbar-top-links">
                    <!-- <li class="dropdown navbar-inverse">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="fa fa-bell fa-fw"></i> <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu dropdown-alerts">
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="fa fa-comment fa-fw"></i> New Comment
                                        <span class="pull-right text-muted small">4 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="fa fa-twitter fa-fw"></i> 3 New Followers
                                        <span class="pull-right text-muted small">12 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="fa fa-envelope fa-fw"></i> Message Sent
                                        <span class="pull-right text-muted small">4 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="fa fa-tasks fa-fw"></i> New Task
                                        <span class="pull-right text-muted small">4 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="fa fa-upload fa-fw"></i> Server Rebooted
                                        <span class="pull-right text-muted small">4 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a class="text-center" href="#">
                                    <strong>See All Alerts</strong>
                                    <i class="fa fa-angle-right"></i>
                                </a>
                            </li>
                        </ul>
                    </li> -->
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="fa fa-user fa-fw"></i> {{(Auth::user())? Auth::user()->name:'' }} <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu dropdown-user">
                            <!-- <li><a href="#"><i class="fa fa-user fa-fw"></i> User Profile</a>
                            </li>
                            <li><a href="#"><i class="fa fa-gear fa-fw"></i> Settings</a>
                            </li> -->
                            <!-- <li class="divider"></li> -->
                            <li>
                                <a href="{{ route('admin.logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"><i class="fa fa-sign-out fa-fw"></i> 
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>

                                <!-- <a href="login.html"><i class="fa fa-sign-out fa-fw"></i> Logout</a> -->
                            </li>
                        </ul>
                    </li>
                </ul>
                <!-- /.navbar-top-links -->

                <div class="navbar-default sidebar" role="navigation">
                    <div class="sidebar-nav navbar-collapse">
                        <ul class="nav" id="side-menu">
                            
                            <li class="active">
                                <a href="{{ route('admin.home') }}"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                            </li>
                             <li>
                                <a href="#"><i class="fa fa-sitemap fa-fw"></i> Available Services<span class="fa arrow"></span></a>
                                <ul class="nav nav-second-level">
                                    <li>
                                        <a href="{{ route('admin.services') }}">Service Category</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('admin/provider-services') }}">Provider Services</a>
                                    </li>
                                    
                                </ul>
                                <!-- /.nav-second-level -->
                            </li>
                            <li>
                               <!-- <a href="{{ route('admin.services') }}"><i class="fa fa-dashboard fa-fw"></i>Available Services</a> -->
                                <!-- /.nav-second-level -->
                            </li>
                            <li>
                               <a href="{{ url('admin/providers') }}"><i class="fa fa-dashboard fa-fw"></i> Service Providers</a>
                                <!-- /.nav-second-level -->
                            </li>
                            <li>
                               <a href="{{ url('admin/users') }}"><i class="fa fa-dashboard fa-fw"></i> Users</a>
                                <!-- /.nav-second-level -->
                            </li>
                            <li>
                               <a href="{{ url('admin/leads') }}"><i class="fa fa-dashboard fa-fw"></i> Leads</a>
                                <!-- /.nav-second-level -->
                            </li>
                            <li>
                               <a href="{{ url('admin/finance-reports') }}"><i class="fa fa-dashboard fa-fw"></i> Finanace Reports</a>
                                <!-- /.nav-second-level -->
                            </li>
                            <li>
                               <a href="{{ url('admin/credits') }}"><i class="fa fa-dashboard fa-fw"></i> Credits</a>
                                <!-- /.nav-second-level -->
                            </li>
                        </ul>
                    </div>
                    <!-- /.sidebar-collapse -->
                </div>
                <!-- /.navbar-static-side -->
            </nav>
            
            <!-- Page Content -->
            @yield('content')
            
            <!-- /#page-wrapper -->

        </div>
        <!-- /#wrapper -->

        <!-- jQuery -->
        <!-- <script src="../js/jquery.min.js"></script> -->
        <script src="{{ asset('startmin-master/js/jquery.min.js') }}"></script>

        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->
        <script src="{{ asset('startmin-master/js/bootstrap.min.js') }}"></script>

        <!-- Metis Menu Plugin JavaScript -->
        <!-- <script src="../js/metisMenu.min.js"></script> -->
        <script src="{{ asset('startmin-master/js/metisMenu.min.js') }}"></script>

        <!-- Custom Theme JavaScript -->
        <!-- <script src="../js/startmin.js"></script> -->
        <script src="{{ asset('startmin-master/js/startmin.js') }}"></script>
        

    </body>
</html>
