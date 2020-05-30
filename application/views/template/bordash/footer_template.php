        <!-- begin::footer -->
        <footer>
            <div class="container-fluid">
                <div>© <?= date('Y') ?> Mikman v4.0.0 Made by <a href="http://codekece.com">Codekece</a></div>
                <div>
                    <nav class="nav">
                        <a href="https://themeforest.net/licenses/standard" class="nav-link">Licenses</a>
                        <a href="#" class="nav-link">Change Log</a>
                        <a href="#" class="nav-link">Get Help</a>
                    </nav>
                </div>
            </div>
        </footer>
        <!-- end::footer -->

    </main>
    <!-- end::main-content -->

</div>
<!-- end::main -->

<!-- begin::global scripts -->
<script src="<?= base_url() ?>bordash/vendors/bundle.js"></script>
<!-- end::global scripts -->

<?php if(!empty($js)){
foreach($js as $val){ ?>
<script src="<?=$val?>" type="text/javascript"></script>
<?php }
} ?>

<!-- begin::custom scripts -->
<script src="<?= base_url() ?>bordash/assets/js/custom.js"></script>
<script src="<?= base_url() ?>bordash/assets/js/app.min.js"></script>
<!-- end::custom scripts -->

<?php if(!empty($js_init)){
echo $js_init;
}?>

<?php if($this->session->flashdata('connection_to_router') != null){ ?>
<?=$this->session->flashdata('connection_to_router')?>
<?php } ?>

</body>
</html>