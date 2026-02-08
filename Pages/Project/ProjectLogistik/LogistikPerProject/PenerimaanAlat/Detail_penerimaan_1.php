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





    ?>
    <div class="row">
        <div class="col-sm">
            <div class="form-group">
                <select class="form-control select2" id="IdPoHdMix" style="width: 100%;" required name="IdPoHdMix">
                    <option value="" hidden selected disabled>Pilih Nomor Pesanan</option>

                    <?php
                    ///============> mengambil data dari maintanance
                    $q1 = mysqli_query($koneksi, "SELECT
                                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd,
                                                        tr_spk_maintainalat_hd.TglSpkAlatMainHd
                                                    FROM
                                                        tr_spk_maintainalat_hd
                                                    WHERE
                                                        tr_spk_maintainalat_hd.IdSupplier = '$IdSupplier' AND
                                                        tr_spk_maintainalat_hd.IdProject = '$IdProject_FormAdd_PenerimaanMaterial' AND
                                                        tr_spk_maintainalat_hd.StatusSpkAlatMainHd in ('e')
                                                    ORDER BY 
                                                        tr_spk_maintainalat_hd.TglSpkAlatMainHd
                                                    ");
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdPoHd = $data_q1['IdSpkMainAlatHd'];
                        $TglPoHd = $data_q1['TglSpkAlatMainHd'];

                        //identify
                        $TypeTransaksi = substr($IdPoHd, 4, 3);
                        if ($TypeTransaksi == 'SMA') {
                            $TypeTransaksiKata = 'Service & Maintenance';
                        }

                        echo "<option value=" . $IdPoHd . ',' . $TypeTransaksi . ">" . $TypeTransaksiKata . " - " . $IdPoHd . " - " . datetoindo($TglPoHd) . "</option>";
                    }


                    ///============> mengambil data dari sewa
                    $q11 = mysqli_query($koneksi, "SELECT
                                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd,
                                                        tr_spk_finalsewaalat_hd.TglSpKSewaHd
                                                        FROM
                                                        tr_spk_finalsewaalat_hd
                                                        WHERE
                                                        tr_spk_finalsewaalat_hd.IdSupplier = '$IdSupplier' AND
                                                        tr_spk_finalsewaalat_hd.IdProject = '$IdProject_FormAdd_PenerimaanMaterial' AND
                                                        tr_spk_finalsewaalat_hd.StatusSpkSewaHd in ('c','f')
                                                        ORDER BY 
                                                        tr_spk_finalsewaalat_hd.TglSpKSewaHd
                                                ");
                    while ($data_q11 = mysqli_fetch_array($q11)) {
                        $IdSpkSewaHd = $data_q11['IdSpkSewaHd'];
                        $TglSpKSewaHd = $data_q11['TglSpKSewaHd'];

                        //identify
                        $TypeTransaksi = substr($IdSpkSewaHd, 4, 3);
                        if ($TypeTransaksi == 'SSA') {
                            $TypeTransaksiKata = 'Sewa Alat';
                        }

                        echo "<option value=" . $IdSpkSewaHd . ',' . $TypeTransaksi . ">" . $TypeTransaksiKata . " - " . $IdSpkSewaHd . " - " . datetoindo($TglSpKSewaHd) . "</option>";
                    }

                    ///============> mengambil data dari beli
                    $q111 = mysqli_query($koneksi, "SELECT
                                                        tr_spk_alatbeli_hd.IdSpkAlatbeliHd,
                                                        tr_spk_alatbeli_hd.TgkSpkAlatbeliHd
                                                        FROM
                                                        tr_spk_alatbeli_hd
                                                        WHERE
                                                        tr_spk_alatbeli_hd.IdSupplier = '$IdSupplier' AND
                                                        tr_spk_alatbeli_hd.IdProject = '$IdProject_FormAdd_PenerimaanMaterial' AND
                                                        tr_spk_alatbeli_hd.StatusSpkAlatbeliHd in ('c')
                                                        ORDER BY 
                                                        tr_spk_alatbeli_hd.TgkSpkAlatbeliHd
                                                ");
                    while ($data_q111 = mysqli_fetch_array($q111)) {
                        $IdSpkAlatbeliHd = $data_q111['IdSpkAlatbeliHd'];
                        $TgkSpkAlatbeliHd = $data_q111['TgkSpkAlatbeliHd'];

                        //identify
                        $TypeTransaksi = substr($IdSpkAlatbeliHd, 4, 3);
                        if ($TypeTransaksi == 'SBA') {
                            $TypeTransaksiKata = 'Beli Asset';
                        }

                        echo "<option value=" . $IdSpkAlatbeliHd . ',' . $TypeTransaksi . ">" . $TypeTransaksiKata . " - " . $IdSpkAlatbeliHd . " - " . datetoindo($TgkSpkAlatbeliHd) . "</option>";
                    }


                    ?>
                </select>
            </div>
        </div>
    </div>

    <input type="number" id="IdProject_FormAdd_PenerimaanMaterial" value="<?php echo $IdProject_FormAdd_PenerimaanMaterial; ?>" hidden readonly>
    <input type="number" id="IdSupplier" value="<?php echo $IdSupplier; ?>" hidden readonly>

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
            $("#IdPoHdMix").on('change', function() {
                var IdProject_FormAdd_PenerimaanMaterial = $('#IdProject_FormAdd_PenerimaanMaterial').val();
                var IdSupplier = $('#IdSupplier').val();
                var IdPoHdMix = $('#IdPoHdMix').val();

                $("#loaderIcon-penerimaan_2").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanAlat/Detail_penerimaan_2.php',
                    data: 'IdProject_FormAdd_PenerimaanMaterial=' + IdProject_FormAdd_PenerimaanMaterial + '&IdSupplier=' + IdSupplier + '&IdPoHdMix=' + IdPoHdMix,
                    success: function(data) {

                        $("#Detail_penerimaan_2").html(data);
                        $("#loaderIcon-penerimaan_2").hide();
                    }
                });
            });
        });
    </script>


</div>