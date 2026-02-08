$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
    $('#Form_AddDivision').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddDivision").click(); 
    });

    $("#Btn_AddDivision").click(function () {
        $("#PesanError_AddDivision, #Loading_AddDivision, #BtnReset_AddDivision").hide();
        $("#ModalTitle_AddDivision").html("Add New Division");
    });

    $("#BtnSave_AddDivision").click(function () {
        var data = new FormData();
        
        data.append('name', $("#NmDivision").val());

        $("#Loading_AddDivision").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterUser/MasterDivision/backend.php?action=add',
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
                $("#Loading_AddDivision").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.divisionTable) {
                        window.divisionTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_AddDivision").modal('hide'); 
                } else {
                    $("#PesanError_AddDivision").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText);
            }
        });
    });

    //EDIT
    $('#Form_EditDivision').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditDivision").click(); 
    });

    $("#BtnSave_EditDivision").click(function () {
        var data = new FormData();
        
        data.append('id', $("#IdDivisionForm").val());
        data.append('status', $("#StatusDivisionForm").val());
        data.append('name', $("#NmDivisionForm").val());

        $("#Loading_EditDivision").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterUser/MasterDivision/backend.php?action=edit',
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
                $("#Loading_EditDivision").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.divisionTable) {
                        window.divisionTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_EditDivision").modal('hide'); 
                } else {
                    $("#PesanError_EditDivision").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText);
            }
        });
    });

    //DELETE
    $('#Form_DeleteDivision').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelDivision").click(); 
    });

    $("#BtnSave_DelDivision").click(function () {
        var data = new FormData();

        if($("#CheckDuluDel").is(":checked"))
        data.append('CheckDuluDel', $("#CheckDuluDel").val());
        
        data.append('id', $("#IdDivisionDelForm").val());
        data.append('name', $("#NmDivisionDelForm").val());

        $("#Loading_DelDivision").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterUser/MasterDivision/backend.php?action=delete',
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
                $("#Loading_DelDivision").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.divisionTable) {
                        window.divisionTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_DeleteDivision").modal('hide'); 
                } else {
                    $("#PesanError_DelDivision").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText);
            }
        });
    }); 

});

