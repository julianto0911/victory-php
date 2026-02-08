$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
        $('#Form_AddCoaProject').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddCoaProject").click(); 
        })

        $("#Btn_AddCoaProject").click(function () {
            $("#PesanError_AddCoaProject, #Loading_AddCoaProject, #BtnReset_AddCoaProject").hide();
            $("#ModalTitle_AddCoaProject").html("Add New Chart Of Accunt");
        });

        $("#BtnSave_AddCoaProject").click(function () {
            var data = new FormData();

            data.append('KdMsCoaProjectHd', $("#KdMsCoaProjectHd").val());
            data.append('KdMsCoaProjectDt', $("#KdMsCoaProjectDt").val());
            data.append('NmMsCoaProjectDt', $("#NmMsCoaProjectDt").val());
            data.append('KetMsCoaProjectDt', $("#KetMsCoaProjectDt").val());
        
            $("#Loading_AddCoaProject").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/ChartOfAccount/Save_AddCoaProject.php',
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
                    $("#Loading_AddCoaProject").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddCoaProject").modal('hide'); 
                    } else {
                        $("#PesanError_AddCoaProject").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

    //EDIT
        $('#Form_EditCoaProject').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditCoaProject").click(); 
        })

        $("#BtnSave_EditCoaProject").click(function () {
            var data = new FormData();

            data.append('StatusMsCoaProjectDt_form', $("#StatusMsCoaProjectDt_form").val());
            data.append('KdMsCoaProjectDt_form', $("#KdMsCoaProjectDt_form").val());
            data.append('NmMsCoaProjectDt_form', $("#NmMsCoaProjectDt_form").val());
            data.append('KetMsCoaProjectDt_form', $("#KetMsCoaProjectDt_form").val());
        
            $("#Loading_EditCoaProject").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/ChartOfAccount/Save_EditCoaProject.php',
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
                    $("#Loading_EditCoaProject").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_EditCoaProject").modal('hide'); 
                    } else {
                        $("#PesanError_EditCoaProject").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //DELETE
        $('#Form_DelCoaProject').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelCoaProject").click(); 
        })
    
        $("#BtnSave_DelCoaProject").click(function () {
            var data = new FormData();

            data.append('KdMsCoaProjectDt_FormDel', $("#KdMsCoaProjectDt_FormDel").val());
            data.append('NmMsCoaProjectDt_FormDel', $("#NmMsCoaProjectDt_FormDel").val());
        
            $("#Loading_DelCoaProject").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/ChartOfAccount/Save_DelCoaProject.php',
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
                    $("#Loading_DelCoaProject").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelCoaProject").modal('hide'); 
                    } else {
                        $("#PesanError_DelCoaProject").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });





});