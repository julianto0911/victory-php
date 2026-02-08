$(document).ready(function () {

    $("#pesan-sukses").hide();

    //void manual jorunal
    $('#Form_VoidMj').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_VoidMj").click(); 
    });

    $("#BtnSave_VoidMj").click(function () {
        var form_data = new FormData();

        if($("#CheckDulu").is(":checked"))
            form_data.append('CheckDulu', $("#CheckDulu").val());

        //default
        form_data.append('a_IdGlHd', $("#IdGlHd_FormVoidMj").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormVoidMj").val());

        //content
        form_data.append('a_AlasanVoid', $("#AlasanVoid_FormVoidMj").val());
        form_data.append('a_KpiScore', $("#KpiScore_FormVoidMj").val());

        $("#Loading_VoidMj").show();

        $.ajax({
            url: 'Pages/Accounting/ManualJournal/Setting/SaveVoid.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function (response) { 
                $("#Loading_VoidMj").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();
                    
                    $("#form input, #form select").val(""); 
                    $("#Form_VoidMj").modal('hide'); 
                } else {
                    $("#PesanError_VoidMj").html(response.pesan).show();
                    $("#Loading_VoidMj").hide();
                }
            }
            
        });
    });

    //Duplicate Manual Jurnal
    $('#Form_Duplikat').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Duplikat").click(); 
    });

    $("#BtnSave_Duplikat").click(function () {

        //$('#BtnSave_Duplikat').prop('disabled', true);
        //$('#BtnClose_Duplikat').prop('disabled', true);
        $("#Loading_Duplikat").show();

        var form_data = new FormData();
        var url = "Pages/Accounting/ManualJournal/Duplicate/Save_Duplicate?nocache=" + new Date();

        //default
        form_data.append('a_TabWindow', $("#TabWindow_FormDuplikat").val());

        //content
        form_data.append('a_IdGlHdLama', $("#IdGlHdLama_FormDuplikat").val());
        form_data.append('a_KetGlHdLama', $("#KetGlHdLama_FormDuplikat").val());
        form_data.append('a_NoRefLama', $("#NoRefLama_FormDuplikat").val());
        
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_Duplikat").hide();

                if (response.status == "sukses") { 
                    window.location.href = 'media?page=k102&'+response.pesan
                } else {
                    $("#PesanError_Duplikat").html(response.pesan).show();
                    $("#Loading_Duplikat").hide();
                }
            }
        });
    });



});