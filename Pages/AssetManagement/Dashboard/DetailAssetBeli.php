<?php session_start(); ?>
<div id="ProsesBeli_Div">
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

    include('../../../Connection/DbaConnection.php');
    include('../../../Library/inc.session.php');
    include('../../../Function/DateToIndo.php');
    include('../../../Function/Enkripsi/function.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

    if ($NilaiValidasi == 1) {
        $IdAssetProject_FormProsesBeli = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormProsesBeli']));
        $Klasifikasi_FormProsesBeli = mysqli_real_escape_string($koneksi, trim($_POST['Klasifikasi_FormProsesBeli']));


    ?>
        <div class="row">
            <div class="col-sm">
                <div class="callout callout-warning">
                    <?php
                    if ($Klasifikasi_FormProsesBeli == 'assy') {
                        echo '<p>Ini adalah gabungan asset</p>';
                    } else {
                        echo '<p>Ini adalah asset yang berdiri sendiri</p>';
                    }
                    ?>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Asset Name</th>
                            <th>Tgl Perolehan</th>
                            <th>Group</th>
                            <th>Doc No</th>
                            <th>Vendor</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Harga Perolehan</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $Gt_asset = 0;
                        $q1 = mysqli_query($koneksi, "SELECT
                                                            tr_asset_project.IdTrAsset,
                                                            tr_asset_project.NmAsset,
                                                            tr_asset_project.Qty,
                                                            tr_asset_project.HargaPerolehan,
                                                            tr_asset_project.TanggalPerolehan,
                                                            ms_asset_kategori.NmAssetKat AS NmAssetKatDetail,
                                                            tr_asset_project.IdAssetKat AS IdAssetKatDetail,
                                                            ms_asset_kategori.KdCoaAktiva AS KdCoaAktivaDetail,
                                                            tr_asset_project.NoReferesiPerolehan AS NoSpkBeli,
                                                            ms_supplier.NmSupplier 
                                                        FROM
                                                            tr_asset_project,
                                                            ms_asset_kategori,
                                                            tr_spk_alatbeli_hd,
                                                            ms_supplier
                                                        WHERE
                                                            tr_asset_project.IdAssetProject = '$IdAssetProject_FormProsesBeli' AND
                                                            tr_asset_project.IdAssetKat = ms_asset_kategori.IdAssetKat AND
                                                            tr_asset_project.NoReferesiPerolehan = tr_spk_alatbeli_hd.IdSpkAlatbeliHd AND
                                                            tr_spk_alatbeli_hd.IdSupplier = ms_supplier.IdSupplier




                                                            ");
                        while ($data_q1 = mysqli_fetch_array($q1)) {
                            $IdTrAsset = $data_q1['IdTrAsset'];
                            $NmAsset = $data_q1['NmAsset'];
                            $TanggalPerolehan = $data_q1['TanggalPerolehan'];
                            $HargaPerolehan = $data_q1['HargaPerolehan'];
                            $Qty = $data_q1['Qty'];
                            $Subtotal = $HargaPerolehan * $Qty;

                            $Gt_asset = $Gt_asset + $Subtotal;


                            $NmAssetKatDetail = $data_q1['NmAssetKatDetail'];
                            $IdAssetKatDetail  = $data_q1['IdAssetKatDetail'];
                            $KdCoaAktivaDetail  = $data_q1['KdCoaAktivaDetail'];


                            $NoSpkBeli = $data_q1['NoSpkBeli'];
                            $NmSupplier  = $data_q1['NmSupplier'];

                        ?>
                            <tr>
                                <td><?php echo $IdTrAsset; ?></td>
                                <td><?php echo $NmAsset; ?></td>
                                <td><?php echo datetoindo($TanggalPerolehan); ?></td>
                                <td><?php echo $NmAssetKatDetail; ?></td>
                                <td><?php echo $NoSpkBeli; ?></td>
                                <td><?php echo $NmSupplier; ?></td>
                                <td class="text-right"><?php echo number_format($Qty, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($HargaPerolehan, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($Subtotal, 2, ',', '.'); ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="8" class="">GRAND TOTAL</th>
                            <th class="text-right"><?php echo number_format($Gt_asset, 0, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>

            </div>
        </div>

        <input type="number" id="HargaPerolehan_FormProsesBeli" value="<?php echo $Gt_asset; ?>" hidden readonly>
        <input type="number" id="IdAssetKatDetail_FormProsesBeli" value="<?php echo $IdAssetKatDetail; ?>" hidden readonly>
        <input type="text" id="KdCoaAktivaDetail_FormProsesBeli" value="<?php echo $KdCoaAktivaDetail; ?>" hidden readonly>

    <?php
    }
    ?>
</div>

<input type="number" id="NilaiValidasi_FormProsesBeli" value="<?php echo $NilaiValidasi; ?>" hidden>