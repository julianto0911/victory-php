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

date_default_timezone_set('Asia/Jakarta');


$IdSupplier_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormAdd']));
$DueDateVoucherHd_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['DueDateVoucherHd_FormAdd'])));
$JumlahAllData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahAllData']));


$TypePayee = mysqli_real_escape_string($koneksi, trim($_POST['TypePayee']));

if ($IdSupplier_FormAdd != 'null' and $DueDateVoucherHd_FormAdd != '--') {
    if ($JumlahAllData != 'undefined') {
        $InvDiCheck = 0;
        for ($i = 1; $i <= $JumlahAllData; $i++) {
            $IdFinInvTag_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdFinInvTag_FormAdd' . $i]));

            if ($IdFinInvTag_FormAdd) {
                $InvDiCheck++;
            }
        }

        //harus dicheck lebih dari 1
        if ($InvDiCheck >= 1) {
            $JumlahInvOke = 0;
            $Gt_TotalInv = 0;

            for ($j = 1; $j <= $JumlahAllData; $j++) {
                $IdFinInvTag_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdFinInvTag_FormAdd' . $j]));
                $TotalInvTag_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TotalInvTag_FormAdd' . $j]));

                if ($IdFinInvTag_FormAdd) {
                    //cek dulu apa inv pada tr_finance_invtagihan masih == b
                    $q2 = mysqli_query($koneksi, "SELECT
                                                        IdFinInvTag
                                                    FROM
                                                        tr_finance_invtagihan
                                                    WHERE
                                                        IdFinInvTag = '" . $IdFinInvTag_FormAdd . "' AND
                                                        StatusFinInvTag = 'b'
                                                    ");
                    $Jumlahq2 = mysqli_num_rows($q2);
                    $JumlahInvOke = $JumlahInvOke + $Jumlahq2;

                    $Gt_TotalInv = $Gt_TotalInv +  $TotalInvTag_FormAdd;
                }
            }
            
            //echo 'InvDiCheck = '.$InvDiCheck.'<br>';

            //inv yang dipilih masih stratus b
            if ($JumlahInvOke == $InvDiCheck) {

                //membuat 
                $SetNoDoc = 'VCR';

                $tgl = date('y/m');
                $query = mysqli_query($koneksi, "SELECT MAX(IdVoucherHd) as maxid FROM  tr_finance_voucher_hd WHERE IdVoucherHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -4);
                if ($no_urut == "") {
                    $new_urut = 1;
                } else {
                    $new_urut = $no_urut + 1;
                }
                $IdVoucherHd  = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                //insert  tr_finance_voucher_hd 
                $q3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_finance_voucher_hd
                                                        (IdVoucherHd, IdSupplier, DateVoucherHd, DueDateVoucherHd, TotalVoucherHd, StatusVoucherHd, InputBy, InputDate, TypeVoucher)
                                                        VALUES
                                                        ('" . $IdVoucherHd . "', '" . $IdSupplier_FormAdd . "', '" . date('Y-m-d') . "', '" . $DueDateVoucherHd_FormAdd . "', '" . $Gt_TotalInv . "', 'a', '" . $UserId . "', now(), '" . $TypePayee . "')
                                                    ");

                if ($q3) {
                    //update status tr_Finance_InvTagihan b ==> c
                    $BerhasilQ4 = 0;
                    for ($k = 1; $k <= $JumlahAllData; $k++) {
                        $IdFinInvTag_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdFinInvTag_FormAdd' . $k]));

                        if ($IdFinInvTag_FormAdd != '') {
                            $q4 = mysqli_query($koneksi, "UPDATE
                                                            tr_finance_invtagihan
                                                        SET
                                                            StatusFinInvTag = 'c',
                                                            IdVoucherHd = '" . $IdVoucherHd . "'
                                                        WHERE
                                                            IdFinInvTag = '" . $IdFinInvTag_FormAdd . "' AND
                                                            StatusFinInvTag = 'b'
                                                    ");
                                                    
                            if ($q4) {
                                $BerhasilQ4++;
                            }
                        }


                        
                    }
                    
                    //echo '$BerhasilQ4 = '.$BerhasilQ4.'<br>';

                    if ($BerhasilQ4 == $InvDiCheck) {
                        //all oke
                        ob_start();
                        include "../view_VbList.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                ' . $IdVoucherHd . ' created successfully',
                            'html' => $html
                        );
                    } else {
                        $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                                    tr_finance_invtagihan
                                                                SET
                                                                    StatusFinInvTag = 'b',
                                                                    IdVoucherHd = null
                                                                WHERE
                                                                    StatusFinInvTag = 'c' AND
                                                                    IdVoucherHd = '" . $IdVoucherHd . "'
                                                            ");

                        $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_finance_voucher_hd
                                                                    WHERE
                                                                        IdVoucherHd = '" . $IdVoucherHd . "' AND
                                                                        IdSupplier  = '" . $IdSupplier_FormAdd . "' AND
                                                                        DateVoucherHd  = '" . date('Y-m-d') . "' AND
                                                                        DueDateVoucherHd  = '" . $DueDateVoucherHd_FormAdd . "' AND
                                                                        TotalVoucherHd  = '" . $Gt_TotalInv . "' AND
                                                                        StatusVoucherHd  = 'a' AND
                                                                        InputBy  = '" . $UserId . "' 
                                                                    ");


                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Create voucher gagal, Silahkan ulangi kembali1 !' . $BerhasilQ4,
                        );
                    }
                } else {
                    $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_finance_voucher_hd
                                                                WHERE
                                                                    IdVoucherHd = '" . $IdVoucherHd . "' AND
                                                                    IdSupplier  = '" . $IdSupplier_FormAdd . "' AND
                                                                    DateVoucherHd  = '" . date('Y-m-d') . "' AND
                                                                    DueDateVoucherHd  = '" . $DueDateVoucherHd_FormAdd . "' AND
                                                                    TotalVoucherHd  = '" . $Gt_TotalInv . "' AND
                                                                    StatusVoucherHd  = 'a' AND
                                                                    InputBy  = '" . $UserId . "' 
                                                                ");


                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Create voucher gagal, Silahkan ulangi kembali !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada inv yang dipilih sudah berubah status. Silahkan refresh browser anda dan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Harus pilih minimal 2 invoice !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tidak ada Invoice yang dapat dipilih !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
