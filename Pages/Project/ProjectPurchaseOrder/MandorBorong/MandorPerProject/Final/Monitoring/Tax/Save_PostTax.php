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

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoHd']));
$AsalTransaksi = 'Tax';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));
$TabWindow = 2;


//cpontetnt
$ComInv = mysqli_real_escape_string($koneksi, trim($_POST['a_ComInv']));
$TglFaktur = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglFaktur'])));
$IdTaxHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaxHd']));
$TaxAllocate = mysqli_real_escape_string($koneksi, trim($_POST['a_TaxAllocate']));
$NoFaktur  = mysqli_real_escape_string($koneksi, trim($_POST['a_NoFaktur']));
$IdSupplier  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));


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

if ($StatusTaxHd == 'a') {
    //,engambil jenis 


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
        //cek apa semua data pajak sudah terposting alocate
        $q5 = mysqli_query($koneksi, "SELECT
                                            tr_tax_hd.IdTaxHd
                                        FROM
                                            tr_tax_hd,
                                            ms_tax
                                        WHERE
                                            tr_tax_hd.NoDoc = '$ComInv' AND
                                            tr_tax_hd.NoReferensi = '$IdSpkUpahHd' AND
                                            tr_tax_hd.StatusTaxHd = 'a' AND
                                            tr_tax_hd.IdTax = ms_tax.IdTax AND
                                            ms_tax.NmTax = 'PPN' AND
                                            ms_tax.StatusTax = 'y' AND
                                            ms_tax.Utama = 'y'
                                    ");

        $AdaYangBlmPosting = mysqli_fetch_assoc($q5);

        if ($AdaYangBlmPosting > 0) {
            //masih ada yang belum kepostoing
            $Lanjut = 1;
        } else {
            //sudah ke posting semua
            //mengambil id task
            $q3 = mysqli_query($koneksi, "SELECT
                                            IdTaskHd AS IdTaskPosting
                                            FROM
                                            tr_finance_invtagihan
                                            WHERE
                                            IdSupplier = '$IdSupplier' AND
                                            InvNo =  '$ComInv' 
                                        ");

            $data_q3 = mysqli_fetch_assoc($q3);
            $IdTaskPosting = $data_q3['IdTaskPosting'];

            //udate tr_material_payment a --> b
            $q4  = mysqli_query($koneksi, "UPDATE
                                                tr_upah_payment
                                            SET
                                                StatusUpahPay = 'b',
                                                PostBy = '$UserId',
                                                PostDate = now()
                                            WHERE
                                                StatusUpahPay = 'a' AND
                                                IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                IdTaskHd = '$IdTaskPosting'
                                        ");

            if ($q4 == true) {
                $Lanjut = 1;
            } else {
                $gagal_q4  = mysqli_query($koneksi, "UPDATE
                                                        tr_upah_payment
                                                    SET
                                                        StatusUpahPay = 'a',
                                                        PostBy = null,
                                                        PostDate = null
                                                    WHERE
                                                        StatusUpahPay = 'b' AND
                                                        IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                        IdTaskHd = '$IdTaskPosting'
                                                ");
                $Lanjut = 0;
            }
        }


        if ($Lanjut == 1) {
            ob_start();
            include "../View_MonitoringUpah.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Tax Allocation posted',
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
