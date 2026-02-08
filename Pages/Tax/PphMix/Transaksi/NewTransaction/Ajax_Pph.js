$(document).ready(function () {

    $("#pesan-sukses").hide();

    //SUBMIT TO FINANCE
    $('#Form_SubmitToFinance').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_SubmitToFinance").click(); 
    });

    $("#BtnSave_SubmitToFinance").click(function () {
        var form_data = new FormData();

        //url form no cache
        var url = "Pages/Tax/PphMix/Transaksi/NewTransaction/Save_AddSubmitToFinance.php?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTaxPphHd', $("#IdTaxPphHd_FormAdd").val());
            
        //content
        form_data.append('a_TotalPajak', $("#TotalPajak_FormAdd").val());
        form_data.append('a_IdBilling', $("#IdBilling_FormAdd").val());
        form_data.append('a_FotoIdBilling', $("#FotoIdBilling")[0].files[0]);

        $("#Loading_SubmitToFinance").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_SubmitToFinance").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_SubmitToFinance").modal('hide'); 
                } else {
                    $("#PesanError_SubmitToFinance").html(response.pesan).show();
                    $("#Loading_SubmitToFinance").hide();
                }
            }
        });
    });

    //asdadadasdas
    $('#Form_AddBupot').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddBupot").click(); 
    });

    $("#BtnSave_AddBupot").click(function () {
        var form_data = new FormData();

        //url form no cache
        var url = "Pages/Tax/PphMix/Transaksi/NewTransaction/Save_AddBupot.php?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTaxPphHd', $("#IdTaxPphHd_FormAddBupot").val());
            
        //content
        form_data.append('a_IdTax', $("#IdTax_FormAddBupot").val());
        form_data.append('a_NoBupot', $("#NoBupot_FormAddBupot").val());
        form_data.append('a_FotoBupot', $("#FotoBupot_FormAddBupot")[0].files[0]);

        $("#Loading_AddBupot").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddBupot").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_AddBupot").modal('hide'); 
                } else {
                    $("#PesanError_AddBupot").html(response.pesan).show();
                    $("#Loading_AddBupot").hide();
                }
            }
        });
    });







});