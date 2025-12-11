<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon.png">
    <!-- Pignose Calendar -->
    <link rel="stylesheet" href="/assets/plugins/pg-calendar/css/pignose.calendar.min.css">
    <!-- Chartist -->
    <link rel="stylesheet" href="/assets/plugins/chartist/css/chartist.min.css">
    <link rel="stylesheet" href="/assets/plugins/chartist-plugin-tolltips/css/chartist-plugin-tooltips.css">
    <!-- Datatable -->
    <link rel="stylesheet" href="/assets/plugins/tables/css/datatable/dataTable.bootstrap4.min.css">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="/assets/css/style.css">

</head>
<body>

<!--Preloader-->
<div id="preloader">
    <div class="loader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10"></circle>
        </svg>
    </div>
</div>
<!--Preloader End-->

<!--Main Wrapper Start-->
<div id="main-wrapper">

    <!--Nav Header Start-->
    <div class="nav-header">
        <div class="brand-logo">
            <a href="index.html">
                <b class="logo-abbr"><img src="/assets/images/logo.png" alt=""></b>
                <span class="logo-compact"><img src="/assets/images/logo-compact.png" alt=""></span>
                <span class="brand-title"><img src="/assets/images/logo-text.png" alt=""></span>
            </a>
        </div>
    </div>
    <!--Nav Header End-->

    <!--Header Start (navbar atas)-->
    <div class="header">
        <div class="header-content clearfix">
            <div class="nav-control">
                <div class="hambueger">
                    <span class="toggle-icon"><i class="icon-menu"></i></span>
                </div>
            </div>
            <div class="header-right">
                <ul class="clearfix">
                    <li class="icons dropdown">
                        <div class="use-img c-pointer position-relative" data-toggle="dropdown">
                            <span class="activity active"></span>
                            <img src="/assets/images/user/1.png" height="40" width="40" alt="">
                        </div>
                        <div class="drop-down dropdown-profile animated fadeIn dropdown-menu">
                            <div class="dropdown-content-body">
                                <ul>
                                    <li><a href="/profil"><i class="icon-user"></i><span>Profile</span></a></li>
                                    <li><a href="/logout"><i class="icon-key"></i><span>Logout</span></a></li>
                                </ul>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!--Header End-->

    <!--Sidebar Start-->
    <div class="nk-sidebar">
        <div class="nk-nav-scroll">
            <ul class="metismenu" id="menu">
                <li>
                    <a href="/dashboard" aria-expanded="false">
                        <i class="icon-speedometer menu-icon"></i><span class="nav-text">Dashboard</span>
                    </a>
                </li>

                <!--Menu untuk Admin-->
                @if(Auth::user()->role=='admin')
                <li class="mega-menu mega-menu-sm">
                    <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                        <i class="icon-grid menu-icon"></i><span class="nav-text">Master</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="/user">Data User</a></li>
                        <li><a href="/jenis-barang">Jenis Barang</a></li>
                        <li><a href="/barang">Data Barang</a></li>
                        <li><a href="/diskon">Setting Diskon</a></li>
                    </ul>
                </li>
                <li>
                    <a href="/report" aria-expanded="false">
                        <i class="icon-graph menu-icon"></i><span class="nav-text">Report</span>
                    </a>
                </li>
                @endif

                <!--Menu untuk Kasir-->
                @if(Auth::user()->role == 'kasir')
                <li>
                    <a href="/transaksi" aria-expanded="false">
                        <i class="icon-note menu-icon"></i><span class="nav-text">Transaksi</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </div>
    <!--Sidebar End-->

    <!--Content Start-->
    @yield('content')
    <!--Content End-->

    <!--Footer Start-->
    <div class="footer">
        <div class="copyright">
            <p>&copy; 2018 Designed & Developed by <a href="https://themeforest.net/user/quixlab">Quixlab</a></p>
        </div>
    </div>
    <!--Footer End-->

</div>
<!--Main Wrapper End-->

<!--Scripts-->
<script src="/assets/plugins/common/common.min.js"></script>
<script src="/assets/js/custom.min.js"></script>
<script src="/assets/js/settings.js"></script>
<script src="/assets/js/gleek.js"></script>
<script src="/assets/js/styleSwitcher.js"></script>

<!--ChartJS-->
<script src="/assets/plugins/chart.js/Chart.bundle.min.js"></script>
<!--Circle Progress-->
<script src="/assets/plugins/circle-progress/circle-progress.min.js"></script>
<!--Datamap-->
<script src="/assets/plugins/d3v3/index.js"></script>
<script src="/assets/plugins/topojson/topojson.min.js"></script>
<script src="/assets/plugins/datamaps/datamaps.world.min.js"></script>
<!--MorrisJS-->
<script src="/assets/plugins/raphael/raphael.min.js"></script>
<script src="/assets/plugins/morris/morris.min.js"></script>
<!--Pignose Calendar-->
<script src="/assets/plugins/moment/moment.min.js"></script>
<script src="/assets/plugins/pg-calendar/js/pignose-calendar.min.js"></script>
<!--ChartistJS-->
<script src="/assets/plugins/chartist/js/chartist.min.js"></script>
<script src="/assets/plugins/chartist-plugin-tooltips/js/chartist-plugins-tooltip.min.js"></script>
<script src="/assets/js/dashboard/dashboard-1.js"></script>
<!--Datatable-->
<script src="/assets/plugins/tables/js/jquery.dataTable.min.js"></script>
<script src="/assets/plugins/tables/js/datatable/dataTables.bootstrap4.min.js"></script>
<script src="/assets/plugins/tables/js/datatable-init/datatable-basic.min.js"></script>
</body>
</html>
