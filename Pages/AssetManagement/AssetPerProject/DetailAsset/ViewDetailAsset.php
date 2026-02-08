<?php
//mengabil data
$q100 = mysqli_query($koneksi, "SELECT
                                        tr_asset_project_hd.NmAsset,
                                        tr_asset_project_hd.TanggalPerolehan,
                                        tr_asset_project_hd.IdMsItemSat,
                                        ms_item_satuan.NmMsItemSat,
                                        tr_asset_project_hd.Qty,
                                        tr_asset_project_hd.HargaPerolehan,
                                        tr_project.NmProject AS NmProjectDetail,
                                        tr_asset_project_hd.Klasifikasi,
                                        tr_asset_project_hd.StatusAssetHd,
                                        tr_asset_project_hd.ParentCode,
                                        tr_asset_project_hd.IdProjectLokasiAlat
                                    FROM
                                        tr_asset_project_hd,
                                        ms_item_satuan,
                                        tr_project
                                    WHERE
                                        tr_asset_project_hd.IdAssetProject = '$IdAssetProject' AND
                                        tr_asset_project_hd.IdProject = '$IdProject' AND
                                        tr_asset_project_hd.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                        tr_asset_project_hd.IdProject = tr_project.IdProject
                                    ");

$data_q100 = mysqli_fetch_array($q100);
$NmAsset = $data_q100['NmAsset'];
$TanggalPerolehan = $data_q100['TanggalPerolehan'];
$NmMsItemSat  = $data_q100['NmMsItemSat'];
$Qty = $data_q100['Qty'];
$HargaPerolehan = $data_q100['HargaPerolehan'];
$NmProjectDetail = $data_q100['NmProjectDetail'];
$Klasifikasi  = $data_q100['Klasifikasi'];

$StatusAssetHd  = $data_q100['StatusAssetHd'];

$ParentCode = $data_q100['ParentCode'];

$IdProjectLokasiAlat  = $data_q100['IdProjectLokasiAlat'];
if ($IdProjectLokasiAlat) {
    $q502 = mysqli_query($koneksi, "SELECT
                                        NmProject as NmProjectLokasiAlat
                                    FROM
                                        tr_project
                                    WHERE
                                        IdProject = '$IdProjectLokasiAlat'
                                    ");
    $data_q502 = mysqli_fetch_assoc($q502);
    $NmProjectLokasiAlat = $data_q502['NmProjectLokasiAlat'];
}



//mengambil foto dari tr_asset_project_foto
$q101 = mysqli_query($koneksi, "SELECT
                                        Foto,
                                        IdAssetFoto AS IdAssetFoto_Pertama
                                    FROM
                                        tr_asset_project_foto
                                    WHERE
                                        IdAssetProject = '" . $IdAssetProject . "'
                                    ");
$adaFoto = mysqli_num_rows($q101);


?>

<div class="row">
    <div class="col-sm-1">
        <a onclick="location.href='media?page=h001&<?php echo ('detail_1=' . $IdProject); ?>'" class="btn btn-secondary btn-xs col-12"><i class="fa-solid fa-backward"></i> Back</a>
    </div>
    <div class="col-sm-1">
        <?php
        if ($StatusAssetHd == 'a') {
            if (in_array('53_y', $ValidasiApprove)) {
        ?>
                <a data-toggle="modal" data-target="#Form_LockAsset" onclick="LockAsset();" class="btn bg-fuchsia btn-xs col-12">Lock Asset</a>
            <?php
            } else {
            ?>
                <a class="btn bg-fuchsia btn-xs col-12 disabled">Lock Asset</a>
            <?php
            }
        } else {
            ?>
            <a class="btn bg-fuchsia btn-xs col-12 disabled">Lock Asset</a>
        <?php
        }
        ?>

    </div>
    <div class="col-sm">

    </div>
    <div class="col-sm-1 text-right">
        <?php
        if ($StatusAssetHd == 'a') {
            echo '<i class="fa-solid fa-lock-open text-success"></i> OPEN';
        } else {
            echo '<i class="fa-solid fa-lock text-danger"></i> LOCKED';
        }
        ?>
    </div>
</div>

<br>

<div class="card">
    <div class="card-body">
        <div class="row">
            <!-- PHOTO -->
            <div class="col-sm-4">
                <div class="row" style="height: 500px; width: 100%;">
                    <?php
                    if ($adaFoto == 0) {
                    ?>
                        <img src="UploadFile/ManagementAsset/NoImage.png" style="height: 500px; width: 100%;">
                    <?php
                    } else {
                        $data_q101 = mysqli_fetch_array($q101);
                        $Foto_Pertama = $data_q101['Foto'];
                        $IdAssetFoto_Pertama = $data_q101['IdAssetFoto_Pertama'];
                    ?>
                        <img src="UploadFile/ManagementAsset/<?php echo $IdProject; ?>/<?php echo $Foto_Pertama; ?>" class="product-image" alt="Product Image" style="height: 500px; width: 100%;">
                    <?php
                    }
                    ?>

                </div>
                <div class="row">
                    <div class="col-12 product-image-thumbs">
                        <?php
                        if ($adaFoto >= 1) {
                        ?>
                            <div class="product-image-thumb active"><img src="UploadFile/ManagementAsset/<?php echo $IdProject; ?>/<?php echo $Foto_Pertama; ?>" alt="Product Image"></div>
                            <?php
                        }
                        if ($adaFoto >= 2) {
                            $q102 = mysqli_query($koneksi, "SELECT
                                                                    Foto AS FotoLain
                                                                FROM
                                                                    tr_asset_project_foto
                                                                WHERE
                                                                    IdAssetProject = '" . $IdAssetProject . "' AND
                                                                    IdAssetFoto != '" . $IdAssetFoto_Pertama . "'
                                                                ");
                            while ($data_q102 = mysqli_fetch_array($q102)) {
                                $FotoLain = $data_q102['FotoLain'];

                            ?>
                                <div class="product-image-thumb"><img src="UploadFile/ManagementAsset/<?php echo $IdProject; ?>/<?php echo $FotoLain; ?>" alt="Product Image"></div>
                        <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <style>
                .tab-yellow {
                    color: #ffc107 !important;
                    /* Bootstrap warning color */
                }
            </style>

            <div class="col-sm">
                <nav class="w-100">
                    <div class="nav nav-tabs" id="product-tab" role="tablist">
                        <?php
                        $tabs = [
                            ['id' => 0, 'label' => 'Overview', 'file' => 'Overview/index.php'],
                            ['id' => 1, 'label' => 'Specification', 'file' => 'Spec/index.php'],
                            ['id' => 2, 'label' => 'Accounting', 'file' => 'Accounting/index.php'],
                            ['id' => 3, 'label' => 'History', 'file' => 'History/Index.php'],
                            ['id' => 4, 'label' => 'QrCode', 'file' => 'QrCode/BarcodeRegister.php'],
                            ['id' => 5, 'label' => 'Location', 'file' => 'Location/index.php'],
                            ['id' => 6, 'label' => 'Reminder', 'file' => 'Reminder/index.php'],
                            ['id' => 7, 'label' => 'Disposal', 'file' => 'Disposal/index.php']
                            // ... tambahkan tab lainnya
                        ];

                        foreach ($tabs as $tab) {
                            $active = ($TabWindow == $tab['id']) ? 'active' : '';
                            echo "<a class='nav-item nav-link tab-yellow text-uppercase $active' id='tab_{$tab['id']}_id' data-toggle='tab' href='#tab_{$tab['id']}' role='tab' aria-controls='tab_{$tab['id']}_aria' aria-selected='" . ($active ? 'true' : 'false') . "'>{$tab['label']}</a>";
                        }
                        ?>
                    </div>
                </nav>

                <div class="tab-content p-3" id="nav-tabContent">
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
    </div>
</div>
</div>

<input type='text' id='NmAsset_view' value="<?php echo $NmAsset; ?>" hidden readonly>
<input type='text' id='TanggalPerolehanLock_view' value="<?php echo $TanggalPerolehan; ?>" hidden readonly>
<input type='text' id='HargaPerolehanLock_view' value="<?php echo $HargaPerolehan; ?>" readonly hidden>
<input type='text' id='IdProjectLokasiAlat_view' value="<?php echo $IdProjectLokasiAlat; ?>" readonly hidden>
<input type='text' id='NmProjectDetailAlat_view' value="<?php echo $NmProjectDetail; ?>" readonly hidden>



<!-- Image slide -->
<script>
    $(document).ready(function() {
        $('.product-image-thumb').on('click', function() {
            var $image_element = $(this).find('img')
            $('.product-image').prop('src', $image_element.attr('src'))
            $('.product-image-thumb.active').removeClass('active')
            $(this).addClass('active')
        })
    })
</script>

<!-- Lock Asset -->
<script>
    function LockAsset() {
        $("#PesanError_LockAsset, #BtnReset_LockAsset, #Loading_LockAsset").hide();
        $("#ModalTitle_LockAsset").html("Lock Asset");

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormLockAsset").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormLockAsset").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormLockAsset").val(NmAsset_view).attr("readonly", "readonly");

        var TanggalPerolehanLock_view = $("#TanggalPerolehanLock_view").val();
        $("#TanggalPerolehan_FormLockAsset").val(TanggalPerolehanLock_view).attr("readonly", "readonly");

        var HargaPerolehanLock_view = $("#HargaPerolehanLock_view").val();
        $("#HargaPerolehanLock_FormLockAsset").val(HargaPerolehanLock_view).attr("readonly", "readonly");








    }
</script>