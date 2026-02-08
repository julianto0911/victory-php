<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/NotifTelegramVuk.php');
include('../../../../../Function/CompressImage.php');

//default
$TabWindow = 4;
$IdTaxPphHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaxPphHd']));

//content
$IdBilling = mysqli_real_escape_string($koneksi, trim($_POST['a_IdBilling']));
$FotoIdBilling = $_FILES['a_FotoIdBilling']['name'];

$TotalPajakKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalPajak']));
$TotalPajakKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalPajakKotor), ".,");
$TotalPajak = trim(preg_replace("/[,]/", ".", $TotalPajakKotor1), ".,"); //harga koma

//SETTOING
$IdSupplier = '1110'; //penerimaan negara
$KodeTagihan = 'PPN';
$DateNow = date('Y-m-d');

//setting
$Coa_PpnKeluaran = '20004002';
$Coa_PpnMasukan = '10009100';
$Coa_PajaaDibayarDimuka = '10009199';
$Coa_PpnMasukan_080 = '60002099'; // biaya
$Coa_PajakDisetorPihakKetiga = '20004999'; //faktr pajak 030
$Coa_HutangPajak = '20004998'; //global utang pajak sebelum ke selly

$TotalPpn_In = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalPpn_In']));
$TotalPpn_Out = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalPpn_Out']));



