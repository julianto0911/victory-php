<?php
ini_set('session.cookie_lifetime', 0);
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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$TabWindow = 3;

//content
$IdTrPenyusutanHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrPenyusutanHd']));
$NilaiValidasi  = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiValidasi']));

if ($NilaiValidasi == 1) {
    //cek status tr_asset_penyusutan_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusTrHd,
                                        Periode
                                    FROM
                                        tr_asset_penyusutan_hd
                                    WHERE
                                        IdTrPenyusutanHd = '$IdTrPenyusutanHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTrHd = $data_q1['StatusTrHd'];
    $Periode = $data_q1['Periode'];

    $Bulan  = substr($Periode, 0, 2);
    $Tahun  = substr($Periode, 3, 4);
    $TglAwal = $Tahun . '-' . $Bulan . '-01';
    $TglGl = date('Y-m-t', strtotime($TglAwal));






    if ($StatusTrHd == 'a') {
        //cek tr_gl_hd apa sudah ada noref IdTrPenyusutanHd
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdGlHd 
                                        FROM
                                            tr_gl_hd
                                        WHERE
                                            NoRef = '$IdTrPenyusutanHd'
                                    ");
        $ada_q2 = mysqli_num_rows($q2);

        if ($ada_q2 == 0) {
            //new auto number
            $SetNoDoc = 'TGL';

            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdGlHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


            //Journal Header
            $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$TglGl', '$IdTrPenyusutanHd', 'y', 'Asset Depreciation', 'c', '$UserId', now(), '$UserId', now(), 0)
                                            ");

            if ($qGlHd == true) {
                //mengambil nilai2 dari tr_asset_penyusutan_dt
                $q3 = mysqli_query($koneksi, "SELECT
                                                    tr_asset_penyusutan_dt.IdAssetKat,
                                                    tr_asset_penyusutan_dt.NilaiPenyusutan,
                                                    ms_asset_kategori.KdCoaBiaya,
                                                    ms_asset_kategori.KdCoaAkum,
                                                    ms_asset_kategori.NmAssetKat
                                                FROM
                                                    tr_asset_penyusutan_dt,
                                                    ms_asset_kategori
                                                WHERE
                                                    tr_asset_penyusutan_dt.IdTrPenyusutanHd = '$IdTrPenyusutanHd' AND
                                                    tr_asset_penyusutan_dt.IdAssetKat = ms_asset_kategori.IdAssetKat
                                            ");
                $JumlahData = 0;
                $JumlahBerhasilDt = 0;
                while ($data_q3 = mysqli_fetch_assoc($q3)) {
                    $IdAssetKat = $data_q3['IdAssetKat'];
                    $NilaiPenyusutan  = $data_q3['NilaiPenyusutan'];
                    $KdCoaBiaya  = $data_q3['KdCoaBiaya'];
                    $KdCoaAkum  = $data_q3['KdCoaAkum'];
                    $NmAssetKat = $data_q3['NmAssetKat'];

                    if ($NilaiPenyusutan > 0) {
                        $JumlahData++;

                        //isert dt
                        $qGlDt_D = mysqli_query($koneksi, "INSERT INTO
                                                            tr_gl_dt
                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                            VALUES
                                                            ('$IdGlHd', '$KdCoaBiaya', '0', 'D', '$NilaiPenyusutan', '$IdTrPenyusutanHd', '$NmAssetKat', 0)
                                                        ");

                        $qGlDt_C = mysqli_query($koneksi, "INSERT INTO
                                                            tr_gl_dt
                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                            VALUES
                                                            ('$IdGlHd', '$KdCoaAkum', '0', 'C', '$NilaiPenyusutan', '$IdTrPenyusutanHd', '$NmAssetKat', 0)
                                                            ");

                        if ($qGlDt_D and $qGlDt_C) {
                            $JumlahBerhasilDt++;
                        }
                    }
                }

                if ($JumlahBerhasilDt == $JumlahData) {
                    //update tr_asset_penyusutan_hd a--> b
                    $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_asset_penyusutan_hd
                                                SET
                                                    StatusTrHd = 'b',
                                                    PostBy = '$UserId',
                                                    PostDate = now()
                                                WHERE
                                                    StatusTrHd = 'a' AND
                                                    IdTrPenyusutanHd  = '$IdTrPenyusutanHd'
                                                ");
                    if ($q4 == true) {
                        ob_start();
                        include "../view_Assets.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                ' . $IdTrPenyusutanHd . ' berhasil diposting',
                            'html' => $html
                        );
                    } else {
                        $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_gl_dt
                                                                WHERE
                                                                    IdGlHd = '$IdGlHd' AND
                                                                    NoRefDt = '$IdTrPenyusutanHd' AND
                                                                    KetGlDt = '$NmAssetKat' AND
                                                                    IdTaskHd = 0
                                                            ");

                        $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_hd
                                                            WHERE
                                                                IdGlHd = '$IdGlHd' AND
                                                                TglGl = '$TglGl' AND
                                                                NoRef = '$IdTrPenyusutanHd' AND
                                                                AutoJurnal = 'y' AND
                                                                KetGlHd = 'Asset Depreciation' AND
                                                                StatusGlHd = 'c'
                                                        ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali(GLDt)!',
                        );
                    }
                } else {
                    $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_gl_dt
                                                                WHERE
                                                                    IdGlHd = '$IdGlHd' AND
                                                                    NoRefDt = '$IdTrPenyusutanHd' AND
                                                                    KetGlDt = '$NmAssetKat' AND
                                                                    IdTaskHd = 0
                                                            ");

                    $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_hd
                                                            WHERE
                                                                IdGlHd = '$IdGlHd' AND
                                                                TglGl = '$TglGl' AND
                                                                NoRef = '$IdTrPenyusutanHd' AND
                                                                AutoJurnal = 'y' AND
                                                                KetGlHd = 'Asset Depreciation' AND
                                                                StatusGlHd = 'c'
                                                        ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali(GLDt)!',
                    );
                }
            } else {
                $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            IdGlHd = '$IdGlHd' AND
                                                            TglGl = '$TglGl' AND
                                                            NoRef = '$IdTrPenyusutanHd' AND
                                                            AutoJurnal = 'y' AND
                                                            KetGlHd = 'Asset Depreciation' AND
                                                            StatusGlHd = 'c'
                                                    ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali(GLHd)!',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Double journal silahkan ulangi kembali!',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena status transaksi sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check data dulu sebelum posting !',
    );
}

echo json_encode($response);
