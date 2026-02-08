<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <!--<title>JSM Stock | Dashboard</title>-->

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">

    <!-- summernote -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/summernote/summernote-bs4.min.css">

    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/icheck-bootstrap/icheck-bootstrap.min.css">

    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

    <!-- BS Stepper -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/bs-stepper/css/bs-stepper.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/toastr/toastr.min.css">

    <!-- Select2 -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css"> 

    <!-- website icon samping url-->
    <link rel="icon" href="<?php echo IMAGES_BASE_PATH; ?>/VukLogoBulat.png" type="image/icon type">

    <!-- flag-icon-css -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/flag-icon-css/css/flag-icon.min.css">

    <!-- Lightbox -->
    <script src="Library/LightBox/js/lightbox-plus-jquery.min.js"></script>
    <link rel="stylesheet" href="Library/LightBox/css/lightbox.min.css">
    
    <!-- ekko lighting -->
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/ekko-lightbox/ekko-lightbox.css">
     
    <style>
        #loadingOverlay {
            position: fixed;
            z-index: 9999;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            flex-direction: column;
            /* penuh tinggi viewport */

            display: flex;
            /* aktifkan flexbox */
            justify-content: center;
            /* tengah horizontal */
            align-items: center;
            /* tengah vertikal */

            font-size: 1.0em;
            text-align: center;

            transition: background-color 0.3s ease, color 0.3s ease;
        }
 

        #loadingOverlay img {
            width: 200px;
            height: 200px;
        }


        @media (max-width: 576px) {
            #loadingOverlay {
                font-size: 0.5em;
                padding: 5px;
            }

            #loadingOverlay img {
                max-width: 150px;
            }
        }

        /* Default (Light Mode) */
        body:not(.dark-mode) #loadingOverlay {
            background-color: #f8f9fa;
            /* bg-light */
            color: #212529;
            /* text-dark */
        }

        /* Dark Mode */
        body.dark-mode #loadingOverlay {
            background-color: #343a40;
            /* bg-dark / gray-dark */
            color: #ffffff;
        }
    </style>
     
</head>

