$(document).ready(function () {

    $("#pesan-sukses").hide();

    $('#Form_AddTrDoc').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddTrDoc").click(); 
    });

    $("#Btn_AddTrDoc").click(function () {
        $("#PesanError_AddTrDoc, #Loading_AddTrDoc, #BtnReset_AddTrDoc").hide();
        $("#ModalTitle_AddTrDoc").html("Add New Document");
    });

    $("#BtnSave_AddTrDoc").click(function () {
        var data = new FormData();
        
        data.append('IdProject', $("#IdProject").val());
        data.append('IdMsDoc', $("#IdMsDoc").val());
        data.append('KetTrProjectDoc', $("#KetTrProjectDoc").val());
        data.append('FileTrProjectDoc', $("#FileTrProjectDoc")[0].files[0]);

        $("#Loading_AddTrDoc").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectProperties/ProjectDocumentations/Save_AddTrDoc.php',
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
                $("#Loading_AddTrDoc").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_AddTrDoc").modal('hide'); 
                } else {
                    $("#PesanError_AddTrDoc").html(response.pesan).show();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                alert(xhr.responseText); // munculkan alert
            }
        });
    });


});