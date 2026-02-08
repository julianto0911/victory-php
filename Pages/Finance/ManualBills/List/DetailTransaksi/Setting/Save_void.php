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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMvb']));

//kontent
$InputByDba = mysqli_real_escape_string($koneksi, trim($_POST['a_InputByDba']));
$PostByDba = mysqli_real_escape_string($koneksi, trim($_POST['a_PostByDba']));
$KpiScore = mysqli_real_escape_string($koneksi, trim($_POST['a_KpiScore']));
$AlasanVoid = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanVoid']));

//echo 'IdMvb = ' . $IdMvb . '<br>';

if (isset($_POST['a_CheckDulu'])) {
    if ($IdMvb != '' and $AlasanVoid != '') {
        //cek status tr_manualbill == c
        $q1 = mysqli_query($koneksi, "SELECT
                                        StatusMvb,
                                        IdProject AS IdProject_Mvb,
                                        InvNo AS InvNo_Mvb
                                    FROM
                                        tr_manualbill
                                    WHERE
                                        IdMvb  = '$IdMvb'
                                    ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusMvb = $data_q1['StatusMvb'];
        $IdProject_Mvb  = $data_q1['IdProject_Mvb'];
        $InvNo_Mvb = $data_q1['InvNo_Mvb'];

        if ($StatusMvb == 'c') {
            $q2 = mysqli_query($koneksi, "SELECT
                                                IdTaxHd
                                            FROM
                                                tr_tax_hd
                                            WHERE
                                                NoReferensi = '$IdMvb'
                                        ");
            $Ada_q2 = mysqli_num_rows($q2);

            if ($Ada_q2 == 0) {
                //tr_finance_invtagihan b --> y
                $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_finance_invtagihan
                                                SET
                                                    StatusFinInvTag = 'y'
                                                WHERE
                                                    StatusFinInvTag = 'b' AND
                                                    IdTransaksi = '$IdMvb' AND
                                                    TypeTransaksiFinInvTag = 'MVB' AND
                                                    IdProject = '$IdProject_Mvb'
                                            ");

                if ($q4 == true) {
                    //tr_manualbill   c --> y
                    $q5 = mysqli_query($koneksi, "UPDATE
                                                        tr_manualbill
                                                    SET
                                                        StatusMvb = 'y'
                                                    WHERE
                                                        StatusMvb = 'c' AND
                                                        IdMvb = '$IdMvb' AND
                                                        IdProject = '$IdProject_Mvb'
                                                ");
                    if ($q5 == true) {
                        //JURNAL NUMBER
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
                        
                        
                        //tgl jurnal asal untuk jurnal void
                        $q000 = mysqli_query($koneksi, "SELECT
                                                                tr_gl_hd.TglGlHd as TglGlHd_Asal
                                                            FROM
                                                                tr_gl_hd
                                                            WHERE
                                                                tr_gl_hd.NoRef = '$IdMvb' AND
                                                                tr_gl_hd.StatusGlHd = 'c'
                                                            ");
                        $data_q000 = mysqli_fetch_assoc($q000);
                        $TglGlHd_Asal = $data_q000['TglGlHd_Asal'];

                        //journal header
                        $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                            tr_gl_hd
                                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                            VALUES
                                                            ('$IdGlHd', '$TglGlHd_Asal', '$IdMvb', 'y', '$InvNo_Mvb', 'c', '$UserId', now(), '$UserId', now(), 1)
                                                        ");

                        //journal detail
                        $q3 = mysqli_query($koneksi, "SELECT
                                                            tr_gl_dt.KdCoaDetail,
                                                            tr_gl_dt.Posisi,
                                                            tr_gl_dt.NilaiDt
                                                        FROM
                                                            tr_gl_dt,
                                                            tr_gl_hd
                                                        WHERE
                                                            tr_gl_dt.IdGlHd = tr_gl_hd.IdGlHd AND
                                                            tr_gl_hd.NoRef = '$IdMvb' AND
                                                            tr_gl_hd.StatusGlHd = 'c'
                                                        ");
                        $JumlahDataGlDt = mysqli_num_rows($q3);
                        $BerhasilGlDt = 0;
                        while ($data_q3 = mysqli_fetch_assoc($q3)) {
                            $KdCoaDetail = $data_q3['KdCoaDetail'];
                            $Posisi = $data_q3['Posisi'];
                            $NilaiDt = $data_q3['NilaiDt'];

                            if ($Posisi == 'D') {
                                $PosisiBalik = 'C';
                            } else if ($Posisi == 'C') {
                                $PosisiBalik = 'D';
                            }

                            $qGlDt = mysqli_query($koneksi, "INSERT INTO
                                                                    tr_gl_dt
                                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                    VALUES
                                                                    ('$IdGlHd', '$KdCoaDetail', '$IdProject_Mvb', '$PosisiBalik', '$NilaiDt', '$IdMvb', 'Manual vendor bills void', 1)
                                                                ");

                            if ($qGlDt == true) {
                                $BerhasilGlDt++;
                            }
                        }

                        if ($JumlahDataGlDt == $BerhasilGlDt) {
                            //void 
                            $q6 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_void
                                                            (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi,  EffectOfDatabase)
                                                            VALUES
                                                            ('$InputByDba', now(), '$AlasanVoid', 'MVB', '$IdMvb', '$KpiScore')
                                                        ");

                            $q7 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_void
                                                            (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi,  EffectOfDatabase)
                                                            VALUES
                                                            ('$PostByDba', now(), '$AlasanVoid', 'MVB', '$IdMvb', '$KpiScore')
                                                        ");
                            if ($q6 == true and $q7 == true) {
                                ob_start();
                                include "../View_DetailTransaksi.php";
                                $html = ob_get_contents();
                                ob_end_clean();

                                $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                Transaction voided successfully',
                                    'html' => $html
                                );
                            } else {
                                $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_gl_dt
                                                                    WHERE
                                                                        IdGlHd = '$IdGlHd' AND
                                                                        IdProject = '$IdProject_Mvb' AND
                                                                        NoRefDt = '$IdMvb' AND
                                                                        KetGlDt = 'Manual vendor bills void' AND
                                                                        IdTaskHd = '1'
                                                                ");

                                $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_gl_hd
                                                                    WHERE
                                                                        IdGlHd = '$IdGlHd' AND
                                                                        NoRef = '$IdMvb' AND
                                                                        StatusGlHd = 'c' AND
                                                                        LastUpdateBy = '$UserId' AND
                                                                        IdTaskHd = '1'
                                                                ");

                                $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                                    tr_manualbill
                                                                SET
                                                                    StatusMvb = 'c'
                                                                WHERE
                                                                    StatusMvb = 'y' AND
                                                                    IdMvb = '$IdMvb' AND
                                                                    IdProject = '$IdProject_Mvb'
                                                            ");

                                $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                                    tr_finance_invtagihan
                                                                SET
                                                                    StatusFinInvTag = 'b'
                                                                WHERE
                                                                    StatusFinInvTag = 'y' AND
                                                                    IdTransaksi = '$IdMvb' AND
                                                                    TypeTransaksiFinInvTag = 'MVB' AND
                                                                    IdProject = '$IdProject_Mvb'
                                                            ");
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q6+7) !',
                                );
                            }
                        } else {
                            $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_gl_dt
                                                                    WHERE
                                                                        IdGlHd = '$IdGlHd' AND
                                                                        IdProject = '$IdProject_Mvb' AND
                                                                        NoRefDt = '$IdMvb' AND
                                                                        KetGlDt = 'Manual vendor bills void' AND
                                                                        IdTaskHd = '1'
                                                                ");

                            $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_gl_hd
                                                                    WHERE
                                                                        IdGlHd = '$IdGlHd' AND
                                                                        NoRef = '$IdMvb' AND
                                                                        StatusGlHd = 'c' AND
                                                                        LastUpdateBy = '$UserId' AND
                                                                        IdTaskHd = '1'
                                                                ");

                            $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                                    tr_manualbill
                                                                SET
                                                                    StatusMvb = 'c'
                                                                WHERE
                                                                    StatusMvb = 'y' AND
                                                                    IdMvb = '$IdMvb' AND
                                                                    IdProject = '$IdProject_Mvb'
                                                            ");

                            $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                                    tr_finance_invtagihan
                                                                SET
                                                                    StatusFinInvTag = 'b'
                                                                WHERE
                                                                    StatusFinInvTag = 'y' AND
                                                                    IdTransaksi = '$IdMvb' AND
                                                                    TypeTransaksiFinInvTag = 'MVB' AND
                                                                    IdProject = '$IdProject_Mvb'
                                                            ");
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q5) !',
                            );
                        }
                    } else {
                        $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                                tr_manualbill
                                                            SET
                                                                StatusMvb = 'c'
                                                            WHERE
                                                                StatusMvb = 'y' AND
                                                                IdMvb = '$IdMvb' AND
                                                                IdProject = '$IdProject_Mvb'
                                                        ");

                        $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                                    tr_finance_invtagihan
                                                                SET
                                                                    StatusFinInvTag = 'b'
                                                                WHERE
                                                                    StatusFinInvTag = 'y' AND
                                                                    IdTransaksi = '$IdMvb' AND
                                                                    TypeTransaksiFinInvTag = 'MVB' AND
                                                                    IdProject = '$IdProject_Mvb'
                                                            ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q5) !',
                        );
                    }
                } else {
                    $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                            tr_finance_invtagihan
                                                        SET
                                                            StatusFinInvTag = 'b'
                                                        WHERE
                                                            StatusFinInvTag = 'y' AND
                                                            IdTransaksi = '$IdMvb' AND
                                                            TypeTransaksiFinInvTag = 'MVB' AND
                                                            IdProject = '$IdProject_Mvb'
                                                    ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q4) !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi tidak dapat divoid, silahkan hapus semua tax data dulu !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyatan dulu !',
    );
}

echo json_encode($response);
