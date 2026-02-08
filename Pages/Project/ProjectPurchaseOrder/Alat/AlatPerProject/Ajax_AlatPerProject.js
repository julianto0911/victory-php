$(document).ready(function () {

    $("#pesan-sukses").hide();

    //DROP ORDER
        //add
        $('#Form_AddReqAlat').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddReqAlat").click(); 
        });

        $("#BtnSave_AddReqAlat").click(function () {
            var form_data = new FormData();
    
            if($("#CheckDulu_FormAddReqAlat").is(":checked"))
                form_data.append('CheckDulu_FormAddReqAlat1', $("#CheckDulu_FormAddReqAlat").val());
            
            //default IdProjectDefault
            form_data.append('IdProject_Default_FormAddReqAlat', $("#IdProject_Default_FormAddReqAlat").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormAddReqAlat").val());

            //content
            form_data.append('KetAlatReqDt_FormAddReqAlat', $("#KetAlatReqDt_FormAddReqAlat").val());
            form_data.append('TglAlatInstallDt_FormAddReqAlat', $("#TglAlatInstallDt_FormAddReqAlat").val());

            //tele
            form_data.append('TelegramNotif_FormAddReqAlat', $("#TelegramNotif_FormAddReqAlat").val());
            form_data.append('NmProject_Default_FormAddReqAlat', $("#NmProject_Default_FormAddReqAlat").val());
            
            $("#Loading_AddReqAlat").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Request/Save_RequestAlat.php',
                data: form_data,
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
                    $("#Loading_AddReqAlat").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddReqAlat").modal('hide'); 
                    } else {
                        $("#PesanError_AddReqAlat").html(response.pesan).show();
                        $("#Loading_AddReqAlat").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });

        //delete
        $('#Form_DelReqAlat').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelReqAlat").click(); 
        });

        $("#BtnSave_DelReqAlat").click(function () {
            var form_data = new FormData();
                    
            //default IdProjectDefault
            form_data.append('IdProject_Default_FormDelReqAlat', $("#IdProject_Default_FormDelReqAlat").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDelReqAlat").val());

            //content
            form_data.append('IdAlatReqDt_FormDelReqAlat', $("#IdAlatReqDt_FormDelReqAlat").val());

            //tele
            form_data.append('TelegramNotif_FormDelReqAlat', $("#TelegramNotif_FormDelReqAlat").val());
            form_data.append('NmProject_Default_FormDelReqAlat', $("#NmProject_Default_FormDelReqAlat").val());
            
            $("#Loading_DelReqAlat").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Request/Save_DelRequestAlat.php',
                data: form_data,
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
                    $("#Loading_DelReqAlat").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelReqAlat").modal('hide'); 
                    } else {
                        $("#PesanError_DelReqAlat").html(response.pesan).show();
                        $("#Loading_DelReqAlat").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });

        //approve
        $('#Form_ApproveReqAlat').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ApproveReqAlat").click(); 
        });

        $("#BtnSave_RejectReqAlat").click(function () {
            var form_data = new FormData();
    
            if($("#CheckDulu_FormApproveReqAlat").is(":checked"))
                form_data.append('CheckDulu_FormApproveReqAlat', $("#CheckDulu_FormApproveReqAlat").val());
            
            //default IdProjectDefault
            form_data.append('IdProject_Default_FormApproveReqAlat', $("#IdProject_Default_FormApproveReqAlat").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormApproveReqAlat").val());

            //content
            form_data.append('IdAlatReqDt_FormApproveReqAlat', $("#IdAlatReqDt_FormApproveReqAlat").val());

            //tele
            form_data.append('TelegramNotif_FormApproveReqAlat', $("#TelegramNotif_FormApproveReqAlat").val());
            form_data.append('NmProject_Default_FormApproveReqAlat', $("#NmProject_Default_FormApproveReqAlat").val());
            
            $("#Loading_ApproveReqAlat").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Request/Save_RejectAlat.php',
                data: form_data,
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
                    $("#Loading_ApproveReqAlat").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveReqAlat").modal('hide'); 
                    } else {
                        $("#PesanError_ApproveReqAlat").html(response.pesan).show();
                        $("#Loading_ApproveReqAlat").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });

        $("#BtnSave_ApproveReqAlat").click(function () {
            var form_data = new FormData();
    
            if($("#CheckDulu_FormApproveReqAlat").is(":checked"))
                form_data.append('CheckDulu_FormApproveReqAlat', $("#CheckDulu_FormApproveReqAlat").val());
            
            //default IdProjectDefault
            form_data.append('IdProject_Default_FormApproveReqAlat', $("#IdProject_Default_FormApproveReqAlat").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormApproveReqAlat").val());

            //content
            form_data.append('IdAlatReqDt_FormApproveReqAlat', $("#IdAlatReqDt_FormApproveReqAlat").val());

            //tele
            form_data.append('TelegramNotif_FormApproveReqAlat', $("#TelegramNotif_FormApproveReqAlat").val());
            form_data.append('NmProject_Default_FormApproveReqAlat', $("#NmProject_Default_FormApproveReqAlat").val());
            
            $("#Loading_ApproveReqAlat").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Request/Save_ApproveAlat.php',
                data: form_data,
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
                    $("#Loading_ApproveReqAlat").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveReqAlat").modal('hide'); 
                    } else {
                        $("#PesanError_ApproveReqAlat").html(response.pesan).show();
                        $("#Loading_ApproveReqAlat").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });

    //COMPARASION
        //============> Note
        //Add 
        $('#Form_AddNoteHo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddNoteHo").click(); 
        });

        $("#BtnSave_AddNoteHo").click(function () {
            var form_data = new FormData();
    
            //default
            form_data.append('IdProjectDefault_FormAddNoteHo', $("#IdProjectDefault_FormAddNoteHo").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormAddNoteHo").val());

            //content
            form_data.append('IdAlatReqDt_FormAddNoteHo', $("#IdAlatReqDt_FormAddNoteHo").val());
            form_data.append('NoteHo_FormAddNoteHo', $("#NoteHo_FormAddNoteHo").val());

            //tele
            form_data.append('NmProjectDefault_FormAddNoteHo', $("#NmProjectDefault_FormAddNoteHo").val());
            form_data.append('TelegramNotifDefault_FormAddNoteHo', $("#TelegramNotifDefault_FormAddNoteHo").val());

            $("#Loading_AddNoteHo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/NoteHo/Save_AddNoteHo.php',
                data: form_data,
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
                    $("#Loading_AddNoteHo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddNoteHo").modal('hide'); 
                    } else {
                        $("#PesanError_AddNoteHo").html(response.pesan).show();
                        $("#Loading_AddNoteHo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //edit
        $('#Form_EditNoteHo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditNoteHo").click(); 
        });

        $("#BtnSave_EditNoteHo").click(function () {
            var form_data = new FormData();
    
            //default
            form_data.append('IdProjectDefault_FormEditNoteHo', $("#IdProjectDefault_FormEditNoteHo").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormEditNoteHo").val());

            //content
            form_data.append('IdAlatReqDt_FormEditNoteHo', $("#IdAlatReqDt_FormEditNoteHo").val());
            form_data.append('NoteHo_FormEditNoteHo', $("#NoteHo_FormEditNoteHo").val());

            //tele
            form_data.append('NmProjectDefault_FormEditNoteHo', $("#NmProjectDefault_FormEditNoteHo").val());
            form_data.append('TelegramNotifDefault_FormEditNoteHo', $("#TelegramNotifDefault_FormEditNoteHo").val());

            $("#Loading_EditNoteHo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/NoteHo/Save_EditNoteHo.php',
                data: form_data,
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
                    $("#Loading_EditNoteHo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_EditNoteHo").modal('hide'); 
                    } else {
                        $("#PesanError_EditNoteHo").html(response.pesan).show();
                        $("#Loading_EditNoteHo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //Delete
        $('#Form_DelNoteHo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelNoteHo").click(); 
        });

        $("#BtnSave_DelNoteHo").click(function () {
            var form_data = new FormData();

            //default
            form_data.append('IdProjectDefault_FormDelNoteHo', $("#IdProjectDefault_FormDelNoteHo").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDelNoteHo").val());

            //content
            form_data.append('IdAlatReqDt_FormDelNoteHo', $("#IdAlatReqDt_FormDelNoteHo").val());
            form_data.append('NoteHo_FormDelNoteHo', $("#NoteHo_FormDelNoteHo").val());

            //tele
            form_data.append('NmProjectDefault_FormDelNoteHo', $("#NmProjectDefault_FormDelNoteHo").val());
            form_data.append('TelegramNotifDefault_FormDelNoteHo', $("#TelegramNotifDefault_FormDelNoteHo").val());

            $("#Loading_DelNoteHo").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/NoteHo/Save_DelNoteHo.php',
                data: form_data,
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
                    $("#Loading_DelNoteHo").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelNoteHo").modal('hide'); 
                    } else {
                        $("#PesanError_DelNoteHo").html(response.pesan).show();
                        $("#Loading_DelNoteHo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //============> Reject back to project
        $('#Form_RejectHoAlat').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_RejectHoAlat").click(); 
        });

        $("#BtnSave_RejectHoAlat").click(function () {
            var form_data = new FormData();
            
            if($("#CheckDulu_FormRejectHoAlat").is(":checked"))
                form_data.append('CheckDulu_FormRejectHoAlat', $("#CheckDulu_FormRejectHoAlat").val());

            //default
            form_data.append('IdProjectDefault_FormRejectHoAlat', $("#IdProjectDefault_FormRejectHoAlat").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormRejectHoAlat").val());

            //tele
            form_data.append('NmProjectDefault_FormRejectHoAlat', $("#NmProjectDefault_FormRejectHoAlat").val());
            form_data.append('TelegramNotifDefault_FormRejectHoAlat', $("#TelegramNotifDefault_FormRejectHoAlat").val());

            //content
            form_data.append('IdAlatReqDt_FormRejectHoAlat', $("#IdAlatReqDt_FormRejectHoAlat").val());
            form_data.append('KetAlatReqDt_FormRejectHoAlat', $("#KetAlatReqDt_FormRejectHoAlat").val());
            form_data.append('AlasanPenolakan_FormRejectHoAlat', $("#AlasanPenolakan_FormRejectHoAlat").val());

            $("#Loading_RejectHoAlat").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/RejectBackToProject/Save_rejectHoAlat.php',
                data: form_data,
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
                    $("#Loading_RejectHoAlat").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_RejectHoAlat").modal('hide'); 
                    } else {
                        $("#PesanError_RejectHoAlat").html(response.pesan).show();
                        $("#Loading_RejectHoAlat").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //============> Komparasi harga
        //Add
        $('#Form_KompAlat').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_KompAlat").click(); 
        });

        $("#BtnSave_KompAlat").click(function () {
            var form_data = new FormData();

            //default
            form_data.append('IdProjectDefault_FormKompAlat', $("#IdProjectDefault_FormKompAlat").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormKompAlat").val());

            //content
            form_data.append('IdAlatReqDt_FormKompAlat', $("#IdAlatReqDt_FormKompAlat").val());
            form_data.append('TypeAlatKomp_FormKompAlat', $("#TypeAlatKomp_FormKompAlat").val());
            form_data.append('IdSupplier_FormKompAlat', $("#IdSupplier_FormKompAlat").val());
            form_data.append('DppHargaSatuan_FormKompAlat', $("#DppHargaSatuan_FormKompAlat").val());

            //tele
            form_data.append('NmProjectDefault_FormKompAlat', $("#NmProjectDefault_FormKompAlat").val());
            form_data.append('TelegramNotifDefault_FormKompAlat', $("#TelegramNotifDefault_FormKompAlat").val());

            $("#Loading_KompAlat").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/KomparasiHarga/Save_AddKompAlat.php',
                data: form_data,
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
                    $("#Loading_KompAlat").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_KompAlat").modal('hide'); 
                    } else {
                        $("#PesanError_KompAlat").html(response.pesan).show();
                        $("#Loading_KompAlat").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //delete
        $('#Form_DelKompAlat').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelKompAlat").click(); 
        });
        
        $("#BtnSave_DelKompAlat").click(function () {
            var form_data = new FormData();

            //default
            form_data.append('IdProjectDefault_FormDelKompAlat', $("#IdProjectDefault_FormDelKompAlat").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDelKompAlat").val());

            //content
            form_data.append('IdAlatKomp_FormDelKompAlat', $("#IdAlatKomp_FormDelKompAlat").val());
            form_data.append('IdAlatReqDtDetail_FormDelKompAlat', $("#IdAlatReqDtDetail_FormDelKompAlat").val());

            //tele
            form_data.append('NmProjectDefault_FormDelKompAlat', $("#NmProjectDefault_FormDelKompAlat").val());
            form_data.append('TelegramNotifDefault_FormDelKompAlat', $("#TelegramNotifDefault_FormDelKompAlat").val());
            
            $("#Loading_DelKompAlat").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/KomparasiHarga/Save_DelKompAlat.php',
                data: form_data,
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
                    $("#Loading_DelKompAlat").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelKompAlat").modal('hide'); 
                    } else {
                        $("#PesanError_DelKompAlat").html(response.pesan).show();
                        $("#Loading_DelKompAlat").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //============> Create SPK Beli
        //Add
        $('#Form_AddSpkBeli').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddSpkBeli").click(); 
        });

        $("#BtnSave_AddSpkBeli").click(function () {
            $('#BtnSave_AddSpkBeli').prop('disabled', true);
            $('#BtnClose_AddSpkBeli').prop('disabled', true);
            $("#Loading_AddSpkBeli").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkBeli/Save_AddSpkBeli?nocache=" + new Date();

            //default
            form_data.append('IdProjectDefault_FormAddSpkBeli', $("#IdProjectDefault_FormAddSpkBeli").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormAddSpkBeli").val());

            //tele
            form_data.append('NmProjectDefault_FormAddSpkBeli', $("#NmProjectDefault_FormAddSpkBeli").val());
            form_data.append('TelegramNotifDefault_FormAddSpkBeli', $("#TelegramNotifDefault_FormAddSpkBeli").val());

            //content
            form_data.append('PakaiBudgeting_FormAddSpkBeli', $("#PakaiBudgeting_FormAddSpkBeli").val());
            form_data.append('IdTrRapHd_FormAddSpkBeli', $("#IdTrRapHd_FormAddSpkBeli").val());
            form_data.append('TglSpkBeliHd_FormAddSpkBeli', $("#TglSpkBeliHd_FormAddSpkBeli").val());
            form_data.append('IdSupplier_FormAddSpkBeli', $("#IdSupplier_FormAddSpkBeli").val());
            form_data.append('IdCurrency_FormAddSpkBeli', $("#IdCurrency_FormAddSpkBeli").val());
            form_data.append('KetAlatbeliHd_FormAddSpkBeli', $("#KetAlatbeliHd_FormAddSpkBeli").val());
            form_data.append('IdAlatReqDt_FormAddSpkBeli', $("#IdAlatReqDt_FormAddSpkBeli").val());
            form_data.append('KdMsCoaProjectHd_FormAddSpkBeli', $("#KdMsCoaProjectHd_FormAddSpkBeli").val());

            //term
            form_data.append('a_IdPaymentTerm', $("#IdPaymentTerm").val());
            form_data.append('a_KetPayTerm', $("#KetPayTerm").val());

            $.ajax({
                type: 'POST',
                url: url,
                data: form_data,
                processData: false,
                contentType: false,
                cache: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddSpkBeli").hide();

                    if (response.status == "sukses") { 
                        window.location.href = 'media?page=c291&'+response.pesan
                    } else {
                        $("#PesanError_AddSpkBeli").html(response.pesan).show();
                        $("#Loading_AddSpkBeli").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddSpkBeli').prop('disabled', false);
                        $('#BtnClose_AddSpkBeli').prop('disabled', false);
                    }
                }
            });
        });

        //delete
        $('#Form_DelBeli').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelBeli").click(); 
        });

        $("#BtnSave_DelBeli").click(function () {
            var form_data = new FormData();

            //default
            form_data.append('IdProjectDefault_FormDelBeli', $("#IdProjectDefault_FormDelBeli").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDelBeli").val());

            //tele
            form_data.append('NmProjectDefault_FormDelBeli', $("#NmProjectDefault_FormDelBeli").val());
            form_data.append('TelegramNotifDefault_FormDelBeli', $("#TelegramNotifDefault_FormDelBeli").val());

            //content
            form_data.append('IdAlatReqDt_FormDelBeli', $("#IdAlatReqDt_FormDelBeli").val());
            form_data.append('IdSpkAlatbeliHd_FormDelBeli', $("#IdSpkAlatbeliHd_FormDelBeli").val());
            form_data.append('NmSupplier_FormDelBeli', $("#NmSupplier_FormDelBeli").val());


            $("#Loading_DelBeli").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkBeli/Save_DelSpk.php',
                data: form_data,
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
                    $("#Loading_DelBeli").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelBeli").modal('hide'); 
                    } else {
                        $("#PesanError_DelBeli").html(response.pesan).show();
                        $("#Loading_DelBeli").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //============> Create SPK Sewa
        //Add
        $('#Form_AddSpkSewa').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddSpkSewa").click(); 
        });

        $("#BtnSave_AddSpkSewa").click(function () {
            $('#BtnSave_AddSpkSewa').prop('disabled', true);
            $('#BtnClose_AddSpkSewa').prop('disabled', true);
            $("#Loading_AddSpkSewa").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkSewa/Save_AddSpkSewa?nocache=" + new Date();

            //default
            form_data.append('IdProjectDefault_FormAddSpkSewa', $("#IdProjectDefault_FormAddSpkSewa").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormAddSpkSewa").val());

            //tele
            form_data.append('NmProjectDefault_FormAddSpkSewa', $("#NmProjectDefault_FormAddSpkSewa").val());
            form_data.append('TelegramNotifDefault_FormAddSpkSewa', $("#TelegramNotifDefault_FormAddSpkSewa").val());

            //content
            form_data.append('IdTrRapHd_FormAddSpkSewa', $("#IdTrRapHd_FormAddSpkSewa").val());
            form_data.append('TglSpkSewaHd_FormAddSpkSewa', $("#TglSpkSewaHd_FormAddSpkSewa").val());
            form_data.append('IdSupplier_FormAddSpkSewa', $("#IdSupplier_FormAddSpkSewa").val());
            form_data.append('IdMsAlat_FormAddSpkSewa', $("#IdMsAlat_FormAddSpkSewa").val());
            form_data.append('AwalSewa_FormAddSpkSewa', $("#AwalSewa_FormAddSpkSewa").val());
            form_data.append('AkhirSewa_FormAddSpkSewa', $("#AkhirSewa_FormAddSpkSewa").val());
            form_data.append('KetSpkSewaHd_FormAddSpkSewa', $("#KetSpkSewaHd_FormAddSpkSewa").val());
            form_data.append('IdAlatReqDt_FormAddSpkSewa', $("#IdAlatReqDt_FormAddSpkSewa").val());
            form_data.append('a_KdMsCoaProjectDt', $("#KdMsCoaProjectDt_FormAddSpkSewa").val());

            form_data.append('a_IdPaymentTerm', $("#IdPaymentTerm_FormAddSpkSewa").val());
            form_data.append('a_KetPayTerm', $("#KetPayTerm_FormAddSpkSewa").val());

            $("#Loading_AddSpkSewa").show();

            $.ajax({
                type: 'POST',
                url: url,
                data: form_data,
                processData: false,
                contentType: false,
                cache: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddSpkSewa").hide();

                    if (response.status == "sukses") { 
                        window.location.href = 'media?page=c299&'+response.pesan
                    } else {
                        $("#PesanError_AddSpkSewa").html(response.pesan).show();
                        $("#Loading_AddSpkSewa").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddSpkSewa').prop('disabled', false);
                        $('#BtnClose_AddSpkSewa').prop('disabled', false);
                    }
                }
            });
        });

        //delete
        $('#Form_DelSewa').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelSewa").click(); 
        });

        $("#BtnSave_DelSewa").click(function () {
            var form_data = new FormData();

            //default
            form_data.append('IdProjectDefault_FormDelSewa', $("#IdProjectDefault_FormDelSewa").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDelSewa").val());

            //tele
            form_data.append('NmProjectDefault_FormDelSewa', $("#NmProjectDefault_FormDelSewa").val());
            form_data.append('TelegramNotifDefault_FormDelSewa', $("#TelegramNotifDefault_FormDelSewa").val());

            //content
            form_data.append('IdAlatReqDt_FormDelSewa', $("#IdAlatReqDt_FormDelSewa").val());
            form_data.append('IdSpkSewaHd_FormDelSewa', $("#IdSpkSewaHd_FormDelSewa").val());
            form_data.append('NmSupplier_FormDelSewa', $("#NmSupplier_FormDelSewa").val());


            $("#Loading_DelSewa").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkSewa/Save_DelSpk.php',
                data: form_data,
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
                    $("#Loading_DelSewa").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelSewa").modal('hide'); 
                    } else {
                        $("#PesanError_DelSewa").html(response.pesan).show();
                        $("#Loading_DelSewa").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //============> Create SPK Maintenance
        //Add
        $('#Form_AddSpkMaintain').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddSpkMaintain").click(); 
        });

        $("#BtnSave_AddSpkMaintain").click(function () {
            $('#BtnSave_AddSpkMaintain').prop('disabled', true);
            $('#BtnClose_AddSpkMaintain').prop('disabled', true);
            $("#Loading_AddSpkMaintain").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkMaintain/Save_AddSpkMaintain?nocache=" + new Date();

            //default
            form_data.append('IdProjectDefault_FormAddSpkMaintain', $("#IdProjectDefault_FormAddSpkMaintain").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDelSewa").val());

            //content
            form_data.append('NmProjectDefault_FormAddSpkMaintain', $("#NmProjectDefault_FormAddSpkMaintain").val());
            form_data.append('PakaiBudgeting_FormAddSpkMaintain', $("#PakaiBudgeting_FormAddSpkMaintain").val());
            form_data.append('IdTrRapHd_FormAddSpkMaintain', $("#IdTrRapHd_FormAddSpkMaintain").val());
            form_data.append('TglSpkMaintainHd_FormAddSpkBeli', $("#TglSpkMaintainHd_FormAddSpkBeli").val());
            form_data.append('IdSupplier_FormAddSpkMaintain', $("#IdSupplier_FormAddSpkMaintain").val());
            form_data.append('IdCurrency_FormAddSpkMaintain', $("#IdCurrency_FormAddSpkMaintain").val());
            form_data.append('KetAlatbeliHd_FormAddSpkMaintain', $("#KetAlatbeliHd_FormAddSpkMaintain").val());
            form_data.append('IdAlatReqDt_FormAddSpkMaintain', $("#IdAlatReqDt_FormAddSpkMaintain").val());
            form_data.append('KdMsCoaProjectHd_FormAddSpkMaintain', $("#KdMsCoaProjectHd_FormAddSpkMaintain").val());

            form_data.append('a_KetAlatReqDt', $("#KetAlatReqDt_FormAddSpkMaintain").val());

            //term
            form_data.append('a_IdPaymentTerm', $("#IdPaymentTerm_FormAddSpkMaintain").val());
            form_data.append('a_KetPayTerm', $("#KetPayTerm_FormAddSpkMaintain").val());

            $("#Loading_AddSpkMaintain").show();

            $.ajax({
                type: 'POST',
                url: url,
                data: form_data,
                processData: false,
                contentType: false,
                cache: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddSpkMaintain").hide();

                    if (response.status == "sukses") { 
                        window.location.href = 'media?page=c292&'+response.pesan
                    } else {
                        $("#PesanError_AddSpkMaintain").html(response.pesan).show();
                        $("#Loading_AddSpkMaintain").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddSpkMaintain').prop('disabled', false);
                        $('#BtnClose_AddSpkMaintain').prop('disabled', false);
                    }
                }
            });
        });

        //delete
        $('#Form_DelMaintain').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelMaintain").click(); 
        });

        $("#BtnSave_DelMaintain").click(function () {
            var form_data = new FormData();

            //default
            form_data.append('IdProjectDefault_FormDelBeli', $("#IdProjectDefault_FormDelMaintain").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDelSewa").val());

            //tele
            form_data.append('NmProjectDefault_FormDelBeli', $("#NmProjectDefault_FormDelMaintain").val());
            form_data.append('TelegramNotifDefault_FormDelBeli', $("#TelegramNotifDefault_FormDelMaintain").val());

            //content
            form_data.append('IdAlatReqDt_FormDelBeli', $("#IdAlatReqDt_FormDelMaintain").val());
            form_data.append('IdSpkAlatbeliHd_FormDelBeli', $("#IdSpkMainAlatHd_FormDelMaintain").val());
            form_data.append('NmSupplier_FormDelBeli', $("#NmSupplier_FormDelMaintain").val());


            $("#Loading_DelMaintain").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/RequestList/CreateSpkMaintain/Save_DelSpkMaintain.php',
                data: form_data,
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
                    $("#Loading_DelMaintain").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelMaintain").modal('hide'); 
                    } else {
                        $("#PesanError_DelMaintain").html(response.pesan).show();
                        $("#Loading_DelMaintain").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });



        //RETUR
        //==========> Create retur
        $('#Form_AddSpkRtr').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddSpkRtr").click(); 
        });

        $("#BtnSave_AddSpkRtr").click(function () {
            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/SpkReturn/Save_AddSpkRtr?nocache=" + new Date();

            //default
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddSpkRtr").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormAddSpkRtr").val());

            //content
            form_data.append('a_SpkTipe', $("#SpkTipe_FormAddSpkRtr").val());
            form_data.append('a_IdSupplier', $("#IdSupplier_FormAddSpkRtr").val());
            form_data.append('a_IdSpk', $("#IdSpk_FormAddSpkRtr").val());
            form_data.append('a_AlasanRetur', $("#AlasanRetur_FormAddSpkRtr").val());
            

            form_data.append('a_JumlahDataSpkDt', $("#JumlahDataSpkDt_FormAddSpkRtr").val());
            var JumlahDataAjax = $("#JumlahDataSpkDt_FormAddSpkRtr").val();

            for(i=1; i<=JumlahDataAjax; i++){
                form_data.append('a_QtyRetur' + i, $("#QtyRetur_FormAddSpkRtr-" + i).val());
                form_data.append('a_IdSpkDt' + i, $("#IdSpkDt_FormAddSpkRt-" + i).val()); 

                form_data.append('a_IdPpnDt' + i, $("#IdPpnDt_FormAddSpkRt-" + i).val());
                form_data.append('a_IdPphDt' + i, $("#IdPphDt_FormAddSpkRt-" + i).val());

                form_data.append('a_DppSatuanDt' + i, $("#DppSatuanDt_FormAddSpkRt-" + i).val());
                form_data.append('a_SubtotalDpp' + i, $("#SubtotalDpp_FormAddSpkRt-" + i).val());
                form_data.append('a_NilaiPpnDt' + i, $("#NilaiPpnDt_FormAddSpkRt-" + i).val());
                form_data.append('a_NilaiPphDt' + i, $("#NilaiPphDt_FormAddSpkRt-" + i).val());

                form_data.append('a_LineNetRetur' + i, $("#LineNetRetur_FormAddSpkRt-" + i).val());
                form_data.append('a_KdMsCoaProjectDt' + i, $("#KdMsCoaProjectDt_FormAddSpkRt-" + i).val());
            }


            $("#Loading_AddSpkRtr").show();

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddSpkRtr").hide();

                    if (response.status == "sukses") { 

                        Swal.fire({
                            position: "top-end",
                            icon: 'success',
                            title: 'Success',
                            timer: 3000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            toast: true,
                            color: "#ffffff",
                            html: `<b>${response.pesan}</b>`,
                            customClass: {
                                popup: 'swal2-custom-popup'
                            }
                        });

                        $("#view").html(response.html);
                        $("#Form_AddSpkRtr").modal('hide');
                        $("#form input, #form select").val(""); 
                        $("#pesan-sukses").hide();
                    } else {
                        $("#PesanError_AddSpkRtr").html(response.pesan).show();
                        $("#Loading_AddSpkRtr").hide();
                    }
                }
            });
        });

        //approve retur
        $('#Form_ApproveRtr').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ApproveRtr").click(); 
        });

        $("#BtnSave_ApproveRtr").click(function () {
            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/SpkReturn/Save_ApproveRtr?nocache=" + new Date();

            //default
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormApproveRtr").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormApproveRtr").val());

            //content
            form_data.append('a_IdSpk', $("#IdSpkAlatHd_FormApproveRtr").val());
            form_data.append('a_IdAlatReturHd', $("#IdAlatReturHd_FormApproveRtr").val());
            form_data.append('a_HasilValidasi', $("#HasilValidasi").val());
            
            

            $("#Loading_ApproveRtr").show();

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_ApproveRtr").hide();

                    if (response.status == "sukses") { 

                        Swal.fire({
                            position: "top-end",
                            icon: 'success',
                            title: 'Success',
                            timer: 3000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            toast: true,
                            color: "#ffffff",
                            html: `<b>${response.pesan}</b>`,
                            customClass: {
                                popup: 'swal2-custom-popup'
                            }
                        });

                        $("#view").html(response.html);
                        $("#Form_ApproveRtr").modal('hide');
                        $("#form input, #form select").val(""); 
                        $("#pesan-sukses").hide();
                    } else {
                        $("#PesanError_ApproveRtr").html(response.pesan).show();
                        $("#Loading_ApproveRtr").hide();
                    }
                }
            });
        });

        //delete
        $('#Form_DelRtr').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelRtr").click(); 
        });

        $("#BtnSave_DelRtr").click(function () {
            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/SpkReturn/Save_DelRtr?nocache=" + new Date();

            //default
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormDelRtr").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDelRtr").val());

            //content
            form_data.append('a_IdSpk', $("#IdSpkAlatHd_FormDelRtr").val());
            form_data.append('a_IdAlatReturHd', $("#IdAlatReturHd_FormDelRtr").val());
            form_data.append('a_HasilValidasi', $("#HasilValidasi").val());

            $("#Loading_DelRtr").show();

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_DelRtr").hide();

                    if (response.status == "sukses") { 

                        Swal.fire({
                            position: "top-end",
                            icon: 'success',
                            title: 'Success',
                            timer: 3000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            toast: true,
                            color: "#ffffff",
                            html: `<b>${response.pesan}</b>`,
                            customClass: {
                                popup: 'swal2-custom-popup'
                            }
                        });

                        $("#view").html(response.html);
                        $("#Form_DelRtr").modal('hide');
                        $("#form input, #form select").val(""); 
                        $("#pesan-sukses").hide();
                    } else {
                        $("#PesanError_DelRtr").html(response.pesan).show();
                        $("#Loading_DelRtr").hide();
                    }
                }
            });
        });


        //view
        $('#Form_ViewRtr').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ViewRtr").click(); 
        });



});
