$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD USER
        $('#Form_AddUser').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddUser").click();
        });

        $("#Btn_AddUser").click(function () {
            $("#PesanError_AddUser, #Loading_AddUser, #BtnReset_AddUser").hide();
            $("#ModalTitle_AddUser").html("Create New User");
        });

        $("#BtnSave_AddUser").click(function () {
            var data = new FormData();

            data.append('FormAdd_UserId', $("#FormAdd_UserId").val());
            data.append('FormAdd_UserName', $("#FormAdd_UserName").val());
            data.append('FormAdd_UserPassword', $("#FormAdd_UserPassword").val());
            data.append('FormAdd_IdUserLevel', $("#FormAdd_IdUserLevel").val());
            data.append('FormAdd_GenPass', $("#FormAdd_GenPass").val());
            data.append('FormAdd_IdSysUserLoc', $("#FormAdd_IdSysUserLoc").val());
            data.append('FormAdd_IdDivision', $("#FormAdd_IdDivision").val());
            data.append('FormAdd_SignFile', $("#FormAdd_SignFile")[0].files[0]);
            
        
            $("#Loading_AddUser").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterUser/UserLogin/backend.php?action=add',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                dataType: "json",
                beforeSend: function (e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function (response) { 
                    $("#Loading_AddUser").hide();

                    if (response.status == "sukses") { 
                        // Refresh DataTable instead of reloading entire view
                        if (window.userLoginTable) {
                            window.userLoginTable.ajax.reload(null, false); // false = don't reset paging
                        }
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddUser").modal('hide'); 
                    } else {
                        $("#PesanError_AddUser").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });

    //EDIT USER
        $('#Form_EditUser').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditUser").click();
        });
    
        $("#BtnSave_EditUser").click(function () {
            var data = new FormData();
      
            data.append('StatusUser_FormEdit', $("#StatusUser_FormEdit").val());
            data.append('UserIdTable_FormEdit', $("#UserIdTable_FormEdit").val());
            data.append('UserNameTable_FormEdit', $("#UserNameTable_FormEdit").val());
            data.append('FormAdd_UserPassword', $("#FormAdd_UserPassword").val());
            data.append('IdUserLevel_FormEdit', $("#IdUserLevel_FormEdit").val());
            data.append('FormEdit_GenPass', $("#FormEdit_GenPass").val());
            data.append('IdSysUserLoc_FormEdit', $("#IdSysUserLoc_FormEdit").val());
            data.append('IdDivision_FormEdit', $("#IdDivision_FormEdit").val());
            data.append('SignFileDba_FormEdit', $("#SignFileDba_FormEdit").val());

            data.append('FormEdit_SignFile', $("#FormEdit_SignFile")[0].files[0]);
            
        
            $("#Loading_EditUser").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterUser/UserLogin/backend.php?action=edit',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                dataType: "json",
                beforeSend: function (e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function (response) { 
                    $("#Loading_EditUser").hide();

                    if (response.status == "sukses") { 
                        // Refresh DataTable instead of reloading entire view
                        if (window.userLoginTable) {
                            window.userLoginTable.ajax.reload(null, false); // false = don't reset paging
                        }
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_EditUser").modal('hide'); 
                    } else {
                        $("#PesanError_EditUser").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

});