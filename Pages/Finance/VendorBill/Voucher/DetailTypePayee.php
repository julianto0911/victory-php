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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$TypePayee = mysqli_real_escape_string($koneksi, trim($_POST['TypePayee']));

//echo 'TypePayee = ' . $TypePayee . '<br>';

if ($TypePayee == 1) {
    //external
?>
    <div class="form-group">
        <label for="IdSupplier_FormAdd" class="text-muted small">Vendor / Payee</label>
        <select class="form-control select2" id="IdSupplier_FormAdd" required>
            <option value="" hidden selected disabled>Choose One</option>
            <?php
            $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
            while ($data_q1 = mysqli_fetch_array($q1)) {
                $IdSupplier = $data_q1['IdSupplier'];
                $NmSupplier = $data_q1['NmSupplier'];
                echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
            }
            ?>
        </select>
    </div>
<?php
} else if ($TypePayee == 2) {
    //Intern
?>
    <div class="row">
        <div class="col-sm">
            <label for="IdSumberDana_FormAdd" class="text-muted small">Vendor / Payee</label>
            <select class="form-control" id="IdSumberDana_FormAdd" required>
                <option value="" selected disabled>Choose One</option>
                <option value="cash">Cash</option>
                <option value="bank">Bank</option>
            </select>
        </div>
        <div class="col-sm">
            <span id="DetailSumberDana"></span>
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailSumberDana" style="display:none" />
        </div>
    </div>

<?php
}

?>

<!-- select2 -->
<script>
    $(function() {
        $('.select2').select2({})
    })
</script>





<!-- DetailVoucher -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdSupplier_FormAdd').change(function() {

            var IdSupplier_FormAdd = $('#IdSupplier_FormAdd').val();

            $("#loaderIcon-DetailVoucher").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/VendorBill/Voucher/DetailVoucher.php',
                data: 'IdSupplier_FormAdd=' + IdSupplier_FormAdd,
                success: function(data) {

                    $("#DetailVoucher").html(data);
                    $("#loaderIcon-DetailVoucher").hide();
                }
            });
        });
    });
</script>

<!-- detail sumber dana -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdSumberDana_FormAdd').change(function() {

            var IdSumberDana_FormAdd = $('#IdSumberDana_FormAdd').val();

            $("#loaderIcon-DetailSumberDana").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/VendorBill/Voucher/DetailSumberDana.php',
                data: 'IdSumberDana=' + IdSumberDana_FormAdd,
                success: function(data) {

                    $("#DetailSumberDana").html(data);
                    $("#loaderIcon-DetailSumberDana").hide();
                }
            });
        });
    });
</script>