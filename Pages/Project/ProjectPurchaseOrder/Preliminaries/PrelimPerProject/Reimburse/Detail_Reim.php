<?php session_start(); ?>
<div id='Detail_Reim_id'>
    <?php
    //session_start();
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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);


    if ($NilaiValidasi == 1) {
        $IdProjectDefault_FormReim = trim($_POST['IdProjectDefault_FormReim']);
        $KdMsCoaProjectHd_FormReim = trim($_POST['KdMsCoaProjectHd_FormReim']);

        //echo 'IdProjectDefault_FormReim = ' . $IdProjectDefault_FormReim . '<br>';
        //echo 'KdMsCoaProjectHd_FormReim = ' . $KdMsCoaProjectHd_FormReim . '<br>';

        //mengambil semua data tr_prelim yang status = f
        $q1 = mysqli_query($koneksi, "SELECT
                                            tr_prelim.IdPrelimTgl,
                                            tr_prelim.TglDoc,
                                            tr_prelim.TotalRupiahPengajuan
                                        FROM
                                            tr_prelim
                                        WHERE
                                            tr_prelim.IdProject = '" . $IdProjectDefault_FormReim . "' AND
                                            tr_prelim.StatusTrPrelim = 'f'
                                        ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 <= 0) {
            echo '<i class="fa-solid fa-triangle-exclamation text-danger"></i><quote class="text-danger"> Tidak ada prelim yang dapat di Reimburse!</quote>';
        } else {

    ?>
            <table class="table table-sm table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 5%;">Pilih</th>
                        <th>ID</th>
                        <th>Tgl Bayar</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $no = 1;
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdPrelimTgl = $data_q1['IdPrelimTgl'];
                        $TglDoc  = $data_q1['TglDoc'];
                        $TotalRupiahPengajuan  = $data_q1['TotalRupiahPengajuan'];

                    ?>
                        <tr>
                            <td>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="IdPrelimReqDt-<?php echo $no; ?>" checked value="<?php echo $IdPrelimTgl; ?>">
                                    <label for="IdPrelimReqDt-<?php echo $no; ?>" class="custom-control-label"></label>
                                </div>
                            </td>
                            <td><?php echo $IdPrelimTgl; ?></td>
                            <td><?php echo datetoindo($TglDoc); ?></td>
                            <td class="text-right">
                                <?php echo number_format($TotalRupiahPengajuan, 0, ',', '.'); ?>
                                <input type="number" value="<?php echo $TotalRupiahPengajuan; ?>" id="JumlahKeluar-<?php echo $no; ?>" hidden readonly>
                            </td>
                        </tr>



                    <?php
                        $no++;
                    }
                    ?>

                    <input type="number" value="<?php echo $no - 1; ?>" id="JumlahData" hidden readonly>

                </tbody>
            </table>
    <?php
        }
    } else {
        echo '';
    }
    ?>
</div>