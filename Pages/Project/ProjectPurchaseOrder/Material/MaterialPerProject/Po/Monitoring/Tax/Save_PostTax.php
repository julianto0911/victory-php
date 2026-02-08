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
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoHd']));
$AsalTransaksi = 'Tax';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));

//cpontetnt
$ComInv = mysqli_real_escape_string($koneksi, trim($_POST['a_ComInv']));
$TglFaktur = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglFaktur'])));
$IdTaxHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaxHd']));
$TaxAllocate = mysqli_real_escape_string($koneksi, trim($_POST['a_TaxAllocate']));
$NoFaktur  = mysqli_real_escape_string($koneksi, trim($_POST['a_NoFaktur']));

$TaxAmountKotor  = mysqli_real_escape_string($koneksi, trim($_POST['a_TaxAmount']));
$TaxAmountKotor1 = trim(preg_replace("/[^0-9,]/", "", $TaxAmountKotor), ".,");
$TaxAmount = trim(preg_replace("/[,]/", ".", $TaxAmountKotor1), ".,"); //harga koma



//cek status
$q1 = mysqli_query($koneksi, "SELECT 
                                        StatusTaxHd
                                    FROM
                                        tr_tax_hd
                                    WHERE
                                        IdTaxHd = '$IdTaxHd'
                                ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusTaxHd = $data_q1['StatusTaxHd'];

/*
echo '$StatusTaxHd = '.$StatusTaxHd.'<br>';
echo '$IdTaxHd = '.$IdTaxHd.'<br>';
echo '$IdPoHd = '.$IdPoHd.'<br>';
echo '$ComInv = '.$ComInv.'<br>';
echo '$TaxAmount = '.$TaxAmount.'<br>';
*/


if ($StatusTaxHd == 'a') {
    //update tr_tax_hd a --> b
    $q2 = mysqli_query($koneksi, "UPDATE
                                        tr_tax_hd
                                    SET
                                        StatusTaxHd = 'b',
                                        PostingBy = '$UserId',
                                        PostingDate = now()
                                    WHERE
                                        StatusTaxHd = 'a' AND
                                        IdTaxHd  = '$IdTaxHd'
                                ");

    if ($q2 == true) {
        //mengambil IdMaterialPayment
        $q3 = mysqli_query($koneksi, "SELECT
                                        tr_material_payment.IdMaterialPayment AS IdMaterialPaymentTax
                                    FROM
                                        tr_finance_invtagihan,
                                        tr_material_payment
                                    WHERE
                                        tr_finance_invtagihan.IdTransaksi = '$IdPoHd' AND
                                        tr_finance_invtagihan.InvNo =  '$ComInv' AND 
                                        tr_finance_invtagihan.StatusFinInvTag in('y','a')  AND
                                        tr_material_payment.IdPoHd = tr_finance_invtagihan.IdTransaksi AND
                                        tr_material_payment.StatusMaterialPay = 'a' AND
                                        tr_material_payment.TotalPpn = '$TaxAmount'
                                    ");
        $data_q3 = mysqli_fetch_assoc($q3);
        $IdMaterialPaymentTax = $data_q3['IdMaterialPaymentTax'];


        //udate tr_material_payment a --> b
        $q4  = mysqli_query($koneksi, "UPDATE
                                            tr_material_payment
                                        SET
                                            StatusMaterialPay = 'b',
                                            PostBy = '$UserId',
                                            PostDate = now()
                                        WHERE
                                            StatusMaterialPay = 'a' AND
                                            IdPoHd = '$IdPoHd' AND
                                            IdMaterialPayment = '$IdMaterialPaymentTax'
                                    ");

        if ($q4 == true) {
            ob_start();
            include "../View_MonitoringMaterial.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Tax Allocation posted',
                'html' => $html
            );
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_hd
                                                SET
                                                    StatusTaxHd = 'a',
                                                    PostingBy = null,
                                                    PostingDate = null
                                                WHERE
                                                    StatusTaxHd = 'b' AND
                                                    IdTaxHd  = '$IdTaxHd'
                                            ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali. !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali. !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status transaski sudah berubah. !',
    );
}


echo json_encode($response);
