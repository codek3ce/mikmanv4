<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Mikman">
    <meta name="author" content="Shohibul Amin">
    <link rel="shortcut icon" href=favicon.png>
    <title>- MIKMAN</title>
    <!--Core CSS -->
    <link href="<?= base_url() ?>assets/panel/bs3/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/panel/css/bootstrap-reset.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/panel/font-awesome/css/font-awesome.min.css" rel="stylesheet" />
    <link href="<?= base_url() ?>assets/panel/js/advanced-datatable/css/demo_page.css" rel="stylesheet" />
    <link href="<?= base_url() ?>assets/panel/js/bootstrap-colorpicker/css/colorpicker.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url() ?>assets/panel/js/advanced-datatable/css/demo_table.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url() ?>assets/panel/js/data-tables/DT_bootstrap.css" />
    <link rel="stylesheet" href="<?= base_url() ?>assets/panel/js/morris-chart/morris.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/datepicker.min.css">
    <link href="<?= base_url() ?>assets/css/datepicker3.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/css/bootstrap-timepicker.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/panel/css/style.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/panel/css/style-responsive.css" rel="stylesheet" />
    <script src="<?= base_url() ?>assets/panel/js/jquery.js"></script>
    <script src="<?= base_url() ?>assets/js/sweetalert2/sweetalert2.min.js"></script>
    <link rel="stylesheet" href="<?= base_url() ?>assets/js/sweetalert2/sweetalert2.min.css">
    <script type="text/javascript">
        (function($) {
            $("html").removeClass("v2");
            $("#header").ready(function() {
                $("#progress-bar").stop().animate({
                    width: "25%"
                }, 1500)
            });
            $("#footer").ready(function() {
                $("#progress-bar").stop().animate({
                    width: "75%"
                }, 1500)
            });
            $(window).load(function() {
                $("#progress-bar").stop().animate({
                    width: "100%"
                }, 600, function() {
                    $("#loading").fadeOut("fast", function() {
                        $(this).remove();
                    });
                });
            });
        })(jQuery);
    </script>
    <style type="text/css">
        .sidebar-ed {
            color: white;
            border-radius: 4px;
        }

        .text-white {
            color: white;
        }

        .form-control {
            color: #999;
        }

        .btn {
            margin-bottom: 8px;
        }

        .green {
            background: #7ac448 !important;
        }

        .red {
            background: #f86c6b !important;
        }

        @media (max-width: 479px) {
            .notify-row {
                float: left;
                margin-top: 23px;
                margin-left: 25px;
            }
        }
    </style>
</head>

