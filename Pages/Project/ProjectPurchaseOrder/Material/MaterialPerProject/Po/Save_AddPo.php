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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Default_Form']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 3;

//mcontent
$IdSupplierAddPo = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplierAddPo']));
$IdPaymentTerm = mysqli_real_escape_string($koneksi, trim($_POST['IdPaymentTerm']));
$ShipTo = mysqli_real_escape_string($koneksi, trim($_POST['ShipTo']));
$KdMsCoaProjectHd = mysqli_real_escape_string($koneksi, trim($_POST['a_KdMsCoaProjectHd']));
$CatatanPoHd = mysqli_real_escape_string($koneksi, trim($_POST['CatatanPoHd']));
$Ppn = mysqli_real_escape_string($koneksi, trim($_POST['Ppn']));
$PphId = mysqli_real_escape_string($koneksi, trim($_POST['PphId']));
$TermPaymentPersen  = mysqli_real_escape_string($koneksi, trim($_POST['TermPaymentPersen']));
$TermPaymentHari  = mysqli_real_escape_string($koneksi, trim($_POST['TermPaymentHari']));
$TglPoHd_FormAdd  = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglPoHd_FormAdd'])));
$IdCurrencyAddPo = mysqli_real_escape_string($koneksi, trim($_POST['IdCurrencyAddPo']));
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_Default_Form']));

$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmployee']));


if ($IdSupplierAddPo != 'null' and $IdPaymentTerm != 'null' and $ShipTo != 'null' and $KdMsCoaProjectHd != 'null' and $IdProject != '' and $Ppn != '' and $PphId != '' and $TermPaymentPersen != '' and $TermPaymentHari != '' and $TglPoHd_FormAdd != '--' and $IdCurrencyAddPo != 'null') {
    //cek nomor po masih ada kosong dengan supplier yang sama
    $q1 = mysqli_query($koneksi, "SELECT
                                        IdPoHd 
                                    FROM
                                        tr_po_hd
                                    WHERE
                                        IdSupplier = '" . $IdSupplierAddPo . "' AND
                                        StatusPoHd = 'a' AND
                                        IdProject = '" . $IdProject . "' AND
                                        KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "'
                                    ");
    $ada_q1 = mysqli_num_rows($q1);

    if ($ada_q1 <= 0) {
        //create auto numbner document
        $SetNoDoc = 'MPO';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdPoHd) as maxid FROM  tr_po_hd WHERE IdPoHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdPoHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_po_hd
                                                    (IdPoHd, IdProject, KdMsCoaProjectHd, IdSupplier, IdPaymentTerm, TermPaymentPersen, TermPaymentHari, ShipTo, CatatanPoHd, StatusPoHd, TglPoHd, Ppn, PphId, LastUpdateBy, LastUpdateDate, IdCurrency, IdEmployeePic)
                                                    VALUES
                                                    ('" . $IdPoHd . "','" . $IdProject . "','" . $KdMsCoaProjectHd . "','" . $IdSupplierAddPo . "','" . $IdPaymentTerm . "','" . $TermPaymentPersen . "','" . $TermPaymentHari . "','" . $ShipTo . "','" . $CatatanPoHd . "','a','" . $TglPoHd_FormAdd . "','" . $Ppn . "','" . $PphId . "','" . $UserId . "',now(),'" . $IdCurrencyAddPo . "','" . $IdEmployee . "')
                                            ");

        if ($q2) {
            $Linkenk = ('detail_1=' . $IdProject . '&detail_2=' . $KdMsCoaProjectHd . '&detail_3=' . $IdPoHd);

            $response = array(
                'status' => 'sukses',
                'pesan' => $Linkenk
            );
            /*
            ob_start();
            include "../View_HoPoDet.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                PO No ' . $IdPoHd . ' berhasil dibuat. <a href="media?page=J101&' . $Linkenk . '" class="text-warning">Klik disini</a> untuk menambahkan detail barang pesanan atau klik icon pada purchase list dengan status New',
                'html' => $html
            );
            */
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_po_hd
                                                    WHERE
                                                        IdProject = '" . $IdProject . "',
                                                        KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "',
                                                        IdSupplier = '" . $IdSupplierAddPo . "',
                                                        IdPaymentTerm = '" . $IdPaymentTerm . "',
                                                        ShipTo = '" . $ShipTo . "',
                                                        CatatanPoHd = '" . $CatatanPoHd . "',
                                                        StatusPoHd = 'a',
                                                        TglPoHd = '" . $TglPoHd_FormAdd . "',
                                                        LastUpdateBy = '" . $UserId . "',
                                                        Ppn = '" . $Ppn . "'               
                                                ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. Silahkan ualangi kembali (10.02)',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Sudah ada PO dengan supplier ini yang belum diisi detail barangnya. Silahkan cek kembali',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
    );
}


echo json_encode($response);
