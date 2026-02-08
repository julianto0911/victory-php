<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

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


$Pilihan = mysqli_real_escape_string($koneksi, trim($_POST['Pilihan']));

//defaulty
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['IdNcbHd']));

//HANYA MENGANATI SORCE OF FUND
if ($Pilihan == 1) {
?>
    <div class="form-group row">
        <label for="IdCashBankHdComp" class="col-sm col-form-label text-muted text-sm">Select New One</label>
        <div class="col-sm-7">
            <select class="form-control form-control-sm" id="IdCashBankHdComp" required>
                <option value="" selected disabled>Choose One</option>
                <option value="cash">Cash</option>
                <option value="bank">Bank</option>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-sm">
            <span id="DetailFundSettingComp"></span>
            <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailFundSettingComp" style="display:none" />
        </div>
    </div>

    <!-- dropdown mode IdCashBank -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdCashBankHdComp').change(function() {

                var IdCashBankSettingComp = $('#IdCashBankHdComp').val();

                $("#loaderIcon-DetailFundSettingComp").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBank/Inflow/Setting/DetailFundSettingComp.php',
                    data: 'IdCashBankSettingComp=' + IdCashBankSettingComp,
                    success: function(data) {

                        $("#DetailFundSettingComp").html(data);
                        $("#loaderIcon-DetailFundSettingComp").hide();
                    }
                });
            });
        });
    </script>
<?php
}


//VOID PAYMENT
else if ($Pilihan == 2) {
?>
    <div class="row">
        <div class="col-sm text-left">
            <div id="Loading_ReopenComplete" style="display:none">
                <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
            </div>
        </div>
        <div class="col-sm-6 text-right">
            <button type="button" id="BtnClose_1" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
            <button type="button" id="BtnSave_2" class="btn btn-danger btn-xs col-6">Void Now</button>
        </div>
    </div>
    <script src="Pages/Finance/CashBank/Inflow/AjaxNewInflow.js"></script>
<?php
}







//echo 'Pilihan= ' . $Pilihan . '<br>';
//echo 'IdNcbHd= ' . $IdNcbHd . '<br>';
