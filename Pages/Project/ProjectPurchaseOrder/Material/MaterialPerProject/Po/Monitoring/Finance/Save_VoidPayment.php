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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


//====> DEFAULT
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoHd']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));

//CONTENT
$IdPayment = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPayment']));
$InvNo = mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo']));

if ($IdPayment) {
    //===> 1 Cek data
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusMaterialPay,
                                        TypePayment
                                    FROM
                                        tr_material_payment
                                    WHERE
                                        IdPoHd = '$IdPoHd' AND
                                        IdMaterialPayment = '$IdPayment'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusMaterialPay = $data_q1['StatusMaterialPay'];
    $TypePayment  = $data_q1['TypePayment'];

    if ($StatusMaterialPay != 'a' or $StatusMaterialPay != 'b') {

        //WAITING FOR PAYMENT StatusMaterialPay == 'c'
        if ($StatusMaterialPay == 'c') {
            //JIKA SINGLE PAYMENT TypePayment  == 1
            if ($TypePayment == 1) {
                $q11 = mysqli_query($koneksi, "SELECT
                                            StatusTaxHd
                                        FROM
                                            tr_tax_hd
                                        WHERE
                                            NoDoc = '$InvNo' AND
                                            NoReferensi = '$IdPoHd' AND
                                            IdTaskHd = '$IdTaskHd'
                                    ");
                $ada_q11 = mysqli_num_rows($q11);
                $data_q11 = mysqli_fetch_assoc($q11);
                $StatusTaxHd = $data_q11['StatusTaxHd'];

                if ($StatusTaxHd == 'a' or $ada_q11 <= 0) {
                    //==> 2. jurnal
                    //Auto number junral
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
                    $IdGlHd_New = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                    //mengambil tanggal awal jurnal
                    $q000 = mysqli_query($koneksi, "SELECT
                                                            tr_gl_hd.TglGlHd as TglGlHd_Asal
                                                        FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            tr_gl_hd.NoRef = '$IdPoHd' AND
                                                            tr_gl_hd.KetGlHd like 'Invoice Matching $InvNo%' AND
                                                            tr_gl_hd.StatusGlHd = 'c'
                                                    ");
                    $data_q000 = mysqli_fetch_assoc($q000);
                    $TglGlHd_Asal = $data_q000['TglGlHd_Asal'];


                    //add header jurnal
                    $q20 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_hd
                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_New', '$TglGlHd_Asal', '$IdPoHd', 'y', 'Revoke Matching $InvNo', 'c', '$UserId', now(), '$UserId', now(), 0)
                                                ");
                    if ($q20 == true) {
                        $q21 = mysqli_query($koneksi, "SELECT
                                                            tr_gl_dt.KdCoaDetail AS KdCoa_Asal,
                                                            tr_gl_dt.IdProject AS IdProject_Asal,
                                                            tr_gl_dt.Posisi AS Posisi_Asal,
                                                            tr_gl_dt.NilaiDt AS NilaiDt_Asal
                                                        FROM
                                                            tr_gl_hd
                                                            JOIN tr_gl_dt ON tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd
                                                        WHERE
                                                            tr_gl_hd.NoRef = '$IdPoHd' AND
                                                            tr_gl_hd.KetGlHd like 'Invoice Matching $InvNo%' AND
                                                            tr_gl_hd.StatusGlHd = 'c'
                                                    ");

                        $JumlahLine_q21 = mysqli_num_rows($q21);
                        $JumlahBerhasil_q22 = 0;
                        while ($data_q21 = mysqli_fetch_assoc($q21)) {
                            $KdCoa_Asal = $data_q21['KdCoa_Asal'];
                            $IdProject_Asal = $data_q21['IdProject_Asal'];
                            $NilaiDt_Asal = $data_q21['NilaiDt_Asal'];

                            $Posisi_Asal = $data_q21['Posisi_Asal'];
                            if ($Posisi_Asal == 'D') {
                                $Posisi_New = 'C';
                            } else {
                                $Posisi_New = 'D';
                            }

                            $q22 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('$IdGlHd_New', '$KdCoa_Asal', '$IdProject_Asal', '$Posisi_New', '$NilaiDt_Asal', '$IdPoHd', 'Revoke Matching $InvNo', 0)
                                                            ");

                            if ($q22 == true) {
                                $JumlahBerhasil_q22++;
                            }
                        }

                        if ($JumlahLine_q21 == $JumlahBerhasil_q22) {
                            //====> 3. tr_gr_hd
                            $q30 = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_hd
                                                        SET
                                                        StatusGrHd = 'b',
                                                        IdPayment = null,
                                                        LastUpdateBy = '$UserId',
                                                        LastUpdateDate = now()
                                                        WHERE
                                                        StatusGrHd = 'c' AND
                                                        IdPoHd = '$IdPoHd' AND
                                                        IdPayment = '$IdPayment'
                                                    ");
                            if ($q30 == true) {
                                //====> 4. tr_material_payment
                                $q40 = mysqli_query($koneksi, "UPDATE
                                                        tr_material_payment
                                                    SET
                                                        StatusMaterialPay = 'v',
                                                        InputBy = '$UserId',
                                                        InputDate = now()
                                                    WHERE
                                                        IdMaterialPayment = '$IdPayment' AND
                                                        StatusMaterialPay = 'c' AND
                                                        IdPoHd = '$IdPoHd'
                                                    ");
                                if ($q40 == true) {
                                    $q50 = mysqli_query($koneksi, "UPDATE
                                                                tr_tax_hd
                                                            SET
                                                                StatusTaxHd = 'v'
                                                            WHERE
                                                                NoReferensi = '$IdPoHd' AND
                                                                NoDoc = '$InvNo' AND
                                                                IdTaskHd = '$IdTaskHd' AND
                                                                StatusTaxHd = 'a'
                                                        ");
                                    if ($q50 = true) {
                                        //===> 6. tr_finance_invtagihan : b --> v
                                        $q60 = mysqli_query($koneksi, "UPDATE 
                                                                tr_finance_invtagihan
                                                            SET
                                                                StatusFinInvTag = 'v'
                                                            WHERE
                                                                StatusFinInvTag = 'b' AND
                                                                InvNo = '$InvNo' AND
                                                                IdTransaksi = '$IdPoHd' AND
                                                                IdTaskHd = '$IdTaskHd'
                                                            ");
                                        if ($q60 == true) {
                                            //===>7. tr_task_hd all to a
                                            $q70 = mysqli_query($koneksi, "UPDATE
                                                                        tr_task_hd
                                                                    SET
                                                                        StatusTaskHd = 'c'
                                                                    WHERE
                                                                        IdTaskHd = '$IdTaskHd'
                                                                ");
                                            if ($q70 == true) {
                                                $Selesai = 'OKE';
                                            } else {
                                                //gagal q70
                                                $gagal_q70 = mysqli_query($koneksi, "UPDATE
                                                                                tr_task_hd
                                                                            SET
                                                                                StatusTaskHd = 'b'
                                                                            WHERE
                                                                                IdTaskHd = '$IdTaskHd' 
                                                                        ");

                                                $gagal_q20 = mysqli_query($koneksi, "UPDATE 
                                                                        tr_finance_invtagihan
                                                                    SET
                                                                        StatusFinInvTag = 'b'
                                                                    WHERE
                                                                        StatusFinInvTag = 'v' AND
                                                                        InvNo = '$InvNo' AND
                                                                        IdTransaksi = '$IdPoHd' AND
                                                                        IdTaskHd = '$IdTaskHd'
                                                                    ");
                                                $gagal_q50 = mysqli_query($koneksi, "UPDATE
                                                                        tr_tax_hd
                                                                    SET
                                                                        StatusTaxHd = 'a'
                                                                    WHERE
                                                                        NoReferensi = '$IdPoHd' AND
                                                                        NoDoc = '$InvNo' AND
                                                                        IdTaskHd = '$IdTaskHd' AND
                                                                        StatusTaxHd = 'v'
                                                                ");
                                                $gagal_q40 = mysqli_query($koneksi, "UPDATE
                                                                        tr_material_payment
                                                                    SET
                                                                        StatusMaterialPay = 'd',
                                                                        InputBy = '$UserId',
                                                                        InputDate = now()
                                                                    WHERE
                                                                        IdMaterialPayment = '$IdPayment' AND
                                                                        StatusMaterialPay = 'v' AND
                                                                        IdPoHd = '$IdPoHd'
                                                                    ");
                                                $gagal_q30 = mysqli_query($koneksi, "UPDATE
                                                                            tr_gr_hd
                                                                        SET
                                                                            StatusGrHd = 'c',
                                                                            LastUpdateBy = '$UserId',
                                                                            LastUpdateDate = now()
                                                                        WHERE
                                                                            StatusGrHd = 'b' AND
                                                                            IdPoHd = '$IdPoHd' AND
                                                                            IdPayment = '$IdPayment'
                                                                    ");
                                                $gagal_q20 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_gl_hd
                                                                        WHERE
                                                                            IdGlHd = '$IdGlHd_New' AND
                                                                            NoRef = '$IdPoHd' AND
                                                                            StatusGlHd = 'c' AND
                                                                            LastUpdateBy = '$UserId'
                                                                    ");

                                                $gagal_q22 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_gl_dt
                                                                        WHERE
                                                                            IdGlHd = '$IdGlHd_New' AND
                                                                            NoRefDt = '$IdPoHd' AND
                                                                            KetGlDt = 'Revoke Matching $InvNo'
                                                                    ");
                                                $response = array(
                                                    'status' => 'gagal',
                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (q60) !',
                                                );
                                            }
                                        } else {
                                            //gagal q60
                                            $gagal_q20 = mysqli_query($koneksi, "UPDATE 
                                                                        tr_finance_invtagihan
                                                                    SET
                                                                        StatusFinInvTag = 'b'
                                                                    WHERE
                                                                        StatusFinInvTag = 'v' AND
                                                                        InvNo = '$InvNo' AND
                                                                        IdTransaksi = '$IdPoHd' AND
                                                                        IdTaskHd = '$IdTaskHd'
                                                                    ");
                                            $gagal_q50 = mysqli_query($koneksi, "UPDATE
                                                                        tr_tax_hd
                                                                    SET
                                                                        StatusTaxHd = 'a'
                                                                    WHERE
                                                                        NoReferensi = '$IdPoHd' AND
                                                                        NoDoc = '$InvNo' AND
                                                                        IdTaskHd = '$IdTaskHd' AND
                                                                        StatusTaxHd = 'v'
                                                                ");
                                            $gagal_q40 = mysqli_query($koneksi, "UPDATE
                                                                        tr_material_payment
                                                                    SET
                                                                        StatusMaterialPay = 'd',
                                                                        InputBy = '$UserId',
                                                                        InputDate = now()
                                                                    WHERE
                                                                        IdMaterialPayment = '$IdPayment' AND
                                                                        StatusMaterialPay = 'v' AND
                                                                        IdPoHd = '$IdPoHd'
                                                                    ");
                                            $gagal_q30 = mysqli_query($koneksi, "UPDATE
                                                                            tr_gr_hd
                                                                        SET
                                                                            StatusGrHd = 'c',
                                                                            LastUpdateBy = '$UserId',
                                                                            LastUpdateDate = now()
                                                                        WHERE
                                                                            StatusGrHd = 'b' AND
                                                                            IdPoHd = '$IdPoHd' AND
                                                                            IdPayment = '$IdPayment'
                                                                    ");
                                            $gagal_q20 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_gl_hd
                                                                        WHERE
                                                                            IdGlHd = '$IdGlHd_New' AND
                                                                            NoRef = '$IdPoHd' AND
                                                                            StatusGlHd = 'c' AND
                                                                            LastUpdateBy = '$UserId'
                                                                    ");

                                            $gagal_q22 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_gl_dt
                                                                        WHERE
                                                                            IdGlHd = '$IdGlHd_New' AND
                                                                            NoRefDt = '$IdPoHd' AND
                                                                            KetGlDt = 'Revoke Matching $InvNo'
                                                                    ");
                                            $response = array(
                                                'status' => 'gagal',
                                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (q60) !',
                                            );
                                        }
                                    } else {
                                        //gagal q50
                                        $gagal_q50 = mysqli_query($koneksi, "UPDATE
                                                                        tr_tax_hd
                                                                    SET
                                                                        StatusTaxHd = 'a'
                                                                    WHERE
                                                                        NoReferensi = '$IdPoHd' AND
                                                                        NoDoc = '$InvNo' AND
                                                                        IdTaskHd = '$IdTaskHd' AND
                                                                        StatusTaxHd = 'v'
                                                                ");
                                        $gagal_q40 = mysqli_query($koneksi, "UPDATE
                                                                    tr_material_payment
                                                                SET
                                                                    StatusMaterialPay = 'd',
                                                                    InputBy = '$UserId',
                                                                    InputDate = now()
                                                                WHERE
                                                                    IdMaterialPayment = '$IdPayment' AND
                                                                    StatusMaterialPay = 'v' AND
                                                                    IdPoHd = '$IdPoHd'
                                                                ");
                                        $gagal_q30 = mysqli_query($koneksi, "UPDATE
                                                                            tr_gr_hd
                                                                        SET
                                                                            StatusGrHd = 'c',
                                                                            LastUpdateBy = '$UserId',
                                                                            LastUpdateDate = now()
                                                                        WHERE
                                                                            StatusGrHd = 'b' AND
                                                                            IdPoHd = '$IdPoHd' AND
                                                                            IdPayment = '$IdPayment'
                                                                    ");
                                        $gagal_q20 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_gl_hd
                                                                        WHERE
                                                                            IdGlHd = '$IdGlHd_New' AND
                                                                            NoRef = '$IdPoHd' AND
                                                                            StatusGlHd = 'c' AND
                                                                            LastUpdateBy = '$UserId'
                                                                    ");

                                        $gagal_q22 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_gl_dt
                                                                        WHERE
                                                                            IdGlHd = '$IdGlHd_New' AND
                                                                            NoRefDt = '$IdPoHd' AND
                                                                            KetGlDt = 'Revoke Matching $InvNo'
                                                                    ");

                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (q50) !',
                                        );
                                    }
                                } else {
                                    //gagal q50
                                    $gagal_q40 = mysqli_query($koneksi, "UPDATE
                                                                    tr_material_payment
                                                                SET
                                                                    StatusMaterialPay = 'd',
                                                                    InputBy = '$UserId',
                                                                    InputDate = now()
                                                                WHERE
                                                                    IdMaterialPayment = '$IdPayment' AND
                                                                    StatusMaterialPay = 'v' AND
                                                                    IdPoHd = '$IdPoHd'
                                                                ");
                                    $gagal_q30 = mysqli_query($koneksi, "UPDATE
                                                                        tr_gr_hd
                                                                    SET
                                                                        StatusGrHd = 'c',
                                                                        LastUpdateBy = '$UserId',
                                                                        LastUpdateDate = now()
                                                                    WHERE
                                                                        StatusGrHd = 'b' AND
                                                                        IdPoHd = '$IdPoHd' AND
                                                                        IdPayment = '$IdPayment'
                                                                ");
                                    $gagal_q20 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_gl_hd
                                                                    WHERE
                                                                        IdGlHd = '$IdGlHd_New' AND
                                                                        NoRef = '$IdPoHd' AND
                                                                        StatusGlHd = 'c' AND
                                                                        LastUpdateBy = '$UserId'
                                                                ");

                                    $gagal_q22 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_gl_dt
                                                                    WHERE
                                                                        IdGlHd = '$IdGlHd_New' AND
                                                                        NoRefDt = '$IdPoHd' AND
                                                                        KetGlDt = 'Revoke Matching $InvNo'
                                                                ");
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (q50) !',
                                    );
                                }
                            } else {
                                //gagal q30
                                $gagal_q30 = mysqli_query($koneksi, "UPDATE
                                                                tr_gr_hd
                                                            SET
                                                                StatusGrHd = 'c',
                                                                LastUpdateBy = '$UserId',
                                                                LastUpdateDate = now()
                                                            WHERE
                                                                StatusGrHd = 'b' AND
                                                                IdPoHd = '$IdPoHd' AND
                                                                IdPayment = '$IdPayment'
                                                        ");
                                $gagal_q20 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_gl_hd
                                                                WHERE
                                                                    IdGlHd = '$IdGlHd_New' AND
                                                                    NoRef = '$IdPoHd' AND
                                                                    StatusGlHd = 'c' AND
                                                                    LastUpdateBy = '$UserId'
                                                            ");

                                $gagal_q22 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_gl_dt
                                                                WHERE
                                                                    IdGlHd = '$IdGlHd_New' AND
                                                                    NoRefDt = '$IdPoHd' AND
                                                                    KetGlDt = 'Revoke Matching $InvNo'
                                                            ");

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q30) !',
                                );
                            }
                        } else {
                            //gagal q22
                            $gagal_q20 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            IdGlHd = '$IdGlHd_New' AND
                                                            NoRef = '$IdPoHd' AND
                                                            StatusGlHd = 'c' AND
                                                            LastUpdateBy = '$UserId'
                                                    ");

                            $gagal_q22 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gl_dt
                                                        WHERE
                                                            IdGlHd = '$IdGlHd_New' AND
                                                            NoRefDt = '$IdPoHd' AND
                                                            KetGlDt = 'Revoke Matching $InvNo'
                                                    ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q22) !',
                            );
                        }
                    } else {
                        //gagal q20
                        $gagal_q20 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            IdGlHd = '$IdGlHd_New' AND
                                                            NoRef = '$IdPoHd' AND
                                                            StatusGlHd = 'c' AND
                                                            LastUpdateBy = '$UserId'
                                                    ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q20) !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Faktur pajak sudah terposting, Silahkan minta tax division untuk unpost dulu !',
                    );
                }
            }

            //JIKA DOWN PAYMENT TypePayment  == 2
            if ($TypePayment == 2) {
                //====> 4. tr_material_payment
                $q40 = mysqli_query($koneksi, "UPDATE
                                                tr_material_payment
                                            SET
                                                StatusMaterialPay = 'v',
                                                InputBy = '$UserId',
                                                InputDate = now()
                                            WHERE
                                                IdMaterialPayment = '$IdPayment' AND
                                                StatusMaterialPay = 'c' AND
                                                IdPoHd = '$IdPoHd'
                                            ");
                if ($q40 == true) {
                    //===> 6. tr_finance_invtagihan : b --> v
                    $q60 = mysqli_query($koneksi, "UPDATE 
                                                    tr_finance_invtagihan
                                                SET
                                                    StatusFinInvTag = 'v'
                                                WHERE
                                                    StatusFinInvTag = 'b' AND
                                                    InvNo = '$InvNo' AND
                                                    IdTransaksi = '$IdPoHd' AND
                                                    IdTaskHd = '$IdTaskHd'
                                                ");
                    if ($q60) {
                        //===>7. tr_task_hd all to a
                        $q70 = mysqli_query($koneksi, "UPDATE
                                                        tr_task_hd
                                                    SET
                                                        StatusTaskHd = 'c'
                                                    WHERE
                                                        IdTaskHd = '$IdTaskHd'
                                                ");
                        if ($q70 == true) {
                            $Selesai = 'OKE';
                        } else {
                            //gagal q70
                            $gagal_q70 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'b'
                                                                WHERE
                                                                    IdTaskHd = '$IdTaskHd' 
                                                            ");
                            $q60 = mysqli_query($koneksi, "UPDATE 
                                                        tr_finance_invtagihan
                                                    SET
                                                        StatusFinInvTag = 'b'
                                                    WHERE
                                                        StatusFinInvTag = 'v' AND
                                                        InvNo = '$InvNo' AND
                                                        IdTransaksi = '$IdPoHd' AND
                                                        IdTaskHd = '$IdTaskHd'
                                                    ");

                            $q40 = mysqli_query($koneksi, "UPDATE
                                                        tr_material_payment
                                                        SET
                                                        StatusMaterialPay = 'v',
                                                        InputBy = '$UserId',
                                                        InputDate = now()
                                                        WHERE
                                                        IdMaterialPayment = '$IdPayment' AND
                                                        StatusMaterialPay = 'c' AND
                                                        IdPoHd = '$IdPoHd'
                                                        ");
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (q60) !',
                            );
                        }
                    } else {
                        //ggal q60
                        $q60 = mysqli_query($koneksi, "UPDATE 
                                                        tr_finance_invtagihan
                                                    SET
                                                        StatusFinInvTag = 'b'
                                                    WHERE
                                                        StatusFinInvTag = 'v' AND
                                                        InvNo = '$InvNo' AND
                                                        IdTransaksi = '$IdPoHd' AND
                                                        IdTaskHd = '$IdTaskHd'
                                                    ");

                        $q40 = mysqli_query($koneksi, "UPDATE
                                                        tr_material_payment
                                                        SET
                                                        StatusMaterialPay = 'v',
                                                        InputBy = '$UserId',
                                                        InputDate = now()
                                                        WHERE
                                                        IdMaterialPayment = '$IdPayment' AND
                                                        StatusMaterialPay = 'c' AND
                                                        IdPoHd = '$IdPoHd'
                                                        ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (q60) !',
                        );
                    }
                } else {
                    //gagal_q40
                    $q40 = mysqli_query($koneksi, "UPDATE
                                                    tr_material_payment
                                                SET
                                                    StatusMaterialPay = 'v',
                                                    InputBy = '$UserId',
                                                    InputDate = now()
                                                WHERE
                                                    IdMaterialPayment = '$IdPayment' AND
                                                    StatusMaterialPay = 'c' AND
                                                    IdPoHd = '$IdPoHd'
                                                ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (q40) !',
                    );
                }
            }
        }

        //PAID StatusMaterialPay == 'd'
        else if ($StatusMaterialPay == 'd') {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status transaksi sudah terbayar, This transaction is still in development and cannot be processed.',
            );
        }






        //ALL DONE
        if ($Selesai == 'OKE') {
            ob_start();
            include "../View_MonitoringMaterial.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Payment Void Successfully',
                'html' => $html
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Void tidak bisa dilakukan karena status sudah berubah(q1) !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
