<?php
session_start();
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

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$IdTrUpload_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTrUpload_FormAddPay']));
$IdSpkUpahHd_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPayDetail']));
$IdProject_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddPayDetail']));
$DocToPay_FormAddPayDetail  = mysqli_real_escape_string($koneksi, trim($_POST['DocToPay_FormAddPayDetail']));

$IdOpnameSubkonHd_detail = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameSubkonHd_detail']));

//cek ada di cop_upah_hd status = a
$q1 = mysqli_query($koneksi, "SELECT
                                    DppProg,
                                    DppAdv,
                                    DppRetensi,
                                    DppCn,
                                    TotalPpn,
                                    TotalPph,
                                    TotalCop,
                                    BiayaLain,
                                    StatusSubkonCop
                                FROM
                                    tr_subkon_cop
                                WHERE
                                    IdOpnameSubkonHd  = '" . $IdOpnameSubkonHd_detail . "' AND
                                    IdSpkSubkonHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' 
                                ");
$JumlahValidasiCop = mysqli_num_rows($q1);

if ($JumlahValidasiCop == 1) {

    $data_q1 = mysqli_fetch_assoc($q1);
    $DppProg = $data_q1['DppProg'];
    $DppAdv = $data_q1['DppAdv'];
    $DppRetensi = $data_q1['DppRetensi'];
    $DppCn = $data_q1['DppCn'];
    $TotalPpn = $data_q1['TotalPpn'];
    $TotalPph = $data_q1['TotalPph'];
    $TotalUpahCop = $data_q1['TotalCop'];
    $BiayaLain = $data_q1['BiayaLain'];
    $StatusUpahCop = $data_q1['StatusSubkonCop'];

    if ($StatusUpahCop == 'a') {
?>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">DPP Full</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($DppProg, 2, ',', '.'); ?>" readonly>
                    <input type="number" id="DppTagihan_FormAddPay" value="<?php echo $DppProg; ?>" readonly hidden>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">DPP Advance Repayment (Full)</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($DppAdv, 2, ',', '.'); ?>" readonly>
                    <input type="number" id="DppAdv_FormAddPay" value="<?php echo $DppAdv; ?>" readonly hidden>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">DPP Retensi (Full)</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($DppRetensi, 2, ',', '.'); ?>" readonly>
                    <input type="number" id="DppRetensi_FormAddPay" value="<?php echo $DppRetensi; ?>" readonly hidden>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">Credit Note/Kasbon</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($DppCn, 2, ',', '.'); ?>" readonly>
                    <input type="number" id="TotalPotonganCn_FormAddPay" value="<?php echo $DppCn; ?>" readonly hidden>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">Total PPN</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($TotalPpn, 2, ',', '.'); ?>" readonly>
                    <input type="number" id="TagihanPpn_FormAddPay" value="<?php echo $TotalPpn; ?>" readonly hidden>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">Total PPH</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($TotalPph, 2, ',', '.'); ?>" readonly>
                    <input type="number" id="TagihanPph_FormAddPay" value="<?php echo $TotalPph; ?>" readonly hidden>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">Misc expense</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($BiayaLain, 2, ',', '.'); ?>" readonly>
                    <input type="number" id="BiayaLain_FormAddPay" value="<?php echo $BiayaLain; ?>" readonly hidden>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">Total Pembayaran</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm text-right bg-warning text-bold" value="<?php echo number_format($TotalUpahCop, 2, ',', '.'); ?>" readonly>
                    <input type="number" id="TotalTagihan_FormAddPay" value="<?php echo $TotalUpahCop; ?>" readonly hidden>
                </div>
            </div>
        </div>
<?php
    } else {
        echo '<i class="fa-solid fa-check text-success"></i> COP Opname ini sudah dibayar !';
    }
} else {
    echo '<i class="fa-solid fa-square-xmark text-danger"></i> COP belum di validasi !';
}


?>