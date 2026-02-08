<div class="card">
    <div class="card-header card-outline card-danger">
        <h3 class="card-title text-sm">Setting</h3>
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
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <?php
                if ($StatusMvbDba == 'c' and in_array('112_y', $ValidasiPost)) {
                    echo '<a data-toggle="modal" data-target="#Form_VoidMvb" onclick="VoidMvb();" class="btn btn-xs col-sm-6 btn-default form-group"><i class="fa-solid fa-square-check text-success"></i> Void Transaction</a>';
                } else {
                    echo '<a class="btn btn-xs col-sm-6 btn-default disabled form-group"><i class="fa-solid fa-square-check text-danger"></i> Void Transaction</a>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- void transaski -->
<script>
    function VoidMvb() {
        $("#PesanError_VoidMvb, #BtnReset_VoidMvb, #Loading_VoidMvb").hide();
        $("#ModalTitle_VoidMvb").html("Void Manual Bills");
        $('#Form_VoidMvb').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdMvb_Index = $("#IdMvb_Index").val();
        $("#IdMvb_FormVoidMvb").val(IdMvb_Index).attr("readonly", "readonly");

        var TabWindow_Index = $("#TabWindow_Index").val();
        $("#TabWindow_FormVoidMvb").val(TabWindow_Index).attr("readonly", "readonly");


        //content
        var InputByDba_view = $("#InputByDba_view").val();
        $("#InputByDba_FormVoidMvb").val(InputByDba_view).attr("readonly", "readonly");

        var PostByDba_view = $("#PostByDba_view").val();
        $("#PostByDba_FormVoidMvb").val(PostByDba_view).attr("readonly", "readonly");




    }
</script>