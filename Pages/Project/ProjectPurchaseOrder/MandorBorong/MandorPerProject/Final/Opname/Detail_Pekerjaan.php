<?php session_start(); ?>
<div id='Detail_Pekerjaan_div'>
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
        $IdProjectDefault_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAdd']));
        $IdSpkUpahHdDefault_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHdDefault_FormAdd']));
        $TabWindowDefault_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormAdd']));
        $TglMulaiOpname = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMulaiOpname'])));
        $TglSelesaiOpname = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSelesaiOpname'])));

        $UpahMaxPayOff_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['UpahMaxPayOff_FormAdd']));

        //cek apa spk yang sama masih ada yang belum terpost
        $q100 = mysqli_query($koneksi, "SELECT
                                            IdOpnameUpahHd
                                        FROM
                                            tr_opname_upah_hd
                                        WHERE
                                            StatusOpnameUpahHd in('a','b') AND
                                            IdSpkUpahHd = '" . $IdSpkUpahHdDefault_FormAdd . "'
                                    ");
        $MasihAdaDataYangBelumDipost = mysqli_num_rows($q100);

        if ($MasihAdaDataYangBelumDipost == 0) {
            if ($TglMulaiOpname != '--' and $TglSelesaiOpname != '--') {
                if ($TglMulaiOpname < $TglSelesaiOpname) {
                    //mengambil detail pekerjaan default
                    $q1 = mysqli_query($koneksi, "SELECT
                                                        tr_spk_upah_dt.IdSpkUpahDt,
                                                        tr_spk_upah_dt.KdPekerjaan,
                                                        tr_spk_upah_dt.NmPekerjaan,
                                                        ms_item_satuan.NmMsItemSat,
                                                        tr_spk_upah_dt.Volume,
                                                        tr_spk_upah_group_dt.NmGroup,
                                                        tr_spk_upah_dt.UraianPekerjaan
                                                    FROM
                                                        tr_spk_upah_dt,
                                                        ms_item_satuan,
                                                        tr_spk_upah_group_dt
                                                    WHERE
                                                        tr_spk_upah_dt.IdSpkUpahHd = '" . $IdSpkUpahHdDefault_FormAdd . "' AND
                                                        tr_spk_upah_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                        tr_spk_upah_dt.StatusSpkUpahDt = 'b' AND
                                                        tr_spk_upah_group_dt.KdPekerjaan = tr_spk_upah_dt.KdPekerjaan
                                                    ORDER BY
                                                        tr_spk_upah_dt.KdPekerjaan ASC,
                                                        tr_spk_upah_dt.UrutanDalamGroup ASC
                                                    ");

    ?>
                    <div class="card border border-success">
                        <div class="card-body bg-black">
                            <table class="table table-bordered table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="align-middle">No</th>
                                        <th class="align-middle">Pekerjaan</th>
                                        <th colspan="2" class="text-center align-middle">Satuan</th>
                                        <th class="text-right">
                                            Surat<br>
                                            Perintah<br>
                                            Kerja
                                        </th>
                                        <th class="text-right">
                                            Sampai<br>
                                            Periode<br>
                                            Lalu
                                        </th>
                                        <th class="text-right" style="width: 15%;">
                                            Sampai<br>
                                            Hari<br>
                                            ini
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdSpkUpahDt = $data_q1['IdSpkUpahDt'];
                                        $KdPekerjaan = $data_q1['KdPekerjaan'];
                                        $NmPekerjaan = $data_q1['NmPekerjaan'];
                                        $NmMsItemSat = $data_q1['NmMsItemSat'];
                                        $NmGroup = $data_q1['NmGroup'];
                                        $UraianPekerjaan = $data_q1['UraianPekerjaan'];

                                        $VolSpk = $data_q1['Volume'];


                                        //$LastVol = 1;
                                        //mengambil last vol
                                        $q2 =  mysqli_query($koneksi, "SELECT
                                                                                            SUM(tr_opname_upah_dt.OpnameVolume) AS LastVol
                                                                                        FROM
                                                                                            tr_opname_upah_dt,
                                                                                            tr_spk_upah_dt
                                                                                        WHERE
                                                                                            tr_opname_upah_dt.IdSpkUpahDt = '" . $IdSpkUpahDt . "' AND
                                                                                            tr_opname_upah_dt.IdSpkUpahDt =  tr_spk_upah_dt.IdSpkUpahDt AND
                                                                                            tr_spk_upah_dt.IdSpkUpahHd = '" . $IdSpkUpahHdDefault_FormAdd . "'
                                                                                    ");
                                        $data_q2 = mysqli_fetch_array($q2);
                                        $LastVol_cek = round($data_q2['LastVol'], 15);
                                        //$LastVol_cek = $data_q2['LastVol'];

                                        //echo 'IdSpkUpahDt = '.$IdSpkUpahDt.'<br>';
                                        //echo 'LastVol_cek = '.$LastVol_cek.'<br>';


                                        if ($LastVol_cek) {
                                            $LastVol = $LastVol_cek;
                                            $LastProg = ($LastVol / $VolSpk) * 100;
                                        } else {
                                            $LastVol = 0;
                                            $LastProg = 0;
                                        }


                                        //$MaxVol = $VolSpk-$LastVol;
                                        $MaxVol = (($VolSpk * $UpahMaxPayOff_FormAdd) / 100) - $LastVol;
                                        //$MaxProg = 100-$LastProg;
                                        $MaxProg = $UpahMaxPayOff_FormAdd - $LastProg;





                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td>
                                                <quote class="text-warning"><?php echo strtoupper($NmGroup); ?></quote><br>
                                                <?php echo $NmPekerjaan; ?><br>
                                                <quote class="text-muted"><?php echo $UraianPekerjaan; ?></quote>
                                            </td>
                                            <td><?php echo $NmMsItemSat; ?></td>
                                            <td class="text-right">
                                                Progress<br><br>
                                                <quote class="text-success">Volume</quote>
                                            </td>
                                            <td class="text-right">
                                                100 %<br><br>
                                                <?php
                                                    //pembulatan last vol
                                                        if (strpos($VolSpk, ".") !== false) {
                                                            // Is float
                                                            $decimals_VolSpk = strlen($VolSpk) - (strpos($VolSpk, ".") + 1);
                                                        } else {
                                                            // Is integer == no decimals
                                                            $decimals_VolSpk = 0;
                                                        }
                                                
                                                ?>
                                                <!--<quote class="text-success"><?php //echo number_format($VolSpk, $decimals_VolSpk, ',', '.'); ?></quote>-->
                                                <input type="number" class="form-control text-right border-success form-control-sm" id='VolSpk_FormAdd-<?php echo $no; ?>' required value="<?php echo round($VolSpk,2); ?>"  readonly>
                                            </td>
                                            
                                            
                                            <td class="text-right">
                                                <?php echo $LastProg; ?> %<br><br>

                                                <!--<quote class="text-success"><?php echo number_format($LastVol, 2, ',', '.'); ?></quote>-->

                                                <?php
                                                //pembulatan last vol
                                                if (strpos($LastVol, ".") !== false) {
                                                    // Is float
                                                    $decimals = strlen($LastVol) - (strpos($LastVol, ".") + 1);
                                                } else {
                                                    // Is integer == no decimals
                                                    $decimals = 0;
                                                }

                                                //echo '<quote class="text-success">' . number_format($LastVol, $decimals, ',', '.') . '</quote>';

                                                ?>

                                                <input type="number" class="form-control text-right form-control-sm border-success" id='LastVol_FormAdd-<?php echo $no; ?>' required value="<?php echo round($LastVol,2); ?>"  readonly>
                                            </td>
                                            <td class="text-right">
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <div class="input-group input-group-sm mb-3">
                                                            <input type="number" class="form-control text-right" id='ProgOpname_FormAdd-<?php echo $no; ?>' required placeholder="Progress" onkeyup="kalkulator(<?php echo $no; ?>)">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <div class="form-group">
                                                            <input type="number" class='form-control form-control-sm text-right border border-success' id='VolOpname_FormAdd-<?php echo $no; ?>'>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                        </tr>
                                        <input type="number" class="form-control form-control-sm text-right" id='MaxVol_FormAdd-<?php echo $no; ?>' value="<?php echo number_format($MaxVol, 2, '.', ''); ?>" readonly hidden>
                                        <input type="number" id="IdSpkUpahDt_FormAdd-<?php echo $no; ?>" value="<?php echo $IdSpkUpahDt; ?>" hidden readonly>

                                    <?php
                                        $no++;
                                    }
                                    ?>

                                    <input type="number" id="JumlahData_FormAdd" value="<?php echo $no - 1; ?>" hidden readonly>

                                </tbody>
                            </table>
                        </div>
                    </div>
    <?php


                } else {
                    echo '<quote class="text-danger"><i class="fa-solid fa-triangle-exclamation"></i> Tanggal mulai tidak boleh lebih besar dari tanggal selesai.</quote>';
                }
            } else {
                echo '<quote class="text-danger"><i class="fa-solid fa-triangle-exclamation"></i> Silahkan isi tanggal periode pekerjaan dulu.</quote>';
            }
        } else {
            echo '<quote class="text-danger"><i class="fa-solid fa-triangle-exclamation"></i> Anda belum bisa menerbitkan Opname baru untuk SPK ini karena masih ada opname yang sedang diproses.</quote>';
        }
    } else {
        echo '';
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

    <!-- fungsi calculator subtotal -->
    <script>
        function kalkulator(no) {
            var ProgOpname_FormAdd = document.getElementById('ProgOpname_FormAdd-' + no).value;
            var VolSpk_FormAdd = document.getElementById('VolSpk_FormAdd-' + no).value;

            NewVolOpname = ((VolSpk_FormAdd * ProgOpname_FormAdd) / 100);
            NewVolOpname = NewVolOpname.toFixed(2);


            document.getElementById('VolOpname_FormAdd-' + no).value = NewVolOpname;
        }
    </script>






</div>