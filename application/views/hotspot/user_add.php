         <!-- begin::page-header -->
        <div class="page-header">
            <div class="container-fluid d-sm-flex justify-content-between">
                <h4>Hotspot.User_Generate</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="#">Hotspot</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a href="#">User Add</a>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- end::page-header -->

        <div class="container-fluid">
            <div class="row">

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">User_Add</h6>
 
                            <form autocomplete="off" method="post" action="<?=base_url('hotspot/process_generate_user')?>">
                                <div class="form-group">
                                    <label for="">Server</label>
                                    <select class="form-control" id="" name="gen_server" required="">
                                        <option>all</option>
                                        <?php $TotalReg = count($srvlist);
                                        for ($i = 0; $i < $TotalReg; $i++) {
                                            echo "<option>" . $srvlist[$i]['name'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="">Name</label>
                                    <input type="text" class="form-control" required="1" name="gen_qty">
                                </div>
                                 <div class="form-group">
                                    <label for="">Password</label>
                                    <input type="text" class="form-control" required="1" name="gen_qty">
                                </div>
                                <div class="form-group">
                                    <label for="">Profile</label>
                                    <select class="form-control" id="" name="gen_profile" required="">
                                        <?php $TotalReg = count($getprofile);
                                        for ($i = 0; $i < $TotalReg; $i++) {
                                            echo "<option>" . $getprofile[$i]['name'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="">Time Limit</label>
                                    <input type="text" class="form-control" id="" name="gen_time_limit">
                                    <small class="form-text text-muted">Format Time Limit: [wdhm] Example : 30d = 30days, 12h = 12hours, 4w3d = 31days.</small>
                                </div>
                                <div class="form-group">
                                    <label for="">Data Limit</label>
                                    <div class="input-group">
                                        
                                        <input type="text" class="form-control" id="" name="gen_data_limit">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="">MB</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="">Comment</label>
                                    <input type="text" class="form-control" id="" name="gen_comment">
                                </div>
                               
                                <button type="submit" class="btn btn-primary">Generate</button>
                            </form>
                                    
                        </div>
                    </div>                  
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Overview</h6>  
                        </div>
                    </div>                  
                </div>

            </div>
        </div>

