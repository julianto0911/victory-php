<?php
ini_set('session.cookie_lifetime', 0);
session_start();
?>
<div id="DetailDelDiv">
    <?php
    //mengambil session login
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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormDel']));
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDel']));
    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));
    $IdTrTransfer = mysqli_real_escape_string($koneksi, trim($_POST['IdTrTransfer_FormDel']));
    $TransferType = mysqli_real_escape_string($koneksi, trim($_POST['TransferType_FormDel']));
    $IdTujuan = mysqli_real_escape_string($koneksi, trim($_POST['IdTujuan_FormDel']));
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormDel']));


    //echo '$IdEmployee = ' . $IdEmployee;

    if ($NilaiValidasi == 1) {
    ?>
        <div class="form-group row">
            <label for="DetailTrans" class="col-sm col-form-label text-muted">Transaction Detail</label>
            <div class="col-sm-9 text-center">
                <div class="card">
                    <div class="card-body border border-success">
                        <?php
                        //PINDAH CABANG
                        if ($TransferType == 1) {
                            $q12 = mysqli_query($koneksi, "SELECT
                                                                NmProject AS NmTujuan
                                                            FROM
                                                                tr_project
                                                            WHERE
                                                                IdProject = '" . $IdTujuan . "'
                                                            ");
                            $AsalKata = ' <span class="badge badge-danger text-sm">' . strtoupper($IdProjectDefault . ' - ' . $NmProjectDefault) . '</span> ';
                            $KetTengahKata = ' <span class="badge badge-dark text-sm">MUTASI CABANG</span> ';
                        }

                        $data_q12 = mysqli_fetch_assoc($q12);
                        $NmTujuan = $data_q12['NmTujuan'];
                        $TujuanKata = ' <span class="badge badge-success text-sm">' . strtoupper($IdTujuan . ' - ' . $NmTujuan) . '</span> ';




                        echo $AsalKata;
                        echo ' <i class="fa-solid fa-angles-right"></i> ';
                        echo $KetTengahKata;
                        echo ' <i class="fa-solid fa-angles-right"></i> ';
                        echo $TujuanKata;



                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group row">
            <label for="Detail" class="col-sm col-form-label text-muted">Employee Detail</label>
            <div class="col-sm-9">
                <div class="card">
                    <div class="card-body border border-warning">
                        <?php
                        //mengambil data detail
                        $q11 = mysqli_query($koneksi, "SELECT
                                                            sys_division.NmDivision,
                                                            sys_user_level.NmUserLevel,
                                                            ms_jobdesk_divisi.NmJobdeskDiv,
                                                            ms_duty.NmDuty,
                                                            payroll_ms_employee_job.FingerCode,
                                                            payroll_ms_employee_job.EquipCode
                                                        FROM
                                                            sys_division,
                                                            payroll_ms_employee_job,
                                                            sys_user_level,
                                                            ms_jobdesk_divisi,
                                                            ms_duty
                                                        WHERE
                                                            payroll_ms_employee_job.IdEmployee = '" . $IdEmployee . "' AND
                                                            payroll_ms_employee_job.IdDivision = sys_division.IdDivison AND
                                                            payroll_ms_employee_job.IdUserLevel = sys_user_level.IdUserLevel AND
                                                            payroll_ms_employee_job.IdJobdeskDiv = ms_jobdesk_divisi.IdJobdeskDiv AND
                                                            payroll_ms_employee_job.IdDuty = ms_duty.IdDuty 
                                                        ");

                        $data_q11 = mysqli_fetch_assoc($q11);
                        $NmDivision = $data_q11['NmDivision'];
                        $NmUserLevel = $data_q11['NmUserLevel'];
                        $NmJobdeskDiv = $data_q11['NmJobdeskDiv'];
                        $NmDuty = $data_q11['NmDuty'];
                        $FingerCode = $data_q11['FingerCode'];
                        $EquipCode = $data_q11['EquipCode'];
                        
                        
                        $q15 = mysqli_query($koneksi,"SELECT
                                                            tr_transaksi_upload.NmFile AS FotoKtp,
                                                            tr_transaksi_upload.FileLokasi AS LokasiFotoKtp
                                                        FROM
                                                            tr_transaksi_upload
                                                        WHERE
                                                            tr_transaksi_upload.DocNumber = '$IdEmployee' AND
                                                            tr_transaksi_upload.TypeTransaksi = 'EMP' AND
                                                            tr_transaksi_upload.IdMsDoc = '30'
                                                    ");
                        $data_q15 = mysqli_fetch_assoc($q15);
                        $FotoKtp = $data_q15['FotoKtp'];
                        $LokasiFotoKtp = $data_q15['LokasiFotoKtp'];

                        $fileType = pathinfo($FotoKtp, PATHINFO_EXTENSION);

                        if ($fileType == 'pdf' or $fileType == 'PDF') {
                        ?>
                            <embed type="application/pdf" src="<?php echo $LokasiFotoKtp; ?>/<?php echo $FotoKtp; ?>" class="col-sm" height="400px"></embed>
                        <?php
                        } else {
                        ?>
                            <img src="<?php echo $LokasiFotoKtp . '/' . $FotoKtp; ?>" class="img-fluid mb-2" alt="<?php echo $FotoKtp; ?>" />
                        <?php
                        }
                        ?>
                        
                        
                        <li>Division : <?php echo $NmDivision; ?></li>
                        <li>Position : <?php echo $NmUserLevel; ?></li>
                        <li>Department : <?php echo $NmJobdeskDiv; ?></li>
                        <li>Duty : <?php echo $NmDuty; ?></li>
                        <li>Finger Code : <?php echo $FingerCode; ?></li>
                        <li>Equipment Code : <?php echo $EquipCode; ?></li>
                    </div>
                </div>

            </div>
        </div>
    <?php
    }
    ?>
</div>