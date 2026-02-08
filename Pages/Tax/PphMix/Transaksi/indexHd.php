<?php
if (!in_array('128_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row align-items-center form-group">
        <div class="col-sm-auto">
            <div class="form-group mb-0">
                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                    <input type="checkbox" class="custom-control-input" id="ValidasiOpenTr">
                    <label class="custom-control-label" for="ValidasiOpenTr">Show Data</label>
                </div>
            </div>
        </div>
        <div class="col-sm-auto">
            <!-- Tombol Refresh -->
            <button id="RefreshDetailOpenTr" class="btn btn-sm btn-outline-success" title="Refresh Data" disabled>
                <i class="fa-solid fa-rotate-right" id="RefreshIconTr"></i> Refresh
            </button>
        </div>
    </div>

    <span id="Detail_OpenTr"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30" width="60" id="loaderIcon-OpenTr" style="display:none" />

    <script type="text/javascript">
        $(document).ready(function() {

            // Fungsi untuk load data
            function loadDetailOpenTr() {
                $("#loaderIcon-OpenTr").show();

                // Tambah animasi spin di tombol refresh
                $("#RefreshIconTr").addClass("fa-spin");

                var NilaiValidasiOpenTr = $("#ValidasiOpenTr").is(':checked') ? 1 : 0;

                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Tax/PphMix/Transaksi/index.php',
                    data: {
                        NilaiValidasiOpenTr: NilaiValidasiOpenTr
                    },
                    success: function(data) {
                        $("#Detail_OpenTr").html(data);
                        $("#loaderIcon-OpenTr").hide();

                        // Hapus animasi spin
                        $("#RefreshIconTr").removeClass("fa-spin");
                    },
                    error: function() {
                        $("#loaderIcon-OpenTr").hide();
                        $("#RefreshIconTr").removeClass("fa-spin");
                        alert("Gagal memuat data!");
                    }
                });
            }

            // Saat toggle switch berubah
            $("#ValidasiOpenTr").on('change', function() {
                if ($(this).is(':checked')) {
                    $("#RefreshDetailOpenTr").prop("disabled", false);
                    loadDetailOpenTr();
                } else {
                    $("#RefreshDetailOpenTr").prop("disabled", true);
                    $("#Detail_OpenTr").empty();
                }
            });

            // Saat klik tombol refresh
            $("#RefreshDetailOpenTr").on('click', function() {
                loadDetailOpenTr();
            });

        });
    </script>


<?php
}
?>