<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sitemap</title>
    <style>
        /* Garis vertikal di setiap level */
        .nav-sidebar .nav-treeview {
            border-left: 1px dashed #6c757d;
            /* warna abu2 */
            margin-left: 10px;
            padding-left: 10px;
        }

        /* Garis horizontal kecil ke item */
        .nav-sidebar .nav-treeview>.nav-item {
            position: relative;
        }

        .nav-sidebar .nav-treeview>.nav-item::before {
            content: "";
            position: absolute;
            top: 12px;
            /* posisi tengah link */
            left: -10px;
            width: 10px;
            height: 1px;
            background: #6c757d;
        }
    </style>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="row mb-2">
                    <div class="col-sm">
                        <h5>
                            <small class="text-muted">SITE MAP</small>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <!-- quick link -->
                <div class="col-sm-4">
                    <div class="card card-outline card-success">
                        <div class="card-header">
                            QUICK LINKS
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                                <!-- Folder 1 -->
                                <li class="nav-item has-treeview menu-open">
                                    <a href="#" class="nav-link">
                                        <i class="nav-icon fas fa-folder"></i>
                                        <p>
                                            07. FINANCE
                                            <i class="right fas fa-angle-left"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview" style="display: block;">
                                        <li class="nav-item has-treeview menu-open">
                                            <a href="#" class="nav-link">
                                                <i class="fas fa-folder nav-icon"></i>
                                                <p>
                                                    073. REPORT
                                                    <i class="right fas fa-angle-left"></i>
                                                </p>
                                            </a>
                                            <ul class="nav nav-treeview" style="display: block;">
                                                <li class="nav-item">
                                                    <a href="media?page=r502" class="nav-link" target="_blank">
                                                        <i class="far fa-file nav-icon"></i>
                                                        <p>/07301 - Cash & Bank</p>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="media?page=r503" class="nav-link" target="_blank">
                                                        <i class="far fa-file nav-icon"></i>
                                                        <p>/07302 - AP Aging</p>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="media?page=r504" class="nav-link" target="_blank">
                                                        <i class="far fa-file nav-icon"></i>
                                                        <p>/07303 - AR Aging</p>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>


                <!-- Documentation -->
                <div class="col-sm-4">
                    <div class="card card-outline card-warning">
                        <div class="card-header">
                            DOCUMENTATION
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview2" role="menu">
                                <!-- 06. PAYROLL -->
                                <li class="nav-item has-treeview menu-open">
                                    <a href="#" class="nav-link">
                                        <i class="nav-icon fas fa-folder"></i>
                                        <p>
                                            06. PAYROLL
                                            <i class="right fas fa-angle-left"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview" style="display: block;">
                                        <li class="nav-item has-treeview menu-open">
                                            <a href="#" class="nav-link">
                                                <i class="fas fa-folder nav-icon"></i>
                                                <p>
                                                    061. TRANSACTION
                                                    <i class="right fas fa-angle-left"></i>
                                                </p>
                                            </a>
                                            <ul class="nav nav-treeview" style="display: block;">
                                                <li class="nav-item">
                                                    <a href="#" class="nav-link" target="_blank">
                                                        <i class="fa-brands fa-youtube fa-xl text-secondary"></i>
                                                        <p>/06101 - Employee transfer </p>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="https://youtu.be/Xp5ge52gcC8" class="nav-link" target="_blank">
                                                        <i class="fa-brands fa-youtube fa-xl text-danger"></i>
                                                        <p>/06102 - Overtime Request </p>
                                                    </a>
                                                </li>

                                            </ul>
                                        </li>
                                    </ul>
                                </li>


                                <!--  12. ASSET MANAGEMENT -->
                                <li class="nav-item has-treeview menu-open">
                                    <a href="#" class="nav-link">
                                        <i class="nav-icon fas fa-folder"></i>
                                        <p>
                                            12. ASSET MANAGEMENT
                                            <i class="right fas fa-angle-left"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview" style="display: block;">
                                        <li class="nav-item has-treeview menu-open">
                                            <a href="#" class="nav-link">
                                                <i class="fas fa-folder nav-icon"></i>
                                                <p>
                                                    121. TRANSACTION
                                                    <i class="right fas fa-angle-left"></i>
                                                </p>
                                            </a>
                                            <ul class="nav nav-treeview" style="display: block;">
                                                <li class="nav-item">
                                                    <a href="#" class="nav-link" target="_blank">
                                                        <i class="fa-brands fa-youtube fa-xl text-secondary"></i>
                                                        <p>/12101 - Outstanding transaction </p>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="#" class="nav-link" target="_blank">
                                                        <i class="fa-brands fa-youtube fa-xl text-secondary"></i>
                                                        <p>/12102 - Asset List </p>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="https://youtu.be/DrlhJ0NWSD4" class="nav-link" target="_blank">
                                                        <i class="fa-brands fa-youtube fa-xl text-danger"></i>
                                                        <p>/12103 - Onsite Request </p>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="https://youtu.be/8lmiDrLDmMQ" class="nav-link" target="_blank">
                                                        <i class="fa-brands fa-youtube fa-xl text-danger"></i>
                                                        <p>/12104 - Reminder </p>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="https://youtu.be/2x7-f6NR2Ic" class="nav-link" target="_blank">
                                                        <i class="fa-brands fa-youtube fa-xl text-danger"></i>
                                                        <p>/12105 - Asset Disposal </p>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>


                <div class="col-sm">
                    <div class="card card-outline card-danger">
                        <div class="card-header">
                            HOT KEYS
                        </div>
                        <div class="card-body">
                            <ul>
                                <li> Ketik Nomor SPK/PO yang formatnya VUK/XXX/yy/dd/xxxx = shortcut menuju Monitoring transaksi.</li>
                                <br>
                                <li> Scan QR dari SPK/PO = shortcut menuju Monitoring transaksi.</li>
                                <br>
                                <li> / + 5 digit kode quicklink = shortcut menuju transaksi.</li>
                                <br>
                                <li> # + Nomor Invoice Vendor = shortcut menuju Monitoring transaksi.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>
</body>

</html>







<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.nav-item.has-treeview > a').forEach(function(element) {
            element.addEventListener('click', function(e) {
                e.preventDefault(); // Biar tidak reload
                let parent = this.parentElement;
                parent.classList.toggle('menu-open'); // Hanya toggle menu-open saja, tanpa active
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.nav-item.has-treeview2 > a').forEach(function(element) {
            element.addEventListener('click', function(e) {
                e.preventDefault(); // Biar tidak reload
                let parent = this.parentElement;
                parent.classList.toggle('menu-open'); // Hanya toggle menu-open saja, tanpa active
            });
        });
    });
</script>