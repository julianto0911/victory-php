<div id="Detail1Id">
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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/Enkripsi/function.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $SpkTipe = mysqli_real_escape_string($koneksi, trim($_POST['d_SpkTipe']));
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['d_IdProjectDefault']));
    $IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['d_IdSupplier']));

    if ($IdProjectDefault) {
        if ($SpkTipe != 'null' && $IdSupplier != 'null') {

            if ($SpkTipe == 'S') {
                $q20 = mysqli_query($koneksi, "SELECT
                                                    tr_spk_finalsewaalat_hd.IdSpkSewaHd,
                                                    tr_spk_finalsewaalat_hd.IdMsAlat
                                                FROM
                                                    tr_spk_finalsewaalat_hd
                                                WHERE
                                                    tr_spk_finalsewaalat_hd.IdProject = '$IdProjectDefault' AND
                                                    tr_spk_finalsewaalat_hd.StatusSpkSewaHd IN ('c','f') AND
                                                    tr_spk_finalsewaalat_hd.IdSupplier = '$IdSupplier'
                                            ");
            } else  if ($SpkTipe == 'B') {
                $q20 = mysqli_query($koneksi, "SELECT
                                                    tr_spk_alatbeli_hd.IdSpkAlatbeliHd AS IdSpkSewaHd,
                                                    tr_spk_alatbeli_hd.KetAlatbeliHd AS IdMsAlat
                                                FROM
                                                    tr_spk_alatbeli_hd
                                                WHERE
                                                    tr_spk_alatbeli_hd.IdProject = '$IdProjectDefault' AND
                                                    tr_spk_alatbeli_hd.StatusSpkAlatbeliHd IN ('c','f') AND
                                                    tr_spk_alatbeli_hd.IdSupplier = '$IdSupplier'
                                            ");
            } else  if ($SpkTipe == 'M') {
                $q20 = mysqli_query($koneksi, "SELECT
                                                    tr_spk_maintainalat_hd.IdSpkMainAlatHd AS IdSpkSewaHd,
                                                    tr_spk_maintainalat_hd.KetAlatMainHd AS IdMsAlat
                                                FROM
                                                    tr_spk_maintainalat_hd
                                                WHERE
                                                    tr_spk_maintainalat_hd.IdProject = '$IdProjectDefault' AND
                                                    tr_spk_maintainalat_hd.StatusSpkAlatMainHd IN ('e','f') AND
                                                    tr_spk_maintainalat_hd.IdSupplier = '$IdSupplier'
                                            ");
            }



            //Mengambil SPK tr_spk_finalsewaalat_hd
            echo "<div class='form-group row'>";
            echo "  <label for='IdSpk_FormAddSpkRtr' class='col-sm col-form-label text-muted'>Select PO/SPK</label>";
            echo "  <div class='col-sm-9'>";


            echo "      <select class='form-control select2' id='IdSpk_FormAddSpkRtr'>";
            echo "          <option value='' disabled hidden selected>Select Po/Spk</option>";

            while ($data_q20 = mysqli_fetch_assoc($q20)) {
                $IdSpkSewaHd = $data_q20['IdSpkSewaHd'];
                $IdMsAlat = $data_q20['IdMsAlat'];
                echo "
                        <option value='$IdSpkSewaHd'>$IdSpkSewaHd - $IdMsAlat</option>
                    ";
            }
            echo '      </select>';
            echo "  </div>";
            echo "</div>";


            echo '
                    <span id="DetailIsiSpk"></span>
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30px" width="60px" id="loaderIcon-DetailIsiSpk" style="display:none" />
                ';
        } else {
            echo '<i class="text-warning">please Select work order type and vendor</i>';
        }
    } else {
        echo '<i class="text-warning">Error, Please refresh the page</i>';
    }

    ?>
</div>

<!-- select2 -->
<script>
    $(function() {
        $('.select2').select2({})
    })
</script>

<!-- detail isi spk -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdSpk_FormAddSpkRtr').change(function() {

            var e_IdSpk = $('#IdSpk_FormAddSpkRtr').val();
            var e_SpkTipe = $('#SpkTipe_FormAddSpkRtr').val();

            $("#loaderIcon-DetailIsiSpk").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/SpkReturn/Detail2.php',
                data: 'e_IdSpk=' + e_IdSpk + '&e_SpkTipe=' + e_SpkTipe,
                success: function(data) {

                    $("#DetailIsiSpk").html(data);
                    $("#loaderIcon-DetailIsiSpk").hide();
                }
            });
        });
    });
</script>