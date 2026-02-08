<?php
    $TglSekarang = date('Y-m-d');

    //mengambil pencapaian kumulatif dan targetnya
    $q2 = mysqli_query($koneksi,"SELECT
                                    tr_project_sch_dt.RencanaKumulatif AS TargetKumulatif,
                                    tr_project_sch_dt.TglSchDt AS TanggalTargetKumulatif
                                FROM
                                    tr_project_sch_dt,
                                    tr_project_sch_hd
                                WHERE
                                    tr_project_sch_hd.IdSchHd = tr_project_sch_dt.IdSchHd AND
                                    tr_project_sch_hd.IdProject = '".$IdProjectDefault."' AND
                                    tr_project_sch_hd.StatusProjectSchHd = 'c' AND
                                    tr_project_sch_dt.TglSchDt <= '".$TglSekarang."'
                                ORDER BY
                                    tr_project_sch_dt.TglSchDt desc
                                ");
    $data_q2 = mysqli_fetch_array($q2);
    $TargetKumulatif = $data_q2['TargetKumulatif'];
    $TanggalTargetKumulatif = $data_q2['TanggalTargetKumulatif'];


    //CHART
        //target
            $q9 = mysqli_query($koneksi,"SELECT
                                            tr_project_sch_dt.IdSchDt,
                                            tr_project_sch_dt.TglSchDt AS TglProgress,
                                            tr_project_sch_dt.RencanaKumulatif AS TargetProgress
                                        FROM
                                            tr_project_sch_dt,
                                            tr_project_sch_hd
                                        WHERE
                                            tr_project_sch_dt.IdSchHd  = tr_project_sch_hd.IdSchHd AND
                                            tr_project_sch_hd.IdProject = '".$IdProjectDefault."' 



                                        ");
            while($data_q9 = mysqli_fetch_array($q9)){
                    $TglProgress_1 = $data_q9['TglProgress'];
                    $IdSchDt = $data_q9['IdSchDt'];

                    $TglProgress[] = datetoindo($data_q9['TglProgress']);
                    $TargetProgress[] = $data_q9['TargetProgress'];


                    //INTERN
                        $q11 = mysqli_query($koneksi,"SELECT
                                                            PersenEnd AS PersenEnd_Intern,
                                                            TglAkhirPengajuanHd AS TglAkhir_Intern
                                                        FROM
                                                            tr_project_progress_pengajuan_hd
                                                        WHERE
                                                            IdSchDt = '".$IdSchDt."' AND
                                                            StatusPengajuanHd in('d','c')
                                                    ");
                        $data_q11 = mysqli_fetch_array($q11);
                        $PersenEnd_Intern[] = $data_q11['PersenEnd_Intern'];

                        $TglAkhir_Intern = $data_q11['TglAkhir_Intern'];

                    //PENGAJUAN OWNER
                        $q12 = mysqli_query($koneksi,"SELECT
                                                            PersenEnd AS PersenEnd_Owner
                                                        FROM
                                                            tr_project_pengajuanowner_hd
                                                        WHERE
                                                            TglAkhir = '".$TglProgress_1."' AND
                                                            StatusPengajuanHd in('d','c') AND
                                                            IdProject = '".$IdProjectDefault."' 
                                                    ");
                        $data_q12 = mysqli_fetch_array($q12);

                        $PersenEnd_Owner_1 = $data_q12['PersenEnd_Owner'];

                        if($PersenEnd_Owner_1 != ''){
                            $PersenEnd_Owner[] = $data_q12['PersenEnd_Owner'];
                        }
                        else {
                            //ambul nilai sebelumbya
                            $q12_sebelum = mysqli_query($koneksi,"SELECT
                                                                        PersenEnd AS PersenEnd_Owner_Sebelum
                                                                    FROM
                                                                        tr_project_pengajuanowner_hd
                                                                    WHERE
                                                                        TglAkhir < '".$TglProgress_1."' AND
                                                                        StatusPengajuanHd = 'd' AND
                                                                        PersenEnd > 0 AND
                                                                        IdProject = '".$IdProjectDefault."'
                                                                    ORDER BY
                                                                        TglAkhir desc
                                                                    LIMIT 1
                                                                ");
                            $data_q12_sebelum = mysqli_fetch_array($q12_sebelum);

                            $PersenEnd_Owner_Sebelum = $data_q12_sebelum['PersenEnd_Owner_Sebelum'];

                            if($TglAkhir_Intern != ''){
                                $PersenEnd_Owner[] = $PersenEnd_Owner_Sebelum;
                            }
                            else{
                                $PersenEnd_Owner[] = 's';
                            }

                        }


                    //REALISASI
                        $q10 = mysqli_query($koneksi,"SELECT
                                                            PersenEnd AS PersenEnd_Realisasi
                                                        FROM
                                                            tr_project_realisasi_hd
                                                        WHERE
                                                            TglAkhir = '".$TglProgress_1."' AND
                                                            StatusRealisasiHd in ('c','d','e') AND
                                                            IdProject = '".$IdProjectDefault."'
                                                    ");
                        $data_q10 = mysqli_fetch_array($q10);
                        $PersenEnd_Realisasi_1 = $data_q10['PersenEnd_Realisasi'];
                        

                        if($PersenEnd_Realisasi_1 != ''){
                            $PersenEnd_Realisasi[] = $data_q10['PersenEnd_Realisasi'];
                        }
                        else {
                            
                            $q10_sebelum = mysqli_query($koneksi,"SELECT
                                                                        PersenEnd AS PersenEnd_Realisasi_sebelum
                                                                    FROM
                                                                        tr_project_realisasi_hd
                                                                    WHERE
                                                                        TglAkhir < '".$TglProgress_1."' AND
                                                                        StatusRealisasiHd = 'd' AND
                                                                        PersenEnd > 0 AND
                                                                        IdProject = '".$IdProjectDefault."'
                                                                    ORDER BY
                                                                        TglAkhir desc
                                                                    LIMIT 1
                                                                ");
                            
                            $data_q10_sebelum = mysqli_fetch_array($q10_sebelum);

                            $PersenEnd_Realisasi_sebelum = $data_q10_sebelum['PersenEnd_Realisasi_sebelum'];

                            if($TglAkhir_Intern != ''){
                                $PersenEnd_Realisasi[] = $PersenEnd_Realisasi_sebelum;
                            }
                            else{
                                $PersenEnd_Realisasi[] = 's';
                            }
                            

                        }
            }
?>


<div class="row">
    <div class="col-sm-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">SCHEDULE</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php
                        $no = 1;
                        //MENGAMBIL SCHEDULE PYOYEK
                        $q1 = mysqli_query($koneksi,"SELECT
                                                            tr_project_sch_dt.TglSchDt,
                                                            tr_project_sch_dt.RencanaKumulatif,
                                                            tr_project_sch_dt.IdSchDt
                                                        FROM
                                                            tr_project_sch_dt,
                                                            tr_project_sch_hd
                                                        WHERE
                                                            tr_project_sch_hd.IdSchHd = tr_project_sch_dt.IdSchHd AND
                                                            tr_project_sch_hd.IdProject = '".$IdProjectDefault."' AND
                                                            tr_project_sch_hd.StatusProjectSchHd = 'c'
                                                    ");
                        while($data_q1 = mysqli_fetch_array($q1)){
                            $TglSchDt = $data_q1['TglSchDt'];
                            $RencanaKumulatif = $data_q1['RencanaKumulatif']; //target

                            $IdSchDt  = $data_q1['IdSchDt'];
                            
                            if($TglSchDt < $TglSekarang){
                                $ClassTanggal = "bg-secondary";
                            }
                            else {
                                $ClassTanggal = "bg-info";
                            }

                            //mengambil tanggal opname sebelumnbya
                            $q3 = mysqli_query($koneksi,"SELECT
                                                            tr_project_sch_dt.TglSchDt AS TglAwalOpnameCek
                                                        FROM
                                                            tr_project_sch_dt,
                                                            tr_project_sch_hd
                                                        WHERE
                                                            tr_project_sch_hd.IdSchHd = tr_project_sch_dt.IdSchHd AND
                                                            tr_project_sch_hd.IdProject = '".$IdProjectDefault."' AND
                                                            tr_project_sch_hd.StatusProjectSchHd = 'c' AND
                                                            tr_project_sch_dt.TglSchDt < '".$TglSchDt."'
                                                        ORDER BY
                                                            tr_project_sch_dt.TglSchDt desc
                                                        ");

                            $data_q3 = mysqli_fetch_array($q3);
                            $TglAwalOpnameCek1 = $data_q3['TglAwalOpnameCek'];
                            

                            if($TglAwalOpnameCek1 == ''){
                                $TglAwalOpnameCek = date('Y-m-d', strtotime("-1 days", strtotime($TglSchDt)));;
                            }
                            else {
                                $TglAwalOpnameCek = $TglAwalOpnameCek1;
                            }

                            $TglAwalOpname = date('Y-m-d', strtotime("1 days", strtotime($TglAwalOpnameCek)));


                            //MENGAMBIL PERSEN PROGRESS INTERN 
                                $q5 = mysqli_query($koneksi,"SELECT
                                                                PersenEnd AS PersenInternProgress
                                                            FROM
                                                                tr_project_progress_pengajuan_hd
                                                            WHERE
                                                                IdProject = '".$IdProjectDefault."' AND
                                                                IdSchDt = '".$IdSchDt."' AND
                                                                StatusPengajuanHd in('c','d')
                                                            ");
                                $data_q5 = mysqli_fetch_assoc($q5);
                                $PersenInternProgress_Cek = $data_q5['PersenInternProgress'];

                                if($PersenInternProgress_Cek == ''){
                                    $PersenInternProgress = '<quote class="text-danger">Not Available</quote>';
                                }
                                else{
                                    $PersenInternProgress = number_format($PersenInternProgress_Cek,4,',','.').' %';
                                }

                            //MEGAMBIL PENGAJUAN
                                $q6 = mysqli_query($koneksi,"SELECT
                                                                PersenEnd AS PersenPengajuan
                                                            FROM
                                                                tr_project_pengajuanowner_hd
                                                            WHERE
                                                                IdProject = '".$IdProjectDefault."' AND
                                                                TglAkhir = '".$TglSchDt."' AND
                                                                StatusPengajuanHd in ('c','d')
                                                            ");
                                $data_q6 = mysqli_fetch_assoc($q6);
                                $PersenPengajuan_cek = $data_q6['PersenPengajuan'];

                                if($PersenPengajuan_cek == ''){
                                    $PersenPengajuan = '<quote class="text-danger">Not Available</quote>';
                                }
                                else{
                                    $PersenPengajuan = number_format($PersenPengajuan_cek,4,',','.').' %';
                                }

                            //MEGAMBIL REALISASI
                                $q7 = mysqli_query($koneksi,"SELECT
                                                                PersenEnd AS PersenRealisasi
                                                            FROM
                                                                tr_project_realisasi_hd
                                                            WHERE
                                                                IdProject = '".$IdProjectDefault."' AND
                                                                TglAkhir = '".$TglSchDt."' AND
                                                                StatusRealisasiHd in ('c','d','e')
                                                            ");
                                $data_q7 = mysqli_fetch_assoc($q7);
                                $PersenRealisasi_cek = $data_q7['PersenRealisasi'];

                                if($PersenRealisasi_cek == ''){
                                    $PersenRealisasi = '<quote class="text-danger">Not Available</quote>';
                                }
                                else{
                                    $PersenRealisasi = number_format($PersenRealisasi_cek,4,',','.').' %';
                                }



                            

                            ?>
                                <div class="time-label">
                                    <span class="col-5 <?php echo $ClassTanggal; ?>">
                                        <?php echo datetoindo($TglSchDt); ?>
                                    </span>

                                    <?php
                                        //cek sudah ada di pengajuan belum
                                        $q4 = mysqli_query($koneksi,"SELECT
                                                                            IdTrPengajuanHd
                                                                        FROM
                                                                            tr_project_progress_pengajuan_hd
                                                                        WHERE
                                                                            IdProject = '".$IdProjectDefault."' AND
                                                                            IdSchDt = '".$IdSchDt."'
                                                                    ");

                                        $ada_q4 = mysqli_num_rows($q4);


                                        if($ada_q4 <= 0){
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_AddWorkPerProject" onclick="AddPengajuanTimeline(<?php echo $no; ?>);" class="btn bg-gradient-warning btn-xs col-3 float-right"><i class="fa-solid fa-plus"></i> Progress</a>
                                            <?php
                                        }
                                        
                                    ?>


                                 
                                </div>
                                

                                <div>
                                    <i class="fas fa-1 bg-danger"></i>
                                        <div class="timeline-item">
                                            <h3 class="timeline-header">TARGET</h3>

                                            <div class="timeline-body">
                                                <h5><small class="text-muted">Kumulatif &nbsp; </small><?php echo number_format($RencanaKumulatif,4,',','.'); ?> % </h5>
                                            </div>
                                        </div>
                                </div>

                                <div>
                                    <i class="fas fa-2 bg-warning"></i>
                                        <div class="timeline-item">
                                            <h3 class="timeline-header no-border">INTERN PROGRESS</h3>

                                            <div class="timeline-body">
                                                <h5><small class="text-muted">Kumulatif &nbsp; </small><?php echo $PersenInternProgress; ?></h5>
                                            </div>
                                        </div>
                                </div>

                                <div>
                                    <i class="fas fa-3 bg-orange"></i>
                                        <div class="timeline-item">
                                            <h3 class="timeline-header no-border">PENGAJUAN</h3>

                                            <div class="timeline-body">
                                                <h5><small class="text-muted">Kumulatif &nbsp; </small><?php echo $PersenPengajuan; ?></h5>
                                            </div>
                                        </div>
                                </div>

                                <div>
                                    <i class="fas fa-4 bg-success"></i>
                                        <div class="timeline-item">
                                            <h3 class="timeline-header no-border">REALISASI</h3>

                                            <div class="timeline-body">
                                                <h5><small class="text-muted">Kumulatif &nbsp; </small><?php echo $PersenRealisasi; ?></h5>
                                            </div>
                                        </div>
                                </div>

                                <input type="text" id="TglAwalProgress_viewTl-<?php echo $no; ?>" value="<?php echo DatePendek($TglAwalOpname); ?>" hidden>
                                <input type="text" id="TglAkhirProgress_viewTl-<?php echo $no; ?>" value="<?php echo DatePendek($TglSchDt); ?>" hidden>
                                <input type="text" id="IdSchDt_viewTl-<?php echo $no; ?>" value="<?php echo $IdSchDt; ?>" hidden>
                            <?php
                            $no++;
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-8">
        <!-- LINE CHART -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">GRAPH</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="chart">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>
    </div>

</div>



<!-- ADD Draft button -->
    <script>
        function AddPengajuanTimeline(no) {
            $("#PesanError_AddWorkPerProject, #Loading_AddWorkPerProject, #BtnReset_AddWorkPerProject").hide();
            $("#ModalTitle_AddWorkPerProject").html("Add New Progress");
                            
            var IdProjectDefault = $("#IdProjectDefault").val(); //default
            $("#IdProject_FormAdd").val(IdProjectDefault).attr("readonly","readonly");

            var TglAwalProgress_viewTl = $("#TglAwalProgress_viewTl-" + no).val();
            $("#TglAwalProgress_FormAdd").val(TglAwalProgress_viewTl).attr("readonly","readonly");

            var TglAkhirProgress_viewTl = $("#TglAkhirProgress_viewTl-" + no).val(); 
            $("#TglAkhirProgress_FormAdd").val(TglAkhirProgress_viewTl).attr("readonly","readonly");

            var IdSchDt_viewTl = $("#IdSchDt_viewTl-" + no).val(); 
            $("#IdSchDt_FormAdd").val(IdSchDt_viewTl).attr("readonly","readonly");

            $('#KetPengajuanHd_FormAdd').summernote('reset');

        }
    </script>

<!-- CHART -->
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/chart.js/Chart.min.js"></script>
    <script>
        // === include 'setup' then 'config' above ===
            const labels = <?php echo json_encode($TglProgress) ?>;
            const data = {
                labels: labels,
                datasets: [
                    {
                        label: 'Target',
                        data: <?php echo json_encode($TargetProgress) ?>,
                        backgroundColor: '#dc3545',
                        borderColor: '#dc3545',
                        borderWidth: 1,
                        fill: false
                    },
                    {
                        label: 'Intern Progress',
                        data: <?php echo json_encode($PersenEnd_Intern) ?>,
                        backgroundColor: '#f0ad4e',
                        borderColor: '#f0ad4e',
                        borderWidth: 1,
                        fill: false
                    },
                    {
                        label: 'Pengajuan',
                        data: <?php echo json_encode($PersenEnd_Owner) ?>,
                        backgroundColor: '#ff6347',
                        borderColor: '#ff6347',
                        borderWidth: 1,
                        fill: false
                    },
                    {
                        label: 'Realisasi',
                        data: <?php echo json_encode($PersenEnd_Realisasi) ?>,
                        backgroundColor: '#5cb85c',
                        borderColor: '#5cb85c',
                        borderWidth: 1,
                        fill: false
                    },
                        
                ]
            };

            const config = {
                type: 'line',
                data: data,
                options: {
                    scales: {
                        y: {
                            beginAtZero: false
                        }
                    },
                    legend: {
                        labels: {
                            fontColor: "white",
                            fontSize: 12
                        }
                    },
                    scales: {
                        yAxes: [{
                            ticks: {
                                fontColor: "white",
                                fontSize: 12,
                                beginAtZero: true
                            }
                        }],
                        xAxes: [{
                            ticks: {
                                fontColor: "white",
                                fontSize: 10,
                                beginAtZero: true
                            }
                        }]
                    }
                },
            };

            var myChart = new Chart(
                document.getElementById('myChart'),
                config
            );
    </script>
