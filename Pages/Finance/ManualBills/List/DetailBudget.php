<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/NotifTelegramVuk.php');

$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));

//cek setting
$q1 = mysqli_query($koneksi, "SELECT
                                tr_project_setting.ManualBillsRap AS PakaiRap
                            FROM
                                tr_project_setting
                            WHERE
                                tr_project_setting.IdProject = '$IdProject'
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$PakaiRap = $data_q1['PakaiRap'];

if ($PakaiRap == 'n') {
    echo '<div class="form-group row">';
    echo '<label for="" class="col-sm col-form-label text-muted text-sm">Budgeting</label>';
    echo '<div class="col-sm-9 text-warning">';
    echo 'No Assigned Project Budget';
    echo '</div>';
    echo '</div>';

    echo '<input type="text" value="NoRap" id="IdTrRapHd" hidden readonly>';
} else {
?>
    <div class="form-group row">
        <label for="IdTrRapHd" class="col-sm col-form-label text-muted text-sm">Project</label>
        <div class="col-sm-9">
            <select class="form-control form-control-sm" id="IdTrRapHd" required>
                <option value="" selected disabled>Pilih Rap</option>
                <?php
                //mengambil budget
                $q2 = mysqli_query($koneksi, "SELECT
                                                    tr_project_rap_hd.IdTrRapHd
                                                FROM
                                                    tr_project_rap_hd
                                                WHERE
                                                    tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                    tr_project_rap_hd.IdProject = '$IdProject'
                                                ");

                while ($data_q2 = mysqli_fetch_assoc($q2)) {
                    $IdTrRapHd = $data_q2['IdTrRapHd'];
                    echo "<option value=" . $IdTrRapHd . ">" . $IdTrRapHd . "</option>";
                }
                ?>
            </select>
        </div>
    </div>
<?php
}
?>