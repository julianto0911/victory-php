<div class="row">
    <!-- DETAIL PENERIMAAN BARANG -->
    <div class="col-sm">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <select class="form-control select2" id="IdSupplier" required style="width: 100%;" required name="IdSupplier">
                                <option value="" hidden selected disabled>Pilih Supplier</option>
                                <?php
                                $q1 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier WHERE StatusSupplier = 'y' ORDER BY NmSupplier");
                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                    $IdSupplier = $data_q1['IdSupplier'];
                                    $NmSupplier = $data_q1['NmSupplier'];
                                    echo "<option value=" . $IdSupplier . ">" . $NmSupplier . "</option>";
                                }
                                ?>
                            </select>

                        </div>
                    </div>

                    <input type='number' id="IdProject_FormAdd_PenerimaanMaterial" hidden value="<?php echo $IdProject; ?>" name="IdProject_FormAdd_PenerimaanMaterial">

                </div>

                <span id="Detail_penerimaan_1"></span> <!-- menuju ke nomor po -->
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-penerimaan_1" style="display:none" />
            </div>
        </div>
    </div>

    <!-- DETAIL DOKUMENT -->
    <div class="col-sm-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            SURAT JALAN
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <div class="progress progress-xxs">
                                <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <div class="input-group date" id="TglSj" data-target-input="nearest">
                                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglSj" id="TglSj_FormAdd" name="TglSj_FormAdd" placeholder="Tanggal Surat Jalan" required />
                                <div class="input-group-append" data-target="#TglSj" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <input type="text" id="NoSj_ormAdd" name="NoSj_ormAdd" class="form-control form-control-sm" required placeholder="Nomor Surat Jalan" required onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <div class="input-group small">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="Doc_1" name="Doc_1" required>
                                    <label class="custom-file-label" for="Doc_1">Upload Surat Jalan</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>


<!-- Detail_penerimaan_1 -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#IdSupplier").on('change', function() {
            var IdProject_FormAdd_PenerimaanMaterial = $('#IdProject_FormAdd_PenerimaanMaterial').val();
            var IdSupplier = $('#IdSupplier').val();

            $("#loaderIcon-penerimaan_1").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanMaterial/Detail_penerimaan_1.php',
                data: 'IdProject_FormAdd_PenerimaanMaterial=' + IdProject_FormAdd_PenerimaanMaterial + '&IdSupplier=' + IdSupplier,
                success: function(data) {

                    $("#Detail_penerimaan_1").html(data);
                    $("#loaderIcon-penerimaan_1").hide();
                }
            });
        });
    });
</script>

<script>
    $('#TglSj').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<style>
    .custom-file-label {
        height: 30px;
    }
</style>