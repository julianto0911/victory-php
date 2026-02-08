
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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/DateTigaDigit.php');
include('../../../../../../Function/TglFinger.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/TglBulanTahun.php');
include('../../../../../../Function/hitungPeriodeGaji.php');

// Load file autoload.php
require '../../../../../../vendor/autoload.php';

//use PhpOffice\PhpSpreadsheet\Spreadsheet;
//use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

date_default_timezone_set('Asia/Jakarta');


// Get POST data
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['b_IdProject']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['b_TabWindow']));
$LastIdPay = mysqli_real_escape_string($koneksi, trim($_POST['b_LastIdPay']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['b_NmProject']));

$FileDraftAsal = $_FILES['b_FileUploadFinger']['name'];

if (isset($_FILES['b_FileUploadFinger']) && $_FILES['b_FileUploadFinger']['error'] == UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['b_FileUploadFinger']['name'], PATHINFO_EXTENSION));

    if ($ext == 'txt') {
        // cek status tr_payroll_hd == a
        $q00 = mysqli_query($koneksi, "SELECT tr_payroll_hd.StatusHd, tr_payroll_hd.Periode 
                                        FROM tr_payroll_hd WHERE IdPayroll = '$LastIdPay'");
        $data_q00 = mysqli_fetch_assoc($q00);
        $StatusHd = $data_q00['StatusHd'];
        $Periode = $data_q00['Periode'];

        $FileDraft = $IdProjectDefault . '_' . $Periode . '_' . $FileDraftAsal;

        if ($StatusHd == 'a') {
            $pathTujuan_fotobarang = "../../../../../../UploadFile/Payroll/Penggajian/";

            if (!is_file($pathTujuan_fotobarang . $FileDraft)) {
                $tmp_file = $_FILES['b_FileUploadFinger']['tmp_name'];
                if (move_uploaded_file($tmp_file, $pathTujuan_fotobarang . $FileDraft)) {
                    $targetFile = $pathTujuan_fotobarang . $FileDraft;

                    if (filesize($targetFile) > 0) {
                        mysqli_begin_transaction($koneksi);
                        $allSuccess = true;

                        try {
                            $file = fopen($targetFile, "r");
                            fgets($file); // Lewati header

                            while (($line = fgets($file)) !== false) {
                                $column = preg_split('/\s+/', trim($line));

                                if (count($column) >= 1) {
                                    $IdFinger = $column[0];
                                    $nama = '';
                                    $tanggal = $jamMasuk = $jamPulang = null;

                                    for ($i = 1; $i < count($column); $i++) {
                                        //if (preg_match('/\d{2}\/\d{2}\/\d{4}/', $column[$i])) {
                                        if (preg_match('/\d{1,2}\/\d{1,2}\/\d{4}/', $column[$i])) {

                                            $tanggal = TglFinger($column[$i]);
                                            $jamMasuk = $column[$i + 1] ?? '';
                                            $jamPulang = ($column[$i + 2] ?? '') == '00:00' ? null : ($column[$i + 2] ?? null);
                                            break;
                                        } else {
                                            $nama .= $column[$i] . ' ';
                                        }
                                    }

                                    $nama = trim($nama);

                                    /*
                                    echo 'column = ' . $column . '<br>';
                                    echo 'IdFinger = ' . $IdFinger . '<br>';
                                    echo 'nama = ' . $nama . '<br>';
                                    echo 'tanggal = ' . $tanggal . '<br>';
                                    echo 'jamMasuk = ' . $jamMasuk . '<br>';
                                    echo 'jamPulang = ' . $jamPulang . '<br>';
                                    echo '<br>';
                                    */

                                    if ($nama && $jamMasuk) {
                                        $stmt = mysqli_prepare($koneksi, "INSERT INTO tr_payroll_dt 
                                            (IdPayroll, IdFinger, NmDiMesin, ScanDate, ClockIn, ClockOut) 
                                            VALUES (?, ?, ?, ?, ?, ?)");

                                        mysqli_stmt_bind_param(
                                            $stmt,
                                            'ssssss',
                                            $LastIdPay,
                                            $IdFinger,
                                            $nama,
                                            $tanggal,
                                            $jamMasuk,
                                            $jamPulang
                                        );

                                        if (!mysqli_stmt_execute($stmt)) {
                                            $allSuccess = false;
                                            break;
                                        }
                                    }
                                }
                            }

                            if ($allSuccess) {
                                // Update file name in header
                                $update = mysqli_query($koneksi, "UPDATE tr_payroll_hd 
                                                                    SET FileAsli = '$FileDraft' 
                                                                    WHERE IdPayroll = '$LastIdPay'");
                                if ($update) {
                                    mysqli_commit($koneksi);
                                    fclose($file);

                                    ob_start();
                                    include "view_DetailPayroll.php";
                                    $html = ob_get_contents();
                                    ob_end_clean();

                                    $response = [
                                        'status' => 'sukses',
                                        'pesan' => 'Transaction has been saved successfully.',
                                        'html' => $html
                                    ];
                                } else {
                                    throw new Exception("Update header failed");
                                }
                            } else {
                                throw new Exception("Insert detail failed");
                            }
                        } catch (Exception $e) {
                            mysqli_rollback($koneksi);
                            if (isset($file) && is_resource($file)) {
                                fclose($file);
                            }

                            // Delete uploaded file if transaction failed
                            if (file_exists($targetFile)) {
                                unlink($targetFile);
                            }

                            $response = [
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Error: ' . $e->getMessage()
                            ];
                        }
                    } else {
                        $response = [
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> File is empty.'
                        ];
                    }
                } else {
                    $response = [
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Failed to upload file.'
                    ];
                }
            } else {
                $response = [
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> This filename is already in use.'
                ];
            }
        } else {
            $response = [
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated.'
            ];
        }
    } else {
        $response = [
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Invalid file type. Only .txt files are allowed.'
        ];
    }
} else {
    $response = [
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> No file uploaded or upload error.'
    ];
}

echo json_encode($response);
