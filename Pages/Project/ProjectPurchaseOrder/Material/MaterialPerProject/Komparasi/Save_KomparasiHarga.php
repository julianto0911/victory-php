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
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultView_FormKomparasi']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 2;

//contertn
$IdPoReqDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReqDtView_FormKomparasi']));
$IdBarang_FormKomparasi = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_FormKomparasi']));
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier']));

$HargaSatKomparasiKotor = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatKomparasi']));
$HargaSatKomparasiKotor1 = trim(preg_replace("/[^0-9,]/", "", $HargaSatKomparasiKotor), ".,");
$HargaSatKomparasi = trim(preg_replace("/[,]/", ".", $HargaSatKomparasiKotor1), ".,"); //harga koma


$ReadyIndent = mysqli_real_escape_string($koneksi, trim($_POST['ReadyIndent']));
$LinkBarang = mysqli_real_escape_string($koneksi, trim($_POST['LinkBarang']));
$KetKomparasi = mysqli_real_escape_string($koneksi, trim($_POST['KetKomparasi']));

$QtyPoReqView_FormKomparasi_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['QtyPoReqView_FormKomparasi']));
$QtyPoReqView_FormKomparasi_Kotor1 = trim(preg_replace("/[^0-9,]/", "", $QtyPoReqView_FormKomparasi_Kotor), ".,");
$QtyPoReqView_FormKomparasi = trim(preg_replace("/[,]/", ".", $QtyPoReqView_FormKomparasi_Kotor1), ".,"); //harga koma

$IdPpn = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn']));

if ($IdProject != '' and $IdPoReqDt != '' and $IdBarang_FormKomparasi != '' and $IdSupplier != 'null' and $HargaSatKomparasi != '' and $ReadyIndent != 'null'  and $Ppn != 'null') {
    //scek status tr_po_request_dt == b
    $q4 = mysqli_query($koneksi, "SELECT
                                        StatusPoReq
                                    FROM
                                        tr_po_request_dt
                                    WHERE
                                        IdPoReqDt = '" . $IdPoReqDt . "' AND
                                        IdProject = '" . $IdProject . "'
                                ");
    $data_q4 = mysqli_fetch_assoc($q4);
    $StatusPoReq = $data_q4['StatusPoReq'];

    if ($StatusPoReq == 'b') {

        //cek type tax komparasi lama
        $q3 = mysqli_query($koneksi, "SELECT
                                        IdPpn AS IdPpnCek
                                    FROM
                                        tr_po_komparasi
                                    WHERE
                                        IdPoReqDt = '" . $IdPoReqDt . "' AND
                                        IdBarang = '" . $IdBarang_FormKomparasi . "'
                                    ");
        $data_q3 = mysqli_fetch_array($q3);
        $IdPpnCek = $data_q3['IdPpnCek'];

        if ($IdPpnCek == $IdPpn or $IdPpnCek == '') {
            //apa ID PO yang sama sudah di komparasi 2x ?
            $q1 = mysqli_query($koneksi, "SELECT 
                                            IdKomparasi
                                        FROM
                                            tr_po_komparasi
                                        WHERE
                                            IdBarang = '" . $IdBarang_FormKomparasi . "' AND
                                            IdPoReqDt = '" . $IdPoReqDt . "' AND
                                            IdSupplier = '" . $IdSupplier . "'                       
                                        ");
            $ada_q1 = mysqli_num_rows($q1);

            if ($ada_q1 <= 0) {
                //simpanm didatabase
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_po_komparasi
                                                    (TglKomparasi, IdPoReqDt, IdBarang, IdSupplier, QtyKomparasi, HargaSatKomparasi, ReadyStock, LinkBarangKomparasi, KetKomparasi, Dipilih, IdPpn, LastUpdataBy)
                                                    VALUES
                                                    ('" . date('Y-m-d') . "','" . $IdPoReqDt . "','" . $IdBarang_FormKomparasi . "','" . $IdSupplier . "','" . $QtyPoReqView_FormKomparasi . "','" . $HargaSatKomparasi . "','" . $ReadyIndent . "','" . $LinkBarang . "','" . $KetKomparasi . "','n','" . $IdPpn . "','" . $UserId . "')
                                                ");
                if ($q2) {
                    //berhasil
                    ob_start();
                    include "../View_HoPoDet.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Komparasi harga untuk barang ' . $IdBarang_FormKomparasi . ' berhasil dibuat ',
                        'html' => $html
                    );
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM 
                                                            tr_po_komparasi
                                                        WHERE
                                                            TglKomparasi = '" . date('Y-m-d') . "' AND
                                                            IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                            IdBarang = '" . $IdBarang_FormKomparasi . "' AND
                                                            IdSupplier = '" . $IdSupplier . "' AND
                                                            HargaSatKomparasi = '" . $HargaSatKomparasi . "' AND
                                                            ReadyStock = '" . $ReadyIndent . "' AND
                                                            LinkBarangKomparasi = '" . $LinkBarang . "' AND
                                                            KetKomparasi = '" . $KetKomparasi . "' AND
                                                            Dipilih = 'n' AND
                                                            LastUpdataBy = '" . $UserId . "' AND
                                                            IdPpn = '" . $IdPpn . "'
                                                    ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (10.01)',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Barang pada PO ini sudah pernah di komparasi dengan supplier yang sama',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Type tax komparasi harus sama dengan komparasi sebelumnya',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Komparasi harga tidak dapat ditambahkan lagi, karena status DO sudah berubah',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
    );
}

echo json_encode($response);
