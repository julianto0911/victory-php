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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//default
$DraftId = mysqli_real_escape_string($koneksi, trim($_POST['a_DraftId']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_NmEmployee']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TabWindow = 1;
//kurang id emp declare diakhir

//echo  '$IdProjectDefault = ' . $IdProjectDefault;

if ($DraftId != '' and $NmEmployee != '' and $IdProjectDefault != '') {
    //======> Cek status inputan
    $q1 = mysqli_query($koneksi, "SELECT
                                    StatusEmployee,
                                    StatusInputan
                                FROM
                                    payroll_ms_employee
                                WHERE
                                    payroll_ms_employee.DraftId = '$DraftId'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusEmployee = $data_q1['StatusEmployee']; //Aktif Pasive Blacklist
    $StatusInputan = $data_q1['StatusInputan']; //a: import, b:Approve, d:draft

    if ($StatusInputan == 'd') {
        function urutanAbjad($huruf)
        {
            // ubah ke huruf besar
            $huruf = strtoupper($huruf);

            // ambil kode ASCII lalu dikurangi 64 (karena 'A' = 65)
            $posisi = 10 + ord($huruf) - 64;

            return $posisi;
        }

        //cek payroll_ms_employee_job ( IdDivision, IdDuty, IdJobdeskDiv, StartWork)
        $q8 = mysqli_query($koneksi, "SELECT
                                            IdDivision AS IdDivision_cek,
                                            IdJobdeskDiv AS IdJobdeskDiv_cek,
                                            IdDuty AS IdDuty_cek,
                                            StartWork AS StartWork_cek,
                                            StatusKerja AS StatusKerja_cek,
                                            Recruitment AS Recruitment_cek
                                        FROM
                                            payroll_ms_employee_job
                                        WHERE
                                            IdEmployee = '$DraftId'
                                        ");

        $data_q8 = mysqli_fetch_assoc($q8);
        $IdDivision_cek = $data_q8['IdDivision_cek'];
        $IdJobdeskDiv_cek = $data_q8['IdJobdeskDiv_cek'];
        $IdDuty_cek = $data_q8['IdDuty_cek'];
        $StartWork_cek = $data_q8['StartWork_cek'];
        $StatusKerja_cek = $data_q8['StatusKerja_cek'];
        $Recruitment_cek = $data_q8['Recruitment_cek'];


        if ($IdDivision_cek && $IdJobdeskDiv_cek && $IdDuty_cek && $StartWork_cek && $StatusKerja_cek && $Recruitment_cek) {

            //====> Add Id Employee
            $HurufPertama = strtoupper(substr($NmEmployee, 0, 1));
            $IdProjectPakai = str_pad($IdProjectDefault, 4, '0', STR_PAD_LEFT); //mebgubah IdProject jadi 4 digits
            $GabId = $HurufPertama . '.' . $IdProjectPakai;
            $query = mysqli_query($koneksi, "SELECT MAX(IdEmployee) as maxid FROM  payroll_ms_employee WHERE IdEmployee LIKE '$GabId.%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdEmployee = "$GabId." . sprintf("%05s", $new_urut);

            //Fingger code
            $UrutanAbjad = urutanAbjad($HurufPertama);
            // pecah string berdasarkan titik
            $parts = explode(".", $IdEmployee);

            // ambil bagian ke-1 dan terakhir
            $depan  = substr($parts[1], -3); // "0001"
            $belakang = substr($parts[2], -4); // "00002"

            // gabungkan
            $hasil = $depan . $belakang;
            $FingerCode = $UrutanAbjad . $hasil;

            //echo 'IdEmployee = ' . $IdEmployee . '<br>';
            //echo 'FingerCode = ' . $FingerCode . '<br>';

            //====> Start Process
            mysqli_begin_transaction($koneksi);

            try {
                //====> Rubah IdEmployee pada payroll_ms_employee dulu
                $q2 =  mysqli_query($koneksi, "UPDATE
                                                    payroll_ms_employee
                                                SET
                                                    IdEmployee = '$IdEmployee',
                                                    StatusInputan = 'b',
                                                    StatusEmployee = 'A',
                                                    ApproveBy = '$UserId',
                                                    ApproveDate = now()
                                                WHERE
                                                    DraftId = '$DraftId' AND
                                                    StatusInputan = 'd' AND
                                                    StatusEmployee = 'P' AND
                                                    IdProject = '$IdProjectDefault'
                                            ");

                $q3 = mysqli_query($koneksi, "UPDATE
                                                    payroll_ms_employee_bank
                                                SET
                                                    IdEmployee = '$IdEmployee'
                                                WHERE
                                                    IdEmployee = '$DraftId' AND
                                                    IdProject = '$IdProjectDefault'
                                            ");

                $q4 = mysqli_query($koneksi, "UPDATE
                                                    payroll_ms_employee_contact
                                                SET
                                                    IdEmployee = '$IdEmployee'
                                                WHERE
                                                    IdEmployee = '$DraftId' 
                                                ");

                $q5 = mysqli_query($koneksi, "UPDATE
                                                    payroll_ms_employee_job
                                                SET
                                                    IdEmployee = '$IdEmployee',
                                                    FingerCode = '$FingerCode'
                                                WHERE
                                                    IdEmployee = '$DraftId' 
                                                ");

                $q6 = mysqli_query($koneksi, "UPDATE
                                                    payroll_ms_employee_tax
                                                SET
                                                    IdEmployee = '$IdEmployee'
                                                WHERE
                                                    IdEmployee = '$DraftId' 
                                                ");

                $q7 = mysqli_query($koneksi, "UPDATE
                                                    tr_transaksi_upload
                                                SET
                                                    DocNumber = '$IdEmployee'
                                                WHERE
                                                    KetUpload = '$DraftId' AND
                                                    TypeTransaksi = 'EMP'
                                                ");
                /*                               
                echo '$q2 = '.$q2.'<br>';
                echo '$q3 = '.$q3.'<br>';
                echo '$q4 = '.$q4.'<br>';
                echo '$q5 = '.$q5.'<br>';
                echo '$q6 = '.$q6.'<br>';
                echo '$q7 = '.$q7.'<br>';
                */
                //echo '$IdEmployee = '.$IdEmployee.'<br>';


                if ($q2 && $q3 && $q4 && $q5 && $q6 && $q7) {
                    //SUKSES
                    mysqli_commit($koneksi);

                    $link = ('detail_1=' . $IdEmployee . '&detail_2=' . $IdProjectDefault . '&detail_3=' . $NmEmployee . '&detail_4=' . $TabWindow);
                    $response = array(
                        'status' => 'sukses',
                        'pesanLink' => $link,
                        'pesan' => $IdEmployee . '(' . $NmEmployee . ') approved successfully <br> 数据已成功批准。',
                    );
                } else {
                    // gagal q2
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal! ',
                    );
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Gagal !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Divisi, Jobdesk, Duty, start work harus diisi dulu !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Gagal Approve karena inputan sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}


echo json_encode($response);
