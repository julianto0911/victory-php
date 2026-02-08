$(document).ready(function () {

    $("#pesan-sukses").hide();

    //NEW OUTFLOW    
    $('#Form_NewOutflowOption').on('hidden.bs.modal', function (e) { 
        $("#BtnClose_NewOutflowOption").click(); 
    });
    
    $("#BttnOptionOutflow").click(function () {
        $("#PesanError_NewOutflowOption, #Loading_NewOutflowOption, #BtnReset_NewOutflowOption").hide();
        $("#ModalTitle_NewOutflowOption").html("Select outflow type");
        $('#Form_NewOutflowOption').modal({
            backdrop: 'static',
            keyboard: false
        });
    });


    $("#BtnSave_NewOutflowOption").click(function () {
        var form_data = new FormData();

        //content
        if($("#FromVb").is(":checked"))
            form_data.append('FromVb', $("#FromVb").val());

        if($("#FromExp").is(":checked"))
            form_data.append('FromExp', $("#FromExp").val());

        if($("#FromInt").is(":checked"))
            form_data.append('FromInt', $("#FromInt").val());

        


        $("#Loading_NewOutflowOption").show();

        $.ajax({

            url: 'Pages/Finance/CashBank/Outflow/Save_NewOutflowOption.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'POST',
            success: function (response) { 
                $("#Loading_NewOutflowOption").hide();

                if (response.status == "sukses") { 
                    window.location.href = 'media?page=d232&'+response.pesan
                } else {
                    $("#PesanError_NewOutflowOption").html(response.pesan).show();
                    $("#Loading_NewOutflowOption").hide();
                }
            }
        });
    });


    //NEW INFLOW
    $('#Form_NewOutflowOption').on('hidden.bs.modal', function (e) { 
        $("#BtnClose_NewOutflowOption").click(); 
    });

    $("#BttnOptionInflow").click(function () {
        $("#PesanError_NewInflowOption, #Loading_NewInflowOption, #BtnReset_NewInflowOption").hide();
        $("#ModalTitle_NewInflowOption").html("Select Inflow type");
        $('#Form_NewInflowOption').modal({
            backdrop: 'static',
            keyboard: false
        });
    });


    $("#BtnSave_NewInflowOption").click(function () {
        var form_data = new FormData();

        //content
        if($("#FromCustomer").is(":checked"))
            form_data.append('FromCustomer', $("#FromCustomer").val());

        if($("#FromOther").is(":checked"))
            form_data.append('FromOther', $("#FromOther").val());

        if($("#FromVendor").is(":checked"))
            form_data.append('FromVendor', $("#FromVendor").val());

        $("#Loading_NewInflowOption").show();

        $.ajax({

            url: 'Pages/Finance/CashBank/Inflow/Save_NewInflowOption.php',
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'POST',
            success: function (response) { 
                $("#Loading_NewInflowOption").hide();

                if (response.status == "sukses") { 
                    window.location.href = 'media?page=d233&'+response.pesan
                } else {
                    $("#PesanError_NewInflowOption").html(response.pesan).show();
                    $("#Loading_NewInflowOption").hide();
                }
            }
        });
    });

    //NEW INTERNAL FLOW
    






});