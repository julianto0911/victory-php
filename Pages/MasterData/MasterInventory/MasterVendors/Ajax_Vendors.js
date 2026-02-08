$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
    $('#Form_AddVendors').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddVendors").click(); 
    });

    $("#Btn_AddVendors").click(function () {
        $("#PesanError_AddVendors, #Loading_AddVendors, #BtnReset_AddVendors").hide();
        $("#ModalTitle_AddVendors").html("Add New Vendor");
    });

    $("#BtnSave_AddVendors").click(function () {
        var data = new FormData();
        
        data.append('NmVendor', $("#NmVendor").val());
        data.append('AlmtVendor', $("#AlmtVendor").val());
        data.append('NmCity', $("#NmCity").val());
        data.append('NmCountry', $("#NmCountry").val());
        data.append('NoTelp', $("#NoTelp").val());
        data.append('NmPic', $("#NmPic").val());
        data.append('NoFax', $("#NoFax").val());
        data.append('NoPic', $("#NoPic").val());
        data.append('EmailVendor', $("#EmailVendor").val());
        data.append('WebVendor', $("#WebVendor").val());
        data.append('TaxId', $("#TaxId").val());
        data.append('TaxNo', $("#TaxNo").val());
        data.append('KetVendor', $("#KetVendor").val());

        $("#Loading_AddVendors").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterVendors/backend.php?action=add',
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
                $("#Loading_AddVendors").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.vendorTable) {
                        window.vendorTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_AddVendors").modal('hide'); 
                } else {
                    $("#PesanError_AddVendors").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                alert(xhr.responseText); // munculkan alert
            }
        });
    });

    //EDIT
    $('#Form_EditVendor').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditVendor").click(); 
    });

    $("#BtnSave_EditVendor").click(function () {
        var data = new FormData();
        
        data.append('IdSupplier_FormEdit', $("#IdSupplier_FormEdit").val());
        data.append('StatusSupplier_FormEdit', $("#StatusSupplier_FormEdit").val());
        data.append('NmSupplier_FormEdit', $("#NmSupplier_FormEdit").val());
        data.append('AlmtSupplier_FormEdit', $("#AlmtSupplier_FormEdit").val());
        data.append('NmCity_FormEdit', $("#NmCity_FormEdit").val());
        data.append('NmCountry_FormEdit', $("#NmCountry_FormEdit").val());
        data.append('OfficeTelp_FormEdit', $("#OfficeTelp_FormEdit").val());
        data.append('Pic_FormEdit', $("#Pic_FormEdit").val());
        data.append('FaxNo_FormEdit', $("#FaxNo_FormEdit").val());
        data.append('PicContact_FormEdit', $("#PicContact_FormEdit").val());
        data.append('EmailVendor_FormEdit', $("#EmailVendor_FormEdit").val());
        data.append('Website_FormEdit', $("#Website_FormEdit").val());
        data.append('TaxId_FormEdit', $("#TaxId_FormEdit").val());
        data.append('Npwp_FormEdit', $("#Npwp_FormEdit").val());
        data.append('KetVendor_FormEdit', $("#KetVendor_FormEdit").val());

        $("#Loading_EditVendor").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterVendors/backend.php?action=edit',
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
                $("#Loading_EditVendor").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.vendorTable) {
                        window.vendorTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_EditVendor").modal('hide'); 
                } else {
                    $("#PesanError_EditVendor").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                alert(xhr.responseText); // munculkan alert
            }
        });
    });

    //DELETE
    $('#Form_DeleteVendor').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelVendor").click(); 
    });

    $("#BtnSave_DelVendor").click(function () {
        var data = new FormData();

        if($("#CheckDuluDel").is(":checked"))
        data.append('CheckDuluDel', $("#CheckDuluDel").val());
        
        data.append('id', $("#IdSupplier_DelForm").val());
        data.append('name', $("#NmSupplier_DelForm").val());

        $("#Loading_DelVendor").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterVendors/backend.php?action=delete',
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
                $("#Loading_DelVendor").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.vendorTable) {
                        window.vendorTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_DeleteVendor").modal('hide'); 
                } else {
                    $("#PesanError_DelVendor").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText);
            }
        });
    }); 

    //DOCUMENT - Add
    $('#Form_AddDoc').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddDoc").click(); 
    });

    $("#BtnSave_AddDoc").click(function () {
        var data = new FormData();

        //default
        data.append('IdPoHd_FormAddDoc', $("#IdPoHd_FormAddDoc").val());
        data.append('a_NmSupplier', $("#NmSupplier_FormAddDoc").val());
        
        //content
        data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
        data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);

        data.append('a_KetUpload', $("#KetUpload_FormAddDoc").val());

        $("#Loading_AddDoc").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterVendors/backend.php?action=add_doc',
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
                $("#Loading_AddDoc").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.vendorTable) {
                        window.vendorTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_AddDoc").modal('hide'); 
                } else {
                    $("#PesanError_AddDoc").html(response.pesan).show();
                    $("#Loading_AddDoc").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

    //DOCUMENT - Delete
    $('#Form_DelDoc').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelDoc").click(); 
    });

    $("#BtnSave_DelDoc").click(function () {
        var data = new FormData();

        //default
        data.append('a_NmSupplier', $("#NmSupplier_FormDelDoc").val());
        data.append('a_IdTrUpload', $("#IdTrUpload_FormDelDoc").val());
        
        data.append('FileLokasi_FormDelDoc', $("#FileLokasi_FormDelDoc").val());
        data.append('NmFile_FormDelDoc', $("#NmFile_FormDelDoc").val());

        $("#Loading_DelDoc").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/MasterInventory/MasterVendors/backend.php?action=del_doc',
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
                $("#Loading_DelDoc").hide();

                if (response.status == "sukses") { 
                    // Refresh DataTable instead of reloading entire view
                    if (window.vendorTable) {
                        window.vendorTable.ajax.reload(null, false); // false = don't reset paging
                    }
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_DelDoc").modal('hide'); 
                } else {
                    $("#PesanError_DelDoc").html(response.pesan).show();
                    $("#Loading_DelDoc").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

});
