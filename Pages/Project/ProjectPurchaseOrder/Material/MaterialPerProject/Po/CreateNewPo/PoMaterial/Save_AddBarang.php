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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang']));
$QtyOrder = mysqli_real_escape_string($koneksi, trim($_POST['QtyOrder']));
$HargaSatuanOrder = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuanOrder']));
$NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));
$TotalSummary = mysqli_real_escape_string($koneksi, trim($_POST['TotalSummary']));



//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Default_FormAdd'])); //default
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_Default_FormAdd'])); //default
$Ppn_dba  = mysqli_real_escape_string($koneksi, trim($_POST['Ppn_Default_FormAdd']));  //default //ini dari po 
$PphId  = mysqli_real_escape_string($koneksi, trim($_POST['PphId_FormAdd']));  //default
$KoefDpp = mysqli_real_escape_string($koneksi, trim($_POST['KoefDpp_FormAdd']));


$PakaiRap_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['PakaiRap_FormAdd']));
$PakaiKomparasiHarga_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['PakaiKomparasiHarga_FormAdd']));

/*
$TotalThisOrderValidasi = mysqli_real_escape_string($koneksi, trim($_POST['TotalThisOrder']));
$TotalThisOrderValidasi_cek = number_format(mysqli_real_escape_string($koneksi, trim($_POST['TotalThisOrder'])));
*/

$IdPoReqDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReqDt']));
$IdPpnKomparasi_Form1 = mysqli_real_escape_string($koneksi, trim($_POST['IdPpnKomparasi_Form1']));  //oini

$SubTotalOrderInput = $HargaSatuanOrder * $QtyOrder;


