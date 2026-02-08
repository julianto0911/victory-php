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
$IdProjectDefaultAccess = $_SESSION['IdProjectAccess'];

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
include('../../../../../Function/TglMysql_ThnBln.php');
include('../../../../../Function/TglBulanTahun.php');

//default
$IdEmpLoan = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmpLoan']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));

//content
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmployee']));
$IdEmpLoanDt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmpLoanDt']));

//setting
$IdSupplier = '1096'; //kasboin
$HariIni = date('Y-m-d');
$Coa_Migrasi = '20003999'; //migration


if ($IdEmpLoan && $IdProjectDefault && $IdEmployee  && $IdEmpLoanDt) {
    //cek dulu status karyawan masih harus aktif
    $q0 = mysqli_query($koneksi, "SELECT
                                        payroll_ms_employee.StatusEmployee,
                                        payroll_ms_employee.NmEmployee,
                                        ms_country.KdCoaKasbon
                                    FROM
                                        payroll_ms_employee
                                        JOIN ms_country ON payroll_ms_employee.IdCountry = ms_country.IdCountry
                                    WHERE
                                        IdEmployee = '$IdEmployee'
                                ");
    $data_q0 = mysqli_fetch_assoc($q0);
    $StatusEmployee = $data_q0['StatusEmployee'];
    $NmEmployee = $data_q0['NmEmployee'];
    $KdCoaKasbon = $data_q0['KdCoaKasbon'];

    $TglSkrg = date('Y-m-d');

    if ($StatusEmployee == 'A') {
        $q2 = mysqli_query($koneksi, "SELECT
                                            StatusLoanDt,
                                            JumlahKasbon,
                                            IdProject AS UnderIdProject,
                                            SaldoAwal
                                        FROM
                                            tr_employee_loan_dt
                                        WHERE
                                            IdEmpLoanDt = '$IdEmpLoanDt'
                                    ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $StatusLoanDt = $data_q2['StatusLoanDt'];
        $JumlahKasbon = $data_q2['JumlahKasbon'];
        $UnderIdProject = $data_q2['UnderIdProject'];
        $SaldoAwal  = $data_q2['SaldoAwal'];

        if ($StatusLoanDt == 'c') {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                //autonumbner
                $SetNoDoc = 'PEL';
                $tgl = date('y/m');
                $query = mysqli_query($koneksi, "SELECT MAX(IdLoanHd) as maxid FROM  tr_employee_loan_dt WHERE IdLoanHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -4);
                if ($no_urut == "") {
                    $new_urut = 1;
                } else {
                    $new_urut = $no_urut + 1;
                }
                $IdLoanHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                $NmEmployeeClean = str_replace(' ', '', $NmEmployee);
                $InvNo = $IdLoanHd . '-' . $IdEmployee . '-' . $NmEmployeeClean;



                if ($SaldoAwal == 'N') {
                    $StatusLoanDtNew = 'd';
                    //ke selly
                    $q2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_finance_invtagihan
                                                        (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                        VALUES
                                                        ('$IdLoanHd', '$InvNo', '$TglSkrg', '$TglSkrg', '$TglSkrg', '$JumlahKasbon', 'b', '$UserId', now(), 0, '$IdSupplier', '$UnderIdProject', 'PEL')
                                                ");
                    $q3 = true; //GL Header
                    $q4 = true; //Gl Dt Debt
                    $q5 = true; //Gl Dt Credit
                } else {
                    $StatusLoanDtNew = 'e';
                    //masuk rpt_emploan
                    $q2 = mysqli_query($koneksi, "INSERT INTO
                                                        rpt_emploan
                                                        (TglRecord, IdEmployee, IdProject, KeluarMasuk, Jumlah, NoReffHutang)
                                                        VALUES
                                                        ('$HariIni','$IdEmployee', '$IdProjectDefault', 'H', '$JumlahKasbon', '$IdLoanHd')
                                                ");

                    //auto numner gl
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

                    //GL Header
                    $q3 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_hd
                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '" . date('Y-m-d') . "', '$IdLoanHd', 'y', '$$InvNo', 'c', '$UserId', now(), '$UserId', now(), 0)
                                                ");

                    //GL detail debt
                    $q4 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoaKasbon', '$IdProjectDefault', 'D', '$JumlahKasbon', '$IdLoanHd', '$InvNo', 0)
                                                ");

                    //GL detail crd
                    $q5 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_Migrasi', '$IdProjectDefault', 'C', '$JumlahKasbon', '$IdLoanHd', '$InvNo', 0)
                                                ");
                }

                $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_employee_loan_dt
                                            SET
                                                StatusLoanDt = '$StatusLoanDtNew',
                                                ApproveBy = '$UserId',
                                                ApproveDate = now(),
                                                IdLoanHd = '$IdLoanHd'
                                            WHERE
                                                StatusLoanDt = 'c' AND
                                                IdEmpLoanDt = '$IdEmpLoanDt' AND
                                                IdEmpLoan = '$IdEmpLoan'
                                        ");


                if ($q1 && $q2 && $q3 && $q4 && $q5) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "View_DetailLoan.php";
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
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试',
                    );
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2 . <br> 交易失败。请重试',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Loan creation failed: Employee status is inactive. <br> 无法创建贷款：员工状态为非在职。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
