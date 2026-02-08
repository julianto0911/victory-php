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
                    /*
                    if ($TabWindow == 2) {
                        echo '<div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }
                    //echo 'oUTFLOW index';
                    include 'Outflow/index.php';
                    echo '</div>';
                    */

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