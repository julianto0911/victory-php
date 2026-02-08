<div id="DetailApproveRtrId">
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
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));
    $IdAlatReturHd = mysqli_real_escape_string($koneksi, trim($_POST['d_IdAlatReturHd']));

    if ($NilaiValidasi == 1) {
        $q610 = mysqli_query($koneksi, "SELECT
                                            tr_alat_retur_dt.IdSpkDt,
                                            tr_alat_retur_dt.QtyRetur,
                                            tr_alat_retur_dt.DppRetur,
                                            tr_alat_retur_dt.SubtotalDpp,
                                            tr_alat_retur_hd.TipeSpk,
                                            tr_alat_retur_dt.TotalPpn,
                                            tr_alat_retur_dt.TotalPph,
                                            tr_alat_retur_dt.LineNetRetur,
                                            tr_alat_retur_hd.DppReturHd,
                                            tr_alat_retur_hd.PpnReturHd,
                                            tr_alat_retur_hd.PphReturHd,
                                            tr_alat_retur_hd.GrandTotalRetur
                                        FROM
                                            tr_alat_retur_hd
                                            JOIN tr_alat_retur_dt ON tr_alat_retur_hd.IdAlatReturHd = tr_alat_retur_dt.IdAlatReturHd
                                        WHERE
                                            tr_alat_retur_hd.IdAlatReturHd = '$IdAlatReturHd'
                                        ");

    ?>
        <table class="table table-sm table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th class="text-right">Qty Return</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Amount</th>
                    <th class="text-right">PPN</th>
                    <th class="text-right">PPh</th>
                    <th class="text-right">Net Amount</th>
                </tr>
            </thead>

            <tbody>
                <?php
                while ($data_q610 = mysqli_fetch_assoc($q610)) {
                    $IdSpkDt = $data_q610['IdSpkDt'];
                    $QtyRetur = $data_q610['QtyRetur'];
                    $DppRetur = $data_q610['DppRetur'];
                    $SubtotalDpp = $data_q610['SubtotalDpp'];

                    $TipeSpk = $data_q610['TipeSpk'];
                    if ($TipeSpk == 'S') {
                        $q611 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_finalsewaalat_dt.NmAlatSewaDt AS NmSpkDt
                                                        FROM
                                                            tr_spk_finalsewaalat_dt
                                                        WHERE
                                                            tr_spk_finalsewaalat_dt.IdSpkSewaDt = '$IdSpkDt' 
                                                        ");
                    } else if ($TipeSpk == 'B') {
                        $q611 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_alatbeli_dt.NmAsset AS NmSpkDt
                                                        FROM
                                                            tr_spk_alatbeli_dt
                                                        WHERE
                                                            tr_spk_alatbeli_dt.IdAlatBeliDt  = '$IdSpkDt' 
                                                        ");
                    } else if ($TipeSpk == 'M') {
                        $q611 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_maintainalat_dt.UraianMainAlatDt AS NmSpkDt
                                                        FROM
                                                            tr_spk_maintainalat_dt
                                                        WHERE
                                                            tr_spk_maintainalat_dt.IdMainAlatDt  = '$IdSpkDt' 
                                                        ");
                    }

                    $data_q611 = mysqli_fetch_assoc($q611);
                    $NmSpkDt = $data_q611['NmSpkDt'];


                    $TotalPpn = $data_q610['TotalPpn'];
                    $TotalPph = $data_q610['TotalPph'];
                    $LineNetRetur = $data_q610['LineNetRetur'];

                    //gt
                    $DppReturHd = $data_q610['DppReturHd'];
                    $PpnReturHd = $data_q610['PpnReturHd'];
                    $PphReturHd = $data_q610['PphReturHd'];
                    $GrandTotalRetur = $data_q610['GrandTotalRetur'];

                    echo "
                            <tr>
                                <td>$IdSpkDt</td>
                                <td>" . ucwords($NmSpkDt) . "</td>
                                <td class='text-right'>" . number_format($QtyRetur, 2, ',', '.') . "</td>
                                <td class='text-right'>" . number_format($DppRetur, 2, ',', '.') . "</td>
                                <td class='text-right'>" . number_format($SubtotalDpp, 2, ',', '.') . "</td>
                                <td class='text-right'>" . number_format($TotalPpn, 2, ',', '.') . "</td>
                                <td class='text-right'>" . number_format($TotalPph, 2, ',', '.') . "</td>
                                <td class='text-right'>" . number_format($LineNetRetur, 2, ',', '.') . "</td>
                            </tr>
                    ";
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4">TOTAL</th>
                    <th class="text-right"><?php echo number_format($DppReturHd, 2, ',', '.'); ?></th>
                    <th class="text-right"><?php echo number_format($PpnReturHd, 2, ',', '.'); ?></th>
                    <th class="text-right"><?php echo number_format($PphReturHd, 2, ',', '.'); ?></th>
                    <th class="text-right"><?php echo number_format($GrandTotalRetur, 2, ',', '.'); ?></th>
                </tr>
            </tfoot>

        </table>
    <?php
    }
    ?>

    <input type="number" id="HasilValidasi" value="<?php echo $NilaiValidasi; ?>" hidden>
</div>