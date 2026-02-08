$(document).ready(function () {

    $("#pesan-sukses").hide();
    //============================> TASK
        //add task
            $('#Form_AddTask').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddTask").click(); 
            });

            $("#BtnSave_AddTask").click(function () {
                var form_data = new FormData();

                //defauilet
                form_data.append('IdSpkUpahHd_FormAddTask', $("#IdSpkUpahHd_FormAddTask").val());
                form_data.append('IdProjectDefault_FormAddTask', $("#IdProjectDefault_FormAddTask").val());
                form_data.append('AsalTransaksi_FormAddTask', $("#AsalTransaksi_FormAddTask").val());
                form_data.append('IdTaskHd_FormAddTask', $("#IdTaskHd_FormAddTask").val());
                
                //content
                form_data.append('IdDivTujuan_FormAddTask', $("#IdDivTujuan_FormAddTask").val());
                form_data.append('KetTask_FormAddTask', $("#KetTask_FormAddTask").val());
                form_data.append('IdDivPengirim_FormAddTask', $("#IdDivPengirim_FormAddTask").val());
                form_data.append('NmProjectDefault_FormAddTask', $("#NmProjectDefault_FormAddTask").val());

                //telegram
                form_data.append('TelegramNotif_FormAddTask', $("#TelegramNotif_FormAddTask").val());
                
            
                $("#Loading_AddTask").show();

                $.ajax({
                    cache: false,
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Task/Save_AddTask.php',
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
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
                });
            });
    
        //del task
            $('#Form_DelTask').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelTask").click(); 
            });

            $("#BtnSave_DelTask").click(function () {
                var form_data = new FormData();

                //defauilet
                form_data.append('IdSpkUpahHd_FormDelTask', $("#IdSpkUpahHd_FormDelTask").val());
                form_data.append('IdProjectDefault_FormDelTask', $("#IdProjectDefault_FormDelTask").val());
                form_data.append('IdDivPengirim_FormDelTask', $("#IdDivPengirim_FormDelTask").val());

                form_data.append('AsalTransaksi_FormDelTask', $("#AsalTransaksi_FormDelTask").val());
                form_data.append('IdTaskHd_FormDelTask', $("#IdTaskHd_FormDelTask").val());

                //content
                form_data.append('IdDiv_Asal_FormDelTask', $("#IdDiv_Asal_FormDelTask").val());
                form_data.append('IdDiv_Tujuan_FormDelTask', $("#IdDiv_Tujuan_FormDelTask").val());
                form_data.append('KetTaskHd_FormDelTask', $("#KetTaskHd_FormDelTask").val());

                
                

                $("#Loading_DelTask").show();

                $.ajax({
                    cache: false,
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Task/Save_DelTask.php',
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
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
                    }
                });
            });

            
    //============================>FINANCE
        //Add Payment
            $('#Form_AddPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddPay").click(); 
            });
        
            $("#BtnSave_AddPay").click(function () {

                $('#BtnSave_AddPay').prop('disabled', true);
                $('#BtnClose_AddPay').prop('disabled', true);
                $("#Loading_AddPay").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Save_AddPay?nocache=" + new Date();

                //defauilet
                form_data.append('IdSpkUpahHd_FormAddPay', $("#IdSpkUpahHd_FormAddPay").val());
                form_data.append('IdProjectDefault_FormAddPay', $("#IdProjectDefault_FormAddPay").val());
                form_data.append('AsalTransaksi_FormAddPay', $("#AsalTransaksi_FormAddPay").val());
                    
                //content
                form_data.append('IdTaskHd_FormAddPay', $("#IdTaskHd_FormAddPay").val());
                form_data.append('a_IdMandor', $("#IdMandor_FormAddPay").val());

                form_data.append('TotalTagihan_FormAddPay', $("#TotalTagihan_FormAddPay").val());
                form_data.append('TipePembayaran_FormAddPay', $("#TipePembayaran_FormAddPay").val());

                form_data.append('NmProjectDefault_FormAddPay', $("#NmProjectDefault_FormAddPay").val());
                form_data.append('TelegramNotif_FormAddPay', $("#TelegramNotif_FormAddPay").val());

                //invoicing
                form_data.append('a_InvNo', $("#InvNo_FormPay").val());
                form_data.append('a_InvDate', $("#InvDate_FormPay").val());
                form_data.append('a_InvDueDate', $("#InvDueDate_FormPay").val());
                form_data.append('a_DatePaySchedule', $("#DatePaySchedule_FormPay").val());

                //value
                form_data.append('a_Dpp', $("#Dpp_FormAddPay").val());
                form_data.append('a_Ppn', $("#Ppn_FormAddPay").val());
                form_data.append('a_Pph', $("#Pph_FormAddPay").val());
                form_data.append('a_Fix', $("#Fix_FormAddPay").val());

                //FP
                form_data.append('a_NoFp', $("#NoFp_FormAddPay").val());
                form_data.append('a_TglFp', $("#TglFp_FormAddPay").val());

                //dpp nilai lain
                form_data.append('a_DppLain', $("#DppLain_FormPay").val());
                form_data.append('a_PilihanFakturPajak1', $("#PilihanFakturPajak1").val());
                form_data.append('a_LastValidate', $("#LastValidate").val());
                form_data.append('a_Misc', $("#Misc_FormAddPay").val());

                //data gra
                
                form_data.append('JumlahDataGra', $("#JumlahDataGra").val());
                var JumlahDataGraAjax = $("#JumlahDataGra").val();

                for(k=1; k<=JumlahDataGraAjax; k++){
                    if($("#IdGrAlatHd-"+k).is(":checked"))
                    form_data.append('IdGrAlatHd'+k,$("#IdGrAlatHd-"+k).val());
                }

                $("#Loading_AddPay").show();
        
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_AddPay").hide();
        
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
                            $("#Form_AddPay").modal('hide'); 

                            //mengaktifkan kembali tombol
                            $('#BtnSave_AddPay').prop('disabled', false);
                            $('#BtnClose_AddPay').prop('disabled', false);
                        } else {
                            $("#PesanError_AddPay").html(response.pesan).show();
                            $("#Loading_AddPay").hide();

                            //mengaktifkan kembali tombol
                            $('#BtnSave_AddPay').prop('disabled', false);
                            $('#BtnClose_AddPay').prop('disabled', false);
                        }
                    },
                });
            });
    
        //Delete paymment
            $('#Form_DelPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelPay").click(); 
            });

            $("#BtnSave_DelPay").click(function () {

                $('#BtnSave_DelPay').prop('disabled', true);
                $('#BtnClose_DelPay').prop('disabled', true);
                $("#Loading_DelPay").show();


                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Save_DelPay?nocache=" + new Date();

                //defauilet
                form_data.append('IdSpkUpahHd_FormDelPay', $("#IdSpkUpahHd_FormDelPay").val());
                form_data.append('IdProjectDefault_FormDelPay', $("#IdProjectDefault_FormDelPay").val());
                form_data.append('AsalTransaksi_FormDelPay', $("#AsalTransaksi_FormDelPay").val());

                //content
                form_data.append('IdTaskHd_FormDelPay', $("#IdTaskHd_FormDelPay").val());
                form_data.append('IdPayment_FormDelPay', $("#IdPayment_FormDelPay").val());
                form_data.append('TotalTagihan_FormDelPay', $("#TotalTagihan_FormDelPay").val());
                form_data.append('a_IdMandor', $("#IdMandor_FormDelPay").val());
                form_data.append('a_TipePembayaran', $("#TipePembayaran_FormDelPay").val());
                form_data.append('a_InvNo', $("#InvNo_FormDelPay").val());

                $("#Loading_DelPay").show();

                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_DelPay").hide();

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
                            $("#Form_DelPay").modal('hide'); 

                            $('#BtnSave_DelPay').prop('disabled', false);
                            $('#BtnClose_DelPay').prop('disabled', false);
                        } else {
                            $("#PesanError_DelPay").html(response.pesan).show();
                            $("#Loading_DelPay").hide();

                            $('#BtnSave_DelPay').prop('disabled', false);
                            $('#BtnClose_DelPay').prop('disabled', false);
                        }
                    },
                });
            });
    
        //Posting payment
            $('#Form_PostPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostPay").click(); 
            });
        
            $("#BtnSave_PostPay").click(function () {

                $('#BtnSave_PostPay').prop('disabled', true);
                $('#BtnClose_PostPay').prop('disabled', true);
                $("#Loading_PostPay").show();


                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Save_PostPay?nocache=" + new Date();

                //defauilet
                form_data.append('IdSpkUpahHd_FormPostPay', $("#IdSpkUpahHd_FormPostPay").val());
                form_data.append('IdProjectDefault_FormPostPay', $("#IdProjectDefault_FormPostPay").val());
                form_data.append('AsalTransaksi_FormPostPay', $("#AsalTransaksi_FormPostPay").val());
                
                //content
                form_data.append('IdTaskHd_FormPostPay', $("#IdTaskHd_FormPostPay").val()); //form
                form_data.append('IdTaskHdAsal_FormPostPay', $("#IdTaskHdAsal_FormPostPay").val()); //task
                form_data.append('NmProjectDefault_FormPostPay', $("#NmProjectDefault_FormPostPay").val());
                form_data.append('a_TipePembayaran', $("#TipePembayaran_FormPostPay").val());

                form_data.append('TotalTagihan_FormPostPay', $("#TotalTagihan_FormPostPay").val());
                form_data.append('IdPayment_FormPostPay', $("#IdPayment_FormPostPay").val());

                form_data.append('TelegramNotif_FormPostPay', $("#TelegramNotif_FormPostPay").val());

                form_data.append('a_InvNo', $("#InvNo_FormPostPay").val());

                $("#Loading_PostPay").show();

                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_PostPay").hide();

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
                            $("#Form_PostPay").modal('hide'); 

                            $('#BtnSave_PostPay').prop('disabled', false);
                            $('#BtnClose_PostPay').prop('disabled', false);
                        } else {
                            $("#PesanError_PostPay").html(response.pesan).show();
                            $("#Loading_PostPay").hide();

                            $('#BtnSave_PostPay').prop('disabled', false);
                            $('#BtnClose_PostPay').prop('disabled', false);
                        }
                    },
                });
            });
        
        //Approve payment
            $('#Form_ApprovePay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_ApprovePay").click(); 
            });
        
            $("#BtnSave_ApprovePay").click(function () {

                $('#BtnSave_ApprovePay').prop('disabled', true);
                $('#BtnSaveReject_ApprovePay').prop('disabled', true);
                $('#BtnClose_ApprovePay').prop('disabled', true);
                $("#Loading_ApprovePay").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Save_ApprovePay?nocache=" + new Date();

                //defauilet
                form_data.append('IdSpkUpahHd_FormApprovePay', $("#IdSpkUpahHd_FormApprovePay").val());
                form_data.append('IdProjectDefault_FormApprovePay', $("#IdProjectDefault_FormApprovePay").val());
                
                //content
                form_data.append('IdTaskHd_FormApprovePay', $("#IdTaskHd_FormApprovePay").val()); //form
                form_data.append('IdTaskHdAsal_FormApprovePay', $("#IdTaskHdAsal_FormApprovePay").val()); //task asal

                form_data.append('TotalTagihan_FormApprovePay', $("#TotalTagihan_FormApprovePay").val());
                form_data.append('IdPayment_FormApprovePay', $("#IdPayment_FormApprovePay").val());
                form_data.append('IdMandor_FormApprovePay', $("#IdMandor_FormApprovePay").val());

                form_data.append('TelegramNotif_FormApprovePay', $("#TelegramNotif_FormApprovePay").val());
                form_data.append('NmProjectDefault_FormApprovePay', $("#NmProjectDefault_FormApprovePay").val());

                form_data.append('AsalTransaksi_FormApprovePay', $("#AsalTransaksi_FormApprovePay").val());

                form_data.append('TipePembayaran_FormApprovePay', $("#TipePembayaran_FormApprovePay").val());
                form_data.append('InvNo_FormApprovePay', $("#InvNo_FormApprovePay").val());

                form_data.append('a_PpnTagihan', $("#PpnTagihan_FormApprovePay").val());
                form_data.append('a_InvDate', $("#InvDate_FormApprovePay").val());

                form_data.append('a_Dpp', $("#DppTagihan_FormApprovePay").val());
                form_data.append('a_Misc', $("#Misc_FormApprovePay").val());
                form_data.append('a_PphTagihan', $("#PphTagihan_FormApprovePay").val());
                
                $.ajax({
                    cache: false,
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Save_ApprovePay.php',
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_ApprovePay").hide();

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
                            $("#Form_ApprovePay").modal('hide');

                            $('#BtnSave_ApprovePay').prop('disabled', false);
                            $('#BtnSaveReject_ApprovePay').prop('disabled', false);
                            $('#BtnClose_ApprovePay').prop('disabled', false);
                        } else {
                            $("#PesanError_ApprovePay").html(response.pesan).show();
                            $("#Loading_ApprovePay").hide();

                            $('#BtnSave_ApprovePay').prop('disabled', false);
                            $('#BtnSaveReject_ApprovePay').prop('disabled', false);
                            $('#BtnClose_ApprovePay').prop('disabled', false);
                        }
                    }
                });
            });

            $("#BtnSaveReject_ApprovePay").click(function () {

                $('#BtnSave_ApprovePay').prop('disabled', true);
                $('#BtnSaveReject_ApprovePay').prop('disabled', true);
                $('#BtnClose_ApprovePay').prop('disabled', true);
                $("#Loading_ApprovePay").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Save_RejectApprovePay?nocache=" + new Date();

                //defauilet
                form_data.append('IdSpkUpahHd_FormApprovePay', $("#IdSpkUpahHd_FormApprovePay").val());
                form_data.append('IdProjectDefault_FormApprovePay', $("#IdProjectDefault_FormApprovePay").val());
                
                //content
                form_data.append('IdTaskHd_FormApprovePay', $("#IdTaskHd_FormApprovePay").val()); //form
                form_data.append('IdTaskHdAsal_FormApprovePay', $("#IdTaskHdAsal_FormApprovePay").val()); //task asal

                form_data.append('TotalTagihan_FormApprovePay', $("#TotalTagihan_FormApprovePay").val());
                form_data.append('IdPayment_FormApprovePay', $("#IdPayment_FormApprovePay").val());
                form_data.append('IdMandor_FormApprovePay', $("#IdMandor_FormApprovePay").val());

                form_data.append('TelegramNotif_FormApprovePay', $("#TelegramNotif_FormApprovePay").val());
                form_data.append('NmProjectDefault_FormApprovePay', $("#NmProjectDefault_FormApprovePay").val());

                form_data.append('AsalTransaksi_FormApprovePay', $("#AsalTransaksi_FormApprovePay").val());

                form_data.append('TipePembayaran_FormApprovePay', $("#TipePembayaran_FormApprovePay").val());
                form_data.append('InvNo_FormApprovePay', $("#InvNo_FormApprovePay").val());

                form_data.append('a_PpnTagihan', $("#PpnTagihan_FormApprovePay").val());
                form_data.append('a_InvDate', $("#InvDate_FormApprovePay").val());

                form_data.append('a_Dpp', $("#DppTagihan_FormApprovePay").val());

              

                $.ajax({
                    cache: false,
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Save_RejectApprovePay.php',
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_ApprovePay").hide();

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
                            $("#Form_ApprovePay").modal('hide'); 

                            $('#BtnSave_ApprovePay').prop('disabled', false);
                            $('#BtnSaveReject_ApprovePay').prop('disabled', false);
                            $('#BtnClose_ApprovePay').prop('disabled', false);
                        } else {
                            $("#PesanError_ApprovePay").html(response.pesan).show();
                            $("#Loading_ApprovePay").hide();

                            $('#BtnSave_ApprovePay').prop('disabled', false);
                            $('#BtnSaveReject_ApprovePay').prop('disabled', false);
                            $('#BtnClose_ApprovePay').prop('disabled', false);
                        }
                    },
                });
            });


        //Match payment
            $('#Form_MatchPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_MatchPay").click(); 
            });
            
            $("#BtnSave_MatchPay").click(function () {

                $('#BtnSave_MatchPay').prop('disabled', true);
                $('#BtnClose_MatchPay').prop('disabled', true);
                $("#Loading_MatchPay").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Matching/SaveMatching?nocache=" + new Date();

                //defauilet
                form_data.append('a_IdSpkUpahHd', $("#IdSpkUpahHd_FormMatchPay").val());
                form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormMatchPay").val());
                form_data.append('a_AsalTransaksi', $("#AsalTransaksi_FormMatchPay").val());
                    
                //content
                form_data.append('a_IdTaskHd', $("#IdTaskHd_FormMatchPay").val());
                form_data.append('a_IdMandor', $("#IdMandor_FormMatchPay").val());

                form_data.append('a_Dpp', $("#Dpp_FormAddPay").val());
                form_data.append('a_Ppn', $("#Ppn_FormAddPay").val());
                form_data.append('a_Pph', $("#Pph_FormAddPay").val());
                form_data.append('a_TotalTagihan', $("#TotalTagihan_FormAddPay").val());
                form_data.append('a_Fix', $("#Fix_FormAddPay").val());
                
                
                form_data.append('a_LastValidate', $("#LastValidate").val());


                form_data.append('a_NmProjectDefault', $("#NmProjectDefault_FormMatchPay").val());
                form_data.append('a_TelegramNotif', $("#TelegramNotif_FormMatchPay").val());

                //invoicing
                form_data.append('a_InvNo', $("#InvNo_FormPay").val());
                form_data.append('a_InvDate', $("#InvDate_FormPay").val());

                form_data.append('a_DatePaid', $("#DatePaySchedule_FormPay").val());

                form_data.append('a_IdPayment', $("#IdPayment_FormMatchPay").val()); //induk

                //dpp nilai lain
                form_data.append('a_NoFp', $("#NoFp_FormAddPay").val());
                form_data.append('a_TglFp', $("#TglFp_FormAddPay").val());
                form_data.append('a_DppLain', $("#DppLain_FormPay").val());
                form_data.append('a_Misc', $("#Misc_FormAddPay").val());

                form_data.append('JumlahDataGra', $("#JumlahDataGra").val());
                var JumlahDataGraAjax = $("#JumlahDataGra").val();

                for(k=1; k<=JumlahDataGraAjax; k++){
                    if($("#IdGrAlatHd-"+k).is(":checked"))
                    form_data.append('IdGrAlatHd'+k,$("#IdGrAlatHd-"+k).val());
                }
                

        
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_MatchPay").hide();
        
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
                            $("#Form_MatchPay").modal('hide'); 

                            $('#BtnSave_MatchPay').prop('disabled', false);
                            $('#BtnClose_MatchPay').prop('disabled', false);
                        } else {
                            $("#PesanError_MatchPay").html(response.pesan).show();
                            $("#Loading_MatchPay").hide();

                            $('#BtnSave_MatchPay').prop('disabled', false);
                            $('#BtnClose_MatchPay').prop('disabled', false);
                        }
                    }
                });
            });


        //Void Payment
            $('#Form_VoidPayment').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_VoidPayment").click(); 
            });

            $("#BtnSave_VoidPayment").click(function () {

                $('#BtnSave_VoidPayment').prop('disabled', true);
                $('#BtnClose_VoidPayment').prop('disabled', true);
                $("#Loading_VoidPayment").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Save_VoidPayment?nocache=" + new Date();

                //default
                form_data.append('a_IdPoHd', $("#IdPoHd_FormVoidPayment").val());
                form_data.append('a_IdProject', $("#IdProjectDefault_FormVoidPayment").val());
                form_data.append('a_IdTaskHd', $("#IdTaskHd_FormVoidPayment").val());

                //content
                form_data.append('a_IdPayment', $("#IdPayment_FormVoidPayment").val());
                form_data.append('a_InvNo', $("#InvNo_FormVoidPayment").val());
                form_data.append('a_IdSupplier', $("#IdMandor_FormVoidPayment").val());
                        
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_VoidPayment").hide();
        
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
                            $("#Form_VoidPayment").modal('hide');
                            $("#form input, #form select").val(""); 

                            //mengaktifkan kembali tombol
                            $('#BtnSave_VoidPayment').prop('disabled', false);
                            $('#BtnClose_VoidPayment').prop('disabled', false);
                            
                        } else {
                            //mengaktifkan kembali tombol
                            $('#BtnSave_VoidPayment').prop('disabled', false);
                            $('#BtnClose_VoidPayment').prop('disabled', false);
                            
                            $("#PesanError_VoidPayment").html(response.pesan).show();
                            $("#Loading_VoidPayment").hide();
                        }
                    }
                });
            });

        //void matching
            $('#Form_VoidMatching').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_VoidMatching").click(); 
            });

            $("#BtnSave_VoidMatching").click(function () {
                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Matching/Save_VoidMatching?nocache=" + new Date();

                //default
                form_data.append('a_IdPoHd', $("#IdPoHd_FormVoidMatching").val());
                form_data.append('a_IdProject', $("#IdProjectDefault_FormVoidMatching").val());
                form_data.append('a_IdTaskHd', $("#IdTaskHd_FormVoidMatching").val());

                //content
                form_data.append('a_IdPayment', $("#IdPayment_FormVoidMatching").val());
                form_data.append('a_InvNo', $("#InvNo_FormVoidMatching").val());
                
                $("#Loading_VoidMatching").show();
        
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_VoidMatching").hide();
        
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
                            $("#Form_VoidMatching").modal('hide');
                            $("#form input, #form select").val(""); 
                            
                        } else {
                            $("#PesanError_VoidMatching").html(response.pesan).show();
                            $("#Loading_VoidMatching").hide();
                        }
                    }
                });
            });



    //===========================> TAX
        //Allocate tax inv
            $('#Form_EditTax').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditTax").click(); 
            });

            $("#BtnSave_EditTax").click(function () {

                $('#BtnSave_EditTax').prop('disabled', true);
                $('#BtnClose_EditTax').prop('disabled', true);
                $("#Loading_EditTax").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Tax/Save_EditTax?nocache=" + new Date();

                //defauilet
                form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormEditTax").val());
                form_data.append('a_IdTaskHd', $("#IdTaskHd_FormEditTax").val());
                form_data.append('a_IdPoHd', $("#IdPoHd_FormEditTax").val());

                //cpntent
                form_data.append('a_ComInv', $("#ComInv_FormEditTax").val());
                form_data.append('a_TglFaktur', $("#TglFaktur_FormEditTax").val());
                form_data.append('a_IdTaxHd', $("#IdTaxHd_FormEditTax").val());
                form_data.append('a_TaxAllocate', $("#TaxAllocate_FormEditTax").val());
                form_data.append('a_NoFaktur', $("#NoFaktur_FormEditTax").val());

                form_data.append('a_DppNilaiLain', $("#DppNilaiLain_FormEditTax").val());


                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_EditTax").hide();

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
                            $("#Form_EditTax").modal('hide'); 

                            //mengaktifkan kembali tombol
                            $('#BtnSave_EditTax').prop('disabled', false);
                            $('#BtnClose_EditTax').prop('disabled', false);
                        } else {
                            $("#PesanError_EditTax").html(response.pesan).show();
                            $("#Loading_EditTax").hide();

                            //mengaktifkan kembali tombol
                            $('#BtnSave_EditTax').prop('disabled', false);
                            $('#BtnClose_EditTax').prop('disabled', false);
                        }
                    },
                });
            });

        //posting
            $('#Form_PostTax').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostTax").click(); 
            });

            $("#BtnSave_PostTax").click(function () {

                $('#BtnSave_PostTax').prop('disabled', true);
                $('#BtnClose_PostTax').prop('disabled', true);
                $("#Loading_PostTax").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Tax/Save_PostTax?nocache=" + new Date();

                //defauilet
                form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormPostTax").val());
                form_data.append('a_IdTaskHd', $("#IdTaskHd_FormPostTax").val());
                form_data.append('a_IdPoHd', $("#IdPoHd_FormPostTax").val());

                //cpntent
                form_data.append('a_ComInv', $("#ComInv_FormPostTax").val());
                form_data.append('a_TglFaktur', $("#TglFaktur_FormPostTax").val());
                form_data.append('a_IdTaxHd', $("#IdTaxHd_FormPostTax").val());
                form_data.append('a_TaxAllocate', $("#TaxAllocate_FormPostTax").val());
                form_data.append('a_NoFaktur', $("#NoFaktur_FormPostTax").val());
                form_data.append('a_IdSupplier', $("#IdSupplier_FormPostTax").val());
                
                form_data.append('a_TaxAmount', $("#TaxAmount_FormPostTax").val());


                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_PostTax").hide();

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
                            $("#Form_PostTax").modal('hide'); 

                             //mengaktifkan kembali tombol
                            $('#BtnSave_PostTax').prop('disabled', false);
                            $('#BtnClose_PostTax').prop('disabled', false);
                        } else {
                            $("#PesanError_PostTax").html(response.pesan).show();
                            $("#Loading_PostTax").hide();

                             //mengaktifkan kembali tombol
                            $('#BtnSave_PostTax').prop('disabled', false);
                            $('#BtnClose_PostTax').prop('disabled', false);
                        }
                    },
                });
            });

        //revise
            $('#Form_RevTax').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_RevTax").click(); 
            });

            $("#BtnSave_RevTax").click(function () {

                $('#BtnSave_RevTax').prop('disabled', true);
                $('#BtnClose_RevTax').prop('disabled', true);
                $('#BtnSaveUnpost_RevTax').prop('disabled', true);
                $("#Loading_RevTax").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Tax/Save_RevTax?nocache=" + new Date();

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

                            $('#BtnSave_RevTax').prop('disabled', false);
                            $('#BtnClose_RevTax').prop('disabled', false);
                            $('#BtnSaveUnpost_RevTax').prop('disabled', false);
                        } else {
                            $("#PesanError_RevTax").html(response.pesan).show();
                            $("#Loading_RevTax").hide();

                            $('#BtnSave_RevTax').prop('disabled', false);
                            $('#BtnClose_RevTax').prop('disabled', false);
                            $('#BtnSaveUnpost_RevTax').prop('disabled', false);
                        }
                    },
                });
            });

            $("#BtnSaveUnpost_RevTax").click(function () {

                $('#BtnSave_RevTax').prop('disabled', true);
                $('#BtnSaveUnpost_RevTax').prop('disabled', true);
                $('#BtnClose_RevTax').prop('disabled', true);
                $("#Loading_RevTax").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Tax/Save_UnpostRevTax?nocache=" + new Date();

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

                            $('#BtnSave_RevTax').prop('disabled', false);
                            $('#BtnSaveUnpost_RevTax').prop('disabled', false);
                            $('#BtnClose_RevTax').prop('disabled', false);

                        } else {
                            $("#PesanError_RevTax").html(response.pesan).show();
                            $("#Loading_RevTax").hide();

                            $('#BtnSave_RevTax').prop('disabled', false);
                            $('#BtnSaveUnpost_RevTax').prop('disabled', false);
                            $('#BtnClose_RevTax').prop('disabled', false);
                        }
                    },
                });
            });


    //===========================> DOCUMENTATION
        //Add Document
            $('#Form_AddDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddDoc").click(); 
            });

            $("#BtnSave_AddDoc").click(function () {
                var form_data = new FormData();

                //defauilet
                form_data.append('IdSpkUpahHd_FormAddDoc', $("#IdSpkUpahHd_FormAddDoc").val());
                form_data.append('IdProjectDefault_FormAddDoc', $("#IdProjectDefault_FormAddDoc").val());
                
                //content
                form_data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
                form_data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);


                $("#Loading_AddDoc").show();
        
                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Dokumentasi/Save_AddDoc.php',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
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
                    }
                });
            });

        //Delete Document
            $('#Form_DelDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelDoc").click(); 
            });

            $("#BtnSave_DelDoc").click(function () {
                var form_data = new FormData();

                //defauilet
                form_data.append('IdSpkUpahHd_FormDelDoc', $("#IdSpkUpahHd_FormDelDoc").val());
                form_data.append('IdProjectDefault_FormDelDoc', $("#IdProjectDefault_FormDelDoc").val());
                
                //content
                form_data.append('IdMsDoc_FormDelDoc', $("#IdMsDoc_FormDelDoc").val());
                form_data.append('FileLokasi_FormDelDoc', $("#FileLokasi_FormDelDoc").val());
                form_data.append('NmFile_FormDelDoc', $("#NmFile_FormDelDoc").val());
                form_data.append('IdTrUpload_FormDelDoc', $("#IdTrUpload_FormDelDoc").val());

                $("#Loading_DelDoc").show();
        
                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Dokumentasi/Save_DelDoc.php',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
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
                    }
                });
            });
    
        //Lock Document
            $('#Form_LockDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_LockDoc").click(); 
            });

            $("#BtnSave_LockDoc").click(function () {
                var form_data = new FormData();

                //defauilet
                form_data.append('IdSpkUpahHd_FormLockDoc', $("#IdSpkUpahHd_FormLockDoc").val());
                form_data.append('IdProjectDefault_FormLockDoc', $("#IdProjectDefault_FormLockDoc").val());
                form_data.append('IdDivPengirim_FormLockDoc', $("#IdDivPengirim_FormLockDoc").val());
                form_data.append('AsalTransaksi_FormLockDoc', $("#AsalTransaksi_FormLockDoc").val());
                
                //content
                form_data.append('IdMsDoc_FormLockDoc', $("#IdMsDoc_FormLockDoc").val());
                form_data.append('IdTrUpload_FormLockDoc', $("#IdTrUpload_FormLockDoc").val());
                
                $("#Loading_LockDoc").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Dokumentasi/Save_LockDoc.php',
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



    //===========================> RETUR METCHING
        //Add matcing
        $('#Form_AddSwRtrMatch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddSwRtrMatch").click(); 
        });

        $("#BtnSave_AddSwRtrMatch").click(function () {
            $("#Loading_AddSwRtrMatch").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/SpkReturn/Save_RtrMatch?nocache=" + new Date();

            //default
            form_data.append('a_IdSpkSewaHd', $("#IdSpkSewaHd_FormAddSwRtrMatch").val());
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddSwRtrMatch").val());
            form_data.append('a_IdDivPengirim', $("#IdDivPengirim_FormAddSwRtrMatch").val());
            form_data.append('a_AsalTransaksi', $("#AsalTransaksi_FormAddSwRtrMatch").val());
            form_data.append('a_IdTaskHd', $("#IdTaskHd_FormAddSwRtrMatch").val());
            
            //content
            form_data.append('a_IdAlatReturHd', $("#IdAlatReturHd_FormAddSwRtrMatch").val());
            form_data.append('a_InvReturDate', $("#InvReturDate_FormAddSwRtrMatch").val());
            form_data.append('a_InvReturNo', $("#InvReturNo_FormAddSwRtrMatch").val());
            form_data.append('a_DppReturHd', $("#DppReturHd_FormAddSwRtrMatch").val());
            form_data.append('a_PpnReturHd', $("#PpnReturHdMatching_FormAddSwRtrMatch").val());
            form_data.append('a_PphReturHd', $("#PphReturHdMatching_FormAddSwRtrMatch").val());
            form_data.append('a_MiscReturHd', $("#SelisihGt_FormAddSwRtrMatch").val());
            form_data.append('a_GrandTotalRetur', $("#GrandTotalReturMatching_FormAddSwRtrMatch").val());

            if($("#Solusi_FormAddSwRtrMatch").is(":checked"))
            form_data.append('a_Solusi', $("#Solusi_FormAddSwRtrMatch").val());

            
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddSwRtrMatch").hide();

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
                        $("#Form_AddSwRtrMatch").modal('hide');
                        $("#form input, #form select").val(""); 
                        
                    } else {
                        $("#PesanError_AddSwRtrMatch").html(response.pesan).show();
                        $("#Loading_AddSwRtrMatch").hide();
                    }
                }
            });
        });

        //del matching
        $('#Form_DelSwRtrMatch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelSwRtrMatch").click(); 
        });

        $("#BtnSave_DelSwRtrMatch").click(function () {
            $("#Loading_DelSwRtrMatch").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/SpkReturn/Save_DelRtrMatch?nocache=" + new Date();

            //default
            form_data.append('a_IdSpkSewaHd', $("#IdSpkSewaHd_FormDelSwRtrMatch").val());
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormDelSwRtrMatch").val());
            form_data.append('a_IdDivPengirim', $("#IdDivPengirim_FormDelSwRtrMatch").val());
            form_data.append('a_AsalTransaksi', $("#AsalTransaksi_FormDelSwRtrMatch").val());
            form_data.append('a_IdTaskHd', $("#IdTaskHd_FormDelSwRtrMatch").val());
            
            //content
            form_data.append('a_IdAlatReturHd', $("#IdAlatReturHd_FormDelSwRtrMatch").val());
            form_data.append('a_IdAlatReturPayment', $("#IdAlatReturPayment_FormDelSwRtrMatch").val());
            form_data.append('a_InvReturNo', $("#InvReturNo_FormDelSwRtrMatch").val());


            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_DelSwRtrMatch").hide();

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
                        $("#Form_DelSwRtrMatch").modal('hide');
                        $("#form input, #form select").val(""); 
                        
                    } else {
                        $("#PesanError_DelSwRtrMatch").html(response.pesan).show();
                        $("#Loading_DelSwRtrMatch").hide();
                    }
                }
            });
        });

        //approve matcbibg
        $('#Form_DelSwRtrMatch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelSwRtrMatch").click(); 
        });

        $("#BtnSave_ApprSwRtrMatch").click(function () {
            $("#Loading_ApprSwRtrMatch").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/SpkReturn/Save_ApprRtrMatch?nocache=" + new Date();

            //default
            form_data.append('a_IdSpkSewaHd', $("#IdSpkSewaHd_FormApprSwRtrMatch").val());
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormApprSwRtrMatch").val());
            form_data.append('a_IdDivPengirim', $("#IdDivPengirim_FormApprSwRtrMatch").val());
            form_data.append('a_AsalTransaksi', $("#AsalTransaksi_FormApprSwRtrMatch").val());
            form_data.append('a_IdTaskHd', $("#IdTaskHd_FormApprSwRtrMatch").val());
            
            //content
            form_data.append('a_IdAlatReturHd', $("#IdAlatReturHd_FormApprSwRtrMatch").val());
            form_data.append('a_IdAlatReturPayment', $("#IdAlatReturPayment_FormApprSwRtrMatch").val());
            form_data.append('a_InvReturNo', $("#InvReturNo_FormApprSwRtrMatch").val());


            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_ApprSwRtrMatch").hide();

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
                        $("#Form_ApprSwRtrMatch").modal('hide');
                        $("#form input, #form select").val(""); 
                        
                    } else {
                        $("#PesanError_ApprSwRtrMatch").html(response.pesan).show();
                        $("#Loading_ApprSwRtrMatch").hide();
                    }
                }
            });
        });

        //void matching
        $('#Form_VoidSwRtrMatch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_VoidSwRtrMatch").click(); 
        });

        $("#BtnSave_VoidSwRtrMatch").click(function () {
            $('#BtnSave_VoidSwRtrMatch').prop('disabled', true);
            $('#BtnClose_VoidSwRtrMatch').prop('disabled', true);
            $("#Loading_VoidSwRtrMatch").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/SpkReturn/Save_VoidRtrMatch?nocache=" + new Date();

            //default
            form_data.append('a_IdSpkSewaHd', $("#IdSpkSewaHd_FormVoidSwRtrMatch").val());
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormVoidSwRtrMatch").val());
            form_data.append('a_IdDivPengirim', $("#IdDivPengirim_FormVoidSwRtrMatch").val());
            form_data.append('a_AsalTransaksi', $("#AsalTransaksi_FormVoidSwRtrMatch").val());
            form_data.append('a_IdTaskHd', $("#IdTaskHd_FormVoidSwRtrMatch").val());
            
            //content
            form_data.append('a_IdAlatReturHd', $("#IdAlatReturHd_FormVoidSwRtrMatch").val());
            form_data.append('a_IdAlatReturPayment', $("#IdAlatReturPayment_FormVoidSwRtrMatch").val());
            form_data.append('a_InvReturNo', $("#InvReturNo_FormVoidSwRtrMatch").val());

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_VoidSwRtrMatch").hide();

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
                        $("#Form_VoidSwRtrMatch").modal('hide');
                        $("#form input, #form select").val(""); 

                        //mengaktifkan kembali tombol
                        $('#BtnSave_VoidSwRtrMatch').prop('disabled', false);
                        $('#BtnClose_VoidSwRtrMatch').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_VoidSwRtrMatch").html(response.pesan).show();
                        $("#Loading_VoidSwRtrMatch").hide();

                        $('#BtnSave_VoidSwRtrMatch').prop('disabled', false);
                        $('#BtnClose_VoidSwRtrMatch').prop('disabled', false);
                    }
                }
            });
        });



    //SETTING
        $('#Form_CancelPo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_CancelPo").click(); 
        });

        //refund cancel 4
        $("#BtnSave_CancelPo_4").click(function () {

            $('#BtnSave_CancelPo_1').prop('disabled', true);
            $('#BtnSave_CancelPo_4').prop('disabled', true);
            $('#BtnClose_CancelPo').prop('disabled', true);
            $("#Loading_CancelPo").show();

            var form_data = new FormData();

            //url form no cache
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Setting/Save_CancelPo4?nocache=" + new Date();

            //defauilet
            form_data.append('IdProjectDefault_FormCancelPo', $("#IdProjectDefault_FormCancelPo").val());
            form_data.append('IdPoHd_FormCancelPo', $("#IdPoHd_FormCancelPo").val());
            form_data.append('IdDivPengirim_FormCancelPo', $("#IdDivPengirim_FormCancelPo").val());
            form_data.append('AsalTransaksi_FormCancelPo', $("#AsalTransaksi_FormCancelPo").val());
            
            //check
            if($("#CheckDulu_FormCancelPo").is(":checked"))
                form_data.append('CheckDulu_FormCancelPo', $("#CheckDulu_FormCancelPo").val());


            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_CancelPo").hide();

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
                        $("#form input, #form select").val(""); 
                        $("#Form_CancelPo").modal('hide'); 

                        //mengaktifkan kembali tombol
                        $('#BtnSave_CancelPo_1').prop('disabled', false);
                        $('#BtnSave_CancelPo_4').prop('disabled', false);
                        $('#BtnClose_CancelPo').prop('disabled', false);

                    } else {
                        $("#PesanError_CancelPo").html(response.pesan).show();
                        $("#Loading_CancelPo").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_CancelPo_1').prop('disabled', false);
                        $('#BtnSave_CancelPo_4').prop('disabled', false);
                        $('#BtnClose_CancelPo').prop('disabled', false);
                    }
                }
            });

        }); 

        //cancel 1. ingin membuka po ini
        $("#BtnSave_CancelPo_1").click(function () {
            $('#BtnSave_CancelPo_1').prop('disabled', true);
            $('#BtnSave_CancelPo_4').prop('disabled', true);
            $('#BtnClose_CancelPo').prop('disabled', true);
            $("#Loading_CancelPo").show();

            var form_data = new FormData();

            //url form no cache
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Setting/Save_CancelPo1?nocache=" + new Date();

            //defauilet
            form_data.append('IdProjectDefault_FormCancelPo', $("#IdProjectDefault_FormCancelPo").val());
            form_data.append('IdPoHd_FormCancelPo', $("#IdPoHd_FormCancelPo").val());
            form_data.append('IdDivPengirim_FormCancelPo', $("#IdDivPengirim_FormCancelPo").val());
            form_data.append('AsalTransaksi_FormCancelPo', $("#AsalTransaksi_FormCancelPo").val());
            
            //check
            if($("#CheckDulu_FormCancelPo").is(":checked"))
                form_data.append('CheckDulu_FormCancelPo', $("#CheckDulu_FormCancelPo").val());

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_CancelPo").hide();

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


                        //$("#view").html(response.html);
                        //$("#form input, #form select").val(""); 
                        //$("#Form_CancelPo").modal('hide'); 
                        window.location.href = 'media?page=c299&'+response.pesan

                        //mengaktifkan kembali tombol
                        $('#BtnSave_CancelPo_1').prop('disabled', false);
                        $('#BtnSave_CancelPo_4').prop('disabled', false);
                        $('#BtnClose_CancelPo').prop('disabled', false);

                    } else {
                        $("#PesanError_CancelPo").html(response.pesan).show();
                        $("#Loading_CancelPo").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_CancelPo_1').prop('disabled', false);
                        $('#BtnSave_CancelPo_4').prop('disabled', false);
                        $('#BtnClose_CancelPo').prop('disabled', false);
                    }
                }
            });


        }); 

         //cancel 5. cancel po 
        $("#BtnSave_CancelPo_5").click(function () {

            $('#BtnSave_CancelPo_5').prop('disabled', true);
            $('#BtnClose_CancelPo').prop('disabled', true);
            $("#Loading_CancelPo").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Setting/Save_CancelPo5?nocache=" + new Date();

            //defauilet
            form_data.append('IdProjectDefault_FormCancelPo', $("#IdProjectDefault_FormCancelPo").val());
            form_data.append('IdPoHd_FormCancelPo', $("#IdPoHd_FormCancelPo").val());
            form_data.append('IdDivPengirim_FormCancelPo', $("#IdDivPengirim_FormCancelPo").val());
            form_data.append('AsalTransaksi_FormCancelPo', $("#AsalTransaksi_FormCancelPo").val());
            
            //check
            if($("#CheckDulu_FormCancelPo").is(":checked"))
                form_data.append('CheckDulu_FormCancelPo', $("#CheckDulu_FormCancelPo").val());

    
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_CancelPo").hide();
    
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
                        $("#Form_CancelPo").modal('hide'); 

                        //mengaktifkan kembali tombol
                        $('#BtnSave_CancelPo_5').prop('disabled', false);
                        $('#BtnClose_CancelPo').prop('disabled', false);

                    } else {
                        $("#PesanError_CancelPo").html(response.pesan).show();
                        $("#Loading_CancelPo").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_CancelPo_5').prop('disabled', false);
                        $('#BtnClose_CancelPo').prop('disabled', false);
                    }
                }
            });

        });

});