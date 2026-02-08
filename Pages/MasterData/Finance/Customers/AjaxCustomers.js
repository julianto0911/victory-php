$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add
    $('#Form_Add').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Add").click(); 
    });

    $("#BtnAdd").click(function () {
        $("#PesanError_Add, #Loading_Add, #BtnReset_Add").hide();
        $("#ModalTitle_Add").html("Add New Customer");
        $('#Form_Add').modal({
            backdrop: 'static',
            keyboard: false
        });
    });

    $("#BtnSave_Add").click(function () {
        var data = new FormData();

        data.append('a_RadioCom', $("#RadioCom:checked").val());
        data.append('a_RadioInd', $("#RadioInd:checked").val());

        data.append('a_NmCustomer', $("#NmCustomer_FormAdd").val());
        data.append('a_NmGelar', $("#NmGelar_FormAdd").val());
        data.append('a_AlmtCust', $("#AlmtCust_FormAdd").val());
        data.append('a_TelpCust', $("#TelpCust_FormAdd").val());
        data.append('a_EmailCust', $("#EmailCust_FormAdd").val());

        
        data.append('a_TypeTaxId', $("#TypeTaxId_FormAdd").val());
        data.append('a_Npwp', $("#Npwp_FormAdd").val());

        $("#Loading_Add").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/Finance/Customers/backend.php?action=add',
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
                $("#Loading_Add").hide();

                if (response.status == "sukses") { 
                    // Reload DataTable
                    $('#TableCustId').DataTable().ajax.reload(null, false);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Add").modal('hide'); 
                } else {
                    $("#PesanError_Add").html(response.pesan).show();
                    $("#Loading_Add").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#Loading_Add").hide();
                $("#PesanError_Add").html('<i class="icon fas fa-exclamation-triangle"></i> Error: ' + thrownError).show();
            }
        });
    });


    //edit
    $('#Form_Edit').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Edit").click(); 
    });

    $("#BtnSave_Edit").click(function () {
        var data = new FormData();

        data.append('a_RadioCom', $("#RadioCom_FormEdit:checked").val());
        data.append('a_RadioInd', $("#RadioInd_FormEdit:checked").val());

        data.append('a_NmCustomer', $("#NmCustomer_FormEdit").val());
        data.append('a_NmGelar', $("#NmGelar_FormEdit").val());
        data.append('a_AlmtCust', $("#AlmtCust_FormEdit").val());
        data.append('a_TelpCust', $("#TelpCust_FormEdit").val());
        data.append('a_EmailCust', $("#EmailCust_FormEdit").val());

        data.append('a_TypeTaxId', $("#TypeTaxId_FormEdit").val());
        data.append('a_Npwp', $("#Npwp_FormEdit").val());

        data.append('a_IdCustomer', $("#IdCustomer_FormEdit").val());
        data.append('a_StatusCust', $("#StatusCust_FormEdit").val());


        $("#Loading_Edit").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/Finance/Customers/backend.php?action=edit',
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
                $("#Loading_Edit").hide();

                if (response.status == "sukses") { 
                    // Reload DataTable
                    $('#TableCustId').DataTable().ajax.reload(null, false);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Edit").modal('hide'); 
                } else {
                    $("#PesanError_Edit").html(response.pesan).show();
                    $("#Loading_Edit").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#Loading_Edit").hide();
                $("#PesanError_Edit").html('<i class="icon fas fa-exclamation-triangle"></i> Error: ' + thrownError).show();
            }
        });
    });


    //delete
    $('#Form_Del').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Del").click(); 
    });

    $("#BtnSave_Del").click(function () {
        var data = new FormData();

        data.append('a_NmCustomer', $("#NmCustomer_FormDel").val());
        data.append('a_IdCustomer', $("#IdCustomer_FormDel").val());


        $("#Loading_Del").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/MasterData/Finance/Customers/backend.php?action=delete',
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
                $("#Loading_Del").hide();

                if (response.status == "sukses") { 
                    // Reload DataTable
                    $('#TableCustId').DataTable().ajax.reload(null, false);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Del").modal('hide'); 
                } else {
                    $("#PesanError_Del").html(response.pesan).show();
                    $("#Loading_Del").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                $("#Loading_Del").hide();
                $("#PesanError_Del").html('<i class="icon fas fa-exclamation-triangle"></i> Error: ' + thrownError).show();
            }
        });
    });

});
