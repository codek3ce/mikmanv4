         <!-- begin::page-header -->
        <div class="page-header">
            <div class="container-fluid d-sm-flex justify-content-between">
                <h4>My Router</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="#">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a href="#">My Router</a>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- end::page-header -->

        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="card-title">User</h6>
                                    <h2><?= $countallusers ?></h2>
                                </div>
                                <div class="d-flex align-items-center mt-2">
                                    <div class="progress flex-grow-1" style="height: 5px">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 62%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="ml-2">%62</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="card-title">User Active</h6>
                                    <h2><?= $counthotspotactive ?></h2>
                                </div>
                                <div class="d-flex align-items-center mt-2">
                                    <div class="progress flex-grow-1" style="height: 5px">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width:73%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="ml-2">%73</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="card-title">Income</h6>
                                    <h2>$9,750</h2>
                                </div>
                                <div class="d-flex align-items-center mt-2">
                                    <div class="progress flex-grow-1" style="height: 5px">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 40%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="ml-2">%40</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="card-title">Employers</h6>
                                    <h2>3,156</h2>
                                </div>
                                <div class="d-flex align-items-center mt-2">
                                    <div class="progress flex-grow-1" style="height: 5px">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: 55%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="ml-2">%55</div>
                                </div>
                            </div>
                        </div>
                    </div>                  
                </div>

                <div class="col-lg-6 col-md-12">
                    <?php print_r($routerboard) ?>
                    <?php print_r($resource) ?>
                </div>

            </div>

        </div>



