<?php session_start(); ?>
<div id='DetailPekerjaanPost-Id'>
    <?php
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    $IdProjectAccess = $_SESSION['IdProjectAccess'];
    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');


    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if ($NilaiValidasi == 1) {
        $IdSpkUpahHd_DefaultFormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormPostDetailPekerjaan']));
        $IdOpnameUpahHd_FormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormPostDetailPekerjaan']));

    ?>
        <table class="table table-striped table-hover table-sm" style="width: 100%;">
            <thead>
                <tr>
                    <th class="align-middle">No</th>
                    <th class="align-middle">Pekerjaan</th>
                    <th colspan="2" class="text-center align-middle">Unit</th>
                    <th class="text-right">
                        Surat<br>
                        Perintah<br>
                        Kerja
                    </th>
                    <th class="text-right">
                        Sampai<br>
                        Periode<br>
                        Akhir
                    </th>
                    <th class="text-right">
                        Opname<br>
                        Saat<br>
                        Ini
                    </th>
                    <th class="text-right">
                        Sampai<br>
                        Hari<br>
                        Ini
                    </th>
                    <th class="text-right align-middle">
                        Sisa
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php
                //mengambil data
                //Grandtotal
                $gt_spk = 0;
                $gt_last = 0;
                $gt_opname = 0;
                $gt_current = 0;
                $gt_sisa = 0;

                $no = 1;
                $q1 = mysqli_query($koneksi, "SELECT
                                                            tr_opname_upah_dt.IdOpnameUpahDt,
                                                            tr_spk_upah_dt.KdPekerjaan,
                                                            tr_spk_upah_dt.NmPekerjaan,
                                                            ms_item_satuan.NmMsItemSat,
                                                            tr_spk_upah_dt.Volume,
                                                            tr_spk_upah_dt.HargaSatuan,
                                                            tr_spk_upah_dt.IdSpkUpahDt,
                                                            tr_opname_upah_dt.OpnameVolume,
                                                            tr_spk_upah_hd.Retensi,
                                                            tr_spk_upah_dt.Subtotal AS SubtotalSpk,
                                                            tr_spk_upah_group_dt.NmGroup,
                                                            tr_spk_upah_dt.UraianPekerjaan
                                                        FROM
                                                            tr_opname_upah_dt,
                                                            tr_spk_upah_dt,
                                                            ms_item_satuan,
                                                            tr_spk_upah_hd,
                                                            tr_spk_upah_group_dt
                                                        WHERE
                                                            tr_opname_upah_dt.IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormPostDetailPekerjaan . "' AND
                                                            tr_spk_upah_dt.IdSpkUpahDt = tr_opname_upah_dt.IdSpkUpahDt AND
                                                            tr_spk_upah_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat  AND
                                                            tr_spk_upah_dt.StatusSpkUpahDt = 'b' AND
                                                            tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                            tr_spk_upah_group_dt.KdPekerjaan = tr_spk_upah_dt.KdPekerjaan
                                                        ORDER BY
                                                            tr_opname_upah_dt.IdOpnameUpahDt
                                                        ");

                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $IdOpnameUpahDt = $data_q1['IdOpnameUpahDt'];
                    $KdPekerjaan = $data_q1['KdPekerjaan'];
                    $NmPekerjaan = $data_q1['NmPekerjaan'];
                    $NmMsItemSat = $data_q1['NmMsItemSat'];
                    $VolSpk = $data_q1['Volume'];
                    $IdSpkUpahDt = $data_q1['IdSpkUpahDt'];
                    $VolOpname =  $data_q1['OpnameVolume'];
                    $HargaSatuan =  $data_q1['HargaSatuan'];
                    $NmGroup = $data_q1['NmGroup'];
                    $UraianPekerjaan = $data_q1['UraianPekerjaan'];

                    $SubtotalSpk = $data_q1['SubtotalSpk'];

                    //mengambil last vol
                    $q2 =  mysqli_query($koneksi, "SELECT
                                                            SUM(tr_opname_upah_dt.OpnameVolume) AS LastVol
                                                        FROM
                                                            tr_opname_upah_dt,
                                                            tr_spk_upah_dt
                                                        WHERE
                                                            tr_opname_upah_dt.IdSpkUpahDt = '" . $IdSpkUpahDt . "' AND
                                                            tr_opname_upah_dt.IdSpkUpahDt =  tr_spk_upah_dt.IdSpkUpahDt AND
                                                            tr_spk_upah_dt.IdSpkUpahHd = '" . $IdSpkUpahHd_DefaultFormPostDetailPekerjaan . "' AND
                                                            tr_opname_upah_dt.IdOpnameUpahHd != '" . $IdOpnameUpahHd_FormPostDetailPekerjaan . "'

                                                    ");
                    $data_q2 = mysqli_fetch_array($q2);
                    $LastVol_cek = $data_q2['LastVol'];

                    if ($LastVol_cek) {
                        $LastVol = $LastVol_cek;
                    } else {
                        $LastVol = 0;
                    }

                    $MaxVol = $VolSpk - $LastVol;

                    $VolSisa = $VolSpk - $LastVol - $VolOpname;
                    $SubtotalLast = ($LastVol * $HargaSatuan);
                    $SubtotalOpname = ($VolOpname * $HargaSatuan);
                    $SubtotalSisa = $SubtotalSpk -  $SubtotalLast - $SubtotalOpname;

                    //CURRENT
                    $CurrentVol = $LastVol + $VolOpname;
                    $CurrentSubtotal = $SubtotalLast + $SubtotalOpname;

                    //PROGFRESS
                    $ProgLast = ($LastVol / $VolSpk) * 100;
                    $ProgOpname = ($VolOpname / $VolSpk) * 100;
                    $ProgCurrent = ($CurrentVol / $VolSpk) * 100;
                    $ProgSisa = (100 - $ProgCurrent);

                    //HEADER
                    $Retensi = $data_q1['Retensi'];


                    $gt_spk = $gt_spk + $SubtotalSpk;
                    $gt_last = $gt_last + $SubtotalLast;
                    $gt_opname = $gt_opname + $SubtotalOpname;
                    $gt_current = $gt_current + $CurrentSubtotal;
                    $gt_sisa = $gt_sisa + $SubtotalSisa;




                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td>
                            <quote class="text-warning"><?php echo strtoupper($NmGroup); ?></quote><br>
                            <?php echo $NmPekerjaan; ?><br>
                            <quote class="text-muted"><?php echo $UraianPekerjaan; ?></quote>
                        </td>
                        <td class="text-right">
                            <?php echo $NmMsItemSat; ?><br>
                            <?php echo number_format($HargaSatuan, 2, ',', '.'); ?><br>

                        </td>
                        <td>
                            <quote class="text-lime">Volume</quote><br>
                            <quote class="text-warning">Subtotal</quote><br>
                            <quote>Progress</quote>
                        </td>
                        <td class="text-right">
                            <quote class="text-lime"><?php echo number_format($VolSpk, 2, ',', '.'); ?></quote><br>
                            <quote class="text-warning"><?php echo number_format($SubtotalSpk, 2, ',', '.'); ?></quote><br>
                            <quote>100%</quote>
                        </td>
                        <td class="text-right">
                            <quote class="text-lime"><?php echo number_format($LastVol, 2, ',', '.'); ?></quote><br>
                            <quote class="text-warning"><?php echo number_format($SubtotalLast, 2, ',', '.'); ?></quote><br>
                            <?php echo number_format($ProgLast, 2, ',', '.'); ?> %
                        </td>
                        <td class="text-right">
                            <quote class="text-lime"><?php echo number_format($VolOpname, 2, ',', '.'); ?></quote><br>
                            <quote class="text-warning"><?php echo number_format($SubtotalOpname, 2, ',', '.'); ?></quote><br>
                            <?php echo number_format($ProgOpname, 2, ',', '.'); ?> %
                        </td>
                        <td class="text-right">
                            <quote class="text-lime"><?php echo number_format($CurrentVol, 2, ',', '.'); ?></quote><br>
                            <quote class="text-warning"><?php echo number_format($CurrentSubtotal, 2, ',', '.'); ?></quote><br>
                            <?php echo number_format($ProgCurrent, 2, ',', '.'); ?> %
                        </td>
                        <td class="text-right">
                            <quote class="text-lime"><?php echo number_format($VolSisa, 2, ',', '.'); ?></quote><br>
                            <quote class="text-warning"><?php echo number_format($SubtotalSisa, 2, ',', '.'); ?></quote><br>
                            <?php echo number_format($ProgSisa, 2, ',', '.'); ?> %
                        </td>
                    </tr>
                <?php
                    $no++;
                }

                $gt_retensi_spk = (($Retensi * $gt_spk) / 100);
                $gt_TotalBesar_spk = $gt_spk - $gt_retensi_spk;

                $gt_retensi_last = (($Retensi * $gt_last) / 100);
                $gt_TotalBesar_last = $gt_last - $gt_retensi_last;

                $gt_retensi_opname = (($Retensi * $gt_opname) / 100);
                $gt_TotalBesar_opname = $gt_opname - $gt_retensi_opname;

                $gt_retensi_current = (($Retensi * $gt_current) / 100);
                $gt_TotalBesar_current = $gt_current - $gt_retensi_current;

                $gt_retensi_sisa =  $gt_retensi_spk - $gt_retensi_current;
                $gt_TotalBesar_sisa = $gt_sisa - $gt_retensi_sisa;





                ?>

            </tbody>

            <tfoot>
                <tr>
                    <th colspan="4" class="text-right">
                        Total<br>
                        <?php echo $Retensi; ?> % Retensi<br>
                        TOTAL BESAR
                    </th>
                    <th class="text-right">
                        <?php echo number_format($gt_spk, 2, ',', '.'); ?><br>
                        <?php echo number_format($gt_retensi_spk, 2, ',', '.'); ?><br>
                        <?php echo number_format($gt_TotalBesar_spk, 2, ',', '.'); ?>
                    </th>
                    <th class="text-right">
                        <?php echo number_format($gt_last, 2, ',', '.'); ?><br>
                        <?php echo number_format($gt_retensi_last, 2, ',', '.'); ?><br>
                        <?php echo number_format($gt_TotalBesar_last, 2, ',', '.'); ?>
                    </th>
                    <th class="text-right">
                        <?php echo number_format($gt_opname, 2, ',', '.'); ?><br>
                        <?php echo number_format($gt_retensi_opname, 2, ',', '.'); ?><br>
                        <?php echo number_format($gt_TotalBesar_opname, 2, ',', '.'); ?>
                    </th>
                    <th class="text-right">
                        <?php echo number_format($gt_current, 2, ',', '.'); ?><br>
                        <?php echo number_format($gt_retensi_current, 2, ',', '.'); ?><br>
                        <?php echo number_format($gt_TotalBesar_current, 2, ',', '.'); ?>
                    </th>
                    <th class="text-right">
                        <?php echo number_format($gt_sisa, 2, ',', '.'); ?><br>
                        <?php echo number_format($gt_retensi_sisa, 2, ',', '.'); ?><br>
                        <?php echo number_format($gt_TotalBesar_sisa, 2, ',', '.'); ?>
                    </th>
                </tr>
            </tfoot>




        </table>

        <input type="number" id="TotalOpname_FormPost" value="<?php echo $gt_opname; ?>" readonly hidden>
        <input type="number" id="SisaTagihan_FormPost" value="<?php echo $gt_TotalBesar_opname; ?>" readonly hidden>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormApprove" value="true" required>
                        <label class="form-check-label" for="CheckDulu_FormApprove">
                            <i class="fa-solid fa-triangle-exclamation"></i> CATATAN
                            <li> Saya sudah mengecek semua data yang akan saya proses.</li>
                            <li> Untuk kesalahan data inputan/posting/approve yang membutuhkan pembukaan database atau rollback database, maka akan masuk dalam waiting list pekerjaan IT Division dengan proses penyelesaian max 5(Lima) hari kerja</li>
                        </label>
                    </div>
                </div>
            </div>
        </div>


    <?php
    }
    ?>

    <!-- remove arrow @ input text -->
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</div>