<body>
    <div id='loading'>
        <div id='progress-bar'></div>
        <div id='loader'></div>
    </div>
    <header class="header fixed-top clearfix">
        <div class="brand">
            <a href="?p=home" class="logo">
                <img src="<?= base_url() ?>assets/panel/images/logo.png" alt="">
            </a>
            <div class="sidebar-toggle-box">
                <div class="fa fa-bars"></div>
            </div>
        </div>

        <div class="nav notify-row" id="top_menu">
            <!--  notification start -->
            <ul class="nav top-menu">
                <!-- notification dropdown start-->
                <li id="header_notification_bar" class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#" aria-expanded="true">
                        <i class="fa fa-bell-o"></i>
                        <span class="badge bg-warning">5</span>
                    </a>
                </li>
                <!-- notification dropdown end -->
            </ul>
            <!--  notification end -->
        </div>

        <div class="top-nav clearfix">
            <ul class="nav pull-right top-menu">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#" title="Member Of AAAAAAAAAA">
                        <img data-name="AAAAAAAAAAA" class="profile" />
                        <span class="username"> BBBBBBBBBBB </span>
                        <b class="caret"></b>
                    </a>
                    <ul class="dropdown-menu extended logout">
                        <!--<li><a href="/member/index.php"><i class="fa fa-dashboard"></i>Member Page</a></li>-->
                        <li><a href="welcome.php"><i class="fa fa-gear"></i> Welcome Page</a></li>
                        <li><a href="index.php?action=off"><i class="fa fa-sign-out"></i> Sign OUT</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </header>
    <aside>
        <div id="sidebar" class="nav-collapse">
            <div class="leftside-navigation">
                <ul class="sidebar-menu" id="nav-accordion">

                    <li>
                        <a href="?p=home" <?php if ($this->uri->segment(1) == 'home' || $this->uri->segment(1) == null) {
                                                echo 'class="active"';
                                            } ?>>
                            <i class="fa fa-dashboard"></i>
                            <span>DASHBOARD</span>
                        </a>
                    </li>

                    <li class="sub-menu dcjq-parent-li">
                        <a href="javascript:;" <?php if ($this->uri->segment(1) == 'user' || $this->uri->segment(1) == 'user_generate_voucher' || $this->uri->segment(1) == 'user_profile' || $this->uri->segment(1) == 'user_active' || $this->uri->segment(1) == 'user_active_traffic' || $this->uri->segment(1) == 'user_host' || $this->uri->segment(1) == 'ip_binding' || $this->uri->segment(1) == 'user_hs_log') {
                                                    echo 'class="dcjq-parent active"';
                                                } ?>>
                            <i class="fa fa-users"></i>
                            <span>HOTSPOT</span>
                        </a>
                        <ul class="sub">
                            <li <?php if ($this->uri->segment(1) == 'user') {
                                    echo 'class="active"';
                                } ?>><a href="?p=user">USER</a></li>
                            <li <?php if ($this->uri->segment(1) == 'user_generate_voucher') {
                                    echo 'class="active"';
                                } ?>><a href="?p=user_generate_voucher">GENERATE & PRINT USER</a></li>
                            <li <?php if ($this->uri->segment(1) == 'user_profile') {
                                    echo 'class="active"';
                                } ?>><a href="?p=user_profile">PROFILE</a></li>
                            <li <?php if ($this->uri->segment(1) == 'user_active' || $this->uri->segment(1) == 'user_active_traffic') {
                                    echo 'class="active"';
                                } ?>><a href="?p=user_active">USER ACTIVE</a></li>
                            <li <?php if ($this->uri->segment(1) == 'user_host') {
                                    echo 'class="active"';
                                } ?>><a href="?p=user_host">USER HOST</a></li>
                            <li <?php if ($this->uri->segment(1) == 'ip_binding') {
                                    echo 'class="active"';
                                } ?>><a href="?p=ip_binding">IP BINDING</a></li>
                            <li <?php if ($this->uri->segment(1) == 'user_hs_log') {
                                    echo 'class="active"';
                                } ?>><a href="?p=user_hs_log">LOG</a></li>
                        </ul>
                    </li>
                    <li class="sub-menu dcjq-parent-li">
                        <a href="javascript:;" <?php if ($this->uri->segment(1) == 'userman' || $this->uri->segment(1) == 'userman_p_voucher' || $this->uri->segment(1) == 'userman_profile' || $this->uri->segment(1) == 'userman_session' || $this->uri->segment(1) == 'userman_session_active' || $this->uri->segment(1) == 'userman_log') {
                                                    echo 'class="dcjq-parent active"';
                                                } ?>>
                            <i class="fa fa-users"></i>
                            <span>USERMAN</span>
                        </a>
                        <ul class="sub">
                            <li <?php if ($this->uri->segment(1) == 'userman') {
                                    echo 'class="active"';
                                } ?>><a href="?p=userman">USER</a></li>
                            <li <?php if ($this->uri->segment(1) == 'userman_p_voucher') {
                                    echo 'class="active"';
                                } ?>><a href="?p=userman_p_voucher">GENERATE & PRINT USER</a></li>
                            <li <?php if ($this->uri->segment(1) == 'userman_profile') {
                                    echo 'class="active"';
                                } ?>><a href="?p=userman_profile">PROFILE</a></li>
                            <li <?php if ($this->uri->segment(1) == 'userman_session') {
                                    echo 'class="active"';
                                } ?>><a href="?p=userman_session">SESSION</a></li>
                            <li <?php if ($this->uri->segment(1) == 'userman_session_active') {
                                    echo 'class="active"';
                                } ?>><a href="?p=userman_session_active">SESSION ACTIVE</a></li>
                            <li <?php if ($this->uri->segment(1) == 'userman_log') {
                                    echo 'class="active"';
                                } ?>><a href="?p=userman_log">LOG</a></li>
                        </ul>
                    </li>
                    <li class="sub-menu dcjq-parent-li">
                        <a href="javascript:;" <?php if ($this->uri->segment(1) == 'ppp_user' || $this->uri->segment(1) == 'ppp_profile' || $this->uri->segment(1) == 'ppp_active') {
                                                    echo 'class="dcjq-parent active"';
                                                } ?>>
                            <i class="fa fa-users"></i>
                            <span>PPP / PPPoE</span>
                        </a>
                        <ul class="sub">
                            <li <?php if ($this->uri->segment(1) == 'ppp_user') {
                                    echo 'class="active"';
                                } ?>><a href="?p=ppp_user">USER</a></li>
                            <li <?php if ($this->uri->segment(1) == 'ppp_profile') {
                                    echo 'class="active"';
                                } ?>><a href="?p=ppp_profile">PROFILE</a></li>
                            <li <?php if ($this->uri->segment(1) == 'ppp_active') {
                                    echo 'class="active"';
                                } ?>><a href="?p=ppp_active">ACTIVE</a></li>
                        </ul>
                    </li>
                    <!--
                        <li class="sub-menu dcjq-parent-li">
                            <a href="javascript:;" <?php if ($this->uri->segment(1) == 'firewall_nat_add') {
                                                        echo 'class="dcjq-parent active"';
                                                    } ?> >
                                <i class="fa fa-user-secret"></i>
                                <span>FIREWALL</span>
                            </a>
                            <ul class="sub">
                                <li <?php if ($this->uri->segment(1) == 'firewall_nat_add') {
                                        echo 'class="active"';
                                    } ?> ><a href="?p=firewall_nat_add">NAT</a></li>
                            </ul>
                        </li>
                    	-->
                    <li class="sub-menu dcjq-parent-li">
                        <a href="javascript:;" <?php if ($this->uri->segment(1) == 'access_point' || $this->uri->segment(1) == 'wlan_signal' || $this->uri->segment(1) == 'scheduler' || $this->uri->segment(1) == 'eth' || $this->uri->segment(1) == 'eth_graph' || $this->uri->segment(1) == 'queues_simple' || $this->uri->segment(1) == 'netwatch' || $this->uri->segment(1) == 'dhcp_leases') {
                                                    echo 'class="dcjq-parent active"';
                                                } ?>>
                            <i class="fa fa-sitemap"></i>
                            <span>MORE</span>
                        </a>
                        <ul class="sub">
                            <li <?php if ($this->uri->segment(1) == 'access_point') {
                                    echo 'class="active"';
                                } ?>><a href="?p=access_point">ACCESS POINT</a></li>
                            <li <?php if ($this->uri->segment(1) == 'wlan_signal') {
                                    echo 'class="active"';
                                } ?>><a href="?p=wlan_signal">SIGNAL WLAN</a></li>
                            <li <?php if ($this->uri->segment(1) == 'scheduler') {
                                    echo 'class="active"';
                                } ?>><a href="?p=scheduler">SCHEDULER</a></li>
                            <li <?php if ($this->uri->segment(1) == 'eth' || $this->uri->segment(1) == 'eth_graph') {
                                    echo 'class="active"';
                                } ?>><a href="?p=eth">INTERFACE</a></li>
                            <li <?php if ($this->uri->segment(1) == 'queues_simple') {
                                    echo 'class="active"';
                                } ?>><a href="?p=queues_simple">QUEUEE SIMPLE</a></li>
                            <li <?php if ($this->uri->segment(1) == 'netwatch') {
                                    echo 'class="active"';
                                } ?>><a href="?p=netwatch">NETWATCH</a></li>
                            <li <?php if ($this->uri->segment(1) == 'dhcp_leases') {
                                    echo 'class="active"';
                                } ?>><a href="?p=dhcp_leases">DHCP LEASES</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="?p=salles" <?php if ($this->uri->segment(1) == 'salles') {
                                                echo 'class="active"';
                                            } ?>>
                            <i class="fa fa-money"></i>
                            <span>SALLES</span>
                        </a>
                    </li>
                    <li class="sub-menu dcjq-parent-li">
                        <a href="javascript:;" <?php if ($this->uri->segment(1) == 'report' || $this->uri->segment(1) == 'report_filter') {
                                                    echo 'class="dcjq-parent active"';
                                                } ?>>
                            <i class="fa fa-print"></i>
                            <span>REPORT</span>
                        </a>
                        <ul class="sub">
                            <li <?php if ($this->uri->segment(1) == 'report') {
                                    echo 'class="active"';
                                } ?>><a href="?p=report">REPORT</a></li>
                            <li <?php if ($this->uri->segment(1) == 'report_filter') {
                                    echo 'class="active"';
                                } ?>><a href="?p=report_filter">FILTER</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="?p=template" <?php if ($this->uri->segment(1) == 'template') {
                                                    echo 'class="active"';
                                                } ?>>
                            <i class="fa fa-desktop"></i>
                            <span>TEMPLATE EDITOR</span>
                        </a>
                    </li>
                    <li>
                        <a href="?p=setting" <?php if ($this->uri->segment(1) == 'setting') {
                                                    echo 'class="active"';
                                                } ?>>
                            <i class="fa fa-gear"></i>
                            <span>SETTING</span>
                        </a>
                    </li>
                    <li>
                        <a href="?p=about" <?php if ($this->uri->segment(1) == 'about') {
                                                echo 'class="active"';
                                            } ?>>
                            <span><small>MIKMAN &copy <?= date('Y'); ?></small></span>
                        </a>
                    </li>
                </ul>
            </div>
            <!-- sidebar menu end-->
        </div>
    </aside>
    <!--sidebar end-->
    <!--main content start-->
    <section id="main-content">
        <section class="wrapper">
            <!-- page start-->