<!DOCTYPE html>
<html>
<!--
   --------------------------------------------------------
     طراحی شده توسط: امیررضا مولودی
     وب‌سایت: https://abtinstar.com
     شماره تماس: 09178522925
   --------------------------------------------------------
   -->

<?php include_once AS_DIR_VIEW."sections/html-head.php" ; ?>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <?php include_once AS_DIR_VIEW."sections/navbar.php" ; ?>


    <?php include_once AS_DIR_VIEW."sections/menu.php" ; ?>


    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <?php include_once AS_DIR_VIEW."sections/beard_crumb.php" ; ?>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Small boxes (Stat box) -->
                <?php  //include_once AS_DIR_VIEW."sections/top_boxes.php" ; ?>
                <!-- /.row -->
                <!-- Main row -->
                <?php include_once AS_DIR_VIEW."view-pages/$route.php" ; ?>
                <!-- /.row (main row) -->
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->



    <?php include_once AS_DIR_VIEW."sections/footer-content.php" ; ?>





</div>
<!-- ./wrapper -->
<?php include_once AS_DIR_VIEW."sections/footer-scripts.php" ; ?>
</body>
<!--
   --------------------------------------------------------
     طراحی شده توسط: امیررضا مولودی
     وب‌سایت: https://abtinstar.com
     شماره تماس: 09178522925
   --------------------------------------------------------
   -->

</html>
