$(document).ready(function () {

    $("#pesan-sukses").hide();

    //IMPORT 
        $('#Form_ImportSch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ImportSch").click(); 
        });
    
        $("#BtnSave_ImportSch").click(function () {
            var data = new FormData();

            //default
            data.append('IdProject_FormImportSch', $("#IdProject_FormImportSch").val());
            data.append('IdSchHd_FormImportSch', $("#IdSchHd_FormImportSch").val());

            //checklist
            if($("#CheckDuluImport").is(":checked"))
                data.append('CheckDuluImport', $("#CheckDuluImport").val());

            //content
            data.append('NmProject_FormImportSch', $("#NmProject_FormImportSch").val());
            data.append('FileImportSch', $("#FileImportSch")[0].files[0]);

            $("#Loading_ImportSch").show();
    
            $.ajax({
                type: 'POST',
                enctype: 'multipart/form-data',
                url: 'Pages/Project/ProjectProperties/Scheduling/Setup/Save_ImportSch.php',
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
                    $("#Loading_ImportSch").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ImportSch").modal('hide'); 
                    } else {
                        $("#PesanError_ImportSch").html(response.pesan).show();
                        $("#Loading_ImportSch").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //EDIT
        $('#Form_EditSch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditSch").click(); 
        });
    
        $("#BtnSave_EditSch").click(function () {
            var data = new FormData();

            //default
            data.append('IdProject_FormEditSch', $("#IdProject_FormEditSch").val());
            data.append('IdSchHd_FormEditSch', $("#IdSchHd_FormEditSch").val());

            //content
            data.append('NmProject_FormEditSch', $("#NmProject_FormEditSch").val());
            data.append('TglSchDt_FormEditSch', $("#TglSchDt_FormEditSch").val());
            data.append('RencanaKumulatif_FormEditSch', $("#RencanaKumulatif_FormEditSch").val());
            data.append('IdSchDt_FormEditSch', $("#IdSchDt_FormEditSch").val());
            
            $("#Loading_EditSch").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/Scheduling/Setup/Save_EditSch.php',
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
                    $("#Loading_EditSch").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_EditSch").modal('hide'); 
                    } else {
                        $("#PesanError_EditSch").html(response.pesan).show();
                        $("#Loading_EditSch").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });

        });
    
    //ADD
        $('#Form_AddSch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddSch").click(); 
        });
        
        $("#BtnSave_AddSch").click(function () {
            var data = new FormData();

            //default
            data.append('IdProject_FormAddSch', $("#IdProject_FormAddSch").val());
            data.append('IdSchHd_FormAddSch', $("#IdSchHd_FormAddSch").val());

            //content
            data.append('NmProject_FormAddSch', $("#NmProject_FormAddSch").val());
            data.append('TglSchDt_FormAddSch', $("#TglSchDt_FormAddSch").val());
            data.append('RencanaKumulatif_FormAddSch', $("#RencanaKumulatif_FormAddSch").val());
            
            $("#Loading_AddSch").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/Scheduling/Setup/Save_AddSch.php',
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
                    $("#Loading_AddSch").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddSch").modal('hide'); 
                    } else {
                        $("#PesanError_AddSch").html(response.pesan).show();
                        $("#Loading_AddSch").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });

        });
    
    //DELETE SATUAN
        $('#Form_DelSch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelSch").click(); 
        });
    
        $("#BtnSave_DelSch").click(function () {
            var data = new FormData();

            //default
            data.append('IdProject_FormDelSch', $("#IdProject_FormDelSch").val());
            data.append('IdSchHd_FormDelSch', $("#IdSchHd_FormDelSch").val());

            //content 
            data.append('IdSchDt_FormDelSch', $("#IdSchDt_FormDelSch").val());
            data.append('NmProject_FormDelSch', $("#NmProject_FormDelSch").val());
            data.append('TglSchDt_FormDelSch', $("#TglSchDt_FormDelSch").val());
            data.append('RencanaKumulatif_FormDelSch', $("#RencanaKumulatif_FormDelSch").val());
            
            $("#Loading_DelSch").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/Scheduling/Setup/Save_DelSch.php',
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
                    $("#Loading_DelSch").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelSch").modal('hide'); 
                    } else {
                        $("#PesanError_DelSch").html(response.pesan).show();
                        $("#Loading_DelSch").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });

        });
    
    //DELETE ALL
        $('#Form_DelSch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelSch").click(); 
        });
    
        $("#BtnSave_DelAllSch").click(function () {
            var data = new FormData();

            if($("#CheckDulu_DelAllSch").is(":checked"))
                data.append('CheckDulu_DelAllSch', $("#CheckDulu_DelAllSch").val());

            //default
            data.append('IdProject_FormDelAll', $("#IdProject_FormDelAll").val());
            data.append('IdSchHd_FormDelAll', $("#IdSchHd_FormDelAll").val());

            //content 
            data.append('NmProject_FormDelAll', $("#NmProject_FormDelAll").val());
            
            $("#Loading_DelAllSch").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/Scheduling/Setup/Save_DelAll.php',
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
                    $("#Loading_DelAllSch").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelAllSch").modal('hide'); 
                    } else {
                        $("#PesanError_DelAllSch").html(response.pesan).show();
                        $("#Loading_DelAllSch").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });

        });
    
    //POSTING
        $('#Form_PostSch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostSch").click(); 
        });
    
        $("#BtnSave_PostSch").click(function () {
            var data = new FormData();

            if($("#CheckDulu_PostSch").is(":checked"))
                data.append('CheckDulu_PostSch', $("#CheckDulu_PostSch").val());

            //default
            data.append('IdProject_FormPost', $("#IdProject_FormPost").val());
            data.append('IdSchHd_FormPost', $("#IdSchHd_FormPost").val());

            //content 
            data.append('NmProject_FormPost', $("#NmProject_FormPost").val());
            
            $("#Loading_PostSch").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/Scheduling/Setup/Save_PostingSch.php',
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
                    $("#Loading_PostSch").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_PostSch").modal('hide'); 
                    } else {
                        $("#PesanError_PostSch").html(response.pesan).show();
                        $("#Loading_PostSch").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });

        });
    
    //APPROVE
        $('#Form_ApproveSch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ApproveSch").click(); 
        });
    
        $("#BtnSave_ApproveSch").click(function () {
            var data = new FormData();

            if($("#CheckDulu_ApproveSch").is(":checked"))
                data.append('CheckDulu_ApproveSch', $("#CheckDulu_ApproveSch").val());

            //default
            data.append('IdProject_FormApprove', $("#IdProject_FormApprove").val());
            data.append('IdSchHd_FormApprove', $("#IdSchHd_FormApprove").val());

            //content 
            data.append('NmProject_FormApprove', $("#NmProject_FormApprove").val());
            
            $("#Loading_ApproveSch").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/Scheduling/Setup/Save_ApproveSch.php',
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
                    $("#Loading_ApproveSch").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveSch").modal('hide'); 
                    } else {
                        $("#PesanError_ApproveSch").html(response.pesan).show();
                        $("#Loading_ApproveSch").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });

        });
    
    
        
        
    
    




});