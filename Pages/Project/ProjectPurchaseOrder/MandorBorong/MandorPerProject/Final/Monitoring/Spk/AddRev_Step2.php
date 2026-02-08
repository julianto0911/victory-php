<?php
session_start();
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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$NilaiValidasi2 = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi2']));

if ($NilaiValidasi2 == 1) {
    $NilaiValidasi2 = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi2']));
    $JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData']));
    $IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd']));
    $TotalDppNew = mysqli_real_escape_string($koneksi, trim($_POST['Gt_SubtotalNew']));
    $TotalDppLama  = mysqli_real_escape_string($koneksi, trim($_POST['TotalDppLama']));
    $TotalDppRevisi = $TotalDppNew - $TotalDppLama; //minus bearti revisi kurang


    $totalPrice  = mysqli_real_escape_string($koneksi, trim($_POST['totalPrice']));
    $price  = mysqli_real_escape_string($koneksi, trim($_POST['price']));
    $qty  = mysqli_real_escape_string($koneksi, trim($_POST['qty']));

    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['PakaiRap']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd']));
    $KdMsCoaProjectDt = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt']));
    $NmMsCoaProjectDt = mysqli_real_escape_string($koneksi, trim($_POST['NmMsCoaProjectDt']));

    $Gt_Op  = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Op']));

    //echo 'Gt_Op = ' . $Gt_Op . '<br>';
    //echo 'KdMsCoaProjectDt = ' . $KdMsCoaProjectDt . '<br>';

    //cek dpp cop yang sudah ada tr_subkon_payment
    $q21 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_upah_payment.DppTagihan) AS TotalDppCop
                                    FROM
                                        tr_upah_payment
                                    WHERE
                                        tr_upah_payment.IdSpkUpahHd = '" . $IdSpkSubkonHd . "' AND
                                        tr_upah_payment.TipePembayaran != 3
                                    ");
    $data_q21 = mysqli_fetch_assoc($q21);
    $TotalDppCop = $data_q21['TotalDppCop'];

    //echo 'TotalDppCop = ' . $TotalDppCop . '<br>';
    //echo 'TotalDppNew = ' . $TotalDppNew . '<br>';

    if ($TotalDppCop > $TotalDppNew) {
        // total cop lebih besar dari 
        $LanjutCop = 'NotOke';
        $CekCopKata = '<span class="badge badge-danger text-sm col-1"> <i class="fa-solid fa-xmark"></i> FAILED </span> Total DPP COP yang sudah dibayar Rp. ' . number_format($TotalDppCop, 2, ',', '.') . '. Total DPP SPK baru harus lebih besar atau sama dengan COP yang sudah dibayarkan.';
    } else {
        $CekCopKata = '<span class="badge badge-success text-sm col-1"> <i class="fa-solid fa-check"></i> PASSED </span> Total DPP COP  yang sudah dibayar Rp. ' . number_format($TotalDppCop, 2, ',', '.') . '. Total DPP SPK baru sudah lebih besar atau sama dengan total COP yang sudah dibayarkan.';
        $LanjutCop = 'Oke';
    }

    //CEK RAP
    if ($PakaiRap == 'n') {
        $LanjutBudget = 'Oke';
        $CekBudgetKata = ' <span class="badge badge-success text-sm col-1"> <i class="fa-solid fa-check"></i> PASSED </span> Project ini tidak dibatasi budget.';
    } else {
        //mengambil budget total rap
        $q22 = mysqli_query($koneksi, "SELECT
                                            SUM(SubtotalRapDetail) AS TotalBudget
                                        FROM
                                            tr_project_rap_dt
                                        WHERE
                                            KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                            IdTrRapHd  = '" . $IdTrRapHd . "' 
                                    ");
        $data_q22 = mysqli_fetch_assoc($q22);
        $TotalBudget = $data_q22['TotalBudget'];

        //mengambil budget yang sudah terpakai
        $q23 = mysqli_query($koneksi, "SELECT
                                            SUM(AllTotalSubkonDt) AS TotalUsedBudget
                                        FROM
                                            tr_spk_subkon_dt,
                                            tr_spk_subkon_hd
                                        where
                                            tr_spk_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_dt.IdSpkSubkonHd  AND
                                            tr_spk_subkon_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                            tr_spk_subkon_hd.IdProject = '" . $IdProject . "' AND
                                            tr_spk_subkon_dt.StatusSubkonDt != 'x' AND
                                            tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '" . $KdMsCoaProjectDt . "'
                                    ");
        $data_q23 = mysqli_fetch_assoc($q23);
        $TotalUsedBudget = $data_q23['TotalUsedBudget'];

        $AvailableBudget = $TotalBudget - $TotalUsedBudget;
        $SisaBudgetSetelahRevisi = $AvailableBudget - $TotalDppRevisi;

        //echo 'TotalBudget = ' . $TotalBudget . '<br>';
        //echo 'AvailableBudget = ' . $AvailableBudget . '<br>';
        //echo 'SisaBudgetSetelahRevisi = ' . $SisaBudgetSetelahRevisi . '<br>';

        if ($SisaBudgetSetelahRevisi < 0) {
            //budget ridak tersedia
            $LanjutBudget = 'NotOke';
            $CekBudgetKata = "<span class='badge badge-danger text-sm col-1'> <i class='fa-solid fa-xmark'></i> FAILED </span> SPK ini terhubung dengan RAP no $IdTrRapHd. Dengan No Coa $KdMsCoaProjectDt($NmMsCoaProjectDt).  Budget atas revisi sebesar Rp. " . number_format($TotalDppRevisi, 2, ',', '.') . " tidak tersedia.";
        } else {
            $LanjutBudget = 'Oke';
            //budget tersedia
            if ($TotalDppRevisi > 0) {
                $CekBudgetKata = "<span class='badge badge-success text-sm col-1'> <i class='fa-solid fa-check'></i> PASSED </span> SPK ini terhubung dengan RAP no $IdTrRapHd. Dengan No Coa $KdMsCoaProjectDt($NmMsCoaProjectDt).  Budget atas revisi sebesar Rp. " . number_format($TotalDppRevisi, 2, ',', '.') . " tersedia.";
            } else if ($TotalDppRevisi < 0) {
                $CekBudgetKata = "<span class='badge badge-success text-sm col-1'> <i class='fa-solid fa-check'></i> PASSED </span> SPK ini terhubung dengan RAP no $IdTrRapHd. Dengan No Coa $KdMsCoaProjectDt($NmMsCoaProjectDt).  Kelebihan Budget atas revisi sebesar Rp. " . number_format($TotalDppRevisi, 2, ',', '.') . " dikembalikan.  ";
            } else {
                $CekBudgetKata = "<span class='badge badge-success text-sm col-1'> <i class='fa-solid fa-check'></i> PASSED </span> SPK ini terhubung dengan RAP no $IdTrRapHd. Dengan No Coa $KdMsCoaProjectDt($NmMsCoaProjectDt).  Tidak ada perubahan budget. ";
            }
        }
    }

    //CEK VOL OPNAME
    if ($Gt_Op == 0) {
        $LanjutOpname = 'Oke';
        $CekOpnameKata = ' <span class="badge badge-success text-sm col-1"> <i class="fa-solid fa-check"></i> PASSED </span> Volume per satuan pekerjaan di SPK baru sudah lebih besar atau sama dengan volume yang sudah diopname.';
    } else {
        $LanjutOpname = 'NotOke';
        $CekOpnameKata = '<span class="badge badge-danger text-sm col-1"> <i class="fa-solid fa-xmark"></i> FAILED </span> Ada (' . $Gt_Op . ') volume satuan pekerjaan di SPK baru yang lebih besar dari volume yang sudah diopname, Silahkan cek kambali';
    }

    //cek tidak ada perubahab
    if ($TotalDppRevisi == 0) {
        $LanjutPerubahan = 'NotOke';
        $CekPerubahanKata = '<span class="badge badge-danger text-sm col-1"> <i class="fa-solid fa-xmark"></i> FAILED </span> Tidak ada selisih  antara spk lama dan baru, Addendum harus ada selisih perubahan.';
    } else {
        $LanjutPerubahan = 'Oke';
        $CekPerubahanKata = ' <span class="badge badge-success text-sm col-1"> <i class="fa-solid fa-check"></i> PASSED </span> Terdapat selisih antara SPK baru dengan SPK lama';
    }


?>
    <div class="row text-center">
        <span class="badge badge-danger text-lg col-sm"> PREV <br><?php echo number_format($TotalDppLama, 2, ',', '.'); ?></span>
        <span class="text-xl col-sm-1"><i class="fa-solid fa-angles-right"></i></span>
        <span class="badge badge-warning text-lg col-sm"> ADDENDUM <br><?php echo number_format($TotalDppRevisi, 2, ',', '.'); ?></span>
        <span class="text-xl col-sm-1"><i class="fa-solid fa-angles-right"></i></span>
        <span class="badge badge-success text-lg col-sm"> CURRENT <br><?php echo number_format($TotalDppNew, 2, ',', '.'); ?></span>
    </div>
    <br>
    <div class="row">
        <div class="col-sm">
            <div class="form-group">
                <i>Parameters checking .....</i>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm">
            <div class="form-group">
                <?php echo $CekPerubahanKata; ?>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm">
            <div class="form-group">
                <?php echo $CekOpnameKata; ?>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm">
            <div class="form-group">
                <?php echo $CekCopKata; ?>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm">
            <div class="form-group">
                <?php echo $CekBudgetKata; ?>
            </div>
        </div>
    </div>


    <input type="text" id="LanjutBudget" value="<?php echo $LanjutBudget; ?>" readonly hidden>
    <input type="text" id="LanjutCop" value="<?php echo $LanjutCop; ?>" readonly hidden>
    <input type="text" id="LanjutOpname" value="<?php echo $LanjutOpname; ?>" readonly hidden>
    <input type="text" id="LanjutPerubahan" value="<?php echo $LanjutPerubahan; ?>" readonly hidden>

<?php

}
