<?php session_start(); ?>
<div id='Detail_Order_2_1_div'>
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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $IdMsMerek = trim($_POST['IdMsMerek']);
    $IdProjectDefaultForm_1 = trim($_POST['IdProjectDefaultForm_1']);

    //cek nama barang
    if ($IdMsMerek == 'null') {
        echo '<i class="fa-solid fa-triangle-exclamation text-warning"></i> <i class = "text-warning">Please choose item brand first !</i>';
    } else {
        //mengambil barang
    ?>
        <div class="row">
            <div class="col-sm">
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa-solid fa-tags"></i></span>
                    </div>
                    <select class="form-control select2" id="IdBarang" required style="width: 90%;">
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
        </div>

        <input type="text" id="IdProjectDefaultForm_1" value='<?php echo $IdProjectDefaultForm_1; ?>' hidden>

        <div class="form-group" id="Detail_Order_2_2"></div> <!-- MENUJU KE NAMA SATUAN BARANG DKK -->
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

<!-- Detail_Order_2_2 -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdBarang').change(function() {

            var IdBarang = $('#IdBarang').val();
            var IdProjectDefaultForm_1 = $('#IdProjectDefaultForm_1').val();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/Detail_Order_2_2.php',
                data: 'IdBarang=' + IdBarang + '&IdProjectDefaultForm_1=' + IdProjectDefaultForm_1,
                success: function(data) {

                    $("#Detail_Order_2_2").html(data);
                }
            });
        });
    });
</script>