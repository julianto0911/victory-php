$(document).ready(function () {

    $("#pesan-sukses").hide();

    //DETAIL PEKERJAAN
        //add pekerjaan
            $('#Form_AddPekerjaan').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddPekerjaan").click(); 
            });

            $("#BtnSave_AddPekerjaan").click(function () {
                var data = new FormData();

                //dedfault
                data.append('IdProjectDefault', $("#IdProjectDefault").val()); 
                
                data.append('KdPekerjaan', $("#KdPekerjaan").val());
                data.append('NmPekerjaan', $("#NmPekerjaan").val());
                data.append('IdMsItemSat', $("#IdMsItemSat").val());
                data.append('Volume', $("#Volume").val());
                data.append('HargaSatuan', $("#HargaSatuan").val());
                data.append('Subtotal', $("#Subtotal").val());
                data.append('IdTrRapHd', $("#IdTrRapHd").val());
                data.append('KdMsCoaProjectDt', $("#KdMsCoaProjectDt").val());
                data.append('IdSpkUpahHd', $("#IdSpkUpahHd_FormAdd").val());
                data.append('StatusSpkUpahHd_FormAdd', $("#StatusSpkUpahHd_FormAdd").val());
                data.append('UraianPekerjaan', $("#UraianPekerjaan").val());
                data.append('UrutanDalamGroup_FormAdd', $("#UrutanDalamGroup_FormAdd").val());
                
                data.append('NilaiValidasi', $("#NilaiValidasi").val());
                data.append('SelisihPemakaian', $("#SelisihPemakaian").val());
                data.append('TotalBudget', $("#TotalBudget").val());
                
                $("#Loading_AddPekerjaan").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Save_AddPekerjaan.php',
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
                        $("#Loading_AddPekerjaan").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_AddPekerjaan").modal('hide'); 
                        } else {
                            $("#PesanError_AddPekerjaan").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
        
        //delete pekerjaan
            $('#Form_DelPekerjaan').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelPekerjaan").click(); 
            });
        
            $("#BtnSave_DelPekerjaan").click(function () {
                var data = new FormData();

                data.append('IdProjectDefault_FormDel', $("#IdProjectDefault_FormDel").val()); //default
                data.append('IdSpkUpahHd_FormDel', $("#IdSpkUpahHd_FormDel").val()); //default
                data.append('StatusSpkUpahHd_FormDel', $("#StatusSpkUpahHd_FormDel").val()); 
                
                
                data.append('NmGroupDetail_FormDel', $("#NmGroupDetail_FormDel").val());
                data.append('IdSpkUpahDt_FormDel', $("#IdSpkUpahDt_FormDel").val());      
                data.append('NmPekerjaanDetail_FormDel', $("#NmPekerjaanDetail_FormDel").val());    
                

                $("#Loading_DelPekerjaan").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Save_DelPekerjaan.php',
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
                        $("#Loading_DelPekerjaan").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_DelPekerjaan").modal('hide'); 
                        } else {
                            $("#PesanError_DelPekerjaan").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
    
        //edit pekerjaan
            $('#Form_EditPekerjaan').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditPekerjaan").click(); 
            });
    
            $("#BtnSave_EditPekerjaan").click(function () {
                var data = new FormData();

                //dedfault
                data.append('IdProjectDefault', $("#IdProjectDefaultFormEditPekerjaan").val()); 
                data.append('IdSpkUpahHd', $("#IdSpkUpahHd_FormEdit").val());

                
                data.append('KdPekerjaan', $("#KdPekerjaanDetail_FormEdit").val());
                data.append('NmPekerjaan', $("#NmPekerjaanDetail_FormEdit").val());
                data.append('IdMsItemSat', $("#IdMsItemSat_FormEdit").val());
                data.append('Volume', $("#Volume_FormEdit").val());
                data.append('HargaSatuan', $("#HargaSatuan_FormEdit").val());
                data.append('Subtotal', $("#Subtotal_FormEdit").val());
                data.append('IdTrRapHd', $("#IdTrRapHd_EditForm").val());
                data.append('KdMsCoaProjectDt', $("#KdMsCoaProjectDt").val());
                data.append('StatusSpkUpahHd_FormAdd', $("#StatusSpkUpahHd_FormEdit").val());
                data.append('UraianPekerjaan', $("#UraianPekerjaan_FormEdit").val());
                data.append('UrutanDalamGroup_FormAdd', $("#UrutanRealDalamGroup_FormEdit").val());
                data.append('UrutanRealDalamGroup_FormEdit', $("#UrutanRealDalamGroup_FormEdit").val());
                data.append('IdSpkUpahDtDetail_FormEdit', $("#IdSpkUpahDtDetail_FormEdit").val());
                
                
                data.append('NilaiValidasi', $("#NilaiValidasi").val());
                data.append('SelisihPemakaian', $("#SelisihPemakaian").val());
                data.append('TotalBudget', $("#TotalBudget").val());
                
                $("#Loading_EditPekerjaan").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Save_EditPekerjaan.php',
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
                        $("#Loading_EditPekerjaan").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_EditPekerjaan").modal('hide'); 
                        } else {
                            $("#PesanError_EditPekerjaan").html(response.pesan).show();
                            $("#Loading_EditPekerjaan").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
            
    
    
    
    //DOKUMENTASI
        //Add
            $('#Form_AddDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddDoc").click(); 
            });

            $("#BtnSave_AddDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkUpahHd_FormAddDoc', $("#IdSpkUpahHd_FormAddDoc").val());
                data.append('IdProjectDefault_FormAddDoc', $("#IdProjectDefault_FormAddDoc").val());
                data.append('StatusSpkUpahHd_FormAddDoc', $("#StatusSpkUpahHd_FormAddDoc").val());
                
                //content
                data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
                data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);


                $("#Loading_AddDoc").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Dokumentasi/Save_AddDoc.php',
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
                    data.append('IdSpkUpahHd_FormDelDoc', $("#IdSpkUpahHd_FormDelDoc").val());
                    data.append('IdProjectDefault_FormDelDoc', $("#IdProjectDefault_FormDelDoc").val());
                    data.append('IdDivPengirim_FormDelDoc', $("#IdDivPengirim_FormDelDoc").val());
                    data.append('AsalTransaksi_FormDelDoc', $("#AsalTransaksi_FormDelDoc").val());
                    data.append('StatusSpkUpahHd_FormDelDoc', $("#StatusSpkUpahHd_FormDelDoc").val());

                
                    
                    //content
                    data.append('IdMsDoc_FormDelDoc', $("#IdMsDoc_FormDelDoc").val());
                    data.append('FileLokasi_FormDelDoc', $("#FileLokasi_FormDelDoc").val());
                    data.append('NmFile_FormDelDoc', $("#NmFile_FormDelDoc").val());
                    data.append('IdTrUpload_FormDelDoc', $("#IdTrUpload_FormDelDoc").val());
                    

                    $("#Loading_DelDoc").show();
            
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Dokumentasi/Save_DelDoc.php',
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
    
        //lock
            $('#Form_LockDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_LockDoc").click(); 
            });
    
            $("#BtnSave_LockDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkUpahHd_FormLockDoc', $("#IdSpkUpahHd_FormLockDoc").val());
                data.append('IdProjectDefault_FormLockDoc', $("#IdProjectDefault_FormLockDoc").val());
                data.append('StatusSpkUpahHd_FormLockDoc', $("#StatusSpkUpahHd_FormLockDoc").val());

            
                
                //content
                data.append('IdMsDoc_FormLockDoc', $("#IdMsDoc_FormLockDoc").val());
                data.append('IdTrUpload_FormLockDoc', $("#IdTrUpload_FormLockDoc").val());
                

                $("#Loading_LockDoc").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Dokumentasi/Save_LockDoc.php',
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
            
    
    
    //GROUP PEKERJAAN
        //add
            $('#Form_AddGroup').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddGroup").click(); 
            });
    
            $("#BtnSave_AddGroup").click(function () {
                var data = new FormData();
    
                //default
                data.append('IdProject_FormAddGroup', $("#IdProject_FormAddGroup").val());
                data.append('IdSpkUpahHd_FormAddGroup', $("#IdSpkUpahHd_FormAddGroup").val());

                //kontent                
                data.append('NmGroup_FormAddGroup', $("#NmGroup_FormAddGroup").val());
                  
                $("#Loading_AddGroup").show();
    
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Save_AddGroup.php',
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
                        $("#Loading_AddGroup").hide();
    
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
    
                            $("#form input, #form select").val(""); 
                            $("#Form_AddGroup").modal('hide'); 
                        } else {
                            $("#PesanError_AddGroup").html(response.pesan).show();
                            $("#Loading_AddGroup").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
    
        //delete
            $('#Form_DelGroup').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelGroup").click(); 
            });
    
            $("#BtnSave_DelGroup").click(function () {
                var data = new FormData();

                if($("#CheckDulu").is(":checked"))
                data.append('CheckDulu', $("#CheckDulu").val());
    
                //default
                data.append('IdProjectDefault_FormDelGroup', $("#IdProjectDefault_FormDelGroup").val()); //default
                data.append('IdSpkUpahHd_FormDelGroup', $("#IdSpkUpahHd_FormDelGroup").val()); //default
                data.append('StatusSpkUpahHd_FormDelGroup', $("#StatusSpkUpahHd_FormDelGroup").val()); 

                //kontent                
                data.append('KdPekerjaan_FormDelGroup', $("#KdPekerjaan_FormDelGroup").val());
                data.append('KdPekerjaan2_FormDelGroup', $("#KdPekerjaan2_FormDelGroup").val());
                  
                $("#Loading_DelGroup").show();
    
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Save_DelGroup.php',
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
                        $("#Loading_DelGroup").hide();
    
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
    
                            $("#form input, #form select").val(""); 
                            $("#Form_DelGroup").modal('hide'); 
                        } else {
                            $("#PesanError_DelGroup").html(response.pesan).show();
                            $("#Loading_DelGroup").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
    
        //edit
            $('#Form_EditGroup').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditGroup").click(); 
            });
    
            $("#BtnSave_EditGroup").click(function () {
                var data = new FormData();
    
                //default
                data.append('IdProjectDefault_FormEditGroup', $("#IdProjectDefault_FormEditGroup").val()); //default
                data.append('IdSpkUpahHd_FormEditGroup', $("#IdSpkUpahHd_FormEditGroup").val()); //default
                data.append('StatusSpkUpahHd_FormEditGroup', $("#StatusSpkUpahHd_FormEditGroup").val()); 

                //kontent                
                data.append('KdPekerjaan_FormEditGroup', $("#KdPekerjaan_FormEditGroup").val());
                data.append('NmGroupDetail_FormEditGroup', $("#NmGroupDetail_FormEditGroup").val());
                data.append('UrutanGroup_FormEditGroup', $("#UrutanGroup_FormEditGroup").val());
                
                  
                $("#Loading_EditGroup").show();
    
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/Save_EditGroup.php',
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
                        $("#Loading_EditGroup").hide();
    
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
    
                            $("#form input, #form select").val(""); 
                            $("#Form_EditGroup").modal('hide'); 
                        } else {
                            $("#PesanError_EditGroup").html(response.pesan).show();
                            $("#Loading_EditGroup").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });

    
    
    //CONFORM TAX REVIEW
        //
            $('#Form_ConfTax').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditGroup").click(); 
            });

        //approve
            $("#BtnSave_ApproveConfTax").click(function () {
                var data = new FormData();

                //default
                data.append('IdProject_FormConfTax', $("#IdProject_FormConfTax").val()); //default
                data.append('IdSpkUpahHd_FormConfTax', $("#IdSpkUpahHd_FormConfTax").val()); //default

                //kontent                
                data.append('IdPpn_FormConfTax', $("#IdPpn_FormConfTax").val());
                data.append('IdPph_FormConfTax', $("#IdPph_FormConfTax").val());
                data.append('MyIdDivision_FormConfTax', $("#MyIdDivision_FormConfTax").val());
                data.append('MyIdJabatan_FormConfTax', $("#MyIdJabatan_FormConfTax").val());
                data.append('IdTaskHd_FormConfTax', $("#IdTaskHd_FormConfTax").val());
                data.append('AsalTransaksi_FormConfTax', $("#AsalTransaksi_FormConfTax").val());

                //telegram notif
                data.append('NmProjectDefault_FormConfTax', $("#NmProjectDefault_FormConfTax").val());
                data.append('TelegramNotif_FormConfTax', $("#TelegramNotif_FormConfTax").val());

                $("#Loading_ConfTax").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/TaxReview/SaveApprove.php',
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
                        $("#Loading_ConfTax").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_ConfTax").modal('hide'); 
                        } else {
                            $("#PesanError_ConfTax").html(response.pesan).show();
                            $("#Loading_ConfTax").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
    
        //reject
            $("#BtnSave_RejectConfTax").click(function () {
                var data = new FormData();

                //default
                data.append('IdProject_FormConfTax', $("#IdProject_FormConfTax").val()); //default
                data.append('IdSpkUpahHd_FormConfTax', $("#IdSpkUpahHd_FormConfTax").val()); //default

                //kontent                
                data.append('AlasanPenolakan', $("#AlasanPenolakan").val());
                data.append('MyIdDivision_FormConfTax', $("#MyIdDivision_FormConfTax").val());
                data.append('MyIdJabatan_FormConfTax', $("#MyIdJabatan_FormConfTax").val());
                data.append('IdTaskHd_FormConfTax', $("#IdTaskHd_FormConfTax").val());
                data.append('AsalTransaksi_FormConfTax', $("#AsalTransaksi_FormConfTax").val());

                //telegram notif
                data.append('NmProjectDefault_FormConfTax', $("#NmProjectDefault_FormConfTax").val());
                data.append('TelegramNotif_FormConfTax', $("#TelegramNotif_FormConfTax").val());

                $("#Loading_ConfTax").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/TaxReview/SaveReject.php',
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
                        $("#Loading_ConfTax").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_ConfTax").modal('hide'); 
                        } else {
                            $("#PesanError_ConfTax").html(response.pesan).show();
                            $("#Loading_ConfTax").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
    
    //PM POSTING
            $('#Form_PmApproval').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PmApproval").click(); 
            });
        
        //Rreject
            $("#BtnSave_RejectPm").click(function () {
                var data = new FormData();

                //default
                data.append('IdProject_FormPmApproval', $("#IdProject_FormPmApproval").val()); //default
                data.append('IdSpkUpahHd_FormPmApproval', $("#IdSpkUpahHd_FormPmApproval").val()); //default

                //kontent                
                data.append('AlasanPenolakan_FormPmApproval', $("#AlasanPenolakan_FormPmApproval").val());
                data.append('MyIdDivision_FormPmApproval', $("#MyIdDivision_FormPmApproval").val());
                data.append('MyIdJabatan_FormPmApproval', $("#MyIdJabatan_FormPmApproval").val());
                data.append('IdTaskHd_FormPmApproval', $("#IdTaskHd_FormPmApproval").val());
                data.append('AsalTransaksi_FormPmApproval', $("#AsalTransaksi_FormPmApproval").val());

                //telegram notif
                data.append('NmProjectDefault_FormPmApproval', $("#NmProjectDefault_FormPmApproval").val());
                data.append('TelegramNotif_FormPmApproval', $("#TelegramNotif_FormPmApproval").val());

                $("#Loading_PmApproval").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/PmPosting/SaveReject.php',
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
                        $("#Loading_PmApproval").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_PmApproval").modal('hide'); 
                        } else {
                            $("#PesanError_PmApproval").html(response.pesan).show();
                            $("#Loading_PmApproval").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
    
        //Approve
            $("#BtnSave_ApprovePm").click(function () {
                var data = new FormData();

                //default
                data.append('IdProject_FormPmApproval', $("#IdProject_FormPmApproval").val()); //default
                data.append('IdSpkUpahHd_FormPmApproval', $("#IdSpkUpahHd_FormPmApproval").val()); //default

                //kontent                
                data.append('AlasanPenolakan_FormPmApproval', $("#AlasanPenolakan_FormPmApproval").val());
                data.append('MyIdDivision_FormPmApproval', $("#MyIdDivision_FormPmApproval").val());
                data.append('MyIdJabatan_FormPmApproval', $("#MyIdJabatan_FormPmApproval").val());
                data.append('IdTaskHd_FormPmApproval', $("#IdTaskHd_FormPmApproval").val());
                data.append('AsalTransaksi_FormPmApproval', $("#AsalTransaksi_FormPmApproval").val());

                //telegram notif
                data.append('NmProjectDefault_FormPmApproval', $("#NmProjectDefault_FormPmApproval").val());
                data.append('TelegramNotif_FormPmApproval', $("#TelegramNotif_FormPmApproval").val());

                $("#Loading_PmApproval").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/PmPosting/SaveApprove.php',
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
                        $("#Loading_PmApproval").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_PmApproval").modal('hide'); 
                        } else {
                            $("#PesanError_PmApproval").html(response.pesan).show();
                            $("#Loading_PmApproval").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
    
    //OD APPROVAL
        $('#Form_OdApproval').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_OdApproval").click(); 
        });
    
        //Rreject
            $("#BtnSave_RejectOd").click(function () {
                var data = new FormData();

                //default
                data.append('IdProject_FormOdApproval', $("#IdProject_FormOdApproval").val()); //default
                data.append('IdSpkUpahHd_FormOdApproval', $("#IdSpkUpahHd_FormOdApproval").val()); //default

                //kontent                
                data.append('AlasanPenolakan_FormOdApproval', $("#AlasanPenolakan_FormOdApproval").val());
                data.append('MyIdDivision_FormOdApproval', $("#MyIdDivision_FormOdApproval").val());
                data.append('MyIdJabatan_FormOdApproval', $("#MyIdJabatan_FormOdApproval").val());
                data.append('IdTaskHd_FormOdApproval', $("#IdTaskHd_FormOdApproval").val());
                data.append('AsalTransaksi_FormOdApproval', $("#AsalTransaksi_FormOdApproval").val());

                //telegram notif
                data.append('NmProjectDefault_FormOdApproval', $("#NmProjectDefault_FormOdApproval").val());
                data.append('TelegramNotif_FormOdApproval', $("#TelegramNotif_FormOdApproval").val());

                $("#Loading_OdApproval").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/OdApprove/SaveReject.php',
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
                        $("#Loading_OdApproval").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_OdApproval").modal('hide'); 
                        } else {
                            $("#PesanError_OdApproval").html(response.pesan).show();
                            $("#Loading_OdApproval").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
    
        //Rreject
            $("#BtnSave_ApproveOd").click(function () {
                var data = new FormData();

                //default
                data.append('IdProject_FormOdApproval', $("#IdProject_FormOdApproval").val()); //default
                data.append('IdSpkUpahHd_FormOdApproval', $("#IdSpkUpahHd_FormOdApproval").val()); //default

                //kontent                
                data.append('AlasanPenolakan_FormOdApproval', $("#AlasanPenolakan_FormOdApproval").val());
                data.append('MyIdDivision_FormOdApproval', $("#MyIdDivision_FormOdApproval").val());
                data.append('MyIdJabatan_FormOdApproval', $("#MyIdJabatan_FormOdApproval").val());
                data.append('IdTaskHd_FormOdApproval', $("#IdTaskHd_FormOdApproval").val());
                data.append('AsalTransaksi_FormOdApproval', $("#AsalTransaksi_FormOdApproval").val());
                data.append('IdKetentuan_FormOdApproval', $("#IdKetentuan_FormOdApproval").val());
                
                data.append('IdPpn_FormOdApproval', $("#IdPpn_FormOdApproval").val());
                data.append('IdPph_FormOdApproval', $("#IdPph_FormOdApproval").val());
                


                //telegram notif
                data.append('NmProjectDefault_FormOdApproval', $("#NmProjectDefault_FormOdApproval").val());
                data.append('TelegramNotif_FormOdApproval', $("#TelegramNotif_FormOdApproval").val());

                $("#Loading_OdApproval").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/DetailPekerjaanUpah/OdApprove/SaveApprove.php',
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
                        $("#Loading_OdApproval").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_OdApproval").modal('hide'); 
                        } else {
                            $("#PesanError_OdApproval").html(response.pesan).show();
                            $("#Loading_OdApproval").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText);
                    }
                });
            });
        
    
        
            

    
    
    
    
    
    
});