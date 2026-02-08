<div class="row">
    <div class="col-sm">
        <div class="card card-danger card-outline">
            <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                    <h3 class="card-title text-sm"><i class="fa-solid fa-gears"></i> Setting</h3>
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
                        if (in_array('135_y', $ValidasiInput) and $StatusSpkAlatMainHd != 'r' and $StatusSpkAlatMainHd != 'v') {
                            echo '<a class="btn btn-app" data-toggle="modal" data-target="#Form_CancelPo" onclick="CancelPo();">
                                    <i class="fas fa-trash"></i> Cancel
                                    </a>
                                ';
                        } else {
                            echo '<a class="btn btn-app disabled" data-toggle="modal">
                                <i class="fas fa-trash"></i> Cancel
                                </a>';
                        }
                        ?>
                    </div>
                </div>



            </div>
        </div>
    </div>
</div>

<!-- cancel PO -->
<script>
    function CancelPo() {
        $("#PesanError_CancelPo, #BtnReset_CancelPo, #Loading_CancelPo").hide();
        $("#ModalTitle_CancelPo").html("Cancel Release Purchase Order");
        $('#Form_CancelPo').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdPoHd_FormCancelPo").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormCancelPo").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
        $("#IdDivPengirim_FormCancelPo").val(IdDiv_Pengirim_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormCancelPo").val(AsalTransaksi_view).attr("readonly", "readonly");
    }
</script>