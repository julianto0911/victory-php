<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

$IdProjectHd = trim($_POST['IdProjectHd']);

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateTigaDigit.php');
include('../../../../Function/MixFuncAll.php');


$q01 = mysqli_query($koneksi, "SELECT
                                    tr_project_setting.PakaiRap,
                                    tr_project.NmProject AS NmProjectHd
                                FROM
                                    tr_project_setting
                                    JOIN tr_project ON tr_project_setting.IdProject = tr_project.IdProject
                                WHERE
                                    tr_project_setting.IdProject = '$IdProjectHd'
                            ");
$data_q01 = mysqli_fetch_assoc($q01);
$PakaiRap = $data_q01['PakaiRap'];
$NmProjectHd  = $data_q01['NmProjectHd'];


if ($PakaiRap == 'n') {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h4><i class="fas fa-circle-info text-warning"></i> There is no budget allocated for this project</h4>';
    echo '<p>该项目未分配预算。</p>';
} else {
?>
    <style>
        .tab-yellow {
            color: #6c757d !important;
            text-transform: uppercase !important;
            border-bottom: 3px solid transparent !important;
            transition: all 0.3s ease;
        }

        .tab-yellow.active {
            color: #ffc107 !important;
            font-weight: 600;
            border-bottom: 3px solid #ffc107 !important;
        }

        .nav-tabs {
            border-bottom: 1px solid #dee2e6;
        }

        .nav-tabs .nav-item {
            flex: 1 1 auto;
            text-align: center;
        }
    </style>
    <div class="row mt-2">
        <div class="col">
            <nav class="w-100">
                <div class="nav nav-tabs" id="product-tab" role="tablist">
                    <?php
                    $TabWindow = 0;

                    $tabs = [
                        ['id' => 1, 'label' => '1000 Prelim', 'file' => '1000/index.php'],
                        ['id' => 2, 'label' => '2000 Material', 'file' => '2000/index.php'],
                        ['id' => 3, 'label' => '3000 Subcon', 'file' => '3000/index.php'],
                        ['id' => 4, 'label' => '4000 Mandor', 'file' => '4000/index.php'],
                        ['id' => 5, 'label' => '5000 Alat', 'file' => '5000/index.php'],
                        ['id' => 6, 'label' => '6000 Payroll', 'file' => '6000/index.php'],
                        // ... tambahkan tab lainnya
                    ];

                    foreach ($tabs as $tab) {
                        $active = ($TabWindow == $tab['id']) ? 'active' : '';
                        echo "<a class='nav-item nav-link tab-yellow text-uppercase $active' id='tab_{$tab['id']}_id' data-toggle='tab' href='#tab_{$tab['id']}' role='tab' aria-controls='tab_{$tab['id']}_aria' aria-selected='" . ($active ? 'true' : 'false') . "'>{$tab['label']}</a>";
                    }
                    ?>
                </div>
            </nav>

            <div class="tab-content mt-3" id="nav-tabContent">
                <?php
                foreach ($tabs as $tab) {
                    $show = ($TabWindow == $tab['id']) ? 'show active' : '';
                    echo "<div class='tab-pane fade $show' id='tab_{$tab['id']}' role='tabpanel' aria-labelledby='tab_{$tab['id']}_id'>";
                    include $tab['file'];
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>
<?php
}
?>