$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
    $('#Form_AddTukang').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddTukang").click(); 
    });

    $("#Btn_AddTukang").click(function () {
        $("#PesanError_AddTukang, #Loading_AddTukang, #BtnReset_AddTukang").hide();
        $("#ModalTitle_AddTukang").html("Add New Tukang");
    });

    $("#BtnSave_AddTukang").click(function () {
        var data = new FormData();
        
        data.append('NmMandor', $("#NmMandor").val());
        data.append('JenisIdPengenal', $("#JenisIdPengenal").val());
        data.append('NoIdPengenal', $("#NoIdPengenal").val());
        data.append('AlmtMandor', $("#AlmtMandor").val());
        data.append('NoHpMandor', $("#NoHpMandor").val());
        data.append('NoKontakCadangan', $("#NoKontakCadangan").val());

        data.append('IdTukangHd', $("#IdTukangHd").val());
        data.append('NpwpMandor', $("#NpwpMandor").val());
        data.append('KetMandor', $("#KetMandor").val());

        //foto
        data.append('FotoIdMandor', $("#FotoIdMandor")[0].files[0]);
        data.append('FotoDiriMandor', $("#FotoDiriMandor")[0].files[0]);
        data.append('FotoNpwp', $("#FotoNpwp")[0].files[0]);

        $("#Loading_AddTukang").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/Project/Upah/MasterTukang/backend.php?action=add',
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
                $("#Loading_AddTukang").hide();

                if (response.status == "sukses") { 
                    // Reload DataTables to show new data
                    if (window.tukangTable) {
                        window.tukangTable.ajax.reload(null, false);
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_AddTukang").modal('hide'); 
                } else {
                    $("#PesanError_AddTukang").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#Loading_AddTukang").hide();
                alert("Error: " + (xhr.responseText || thrownError));
            }
        });
    });

    //EDIT
    $('#Form_EditTukang').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditTukang").click(); 
    });

    $("#BtnSave_EditTukang").click(function () {
        var data = new FormData();
        
        data.append('IdMandor_FormEdit', $("#IdMandor_FormEdit").val());
        data.append('NmMandor_FormEdit', $("#NmMandor_FormEdit").val());
        data.append('JenisIdPengenal_FormEdit', $("#JenisIdPengenal_FormEdit").val());
        data.append('NoIdPengenal_FormEdit', $("#NoIdPengenal_FormEdit").val());
        data.append('AlmtMandor_FormEdit', $("#AlmtMandor_FormEdit").val());
        data.append('NoHpMandor_FormEdit', $("#NoHpMandor_FormEdit").val());
        data.append('NoKontakCadangan_FormEdit', $("#NoKontakCadangan_FormEdit").val());
        
        data.append('StatusMandor_FormEdit', $("#StatusMandor_FormEdit").val());
        data.append('IdTukangHd_FormEdit', $("#IdTukangHd_FormEdit").val());
        data.append('NpwpMandor_FormEdit', $("#NpwpMandor_FormEdit").val());
        data.append('KetMandor_FormEdit', $("#KetMandor_FormEdit").val());

        //foto
        data.append('FotoIdMandor_FormEdit', $("#FotoIdMandor_FormEdit")[0].files[0]);
        data.append('FotoDiriMandor_FormEdit', $("#FotoDiriMandor_FormEdit")[0].files[0]);
        data.append('FotoNpwp_FormEdit', $("#FotoNpwp_FormEdit")[0].files[0]);

        $("#Loading_EditTukang").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/Project/Upah/MasterTukang/backend.php?action=edit',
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
                $("#Loading_EditTukang").hide();

                if (response.status == "sukses") { 
                    // Reload DataTables to show updated data
                    if (window.tukangTable) {
                        window.tukangTable.ajax.reload(null, false);
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_EditTukang").modal('hide'); 
                } else {
                    $("#PesanError_EditTukang").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#Loading_EditTukang").hide();
                alert("Error: " + (xhr.responseText || thrownError));
            }
        });
    });
    
    //DELETE
    $('#Form_DelTukang').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelTukang").click(); 
    });

    $("#BtnSave_DelTukang").click(function () {
        var data = new FormData();
        
        data.append('IdMandor_FormDel', $("#IdMandor_FormDel").val());
        data.append('NmMandor_FormDel', $("#NmMandor_FormDel").val());
        data.append('JenisIdPengenal_FormDel', $("#JenisIdPengenal_FormDel").val());
        data.append('NoIdPengenal_FormDel', $("#NoIdPengenal_FormDel").val());
        data.append('AlmtMandor_FormDel', $("#AlmtMandor_FormDel").val());
        data.append('NoHpMandor_FormDel', $("#NoHpMandor_FormDel").val());
        data.append('IdTukangHd_FormDel', $("#IdTukangHd_FormDel").val());
        data.append('NpwpMandor_FormDel', $("#NpwpMandor_FormDel").val());
        data.append('KetMandor_FormDel', $("#KetMandor_FormDel").val());
        data.append('StatusMandor_FormDel', $("#StatusMandor_FormDel").val());
        data.append('BtnSave_DelTukang', '1');

        $("#Loading_DelTukang").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/Project/Upah/MasterTukang/backend.php?action=delete',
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
                $("#Loading_DelTukang").hide();

                if (response && response.status == "sukses") { 
                    // Reload DataTables to show updated data
                    if (window.tukangTable) {
                        window.tukangTable.ajax.reload(null, false);
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_DelTukang").modal('hide'); 
                } else {
                    // Show error message
                    var errorMsg = (response && response.pesan) ? response.pesan : 'Transaksi gagal, silahkan refresh browser dan ulangi kembali';
                    $("#PesanError_DelTukang").html(errorMsg).show().fadeIn();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#Loading_DelTukang").hide();
                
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
                
                $("#PesanError_DelTukang").html('<i class="icon fas fa-exclamation-triangle"></i> ' + errorMsg).show().fadeIn();
            }
        });
    });

});
