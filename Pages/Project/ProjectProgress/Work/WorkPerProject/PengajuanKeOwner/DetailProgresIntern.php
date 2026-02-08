<?php session_start(); ?>
<div id="DetailProgresIntern-div">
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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 

    if($NilaiValidasi == 1){
        $IdProject_FormAddPengajuanOwner = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddPengajuanOwner'])); 

        $no = 1;
        $q1 = mysqli_query($koneksi,"SELECT 
                                        IdTrPengajuanHd,
                                        TglAwalPengajuanHd,
                                        TglAkhirPengajuanHd,
                                        TotalBobotBq,
                                        BobotStart,
                                        PersenStart,
                                        BobotCurrent,
                                        PersenCurrent,
                                        BobotEnd,
                                        PersenEnd
                                    FROM
                                        tr_project_progress_pengajuan_hd
                                    WHERE
                                        IdProject = '".$IdProject_FormAddPengajuanOwner."' AND
                                        StatusPengajuanHd = 'c'
                                    ");

            ?>
                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="text-center">PILIH</th>
                            <th>DOCUMENT</th>
                            <th>PERIODE</th>
                            <th class="text-center">START</th>
                            <th class="text-center">CURRENT</th>
                            <th class="text-center">END</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            while($data_q1 = mysqli_fetch_array($q1)){
                                $IdTrPengajuanHd = $data_q1['IdTrPengajuanHd'];
                                $TglAwalPengajuanHd = $data_q1['TglAwalPengajuanHd'];
                                $TglAkhirPengajuanHd = $data_q1['TglAkhirPengajuanHd'];

                                $TotalBobotBq = $data_q1['TotalBobotBq'];

                                $BobotStart = $data_q1['BobotStart'];
                                $PersenStart = $data_q1['PersenStart'];

                                $BobotCurrent = $data_q1['BobotCurrent'];
                                $PersenCurrent = $data_q1['PersenCurrent'];

                                $BobotEnd = $data_q1['BobotEnd'];
                                $PersenEnd = $data_q1['PersenEnd'];

                                ?>
                                    <tr>
                                        <td class="text-center align-middle">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input custom-control-input-info" type="checkbox" id="IdTrPengajuanHd_FormAddPengajuanOwner-<?php echo $no; ?>" checked value="<?php echo $IdTrPengajuanHd; ?>">
                                                <label for="IdTrPengajuanHd_FormAddPengajuanOwner-<?php echo $no; ?>" class="custom-control-label"></label>
                                            </div>
                                        </td>
                                        <td class="align-middle"><?php echo $IdTrPengajuanHd; ?></td>
                                        <td class="align-middle">
                                            <?php echo datetoindo($TglAwalPengajuanHd).' - '.datetoindo($TglAkhirPengajuanHd); ?>
                                        </td>
                                        <td class="text-right">
                                            <quote class="text-muted"><?php echo $BobotStart; ?></quote><br>
                                            <?php echo $PersenStart; ?> %
                                        </td>
                                        <td class="text-right">
                                            <quote class="text-muted"><?php echo $BobotCurrent; ?></quote><br>
                                            <?php echo $PersenCurrent; ?> %
                                        </td>
                                        <td class="text-right">
                                            <quote class="text-muted"><?php echo $BobotEnd; ?></quote><br>
                                            <?php echo $PersenEnd; ?> %
                                        </td>
                                    </tr>
                                <?php
                                $no++;
                            }
                        ?>

                    </tbody>
                </table>

                <input type="number" id="JumlahDataProgressIntern_FormAddPengajuanOwner" value="<?php echo $no-1; ?>" hidden>
                <input type="number" id="TotalBobotBq_FormAddPengajuanOwner" value="<?php echo $TotalBobotBq; ?>" hidden>
            <?php
    }
?>
</div>

