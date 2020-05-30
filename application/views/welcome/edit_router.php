        <!-- begin::page-header -->
        <div class="page-header">
            <div class="container-fluid d-sm-flex justify-content-between">
                <h4>Change Session</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="#">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="#">Welcome</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Add New Router</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- end::page-header -->

        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body">
                    <form action="<?=base_url('welcome/process_router')?>" method="post">
                        <div class="row">
                            <div class="col-md-4">

                                <h5>Router Information</h5>
                                <p>Try the keyboard navigation by clicking arrow left or right!</p>   

                                <hr/>
                                                            
                                <div class="form-group wd-xs-300">
                                    <label>Router Ip Address</label>
                                    <input type="text" class="form-control" name="ip_mik" placeholder="" value="<?= $router->ip_mik ?>" required>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                <div class="form-group wd-xs-300">
                                    <label>Router Api Port</label>
                                    <input type="text" class="form-control" name="port_mik" placeholder="" value="<?= $router->port_mik ?>" required>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                <div class="form-group wd-xs-300">
                                    <label>Router Username</label>
                                    <input type="text" class="form-control" name="username_mik" placeholder="" value="<?= $router->username_mik ?>" required>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                <div class="form-group wd-xs-300">
                                    <label>Router Password</label>
                                    <input type="text" class="form-control" name="password_mik" placeholder="" value="<?= $router->password_mik ?>" >
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                <div class="form-group wd-xs-300">
                                    <label>Router DNS Name Hotspot</label>
                                    <input type="text" class="form-control" name="dns_name_hotspot_mikrotik" placeholder="" value="<?= $router->dns_name_hotspot_mikrotik ?>" required>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                <div class="form-group wd-xs-300">
                                    <label>Router Interface Graph</label>
                                    <input type="text" class="form-control" name="interface_graph" placeholder="" value="<?= $router->interface_graph ?>" required>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                 <div class="form-group wd-xs-300">
                                    <label>Dashboard Autorelode</label>
                                    <input type="text" class="form-control" name="autoload" placeholder="" value="<?= $router->autoload ?>" required>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-4">
                            
                                <h5>Company Information</h5>
                                <p>Try the keyboard navigation by clicking arrow left or right!</p>   

                                <hr/>

                                <div class="form-group wd-xs-300">
                                    <label>Company Name</label>
                                    <input type="text" class="form-control" name="company" placeholder="" value="<?= $router->company ?>" required>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                <div class="form-group wd-xs-300">
                                    <label>Company Address</label>
                                    <textarea class="form-control" name="address" placeholder=""><?= $router->address ?></textarea>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                <div class="form-group wd-xs-300">
                                    <label>Phone Number</label>
                                    <input type="text" class="form-control" name="phone" placeholder="" value="<?= $router->phone ?>">
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                <div class="form-group wd-xs-300">
                                    <label>Currency Report</label>
                                    <input type="text" class="form-control" name="currency" placeholder="" value="<?= $router->currency ?>" >
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                                <div class="form-group wd-xs-300">
                                    <label>Location Map</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="cp_longitude" placeholder="" value="<?= $router->cp_longitude ?>">
                                            <div class="valid-feedback">
                                                Looks good!
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="cp_latitude" placeholder="" value="<?= $router->cp_latitude ?>">
                                            <div class="valid-feedback">
                                                Looks good!
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-4">

                                <h5>Telegram Information</h5>
                                <p>Try the keyboard navigation by clicking arrow left or right!</p>

                                <hr/>
                                
                                <div class="form-group wd-xs-300">
                                    <label>Telegram Token ID</label>
                                    <textarea class="form-control" name="telegram_token_id" placeholder=""><?= $router->telegram_token_id ?></textarea>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>

                                 <div class="form-group wd-xs-300">
                                    <label>Telegram Chat ID</label>
                                    <input type="text" class="form-control" name="telegram_chat_id" placeholder="" value="<?= $router->telegram_chat_id ?>">
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>

                            </div>
                        </div>

                        
                        <div class="text-right">
                            <input type="hidden" name="editor" value="yes">       
                            <input type="hidden" name="router_id" value="<?= $router->id ?>">       
                            <button type="submit" class="btn btn-success btn-uppercase btn-pulse mr-2"><i class="ti-check-box mr-2"></i> Save</button>
                            <button type="reset" class="btn btn-outline-danger btn-uppercase"><i class="ti-trash mr-2"></i> Reset</button>
                        </div>

                  </form>
                </div>                        
              </div>
            </div>
          </div>
        </div>