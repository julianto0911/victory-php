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
include('../../../../Function/CompressImage.php');
include('../../../../Function/Terbilang.php');


date_default_timezone_set('Asia/Jakarta');
 

$IdInvHd = $_GET['detail_1'];

//ambil data
$q1 = mysqli_query($koneksi, "SELECT
                                tr_inv_hd.StatusInvHd,
                                tr_inv_hd.TglInv,
                                tr_inv_hd.IdProject,
                                tr_project.NmProject,
                                tr_inv_hd.InvDueDate,
                                tr_inv_hd.TransCode,
                                tr_inv_hd.StatusCode,
                                tr_inv_hd.NoFaktur,
                                tr_inv_hd.IdCustomer,
                                ms_customer.NmCustomer,
                                ms_customer.AlmtCust,
                                ms_customer.TelpCust,
                                ms_customer.EmailCust,
                                ms_customer.Npwp,
                                ms_customer.Gelar,
                                tr_inv_hd.TotalDpp,
                                tr_inv_hd.IdPpn,
                                tr_inv_hd.IdPph,
                                tr_inv_hd.NilaiPpn,
                                tr_inv_hd.NilaiPph,
                                tr_inv_hd.TotalInv,
                                tr_inv_hd.IdCurrency,
                                sys_currency.NmCurrency,
                                ms_bank.NmMsBank,
                                ms_bank.NoRekening,
                                ms_bank.NmRekening,
                                ms_bank.CabangRekening,
                                ms_bank.Swift,
                                tr_inv_hd.DppNilaiLain,
                                tr_inv_hd.IdMsBankIn2
                            FROM
                                tr_inv_hd,
                                tr_project,
                                ms_customer,
                                sys_currency,
                                ms_bank
                            WHERE
                                tr_inv_hd.IdInvHd = '$IdInvHd' AND
                                tr_inv_hd.IdProject = tr_project.IdProject and
                                tr_inv_hd.StatusInvHd in ('c','d','e') AND
                                tr_inv_hd.IdCustomer = ms_customer.IdCustomer AND
                                sys_currency.IdCurrency = tr_inv_hd.IdCurrency AND
                                ms_bank.IdMsBank  = tr_inv_hd.IdMsBankIn

                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusInvHd = $data_q1['StatusInvHd'];
$TglInv = $data_q1['TglInv'];
$InvDueDate = $data_q1['InvDueDate'];
$NmProject = $data_q1['NmProject'];
$NmCurrency = $data_q1['NmCurrency'];

$TransCode = $data_q1['TransCode'];
$StatusCode = $data_q1['StatusCode'];
$NoFaktur = $data_q1['NoFaktur'];

$StatusCodenew = str_pad($StatusCode, 2, '0', STR_PAD_LEFT);

$NoSeri = $TransCode . $StatusCodenew  . $NoFaktur;

$Gelar_dba = $data_q1['Gelar'];
if($Gelar_dba != 'NONE'){
    $Gelar = ', '.$Gelar_dba;
}
else {
    $Gelar = '';
}

$IdCustomer = $data_q1['IdCustomer'];
$NmCustomer = $data_q1['NmCustomer'];
$AlmtCust = $data_q1['AlmtCust'];
$TelpCust = $data_q1['TelpCust'];
$EmailCust = $data_q1['EmailCust'];
$Npwp = $data_q1['Npwp'];

$TotalDpp  = $data_q1['TotalDpp'];
$NilaiPpn  = $data_q1['NilaiPpn'];
$NilaiPph  = $data_q1['NilaiPph'];
$TotalInv  = $data_q1['TotalInv'];

$DppNilaiLain  = $data_q1['DppNilaiLain'];

$IdPpn  = $data_q1['IdPpn'];
$qPpn = mysqli_query($koneksi, "SELECT
                                    KetTax AS KetPpn
                                FROM
                                    ms_tax
                                WHERE
                                    ms_tax.IdTax = '" . $IdPpn . "'
                            ");
$data_qPpn = mysqli_fetch_array($qPpn);
$KetPpn = $data_qPpn['KetPpn'];

$IdPph  = $data_q1['IdPph'];
$qPph = mysqli_query($koneksi, "SELECT
                                    KetTax AS KetPph
                                FROM
                                    ms_tax
                                WHERE
                                    ms_tax.IdTax = '" . $IdPph . "'
                            ");
$data_qPph = mysqli_fetch_array($qPph);
$KetPph = $data_qPph['KetPph'];

//bank
$NmMsBank = $data_q1['NmMsBank'];
$NoRekening = $data_q1['NoRekening'];
$NmRekening = $data_q1['NmRekening'];
$CabangRekening = $data_q1['CabangRekening'];
$Swift = $data_q1['Swift'];



//bank2
$IdMsBankIn2 = $data_q1['IdMsBankIn2'];
$q30 = mysqli_query($koneksi, "SELECT
                                    ms_bank.NmMsBank,
                                    ms_bank.NoRekening,
                                    ms_bank.NmRekening,
                                    ms_bank.CabangRekening,
                                    ms_bank.Swift
                                FROM
                                    ms_bank
                                WHERE
                                    ms_bank.IdMsBank = '$IdMsBankIn2'
                                ");
$data_q30 = mysqli_fetch_assoc($q30);
$NmMsBank2 = $data_q30['NmMsBank'];
$NoRekening2 = $data_q30['NoRekening'];
$NmRekening2 = $data_q30['NmRekening'];
$CabangRekening2 = $data_q30['CabangRekening'];
$Swift2 = $data_q30['Swift'];



//echo 'IdMsBankIn2 = ' . $IdMsBankIn2;



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php
        if ($StatusInvHd == c) {
            echo 'PROFORMA | ' . $IdInvHd;
        } else if ($StatusInvHd == 'd') {
            echo 'INVOICE | ' . $IdInvHd;
        }
        ?>
    </title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <script src="../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

    <style>
        @media print {
            .table th {
                background-color: #08204d !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>

    <!-- kertas print -->
    <style media="print">
        @page {
            size: auto;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <section class="invoice">
            <!-- header -->
            <div class="row">
                <div class="col-4">
                    <img src="../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                </div>
                <div class="col-8">
                    <div class="row">
                        <div class="col-12 text-right">
                            <?php
                            if ($StatusInvHd == 'c') {
                                echo '<h3 class="text-bold">PROFORMA INVOICE</h3>';
                            } else if ($StatusInvHd == 'd') {
                                echo '<h3 class="text-bold">COMMERCIAL INVOICE</h3>';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"></div>
                        <div class="col-3 text-muted">No</div>
                        <div class="col-6 text-right">
                            <?php
                            if ($StatusInvHd == 'c') {
                                echo 'PRO/' . $IdInvHd;
                            } else {
                                echo $IdInvHd;
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"></div>
                        <div class="col-3 text-muted">Date</div>
                        <div class="col-6 text-right"><?php echo datetoindo($TglInv); ?></div>
                    </div>
                    <div class="row">
                        <div class="col-3"></div>
                        <div class="col-3 text-muted">Due Date</div>
                        <div class="col-6 text-right"><?php echo datetoindo($InvDueDate); ?></div>
                    </div>
                    <div class="row">
                        <div class="col-3"></div>
                        <div class="col-3 text-muted">Faktur Pajak</div>
                        <div class="col-6 text-right"><?php echo $NoSeri; ?></div>
                    </div>
                </div>
            </div>

            <br>
            <!-- company information -->
            <div class="row invoice-info">
                <div class="col-sm invoice-col">
                    From
                    <address>
                        <strong>PT VICTORY UTAMA KARYA</strong><br>
                        Jl Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. <br>
                        Jakarta Barat, 11320<br>
                        Phone: (021) 296-18073<br>
                        Email: office@victoryutamakarya.com<br>
                        NPWP : 070.263.671.3-033.000
                    </address>
                </div>

                <div class="col-sm invoice-col">
                    To
                    <address>
                        <strong><?php echo strtoupper($NmCustomer).$Gelar; ?></strong><br>
                        <?php echo $AlmtCust; ?><br>
                        Phone: <?php echo $TelpCust; ?><br>
                        Email: <?php echo $EmailCust; ?><br>
                        NPWP : <?php echo $Npwp; ?>
                    </address>
                </div>
            </div>


            <!-- detail -->
            <div class="row">
                <div class="col-sm">
                    <table class="table" style="width: 100%;">
                        <thead>
                            <tr style="background-color: #08204d;" class="text-white">
                                <th>No</th>
                                <th>Description</th>
                                <th>Contract Details</th>
                                <th>Unit</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Unit Price</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $No = 1;
                            $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_inv_dt.NmInvDt,
                                                            ms_item_satuan.NmMsItemSat,
                                                            tr_inv_dt.QtyInvDt,
                                                            tr_inv_dt.UnitPriceInvDt,
                                                            tr_inv_dt.SubtotalInvDt,
                                                            tr_inv_dt.NoKontrak
                                                        FROM
                                                            tr_inv_dt,
                                                            ms_item_satuan
                                                        WHERE
                                                            tr_inv_dt.IdInvHd = '$IdInvHd' AND
                                                            tr_inv_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat 

                                                        ");
                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                $NmInvDt = $data_q2['NmInvDt'];
                                $NmMsItemSat = $data_q2['NmMsItemSat'];
                                $QtyInvDt = $data_q2['QtyInvDt'];
                                $UnitPriceInvDt = $data_q2['UnitPriceInvDt'];
                                $SubtotalInvDt = $data_q2['SubtotalInvDt'];
                                $NoKontrak = $data_q2['NoKontrak'];
                            ?>
                                <tr>
                                    <td><?php echo $No; ?></td>
                                    <td><?php echo $NmInvDt; ?></td>
                                    <td><?php echo $NoKontrak; ?></td>
                                    <td><?php echo $NmMsItemSat; ?></td>
                                    <td class="text-right"><?php echo number_format($QtyInvDt, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($UnitPriceInvDt, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($SubtotalInvDt, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $No++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" class="">
                                    <div class="row col-sm">
                                        <img src="../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdInvHd; ?>">
                                    </div>
                                </td>
                                <td colspan="4" class="text-right">
                                    Net Amount <br>
                                    Dpp Nilai Lain <br>
                                    <?php echo $KetPpn; ?> <br>
                                    <?php echo $KetPph; ?> <br>
                                    <b>Total Amount <?php echo $NmCurrency; ?></b>

                                </td>
                                <td class="text-right">
                                    <?php echo number_format($TotalDpp, 2, ',', '.'); ?><br>
                                    <?php echo number_format($DppNilaiLain, 2, ',', '.'); ?><br>
                                    <?php echo number_format($NilaiPpn, 2, ',', '.'); ?><br>
                                    <?php echo number_format($NilaiPph, 2, ',', '.'); ?><br>
                                    <b><?php echo number_format($TotalInv, 2, ',', '.'); ?></b><br>

                                </td>
                            </tr>
                            <tr>
                                <td class="text-center" colspan="7">
                                    <i><?php echo ucwords(Terbilang($TotalInv)) . ' Rupiah'; ?></i>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center" colspan="7"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- person -->
            <div class="row">
                <div class="col-sm">
                    <div class="row">
                        <div class="col-sm">
                            <div class="row">
                                <div class="col-sm">
                                    Company's Bank Details
                                </div>
                            </div>
                            <div class="row text-bold">
                                <div class="col-sm">
                                    Bank Name
                                </div>
                                <div class="col-sm">
                                    : <?php echo $NmMsBank; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    Bank Address
                                </div>
                                <div class="col-sm">
                                    : <?php echo $CabangRekening; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    A/c No
                                </div>
                                <div class="col-sm">
                                    : <?php echo $NoRekening; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    A/c Name
                                </div>
                                <div class="col-sm">
                                    : <?php echo $NmRekening; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    SWIFT Code
                                </div>
                                <div class="col-sm">
                                    : <?php echo strtoupper($Swift); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    if ($IdMsBankIn2 != '') {
                    ?>
                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="row text-bold">
                                    <div class="col-sm">
                                        Bank Name
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo $NmMsBank2; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        Bank Address
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo $CabangRekening2; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        A/c No
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo $NoRekening2; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        A/c Name
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo $NmRekening2; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        SWIFT Code
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo strtoupper($Swift2); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>



                <div class="col-sm">
                    <div class="row text-center">
                        <div class="col-sm">
                            Jakarta, <?php echo datetoindo($TglInv); ?>
                            <br><br><br><br><br><br>

                            <b> Darma Wijaya Johan </b><br>
                            Director
                        </div>

                    </div>
                </div>
            </div>






        </section>
    </div>
</body>

</html>