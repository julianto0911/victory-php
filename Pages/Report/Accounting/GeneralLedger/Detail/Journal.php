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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/NotifTelegramVuk.php');

$IdGlHd = $_GET['detail_1'];

if (!in_array('94_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $IdGlHd; ?></title>

        <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
    </head>

    <body class="dark-mode">
        <section class="content-header">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-sm form-group">
                        <button onclick="window.close();" class="btn btn-solid btn-danger btn-sm">Close Window</button>
                    </div>
                </div>

                <?php
                $q1 = mysqli_query($koneksi, "SELECT
                                        tr_gl_hd.TglGlHd,
                                        tr_gl_hd.NoRef,
                                        tr_gl_hd.KetGlHd,
                                        tr_gl_hd.StatusGlHd
                                    FROM
                                        tr_gl_hd
                                    WHERE
                                        tr_gl_hd.IdGlHd = '$IdGlHd'
                                    ");

                $data_q1 = mysqli_fetch_assoc($q1);
                $TglGlHd = $data_q1['TglGlHd'];
                $NoRef = $data_q1['NoRef'];
                $KetGlHd = $data_q1['KetGlHd'];
                $StatusGlHd = $data_q1['StatusGlHd'];








                ?>

                <!-- journal header -->
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-2">
                                Journal No
                            </div>
                            <div class="col-sm">
                                <?php echo $IdGlHd; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-2">
                                Journal Date
                            </div>
                            <div class="col-sm">
                                <?php echo datetoindo($TglGlHd); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-2">
                                Transaction Reference
                            </div>
                            <div class="col-sm">
                                <?php echo $NoRef; ?> <br>
                                <?php echo $KetGlHd; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- journal content -->
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <table class="table table-sm table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Project</th>
                                        <th>Journal Detail</th>
                                        <th class="text-right">Debit</th>
                                        <th class="text-right">Credit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $No = 1;
                                    $Gt_D = 0;
                                    $Gt_C = 0;
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                    tr_gl_dt.KdCoaDetail,
                                                                    mscoa4_detail.NmCoaDetail,
                                                                    tr_gl_dt.Posisi,
                                                                    tr_gl_dt.NilaiDt,
                                                                    tr_gl_dt.IdProject,
                                                                    tr_project.NmProject,
                                                                    tr_gl_dt.NoRefDt AS NoRefDetail
                                                                FROM
                                                                    tr_gl_dt,
                                                                    mscoa4_detail,
                                                                    tr_project
                                                                WHERE
                                                                    tr_gl_dt.IdGlHd = '" . $IdGlHd . "' AND
                                                                    tr_gl_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail AND
                                                                    tr_gl_dt.IdProject = tr_project.IdProject
                                                                ORDER BY
                                                                    tr_gl_dt.Posisi
                                                                ");

                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $KdCoaDetail = $data_q2['KdCoaDetail'];
                                        $NmCoaDetail = $data_q2['NmCoaDetail'];
                                        $NilaiDt = $data_q2['NilaiDt'];
                                        $IdProject = $data_q2['IdProject'];
                                        $NmProject = $data_q2['NmProject'];
                                        $NoRefDetail = $data_q2['NoRefDetail'];

                                        $Posisi = $data_q2['Posisi'];
                                        if ($Posisi == 'D') {
                                            $Gt_D =  $Gt_D + $NilaiDt;
                                            $PosisiKata = '<span class="badge badge-success text-xs col-sm">DR</span>';
                                        } else if ($Posisi == 'C') {
                                            $Gt_C =  $Gt_C + $NilaiDt;
                                            $PosisiKata = '<span class="badge badge-danger text-xs col-sm">CR</span>';
                                        }

                                    ?>
                                        <tr>
                                            <td><?php echo $No; ?></td>
                                            <td><?php echo $IdProject . ' - ' . $NmProject; ?></td>
                                            <td><?php echo $KdCoaDetail . ' - ' . $NmCoaDetail; ?><br></td>
                                            <td class="text-right">
                                                <?php
                                                if ($Posisi == 'D') {
                                                    echo number_format($NilaiDt, 2, ',', '.');
                                                }
                                                ?>
                                            </td>
                                            <td class="text-right">
                                                <?php
                                                if ($Posisi == 'C') {
                                                    echo number_format($NilaiDt, 2, ',', '.');
                                                }
                                                ?>
                                            </td>
                                        </tr>


                                    <?php
                                        $No++;
                                    }
                                    ?>
                                </tbody>

                                <tfoot>
                                    <tr class="text-right text-warning">
                                        <th colspan="3"></th>
                                        <th><?php echo number_format($Gt_D, 2, ',', '.'); ?></th>
                                        <th><?php echo number_format($Gt_C, 2, ',', '.'); ?></th>
                                    </tr>
                                </tfoot>

                            </table>

                        </div>
                    </div>




                </div>

            </div>
        </section>
    </body>

    </html>
<?php
}
?>