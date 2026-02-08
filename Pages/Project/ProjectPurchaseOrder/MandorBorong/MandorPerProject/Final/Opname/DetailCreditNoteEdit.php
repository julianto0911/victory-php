<?php session_start(); ?>
<div id='DetailCreditNote_div'>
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
        $IdOpnameUpahHd_FormEditDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormEditDetailPekerjaan']));
        $IdSpkUpahHd_DefaultFormEditDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormEditDetailPekerjaan']));

        //mengambil data CN
        $q1 = mysqli_query($koneksi, "SELECT
                                        IdUpahCnDt,
                                        TglUpahCnDt,
                                        KetUpahCnDt,
                                        TotalUpahCnDt,
                                        FotoBuktiUpahCnDt,
                                        OpnamePotong,
                                        StatusUpahCnDt
                                    FROM
                                        tr_upah_cn_dt
                                    WHERE
                                        IdSpkUpahHd = '" . $IdSpkUpahHd_DefaultFormEditDetailPekerjaan . "' AND
                                        OpnamePotong = '" . $IdOpnameUpahHd_FormEditDetailPekerjaan . "' 
                                        OR
                                        StatusUpahCnDt = 'b' AND
                                        IdSpkUpahHd = '" . $IdSpkUpahHd_DefaultFormEditDetailPekerjaan . "'
                                    ");

    ?>

        <div class="card border border-warning">
            <div class="card-body">
                <table class="table table-striped table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Pilih</th>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $NoCnEdit = 1;
                        $GrandTotalCn = 0;
                        while ($data_q1 = mysqli_fetch_array($q1)) {
                            $IdUpahCnDt = $data_q1['IdUpahCnDt'];
                            $TglUpahCnDt = $data_q1['TglUpahCnDt'];
                            $KetUpahCnDt = $data_q1['KetUpahCnDt'];
                            $TotalUpahCnDt = $data_q1['TotalUpahCnDt'];
                            $FotoBuktiUpahCnDt = $data_q1['FotoBuktiUpahCnDt'];
                            $OpnamePotong = $data_q1['OpnamePotong'];
                            $StatusUpahCnDt = $data_q1['StatusUpahCnDt'];

                            $GrandTotalCn = $GrandTotalCn + $TotalUpahCnDt;

                        ?>

                            <tr>
                                <td>
                                    <?php
                                    if ($OpnamePotong == $IdOpnameUpahHd_FormEditDetailPekerjaan and $StatusUpahCnDt == 'c') {
                                    ?>
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input custom-control-input-warning" type="checkbox" id="Checklist-<?php echo $NoCnEdit; ?>" checked value='true'>
                                            <label for="Checklist-<?php echo $NoCnEdit; ?>" class="custom-control-label"></label>
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input custom-control-input-warning" type="checkbox" id="Checklist-<?php echo $NoCnEdit; ?>" value="true">
                                            <label for="Checklist-<?php echo $NoCnEdit; ?>" class="custom-control-label">
                                        </div>
                                    <?php
                                    }

                                    ?>

                                </td>
                                <td><?php echo $IdUpahCnDt; ?></td>
                                <td><?php echo datetoindo($TglUpahCnDt); ?></td>
                                <td><?php echo $KetUpahCnDt; ?></td>
                                <td class="text-right"><?php echo number_format($TotalUpahCnDt, 0, ',', '.'); ?></td>
                            </tr>
                            <input id="IdUpahCnDt_FormEdit-<?php echo $NoCnEdit; ?>" value="<?php echo $IdUpahCnDt; ?>" hidden>
                        <?php
                            $NoCnEdit++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <input type="number" id="JumlahDataCreditNote_FormEdit" value="<?php echo $NoCnEdit - 1; ?>" hidden>













    <?php
        /*
        echo 'IdOpnameUpahHd_FormEditDetailPekerjaan = '.$IdOpnameUpahHd_FormEditDetailPekerjaan.'<br>';
        echo 'IdSpkUpahHd_DefaultFormEditDetailPekerjaan = '.$IdSpkUpahHd_DefaultFormEditDetailPekerjaan.'<br>';
        */




    }
    ?>
</div>