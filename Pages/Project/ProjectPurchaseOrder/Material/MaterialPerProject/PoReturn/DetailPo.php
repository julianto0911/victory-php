<?php
ini_set('session.cookie_lifetime', 0);
session_start();
?>
<div id="detailId">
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

    $StaffAccess = $_SESSION['StaffAccess'];
    $ManagerAccess = $_SESSION['ManagerAccess'];
    $DirectorAccess = $_SESSION['DirectorAccess'];

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));


    ?>

    <div class="row">
        <div class="col-sm">
            <select class="form-control select2" id="IdPoHd_FormAdd" required>
                <option value="" hidden selected disabled>Select PO</option>
                <?php
                $q2 = mysqli_query($koneksi, "SELECT IdPoHd, TglPoHd FROM tr_po_hd WHERE IdSupplier = '" . $IdSupplier . "' AND IdProject = '" . $IdProject . "' AND  StatusPoHd not in ('a', 'b', 'y', 'z') ORDER BY IdPoHd");
                while ($data_q2 = mysqli_fetch_array($q2)) {
                    $IdPoHd = $data_q2['IdPoHd'];
                    $TglPoHd = $data_q2['TglPoHd'];
                    echo "<option value=" . $IdPoHd . ">" . $IdPoHd . ' - ' . datetoindo($TglPoHd) . "</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <input type="number" id="IdProject_FormAddRtr1" readonly value="<?php echo $IdProject; ?>" hidden>


    <span id="DetailPoDt"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPoDt" style="display:none" />



    <script>
        $(IdPoHd_FormAdd).select2({
            tags: "true",
            placeholder: "Select Purchase Order Document",
            allowClear: true
        });
    </script>

    <!-- dropdown ambil detail barang -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdPoHd_FormAdd').change(function() {

                var b_IdPoHd = $('#IdPoHd_FormAdd').val();
                var b_IdProject = $('#IdProject_FormAddRtr1').val();

                $("#loaderIcon-DetailPoDt").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/PoReturn/DetailPoDt.php',
                    data: 'b_IdPoHd=' + b_IdPoHd + '&b_IdProject=' + b_IdProject,
                    success: function(data) {

                        $("#DetailPoDt").html(data);
                        $("#loaderIcon-DetailPoDt").hide();
                    }
                });
            });
        });
    </script>

</div>