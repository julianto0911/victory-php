<div id="Form_AddCoaProject" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-center">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddCoaProject"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddCoaProject" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class = 'text-muted small'>COA Header</label>
                                    <select class="form-control form-control-sm" id="KdMsCoaProjectHd" required>
                                        <option value="" selected disabled>choose</option>
                                            <?php
                                                foreach($coaMaster as $item){
                                                    $KdMsCoaProjectHd = $item['code'];
                                                    $NmMsCoaProjectHd = $item['name'];

                                                    echo "<option value=".$KdMsCoaProjectHd.">".$KdMsCoaProjectHd.' . '.ucwords(strtolower($NmMsCoaProjectHd))."</option>";
                                                }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class='col-sm'>
                                <div class="form-group">
                                    <label  class = 'text-muted small'>COA Detail Number</label>
                                    <input type="text" class="form-control form-control-sm" id="KdMsCoaProjectDt" required placeholder="Max 4 digit" maxlength='4' pattern="\d*">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class = 'text-muted small'>COA Detail Name</label>
                                    <input type="text" class="form-control form-control-sm" id="NmMsCoaProjectDt" required placeholder="">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class = 'text-muted small'>Desctiptions</label>
                                    <textarea class="form-control form-control-sm" rows="5" placeholder="Optional" required id="KetMsCoaProjectDt" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>


                    </div>

                    <button type="reset" id="BtnReset_AddCoaProject"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddCoaProject" class="col-sm-5">
                            <b class = 'small'>Processing ..</b>
                        </div>

                        <button type="button" id="BtnClose_AddCoaProject" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddCoaProject" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
