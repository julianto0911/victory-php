<div class="row">
    <div class="col-sm">
        <div class="row">
            <div class="col-sm">
                <blockquote class='bg-dark quote-secondary'>
                    <dl class="row">
                        <dt class="col-sm-4 text-bold"><?php echo $StatusEmployee_GlobalKata; ?></dt>
                        <dd class="col-sm-8 text-bold"> &nbsp;</dd>
                        <dt class="col-sm-4 text-muted">ID Employee</dt>
                        <dd class="col-sm-8 text-bold"><?php echo $IdEmployee; ?></dd>
                        <dt class="col-sm-4 text-muted">Employee Name</dt>
                        <dd class="col-sm-8 text-bold"><?php echo $NmEmployee_Global; ?></dd>
                    </dl>
                </blockquote>
            </div>

            <!--
            <div class="col-sm-2">
                <a data-toggle="modal" data-target="#Form_AddDoc" onclick="AddDoc();" class="btn btn-info btn-solid btn-xs col-12"> Add New Document</a>
            </div>
            -->
        </div>


        <div class="card-body">
            <div class="row">
                <a href="Pages/Payroll/PayrollPerProject/SelfRegistration/CoverLetter?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdEmployee); ?>" target="_blank" style="color: inherit; text-decoration: none;">
                    <h5><i class="fa-solid fa-file-zipper text-info"></i> Job Application Letter</h5>
                </a>
            </div>
        </div>





    </div>
</div>

<!-- add new document -->
<script>
    function AddDoc() {
        $("#PesanError_AddDoc, #BtnReset_AddDoc, #Loading_AddDoc").hide();
        $("#ModalTitle_AddDoc").html("Add Document");
        $('#Form_AddDoc').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormAddDoc").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmployee_FormAddDoc").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmployee_FormAddDoc").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");
    }
</script>

<!-- delete new document -->
<script>
    function DelDoc(NoDoc) {
        $("#PesanError_DelDoc, #BtnReset_DelDoc, #Loading_DelDoc").hide();
        $("#ModalTitle_DelDoc").html("Delete Document");
        $('#Form_DelDoc').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormDelDoc").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmployee_FormDelDoc").val(IdEmployee_DetailGlobal).attr("readonly", "readonly");

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmployee_FormDelDoc").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");

        var IdTrUpload_view = $("#IdTrUpload_view-" + NoDoc).val();
        $("#IdTrUpload_FormDelDoc").val(IdTrUpload_view).attr("readonly", "readonly");

        var NmMsDoc_view = $("#NmMsDoc_view-" + NoDoc).val();
        $("#NmMsDoc_FormDelDoc").val(NmMsDoc_view).attr("readonly", "readonly");

        var FileLokasi_view = $("#FileLokasi_view-" + NoDoc).val();
        $("#FileLokasi_FormDelDoc").val(FileLokasi_view).attr("readonly", "readonly");

        var NmFile_view = $("#NmFile_view-" + NoDoc).val();
        $("#NmFile_FormDelDoc").val(NmFile_view).attr("readonly", "readonly");



    }
</script>