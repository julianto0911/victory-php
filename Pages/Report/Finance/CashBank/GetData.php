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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/MinusKurung.php');
include('../../../../Function/DateTigaDigit.php');

$TglAwalFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglAwalFilter'])));
$TglAkhirFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhirFilter'])));
$MixBankFilter = (mysqli_real_escape_string($koneksi, trim($_POST['c_MixBankFilter_FormAdd'])));


if ($MixBankFilter != '' and $TglAwalFilter != '--' and $TglAkhirFilter != '--') {
    echo '<div id="ResultId">';
    echo '<div class="card">
            <div class="card-body">
            ';

    echo '<table class="table table-sm table-hover" style="width: 100%;" id="TableData">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>No</th>';
    echo '<th>ID</th>';
    echo '<th>Voucher</th>';
    echo '<th>Type</th>';
    echo '<th>Date</th>';
    echo '<th>Counterparty</th>';


    echo '<th>Status</th>';
    echo '<th>Channel</th>';
    echo '<th  class="text-right">Amount</th>';

    echo '</th>';
    echo '</thead>';
    echo '<tbody>';


    //========> INFLOW
    $No = 1;
    if ($MixBankFilter == 1) {
        $q00 = mysqli_query($koneksi, "SELECT
                                            tr_ncb_hd.IdNcbHd AS IdTransaksi,
                                            tr_ncb_hd.KeluarMasuk AS TypeTransaksi,
                                            tr_ncb_hd.TglNcbHd AS TglTransaksi,
                                            tr_ncb_hd.IdSupplier AS IdVendCustTransaksi,
                                            tr_ncb_hd.IdMsVoucher AS VoucherTransaksi,
                                            tr_ncb_hd.TotalNcbHd AS TotalTransaksi,
                                            tr_ncb_hd.TipeTransHd,
                                            tr_ncb_hd.StatusNcbHd AS StatusTransaksi,
                                            tr_ncb_hd.CashBank AS CashBankUtama,
                                            tr_ncb_hd.IdCashBankDetail AS CashBankDetail,
                                            tr_ncb_hd.KeluarMasuk 
                                        FROM
                                            tr_ncb_hd 
                                        WHERE
                                            tr_ncb_hd.KeluarMasuk = 'M' AND
                                            tr_ncb_hd.TglNcbHd between '$TglAwalFilter' and '$TglAkhirFilter' 
                                        ORDER BY
                                            tr_ncb_hd.TglNcbHd
                                    ");
    }

    //========> OUTFLOW
    else  if ($MixBankFilter == 2) {
        $q00 = mysqli_query($koneksi, "SELECT
                                            tr_ncb_hd.IdNcbHd AS IdTransaksi,
                                            tr_ncb_hd.KeluarMasuk AS TypeTransaksi,
                                            tr_ncb_hd.TglNcbHd AS TglTransaksi,
                                            tr_ncb_hd.IdSupplier AS IdVendCustTransaksi,
                                            tr_ncb_hd.IdMsVoucher AS VoucherTransaksi,
                                            tr_ncb_hd.TotalNcbHd AS TotalTransaksi,
                                            tr_ncb_hd.TipeTransHd,
                                            tr_ncb_hd.StatusNcbHd AS StatusTransaksi,
                                            tr_ncb_hd.CashBank AS CashBankUtama,
                                            tr_ncb_hd.IdCashBankDetail AS CashBankDetail,
                                            tr_ncb_hd.KeluarMasuk 
                                        FROM
                                            tr_ncb_hd 
                                        WHERE
                                            tr_ncb_hd.KeluarMasuk = 'K' AND
                                            tr_ncb_hd.TglNcbHd between '$TglAwalFilter' and '$TglAkhirFilter' 
                                        ORDER BY
                                            tr_ncb_hd.TglNcbHd
                                    ");
    }



    while ($data_q00 = mysqli_fetch_assoc($q00)) {
        
        //echo '$TipeTransHd = '.$TipeTransHd.'<br>';

        $IdTransaksi = $data_q00['IdTransaksi'];
        $TypeTransaksi = $data_q00['TypeTransaksi'];
        $TipeTransHd = $data_q00['TipeTransHd'];
        
        if ($TypeTransaksi == 'M') {
            $TypeTransaksiKata = 'Inflow';
            $Link = '<a href="media?page=d233&' . ('detail_1=1&detail_2=' . $KeluarMasuk . '&detail_3=' . $IdTransaksi . '&detail_4=' . $TipeTransHd) . '" style="color: inherit; text-decoration: none;" target="_blank">' . $IdTransaksi . '</a>';
        } else if ($TypeTransaksi == 'K') {
            $TypeTransaksiKata = 'Outflow';
            $Link = '<a href="media?page=d232&' . ('detail_1=2&detail_2=' . $KeluarMasuk . '&detail_3=' . $IdTransaksi . '&detail_4=' . $TipeTransHd) . '" style="color: inherit; text-decoration: none;" target="_blank">' . $IdTransaksi . '</a>';
        }

        $TglTransaksi = $data_q00['TglTransaksi'];
        $IdVendCustTransaksi = $data_q00['IdVendCustTransaksi'];
        $NmVendCustTransaksi = $data_q00['NmVendCustTransaksi'];
        $VoucherTransaksi  = $data_q00['VoucherTransaksi'];
        $TotalTransaksi  = $data_q00['TotalTransaksi'];

        $TipeTransHd  = $data_q00['TipeTransHd'];

        $KeluarMasuk = $data_q00['KeluarMasuk'];

        //LAWAN TRANSAKSI
        //in
        if ($KeluarMasuk == 'M') {
            if ($TipeTransHd == 'I') {
                $parts = explode(",", $IdVendCustTransaksi);
                $IdPc = $parts[1];
                $q01 = mysqli_query($koneksi, "SELECT
                                                NmMsKas AS NmVendCustTransaksi
                                            FROM
                                                ms_kas
                                            WHERE
                                                ms_kas.IdMsKas = '$IdPc'
                                        ");
            } else if ($TipeTransHd == 'E' or $TipeTransHd == 'C'  or $TipeTransHd == 'O') {
                //inflo selain dari retur vendor 
                $q01 = mysqli_query($koneksi, "SELECT
                                                NmCustomer AS NmVendCustTransaksi
                                            FROM
                                                ms_customer
                                            WHERE
                                                IdCustomer = '$IdVendCustTransaksi';
                                        ");
            } else {
                //retur dari vendor
                $q01 = mysqli_query($koneksi, "SELECT
                                                NmSupplier AS NmVendCustTransaksi
                                            FROM
                                                ms_supplier
                                            WHERE
                                                IdSupplier = '$IdVendCustTransaksi';
                                        ");
            }
        }


        //out
        else if ($KeluarMasuk == 'K') {
            if ($TipeTransHd == 'V' or $TipeTransHd == 'E') {
                $q01 = mysqli_query($koneksi, "SELECT
                                                NmSupplier AS NmVendCustTransaksi
                                            FROM
                                                ms_supplier
                                            WHERE
                                                IdSupplier = '$IdVendCustTransaksi';
                                        ");

                if (mysqli_num_rows($q01) == 0) { // <--- cek kalau TIDAK ADA di supplier
                    $q01 = mysqli_query($koneksi, "SELECT NmMandor AS NmVendCustTransaksi FROM ms_mandor WHERE IdMandor = '$IdVendCustTransaksi'");
                }
            } else if ($TipeTransHd == 'I') {
                $parts = explode(",", $IdVendCustTransaksi);
                $IdPc = $parts[1];
                $q01 = mysqli_query($koneksi, "SELECT
                                                NmMsKas AS NmVendCustTransaksi
                                            FROM
                                                ms_kas
                                            WHERE
                                                ms_kas.IdMsKas = '$IdPc'
                                        ");
            }
        }



        $data_q01 = mysqli_fetch_assoc($q01);
        $NmVendCustTransaksi = $data_q01['NmVendCustTransaksi'];

        $StatusTransaksi =  $data_q00['StatusTransaksi'];
            if ($StatusTransaksi == 'a') {
                $StatusKata = '<i class="fa-solid fa-lock-open text-info"></i> Open';
            } else if ($StatusTransaksi == 'g') {
                $StatusKata = '<i class="fa-solid fa-lock text-success"></i> Saved';
            } else if ($StatusTransaksi == 'b') {
                $StatusKata = '<i class="fa-solid fa-lock text-success"></i> Submitted';
            } else if ($StatusTransaksi == 'c') {
                $StatusKata = '<i class="fa-solid fa-lock text-warning"></i> Voucher Issued';
            } else if ($StatusTransaksi == 'd') {
                $StatusKata = '<i class="fa-solid fa-lock text-purple"></i>  On Payment';
            } else if ($StatusTransaksi == 'e') {
                $StatusKata = '<i class="fa-solid fa-lock text-danger"></i>  Completed';
            }
       
        
        
    
        $CashBankUtama =  $data_q00['CashBankUtama'];
        $CashBankDetail =  $data_q00['CashBankDetail'];
        if ($CashBankUtama == 'bank') {
            $q02 = mysqli_query($koneksi, "SELECT NmMsBank, KetMsBank as NmCashBankDetail, NoRekening FROM ms_bank WHERE IdMsBank = '$CashBankDetail'");
        } else if ($CashBankUtama == 'cash') {
            $q02 = mysqli_query($koneksi, "SELECT NmMsKas AS NmCashBankDetail FROM ms_kas WHERE IdMsKas = '$CashBankDetail'");
        }

        $data_q02 = mysqli_fetch_assoc($q02);
        $NmCashBankDetail = $data_q02['NmCashBankDetail'];


        echo '<tr>';
        echo '<td>' . $No . '</td>';
        echo '<td>' . $Link . '</td>';
        echo '<td>' . $VoucherTransaksi . '</td>';
        echo '<td>' . $TypeTransaksiKata . '</td>';
        echo '<td>' . DateTigaDigit($TglTransaksi) . '</td>';
        echo '<td>' . $IdVendCustTransaksi . ' - ' . $NmVendCustTransaksi .'-' .$TipeTransHd.'</td>';
        echo '<td>' . $StatusKata . '</td>';
        echo '<td>' . $NmCashBankDetail . '</td>';
        echo '<td class="text-right">' . number_format($TotalTransaksi, 2) . '</td>';
        echo '</tr>';

        $No++;
    }


    echo '</tbody>';
    echo '</table>';

    echo '</div>';
    echo '</div>';
    echo '</div>';
}

?>


<script>
    $(function() {
        $('#TableData').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "language": {
                "decimal": ",",
                "thousands": "."
            },
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#TableData_wrapper .col-md-6:eq(0)');

        $("#loaderIcon-Broker").hide();
    });
</script>