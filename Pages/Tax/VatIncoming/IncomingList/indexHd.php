<?php
if (!in_array('120_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row align-items-center form-group">
        <div class="col-sm-auto">
            <div class="form-group mb-0">
                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                    <input type="checkbox" class="custom-control-input" id="ValidasiOpen">
                    <label class="custom-control-label" for="ValidasiOpen">Show Data</label>
                </div>
            </div>
        </div>
        <div class="col-sm-auto">
            <!-- Tombol Refresh -->
            <button id="RefreshDetailOpen" class="btn btn-sm btn-outline-success" title="Refresh Data" disabled>
                <i class="fa-solid fa-rotate-right" id="RefreshIcon"></i> Refresh
            </button>
        </div>
    </div>

    <span id="Detail_Open"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30" width="60" id="loaderIcon-Open" style="display:none" />

    <script type="text/javascript">
        $(document).ready(function() {

            // Fungsi untuk load data
            function loadDetailOpen() {
                $("#loaderIcon-Open").show();

                // Tambah animasi spin di tombol refresh
                $("#RefreshIcon").addClass("fa-spin");

                var NilaiValidasiOpen = $("#ValidasiOpen").is(':checked') ? 1 : 0;

                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Tax/VatIncoming/IncomingList/index.php',
                    data: {
                        NilaiValidasiOpen: NilaiValidasiOpen
                    },
                    success: function(data) {
                        $("#Detail_Open").html(data);
                        $("#loaderIcon-Open").hide();

                        // Hapus animasi spin
                        $("#RefreshIcon").removeClass("fa-spin");
                    },
                    error: function() {
                        $("#loaderIcon-Open").hide();
                        $("#RefreshIcon").removeClass("fa-spin");
                        alert("Gagal memuat data!");
                    }
                });
            }

            // Saat toggle switch berubah
            $("#ValidasiOpen").on('change', function() {
                if ($(this).is(':checked')) {
                    $("#RefreshDetailOpen").prop("disabled", false);
                    loadDetailOpen();
                } else {
                    $("#RefreshDetailOpen").prop("disabled", true);
                    $("#Detail_Open").empty();
                }
            });

            // Saat klik tombol refresh
            $("#RefreshDetailOpen").on('click', function() {
                loadDetailOpen();
            });

        });
    </script>

<?php
}
?>