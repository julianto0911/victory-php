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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/DateTigaDigit.php');

//defaiult
//$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['c_IdBarang']));
//$Qoh = mysqli_real_escape_string($koneksi, trim($_POST['c_Qoh']));
//$QtyOrder = mysqli_real_escape_string($koneksi, trim($_POST['c_QtyOrder']));
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['c_IdDraftHd']));

if ($IdDraftHd != '') {
?>
    <table class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>Code</th>
                <th>Brand</th>
                <th>Item Description</th>
                <th>Uom</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Unit Price (DPP)</th>
                <th class="text-right">Amount</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            $No = 1;
            $Gt_Dpp = 0;
            $q400 = mysqli_query($koneksi, "
                                        SELECT
                                            tr_material_sales_dt.IdSalesDt,
                                            tr_material_sales_dt.IdBarang,
                                            tr_material_sales_dt.QtyOrder,
                                            ms_inventory_merek.NmMsMerek,
                                            ms_inventory_barang.NmBarang,
                                            ms_item_satuan.NmMsItemSat,
                                            tr_material_sales_dt.UnitPrice,
                                            tr_material_sales_dt.Subtotal,
                                            tr_material_sales_hd.StatusSalesHd AS StatusSalesHdGetData,
                                            tr_material_sales_hd.DppLain AS DppLainGetData,
                                            tr_material_sales_hd.IdPpn AS IdPpnGetData,
                                            tr_material_sales_hd.IdPph AS IdPphGetData,
                                            tax_ppn.KetTax AS KetPpnGetData,
                                            tax_pph.KetTax AS KetPphGetData,
                                            tr_material_sales_hd.NilaiPpn AS NilaiPpnGetData,
                                            tr_material_sales_hd.NilaiPph AS NilaiPphGetData,
                                            tr_material_sales_hd.misc AS MiscGetData,
                                            tr_material_sales_hd.TotalInv AS TotalInvGetData
                                        FROM
                                            tr_material_sales_dt
                                            JOIN ms_inventory_barang ON tr_material_sales_dt.IdBarang = ms_inventory_barang.IdBarang
                                            JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                            JOIN ms_item_satuan ON ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                            JOIN tr_material_sales_hd ON tr_material_sales_dt.IdDraftHd = tr_material_sales_hd.IdDraftHd
                                            LEFT JOIN ms_tax AS tax_ppn ON tr_material_sales_hd.IdPpn = tax_ppn.IdTax
                                            LEFT JOIN ms_tax AS tax_pph ON tr_material_sales_hd.IdPph = tax_pph.IdTax
                                        WHERE
                                            tr_material_sales_dt.IdDraftHd = '$IdDraftHd'
                                    ");




            while ($data_q400 = mysqli_fetch_assoc($q400)) {
                $IdSalesDt = $data_q400['IdSalesDt'];
                $IdBarang = $data_q400['IdBarang'];
                $QtyOrder = $data_q400['QtyOrder'];
                $NmMsMerek = $data_q400['NmMsMerek'];
                $NmBarang  = $data_q400['NmBarang'];
                $NmMsItemSat = $data_q400['NmMsItemSat'];

                $UnitPrice = $data_q400['UnitPrice'];
                $Subtotal = $data_q400['Subtotal'];

                $StatusSalesHdGetData = $data_q400['StatusSalesHdGetData'];

                $Gt_Dpp = $Gt_Dpp + $Subtotal;

                //nilai
                $DppLainGetData = $data_q400['DppLainGetData'];

                //PPN
                $IdPpnGetData = $data_q400['IdPpnGetData'];
                $KetPpnGetData = $data_q400['KetPpnGetData'];
                $NilaiPpnGetData = $data_q400['NilaiPpnGetData'];

                //PPH
                $IdPphGetData = $data_q400['IdPphGetData'];
                $KetPphGetData = $data_q400['KetPphGetData'];
                $NilaiPphGetData = $data_q400['NilaiPphGetData'];

                $MiscGetData = $data_q400['MiscGetData'];
                $TotalInvGetData = $data_q400['TotalInvGetData'];

                echo "
                        <tr>
                            <td>$No</td>
                            <td>$IdBarang</td>
                            <td>$NmMsMerek</td>
                            <td>$NmBarang</td>
                            <td>$NmMsItemSat</td>
                            <td class='text-right'>" . number_format($QtyOrder, 2) . "</td>
                            <td class='text-right'>" . number_format($UnitPrice, 2) . "</td>
                            <td class='text-right'>" . number_format($Subtotal, 2) . "</td>
                            <td style='width:2%' class='text-right'>
                ";

                if ($StatusSalesHdGetData == 'a') {
                    echo "<a data-toggle='modal' data-target='#Form_DelItems' onclick='BttnDelItems($No)' class='btn btn-danger btn-xs text-center'><i class='fa-solid fa-trash-can'></i></a>";
                }

                echo "      </td>
                        </tr>
                ";

                echo "<input type = 'number' id='IdSalesDt_ViewDt-$No' value='$IdSalesDt' hidden readonly>";

                $No++;
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">Untaxed Amount / 未含税金额</th>
                <th colspan="2" class="text-right"><?php echo number_format($Gt_Dpp, 2); ?></th>
                <th></th>
            </tr>

            <?php
            if ($StatusSalesHdGetData == 'd') {
            ?>
                <tr>
                    <th colspan='6' class='text-right'>PPN 英文</th>

                    <th colspan='2'>
                        <select id="IdPpn" class="form-control form-control-sm" required>
                            <option value="" selected disabled>Select</option>
                            <?php
                            $qPpn = mysqli_query($koneksi, "SELECT IdTax as IdPpn, KetTax as KetPpn, NilaiTax AS PersenPpn, KoefDpp FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' ORDER BY NmTax");
                            while ($data_qPpn = mysqli_fetch_array($qPpn)) {
                                $IdPpn = $data_qPpn['IdPpn'];
                                $KetPpn = $data_qPpn['KetPpn'];
                                $PersenPpn = $data_qPpn['PersenPpn'];
                                $KoefDpp = $data_qPpn['KoefDpp'];

                                echo "<option value='$IdPpn,$PersenPpn,$KoefDpp'>$KetPpn</option>";
                            }
                            ?>
                        </select>
                    </th>

                    <th></th>
                </tr>

                <tr>
                    <th colspan='6' class='text-right'>PPh 所得税</th>
                    <th colspan='2'>
                        <select id="IdPph" class="form-control form-control-sm" required>
                            <option value="" selected disabled>Select</option>
                            <?php
                            $qPph = mysqli_query($koneksi, "SELECT IdTax as IdPph, KetTax as KetPph, NilaiTax AS PersenPph, PotPut FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH' ORDER BY NmTax");
                            while ($data_qPph = mysqli_fetch_array($qPph)) {
                                $IdPph = $data_qPph['IdPph'];
                                $PersenPph = $data_qPph['PersenPph'];
                                $KetPph = $data_qPph['KetPph'];
                                $PotPut = $data_qPph['PotPut'];
                                echo "<option value='$IdPph,$PersenPph,$PotPut'>$KetPph</option>";
                            }
                            ?>
                        </select>
                    </th>
                    <th></th>
                </tr>
            <?php
            } else if ($StatusSalesHdGetData == 'e' or $StatusSalesHdGetData == 'f') {
                echo "
                    <tr>
                        <th colspan='6' class='text-right' style='border: none;'>DPP Nilai Lain</th>
                        <th colspan='2' class='text-right' style='border: none;'>" . number_format($DppLainGetData, 2) . "</th>
                        <th style='border: none;'></th>
                    </tr>

                    <tr>
                        <th colspan='6' class='text-right' style='border: none;'>$KetPpnGetData</th>
                        <th colspan='2' class='text-right' style='border: none;'>" . number_format($NilaiPpnGetData, 2) . "</th>
                        <th style='border: none;'></th>
                    </tr>

                    <tr>
                        <th colspan='6' class='text-right' style='border: none;'>$KetPphGetData</th>
                        <th colspan='2' class='text-right' style='border: none;'>" . number_format($NilaiPphGetData, 2) . "</th>
                        <th style='border: none;'></th>
                    </tr>

                    <tr>
                        <th colspan='6' class='text-right' style='border: none;'>Misc</th>
                        <th colspan='2' class='text-right' style='border: none;'>" . number_format($MiscGetData, 2) . "</th>
                        <th style='border: none;'></th>
                    </tr>

                    <tr>
                        <th colspan='6' class='text-right'>Grand Total</th>
                        <th colspan='2' class='text-right'>" . number_format($TotalInvGetData, 2) . "</th>
                        <th style='border: none;'></th>
                    </tr>
                ";
            }
            ?>

        </tfoot>
    </table>
    <input type="number" id="TotalDpp_Form" value="<?php echo $Gt_Dpp; ?>" hidden readonly>

    <script>
        function BttnDelItems(id) {
            $("#PesanError_DelItems, #BtnReset_DelItems, #Loading_DelItems").hide();
            $("#ModalTitle_DelItems").html("Delete Items");
            $('#Form_DelItems').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdDraftHd_Form = $("#IdDraftHd_Form").val();
            $("#IdDraftHd_FormDelItems").val(IdDraftHd_Form).attr("readonly", "readonly");

            var PakaiRap_view = $("#PakaiRap_view").val();
            $("#PakaiRap_FormDelItems").val(PakaiRap_view).attr("readonly", "readonly");

            var TabWindow_view = $("#TabWindow_view").val();
            $("#TabWindow_FormDelItems").val(TabWindow_view).attr("readonly", "readonly");

            var IdProjectDefault_view = $("#IdProjectDefault_view").val();
            $("#IdProjectDefault_FormDelItems").val(IdProjectDefault_view).attr("readonly", "readonly");

            //contetn
            var IdCustomer_Form = $("#IdCustomer_Form").val();
            $("#IdCustomer_FormDelItems").val(IdCustomer_Form).attr("readonly", "readonly");

            var IdSalesDt_ViewDt = $("#IdSalesDt_ViewDt-" + id).val();
            $("#IdSalesDt_FormDelItems").val(IdSalesDt_ViewDt).attr("readonly", "readonly");
        }
    </script>

<?php
}
