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
$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

//

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');

//memotong request url depan 

if (in_array('115_y', $ValidasiAccess)) {
    $IdGlHd = $_GET['detail_1'];
    $TglGlHd = $_GET['detail_2'];
    $KetGlHd = $_GET['detail_3'];
    $StatusHd = $_GET['detail_4'];

    if ($StatusHd == 'b') {
        $StatusKata = 'Draft';
    } else  if ($StatusHd == 'c') {
        $StatusKata = 'Posted';
    } else  if ($StatusHd == 'v') {
        $StatusKata = 'Voided';
    }

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
        <meta http-equiv="Pragma" content="no-cache">
        <meta http-equiv="Expires" content="0">

        <title>MJ | <?php echo $IdGlHd; ?></title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
        <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <script src="../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

        <style>
            @media print {
                .table th {
                    background-color: #08204d !important;
                    -webkit-print-color-adjust: exact;
                }
            }
        </style>

        <!-- kertas print -->
        <style media="print">
            @page {
                size: auto;
            }
        </style>
    </head>

    <body>
        <div class="wrapper">
            <section class="invoice">
                <div class="row ml-3 mr-3">
                    <div class="col-4">
                        <img src="../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="40%">
                    </div>
                    <div class="col-8">
                        <div class="row">
                            <div class="col-12 text-right">
                                <h3>JOURNAL REPORT</h3>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col text-right">
                                Journal No
                            </div>
                            <div class="col text-right">
                                <?php echo $IdGlHd; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col text-right">
                                Journal Status
                            </div>
                            <div class="col text-right">
                                <?php echo $StatusKata; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col text-right">
                                Journal Date
                            </div>
                            <div class="col text-right">
                                <?php echo DateToIndo($TglGlHd); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col text-right">
                                Journal Description
                            </div>
                            <div class="col text-right">
                                <?php echo $KetGlHd; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <br>

                <!-- content -->
                <div class="row ml-3 mr-3">
                    <div class="col-sm">
                        <table class="table table-sm text-sm" style="width: 100%;">
                            <thead>
                                <tr style="background-color: #08204d;" class="text-white">
                                    <th>ID</th>
                                    <th>Description</th>
                                    <th>Unit</th>
                                    <th>Acc No</th>
                                    <th>Acc Name</th>
                                    <th class="text-right">DEBIT</th>
                                    <th class="text-right">CREDIT</th>
                                    <th class="text-right"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $Gt_D = 0;
                                $Gt_C = 0;
                                $No = 1;
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                    tr_gl_dt.IdGlDt,
                                                                    tr_gl_dt.KdCoaDetail,
                                                                    tr_gl_dt.IdProject,
                                                                    tr_gl_dt.Posisi,
                                                                    tr_gl_dt.NilaiDt,
                                                                    tr_gl_dt.KetGlDt,
                                                                    mscoa4_detail.NmCoaDetail,
                                                                    tr_project.NmProject,
                                                                    tr_gl_hd.LastUpdateBy AS MakerBy,
                                                                    tr_gl_hd.LastUpdateDate AS MakerDate,
                                                                    ms_user.UserName AS NmMaker
                                                                FROM
                                                                    tr_gl_dt,
                                                                    mscoa4_detail,
                                                                    tr_project,
                                                                    tr_gl_hd,
                                                                    ms_user
                                                                WHERE
                                                                    tr_gl_dt.IdGlHd = '$IdGlHd' AND
                                                                    tr_gl_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail AND
                                                                    tr_gl_dt.IdProject = tr_project.IdProject AND
                                                                    tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd AND
                                                                    tr_gl_hd.LastUpdateBy = ms_user.UserId
                                                                ORDER BY
                                                                    tr_gl_dt.IdGlDt
                                                            ");

                                while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                    $IdGlDt = $data_q2['IdGlDt'];
                                    $KdCoaDetail = $data_q2['KdCoaDetail'];
                                    $NmCoaDetail = $data_q2['NmCoaDetail'];
                                    $IdProject = $data_q2['IdProject'];
                                    $NmProject = $data_q2['NmProject'];
                                    $KetGlDt = $data_q2['KetGlDt'];
                                    $Posisi = $data_q2['Posisi'];
                                    $NilaiDt = $data_q2['NilaiDt'];

                                    $MakerBy = $data_q2['MakerBy'];
                                    $MakerDate = $data_q2['MakerDate'];
                                    $NmMaker = $data_q2['NmMaker'];

                                ?>
                                    <tr>
                                        <td><?php echo $IdGlDt; ?></td>
                                        <td><?php echo $KetGlDt; ?></td>
                                        <td><?php echo $IdProject . '-' . $NmProject; ?></td>
                                        <td><?php echo $KdCoaDetail; ?></td>
                                        <td><?php echo $NmCoaDetail; ?></td>
                                        <td class=" text-right">
                                            <?php
                                            if ($Posisi == 'D') {
                                                $Gt_D = $Gt_D + $NilaiDt;
                                                echo number_format($NilaiDt, 2, ',', '.');
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-right">
                                            <?php
                                            if ($Posisi == 'C') {
                                                $Gt_C = $Gt_C + $NilaiDt;
                                                echo number_format($NilaiDt, 2, ',', '.');
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>

                            </tbody>
                            <tfoot>
                                <tr class="text-bold">
                                    <td colspan="5">Total</td>
                                    <td class="text-right"><?php echo number_format($Gt_D, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($Gt_C, 2, ',', '.'); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <br>

                <div class="row ml-3 mr-3 text-center">
                    <div class="col-sm">
                        Maker,
                        <br><br><br><br>
                        <?php echo ucwords($NmMaker); ?>
                        <br>
                        <?php echo $MakerDate; ?>
                    </div>
                    <div class="col-sm">
                        Approval,
                        <br><br><br><br>
                        <br>
                        <?php echo '( Accounting Head )'; ?>
                    </div>
                </div>

            </section>
        </div>
    </body>

    </html>

<?php
} else {
    echo '<i class="fa-solid fa-hand text-warning"></i>  &nbsp; You Do Not Have Permission To Access on This Page !';
}
