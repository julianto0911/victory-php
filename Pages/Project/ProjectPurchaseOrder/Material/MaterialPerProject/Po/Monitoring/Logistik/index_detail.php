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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');

$NilaiValidasiAlo = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasiAlo']));
$IdPoHd  = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd']));
$ShipTo = mysqli_real_escape_string($koneksi, trim($_POST['ShipToBawah']));


if ($NilaiValidasiAlo == 1) {
    $NoHead = 1;
    $q4 = mysqli_query($koneksi, "SELECT
                                        IdGrHd,
                                        TglGrHd,
                                        Doc1,
                                        Doc2,
                                        Doc3,
                                        NoSuratJalan,
                                        TglSuratJalan,
                                        PostingDate,
                                        StatusGrHd,
                                        LastUpdateBy,
                                        PostingBy,
                                        IdProject AS IdProjectGr,
                                        IdPayment
                                    FROM
                                        tr_gr_hd
                                    WHERE
                                        IdPoHd = '" . $IdPoHd . "' AND
                                        StatusGrHd in('b','c','v')
                                    ");
    $ada_q4 = mysqli_num_rows($q4);

    if ($ada_q4 <= 0) {
        echo '<i class="fa-solid fa-circle-info"></i>  No logistics transaction for this Order';
    } else {
        while ($data_q4 = mysqli_fetch_array($q4)) {
            $IdGrHd = $data_q4['IdGrHd'];
            $TglGrHd = $data_q4['TglGrHd'];
            $NoSuratJalan = $data_q4['NoSuratJalan'];
            $TglSuratJalan = $data_q4['TglSuratJalan'];
            $PostingDate = $data_q4['PostingDate'];
            $StatusGrHd = $data_q4['StatusGrHd'];

            $Doc1 = $data_q4['Doc1'];
            //$Doc2 = $data_q4['Doc2'];
            //$Doc3 = $data_q4['Doc3'];

            $LastUpdateBy = $data_q4['LastUpdateBy'];
            $PostingBy = $data_q4['PostingBy'];

            $IdProjectGr = $data_q4['IdProjectGr'];
            $IdPayment = $data_q4['IdPayment'];


?>
            <table class="table-sm table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th>
                            <?php
                            if ($StatusGrHd == 'b') {
                                echo '<i class="fa-solid fa-lock-open text-success"></i> <span class="badge badge-success text-xs">OPEN</span> ' . $IdGrHd;
                            } else if ($StatusGrHd == 'c') {
                                echo '<i class="fa-solid fa-lock text-danger"></i> <span class="badge badge-danger text-xs">POST</span> ' . $IdGrHd;
                            } else if ($StatusGrHd == 'v') {
                                echo '<i class="fa-solid fa-ban text-danger"></i> <span class="badge badge-danger text-xs">VOID</span> ' . $IdGrHd;
                            }
                            ?>
                        </th>
                        <th><?php echo 'Pay ID : ' . $IdPayment; ?></th>
                        <th>Stock In @ <?php echo datetoindo($PostingDate); ?></th>
                        <th>Delivery Doc No <?php echo $NoSuratJalan; ?></th>
                        <th>Delivery Doc Date <?php echo datetoindo($TglSuratJalan); ?></th>
                        <th class="text-right">
                            <?php
                            if ($Doc1) {
                            ?>
                                <a href="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $ShipTo . '/' . $Doc1; ?>" target="_blank"><i class="fa-solid fa-folder-open"></i></a>
                            <?php
                            }
                            if ($Doc2) {
                            ?>
                                <a href="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $ShipTo . '/' . $Doc2; ?>" target="_blank"><i class="fa-solid fa-folder-open"></i></a>
                            <?php
                            }
                            if ($Doc3) {
                            ?>
                                <a href="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $ShipTo . '/' . $Doc3; ?>" target="_blank"><i class="fa-solid fa-folder-open"></i></a>
                            <?php
                            }
                            ?>
                        </th>
                        <th>
                            <?php
                            if (in_array('56_y', $ValidasiInput) and $StatusGrHd != 'v') {
                            ?>
                                <a data-toggle="modal" data-target="#Form_EditLogistik" onclick="EditLogistik(<?php echo $NoHead; ?>);" class="btn btn-default btn-xs"><i class="fa-solid fa-gear text-danger"></i></a>
                            <?php
                            }
                            ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="7">
                            <table class="table table-sm table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Code</th>
                                        <th>Item Name</th>
                                        <th class="text-right">Unit</th>
                                        <th class="text-right">Received</th>
                                        <th class="text-right">Cumulative</th>
                                        <th class="text-right">% Cumulative</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    //mengambil data detail
                                    $noDetail = 1;
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                                tr_po_dt.IdBarang,
                                                                                ms_inventory_barang.NmBarang,
                                                                                ms_item_satuan.NmMsItemSat,
                                                                                tr_po_dt.QtyOrder,
                                                                                tr_po_dt.HargaSatuan,
                                                                                tr_po_dt.Subtotal,
                                                                                tr_po_dt.IdPoReqDt
                                                                            FROM
                                                                                tr_po_dt,
                                                                                ms_inventory_barang,
                                                                                ms_item_satuan
                                                                            WHERE
                                                                                tr_po_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                                                tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                                ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                                            ");
                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                        $IdBarang = $data_q2['IdBarang'];
                                        $NmBarang = $data_q2['NmBarang'];
                                        $NmMsItemSat = $data_q2['NmMsItemSat'];
                                        $QtyOrder = $data_q2['QtyOrder'];
                                        $HargaSatuan = $data_q2['HargaSatuan'];

                                        $IdPoReqDt = $data_q2['IdPoReqDt'];


                                        //mengambil data penerimaan barang
                                        $q3 = mysqli_query($koneksi, "SELECT
                                                                                                    tr_gr_dt.QtyTerima,
                                                                                                    tr_gr_dt.FotoBarang,
                                                                                                    tr_po_dt.HargaSatuan
                                                                                                FROM
                                                                                                    tr_gr_dt,
                                                                                                    tr_gr_hd,
                                                                                                    tr_po_dt
                                                                                                WHERE
                                                                                                    tr_gr_dt.IdBarang = '" . $IdBarang . "' AND
                                                                                                    tr_gr_dt.IdGrHd = '" . $IdGrHd . "'  AND
                                                                                                    tr_gr_hd.IdGrHd = tr_gr_dt.IdGrHd AND
                                                                                                    tr_gr_hd.IdPoHd = tr_po_dt.IdPoHd AND
                                                                                                    tr_po_dt.IdBarang = '" . $IdBarang . "' AND
                                                                                                    tr_gr_dt.IdPoReqDt = '" . $IdPoReqDt . "' 
                                                                                                ");

                                        $data_q3 = mysqli_fetch_array($q3);
                                        $QtyTerima_cek = $data_q3['QtyTerima'];
                                        $FotoBarang = $data_q3['FotoBarang'];
                                        //$HargaSatuan = $data_q3['HargaSatuan'];

                                        if ($QtyTerima_cek <= 0) {
                                            $QtyTerima = 0;
                                        } else {
                                            $QtyTerima = $QtyTerima_cek;
                                        }


                                        //mengambil penerimaan sebelum ini
                                        $q3B = mysqli_query($koneksi, "SELECT
                                                                                                    SUM(tr_gr_dt.QtyTerima) AS QtyTerimaBefore
                                                                                                FROM
                                                                                                    tr_gr_dt,
                                                                                                    tr_gr_hd,
                                                                                                    tr_po_dt
                                                                                                WHERE
                                                                                                    tr_gr_dt.IdBarang = '" . $IdBarang . "' AND
                                                                                                    tr_gr_dt.IdGrHd < '" . $IdGrHd . "'  AND
                                                                                                    tr_gr_hd.IdGrHd = tr_gr_dt.IdGrHd AND
                                                                                                    tr_gr_hd.IdPoHd = tr_po_dt.IdPoHd AND
                                                                                                    tr_po_dt.IdBarang = '" . $IdBarang . "' AND
                                                                                                    tr_gr_dt.IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                                                    tr_gr_hd.StatusGrHd != 'v'
                                                                                                
                                                                                                ");
                                        $data_q3B = mysqli_fetch_array($q3B);
                                        $QtyTerimaBefore = $data_q3B['QtyTerimaBefore'];

                                        //echo 'QtyTerimaBefore = '.$QtyTerimaBefore.'<br>';
                                        //echo '$QtyTerima = '.$QtyTerima.'<br>';

                                        $QtyKumulatif = $QtyTerimaBefore + $QtyTerima;

                                        $PersenKumulatif = ($QtyKumulatif / $QtyOrder) * 100;




                                    ?>

                                        <tr>
                                            <td><?php echo $noDetail; ?></td>
                                            <td><?php echo $IdBarang; ?></td>
                                            <td><?php echo $NmBarang; ?></td>
                                            <td class="text-right"><?php echo $NmMsItemSat; ?></td>
                                            <td class="text-right"><?php echo $QtyTerima; ?></td>
                                            <td class="text-right"><?php echo $QtyKumulatif; ?></td>
                                            <td class="text-right"><?php echo number_format($PersenKumulatif, 2, ',', '.'); ?></td>
                                            <td class="text-right"><a href="UploadFile/Logistik/PenerimaanMaterial/Barang/<?php echo $ShipTo . '/' . $FotoBarang; ?>" target="_blank"><i class="fa-solid fa-download"></i></a></td>
                                        </tr>

                                    <?php
                                        $noDetail++;
                                    }
                                    ?>

                                </tbody>
                            </table>

                        </td>
                    </tr>

                </tbody>
            </table>

            <input type="text" id="IdGrHd_ViewLog-<?php echo $NoHead; ?>" value="<?php echo $IdGrHd; ?>" hidden readonly>
            <input type="text" id="NoSuratJalan_ViewLog-<?php echo $NoHead; ?>" value="<?php echo $NoSuratJalan; ?>" hidden readonly>
            <input type="text" id="TglSuratJalan_ViewLog-<?php echo $NoHead; ?>" value="<?php echo DatePendek($TglSuratJalan); ?>" hidden readonly>

            <input type="text" id="InputBy_ViewLog-<?php echo $NoHead; ?>" value="<?php echo $LastUpdateBy; ?>" hidden readonly>
            <input type="text" id="PostingBy_ViewLog-<?php echo $NoHead; ?>" value="<?php echo $PostingBy; ?>" hidden readonly>

            <input type="text" id="IdProjectGr_ViewLog-<?php echo $NoHead; ?>" value="<?php echo $IdProjectGr; ?>" hidden readonly>

            <input type="text" id="ShipTo_ViewLog-<?php echo $NoHead; ?>" value="<?php echo $ShipTo; ?>" readonly hidden>

<?php
            $NoHead++;
        }
    }
}
