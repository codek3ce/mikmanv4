<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Mikman">
    <meta name="author" content="Shohibul Amin">
    <link rel="shortcut icon" href=favicon.png>
    <title>MIKMAN</title>
    <link href="<?= base_url() ?>assets/panel/bs3/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/panel/css/bootstrap-reset.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/panel/font-awesome/css/font-awesome.min.css" rel="stylesheet" />
    <link href="<?= base_url() ?>assets/panel/js/advanced-datatable/css/demo_page.css" rel="stylesheet" />
    <link href="<?= base_url() ?>assets/panel/js/bootstrap-colorpicker/css/colorpicker.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url() ?>assets/panel/js/advanced-datatable/css/demo_table.css" rel="stylesheet" />
    <link href="<?= base_url() ?>assets/panel/js/data-tables/DT_bootstrap.css" />
    <link href="<?= base_url() ?>assets/panel/js/morris-chart/morris.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/css/datepicker.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/css/datepicker3.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/css/bootstrap-timepicker.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/panel/css/table-responsive.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/panel/css/style.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/panel/css/style-responsive.css" rel="stylesheet" />
    <script src="<?= base_url() ?>assets/panel/js/jquery.js"></script>
    <script src="<?= base_url() ?>assets/js/sweetalert2/sweetalert2.min.js"></script>
    <link href="<?= base_url() ?>assets/js/sweetalert2/sweetalert2.min.css" rel="stylesheet">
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

        <div class="top-nav clearfix">
            <ul class="nav pull-right top-menu">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle">
                        <img data-name="<?= $this->session->userdata('user_name') ?>" class="profile" />
                        <span class="username"> <?= $this->session->userdata('user_name') ?> </span>
                        <b class="caret"></b>
                    </a>
                    <ul class="dropdown-menu extended logout">
                        <li><a href="<?= base_url() ?>"><i class="fa fa-gear"></i> Welcome Page</a></li>
                        <li><a href="<?= base_url('logout') ?>"><i class="fa fa-sign-out"></i> Sign OUT</a></li>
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
                            <i class="fa fa-server fa-fw"></i>
                            <span>ROUTER</span>
                        </a>
                    </li>
                    <li>
                        <a href="?p=setting" <?php if ($this->uri->segment(1) == 'setting') {
                                                    echo 'class="active"';
                                                } ?>>
                            <i class="fa fa-plus fa-fw"></i>
                            <span>ADD</span>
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