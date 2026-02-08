<table id="TableRealisasi" class="table table-bordered table-hover" style="width: 100%;">
    <thead>
        <tr>
            <th>Progress Ke</th>
            <th>Document</th> 
            <th>Periode</th> 
            <th>Progress</th> 
            <th>Keterangan</th> 
            <th>Status</th> 
            <th>Action</th> 
        </tr>
    </thead>
    <tbody>
        <?php
            $no=1;
            $q1 = mysqli_query($koneksi,"SELECT
                                            IdTrRealisasiHd,
                                            TglRealisasiHd,
                                            IdTrPengajuanOwnerHd,
                                            IdProjectBqHd,
                                            TglAwal,
                                            TglAkhir,
                                            PersenStart,
                                            PersenCurrent,
                                            PersenEnd,
                                            StatusRealisasiHd
                                        FROM
                                            tr_project_realisasi_hd
                                        WHERE
                                            StatusRealisasiHd in('a','b','c','d') AND
                                            IdProject = '".$IdProjectDefault."' 
                                        ");
            while($data_q1 = mysqli_fetch_array($q1)){
                $IdTrRealisasiHd = $data_q1['IdTrRealisasiHd'];
                $TglRealisasiHd = $data_q1['TglRealisasiHd'];
                $IdTrPengajuanOwnerHd = $data_q1['IdTrPengajuanOwnerHd'];
                $IdProjectBqHd = $data_q1['IdProjectBqHd'];
                $TglAwal = $data_q1['TglAwal'];
                $TglAkhir = $data_q1['TglAkhir'];
                $PersenStart = $data_q1['PersenStart'];
                $PersenCurrent = $data_q1['PersenCurrent'];
                $PersenEnd = $data_q1['PersenEnd'];
                $StatusRealisasiHd = $data_q1['StatusRealisasiHd'];

                if($StatusRealisasiHd == 'a'){
                    $StatusRealisasiHd_kata = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Posting';
                }
                else if($StatusRealisasiHd == 'b'){
                    $StatusRealisasiHd_kata = '<i class="fa-solid fa-lock-open text-success"></i> Menunggu Approval';
                }
                else if($StatusRealisasiHd == 'c'){
                    $StatusRealisasiHd_kata = '<i class="fa-solid fa-lock text-danger"></i> Realisasi Locked';
                }
                else if($StatusRealisasiHd == 'd'){
                    $StatusRealisasiHd_kata = '<i class="fa-solid fa-lock text-danger"></i> Sedang diproses HO';
                }

                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td>
                            <div class="text-muted"><?php echo DateToIndo($TglRealisasiHd); ?></div>
                            <?php echo $IdTrRealisasiHd; ?>
                        </td>
                        <td><?php echo DateToIndo($TglAwal); ?><br>to<br><?php echo DateToIndo($TglAkhir); ?></td>
                        <td>
                            <div class="row">
                                <div class="col-sm">
                                    Start
                                </div>
                                <div class="col-sm text-right">
                                    : <?php echo number_format($PersenStart,4,',','.'); ?> %
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    Current
                                </div>
                                <div class="col-sm text-right">
                                    : <?php echo number_format($PersenCurrent,4,',','.'); ?> %
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    End
                                </div>
                                <div class="col-sm text-right">
                                    : <?php echo number_format($PersenEnd,4,',','.'); ?> %
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="row">
                                <div class="col-sm">
                                    Pengajuan
                                </div>
                                <div class="col-sm">
                                    : <?php echo $IdTrPengajuanOwnerHd; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    BoQ
                                </div>
                                <div class="col-sm">
                                    : <?php echo $IdProjectBqHd; ?>
                                </div>
                            </div>
                        </td>
                        <td><?php echo $StatusRealisasiHd_kata; ?></td>
                        <td>
                            <a href="media?page=c315&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdTrRealisasiHd.'&detail_3=4&detail_4='.$IdProjectBqHd); ?>" class="btn btn-info btn-xs">View</a>

                            <a href="media?page=c316&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdTrPengajuanOwnerHd.'&detail_3='.$IdProjectBqHd.'&detail_4='.$NmProject.'&detail_5=4&detail_6='.$IdTrRealisasiHd); ?>" class="btn btn-secondary btn-xs">Report</a>

                        </td>
                    </tr>
                <?php
                $no++;
            }
        ?>
    </tbody>
</table>

<!-- table properties -->
    <script>
        $(function() {
            $('#TableRealisasi').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script>