
<!-- jQuery -->
<script src="<?= AS_DIR_VIEW_URL ?>plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>

<!-- Bootstrap 4 -->
<script src="<?= AS_DIR_VIEW_URL ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Morris.js charts -->
<script src="<?= AS_DIR_VIEW_URL ?>plugins/select2/select2.full.min.js"></script>

<script src="<?= AS_DIR_VIEW_URL ?>plugins/morris/morris.min.js"></script>
<!-- Sparkline -->
<script src="<?= AS_DIR_VIEW_URL ?>plugins/sparkline/jquery.sparkline.min.js"></script>
<!-- jvectormap -->
<script src="<?= AS_DIR_VIEW_URL ?>plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="<?= AS_DIR_VIEW_URL ?>plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?= AS_DIR_VIEW_URL ?>plugins/knob/jquery.knob.js"></script>
<!-- daterangepicker -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js"></script>
<script src="<?= AS_DIR_VIEW_URL ?>plugins/daterangepicker/daterangepicker.js"></script>
<!-- datepicker -->
<script src="<?= AS_DIR_VIEW_URL ?>plugins/datepicker/bootstrap-datepicker.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="<?= AS_DIR_VIEW_URL ?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- Slimscroll -->
<script src="<?= AS_DIR_VIEW_URL ?>plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="<?= AS_DIR_VIEW_URL ?>plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?= AS_DIR_VIEW_URL ?>dist/js/adminlte.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="<?= AS_DIR_VIEW_URL ?>dist/js/pages/dashboard.js"></script>
<!-- AdminLTE for demo purposes -->
<?php
if(\AsInc\Helper::route("org_elimination_table") != home_url() . '?mehr_panel_param=' . "org_elimination_table" ){
    ?>
    <script src="<?= AS_DIR_VIEW_URL ?>dist/js/demo.js"></script>
<?php
}
?>

<script>
    $(function () {
        //Initialize Select2 Elements
        $('.select2').select2()

        //Datemask dd/mm/yyyy
        $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
        //Datemask2 mm/dd/yyyy
        $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
        //Money Euro
        $('[data-mask]').inputmask()

        //iCheck for checkbox and radio inputs
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
            checkboxClass: 'icheckbox_minimal-blue',
            radioClass   : 'iradio_minimal-blue'
        })
        //Red color scheme for iCheck
        $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
            checkboxClass: 'icheckbox_minimal-red',
            radioClass   : 'iradio_minimal-red'
        })
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass   : 'iradio_flat-green'
        })

        //Colorpicker
        $('.my-colorpicker1').colorpicker()
        //color picker with addon
        $('.my-colorpicker2').colorpicker()


        $('.normal-example').persianDatepicker();




    })
</script>

