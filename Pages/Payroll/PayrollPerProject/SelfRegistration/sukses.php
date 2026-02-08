<?php
$IdDraft = $_GET['detail_1'];
$IdProjectDefault = $_GET['detail_2'];
$StatusPost = $_GET['detail_3'];


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Response</title>

    <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
    <script src="../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="row justify-content-center align-items-center" style="height: 50vh; text-align: center;">
        <?php
        //berhasil
        if ($StatusPost == 1) {
        ?>
            <div class="col-sm">
                <br><br>
                <i class="fa-regular fa-circle-check fa-beat text-success fa-5x"></i><br><br><br>
                REGISTRASI BERHASIL. <br>
                <h1><?php echo $IdDraft; ?><br></h1>

                <br><br>
                <i>Silahkan catat/screenshot no registrasi anda.<br>
                    Anda akan memerlukannya nanti</i>

                <br><br>
                <a href="CoverLetter?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdDraft); ?>" class="btn btn-info" target="_blank">Download Lamaran</a>
                <a href="CoverLetterNoSign?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdDraft); ?>" class="btn btn-warning" target="_blank">Download Draft</a>
                <a href="index?<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="btn btn-success" target="_blank">New Registration</a>
            </div>
        <?php
        }


        //no ktp double
        else  if ($StatusPost == 2) {
        ?>
            <div class="col-sm">
                <br><br>
                <i class="fa-regular fa-circle-xmark fa-beat text-danger fa-5x"></i><br><br><br>
                REGISTRASI GAGAL. <br>

                <br><br>
                <i>Terdapat Duplikasi Nomor KTP</i><br>
                <i>Silahkan hubungi staf HR anda</i>

                <br><br>
                <a href="index?<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="btn btn-success" target="_blank">New Registration</a>
            </div>
        <?php
        }


        //terjadi kesalahan
        else  if ($StatusPost == 3) {
        ?>
            <div class="col-sm">
                <br><br>
                <i class="fa-regular fa-circle-xmark fa-beat text-danger fa-5x"></i><br><br><br>
                REGISTRASI GAGAL. <br>

                <br><br>
                <i>Terjadi kesalahan dalam menyimpan data</i><br>
                <i>Silahkan ulangi kembali</i>

                <br><br>
                <a href="index?<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="btn btn-success" target="_blank">New Registration</a>
            </div>
        <?php
        }

        //Double No KK
        else  if ($StatusPost == 4) {
        ?>
            <div class="col-sm">
                <br><br>
                <i class="fa-regular fa-circle-xmark fa-beat text-danger fa-5x"></i><br><br><br>
                REGISTRASI GAGAL. <br>

                <br><br>
                <i>Terdapat Duplikasi Nomor Kartu Keluarga</i><br>
                <i>Silahkan hubungi staf HR anda</i>

                <br><br>
                <a href="index?<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="btn btn-success" target="_blank">New Registration</a>
            </div>
        <?php
        }

        //Double Norek
        else  if ($StatusPost == 5) {
        ?>
            <div class="col-sm">
                <br><br>
                <i class="fa-regular fa-circle-xmark fa-beat text-danger fa-5x"></i><br><br><br>
                REGISTRASI GAGAL. <br>

                <br><br>
                <i>Terdapat Duplikasi Nomor Rekening</i><br>
                <i>Silahkan hubungi staf HR anda</i>

                <br><br>
                <a href="index?<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="btn btn-success" target="_blank">New Registration</a>
            </div>
        <?php
        }

        ?>
    </div>

</body>

</html>