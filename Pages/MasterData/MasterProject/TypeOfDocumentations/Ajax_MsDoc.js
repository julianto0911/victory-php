$(document).ready(function () {

    //INDEX
        $("#pesan-sukses").hide();

    //ADD
        $('#Form_AddMsDoc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddMsDoc").click(); 
        });

        $("#Btn_AddMsDoc").click(function () {
            $("#PesanError_AddMsDoc, #Loading_AddMsDoc, #BtnReset_AddMsDoc").hide();
            $("#ModalTitle_AddMsDoc").html("Add New Master Documentations");
        });

        $("#BtnSave_AddMsDoc").click(function () {
            var data = new FormData();
    
            data.append('NmMsDoc', $("#NmMsDoc").val());
            data.append('KetMsDoc', $("#KetMsDoc").val());
        
            $("#Loading_AddMsDoc").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/TypeOfDocumentations/Save_AddMsDoc.php',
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
                    $("#Loading_AddMsDoc").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddMsDoc").modal('hide'); 
                    } else {
                        $("#PesanError_AddMsDoc").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });

    //EDIT
        $('#Form_EditMsDoc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditMsDoc").click(); 
        });

        $("#BtnSave_EditMsDoc").click(function () {
            var data = new FormData();
    
            data.append('IdMsDoc_FormEdit', $("#IdMsDoc_FormEdit").val());
            data.append('NmMsDoc_FormEdit', $("#NmMsDoc_FormEdit").val());
            data.append('KetMsDoc_FormEdit', $("#KetMsDoc_FormEdit").val());
            data.append('StatusMsDoc_FormEdit', $("#StatusMsDoc_FormEdit").val());
            
        
            $("#Loading_EditMsDoc").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/TypeOfDocumentations/Save_EditMsDoc.php',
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
                    $("#Loading_EditMsDoc").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_EditMsDoc").modal('hide'); 
                    } else {
                        $("#PesanError_EditMsDoc").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });
    
    
    

});