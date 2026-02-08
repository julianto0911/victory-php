<table id="Table-SpkList" class="table table-bordered table-hover" style="width: 100%;">
    <thead>
        <tr class="text-center">
            <th>No</th>
            <th>Document & Date</th>
            <th>Job Detail</th>
            <th>Spk Note</th>
            <th>Status</th>
            <th class="col-sm-1">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php

        $no = 1;
        $q1 = mysqli_query($koneksi, "SELECT
                                            tr_spk_upah_hd.IdSpkUpahHd,
                                            tr_spk_upah_hd.TglCreateSpkUpahHd,
                                            tr_spk_upah_hd.NmPekerjaan,
                                            tr_spk_upah_hd.IdMandor,
                                            ms_mandor.NmMandor,
                                            tr_spk_upah_hd.Retensi,
                                            tr_spk_upah_hd.TglMulai,
                                            tr_spk_upah_hd.TglSelesai,
                                            tr_spk_upah_hd.StatusSpkUpahHd,
                                            tr_spk_upah_hd.KetSpkUpahHd,
                                            tr_spk_upah_hd.DppSpk,
                                            tr_spk_upah_hd.JumlahPekerja,
                                            ms_jenis_pekerjaan.NmJenisPekerjaan
                                        FROM
                                            tr_spk_upah_hd,
                                            ms_mandor,
                                            ms_jenis_pekerjaan
                                        WHERE
                                            tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                            tr_spk_upah_hd.IdProject = '" . $IdProjectDefault . "' AND
                                            tr_spk_upah_hd.KdMsCoaProjectHd = '4' AND
                                            tr_spk_upah_hd.StatusSpkUpahHd in ('c','d','e','f','g','h','y')  AND
                                            tr_spk_upah_hd.IdJenisPekerjaan = ms_jenis_pekerjaan.IdJenisPekerjaan
                                        ORDER BY
                                        tr_spk_upah_hd.IdSpkUpahHd
                                    ");

        while ($data_q1 = mysqli_fetch_array($q1)) {
            $IdSpkUpahHd = $data_q1['IdSpkUpahHd'];
            $TglCreateSpkUpahHd = $data_q1['TglCreateSpkUpahHd'];
            $NmPekerjaan = $data_q1['NmPekerjaan'];
            $NmMandor = $data_q1['NmMandor'];
            $IdMandor = $data_q1['IdMandor'];
            $TglMulai = $data_q1['TglMulai'];
            $TglSelesai = $data_q1['TglSelesai'];
            $Retensi = $data_q1['Retensi'];
            $KetSpkUpahHd = $data_q1['KetSpkUpahHd'];
            $TotalSpk  = $data_q1['DppSpk'];
            $JumlahPekerja = $data_q1['JumlahPekerja'];

            $NmJenisPekerjaan = $data_q1['NmJenisPekerjaan'];


            $StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];


            if ($StatusSpkUpahHd == 'c') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock text-danger"></i>SPK Released';
            } else if ($StatusSpkUpahHd == 'd') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock text-danger"></i> Opname Running';
            } else if ($StatusSpkUpahHd == 'e') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock text-purple"></i>  Wait Close Approval';
            } else if ($StatusSpkUpahHd == 'f' or $StatusSpkUpahHd == 'g' or $StatusSpkUpahHd == 'h') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock-open text-success"></i>   Addendum On Progress';
            } else if ($StatusSpkUpahHd == 'y') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock text-danger"></i>  Cancelled ';
            }




            //mengambil total yang sudah diopname == status c
            $q2 = mysqli_query($koneksi, "SELECT
                                                    SUM(TotalOpname) AS TotalOpnameApproved,
                                                    CatatanHd
                                                FROM
                                                    tr_opname_upah_hd
                                                where
                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                    StatusOpnameUpahHd = 'c' 
                                                order by
                                                    TglDoc DESC
                                            ");
            $data_q2 = mysqli_fetch_array($q2);
            $TotalOpnameApproved  = $data_q2['TotalOpnameApproved'];


            $RasioProgress = ($TotalOpnameApproved / $TotalSpk) * 100;


            //echo 'RasioProgress = ' . $RasioProgress . '<br>';

        ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td>
                    <?php echo $IdSpkUpahHd; ?>
                    <br> <br>
                    <dl class="row">
                        <dt class="col-sm-4">Create</dt>
                        <dd class="col-sm-8"><?php echo datetoindo($TglCreateSpkUpahHd); ?></dd>
                        <dt class="col-sm-4">Start</dt>
                        <dd class="col-sm-8"><?php echo datetoindo($TglMulai); ?></dd>
                        <dt class="col-sm-4">Finish</dt>
                        <dd class="col-sm-8"><?php echo datetoindo($TglSelesai); ?></dd>
                    </dl>
                </td>
                <td>
                    <b><?php echo strtoupper($NmJenisPekerjaan); ?></b>
                    <quote class="text-muted"><?php echo $NmPekerjaan; ?></quote>
                    <br> <br>

                    <dl class="row">
                        <dt class="col-sm-4">Mandor</dt>
                        <dd class="col-sm-8"><?php echo $IdMandor . '-' . $NmMandor; ?></dd>
                        <dt class="col-sm-4">Est Pekerja</dt>
                        <dd class="col-sm-8"><?php echo number_format($JumlahPekerja, 0, ',', '.'); ?> Orang</dd>
                        <dt class="col-sm-4">Nilai Spk</dt>
                        <dd class="col-sm-8">Rp. <?php echo number_format($TotalSpk, 2, ',', '.'); ?></dd>
                        <dt class="col-sm-4">Retensi</dt>
                        <dd class="col-sm-8"><?php echo number_format($Retensi, 0, ',', '.'); ?> %</dd>
                    </dl>
                </td>
                <td><?php echo $KetSpkUpahHd; ?></td>
                <td>
                    <?php echo $StatusSpkUpahHd_table; ?>

                    <?php
                    if ($StatusSpkUpahHd == 'd') {
                    ?>
                        <br><br>
                        <!-- progress -->


                        <?php
                        //echo 'RasioProgress' . $RasioProgress;
                        if ($RasioProgress <= 100) {
                        ?>
                            <div class="progress-group">
                                <quote class='text-xs'>Progress</quote>
                                <span class="float-right"><b><?php echo number_format($RasioProgress, 2, ',', '.'); ?></b>/100%</span>
                                <div class="progress progress-sm">
                                    <div class="progress-bar progress-bar-striped bg-success" style="width: <?php echo $RasioProgress; ?>%"></div>
                                </div>
                            </div>
                        <?php
                        } else {
                            echo 'Retensi PayOut';
                        }
                        ?>

                    <?php
                    }
                    ?>
                </td>
                <td class="col-sm-1">
                    <?php
                    if (in_array('74_y', $ValidasiAccess) and $StatusSpkUpahHd_table != 'y') {
                    ?>
                        <a href="media?page=c268&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=Purchasing&detail_4=0'); ?>" class="btn btn-info btn-xs col-12" target="_blank">Monitoring</a>
                        <br><br>
                        <a onclick="location.href='media?page=c257&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=4&detail_4=' . $NmProject . '&detail_5=0'); ?>'" class="btn btn-warning btn-xs col-sm" target="_blank">Opname</a>

                    <?php
                    } else {
                    ?>
                        <a class="btn btn-info btn-xs col-12 disabled">Monitoring</a>
                        <br><br>
                        <a class="btn btn-warning btn-xs col-12 disabled">Opname</a>
                    <?php
                    }
                    ?>
                </td>
            </tr>



            <input type="text" id="IdSpkUpahHd_view-<?php echo $no; ?>" value="<?php echo $IdSpkUpahHd; ?>" hidden>
            <input type="text" id="NmPekerjaan_view-<?php echo $no; ?>" value="<?php echo $NmPekerjaan; ?>" hidden>
            <input type="text" id="NmMandor_view-<?php echo $no; ?>" value="<?php echo $NmMandor; ?>" hidden>
            <input type="text" id="IdMandor_view-<?php echo $no; ?>" value="<?php echo $IdMandor; ?>" hidden>

        <?php
            $no++;
        }
        ?>
    </tbody>
</table>

<!-- table properties -->
<script>
    $(function() {
        $('#Table-SpkList').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [4, "desc"],
        });
    });
</script>