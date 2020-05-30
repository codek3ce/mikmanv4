<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hotspot extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if($this->session->userdata('user_id') == null){
            redirect('login');
        }
        $this->load->model('dashboard_model');
    }

    public function index()
    {


    }

    // user hotspot 
    public function users()
    {
        $data = array(
            'title' => 'Users',
            'css' => array(
               base_url('bordash/vendors/dataTable/dataTables.min.css'),
            ),
            'js' => array(
                base_url('bordash/vendors/dataTable/jquery.dataTables.min.js'),
                base_url('bordash/vendors/dataTable/dataTables.bootstrap4.min.js'),
                base_url('bordash/vendors/dataTable/dataTables.responsive.min.js'),
            ),
        );
        $data['js_init'] = '
            <script>
            $(document).ready(function(){
                var table = $("#data").DataTable({
                    responsive: true,
                    pagingType: "simple",
                    oLanguage: {
                        sProcessing: toastr.success("Load Data.")
                    },
                    ajax: {
                        "url": "'.base_url('router/hotspot_users').'",
                        "type": "POST"
                    },
                    columns: [
                        {render: function (data, type, row) {
                                return row[\'.id\'];
                            }
                        },
                        {"data": "name",},
                        {
                            "data": "password",
                            "defaultContent": "<i>Not set</i>"
                        },
                        {
                            "data": "profile",
                            "defaultContent": "<i>Not set</i>"
                        },
                        {"data": "uptime"},
                        {render: function (data, type, row) {
                                var bytes =  row[\'bytes-in\'];
                                if      (bytes >= 1073741824) { bytes = (bytes / 1073741824).toFixed(2) + " GB"; }
  else if (bytes >= 1048576)    { bytes = (bytes / 1048576).toFixed(2) + " MB"; }
  else if (bytes >= 1024)       { bytes = (bytes / 1024).toFixed(2) + " KB"; }
  else if (bytes > 1)           { bytes = bytes + " bytes"; }
  else if (bytes == 1)          { bytes = bytes + " byte"; }
  else                          { bytes = "0 bytes"; }
  return bytes;
                            }
                        },
                        {render: function (data, type, row) {
                                var bytes =  row[\'bytes-out\'];
                                if      (bytes >= 1073741824) { bytes = (bytes / 1073741824).toFixed(2) + " GB"; }
  else if (bytes >= 1048576)    { bytes = (bytes / 1048576).toFixed(2) + " MB"; }
  else if (bytes >= 1024)       { bytes = (bytes / 1024).toFixed(2) + " KB"; }
  else if (bytes > 1)           { bytes = bytes + " bytes"; }
  else if (bytes == 1)          { bytes = bytes + " byte"; }
  else                          { bytes = "0 bytes"; }
  return bytes;
                            }
                        },
                        {
                            "data": "comment",
                            "defaultContent": "<i>Not set</i>"
                        },
                        {
                            visible: true,
                            targets: 2,
                            className: "text-center",
                            render: function (data, type, row) {  
                              return "<a href=\"'.base_url('hotspot/user/print/').'"+row[\'name\']+"\" class=\"btn btn-success btn-floating btn-sm\"><i class=\"ti-printer\"></i></a>" +
                                    "<a href=\"'.base_url('hotspot/user/edit/').'"+row[\'name\']+"\" class=\"btn btn-outline-warning btn-floating btn-sm ml-2\"><i class=\"ti-pencil\"></i></a>" +
                                    "<a href=\"'.base_url('hotspot/user/delete/').'"+row[\'name\']+"\" class=\"btn btn-outline-danger btn-floating btn-sm ml-2\"><i class=\"ti-trash\"></i></a>";
                                
                            }
                        }
                    ],
                    order: [[ 1, "asc" ]]
                });
            
            });
            </script>
        ';

        $this->load->view('template/bordash/header_template', $data);
        $this->load->view('hotspot/users', $data);
        $this->load->view('template/bordash/footer_template', $data);
    }

    public function add_user()
    {
        $router_session_id = $this->session->userdata('router_session_id');
        $router = $this->dashboard_model->get_router("WHERE id='$router_session_id'")->row();

        $fsock = fsockopen($router->ip_mik, $router->port_mik, $errno, $errstr, 5);
        if (!$fsock) 
        {
            echo "connection_timeout";
        } 
        else 
        {

            if ( $this->routeros->connect($router->ip_mik, $router->port_mik, $router->username_mik, $router->password_mik) )
            {
            
                // get hotspot server list
                $srvlist = $this->routeros->comm("/ip/hotspot/print");

                // get hotspot user profile list
                $getprofile =  $this->routeros->comm("/ip/hotspot/user/profile/print");

                $this->routeros->disconnect();
            
            }
            else
            {
                echo "username or password invalide";
            }
        }
        fclose($fsock);

        $data = array(
            'title' => 'User Add',
            'srvlist' => $srvlist,
            'getprofile' => $getprofile,
            'css' => '',
            'js' => '',
        );
        $data['js_init'] = '';

        $this->load->view('template/bordash/header_template', $data);
        $this->load->view('hotspot/user_add', $data);
        $this->load->view('template/bordash/footer_template', $data);
    }

    public function edit_user()
    {
        $data = array(
            'title' => 'User Edit',
            'srvlist' => $srvlist,
            'getprofile' => $getprofile,
            'css' => '',
            'js' => '',
        );
        $data['js_init'] = '';

        $this->load->view('template/bordash/header_template', $data);
        $this->load->view('hotspot/user_generate', $data);
        $this->load->view('template/bordash/footer_template', $data);
    }

    public function process_user()
    {

    }

    // generate bath user hotspot 
    public function generate_user()
    {

        $router_session_id = $this->session->userdata('router_session_id');
        $router = $this->dashboard_model->get_router("WHERE id='$router_session_id'")->row();

        $fsock = fsockopen($router->ip_mik, $router->port_mik, $errno, $errstr, 5);
        if (!$fsock) 
        {
            echo "connection_timeout";
        } 
        else 
        {

            if ( $this->routeros->connect($router->ip_mik, $router->port_mik, $router->username_mik, $router->password_mik) )
            {
            
                // get hotspot server list
                $srvlist = $this->routeros->comm("/ip/hotspot/print");
                // get hotspot user profile list
                $getprofile =  $this->routeros->comm("/ip/hotspot/user/profile/print");
                $this->routeros->disconnect();
            
            }
            else
            {
                echo "username or password invalide";
            }
        }
        fclose($fsock);

        $data = array(
            'title' => 'User Generate',
            'srvlist' => $srvlist,
            'getprofile' => $getprofile,
            'css' => '',
            'js' => '',
        );
        $data['js_init'] = '';

        $this->load->view('template/bordash/header_template', $data);
        $this->load->view('hotspot/user_generate', $data);
        $this->load->view('template/bordash/footer_template', $data);
    }

    public function process_generate_user()
    {
        $qty = $this->input->post('gen_qty');
        $server = $this->input->post('gen_server');
        $user_type = $this->input->post('gen_user_type');
        $user_leght = $this->input->post('gen_user_leght');
        $prefix = $this->input->post('gen_prefix');
        $character = $this->input->post('gen_character');
        $profile = $this->input->post('gen_profile');
        $time_limit = $this->input->post('gen_time_limit');
        $data_limit = $this->input->post('gen_data_limit');
        $addComment = $this->input->post('gen_comment');

        $commt = $user_type . "-" . rand(100, 999) . "-" . date("m.d.y") . "-" . $addComment;

        $shuf = array("1" => "", "", 1, 2, 2, 3, 3, 4);

        if ($time_limit == "") {
            $time_limit = "0";
        } else {
            $time_limit = $time_limit;
        }
        if ($data_limit == "") {
            $data_limit = "0";
        } else {
            $data_limit = $data_limit * 1048576;
        }
        if ($addComment == "") {
            $addComment = "";
        } else {
            $addComment = $addComment;
        }

        if (isset($qty)) {
            if ($user_type == "up") {
                for ($i = 1; $i <= $qty; $i++) {
                    if ($character == "lower") {
                        $u[$i] = randLC($user_leght);
                    } elseif ($character == "upper") {
                        $u[$i] = randUC($user_leght);
                    } elseif ($character == "upplow") {
                        $u[$i] = randULC($user_leght);
                    } elseif ($character == "mix") {
                        $u[$i] = randNLC($user_leght);
                    } elseif ($character == "mix1") {
                        $u[$i] = randNUC($user_leght);
                    } elseif ($character == "mix2") {
                        $u[$i] = randNULC($user_leght);
                    }
                    if ($user_leght == 3) {
                        $p[$i] = randN(3);
                    } elseif ($user_leght == 4) {
                        $p[$i] = randN(4);
                    } elseif ($user_leght == 5) {
                        $p[$i] = randN(5);
                    } elseif ($user_leght == 6) {
                        $p[$i] = randN(6);
                    } elseif ($user_leght == 7) {
                        $p[$i] = randN(7);
                    } elseif ($user_leght == 8) {
                        $p[$i] = randN(8);
                    }

                    $u[$i] = "$prefix$u[$i]";
                }

                $router_session_id = $this->session->userdata('router_session_id');
                $router = $this->dashboard_model->get_router("WHERE id='$router_session_id'")->row();

                $fsock = fsockopen($router->ip_mik, $router->port_mik, $errno, $errstr, 5);
                if (!$fsock) 
                {
                    echo "connection_timeout";
                } 
                else 
                {

                    if ( $this->routeros->connect($router->ip_mik, $router->port_mik, $router->username_mik, $router->password_mik) )
                    {

                        for ($i = 1; $i <= $qty; $i++) {
                            $this->routeros->comm("/ip/hotspot/user/add", array(
                                "server" => "$server",
                                "name" => "$u[$i]",
                                "password" => "$u[$i]",
                                "profile" => "$profile",
                                "limit-uptime" => "$time_limit",
                                "limit-bytes-total" => "$data_limit",
                                "comment" => "$commt",
                            ));
                        }

                        $this->routeros->disconnect();
            
                    }
                    else
                    {
                        echo "username or password invalide";
                    }
                }
                fclose($fsock);

            }elseif ($user_type == "vc") {
                $shuf = ($user_leght - $shuf[$user_leght]);
                for ($i = 1; $i <= $qty; $i++) {
                    if ($character == "lower") {
                        $u[$i] = randLC($shuf);
                    } elseif ($character == "upper") {
                        $u[$i] = randUC($shuf);
                    } elseif ($character == "upplow") {
                        $u[$i] = randULC($shuf);
                    }
                    if ($user_leght == 3) {
                        $p[$i] = randN(1);
                    } elseif ($user_leght == 4 || $user_leght == 5) {
                        $p[$i] = randN(2);
                    } elseif ($user_leght == 6 || $user_leght == 7) {
                        $p[$i] = randN(3);
                    } elseif ($user_leght == 8) {
                        $p[$i] = randN(4);
                    }

                    $u[$i] = "$prefix$u[$i]$p[$i]";

                    if ($character == "num") {
                        if ($user_leght == 3) {
                            $p[$i] = randN(3);
                        } elseif ($user_leght == 4) {
                            $p[$i] = randN(4);
                        } elseif ($user_leght == 5) {
                            $p[$i] = randN(5);
                        } elseif ($user_leght == 6) {
                            $p[$i] = randN(6);
                        } elseif ($user_leght == 7) {
                            $p[$i] = randN(7);
                        } elseif ($user_leght == 8) {
                            $p[$i] = randN(8);
                        }

                        $u[$i] = "$prefix$p[$i]";
                    }
                    if ($character == "mix") {
                        $p[$i] = randNLC($user_leght);


                        $u[$i] = "$prefix$p[$i]";
                    }
                    if ($character == "mix1") {
                        $p[$i] = randNUC($user_leght);


                        $u[$i] = "$prefix$p[$i]";
                    }
                    if ($character == "mix2") {
                        $p[$i] = randNULC($user_leght);


                        $u[$i] = "$prefix$p[$i]";
                    }
                }

                $router_session_id = $this->session->userdata('router_session_id');
                $router = $this->dashboard_model->get_router("WHERE id='$router_session_id'")->row();

                $fsock = fsockopen($router->ip_mik, $router->port_mik, $errno, $errstr, 5);
                if (!$fsock) 
                {
                    echo "connection_timeout";
                } 
                else 
                {

                    if ( $this->routeros->connect($router->ip_mik, $router->port_mik, $router->username_mik, $router->password_mik) )
                    {

                        for ($i = 1; $i <= $qty; $i++) {
                            $this->routeros->comm("/ip/hotspot/user/add", array(
                                "server" => "$server",
                                "name" => "$u[$i]",
                                "password" => "$u[$i]",
                                "profile" => "$profile",
                                "limit-uptime" => "$time_limit",
                                "limit-bytes-total" => "$data_limit",
                                "comment" => "$commt",
                            ));
                        }

                        $this->routeros->disconnect();
            
                    }
                    else
                    {
                        echo "username or password invalide";
                    }
                }
                fclose($fsock);

            }
        }
    }

    // profile user hotspot 
    public function user_profiles()
    {
        $data = array(
            'title' => 'User Profiles',
            'css' => array(
               base_url('bordash/vendors/dataTable/dataTables.min.css'),
            ),
            'js' => array(
                base_url('bordash/vendors/dataTable/jquery.dataTables.min.js'),
                base_url('bordash/vendors/dataTable/dataTables.bootstrap4.min.js'),
                base_url('bordash/vendors/dataTable/dataTables.responsive.min.js'),
            ),
        );
        $data['js_init'] = '
            <script>
            $(document).ready(function(){
                var table = $("#data").DataTable({
                    responsive: true,
                    pagingType: "simple",
                    oLanguage: {
                        sProcessing: toastr.success("Load Data.")
                    },
                    ajax: {
                        "url": "'.base_url('router/hotspot_user_profiles').'",
                        "type": "POST"
                    },
                    columns: [
                        {render: function (data, type, row) {
                                return row[\'.id\'];
                            }
                        },
                        {
                            "data": "name",
                            "defaultContent": "<i>Not set</i>"
                        },
                        {
                            "data": "shared-users",
                            "defaultContent": "<i>Not set</i>"
                        },
                        {
                            "data": "rate-limit",
                            "defaultContent": "<i>Not set</i>"
                        },
                        {
                            visible: true,
                            targets: 2,
                            className: "text-center",
                            render: function (data, type, row) {  
                              return "<a href=\"'.base_url('hotspot/user_profiles/edit/').'"+row[\'.id\']+"\" class=\"btn btn-outline-warning btn-floating btn-sm ml-2\"><i class=\"ti-pencil\"></i></a>" +
                                    "<a href=\"'.base_url('hotspot/user_profiles/delete/').'"+row[\'.id\']+"\" class=\"btn btn-outline-danger btn-floating btn-sm ml-2\"><i class=\"ti-trash\"></i></a>";
                                
                            }
                        }
                    ],
                    order: [[ 1, "asc" ]]
                });
            
            });
            </script>
        ';

        $this->load->view('template/bordash/header_template', $data);
        $this->load->view('hotspot/user_profiles', $data);
        $this->load->view('template/bordash/footer_template', $data);
    }

    public function add_user_profile()
    {

    }

    public function edit_user_profiles()
    {
        
    }

    public function process_user_profiles()
    {
        
    }
}
