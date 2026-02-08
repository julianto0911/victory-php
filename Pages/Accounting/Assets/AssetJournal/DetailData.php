<?php session_start(); ?>
<div id="DetailId">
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

    $BulanPeriode = substr($Periode, 0, 2);
    $TahunPeriode = substr($Periode, 3, 4);
    $TglAwal = $TahunPeriode . '-' . $BulanPeriode . '-01';

    $TglAkhirPeriode = date('Y-m-t', strtotime($TglAwal));


    if ($NilaiValidasi == 1) {
        //cek data
        $q1 = mysqli_query($koneksi, "SELECT
                                        IdTrPenyusutanHd
                                    FROM
                                        tr_asset_penyusutan_hd
                                    WHERE
                                        Periode = '$Periode'
                                ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 == 0) {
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
                    //cek data sesuai ms_asset_kategori
                    $NoDet = 1;
                    $GtBiayaAll = 0;
                    $GtQtyTotal = 0;
                    $q2 = mysqli_query($koneksi, "SELECT
                                                ms_asset_kategori.IdAssetKat,
                                                ms_asset_kategori.NmAssetKat,
                                                ms_asset_kategori.KdCoaBiaya,
                                                mscoa4_detail.NmCoaDetail AS NmCoaBiaya,
                                                ms_asset_group.NmMsAssetGroup,
                                                ms_asset_group.UmurEkonomis AS TahunEkonomis
                                            FROM
                                                ms_asset_kategori,
                                                mscoa4_detail,
                                                ms_asset_group
                                            WHERE
                                                ms_asset_kategori.StatusAssetKat = 'y' AND
                                                ms_asset_kategori.KdCoaBiaya = mscoa4_detail.KdCoaDetail AND
                                                ms_asset_group.IdMsAssetGroup = ms_asset_kategori.IdMsAssetGroup
                                        ");
                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                        $IdAssetKat = $data_q2['IdAssetKat'];
                        $NmAssetKat = $data_q2['NmAssetKat'];
                        $KdCoaBiaya = $data_q2['KdCoaBiaya'];
                        $NmCoaBiaya = $data_q2['NmCoaBiaya'];
                        $NmMsAssetGroup = $data_q2['NmMsAssetGroup'];

                        $TahunEkonomis  = $data_q2['TahunEkonomis'];
                        $BulanEkonomis = $TahunEkonomis * 12;


                        $TahunAkhirPeny = $TahunEkonomis +  $TahunEkonomis;


                        //mengambil asset detail
                        $q3 = mysqli_query($koneksi, "SELECT
                                                        tr_asset_project_hd.IdAssetProject,
                                                        tr_asset_project_hd.TanggalPerolehan,
                                                        tr_asset_project_hd.HargaPerolehan
                                                    FROM
                                                        tr_asset_project_hd
                                                    WHERE
                                                        tr_asset_project_hd.IdAssetKat = '$IdAssetKat' AND
                                                        tr_asset_project_hd.TanggalPerolehan <= '$TglAkhirPeriode' AND
                                                        tr_asset_project_hd.StatusAssetHd not in ('v','x')
                                                ");
                        $QtyAssetPerKat = 0; //impact qty

                        //$QtyAssetPerKat = mysqli_num_rows($q3);

                        $Gt_NilaiPenyusutan = 0;
                        while ($data_q3 = mysqli_fetch_assoc($q3)) {
                            $IdAssetProject = $data_q3['IdAssetProject'];

                            $TanggalPerolehan_cek = $data_q3['TanggalPerolehan'];
                            $timestamp = strtotime($TanggalPerolehan_cek);

                            // cek apakah ini tanggal terakhir bulan
                            if (date("d", $timestamp) == date("t", $timestamp)) {
                                // jika ya, kurangi 1 hari
                                $TanggalPerolehan = date("Y-m-d", strtotime($TanggalPerolehan_cek . " -1 day"));
                            } else {
                                // jika bukan, tetap tanggal awal
                                $TanggalPerolehan = $TanggalPerolehan_cek;
                            }


                            $HargaPerolehan = $data_q3['HargaPerolehan'];

                            $NilaiPenyusutanSatuan = $HargaPerolehan / $BulanEkonomis;
                            //$Gt_NilaiPenyusutan = $Gt_NilaiPenyusutan + $NilaiPenyusutanSatuan;


                            $Tglakhir = date('Y-m-d', strtotime('+' . ($BulanEkonomis - 1) . 'month', strtotime($TanggalPerolehan)));
                            $BulanAkhir = substr($Tglakhir, 5, 2);
                            $TahunAkhir = substr($Tglakhir, 0, 4);

                            $TglAwalEkonumis = $TahunAkhir . '-' . $BulanAkhir . '-01';


                            $TglAkhirUmurEkonomis = date('Y-m-t', strtotime($TglAwalEkonumis));



                            //echo '$TglAkhirUmurEkonomis = '.$TglAkhirUmurEkonomis.'<br>';

                            if ($TglAkhirPeriode <=  $TglAkhirUmurEkonomis) {
                                $Gt_NilaiPenyusutan = round(($Gt_NilaiPenyusutan + $NilaiPenyusutanSatuan), 2);
                                $QtyAssetPerKat++;
                            }
                        }

                    ?>
                        <tr>
                            <td><?php echo $NoDet; ?></td>
                            <td><?php echo $NmAssetKat; ?></td>
                            <td><?php echo $KdCoaBiaya . ' - ' . $NmCoaBiaya; ?></td>
                            <td><?php echo $NmMsAssetGroup; ?></td>
                            <td class="text-right"><?php echo number_format($QtyAssetPerKat, 0, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($Gt_NilaiPenyusutan, 2, ',', '.'); ?></td>
                        </tr>

                        <input type="text" id="IdAssetKat_detail-<?php echo $NoDet; ?>" value="<?php echo $IdAssetKat; ?>" hidden readonly>
                        <input type="text" id="Gt_NilaiPenyusutan_detail-<?php echo $NoDet; ?>" value="<?php echo $Gt_NilaiPenyusutan; ?>" readonly hidden>
                        <input type="text" id="ImpactItems_detail-<?php echo $NoDet; ?>" value="<?php echo $QtyAssetPerKat; ?>" readonly hidden>

                    <?php
                        $NoDet++;

                        $GtBiayaAll = $GtBiayaAll + $Gt_NilaiPenyusutan;
                        $GtQtyTotal = $GtQtyTotal + $QtyAssetPerKat;
                    }
                    ?>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="5">Total</th>
                        <th class="text-right"><?php echo number_format($GtBiayaAll, 2, ',', '.'); ?></th>
                    </tr>
                </tfoot>
            </table>

            <input type="text" id="GtBiayaAll" value="<?php echo $GtBiayaAll; ?>" hidden readonly>
            <input type="text" id="JumlahData" value="<?php echo ($NoDet - 1); ?>" hidden readonly>
            <input type="text" id="GtQtyTotal" value="<?php echo $GtQtyTotal; ?>" readonly hidden>
    <?php
        } else {
            echo 'Periode yang dipilih sudah ada data, Silahkan cek kembali';
        }
    }
    ?>
</div>