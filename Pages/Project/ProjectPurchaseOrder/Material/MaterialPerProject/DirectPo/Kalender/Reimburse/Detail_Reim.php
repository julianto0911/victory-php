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

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if ($NilaiValidasi == 1) {
        $IdProjectDefault_FormReim = trim($_POST['IdProjectDefault_FormReim']);

        //echo 'IdProjectDefault_FormReim = ' . $IdProjectDefault_FormReim . '<br>';

        //mengambil semua data tr_dpo_1 yang status = d
        $q1 = mysqli_query($koneksi, "SELECT
                                            tr_dpo_1.IdDpo1,
                                            tr_dpo_1.TglDpo1,
                                            tr_dpo_1.Total
                                        FROM
                                            tr_dpo_1
                                        WHERE
                                            tr_dpo_1.IdProject = '" . $IdProjectDefault_FormReim . "' AND
                                            tr_dpo_1.StatusDpo1 = 'd'
                                        ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 <= 0) {
            echo '<i class="fa-solid fa-triangle-exclamation text-danger"></i><quote class="text-danger"> Tidak ada PO yang dapat di Reimburse!</quote>';
        } else {

    ?>
            <table class="table table-sm table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 5%;">Pilih</th>
                        <th>ID</th>
                        <th>Tgl Po</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $no = 1;
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdPrelimTgl = $data_q1['IdDpo1'];
                        $TglDoc  = $data_q1['TglDpo1'];
                        $TotalRupiahPengajuan  = $data_q1['Total'];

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