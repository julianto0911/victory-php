<?php session_start(); ?>
<div id="DetailAddKeluarMaterial_Div">
    <?php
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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdMsMerek_AddKeluarMaterial = mysqli_real_escape_string($koneksi, trim($_POST['IdMsMerek_AddKeluarMaterial']));
    $IdProject_AddKeluarMaterial = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_AddKeluarMaterial']));

    //echo 'IdMsMerek_AddKeluarMaterial = '.$IdMsMerek_AddKeluarMaterial.'====';
    //echo 'IdProject_AddKeluarMaterial = '.$IdProject_AddKeluarMaterial.'====';

    ?>

    <div class="row">
        <div class='col-sm'>
            <div class="form-group">
                <select class="form-control select2" id="IdBarang_AddKeluarMaterial" required style="width: 100%;">
                    <option value="" hidden selected disabled>Item Name</option>
                    <?php
                    $q1 = mysqli_query($koneksi, "SELECT IdBarang, NmBarang, KetBarang FROM ms_inventory_barang WHERE IdMsMerek = '" . $IdMsMerek_AddKeluarMaterial . "' AND StatusBarang = 'y' ORDER BY NmBarang");
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdBarang = $data_q1['IdBarang'];
                        $NmBarang = $data_q1['NmBarang'];
                        $KetBarang = $data_q1['KetBarang'];

                        echo "<option value=" . $IdBarang . ">(" . $IdBarang . ") " . $NmBarang . " - " . $KetBarang . "</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class='col-sm'>
            <span id="Detail_AddKeluarMaterial"></span>
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-AddKeluarMaterial" style="display:none" />
        </div>
    </div>

    <!--<input type="number" id="IdProject_AddKeluarMaterial" value="<?php echo $IdProject_AddKeluarMaterial; ?>" hidden> -->


    <?php
    ?>

    <!-- select2 -->
    <script>
        $(function() {
            $('.select2').select2({})
        })
    </script>

    <!-- dropdown mode -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdBarang_AddKeluarMaterial').change(function() {

                var IdBarang_AddKeluarMaterial = $('#IdBarang_AddKeluarMaterial').val();
                var IdProject_AddKeluarMaterial = $('#IdProject').val();

                $("#loaderIcon-AddKeluarMaterial").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PengeluaranMaterial/Detail_AddKeluarMaterial.php',
                    data: 'IdBarang_AddKeluarMaterial=' + IdBarang_AddKeluarMaterial + '&IdProject_AddKeluarMaterial=' + IdProject_AddKeluarMaterial,
                    success: function(data) {

                        $("#Detail_AddKeluarMaterial").html(data);
                        $("#loaderIcon-AddKeluarMaterial").hide();
                    }
                });
            });
        });
    </script>

</div>