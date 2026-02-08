$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD DATA
        $('#Form_AddAlat').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddAlat").click(); 
            $('#KetAlat_FormAdd').summernote('reset');
        });

        $("#Btn_AddAlat").click(function () {
            $("#PesanError_AddAlat, #Loading_AddAlat, #BtnReset_AddAlat").hide();
            $("#ModalTitle_AddAlat").html("Add New Alat");
        });

        $("#BtnSave_AddAlat").click(function () {
            var data = new FormData();
            
            data.append('NmMsAlat_FormAdd', $("#NmMsAlat_FormAdd").val());
            data.append('IdMsItemSat_FormAdd', $("#IdMsItemSat_FormAdd").val());
            data.append('KdMsCoaProjectDt_FormAdd', $("#KdMsCoaProjectDt_FormAdd").val());
            data.append('KdCoaDetail_FormAdd', $("#KdCoaDetail_FormAdd").val());
            data.append('KetAlat_FormAdd', $("#KetAlat_FormAdd").val());

            $("#Loading_AddAlat").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/Project/Alat/Save_Alat.php',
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
                    $("#Loading_AddAlat").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
                        
                        $("#form input, #form select").val(""); 
                        $("#Form_AddAlat").modal('hide'); 
                    } else {
                        $("#PesanError_AddAlat").html(response.pesan).show();
                        $("#Loading_AddAlat").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });

    //EDIT DATA
        $('#Form_EditAlat').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditAlat").click(); 
        });

        $("#BtnSave_EditAlat").click(function () {
            var data = new FormData();
            
            data.append('IdMsAlat_FormEdit', $("#IdMsAlat_FormEdit").val());
            data.append('NmMsAlat_FormEdit', $("#NmMsAlat_FormEdit").val());
            data.append('IdMsItemSat_FormEdit', $("#IdMsItemSat_FormEdit").val());
            data.append('KdMsCoaProjectDt_FormEdit', $("#KdMsCoaProjectDt_FormEdit").val());
            data.append('KdCoaDetail_FormEdit', $("#KdCoaDetail_FormEdit").val());
            data.append('KetAlat_FormEdit', $("#KetAlat_FormEdit").val());
            data.append('StatusMsAlat_FormEdit', $("#StatusMsAlat_FormEdit").val());
            

            $("#Loading_EditAlat").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/Project/Alat/Save_EditAlat.php',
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
                    $("#Loading_EditAlat").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
                        
                        $("#form input, #form select").val(""); 
                        $("#Form_EditAlat").modal('hide'); 
                    } else {
                        $("#PesanError_EditAlat").html(response.pesan).show();
                        $("#Loading_EditAlat").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });

    //DELETE
        $('#Form_DelAlat').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelAlat").click(); 
        });

        $("#BtnSave_DelAlat").click(function () {
            var data = new FormData();
            
            data.append('IdMsAlat_FormDel', $("#IdMsAlat_FormDel").val());
            data.append('NmMsAlat_FormDel', $("#NmMsAlat_FormDel").val());
            data.append('IdMsItemSat_FormDel', $("#IdMsItemSat_FormDel").val());
            

            $("#Loading_DelAlat").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/Project/Alat/Save_DelAlat.php',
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
                    $("#Loading_DelAlat").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
                        
                        $("#form input, #form select").val(""); 
                        $("#Form_DelAlat").modal('hide'); 
                    } else {
                        $("#PesanError_DelAlat").html(response.pesan).show();
                        $("#Loading_DelAlat").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });




});