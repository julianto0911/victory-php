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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmp']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_NmTax']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TabWindow = 3;

$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));

//kontent
$RasioDummy = mysqli_real_escape_string($koneksi, trim($_POST['a_RasioDummy']));
$KetEmpDt = mysqli_real_escape_string($koneksi, trim($_POST['a_KetEmpDt']));

if ($RasioDummy) {
    $q0 = mysqli_query($koneksi, "SELECT
                                        IdMsEmpDt
                                    FROM
                                        payroll_ms_employee_dt
                                    WHERE
                                        IdEmployee = '$IdEmployee' AND
                                        StatusEmpDt = 'Y' AND
                                        Utama = 'Y'
                                ");
    $JumlahDataUtama = mysqli_num_rows($q0);

    if ($JumlahDataUtama == 0) {
        $q3 = mysqli_query($koneksi, "SELECT
                                            sum(RasioDummy) AS TotalRasioDummy
                                        FROM
                                            payroll_ms_employee_dt
                                        WHERE
                                            IdEmployee = '$IdEmployee' and
                                            StatusEmpDt = 'Y'
                                        ");
        $data_q3 = mysqli_fetch_assoc($q3);
        $TotalRasioDummy = $data_q3['TotalRasioDummy'];

        $TotalRasioSdImput = $TotalRasioDummy + $RasioDummy;

        if ($TotalRasioSdImput <= 100) {
            //ambil data dari master employee
            $q1 = mysqli_query($koneksi, "SELECT
                                                payroll_ms_employee.IdNumber AS IdNumber_Dba,
                                                payroll_ms_employee.NoKartuKeluarga AS NoKartuKeluarga_Dba,
                                                payroll_ms_employee_tax.IdStatusPtkp AS IdStatusPtkp_Dba,
                                                payroll_ms_employee_bank.NoRekening AS NoRekening_Dba,
                                                payroll_ms_employee_bank.NmRekening AS NmRekening_Dba,
                                                payroll_ms_employee_bank.IdBankUmum AS IdBankUmum_Dba
                                            FROM
                                                payroll_ms_employee 
                                                JOIN payroll_ms_employee_tax ON payroll_ms_employee.IdEmployee = payroll_ms_employee_tax.IdEmployee
                                                JOIN payroll_ms_employee_bank ON payroll_ms_employee.IdEmployee = payroll_ms_employee_bank.IdEmployee
                                            WHERE
                                                payroll_ms_employee.IdEmployee  = '$IdEmployee' AND
                                                payroll_ms_employee_bank.AsDefault = 'y' AND
                                                payroll_ms_employee_bank.StatusRekening = 'y'
                                            ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $IdNumber_Dba = $data_q1['IdNumber_Dba'];
            $NoKartuKeluarga_Dba = $data_q1['NoKartuKeluarga_Dba'];
            $IdStatusPtkp_Dba = $data_q1['IdStatusPtkp_Dba'];
            $NoRekening_Dba = $data_q1['NoRekening_Dba'];
            $NmRekening_Dba = $data_q1['NmRekening_Dba'];
            $IdBankUmum_Dba = $data_q1['IdBankUmum_Dba'];

            if ($IdNumber_Dba && $NoKartuKeluarga_Dba && $IdStatusPtkp_Dba && $NoRekening_Dba && $NmRekening_Dba && $IdBankUmum_Dba) {
                try {
                    $q2 = mysqli_query($koneksi, "INSERT INTO
                                                        payroll_ms_employee_dt
                                                        (IdEmployee, NmEmpDummy, IdNumber, NoKartuKeluarga, IdStatusPtkp, KetEmpDt, StatusEmpDt, IdBankUmum, NoRekening, NmRekening, LastUpdateBy, LastUpdateDate, RasioDummy)
                                                        VALUES
                                                        ('$IdEmployee', '$NmEmployee', '$IdNumber_Dba', '$NoKartuKeluarga_Dba', '$IdStatusPtkp_Dba', '$KetEmpDt', 'Y', '$IdBankUmum_Dba', '$NoRekening_Dba', '$NmRekening_Dba', '$UserId', now(), '$RasioDummy')
                                                ");

                    if ($q2) {
                        mysqli_commit($koneksi);

                        ob_start();
                        include "../View_DetailEmp.php";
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
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                        );
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                    );
                }
            } else {
                //chatgpt, kalo ada data yang kosong bisa ditampilkan disini yg kosong apa ?
                $missing_fields = [];
                if (!$IdNumber_Dba) $missing_fields[] = "Nik";
                if (!$NoKartuKeluarga_Dba) $missing_fields[] = "No Kartu Keluarga";
                if (!$IdStatusPtkp_Dba) $missing_fields[] = "Status PTKP";
                if (!$NoRekening_Dba) $missing_fields[] = "Nomor Rekening";
                if (!$NmRekening_Dba) $missing_fields[] = "Nama Rekening";
                if (!$IdBankUmum_Dba) $missing_fields[] = "Bank Default";

                $missing_list = implode(', ', $missing_fields);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The following required data is missing: ' . $missing_list . '<br> 以下必要资料缺失：' . $missing_list,
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The total ratio in the dummy data must not exceed 100% <br> 虚拟数据中的总比例不得超过100%。',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> This employee already has default dummy data.<br> 此员工已拥有默认的虚拟数据。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
