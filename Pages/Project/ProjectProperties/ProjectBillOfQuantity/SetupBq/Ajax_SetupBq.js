$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add setup hd summary
        $('#FormSetup_AddHd').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_FormAddHd").click(); 
        });

        $("#BtnSave_FormAddHd").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdProject_FormAddHd', $("#IdProject_FormAddHd").val());

            //content
            data.append('IdProjectBqHd_FormAddHd', $("#IdProjectBqHd_FormAddHd").val());
            data.append('NmSetupHd_FormAddHd', $("#NmSetupHd_FormAddHd").val());
    
            $("#Loading_FormAddHd").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/Save_AddHd.php',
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
                    $("#Loading_FormAddHd").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#FormSetup_AddHd").modal('hide'); 
                    } else {
                        $("#PesanError_FormAddHd").html(response.pesan).show();
                        $("#Loading_FormAddHd").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });

    //del setup hd summary
        $('#FormSetup_DelHd').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_FormDelHd").click(); 
        })
    
        $("#BtnSave_DelHd").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdProject_FormDelHd', $("#IdProject_FormDelHd").val());
            data.append('IdProjectBqHd_FormDelHd', $("#IdProjectBqHd_FormDelHd").val());

            //checklist
            if($("#CheckDulu_FormDelHd").is(":checked"))
                data.append('CheckDulu_FormDelHd', $("#CheckDulu_FormDelHd").val());

            //content
            data.append('IdSetupHd_FormDelHd', $("#IdSetupHd_FormDelHd").val());
            data.append('NmSetupHd_FormDelHd', $("#NmSetupHd_FormDelHd").val());
              
            $("#Loading_FormDelHd").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/Save_DelHd.php',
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
                    $("#Loading_FormDelHd").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#FormSetup_DelHd").modal('hide'); 
                    } else {
                        $("#PesanError_FormDelHd").html(response.pesan).show();
                        $("#Loading_FormDelHd").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //Edit setup hd summary
        $('#FormSetup_EditHd').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_FormEditHd").click(); 
        });
    
        $("#BtnSave_EditHd").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdProject_FormEditHd', $("#IdProject_FormEditHd").val());
            data.append('IdProjectBqHd_FormEditHd', $("#IdProjectBqHd_FormEditHd").val());


            //content
            data.append('IdSetupHd_FormEditHd', $("#IdSetupHd_FormEditHd").val());
            data.append('NmSetupHd_FormEditHd', $("#NmSetupHd_FormEditHd").val());
              
            $("#Loading_FormEditHd").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/Save_EditHd.php',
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
                    $("#Loading_FormEditHd").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#FormSetup_EditHd").modal('hide'); 
                    } else {
                        $("#PesanError_FormEditHd").html(response.pesan).show();
                        $("#Loading_FormEditHd").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    




    //add setup dt
        $('#Form_AddSetupDt').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_FormAddDt").click(); 
            $('#KetSetupDt_FormAddDt').summernote('reset');
        })

        $("#BtnSave_FormAddDt").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdProject_FormAddDt', $("#IdProject_FormAddDt").val());
            data.append('IdProjectBqHd_FormAddDt', $("#IdProjectBqHd_FormAddDt").val());

            //tabwindow
            data.append('IdSetupHd_FormAddDt', $("#IdSetupHd5_FormAddDt").val());

            //content
            data.append('NmSetupHd_FormAddDt', $("#NmSetupHd5_FormAddDt").val());
            data.append('NmSetupDt_FormAddDt', $("#NmSetupDt_FormAddDt").val());
            data.append('IdMsItemSat_FormAddDt', $("#IdMsItemSat_FormAddDt").val());
            data.append('QtySetupDt_FormAddDt', $("#QtySetupDt_FormAddDt").val());
            data.append('HargaSatuanDt_FormAddDt', $("#HargaSatuanDt_FormAddDt").val());
            data.append('KetSetupDt_FormAddDt', $("#KetSetupDt_FormAddDt").val());
            
    
            $("#Loading_FormAddDt").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/DetailSetupBq/Save_AddDt.php',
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
                    $("#Loading_FormAddDt").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddSetupDt").modal('hide'); 
                    } else {
                        $("#PesanError_FormAddDt").html(response.pesan).show();
                        $("#Loading_FormAddDt").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

    //del setup dt
        $('#Form_DelSetupDt').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelSetupDt").click(); 
        })

        $("#BtnSave_DelSetupDt").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdProject_FormDelSetupDt', $("#IdProject_FormDelSetupDt").val());
            data.append('IdProjectBqHd_FormDelSetupDt', $("#IdProjectBqHd_FormDelSetupDt").val());

            //tabwindow
            data.append('IdSetupHd_del_FormAddDt', $("#IdSetupHd_del_FormAddDt").val());

            //content
            data.append('NmSetupDt_FormDelSetupDt', $("#NmSetupDt_FormDelSetupDt").val());
            data.append('IdSetupDt_FormDelSetupDt', $("#IdSetupDt_FormDelSetupDt").val());           
    
            $("#Loading_DelSetupDt").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/DetailSetupBq/Save_DelDt.php',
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
                    $("#Loading_DelSetupDt").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelSetupDt").modal('hide'); 
                    } else {
                        $("#PesanError_DelSetupDt").html(response.pesan).show();
                        $("#Loading_DelSetupDt").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });
    
    //IMPORT DATA DETAIL
        $('#Form_ImportDt').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ImportDt").click(); 
        })
    
        $("#BtnSave_ImportDt").click(function () {
            var data = new FormData();

            //default
            data.append('IdProject_FormImportDt', $("#IdProject_FormImportDt").val());
            data.append('IdProjectBqHd_FormImportDt', $("#IdProjectBqHd_FormImportDt").val());

            //checklist
            if($("#CheckDuluImport").is(":checked"))
                data.append('CheckDuluImport', $("#CheckDuluImport").val());

            //content
            data.append('IdSetupHd_FormImportDt', $("#IdSetupHd_FormImportDt").val());
            data.append('NmSetupHd_FormImportDt', $("#NmSetupHd_FormImportDt").val());
            data.append('FileImportDt', $("#FileImportDt")[0].files[0]);

            $("#Loading_ImportDt").show();
    
            $.ajax({
                type: 'POST',
                enctype: 'multipart/form-data',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/DetailSetupBq/Save_ImportDt.php',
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
                    $("#Loading_ImportDt").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ImportDt").modal('hide'); 
                    } else {
                        $("#PesanError_ImportDt").html(response.pesan).show();
                        $("#Loading_ImportDt").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });
    
    //Edit setup dt
        $('#Form_EditSetupDt').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditSetupDt").click(); 
        })
    
        $("#BtnSave_FormEditDt").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdProject_FormEditSetupDt', $("#IdProject_FormEditSetupDt").val());
            data.append('IdProjectBqHd_FormEditSetupDt', $("#IdProjectBqHd_FormEditSetupDt").val());

            //tabwindow
            data.append('IdSetupHd_FormEditSetupDt', $("#IdSetupHd_FormEditSetupDt").val());

            //content
            data.append('IdSetupDt_FormEditSetupDt', $("#IdSetupDt_FormEditSetupDt").val());
            data.append('NmSetupHd_FormEditSetupDt', $("#NmSetupHd_FormEditSetupDt").val());
            data.append('NmSetupDt_FormEditSetupDt', $("#NmSetupDt_FormEditSetupDt").val());
            data.append('IdMsItemSat_FormEditSetupDt', $("#IdMsItemSat_FormEditSetupDt").val());
            data.append('QtySetupDt_FormEditSetupDt', $("#QtySetupDt_FormEditSetupDt").val());
            data.append('HargaSatuanDt_FormEditSetupDt', $("#HargaSatuanDt_FormEditSetupDt").val());
            data.append('KetSetupDt_FormEditSetupDt', $("#KetSetupDt_FormEditSetupDt").val());
            
    
            $("#Loading_EditSetupDt").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/DetailSetupBq/Save_EditDt.php',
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
                    $("#Loading_EditSetupDt").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_EditSetupDt").modal('hide'); 
                    } else {
                        $("#PesanError_EditSetupDt").html(response.pesan).show();
                        $("#Loading_EditSetupDt").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });


    //HITUNG
        $('#FormSetup_HitungBobot').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_HitungBobot").click(); 
        })

        $("#BtnSave_HitungBobot").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdProject_FormHitungBobot', $("#IdProject_FormHitungBobot").val());
            data.append('IdProjectBqHd_FormHitungBobot', $("#IdProjectBqHd_FormHitungBobot").val());


            //content
            data.append('GtAll_FormHitungBobot', $("#GtAll_FormHitungBobot").val());
            data.append('NilaiVal', $("#NilaiVal").val());

            if($("#CheckDulu_FormHitungBobot").is(":checked"))
                data.append('CheckDulu_FormHitungBobot', $("#CheckDulu_FormHitungBobot").val());
              
            $("#Loading_HitungBobot").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/SetupBq/Save_Hitung.php',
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
                    $("#Loading_HitungBobot").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#FormSetup_HitungBobot").modal('hide'); 
                    } else {
                        $("#PesanError_HitungBobot").html(response.pesan).show();
                        $("#Loading_HitungBobot").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });





        









});