<?php session_start(); ?>
<div id="Formbeli2div">
    <?php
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

    $KlasifikasiAlat_FormAdditem = mysqli_real_escape_string($koneksi, trim($_POST['KlasifikasiAlat_FormAdditem']));
    $IdProjectDefault_FormAdditem1  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAdditem1']));
    $IdSpkAlatbeliHd_FormAddItemBeli20 = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkAlatbeliHd_FormAddItemBeli20']));

    //echo 'IdProjectDefault_FormAdditem1 = '.$IdProjectDefault_FormAdditem1;
    //echo 'KlasifikasiAlat_FormAdditem = '.$KlasifikasiAlat_FormAdditem;
    //echo 'IdSpkAlatbeliHd_FormAddItemBeli20 = '.$IdSpkAlatbeliHd_FormAddItemBeli20;

    if ($KlasifikasiAlat_FormAdditem == 'assy') {
    ?>
        <div class="row">
            <div class="col-sm-3">
                <div class="form-group">
                    <label class="text-muted">Asset Code</label>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <select class="form-control form-control-sm" id="JenisAssetAssy" required>
                        <option value="" selected disabled>Asset</option>
                        <option value="N">New Code</option>
                        <option value="O">Connection Code</option>
                    </select>
                </div>
            </div>
            <div class="col-sm">
                <span id="DetailJenisAssetAssy"></span>
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailJenisAssetAssy" style="display:none" />
            </div>
        </div>


    <?php
    } else if ($KlasifikasiAlat_FormAdditem == 'only') {
    ?>
        <div class="row">
            <div class="col-sm-3">
                <div class="form-group">
                    <label class="text-muted">New Asset Code</label>
                </div>
            </div>
            <div class="col-sm-3">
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
    }

    ?>

    <input type="number" value="<?php echo $IdProjectDefault_FormAdditem1; ?>" id="IdProjectDefault_FormAdditem2_view" hidden readonly>
    <input type="text" value="<?php echo $IdSpkAlatbeliHd_FormAddItemBeli20; ?>" id="IdSpkAlatbeliHd_FormAddItemBeli20_view" hidden readonly>


    <!-- IdAssetProject_FormAdd -->
    <script>
        $(function() {
            $('.select2').select2({})
        })
    </script>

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


    <!-- ASSY -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#JenisAssetAssy').change(function() {

                var JenisAssetAssy = $('#JenisAssetAssy').val();
                var IdProjectDefault_FormAdditem2 = $('#IdProjectDefault_FormAdditem2_view').val();
                var IdSpkAlatbeliHd_FormAddItemBeli20 = $('#IdSpkAlatbeliHd_FormAddItemBeli20_view').val();

                $("#loaderIcon-DetailJenisAssetAssy").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoBeliAlat/Setup/Form_AddItemBeli_3_2.php',
                    data: 'JenisAssetAssy=' + JenisAssetAssy + '&IdProjectDefault_FormAdditem2=' + IdProjectDefault_FormAdditem2 + '&IdSpkAlatbeliHd_FormAddItemBeli20=' + IdSpkAlatbeliHd_FormAddItemBeli20,
                    success: function(data) {

                        $("#DetailJenisAssetAssy").html(data);
                        $("#loaderIcon-DetailJenisAssetAssy").hide();
                    }
                });
            });
        });
    </script>




</div>