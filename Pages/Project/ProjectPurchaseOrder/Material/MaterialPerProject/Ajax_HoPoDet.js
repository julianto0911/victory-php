$(document).ready(function () {

    $("#pesan-sukses").hide();

    //DROP ORDER
    //add DO
        $('#Form_AddNewRequest').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddNewRequest").click(); 
        });

        $("#BtnSave_AddNewRequest").click(function () {
            var data = new FormData();

            
            data.append('KdMsCoaProjectHd', $("#KdMsCoaProjectHd").val());
            data.append('TglPasang', $("#TglPasang").val());
            data.append('IdMsMerek', $("#IdMsMerek").val());
            data.append('IdBarang', $("#IdBarang").val());
            data.append('IdMsItemSat', $("#IdMsItemSat").val());
            data.append('QtyReq', $("#QtyReq").val());
            data.append('KetReq', $("#KetReq").val());
            data.append('IdProjectDefaultForm_1', $("#IdProjectDefaultForm_1").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormAddRequest").val());

            $("#Loading_AddNewRequest").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/Save_AddProjectSide.php',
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
                    $("#Loading_AddNewRequest").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddNewRequest").modal('hide'); 
                    } else {
                        $("#PesanError_AddNewRequest").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

    //sumbit DO
        $('#Form_SubmitPo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_SubmitReqPo").click(); 
        });

        $("#BtnSave_SubmitReqPo").click(function () {
            var data = new FormData();

            //default
            data.append('a_IdProjectDefaultView', $("#IdProjectDefaultView_FormSubmit").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormSubmit").val());


            if($("#CheckDulu_FormSubmit").is(":checked"))
            data.append('a_CheckDulu', $("#CheckDulu_FormSubmit").val());

            data.append('a_KdMsCoaProjectHd', $("#KdMsCoaProjectHd_FormSubmit").val()); 
            data.append('a_TglPasangPoReq', $("#TglPasangPoReq_FormSubmit").val());       
            data.append('a_IdBarangView', $("#IdBarangView_FormSubmit").val());    
            data.append('a_NmBarangView', $("#NmBarangView_FormSubmit").val());  
                    
            data.append('a_QtyPoReqView', $("#QtyPoReqView_FormSubmit").val());
            data.append('a_KetPoReqView', $("#KetPoReqView_FormSubmit").val());

            data.append('a_IdPoReqDtView', $("#IdPoReqDtView_FormSubmit").val());
    
            $("#Loading_SubmitReqPo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/Save_SubmitDo.php',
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
                    $("#Loading_SubmitReqPo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_SubmitPo").modal('hide'); 
                    } else {
                        $("#PesanError_SubmitReqPo").html(response.pesan).show();
                        $("#Loading_SubmitReqPo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

    //Ubsumbit DO
        $('#Form_UnsubmitPo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_UnsubmitReqPo").click(); 
        });

        $("#BtnSave_UnsubmitReqPo").click(function () {
            var data = new FormData();

            //default
            data.append('a_IdProjectDefaultView', $("#IdProjectDefaultView_FormUnsubmit").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormUnsubmit").val());


            if($("#CheckDulu_FormUnsubmit").is(":checked"))
            data.append('a_CheckDulu', $("#CheckDulu_FormUnsubmit").val());

            data.append('a_KdMsCoaProjectHd', $("#KdMsCoaProjectHd_FormUnsubmit").val()); 
            data.append('a_TglPasangPoReq', $("#TglPasangPoReq_FormUnsubmit").val());
            data.append('a_IdBarangView', $("#IdBarangView_FormUnsubmit").val());
            data.append('a_NmBarangView', $("#NmBarangView_FormUnsubmit").val());
            data.append('a_QtyPoReqView', $("#QtyPoReqView_FormUnsubmit").val());
            data.append('a_KetPoReqView', $("#KetPoReqView_FormUnsubmit").val());
            data.append('a_IdPoReqDtView', $("#IdPoReqDtView_FormUnsubmit").val());
    

            $("#Loading_UnsubmitReqPo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/Save_UnsubmitDo.php',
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
                    $("#Loading_UnsubmitReqPo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_UnsubmitPo").modal('hide'); 
                    } else {
                        $("#PesanError_UnsubmitReqPo").html(response.pesan).show();
                        $("#Loading_UnsubmitReqPo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

    //PM Response
        $('#Form_ApprReqPo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ApprReqPo").click(); 
        });
        
        //reject
        $("#BtnSave_RejectReqPo").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefaultView_FormApp', $("#IdProjectDefaultView_FormApp").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormApp").val());

            //content
            data.append('KdMsCoaProjectHd_FormApp', $("#KdMsCoaProjectHd_FormApp").val()); 
            data.append('TglPasangPoReq_FormApp', $("#TglPasangPoReq_FormApp").val());       
            data.append('IdBarangView_FormApp', $("#IdBarangView_FormApp").val());    
            data.append('NmBarangView_FormApp', $("#NmBarangView_FormApp").val());  
            data.append('QtyPoReqView_FormApp', $("#QtyPoReqView_FormApp").val());
            data.append('KetPoReqView_FormApp', $("#KetPoReqView_FormApp").val());
            data.append('IdPoReqDtView_FormApp', $("#IdPoReqDtView_FormApp").val());
            data.append('a_AlasanTolak', $("#AlasanTolak_FormApp").val());

            $("#Loading_ApprReqPo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/Save_RejectProjectSide.php',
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
                    $("#Loading_ApprReqPo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ApprReqPo").modal('hide'); 
                    } else {
                        $("#PesanError_ApprReqPo").html(response.pesan).show();
                        $("#Loading_ApprReqPo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //approve
        $("#BtnSave_ApprReqPo").click(function () {
            var data = new FormData();
            
            //default 
            data.append('IdProjectDefaultView_FormApp', $("#IdProjectDefaultView_FormApp").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormApp").val());

            //content
            if($("#CheckDulu_FormApp").is(":checked"))
            data.append('CheckDulu_FormApp', $("#CheckDulu_FormApp").val());

            data.append('KdMsCoaProjectHd_FormApp', $("#KdMsCoaProjectHd_FormApp").val()); 
            data.append('TglPasangPoReq_FormApp', $("#TglPasangPoReq_FormApp").val());       
            data.append('IdBarangView_FormApp', $("#IdBarangView_FormApp").val());    
            data.append('NmBarangView_FormApp', $("#NmBarangView_FormApp").val());  
            data.append('QtyPoReqView_FormApp', $("#QtyPoReqView_FormApp").val());
            data.append('KetPoReqView_FormApp', $("#KetPoReqView_FormApp").val());
            data.append('IdPoReqDtView_FormApp', $("#IdPoReqDtView_FormApp").val());
    
            $("#Loading_ApprReqPo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/Save_ApprProjectSide.php',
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
                    $("#Loading_ApprReqPo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ApprReqPo").modal('hide'); 
                    } else {
                        $("#PesanError_ApprReqPo").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

    //Edit DO
        $('#Form_EditReqPo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditReqPo").click(); 
        });

        $("#BtnSave_EditReqPo").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefaultView_FormEdit', $("#IdProjectDefaultView_FormEdit").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormEdit").val());

            //contetn
            data.append('KdMsCoaProjectHd_FormEdit', $("#KdMsCoaProjectHd_FormEdit").val()); 
            data.append('TglPasangPoReq_FormEdit', $("#TglPasangPoReq_FormEdit").val());       
            data.append('IdBarangView_FormEdit', $("#IdBarangView_FormEdit").val());    
            data.append('NmBarangView_FormEdit', $("#NmBarangView_FormEdit").val());
            data.append('QtyPoReqView_FormEdit', $("#QtyPoReqView_FormEdit").val());
            data.append('KetPoReqView_FormEdit', $("#KetPoReqView_FormEdit").val());
            data.append('IdPoReqDtView_FormEdit', $("#IdPoReqDtView_FormEdit").val());
        
            $("#Loading_EditReqPo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/Save_EditProjectSide.php',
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
                    $("#Loading_EditReqPo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_EditReqPo").modal('hide'); 
                    } else {
                        $("#PesanError_EditReqPo").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

    //Delete DO
        $('#Form_DeleteReqPo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditReqPo").click(); 
        });

        $("#BtnSave_DeleteReqPo").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefaultView_FormDel', $("#IdProjectDefaultView_FormDel").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDel").val());

            //kontent
            data.append('KdMsCoaProjectHd_FormDel', $("#KdMsCoaProjectHd_FormDel").val()); 
            data.append('TglPasangPoReq_FormDel', $("#TglPasangPoReq_FormDel").val());       
            data.append('IdBarangView_FormDel', $("#IdBarangView_FormDel").val());    
            data.append('NmBarangView_FormDel', $("#NmBarangView_FormDel").val());  
            data.append('QtyPoReqView_FormDel', $("#QtyPoReqView_FormDel").val());
            data.append('KetPoReqView_FormDel', $("#KetPoReqView_FormDel").val());
            data.append('IdPoReqDtView_FormDel', $("#IdPoReqDtView_FormDel").val());
    
            $("#Loading_DeleteReqPo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/Save_DeleteProjectSide.php',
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
                    $("#Loading_DeleteReqPo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DeleteReqPo").modal('hide'); 
                    } else {
                        $("#PesanError_DeleteReqPo").html(response.pesan).show();
                        $("#Loading_DeleteReqPo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });



    //KOMPARASI
        //Add New Komparasi
        $('#Form_KomparasiHarga').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_KomparasiHarga").click(); 
        });

        $("#BtnSave_KomparasiHarga").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefaultView_FormKomparasi', $("#IdProjectDefaultView_FormKomparasi").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDel").val());
            
            //contetn
            data.append('IdPoReqDtView_FormKomparasi', $("#IdPoReqDtView_FormKomparasi").val());    
            data.append('IdBarang_FormKomparasi', $("#IdBarang_FormKomparasi").val());
            data.append('NmBarangView_FormKomparasi', $("#NmBarangView_FormKomparasi").val());
            data.append('IdMsMerekView_FormKomparasi', $("#IdMsMerekView_FormKomparasi").val());
            data.append('QtyPoReqView_FormKomparasi', $("#QtyPoReqView_FormKomparasi").val());
            data.append('IdMsItemSatView_FormKomparasi', $("#IdMsItemSatView_FormKomparasi").val());
            data.append('IdSupplier', $("#IdSupplier").val());
            data.append('HargaSatKomparasi', $("#HargaSatKomparasi").val());
            data.append('LinkBarang', $("#LinkBarang").val());
            data.append('KetKomparasi', $("#KetKomparasi").val());
            data.append('ReadyIndent', $("#ReadyIndent").val());

            data.append('IdPpn', $("#IdPpn").val());

            $("#Loading_KomparasiHarga").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Komparasi/Save_KomparasiHarga.php',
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
                    $("#Loading_KomparasiHarga").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_KomparasiHarga").modal('hide'); 
                    } else {
                        $("#PesanError_KomparasiHarga").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });

        //delete komparasi
        $('#Form_DelKomHarga').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelKomHarga").click(); 
        });
    
        $("#BtnSave_DelKomHarga").click(function () {
            var data = new FormData();

            //default
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDelKom").val());
            data.append('IdProjectKomparasi_FormDelKom', $("#IdProjectKomparasi_FormDelKom").val());

            //contetn
            data.append('IdKomparasiView_FormDelKom', $("#IdKomparasiView_FormDelKom").val());
            data.append('IdBarang_FormDelKom', $("#IdBarang_FormDelKom").val());
            data.append('NmsupplierKom_FormDelKom', $("#NmsupplierKom_FormDelKom").val());
            data.append('IdPoReqDtKomp_FormKomparasi', $("#IdPoReqDtKomp_FormKomparasi").val());

            
            
            $("#Loading_DelKomHarga").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Komparasi/Save_DeleteKomparasiHarga.php',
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
                    $("#Loading_DelKomHarga").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelKomHarga").modal('hide'); 
                    } else {
                        $("#PesanError_DelKomHarga").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });

        //Reject komparasi
        $('#Form_RejectOrder').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_RejectOrder").click(); 
        });
    
        $("#BtnSave_RejectOrder").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefaultView_FormRejectOrder', $("#IdProjectDefaultView_FormRejectOrder").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormRejectOrder").val());


            //kontent
            data.append('IdPoReqDtView_FormRejectOrder', $("#IdPoReqDtView_FormRejectOrder").val());                
            data.append('IdBarang_FormRejectOrder', $("#IdBarang_FormRejectOrder").val());
            data.append('NmBarangView_FormRejectOrder', $("#NmBarangView_FormRejectOrder").val());
            data.append('a_AlasanTolak', $("#AlasanTolak_FormRejectOrder").val());

            //tele
            data.append('NmProject_FormRejectOrder', $("#NmProject_FormRejectOrder").val());
            data.append('TelegramNotif_FormRejectOrder', $("#TelegramNotif_FormRejectOrder").val());
            
            $("#Loading_RejectOrder").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Komparasi/Save_RejectOrder.php',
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
                    $("#Loading_RejectOrder").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_RejectOrder").modal('hide'); 
                    } else {
                        $("#PesanError_RejectOrder").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });


    //PURCHASE ORDER

        //add po
        $('#Form_AddPo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddPo").click(); 
        });

        $("#BtnSave_AddPo").click(function () {
            var data = new FormData();

            //default
            data.append('IdProject_Default_Form', $("#IdProject_Default_Form").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_Default_Form").val());

            //konten
            data.append('a_KdMsCoaProjectHd', $("#KdMsCoaProjectHd_FormAdd").val());
            data.append('IdSupplierAddPo', $("#IdSupplierAddPo").val());
            data.append('ShipTo', $("#ShipTo").val());
            data.append('Ppn', $("#Ppn").val());
            data.append('PphId', $("#Pph").val());
            data.append('IdPaymentTerm', $("#IdPaymentTerm").val());
            data.append('TermPaymentPersen', $("#TermPaymentPersen").val());
            data.append('TermPaymentHari', $("#TermPaymentHari").val());
            data.append('CatatanPoHd', $("#CatatanPoHd").val());
            data.append('TglPoHd_FormAdd', $("#TglPoHd_FormAdd").val());
            data.append('IdCurrencyAddPo', $("#IdCurrencyAddPo").val());
            data.append('a_IdEmployee', $("#IdEmployee").val());

            //tele
            data.append('TelegramNotif_Default_Form', $("#TelegramNotif_Default_Form").val());
            
            
            $("#Loading_AddPo").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Save_AddPo.php',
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
                    $("#Loading_AddPo").hide();

                    if (response.status == "sukses") { 
                        window.location.href = 'media?page=J101&'+response.pesan
                        /*
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddPo").modal('hide'); 
                        */
                    } else {
                        $("#PesanError_AddPo").html(response.pesan).show();
                        $("#Loading_AddPo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });

        //delete main po
        $('#Form_DeletePo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DeletePo").click(); 
        });
    
        $("#BtnSave_DeletePo").click(function () {
            var data = new FormData();

            //defai;lt
            data.append('a_IdProject', $("#IdProject_form_DeletePo").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_form_DeletePo").val());

            //content
            if($("#CheckDulu_form_DeletePo").is(":checked"))
            data.append('CheckDulu_form_DeletePo', $("#CheckDulu_form_DeletePo").val());

            data.append('IdPoHd_form_DeletePo', $("#IdPoHd_form_DeletePo").val());
           
            $("#Loading_DeletePo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Save_DeletePo.php',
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
                    $("#Loading_DeletePo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DeletePo").modal('hide'); 
                    } else {
                        $("#PesanError_DeletePo").html(response.pesan).show();
                        $("#Loading_DeletePo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });

        //posting po
        $('#Form_PostPo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostPo").click(); 
        });
    
        $("#BtnSave_PostPo").click(function () {
            var data = new FormData();

            //default
            data.append('a_IdProject', $("#IdProject_form_posting").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_form_posting").val());

            //content
            if($("#CheckDulu_form_posting").is(":checked"))
            data.append('CheckDulu_form_posting', $("#CheckDulu_form_posting").val());

            data.append('IdPoHd_form_posting', $("#IdPoHd_form_posting").val());

            //telegram
            data.append('TelegramNotif_form_posting', $("#TelegramNotif_form_posting").val());
            data.append('NmProject_form_posting', $("#NmProject_form_posting").val());
            
            $("#Loading_PostPo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Save_PostingPo.php',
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
                    $("#Loading_PostPo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_PostPo").modal('hide'); 
                    } else {
                        $("#PesanError_PostPo").html(response.pesan).show();
                        $("#Loading_PostPo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });

        //RESPONSE OD
        //approval OD
        $('#Form_ApprovePo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ApprovePo").click(); 
        });
    
        $("#BtnSave_ApprovePo").click(function () {
            var data = new FormData();

            //default
            data.append('a_IdProject', $("#IdProject_form_approve").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_form_approve").val());

            //contgetn
            if($("#CheckDulu_form_approve").is(":checked"))
            data.append('CheckDulu_form_approve', $("#CheckDulu_form_approve").val());

            data.append('IdPoHd_form_approve', $("#IdPoHd_form_approve").val());

            //telegram
            data.append('TelegramNotif_form_approve', $("#TelegramNotif_form_approve").val());
            data.append('NmProject_form_approve', $("#NmProject_form_approve").val());
            
            $("#Loading_ApprovePo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Save_ApprovePo.php',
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
                    $("#Loading_ApprovePo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ApprovePo").modal('hide'); 
                    } else {
                        $("#PesanError_ApprovePo").html(response.pesan).show();
                        $("#Loading_ApprovePo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });

        $("#BtnSave_RejectOd").click(function () {
            var data = new FormData();

            //default
            data.append('a_IdProject', $("#IdProject_form_approve").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_form_approve").val());

            //Alasan tolak
            data.append('a_AlasanTolak', $("#AlasanTolak").val());

            data.append('IdPoHd_form_approve', $("#IdPoHd_form_approve").val());

            //telegram
            data.append('TelegramNotif_form_approve', $("#TelegramNotif_form_approve").val());
            data.append('NmProject_form_approve', $("#NmProject_form_approve").val());
            
            $("#Loading_ApprovePo").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Save_RejectPo.php',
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
                    $("#Loading_ApprovePo").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ApprovePo").modal('hide'); 
                    } else {
                        $("#PesanError_ApprovePo").html(response.pesan).show();
                        $("#Loading_ApprovePo").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });



    //PO RETURN
        //add po R
        $('#Form_AddRtr').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddRtr").click(); 
        });

        $("#BtnSave_AddRtr").click(function () {
            var data = new FormData();

            //default
            data.append('a_IdProjectDefaultView', $("#IdProject_FormAddRtr").val());
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormAddRtr").val());

            //content
            data.append('a_IdSupplier', $("#IdSupplier_FormAdd").val()); 
            data.append('a_IdPoHd', $("#IdPoHd_FormAdd").val());       
    
            $("#Loading_AddRtr").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/PoReturn/Save_AddRtr.php',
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
                    $("#Loading_AddRtr").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddRtr").modal('hide'); 
                    } else {
                        $("#PesanError_AddRtr").html(response.pesan).show();
                        $("#Loading_AddRtr").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

    
    //DIRECT PO
        //add tanggal
        $('#Form_AddTanggal').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddTanggal").click(); 
        });

        $("#BtnSave_AddTanggal").click(function () {
            $('#BtnSave_AddTanggal').prop('disabled', true);
            $('#BtnClose_AddTanggal').prop('disabled', true);
            $("#Loading_AddTanggal").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Save_AddTgl?nocache=" + new Date();

            //default
            form_data.append('a_IdProject', $("#IdProject_FormAddTanggal").val()); 
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormAddTanggal").val()); 
            form_data.append('a_NmProject', $("#NmProject_FormAddTanggal").val()); 
    
            //kontent
            form_data.append('a_TglDoc', $("#TglDoc_FormAdd").val());
                        
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddTanggal").hide();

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
                        $("#Form_AddTanggal").modal('hide');
                        $("#form input, #form select").val(""); 

                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddTanggal').prop('disabled', false);
                        $('#BtnClose_AddTanggal').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_AddTanggal").html(response.pesan).show();
                        $("#Loading_AddTanggal").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddTanggal').prop('disabled', false);
                        $('#BtnClose_AddTanggal').prop('disabled', false);
                    }
                }
            });
        });


        //delete calender
        $('#Form_DelKalender').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelKalender").click(); 
        });

        $("#BtnSave_DelKalender").click(function () {
            var data = new FormData();

            //default
            data.append('a_IdProject', $("#IdProject_FormDelKalender").val()); 
            data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormDelKalender").val()); 
            data.append('a_NmProject', $("#NmProject_FormDelKalender").val()); 

            //content
            data.append('TglDoc_FormDelKalender', $("#TglDoc_FormDelKalender").val()); 
            data.append('IdPrelimTgl_FormDelKalender', $("#IdPrelimTgl_FormDelKalender").val());            

            if($("#Check_FormDelKalender").is(":checked"))
                data.append('Check_FormDelKalender', $("#Check_FormDelKalender").val());
            
            $("#Loading_DelKalender").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/Save_DelKalender.php',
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
                    $("#Loading_DelKalender").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelKalender").modal('hide'); 
                    } else {
                        $("#PesanError_DelKalender").html(response.pesan).show();
                        $("#Loading_DelKalender").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //add reimburse
        $('#Form_AddReim').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddReim").click(); 
        });

        $("#BtnSave_AddReim").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefault_FormReim', $("#IdProjectDefault_FormReim").val()); 
            data.append('a_PakaiRap', $("#PakaiRapDefault_FormReim").val()); 
            data.append('a_NmProject', $("#NmProjectDefault_FormReim").val()); 
            

            //content
            data.append('JumlahData', $("#JumlahData").val());
            var JumlahDataAjax = $("#JumlahData").val();

            for(i=1; i<=JumlahDataAjax; i++){
                if($("#IdPrelimReqDt-" + i).is(":checked"))
                    data.append('IdPrelimReqDt' + i, $("#IdPrelimReqDt-" + i).val());
                    data.append('JumlahKeluar'+i, $("#JumlahKeluar-" + i).val());
            }
            
            $("#Loading_AddReim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/Reimburse/Save_AddReim.php',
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
                    $("#Loading_AddReim").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddReim").modal('hide'); 
                    } else {
                        $("#PesanError_AddReim").html(response.pesan).show();
                        $("#Loading_AddReim").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //submit reimburse
        $('#Form_SubmitReim').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_SubmitReim").click(); 
        });

        $("#BtnSave_SubmitReim").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefault_FormSubmitReim', $("#IdProjectDefault_FormSubmitReim").val()); 
            data.append('a_PakaiRap', $("#PakaiRapDefault_FormSubmitReim").val()); 
            data.append('a_NmProject', $("#NmProject_FormSubmitReim").val()); 

            //content
            data.append('IdPrelimReqHd_FormSubmitReim', $("#IdPrelimReqHd_FormSubmitReim").val());
            data.append('NilaiValidasi_Form', $("#NilaiValidasi_Form").val());
                    
            $("#Loading_SubmitReim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/Reimburse/Save_SubmitReim.php',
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
                    $("#Loading_SubmitReim").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_SubmitReim").modal('hide'); 
                    } else {
                        $("#PesanError_SubmitReim").html(response.pesan).show();
                        $("#Loading_SubmitReim").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //Delete reimburse
        $('#Form_DelReim').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelReim").click(); 
        });

        $("#BtnSave_DelReim").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefault_FormDelReim', $("#IdProjectDefault_FormDelReim").val()); 
            data.append('a_PakaiRap', $("#PakaiRapDefault_FormDelReim").val()); 
            data.append('a_NmProject', $("#NmProject_FormDelReim").val()); 

            //content
            data.append('IdPrelimReqHd_FormDelReim', $("#IdPrelimReqHd_FormDelReim").val());
            data.append('NilaiValidasi_Form', $("#NilaiValidasi_Form").val());
            
            
            $("#Loading_DelReim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/Reimburse/Save_DeleteReim.php',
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
                    $("#Loading_DelReim").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelReim").modal('hide'); 
                    } else {
                        $("#PesanError_DelReim").html(response.pesan).show();
                        $("#Loading_DelReim").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });



    //SALES
        //create new sales
        $('#Form_AddSales').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddSales").click(); 
        });

        $("#BtnSave_AddSales").click(function () {
            $('#BtnSave_AddSales').prop('disabled', true);
            $('#BtnClose_AddSales').prop('disabled', true);
            $("#Loading_AddSales").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Save_AddSales?nocache=" + new Date();
            
            //default
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddSales").val());
            form_data.append('a_PakaiRapDefault', $("#PakaiRapDefault_FormAddSales").val());

            //konten
            form_data.append('a_IdCustomer', $("#IdCustomer_FormAddSales").val());

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddSales").hide();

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

                        window.location.href = 'media?page=J501&'+response.pesan
                    } else {
                        $("#PesanError_AddSales").html(response.pesan).show();
                        $("#Loading_AddSales").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddSales').prop('disabled', false);
                        $('#BtnClose_AddSales').prop('disabled', false);
                    }
                }
            });
        });









});