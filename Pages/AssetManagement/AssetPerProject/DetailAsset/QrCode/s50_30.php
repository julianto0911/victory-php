<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Card</title>
    <style>
        @media print {
            body {
                margin: 0;
            }
        }

        body {
            width: 5cm;
            height: 3cm;
            margin: 0 auto;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }

        .card-container {
            width: 100%;
            height: 100%;
            border: 0.2px solid #000;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            /* lebih rapi, tidak terlalu renggang */
            padding: 0.1cm;
            box-sizing: border-box;
        }

        .qris-image {
            width: 2cm;
            height: 2cm;
            border: 0.2px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #eee;
            flex-shrink: 0;
            /* biar QR tidak mengecil */
        }

        .qris-image img {
            max-width: 100%;
            max-height: 100%;
        }

        .info {
            flex: 1;
            margin-left: 0.3cm;
            font-size: 7pt;
            line-height: 1.2;
            overflow: hidden;
            /* kalau teks kepanjangan, tetap rapi */
        }

        .info strong {
            font-size: 8pt;
        }
    </style>
</head>

<body>
    <?php
    $Tipe = $_GET['detail_0'];
    $IdAssetProject = $_GET['detail_1'];
    $NmAsset = $_GET['detail_2'];

    $IdAssetProjectEncrypt = $Tipe . ($IdAssetProject);
    $EncodedLink = urlencode($IdAssetProjectEncrypt);
    ?>

    <div class="card-container">
        <div class="qris-image">
            <img src="../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $EncodedLink; ?>" alt="QRIS">
        </div>
        <div class="info">
            <strong><?php echo $IdAssetProject; ?></strong>
            <?php echo ucfirst(strtolower($NmAsset)); ?>
        </div>
    </div>
</body>

</html>