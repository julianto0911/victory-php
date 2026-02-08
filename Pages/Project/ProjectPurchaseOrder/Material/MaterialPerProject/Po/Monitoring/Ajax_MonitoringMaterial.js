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
                data.append('IdPoHd_FormAddTask', $("#IdPoHd_FormAddTask").val());
                data.append('IdProjectDefault_FormAddTask', $("#IdProjectDefault_FormAddTask").val());
                data.append('MyIdJabatan_FormAddTask', $("#MyIdJabatan_FormAddTask").val());
                
                //content
                data.append('IdDivTujuan_FormAddTask', $("#IdDivTujuan_FormAddTask").val());
                data.append('KetTask_FormAddTask', $("#KetTask_FormAddTask").val());
                data.append('IdDivPengirim_FormAddTask', $("#IdDivPengirim_FormAddTask").val());

                //tele
                data.append('TelegramNotif_FormAddTask', $("#TelegramNotif_FormAddTask").val());
                data.append('NmProject_FormAddTask', $("#NmProject_FormAddTask").val());              

                $("#Loading_AddTask").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/TaskUpdate/Save_AddTask.php',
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
                data.append('IdPoHd_FormDelTask', $("#IdPoHd_FormDelTask").val());
                data.append('IdProjectDefault_FormDelTask', $("#IdProjectDefault_FormDelTask").val());
                data.append('IdDivPengirim_FormDelTask', $("#IdDivPengirim_FormDelTask").val());
                
                //content
                data.append('IdDiv_Asal_FormDelTask', $("#IdDiv_Asal_FormDelTask").val());
                data.append('IdDiv_Tujuan_FormDelTask', $("#IdDiv_Tujuan_FormDelTask").val());
                data.append('KetTaskHd_FormDelTask', $("#KetTaskHd_FormDelTask").val());
                data.append('IdTaskHd_FormDelTask', $("#IdTaskHd_FormDelTask").val());

                
                $("#Loading_DelTask").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/TaskUpdate/Save_DelTask.php',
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
                data.append('IdPoHd_FormAddDoc', $("#IdPoHd_FormAddDoc").val());
                data.append('IdProjectDefault_FormAddDoc', $("#IdProjectDefault_FormAddDoc").val());
                data.append('IdDivPengirim_FormAddDoc', $("#IdDivPengirim_FormAddDoc").val());
                data.append('AsalTransaksi_FormAddDoc', $("#AsalTransaksi_FormAddDoc").val());
                
                //content
                data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
                data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);

                data.append('a_KetUpload', $("#KetUpload_FormAddDoc").val());

    
                $("#Loading_AddDoc").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Documentation/Save_AddDoc.php',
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
                data.append('IdPoHd_FormDelDoc', $("#IdPoHd_FormDelDoc").val());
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
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Documentation/Save_DelDoc.php',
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
                data.append('IdPoHd_FormLockDoc', $("#IdPoHd_FormLockDoc").val());
                data.append('IdProjectDefault_FormLockDoc', $("#IdProjectDefault_FormLockDoc").val());
                data.append('IdDivPengirim_FormLockDoc', $("#IdDivPengirim_FormLockDoc").val());
                data.append('AsalTransaksi_FormLockDoc', $("#AsalTransaksi_FormLockDoc").val());
                
                //content
                data.append('IdMsDoc_FormLockDoc', $("#IdMsDoc_FormLockDoc").val());
                data.append('IdTrUpload_FormLockDoc', $("#IdTrUpload_FormLockDoc").val());
                
    
                $("#Loading_LockDoc").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Documentation/Save_LockDoc.php',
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
        //add paymenyt
            $('#Form_AddPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddPay").click(); 
            });
    
            $("#BtnSave_AddPay").click(function () {
                // Menonaktifkan tombol dan menampilkan animasi loading
                //$('#BtnClose_AddPay').prop('disabled', true);
                //$('#BtnSave_AddPay').prop('disabled', true);
                $("#Loading_AddPay").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Save_AddPay?nocache=" + new Date();

                //default
                form_data.append('IdPoHd_FormAddPay', $("#IdPoHd_FormAddPay").val());
                form_data.append('IdProjectDefault_FormAddPay', $("#IdProjectDefault_FormAddPay").val());
                form_data.append('IdTaskHd_FormAddPay', $("#IdTaskHd_FormAddPay").val());
                
                //content header
                form_data.append('IdPaymentTerm_FormAddPay', $("#TipePembayaran_FormAddPay").val());
                form_data.append('a_IdSupplier', $("#IdSupplier_FormAddPay").val());
                form_data.append('MaxPembayaran_FormAddPay', $("#MaxPembayaran_FormAddPay").val());
                form_data.append('a_NilaiValidasiSatu', $("#NilaiValidasiSatu").val()); //switch 1

                //DP to Vendor
                form_data.append('TotalPembayaran_FormAddPay', $("#TotalPembayaran_FormAddPay").val()); 
                form_data.append('a_InvNo', $("#NoInv_FormAddPay").val()); //dipake di sp juga
                form_data.append('a_InvDate', $("#InvDate_FormAddPay").val()); //dipake di sp juga
                form_data.append('a_InvDueDate', $("#InvDueDate_FormAddPay").val()); //dipake di sp juga
                form_data.append('a_PaySchDate', $("#PaySchDate_FormAddPay").val());

                //Tambahan Single Payment
                form_data.append('b_NilaiDppInv', $("#NilaiDppInv_FormAddPay").val());
                form_data.append('b_NilaiDppCost', $("#NilaiDppCost_FormAddPay").val());
                form_data.append('b_NilaiPpnInv', $("#NilaiPpnInv_FormAddPay").val());
                form_data.append('b_NilaiPphInv', $("#NilaiPphInv_FormAddPay").val());
                form_data.append('b_Misc', $("#Misc_FormAddPay").val());
                form_data.append('b_GtInv', $("#GtInv_FormAddPay").val());

                //FP
                form_data.append('b_PilihanFakturPajak1', $("#PilihanFakturPajak1").val());
                form_data.append('b_DppLain', $("#DppLain_FormAddPay").val());
                form_data.append('b_NoFp', $("#NoFp_FormAddPay1").val());
                form_data.append('b_TglFp', $("#TglFp_FormAddPay").val());
                form_data.append('b_IdPpn', $("#IdPpn_FormAddPay").val());
                form_data.append('b_IdPph', $("#IdPph_FormAddPay").val());
                
                //GR
                form_data.append('b_LastValidate', $("#LastValidate").val());

                //Offset
                if($("#DpOffset").is(":checked"))
                    form_data.append('b_DpOffset', $("#DpOffset").val());

                form_data.append('b_DpOffset_Amount', $("#DpOffset_Amount").val());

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
                data.append('IdPoHd_FormDelPay', $("#IdPoHd_FormDelPay").val());
                data.append('IdProjectDefault_FormDelPay', $("#IdProjectDefault_FormDelPay").val());
                
                //content
                data.append('a_TypePayment', $("#TypePayment_FormDelPay").val());
                data.append('IdTaskHd_FormDelPay', $("#IdTaskHd_FormDelPay").val());
                data.append('IdMaterialPayment_FormDelPay', $("#IdMaterialPayment_FormDelPay").val());
                data.append('TotalTagihan_FormDelPay', $("#TotalTagihan_FormDelPay").val());

                data.append('a_IdSupplier', $("#IdSupplier_FormDelPay").val());
                data.append('a_InvDate', $("#InvDate_FormDelPay").val());
                data.append('a_InvNo', $("#InvNo_FormDelPay").val());


                $("#Loading_DelPay").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Save_DelPay.php',
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_DelPay").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#form input, #form select").val(""); 
                            $("#Form_DelPay").modal('hide'); 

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
                        } else {
                            $("#PesanError_DelPay").html(response.pesan).show();
                            $("#Loading_DelPay").hide();
                        }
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
                data.append('IdPoHd_FormPostPay', $("#IdPoHd_FormPostPay").val());
                data.append('IdProjectDefault_FormPostPay', $("#IdProjectDefault_FormPostPay").val());
                
                //content
                data.append('IdTaskHd_FormPostPay', $("#IdTaskHd_FormPostPay").val()); //task bawaan

                data.append('TotalTagihan_Finance_FormPostPay', $("#TotalTagihan_Finance_FormPostPay").val());
                data.append('IdMaterialPayment_FormPostPay', $("#IdMaterialPayment_FormPostPay").val());


                //task form
                data.append('IdTaskHd_Finance_FormPostPay', $("#IdTaskHd_Finance_FormPostPay").val()); //task form

                //tax
                data.append('IdPpn_FormPostPay', $("#IdPpn_FormPostPay").val());
                data.append('IdPph_FormPostPay', $("#IdPph_FormPostPay").val());
                data.append('InvNo_FormPostPay', $("#InvNo_FormPostPay").val());
                
                data.append('TypePayment_FormPostPay', $("#TypePayment_FormPostPay").val());
                

                $("#Loading_PostPay").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Save_PostPay.php',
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
                data.append('IdPoHd_FormApprovePay', $("#IdPoHd_FormApprovePay").val());
                data.append('IdProjectDefault_FormApprovePay', $("#IdProjectDefault_FormApprovePay").val());
                
                //content
                data.append('IdTaskHd_FormApprovePay', $("#IdTaskHd_FormApprovePay").val());

                data.append('TotalTagihan_Finance_FormApprovePay', $("#TotalTagihan_Finance_FormApprovePay").val());
                data.append('IdMaterialPayment_FormApprovePay', $("#IdMaterialPayment_FormApprovePay").val());
                data.append('IdSupplier_FormApprovePay', $("#IdSupplier_FormApprovePay").val());

                //tele
                data.append('TelegramNotif_FormApprovePay', $("#TelegramNotif_FormApprovePay").val());
                data.append('NmProject_FormApprovePay', $("#NmProject_FormApprovePay").val());

                //task form
                data.append('IdTaskHd_Finance_FormApprovePay', $("#IdTaskHd_Finance_FormApprovePay").val()); //task form

                data.append('InvNo_FormApprovePay', $("#InvNo_FormApprovePay").val());
                data.append('TypePayment_FormApprovePay', $("#TypePayment_FormApprovePay").val());

                data.append('TotalPpn_FormApprovePay', $("#TotalPpn_FormApprovePay").val());
                data.append('TotalPph_FormApprovePay', $("#TotalPph_FormApprovePay").val());
                data.append('DppCost_FormApprovePay', $("#DppCost_FormApprovePay").val());
                data.append('TotalDpp_FormApprovePay', $("#TotalDpp_FormApprovePay").val());
                data.append('Misc_FormApprovePay', $("#Misc_FormApprovePay").val());


                $("#Loading_ApprovePay").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Save_ApprovePay.php',
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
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
                        } else {
                            $("#PesanError_ApprovePay").html(response.pesan).show();
                            $("#Loading_ApprovePay").hide();
                        }
                    }
                });
            });

            $("#BtnSave_RejectPay").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdPoHd_FormApprovePay', $("#IdPoHd_FormApprovePay").val());
                data.append('IdProjectDefault_FormApprovePay', $("#IdProjectDefault_FormApprovePay").val());
                
                //content
                data.append('IdTaskHd_FormApprovePay', $("#IdTaskHd_FormApprovePay").val());

                data.append('TotalTagihan_Finance_FormApprovePay', $("#TotalTagihan_Finance_FormApprovePay").val());
                data.append('IdMaterialPayment_FormApprovePay', $("#IdMaterialPayment_FormApprovePay").val());
                data.append('IdSupplier_FormApprovePay', $("#IdSupplier_FormApprovePay").val());

                //tele
                data.append('TelegramNotif_FormApprovePay', $("#TelegramNotif_FormApprovePay").val());
                data.append('NmProject_FormApprovePay', $("#NmProject_FormApprovePay").val());

                //task form
                data.append('IdTaskHd_Finance_FormApprovePay', $("#IdTaskHd_Finance_FormApprovePay").val()); //task form

                data.append('InvNo_FormApprovePay', $("#InvNo_FormApprovePay").val());
                data.append('TypePayment_FormApprovePay', $("#TypePayment_FormApprovePay").val());

                data.append('TotalPpn_FormApprovePay', $("#TotalPpn_FormApprovePay").val());
                data.append('TotalPph_FormApprovePay', $("#TotalPph_FormApprovePay").val());
                data.append('DppCost_FormApprovePay', $("#DppCost_FormApprovePay").val());
                data.append('TotalDpp_FormApprovePay', $("#TotalDpp_FormApprovePay").val());
                data.append('Misc_FormApprovePay', $("#Misc_FormApprovePay").val());

                data.append('a_IdPpn', $("#IdPpn_FormApprovePay").val());
                data.append('a_IdPph', $("#IdPph_FormApprovePay").val());


                $("#Loading_ApprovePay").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Save_RejectPay.php',
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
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
                        } else {
                            $("#PesanError_ApprovePay").html(response.pesan).show();
                            $("#Loading_ApprovePay").hide();
                        }
                    }
                });
            });


    
        //Matching
            $('#Form_Matching').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_Matching").click(); 
            });

            $("#BtnSave_Matching").click(function () {
                var data = new FormData();

                //default
                data.append('IdPoHd_FormMatching', $("#IdPoHd_FormMatching").val());
                data.append('IdProjectDefault_FormMatching', $("#IdProjectDefault_FormMatching").val());
                
                //content
                data.append('IdTaskHd_FormMatching', $("#IdTaskHd_FormMatching").val());
                data.append('b_IdMaterialPayment', $("#IdMaterialPayment_FormMatching").val());
                data.append('b_NmProject', $("#NmProject_FormMatching").val());

                //tagihan
                data.append('a_InvNo', $("#NoInv_FormAddPay").val());
                data.append('a_InvDueDate', $("#InvDueDate_FormAddPay").val());
                data.append('a_IdSupplier', $("#IdSupplier_FormMatching").val());

                //inv atas
                data.append('b_TglInv', $("#TglInv_FormAddPay").val());
                data.append('b_NilaiDppInv', $("#NilaiDppInv_FormAddPay").val());
                data.append('b_NilaiPpnInv', $("#NilaiPpnInv_FormAddPay").val());
                data.append('b_NilaiPphInv', $("#NilaiPphInv_FormAddPay").val());
                data.append('b_GtInv', $("#GtInv_FormAddPay").val());
                data.append('b_Misc', $("#Misc_FormAddPay").val());
                data.append('b_NilaiDppCost', $("#NilaiDppCost_FormAddPay").val());

                
                //FP
                data.append('b_NoFp', $("#NoFp_FormAddPay1").val());
                data.append('b_TglFp', $("#TglFp_FormAddPay").val());
                data.append('b_DppLain', $("#DppLain_FormAddPay").val());
                
                data.append('b_JumlahDataGra', $("#JumlahDataGra").val());

                data.append('JumlahDataGra', $("#JumlahDataGra").val());
                var JumlahDataGraAjax = $("#JumlahDataGra").val();
                for(k=1; k<=JumlahDataGraAjax; k++){
                    if($("#IdGrAlatHd-"+k).is(":checked"))
                        data.append('IdGrAlatHd'+k,$("#IdGrAlatHd-"+k).val());
                }

                data.append('b_LastValidate', $("#LastValidate").val());
                
                $("#Loading_Matching").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Matching/Save_Matching.php',
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_Matching").hide();
        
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
                            $("#Form_Matching").modal('hide'); 
                        } else {
                            $("#PesanError_Matching").html(response.pesan).show();
                            $("#Loading_Matching").hide();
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

                 //url form no cache
                var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Matching/Save_VoidMatching?nocache=" + new Date();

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


        //Void Payment
            $('#Form_VoidPayment').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_VoidPayment").click(); 
            });

            $("#BtnSave_VoidPayment").click(function () {

                $('#BtnSave_VoidPayment').prop('disabled', true);
                $('#BtnClose_VoidPayment').prop('disabled', true);
                $("#Loading_VoidPayment").show();

                var form_data = new FormData();

                 //url form no cache
                var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Save_VoidPayment?nocache=" + new Date();

                //default
                form_data.append('a_IdPoHd', $("#IdPoHd_FormVoidPayment").val());
                form_data.append('a_IdProject', $("#IdProjectDefault_FormVoidPayment").val());
                form_data.append('a_IdTaskHd', $("#IdTaskHd_FormVoidPayment").val());

                //content
                form_data.append('a_IdPayment', $("#IdPayment_FormVoidPayment").val());
                form_data.append('a_InvNo', $("#InvNo_FormVoidPayment").val());
                        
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



        



        //Return Matching
            //input
            $('#Form_AddRtrMatch').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddRtrMatch").click(); 
            });

            $("#BtnSave_AddRtrMatch").click(function () {
                var data = new FormData();

                //default
                data.append('IdPoHd_FormAddPay', $("#IdPoHd_FormAddRtrMatch").val());
                data.append('IdProjectDefault_FormAddPay', $("#IdProjectDefault_FormAddRtrMatch").val());
                
                //content
                data.append('IdTaskHd_FormAddPay', $("#IdTaskHd_FormAddRtrMatch").val());
                data.append('a_NilaiValidasi', $("#NilaiValidasi_FormAdd").val());
                data.append('a_IdPoReturHd', $("#IdPoReturHd_FormAddPa").val());


                //tagihan
                data.append('a_InvNo', $("#NoInv_FormAddPay").val());
                data.append('a_IdSupplier', $("#IdSupplier_FormAddRtrMatch").val());

                //payment tempo            
                data.append('b_SelisihPoVsInv', $("#SelisihPoVsInv_FormAdd").val());
                data.append('b_SelisihPph', $("#SelisihPph_FormAdd").val());
                data.append('b_SelisihPpn', $("#SelisihPpn_FormAdd").val());
                data.append('b_SelisihDpp', $("#SelisihDpp_FormAdd").val());

                //inv
                data.append('b_TglInv', $("#TglInv_FormAddPay").val());
                data.append('b_NilaiDppInv', $("#NilaiDppInv_FormAddPay").val());
                data.append('b_NilaiPpnInv', $("#NilaiPpnInv_FormAddPay").val());
                data.append('b_NilaiPphInv', $("#NilaiPphInv_FormAddPay").val());
                data.append('b_GtInv', $("#GtInv_FormAddPay").val());
                
                
                //FP
                data.append('b_NoFp', $("#NoFp_FormAddPay").val());
                data.append('b_TglFp', $("#TglFp_FormAddPay").val());

                //po
                data.append('b_GrandtotalPo', $("#GrandtotalPo_FormAdd").val());

                //taxes
                data.append('b_IdPpn', $("#IdPpn_FormAddPa").val());
                data.append('b_IdPph', $("#IdPph_FormAddPa").val());

                data.append('b_Match', $("#Match_FormAdd").val());
                data.append('b_Jurnal', $("#Jurnal").val());

                $("#Loading_AddRtrMatch").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Return/ReturMatching/Save_AddRtrMatch.php',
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
                        $("#Loading_AddRtrMatch").hide();
        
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
                            $("#Form_AddRtrMatch").modal('hide'); 
                        } else {
                            $("#PesanError_AddRtrMatch").html(response.pesan).show();
                            $("#Loading_AddRtrMatch").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });



            //delete
            $('#Form_DelMatchRtr').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelMatchRtr").click(); 
            });

            $("#BtnSave_DelMatchRtr").click(function () {
                var data = new FormData();

                //default
                data.append('a_IdPoHd', $("#IdPoHd_Form").val());
                data.append('a_IdProjectDefault', $("#IdProjectDefault_Form").val());
                data.append('a_IdTaskHd', $("#IdTaskHd_Form").val());
                data.append('a_AsalTransaksi', $("#AsalTransaksi_Form").val());

                //content
                data.append('a_IdMatReturPayment', $("#IdMatReturPayment_Form").val());
                data.append('a_IdPoReturHd', $("#IdPoReturHd_Form").val());
                data.append('a_InvReturNo', $("#InvReturNo_Form").val());
                data.append('a_IdSupplier', $("#IdSupplier_Form").val());
                

                $("#Loading_DelMatchRtr").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Return/ReturMatching/Save_DelRtrMatch.php',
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
                        $("#Loading_DelMatchRtr").hide();
        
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
                            $("#Form_DelMatchRtr").modal('hide'); 
                        } else {
                            $("#PesanError_DelMatchRtr").html(response.pesan).show();
                            $("#Loading_DelMatchRtr").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });



            //Posting
            $('#Form_PostMatchRtr').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostMatchRtr").click(); 
            });

            $("#BtnSave_PostMatchRtr").click(function () {
                var data = new FormData();

                //default
                data.append('a_IdPoHd', $("#IdPoHd_FormPost").val());
                data.append('a_IdProjectDefault', $("#IdProjectDefault_FormPost").val());
                data.append('a_IdTaskHd', $("#IdTaskHd_FormPost").val());
                data.append('a_AsalTransaksi', $("#AsalTransaksi_FormPost").val());

                //content
                data.append('a_IdMatReturPayment', $("#IdMatReturPayment_FormPost").val());
                data.append('a_IdPoReturHd', $("#IdPoReturHd_FormPost").val());
                data.append('a_InvReturNo', $("#InvReturNo_FormPost").val());
                data.append('a_IdSupplier', $("#IdSupplier_FormPost").val());
                

                $("#Loading_PostMatchRtr").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Return/ReturMatching/Save_PostRtrMatch.php',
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
                        $("#Loading_PostMatchRtr").hide();
        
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
                            $("#Form_PostMatchRtr").modal('hide'); 
                        } else {
                            $("#PesanError_PostMatchRtr").html(response.pesan).show();
                            $("#Loading_PostMatchRtr").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });



    //PO
        //Close PO
            $('#Form_ClosePo').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_ClosePo").click(); 
            });

            $("#BtnSave_ClosePo").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdPoHd_ClosePo', $("#IdPoHd_ClosePo").val());
                data.append('IdProject_ClosePo', $("#IdProject_ClosePo").val());
                data.append('IdTaskHd_ClosePo', $("#IdTaskHd_ClosePo").val());
                data.append('AsalTransaksi_ClosePo', $("#AsalTransaksi_ClosePo").val());
                
                //content
                data.append('IdSupplier_ClosePo', $("#IdSupplier_ClosePo").val());

                //check
                if($("#CheckDulu_ClosePo").is(":checked"))
                data.append('CheckDulu_ClosePo', $("#CheckDulu_ClosePo").val());

    
                $("#Loading_ClosePo").show();
        
                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Po/Save_ClosePo.php',
                    data: data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_ClosePo").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_ClosePo").modal('hide'); 
                        } else {
                            $("#PesanError_ClosePo").html(response.pesan).show();
                            $("#Loading_ClosePo").hide();
                        }
                    }
                });
            });
    
            
    //SETTING
        //cancel PO
            $('#Form_CancelPo').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_CancelPo").click(); 
            });

        //hanya open Saya ingin membuka kembali PO ini
            $("#BtnSave_CancelPo_1").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdProjectDefault_FormCancelPo', $("#IdProjectDefault_FormCancelPo").val());
                data.append('IdPoHd_FormCancelPo', $("#IdPoHd_FormCancelPo").val());
                data.append('IdDivPengirim_FormCancelPo', $("#IdDivPengirim_FormCancelPo").val());
                data.append('AsalTransaksi_FormCancelPo', $("#AsalTransaksi_FormCancelPo").val());
                

                //check
                if($("#CheckDulu_FormCancelPo").is(":checked"))
                data.append('CheckDulu_FormCancelPo', $("#CheckDulu_FormCancelPo").val());

    
                $("#Loading_CancelPo").show();
        
                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Setting/Save_CancelPo.php',
                    data: data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_CancelPo").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
                            $("#form input, #form select").val(""); 
                            $("#Form_CancelPo").modal('hide'); 
                        } else {
                            $("#PesanError_CancelPo").html(response.pesan).show();
                            $("#Loading_CancelPo").hide();
                        }
                    }
                });
            });

        //menghapus po dan mengembalikab barang ke proyek
            $("#BtnSave_CancelPo_2").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdProjectDefault_FormCancelPo', $("#IdProjectDefault_FormCancelPo").val());
                data.append('IdPoHd_FormCancelPo', $("#IdPoHd_FormCancelPo").val());
                data.append('IdDivPengirim_FormCancelPo', $("#IdDivPengirim_FormCancelPo").val());
                data.append('AsalTransaksi_FormCancelPo', $("#AsalTransaksi_FormCancelPo").val());
                
                //check
                if($("#CheckDulu_FormCancelPo").is(":checked"))
                data.append('CheckDulu_FormCancelPo', $("#CheckDulu_FormCancelPo").val());

                $("#Loading_CancelPo").show();
        
                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Setting/Save_CancelPo2.php',
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_CancelPo").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
                            $("#form input, #form select").val(""); 
                            $("#Form_CancelPo").modal('hide'); 
                        } else {
                            $("#PesanError_CancelPo").html(response.pesan).show();
                            $("#Loading_CancelPo").hide();
                        }
                    }
                });
            });

        //menghapus po dan do sekaligus
            $("#BtnSave_CancelPo_3").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdProjectDefault_FormCancelPo', $("#IdProjectDefault_FormCancelPo").val());
                data.append('IdPoHd_FormCancelPo', $("#IdPoHd_FormCancelPo").val());
                data.append('IdDivPengirim_FormCancelPo', $("#IdDivPengirim_FormCancelPo").val());
                data.append('AsalTransaksi_FormCancelPo', $("#AsalTransaksi_FormCancelPo").val());
                
                //check
                if($("#CheckDulu_FormCancelPo").is(":checked"))
                data.append('CheckDulu_FormCancelPo', $("#CheckDulu_FormCancelPo").val());

    
                $("#Loading_CancelPo").show();
        
                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Setting/Save_CancelPo3.php',
                    data: data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_CancelPo").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
                            $("#form input, #form select").val(""); 
                            $("#Form_CancelPo").modal('hide'); 
                        } else {
                            $("#PesanError_CancelPo").html(response.pesan).show();
                            $("#Loading_CancelPo").hide();
                        }
                    }
                });
            }); 


        //cancel 4. retur po dan retur pembayaran
            $("#BtnSave_CancelPo_4").click(function () {
                var form_data = new FormData();

                //url form no cache
                var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Setting/Save_CancelPo4.php?nocache=" + new Date();

                //defauilet
                form_data.append('IdProjectDefault_FormCancelPo', $("#IdProjectDefault_FormCancelPo").val());
                form_data.append('IdPoHd_FormCancelPo', $("#IdPoHd_FormCancelPo").val());
                form_data.append('IdDivPengirim_FormCancelPo', $("#IdDivPengirim_FormCancelPo").val());
                form_data.append('AsalTransaksi_FormCancelPo', $("#AsalTransaksi_FormCancelPo").val());
                
                //check
                if($("#CheckDulu_FormCancelPo").is(":checked"))
                    form_data.append('CheckDulu_FormCancelPo', $("#CheckDulu_FormCancelPo").val());


                $("#Loading_CancelPo").show();
        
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
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
                            $("#form input, #form select").val(""); 
                            $("#Form_CancelPo").modal('hide'); 
                        } else {
                            $("#PesanError_CancelPo").html(response.pesan).show();
                            $("#Loading_CancelPo").hide();
                        }
                    }
                });


                
            }); 

        //cancel 5. cancel po yang sudah ada record void
            $("#BtnSave_CancelPo_5").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdProjectDefault_FormCancelPo', $("#IdProjectDefault_FormCancelPo").val());
                data.append('IdPoHd_FormCancelPo', $("#IdPoHd_FormCancelPo").val());
                data.append('IdDivPengirim_FormCancelPo', $("#IdDivPengirim_FormCancelPo").val());
                data.append('AsalTransaksi_FormCancelPo', $("#AsalTransaksi_FormCancelPo").val());
                

                //check
                if($("#CheckDulu_FormCancelPo").is(":checked"))
                data.append('CheckDulu_FormCancelPo', $("#CheckDulu_FormCancelPo").val());

    
                $("#Loading_CancelPo").show();
        
                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Setting/Save_CancelPo5.php',
                    data: data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_CancelPo").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
                            $("#form input, #form select").val(""); 
                            $("#Form_CancelPo").modal('hide'); 
                        } else {
                            $("#PesanError_CancelPo").html(response.pesan).show();
                            $("#Loading_CancelPo").hide();
                        }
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
            data.append('a_DppNilaiLain', $("#DppNilaiLain_FormEditTax").val());
            

            $("#Loading_EditTax").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Tax/Save_EditTax.php',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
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
            data.append('a_TaxAmount', $("#TaxAmount_FormPostTax").val());
            
            

            $("#Loading_PostTax").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Tax/Save_PostTax.php',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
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
            var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Tax/Save_RevTax.php?nocache=" + new Date();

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

        $("#BtnSaveUnpost_RevTax").click(function () {
            var form_data = new FormData();

            //url form no cache
            var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Tax/Save_UnpostRevTax.php?nocache=" + new Date();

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


    //LOGISTICS
    //edit header
        $('#Form_EditLogistik').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditLogistik").click(); 
        });

        
        $("#BtnSave_EditLogistik").click(function () {
            var form_data = new FormData();
    
            //url form no cache
            var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Logistik/SaveRevHeader.php?nocache=" + new Date();
            
            //Default
            form_data.append('a_IdProjectDefault', $("#IdProject_FormEditLogistik").val());
            form_data.append('a_IdTaskHd', $("#IdTaskHd_FormEditLogistik").val());
            form_data.append('a_IdPoHd', $("#IdPoHd_FormEditLogistik").val());
            form_data.append('a_AsalTransaksi', $("#AsalTransaksi_FormEditLogistik").val());
                
            //content
            form_data.append('a_NoSuratJalan', $("#NoSuratJalan_FormEditLogistik").val());
            form_data.append('a_TglSuratJalan', $("#TglSuratJalan_FormEditLogistik").val());
            form_data.append('a_IdGrHd', $("#IdGrHd_FormEditLogistik").val());

            //gambar
            form_data.append('a_FotoSj', $("#FotoSj_FormEditLogistik")[0].files[0]);

            //user
            form_data.append('a_InputBy', $("#InputBy_FormEditLogistik").val());
            form_data.append('a_PostingBy', $("#PostingBy_FormEditLogistik").val());
            form_data.append('a_KpiScore', $("#KpiScore_FormEditLogistik").val());
            
            //logistik
            form_data.append('a_ShipTo', $("#ShipTo_FormEditLogistik").val());
            
            
            $("#Loading_EditLogistik").show();
    
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_EditLogistik").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_EditLogistik").modal('hide'); 
                    } else {
                        $("#PesanError_EditLogistik").html(response.pesan).show();
                        $("#Loading_EditLogistik").hide();
                    }
                }
            });
        });
        









});