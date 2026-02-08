<div id="Form_AddGroupSw" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddGroupSw"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddGroupSw" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control" id="NmProject_FormAddGroupSw">
                            </div>
                            <div class="col-sm">
                                <select class="form-control" id="IdCriteria_FormAddGroupSw">
                                    <option value="" hidden disabled selected>Filter Criteria</option>
                                    <option value="Divisi">Division</option>
                                    <option value="Duty">Duty</option>
                                </select>
                            </div>

                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <span id="DetailGroup1"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailGroup1" style="display:none" />
                            </div>
                        </div>





                    </div>

                    <input type="text" id="IdProject_FormAddGroupSw" readonly hidden>
                    <input type="text" id="LastIdShift_FormAddGroupSw" readonly hidden>
                    <input type="text" id="TabWindow_FormAddGroupSw" readonly hidden>

                    <button type="reset" id="BtnReset_AddGroupSw"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddGroupSw">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddGroupSw" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddGroupSw" class="btn btn-success btn-xs col-3">Save</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- IdCriteria_FormAddGroupSw -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdCriteria_FormAddGroupSw').change(function() {

            var IdCriteria = $('#IdCriteria_FormAddGroupSw').val();
            var IdProject = $('#IdProject_FormAddGroupSw').val();

            $("#loaderIcon-DetailGroup1").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/PayrollManagement/ShiftAssign/DetailTransaksi/Detail_AddGroupSw.php',
                data: 'd_IdCriteria=' + IdCriteria + '&d_IdProject=' + IdProject,
                success: function(data) {

                    $("#DetailGroup1").html(data);
                    $("#loaderIcon-DetailGroup1").hide();
                }
            });
        });
    });
</script>