<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>A4</title>
    <style>
        @media print {
            body {
                margin: 0;
            }
        }

        body {
            width: 21cm;
            height: 29.7cm;
            margin: 0 auto;
            padding: 2cm;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }

        .qris-container {
            border: 1px solid #000;
            padding: 1cm;
            text-align: center;
        }

        .qris-title {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .qris-image {
            width: 12cm;
            height: 12cm;
            background-color: #eee;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #000;
        }

        .merchant-info {
            font-size: 18px;
        }
    </style>
</head>

<body>
    <?php
    include '../../../../../Function/Enkripsi/function.php';
 
    $Tipe = $_GET['detail_0'];
    $IdAssetProject = $_GET['detail_1'];
    $NmAsset = $_GET['detail_2'];

    //echo 'var6 = ' . $var6 . '<br>';

    $IdAssetProjectEncrypt = $Tipe . ($IdAssetProject);
    $EncodedLink = urlencode($IdAssetProjectEncrypt);

    //echo 'Tipe = ' . $Tipe . '<br>';
    //echo 'IdAssetProjectEncrypt = ' . $IdAssetProjectEncrypt . '<br>';



    ?>
    <div class="qris-container">
        <div class="qris-title">Scan to start</div>
        <div class="qris-image">
            <img src="../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $EncodedLink; ?>" alt="QRIS" style="width: 100%; height='100%';">
        </div>
        <div class="merchant-info">
            <strong> <?php echo $IdAssetProject; ?></strong><br>
            <?php echo $NmAsset; ?>
        </div>
    </div>
</body>

</html>