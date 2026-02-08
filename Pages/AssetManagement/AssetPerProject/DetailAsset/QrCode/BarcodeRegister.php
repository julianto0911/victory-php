<br>
<div class="row text-center">
    <div class="col-sm">
        <?php
        echo '<h4>' . $IdAssetProject . '</h4>';
        ?>
    </div>
</div>


<div class="row text-center">
    <div class="col-sm">
        <?php
        $a = 'ONSITE5000/' . ($IdAssetProject);
        $b = ('detail_0=ONSITE5000/' . '&detail_1=' . $IdAssetProject . '&detail_2=' . $NmAsset);
        //$Link = "http://192.168.5.121:8080/VictoryUtamaKarya/media?page=h101&" . urlencode($a); // safe encoding
        //$EncodedLink = urlencode($Link); // second encoding for QR content (optional but often needed) //dengan alamat link

        $Link = urlencode($a); // safe encoding
        $EncodedLink = urlencode($a); //hamnya kode asset

        echo '<img src="Library/Barcode/barcode.php?s=qrl&d=' . $EncodedLink . '" style="width: 30%;">';

        ?>
    </div>
</div>

<br>

<div class="row text-center">
    <div class="col-1">
        <a class="btn btn-app" href="Pages/AssetManagement/AssetPerProject/DetailAsset/QrCode/A4Size?<?php echo $b; ?>" target="_blank">
            <i class="fas fa-barcode"></i> A4 Size
        </a>
    </div>

    <div class="col-1">
        <a class="btn btn-app" href="Pages/AssetManagement/AssetPerProject/DetailAsset/QrCode/CardSize?<?php echo $b; ?>" target="_blank">
            <i class="fas fa-barcode"></i> Card Size
        </a>
    </div>

    <div class="col-1">
        <a class="btn btn-app" href="Pages/AssetManagement/AssetPerProject/DetailAsset/QrCode/s50_30?<?php echo $b; ?>" target="_blank">
            <i class="fas fa-barcode"></i> 50 x 30
        </a>
    </div>
</div>

<?php
/*
$a = ('detail_1=' . $IdAssetProject);
$Link = "http://192.168.5.121:8080/VictoryUtamaKarya/media?page=h101&" . urlencode($a); // safe encoding
$EncodedLink = urlencode($Link); // second encoding for QR content (optional but often needed)

echo '<img src="Library/Barcode/barcode.php?s=qrl&d=' . $EncodedLink . '" style="width: 30%;">';
*/
?>