$(document).ready(function () {

    $("#pesan-sukses").hide();

    //GENERATE NEW FAKTUR PAJAK
    $('#FormTambahReminder').on('hidden.bs.modal', function (e) { 
        $("#BtnResetTambahReminder").click(); 
    });

    $("#Btn_GenFp").click(function () {
        $("#PesanError_GenFp, #Loading_GenFp, #BtnReset_GenFp").hide();
        $("#ModalTitle_GenFp").html("Generate Faktur Pajak 生成电子发票");
        $('#Form_GenFp').modal({
            backdrop: 'static',
            keyboard: false
        });
    });

    $("#BtnSave_GenFp").click(function () {
        var form_data = new FormData();
        
        if($("#CheckDulu").is(":checked"))
            form_data.append('CheckDulu', $("#CheckDulu").val());
               
            form_data.append('a_Tahun', $("#Tahun_FormGenFp").val());
            form_data.append('a_Start', $("#Start_FormGenFp").val());
            form_data.append('a_End', $("#End_FormGenFp").val());
    
        $("#Loading_GenFp").show();
    
    
        $.ajax({
            url: 'Pages/Tax/VatOutgoing/Generate/Save_GenFp.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'POST',
            success: function (response) { 
                $("#Loading_GenFp").hide();
    
                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();
    
                    $("#form input, #form select").val(""); 
                    $("#Form_GenFp").modal('hide'); 
                } else {
                    $("#PesanError_GenFp").html(response.pesan).show();
                    $("#Loading_GenFp").hide();
                }
            }
            
        });
    
       
    });



});