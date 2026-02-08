<?php
if (!in_array('128_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row align-items-center form-group">
        <div class="col-sm-auto">
            <div class="form-group mb-0">
                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                    <input type="checkbox" class="custom-control-input" id="ValidasiOpenUnp">
                    <label class="custom-control-label" for="ValidasiOpenUnp">Show Data</label>
                </div>
            </div>
        </div>
        <div class="col-sm-auto">
            <!-- Tombol Refresh -->
            <button id="RefreshDetailOpenUnp" class="btn btn-sm btn-outline-success" title="Refresh Data" disabled>
                <i class="fa-solid fa-rotate-right" id="RefreshIconUnp"></i> Refresh
            </button>
        </div>
    </div>

    <span id="Detail_OpenUnp"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30" width="60" id="loaderIcon-OpenUnp" style="display:none" />

    <script type="text/javascript">
        $(document).ready(function() {

            // Fungsi untuk load data
            function loadDetailOpenUnp() {
                $("#loaderIcon-OpenUnp").show();

                // Tambah animasi spin di tombol refresh
                $("#RefreshIconUnp").addClass("fa-spin");

                var NilaiValidasiOpenUnp = $("#ValidasiOpenUnp").is(':checked') ? 1 : 0;

                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Tax/PphMix/UnpaidTransaction/index.php',
                    data: {
                        NilaiValidasiOpenUnp: NilaiValidasiOpenUnp
                    },
                    success: function(data) {
                        $("#Detail_OpenUnp").html(data);
                        $("#loaderIcon-OpenUnp").hide();

                        // Hapus animasi spin
                        $("#RefreshIconUnp").removeClass("fa-spin");
                    },
                    error: function() {
                        $("#loaderIcon-OpenUnp").hide();
                        $("#RefreshIconUnp").removeClass("fa-spin");
                        alert("Gagal memuat data!");
                    }
                });
            }

            // Saat toggle switch berubah
            $("#ValidasiOpenUnp").on('change', function() {
                if ($(this).is(':checked')) {
                    $("#RefreshDetailOpenUnp").prop("disabled", false);
                    loadDetailOpenUnp();
                } else {
                    $("#RefreshDetailOpenUnp").prop("disabled", true);
                    $("#Detail_OpenUnp").empty();
                }
            });

            // Saat klik tombol refresh
            $("#RefreshDetailOpenUnp").on('click', function() {
                loadDetailOpenUnp();
            });

        });
    </script>


<?php
}
?>