
        <!-- begin::page-header -->
        <div class="page-header">
            <div class="container-fluid d-sm-flex justify-content-between">
                <h4>Welcome  <a href="<?= base_url() ?>welcome/add_router" class="card-link btn btn-outline-secondary btn-uppercase btn-sm ml-2"><i class="ti-plus mr-2"></i> Router</a></h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="#">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a href="#">Welcome</a>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- end::page-header -->

        <div class="container-fluid">

            <div class="row">
                <?php 
                $bg_s = array('bg-primary', 'bg-success');
                foreach ($get_router as $key => $value) { ?>
                <div class="col-md-4">
                    <div class="card border mb-15 <?= $router_session_active == $value->id ? 'bg-primary-gradient' : '' ?>">
                        <div class="card-body">
                            <h5 class="card-title"><strong><?= sentence_case($value->company) ?></strong></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><i data-feather="server"></i> <?= $value->ip_mik ?>:<?= $value->port_mik ?></h6>
                            <p class="card-text">Username anda password this MikroTik is <strong><?= $value->username_mik ?></strong> & <strong>*****</strong></p>
                            <a href="<?= base_url() ?>welcome/select_router/<?= $value->id ?>" class="card-link btn <?=  $router_session_active == $value->id ? 'bg-success' : 'bg-primary' ?> btn-rounded btn-pulse btn-sm"><i class="ti-angle-double-right mr-2"></i> Open</a>
                            <a href="<?= base_url() ?>welcome/edit_router/<?= $value->id ?>" class="card-link btn btn-rounded btn-warning btn-sm"><i class="ti-settings"></i></a>
                            <a href="<?= base_url() ?>welcome/delete_router/<?= $value->id ?>" class="card-link btn btn-rounded btn-danger btn-sm"><i class="ti-trash"></i></a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>

        </div>

