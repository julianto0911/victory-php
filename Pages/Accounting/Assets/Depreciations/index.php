<?php
if (!in_array('117_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <!--
    <div class="row form-group">
        <?php
        /*
        $q000 = mysqli_query($koneksi, "SELECT
                                                ms_asset_kategori.IdAssetKat,
                                                ms_asset_kategori.NmAssetKat
                                            FROM
                                                ms_asset_kategori,
                                                mscoa4_detail,
                                                ms_asset_group
                                            WHERE
                                                ms_asset_kategori.StatusAssetKat = 'y' AND
                                                ms_asset_kategori.KdCoaBiaya = mscoa4_detail.KdCoaDetail AND
                                                ms_asset_group.IdMsAssetGroup = ms_asset_kategori.IdMsAssetGroup
                                        ");

        while ($data_q000 = mysqli_fetch_assoc($q000)) {
            $IdAssetKat = $data_q000['IdAssetKat'];
            $NmAssetKat = $data_q000['NmAssetKat'];

            echo "
                    <div class = 'col-3'>
                        <div class='custom-control custom-checkbox'>
                            <input type='checkbox' name='IdAssetKat_Filter-$IdAssetKat' id='IdAssetKat_Filter-$IdAssetKat' class='custom-control-input custom-control-input-success' value='$IdAssetKat'>
                            <label for='IdAssetKat_Filter-$IdAssetKat' class='custom-control-label'>$NmAssetKat</label>
                        </div>
                    </div>
                ";
        }
        */
        ?>
    </div>
    -->
    
    <div class="row form-group">
    <div class="col-12">
        <!-- Checkbox Select All -->
        <div class="custom-control custom-checkbox mb-2">
            <input type="checkbox" id="SelectAllAssetKat" class="custom-control-input custom-control-input-success">
            <label for="SelectAllAssetKat" class="custom-control-label font-weight-bold text-primary">
                Select All Categories
            </label>
        </div>
    </div>

    <?php
    $q000 = mysqli_query($koneksi, "SELECT
                                        ms_asset_kategori.IdAssetKat,
                                        ms_asset_kategori.NmAssetKat
                                    FROM
                                        ms_asset_kategori,
                                        mscoa4_detail,
                                        ms_asset_group
                                    WHERE
                                        ms_asset_kategori.StatusAssetKat = 'y' AND
                                        ms_asset_kategori.KdCoaBiaya = mscoa4_detail.KdCoaDetail AND
                                        ms_asset_group.IdMsAssetGroup = ms_asset_kategori.IdMsAssetGroup
                                ");

    while ($data_q000 = mysqli_fetch_assoc($q000)) {
        $IdAssetKat = $data_q000['IdAssetKat'];
        $NmAssetKat = $data_q000['NmAssetKat'];

        echo "
                <div class='col-3'>
                    <div class='custom-control custom-checkbox'>
                        <input type='checkbox' name='IdAssetKat_Filter-$IdAssetKat' id='IdAssetKat_Filter-$IdAssetKat' class='custom-control-input custom-control-input-success' value='$IdAssetKat'>
                        <label for='IdAssetKat_Filter-$IdAssetKat' class='custom-control-label'>$NmAssetKat</label>
                    </div>
                </div>
            ";
    }
    ?>
</div>




    <div class="row form-group">
        <div class="col-sm-auto">
            <!-- Tombol Refresh -->
            <button id="RefreshDetailAlo" class="btn btn-xs btn-outline-success" title="Refresh Data" disabled>
                <i class="fa-solid fa-rotate-right" id="RefreshIconAlo"></i> Refresh
            </button>
        </div>
    </div>

    <span id="Detail_Alo"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Alo" style="display:none" />

    <script type="text/javascript">
$(document).ready(function() {

    // Fungsi load data
    function loadDetailAlo(IdAssetKat) {
        $("#loaderIcon-Alo").show();
        $("#RefreshIconAlo").addClass("fa-spin");

        $.ajax({
            cache: false,
            type: 'POST',
            url: 'Pages/Accounting/Assets/Depreciations/IndexDetail.php',
            data: {
                IdAssetKat: IdAssetKat // array IdAssetKat
            },
            success: function(data) {
                $("#Detail_Alo").html(data);
                $("#loaderIcon-Alo").hide();
                $("#RefreshIconAlo").removeClass("fa-spin");
            },
            error: function() {
                $("#loaderIcon-Alo").hide();
                $("#RefreshIconAlo").removeClass("fa-spin");
                alert("Gagal memuat data!");
            }
        });
    }

    // Cek status tombol Refresh (aktif/inaktif)
    function checkRefreshButton() {
        var adaChecked = $("input[name^='IdAssetKat_Filter-']:checked").length > 0;
        var validasiOn = $("#ValidasiAlo").length ? $("#ValidasiAlo").is(':checked') : true;
        if (adaChecked && validasiOn) {
            $("#RefreshDetailAlo").prop("disabled", false);
        } else {
            $("#RefreshDetailAlo").prop("disabled", true);
        }
    }

    // Event Select All
    $(document).on("change", "#SelectAllAssetKat", function() {
        var checked = $(this).is(':checked');
        $("input[name^='IdAssetKat_Filter-']").prop("checked", checked);
        triggerLoad();
    });

    // Event saat checkbox kategori dicentang / dilepas
    $(document).on("change", "input[name^='IdAssetKat_Filter-']", function() {
        var total = $("input[name^='IdAssetKat_Filter-']").length;
        var checkedCount = $("input[name^='IdAssetKat_Filter-']:checked").length;

        // update status Select All
        $("#SelectAllAssetKat").prop("checked", total === checkedCount);

        triggerLoad();
    });

    // Fungsi untuk update tombol + load data
    function triggerLoad() {
        var IdAssetKat = [];
        $("input[name^='IdAssetKat_Filter-']:checked").each(function() {
            IdAssetKat.push($(this).val());
        });
        checkRefreshButton();
        if (IdAssetKat.length > 0) {
            loadDetailAlo(IdAssetKat);
        } else {
            $("#Detail_Alo").empty();
        }
    }

    // Toggle switch validasi
    $(document).on("change", "#ValidasiAlo", function() {
        checkRefreshButton();
        if (!$(this).is(':checked')) {
            $("#Detail_Alo").empty();
        }
    });

    // Tombol refresh
    $("#RefreshDetailAlo").on('click', function() {
        var IdAssetKat = [];
        $("input[name^='IdAssetKat_Filter-']:checked").each(function() {
            IdAssetKat.push($(this).val());
        });
        if (IdAssetKat.length > 0) {
            loadDetailAlo(IdAssetKat);
        }
    });

    // panggil pertama kali
    checkRefreshButton();
});
</script>


<?php
}
