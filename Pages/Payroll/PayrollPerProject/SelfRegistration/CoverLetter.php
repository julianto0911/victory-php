<?php
include '../../../../Function/DateToIndo.php';
include '../../../../Connection/DbaConnection.php';
$IdDraft = $_GET['detail_2'];
$IdProjectDefault = $_GET['detail_1'];


$q1 = mysqli_query($koneksi, "SELECT
                                    payroll_ms_employee.IdEmployee,
                                    payroll_ms_employee.NmEmployee,
                                    payroll_ms_employee.IdNumber AS NoKtp,
                                    payroll_ms_employee.BirthPlace AS TempatLahir,
                                    payroll_ms_employee.BirthDate AS TglLahir,
                                    payroll_ms_employee.AlamatKtp,
                                    payroll_ms_employee_contact.NoContact,
                                    payroll_ms_employee_contact.EmpEmail,
                                    tr_transaksi_upload.FileLokasi,
                                    tr_transaksi_upload.NmFile,
                                    ms_duty.NmDuty
                                FROM
                                    payroll_ms_employee
                                    JOIN payroll_ms_employee_contact ON payroll_ms_employee.IdEmployee = payroll_ms_employee_contact.IdEmployee
                                    JOIN tr_transaksi_upload ON payroll_ms_employee.DraftId = tr_transaksi_upload.KetUpload
                                    JOIN payroll_ms_employee_job ON payroll_ms_employee.IdEmployee = payroll_ms_employee_job.IdEmployee
                                    JOIN ms_duty ON payroll_ms_employee_job.IdDuty = ms_duty.IdDuty
                                WHERE
                                    payroll_ms_employee.DraftId = '$IdDraft' AND
                                    payroll_ms_employee_contact.AsDefaultContact = 'y' AND
                                    payroll_ms_employee_contact.StatusContact = 'y' AND
                                    tr_transaksi_upload.TypeTransaksi = 'EMP' AND
                                    tr_transaksi_upload.IdMsDoc = '45'
                                ");

$data_q1 = mysqli_fetch_assoc($q1);
$NmEmployee = $data_q1['NmEmployee'];
$NoKtp = $data_q1['NoKtp'];
$TempatLahir = $data_q1['TempatLahir'];
$TglLahir = $data_q1['TglLahir'];
$AlamatKtp = $data_q1['AlamatKtp'];
$NoContact = $data_q1['NoContact'];
$EmpEmail  = $data_q1['EmpEmail'];
$NmDuty   = $data_q1['NmDuty'];

$FileLokasi  = $data_q1['FileLokasi'];
$NmFile  = $data_q1['NmFile'];






?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Lamaran Kerja</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        .surat-lamaran ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .surat-lamaran ul li {
            text-align: justify;
            margin-bottom: 12px;
            line-height: 1.6;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 6px;
        }

        .surat-lamaran ul li strong {
            display: inline-block;
            width: 300px;
            font-weight: 600;
        }
    </style>
</head>

<body class="hold-transition layout-top-nav">
    <div class="wrapper">
        <div class="content-wrapper">
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-center"><strong>SURAT LAMARAN KERJA</strong></h3>
                            <br><br>

                            <p>Kepada Yth.<br>
                                HRD PT Victory Utama Karya<br>
                                Di –<br>
                                Tempat</p>
                            <br>


                            <p>Dengan hormat,</p>
                            <br>


                            <div class="surat-lamaran">
                                <p>Saya yang bertanda tangan di bawah ini:</p>
                                <ul class="list-unstyled">
                                    <li><strong>Nama : </strong><?php echo $NmEmployee; ?></li>
                                    <li><strong>NIK : </strong><?php echo $NoKtp; ?></li>
                                    <li><strong>Tempat, Tgl Lahir : </strong><?php echo $TempatLahir . ', ' . datetoindo($TglLahir); ?></li>
                                    <li><strong>Alamat : </strong><?php echo $AlamatKtp; ?></li>
                                    <li><strong>Nomor Telepon : </strong><?php echo $NoContact; ?></li>
                                    <li><strong>Email : </strong><?php echo $EmpEmail; ?></li>
                                </ul>
                            </div>
                            <br>

                            <p> Dengan ini saya mengajukan permohonan untuk bergabung dengan PT Victory Utama Karya pada posisi
                                <strong><?php echo $NmDuty; ?></strong>. Saya memiliki pengalaman dan keterampilan yang relevan di bidang tersebut serta memiliki motivasi tinggi untuk memberikan kontribusi terbaik bagi perusahaan.
                            </p>

                            <br>

                            <p>Sebagai bahan pertimbangan, berikut saya lampirkan dokumen pendukung:</p>
                            <ul>
                                <li>Curriculum Vitae (CV)</li>
                                <li>Fotokopi Ijazah</li>
                                <li>Fotokopi KTP, KK, & NPWP</li>
                                <li>Pas Foto Terbaru</li>
                            </ul>

                            <br>

                            <p>Saya sangat berharap dapat diberikan kesempatan untuk mengikuti tahapan seleksi lebih lanjut. Besar harapan saya untuk dapat berdiskusi lebih lanjut mengenai bagaimana saya dapat berkontribusi dalam perusahaan.</p>
                            <p>Demikian surat lamaran ini saya buat pada tanggal <i><?php echo datetoindo(date('Y-m-d')); ?></i> dengan sebenar-benarnya. Atas perhatian dan kesempatan yang diberikan, saya ucapkan terima kasih.</p>

                            <br>

                            <div class="row">
                                <div class="col-sm">

                                </div>
                                <div class="col-sm text-right">
                                    <?php echo DateToIndo(date('Y-m-d')); ?>
                                </div>
                                <div class="col-sm-1">

                                </div>
                            </div>

                            <br>


                            <div class="row">
                                <div class="col-sm">

                                </div>
                                <div class="col-sm text-right">
                                    Hormat saya,
                                </div>
                                <div class="col-sm-1">

                                </div>
                            </div>

                            <br>

                            <div class="row">
                                <div class="col-sm text-left">

                                </div>
                                <div class="col-sm text-right">
                                    <?php echo '<img src="../../../../' . $FileLokasi . $NmFile . '" style="width: 100px;">'; ?>
                                </div>
                                <div class="col-sm-1">
                                </div>
                            </div>

                            <br>

                            <div class="row">
                                <div class="col-sm">

                                </div>
                                <div class="col-sm text-right text-bold">
                                    ( <?php echo $NmEmployee; ?> )
                                </div>
                                <div class="col-sm-1">

                                </div>
                            </div>


                            <div class="text-left mt-5">
                                <p class="mb-0"><i><?php echo $IdDraft; ?></i></p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>

</html>