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
                            <a href="#">User Generate</a>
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
                            <h6 class="card-title">User_Generate</h6>
 
                            <form autocomplete="off" method="post" action="<?=base_url('hotspot/process_generate_user')?>">
                                <div class="form-group">
                                    <label for="">Qty</label>
                                    <input type="number" class="form-control" id="" min="1" max="500" value="1" required="1" name="gen_qty">
                                </div>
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
                                    <label for="">User Type</label>
                                    <select class="form-control" id="" name="gen_user_type" required="">
                                        <option value="up">Username & Password</option>
                                        <option value="vc">Username == Password</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="">User Leght</label>
                                    <select class="form-control" id="" name="gen_user_leght" required="">
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                        <option>6</option>
                                        <option>7</option>
                                        <option>8</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="">Prefix</label>
                                    <input type="text" class="form-control" id="" name="gen_prefix">
                                </div>
                                <div class="form-group">
                                    <label for="">Character</label>
                                    <select class="form-control" id="" name="gen_character" required="">
                                        <?php $_random = "Character"; ?>
                                        <option id="lower" style="display:block;" value="lower"><?= $_random ?> abcd</option>
                                        <option id="upper" style="display:block;" value="upper"><?= $_random ?> ABCD</option>
                                        <option id="upplow" style="display:block;" value="upplow"><?= $_random ?> aBcD</option>
                                        <option id="lower1" style="display:none;" value="lower"><?= $_random ?> abcd2345</option>
                                        <option id="upper1" style="display:none;" value="upper"><?= $_random ?> ABCD2345</option>
                                        <option id="upplow1" style="display:none;" value="upplow"><?= $_random ?> aBcD2345</option>
                                        <option id="mix" style="display:block;" value="mix"><?= $_random ?> 5ab2c34d</option>
                                        <option id="mix1" style="display:block;" value="mix1"><?= $_random ?> 5AB2C34D</option>
                                        <option id="mix2" style="display:block;" value="mix2"><?= $_random ?> 5aB2c34D</option>
                                        <option id="num" style="display:none;" value="num"><?= $_random ?> 1234</option>
                                    </select>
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

