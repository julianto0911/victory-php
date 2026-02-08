$(document).ready(function () {

    $("#pesan-sukses").hide();

    //OPNAME
        //Approve Opname
            $('#Form_ApproveOpname').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_ApproveOpname").click(); 
            });

            $("#BtnSave_ApproveOpname").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefaultForm', $("#IdProjectDefault_DefaultFormApprove").val());
                data.append('TabWindowDefault', $("#TabWindowDefault_FormApprove").val());
                data.append('AsalTransaksi_FormApprove', $("#AsalTransaksi_FormApprove").val());
                data.append('IdTaskHd_FormApprove', $("#IdTaskHd_FormApprove").val());
                data.append('IdSpkUpahHd_DefaultFormApprove', $("#IdSpkUpahHd_DefaultFormApprove").val()); 
                
                //header 
                data.append('IdOpnameUpahHd_FormApprove', $("#IdOpnameUpahHd_FormApprove").val()); 
            

                if($("#CheckDulu_FormApprove").is(":checked"))
                data.append('CheckDulu_FormApprove', $("#CheckDulu_FormApprove").val());
            
                //notif
                data.append('NmProject_FormApprove', $("#NmProject_FormApprove").val()); 
                data.append('TelegramNotif_FormApprove', $("#TelegramNotif_FormApprove").val()); 
                
                $("#Loading_ApproveOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/HoSide/Upah/DetailUpah/SuratPerintahKerja/Monitoring/Opname/Save_ApproveOpname.php',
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
                        $("#Loading_ApproveOpname").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_ApproveOpname").modal('hide'); 
                        } else {
                            $("#PesanError_ApproveOpname").html(response.pesan).show();
                            $("#Loading_ApproveOpname").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
        
            $("#BtnSave_RejectOpname").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefaultForm', $("#IdProjectDefault_DefaultFormApprove").val());
                data.append('TabWindowDefault', $("#TabWindowDefault_FormApprove").val());
                data.append('AsalTransaksi_FormApprove', $("#AsalTransaksi_FormApprove").val());
                data.append('IdTaskHd_FormApprove', $("#IdTaskHd_FormApprove").val());
                data.append('IdSpkUpahHd_DefaultFormApprove', $("#IdSpkUpahHd_DefaultFormApprove").val()); 

                //header 
                data.append('IdOpnameUpahHd_FormApprove', $("#IdOpnameUpahHd_FormApprove").val()); 
                

                if($("#CheckDulu_FormApprove").is(":checked"))
                    data.append('CheckDulu_FormApprove', $("#CheckDulu_FormApprove").val());
                
                //notif
                data.append('NmProject_FormApprove', $("#NmProject_FormApprove").val()); 
                data.append('TelegramNotif_FormApprove', $("#TelegramNotif_FormApprove").val()); 
                
                
                $("#Loading_ApproveOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/HoSide/Upah/DetailUpah/SuratPerintahKerja/Monitoring/Opname/Save_RejectOpname.php',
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
                        $("#Loading_ApproveOpname").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_ApproveOpname").modal('hide'); 
                        } else {
                            $("#PesanError_ApproveOpname").html(response.pesan).show();
                            $("#Loading_ApproveOpname").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
    //TASK
        //add task
            $('#Form_AddTask').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddTask").click(); 
            });
    
            $("#BtnSave_AddTask").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkUpahHd_FormAddTask', $("#IdSpkUpahHd_FormAddTask").val());
                data.append('IdProjectDefault_FormAddTask', $("#IdProjectDefault_FormAddTask").val());
                data.append('AsalTransaksi_FormAddTask', $("#AsalTransaksi_FormAddTask").val());
                data.append('IdTaskHd_FormAddTask', $("#IdTaskHd_FormAddTask").val());
                
                //content
                data.append('IdDivTujuan_FormAddTask', $("#IdDivTujuan_FormAddTask").val());
                data.append('KetTask_FormAddTask', $("#KetTask_FormAddTask").val());
                data.append('IdDivPengirim_FormAddTask', $("#IdDivPengirim_FormAddTask").val());
                data.append('NmProjectDefault_FormAddTask', $("#NmProjectDefault_FormAddTask").val());

                data.append('TagihanPpn_FormAddPay', $("#TagihanPpn_FormAddPay").val());
                data.append('TagihanPph_FormAddPay', $("#TagihanPph_FormAddPay").val());
                data.append('TotalPotonganCn_FormAddPay', $("#TotalPotonganCn_FormAddPay").val());

                

                

                //telegram
                data.append('TelegramNotif_FormAddTask', $("#TelegramNotif_FormAddTask").val());
                
                

                $("#Loading_AddTask").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Task/Save_AddTask.php',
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
                        $("#Loading_AddTask").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_AddTask").modal('hide'); 
                        } else {
                            $("#PesanError_AddTask").html(response.pesan).show();
                            $("#Loading_AddTask").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //del task
            $('#Form_DelTask').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelTask").click(); 
            });

            $("#BtnSave_DelTask").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkUpahHd_FormDelTask', $("#IdSpkUpahHd_FormDelTask").val());
                data.append('IdProjectDefault_FormDelTask', $("#IdProjectDefault_FormDelTask").val());
                data.append('IdDivPengirim_FormDelTask', $("#IdDivPengirim_FormDelTask").val());

                data.append('AsalTransaksi_FormDelTask', $("#AsalTransaksi_FormDelTask").val());
                data.append('IdTaskHd_FormDelTask', $("#IdTaskHd_FormDelTask").val());
        
                //content
                data.append('IdDiv_Asal_FormDelTask', $("#IdDiv_Asal_FormDelTask").val());
                data.append('IdDiv_Tujuan_FormDelTask', $("#IdDiv_Tujuan_FormDelTask").val());
                data.append('KetTaskHd_FormDelTask', $("#KetTaskHd_FormDelTask").val());

                
                

                $("#Loading_DelTask").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Task/Save_DelTask.php',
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
                        $("#Loading_DelTask").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_DelTask").modal('hide'); 
                        } else {
                            $("#PesanError_DelTask").html(response.pesan).show();
                            $("#Loading_DelTask").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
    //DOCUMENTATION
        //Add Document
            $('#Form_AddDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddDoc").click(); 
            });

            $("#BtnSave_AddDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkUpahHd_FormAddDoc', $("#IdSpkUpahHd_FormAddDoc").val());
                data.append('IdProjectDefault_FormAddDoc', $("#IdProjectDefault_FormAddDoc").val());
                data.append('IdDivPengirim_FormAddDoc', $("#IdDivPengirim_FormAddDoc").val());
                data.append('AsalTransaksi_FormAddDoc', $("#AsalTransaksi_FormAddDoc").val());
                
                //content
                data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
                data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);


                $("#Loading_AddDoc").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Dokumentasi/Save_AddDoc.php',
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
                        $("#Loading_AddDoc").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_AddDoc").modal('hide'); 
                        } else {
                            $("#PesanError_AddDoc").html(response.pesan).show();
                            $("#Loading_AddDoc").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //Delete Document
            $('#Form_DelDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelDoc").click(); 
            });
    
            $("#BtnSave_DelDoc").click(function () {
                    var data = new FormData();

                    //defauilet
                    data.append('IdSpkUpahHd_FormDelDoc', $("#IdSpkUpahHd_FormDelDoc").val());
                    data.append('IdProjectDefault_FormDelDoc', $("#IdProjectDefault_FormDelDoc").val());
                    data.append('IdDivPengirim_FormDelDoc', $("#IdDivPengirim_FormDelDoc").val());
                    data.append('AsalTransaksi_FormDelDoc', $("#AsalTransaksi_FormDelDoc").val());
                    
                    //content
                    data.append('IdMsDoc_FormDelDoc', $("#IdMsDoc_FormDelDoc").val());
                    data.append('FileLokasi_FormDelDoc', $("#FileLokasi_FormDelDoc").val());
                    data.append('NmFile_FormDelDoc', $("#NmFile_FormDelDoc").val());
                    data.append('IdTrUpload_FormDelDoc', $("#IdTrUpload_FormDelDoc").val());
                    
        
                    $("#Loading_DelDoc").show();
            
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Dokumentasi/Save_DelDoc.php',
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
                            $("#Loading_DelDoc").hide();
            
                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
            
                                $("#form input, #form select").val(""); 
                                $("#Form_DelDoc").modal('hide'); 
                            } else {
                                $("#PesanError_DelDoc").html(response.pesan).show();
                                $("#Loading_DelDoc").hide();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) { 
                            alert(xhr.responseText); 
                        }
                    });
            });
    
        //Lock Document
            $('#Form_LockDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_LockDoc").click(); 
            });

            $("#BtnSave_LockDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkUpahHd_FormLockDoc', $("#IdSpkUpahHd_FormLockDoc").val());
                data.append('IdProjectDefault_FormLockDoc', $("#IdProjectDefault_FormLockDoc").val());
                data.append('IdDivPengirim_FormLockDoc', $("#IdDivPengirim_FormLockDoc").val());
                data.append('AsalTransaksi_FormLockDoc', $("#AsalTransaksi_FormLockDoc").val());
                
                //content
                data.append('IdMsDoc_FormLockDoc', $("#IdMsDoc_FormLockDoc").val());
                data.append('IdTrUpload_FormLockDoc', $("#IdTrUpload_FormLockDoc").val());
                

                $("#Loading_LockDoc").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Dokumentasi/Save_LockDoc.php',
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
                        $("#Loading_LockDoc").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_LockDoc").modal('hide'); 
                        } else {
                            $("#PesanError_LockDoc").html(response.pesan).show();
                            $("#Loading_LockDoc").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
    //FINANCE
        //Add Payment
            $('#Form_AddPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddPay").click(); 
            });
        
            $("#BtnSave_AddPay").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdProjectDefault_FormAddPay', $("#IdProjectDefault_FormAddPay").val());
                data.append('IdSpkUpahHd_FormAddPay', $("#IdSpkUpahHd_FormAddPay").val());
                data.append('IdTaskHd_FormAddPay', $("#IdTaskHd_FormAddPay").val());
                data.append('AsalTransaksi_FormAddPay', $("#AsalTransaksi_FormAddPay").val());

                 //tele
                data.append('NmProjectDefault_FormAddPay', $("#NmProjectDefault_FormAddPay").val());
                data.append('TelegramNotif_FormAddPay', $("#TelegramNotif_FormAddPay").val());

                //content
                data.append('DppTagihan_FormAddPay', $("#DppTagihan_FormAddPay").val());
                data.append('TotalTagihan_FormAddPay', $("#TotalTagihan_FormAddPay").val());
                data.append('TagihanPpn_FormAddPay', $("#TagihanPpn_FormAddPay").val());
                data.append('TagihanPph_FormAddPay', $("#TagihanPph_FormAddPay").val());
                data.append('TotalPotonganCn_FormAddPay', $("#TotalPotonganCn_FormAddPay").val());
                data.append('TipePembayaran_FormAddPay', $("#TipePembayaran_FormAddPay").val());
                data.append('IdOpnameUpahHd_detail', $("#IdOpnameUpahHd_detail").val());
                data.append('a_IdMandor', $("#IdMandor_FormAddPay").val());
                
                //opname
                data.append('DppAdv_FormAddPay', $("#DppAdv_FormAddPay").val());
                data.append('DppRetensi_FormAddPay', $("#DppRetensi_FormAddPay").val());
                data.append('BiayaLain_FormAddPay', $("#BiayaLain_FormAddPay").val());


                //new
                data.append('InvNo_FormPay', $("#InvNo_FormPay").val());
                data.append('InvDate_FormPay', $("#InvDate_FormPay").val());
                data.append('InvDueDate_FormPay', $("#InvDueDate_FormPay").val());
                data.append('DatePaySchedule_FormPay', $("#DatePaySchedule_FormPay").val());


                //tax
                data.append('a_NoFp', $("#NoFp_FormAddPay").val());
                data.append('a_TglFp', $("#TglFp_FormAddPay").val());
                data.append('a_IdPpn', $("#IdPpn_FormAddPay").val());
                data.append('a_IdPph', $("#IdPph_FormAddPay").val());


                


                $("#Loading_AddPay").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/Save_AddPay.php',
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
                        $("#Loading_AddPay").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_AddPay").modal('hide'); 
                        } else {
                            $("#PesanError_AddPay").html(response.pesan).show();
                            $("#Loading_AddPay").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //Delete paymment
            $('#Form_DelPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelPay").click(); 
            });

            $("#BtnSave_DelPay").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkUpahHd_FormDelPay', $("#IdSpkUpahHd_FormDelPay").val());
                data.append('IdProjectDefault_FormDelPay', $("#IdProjectDefault_FormDelPay").val());
                data.append('AsalTransaksi_FormDelPay', $("#AsalTransaksi_FormDelPay").val());

                //content
                data.append('IdTaskHd_FormDelPay', $("#IdTaskHd_FormDelPay").val());
                data.append('IdPayment_FormDelPay', $("#IdPayment_FormDelPay").val());
                data.append('TotalTagihan_FormDelPay', $("#TotalTagihan_FormDelPay").val());
                data.append('TipePembayaran_FormDelPay', $("#TipePembayaran_FormDelPay").val());
                data.append('IdOpnameHd_Finance_FormDelPay', $("#IdOpnameHd_Finance_FormDelPay").val());
                data.append('a_IdMandor', $("#IdMandor_FormDelPay").val());
                
                


                $("#Loading_DelPay").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/Save_DelPay.php',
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
                        $("#Loading_DelPay").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_DelPay").modal('hide'); 
                        } else {
                            $("#PesanError_DelPay").html(response.pesan).show();
                            $("#Loading_DelPay").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //Posting poayment
            $('#Form_PostPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostPay").click(); 
            });

            $("#BtnSave_PostPay").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkUpahHd_FormPostPay', $("#IdSpkUpahHd_FormPostPay").val());
                data.append('IdProjectDefault_FormPostPay', $("#IdProjectDefault_FormPostPay").val());
                data.append('AsalTransaksi_FormPostPay', $("#AsalTransaksi_FormPostPay").val());
                
                //content
                data.append('IdTaskHd_FormPostPay', $("#IdTaskHd_FormPostPay").val());
                data.append('NmProjectDefault_FormPostPay', $("#NmProjectDefault_FormPostPay").val());

                data.append('TotalTagihan_FormPostPay', $("#TotalTagihan_FormPostPay").val());
                data.append('IdPayment_FormPostPay', $("#IdPayment_FormPostPay").val());

                data.append('TelegramNotif_FormPostPay', $("#TelegramNotif_FormPostPay").val());
                
                data.append('a_InvNo', $("#InvNo_FormPostPay").val());
                

                $("#Loading_PostPay").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/Save_PostPay.php',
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
                        $("#Loading_PostPay").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_PostPay").modal('hide'); 
                        } else {
                            $("#PesanError_PostPay").html(response.pesan).show();
                            $("#Loading_PostPay").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        //Approve payment
            $('#Form_ApprovePay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_ApprovePay").click(); 
            });
    
            $("#BtnSave_ApprovePay").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkUpahHd_FormApprovePay', $("#IdSpkUpahHd_FormApprovePay").val());
                data.append('IdProjectDefault_FormApprovePay', $("#IdProjectDefault_FormApprovePay").val());
                
                //content
                data.append('IdTaskHd_FormApprovePay', $("#IdTaskHd_FormApprovePay").val());

                data.append('TotalTagihan_FormApprovePay', $("#TotalTagihan_FormApprovePay").val());
                data.append('IdPayment_FormApprovePay', $("#IdPayment_FormApprovePay").val());
                data.append('IdMandor_FormApprovePay', $("#IdMandor_FormApprovePay").val());

                data.append('TelegramNotif_FormApprovePay', $("#TelegramNotif_FormApprovePay").val());
                data.append('NmProjectDefault_FormApprovePay', $("#NmProjectDefault_FormApprovePay").val());

                data.append('AsalTransaksi_FormApprovePay', $("#AsalTransaksi_FormApprovePay").val());
                data.append('a_InvNo', $("#InvNo_FormApprovePay").val());
                data.append('a_TipePembayaran', $("#TipePembayaran_FormApprovePay").val());

                


                


                $("#Loading_ApprovePay").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/Save_ApprovePay.php',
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
                        $("#Loading_ApprovePay").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_ApprovePay").modal('hide'); 
                        } else {
                            $("#PesanError_ApprovePay").html(response.pesan).show();
                            $("#Loading_ApprovePay").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        //Proses payment
            $('#Form_ProsesPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_ProsesPay").click(); 
            });

            $("#BtnSave_ProsesPay").click(function () {
                var data = new FormData();
                
                //default
                data.append('IdProject_FormSps', $("#IdProject_FormSps").val());
                data.append('IdSpkUpahHd_FormSps', $("#IdSpkUpahHd_FormSps").val());
                data.append('IdTaskHd_FormSps', $("#IdTaskHd_FormSps").val());


                //konten
                data.append('IdPayment_FormSps', $("#IdPayment_FormSps").val());
                data.append('NmProject_FormSps', $("#NmProject_FormSps").val());
                data.append('IdLawanTrans_FormSps', $("#IdLawanTrans_FormSps").val());
                data.append('NmLawanTrans_FormSps', $("#NmMandor_FormSps").val());
                data.append('NilaiValidasi_FormSps', $("#NilaiValidasi_FormSps").val());
                data.append('TypeTrans_FormSps', $("#TypeTrans_FormSps").val());
                
                data.append('GrandTotal_FormSps', $("#GrandTotal_FormSps").val());
                data.append('TglBayar_FormSps', $("#TglBayar_FormSps").val());

                data.append('CashBank_FormSps', $("#CashBank_FormSps").val());
                data.append('NoRefCashBank_FormSps', $("#NoRefCashBank_FormSps").val());
                data.append('IdMasukDana_FormSps', $("#IdMasukDana_FormSps").val());
                data.append('BiayaBank_FormSps', $("#BiayaBank_FormSps").val());
                
                data.append('IdOpnameHd_FormSps', $("#IdOpnameHd_FormSps").val());


                data.append('AsalTransaksi_FormSps', $("#AsalTransaksi_FormSps").val());
                data.append('TelegramNotif_FormSps', $("#TelegramNotif_FormSps").val());

                



                $("#Loading_ProsesPay").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/SaveProses_Sps.php',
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
                        $("#Loading_ProsesPay").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_ProsesPay").modal('hide'); 
                        } else {
                            $("#PesanError_ProsesPay").html(response.pesan).show();
                            $("#Loading_ProsesPay").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });


    //SPK
        //Approve close Opname
            $('#Form_ApproveCloseSpk').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_CloseSpk").click(); 
            });
    
            $("#BtnSave_ApproveSpk").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_CloseSpkForm', $("#IdProjectDefault_CloseSpkForm").val()); 
                data.append('IdSpkUpahHd_CloseSpkForm', $("#IdSpkUpahHd_CloseSpkForm").val());
                data.append('AsalTransaksi_CloseSpkForm', $("#AsalTransaksi_CloseSpkForm").val());
                data.append('IdTaskHd_CloseSpkForm', $("#IdTaskHd_CloseSpkForm").val());
                data.append('IdDivPengirim_CloseSpkForm', $("#IdDivPengirim_CloseSpkForm").val());
                

                //header 
                data.append('IdMandor_CloseSpkForm', $("#IdMandor_CloseSpkForm").val()); 

                //tele
                data.append('NmProjectDefault_CloseSpkForm', $("#NmProjectDefault_CloseSpkForm").val());
                data.append('TelegramNotif_CloseSpkForm', $("#TelegramNotif_CloseSpkForm").val());

                
                $("#Loading_CloseSpk").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/HoSide/Upah/DetailUpah/SuratPerintahKerja/Monitoring/Spk/Save_ApproveClosing.php',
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
                        $("#Loading_CloseSpk").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_ApproveCloseSpk").modal('hide'); 
                        } else {
                            $("#PesanError_CloseSpk").html(response.pesan).show();
                            $("#Loading_CloseSpk").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });

        //ADDENDUM
            //add
            $('#Form_AddRev').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddRev").click(); 
            }); 

            $("#BtnSave_AddRev").click(function () {
                var data = new FormData();

                //defauilet
                data.append('a_IdProject', $("#IdProject_FormAddRev").val());
                data.append('a_IdSpkSubkonHd', $("#IdSpkSubkonHd_FormAddRev").val());
                data.append('a_AsalTransaksi', $("#AsalTransaksi_FormAddRev").val());
                data.append('a_IdTaskHd', $("#IdTaskHd_FormAddRev").val());
                data.append('a_PakaiRap', $("#PakaiRap_FormAddRev").val());

                //content
                data.append('a_LanjutBudget', $("#LanjutBudget").val());
                data.append('a_LanjutCop', $("#LanjutCop").val());
                data.append('a_LanjutOpname', $("#LanjutOpname").val());
                data.append('a_LanjutPerubahan', $("#LanjutPerubahan").val());

                data.append('a_MaxRev', $("#MaxRev_FormAddRev").val());
                

                data.append('JumlahData', $("#JumlahData_view").val());
                var JumlahDataAjax = $("#JumlahData_view").val();

                for(i=0; i<JumlahDataAjax; i++){
                    data.append('IdSpkSubkonDt-' + i, $("#IdSpkSubkonDt-" + i).val());
                    data.append('VolNew-' + i, $("#VolNew-" + i).val());
                    data.append('PriceNew-' + i, $("#PriceNew-" + i).val());
                }

                $("#Loading_AddRev").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Spk/Save_AddRev.php',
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
                        $("#Loading_AddRev").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_AddRev").modal('hide'); 
                        } else {
                            $("#PesanError_AddRev").html(response.pesan).show();
                            $("#Loading_AddRev").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

            //delete last add
            $('#Form_DelRev').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelRev").click(); 
            }); 

            $("#BtnSave_DelRev").click(function () {
                var data = new FormData();

                //defauilet
                data.append('a_IdProject', $("#IdProject_FormDelRev").val());
                data.append('a_IdSpkSubkonHd', $("#IdSpkSubkonHd_FormDelRev").val());
                data.append('a_AsalTransaksi', $("#AsalTransaksi_FormDelRev").val());
                data.append('a_IdTaskHd', $("#IdTaskHd_FormDelRev").val());
                data.append('a_PakaiRap', $("#PakaiRap_FormDelRev").val());

                //content
                data.append('a_MaxRev', $("#MaxRev_FormDelRev").val());

                $("#Loading_DelRev").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Spk/Save_DelRev.php',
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
                        $("#Loading_DelRev").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_DelRev").modal('hide'); 
                        } else {
                            $("#PesanError_DelRev").html(response.pesan).show();
                            $("#Loading_DelRev").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

            //submit data
            $('#Form_SubmitRev').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_SubmitRev").click(); 
            }); 

            $("#BtnSave_SubmitRev").click(function () {
                var data = new FormData();

                //defauilet
                data.append('a_IdProject', $("#IdProject_FormSubmitRev").val());
                data.append('a_IdSpkSubkonHd', $("#IdSpkSubkonHd_FormSubmitRev").val());
                data.append('a_AsalTransaksi', $("#AsalTransaksi_FormSubmitRev").val());
                data.append('a_IdTaskHd', $("#IdTaskHd_FormSubmitRev").val());
                data.append('a_PakaiRap', $("#PakaiRap_FormSubmitRev").val());

                //content
                data.append('a_MaxRev', $("#MaxRev_FormSubmitRev").val());

                $("#Loading_SubmitRev").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Spk/Save_SubmitRev.php',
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
                        $("#Loading_SubmitRev").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_SubmitRev").modal('hide'); 
                        } else {
                            $("#PesanError_SubmitRev").html(response.pesan).show();
                            $("#Loading_SubmitRev").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
            //Response PM
            $('#Form_PmRev').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PmRev").click(); 
            }); 

            $("#BtnSave_RejectPmRev").click(function () {
                var data = new FormData();

                //defauilet
                data.append('a_IdProject', $("#IdProject_FormPmRev").val());
                data.append('a_IdSpkSubkonHd', $("#IdSpkSubkonHd_FormPmRev").val());
                data.append('a_AsalTransaksi', $("#AsalTransaksi_FormPmRev").val());
                data.append('a_IdTaskHd', $("#IdTaskHd_FormPmRev").val());
                data.append('a_PakaiRap', $("#PakaiRap_FormPmRev").val());

                //content
                data.append('a_MaxRev', $("#MaxRev_FormPmRev").val());

                //alasan
                data.append('a_AlasanReject', $("#AlasanReject_FormPmRev").val());
                

                $("#Loading_PmRev").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Spk/Save_RejectPmRev.php',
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
                        $("#Loading_PmRev").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_PmRev").modal('hide'); 
                        } else {
                            $("#PesanError_PmRev").html(response.pesan).show();
                            $("#Loading_PmRev").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

            $("#BtnSave_ApprovePmRev").click(function () {
                var data = new FormData();

                //defauilet
                data.append('a_IdProject', $("#IdProject_FormPmRev").val());
                data.append('a_IdSpkSubkonHd', $("#IdSpkSubkonHd_FormPmRev").val());
                data.append('a_AsalTransaksi', $("#AsalTransaksi_FormPmRev").val());
                data.append('a_IdTaskHd', $("#IdTaskHd_FormPmRev").val());
                data.append('a_PakaiRap', $("#PakaiRap_FormPmRev").val());

                //content
                data.append('a_MaxRev', $("#MaxRev_FormPmRev").val());

                $("#Loading_PmRev").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Spk/Save_ApprovePmRev.php',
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
                        $("#Loading_PmRev").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_PmRev").modal('hide'); 
                        } else {
                            $("#PesanError_PmRev").html(response.pesan).show();
                            $("#Loading_PmRev").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

            //response OD
            $('#Form_OdRev').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_OdRev").click(); 
            }); 

            $("#BtnSave_RejectOdRev").click(function () {
                var data = new FormData();

                //defauilet
                data.append('a_IdProject', $("#IdProject_FormOdRev").val());
                data.append('a_IdSpkSubkonHd', $("#IdSpkSubkonHd_FormOdRev").val());
                data.append('a_AsalTransaksi', $("#AsalTransaksi_FormOdRev").val());
                data.append('a_IdTaskHd', $("#IdTaskHd_FormOdRev").val());
                data.append('a_PakaiRap', $("#PakaiRap_FormOdRev").val());

                //content
                data.append('a_MaxRev', $("#MaxRev_FormOdRev").val());

                //alasan
                data.append('a_AlasanReject', $("#AlasanReject_FormOdRev").val());
                

                $("#Loading_OdRev").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Spk/Save_RejectOdRev.php',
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
                        $("#Loading_OdRev").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_OdRev").modal('hide'); 
                        } else {
                            $("#PesanError_OdRev").html(response.pesan).show();
                            $("#Loading_OdRev").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

            $("#BtnSave_ApproveOdRev").click(function () {
                var data = new FormData();

                //defauilet
                data.append('a_IdProject', $("#IdProject_FormOdRev").val());
                data.append('a_IdSpkSubkonHd', $("#IdSpkSubkonHd_FormOdRev").val());
                data.append('a_AsalTransaksi', $("#AsalTransaksi_FormOdRev").val());
                data.append('a_IdTaskHd', $("#IdTaskHd_FormOdRev").val());
                data.append('a_PakaiRap', $("#PakaiRap_FormOdRev").val());

                //content
                data.append('a_MaxRev', $("#MaxRev_FormOdRev").val());

                $("#Loading_OdRev").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Spk/Save_ApproveOdRev.php',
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
                        $("#Loading_OdRev").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_OdRev").modal('hide'); 
                        } else {
                            $("#PesanError_OdRev").html(response.pesan).show();
                            $("#Loading_OdRev").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });


    //TAX
        //Allocate tax inv
        $('#Form_EditTax').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditTax").click(); 
        });

        $("#BtnSave_EditTax").click(function () {
            var data = new FormData();

            //defauilet
            data.append('a_IdProjectDefault', $("#IdProjectDefault_FormEditTax").val());
            data.append('a_IdTaskHd', $("#IdTaskHd_FormEditTax").val());
            data.append('a_IdPoHd', $("#IdPoHd_FormEditTax").val());

            //cpntent
            data.append('a_ComInv', $("#ComInv_FormEditTax").val());
            data.append('a_TglFaktur', $("#TglFaktur_FormEditTax").val());
            data.append('a_IdTaxHd', $("#IdTaxHd_FormEditTax").val());
            data.append('a_TaxAllocate', $("#TaxAllocate_FormEditTax").val());
            data.append('a_NoFaktur', $("#NoFaktur_FormEditTax").val());

            $("#Loading_EditTax").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Tax/Save_EditTax.php',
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
                    $("#Loading_EditTax").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
                        $("#form input, #form select").val(""); 
                        $("#Form_EditTax").modal('hide'); 
                    } else {
                        $("#PesanError_EditTax").html(response.pesan).show();
                        $("#Loading_EditTax").hide();
                    }
                },
                /*
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
                */
            });
        });

        //posting
        $('#Form_PostTax').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostTax").click(); 
        });

        $("#BtnSave_PostTax").click(function () {
            var data = new FormData();

            //defauilet
            data.append('a_IdProjectDefault', $("#IdProjectDefault_FormPostTax").val());
            data.append('a_IdTaskHd', $("#IdTaskHd_FormPostTax").val());
            data.append('a_IdPoHd', $("#IdPoHd_FormPostTax").val());

            //cpntent
            data.append('a_ComInv', $("#ComInv_FormPostTax").val());
            data.append('a_TglFaktur', $("#TglFaktur_FormPostTax").val());
            data.append('a_IdTaxHd', $("#IdTaxHd_FormPostTax").val());
            data.append('a_TaxAllocate', $("#TaxAllocate_FormPostTax").val());
            data.append('a_NoFaktur', $("#NoFaktur_FormPostTax").val());
            data.append('a_IdSupplier', $("#IdSupplier_FormPostTax").val());

            $("#Loading_PostTax").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Tax/Save_PostTax.php',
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
                    $("#Loading_PostTax").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
                        $("#form input, #form select").val(""); 
                        $("#Form_PostTax").modal('hide'); 
                    } else {
                        $("#PesanError_PostTax").html(response.pesan).show();
                        $("#Loading_PostTax").hide();
                    }
                },
                /*
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
                */
            });
        });
    
    
    
    
    
    
    
    
            
    

    
});