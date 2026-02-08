$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
    $('#Form_AddMerek').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddMerek").click(); 
    });

    $("#Btn_AddMerek").click(function () {
        $("#PesanError_AddMerek, #Loading_AddMerek, #BtnReset_AddMerek").hide();
        $("#ModalTitle_AddMerek").html("Add New Merek");
    });

    $("#BtnSave_AddMerek").click(function () {
        var data = new FormData();
        
        data.append('name', $("#NmMsMerek").val());
        data.append('description', $("#KetMsMerek").val());

        $("#Loading_AddMerek").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterMerek/backend.php?action=create',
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
                $("#Loading_AddMerek").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.merekTable) {
                        window.merekTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_AddMerek").modal('hide'); 
                } else {
                    $("#PesanError_AddMerek").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                alert(xhr.responseText); // munculkan alert
            }
        });
    });

    //EDIT
    $('#Form_EditMerek').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditMerek").click(); 
    });

    $("#BtnSave_EditMerek").click(function () {
        var data = new FormData();
        
        data.append('id', $("#IdMsMerekForm").val());
        data.append('status', $("#StatusMsMerekForm").val());
        data.append('name', $("#NmMsMerekForm").val());
        data.append('description', $("#KetMsMerekForm").val());

        $("#Loading_EditMerek").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterMerek/backend.php?action=edit',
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
                $("#Loading_EditMerek").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.merekTable) {
                        window.merekTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_EditMerek").modal('hide'); 
                } else {
                    $("#PesanError_EditMerek").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText);
            }
        });
    });

    //DELETE
    $('#Form_DeleteMerek').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelMerek").click(); 
    });

    $("#BtnSave_DelMerek").click(function () {
        var data = new FormData();

        if($("#CheckDuluDel").is(":checked"))
        data.append('CheckDuluDel', $("#CheckDuluDel").val());
        
        data.append('id', $("#IdMsMerekDelForm").val());
        data.append('name', $("#NmMsMerekDelForm").val());
        data.append('description', $("#KetMsMerekDelForm").val());

        $("#Loading_DelMerek").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterMerek/backend.php?action=delete',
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
                $("#Loading_DelMerek").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.merekTable) {
                        window.merekTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_DeleteMerek").modal('hide'); 
                } else {
                    $("#PesanError_DelMerek").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText);
            }
        });
    }); 

});