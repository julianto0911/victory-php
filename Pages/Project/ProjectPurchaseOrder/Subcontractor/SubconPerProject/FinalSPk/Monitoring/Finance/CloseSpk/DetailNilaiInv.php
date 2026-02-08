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
$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$IdTrUpload_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTrUpload_FormAddPay']));
$IdSpkUpahHd_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPayDetail']));
$IdProject_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddPayDetail']));
$DocToPay_FormAddPayDetail  = mysqli_real_escape_string($koneksi, trim($_POST['DocToPay_FormAddPayDetail']));

$IdPayTerm_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdPayTerm_FormAddPay']));
$PecahPersen = explode(",", $IdPayTerm_FormAddPay);
$NilaiPersen = $PecahPersen[1];

//cek id ppn
$q200 = mysqli_query($koneksi,"SELECT
                                    IdPpn AS IdPpn_retensi,
                                    ms_tax.NilaiTax AS PersenPpn_retensi
                                FROM
                                    tr_spk_subkon_dt
                                    JOIN ms_tax ON tr_spk_subkon_dt.IdPpn = ms_tax.IdTax
                                WHERE
                                    IdSpkSubkonHd = '$IdSpkUpahHd_FormAddPayDetail'
                                LIMIT 1
                                ");
$data_q200 = mysqli_fetch_assoc($q200);
$IdPpn_retensi = $data_q200['IdPpn_retensi'];
$PersenPpn_retensi= $data_q200['PersenPpn_retensi'];
$TarifPpn_retensi = floatval($PersenPpn_retensi/100);

//echo '$TarifPpn_retensi = '.$TarifPpn_retensi;


//mengambil total yang sudah dibayar dari tr_subkon_payment
$q106 = mysqli_query($koneksi, "SELECT
                                            SUM(TotalTagihan) AS TotalTagihanPaid,
                                            SUM(DppAdvPayment) AS DppAdvPaymentPaid,
                                            SUM(TagihanPpn) AS TagihanPpnPaid,
                                            SUM(TagihanPph) AS TagihanPphPaid,
                                            SUM(DppTagihan) AS DppTagihanPaid,
                                            SUM(TotalPotonganCn) AS TotalCnPaid,
                                            SUM(BiayaLain) AS TotalBiayaLainPaid
                                        FROM
                                            tr_subkon_payment
                                        WHERE
                                            IdSpkSubkonHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                            StatusSubPay = 'd' AND
                                            TipePembayaran != 3 
                                    ");

$data_q106 = mysqli_fetch_assoc($q106);
$TotalTagihanPaid = $data_q106['TotalTagihanPaid'];
$DppAdvPaymentPaid = $data_q106['DppAdvPaymentPaid'];
$TagihanPpnPaid = $data_q106['TagihanPpnPaid'];
$TagihanPphPaid = $data_q106['TagihanPphPaid'];
$DppTagihanPaid = $data_q106['DppTagihanPaid'];
$TotalCnPaid = $data_q106['TotalCnPaid'];
$TotalBiayaLainPaid  = $data_q106['TotalBiayaLainPaid'];


//echo 'DppTagihanPaid = '.$DppTagihanPaid.'<br>';
//echo 'TagihanPpnPaid = '.$TagihanPpnPaid.'<br>';
//echo 'TagihanPphPaid = '.$TagihanPphPaid.'<br>';
//echo 'DppAdvPaymentPaid = '.$DppAdvPaymentPaid.'<br>';
//echo 'TotalCnPaid = '.$TotalCnPaid.'<br>';
//echo 'TotalTagihanPaid = '.$TotalTagihanPaid.'<br>';
//echo 'TotalBiayaLainPaid = '.$TotalBiayaLainPaid.'<br>';

$TotalDppPaid = $TotalTagihanPaid - $TotalCnPaid - $TagihanPphPaid - $TagihanPpnPaid - $TotalBiayaLainPaid;

//echo 'TotalDppPaid = '.$TotalDppPaid.'<br>';
//echo 'DppAdvPaymentPaid = '.$DppAdvPaymentPaid.'<br>';
//echo 'TagihanPpnPaid = '.$TagihanPpnPaid.'<br>';

//echo 'TagihanPphPaid = '.$TagihanPphPaid.'<br>';


//mengambil nilai  tr_spk_subkon_hd
$q105 = mysqli_query($koneksi, "SELECT
                                            TotalDpp AS TotalDpp_Spk,
                                            TotalPpn AS TotalPpn_Spk,
                                            TotalPph AS TotalPph_Spk,
                                            TotalSubkonHd AS TotalSubkon_Spk
                                        FROM
                                            tr_spk_subkon_hd
                                        WHERE
                                            IdSpkSubkonHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                            IdProject = '" . $IdProject_FormAddPayDetail . "'
                                    ");
$data_q105 = mysqli_fetch_assoc($q105);
$TotalDpp_Spk = $data_q105['TotalDpp_Spk'];
$TotalPpn_Spk = $data_q105['TotalPpn_Spk'];
$TotalPph_Spk = $data_q105['TotalPph_Spk'];
$TotalSubkon_Spk = $data_q105['TotalSubkon_Spk'];


//Perhitungan
//$TotalInv_Sisa = $TotalSubkon_Spk - $TotalTagihanPaid;

/* INI SISA PPN YANG MEMPERHITUNGAJN DARI SISA 
$Ppn_Sisa = $TotalPpn_Spk - $TagihanPpnPaid;
*/

$Pph_Sisa_dba = round($TotalPph_Spk - $TagihanPphPaid);


$Dpp_Sisa = $TotalDpp_Spk - $TotalDppPaid;
$DppBulat_Sisa = floor($Dpp_Sisa);
$BiayaLain_Sisa =  $Dpp_Sisa - $DppBulat_Sisa;

//PAKAI PPN YANG DARI DPP RETENSI BARU
$Ppn_Sisa = round($Dpp_Sisa * $TarifPpn_retensi);

$PersenPphCek = round((($Pph_Sisa_dba/$Dpp_Sisa)*100),2);
$Pph_Sisa = round(($Dpp_Sisa * $PersenPphCek)/100);


$TotalInv_Sisa = ceil($Dpp_Sisa + $Ppn_Sisa + $Pph_Sisa);
$NewBiayaLain = $TotalInv_Sisa - $DppBulat_Sisa - $Ppn_Sisa - $Pph_Sisa;


//echo 'Dpp_Sisa = '.$Dpp_Sisa.'<br>';
//echo 'BiayaLain_Sisa = '.$BiayaLain_Sisa.'<br>';
//echo 'NilaiPersen = '.$NilaiPersen.'<br>';
//echo 'InvDpp = '.$InvDpp.'<br>';
//echo 'TagihanPphPaid = '.$TagihanPphPaid.'<br>';
//echo 'TotalPph_Spk = '.$TotalPph_Spk.'<br>';
//echo 'Ppn_Sisa = '.$Ppn_Sisa.'<br>';

?>

<div class="row">
    <div class="col-sm">
        <div class="form-group text-center">
            <label class="text-muted">Dpp Full</label>
            <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($DppBulat_Sisa, 2, ',', '.'); ?>" readonly>
            <input type="text" id="DppTagihan_FormAddPay" value="<?php echo $DppBulat_Sisa; ?>" readonly hidden>
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group text-center">
            <label class="text-muted ">Ppn</label>
            <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($Ppn_Sisa, 2, ',', '.'); ?>" readonly>
            <input type="text" id="TagihanPpn_FormAddPay" value="<?php echo $Ppn_Sisa; ?>" readonly hidden>
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group text-center">
            <label class="text-muted">Pph</label>
            <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($Pph_Sisa, 2, ',', '.'); ?>" readonly>
            <input type="text" id="TagihanPph_FormAddPay" value="<?php echo $Pph_Sisa; ?>" readonly hidden>
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group text-center">
            <label class="text-muted">Misc Cost</label>
            <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($NewBiayaLain, 2, ',', '.'); ?>" readonly>
            <input type="text" id="BiayaLain_FormAddPay" value="<?php echo $NewBiayaLain; ?>" readonly hidden>
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group text-center">
            <label class="text-muted">Total Invoice</label>
            <input type="text" class="form-control form-control-sm text-right border-success" value="<?php echo number_format($TotalInv_Sisa, 2, ',', '.'); ?>" readonly>
            <input type="text" id="TotalTagihan_FormAddPay" value="<?php echo $TotalInv_Sisa; ?>" readonly hidden>
        </div>
    </div>
</div>

<input type="number" id="TotalPotonganCn_FormAddPay" value=0 readonly hidden>
<input type="number" id="DppRetensi_FormAddPay" value=0 readonly hidden>
<input type="number" id="DppAdv_FormAddPay" value=0 readonly hidden>