<?php
if (!in_array('128_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row align-items-center form-group">
        <div class="col-sm-auto">
            <div class="form-group mb-0">
                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                    <input type="checkbox" class="custom-control-input" id="ValidasiOpenPaid">
                    <label class="custom-control-label" for="ValidasiOpenPaid">Show Data</label>
                </div>
            </div>
        </div>
        <div class="col-sm-auto">
            <!-- Tombol Refresh -->
            <button id="RefreshDetailOpenPaid" class="btn btn-sm btn-outline-success" title="Refresh Data" disabled>
                <i class="fa-solid fa-rotate-right" id="RefreshIconPaid"></i> Refresh
            </button>
        </div>
    </div>

    <span id="Detail_OpenPaid"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30" width="60" id="loaderIcon-OpenPaid" style="display:none" />

    <script type="text/javascript">
        $(document).ready(function() {

            // Fungsi untuk load data
            function loadDetailOpenPaid() {
                $("#loaderIcon-OpenPaid").show();

                // Tambah animasi spin di tombol refresh
                $("#RefreshIconPaid").addClass("fa-spin");

                var NilaiValidasiOpenPaid = $("#ValidasiOpenPaid").is(':checked') ? 1 : 0;

                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Tax/PphMix/PaidTransaction/index.php',
                    data: {
                        NilaiValidasiOpenPaid: NilaiValidasiOpenPaid
                    },
                    success: function(data) {
                        $("#Detail_OpenPaid").html(data);
                        $("#loaderIcon-OpenPaid").hide();

                        // Hapus animasi spin
                        $("#RefreshIconPaid").removeClass("fa-spin");
                    },
                    error: function() {
                        $("#loaderIcon-OpenPaid").hide();
                        $("#RefreshIconPaid").removeClass("fa-spin");
                        alert("Gagal memuat data!");
                    }
                });
            }

            // Saat toggle switch berubah
            $("#ValidasiOpenPaid").on('change', function() {
                if ($(this).is(':checked')) {
                    $("#RefreshDetailOpenPaid").prop("disabled", false);
                    loadDetailOpenPaid();
                } else {
                    $("#RefreshDetailOpenPaid").prop("disabled", true);
                    $("#Detail_OpenPaid").empty();
                }
            });

            // Saat klik tombol refresh
            $("#RefreshDetailOpenPaid").on('click', function() {
                loadDetailOpenPaid();
            });

        });
    </script>

<?php
}
?>