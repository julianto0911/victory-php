$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
        $('#Form_AddTc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddTc").click(); 
        });

        $("#Btn_AddTc").click(function () {
            $("#PesanError_AddTc, #Loading_AddTc, #BtnReset_AddTc").hide();
            $("#ModalTitle_AddTc").html("Add New Data");

            $('#NmTermCondDt_FormAdd').summernote('reset');
        });

        $("#BtnSave_AddTc").click(function () {
            var data = new FormData();
            
            data.append('IdMsDoc_FormAdd', $("#IdMsDoc_FormAdd").val());
            data.append('NmTermCondDt_FormAdd', $("#NmTermCondDt_FormAdd").val());

            $("#Loading_AddTc").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/LegalTermCondition/Save_AddTc.php',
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
                    $("#Loading_AddTc").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddTc").modal('hide'); 
                    } else {
                        $("#PesanError_AddTc").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

    //EDIT
        $('#Form_EditTc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditTc").click(); 
        });

        $("#BtnSave_EditTc").click(function () {
            var data = new FormData();
            
            data.append('IdTermCondDt_FormEdit', $("#IdTermCondDt_FormEdit").val());
            data.append('StatusTermCondDt_FormEdit', $("#StatusTermCondDt_FormEdit").val());
            data.append('IdMsDoc_FormEdit', $("#IdMsDoc_FormEdit").val());
            data.append('NmTermCondDt_FormEdit', $("#NmTermCondDt_FormEdit").val());

            $("#Loading_EditTc").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/LegalTermCondition/Save_EditTc.php',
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
                    $("#Loading_EditTc").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_EditTc").modal('hide'); 
                    } else {
                        $("#PesanError_EditTc").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

});