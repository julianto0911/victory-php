<?php session_start(); ?>
<div id="Detail_penerimaan_1_div">
    <?php
    //session_start();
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
    

    $IdSupplier = trim($_POST['IdSupplier']);
    $IdProject_FormAdd_PenerimaanMaterial = trim($_POST['IdProject_FormAdd_PenerimaanMaterial']);

    //echo 'IdSupplier = ' . $IdSupplier . '<br>';
    //echo 'IdProject_FormAdd_PenerimaanMaterial = ' . $IdProject_FormAdd_PenerimaanMaterial . '<br>';

    //echo 'dadasdas dasd';

    //mengambil data po yang masih approve(c) dan diterima sebagian(e)
    $q1 = mysqli_query($koneksi, "SELECT
                                            tr_po_hd.IdPoHd,
                                            tr_po_hd.TglPoHd
                                        FROM
                                            tr_po_hd
                                        WHERE
                                            tr_po_hd.IdSupplier = '" . $IdSupplier . "' AND
                                            tr_po_hd.ShipTo = '" . $IdProject_FormAdd_PenerimaanMaterial . "' AND
                                            tr_po_hd.StatusPoHd in ('c','e')
                                        ORDER BY 
                                            tr_po_hd.TglPohd
                                    ");
    $Ada_q1 = mysqli_num_rows($q1);
    //echo 'Ada_q1 = ' . $Ada_q1 . '<br>'

    if ($Ada_q1 <= 0) {
        echo 'No purchase order recorded from this vendors or suppliers';
    } else {
    ?>
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <select class="form-control select2" id="IdPoHd" style="width: 100%;" required name="IdPoHd">
                        <option value="" hidden selected disabled>Pilih Nomor Pesanan</option>
                        <?php
                        //$q2 = mysqli_query($koneksi, "SELECT IdPoHd, TglPoHd FROM tr_po_hd WHERE IdSupplier='".$IdSupplier."' AND StatusPoHd = 'c' ORDER BY TglPoHd");
                        while ($data_q1 = mysqli_fetch_array($q1)) {
                            $IdPoHd = $data_q1['IdPoHd'];
                            $TglPoHd = $data_q1['TglPoHd'];

                            echo "<option value=" . $IdPoHd . ">" . $IdPoHd . " - " . datetoindo($TglPoHd) . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>

        <input type="number" id="IdProject_FormAdd_PenerimaanMaterial" value="<?php echo $IdProject_FormAdd_PenerimaanMaterial; ?>" hidden>
        <input type="number" id="IdSupplier" value="<?php echo $IdSupplier; ?>" hidden>

        <span id="Detail_penerimaan_2"></span> <!-- menuju ke detail barang -->
        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-penerimaan_2" style="display:none" />



        <!-- select2 properties -->
        <script>
            $(function() {
                $('.select2').select2({
                    //theme: 'bootstrap4'
                })
            })
        </script>

        <!-- Detail_penerimaan_2 -->
        <script type="text/javascript">
            $(document).ready(function() {
                $("#IdPoHd").on('change', function() {
                    var IdProject_FormAdd_PenerimaanMaterial = $('#IdProject_FormAdd_PenerimaanMaterial').val();
                    var IdSupplier = $('#IdSupplier').val();
                    var IdPoHd = $('#IdPoHd').val();

                    $("#loaderIcon-penerimaan_2").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanMaterial/Detail_penerimaan_2.php',
                        data: 'IdProject_FormAdd_PenerimaanMaterial=' + IdProject_FormAdd_PenerimaanMaterial + '&IdSupplier=' + IdSupplier + '&IdPoHd=' + IdPoHd,
                        success: function(data) {

                            $("#Detail_penerimaan_2").html(data);
                            $("#loaderIcon-penerimaan_2").hide();
                        }
                    });
                });
            });
        </script>

    <?php
    }
    ?>
</div>