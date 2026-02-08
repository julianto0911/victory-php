<?php session_start(); ?>
<div id="Detail_ClosePo_div">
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

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    $StaffAccess = $_SESSION['StaffAccess'];
    $ManagerAccess = $_SESSION['ManagerAccess'];
    $DirectorAccess = $_SESSION['DirectorAccess'];

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../Function/DateTigaDigit.php');
    include('../../../../../../../../Function/MixFuncAll.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);
    if ($NilaiValidasi == 1) {
        $IdPoHd_ClosePo = trim($_POST['IdPoHd_ClosePo']);
        $IdSupplier_ClosePo = trim($_POST['IdSupplier_ClosePo']);
        $IdProject_ClosePo = trim($_POST['IdProject_ClosePo']);

        //echo 'IdPoHd_ClosePo = '.$IdPoHd_ClosePo.'<br>';
        //echo 'IdSupplier_ClosePo = '.$IdSupplier_ClosePo.'<br>';
        //echo 'IdProject_ClosePo = '.$IdProject_ClosePo.'<br>';

        //cek status detail pada tr_po_hd == e
        $q1 = mysqli_query($koneksi, "SELECT 
                                            IdPoHd
                                        FROM
                                            tr_po_hd
                                        WHERE
                                            IdPoHd = '" . $IdPoHd_ClosePo . "' AND 
                                            IdProject = '" . $IdProject_ClosePo . "' AND
                                            IdSupplier = '" . $IdSupplier_ClosePo . "' AND
                                            StatusPoHd = 'e'
        
                                    ");
        $AdaData_q1 = mysqli_num_rows($q1);

        if ($AdaData_q1 == 1) {
            //mengambill datas pada tr_po_request_dt
            $q2 = mysqli_query($koneksi, "SELECT
                                            tr_po_request_dt.IdBarang,
                                            tr_po_request_dt.QtyPoReq,
                                            tr_po_request_dt.QtySupply,
                                            ms_inventory_barang.NmBarang,
                                            ms_inventory_merek.NmMsMerek,
                                            ms_item_satuan.NmMsItemSat
                                        FROM
                                            tr_po_request_dt,
                                            ms_inventory_barang,
                                            ms_inventory_merek,
                                            ms_item_satuan
                                        WHERE
                                            tr_po_request_dt.IdPoHd = '" . $IdPoHd_ClosePo . "' AND
                                            tr_po_request_dt.StatusPoReq in ('f','c') AND
                                            tr_po_request_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                            ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                            ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                        ");
            $ada_q2 = mysqli_num_rows($q2);

            if ($ada_q2 >= 1) {
    ?>
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Items</th>
                                    <th class='text-right'>On Order</th>
                                    <th class='text-right'>On Supply</th>
                                    <th class='bg-danger text-right'>To Close</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($data_q2 = mysqli_fetch_array($q2)) {
                                    $IdBarang = $data_q2['IdBarang'];
                                    $NmBarang = $data_q2['NmBarang'];
                                    $NmMsMerek = $data_q2['NmMsMerek'];
                                    $NmMsItemSat = $data_q2['NmMsItemSat'];

                                    $QtyPoReq = $data_q2['QtyPoReq'];
                                    $QtySupply = $data_q2['QtySupply'];

                                    $QtyClose = $QtyPoReq - $QtySupply;

                                ?>
                                    <tr>
                                        <td>
                                            <qupte class='text-muted'><?php echo $IdBarang; ?></qupte><br><?php echo $NmMsMerek; ?><br><?php echo $NmBarang; ?>
                                        </td>
                                        <td class='text-right'><?php echo number_format($QtyPoReq, 2, ',', '.'); ?><br>
                                            <quote class="text-muted">/<?php echo $NmMsItemSat; ?></quote>
                                        </td>
                                        <td class='text-right'><?php echo number_format($QtySupply, 2, ',', '.'); ?><br>
                                            <quote class="text-muted">/<?php echo $NmMsItemSat; ?></quote>
                                        </td>
                                        <td class='bg-danger text-right'><?php echo number_format($QtyClose, 2, ',', '.'); ?><br>
                                            <quote class="text-muted">/<?php echo $NmMsItemSat; ?></quote>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="CheckDulu_ClosePo" value="true" required>
                                <label class="form-check-label" for="CheckDulu_ClosePo">
                                    <i class="fa-solid fa-triangle-exclamation text-danger"></i>
                                    <quote class="text-danger"> Po yang sudah di close, tidak dapat di kembalikan lagi</quote>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
    <?php
            } else {
                echo '<i class="icon fas fa-exclamation-triangle text-danger"></i> <quote class = "text-danger"> Belum ada pengajuan closing DO dari project </quote>';
            }
        } else {
            //status sudah berybah
            echo '<i class="icon fas fa-exclamation-triangle text-danger"></i> <quote class = "text-danger"> Status transaksi ini sudah berubah. Silahkan refresh browser dan ulangi kembali </quote>';
        }
    }

    ?>
</div>