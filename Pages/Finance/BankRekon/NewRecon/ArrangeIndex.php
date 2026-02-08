<div class="row">
    <div class="col-sm">
        <div class="card card-warning card-tabs">
            <!-- <div class="card-header p-0 pt-1"> -->
            <div class="card-header p-0 pt-1" style="position: sticky; top: 0; z-index: 10">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <?php
                    //PAJAK MASUKAN LIST on open
                    if ($TabWindow == 1) {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Matched</a>';
                        echo '</li>';
                    } else {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Matched</a>';
                        echo '</li>';
                    }

                    //PAJAK MASUKAN LIST allocated
                    if ($TabWindow == 2) {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Missmatch</a>';
                        echo '</li>';
                    } else {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Missmatch</a>';
                        echo '</li>';
                    }

                    //VOIDED
                    if ($TabWindow == 3) {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_4" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Exception</a>';
                        echo '</li>';
                    } else {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_4" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true"> Exception</a>';
                        echo '</li>';
                    }

                    ?>
                </ul>
            </div>
            <!-- <div class="card-body"> -->
            <div class="card-body" style="max-height: 1000px; overflow-y: auto;">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <?php
                    //===== Match
                    if ($TabWindow == 1) {
                        echo '<div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }

                    include 'ArrangeMatch.php';

                    echo '</div>';


                    //===== MissMatch
                    if ($TabWindow == 2) {
                        echo '<div class="tab-pane fade show active" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }

                    // Tombol refresh
                    echo '<button id="refreshOutflowBtn" type="button" class="btn btn-sm btn-outline-success form-group" onclick="refreshOutflow()">
                        <i id="refreshOutflowIcon" class="fa-solid fa-rotate-right"></i> Refresh
                    </button>';

                    // Container isi Outflow
                    echo '<div id="outflow-container">';
                    include 'ArrangeStatementMissmatch.php';
                    echo '</div>';


                    echo '</div>';

                    //===== VOID
                    if ($TabWindow == 3) {
                        echo '<div class="tab-pane fade show active" id="Tab_4" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    } else {
                        echo '<div class="tab-pane fade" id="Tab_4" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">';
                    }

                    include 'ArrangeVoid.php';

                    echo '</div>';


                    ?>
                </div>


                <script>
                    function refreshOutflow() {
                        let btn = document.getElementById('refreshOutflowBtn');
                        let icon = document.getElementById('refreshOutflowIcon');

                        // Ambil value dari input hidden
                        let IdTrRekonHd = document.getElementById('IdTrRekonHd').value;
                        let TglAwal_parse = document.getElementById('TglAwal_parse').value;
                        let TglAkhir_parse = document.getElementById('TglAkhir_parse').value;
                        let IdMsBank_view = document.getElementById('IdMsBank_view').value;
                        let KdCoaDetail_parse = document.getElementById('KdCoaDetail_parse').value;


                        let params = new URLSearchParams();
                        params.append('IdTrRekonHd', IdTrRekonHd);
                        params.append('TglAwal_parse', TglAwal_parse);
                        params.append('TglAkhir_parse', TglAkhir_parse);
                        params.append('IdMsBank_view', IdMsBank_view);
                        params.append('KdCoaDetail_parse', KdCoaDetail_parse);


                        icon.classList.add('fa-spin-pulse');
                        btn.disabled = true;

                        fetch('Pages/Finance/BankRekon/NewRecon/ArrangeStatementMissmatch.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded'
                                },
                                body: params.toString(),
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
                                icon.classList.remove('fa-spin-pulse');
                                btn.disabled = false;
                            });
                    }
                </script>
            </div>
        </div>
    </div>
</div>