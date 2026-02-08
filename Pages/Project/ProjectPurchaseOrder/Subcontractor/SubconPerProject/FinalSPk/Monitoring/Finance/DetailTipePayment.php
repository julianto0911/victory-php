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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$TipePembayaran_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormAddPay']));
$IdSpkUpahHd_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPayDetail']));
$IdProject_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddPayDetail']));

$DocToPay_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['DocToPay_FormAddPayDetail']));
$IdTaskHd_FormAddPay   = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));
$PpnSpk_FormAddPay   = mysqli_real_escape_string($koneksi, trim($_POST['PpnSpk_FormAddPay']));

//echo 'IdTaskHd_FormAddPay = '.$IdTaskHd_FormAddPay;

//echo 'TipePembayaran_FormAddPay = '.$TipePembayaran_FormAddPay.'<br>';
//echo 'IdSpkUpahHd_FormAddPayDetail = '.$IdSpkUpahHd_FormAddPayDetail.'<br>';
//echo 'DocToPay_FormAddPayDetail = '.$DocToPay_FormAddPayDetail.'<br>';

//uang muka
if ($TipePembayaran_FormAddPay == 1) {
    include 'UangMuka/index.php';
}

//pembayaran opname
else if ($TipePembayaran_FormAddPay == 2) {
    include 'Progress/index.php';
}

//pembayaran kasbon
else if ($TipePembayaran_FormAddPay == 3) {
    /*
    $q2 = mysqli_query($koneksi, "SELECT
                                        TotalSubkonCnDt
                                    FROM
                                        tr_subkon_cn_dt
                                    WHERE
                                        IdSpkSubkonHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                        StatusSubkonCnDt = 'b'
                                ");
    */
                                
    $q2 = mysqli_query($koneksi, "
                                SELECT
                                    tr_subkon_cn_dt.TotalSubkonCnDt
                                FROM 
                                    tr_subkon_cn_dt
                                    LEFT JOIN tr_subkon_payment ON tr_subkon_cn_dt.IdSpkSubkonHd = tr_subkon_payment.IdSpkSubkonHd AND tr_subkon_payment.DppTagihan = tr_subkon_cn_dt.TotalSubkonCnDt AND tr_subkon_payment.TipePembayaran = 3
                                WHERE
                                    tr_subkon_cn_dt.IdSpkSubkonHd = '".$IdSpkUpahHd_FormAddPayDetail."' AND 
                                    tr_subkon_cn_dt.StatusSubkonCnDt = 'b' AND 
                                    tr_subkon_payment.IdSubkonPayment IS NULL
                            ");                            
                                
                                
                                
    $ada_q2 = mysqli_num_rows($q2);

    if ($ada_q2 == 0) {
        echo '<quote class="text-danger"> No Open Data </quote>';
    } else {

        $data_q2 = mysqli_fetch_assoc($q2);
        $TotalUpahCnDt = $data_q2['TotalSubkonCnDt'];

?>


        <div class="row">
            <div class="col-sm-3">
                <label class="text-muted">Total Pembayaran</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($TotalUpahCnDt, 0, ',', '.'); ?>" readonly>
                    <input type="text" id="DppTagihan_FormAddPay" value="<?php echo $TotalUpahCnDt; ?>" readonly hidden>
                </div>
            </div>
        </div>

        <input type="text" id="IdOpnameSubkonHd_detail" readonly hidden>
        <input type="number" id="TagihanPpn_FormAddPay" readonly value='0' hidden>
        <input type="number" id="TagihanPph_FormAddPay" readonly value='0' hidden>
        <input type="number" id="TotalPotonganCn_FormAddPay" readonly value='0' hidden>
        <input type="text" id="TotalTagihan_FormAddPay" readonly value="<?php echo $TotalUpahCnDt; ?>" hidden>
        <input type="number" id="DppAdv_FormAddPay" readonly value='0' hidden>
        <input type="number" id="DppRetensi_FormAddPay" readonly value='0' hidden>
        <input type="number" id="BiayaLain_FormAddPay" readonly value='0' hidden>

        <span id="DetailTipePayment3"></span>
        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTipePayment3" style="display:none" />
<?php
    }
}

//single paymant, last payment, retension payment, close transakcrtion
if ($TipePembayaran_FormAddPay == 4) {
    include 'CloseSpk/index.php';
}

?>

<!-- Tipe pembayaran progress 
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdOpnameUpahHd_detail').change(function() {

                var IdOpnameUpahHd_detail2 = $('#IdOpnameUpahHd_detail').val();
                var IdSpkUpahHd_FormAddPayDetail2  = $('#IdSpkUpahHd_FormAddPayDetail2').val();
                var DocToPay_FormAddPayDetail   = $('#DocToPay_FormAddPayDetail').val();

                $("#loaderIcon-DetailTipePayment2").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/DetailTipePayment2.php',
                    data: 'IdOpnameUpahHd_detail2=' + IdOpnameUpahHd_detail2 + '&IdSpkUpahHd_FormAddPayDetail2=' + IdSpkUpahHd_FormAddPayDetail2 + '&DocToPay_FormAddPayDetail=' + DocToPay_FormAddPayDetail,
                    success: function(data) {

                        $("#DetailTipePayment2").html(data);
                        $("#loaderIcon-DetailTipePayment2").hide();
                    }
                });
            });
        });
    </script>
    -->

<!-- Tipe pembayaran kasbon 
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdOpnameUpahHd_detail').change(function() {

                var IdOpnameUpahHd_detail2 = $('#IdOpnameUpahHd_detail').val();
                var IdSpkUpahHd_FormAddPayDetail2  = $('#IdSpkUpahHd_FormAddPayDetail2').val();

                $("#loaderIcon-DetailTipePayment2").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/DetailTipePayment2.php',
                    data: 'IdOpnameUpahHd_detail2=' + IdOpnameUpahHd_detail2 + '&IdSpkUpahHd_FormAddPayDetail2=' + IdSpkUpahHd_FormAddPayDetail2,
                    success: function(data) {

                        $("#DetailTipePayment2").html(data);
                        $("#loaderIcon-DetailTipePayment2").hide();
                    }
                });
            });
        });
    </script>
    -->