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
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoHd']));
$AsalTransaksi = 'Tax';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));
$TabWindow = 5;

//cpontetnt
$ComInv = mysqli_real_escape_string($koneksi, trim($_POST['a_ComInv']));
$TglFaktur = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglFaktur'])));
$IdTaxHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaxHd']));
$TaxAllocate = mysqli_real_escape_string($koneksi, trim($_POST['a_TaxAllocate']));
$NoFaktur  = mysqli_real_escape_string($koneksi, trim($_POST['a_NoFaktur']));

$DppAtasPpnKotor  = mysqli_real_escape_string($koneksi, trim($_POST['a_DppAtasPpn']));
$DppAtasPpnKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppAtasPpnKotor), ".,");
$DppAtasPpn = trim(preg_replace("/[,]/", ".", $DppAtasPpnKotor1), ".,");


if ($TglFaktur != '--' and $ComInv != '' and $NoFaktur != '' and $TaxAllocate != '') {
    //cek status tr_tax_hd == a
    $q1 = mysqli_query($koneksi, "SELECT 
                                        StatusTaxHd
                                    FROM
                                        tr_tax_hd
                                    WHERE
                                        IdTaxHd = '$IdTaxHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTaxHd = $data_q1['StatusTaxHd'];

    if ($StatusTaxHd == 'a') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_hd
                                        SET
                                            NoFaktur = '$NoFaktur',
                                            TglFaktur = '$TglFaktur',
                                            NoDoc = '$ComInv',
                                            TaxAllocate = '$TaxAllocate',
                                            AloBy = '$UserId',
                                            AloDate = now(),
                                            DppNilaiLain = '$DppAtasPpn'
                                        WHERE
                                            IdTaxHd = '$IdTaxHd' AND
                                            StatusTaxHd = 'a'
                                    ");
        if ($q2 == true) {
            ob_start();
            include "../View_MonitoringMaintain.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Tax invoice has been successfully allocated in the system. <br> 发票已成功分配',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal Silahkan Ulangi kembali... !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status transaski sudah berubah. !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia. !',
    );
}

echo json_encode($response);
