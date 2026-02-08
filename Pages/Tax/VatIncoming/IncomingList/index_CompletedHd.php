<?php
if (!in_array('120_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row align-items-center form-group">
        <div class="col-sm-auto">
            <div class="form-group mb-0">
                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                    <input type="checkbox" class="custom-control-input" id="ValidasiComp">
                    <label class="custom-control-label" for="ValidasiComp">Show Data</label>
                </div>
            </div>
        </div>
        <div class="col-sm-auto">
            <!-- Tombol Refresh -->
            <button id="RefreshDetailComp" class="btn btn-sm btn-outline-success" title="Refresh Data" disabled>
                <i class="fa-solid fa-rotate-right" id="RefreshIconComp"></i> Refresh
            </button>
        </div>
    </div>

    <span id="Detail_Comp"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30" width="60" id="loaderIcon-Comp" style="display:none" />

    <script type="text/javascript">
        $(document).ready(function() {

            // Fungsi untuk load data
            function loadDetailComp() {
                $("#loaderIcon-Comp").show();
                $("#RefreshIconComp").addClass("fa-spin");

                var NilaiValidasiComp = $("#ValidasiComp").is(':checked') ? 1 : 0;

                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Tax/VatIncoming/IncomingList/index_Completed.php',
                    data: {
                        NilaiValidasiComp: NilaiValidasiComp
                    },
                    success: function(data) {
                        $("#Detail_Comp").html(data);
                        $("#loaderIcon-Comp").hide();
                        $("#RefreshIconComp").removeClass("fa-spin");
                    },
                    error: function() {
                        $("#loaderIcon-Comp").hide();
                        $("#RefreshIconComp").removeClass("fa-spin");
                        alert("Gagal memuat data!");
                    }
                });
            }

            // Saat toggle switch berubah
            $("#ValidasiComp").on('change', function() {
                if ($(this).is(':checked')) {
                    $("#RefreshDetailComp").prop("disabled", false);
                    loadDetailComp();
                } else {
                    $("#RefreshDetailComp").prop("disabled", true);
                    $("#Detail_Comp").empty();
                }
            });

            // Klik tombol refresh
            $("#RefreshDetailComp").on('click', function() {
                loadDetailComp();
            });

        });
    </script>

<?php
}
?>