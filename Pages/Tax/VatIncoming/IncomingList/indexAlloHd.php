<?php
if (!in_array('120_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row align-items-center form-group">
        <div class="col-sm-auto">
            <div class="form-group mb-0">
                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                    <input type="checkbox" class="custom-control-input" id="ValidasiAlo">
                    <label class="custom-control-label" for="ValidasiAlo">Show Data</label>
                </div>
            </div>
        </div>
        <div class="col-sm-auto">
            <!-- Tombol Refresh -->
            <button id="RefreshDetailAlo" class="btn btn-sm btn-outline-success" title="Refresh Data" disabled>
                <i class="fa-solid fa-rotate-right" id="RefreshIconAlo"></i> Refresh
            </button>
        </div>
    </div>

    <span id="Detail_Alo"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30" width="60" id="loaderIcon-Alo" style="display:none" />

    <script type="text/javascript">
        $(document).ready(function() {

            // Fungsi load data
            function loadDetailAlo() {
                $("#loaderIcon-Alo").show();
                $("#RefreshIconAlo").addClass("fa-spin");

                var NilaiValidasiAlo = $("#ValidasiAlo").is(':checked') ? 1 : 0;

                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Tax/VatIncoming/IncomingList/index_Allo.php',
                    data: {
                        NilaiValidasiAlo: NilaiValidasiAlo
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

            // Saat toggle switch berubah
            $("#ValidasiAlo").on('change', function() {
                if ($(this).is(':checked')) {
                    $("#RefreshDetailAlo").prop("disabled", false);
                    loadDetailAlo();
                } else {
                    $("#RefreshDetailAlo").prop("disabled", true);
                    $("#Detail_Alo").empty();
                }
            });

            // Klik tombol refresh
            $("#RefreshDetailAlo").on('click', function() {
                loadDetailAlo();
            });

        });
    </script>

<?php
}
?>