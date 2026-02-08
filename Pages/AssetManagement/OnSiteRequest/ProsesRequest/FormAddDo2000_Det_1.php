<?php session_start(); ?>
<div id='FormAddDo2000_Det_1_id'>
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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdMsMerek = trim($_POST['IdMsMerek']);
    $IdProjectDefaultForm_1 = trim($_POST['IdProjectDefaultForm_1']);

    //cek nama barang
    if ($IdMsMerek == 'null') {
        echo '<i class="fa-solid fa-triangle-exclamation text-warning"></i> <i class = "text-warning">Please choose item brand first !</i>';
    } else {
        //mengambil barang
    ?>
        <div class="form-group row">
            <label for="IdBarang_FormAddDo2000" class="col-sm col-form-label text-muted">Parts Name</label>
            <div class="col-sm-8">
                <select class="form-control select2" id="IdBarang_FormAddDo2000" required style="width: 100%;">
                    <option value="" selected disabled hidden>Choose Product</option>
                    <?php
                    $q1 = mysqli_query($koneksi, "SELECT IdBarang, NmBarang FROM ms_inventory_barang WHERE IdMsMerek = '" . $IdMsMerek . "' AND StatusBarang = 'y' ORDER BY NmBarang");
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdBarang = $data_q1['IdBarang'];
                        $NmBarang = $data_q1['NmBarang'];
                        echo "<option value=" . $IdBarang . ">" . $IdBarang . ' - ' . $NmBarang . "</option>";
                    }
                    ?>
                </select>
            </div>
        </div>


        <input type="text" id="IdProjectDefaultForm_1" value='<?php echo $IdProjectDefaultForm_1; ?>' readonly hidden>

        <span id="FormAddDo2000_Det_2"></span>
        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-FormAddDo2000_Det_2" style="display:none" />
    <?php
    }

    ?>

</div>

<!-- select2 properties -->
<script>
    $(function() {
        $('.select2').select2({

        })
    })
</script>

<!-- FormAddDo2000_Det_2 -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdBarang_FormAddDo2000').change(function() {

            var IdBarang = $('#IdBarang_FormAddDo2000').val();
            var IdProjectDefaultForm_1 = $('#IdProjectDefaultForm_1').val();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/OnSiteRequest/ProsesRequest/FormAddDo2000_Det_2.php',
                data: 'IdBarang=' + IdBarang + '&IdProjectDefaultForm_1=' + IdProjectDefaultForm_1,
                success: function(data) {
                    $("#FormAddDo2000_Det_2").html(data);
                    $("#loaderIcon-FormAddDo2000_Det_2").hide();
                }
            });
        });
    });
</script>