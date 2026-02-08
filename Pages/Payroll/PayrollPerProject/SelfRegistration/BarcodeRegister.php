<?php
include '../../../../Function/DateToIndo.php';
include '../../../../Connection/DbaConnection.php';
$IdProjectDefault = $_GET['detail_1'];

$q1 = mysqli_query($koneksi, "SELECT 
                                    tr_project.NmProject,
                                    tr_project.AlmtProject
                                FROM 
                                    tr_project,
                                    tr_project_setting
                                WHERE 
                                    tr_project.IdProject = tr_project_setting.IdProject AND
                                    tr_project.IdProject = '" . $IdProjectDefault . "'
                        ");


$data_q1 = mysqli_fetch_array($q1);

$NmProject = $data_q1['NmProject'];
$AlmtProject = $data_q1['AlmtProject'];

//$Link = "http://192.168.1.9:8080/VictoryUtamaKarya/Pages/Payroll/PayrollPerProject/SelfRegistration/index?7639815cfdc9dc3c9a6ecf4504871fdb";
$Link = "https://victorygroup.my.id/VictoryUtamaKarya/Pages/Payroll/PayrollPerProject/SelfRegistration/index?" . ('detail_1=' . $IdProjectDefault);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR EMP</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">

    <style>
        @media print {
            .table th {
                background-color: #08204d !important;
                -webkit-print-color-adjust: exact;
            }

            .invoice,
            col-12 {
                page-break-after: always;
                page-break-inside: avoid;
                -webkit-column-break-inside: avoid;
                break-inside: avoid;

                display: block !important;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <section class="invoice">
            <br><br>

            <div class="row text-center">
                <div class="col-sm text-center">
                    <img src="../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="20%">
                </div>
            </div>

            <br><br>

            <div class="row text-center">
                <div class="col-sm">
                    <h1>OPERATING UNIT # <?php echo $IdProjectDefault . ' - ' . strtoupper($NmProject); ?></h1>
                </div>
            </div>

            <br><br>

            <div class="row text-center">
                <div class="col-sm">
                    <h1>Employee self-registration
                        <br>
                        Registrasi Mandiri Karyawan
                        <br>
                        员工自助注册
                    </h1>
                </div>
            </div>

            <div class="row text-center">
                <div class="col-sm">
                    <img src="../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $Link; ?>" style="width: 900px;">
                </div>
            </div>
        </section>
    </div>

</body>

</html>