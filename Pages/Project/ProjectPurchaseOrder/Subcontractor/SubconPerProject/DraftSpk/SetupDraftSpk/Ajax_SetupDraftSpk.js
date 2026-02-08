$(document).ready(function () {

    $("#pesan-sukses").hide();

    //DRAFT
        //ADD isi pekerjaan
            $('#Form_AddIsiDraft').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddIsiDraft").click(); 
            });

            $("#BtnSave_AddIsiDraft").click(function () {
                var data = new FormData();

                //default
                data.append('IdProjectDefault_FormAddIsiDraft', $("#IdProjectDefault_FormAddIsiDraft").val()); 
                data.append('IdDraftHd_FormAddIsiDraft', $("#IdDraftHd_FormAddIsiDraft").val()); 
                data.append('IdTrRapHd_FormAddIsiDraft', $("#IdTrRapHd_FormAddIsiDraft").val());
                data.append('IdTaskHd_FormAddIsiDraft', $("#IdTaskHd_FormAddIsiDraft").val());
                
                //tele
                data.append('TelegramNotif_FormAddIsiDraft', $("#TelegramNotif_FormAddIsiDraft").val());
                data.append('NmProject_FormAddIsiDraft', $("#NmProject_FormAddIsiDraft").val());

                //content
                data.append('IdMsItemSat_FormAddIsiDraft', $("#IdMsItemSat_FormAddIsiDraft").val());
                data.append('VolumeDraftDt_FormAddIsiDraft', $("#VolumeDraftDt_FormAddIsiDraft").val());
                data.append('TypePekerjaan_FormAddIsiDraft', $("#TypePekerjaan_FormAddIsiDraft").val());
                data.append('KdPekerjaanDraftDt_FormAddIsiDraft', $("#KdPekerjaanDraftDt_FormAddIsiDraft").val());
                data.append('NmPekerjaanDraftDt_FormAddIsiDraft', $("#NmPekerjaanDraftDt_FormAddIsiDraft").val());
                data.append('KdMsCoaProjectDt_FormAddIsiDraft', $("#KdMsCoaProjectDt_FormAddIsiDraft").val());
                data.append('UraianDraftDt_FormAddIsiDraft', $("#UraianDraftDt_FormAddIsiDraft").val());
                data.append('TypePekerjaan_FormAddIsiDraft', $("#TypePekerjaan_FormAddIsiDraft").val());

                data.append('AvailBudget_Form', $("#AvailBudget_Form").val());
                
                $("#Loading_AddIsiDraft").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/Save_AddIsiDraft.php',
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
                        $("#Loading_AddIsiDraft").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_AddIsiDraft").modal('hide'); 
                        } else {
                            $("#PesanError_AddIsiDraft").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        //DELETE isi pekerjaan
            $('#Form_HapusIsiDraft').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_HapusIsiDraft").click(); 
            });

            $("#BtnSave_HapusIsiDraft").click(function () {
                var data = new FormData();

                //default
                data.append('IdProjectDefault_FormHapusIsiDraft', $("#IdProjectDefault_FormHapusIsiDraft").val()); 
                data.append('IdDraftHd_FormHapusIsiDraft', $("#IdDraftHd_FormHapusIsiDraft").val());  
                data.append('IdTrRapHd_FormHapusIsiDraft', $("#IdTrRapHd_FormHapusIsiDraft").val()); //
                data.append('IdTaskHd_FormHapusIsiDraft', $("#IdTaskHd_FormHapusIsiDraft").val()); //

                //content
                data.append('IdDraftDt_FormHapusIsiDraft', $("#IdDraftDt_FormHapusIsiDraft").val());
                data.append('KdPekerjaanDraftDt_FormHapusIsiDraft', $("#KdPekerjaanDraftDt_FormHapusIsiDraft").val());
                data.append('NmPekerjaanDraftDt_FormHapusIsiDraft', $("#NmPekerjaanDraftDt_FormHapusIsiDraft").val());

                //tele
                data.append('TelegramNotif_FormHapusIsiDraft', $("#TelegramNotif_FormHapusIsiDraft").val());
                data.append('NmProject_FormHapusIsiDraft', $("#NmProject_FormHapusIsiDraft").val());
                
                $("#Loading_HapusIsiDraft").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/Save_HapusIsiDraft.php',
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
                        $("#Loading_HapusIsiDraft").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_HapusIsiDraft").modal('hide'); 
                        } else {
                            $("#PesanError_HapusIsiDraft").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //EDIT isi pekerjaan
            $('#Form_EditIsiDraft').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditDraft").click(); 
            });

            $("#BtnSave_EditDraft").click(function () {
                var data = new FormData();

                //default
                data.append('IdProjectDefault_FormEditDraft', $("#IdProjectDefault_FormEditDraft").val());
                data.append('IdDraftHd_FormEditDraft', $("#IdDraftHd_FormEditDraft").val());
                data.append('IdTrRapHd_FormEditDraft', $("#IdTrRapHd_FormEditDraft").val());
                data.append('IdTaskHd_FormEditDraft', $("#IdTaskHd_FormEditDraft").val());

                //tele
                data.append('TelegramNotif_FormEditDraft', $("#TelegramNotif_FormEditDraft").val());
                data.append('NmProject_FormEditDraft', $("#NmProject_FormEditDraft").val());

                //content
                data.append('IdMsSatuan_FormEditDraft', $("#IdMsSatuan_FormEditDraft").val());
                data.append('VolumeDraftDt_FormEditDraft', $("#VolumeDraftDt_FormEditDraft").val());
                            
                data.append('KdPekerjaanDraftDt_FormEditDraft', $("#KdPekerjaanDraftDt_FormEditDraft").val());
                data.append('NmPekerjaanDraftDt_FormEditDraft', $("#NmPekerjaanDraftDt_FormEditDraft").val());
                data.append('KdMsCoaProjectDt_FormEditDraft', $("#KdMsCoaProjectDt_FormEditDraft").val());
                data.append('UraianDraftDt_FormEdit', $("#UraianDraftDt_FormEdit").val());

                
                data.append('TypePekerjaan_FormEditDraft', $("#TypePekerjaan_FormEditDraft").val());

                data.append('UrutanDraft_FormEditDraft', $("#UrutanDraft_FormEditDraft").val());
                data.append('AvailBudget_Form', $("#AvailBudget_Form").val());

                data.append('IdDraftDt_FormEditDraft', $("#IdDraftDt_FormEditDraft").val());

                
                

                $("#Loading_EditDraft").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/Save_EditDraft.php',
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
                        $("#Loading_EditDraft").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_EditIsiDraft").modal('hide'); 
                        } else {
                            $("#PesanError_EditDraft").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

    
    //DOKUMENTASI
        //add 
            $('#Form_AddDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddDoc").click(); 
            });

            $("#BtnSave_AddDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdDraftHd_FormAddDoc', $("#IdDraftHd_FormAddDoc").val());
                data.append('IdProjectDefault_FormAddDoc', $("#IdProjectDefault_FormAddDoc").val());
                data.append('StatusSubkonHd_FormAddDoc', $("#StatusSubkonHd_FormAddDoc").val());
                
                //content
                data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
                data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);


                $("#Loading_AddDoc").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/Dokumentasi/Save_AddDoc.php',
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
                            $("#viewDocument").html(response.html);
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
                data.append('IdDraftHd_FormDelDoc', $("#IdDraftHd_FormDelDoc").val());
                data.append('IdProjectDefault_FormDelDoc', $("#IdProjectDefault_FormDelDoc").val());
                data.append('StatusSubkonHd_FormDelDoc', $("#StatusSubkonHd_FormDelDoc").val());

                
                //content
                data.append('IdMsDoc_FormDelDoc', $("#IdMsDoc_FormDelDoc").val());
                data.append('FileLokasi_FormDelDoc', $("#FileLokasi_FormDelDoc").val());
                data.append('NmFile_FormDelDoc', $("#NmFile_FormDelDoc").val());
                data.append('IdTrUpload_FormDelDoc', $("#IdTrUpload_FormDelDoc").val());
                

                $("#Loading_DelDoc").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/Dokumentasi/Save_DelDoc.php',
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
                            $("#viewDocument").html(response.html);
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
    
        //lock document
            $('#Form_LockDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_LockDoc").click(); 
            });

            $("#BtnSave_LockDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdDraftHd_FormLockDoc', $("#IdDraftHd_FormLockDoc").val());
                data.append('IdProjectDefault_FormLockDoc', $("#IdProjectDefault_FormLockDoc").val());
                data.append('StatusSubkonHd_FormLockDoc', $("#StatusSubkonHd_FormLockDoc").val());
                
                //content
                data.append('IdMsDoc_FormLockDoc', $("#IdMsDoc_FormLockDoc").val());
                data.append('IdTrUpload_FormLockDoc', $("#IdTrUpload_FormLockDoc").val());
                

                $("#Loading_LockDoc").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/Dokumentasi/Save_LockDoc.php',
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
                            $("#viewDocument").html(response.html);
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
    
    //RUBAH VOLUME LAPANGAN
        //QS Rubah Volume
            $('#Form_RubahVol').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_RubahVol").click(); 
            });
    
            $("#BtnSave_RubahVol").click(function () {
                var data = new FormData();
                    
                data.append('IdProjectDefault_FormRubahVol', $("#IdProjectDefault_FormRubahVol").val());
                data.append('IdDraftDt_FormRubahVol', $("#IdDraftDt_FormRubahVol").val());
                data.append('KdPekerjaan_FormRubahVol', $("#KdPekerjaan_FormRubahVol").val());
                data.append('IdDraftHd_FormRubahVol', $("#IdDraftHd_FormRubahVol").val());
                data.append('NmPekerjaan_FormRubahVol', $("#NmPekerjaan_FormRubahVol").val());
                data.append('Vol_FormRubahVol', $("#Vol_FormRubahVol").val());
                data.append('IdMsSatuanRubah_FormRubahVol', $("#IdMsSatuanRubah_FormRubahVol").val());
                data.append('IdTaskHd_FormRubahVol', $("#IdTaskHd_FormRubahVol").val());
        
                $("#Loading_RubahVol").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/HitungVolLapangan/Save_RubahVol.php',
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
                        $("#Loading_RubahVol").hide();
        
                        if (response.status == "sukses") { 
                            $("#ViewDetail").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_RubahVol").modal('hide'); 
                        } else {
                            $("#PesanError_RubahVol").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });

        //QS respon
            $('#Form_ConfVol').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_ConfVol").click(); 
            });
    
            //reject
            $("#BtnSave_RejectConfVol").click(function () {
                var data = new FormData();
                    
                //default
                data.append('IdProjectDefault_FormConfVol', $("#IdProjectDefault_FormConfVol").val());
                data.append('IdDraftHd_FormConfVol', $("#IdDraftHd_FormConfVol").val());
                data.append('IdTaskHd_FormConfVol', $("#IdTaskHd_FormConfVol").val());
                data.append('IdTrRapHd_FormConfVol', $("#IdTrRapHd_FormConfVol").val());

                //tele
                data.append('NmProject_FormConfVol', $("#NmProject_FormConfVol").val());
                data.append('TelegramNotif_FormConfVol', $("#TelegramNotif_FormConfVol").val());                

                //content
                data.append('AlasanPenolakanVol', $("#AlasanPenolakanVol").val());
                
        
                $("#Loading_ConfVol").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/HitungVolLapangan/Save_ResponReject.php',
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
                        $("#Loading_ConfVol").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_ConfVol").modal('hide'); 
                        } else {
                            $("#PesanError_ConfVol").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
            //approve
            $("#BtnSave_ApproveConfVol").click(function () {
                var data = new FormData();
                    
                //default
                data.append('IdProjectDefault_FormConfVol', $("#IdProjectDefault_FormConfVol").val());
                data.append('IdDraftHd_FormConfVol', $("#IdDraftHd_FormConfVol").val());
                data.append('IdTaskHd_FormConfVol', $("#IdTaskHd_FormConfVol").val());
                data.append('IdTrRapHd_FormConfVol', $("#IdTrRapHd_FormConfVol").val());

                //tele
                data.append('NmProject_FormConfVol', $("#NmProject_FormConfVol").val());
                data.append('TelegramNotif_FormConfVol', $("#TelegramNotif_FormConfVol").val());                               
        
                $("#Loading_ConfVol").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/HitungVolLapangan/Save_ResponApprove.php',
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
                        $("#Loading_ConfVol").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_ConfVol").modal('hide'); 
                        } else {
                            $("#PesanError_ConfVol").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //PM Respons
            $('#Form_PmVol').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PmVol").click(); 
            });

            //reject
            $("#BtnSave_RejectPmVol").click(function () {
                var data = new FormData();
                    
                //default
                data.append('IdProjectDefault_FormPmVol', $("#IdProjectDefault_FormPmVol").val());
                data.append('IdDraftHd_FormPmVol', $("#IdDraftHd_FormPmVol").val());
                data.append('IdTaskHd_FormPmVol', $("#IdTaskHd_FormPmVol").val());
                data.append('IdTrRapHd_FormPmVol', $("#IdTrRapHd_FormPmVol").val());

                //tele
                data.append('NmProject_FormPmVol', $("#NmProject_FormPmVol").val());
                data.append('TelegramNotif_FormPmVol', $("#TelegramNotif_FormPmVol").val());     
                
                //content
                data.append('AlasanPenolakan_PmVol', $("#AlasanPenolakan_PmVol").val());

                $("#Loading_PmVol").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/HitungVolLapangan/Save_PmReject.php',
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
                        $("#Loading_PmVol").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_PmVol").modal('hide'); 
                        } else {
                            $("#PesanError_PmVol").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
            //Approve
            $("#BtnSave_ApprovePmVol").click(function () {
                var data = new FormData();
                    
                //default
                data.append('IdProjectDefault_FormPmVol', $("#IdProjectDefault_FormPmVol").val());
                data.append('IdDraftHd_FormPmVol', $("#IdDraftHd_FormPmVol").val());
                data.append('IdTaskHd_FormPmVol', $("#IdTaskHd_FormPmVol").val());
                data.append('IdTrRapHd_FormPmVol', $("#IdTrRapHd_FormPmVol").val());

                //tele
                data.append('NmProject_FormPmVol', $("#NmProject_FormPmVol").val());
                data.append('TelegramNotif_FormPmVol', $("#TelegramNotif_FormPmVol").val());                

                
                

                $("#Loading_PmVol").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/HitungVolLapangan/Save_PmApprove.php',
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
                        $("#Loading_PmVol").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_PmVol").modal('hide'); 
                        } else {
                            $("#PesanError_PmVol").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //KOMPARASI HARGA
            //Add Vendor
                $('#Form_AddVendor').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_AddVendor").click(); 
                });
    
                $("#BtnSave_AddVendor").click(function () {
                    var data = new FormData();
                    
                    //default
                    data.append('IdProjectDefault_Komparasi_AddVendorForm', $("#IdProjectDefault_Komparasi_AddVendorForm").val());
                    data.append('IdDraftHd_Komparasi_Komparasi_AddVendorForm', $("#IdDraftHd_Komparasi_Komparasi_AddVendorForm").val());
                    data.append('IdTrRapHd_AddVendorForm', $("#IdTrRapHd_AddVendorForm").val());
                    data.append('IdTaskHd_AddVendorForm', $("#IdTaskHd_AddVendorForm").val());


                    data.append('IdSupplier', $("#IdSupplier").val());
                    data.append('KetSubkonKompHd', $("#KetSubkonKompHd").val());
                
                    $("#Loading_AddVendor").show();
        
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/KomparasiHarga/Save_AddVendors.php',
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
                            $("#Loading_AddVendor").hide();
        
                            if (response.status == "sukses") { 
                                $("#viewKomparasi").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
        
                                $("#form input, #form select").val(""); 
                                $("#Form_AddVendor").modal('hide'); 
                            } else {
                                $("#PesanError_AddVendor").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) { 
                            alert(xhr.responseText); 
                        }
                    });
                });
    
            //delete vendor
                $('#Form_DeleteVendor').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_DeleteVendor").click(); 
                });

                $("#BtnSave_DeleteVendor").click(function () {
                    var data = new FormData();
                    
                    //default
                    data.append('IdProjectDefault_DelVendorForm', $("#IdProjectDefault_DelVendorForm").val());
                    data.append('IdDraftHd_DelVendorForm', $("#IdDraftHd_DelVendorForm").val());
                    data.append('IdTrRapHd_DelVendorForm', $("#IdTrRapHd_DelVendorForm").val());
                    data.append('IdTaskHd_DelVendorForm', $("#IdTaskHd_DelVendorForm").val());


                    //detail
                    data.append('NmSupplier_DelVendorForm', $("#NmSupplier_DelVendorForm").val());
                    data.append('IdSukonKompHd_DelVendorForm', $("#IdSukonKompHd_DelVendorForm").val());
                    data.append('IdSupplier_DelVendorForm', $("#IdSupplier_DelVendorForm").val());
                
                    $("#Loading_DeleteVendor").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/KomparasiHarga/Save_DeleteVendor.php',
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
                            $("#Loading_DeleteVendor").hide();

                            if (response.status == "sukses") { 
                                $("#viewKomparasi").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();

                                $("#form input, #form select").val(""); 
                                $("#Form_DeleteVendor").modal('hide'); 
                            } else {
                                $("#PesanError_DeleteVendor").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) { 
                            alert(xhr.responseText); 
                        }
                    });
                });
    
            //Harga Satuan komparasi
                $('#Form_AddHargaSatuanInstall').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_AddHargaSatuanInstall").click(); 
                });
    
                $("#BtnSave_AddHargaSatuanInstall").click(function () {
                    var data = new FormData();
                    
                    //default
                    data.append('IdProjectDefault_Komparasi_AddHargaSatuanInstallForm', $("#IdProjectDefault_Komparasi_AddHargaSatuanInstallForm").val());
                    data.append('IdDraftHd_Komp_AddHargaSatuanInstallForm', $("#IdDraftHd_Komp_AddHargaSatuanInstallForm").val());
                    data.append('IdTrRapHd_AddHargaSatuanInstallForm', $("#IdTrRapHd_AddHargaSatuanInstallForm").val());
                    data.append('IdTaskHd_AddHargaSatuanInstallForm', $("#IdTaskHd_AddHargaSatuanInstallForm").val());
        
                    //detail
                    data.append('IdSubkonKompDt_AddHargaSatuanInstallForm', $("#IdSubkonKompDt_AddHargaSatuanInstallForm").val());
                    data.append('Harga_Komp_AddHargaSatuanInstallForm', $("#Harga_Komp_AddHargaSatuanInstallForm").val());
                    data.append('NmSupplier_Komp_AddHargaSatuanInstallForm', $("#NmSupplier_Komp_AddHargaSatuanInstallForm").val());
                        
                    $("#Loading_AddHargaSatuanInstall").show();
        
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/KomparasiHarga/Save_AddHargaSatuanInstall.php',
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
                            $("#Loading_AddHargaSatuanInstall").hide();
        
                            if (response.status == "sukses") { 
                                $("#viewKomparasi").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
        
                                $("#form input, #form select").val(""); 
                                $("#Form_AddHargaSatuanInstall").modal('hide'); 
                            } else {
                                $("#PesanError_AddHargaSatuanInstall").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) { 
                            alert(xhr.responseText); 
                        }
                    });
                });
    
            //RESPOND request pemilihan vendor
                $('#Form_ReqVendor').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_ReqVendor").click(); 
                });
    
                $("#BtnSave_RejectReqVendor").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormReqVendor', $("#IdProjectDefault_FormReqVendor").val());
                    data.append('IdDraftHd_FormReqVendor', $("#IdDraftHd_FormReqVendor").val());
                    data.append('IdTaskHd_FormReqVendor', $("#IdTaskHd_FormReqVendor").val());
                    data.append('IdTrRapHd_FormReqVendor', $("#IdTrRapHd_FormReqVendor").val());
    
                    //tele
                    data.append('NmProject_FormReqVendor', $("#NmProject_FormReqVendor").val());
                    data.append('TelegramNotif_FormReqVendor', $("#TelegramNotif_FormReqVendor").val());            
                    
                    //content
                    data.append('AlasanPenolakan_ReqVendor', $("#AlasanPenolakan_ReqVendor").val());      
    
                    $("#Loading_ReqVendor").show();
    
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/KomparasiHarga/Save_RejectReqVendor.php',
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
                            $("#Loading_ReqVendor").hide();
    
                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
    
                                $("#form input, #form select").val(""); 
                                $("#Form_ReqVendor").modal('hide'); 
                            } else {
                                $("#PesanError_ReqVendor").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });

                $("#BtnSave_ApproveReqVendor").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormReqVendor', $("#IdProjectDefault_FormReqVendor").val());
                    data.append('IdDraftHd_FormReqVendor', $("#IdDraftHd_FormReqVendor").val());
                    data.append('IdTaskHd_FormReqVendor', $("#IdTaskHd_FormReqVendor").val());
                    data.append('IdTrRapHd_FormReqVendor', $("#IdTrRapHd_FormReqVendor").val());
    
                    //tele
                    data.append('NmProject_FormReqVendor', $("#NmProject_FormReqVendor").val());
                    data.append('TelegramNotif_FormReqVendor', $("#TelegramNotif_FormReqVendor").val());            
                    
    
                    $("#Loading_ReqVendor").show();
    
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/KomparasiHarga/Save_ApproveReqVendor.php',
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
                            $("#Loading_ReqVendor").hide();
    
                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
    
                                $("#form input, #form select").val(""); 
                                $("#Form_ReqVendor").modal('hide'); 
                            } else {
                                $("#PesanError_ReqVendor").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });

            //GROSS UP
                $('#Form_GrossUpPpn').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_GrossUpPpn").click(); 
                });

                $("#BtnSave_GrossUpPpn").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormGUPpn', $("#IdProjectDefault_FormGUPpn").val());
                    data.append('IdDraftHd_FormGUPpn', $("#IdDraftHd_FormGUPpn").val());
                    data.append('IdTaskHd_FormGUPpn', $("#IdTaskHd_FormGUPpn").val());
                    data.append('IdTrRapHd_FormGUPpn', $("#IdTrRapHd_FormGUPpn").val());
    
                    //other
                    data.append('NmSupplierChoose_FormGUPpn', $("#NmSupplierChoose_FormGUPpn").val());
                    data.append('IdSupplierChoose_FormGUPpn', $("#IdSupplierChoose_FormGUPpn").val());
                    data.append('IdSubkonKompHd_FormGUPpn', $("#IdSubkonKompHd_FormGUPpn").val());
                    
                    //nilai
                    data.append('PersenGUPph_FormGUPpn', $("#PersenGUPph_FormGUPpn").val()); 
    
                    $("#Loading_GrossUpPpn").show();
    
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/KomparasiHarga/Save_GrossUp.php',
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
                            $("#Loading_GrossUpPpn").hide();
    
                            if (response.status == "sukses") { 
                                $("#viewKomparasi").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
    
                                $("#form input, #form select").val(""); 
                                $("#Form_GrossUpPpn").modal('hide'); 
                            } else {
                                $("#PesanError_GrossUpPpn").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });

            //DOCUMENT TO PAY
                $('#Form_DocToPay').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_DocToPay").click(); 
                });

                $("#BtnSave_DocToPay").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormDocToPay', $("#IdProjectDefault_FormDocToPay").val());
                    data.append('IdDraftHd_FormDocToPay', $("#IdDraftHd_FormDocToPay").val());
                    data.append('IdTaskHd_FormDocToPay', $("#IdTaskHd_FormDocToPay").val());
                    data.append('IdTrRapHd_FormDocToPay', $("#IdTrRapHd_FormDocToPay").val());
    
                    //other
                    data.append('NmSupplierChoose_FormDocToPay', $("#NmSupplierChoose_FormDocToPay").val());
                    data.append('IdSupplierChoose_FormDocToPay', $("#IdSupplierChoose_FormDocToPay").val());
                    data.append('IdSubkonKompHd_FormDocToPay', $("#IdSubkonKompHd_FormDocToPay").val());
                    
                    //nilai
                    data.append('DocToPay_FormDocToPay', $("#DocToPay_FormDocToPay").val()); 
    
                    $("#Loading_DocToPay").show();
    
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/KomparasiHarga/Save_DocToPay.php',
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
                            $("#Loading_DocToPay").hide();
    
                            if (response.status == "sukses") { 
                                $("#viewKomparasi").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
    
                                $("#form input, #form select").val(""); 
                                $("#Form_DocToPay").modal('hide'); 
                            } else {
                                $("#PesanError_DocToPay").html(response.pesan).show();
                                $("#Loading_DocToPay").hide();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });






        //TERM AND COND
            //add
                $('#Form_AddTc').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_AddTc").click(); 
                });

                $("#BtnSave_AddTc").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormAddTc', $("#IdProjectDefault_FormAddTc").val());
                    data.append('IdDraftHd_FormAddTc', $("#IdDraftHd_FormAddTc").val());
                    data.append('IdTaskHd_FormAddTc', $("#IdTaskHd_FormAddTc").val());
                    data.append('IdTrRapHd_FormAddTc', $("#IdTrRapHd_FormAddTc").val());

                    //data
                    data.append('IdTermCondHd', $("#IdTermCondHd").val());
                    data.append('JumlahDataTc', $("#JumlahDataTc").val());

                    var JumlahDataAjax = $("#JumlahDataTc").val();
                    for(i=0; i<JumlahDataAjax; i++){
                        if($("#IdTermCondDt-" + i).is(":checked"))
                            data.append('IdTermCondDt' + i, $("#IdTermCondDt-" + i).val());
                    }
                    
                        
    
                    $("#Loading_AddTc").show();
    
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/TermAndCond/Save_Tc.php',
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
                            $("#Loading_AddTc").hide();
    
                            if (response.status == "sukses") { 
                                $("#viewTc").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
    
                                $("#form input, #form select").val(""); 
                                $("#Form_AddTc").modal('hide'); 
                            } else {
                                $("#PesanError_AddTc").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });

            //del all
                $('#Form_DelTc').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_DelTc").click(); 
                });

                $("#BtnSave_DelTc").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormDelTc', $("#IdProjectDefault_FormDelTc").val());
                    data.append('IdDraftHd_FormDelTc', $("#IdDraftHd_FormDelTc").val());
                    data.append('IdTaskHd_FormDelTc', $("#IdTaskHd_FormDelTc").val());
                    data.append('IdTrRapHd_FormDelTc', $("#IdTrRapHd_FormDelTc").val());
    
                    $("#Loading_DelTc").show();
    
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/TermAndCond/Save_DelTc.php',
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
                            $("#Loading_DelTc").hide();
    
                            if (response.status == "sukses") { 
                                $("#viewTc").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
    
                                $("#form input, #form select").val(""); 
                                $("#Form_DelTc").modal('hide'); 
                            } else {
                                $("#PesanError_DelTc").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });
    
        //PAYMENT TERM
            //add
                $('#Form_AddPay').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_AddPay").click(); 
                });

                $("#BtnSave_AddPay").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormAddPay', $("#IdProjectDefault_FormAddPay").val());
                    data.append('IdDraftHd_FormAddPay', $("#IdDraftHd_FormAddPay").val());
                    data.append('IdTaskHd_FormAddPay', $("#IdTaskHd_FormAddPay").val());
                    data.append('IdTrRapHd_FormAddPay', $("#IdTrRapHd_FormAddPay").val());

                    data.append('TypePay_FormAddPay', $("#TypePay_FormAddPay").val());
                    data.append('NmTerm_FormAddPay', $("#NmTerm_FormAddPay").val());
                    data.append('PersenPay_FormAddPay', $("#PersenPay_FormAddPay").val());

                    data.append('IdSubkonKompHd_FormAddPay', $("#IdSubkonKompHd_FormAddPay").val());
                    data.append('NmSupplierChoose_FormAddPay', $("#NmSupplierChoose_FormAddPay").val());
                    data.append('IdSupplierChoose_FormAddPay', $("#IdSupplierChoose_FormAddPay").val());
                    
                    
                    $("#Loading_AddPay").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/KomparasiHarga/Save_AddPayTerm.php',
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
                                $("#viewKomparasi").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();

                                $("#form input, #form select").val(""); 
                                $("#Form_AddPay").modal('hide'); 
                            } else {
                                $("#PesanError_AddPay").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });
    
            //delete
                $('#Form_DelTerm').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_DelTerm").click(); 
                });
    
                $("#BtnSave_DelTerm").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormDelTerm', $("#IdProjectDefault_FormDelTerm").val());
                    data.append('IdDraftHd_FormDelTerm', $("#IdDraftHd_FormDelTerm").val());
                    data.append('IdTaskHd_FormDelTerm', $("#IdTaskHd_FormDelTerm").val());
                    data.append('IdTrRapHd_FormDelTerm', $("#IdTrRapHd_FormDelTerm").val());

                    data.append('IdPayTerm_FormDelTerm', $("#IdPayTerm_FormDelTerm").val());                    
                    
                    $("#Loading_DelTerm").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/KomparasiHarga/Save_DelTerm.php',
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
                            $("#Loading_DelTerm").hide();

                            if (response.status == "sukses") { 
                                $("#viewKomparasi").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();

                                $("#form input, #form select").val(""); 
                                $("#Form_DelTerm").modal('hide'); 
                            } else {
                                $("#PesanError_DelTerm").html(response.pesan).show();
                                $("#Loading_DelTerm").hide();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });



        //PEMILIHAN VENDOR
            //Pemilihan
                $('#Form_ChooseVendor').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_ChooseVendor").click(); 
                });

                $("#BtnSave_ChooseVendor").click(function () {
                    var data = new FormData();
                    
                    //default
                    data.append('IdProjectDefault_Komparasi_ChooseVendorForm', $("#IdProjectDefault_Komparasi_ChooseVendorForm").val());
                    data.append('IdDraftHd_Komparasi_ChooseVendorForm', $("#IdDraftHd_Komparasi_ChooseVendorForm").val());
                    data.append('IdTrRapHd_ChooseVendorForm', $("#IdTrRapHd_ChooseVendorForm").val());
                    data.append('IdTaskHd_ChooseVendorForm', $("#IdTaskHd_ChooseVendorForm").val());
        
                    //detail
                    data.append('NmSupplier_ChooseVendorForm', $("#NmSupplier_ChooseVendorForm").val());
                    data.append('IdSukonKompHd_ChooseVendorForm', $("#IdSukonKompHd_ChooseVendorForm").val());
                    data.append('IdSupplier_ChooseVendorForm', $("#IdSupplier_ChooseVendorForm").val());
        
                    //tele
                    data.append('TelegramNotif_ChooseVendorForm', $("#TelegramNotif_ChooseVendorForm").val());
                    data.append('NmProject_ChooseVendorForm', $("#NmProject_ChooseVendorForm").val());
                
                    $("#Loading_ChooseVendor").show();
        
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/PemilihanVendor/Save_ChooseVendor.php',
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
                            $("#Loading_ChooseVendor").hide();
        
                            if (response.status == "sukses") { 
                                $("#viewKomparasi").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
        
                                $("#form input, #form select").val(""); 
                                $("#Form_ChooseVendor").modal('hide'); 
                            } else {
                                $("#PesanError_ChooseVendor").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) { 
                            alert(xhr.responseText); 
                        }
                    });
                });
                
            //Pembatalan Pemilihan vendpor
                $('#Form_UnChooseVendor').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_UnChooseVendor").click(); 
                });

                $("#BtnSave_UnChooseVendor").click(function () {
                    var data = new FormData();
                    
                    //default
                    data.append('IdProjectDefault_Komparasi_UnChooseVendorForm', $("#IdProjectDefault_Komparasi_UnChooseVendorForm").val());
                    data.append('IdDraftHd_Komparasi_UnChooseVendorForm', $("#IdDraftHd_Komparasi_UnChooseVendorForm").val());
                    data.append('IdTrRapHd_UnChooseVendorForm', $("#IdTrRapHd_UnChooseVendorForm").val());
                    data.append('IdTaskHd_UnChooseVendorForm', $("#IdTaskHd_UnChooseVendorForm").val());
        
                    //detail
                    data.append('NmSupplier_UnChooseVendorForm', $("#NmSupplier_UnChooseVendorForm").val());
                    data.append('IdSukonKompHd_UnChooseVendorForm', $("#IdSukonKompHd_UnChooseVendorForm").val());
                    data.append('IdSupplier_UnChooseVendorForm', $("#IdSupplier_UnChooseVendorForm").val());
        
                    //tele
                    data.append('TelegramNotif_UnChooseVendorForm', $("#TelegramNotif_UnChooseVendorForm").val());
                    data.append('NmProject_UnChooseVendorForm', $("#NmProject_UnChooseVendorForm").val());
                
                    $("#Loading_UnChooseVendor").show();
        
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/PemilihanVendor/Save_UnChooseVendor.php',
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
                            $("#Loading_UnChooseVendor").hide();
        
                            if (response.status == "sukses") { 
                                $("#viewKomparasi").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
        
                                $("#form input, #form select").val(""); 
                                $("#Form_UnChooseVendor").modal('hide'); 
                            } else {
                                $("#PesanError_UnChooseVendor").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) { 
                            alert(xhr.responseText); 
                        }
                    });
                });

            //RESPOND pemilihan vendor
                $('#Form_PilihVendor').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_PilihVendor").click(); 
                });

                $("#BtnSave_RejectPilihVendor").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormPilihVendor', $("#IdProjectDefault_FormPilihVendor").val());
                    data.append('IdDraftHd_FormPilihVendor', $("#IdDraftHd_FormPilihVendor").val());
                    data.append('IdTaskHd_FormPilihVendor', $("#IdTaskHd_FormPilihVendor").val());
                    data.append('IdTrRapHd_FormPilihVendor', $("#IdTrRapHd_FormPilihVendor").val());
    
                    //tele
                    data.append('NmProject_FormPilihVendor', $("#NmProject_FormPilihVendor").val());
                    data.append('TelegramNotif_FormPilihVendor', $("#TelegramNotif_FormPilihVendor").val());            
                    
                    //content
                    data.append('AlasanPenolakan_PilihVendor', $("#AlasanPenolakan_PilihVendor").val());      
    
                    $("#Loading_PilihVendor").show();
    
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/PemilihanVendor/Save_RejectPilihVendor.php',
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
                            $("#Loading_PilihVendor").hide();
    
                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
    
                                $("#form input, #form select").val(""); 
                                $("#Form_PilihVendor").modal('hide'); 
                            } else {
                                $("#PesanError_PilihVendor").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });

                $("#BtnSave_ApprovePilihVendor").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormPilihVendor', $("#IdProjectDefault_FormPilihVendor").val());
                    data.append('IdDraftHd_FormPilihVendor', $("#IdDraftHd_FormPilihVendor").val());
                    data.append('IdTaskHd_FormPilihVendor', $("#IdTaskHd_FormPilihVendor").val());
                    data.append('IdTrRapHd_FormPilihVendor', $("#IdTrRapHd_FormPilihVendor").val());
    
                    //tele
                    data.append('NmProject_FormPilihVendor', $("#NmProject_FormPilihVendor").val());
                    data.append('TelegramNotif_FormPilihVendor', $("#TelegramNotif_FormPilihVendor").val());            
                    
    
                    $("#Loading_PilihVendor").show();
    
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/PemilihanVendor/Save_ApprovePilihVendor.php',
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
                            $("#Loading_PilihVendor").hide();
    
                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
    
                                $("#form input, #form select").val(""); 
                                $("#Form_PilihVendor").modal('hide'); 
                            } else {
                                $("#PesanError_PilihVendor").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });

            //TAX RESPONSE
                $('#Form_ResponTaxReview').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_TaxReview").click(); 
                });

                //reject
                $("#BtnSave_RejectTaxReview").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormTaxReview', $("#IdProjectDefault_FormTaxReview").val());
                    data.append('IdDraftHd_FormTaxReview', $("#IdDraftHd_FormTaxReview").val());
                    data.append('IdTaskHd_FormTaxReview', $("#IdTaskHd_FormTaxReview").val());
                    data.append('IdTrRapHd_FormTaxReview', $("#IdTrRapHd_FormTaxReview").val());
    
                    //tele
                    data.append('NmProject_FormTaxReview', $("#NmProject_FormTaxReview").val());
                    data.append('TelegramNotif_FormTaxReview', $("#TelegramNotif_FormTaxReview").val());            
                    
                    //content
                    data.append('AlasanPenolakan_TaxReview', $("#AlasanPenolakan_TaxReview").val());      
    
                    $("#Loading_TaxReview").show();
    
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/TaxReview/Save_RejectTax.php',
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
                            $("#Loading_TaxReview").hide();
    
                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();
    
                                $("#form input, #form select").val(""); 
                                $("#Form_ResponTaxReview").modal('hide'); 
                            } else {
                                $("#PesanError_TaxReview").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });
    
                //approve
                $("#BtnSave_ApproveTaxReview").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormTaxReview', $("#IdProjectDefault_FormTaxReview").val());
                    data.append('IdDraftHd_FormTaxReview', $("#IdDraftHd_FormTaxReview").val());
                    data.append('IdTaskHd_FormTaxReview', $("#IdTaskHd_FormTaxReview").val());
                    data.append('IdTrRapHd_FormTaxReview', $("#IdTrRapHd_FormTaxReview").val());

                    //tele
                    data.append('NmProject_FormTaxReview', $("#NmProject_FormTaxReview").val());
                    data.append('TelegramNotif_FormTaxReview', $("#TelegramNotif_FormTaxReview").val());            
                    
                    $("#Loading_TaxReview").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/TaxReview/Save_ApproveTax.php',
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
                            $("#Loading_TaxReview").hide();

                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();

                                $("#form input, #form select").val(""); 
                                $("#Form_ResponTaxReview").modal('hide'); 
                            } else {
                                $("#PesanError_TaxReview").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });
    
            //LEGAL RESPONSE
                $('#Form_ResponLegalReview').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_LegalReview").click(); 
                });
    
                //reject
                $("#BtnSave_RejectLegalReview").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormLegalReview', $("#IdProjectDefault_FormLegalReview").val());
                    data.append('IdDraftHd_FormLegalReview', $("#IdDraftHd_FormLegalReview").val());
                    data.append('IdTaskHd_FormLegalReview', $("#IdTaskHd_FormLegalReview").val());
                    data.append('IdTrRapHd_FormLegalReview', $("#IdTrRapHd_FormLegalReview").val());

                    //tele
                    data.append('NmProject_FormLegalReview', $("#NmProject_FormLegalReview").val());
                    data.append('TelegramNotif_FormLegalReview', $("#TelegramNotif_FormLegalReview").val());            
                    
                    //content
                    data.append('AlasanPenolakan_LegalReview', $("#AlasanPenolakan_LegalReview").val());     
                    data.append('IsiContract_FormLegalReview', $("#IsiContract_FormLegalReview").val());  
                    

                    $("#Loading_LegalReview").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/LegalReview/Save_RejectLegal.php',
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
                            $("#Loading_LegalReview").hide();

                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();

                                $("#form input, #form select").val(""); 
                                $("#Form_ResponLegalReview").modal('hide'); 
                            } else {
                                $("#PesanError_LegalReview").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });
    
                //Approve
                $("#BtnSave_ApproveLegalReview").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormLegalReview', $("#IdProjectDefault_FormLegalReview").val());
                    data.append('IdDraftHd_FormLegalReview', $("#IdDraftHd_FormLegalReview").val());
                    data.append('IdTaskHd_FormLegalReview', $("#IdTaskHd_FormLegalReview").val());
                    data.append('IdTrRapHd_FormLegalReview', $("#IdTrRapHd_FormLegalReview").val());

                    //tele
                    data.append('NmProject_FormLegalReview', $("#NmProject_FormLegalReview").val());
                    data.append('TelegramNotif_FormLegalReview', $("#TelegramNotif_FormLegalReview").val());            
                    
                    //content
                    data.append('IsiContract_FormLegalReview', $("#IsiContract_FormLegalReview").val());  
                    

                    $("#Loading_LegalReview").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/LegalReview/Save_ApproveLegal.php',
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
                            $("#Loading_LegalReview").hide();

                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();

                                $("#form input, #form select").val(""); 
                                $("#Form_ResponLegalReview").modal('hide'); 
                            } else {
                                $("#PesanError_LegalReview").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });
    
    
            //FINAL SPK RESPONSE
                $('#Form_ResponFinalSpk').on('hidden.bs.modal', function (e) { 
                    $("#BtnReset_FinalSpk").click(); 
                });
    
                //reject
                $("#BtnSave_RejectFinalSpk").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormFinalSpk', $("#IdProjectDefault_FormFinalSpk").val());
                    data.append('IdDraftHd_FormFinalSpk', $("#IdDraftHd_FormFinalSpk").val());
                    data.append('IdTaskHd_FormFinalSpk', $("#IdTaskHd_FormFinalSpk").val());
                    data.append('IdTrRapHd_FormFinalSpk', $("#IdTrRapHd_FormFinalSpk").val());

                    //tele
                    data.append('NmProject_FormFinalSpk', $("#NmProject_FormFinalSpk").val());
                    data.append('TelegramNotif_FormFinalSpk', $("#TelegramNotif_FormFinalSpk").val());            
                    
                    //content
                    data.append('AlasanPenolakan_FinalSpk', $("#AlasanPenolakan_FinalSpk").val());     
                    

                    $("#Loading_FinalSpk").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/BookToFinal/Save_RejectFinalSpk.php',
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
                            $("#Loading_FinalSpk").hide();

                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();

                                $("#form input, #form select").val(""); 
                                $("#Form_ResponFinalSpk").modal('hide'); 
                            } else {
                                $("#PesanError_FinalSpk").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });
    
                //approve
                $("#BtnSave_ApproveFinalSpk").click(function () {
                    var data = new FormData();
                        
                    //default
                    data.append('IdProjectDefault_FormFinalSpk', $("#IdProjectDefault_FormFinalSpk").val());
                    data.append('IdDraftHd_FormFinalSpk', $("#IdDraftHd_FormFinalSpk").val());
                    data.append('IdTaskHd_FormFinalSpk', $("#IdTaskHd_FormFinalSpk").val());
                    data.append('IdTrRapHd_FormFinalSpk', $("#IdTrRapHd_FormFinalSpk").val());

                    //tele
                    data.append('NmProject_FormFinalSpk', $("#NmProject_FormFinalSpk").val());
                    data.append('TelegramNotif_FormFinalSpk', $("#TelegramNotif_FormFinalSpk").val());            
                    
                    //content
                    data.append('JumlahItem_FormFinalSpk', $("#JumlahItem_FormFinalSpk").val());     
                    data.append('TotalSisaBudgetPass_FormFinalSpk', $("#TotalSisaBudgetPass_FormFinalSpk").val());  

                    //header
                    data.append('TglSpkSubkonHd_FormFinalSpk', $("#TglSpkSubkonHd_FormFinalSpk").val());  
                    data.append('TglMulaiDraftHd_FormFinalSpk', $("#TglMulaiDraftHd_FormFinalSpk").val());  
                    data.append('TglSelesaiDraftHd_FormFinalSpk', $("#TglSelesaiDraftHd_FormFinalSpk").val());  
                    data.append('KetDraftHd_FormFinalSpk', $("#KetDraftHd_FormFinalSpk").val());  

                    

                    $("#Loading_FinalSpk").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/BookToFinal/Save_ApproveFinalSpk.php',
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
                            $("#Loading_FinalSpk").hide();

                            if (response.status == "sukses") { 
                                $("#view").html(response.html);
                                $("#pesan-sukses").html(response.pesan).fadeIn();

                                $("#form input, #form select").val(""); 
                                $("#Form_ResponFinalSpk").modal('hide'); 
                            } else {
                                $("#PesanError_FinalSpk").html(response.pesan).show();
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            alert(xhr.responseText); 
                        }
                    });
                });
    
                
    
    
                
    
    
    

            
                
    

    

});