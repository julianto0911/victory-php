<?php
if (!in_array('128_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row align-items-center form-group">
        <div class="col-sm-auto">
            <div class="form-group mb-0">
                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                    <input type="checkbox" class="custom-control-input" id="ValidasiOpenRec">
                    <label class="custom-control-label" for="ValidasiOpenRec">Show Data</label>
                </div>
            </div>
        </div>
        <div class="col-sm-auto">
            <!-- Tombol Refresh -->
            <button id="RefreshDetailOpenRec" class="btn btn-sm btn-outline-success" title="Refresh Data" disabled>
                <i class="fa-solid fa-rotate-right" id="RefreshIcon"></i> Refresh
            </button>
        </div>
    </div>

    <span id="Detail_OpenRec"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30" width="60" id="loaderIcon-OpenRec" style="display:none" />

    <script type="text/javascript">
        $(document).ready(function() {

            // 🔹 Restore state saat halaman dimuat
            // 🔹 Restore state saat halaman dimuat
            if (localStorage.getItem("ValidasiOpenRec") === "true") {
                $("#ValidasiOpenRec").prop("checked", true);
                $("#RefreshDetailOpenRec").prop("disabled", false);
                loadDetailOpenRec(); // ✅ gunakan nama fungsi yg benar
            }


            // Fungsi untuk load data
            function loadDetailOpenRec() {
                $("#loaderIcon-OpenRec").show();

                // Tambah animasi spin di tombol refresh
                $("#RefreshIcon").addClass("fa-spin");

                var NilaiValidasiOpenRec = $("#ValidasiOpenRec").is(':checked') ? 1 : 0;

                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Tax/PphMix/TerimaBupot/index.php',
                    data: {
                        NilaiValidasiOpenRec: NilaiValidasiOpenRec
                    },
                    success: function(data) {
                        $("#Detail_OpenRec").html(data);
                        $("#loaderIcon-OpenRec").hide();

                        // Hapus animasi spin
                        $("#RefreshIcon").removeClass("fa-spin");
                    },
                    error: function() {
                        $("#loaderIcon-OpenRec").hide();
                        $("#RefreshIcon").removeClass("fa-spin");
                        alert("Gagal memuat data!");
                    }
                });
            }

            // Saat toggle switch berubah
            // Saat toggle switch berubah
            $("#ValidasiOpenRec").on('change', function() {
                if ($(this).is(':checked')) {
                    $("#RefreshDetailOpenRec").prop("disabled", false);
                    loadDetailOpenRec();

                    // Simpan state ke localStorage
                    localStorage.setItem("ValidasiOpenRec", "true");
                } else {
                    $("#RefreshDetailOpenRec").prop("disabled", true);
                    $("#Detail_OpenRec").empty();

                    // Simpan state ke localStorage
                    localStorage.setItem("ValidasiOpenRec", "false");
                }
            });


            // Saat klik tombol refresh
            $("#RefreshDetailOpenRec").on('click', function() {
                loadDetailOpenRec();
            });

        });
    </script>

<?php
}
?>