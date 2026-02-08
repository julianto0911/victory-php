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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../../Function/MixFuncAll.php');


$NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiValidasi']));

if ($NilaiValidasi == 1) {
    $TglInv = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['b_TglInv'])));
    $IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['b_IdPoHd']));

    $NilaiDppInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiDppInv']));
    $NilaiDppInv = preg_replace('/\D/', '', $NilaiDppInvKotor);

    $NilaiPpnInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiPpnInv']));
    $NilaiPpnInv = preg_replace('/\D/', '', $NilaiPpnInvKotor);

    $NilaiPphInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiPphInv']));
    $NilaiPphInv = preg_replace('/\D/', '', $NilaiPphInvKotor);

    $GtInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_GtInv']));
    $GtInv = preg_replace('/\D/', '', $GtInvKotor);

    $JumlahDpToVendorSebelumnyaKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_JumlahDpToVendorSebelumnya']));
    $JumlahDpToVendorSebelumnya = preg_replace('/\D/', '', $JumlahDpToVendorSebelumnyaKotor);

    $DariMatchForm = mysqli_real_escape_string($koneksi, trim($_POST['DariMatchForm']));

    $IdPoReturHd  = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReturHd']));

    $Jurnal  = mysqli_real_escape_string($koneksi, trim($_POST['Jurnal']));

    //tax
    $NoFp  = mysqli_real_escape_string($koneksi, trim($_POST['NoFp_FormAddPay']));
    $TglFp  = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglFp_FormAddPay'])));


    //PO Header
    $q13 = mysqli_query($koneksi, "SELECT
                                        tr_po_retur_hd.IdPoReturHd,
                                        tr_po_retur_hd.DppReturHd,
                                        tr_po_retur_hd.PpnReturHd,
                                        tr_po_retur_hd.PphReturHd,
                                        tr_po_retur_hd.GrandTotalRetur,
                                        tr_po_hd.Ppn AS IdPpn,
                                        tr_po_hd.PphId AS IdPph
                                    FROM
                                        tr_po_retur_hd,
                                        tr_po_hd
                                    WHERE
                                        tr_po_retur_hd.IdPoReturHd = '" . $IdPoReturHd . "' AND
                                        tr_po_retur_hd.StatusPoReturHd = 'c' AND
                                        tr_po_retur_hd.IdPoHd = tr_po_hd.IdPoHd
                                ");

    $data_q13 = mysqli_fetch_assoc($q13);
    $TotalDppPo = $data_q13['DppReturHd'];
    $NilaiPpnPo = $data_q13['PpnReturHd'];
    $NilaiPphPo = $data_q13['PphReturHd'];
    $GrandtotalPo = $data_q13['GrandTotalRetur'];

    $IdPpnPo = $data_q13['IdPpn'];
    $IdPphPo = $data_q13['IdPph'];

    //Selisih
    $SelisihDpp = $TotalDppPo - $NilaiDppInv;
    $SelisihPpn = $NilaiPpnPo - $NilaiPpnInv;
    $SelisihPph = $NilaiPphPo - $NilaiPphInv;
    $SelisihAll = $GrandtotalPo - $GtInv;

    if ($TglInv != '--' and $NilaiDppInv != '' and $NilaiPpnInv != '' and $NilaiPphInv != '' and $GtInv != '' and $TglInv != '' and $NoFp != '' and $TglFp != '--') {

?>
        <input type="number" id="SelisihPoVsInv_FormAdd" value="<?php echo $SelisihAll; ?>" readonly hidden>
        <input type="number" id="SelisihPpn_FormAdd" value="<?php echo $SelisihPpn; ?>" readonly hidden>
        <input type="number" id="SelisihPph_FormAdd" value="<?php echo $SelisihPph; ?>" readonly hidden>
        <input type="number" id="SelisihDpp_FormAdd" value="<?php echo $SelisihDpp; ?>" readonly hidden>
        <input type="number" id="GrandtotalPo_FormAdd" value="<?php echo $GrandtotalPo; ?>" readonly hidden>

        <input type="number" id="NilaiValidasi_FormAdd" value="<?php echo $NilaiValidasi; ?>" readonly hidden>
        <input type="text" id="Jurnal_FormAdd" value="<?php echo $Jurnal; ?>" readonly hidden>

<?php

        if ($SelisihAll < 5 and $SelisihAll > -5) {
            echo '<span class="badge badge-success text-sm">MATCH</span>';
            echo '<input type="text" id="Match_FormAdd" value="Oke" readonly hidden>';
        } else {
            echo '<span class="badge badge-danger text-sm">MISMATCH</span>';
            echo '<input type="text" id="Match_FormAdd" value="NotOke" readonly hidden>';
        }




        /*
        echo '<br>';

        echo 'SelisihDpp = ' . $SelisihDpp . '<br>';
        echo 'SelisihPpn = ' . $SelisihPpn . '<br>';
        echo 'SelisihPph = ' . $SelisihPph . '<br>';
        echo 'SelisihAll = ' . $SelisihAll . '<br>';
        echo '<br>';



        echo 'TotalDppPo = ' . $TotalDppPo . '<br>';
        echo 'NilaiPpnPo = ' . $NilaiPpnPo . '<br>';
        echo 'NilaiPphPo = ' . $NilaiPphPo . '<br>';
        echo 'GrandtotalPo = ' . $GrandtotalPo . '<br>';
        echo 'IdPpnPo = ' . $IdPpnPo . '<br>';
        echo 'IdPphPo = ' . $IdPphPo . '<br>';
        echo '<br>';


        echo 'NilaiDppInv = ' . $NilaiDppInv . '<br>';
        echo 'NilaiPpnInv = ' . $NilaiPpnInv . '<br>';
        echo 'NilaiPphInv = ' . $NilaiPphInv . '<br>';
        echo 'GtInv = ' . $GtInv . '<br>';
        echo 'TglInv = ' . $TglInv . '<br>';
        */
    } else {
        echo 'Silahkan isi data yang diperlukan dulu. !';
    }
} else {
    //not validasi
}
