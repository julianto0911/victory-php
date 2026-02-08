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

$IdCashBankSetting = mysqli_real_escape_string($koneksi, trim($_POST['IdCashBankSetting']));

if ($IdCashBankSetting == 'cash') {
?>
    <div class="row">
        <div class="col-sm">
            <div class="form-group">
                <select class="form-control select2" id="IdDetailCashBankSetting" required name="IdDetailCashBankSetting">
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
    </div>
<?php

} else if ($IdCashBankSetting == 'bank') {
?>
    <select class="form-control select2" id="IdDetailCashBankSetting" required name="IdDetailCashBankSetting">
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
<?php
}
?>

<!-- select2 -->
<script>
    $(function() {
        $('.select2').select2({})
    })
</script>