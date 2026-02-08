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
            width: 8.56cm;
            height: 5.4cm;
            margin: 0 auto;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
            padding: 0.3cm;
        }

        .card-container {
            width: 100%;
            height: 100%;
            border: 1px solid #000;
            display: flex;
            flex-direction: column; /* ubah jadi kolom */
            align-items: center;    /* rata tengah horizontal */
            justify-content: center;/* rata tengah vertical */
            padding: 0.3cm;
            box-sizing: border-box;
            text-align: center;     /* teks tengah */
        }

        .qris-image {
            width: 2.8cm;
            height: 2.8cm;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #eee;
            margin-bottom: 0.3cm; /* kasih jarak ke teks */
        }

        .qris-image img {
            max-width: 100%;
            max-height: 100%;
        }

        .info {
            font-size: 10pt;
            line-height: 1.2;
        }

        .info strong {
            font-size: 11pt;
            display: block; /* supaya ID dan nama asset berada di baris sendiri */
        }
    </style>
</head>

<body>
    <?php
    include '../../../../../Function/Enkripsi/function.php';
 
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
            <?php echo $NmAsset; ?>
        </div>
    </div>
</body>

</html>
