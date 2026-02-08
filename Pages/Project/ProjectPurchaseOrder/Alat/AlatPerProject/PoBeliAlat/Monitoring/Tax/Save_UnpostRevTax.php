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

if ($IdTaxHd) {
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
                                            StatusTaxHd = 'a'
                                        WHERE
                                            IdTaxHd = '$IdTaxHd' AND
                                            StatusTaxHd = 'b'
                                    ");
        if ($q2 == true) {
            ob_start();
            include "../View_MonitoringBeli.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'The tax posting has been successfully reversed in the system. <br> 税务过账已成功在系统中取消',
                'html' => $html
            );
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_hd
                                                SET
                                                    StatusTaxHd = 'b'
                                                WHERE
                                                    IdTaxHd = '$IdTaxHd' AND
                                                    StatusTaxHd = 'a'
                                            ");
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Unpost gagal karena status transaksi sudah berubah. !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia. !',
    );
}


/*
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
            include "../View_MonitoringMaterial.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Tax Revision success !',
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
*/

echo json_encode($response);
