<?php
error_reporting(0);
if (!in_array('111_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabWindow = $_GET['detail_1'];
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cash & Bank</title>
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">

                    <div class="col-sm-6 ">
                        <h4>FINANCE
                            <small class="text-muted">Cash & Bank</small><br>
                        </h4>

                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none;'>Finance</a></li>
                            <li class="breadcrumb-item"><a href='?page=d200' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item active">Cash & Bank</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div id="pesan-sukses" class="callout callout-success"></div>

                <div class="row">
                    <?php
                    include 'Outflow/Form_NewOutflowOption.php';
                    include 'Inflow/Form_NewInflowOption.php';
                    ?>

                    <div class="col-sm-2">
                        <a data-toggle="modal" data-target="#Form_NewInflowOption" id='BttnOptionInflow' class="btn btn-outline-success btn-xs col-sm"><i class="fa-solid fa-plus text-success"></i> Inflow</a>
                    </div>
                    <div class="col-sm-2">
                        <a data-toggle="modal" data-target="#Form_NewOutflowOption" id='BttnOptionOutflow' class="btn btn-outline-danger btn-xs col-sm"><i class="fa-solid fa-minus text-danger"></i> Outflow</a>
                    </div>
                    <div class="col-sm-2">
                        <a href="media?page=d234&<?php echo ('detail_1=5'); ?>" class="btn btn-outline-warning btn-xs col-sm"><i class="fa-solid fa-arrow-right-arrow-left text-warning"></i> Internal Flow</a>
                    </div>
                    
                    <div class="col-sm-2 text-right">

                    </div>
                    <div class="col-sm-2 text-right">

                    </div>
                    <div class="col-sm-1 text-right">

                    </div>
                    <div class="col-sm-1 text-right">
                        <a href="media?page=r502" class="btn btn-outline-info btn-xs col-sm" target="_new"><i class="fa-regular fa-file-pdf"></i> Report</a>
                    </div>
                </div>

                <br>


                <div id="view">
                    <?php //include "view_NewCashBank.php"; ?>
                    <div class="row">
                        <div class="col-12 col-sm">
                            <div class="card card-primary card-tabs">
                                <div class="card-header p-0 pt-1">
                                    <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                                        <?php
                                        //INFLOW
                                        if ($TabWindow == 1) {
                                        ?>
                                            <li class="nav-item">
                                                <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-square-plus text-success"></i> Inflow</a>
                                            </li>
                                        <?php
                                        } else {
                                        ?>
                                            <li class="nav-item">
                                                <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-square-plus text-success"></i> Inflow</a>
                                            </li>
                                        <?php
                                        }

                                        //OUTFLOW
                                        if ($TabWindow == 2) {
                                        ?>
                                            <li class="nav-item">
                                                <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-square-minus text-danger"></i> Outflow</a>
                                            </li>
                                        <?php
                                        } else {
                                        ?>
                                            <li class="nav-item">
                                                <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-square-minus text-danger"></i> Outflow</a>
                                            </li>
                                        <?php
                                        }

                                        //INTERNAL FLOW
                                        if ($TabWindow == 5) {
                                        ?>
                                            <li class="nav-item">
                                                <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_5" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-arrow-right-arrow-left text-warning"></i> Internal Flow</a>
                                            </li>
                                        <?php
                                        } else {
                                        ?>
                                            <li class="nav-item">
                                                <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_5" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-arrow-right-arrow-left text-warning"></i> Internal Flow</a>
                                            </li>
                                        <?php
                                        }


                                        //BILL LIST
                                        if ($TabWindow == 3) {
                                        ?>
                                            <li class="nav-item">
                                                <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-circle-info"></i> Outstanding Bills</a>
                                            </li>
                                        <?php
                                        } else {
                                        ?>
                                            <li class="nav-item">
                                                <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-circle-info"></i> Outstanding Bills</a>
                                            </li>
                                        <?php
                                        }

                                        //INV LIST
                                        if ($TabWindow == 4) {
                                        ?>
                                            <li class="nav-item">
                                                <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_4" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-circle-info"></i> Outstanding Invoice</a>
                                            </li>
                                        <?php
                                        } else {
                                        ?>
                                            <li class="nav-item">
                                                <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_4" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"><i class="fa-solid fa-circle-info"></i> Outstanding Invoice</a>
                                            </li>
                                        <?php
                                        }

                                        ?>
                                    </ul>
                                </div>

                                <div class="card-body">
                                    <div class="tab-content" id="custom-tabs-one-tabContent">
                                        <?php
                                        //===== INFLOW
                                        if ($TabWindow == 1) {
                                            echo '<div class="tab-pane fade show active" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                                        } else {
                                            echo '<div class="tab-pane fade" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                                        }
                                        include 'Inflow/index.php';
                                        echo '</div>'; 

                                        //===== OUTFLOW
                                        if ($TabWindow == 2) {
                                            echo '<div class="tab-pane fade show active" id="Tab_2" role="tabpanel">';
                                        } else {
                                            echo '<div class="tab-pane fade" id="Tab_2" role="tabpanel">';
                                        }

                                        // Tombol refresh
                                        echo '<button id="refreshOutflowBtn" type="button" class="btn btn-sm btn-outline-success form-group" onclick="refreshOutflow()">
                                                <i id="refreshOutflowIcon" class="fa-solid fa-rotate-right"></i> Refresh
                                            </button>';




                                        // Container isi Outflow
                                        echo '<div id="outflow-container">';
                                        include 'Outflow/index.php';
                                        echo '</div>';

                                        echo '</div>';



                                        //===== INTERNAL FLOW
                                        if ($TabWindow == 5) {
                                            echo '<div class="tab-pane fade show active" id="Tab_5" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                                        } else {
                                            echo '<div class="tab-pane fade" id="Tab_5" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                                        }
                                        //echo 'oUTFLOW index';
                                        include 'InternalFlow/index.php';
                                        echo '</div>';



                                        //===== OUTSANDING BILLS
                                        if ($TabWindow == 3) {
                                            echo '<div class="tab-pane fade show active" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                                        } else {
                                            echo '<div class="tab-pane fade" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                                        }
                                        //include 'OutstandingBills/index.php';
                                        echo 'removed';
                                        echo '</div>';


                                        //===== OUTSANDING INVOICE
                                        if ($TabWindow == 4) {
                                            echo '<div class="tab-pane fade show active" id="Tab_4" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                                        } else {
                                            echo '<div class="tab-pane fade" id="Tab_4" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                                        }
                                        include 'OutstandingInv/index.php';
                                        echo '</div>';

                                        ?>

                                    </div>

                                    <script>
                                        function refreshOutflow() {
                                            let btn = document.getElementById('refreshOutflowBtn');
                                            let icon = document.getElementById('refreshOutflowIcon');

                                            // animasi spin
                                            icon.classList.add('fa-spin-pulse'); // bisa juga 'fa-spin'
                                            btn.disabled = true;

                                            //document.getElementById('outflow-container').innerHTML = '<p>Loading...</p>';

                                            fetch('Pages/Finance/CashBank/Outflow/index.php', {
                                                    cache: 'no-store'
                                                })
                                                .then(response => response.text())
                                                .then(html => {
                                                    document.getElementById('outflow-container').innerHTML = html;
                                                    $('#OutflowIdTable').DataTable({
                                                        paging: true,
                                                        lengthChange: true,
                                                        searching: true,
                                                        ordering: true,
                                                        info: true,
                                                        autoWidth: true,
                                                        responsive: true,
                                                        order: [9, "desc"],
                                                        language: {
                                                            decimal: ",",
                                                            thousands: "."
                                                        }
                                                    });
                                                })
                                                .catch(error => {
                                                    document.getElementById('outflow-container').innerHTML = '<p style="color:red;">Gagal memuat data</p>';
                                                    console.error(error);
                                                })
                                                .finally(() => {
                                                    icon.classList.remove('fa-spin-pulse'); // hapus animasi
                                                    btn.disabled = false;
                                                });
                                        }
                                    </script>
                                    
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            // Event delegation: handle klik .view-btn walaupun tabel di-refresh
                                            document.getElementById('outflow-container').addEventListener('click', function(e) {
                                                if (e.target.closest('.view-btn')) {
                                                    document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active-view'));
                                                    let btn = e.target.closest('.view-btn');
                                                    btn.classList.add('active-view');
                                                    localStorage.setItem('lastViewId', btn.dataset.id);
                                                }
                                            });

                                            // Saat halaman pertama kali load, highlight tombol terakhir
                                            let lastId = localStorage.getItem('lastViewId');
                                            if (lastId) {
                                                let lastBtn = document.querySelector(`.view-btn[data-id="${lastId}"]`);
                                                if (lastBtn) {
                                                    lastBtn.classList.add('active-view');
                                                }
                                            }
                                        });
                                    </script>


                                </div>
                            </div>
                        </div>
                    </div>
                
                
                </div>
            </div>

            <script src="Pages/Finance/CashBank/Ajax_NewCashBank.js"></script>
        </section>


    </body>

    </html>



<?php
}
