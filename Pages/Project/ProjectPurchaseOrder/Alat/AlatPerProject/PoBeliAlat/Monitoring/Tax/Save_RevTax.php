<?php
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
include('../../../../../../../../Function/MixFuncAll.php');
include('../../../../../../../../Function/DateTigaDigit.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoHd']));
$AsalTransaksi = 'Tax';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));
$TabWindow = 5;
$IdSpkSewaHd = $IdSpkAlatbeliHd; //keperluan view


//content
$IdTaxHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaxHd']));
$ComInv = mysqli_real_escape_string($koneksi, trim($_POST['a_ComInv']));
$NoFaktur  = mysqli_real_escape_string($koneksi, trim($_POST['a_NoFaktur']));
$TglFaktur = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglFaktur'])));

$IdPpnPph  = mysqli_real_escape_string($koneksi, trim($_POST['a_PpnPph']));

$DppKotor  = mysqli_real_escape_string($koneksi, trim($_POST['a_Dpp']));
$DppKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppKotor), ".,");
$DppFull = trim(preg_replace("/[,]/", ".", $DppKotor1), ".,");

$DppLainKotor  = mysqli_real_escape_string($koneksi, trim($_POST['a_DppLain']));
$DppLainKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppLainKotor), ".,");
$DppLain = trim(preg_replace("/[,]/", ".", $DppLainKotor1), ".,");

$TaxAmountKotor  = mysqli_real_escape_string($koneksi, trim($_POST['a_TaxAmount']));
$TaxAmountKotor1 = trim(preg_replace("/[^0-9,]/", "", $TaxAmountKotor), ".,");
$TaxAmount = trim(preg_replace("/[,]/", ".", $TaxAmountKotor1), ".,");

$TaxAllocate  = mysqli_real_escape_string($koneksi, trim($_POST['a_TaxAllocate']));


if ($TglFaktur != '--' and $ComInv != '' and $NoFaktur != '' and $TaxAllocate != ''  and $DppFull >= 0 and $DppLain >= 0 and $TaxAmount >= 0) {
    $q1 = mysqli_query($koneksi, "SELECT 
                                        StatusTaxHd
                                    FROM
                                        tr_tax_hd
                                    WHERE
                                        IdTaxHd = '$IdTaxHd'
                                    ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTaxHd = $data_q1['StatusTaxHd'];

    if ($StatusTaxHd == 'b') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_hd
                                        SET
                                            NoFaktur = '$NoFaktur',
                                            TglFaktur = '$TglFaktur',
                                            NoDoc = '$ComInv',
                                            TaxAllocate = '$TaxAllocate',
                                            Amount = '$TaxAmount',
                                            InputBy = '$UserId',
                                            InputDate = now(),
                                            Dpp = '$DppFull',
                                            TaxAllocate = '$TaxAllocate',
                                            DppNilaiLain = '$DppLain',
                                            IdTax = '$IdPpnPph'
                                        WHERE
                                            IdTaxHd = '$IdTaxHd' AND
                                            StatusTaxHd = 'b'
                                    ");

        if ($q2) {
            ob_start();
            include "../View_MonitoringBeli.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'The tax revision has been successfully processed in the system. <br> 税务修正已成功在系统中处理',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal Silahkan Ulangi kembali. !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Revisi gagal karena status pajak belum di posting. !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia. !',
    );
}

echo json_encode($response);