if ($HargaSatuanOrder != 'null') {
    if (($NilaiValidasi != 'undefined' and $TotalSummary != 'undefined' and $PakaiRap_FormAdd == 'y') or ($PakaiRap_FormAdd == 'n')) {
        if (($NilaiValidasi != 'undefined' and $PakaiRap_FormAdd == 'y') or ($NilaiValidasi == 1 and $PakaiRap_FormAdd == 'y') or ($PakaiRap_FormAdd == 'n')) {
            //cek status tr_po_hd == a
            $q500 = mysqli_query($koneksi, "SELECT
                                                    StatusPoHd,
                                                    Ppn AS IdPpnInv,
                                                    PphId AS IdPphInv
                                                FROM
                                                    tr_po_hd
                                                WHERE
                                                    tr_po_hd.IdPoHd = '" . $IdPoHd . "'
                                            ");
            $data_q500 = mysqli_fetch_assoc($q500);
            $StatusPoHd = $data_q500['StatusPoHd'];
            $IdPpnInv = $data_q500['IdPpnInv'];
            $IdPphInv = $data_q500['IdPphInv'];

            if ($StatusPoHd == 'a') {
                //cek jenis pajak yang sama
                $q300 = mysqli_query($koneksi, "SELECT
                                                    tr_po_dt.IdPoDt AS IdPoDt_CekKomparasi,
                                                    tr_po_dt.TotalNilaiPpn AS TotalNilaiPpn_CekKomparasi,
                                                    tr_po_komparasi.IdPpn AS IdPpn_CekKomparasi
                                                FROM
                                                    tr_po_dt,
                                                    tr_po_komparasi
                                                WHERE
                                                    tr_po_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                    tr_po_dt.IdBarang = tr_po_komparasi.IdBarang AND
                                                    tr_po_dt.IdPoReqDt = tr_po_komparasi.IdPoReqDt
                                                ");
                $data_q300 = mysqli_fetch_array($q300);
                $TotalNilaiPpn_CekKomparasi = $data_q300['TotalNilaiPpn_CekKomparasi'];
                $IdPpn_CekKomparasi = $data_q300['IdPpn_CekKomparasi'];


                if ($IdPpn_CekKomparasi == $IdPpnKomparasi_Form1 or $IdPpn_CekKomparasi == '') {
                    //item pajak sejenis yang di add
                    //mengambil harga untuk budget

                    //PersenPpnHargaInv
                    $q200 = mysqli_query($koneksi, "SELECT
                                                        NilaiTax AS PersenPpnHargaInv
                                                    FROM
                                                        ms_tax
                                                    WHERE
                                                        IdTax = '" . $IdPpnInv . "'
                                                    ");
                    $data_q200 = mysqli_fetch_assoc($q200);
                    $PersenPpnHargaInv = $data_q200['PersenPpnHargaInv'];

                    $q201 = mysqli_query($koneksi, "SELECT
                                                        NilaiTax AS PersenPphHargaInv,
                                                        PotPut AS PotPutPph
                                                    FROM
                                                        ms_tax
                                                    WHERE
                                                        IdTax = '" . $IdPphInv . "'
                                                    ");
                    $data_q201 = mysqli_fetch_assoc($q201);
                    if ($PotPutPph == 'pungut') {
                        $PersenPphHargaInv = $data_q201['PersenPphHargaInv'];
                    } else {
                        $PersenPphHargaInv = 0 - $data_q201['PersenPphHargaInv'];
                    }

                    //cek dulu 
                    if ($IdPpnKomparasi_Form1 != 0) {
                        //PersenPpnHargaKomparasi
                        $q100 = mysqli_query($koneksi, "SELECT
                                                                NilaiTax AS PersenPpnHargaKomparasi
                                                            FROM
                                                                ms_tax
                                                            WHERE
                                                                IdTax = '" . $IdPpnKomparasi_Form1 . "'
                                                            ");
                        $data_q100 = mysqli_fetch_assoc($q100);
                        $PersenPpnHargaKomparasi = $data_q100['PersenPpnHargaKomparasi'];


                        $SubTotalHitung_Kasar = ($SubTotalOrderInput / (1 + ($PersenPpnHargaInv / 100)));
                        $TotalNilaiPpn = ($SubTotalHitung_Kasar * $PersenPpnHargaInv) / 100;
                        $Subtotal = $SubTotalOrderInput - $TotalNilaiPpn;

                        $HargaSatuan = $Subtotal / $QtyOrder;
                    } else {
                        $PersenPpnHargaKomparasi = 0;
                        $HargaSatuan = $HargaSatuanOrder;
                        $SubTotalHitung_Kasar = $HargaSatuan * $QtyOrder;
                        $TotalNilaiPpn = 0;
                        $Subtotal = $SubTotalHitung_Kasar + $TotalNilaiPpn;
                    }

                    //pph
                    $TotalNilaiPph = ($SubTotalHitung_Kasar * $PersenPphHargaInv) / 100;

                    if ($PakaiRap_FormAdd == 'y') {
                        //pakai rap
                        if ($TotalSummary >= 0) {
                            //save database
                            $lanjut = true;
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Barang ini tidak dapat diorder karena over budget',
                            );
                        }
                    } else {
                        //tidak pakai rap
                        $lanjut = true;
                    }


                    if ($lanjut == true) {
                        //cek barang yang sama sudah pernah diiput 
                        $q4 = mysqli_query($koneksi, "SELECT 
                                                            IdPoDt
                                                        FROM
                                                            tr_po_dt
                                                        WHERE
                                                            IdBarang = '" . $IdBarang . "' AND
                                                            IdPoHd  = '" . $IdPoHd . "' 
                                                    ");

                        $AdaDataQ4 = mysqli_num_rows($q4);

                        if ($AdaDataQ4 <= 0) {
                            $q1 = mysqli_query($koneksi, "INSERT INTO 
                                                                    tr_po_dt
                                                                    (IdPoHd, IdPoReqDt, IdBarang, QtyOrder, HargaSatuan, TotalNilaiPpn, TotalNilaiPph, Subtotal, StatusPoDt, LastUpdateBy, LastUpdateDate)
                                                                    VALUES
                                                                    ('" . $IdPoHd . "','" . $IdPoReqDt . "','" . $IdBarang . "','" . $QtyOrder . "','" . $HargaSatuan . "','" . $TotalNilaiPpn . "','" . $TotalNilaiPph . "','" . $Subtotal . "','a','" . $UserId . "', now())
                                                        ");

                            if ($q1) {
                                //merubah status table request  b --> c
                                $q2 = mysqli_query($koneksi, "UPDATE 
                                                                    tr_po_request_dt
                                                                SET
                                                                    StatusPoReq = 'c',
                                                                    IdPoHd = '" . $IdPoHd . "'
                                                                WHERE
                                                                    IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                    IdBarang = '" . $IdBarang . "' AND
                                                                    StatusPoReq = 'b' 
                                                                ");

                                if ($q2) {
                                    //merubah status dipilih pada   tr_po_komparasi  n-->y
                                    $q3 = mysqli_query($koneksi, "UPDATE
                                                                        tr_po_komparasi
                                                                        SET
                                                                                            Dipilih = 'y',
                                                                                            IdPoHd = '" . $IdPoHd . "'
                                                                                        WHERE
                                                                                            IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                                            IdBarang = '" . $IdBarang . "' AND
                                                                                            Dipilih = 'n' AND
                                                                                            HargaSatKomparasi = '" . $HargaSatuanOrder . "'
                                                                                    ");

                                    if ($q3) {
                                        ob_start();
                                        include "View_PoMaterial.php";
                                        $html = ob_get_contents();
                                        ob_end_clean();

                                        $response = array(
                                            'status' => 'sukses',
                                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : 
                                                                            Barang ' . $IdBarang . ' berhasil ditambahkan',
                                            'html' => $html
                                        );
                                    } else {
                                        //gagal q3
                                        $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                                                    tr_po_komparasi
                                                                                                SET
                                                                                                    Dipilih = 'n',
                                                                                                    IdPoHd = null
                                                                                                WHERE
                                                                                                    IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                                                    IdBarang = '" . $IdBarang . "' AND
                                                                                                    HargaSatKomparasi = '" . $HargaSatuanOrder . "'
                                                                                            ");
                                        $gagal_q2 = mysqli_query($koneksi, "UPDATE 
                                                                                                tr_po_request_dt
                                                                                            SET
                                                                                                StatusPoReq = 'b'
                                                                                            WHERE
                                                                                                IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                                                IdBarang = '" . $IdBarang . "' 
                                                                                            ");

                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Validation Failed. silahkan validasi ulang(10.4)',
                                        );
                                    }
                                } else {
                                    $gagal_q2 = mysqli_query($koneksi, "UPDATE 
                                                                                            tr_po_request_dt
                                                                                        SET
                                                                                            StatusPoReq = 'b',
                                                                                            IdPoHd = null
                                                                                        WHERE
                                                                                            IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                                                            IdBarang = '" . $IdBarang . "' 
                                                                                        ");
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Validation Failed. silahkan validasi ulang(10.4)',
                                    );
                                }
                            } else {
                                $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                                                        tr_po_dt
                                                                                        WHERE
                                                                                            IdPoHd = '" . $IdPoHd . "' AND
                                                                                            IdBarang  = '" . $IdBarang . "' AND
                                                                                            QtyOrder = '" . $QtyOrder . "' AND
                                                                                            HargaSatuan = '" . $HargaSatuan . "' AND
                                                                                            Subtotal = '" . $Subtotal . "' AND
                                                                                            TotalNilaiPpn = '" . $TotalNilaiPpn . "' AND
                                                                                            StatusPoDt = 'a' AND
                                                                                            LastUpdateBy = '" . $UserId . "'                          
                                                                                ");
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Validation Failed. silahkan validasi ulang(10.3)',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Barang ini sudah ada di daftar po, silahkan refresh browser anda',
                            );
                        }
                    }
                } else {
                    //item pajak tidak sejenis
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penambahan item hanya bisa dengan jenis pajak komparasi yang sama',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Item sudah tidak dapat ditambahkan karena status po ini sudah posting/approved',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lakukan validasi dulu',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Validation Failed !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda belum memilih harga satuan',
    );
}


echo json_encode($response);
