$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add new
    $('#Form_AddNew').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddNew").click(); 
    });

    $("#Btn_AddNew").click(function () {
        $("#PesanError_AddNew, #Loading_AddNew, #BtnReset_AddNew").hide();
        $("#ModalTitle_AddNew").html("Add New Transaction");
        $('#Form_AddNew').modal({
            backdrop: 'static',
            keyboard: false
        });
    });

    $("#BtnSave_AddNew").click(function () {
        var form_data = new FormData();
        
        form_data.append('a_IdProject', $("#IdProject").val());
        form_data.append('a_IdSupplier', $("#IdSupplier").val());
        form_data.append('a_InvNo', $("#InvNo").val());
        form_data.append('a_InvDate', $("#InvDate").val());
        form_data.append('a_InvDueDate', $("#InvDueDate").val());
        form_data.append('a_PaySchDate', $("#PaySchDate").val());
        form_data.append('a_KetFinInvTag', $("#KetFinInvTag").val());
        form_data.append('a_IdKategoriBills', $("#IdKategoriBills").val());

        form_data.append('a_IdTrRapHd', $("#IdTrRapHd").val());

        $("#Loading_AddNew").show();

        $.ajax({
            url: 'Pages/Finance/ManualBills/List/Save_AddNew.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'POST',
            success: function (response) { 
                $("#Loading_AddNew").hide();
    
                if (response.status == "sukses") { 
                    window.location.href = 'media?page=d241&'+response.pesan
                } else {
                    $("#PesanError_AddNew").html(response.pesan).show();
                    $("#Loading_AddNew").hide();
                }
            }
            
        });

    });


});