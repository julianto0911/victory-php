<div id="Form_EditUser" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditUser"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditUser" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                        <select class="form-control form-control-sm"  id="StatusUser_FormEdit" required>  
                                            <option value=""  disabled>Status</option>
                                            <option value="y">Active</option>
                                            <option value="n">Passive</option>  
                                        </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">User Id</label>
                                    <input type="text" class="form-control form-control-sm" id='UserIdTable_FormEdit' placeholder="Max 10 Character" max="10">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Name</label>
                                    <input type="text" class="form-control form-control-sm" id='UserNameTable_FormEdit' placeholder="User Full Name">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Privilege</label>
                                    <select class="form-control form-control-sm"  id="IdUserLevel_FormEdit" required> 
                                        <option value="" disabled>Privilege</option>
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
                                    <select class="form-control form-control-sm"  id="IdSysUserLoc_FormEdit" required> 
                                        <option value="" disabled>Pilih Cabang</option>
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
                                    <select class="form-control form-control-sm"  id="IdDivision_FormEdit"> 
                                        <option value="">Select Division (Optional)</option>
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
                                    <label class="text-muted small">Change Password ? </label>
                                    <select class="form-control form-control-sm"  id="FormEdit_GenPass" required> 
                                        <option value="n" selected >Tidak Diganti</option>
                                        <option value="y">New Password</option> 
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Default Password</label>
                                    <div id="Detail_Form_EditUser" class="small text-warning align-middle"><i class="fa-solid fa-arrow-left"></i> Jangan dirubah jika tidak ingin ganti pass</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                <label class="text-muted small">Signature</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="FormEdit_SignFile">
                                            <label class="custom-file-label small" for="FormEdit_SignFile">Diganti jika ingin dirubah</label>
                                            
                                        </div>
                                        
                                    </div>
                                    <quote class="text-warning small">* hanya diganti jika ingin merubah file tandatangan</quote>
                                </div>
                            </div>
                        </div>
             
                    </div>

                    <input type="text" id="SignFileDba_FormEdit" hidden>

                    <button type="reset" id="BtnReset_EditUser"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditUser" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_EditUser" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditUser" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Detail_Form_EditUser -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#FormEdit_GenPass').change(function() {

                var FormEdit_GenPass = $('#FormEdit_GenPass').val();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/MasterData/MasterUser/UserLogin/Detail_Form_AddUser.php',
                    data: 'FormAdd_GenPass=' + FormEdit_GenPass,
                    success: function(data) {

                        $("#Detail_Form_EditUser").html(data);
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
