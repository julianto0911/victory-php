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
error_reporting(0);

$IdCashBankSetting = mysqli_real_escape_string($koneksi, trim($_POST['IdCashBankSettingComp']));

if ($IdCashBankSetting == 'cash') {
?>
    <div class="form-group row">
        <label for="IdCashBankDtComp" class="col-sm col-form-label text-muted text-sm">Select New One</label>
        <div class="col-sm-7">
            <select class="form-control select2" id="IdCashBankDtComp" required name="IdCashBankDtComp">
                <option value="" selected disabled>Choose One</option>
                <?php
                $q11 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas FROM ms_kas WHERE StatusMsKas = 'y' ORDER BY NmMsKas");
                while ($data_q11 = mysqli_fetch_array($q11)) {
                    $IdMsKas = $data_q11['IdMsKas'];
                    $NmMsKas = $data_q11['NmMsKas'];

                    echo "<option value=" . $IdMsKas . ">" . $NmMsKas . "</option>";
                }
                ?>
            </select>
        </div>
    </div>
<?php

} else if ($IdCashBankSetting == 'bank') {
?>
    <div class="form-group row">
        <label for="IdCashBankDtComp" class="col-sm col-form-label text-muted text-sm">Select New One</label>
        <div class="col-sm-7">
            <select class="form-control form-control-sm" id="IdCashBankDtComp" required name="IdCashBankDtComp">
                <option value="" selected disabled>Choose One</option>
                <?php
                $q11 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY NmMsBank");
                while ($data_q11 = mysqli_fetch_array($q11)) {
                    $IdMsBank = $data_q11['IdMsBank'];
                    $NmMsBank = $data_q11['NmMsBank'];
                    $KetMsBank = $data_q11['KetMsBank'];
                    $NoRekening = $data_q11['NoRekening'];

                    echo "<option value=" . $IdMsBank . ">" . $NmMsBank . ' - ' . $NoRekening . ' - ' . $KetMsBank . "</option>";
                }
                ?>
            </select>
        </div>
    </div>
<?php
}
?>

<div class="row">
    <div class="col-sm text-left">
        <div id="Loading_ReopenComplete" style="display:none">
            <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
        </div>
    </div>
    <div class="col-sm-6 text-right">
        <button type="button" id="BtnClose_1" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
        <button type="button" id="BtnSave_1" class="btn btn-danger btn-xs col-6">Change Now</button>
    </div>
</div>

<script src="Pages/Finance/CashBank/Inflow/AjaxNewInflow.js"></script>

<!-- select2 -->
<script>
    $(function() {
        $('.select2').select2({})
    })
</script>