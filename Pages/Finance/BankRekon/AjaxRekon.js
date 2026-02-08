$(document).ready(function () {

    $("#pesan-sukses").hide();

    //==============> NEW RECON
    $('#Form_New').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_New").click(); 
    });

    $("#BttnNew").click(function () {
        $("#PesanError_New, #Loading_New, #BtnReset_New").hide();
        $("#ModalTitle_New").html("New Bank Reconcile");
        $('#Form_New').modal({
            backdrop: 'static',
            keyboard: false
        });
    });


    $("#BtnSave_New").click(function () {
        var form_data = new FormData();

        var url = "Pages/Finance/BankRekon/Save_NewRecon.php?nocache=" + new Date();

        //content
        form_data.append('a_MixBankFilter', $("#MixBankFilter_FormNew").val());
        form_data.append('a_Periode', $("#Periode_FormNew").val());

        $("#Loading_New").show();

        $.ajax({
            cache: false,
            url: url,
            dataType: 'json',
            contentType: false,
            processData: false,
            data: form_data,
            type: 'POST',
            success: function (response) { 
                $("#Loading_New").hide();

                if (response.status == "sukses") { 
                    window.location.href = 'media?page=d254&'+response.pesan
                } else {
                    $("#PesanError_New").html(response.pesan).show();
                    $("#Loading_New").hide();
                }
            }
        });
    });

});