<?php
ini_set('session.cookie_lifetime', 0);
session_start();
?>
<div id="DetailItemId">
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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');

    date_default_timezone_set('Asia/Jakarta');
    


    $IdBarangComb = mysqli_real_escape_string($koneksi, trim($_POST['IdBarangComb']));
    $Pecah = explode(",", $IdBarangComb);
    $IdBarang = $Pecah[0];
    $QtyPo = $Pecah[1];
    $DppSatuan = $Pecah[2];

    $IdPoHd  = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
    $IdPoReturHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReturHd']));


    //MENGAMBIL QTY ON HAND
    //echo 'IdBarang = ' . $IdBarang . '<br>';
    //echo 'IdProject = ' . $IdProject . '<br>';

    //mengambil stock on hand
    $q30 = mysqli_query($koneksi, "SELECT
                                    SUM(Qty) AS Qoh
                                FROM
                                    rpt_stockcard
                                WHERE
                                    IdBarang = '$IdBarang' AND
                                    IdOwner = '$IdProject' AND
                                    IdProject = '$IdProject'
                                ");

    $data_q30 = mysqli_fetch_assoc($q30);
    $Qoh = $data_q30['Qoh'];




    //echo 'IdBarang = ' . $IdBarang . '<br>';
    //echo 'IdPoHd = ' . $IdPoHd . '<br>';
    //echo 'QtyPo = ' . $QtyPo . '<br>';
    //echo 'IdPoReturHd = ' . $IdPoReturHd . '<br>';

    ?>
    <div class="row">
        <div class="col-sm text-right">
            <div class="form-group">
                <label class="text-muted small">Qty On Po</label>
                <input type="text" value="<?php echo number_format($QtyPo, 2, ',', '.'); ?>" class="form-control text-right" readonly>
                <input type="text" id="QtyPo" value="<?php echo $QtyPo; ?>" hidden>
            </div>
        </div>
        <div class="col-sm text-right">
            <div class="form-group">
                <label class="text-muted small">Qty On Hand</label>
                <input type="text" value="<?php echo number_format($Qoh, 2, ',', '.'); ?>" class="form-control text-right" readonly>
                <input type="text" id="Qoh" value="<?php echo $Qoh; ?>" hidden>
            </div>
        </div>
        <div class="col-sm text-right">
            <div class="form-group">
                <label class="text-muted small">Qty Retur</label>
                <input type="number" class="form-control text-right" id="QtyRetur">
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group">
                <label class="text-muted small">&nbsp;</label>
                <input type="button" class="btn btn-success btn-solid col-sm" id="submit" name="submit" value="ADD">
            </div>
        </div>
    </div>

    <input type="number" id="IdProject" value="<?php echo $IdProject; ?>" hidden readonly>
    <input type="text" id="IdPoReturHd" value="<?php echo $IdPoReturHd; ?>" hidden readonly>
    <input type="number" id="DppSatuan" value="<?php echo $DppSatuan; ?>" hidden readonly>

    <!-- submit detail data -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#submit').click(function() {

                //content
                var IdBarangComb = $('#IdBarangComb').val();
                var IdBarang = $('#IdBarangComb').val().split(',')[0];

                var QtyPo = $('#QtyPo').val();
                var Qoh = $('#Qoh').val();
                var QtyRetur = $('#QtyRetur').val();

                var IdProject = $('#IdProject').val();
                var IdPoReturHd = $('#IdPoReturHd').val();
                var DppSatuan = $('#DppSatuan').val();

                if (QtyRetur == '') {
                    $('#alertItem').html('<div class="callout callout-warning "> Qty Retur tidak boleh kosong</div>');
                } else {
                    $.ajax({
                        type: 'post',
                        url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/PoReturn/ViewSetup/SaveBarang.php',
                        data: {
                            a_IdBarang: IdBarang,
                            a_QtyPo: QtyPo,
                            a_Qoh: Qoh,
                            a_QtyRetur: QtyRetur,
                            a_IdProject: IdProject,
                            a_IdPoReturHd: IdPoReturHd,
                            a_DppSatuan: DppSatuan,
                        },
                        success: function(data) {
                            if (data == 'kosong') {
                                $('#alertItem').html('<div class="callout callout-warning "> Emtpy</div>');
                            } else if (data == 'true') {
                                FetchRecord();
                                $('#alertItem').html('<div class="callout callout-success ">Data successfully saved </div>');
                                $("#DetailItemId").hide();
                            } else if (data == 'StatusBerubah') {
                                $('#alertItem').html('<div class="callout callout-warning "> FAILED (Status Tanggal Berubah)</div>');
                            } else if (data == 'Qty1') {
                                $('#alertItem').html('<div class="callout callout-warning "> FAILED (Qty retur harus lebih besar atau sama dengan Qty on hand)</div>');
                            } else if (data == 'DataDouble') {
                                $('#alertItem').html('<div class="callout callout-warning "> FAILED (Barang sudah ada dalam list)</div>');
                            } else {
                                $('#alertItem').html('<div class="callout callout-warning "> Add Data Failed</div>');
                            }
                        }
                    })
                }


            })
        })
    </script>



    <!-- remove arrow @ input text -->
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>







</div>