if ($IdTaxPphHd != '' and $TotalPajak > 0  and $IdBilling != '' and  $FotoIdBilling != '') {

    //====> UPLOAD DOCUMENT
    $uploadPath = "../../../../../UploadFile/Tax/IdBilling/";
    $RandomDate_doc = date('dmYHis');

    $fileName_1 = basename($_FILES["a_FotoIdBilling"]["name"]);
    $fileName = $RandomDate_doc . '-' . $fileName_1;
    $imageUploadPath = $uploadPath . $fileName;
    $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

    $imageTemp = $_FILES["a_FotoIdBilling"]["tmp_name"];

    if ($fileType == 'pdf' or $fileType == 'PDF') {
        $UploadPdf = move_uploaded_file($imageTemp, $imageUploadPath);

        if ($UploadPdf) {
            $lanjut = 'Lanjut';
        } else {
            $FileHapus = $uploadPath . $fileName;
            unlink($FileHapus);
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        // Tipe format yang diperbolehkan 
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'JPG', 'PNG', 'JPEG', 'GIF');
        if (in_array($fileType, $allowTypes)) {

            // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
            $compressedImage = compressImage($imageTemp, $imageUploadPath, 25);

            if ($compressedImage) {
                $lanjut = 'Lanjut';
            } else {
                $FileHapus = $uploadPath . $fileName;
                unlink($FileHapus);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maaf, hanya JPG, JPEG, PNG, & GIF yang diperbolehkan. !',
            );
        }
    }

    //$lanjut = 'Lanjut'; //hapus

    if ($lanjut == 'Lanjut') {
        //mengambil detal transaksi tr_tax_vat_hd
        $q100 = mysqli_query($koneksi, "SELECT
                                            StatusTaxVatHd,
                                            TotalDpp_In AS DppNet_In,
                                            TotalPpn_In AS PpnNet_In,
                                            TotalDpp_Out AS DppNet_Out,
                                            TotalPpn_Out AS PpnNet_Out,
                                            SelisihDpp AS DppKb,
                                            SelisihPpn AS PpnKb,
                                            TotalDpp_080_in AS Dpp080_In,
                                            TotalPpn_080_in AS Ppn080_In,
                                            TotalDpp_030_out AS Dpp080_Out,
                                            TotalPpn_030_out AS Ppn080_Out
                                        FROM
                                            tr_tax_vat_hd
                                        WHERE
                                            IdTaxVatHd = '$IdTaxPphHd'
                                        ");
        $data_q100 = mysqli_fetch_assoc($q100);
        $StatusTaxVatHd = $data_q100['StatusTaxVatHd'];

        $DppNet_In = $data_q100['DppNet_In'];
        $PpnNet_In = $data_q100['PpnNet_In'];
        $DppNet_Out = $data_q100['DppNet_Out'];
        $PpnNet_Out = $data_q100['PpnNet_Out'];
        $DppKb = $data_q100['DppKb'];
        $PpnKb = $data_q100['PpnKb'];

        $Dpp080_In = $data_q100['Dpp080_In'];
        $Ppn080_In = $data_q100['Ppn080_In'];
        $Dpp080_Out = $data_q100['Dpp080_Out'];
        $Ppn080_Out = $data_q100['Ppn080_Out'];

        $PpnKompensasi = $PpnNet_Out - $PpnNet_In + $PpnKb;
        $DppKompensasi = $DppNet_Out - $DppNet_In + $DppKb;

        $TotalDpp_In = $DppNet_In + $Dpp080_In;
        $TotalPpn_In = $PpnNet_In + $Ppn080_In;

        $TotalDpp_Out = $DppNet_Out + $Dpp080_Out;
        $TotalPpn_Out = $PpnNet_Out + $Ppn080_Out;

        $KetGlHd = 'SPT Masa PPN ' . $IdTaxPphHd;

        if ($StatusTaxVatHd == 'b') {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                //JOURNAL
                //autonumern
                $SetNoDoc = 'TGL';
                $tgl = date('y/m');
                $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM  tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -4);
                if ($no_urut == "") {
                    $new_urut = 1;
                } else {
                    $new_urut = $no_urut + 1;
                }
                $IdGlHd  = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                //HD
                $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_hd
                                                        (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '" . date('Y-m-d') . "', '$IdTaxPphHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                                    ");

                //kompensasi
                if ($PpnKompensasi > 0) {
                    $GL1 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$Coa_PajaaDibayarDimuka', '0', 'C', '$PpnKompensasi', '$IdTaxPphHd', '$KetGlHd', 0)
                                                    ");
                } else {
                    $GL1 = true;
                }

                //PPN Keluaran
                $GL2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_PpnKeluaran', '0', 'D', '$TotalPpn_Out', '$IdTaxPphHd', '$KetGlHd', 0)
                                                ");

                //PPN Masukan
                $GL3 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_PpnMasukan', '0', 'C', '$PpnNet_In', '$IdTaxPphHd', '$KetGlHd', 0)
                                                ");



                //jurnal untuk 030
                if ($Ppn080_Out > 0) {
                    $GL5 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_PajakDisetorPihakKetiga', '0', 'C', '$Ppn080_Out', '$IdTaxPphHd', '$KetGlHd', 0)
                                                ");
                } else {
                    $GL5 = true;
                }

                //hutang pajak
                $GL6 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$Coa_HutangPajak', '0', 'C', '" . (0 - $PpnKb) . "', '$IdTaxPphHd', '$KetGlHd', 0)
                                                    ");


                //status
                $q1 = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_vat_hd
                                                SET
                                                    IdBilling = '$IdBilling',
                                                    FotoIdBilling = '$fileName',
                                                    StatusTaxVatHd = 'c',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdTaxVatHd = '$IdTaxPphHd' AND
                                                    StatusTaxVatHd = 'b'
                                            ");

                //selly
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_finance_invtagihan
                                                (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, ApproveBy, ApproveDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                VALUES
                                                ('$IdTaxPphHd', '$IdBilling', '$DateNow', '$DateNow', '$DateNow', '$TotalPajak', 'b', '$UserId', now(), '$UserId', now(), 0, '$IdSupplier', 0, '$KodeTagihan')
                                                ");

                if ($qGlHd && $GL1 && $GL2 && $GL3 && $GL5 && $GL6 && $q1 &&  $q2) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "AddNew_View.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => 'Transaction has been saved successfully. <br> 交易已成功保存。',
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
            );
        }
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi semua data yang diperlukan !',
    );
}

echo json_encode($response);
