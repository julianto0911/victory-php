<?php
// Initialize session and includes
require_once $_SERVER['DOCUMENT_ROOT'].'/includes/init.php';
?>

<?php require_once $_SERVER['DOCUMENT_ROOT'].'/includes/head.php'; ?>

<body class="hold-transition dark-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed text-sm sidebar-collapse">
    <div class="wrapper">
 
        <div id="loadingOverlay">
            <img src="<?php echo IMAGES_BASE_PATH; ?>/Loader3.gif">
            <i>We are preparing your data, please wait a moment</i>
        </div>

        <?php require_once $_SERVER['DOCUMENT_ROOT'].'/includes/navbar.php'; ?>

        <?php require_once $_SERVER['DOCUMENT_ROOT'].'/includes/sidebar.php'; ?>

        <!-- Content Wrapper. Contains page content // id="mainContent" for new preloader-->
        <div class="content-wrapper" id="mainContent">
            <?php require_once $_SERVER['DOCUMENT_ROOT']."/routes.php"; ?>
        </div>
        <!-- /.content-wrapper -->

        <!-- Control Sidebar -->S
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->

        <?php require_once $_SERVER['DOCUMENT_ROOT'].'/includes/footer.php'; ?>

        <?php require_once $_SERVER['DOCUMENT_ROOT'].'/includes/scripts.php'; ?> 

</body>
</html>