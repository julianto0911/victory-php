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
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoHd']));
$AsalTransaksi = 'Tax';
$TabWindow = 5;
$IdDraftHd = $IdSpkAlatbeliHd;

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
        $jumlah_karakter = strlen($NoFaktur);

        if ($jumlah_karakter == '16') {
            //cek apa fakturt pajak sudah pernah dopakai
            $q3 = mysqli_query($koneksi, "SELECT
                                                IdTaxHd
                                            from
                                                tr_tax_hd
                                            where
                                                NoFaktur = '$NoFaktur' AND
                                                StatusTaxHd != 'v' AND
                                                IdTaxHd != '$IdTaxHd'
                                        ");
            $ada_q3 = mysqli_num_rows($q3);

            if ($ada_q3 == 0) {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {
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
                        mysqli_commit($koneksi);
                        ob_start();
                        include "../View_Setup.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => 'Transaction has been saved successfully',
                            'html' => $html
                        );
                    } else {
                        mysqli_rollback($koneksi);
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                        );
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> This tax invoice number has already been used',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> the tax invoice must be 16 digits long',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
