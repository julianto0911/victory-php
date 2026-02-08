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

require_once('../../../../../../Connection/DbaConnection.php');
require_once('../../../../../../Library/inc.session.php');
require_once('../../../../../../Function/DateToIndo.php');
require_once('../../../../../../Function/TglMysql_Vuk.php'); 
require_once('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$IdSumberDana = mysqli_real_escape_string($koneksi, trim($_POST['IdSumberDana']));

if ($IdSumberDana == 'cash') {
?>

    <select class="form-control select2" id="IdSumberDanaDetail_FormAdd" required>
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
<?php

} else if ($IdSumberDana == 'bank') {
?>

    <select class="form-control select2" id="IdSumberDanaDetail_FormAdd" required>
        <option value="" selected disabled>Choose One</option>
        <?php
        $q11 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY NmMsBank");
        while ($data_q11 = mysqli_fetch_array($q11)) {
            $IdMsBank = $data_q11['IdMsBank'];
            $NmMsBank = $data_q11['NmMsBank'];
            echo "<option value=" . $IdMsBank . ">" . $NmMsBank . "</option>";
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



<!-- DetailVoucher -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdSumberDanaDetail_FormAdd, #IdSumberDana_FormAdd').change(function() {

            var IdSumberDana_FormAdd = $('#IdSumberDana_FormAdd').val();
            var IdSumberDanaDetail_FormAdd = $('#IdSumberDanaDetail_FormAdd').val();
            IdSupplier_FormAdd = IdSumberDana_FormAdd + ',' + IdSumberDanaDetail_FormAdd;

            var TipeTransHd = $('#TipeTransHd').val();
            var IdNcbHd = $('#IdNcbHd').val();


            $("#loaderIcon-DetailSupplier").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBank/Outflow/views/components/supplier_detail.php',
                data: 'IdSupplier=' + IdSupplier_FormAdd + '&TipeTransHd=' + TipeTransHd + '&IdNcbHd=' + IdNcbHd,
                success: function(data) {

                    $("#DetailSupplier").html(data);
                    $("#loaderIcon-DetailSupplier").hide();
                }
            });
        });
    });
</script>