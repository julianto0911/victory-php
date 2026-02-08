<div id="Form_ProsesBeli" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ProsesBeli"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ProsesBeli" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Project</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id='NmProject_FormProsesBeli' class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Asset Code</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id='IdAssetProject_FormProsesBeli' class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Asset Name</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id='NmAsset_FormProsesBeli' class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Perolehan</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="number" id='Qty_FormProsesBeli' class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdMsItemSat_FormProsesBeli" required>
                                        <option value="" hidden selected disabled>Pilih</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdMsItemSat = $data_q1['IdMsItemSat'];
                                            $NmMsItemSat = $data_q1['NmMsItemSat'];
                                            echo "<option value=" . $IdMsItemSat . ">" . $NmMsItemSat . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-group">
                                        <div class="input-group date" id="TanggalPerolehan" data-target-input="nearest">
                                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TanggalPerolehan" id="TanggalPerolehan_FormProsesBeli" />
                                            <div class="input-group-append" data-target="#TanggalPerolehan" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Asset Grouping</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2 form-control-sm" id="IdAssetKat_FormProsesBeli" required>
                                        <option value="" hidden selected disabled>Pilih</option>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT IdAssetKat, NmAssetKat,  KdCoaAktiva FROM ms_asset_kategori WHERE StatusAssetKat = 'y' AND IdAssetKat != 11 ORDER BY NmAssetKat");
                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdAssetKat = $data_q2['IdAssetKat'];
                                            $NmAssetKat = $data_q2['NmAssetKat'];
                                            $KdCoaAktiva = $data_q2['KdCoaAktiva'];

                                            echo "<option value=" . $IdAssetKat . "," . $KdCoaAktiva . ">" . $NmAssetKat . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="DetailSwitchBeli">
                                        <label class="custom-control-label" for="DetailSwitchBeli">View Detail Asset</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailAssetBeli"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailAssetBeli" style="display:none" />
                    </div>

                    <input type="text" id="Klasifikasi_FormProsesBeli" hidden>
                    <input type="text" id="IdProject_FormProsesBeli" hidden>



                    <button type="reset" id="BtnReset_ProsesBeli"></button>

                    <div class="modal-footer">
                        <div id="Loading_ProsesBeli">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ProsesBeli" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ProsesBeli" class="btn btn-danger btn-sm col-3">Proses</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#DetailSwitchBeli").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdAssetProject_FormProsesBeli = $('#IdAssetProject_FormProsesBeli').val();
                var Klasifikasi_FormProsesBeli = $('#Klasifikasi_FormProsesBeli').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailAssetBeli").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/Dashboard/DetailAssetBeli.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdAssetProject_FormProsesBeli=' + IdAssetProject_FormProsesBeli + '&Klasifikasi_FormProsesBeli=' + Klasifikasi_FormProsesBeli,
                success: function(data) {

                    $("#DetailAssetBeli").html(data);
                    $("#loaderIcon-DetailAssetBeli").hide();
                }
            });
        });
    });
</script>

<script src="../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
<script>
    $('#TanggalPerolehan').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>