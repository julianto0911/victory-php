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

include('../../../Connection/DbaConnection.php');
include('../../../Library/inc.session.php');
include('../../../Function/DateToIndo.php');
include('../../../Function/TglMysql_Vuk.php');
include('../../../Function/Enkripsi/function.php');
include('../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$NmProject_FormProsesBeli = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormProsesBeli']));
$IdAssetProject_FormProsesBeli = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormProsesBeli']));
$NmAsset_FormProsesBeli = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmAsset_FormProsesBeli']))));
$TanggalPerolehan_FormProsesBeli = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TanggalPerolehan_FormProsesBeli'])));
$IdMsItemSat_FormProsesBeli = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_FormProsesBeli']));
$Qty_FormProsesBeli = mysqli_real_escape_string($koneksi, trim($_POST['Qty_FormProsesBeli']));
$HargaPerolehan_FormProsesBeli = mysqli_real_escape_string($koneksi, trim($_POST['HargaPerolehan_FormProsesBeli']));
$IdProject_FormProsesBeli = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormProsesBeli']));
$Klasifikasi_FormProsesBeli = mysqli_real_escape_string($koneksi, trim($_POST['Klasifikasi_FormProsesBeli']));
$NilaiValidasi_FormProsesBeli  = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormProsesBeli']));



$IdAssetKatNewMix  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAssetKatNew']));
$PecahKat = explode(",", $IdAssetKatNewMix);
$IdAssetKatNew = $PecahKat[0];
$KdCoaAktivaNew = $PecahKat[1];

$IdAssetKatOld  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAssetKatOld']));
$KdCoaAktivaOld  = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaAktivaOld']));

//pecah satuan
$KodeAwal = substr($IdAssetProject_FormProsesBeli, 0, 1);
$HargaPerolehan_FormProsesBeli_Satuan = $HargaPerolehan_FormProsesBeli / $Qty_FormProsesBeli;



