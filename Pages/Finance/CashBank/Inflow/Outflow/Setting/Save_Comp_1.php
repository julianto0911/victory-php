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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');
include('../../../../../Function/DateTigaDigit.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$TabWindow = 2;
$KeluarMasuk = 'K';
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdNcbHd']));
$StatusNcbHd_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusNcbHd']));
$TipeTransHd = mysqli_real_escape_string($koneksi, trim($_POST['a_TipeTransHd']));


//header
$AlasanVoid = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanVoid']));
$Pilihan = mysqli_real_escape_string($koneksi, trim($_POST['a_Pilihan']));
$IdMsVoucher = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsVoucher']));

//contetn detail
$IdCashBankHdComp = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCashBankHdComp']));
$IdCashBankDtComp = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCashBankDtComp']));

//kpi
$InputByDba = mysqli_real_escape_string($koneksi, trim($_POST['a_InputByDba']));
$PostByDba = mysqli_real_escape_string($koneksi, trim($_POST['a_PostByDba']));
$KpiScore = mysqli_real_escape_string($koneksi, trim($_POST['a_KpiScore']));


if ($AlasanVoid != '' and $Pilihan != '' and $IdCashBankHdComp != '' and $IdCashBankDtComp != '') {
    //cek status tr_ncb_hd == e
    $q1 = mysqli_query($koneksi, "SELECT 
                                        StatusNcbHd,
                                        CashBank AS IdCashBankHdComp_1_Lama,
                                        IdCashBankDetail AS IdCashBankDtComp_1_Lama
                                    FROM
                                        tr_ncb_hd
                                    WHERE
                                        IdNcbHd = '$IdNcbHd' AND
                                        IdMsVoucher = '$IdMsVoucher'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusNcbHd = $data_q1['StatusNcbHd'];
    $IdCashBankHdComp_1_Lama = $data_q1['IdCashBankHdComp_1_Lama'];
    $IdCashBankDtComp_1_Lama = $data_q1['IdCashBankDtComp_1_Lama'];

    if ($StatusNcbHd == 'e') {
        //mernubah tr_ncb_hd 
        $q100 = mysqli_query($koneksi, "UPDATE
                                            tr_ncb_hd
                                        SET
                                            CashBank = '$IdCashBankHdComp',
                                            IdCashBankDetail = '$IdCashBankDtComp'
                                        WHERE
                                            IdNcbHd = '$IdNcbHd' AND 
                                            IdMsVoucher = '$IdMsVoucher'
                                        ");


        if ($q100 == true) {
            //mengambil accunt bank Lama
            if ($IdCashBankHdComp_1_Lama == 'cash') {
                $q20 = mysqli_query($koneksi, "SELECT
                                                KdCoaDetail AS KdCoaDetail_1_Lama
                                            FROM
                                                ms_kas
                                            WHERE
                                                IdMsKas = '$IdCashBankDtComp_1_Lama'
                                        ");
            } else if ($IdCashBankHdComp_1_Lama == 'bank') {
                $q20 = mysqli_query($koneksi, "SELECT
                                                KdCoaDetail AS KdCoaDetail_1_Lama
                                            FROM
                                                ms_bank
                                            WHERE
                                                IdMsBank = '$IdCashBankDtComp_1_Lama'
                                        ");
            }

            $data_q20 = mysqli_fetch_assoc($q20);
            $KdCoaDetail_1_Lama = $data_q20['KdCoaDetail_1_Lama'];


            //mengambil accunt bank Baru
            if ($IdCashBankHdComp == 'cash') {
                $q2 = mysqli_query($koneksi, "SELECT
                                                KdCoaDetail AS KdCoaDetail_1_New
                                            FROM
                                                ms_kas
                                            WHERE
                                                IdMsKas = '$IdCashBankDtComp'
                                        ");
            } else if ($IdCashBankHdComp == 'bank') {
                $q2 = mysqli_query($koneksi, "SELECT
                                                KdCoaDetail AS KdCoaDetail_1_New
                                            FROM
                                                ms_bank
                                            WHERE
                                                IdMsBank = '$IdCashBankDtComp'
                                        ");
            }

            $data_q2 = mysqli_fetch_assoc($q2);
            $KdCoaDetail_1_New = $data_q2['KdCoaDetail_1_New'];

            //====> JOURNAL NO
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
                                                tr_gl_dt
                                                JOIN tr_gl_hd ON tr_gl_dt.IdGlHd = tr_gl_hd.IdGlHd
                                            WHERE
                                                tr_gl_dt.NoRefDt = '$IdMsVoucher' AND
                                                tr_gl_dt.KetGlDt = '$IdNcbHd' AND
                                                tr_gl_dt.KdCoaDetail = '$KdCoaDetail_1_Lama'
                                        ");
            $data_q000 = mysqli_fetch_assoc($q000);
            $TglGlHd_Asal = $data_q000['TglGlHd_Asal'];
            

            //====> JOURNAL HEADER
            $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$TglGlHd_Asal', '$IdMsVoucher', 'y', '$IdNcbHd', 'c', '$UserId', now(), '$UserId', now(), 1)
                                            ");

            //====> JOURNAL DT
            $q3 = mysqli_query($koneksi, "SELECT
                                            tr_gl_dt.IdProject As IdProject_Dba,
                                            tr_gl_dt.Posisi AS Posisi_Dba,
                                            tr_gl_dt.NilaiDt AS NilaiDt_Dba
                                        FROM
                                            tr_gl_dt
                                        WHERE
                                            tr_gl_dt.NoRefDt = '$IdMsVoucher' AND
                                            tr_gl_dt.KetGlDt = '$IdNcbHd' AND
                                            tr_gl_dt.KdCoaDetail = '$KdCoaDetail_1_Lama'
                                    ");
            $JumlahDtLama = mysqli_num_rows($q3);
            $BerhasilGlNew = 0;

            while ($data_q3 = mysqli_fetch_assoc($q3)) {
                $IdProject_Dba = $data_q3['IdProject_Dba'];
                $Posisi_Dba = $data_q3['Posisi_Dba'];
                $NilaiDt_Dba = $data_q3['NilaiDt_Dba'];

                if ($Posisi_Dba == 'C') {
                    $Posisi_New = 'D';
                } else {
                    $Posisi_New = 'C';
                }

                $qGlDt1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoaDetail_1_Lama', '$IdProject_Dba', '$Posisi_New', '$NilaiDt_Dba', '$IdMsVoucher', '$IdNcbHd', 1)
                                            ");

                $qGlDt2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoaDetail_1_New', '$IdProject_Dba', '$Posisi_Dba', '$NilaiDt_Dba', '$IdMsVoucher', '$IdNcbHd', 1)
                                                ");

                if ($qGlDt1 == true and $qGlDt2 == true) {
                    $BerhasilGlNew++;
                }
            }

            if ($qGlHd == true and $BerhasilGlNew == $JumlahDtLama) {
                //kpi
                $Kpi1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_void
                                                    (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi, NoVoucher, EffectOfDatabase)
                                                    VALUES
                                                    ('$InputByDba', now(), '$AlasanVoid', 'NCB', '$IdNcbHd', '$IdMsVoucher', '$KpiScore')
                                            ");

                $Kpi2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_void
                                                    (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi, NoVoucher, EffectOfDatabase)
                                                    VALUES
                                                    ('$PostByDba', now(), '$AlasanVoid', 'NCB', '$IdNcbHd', '$IdMsVoucher', '$KpiScore')
                                                    ");

                ob_start();
                include "../AddNewOutflow_View.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Void : Source of fund updated. ',
                    'html' => $html
                );
            } else {
                $gagal_q100 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_hd
                                                SET
                                                    CashBank = '$IdCashBankHdComp_1_Lama'
                                                    IdCashBankDetail = '$IdCashBankDtComp_1_Lama'
                                                WHERE
                                                    IdNcbHd = '$IdNcbHd' AND 
                                                    IdMsVoucher = '$IdMsVoucher'
                                                ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksai gagal, Silahkan ulangi kembali 2 ',
                );
            }
        } else {
            $gagal_q100 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_hd
                                                SET
                                                    CashBank = '$IdCashBankHdComp_1_Lama',
                                                    IdCashBankDetail = '$IdCashBankDtComp_1_Lama'
                                                WHERE
                                                    IdNcbHd = '$IdNcbHd' AND 
                                                    IdMsVoucher = '$IdMsVoucher'
                                                ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksai gagal, Silahkan ulangi kembali 1 ',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan)',
    );
}

echo json_encode($response);
