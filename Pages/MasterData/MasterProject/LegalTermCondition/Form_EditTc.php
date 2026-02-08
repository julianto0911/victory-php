<div id="Form_EditTc" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditTc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditTc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">ID</label>
                                    <input type="number" class="form-control form-control-sm" id="IdTermCondDt_FormEdit">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                    <select class="form-control form-control-sm"  id="StatusTermCondDt_FormEdit" required>  
                                        <option value="" selected disabled>Jenis Identitas</option>
                                        <option value="y">Active</option>
                                        <option value="n">Passive</option>  
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Type Of Document</label>
                                    <select class="form-control form-control-sm select2"  id="IdMsDoc_FormEdit" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                foreach($types as $type){
                                                    $IdMsDoc = $type['id'];
                                                    $NmMsDoc = $type['name'];
                                                    echo "<option value=" . $IdMsDoc . ">" .$NmMsDoc. "</option>";
                                                }
                                            ?>
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Detail Term and Conditions</label>
                                    <textarea class="summernote" id="NmTermCondDt_FormEdit"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_EditTc"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditTc" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_EditTc" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditTc" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- summmerote properties -->
    <script type="text/javascript">
        $(function() {
            $('.summernote').summernote({
                height: 150,
                spellCheck: false,
                toolbar: [
                    // [groupName, [list of button]]
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']]
                ]
            });
        });
    </script>
