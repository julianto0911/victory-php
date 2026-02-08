$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
    $('#Form_AddBarang').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddBarang").click(); 
    });

    $("#Btn_AddBarang").click(function () {
        $("#PesanError_AddBarang, #Loading_AddBarang, #BtnReset_AddBarang").hide();
        $("#ModalTitle_AddBarang").html("Add New Product");
    });

    $("#BtnSave_AddBarang").click(function () {
        var data = new FormData();
        
        data.append('NmBarang', $("#NmBarang").val());
        data.append('IdMsMerek', $("#IdMsMerek").val());
        data.append('KdMsCoaProjectDt', $("#KdMsCoaProjectDt").val());
        data.append('KetMsBarang', $("#KetMsBarang").val());
        data.append('IdMsItemSat', $("#IdMsItemSat").val());

        $("#Loading_AddBarang").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterBarang/backend.php?action=add',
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
                $("#Loading_AddBarang").hide();

                if (response.status == "sukses") { 
                    // Reload DataTables to show new data
                    if (window.barangTable) {
                        window.barangTable.ajax.reload(null, false);
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_AddBarang").modal('hide'); 
                } else {
                    $("#PesanError_AddBarang").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#Loading_AddBarang").hide();
                alert("Error: " + (xhr.responseText || thrownError));
            }
        });
    });

    //EDIT
    $('#Form_EditBarang').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditMsBarang").click(); 
    });

    $("#BtnSave_EditBarang").click(function () {
        var data = new FormData();
        
        data.append('IdBarangForm', $("#IdBarangForm").val());
        data.append('NmBarangForm', $("#NmBarangForm").val());
        data.append('IdMsItemSatForm', $("#IdMsItemSatForm").val());
        data.append('KdMsCoaProjectDtForm', $("#KdMsCoaProjectDtForm").val());
        data.append('KetBarangForm', $("#KetBarangForm").val());
        data.append('StatusBarangForm', $("#StatusBarangForm").val());

        $("#Loading_EditBarang").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterBarang/backend.php?action=edit',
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
                $("#Loading_EditBarang").hide();

                if (response.status == "sukses") { 
                    // Reload DataTables to show updated data
                    if (window.barangTable) {
                        window.barangTable.ajax.reload(null, false);
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_EditBarang").modal('hide'); 
                } else {
                    $("#PesanError_EditBarang").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#Loading_EditBarang").hide();
                alert("Error: " + (xhr.responseText || thrownError));
            }
        });
    });
    
    //DELETE
    $('#Form_DelBarang').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelBarang").click(); 
    });

    $("#BtnSave_DelBarang").click(function () {
        var data = new FormData();
        
        data.append('IdBarangFormDel', $("#IdBarangFormDel").val());
        data.append('NmBarangFormDel', $("#NmBarangFormDel").val());
        data.append('IdMsItemSatFormDel', $("#IdMsItemSatFormDel").val());
        data.append('KdMsCoaProjectDtFormDel', $("#KdMsCoaProjectDtFormDel").val());
        data.append('KetBarangFormDel', $("#KetBarangFormDel").val());
        data.append('StatusBarangFormDel', $("#StatusBarangFormDel").val());
        data.append('BtnSave_DelBarang', '1');

        $("#Loading_DelBarang").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterBarang/backend.php?action=delete',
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
                $("#Loading_DelBarang").hide();

                if (response && response.status == "sukses") { 
                    // Reload DataTables to show updated data
                    if (window.barangTable) {
                        window.barangTable.ajax.reload(null, false);
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_DelBarang").modal('hide'); 
                } else {
                    // Show error message
                    var errorMsg = (response && response.pesan) ? response.pesan : 'Transaksi gagal, silahkan refresh browser dan ulangi kembali';
                    $("#PesanError_DelBarang").html(errorMsg).show().fadeIn();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#Loading_DelBarang").hide();
                
                // Try to parse error response
                var errorMsg = 'Transaksi gagal, silahkan refresh browser dan ulangi kembali';
                try {
                    if (xhr.responseText) {
                        var errorResponse = JSON.parse(xhr.responseText);
                        if (errorResponse && errorResponse.pesan) {
                            errorMsg = errorResponse.pesan;
                        } else if (errorResponse && errorResponse.message) {
                            errorMsg = errorResponse.message;
                        }
                    }
                } catch (e) {
                    // If parsing fails, use default message
                }
                
                $("#PesanError_DelBarang").html('<i class="icon fas fa-exclamation-triangle"></i> ' + errorMsg).show().fadeIn();
            }
        });
    });




        







});