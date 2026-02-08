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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/DateTigaDigit.php');
include('../../../../../Function/MixFuncAll.php');

$Keywords_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_Keywords']));
$TglAwal_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAwal']));
$TglAkhir_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhir']));
$TabSet = mysqli_real_escape_string($koneksi, trim($_POST['c_TabSet']));

// ubah format YYYY-MM-DD → DDMMYYYY
$TglAwalNama  = date("dmY", strtotime($TglAwal_Form));
$TglAkhirNama = date("dmY", strtotime($TglAkhir_Form));

$NamaFile = 'Dpo_' . $TglAwalNama . '_' . $TglAkhirNama;

if ($Keywords_Form or ($TglAwal_Form and $TglAkhir_Form)) {
    if ($Keywords_Form == '') {
        $Keywords = '%';
    } else {
        $Keywords = '%' . $Keywords_Form . '%';
    }

    if ($TglAwal_Form != '') {
        $TglAwal =  TglMysql_Vuk($TglAwal_Form);
    } else {
        $TglAwal = '1990-01-01';
    }

    if ($TglAkhir_Form != '') {
        $TglAkhir =  TglMysql_Vuk($TglAkhir_Form);
    } else {
        $TglAkhir = '3000-12-31';
    }

    /*
    Dpo_1 
        d == po release
        g == on reimburse ==> sidah ada nomor reimburse
        h ==> paid
    Dpo_2
        a == used
    Dpo_3
        a == used
    tr_dpo_reim_hd
        e == reimburse paid
    */
    $qAll = mysqli_query($koneksi, "SELECT
                                        tr_dpo_1.TglDpo1 AS TglDpo,
                                        tr_project.NmProject,
                                        tr_dpo_1.IdProject,
                                        tr_dpo_2.IdSupplier,
                                        ms_supplier.NmSupplier,
                                        tr_dpo_3.IdBarang,
                                        tr_dpo_3.Qty,
                                        tr_dpo_3.NilaiDpp,
                                        tr_dpo_3.SubtotalDpp,
                                        tr_dpo_3.NilaiPpn,
                                        tr_dpo_3.NilaiPph,
                                        tr_dpo_3.KetDpo3 AS KetReq,
                                        ms_inventory_barang.NmBarang,
                                        tr_dpo_1.IdDpoReimHd,
                                        tr_dpo_1.IdDpo1,
                                        tr_dpo_2.IdDpo2

                                    FROM
                                        tr_dpo_1
                                        JOIN tr_project ON tr_dpo_1.IdProject = tr_project.IdProject
                                        JOIN tr_dpo_2 ON tr_dpo_1.IdDpo1 = tr_dpo_2.IdDpo1
                                        JOIN tr_dpo_3 ON tr_dpo_2.IdDpo2 = tr_dpo_3.IdDpo2
                                        JOIN ms_supplier ON tr_dpo_2.IdSupplier = ms_supplier.IdSupplier
                                        JOIN ms_inventory_barang ON tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang
                                    WHERE
                                        tr_dpo_1.TglDpo1 BETWEEN '$TglAwal' AND '$TglAkhir' AND 
                                        tr_dpo_1.IdDpoReimHd LIKE '$Keywords' AND
                                        tr_dpo_1.StatusDpo1 IN('d','g','h') AND
                                        tr_dpo_2.StatusDpo2 = 'a' AND
                                        tr_dpo_3.StatusDpo3 = 'a'
                                    ");

    $ada_qAll = mysqli_num_rows($qAll);

    if ($ada_qAll == 0) {
        echo 'No Data Recorded';
    } else {

        $DpoList = [];
        $t01 = mysqli_query($koneksi, "SELECT
                                            tr_dpo_reim_hd.IdDpoReimHd,
                                            tr_ncb_hd.IdMsVoucher,
                                            tr_ncb_payment.TglBayar
                                        FROM
                                            tr_dpo_reim_hd
                                            JOIN tr_ncb_payment ON tr_dpo_reim_hd.NoReffBayar = tr_ncb_payment.IdNcbHd
                                            JOIN tr_ncb_hd ON tr_ncb_payment.IdNcbHd = tr_ncb_hd.IdNcbHd
                                        WHERE
                                            tr_dpo_reim_hd.StatusDpoReimHd = 'e' AND
                                            tr_ncb_payment.StatusNcbPayment = 'b'
                                        
                                    ");
        while ($row = mysqli_fetch_assoc($t01)) {
            $entry = [
                'TglBayar'         => $row['TglBayar'],
                'IdMsVoucher'      => $row['IdMsVoucher'],
            ];

            $DpoList[$row['IdDpoReimHd']] = $entry;
        }


        echo '  <div class="card">';
        echo '      <div class="card-body">';
        echo '          <div class="table-responsive">';
        echo '              <table class="table table-sm table-hover text-nowrap " id="TableIdPurchase' . $TabSet . '">';
        echo '                  <thead>';
        echo '                      <tr>';
        echo '                          <th>Date</th>';
        echo '                          <th>PO No</th>';
        echo '                          <th>Inv ID</th>';
        echo '                          <th>Reimburse No</th>';
        echo '                          <th>Reimburse Date</th>';
        echo '                          <th>Voucher No</th>';

        echo '                          <th>Project ID</th>';
        echo '                          <th>Project Name</th>';
        echo '                          <th>Vendor ID</th>';
        echo '                          <th>Vendor Name</th>';

        echo '                          <th>Item Code</th>';
        echo '                          <th>Item Name</th>';
        echo '                          <th>Request Desc</th>';

        echo '                          <th class="text-right">Qty</th>';
        echo '                          <th class="text-right">Dpp</th>';
        echo '                          <th class="text-right">Subtotal</th>';
        echo '                          <th class="text-right">PPN</th>';
        echo '                          <th class="text-right">PPH</th>';
        echo '                          <th class="text-right">Total</th>';
        echo '                      </tr>';
        echo '                  </thead>';
        echo '                  <tbody>';




        while ($data_qAll = mysqli_fetch_assoc($qAll)) {
            $TglDpo = $data_qAll['TglDpo'];
            $IdProject = $data_qAll['IdProject'];
            $NmProject = $data_qAll['NmProject'];
            $IdSupplier = $data_qAll['IdSupplier'];
            $NmSupplier = $data_qAll['NmSupplier'];

            $IdBarang  = $data_qAll['IdBarang'];
            $NmBarang  = $data_qAll['NmBarang'];
            $KetReq  = $data_qAll['KetReq'];

            $Qty  = $data_qAll['Qty'];
            $NilaiDpp  = $data_qAll['NilaiDpp'];
            $SubtotalDpp  = $data_qAll['SubtotalDpp'];
            $NilaiPpn = $data_qAll['NilaiPpn'];
            $NilaiPph = $data_qAll['NilaiPph'];

            $IdDpoReimHd  = $data_qAll['IdDpoReimHd'];
            $IdDpo1 = $data_qAll['IdDpo1'];
            $PoNo = 'DPL/' . $IdDpo1;

            $IdDpo2  = $data_qAll['IdDpo2'];

            //payment reimburse
            if (isset($DpoList[$IdDpoReimHd])) {
                $TglBayar = $DpoList[$IdDpoReimHd]['TglBayar'];
                $IdMsVoucher = $DpoList[$IdDpoReimHd]['IdMsVoucher'];
            } else {
                $TglBayar = '-';
                $IdMsVoucher = '-';
            }

            echo "
                <tr>
                    <td data-order='$TglDpo' data-search='$TglDpo'>" . DateTigaDigit($TglDpo) . "</td>
                    <td>$PoNo</td>
                    <td>$IdDpo2</td>
                    <td>$IdDpoReimHd</td>

                    <td data-order='$TglBayar' data-search='$TglBayar'>" . DateTigaDigit($TglBayar) . "</td>
                    <td>$IdMsVoucher</td>

                    <td>$IdProject</td>
                    <td>$NmProject</td>
                    <td>$IdSupplier</td>
                    <td>$NmSupplier</td>

                    <td>$IdBarang</td>
                    <td>$NmBarang</td>
                    <td>$KetReq</td>


                    <td class ='text-right'>" . fmtQty2($Qty) . "</td>
                    <td class ='text-right'>" . fmtQty2($NilaiDpp) . "</td>
                    <td class ='text-right'>" . fmtQty2($SubtotalDpp) . "</td>
                    <td class ='text-right'>" . fmtQty2($NilaiPpn) . "</td>
                    <td class ='text-right'>" . fmtQty2($NilaiPph) . "</td>
                    <td class ='text-right'>" . fmtQty2($SubtotalDpp) . "</td>
                </tr>
            ";
        }


        echo '                  </tbody>';
        echo '              </table>';
        echo '          </div>';
        echo '      </div>';
        echo '  </div>';
    }
}


?>
<!-- table prop -->
<script>
    $(function() {

        var namaFile = "<?= $NamaFile ?>";
        var Judul = 'Direct PO List';

        $("#TableIdPurchase<?php echo $TabSet; ?>").DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": false,
            "order": [
                [0, "asc"],
                [1, "asc"]
            ],
            buttons: [{
                    extend: "copy",
                    className: "btn-xs mr-2"
                },
                {
                    extend: "csv",
                    className: "btn-xs mr-2",
                    title: namaFile
                },
                {
                    extend: "excel",
                    className: "btn-xs mr-2",
                    title: namaFile
                },
                {
                    extend: "pdf",
                    className: "btn-xs mr-2",
                    title: namaFile
                },
                {
                    extend: "print",
                    className: "btn-xs mr-2",
                    title: Judul,
                    customize: function(win) {
                        $(win.document.head).append(`
                                <style>
                                        @page {
                                        size: auto;   /* wajib, supaya orientasi muncul kembali */
                                    }

                                    @media print {
                                        tfoot {
                                            display: table-row-group;
                                        }
                                        thead {
                                            display: table-header-group;
                                        }
                                    }
                                </style>
                            `);
                    }
                }
            ]
        }).buttons().container().appendTo('#TableIdPurchase<?php echo $TabSet; ?>_wrapper .col-md-6:eq(0)');

        $("#loaderIcon-Broker<?php echo $TabSet; ?>").hide();
    });
</script>