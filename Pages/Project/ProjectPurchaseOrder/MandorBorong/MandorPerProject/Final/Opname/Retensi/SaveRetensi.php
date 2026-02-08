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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
//include '../../../../../../../Function/NotifTelegramTest.php';


date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddRetensi']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHdDefault_FormAddRetensi']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormAddRetensi']));

//header
$UpahMaxPayOff_FormAddRetensi = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['UpahMaxPayOff_FormAddRetensi'])));
$TotalNetDppPayment = mysqli_real_escape_string($koneksi, trim($_POST['TotalNetDppPayment']));
$TotalNetPphPayment = mysqli_real_escape_string($koneksi, trim($_POST['TotalNetPphPayment']));
$TotalBayarNetto = mysqli_real_escape_string($koneksi, trim($_POST['TotalBayarNetto']));
$SisaKasbon  = mysqli_real_escape_string($koneksi, trim($_POST['SisaKasbon']));

//cek spk apa sudah close
$q1 = mysqli_query($koneksi, "SELECT
                                    tr_spk_upah_hd.StatusSpkUpahHd,
                                    tr_spk_upah_hd.TglMulai,
                                    tr_spk_upah_hd.TglSelesai
                                FROM
                                    tr_spk_upah_hd
                                WHERE
                                    tr_spk_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];
$TglMulai  = $data_q1['TglMulai'];
$TglSelesai  = $data_q1['TglSelesai'];

if ($StatusSpkUpahHd == 'd') {
    //cek satu tr_opname_upah_hd hanya 1 retensi di ketereganbgan
    $q2 = mysqli_query($koneksi, "SELECT
                                        IdOpnameUpahHd
                                    FROM
                                        tr_opname_upah_hd
                                    WHERE
                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                        CatatanHd = 'retensi'
                                ");
    $ada_q2 = mysqli_num_rows($q2);

    if ($ada_q2 <= 0) {
        //new auto number
        $SetNoDoc = 'SOU';

        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdOpnameUpahHd) as maxid FROM  tr_opname_upah_hd WHERE IdOpnameUpahHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdOpnameUpahHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        //insert tr_opname_upah_hd
        $q3 = mysqli_query($koneksi, "INSERT 
                                            tr_opname_upah_hd
                                            (IdOpnameUpahHd, TglDoc, IdSpkUpahHd, TglMulaiOpname, TglSelesaiOpname, TotalOpname, TotalPotongCn, JumlahTukang, CatatanHd, StatusOpnameUpahHd, InputBy, InputDate, SisaTagihan)
                                            VALUES
                                            ('" . $IdOpnameUpahHd . "','" . date('Y-m-d') . "','" . $IdSpkUpahHd . "','" . $TglMulai . "','" . $TglSelesai . "','" . $TotalNetDppPayment . "','" . $SisaKasbon . "', 0, 'retensi','a','" . $UserId . "',now(),'" . $TotalBayarNetto . "')
                                    ");

        if ($q3) {
            //merubah status tr_upah_cn_dt b --> c
            $q4 = mysqli_query($koneksi, "INSERT INTO 
                                                tr_upah_cn_pay
                                                (IdSpkUpahHd, NoTransaksi, JumlahBayar, StatusUpahCnPay)
                                                VALUES
                                                ('$IdSpkUpahHd', '$IdOpnameUpahHd', '$SisaKasbon', 'a')
                                        ");
            if ($q4) {
                ob_start();
                include "../View_OpnameUpah.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Pengajuan retensi No ' . $IdOpnameUpahHd . ' Untuk SPK No ' . $IdSpkUpahHd . ' berhasil dibuat.',
                    'html' => $html
                );
            } else {
                $gagal_q3 = mysqli_query($koneksi, "DELETE FROM tr_opname_upah_hd
                                                        WHERE
                                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' AND
                                                            TglDoc = '" . date('Y-m-d') . "' AND
                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                            TglMulaiOpname = '" . $TglMulai . "' AND
                                                            TglSelesaiOpname = '" . $TglSelesai . "' AND
                                                            TotalOpname = '" . $TotalNetDppPayment . "' AND
                                                            TotalPotongCn = '" . $SisaKasbon . "' AND
                                                            JumlahTukang = 0 AND
                                                            CatatanHd = 'retensi' AND
                                                            StatusOpnameUpahHd = 'a' AND
                                                            InputBy = '" . $UserId . "'
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulaangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulaangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi retensi sudah ada untuk nomor SPK ini !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah !',
    );
}


echo json_encode($response);