if ($NilaiValidasi_FormProsesBeli == '1' and $IdAssetProject_FormProsesBeli != '' and $NmAsset_FormProsesBeli != '' and $TanggalPerolehan_FormProsesBeli != '--' and $IdMsItemSat_FormProsesBeli != 'null' and $Qty_FormProsesBeli > 0 and $HargaPerolehan_FormProsesBeli != '' and $IdProject_FormProsesBeli != '' and $Klasifikasi_FormProsesBeli != '' and $IdAssetKatNewMix != '' and $IdAssetKatNewMix != 'null' and $IdAssetKatNewMix != null) {
    $JumlahBerhasil_q1 = 0;
    for ($i = 1; $i <= $Qty_FormProsesBeli; $i++) {
        $IdAssetProject_FormProsesBeli_New = $IdAssetProject_FormProsesBeli . '.' . sprintf("%02s", $i);

        //add  tr_asset_project_hd
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_asset_project_hd
                                            (IdAssetProject, NmAsset, TanggalPerolehan, IdMsItemSat, Qty, HargaPerolehan, IdProject, Klasifikasi, IdAssetGroup, IdAssetKat, StatusAssetHd, LastUpdateBy, LastUpdateDate, ParentCode)
                                            VALUES
                                            ('$IdAssetProject_FormProsesBeli_New','$NmAsset_FormProsesBeli','$TanggalPerolehan_FormProsesBeli','" . $IdMsItemSat_FormProsesBeli . "',1,'" . $HargaPerolehan_FormProsesBeli_Satuan . "','" . $IdProject_FormProsesBeli . "','" . $Klasifikasi_FormProsesBeli . "', '" . $KodeAwal . "','$IdAssetKatNew','a','" . $UserId . "',now(),'" . $IdAssetProject_FormProsesBeli . "')
                                        ");

        //Jourbnal check
        if ($IdAssetKatNew == $IdAssetKatOld) {
            $qGlHd = true;
            $qGlDt_1 = true;
            $qGlDt_2 = true;
        } else {
            //asset lama dan baru gak sama
            //====> GL number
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
            $IdGlHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


            //====> GL HEADER
            $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_hd
                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$TanggalPerolehan_FormProsesBeli', 'VUK/ADJ/$IdAssetProject_FormProsesBeli', 'y', 'Asset capitalization', 'c', '$UserId', now(), '$UserId', now(), 0)
                                                ");

            //====> GL DETAIL //lama credit
            $qGlDt_1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoaAktivaOld', '$IdProject_FormProsesBeli', 'C', '$HargaPerolehan_FormProsesBeli', 'VUK/ADJ/$IdAssetProject_FormProsesBeli', 'Asset capitalization', 0)
                                                ");

            //====> GL DETAIL //baru debit
            $qGlDt_2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoaAktivaNew', '$IdProject_FormProsesBeli', 'D', '$HargaPerolehan_FormProsesBeli', 'VUK/ADJ/$IdAssetProject_FormProsesBeli', 'Asset capitalization', 0)
                                                ");
        }

        if ($q1 == true and $qGlHd == true and $qGlDt_1 == true and $qGlDt_2 == true) {
            $JumlahBerhasil_q1++;
        }
    }

    if ($JumlahBerhasil_q1 == $Qty_FormProsesBeli) {
        //mengubah status r_asset_project
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_asset_project
                                        SET
                                            StatusAssetProject = 'b'
                                        WHERE
                                            StatusAssetProject = 'a' AND
                                            IdAssetProject = '" . $IdAssetProject_FormProsesBeli . "' AND
                                            IdProject = '" . $IdProject_FormProsesBeli . "'
                                    ");

        if ($q2) {
            $a = ('detail_1=' . $IdProject_FormProsesBeli);
            $Klik = "<a href='media?page=h001&$a' class='text-info'>Click disini</a>";

            ob_start();
            include "View_Asset.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            ' . $IdAssetProject_FormProsesBeli . ' berhasil disimpan pada ' . $NmProject_FormProsesBeli . ' Silahkan ' . $Klik . ' untuk mengisi detail asset ini',
                'html' => $html
            );
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_project
                                            SET
                                                StatusAssetProject = 'a'
                                            WHERE
                                                StatusAssetProject = 'b' AND
                                                IdAssetProject = '" . $IdAssetProject_FormProsesBeli . "' AND
                                                IdProject = '" . $IdProject_FormProsesBeli . "'
                                        ");

            $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_asset_project_hd
                                                WHERE
                                                    ParentCode = '" . $IdAssetProject_FormProsesBeli . "' AND
                                                    IdProject = '" . $IdProject_FormProsesBeli . "' AND
                                                    StatusAssetHd = 'a'
                                            ");

            $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                        tr_gl_hd
                                                    WHERE
                                                        IdGlHd = '$IdGlHd' AND
                                                        NoRef = 'VUK/ADJ/$IdAssetProject_FormProsesBeli' AND
                                                        StatusGlHd = 'c' AND
                                                        LastUpdateBy = '$UserId'
                                                ");

            $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                        tr_gl_dt
                                                    WHERE
                                                        IdGlHd = '$IdGlHd' AND
                                                        IdProject = '$IdProject_FormProsesBeli' AND
                                                        NoRefDt = 'VUK/ADJ/$IdAssetProject_FormProsesBeli'
                                                ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. Silahkan ulangi kembali !',
            );
        }
    } else {
        $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_asset_project_hd
                                                WHERE
                                                    ParentCode = '" . $IdAssetProject_FormProsesBeli . "' AND
                                                    IdProject = '" . $IdProject_FormProsesBeli . "' AND
                                                    StatusAssetHd = 'a'
                                            ");

        $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                        tr_gl_hd
                                                    WHERE
                                                        IdGlHd = '$IdGlHd' AND
                                                        NoRef = 'VUK/ADJ/$IdAssetProject_FormProsesBeli' AND
                                                        StatusGlHd = 'c' AND
                                                        LastUpdateBy = '$UserId'
                                                ");

        $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gl_dt
                                                WHERE
                                                    IdGlHd = '$IdGlHd' AND
                                                    IdProject = '$IdProject_FormProsesBeli' AND
                                                    NoRefDt = 'VUK/ADJ/$IdAssetProject_FormProsesBeli'
                                            ");

        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. Silahkan ulangi kembali 1!',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan mengisi data yang diperlukan !',
    );
}


echo json_encode($response);
