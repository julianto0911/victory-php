$(document).ready(function () {

    //index SubconPerProject
        $("#pesan-sukses").hide();

    //DRAFT
        //add Draft
        $('#Form_AddDraftSubcon').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddDraftSubcon").click(); 
        });

        $("#BtnSave_AddDraftSubcon").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdProjectDefault_AddDraftSubcon', $("#IdProjectDefault_AddDraftSubcon").val());
            
            data.append('NmPekerjaanDraftHd_FormAdd', $("#NmPekerjaanDraftHd_FormAdd").val());
            data.append('TglMulaiDraftHd_FormAdd', $("#TglMulaiDraftHd_FormAdd").val());
            data.append('TglSelesaiDraftHd_FormAdd', $("#TglSelesaiDraftHd_FormAdd").val());
            data.append('KetDraftHd_FormAdd', $("#KetDraftHd_FormAdd").val());

            //budget
            data.append('PakaiBudgeting_FormAdd', $("#PakaiBudgeting_FormAdd").val());
            data.append('IdTrRapHd_FormAdd', $("#IdTrRapHd_FormAdd").val());
     
            $("#Loading_AddDraftSubcon").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/Save_AddDraftSubcon.php',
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
                    $("#Loading_AddDraftSubcon").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddDraftSubcon").modal('hide'); 
                    } else {
                        $("#PesanError_AddDraftSubcon").html(response.pesan).show();
                        $("#Loading_AddDraftSubcon").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });

        //delete Draft
        $('#Form_DelDraftSubcon').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelDraftSubcon").click(); 
        });

        $("#BtnSave_DelDraftSubcon").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdProjectDefault_FormDelDraft', $("#IdProjectDefault_FormDelDraft").val());


            if($("#CheckDulu_FormDelDraft").is(":checked"))
            data.append('CheckDulu_FormDelDraft', $("#CheckDulu_FormDelDraft").val());
            
            data.append('IdDraftHd_FormDelDraft', $("#IdDraftHd_FormDelDraft").val());
            data.append('NmPekerjaanDraftHd_FormDelDraft', $("#NmPekerjaanDraftHd_FormDelDraft").val());
    
            $("#Loading_DelDraftSubcon").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/Save_DelDraftSubcon.php',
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
                    $("#Loading_DelDraftSubcon").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelDraftSubcon").modal('hide'); 
                    } else {
                        $("#PesanError_DelDraftSubcon").html(response.pesan).show();
                        $("#Loading_DelDraftSubcon").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);                 }
            });
        });


    

});