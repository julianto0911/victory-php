$(document).ready(function () {

    $("#pesan-sukses").hide();

    //TASK
        //Add Task
            $('#Form_AddTask').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddTask").click(); 
            });

            $("#BtnSave_AddTask").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkSubkonHd_FormAddTask', $("#IdSpkSubkonHd_FormAddTask").val());
                data.append('IdProjectDefault_FormAddTask', $("#IdProjectDefault_FormAddTask").val());
                
                //content
                data.append('IdDivTujuan_FormAddTask', $("#IdDivTujuan_FormAddTask").val());
                data.append('KetTask_FormAddTask', $("#KetTask_FormAddTask").val());
                data.append('IdDivPengirim_FormAddTask', $("#IdDivPengirim_FormAddTask").val());
                data.append('IdJabatanTujuan', $("#IdJabatanTujuan").val());

                //tele
                data.append('TelegramNotif_FormAddTask', $("#TelegramNotif_FormAddTask").val());
                data.append('NmProject_FormAddTask', $("#NmProject_FormAddTask").val());
                

                $("#Loading_AddTask").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Task/Save_AddTask.php',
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
                data.append('IdSpkSubkonHd_FormDelTask', $("#IdSpkSubkonHd_FormDelTask").val());
                data.append('IdProjectDefault_FormDelTask', $("#IdProjectDefault_FormDelTask").val());
                data.append('IdDivPengirim_FormDelTask', $("#IdDivPengirim_FormDelTask").val());
                
                //content
                data.append('IdDiv_Asal_FormDelTask', $("#IdDiv_Asal_FormDelTask").val());
                data.append('IdDiv_Tujuan_FormDelTask', $("#IdDiv_Tujuan_FormDelTask").val());
                data.append('KetTaskHd_FormDelTask', $("#KetTaskHd_FormDelTask").val());
                data.append('IdTaskHd_FormDelTask', $("#IdTaskHapus_FormDelTask").val());

                
                

                $("#Loading_DelTask").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Task/Save_DelTask.php',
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
    
        //reject task manual
            $('#Form_RejectTaskManual').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_RejectTaskManual").click(); 
            });
    
            $("#BtnSave_RejectTaskManual").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkSubkonHd_FormRejectTask', $("#IdSpkSubkonHd_FormRejectTask").val());
                data.append('IdProjectDefault_FormRejectTask', $("#IdProjectDefault_FormRejectTask").val());
                data.append('IdTaskHd_FormRejectTask', $("#IdTaskHd_FormRejectTask").val());

                //content
                data.append('IdTaskHapus_FormRejectTask', $("#IdTaskHapus_FormRejectTask").val());
                data.append('AlasanPenolakan_FormRejectTask', $("#AlasanPenolakan_FormRejectTask").val());
                
                

                $("#Loading_RejectTaskManual").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Task/Save_RejectManualTask.php',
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
                        $("#Loading_RejectTaskManual").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_RejectTaskManual").modal('hide'); 
                        } else {
                            $("#PesanError_RejectTaskManual").html(response.pesan).show();
                            $("#Loading_RejectTaskManual").hide();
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
        
            //submit payment 
            $("#BtnSave_AddPay").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkSubkonHd_FormAddPay', $("#IdSpkSubkonHd_FormAddPay").val());
                data.append('IdProjectDefault_FormAddPay', $("#IdProjectDefault_FormAddPay").val());
                data.append('IdTaskHd_FormAddPay', $("#IdTaskHd_FormAddPay").val());
                
                //content
                data.append('DppTagihan_FormAddPay', $("#DppTagihan_FormAddPay").val());
                data.append('TotalTagihan_FormAddPay', $("#TotalTagihan_FormAddPay").val());
                data.append('TipePembayaran_FormAddPay', $("#TipePembayaran_FormAddPay").val());
                data.append('TotalPotonganCn_FormAddPay', $("#TotalPotonganCn_FormAddPay").val());
                data.append('IdOpnameSubkonHd_detail', $("#IdOpnameSubkonHd_detail").val());

                data.append('IdSupplier_FormAddPay', $("#IdSupplier_FormAddPay").val());

                data.append('TagihanPpn_FormAddPay', $("#TagihanPpn_FormAddPay").val());
                data.append('TagihanPph_FormAddPay', $("#TagihanPph_FormAddPay").val());
                data.append('DppAdv_FormAddPay', $("#DppAdv_FormAddPay").val());
                data.append('DppRetensi_FormAddPay', $("#DppRetensi_FormAddPay").val());
                data.append('BiayaLain_FormAddPay', $("#BiayaLain_FormAddPay").val());


                //untuk uang muka
                //data.append('IdTrUpload_FormAddPay', $("#IdTrUpload_FormAddPay").val());
                data.append('InvNo_FormPay', $("#InvNo_FormPay").val());
                data.append('InvDate_FormPay', $("#InvDate_FormPay").val());
                data.append('InvDueDate_FormPay', $("#InvDueDate_FormPay").val());
                data.append('DatePaySchedule_FormPay', $("#DatePaySchedule_FormPay").val());

                //tax
                data.append('NoFp_FormAddPay', $("#NoFp_FormAddPay").val());
                data.append('TglFp_FormAddPay', $("#TglFp_FormAddPay").val());
                data.append('DppLain_FormAddPay', $("#DppLain_FormAddPay").val());
                
                $("#Loading_AddPay").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/Save_AddPay.php',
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
                    
                });
            });

            //reject payment
            $("#BtnSave_RejectPay").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkSubkonHd_FormAddPay', $("#IdSpkSubkonHd_FormAddPay").val());
                data.append('IdProjectDefault_FormAddPay', $("#IdProjectDefault_FormAddPay").val());
                data.append('IdTaskHd_FormAddPay', $("#IdTaskHd_FormAddPay").val());
                
                //content
                data.append('DppTagihan_FormAddPay', $("#DppTagihan_FormAddPay").val());
                data.append('TotalTagihan_FormAddPay', $("#TotalTagihan_FormAddPay").val());
                data.append('TipePembayaran_FormAddPay', $("#TipePembayaran_FormAddPay").val());
                data.append('TotalPotonganCn_FormAddPay', $("#TotalPotonganCn_FormAddPay").val());
                data.append('IdOpnameSubkonHd_detail', $("#IdOpnameSubkonHd_detail").val());

                //reject content
                data.append('AlasanTolak_FormAddPay', $("#AlasanTolak_FormAddPay").val());
                

                $("#Loading_AddPay").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/Save_RejectPay.php',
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
    
        //Delete paymmeny
            $('#Form_DelPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelPay").click(); 
            });

            $("#BtnSave_DelPay").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdProjectDefault_FormDelPay', $("#IdProjectDefault_FormDelPay").val());
                data.append('IdTaskHdDefault_FormDelPay', $("#IdTaskHdDefault_FormDelPay").val());
                data.append('TabWindowDefault_FormDelPay', $("#TabWindowDefault_FormDelPay").val());
                data.append('AsalTransaksiDefault_FormDelPay', $("#AsalTransaksiDefault_FormDelPay").val());
                data.append('IdDraftHdDefault_FormDelPay', $("#IdDraftHdDefault_FormDelPay").val());
                     
                //content
                data.append('IdPayGeneral_FormDelPay', $("#IdPayGeneral_FormDelPay").val());
                data.append('TotalTagihan_FormDelPay', $("#TotalTagihan_FormDelPay").val());
                data.append('IdTaskGeneral_FormDelPay', $("#IdTaskGeneral_FormDelPay").val());
                data.append('IdOpnameGeneral_FormDelPay', $("#IdOpnameGeneral_FormDelPay").val());

                //DP
                data.append('TipePembayaranGeneral_FormDelPay', $("#TipePembayaranGeneral_FormDelPay").val());

                //tax
                data.append('TagihanPpnGeneral_FormDelPay', $("#TagihanPpnGeneral_FormDelPay").val());
                
                

                $("#Loading_DelPay").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/Save_DelPay.php',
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
    
        //Posting payment
            $('#Form_PostPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostPay").click(); 
            });
        
            $("#BtnSave_PostPay").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdProjectDefault_FormPostPay', $("#IdProjectDefault_FormPostPay").val());
                data.append('IdTaskHdDefault_FormPostPay', $("#IdTaskHdDefault_FormPostPay").val());
                data.append('TabWindowDefault_FormPostPay', $("#TabWindowDefault_FormPostPay").val());
                data.append('AsalTransaksiDefault_FormPostPay', $("#AsalTransaksiDefault_FormPostPay").val());
                data.append('IdDraftHdDefault_FormPostPay', $("#IdDraftHdDefault_FormPostPay").val());

                //content
                data.append('IdPayGeneral_FormPostPay', $("#IdPayGeneral_FormPostPay").val());
                data.append('TotalTagihan_FormPostPay', $("#TotalTagihan_FormPostPay").val());
                data.append('IdTaskGeneral_FormPostPay', $("#IdTaskGeneral_FormPostPay").val());
                data.append('InvNo_FormPostPay', $("#InvNo_FormPostPay").val());


                

                $("#Loading_PostPay").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/Save_PostPay.php',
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
    
        //Approve satuan payment
            $('#Form_ApprovePay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_ApprovePay").click(); 
            });
        
            $("#BtnSave_ApprovePay").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdProjectDefault_FormApprovePay', $("#IdProjectDefault_FormApprovePay").val());
                data.append('IdTaskHdDefault_FormApprovePay', $("#IdTaskHdDefault_FormApprovePay").val());
                data.append('TabWindowDefault_FormApprovePay', $("#TabWindowDefault_FormApprovePay").val());
                data.append('AsalTransaksiDefault_FormApprovePay', $("#AsalTransaksiDefault_FormApprovePay").val());
                data.append('IdDraftHdDefault_FormApprovePay', $("#IdDraftHdDefault_FormApprovePay").val());

                //content
                data.append('IdPayGeneral_FormApprovePay', $("#IdPayGeneral_FormApprovePay").val());
                data.append('TotalTagihan_FormApprovePay', $("#TotalTagihan_FormApprovePay").val());
                data.append('IdTaskGeneral_FormApprovePay', $("#IdTaskGeneral_FormApprovePay").val());

                //dp
                data.append('TipePembayaranGeneral_FormApprovePay', $("#TipePembayaranGeneral_FormApprovePay").val());
                data.append('IdOpnameGeneral_FormApprovePay', $("#IdOpnameGeneral_FormApprovePay").val());

                //tax
                data.append('TagihanPpnGeneral_FormApprovePay', $("#TagihanPpnGeneral_FormApprovePay").val());

                $("#Loading_ApprovePay").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/Save_ApprovePay.php',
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
    
            $("#BtnSave_RejectOwner").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdProjectDefault_FormApprovePay', $("#IdProjectDefault_FormApprovePay").val());
                data.append('IdTaskHdDefault_FormApprovePay', $("#IdTaskHdDefault_FormApprovePay").val());
                data.append('TabWindowDefault_FormApprovePay', $("#TabWindowDefault_FormApprovePay").val());
                data.append('AsalTransaksiDefault_FormApprovePay', $("#AsalTransaksiDefault_FormApprovePay").val());
                data.append('IdDraftHdDefault_FormApprovePay', $("#IdDraftHdDefault_FormApprovePay").val());

                //content
                data.append('IdPayGeneral_FormApprovePay', $("#IdPayGeneral_FormApprovePay").val());
                data.append('TotalTagihan_FormApprovePay', $("#TotalTagihan_FormApprovePay").val());
                data.append('IdTaskGeneral_FormApprovePay', $("#IdTaskGeneral_FormApprovePay").val());

                //alasan
                data.append('AlasanTolak_FormApprovePay', $("#AlasanTolak_FormApprovePay").val());
                

                $("#Loading_ApprovePay").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/Save_RejectOwner.php',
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
                
                //defauilet
                data.append('IdProjectDefault_FormSps', $("#IdProjectDefault_FormSps").val());
                data.append('IdTaskHdDefault_FormSps', $("#IdTaskHdDefault_FormSps").val());
                data.append('TabWindowDefault_FormSps', $("#TabWindowDefault_FormSps").val());
                data.append('AsalTransaksiDefault_FormSps', $("#AsalTransaksiDefault_FormSps").val());
                data.append('IdDraftHdDefault_FormSps', $("#IdDraftHdDefault_FormSps").val());

                //content
                data.append('IdPayGeneral_FormSps', $("#IdPayGeneral_FormSps").val());
                data.append('TotalTagihan_FormSps', $("#TotalTagihan_FormSps").val());
                data.append('IdTaskGeneral_FormSps', $("#IdTaskGeneral_FormSps").val());

                //from pay form
                data.append('IdOpnameGeneral_FormSps', $("#IdOpnameGeneral_FormSps").val());
                data.append('NmProject_FormSps', $("#NmProject_FormSps").val());
                data.append('NmSupplier_FormSps', $("#NmSupplier_FormSps").val());
                data.append('IdSupplier_FormSps', $("#IdSupplier_FormSps").val());
                data.append('TypeTrans_FormSps', $("#TypeTrans_FormSps").val());
                data.append('NilaiValidasi_FormSps', $("#NilaiValidasi_FormSps").val());
                data.append('TglBayar_FormSps', $("#TglBayar_FormSps").val());
                data.append('CashBank_FormSps', $("#CashBank_FormSps").val());
                data.append('NoRefCashBank_FormSps', $("#NoRefCashBank_FormSps").val());
                data.append('IdMasukDana_FormSps', $("#IdMasukDana_FormSps").val());
                data.append('BiayaBank_FormSps', $("#BiayaBank_FormSps").val());

                //dp
                data.append('TipePembayaranGeneral_FormSps', $("#TipePembayaranGeneral_FormSps").val());


               

                $("#Loading_ProsesPay").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/SaveProses_Sps.php',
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



    //OPNAME
        //approve opname
        $('#Form_ApproveOpname').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostOpname").click(); 
        });

        $("#BtnSave_PostOpname").click(function () {
            var data = new FormData();

            //defaut
            data.append('IdProjectDefault_DefaultFormPost', $("#IdProjectDefault_DefaultFormPost").val()); //defalurt
            data.append('IdSpkUpahHd_DefaultFormPost', $("#IdSpkUpahHd_DefaultFormPost").val()); //default
            data.append('TabWindowDefault_FormPost', $("#TabWindowDefault_FormPost").val()); //default

            //header 
            data.append('IdOpnameUpahHd_FormPost', $("#IdOpnameUpahHd_FormPost").val()); 
            
            
            $("#Loading_PostOpname").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/RealFinalSpk/Monitoring/OpnameSpk/Save_ApproveOpname.php',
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
                    $("#Loading_PostOpname").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveOpname").modal('hide'); 
                    } else {
                        $("#PesanError_PostOpname").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });
    

    //DOCUMENT
        //Add New Doc
            $('#Form_AddDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddDoc").click(); 
            });

            $("#BtnSave_AddDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdDraftHd_FormAddDoc', $("#IdDraftHd_FormAddDoc").val());
                data.append('IdProjectDefault_FormAddDoc', $("#IdProjectDefault_FormAddDoc").val());
                data.append('IdDivPengirim_FormAddDoc', $("#IdDivPengirim_FormAddDoc").val());
                data.append('AsalTransaksi_FormAddDoc', $("#AsalTransaksi_FormAddDoc").val());
                data.append('IdTaskHd_FormAddDoc', $("#IdTaskHd_FormAddDoc").val());
                
                //content
                data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
                data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);

                data.append('KetUpload_FormAddDoc', $("#KetUpload_FormAddDoc").val());
                


                $("#Loading_AddDoc").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Dokumentasi/Save_AddDoc.php',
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
    
        //del
            $('#Form_DelDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelDoc").click(); 
            });

            $("#BtnSave_DelDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdDraftHd_FormDelDoc', $("#IdDraftHd_FormDelDoc").val());
                data.append('IdProjectDefault_FormDelDoc', $("#IdProjectDefault_FormDelDoc").val());
                data.append('IdDivPengirim_FormDelDoc', $("#IdDivPengirim_FormDelDoc").val());
                data.append('AsalTransaksi_FormDelDoc', $("#AsalTransaksi_FormDelDoc").val());
                data.append('IdTaskHd_FormDelDoc', $("#IdTaskHd_FormDelDoc").val());
                
                //content
                data.append('IdMsDoc_FormDelDoc', $("#IdMsDoc_FormDelDoc").val());
                data.append('FileLokasi_FormDelDoc', $("#FileLokasi_FormDelDoc").val());
                data.append('NmFile_FormDelDoc', $("#NmFile_FormDelDoc").val());
                data.append('IdTrUpload_FormDelDoc', $("#IdTrUpload_FormDelDoc").val());
                

                $("#Loading_DelDoc").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Dokumentasi/Save_DelDoc.php',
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
    
        //lock
            $('#Form_LockDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_LockDoc").click(); 
            });

            $("#BtnSave_LockDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkSubkonHd_FormLockDoc', $("#IdSpkSubkonHd_FormLockDoc").val());
                data.append('IdProjectDefault_FormLockDoc', $("#IdProjectDefault_FormLockDoc").val());
                data.append('IdDivPengirim_FormLockDoc', $("#IdDivPengirim_FormLockDoc").val());
                data.append('AsalTransaksi_FormLockDoc', $("#AsalTransaksi_FormLockDoc").val());
                data.append('IdTaskHd_FormLockDoc', $("#IdTaskHd_FormLockDoc").val());
                
                //content
                data.append('IdMsDoc_FormLockDoc', $("#IdMsDoc_FormLockDoc").val());
                data.append('IdTrUpload_FormLockDoc', $("#IdTrUpload_FormLockDoc").val());
                

                $("#Loading_LockDoc").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/RealFinalSpk/Monitoring/Documenttation/Save_LockDoc.php',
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
    
    
    //SPK
        //Approve Close Spk
            $('#Form_ApproveCloseSpkSubkon').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_CloseSpkSubkon").click(); 
            }); 
    
            $("#BtnSave_CloseSpkSubkon").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkSubkonHd_CloseSpkSubkonForm', $("#IdSpkSubkonHd_CloseSpkSubkonForm").val());
                data.append('IdProjectDefault_CloseSpkSubkonForm', $("#IdProjectDefault_CloseSpkSubkonForm").val());
                data.append('AsalTransaksi_CloseSpkSubkonForm', $("#AsalTransaksi_CloseSpkSubkonForm").val());
                data.append('IdTaskHd_CloseSpkSubkonForm', $("#IdTaskHd_CloseSpkSubkonForm").val());
                                

                $("#Loading_CloseSpkSubkon").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/HoSide/Subcontractor/SubconPerProject/RealFinalSpk/Monitoring/Spk/Save_CloseApproval.php',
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
                        $("#Loading_CloseSpkSubkon").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_ApproveCloseSpkSubkon").modal('hide'); 
                        } else {
                            $("#PesanError_CloseSpkSubkon").html(response.pesan).show();
                            $("#Loading_CloseSpkSubkon").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            }); 
            
            
            
        //Addendum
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
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Spk/Save_AddRev.php',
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
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Spk/Save_DelRev.php',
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
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Spk/Save_SubmitRev.php',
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
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Spk/Save_RejectPmRev.php',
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
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Spk/Save_ApprovePmRev.php',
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
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Spk/Save_RejectOdRev.php',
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
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Spk/Save_ApproveOdRev.php',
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
                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Tax/Save_EditTax.php',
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
                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Tax/Save_PostTax.php',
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



         //revision
        $('#Form_RevTax').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_RevTax").click(); 
        });

        $("#BtnSave_RevTax").click(function () {
            var form_data = new FormData();

            //url form no cache
            var url = "Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Tax/Save_RevTax.php?nocache=" + new Date();

            //defauilet
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormRevTax").val());
            form_data.append('a_IdTaskHd', $("#IdTaskHd_FormRevTax").val());
            form_data.append('a_IdPoHd', $("#IdPoHd_FormRevTax").val());

            //cpntent
            form_data.append('a_IdTaxHd', $("#IdTaxHd_FormRevTax").val()); //no id transaksi
            form_data.append('a_ComInv', $("#ComInv_FormRevTax").val());
            form_data.append('a_NoFaktur', $("#NoFaktur_FormRevTax").val());
            form_data.append('a_TglFaktur', $("#TglFaktur_FormRevTax").val());

            form_data.append('a_PpnPph', $("#IdTax_FormRevTax").val()); //IdPpn
            form_data.append('a_Dpp', $("#Dpp_FormRevTax").val());
            form_data.append('a_DppLain', $("#DppNilaiLain_FormRevTax").val());
            form_data.append('a_TaxAmount', $("#TaxAmount_FormRevTax").val());
            form_data.append('a_TaxAllocate', $("#TaxAllocate_FormRevTax").val());

            $("#Loading_RevTax").show();
    
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_RevTax").hide();

                    if (response.status == "sukses") { 
                        Swal.fire({
                            position: "top-end",
                            icon: 'success',
                            title: 'Success',
                            timer: 3000,  // Menutup otomatis dalam 3 detik
                            timerProgressBar: true,
                            showConfirmButton: false,
                            toast: true,
                            color: "#ffffff",
                            html: `<b>${response.pesan}</b>`,
                            customClass: {
                                popup: 'swal2-custom-popup'  // Tambah CSS kustom jika perlu
                            }
                        });

                        $("#view").html(response.html);
                        $("#form input, #form select").val(""); 
                        $("#Form_RevTax").modal('hide'); 
                    } else {
                        $("#PesanError_RevTax").html(response.pesan).show();
                        $("#Loading_RevTax").hide();
                    }
                },
            });
        });


    
    
    
    
    



});