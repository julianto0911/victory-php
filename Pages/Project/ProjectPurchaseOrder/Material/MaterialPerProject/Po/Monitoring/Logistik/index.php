<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                    <h3 class="card-title text-sm">Logistic</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times fa-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <?php
                        if (in_array('56_y', $ValidasiAccess)) {
                        ?>
                            <div class="row">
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
                                    <button id="RefreshDetailAlo" class="btn btn-xs btn-outline-success" title="Refresh Data" disabled>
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
                                        var IdPoHd = $('#IdPoHd_view').val();
                                        var ShipToBawah = $('#ShipTo_view_default').val();



                                        $.ajax({
                                            cache: false,
                                            type: 'POST',
                                            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Logistik/index_detail.php',
                                            data: {
                                                NilaiValidasiAlo: NilaiValidasiAlo,
                                                IdPoHd: IdPoHd,
                                                ShipToBawah: ShipToBawah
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
                        } else {
                            echo '<i class="fa-solid fa-eye-low-vision"></i>  You dont have permission to access this menu';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- EditLogistik -->
<script>
    function EditLogistik(id) {
        $("#PesanError_EditLogistik, #BtnReset_EditLogistik, #Loading_EditLogistik").hide();
        $("#ModalTitle_EditLogistik").html("Revision Logistics");
        $('#Form_EditLogistik').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormEditLogistik").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormEditLogistik").val(IdPoHd_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormEditLogistik").val(NmProject_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormEditLogistik").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormEditLogistik").val(IdTaskHd_view).attr("readonly", "readonly");

        //Content
        var IdGrHd_ViewLog = $("#IdGrHd_ViewLog-" + id).val();
        $("#IdGrHd_FormEditLogistik").val(IdGrHd_ViewLog).attr("readonly", "readonly");

        var NoSuratJalan_ViewLog = $("#NoSuratJalan_ViewLog-" + id).val();
        $("#NoSuratJalan_FormEditLogistik").val(NoSuratJalan_ViewLog);

        var TglSuratJalan_ViewLog = $("#TglSuratJalan_ViewLog-" + id).val();
        $("#TglSuratJalan_FormEditLogistik").val(TglSuratJalan_ViewLog);

        var InputBy_ViewLog = $("#InputBy_ViewLog-" + id).val();
        $("#InputBy_FormEditLogistik").val(InputBy_ViewLog).attr("readonly", "readonly");

        var PostingBy_ViewLog = $("#PostingBy_ViewLog-" + id).val();
        $("#PostingBy_FormEditLogistik").val(PostingBy_ViewLog).attr("readonly", "readonly");

        var IdProjectGr_ViewLog = $("#IdProjectGr_ViewLog-" + id).val();
        $("#IdProjectGr_FormEditLogistik").val(IdProjectGr_ViewLog).attr("readonly", "readonly");

        var ShipTo_ViewLog = $("#ShipTo_ViewLog-" + id).val();
        $("#ShipTo_FormEditLogistik").val(ShipTo_ViewLog).attr("readonly", "readonly");




    }
</script>