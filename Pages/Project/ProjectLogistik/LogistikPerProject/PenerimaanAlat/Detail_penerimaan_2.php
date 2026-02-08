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
$IdPoHdMix = trim($_POST['IdPoHdMix']);

$Pecah = explode(",", $IdPoHdMix);
$IdPoHd = $Pecah[0];
$TypeTransaksi = $Pecah[1];



//mengambil data
if ($TypeTransaksi == 'SMA') {
    //maintaina
    $q3 = mysqli_query($koneksi, "SELECT
                                        tr_spk_maintainalat_dt.IdMainAlatDt AS IdDt,
                                        tr_spk_maintainalat_dt.IdAssetProject AS IdAsset,
                                        ms_maintain_alat.NmMsMainAlat AS NmKategori,
                                        tr_spk_maintainalat_hd.StatusSpkAlatMainHd AS StatusHd,
                                        tr_spk_maintainalat_dt.UraianMainAlatDt AS KetDt,
                                        tr_spk_maintainalat_dt.Qty AS QtyOrder,
                                        ms_item_satuan.NmMsItemSat AS NmSatuan
                                    FROM
                                        tr_spk_maintainalat_dt,
                                        ms_maintain_alat,
                                        tr_spk_maintainalat_hd,
                                        ms_item_satuan
                                    WHERE
                                        tr_spk_maintainalat_dt.IdSpkMainAlatHd = '$IdPoHd' AND
                                        tr_spk_maintainalat_dt.IdMsMainAlat = ms_maintain_alat.IdMsMainAlat AND
                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd = tr_spk_maintainalat_dt.IdSpkMainAlatHd AND
                                        tr_spk_maintainalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                ");
}

//sewa
else if ($TypeTransaksi == 'SSA') {
    $q3 = mysqli_query($koneksi, "SELECT
                                        tr_spk_finalsewaalat_dt.IdSpkSewaDt AS IdDt,
                                        tr_spk_finalsewaalat_dt.NmAlatSewaDt AS IdAsset,
                                        tr_spk_finalsewaalat_hd.StatusSpkSewaHd AS StatusHd,
                                        tr_spk_finalsewaalat_dt.UraianSewaDt AS KetDt,
                                        tr_spk_finalsewaalat_dt.QtySewaDt AS QtyOrder,
                                        ms_item_satuan.NmMsItemSat AS NmSatuan
                                    FROM
                                        tr_spk_finalsewaalat_dt,
                                        tr_spk_finalsewaalat_hd,
                                        ms_item_satuan
                                    WHERE
                                        tr_spk_finalsewaalat_dt.IdSpkSewaHd = '$IdPoHd' AND
                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd AND
                                        tr_spk_finalsewaalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                    ");
}

//Beli
else if ($TypeTransaksi == 'SBA') {
    $q3 = mysqli_query($koneksi, "SELECT
                                        tr_spk_alatbeli_dt.IdAlatBeliDt AS IdDt,
                                        tr_spk_alatbeli_dt.IdAssetProject AS IdAsset,
                                        tr_spk_alatbeli_dt.NmAsset AS NmAsset,
                                        tr_spk_alatbeli_hd.StatusSpkAlatbeliHd AS StatusHd,
                                        tr_spk_alatbeli_dt.UraianAlatDt AS KetDt,
                                        tr_spk_alatbeli_dt.Qty AS QtyOrder,
                                        ms_item_satuan.NmMsItemSat AS NmSatuan,
                                        tr_spk_alatbeli_dt.Klasifikasi
                                    FROM
                                        tr_spk_alatbeli_dt,
                                        tr_spk_alatbeli_hd,
                                        ms_item_satuan
                                    WHERE
                                        tr_spk_alatbeli_dt.IdSpkAlatbeliHd  = '$IdPoHd' AND
                                        tr_spk_alatbeli_hd.IdSpkAlatbeliHd = tr_spk_alatbeli_dt.IdSpkAlatbeliHd AND
                                        tr_spk_alatbeli_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                    ");
}

?>



<div class="row">
    <div class="col-sm">
        <div class="form-group">
            <div class="progress progress-xxs">
                <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Id</th>
                    <th>Assets</th>
                    <th>Work Order</th>
                    <th>Description</th>
                    <th class="text-right">Uom</th>
                    <th class="text-right">Order</th>
                    <th class="text-right">Parsial</th>
                    <th class="text-right">Receive</th>
                    <th class="text-right">Account</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($data_q3 = mysqli_fetch_array($q3)) {
                    $StatusHd =  $data_q3['StatusHd'];
                    $IdDt = $data_q3['IdDt']; //id po detail
                    $IdAsset = $data_q3['IdAsset'];

                    if ($IdAsset == '0') {
                        $NmAsset = 'Asset pihak ketiga';
                    } else {
                        $q30 = mysqli_query($koneksi, "SELECT
                                                            tr_asset_project_hd.NmAsset
                                                        FROM
                                                            tr_asset_project_hd
                                                        WHERE
                                                            tr_asset_project_hd.IdAssetProject = '$IdAsset'
                                                        ");
                        $data_q30 = mysqli_fetch_assoc($q30);
                        $NmAsset = $IdAsset . '' . $data_q30['NmAsset'];
                    }

                    $NmKategori = $data_q3['NmKategori'];
                    $KetDt = $data_q3['KetDt'];
                    $QtyOrder =  $data_q3['QtyOrder'];
                    $NmSatuan =  $data_q3['NmSatuan'];

                    //echo 'IdDt = ' . $IdDt . '<br>';
                    //echo 'StatusHd = ' . $StatusHd . '<br>';
                    //echo 'IdAsset = ' . $IdAsset . '<br>';

                   
                    if ($StatusHd == 'c' or $StatusHd == 'f'  or $StatusHd == 'e') {


                        // barng sudah diterima sebagian
                        $q40 = mysqli_query($koneksi, "SELECT 
                                                            sum(tr_gr_alat_dt.QtyTerima) AS Qty_terimaSebelumnya
                                                        FROM
                                                            tr_gr_alat_dt,
                                                            tr_gr_alat_hd
                                                        WHERE
                                                            tr_gr_alat_dt.IdGrAlatHd = tr_gr_alat_hd.IdGrAlatHd AND
                                                            tr_gr_alat_hd.IdPoHd = '$IdPoHd' AND
                                                            tr_gr_alat_dt.IdTransaksiDt = '$IdDt' AND
                                                            tr_gr_alat_hd.StatusGrAlatHd != 'v'
                                                    ");
                        $data_q40 = mysqli_fetch_array($q40);

                        $Qty_terimaSebelumnya = $data_q40['Qty_terimaSebelumnya'];

                        //echo 'Qty_terimaSebelumnya = ' . $Qty_terimaSebelumnya . '<br>';
                        //echo '<br>';

                        if ($Qty_terimaSebelumnya == '') {
                            $Qty_terimaSebelumnya = 0;
                        }
                    }

                    $Qty_backOrder = $QtyOrder - $Qty_terimaSebelumnya;

                    if ($Qty_backOrder > 0) {
                        //echo 'IdPoHd = ' . $IdPoHd . '<br>';
                        //echo 'IdDt = ' . $IdDt . '<br>';

                ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $IdDt; ?></td>
                            <td><?php echo $NmAsset; ?></td>
                            <td>
                                <?php
                                if ($TypeTransaksi == 'SSA') {
                                    echo 'Sewa Alat';
                                } else if ($TypeTransaksi == 'SMA') {
                                    echo $NmKategori;
                                } else if ($TypeTransaksi == 'SBA') {
                                    $NmAssetSBA =  $data_q3['NmAsset'];
                                    echo $NmAssetSBA;
                                }
                                ?>
                            </td>
                            <td><?php echo $KetDt; ?></td>
                            <td class="text-right"><?php echo $NmSatuan; ?></td>
                            <td class="text-right"><?php echo $QtyOrder; ?></td>
                            <td class="text-right"><?php echo $Qty_terimaSebelumnya; ?></td>
                            <td class="text-right col-1">
                                <input type='number' id='QtyTerima-<?php echo $no; ?>' class="form-control text-right" placeholder="Max <?php echo $Qty_backOrder; ?>" required='true' name='QtyTerima-<?php echo $no; ?>' max='<?php echo $Qty_backOrder; ?>' min='0' step="any">
                                <input type='number' id='Qty_backOrder-<?php echo $no; ?>' value="<?php echo $Qty_backOrder; ?>" readonly name='Qty_backOrder-<?php echo $no; ?>' hidden>
                            </td>
                            <td class="col-sm-4">
                                <?php
                                if ($TypeTransaksi == 'SBA') {
                                    $KlasifikasiAssyOnly = $data_q3['Klasifikasi'];

                                ?>
                                    <select class="form-control select2" id="IdAssetKat-<?php echo $no; ?>" required style="width:100%;" name="IdAssetKat-<?php echo $no; ?>">

                                        <?php
                                        if ($KlasifikasiAssyOnly == 'assy') {
                                            $q4 = mysqli_query($koneksi, "SELECT IdAssetKat, NmAssetKat, KdCoaAktiva FROM ms_asset_kategori WHERE StatusAssetKat = 'y' AND IdAssetKat = 11 ORDER BY NmAssetKat");
                                        } else {
                                            echo '<option value="" hidden selected disabled>Choose One</option>';
                                            $q4 = mysqli_query($koneksi, "SELECT IdAssetKat, NmAssetKat, KdCoaAktiva FROM ms_asset_kategori WHERE StatusAssetKat = 'y'  ORDER BY NmAssetKat");
                                        }

                                        while ($data_q4 = mysqli_fetch_array($q4)) {
                                            $IdAssetKat = $data_q4['IdAssetKat'];
                                            $NmAssetKat = $data_q4['NmAssetKat'];
                                            $KdCoaAktiva = $data_q4['KdCoaAktiva'];

                                            echo "<option value=" . $IdAssetKat . ',' . $KdCoaAktiva . ">" . $NmAssetKat . "</option>";
                                        }

                                        ?>
                                    </select>
                                <?php
                                } else {
                                ?>
                                    <select class="form-control select2" id="KdCoaDetail-<?php echo $no; ?>" required style="width:100%;" name="KdCoaDetail-<?php echo $no; ?>">
                                        <option value="">Select Acount</option>
                                        <option value="0">None</option>
                                        <?php
                                        $q4 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' AND UseOnLogistics = 'Y'  ORDER BY NmCoaDetail");
                                        while ($data_q4 = mysqli_fetch_array($q4)) {
                                            $KdCoaDetail = $data_q4['KdCoaDetail'];
                                            $NmCoaDetail = $data_q4['NmCoaDetail'];
                                            echo "<option value=" . $KdCoaDetail . ">" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                        }
                                        ?>
                                    </select>
                                <?php
                                }
                                ?>
                            </td>
                        </tr>

                        <input type='number' id='IdPoDt-<?php echo $no; ?>' value="<?php echo $IdDt; ?>" readonly name='IdPoDt-<?php echo $no; ?>' hidden readonly>
                <?php
                        $no++;
                    }
                }
                ?>
                <input type="text" id="JumlahData" value="<?php echo $no - 1; ?>" readonly name="JumlahData" readonly hidden>
            </tbody>
        </table>
    </div>
</div>



<style>
    .custom-file-label {
        height: 30px;
    }
</style>

<!-- Page specific script -->
<script>
    $(function() {
        bsCustomFileInput.init();
    });
</script>

<!-- select2 -->
<script>
    $(function() {
        $('.select2').select2({
            require: true
        })
    })
</script>

<!-- remove arrow @ input text -->
<style>
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>