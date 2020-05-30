<!-- page end-->
</section>
</section>
<!--main content end-->
</section>
<!-- Placed js at the end of the document so the pages load faster -->
<!--Core js-->
<script src="<?= base_url() ?>assets/panel/bs3/js/bootstrap.min.js"></script>
<script class="include" type="text/javascript" src="<?= base_url() ?>assets/panel/js/jquery.dcjqaccordion.2.7.js"></script>
<script src="<?= base_url() ?>assets/panel/js/jquery.scrollTo.min.js"></script>
<script src="<?= base_url() ?>assets/panel/js/jQuery-slimScroll-1.3.0/jquery.slimscroll.js"></script>
<script src="<?= base_url() ?>assets/panel/js/jquery.nicescroll.js"></script>
<!--Easy Pie Chart-->
<script src="<?= base_url() ?>assets/panel/js/easypiechart/jquery.easypiechart.js"></script>
<!--Sparkline Chart-->
<script src="<?= base_url() ?>assets/panel/js/sparkline/jquery.sparkline.js"></script>
<!--jQuery Flot Chart-->
<script src="<?= base_url() ?>assets/panel/js/flot-chart/jquery.flot.js"></script>
<script src="<?= base_url() ?>assets/panel/js/flot-chart/jquery.flot.tooltip.min.js"></script>
<script src="<?= base_url() ?>assets/panel/js/flot-chart/jquery.flot.resize.js"></script>
<script src="<?= base_url() ?>assets/panel/js/flot-chart/jquery.flot.pie.resize.js"></script>

<script src="<?= base_url() ?>assets/panel/js/morris-chart/morris.js"></script>
<script src="<?= base_url() ?>assets/panel/js/morris-chart/raphael-min.js"></script>

<!--dynamic table-->
<script type="text/javascript" language="javascript" src="<?= base_url() ?>assets/panel/js/advanced-datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/panel/js/data-tables/DT_bootstrap.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/panel/js/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
<!--common script init for all pages-->
<!--dynamic table initialization -->
<script src="<?= base_url() ?>assets/panel/js/dynamic_table_init.js"></script>
<script src="<?= base_url() ?>assets/js/initial.min.js"></script>
<script type="text/javascript">
    $(document).on('click', '#modal-form-submit', function(e) {
        $('#modal-form').submit();
    });
    $('.colorpicker-default').colorpicker({
        format: 'hex'
    });
    $(document).on('change', ':file', function() {
        var input = $(this),
            numFiles = input.get(0).files ? input.get(0).files.length : 1,
            label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
        input.trigger('fileselect', [numFiles, label]);
    });
    $(document).ready(function() {
        $(':file').on('fileselect', function(event, numFiles, label) {
            console.log(numFiles);
            console.log(label);
        });
    });
    $('.profile').initial();
</script>
<!--datatimepipicker initialization -->
<script src="<?= base_url() ?>assets/js/bootstrap-datepicker.min.js"></script>
<script src="<?= base_url() ?>assets/js/bootstrap-timepicker.min.js"></script>
<script type="text/javascript">
    $('#datePicker')
        .datepicker({
            format: 'mm/dd/yyyy'
        });
    $('#timePicker').timepicker();

    jQuery(document).ready(function($) {
        'use strict';

        $('.modal').each(function() {
            var t = $(this),
                d = t.find('.modal-dialog'),
                fadeClass = (t.is('.fade') ? 'fade' : '');
            // render dialog
            t.removeClass('fade')
                .addClass('invisible')
                .css('display', 'block');
            // read and store dialog height
            d.data('height', d.height());
            // hide dialog again
            t.css('display', '')
                .removeClass('invisible')
                .addClass(fadeClass);
        });
        // phase two - set margin-top on every dialog show
        $('.modal').on('show.bs.modal', function() {
            var t = $(this),
                d = t.find('.modal-dialog'),
                dh = d.data('height'),
                w = $(window).width(),
                h = $(window).height();
            // if it is desktop & dialog is lower than viewport
            // (set your own values)
            if (w > 380 && (dh + 60) < h) {
                d.css('margin-top', Math.round(0.96 * (h - dh) / 2));
            } else {
                d.css('margin-top', '');
            }
        });

    });
</script>
<script src="<?= base_url() ?>assets/panel/js/scripts.js"></script>

</body>

</html>