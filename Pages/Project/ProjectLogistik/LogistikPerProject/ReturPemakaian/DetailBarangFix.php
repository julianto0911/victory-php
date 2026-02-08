<?php
ini_set('session.cookie_lifetime', 0);
session_start();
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
$MyIdJabatan = $IdUserLevel;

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


$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
$IdReturPemakaianHd  = mysqli_real_escape_string($koneksi, trim($_POST['IdReturPemakaianHd']));
$StatusReturCek  = mysqli_real_escape_string($koneksi, trim($_POST['StatusReturCek']));

?>

<br>

<div class="card">
    <div class="card-body">
        <table class="table table-sm table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Sock Out Date</th>
                    <th>Unit</th>
                    <th class="text-right">Qty Stockcard</th>
                    <th class="text-right">Qty Return</th>
                    <th class="text-right">Unit Price</th>
                    <th>Coa Accounting</th>
                    <th>Ref No</th>
                </tr>
            </thead>

            <tbody>
                <?php

                $q1 = mysqli_query($koneksi, "SELECT 
                                                    tr_retur_pemakaian_dt.IdStockcard,
                                                    rpt_stockcard.TglRecord AS TglOut,
                                                    rpt_stockcard.Qty AS QtyOut,
                                                    tr_retur_pemakaian_dt.QtyRetur,
                                                    tr_retur_pemakaian_dt.HppSatuan AS HppOut,
                                                    tr_retur_pemakaian_dt.KdCoaDetail AS KdCoaAccOut,
                                                    rpt_stockcard.DocNo AS DocNoOut,
                                                    ms_item_satuan.NmMsItemSat AS NmMsItemSatOut
                                                FROM
                                                    tr_retur_pemakaian_dt,
                                                    rpt_stockcard,
                                                    ms_item_satuan,
                                                    ms_inventory_barang
                                                WHERE
                                                    tr_retur_pemakaian_dt.IdReturPemakaianHd = '$IdReturPemakaianHd' AND
                                                    rpt_stockcard.IdStockcard = tr_retur_pemakaian_dt.IdStockcard AND
                                                    ms_inventory_barang.IdBarang = rpt_stockcard.IdBarang AND
                                                    ms_item_satuan.IdMsItemSat = ms_inventory_barang.IdMsItemSat


                                                    
                                            ");

                $No = 1;

                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdStockcard = $data_q1['IdStockcard'];
                    $TglOut = $data_q1['TglOut'];
                    $QtyOut = 0 - $data_q1['QtyOut'];
                    $QtyRetur = $data_q1['QtyRetur'];
                    $HppOut  = $data_q1['HppOut'];
                    $KdCoaAccOut  = $data_q1['KdCoaAccOut'];
                    $DocNoOut  = $data_q1['DocNoOut'];
                    $NmMsItemSatOut  = $data_q1['NmMsItemSatOut'];

                    if ($KdCoaAccOut != 0) {
                        //mengambil coa
                        $q21 = mysqli_query($koneksi, "SELECT
                                                            NmCoaDetail AS NmCoaDetailOut
                                                        FROM
                                                            mscoa4_detail
                                                        WHERE
                                                            KdCoaDetail = '" . $KdCoaAccOut . "'
                                                    ");
                        $data_q21 = mysqli_fetch_assoc($q21);
                        $NmCoaDetailOut = $data_q21['NmCoaDetailOut'];

                        $NmCoaTampil = $KdCoaAccOut . ' - ' . $NmCoaDetailOut;
                    } else {
                        $NmCoaTampil = '<quote class="text-danger">Not Set</quote>';
                    }

                ?>
                    <tr>
                        <td><?php echo $No; ?></td>
                        <td><?php echo $IdStockcard; ?></td>
                        <td><?php echo datetoindo($TglOut); ?></td>
                        <td><?php echo $NmMsItemSatOut; ?></td>
                        <td class="text-right">
                            <?php
                            //number pembulatan
                            if (strpos($QtyOut, ".") !== false) {
                                // Is float
                                $decimals = strlen($QtyOut) - (strpos($QtyOut, ".") + 1);
                            } else {
                                // Is integer == no decimals
                                $decimals = 2;
                            }

                            echo number_format($QtyOut, $decimals, ',', '.');
                            ?>
                        </td>

                        <td class="text-right">
                            <?php
                            //number pembulatan
                            if (strpos($QtyRetur, ".") !== false) {
                                // Is float
                                $decimals1 = strlen($QtyRetur) - (strpos($QtyRetur, ".") + 1);
                            } else {
                                // Is integer == no decimals
                                $decimals1 = 2;
                            }

                            echo number_format($QtyRetur, $decimals1, ',', '.');
                            ?>
                        </td>
                        <td class="text-right">
                            <?php
                            //number pembulatan
                            if (strpos($HppOut, ".") !== false) {
                                // Is float
                                $decimals2 = strlen($HppOut) - (strpos($HppOut, ".") + 1);
                            } else {
                                // Is integer == no decimals
                                $decimals2 = 2;
                            }

                            echo number_format($HppOut, $decimals2, ',', '.');
                            ?>
                        </td>
                        <td><?php echo $NmCoaTampil; ?></td>
                        <td><?php echo $DocNoOut; ?></td>
                    </tr>
                <?php
                    $No++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php
        //menga,mbil data header
        $q31 = mysqli_query($koneksi, "SELECT
                                            tr_retur_pemakaian_hd.TglRetur,
                                            tr_retur_pemakaian_hd.KetRetur
                                        FROM
                                            tr_retur_pemakaian_hd
                                        WHERE
                                            tr_retur_pemakaian_hd.IdReturPemakaianHd = '$IdReturPemakaianHd' and
                                            tr_retur_pemakaian_hd.IdProject = '$IdProject'
                                        ");
        $data_q31 = mysqli_fetch_assoc($q31);
        $TglRetur = $data_q31['TglRetur'];
        $KetRetur = $data_q31['KetRetur'];

        ?>
        <div class="row">
            <div class="col-sm-2">
                Return Date
            </div>
            <div class="col-sm">
                : <?php echo DateToIndo($TglRetur); ?>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-2">
                Description
            </div>
            <div class="col-sm">
                : <?php echo $KetRetur; ?>
            </div>
        </div>

    </div>
</div>


<div class="row">
    <div class="col-sm text-right">
        <?php
        if ($StatusReturCek == 'a') {
            if (in_array('108_y', $ValidasiInput)) {
                echo '<input type="submit" class="btn btn-solid btn-outline-danger btn-xs col-1 text-white" name="BttnDelete" id="BttnDelete" value="Delete Record" onclick="return confirm(`Nomor document dan isinya akan dihapus. Apakah anda yakin akan melanjutkan ? `);">';
                echo '<input type="submit" class="btn btn-solid btn-outline-danger btn-xs col-1 text-white" name="BttnReset" id="BttnReset" value="Reset Entry" onclick="return confirm(`Semua record input pada nomor document ini akan di reset ulang. Apakah anda yakin akan melanjutkan ? `);">';
                echo '<input type="submit" class="btn btn-solid btn-outline-success btn-xs col-1 text-white" name="BttnSubmit" id="BttnSubmit" value="Submit Data" onclick="return confirm(`Dengan submit data ini, maka anda akan mengunci data dan data dapat diposting oleh kepala guudang. Apakah anda yakin akan melanjutkan ? `);">';
            }
        } else  if ($StatusReturCek == 'b') {
            if (in_array('108_y', $ValidasiInput)) {
                echo '<input type="submit" class="btn btn-solid btn-outline-success btn-xs col-1 text-white" name="BttnUnsubmit" id="BttnUnsubmit" value="Unsubmit Data" onclick="return confirm(`Anda akan membuka kembali data yang sudah anda submit, Apakah anda yakin akan melanjutkan ?`);">';
            }
            if (in_array('108_y', $ValidasiPost)) {
                echo '<input type="submit" class="btn btn-solid btn-outline-success btn-xs col-1 text-white" name="BttnPost" id="BttnPost" value="Posting" onclick="return confirm(`Anda akan posting data ini, data yang sudah diposting tidak dapat dirubah kembali, Apakah anda yakin akan melanjutkan ?`);">';
            }
        }
        ?>



    </div>
</div>