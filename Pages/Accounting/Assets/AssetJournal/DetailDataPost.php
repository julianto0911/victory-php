<?php session_start(); ?>
<div id="DetailPostId">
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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/Enkripsi/function.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));
    $Periode = mysqli_real_escape_string($koneksi, trim($_POST['JournalPeriodeForm']));
    $IdTrPenyusutanHd  = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPenyusutanHdForm']));

    if ($NilaiValidasi == 1) {

    ?>

        <table class="table table-hover table-sm" style="width: 100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Group</th>
                    <th>Account</th>
                    <th>Life</th>
                    <th class="text-right">Impact Qty</th>
                    <th class="text-right">Penyusutan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $No = 1;
                $Gt_all = 0;
                $Gt_qty = 0;
                $q1 = mysqli_query($koneksi, "SELECT 
                                                tr_asset_penyusutan_dt.NilaiPenyusutan,
                                                ms_asset_kategori.NmAssetKat,
                                                mscoa4_detail.NmCoaDetail,
                                                ms_asset_kategori.KdCoaBiaya,
                                                ms_asset_group.NmMsAssetGroup,
                                                tr_asset_penyusutan_dt.ImpactItems
                                            FROM
                                                tr_asset_penyusutan_dt,
                                                ms_asset_kategori,
                                                mscoa4_detail,
                                                ms_asset_group
                                            WHERE
                                                tr_asset_penyusutan_dt.IdTrPenyusutanHd = '$IdTrPenyusutanHd' and
                                                tr_asset_penyusutan_dt.IdAssetKat = ms_asset_kategori.IdAssetKat AND
                                                ms_asset_kategori.KdCoaBiaya = mscoa4_detail.KdCoaDetail AND
                                                ms_asset_group.IdMsAssetGroup = ms_asset_kategori.IdMsAssetGroup

                                        ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $NilaiPenyusutan = $data_q1['NilaiPenyusutan'];
                    $NmAssetKat = $data_q1['NmAssetKat'];
                    $NmCoaDetail = $data_q1['NmCoaDetail'];
                    $KdCoaBiaya = $data_q1['KdCoaBiaya'];
                    $NmMsAssetGroup = $data_q1['NmMsAssetGroup'];
                    $ImpactItems = $data_q1['ImpactItems'];
                    
                     $Gt_all =  $Gt_all+ $NilaiPenyusutan;
                     $Gt_qty =  $Gt_qty+ $ImpactItems;


                ?>

                    <tr>
                        <td><?php echo $No; ?></td>
                        <td><?php echo $NmAssetKat; ?></td>
                        <td><?php echo $KdCoaBiaya . ' - ' . $NmCoaDetail; ?></td>
                        <td><?php echo $NmMsAssetGroup; ?></td>
                        <td class="text-right"><?php echo number_format($ImpactItems, 0, ',', '.'); ?></td>
                        <td class="text-right"><?php echo number_format($NilaiPenyusutan, 2, ',', '.'); ?></td>
                    </tr>



                <?php
                    $No++;
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan='4'>TOTAL</th>
                    <th class="text-right"><?php echo number_format($Gt_qty, 0, ',', '.'); ?></th>
                    <th  class="text-right"><?php echo number_format($Gt_all, 2, ',', '.'); ?></th>
                </tr>
            </tfoot>
        </table>

    <?php
    }
    ?>


    <input type="number" id="NilaiValidasi" value="<?php echo $NilaiValidasi; ?>" hidden readonly>
</div>