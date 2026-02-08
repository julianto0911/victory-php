<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>

    <style>
        body {
            background-color: #000;

        }

        .carousel {
            margin-top: 0px;
        }

        .carousel-inner {
            height: 100px;
        }

        .carousel-caption {
            color: #fff;
            top: 50%;
        }
    </style>
    
</head>

<body>
    <?php
    $IdProjectAbsen = $IdProjectAccess[0];
    ?>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Hello <?php echo ucfirst($UserName); ?> !</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'><i class="fa-solid fa-house"></i></a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- Slider 
            <div class="row">
                <div class="col-sm">
                    <div id='carouselExampleControls' class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner ">
                            
                            
                            <div class="carousel-item active ">
                                <div class="carousel-caption ">
                                    <p class="">
                                        <b><i class="fa-solid fa-bell fa-bounce "></i> Update 2000 Selesai</b>
                                        <br> 
                                        <quote class="text-warning">
                                        Saat ini sedang berlangsung Testing transaksi.
                                        <br>
                                        Lakukan Clear Cache atau jalankan ccleaner sebelum memulai.
                                        </quote>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="carousel-item">
                                <div class="carousel-caption ">
                                    <p class="">
                                        <b><i class="fa-solid fa-bell fa-bounce "></i> Update module logistics Selesai</b>
                                        <br> 
                                        <quote class="text-warning">
                                        Saat ini sedang berlangsung Testing transaksi.
                                        <br>
                                        Lakukan Clear Cache atau jalankan ccleaner sebelum memulai.
                                        </quote>
                                    </p>
                                </div>
                            </div>
                           
                            
                            <div class="carousel-item active">
                                <div class="carousel-caption ">
                                    <p class="">
                                        <b>FINANCE TASK CUT OFF FOR MANDOR BORONG 4000</b>
                                        <br> 
                                        Task yang masuk antara Jumat 10:01 - Selasa 09:59 <i class="fa-solid fa-angles-right"></i> <i class="fa-solid fa-angles-right"></i> Diproses Selasa 10:00 - 17:00.
                                        <br>
                                        Task yang masuk antara Selasa 10:01 - Jumat 09:59  <i class="fa-solid fa-angles-right"></i> <i class="fa-solid fa-angles-right"></i>  Diproses Jumat 10:00 - 17:00.
                                    </p>
                                </div>
                            </div>
                            
                        </div>


                        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>

                </div>
            </div>

            <br>
            -->
            
            <!-- tools -->
            <div class="row text-right">
                <div class="col-sm">
                    <?php
                    if (in_array('141_y', $ValidasiInput)) {
                        echo '
                                <a class="btn btn-app" href="TestKamera.php">
                                    <i class="fas fa-camera"></i> QRcode
                                </a>
                            ';
                    } else {
                        echo '
                                <a class="btn btn-app disabled">
                                    <i class="fas fa-camera"></i> QRcode
                                </a>
                            ';
                    }
                    ?>
                </div>
            </div>

            <!-- box -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=f001">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning elevation-1"><i class="fa-solid fa-thumbtack"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">To Do List</span>
                                <span class="info-box-number">
                                    My Task 我的任务
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=t000">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning elevation-1"><i class="fa-brands fa-telegram"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text"><i>Notifications</i></span>
                                <span class="info-box-number">
                                    Telegram BOT
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=#">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning elevation-1"><i class="fa-solid fa-chart-line"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text"><i>Team Work</i></span>
                                <span class="info-box-number">
                                    Key Performance Indicator
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="clearfix hidden-md-up"></div>

            <div class="row">
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=c232">
                        <div class="info-box">
                            <span class="info-box-icon bg-info elevation-1"><i class="fa-solid fa-1"></i></span>
    
                            <div class="info-box-content">
                                <span class="info-box-text">1000</span>
                                <span class="info-box-number">
                                    Preliminaries | Expenses | Biaya | 花费
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=J000">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-info elevation-1"><i class="fa-solid fa-2"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">2000</span>
                                <span class="info-box-number">Materials | Inventory | Barang | 商品</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=s001">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-info elevation-1"><i class="fa-solid fa-3"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">3000</span>
                                <span class="info-box-number">Subcontractor | Pihak Ke-3 badan </span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="clearfix hidden-md-up"></div>

            <div class="row">
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=c258">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-info elevation-1"><i class="fa-solid fa-4"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">4000</span>
                                <span class="info-box-number">Mandor Borong | Jasa | Perorangan</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=c301">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-info elevation-1"><i class="fa-solid fa-5"></i></span>
    
                            <div class="info-box-content">
                                <span class="info-box-text">5000</span>
                                <span class="info-box-number">Sewa & Beli Alat | Assets</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=a100">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-info elevation-1"><i class="fa-solid fa-6"></i></span>
                
                            <div class="info-box-content">
                                <span class="info-box-text">6000</span>
                                <span class="info-box-number">Payroll | Staff Project</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="clearfix hidden-md-up"></div>

            <div class="row">
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=d200">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-success elevation-1"><i class="fa-solid fa-money-bill-wave"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text"><i>Dashboard</i></span>
                                <span class="info-box-number">Finance</span>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=f000">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-success elevation-1"><i class="fa-solid fa-scale-unbalanced-flip"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text"><i>Dashboard</i></span>
                                <span class="info-box-number">Tax</span>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=c226">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-success elevation-1"><i class="fa-solid fa-warehouse"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text"><i>Dashboard</i></span>
                                <span class="info-box-number">Logistics</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="clearfix hidden-md-up"></div>

            <div class="row">
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=k000">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-success elevation-1"><i class="fa-solid fa-book-open"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text"><i>Dashboard</i></span>
                                <span class="info-box-number">Accounting</span>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-12 col-sm-6 col-md-4 position-relative">
                    <span class="badge bg-danger position-absolute text-lg" style="top: 5px; right: 5px; z-index: 10;">BETA</span>
                    <a href="media?page=p000">
                        <div class="info-box mb-3 position-relative" style="z-index: 1;">
                            <span class="info-box-icon bg-success elevation-1">
                                <i class="fa-solid fa-helmet-safety"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text"><i>Dashboard</i></span>
                                <span class="info-box-number">Projects</span>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=h200">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-success elevation-1"><i class="fa-solid fa-tractor"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text"><i>Dashboard</i></span>
                                <span class="info-box-number">Asset Management</span>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
            
            <div class='row'>
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="../ePortal" target="_blank">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-danger elevation-1"><i class="fa-solid fa-user-shield"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text"><i>Support</i></span>
                                <span class="info-box-number">ePortal</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="media?page=a500&<?php echo ('detail_1=' . $IdProjectAbsen); ?>" target="_new">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-danger elevation-1"><i class="fa-solid fa-clock"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text"><i>Support</i></span>
                                <span class="info-box-number">Attendance receiver</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            
            
            
            
            

            <!-- update informatison-->
            <div class="row">
                <div class="col-md-4">
                    <div class="card card-primary card-outline direct-chat direct-chat-primary">
                        <div class="card-header">
                            <h3 class="card-title">System Update Status</h3>

                            <div class="card-tools">
                                <span title="3 New Messages" class="badge bg-danger">1</span>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" title="Contacts" data-widget="chat-pane-toggle">
                                    <i class="fas fa-comments fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand fa-xs"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="direct-chat-messages">
                                <!-- isi berita -->
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">15 Des 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:43 [REPORT ] Purchase report - Direct PP<br>
                                        16:14 [REPORT ] TAX - Wht Transaction<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">12 Des 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        11:21 [REPORT ] Purchase report - 1000<br>
                                        13:59 [MASTER DATA ] Finance Master Bank<br>
                                        13:59 [MASTER DATA ] Finance Master Cash<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">10 Des 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        15:22 [REPORT ] Budgeting report - 1000, 2000, 3000, 4000, 5000, 6000<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">3 Des 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:15 [REPORT ] Purchase report - 2000, 3000, 4000, 5000, Manual Bills <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">17 Nov 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        14:07 [REPORT ] sales report added.<br>
                                    </div>
                                </div>
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">14 Nov 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        15:22 [REPORT ] Accounting journal items bug fixes <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">13 Nov 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        08:30 [2000 ] Material Finance Matching V3.<br>
                                        08:30 [2000 ] Accounting tab has been added.<br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">11 Nov 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:33 [5000 ALAT SSA] Sewa alat Finance Matching V3.<br>
                                        09:33 [5000 ALAT SSA] Add accounting tab on sewa monitoring<br>
                                        09:33 [5000 ALAT SMA] Add accounting tab on service monitoring<br>
                                        09:33 [5000 ALAT SBA] Add accounting tab on beli monitoring<br>
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">10 Nov 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:03 [5000 ALAT SMA] Service & Maintenance Finance Matching V3.<br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">07 Nov 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:24 [REPORT ] Periodic inventory batch stockcard : Do not display zero quantity in the report<br>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">06 Nov 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        11:37 [5000 ALAT BELI SBA ] Finance Matching V3.<br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">05 Nov 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        08:18 [Material 2000 ] Update doc no for material sales. From IVM to INV. link to finance sales inv<br>
                                        08:18 [Report ] Update batch stockcard from IVM to INV<br>
                                        
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">04 Nov 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        15:43 [REPORT ] Journal Items added.<br>
                                    
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">30 Oct 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        11:09 [Material 2000] Added Material Sales menu<br>
                                        11:09 [Tax ] Linked Material Sales menu to Tax menu<br>
                                        11:09 [Report ] Linked Material Sales menu to Stock Card batch version<br>
                                        11:09 [Finance ] Linked Material Sales menu to Finance menu<br>
                                        16:32 [Material 2000 ] Filter View Optimization for  DO and PO sections<br>
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">23 Oct 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:58 [LOGISTICS ] Include batch number in the goods receipt revoke process.<br>
                                        11:50 [REPORT ] Batch Stockcard detail revoke connections.

                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">22 Oct 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        12:01 [ALAT Sewa] Void financial matching for return request <br>
                                        21:18 [Dba] stockcard and access Login modification. <br>
                                        21:44 [Material 2000 ] All Material Module replacement. <br>
                                        22:10 [Logistics ] All Logistics Module replacement. <br>
                                        22:30 [Report ] All Logistics report replacement. <br>
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">21 Oct 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        11:48 [REPORT] 
                                        Stockcard Position batch ver added <br>
                                        Stockcard Detail batch ver added <br>
                                        Stockcard Periodic batch ver added <br>
                                        Logistics Rec&Issued transaction batch ver added <br>
                                        
                                        11:48 [DBA Bypass] Batch Setting and Ownership helper mod <br>
                                        
                                        14:16 [FINANCE] verify the bank reconciliation before performing the outflow payment void <br>
                                        15:37 [FINANCE] Reopen a reconciled bank statement  <br>
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>

                                    </div>
                                </div>
                                
                                
                                 <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">20 Oct 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        11:14 [PAYROLL] Detail payroll report access  <br>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">14 Oct 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        12:00 [2000 Material] Issued logistics report – fixed <br>
                                        12:00 [TAX WHT] Show received date on the list <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">10 Oct 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        13:06 [FINANCE] Deposit Control <br>
                                        Create new menu, <br>
                                        Connecting Deposit Control to Cash Bank Module, <br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">09 Oct 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:35 [2000 Material] DO : Display COA during DO process (budgeted project or Non) <br>
                                        09:35 [2000 Material] DO : Include COA in the DO table list (budgeted project or Non)<br>
                                        09:35 [2000 Material] DIRECT PO REVISION TAB: You can add new picture details or use the existing ones by toggling the switch <br>
                                        09:35 [2000 Inventory Master] Modify item master while the new item is still under Direct PO revision <br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">07 Oct 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        11:07 [ASSET MANAGEMENT] Asset Disposal <br>
                                        Connecting asset disposal to tax module, <br>
                                        Connecting asset disposal to task List, <br>
                                        Connecting asset disposal to Depre List, <br>
                                        Connecting asset disposal to Accounting module, <br>
                                        Connecting asset disposal to Asset Management module, <br>
                                       
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">29 Sep 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        07:50 [5000 Alat Sewa] Sewa return matching (Add Refund/CN checklist)<br>
                                        07:50 [5000 Return SPK] change vol to 2digits<br>
                                        12:00 [Accounting ] Asset depreciation optimization<br>
                                        15:20 [6000 Payroll] Update fingerprint code for existing employee data (database)<br>
                                        15:20 [6000 Payroll ] Generate Fingerprint Code (Draft Import)<br>
                                        15:20 [6000 Payroll ] Generate Fingerprint Code (self registrastion approval)<br>
                                        15:34 [6000 Payroll ] Add fingerprint code column in employee report <br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">24 Sep 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        16:35 [FINANCE] Bank Reconcile <br>
                                        Optimization has been applied to the auto matching<br>
                                        Making link vendor remarks<br>
                                        Add Sinarmas csv upload setting<br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">12 Sep 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        07:57 [5000 Alat Beli] Report Credit Memo<br>
                                        08:59 [5000 Alat Sewa] Report Credit Memo<br>
                                        09:16 [5000 Alat Maintain] Report Credit Memo<br>
                                        13:17 [1000 Prelim] journal void dibuat tidak realtime tapi tanggal jurnal asal<br>
                                        
                                        
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">16 Sep 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:53 [MATERIAL 2000] Optimization has been applied to the Logistics section in PO Monitoring<br>
                                        12:01 [ALAT 5000 service and maintenance] Flow Optimization, Spk Return(CN&Refund), Cancel SPK <br>
                                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">12 Sep 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        12:10 [5000 Alat ]<br>
                                        Beli dan sewa setup flow optimization. <br>
                                        refund/creditnote spk beli. <br>
                                        Beli dan sewa payment condition<br>
                                        Beli dan sewa void spk<br>
                                        
                                        14:33 [6000 Payroll ] attendance ratio was added<br>
                                        
                                        15:30 [Accounting ] Depre openning balance bugs fixed<br>
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">04 Sep 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:27 [FINANCE ] DP Reconcile menu has been added*<br>
                                                        <i class='text-warning'>* Relogin bagi yang belum bisa access.</i><br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">03 Sep 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:50 [REPORT ] Periodic Stock Card Optimization <br>
                                        12:17 [SUBCON 3000 ] revoke opname yang sudah approve <br>
                                        14:37 [ALAT 5000 ] Void approved PO (Setting --> Cancel Button) <br>
                                        15:18 [SUBCON 3000 ] Add button to revise posted tax <br>
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">02 Sep 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:18 [5000 SEWA ] bug fixed (1 dp dimatching banyak inv). <br>
                                        11:07 [Asset Mngmt ] Add barcode printout size 50x30. <br>
                                        15:30 [PAYROLL ] Attendance List report added. <br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">29 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        16:07 [ACCOUNTING] Manual journal delete and reset button added <br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">28 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        14:15 [MATERIAL ] Direct PO cancellation menu has been added. <br>
                                        15:17 [ACCOUNTING ] Duplicate Manual Journal. <br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">27 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        16:07 [TAX ] WHT received bupot registration <br>

                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">26 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        11:23 [PAYROLL - TAX ]  Connecting pph21 approval module to tax wht Transaction . <br>
                                        14:57 [MATERIAL ]       Show item brand and description on the daily direct PO transactions . <br>
                                        15:20 [VOID]            Request(Bu Yenni & Pak Fredy), mengubah tanggal journal date void from real time to tanggal awal transaksi.
                                                                <br>
                                                                <i class="fa-solid fa-square-check text-success"></i> 2000 - Payment Approved. <br>
                                                                <i class="fa-solid fa-square-check text-success"></i> 2000 - Matching Invoice. <br>
                                                                
                                                                <i class="fa-solid fa-square-check text-success"></i> 5000 - (Beli, Maintain, Sewa) Payment Approved. <br>
                                                                <i class="fa-solid fa-square-check text-success"></i> 5000 - (Beli, Maintain, Sewa) Matching Invoice. <br>
                                                                
                                                                <i class="fa-solid fa-square-check text-success"></i> FINANCE - OUTFLOW (posted Payment, Change source of fund)  <br>
                                                                <i class="fa-solid fa-square-check text-success"></i> FINANCE - INFLOW (Change source of fund)  <br>
                                                                <i class="fa-solid fa-square-check text-success"></i> FINANCE - INTERNAL FLOW (Cash In Transit)  <br>
                                                                <i class="fa-solid fa-square-check text-success"></i> FINANCE - MANUAL BILLS (posted bills)  <br>
                                                                <i class="fa-solid fa-square-check text-success"></i> FINANCE - SALES INVOICE (Issued invoice)  <br>
                                                                
                                                                <i class="fa-solid fa-square-check text-success"></i> LOGISTICS - ALAT (Penerimaan)  <br>
                                                                <i class="fa-solid fa-square-check text-success"></i> LOGISTICS - MATERIAL (Penerimaan)  <br>
                                                                
                                        16:51 [FINANCE ]        Request(Bu Yenni & Pak Fredy), bukti transfer pada OUTFLOW dibuat optional.

                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">21 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        16:07 [4000 Mandor Borong ] Update Opname flow <br>
                                        16:07 [4000 Mandor Borong ] Kasbon mandor sudah bisa potong lintas spk. tidak harus di spk yang sama<br>
                                        
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">15 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        13:40 [FINANCE ] Void payment transaction. <br>
                                        15:48 [WIDGET ] Sticky note added. <br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">14 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        13:57 [TAX ] Vat Incoming loading flow <br>
                                        
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">12 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        15:10 [REPORT, 1000 ] Daily Transaction. 
                                        <br>Report <i class="fa-solid fa-angles-right"></i> 1000 <i class="fa-solid fa-angles-right"></i> Daily Transaction <br>
                                        

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> untuk team finance&Acc yang belum ada akses, silahkan relogin. <br>Tidak perlu clear cache</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">11 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        11:17 [PAYROLL ] Attendance – Display the TBM barcode on the receiver <br>
                                        
                                    </div>
                                </div>
                                
                                 <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">08 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:35 [MATERIAL ] Setting cancel po button added<br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">07 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:15 [FINANCE ] Switch manual bill's return account from 60004008 - Prov. Slowmov/Obsstk to the parent payable bills account<br>
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">06 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:25 [FINANCE ] Inflow internal memo added<br>
                                        09:26 [FINANCE ] Transfer internal memo<br>
                                        14:55 [ePortal ] Toolbox meeting added<br>
                                        14:55 [ePortal ] Camera scanner added<br>
                                        14:55 [ePortal ] attendance added<br>

                                    </div>
                                </div>
                                 <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">01 Aug 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        11:08 [ePortal ] Face.Api v.2 (random challenge : turn left, turn right, nod, open mouth, talk, smile)  <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">31 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:42 [Payroll ] Attendance Barcode receiver shortcut<br>
                                        16:08 [LOGISTICS ] Transaksi Persediaan added<br>
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">30 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        08:31 [Stockcard ] Multi Project report added<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">25 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:42 [Payroll ] Draft import (harus ada jobdesc baru bisa lanjut)<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">28 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        07:56 [Payroll ] NIK flagged in the blacklist are automatically shown during employee data entry/drafting<br>
                                        07:56 [ePortal Camera ] Turn off mirroring capture camera<br>
                                        09:37 [REPORT ] Payroll emply list added<br>
                                        09:37 [TAX ] Include tax invoices bearing the 070 serial number in the non-collected tax list<br>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">25 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        13:38 [System ] Add Tooltips function<br>
                                        13:53 [Accounting ] Accounting setting Submenu<br>
                                        13:55 [payroll ] Linking payroll management with accounting and finance outflow<br>
                            
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">22 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        14:26 [ePortal System ] Add Custom API for Face Recognition System<br>
                                        14:26 [ePortal Account Setting&Privacy ] Face Recognition Enrollment<br>
                                        14:26 [ePortal Barcode Request] Linking Face Recognition with Barcode Generation<br>
                                        
                                        14:41 [Payroll Attendance ] Linking ePortal Barcode with Attendance Module.<br>
                                        16:16 [PAYROLL Management ] Local setting updated (Attendance setting items).
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">21 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [ePortal] <br>
                                        13:09 [Index ] Portal Created<br>
                                        13:09 [Barcode Generator ] Module uploaded<br>
                                        13:09 [Account ] Module uploaded<br>
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>

                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">17 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        13:25 [Manual Bills ] Update return and accounting tab<br>
                                        13:44 [Payroll 6000 ] Master data[Emply benefits]<br>

                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">14 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE PAYROLL 6000] <br>
                                        08:52:00    [Loan Management]       Module Upload completed<br>
                                        09:27:00    [Attendance]            Force majeure Upload completed<br>
                                        10:01:00    [Payroll Management]    Local Setting Upload completed<br>
                                        10:30:00    [Payroll Management]    Schedule setting Upload completed<br>
                                        10:52:00    [Payroll Management]    Shift Assignment Upload completed<br>
                                        10:55:00    [Payroll Management]    Payroll Adjustment Upload completed<br>
                                        12:00:00    [Payroll Management]    Payroll Processing Upload completed<br>
                                        
                                        <br>
                                        <i class="text-warning"><i class="fa-solid fa-triangle-exclamation fa-beat da-xl"></i> Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">10 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        15:21 [Manual Bills ] return RAP Budget upon transaction voiding<br>

                                        <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">09 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        13:50:00 [Logistics ] Gr partial journal fixed<br>
                                        13:50:00 [5000 ] Maintain - Matching issue fixed<br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">08 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:19 [5000 BELI & SEWA ] Resolved issue with tax invoice posting in SPK Monitoring section<br>
                                        10:12 [LOGISTICS ] Update temporary SPK status for partially received items (Q4)<br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">04 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        14:45:00 [5000 - SEWA ] add setting button on monitoring area(cancel SPK & Refund DP)<br>
                                        14:45:00 [INFLOW ] Connecting inflow to refund DP<br>
                                        15:24:00 [FINANCE ] MANUAL BILLS / System block special character for Invoice no. Only allow alfa numerik - / . <br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                        <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">02 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        12:00 [PROJECT ] ACWP - 2000 - DP to vendor sudah di matching sudah muncul di table detail<br>
                                        15:26 [FINANCE ] Connecting employee loan to outflow<br>
                                        15:26 [SYS MASTER DATA ] Add COA Loan to employee ID country<br>
                                        

                                    </div>
                                </div>
                                
                                 <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">01 Jul 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        12:53:00 [TAX ] WHT (5000 yang no proforma dan nomor INV beda sudah muncul WHTnya)<br>
                                        
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">24 Jun 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        12:00 [PAYROLL ] BETA attandace Scanner<br>
                                        14:14 [FINANCE ] Sales inv revision ( Faktur pajak belum terpakai) <br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">23 Jun 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:21:00 [Finance ]    Outflow SOS bugs fixed <br>
                                        
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">19 Jun 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        13:51 [DATABASE ] Update Employee Id from 0014 to 0001<br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">18 Jun 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        09:39:00 [Finance ]    Outflow SOS bugs fixed <br>
                                        
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">16 Jun 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        08:59 [1000 ] Void pettycash yang sudah di validate finance<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                        
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">13 Jun 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:59:00 [5000 Sewa]    Adding a return menu (SPK Return), update numeric format<br>
                                        10:59:00 [TAX ]         Connecting the return menu to the tax invoice return feature <br>
                                        10:59:00 [FINANCE ]     Integrate the Return menu with the Finance module to update outstanding inflows <br>
                                        10:59:00 [ACCOUNTING ]  Create an automatic accounting journal for approved returns

                                       <br><br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">09 Jun 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        14:40 [Finance ] Sales inv revision & connecting to inflow outstanding<br>
                                        14:40 [TAX ] lebih bayar PPN untuk SPT yang telah dilaporkan<br>
                                        14:40 [Accounting ] Jurnal Adjustment untuk sales inv rev<br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                        
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">03 Jun 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        12:22:00 [PAYROLL ] Dummy data employee master<br>

                                       <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">28 May 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        12:43:00 [Finance ] sales inv & Inflow (tax invoice 030 mapping)<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">19 May 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        08:41:00 [SYSTEM ] Preloader was changed<br>
                                        08:41:00 [PAYROLL ] New Payroll dashboard menu was added<br>
                                        08:41:00 [PAYROLL ] Overtime request menu was added<br>
                                        11:33:00 [SITEMAP ] Included documentation links in the sitemap<br>

                                       <br><br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">13 May 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:25:00 [Asset Management ] Reminder menu set has been added<br>
                                        14:49:00 [FINANCE ] Bank reconcile re-matching bugs fixed<br>
                                        
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">08 May 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        08:21:00 [TAX ] Vat Transaction (Update spt masa ppn)<br>
                                        08:25:00 [FINANCE ] Manual Bills (Value must be greater than zero in the tax section)<br>
                                        10:13:00 [ASSET MANAGEMENT ] Onsite menu, Asset QR, Asset Location, Asset History<br>
                                        10:13:00 [SYSTEM ] Open Camera for scanning QR

                                       <br><br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">06 May 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        20:54:00 [SERVER ] Storage increased from 60GB to 120GB <br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">05 May 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        08:34:00 [MATERIAL] Connection module (Return PO, Tax, Accounting journal, finance inflow)

                                       <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">28 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        14:10:00 [MATERIAL ] Partial DP Allocation to single payment <br>

                                    </div>
                                </div>
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">23 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        11:02:00 [MATERIAL] Pic Lapangan has been added ( add new, setup and report )<br>
                                        12:42:00 [FINANCE] AR Aging Report has been added<br>
                                        12:42:00 [SYSTEM] Hotkey for AR Aging Report has been added<br>

                                       <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">22 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        15:50:00 [REPORT ] AP Aging Report has been added <br>
                                        15:50:00 [SYSTEM] Shortcut and sitemap menu has been added (# Inv No)<br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">21 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        15:32:00 [REPORT] Outflow/Inflow Report has been added <br>
                                        16:44:00 [SYSTEM] Shortcut and sitemap menu has been added<br>


                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">17 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        14:26:00 [ACCOUNTING ] Add cutoff balance to the asset depreciation list <br>
                                        14:26:00 [ACCOUNTING] Add Excel export functionality to the asset depreciation list<br>
                                        14:35:00 [DASHBOARD] A shortcut for the Asset management has been added<br>
                                        14:42:00 [DASHBOARD] A shortcut for the Key Performance Indicator has been added<br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">16 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        12:36:00 [ALAT 5000 Maintain SMA] setting cancel SPK, Refund DP<br>


                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">15 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        13:44:00 [SYSTEM] Header Search Bar<br>
                                        16:37:00 [FINANCE] Sales invoice void transaction<br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">14 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:16:00 [PAYROLL 6000] Add self-registration employee transaction<br>
                                        15:10:00 [FINANCE Internal Flow] Void & Cancel Transaction added<br>
                                       

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">11 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        16:21:00 [TAX] VAT&WHT Select all checkbox<br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">08 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        13:11:00 [FINANCE Inflow] add Change source of fund, add repoen transaction, add received payment rounding.<br>
                                       

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">03 Apr 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:54:00 [SYSTEM] Cooporate ID Login, Impersonating cooporate id<br>
                                        
                                        12:57:00 [LOGISTIC] Journal Penerimaan Alat 5000-Beli-SBA >> Ppn&pph tidak terbentuk saat terima barang tapi saat approval terima invoice.<br>
                                        12:57:00 [5000 ALAT] Beli-SBA >> Finance >> Void Matching DP yg sudah di approved<br>
                                        12:57:00 [5000 ALAT] Beli-SBA >> Finance >> Void Single payment yang sudah terposting dan approved (status masih wait for payment)<br>
                                        12:57:00 [5000 ALAT] Beli-SBA >> Finance >> Void Down Payment yang sudah terposting dan approved (status masih wait for payment)<br>
                                        12:57:00 [5000 ALAT] Beli-SBA >> Tax >> Revisi dan unpost untuk tax yang sudah posted<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">24 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        13:23:00 [LOGISTIC] Journal Penerimaan Alat 5000-maintain-SSA >> Ppn&pph tidak terbentuk saat terima barang tapi saat approval terima invoice.<br>
                                        13:23:00 [5000 ALAT] Sewa-SSA >> Finance >> Void Matching DP yg sudah di approved<br>
                                        13:23:00 [5000 ALAT] Sewa-SSA >> Finance >> Void Single payment yang sudah terposting dan approved (status masih wait for payment)<br>
                                        13:23:00 [5000 ALAT] Sewa-SSA >> Finance >> Void Down Payment yang sudah terposting dan approved (status masih wait for payment)<br>
                                        13:23:00 [5000 ALAT] Sewa-SSA >> Tax >> Revisi dan unpost untuk tax yang sudah posted<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">21 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:20:00 [SUBKON] SPK Addendum tidak bisa dibuat jika ada opname yang belum selesai<br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">14 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        08:44:00 [MATERIAL] Cancel PO after GR revoke issue fixed.<br>
                                        11:00:00 [PRELIM] available cash issue fixed(Prevent negative values).<br>

                                       <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">17 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        08:37:00 [FINANCE] Bank Reconcile, Upload CSV BTN issue fixed<br>
                                        08:43:00 [FINANCE] Bank Reconcile, UI Button light mode issue fixed<br>
                                        10:06:00 [MATERIAL] index page, UI Button light mode issue fixed<br>
                                        
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">14 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:48:00 [FINANCE] Payment for OUTFLOW / Rounding issue fixed.<br>
                                        14:57:00 [LOGISTIC] Penerimaan Alat 5000-maintain-SMA >> revoke flow.<br>
                                        14:57:00 [LOGISTIC] Journal Penerimaan Alat 5000-maintain-SMA >> Ppn&pph tidak terbentuk saat terima barang tapi saat approval terima invoice.<br>
                                        14:57:00 [5000 ALAT] Maintain-SMA >> Finance >> Void Matching DP yg sudah di approved<br>
                                        14:57:00 [5000 ALAT] Maintain-SMA >> Finance >> Void Single payment yang sudah terposting dan approved (status masih wait for payment)<br>
                                        14:57:00 [5000 ALAT] Maintain-SMA >> Finance >> Void Down Payment yang sudah terposting dan approved (status masih wait for payment)<br>
                                        14:57:00 [5000 ALAT] Maintain-SMA >> Tax >> Revisi dan unpost untuk tax yang sudah posted<br>
                                        16:05:00 [SYSTEM] Dark and Light mode added to system UI <br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                       <br>
                                    </div>
                                </div>
                                
                                 <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">11 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        19:23:00 [SYSTEM] htaccess at /home, /public_html, /victoryutamakarya<br>
                                        ExpiresActive Off
                                        
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">10 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        12:48:00 [MATERIAL] FINANCE / Void For "waiting for payment status"<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">11 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        14:02:00 [ALAT BELI ] Refund DP and Cancel PO<br>
                                        14:13:00 [BUDGETING ] Pengembalian budget alat beli yang refund<br>
                                        14:21:00 [RAP CONVERSION ] Update rap atas refund alat beli<br>
                                        
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">07 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        10:25:01 [FINANCE   ]   Bank Reconcile / Manual matching : Gl to many<br>
                                        13:27:00 [ACCOUNTING]   Manual Journal Report<br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">05 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [SYSTEM] Cache Management<br>
                                        [MATERIAL] FINANCE / Void For Payment matching<br>
                                        [MATERIAL] TAX / Unpost Tax Item<br>
                                        [MATERIAL] TAX / Lock for 17digits tax invoice<br>
                                        [MATERIAL] PO Printout updated<br>
                                        [REPORT] GENERAL LEDGER / Numbering format for excel<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                        
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">04 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Logistics] GRN Revoke uploaded<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">03 Mar 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [PROJECT Dashboard] ACWP 3000 was added<br>
                                    </div>
                                </div>
                                    
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">28 Feb 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [PROJECT Dashboard] ACWP 2000 was added<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">25 Feb 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [PROJECT Dashboard] ACWP 1000 was added<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">19 Feb 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Master Barang ] lock edit jika barang sudah ada di DPO <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">17 Feb 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [FINANCE ] Bank Reconcile, Update Manual rekon, Delete rekon, Matching criteria<br>
                                        [LOGISTICS ] Revoke transaksi penerimaan alat yang sudah diposting<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">13 Feb 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [2000 Material ] Revisi Tax detail yang telah diposting <br>
                                        [6000 Payroll ] filter master data <br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">12 Feb 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [5000 Maintain/SMA ] update posting dpp nilai lain<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">10 Feb 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [3000 Subkon ] Penambahan DPP nilai(Manual Input) lain pada inputan matching <br>
                                        [5000 Alat Beli ] Penambahan DPP nilai lain(Manual Input) pada inputan matching <br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">07 Feb 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [2000 ] Auto Jurnal Update<br>
                                        [2000 ] Switch matching to manual mode<br>
                                        [2000 ] Finance Payment tidak pengaruh dengan term PO<br>
                                        [2000 ] Finance payment multiple matching<br>
                                        [Logistics ] Nomor surat jalan tidak bisa double per supplier<br>
                                        [Logistics ] Auto Jurnal Update<br>
                                        [Finance ] Sales invoice numbering revised<br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">23 Jan 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [BUDGETING ] checking connection costing from [1000] Done... <br>
                                        [BUDGETING ] checking connection costing from [2000] Done... <br>
                                        [BUDGETING ] checking connection costing from [3000] Done... <br>
                                        [BUDGETING ] checking connection costing from [4000] Done... <br>
                                        [BUDGETING ] checking connection costing from [5000] Done... <br>
                                        [BUDGETING ] checking connection costing from [6000] Done... <br>

                                    </div>
                                </div>
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">21 Jan 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [5000 Sewa SSA] Update Dpp Nilai Lain<br>
                                        [5000 Sewa SSA ] Add Matching Per DP<br>
                                        [5000 Sewa SSA ] Multiple Matching for 1 DP<br>
                                        [5000 Sewa SSA ] Add Misc Exp on payment<br>
                                        [5000 Sewa SSA ] Unlock tax invoice before payment<br>
                                        [5000 Sewa SSA ] Switch From Auto Matching to Manual matching payment<br>
                                        [Logistics ] GR Partial for Penerimaan Sewa SSA<br>
                                        [Budgeting ] Update konversi budget. 

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                 <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">16 Jan 25</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Finance ] Sales invoice (Add double bank info, Add Contract No, Update Dpp Nilai Lain, Remove Operating unit @inv print out<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">10 Jan 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Manual Bills ] Update Dpp Nilai Lain<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">06 Jan 25</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [5000 Beli ] Update Dpp Nilai Lain<br>
                                        [5000 Maintain ] Update Dpp Nilai Lain<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">10 Jan 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [3000 ] Update Dpp Nilai Lain<br>
                                        [2000 ] Update Dpp Nilai Lain<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">06 Jan 25</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [FINANCE ] OUTFLOW - Add void after complete transactions <br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">05 Jan 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [FINANCE ] Void for manual bills added<br>
                                        [TAX ] Pph Transaction : Pph Satuan bisa dipilih oleh user. <br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">04 Jan 25</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [FINANCE ] OUTFLOW - Add Backdate and internal memo fields <br>
                                        2. [ALAT ] Update alat beli, UAC <br>
                                        3. [ASSET ] Asset Management Update <br>
                                        4. [LOGISTICS ] Connecting GR to Asset management <br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">03 Jan 2025</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [FINANCE ] Connecting manual bills to budgeting account<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">01 Jan 25</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [TAX ] Reset tax database. <br>
                                        2. [ACCOUNTING ] Reset Journal database. <br>
                                        3. [1000 ] Reset Prelim Transaction. <br>
                                        4. [FINANCE ] Reset penerimaan negara, prelim cashbank. Reset Reconcile transactions<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">20 Des 2024</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [REPORT ] GL report detauil updated,<br>

                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">18 Des 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [FINANCE ] Outflow minus pada manual bills. <br>
                                        2. [REPORT ] Add Project ID at Journal line. <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">16 Des 2024</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [FINANCE ] add bank reconcile module,<br>
                                        [MATERIAL ] revisi tanggal dan nomor surat jalan.<br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">15 Des 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Database ] Cleaning database. <br>
                                        2. [Database ] Switch Project Code 1 <----> 14. <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">13 Des 2024</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [5000 Sewa] add Reject button on posted payment.
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">07 Des 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [2000 ] Retur DP untuk PO yang belum ada pengiriman. <br>
                                        2. [FINANCE ] Inflow retur DP. <br>

                                       <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">06 Des 2024</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [REPORT] Report journal line added<br>
                                        [REPORT] Report general ledger added<br>
                                        [REPORT] Report trial balance added<br>
                                        [REPORT] Report profit and loss statement added<br>
                                        [ACCOUNTING ] change setting accounting coa for manual bills 20001000 to 20002000<br>
                                        [FINANCE ] change setting accounting coa for outflow manual bills 20001000 to 20002000<br>
                                    </div>
                                </div>
                                
                                
                                 <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">02 Des 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [TAX ] transaksi PPH Update. <br>
                                        2. [TAX ] transaksi PPN Update. <br>
                                        3. [TAX ] Vat Outgoing list added. <br>
                                        4. [TAX ] Connecting tax bills to outflow. <br>
                                        5. [FINANCE ] Connecting sales invoice Vat to tax table. <br>
                                        6. [FINANCE ] Pay penerimaan negara.
                                        7. [REPORT ] Journal line report.

                                       <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">22 Nov 2024</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Syetem] 1 login for multi project. <br>
                                        [Logistics] Add penerimaan alat(Beli, Sewa, Service&Maintenance).<br>
                                        [5000 Alat] flow update, uiux update, create link from main dashboard <br>
                                        [Finance] Invoice matching update.<br>
                                        [Tax] Connecting PPN dashboard to 5000 module.<br>
                                        [Accounting] Connecting Journal to 5000 module.<br>
                                        [Asset Management] Connecting Asset beli to asset control dashboard.<br>
                                        
                                       <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">07 Nov 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Mandor @ 09:34 ] Menambah transasi DP, Perbaikan transaksi Kasbon, Progress dan retensi<br>
                                        2. [Mandor @ 09:34 ] Pembayaran kasbon sudah dapat dicicil potong progress Opname.<br>
                                        3. [Tax @ 09:34 ] Connecting mandor to tax table.<br>
                                        4. [Finance @ 09:34 ] Update 4000's payment  to finance Inflow.<br>
                                        5. [Accounting @ 09:34 ] Create auto journal from 4000's transaction.<br>
                                        6. [Accounting @ 09:34 ] Add accounting window view at monitoring page .<br>

                                       <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">06 Nov 2024</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Finance @14:20] Update Manual bills (Transaksi mix Ppn+non ppn dalam 1 bills)<br>
                                       
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">05 Nov 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [1000-Prelim @ 12:09 ] Petty Cash Balance Amount Bug's fixed . Report by antikah, thank you :).

                                       
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">04 Nov 2024</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Subcontractor @07:45] Update Matching input<br>
                                        [Subcontractor @07:45] Connecting to auto journal module<br>
                                        [Subcontractor @07:45] Connecting to Tax table<br>
                                        [Tax @07:45] Update dashboard<br>
                                        [Tax @07:45] Get data PPN + PPH from Subkon<br>
                                        [Finance @14:07] Add copy button and add table sort @ cash bank Outflow<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">31 Oct 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Finance @ 08:03 ] Cash&Bank Internal flow added.<br>
                                        2. [Finance @ 13:24 ] Update Nilai minus pada sales invoice.<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">29 Oct 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Finance @09:41] Autorun Inflow voucher no was set to VIN<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">28 Oct 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Master Data @ 15:35 ] Master customer was added<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">26 Oct 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Library @23:00] Terbilang Function for more than 1B<br>
                                        [Finance @23:01] Inflow from other income was added<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">25 Oct 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Tax @ 11:58 ] Create VAT Incoming tab at faktur pajak menu<br>
                                        2. [Material @ 11:58 ] Connecting vendor payment to VAT Incoming tab<br>
                                        3. [Finance @ 11:58 ] Connecting Manual bills to VAT Incoming tab<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                 <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">24 Oct 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Material @08:22] Bugs Fixed komparasi harga saat approval<br>
                                        [Finance @10:28] Manual Bills tax updated<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">21 Oct 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Material @ 11:40 ] Bug Fixed : info Komparasi harga saat approval PO<br>
                                        2. [Accounting @ 14:45 ] Fixed asset menu was added (Asset group, Depreciation list, Depreciation Journal)<br>

                                        <br>
                                        
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">18 Oct 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [Alat @08:50] Add Pph pada other cost spk beli<br>
                                        [CashBank @10:28] Bugs fixed Inflow outflow cross transaction. (Report by diana)<br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">16 Oct 24 10:27</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Material @ 13:34 ] Retur matching to AP connecting<br>
                                        2. [Finance @ 13:34 ] Outflow from return matching <br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">15 Oct 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [FINANCE 12:15] Update report voucher outflow (Add selisih kurs, misc, biaya bank) <br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">14 Oct 24 10:27</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Accounting @ 10:27 ] Accounting dashboard was added <br>
                                        2. [Accounting @ 10:27 ] Manual Journal was added <br>
                                        3. [Finance @15:19 ] Outflow payment ditambah selisih kurs dan misc expenses

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                               
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">10 Oct 24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [FINANCE 09:03] Inflow from customers menu was added <br>
                                        [FINANCE 09:12] Outstanding Invoice tab was added <br>
                                        [Material 2000 15:26] Bukti transfer otomatis muncul saat sudah terbayar.<br>
                                        [Mandor 4000 15:26] Bukti transfer otomatis muncul saat sudah terbayar.<br>
                                        [Subkon 3000 15:26] Bukti transfer otomatis muncul saat sudah terbayar.<br>
                                        [Alat 5000 15:26] Bukti transfer otomatis muncul saat sudah terbayar.<br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">07 Oct 24 10:09</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Finance ] Sales invoice menu was added <br>
                                        2. [Tax ] Outanding list from sales invoiuce was added <br>

                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">01 Oct 24 13:07</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        [TAX ] Add task dashboard <br>
                                        [TAX ] generate faktur pajak<br>
                                        [FINANCE ] Cash bank void level 2. Reopen the posted transaction<br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">30 Sept 24 15:35</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Finance] manual vendor bills was added <br>
                                        2. [Finance] add vendor for cash bank expenses <br>
                                        3. [Finance] add void setting for cash bank ( Change source of payment ) <br>
                                       
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">25 Sep 24 09:35</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Add vendor outstanding bills on kas bank module <br>
                                    </div>
                                </div>
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">24 Sept 24 15:13</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Finance Cash Bank] Add new module <br>
                                        2. [My task] 1000-5000 joining task <br>
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">12 Sep 24 13:13:00</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. Report PO (Ship to & Operating Unit). <br>
                                    </div>
                                </div>
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">11 Sept 24 15:32</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. [Logistics] Add delete pengeluaran Pemakaian. <br>
                                        2. [Stockcard Detail] Repair Not identified descriptions.<br>
                                    </div>
                                </div>
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">09 Sep 24 14:36:00</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. Add document pada master vendor. <br>
                                        2. Document default pada master otomatis muncul pada window document 3000. <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">08 Sept 24 20:33</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. All Material 2000 Module Updated. <br>
                                        2. All Logistic Module Updated.<br>
                                        3. Stockcard Report Updated.<br>
                                        4. Journal Report Updated. <br>
                                        5. Autojournal for Material and Logistic transactions updated. <br>
                                        6. User Login table updated. <br>
                                        7. User team for material and logistics updated. <br>
                                        8. New Material module was added (PO Return, Direct PO with daily list, reimbursement list and revision list). <br>
                                        9. New Logistics module was added (Return Pemakaian Barang gudang. <br>
                                        
                     
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                 <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">06 Sep 24 15:55:00</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Report Project Budgeting (4000)
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">05 Sept 24 15:55</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE 2000] <br>
                                        System<br>
                                        1. Header Menu Updated.<br>
                                        2. Login Merged.<br>
                                        3. Project Team. <br>
                                        Module<br>
                                        1. Logistics Dashboard shortcut added.<br>
                                        2. Material 2000 Dashboard shortcut Connection.<br>
                                        <br>
                                    </div>
                                </div>
                                
                                
                                 <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">22 Jul 24 15:01:00</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        4000 Mandor Borong<br>
                                        1. Spk addendum module was added.<br>
                                        2. COP report set was updated.<br>
                                        3. SPK Report was updated.
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">13 Aug 24 16:48</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        3000 Subkontraktor<br>
                                        1. Spk addendum module was addded.<br>
                                        2. COP report set was updated.<br>
                                        3. SPK Report was updated.
                                        
                                        <br>
                                        <i>*Lakukan ccleaner atau clear cache sebelum menjalankan transaksi ini</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">25 Jul 24 16:58:31</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1000 Prelim <br>
                                            1. Add kembalikan button.<br>
                                        <br>
                                        <i>*Jika terdapat error silahkan lakukan ccleaner atau clear cache</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">19 Jul 24 09:52</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        4000 Mandor Borong<br>
                                        1. PPN Row data at SPK upah component was shown<br>
                                        2. PPN Row data at COP upah was shown 
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">15 Jul 24 11:22:31</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        6000 Payroll <br>
                                            1. Employee transfer transaction was added.<br>
                                            2. Auto lock data was modified.<br>
                                            3. Record list employee data was added.
                                        <br>
                                        <i>*Jika terdapat error silahkan lakukan ccleaner atau clear cache</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">12 Jul 24 09:28</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1000 Prelim<br>
                                        Master Expenses auto lock
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">11 Jul 24 15:30</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        6000 Payroll <br>
                                            1. Confidential Salary was modified.
                                        <br>
                                        <i>*Jika terdapat error silahkan lakukan ccleaner atau clear cache</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">11 Jul 24 11:28</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1000 Prelim<br>
                                        Update selesai. <br>
                                        
                                        <i>* Silahkan lakukan ccleaner atau clear cache. </i>
                                        
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">10 Jul 24 15:35</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1000 Prelim<br>
                                            1. Master Prelim was added <br>
                                            2. System login ( 1 Userlogin for all selected project) was modified <br>
                                            3. System Project Team was modified <br>
                                            4. Prelim Major Update was added <br>
                                        <br>
                                        <i>*Beta test is still testing... </i><br>
                                        <i>*Jika terdapat error silahkan lakukan ccleaner atau clear cache</i>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">09 Jul 24 16:40</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1000 Prelim<br>
                                        1. Database COA Accounting Was Imported. <br>
                                        2. Access Menu was added
                                        
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">02 Jul 24 21:33</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [BUG FIXED] <br>
                                        3000 Subkon - Payment term no retension -100%. 
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">02 Jul 24 10:02</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        6000 Payroll - Salary tab - Add Lembur Selection<br>
                                        lakukan ccleaner atau clearcache jika terdapat error
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">01 Jul 24 08:31</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        6000 Payroll - Salary tab - Add Thr Custom Amount selection <br>
                                        lakukan ccleaner atau clearcache jika terdapat error
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">19 Jun 24 08:20</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. Material 2000 - Nomor PO ditampilkan pada DO project untuk barang yang sedang dipesan / pengiriman partial<br>
                                        2. Report Received&Issued - Menambahkan kolom alasan pengeluaran barang<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">14 Jun 24 09:50</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        4000 Mandor - Add retension report and receipt <br>
                                        lakukan ccleaner atau clearcache jika terdapat error
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">12 Jun 24 09:49</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. PAYOLL - salary component updated<br>
                                        2. PAYOLL - Delete salary component updated<br>
                                    </div>
                                </div>
                                
                                 <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">11 Jun 24 16:15</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        4000 Mandor - Add Retension transaction (Request to payment) <br>
                                        lakukan ccleaner atau clearcache jika terdapat error
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">07 Jun 24 10:09</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. PAYOLL - Employee documentation pdf file upload added<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">05 Jun 24 09:44</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. MATERIAL - Prevent double add item PO (multi window task) <br>
                                       
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">04 Jun 24 15:15</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. SUBKON - Update komparasi harga angka belakang koma<br>
                                        2. Report Logistics Reveived & Issued <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">31 May 24 13:18</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. PAYROLL - Add button delete all @pending data with Manager authorize login <br>
                                        2. 4000 - COP pph data fixed
                                    </div>
                                </div>
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">30 may 24 12:01</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        1. PAYROLL - Download toolbar @Pending Data<br>
                                        2. Adjust Database Subkon Lama <br>
                                        3. Fix Master data asset control.
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">29 May 24 08:42</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE - Payroll] <br>
                                        1. Upgrade library phpspreadsheet v2.1 <br>
                                        2. Dalam 1 excel boleh lebih dari 1 sheet, tapi yang diimport hanya sheet yang aktive, pertimbangkan ukuran file karena impact ke upload time <br>
                                        3. Format strictly dalam text, bukan hanya terlihat seperti text.<br>
                                        4. Tidak bisa excel dengan style.<br>
                                    </div>
                                </div>
                                
                                 <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">28 may 24 11:01</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE - Error Fixed] <br>
                                        1. PO Material (cant add item when po status is posting/approved - multi tab window problem).<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">27 May 24 09:14</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Telegram Bot Notif per Project <br>
                                        Shortcut Channel was added <br>
                                        Payroll import template file was modified <br>
                                        Penambahan spk/po untuk service&Maintenance 5000<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">25 may 24 15:22</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE - 3000 Module] <br>
                                        1. New SPK Flow was added (Draft to Final SPK).<br>
                                        2. New Opname Flow was added (Opanme to payment).<br>
                                        3. Per Project Telegram Notifications was added.<br>
                                        4. Tax Dashboard was added.<br>
                                        6. Auto Task was added(Commercial, Qs, Pm, OD, Tax, Legal, Finance) .<br>
                                        7. Auto Journal was added(Per 16/5/2024) .<br>
                                        8. Accounting Journal Report was added(Per 16/5/2024) .<br>
                                        9. Tax Shortcut was added.<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">25 May 24 15:19</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE - 3000 Module - Mapping Data] <br>
                                        #2 -  Morowali = 100% <br>
                                        #3 -  Majapahit = 100% <br>
                                        #7 -  Cleon = 100% <br>
                                        #8 -  JPKS-G = 100% <br>
                                        #18 - Trax Batang = 100% <br>
                                    </div>
                                </div>
                                
                                
                                
                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">24 may 24 12:24</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE - 3000 Module] <br>
                                        1. Finance Dashboard was added (Task, Bills, Approval, Shortcut).<br>
                                        2. Subproject was added (Background major update).<br>
                                        3. Login to selected project was added (Background major update).<br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">22 May 24 12:01</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [BUG FIXED] <br>
                                        Material --> Monitoring --> Logistics<br>
                                        if Double Itemcode, Double GR Doc, Double Po, system will check item request ID<br>
                                    </div>
                                </div>
                                
                                 <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">22 may 24 09:49</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [BUG FIXED] <br>
                                        Logistic Penerimaan Barang slow loading problem solved <br>
                                    </div>
                                </div>
                                
                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">20 May 24 10:31</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Payroll<br>
                                        Add Download button for PDF, EXCEL and PRINT<br>
                                    </div>
                                </div>

                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">29 Apr 24 07:41</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        System Major Update for Subproject <br>
                                        Only for 2000 Materials module
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">23 Apr 24 09:33</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Logistics<br>
                                        Add reject button @pengeluaran material approval<br>
                                        Lakukan ccleaner/clear cache jika terjadi error.
                                    </div>
                                </div>

                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">18 Apr 24 15:59</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Payroll >> Import data<br>
                                        Penambahan term cuti, import data bank, rev edit bank and rev jobdesc.
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">04 Apr 24 08:40</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Payroll<br>
                                        Primary data edit, Jobdesk edit, Tax edit, Salary new tab <br>
                                    </div>
                                </div>

                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">03 Apr 24 11:35</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Budgeting >> RAP Conversion<br>
                                        Penambahan Komponen beli dan sewa alat pada Used budget.
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">02 Apr 24 16:21</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [BUG FIXED] <br>
                                        My Task for mandor borong 4000<br>
                                        Perbaikan task sesuai koneksi user id ke proyek yang dientukan. selain itu tidak muncul<br>
                                    </div>
                                </div>


                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">01 Apr 24 14:30</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Master Payroll<br>
                                        Add  Bank tab, Contact tab, Count pending task @ master data, count employee @ 1 branch<br>

                                        Jika update belum terdampak di sisi anda, Silahkan lakukan clearcache atau jalankan ccleaner.
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">28 Mar 24 12:47</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Master Payroll<br>
                                        System : Multi Project on 1 user login<br>
                                        Module : New 6000 import excel, Pending data, Add employee Document, shortcut 6000 on dashboard.
                                    </div>
                                </div>

                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">23 Mar 24 14:11</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Finance - Mandor borong 4000<br>
                                        Add Payment bank connection <br>

                                        Jika update belum terdampak di sisi anda, Silahkan lakukan clearcache atau jalankan ccleaner.
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">22 Mar 24 09:32</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [SECURITY UPDATE] <br>
                                        Upgrade google recapcha V2 to V3<br>
                                        Menambah umur session login dari 24menit ke 180menit.
                                    </div>
                                </div>

                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">18 Mar 24 15:06</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Transaction - Mandor borong 4000<br>
                                        Major Update <br>
                                        System : Multi Project on 1 user login, Division Mapping <br>
                                        Module : My Task menu, Task transfer, connecting COP to Finance, Dashboard Shortcut, Draft&final SPK, 
                                                both side Opname&Monitoring, receipt auto generate, Creditnote auto task. <br>

                                        Jika update belum terdampak di sisi anda, Silahkan lakukan clearcache atau jalankan ccleaner.
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">18 Mar 24 08:19</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [INFORMATION] <br>
                                        Penutupan seluruh module mandor borong 4000<br>
                                        Karena sedang dilakukan update.
                                    </div>
                                </div>


                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">08 Mar 24 09:01</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [INFORMATION]<br>
                                        Approval penerimaan logistics sudah dibuka kembali.
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">08 Mar 24 08:10</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [INFORMATION] <br>
                                        Penutupan sementara approval penerimaan barang logistics<br>
                                        Karena sedang dalam perbaikan module.
                                    </div>
                                </div>


                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">29 Feb 24 17:03</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [BUG FIXED] Found by Jaka JPKS-G<br>
                                        Logistics - Penerimaan Material - Status Partial/match.
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">28 Feb 24 19:58</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] <br>
                                        Logistics - Inventory Transfer<br>
                                        Flow : Minta » HO approve » Terima.<br>
                                        Saat terima barang, stockcard otomatis termutasi dgn harga FIFO.
                                    </div>
                                </div>


                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">22 Feb 24 16:42</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE]<br>
                                        Material Purchase Order 22/02/2024 16:41:01<br>
                                        PO yang sudah release bisa dicancel.<br>
                                        Jika update ini belum berdampak pada sisi anda, Silahkan lakukan ccleaner atau clear cache browser.<br>
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">21 Feb 24 13:42</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        Report Rap Cost control.
                                        <br>
                                        Update terdiri dari :<br>
                                        1. Ada progress opname dan pembayaran per SPK untuk Mandor borong dan Subkontraktor.<br>
                                        2. Ada Summary 1000 s/d 6000
                                    </div>
                                </div>


                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">13 Feb 24 12:33</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        DO Material.
                                        Barang tidak bisa dibuat jika tidak ada budget (Untuk project dengan budget).
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">07 Feb 24 15:30</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        Report - Cost Control RAP.
                                        <br>
                                        Penambahan used budget untuk Beli Alat dan Other Cost.
                                    </div>
                                </div>

                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">07 Feb 24 13:49</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        Update terdiri dari :<br>
                                        1. PO Beli Asset sudah dapat dibuat.<br>
                                        2. Asset yang dibeli langsung masuk dalam asset control dashboard saat asset diterima.<br>
                                        3. Budgeting Mapping Sewa dan Beli<br>
                                        <br>
                                        Jika update ini belum terdampak pada sisi anda, Silahkan clear cache pada browser atau jalankan Ccleaner.
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">02 Feb 24 09:40</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] Transaksi Finance Cash&Bank.
                                        <br>
                                        Penambahan button back to list.
                                        Penambahan Pengirim task dan datetime.
                                        Sorting default list by status
                                    </div>
                                </div>

                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">30 Jan 24 14:14</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] Subkon ( Ho side & Project side) sudah selesai.
                                        <br>
                                        Perubahan :
                                        1. simplified Komparasi harga.<br>
                                        2. Detail SPK sudah bisa multi tax<br>
                                        3. 3layer budgeting checking<br>
                                        4. Bisa dipakai untuk proyek yang ada budgeting/No budgeting.<br>
                                        <br>
                                        Silahkan lakukan clear cache pada browser anda atau jalankan sisi ccleaner.
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">24 Jan 24 16:03</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] DO Material Project Side.
                                        Jika status sedang diorder HO, maka nama supplier/vendor akan muncul pada daftar DO. Ini akan mempermudah untuk penerimaan barang di proyek.
                                    </div>
                                </div>

                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">24 Jan 24 11:26</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] New Periodic Stockcard Report.
                                        Report >> Inventory >> Stockcard Periodic
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">23 Jan 24 09:07</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] Add column master tax with criteria Potong/Pungut.
                                    </div>
                                </div>

                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">22 Jan 24 12:49</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] Modul alat ( HO side & Project side).
                                        Update terdiri dari
                                        1. Project sudah bisa DO Alat.
                                        2. Komparasi harga Beli dan sewa dalam 1 table.
                                        3. Detail Item SPK multi tax.
                                        4. Penerimaan barang di proyek.

                                        Jika update diatas belum berdampak di sisi anda, Silahkan jalankan ccleaner atau clear cache pada browser anda.
                                    </div>
                                </div>


                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">19 Jan 24 14:26</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] Ada update Transaksi Subkon pada menu finance.
                                        jika update ini belum terdampak pada sisi anda, Silahkan clear cache pada browser anda atau Jalankan CCleaner.
                                    </div>
                                </div>



                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">19 Jan 24 14:26</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] DO Material yang sudah diapprove PM dapat ditolak oleh HO. Tombol Reject ada dibawah tombol komparasi harga.
                                        Jika update ini belum terdampak, Silahkan clear cache pada broser anda atau jalankan ccleaner
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">19 Jan 24 08:46</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] Perubahan format nomor document.
                                        terdampak pada PO material, SPK Mandor borong, Reimbursement Prelim, SPK final Subkon.
                                    </div>
                                </div>


                                <div class="direct-chat-msg right">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-right">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-left">18 Jan 24 08:46</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] DO Material yang sudah diapprove PM dapat ditolak oleh HO. Tombol Reject ada dibawah tombol komparasi harga.
                                        Jika update ini belum terdampak, Silahkan clear cache pada broser anda atau jalankan ccleaner
                                    </div>
                                </div>

                                <div class="direct-chat-msg">
                                    <div class="direct-chat-infos clearfix">
                                        <span class="direct-chat-name float-left">Victory BOT</span>
                                        <span class="direct-chat-timestamp float-right">18 Jan 24 12:53</span>
                                    </div>
                                    <img class="direct-chat-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="Message User Image">
                                    <div class="direct-chat-text">
                                        [UPDATE] DO Material yang sudah diapprove PM dapat ditolak oleh HO. Tombol Reject ada dibawah tombol komparasi harga.
                                        Jika update ini belum terdampak, Silahkan clear cache pada broser anda atau jalankan ccleaner
                                    </div>
                                </div>









                            </div>

                            <!-- Contacts are loaded here -->
                            <div class="direct-chat-contacts">
                                <ul class="contacts-list">
                                    <li>
                                        <a href="#">
                                            <img class="contacts-list-img" src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" alt="User Avatar">

                                            <div class="contacts-list-info">
                                                <span class="contacts-list-name">
                                                    Victory BOT
                                                    <small class="contacts-list-date float-right">28/02/2024</small>
                                                </span>
                                                <span class="contacts-list-msg">Halo I am System BOT</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- pesan -->
                        <div class="card-footer">
                            <form action="#" method="post">
                                <div class="input-group">
                                    <input type="text" name="message" placeholder="Type Message ..." class="form-control" readonly>
                                    <span class="input-group-append">
                                        <button type="submit" class="btn btn-primary" disabled>Send</button>
                                    </span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4">
                    <embed type="application/pdf" src="Documentations/Manual/PhoneManual.pdf" class="col-sm" height="400px"></embed>
                </div>





            </div>










        </div>
    </section>
</body>

</html>