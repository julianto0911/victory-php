<?php session_start(); ?>
<script src="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
<?php
date_default_timezone_set('Asia/Jakarta');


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

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../../Function/MixFuncAll.php');

$NilaiValidasi2 = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi2']));
$JumlahDataGra = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataGra']));
$JumlahCekTampil = mysqli_real_escape_string($koneksi, trim($_POST['JumlahCekTampil']));

$Gt_AmountGr = mysqli_real_escape_string($koneksi, trim($_POST['Gt_AmountGr']));

$DppFullInputKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppFullInput']));
$DppFullInputKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppFullInputKotor), ".,");
$DppFullInput = trim(preg_replace("/[,]/", ".", $DppFullInputKotor1), ".,");

$NilaiSelisihMatch = abs($Gt_AmountGr - $DppFullInput);


//SETTING SELISIH
$qMatchSet = mysqli_query($koneksi, "SELECT
                                            Amount AS BatasSelisihMatching
                                        FROM
                                            sys_matching_setting
                                        WHERE
                                            Module = 'SBA' AND StatusSysSettingMatching = 'y'

                                    ");

$data_qMatchSet = mysqli_fetch_assoc($qMatchSet);
$SettingSelisihMatching = $data_qMatchSet['BatasSelisihMatching'];

//echo 'Gt_AmountGr = ' . $Gt_AmountGr . '<br>';

if ($NilaiValidasi2 == 1) {
    if ($JumlahCekTampil > 0) {
        if ($NilaiSelisihMatch <= $SettingSelisihMatching) {
            echo '<quote class="">GR Amount = Rp. ' . fmtQty2($Gt_AmountGr) . '</quote><br>';
            echo '<quote class="">DPP Full = Rp. ' . fmtQty2($DppFullInput) . '</quote><br>';
            echo '<quote class="text-success text-lg"><i class="fa-solid fa-square-check"></i> Matched. 编号匹配</quote>';

            echo '<input type="text" value="1" name="LastValidate" id="LastValidate"  readonly hidden>';
        } else {
            echo '<input type="text" value="0" name="LastValidate" id="LastValidate"  readonly hidden>';
            echo '<quote class="">GR Amount = Rp. ' . fmtQty2($Gt_AmountGr) . '</quote><br>';
            echo '<quote class="">DPP Full = Rp. ' . fmtQty2($DppFullInput) . '</quote><br>';
            echo '<quote class="text-danger text-lg"><i class="fa-solid fa-square-xmark"></i> Mismatch. 不匹配</quote>';
        }
    } else {
        echo '<input type="text" value="0" name="LastValidate" id="LastValidate"  readonly hidden>';
        echo '<quote class="text-danger text-lg">Please select at least one equipment receipt record. <br> 请至少选择一项设备入库记录。</quote>';
    }
}
