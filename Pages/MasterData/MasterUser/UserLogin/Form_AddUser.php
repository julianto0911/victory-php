<div id="Form_AddUser" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddUser"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddUser" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">User Id</label>
                                    <input type="text" class="form-control form-control-sm" id='FormAdd_UserId' placeholder="Max 10 Character" maxlength='10'>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Name</label>
                                    <input type="text" class="form-control form-control-sm" id='FormAdd_UserName' placeholder="User Full Name">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Privilege</label>
                                    <select class="form-control form-control-sm"  id="FormAdd_IdUserLevel" required> 
                                        <option value="" selected disabled>Privilege</option>
                                        <?php    
                                            foreach($user_levels as $level){
                                                echo "<option value=" . $level['id_user_level'] . ">" .$level['nm_user_level']. "</option>";
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Branch</label>
                                    <select class="form-control form-control-sm"  id="FormAdd_IdSysUserLoc" required> 
                                        <option value="" selected disabled>Pilih Cabang</option>
                                        <?php
                                            foreach($user_locations as $location){
                                                echo "<option value=" . $location['id_sys_user_loc'] . ">" .$location['nm_sys_user_loc']. "</option>";
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Division</label>
                                    <select class="form-control form-control-sm"  id="FormAdd_IdDivision"> 
                                        <option value="" selected>Select Division (Optional)</option>
                                        <?php
                                            foreach($user_divisions as $division){
                                                if(isset($division['status']) && $division['status'] == 'y'){
                                                    echo "<option value=" . $division['id'] . ">" . htmlspecialchars($division['name']) . "</option>";
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Password</label>
                                    <select class="form-control form-control-sm"  id="FormAdd_GenPass" required> 
                                        <option value="" hidden selected disabled>Generate Password</option>
                                        <option value="y">Generate Now</option> 
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Default Password</label>
                                    <div id="Detail_Form_AddUser"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                <label class="text-muted small">Signature</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="FormAdd_SignFile">
                                            <label class="custom-file-label small" for="FormAdd_SignFile">Upload signature templates</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
             
                    </div>

                    <button type="reset" id="BtnReset_AddUser"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddUser" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddUser" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddUser" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Detail_Form_AddUser -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#FormAdd_GenPass').change(function() {

                var FormAdd_GenPass = $('#FormAdd_GenPass').val();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/MasterData/MasterUser/UserLogin/Detail_Form_AddUser.php',
                    data: 'FormAdd_GenPass=' + FormAdd_GenPass,
                    success: function(data) {

                        $("#Detail_Form_AddUser").html(data);
                    }
                });
            });
        });
    </script>

<!-- file input size -->
    <style>
        .custom-file-label {
        height: 30px;
        }
    </style>
