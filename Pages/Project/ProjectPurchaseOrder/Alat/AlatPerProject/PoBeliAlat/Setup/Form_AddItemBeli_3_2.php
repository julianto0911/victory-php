<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/NotifTelegramVuk.php');

$JenisAssetAssy = mysqli_real_escape_string($koneksi, trim($_POST['JenisAssetAssy']));
$IdProjectDefault_FormAdditem2 = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAdditem2']));
$IdSpkAlatbeliHd_FormAddItemBeli20 = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkAlatbeliHd_FormAddItemBeli20']));

//echo 'IdSpkAlatbeliHd_FormAddItemBeli20 = '.$IdSpkAlatbeliHd_FormAddItemBeli20;

if ($JenisAssetAssy == 'N') {
    //new code
?>
    <div class="row">
        <div class="col-sm">
            <div class="form-group">
                <select class="form-control form-control-sm" id="JenisAsset" required>
                    <option value="" selected disabled>Asset Group</option>
                    <option value="C">Civil</option>
                    <option value="M">Mechanical Electrical</option>
                    <option value="O">Office</option>
                </select>
            </div>
        </div>
        <div class="col-sm">
            <span id="DetailJenisAsset"></span>
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailJenisAsset" style="display:none" />
        </div>
    </div>
<?php
} else if ($JenisAssetAssy == 'O') {
    //connection code
?>
    <div class="col-sm">
        <div class="form-group">
            <select class="select2 form-control form-control-sm" id="KdItem_FormAddItem" required>
                <option value="" selected disabled>Pilih</option>
                <?php
                //koneksi ke tr_spk_alatbeli_dt
                $q1 = mysqli_query($koneksi, "SELECT
                                                    IdAssetProject,
                                                    NmAsset
                                                FROM
                                                    tr_asset_project
                                                WHERE
                                                    Klasifikasi = 'assy' AND
                                                    IdProject = '$IdProjectDefault_FormAdditem2' AND
                                                    StatusAssetProject = 'a' 
                                                GROUP BY
                                                    IdAssetProject
                                                ");


                $q100 = mysqli_query($koneksi, "SELECT
                                                    IdAssetProject,
                                                    NmAsset
                                                FROM
                                                    tr_spk_alatbeli_dt
                                                WHERE
                                                    Klasifikasi = 'assy' 
                                                GROUP BY
                                                    IdAssetProject
                                                ");



                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $IdAssetProject = $data_q1['IdAssetProject'];
                    $NmAsset = $data_q1['NmAsset'];

                    echo "<option value=" . $IdAssetProject . ">" . $IdAssetProject . ' - ' . $NmAsset . "</option>";
                }

                while ($data_q100 = mysqli_fetch_array($q100)) {
                    $IdAssetProject = $data_q100['IdAssetProject'];
                    $NmAsset = $data_q100['NmAsset'];

                    echo "<option value=" . $IdAssetProject . ">" . $IdAssetProject . ' - ' . $NmAsset . "</option>";
                }

                ?>
            </select>
        </div>
    </div>
<?php
}

?>

<!-- ONLY -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#JenisAsset').change(function() {

            var JenisAsset = $('#JenisAsset').val();

            $("#loaderIcon-DetailJenisAsset").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoBeliAlat/Setup/Form_AddItemBeli_3_1.php',
                data: 'JenisAsset=' + JenisAsset,
                success: function(data) {

                    $("#DetailJenisAsset").html(data);
                    $("#loaderIcon-DetailJenisAsset").hide();
                }
            });
        });
    });
</script>