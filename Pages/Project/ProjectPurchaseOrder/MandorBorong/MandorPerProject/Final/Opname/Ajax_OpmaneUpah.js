$(document).ready(function () {

    $("#pesan-sukses").hide();

    //OPNAME
        //add opname
            /*
            $('#Form_AddOpname').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddOpname").click(); 
            });

            $("#BtnSave_AddOpname").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_FormAdd', $("#IdProjectDefault_FormAdd").val()); //defalurt
                data.append('IdSpkUpahHdDefault_FormAdd', $("#IdSpkUpahHdDefault_FormAdd").val()); //default
                data.append('TabWindowDefault_FormAdd', $("#TabWindowDefault_FormAdd").val()); //default

                //header 
                data.append('TglMulaiOpname', $("#TglMulaiOpname").val()); 
                data.append('TglSelesaiOpname', $("#TglSelesaiOpname").val()); 
                data.append('CatOpnameHd', $("#CatOpnameHd").val()); 
                data.append('JumlahTukang_FormAdd', $("#JumlahTukang_FormAdd").val()); 
                data.append('UpahMaxPayOff_FormAdd', $("#UpahMaxPayOff_FormAdd").val()); 
    
                //pekerjaan detail
                    data.append('JumlahData_FormAdd', $("#JumlahData_FormAdd").val());
                    var JumlahDataAjax = $("#JumlahData_FormAdd").val();

                    for(i=1; i<=JumlahDataAjax; i++){
                        data.append('IdSpkUpahDt_FormAdd' + i, $("#IdSpkUpahDt_FormAdd-" + i).val());
                        data.append('VolOpname_FormAdd' + i, $("#VolOpname_FormAdd-" + i).val());
                        data.append('VolSpk_FormAdd' + i, $("#VolSpk_FormAdd-" + i).val());
                        data.append('LastVol_FormAdd' + i, $("#LastVol_FormAdd-" + i).val());
                    }
                
                //hutang mandor
                    data.append('GrandTotalCn_FormAdd', $("#GrandTotalCn_FormAdd").val()); 
                    data.append('MaxBayar_FormAdd', $("#MaxBayar_FormAdd").val());

                
                //nopfit   
                    data.append('NmProjectDefault_FormAdd', $("#NmProjectDefault_FormAdd").val()); 
                    data.append('TelegramNotif_FormAdd', $("#TelegramNotif_FormAdd").val()); 
                
        
                $("#Loading_AddOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_AddOpname.php',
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
                        $("#Loading_AddOpname").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_AddOpname").modal('hide'); 
                        } else {
                            $("#PesanError_AddOpname").html(response.pesan).show();
                            $("#Loading_AddOpname").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
            */
            $('#Form_AddNewOp').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddNewOp").click(); 
            });

            $("#BtnSave_AddNewOp").click(function () {
                //$('#BtnSave_AddNewOp').prop('disabled', true);
                //$('#BtnClose_AddNewOp').prop('disabled', true);
                $("#Loading_AddNewOp").show();

                var form_data = new FormData();
                var url = "Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_AddNewOp?nocache=" + new Date();

                //default
                form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddNewOp").val());
                form_data.append('a_IdSpkUpahHdDefault', $("#IdSpkUpahHdDefault_FormAddNewOp").val());
                form_data.append('a_TabWindowDefault', $("#TabWindowDefault_FormAddNewOp").val());
                
                //content
                form_data.append('a_JumlahTukang', $("#JumlahTukang_FormAddNewOp").val());
                form_data.append('a_TglOp', $("#TglOp_FormAddNewOp").val());
                form_data.append('a_StartOp', $("#StartOp_FormAddNewOp").val());
                form_data.append('a_EndOp', $("#EndOp_FormAddNewOp").val());
                form_data.append('a_CatOpnameHd', $("#CatOpnameHd_FormAddNewOp").val());
                form_data.append('a_NmProjectDefault', $("#NmProjectDefault_FormAddNewOp").val());
                

                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_AddNewOp").hide();

                        if (response.status == "sukses") { 

                            window.location.href = 'media?page=c400&'+response.pesan

                            //mengaktifkan kembali tombol
                            $('#BtnSave_AddNewOp').prop('disabled', false);
                            $('#BtnClose_AddNewOp').prop('disabled', false);
                            
                        } else {
                            $("#PesanError_AddNewOp").html(response.pesan).show();
                            $("#Loading_AddNewOp").hide();

                            //mengaktifkan kembali tombol
                            $('#BtnSave_AddNewOp').prop('disabled', false);
                            $('#BtnClose_AddNewOp').prop('disabled', false);
                        }
                    }
                });
            });
        
        //edit
            $('#Form_EditOpname').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditOpname").click(); 
            });
        
            $("#BtnSave_EditOpname").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_DefaultFormEdit', $("#IdProjectDefault_DefaultFormEdit").val()); //defalurt
                data.append('IdSpkUpahHd_DefaultFormEdit', $("#IdSpkUpahHd_DefaultFormEdit").val()); //default
                data.append('TabWindowDefault_FormEdit', $("#TabWindowDefault_FormEdit").val()); //default

                //header 
                data.append('IdOpnameUpahHd_FormEdit', $("#IdOpnameUpahHd_FormEdit").val()); 
                data.append('CatatanHd_FormEdit', $("#CatatanHd_FormEdit").val()); 
                data.append('JumlahPekerja_FormEdit', $("#JumlahPekerja_FormEdit").val()); 
                

                //pekerjaan detail
                data.append('JumlahData_FormEdit', $("#JumlahData_FormEdit").val());
                var JumlahDataAjax = $("#JumlahData_FormEdit").val();

                for(i=1; i<=JumlahDataAjax; i++){
                    data.append('IdSpkUpahDt_FormEdit' + i, $("#IdSpkUpahDt_FormEdit-" + i).val());
                    data.append('IdOpnameUpahDt_FormEdit'+i, $("#IdOpnameUpahDt_FormEdit-" + i).val());
                    data.append('VolOpname_FormEdit' + i, $("#VolOpname_FormEdit-" + i).val());
                    data.append('VolSpk_FormEdit' + i, $("#VolSpk_FormEdit-" + i).val());
                    data.append('LastVol_FormEdit' + i, $("#LastVol_FormEdit-" + i).val());
                }

                //hutang mandor
                    data.append('JumlahDataCreditNote_FormEdit', $("#JumlahDataCreditNote_FormEdit").val());
                    var JumlahDataCreditEditAjax = $("#JumlahDataCreditNote_FormEdit").val();
                
                    for (j = 1; j <= JumlahDataCreditEditAjax; j++){
                        if($("#Checklist-" + j).is(":checked"))
                            data.append('Checklist' + j, $("#Checklist-" + j).val());
                            data.append('IdUpahCnDt_FormEdit' + j, $("#IdUpahCnDt_FormEdit-" + j).val());
                    }
                
                
                $("#Loading_EditOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_EditOpname.php',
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
                        $("#Loading_EditOpname").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_EditOpname").modal('hide'); 
                        } else {
                            $("#PesanError_EditOpname").html(response.pesan).show();
                            $("#Loading_EditOpname").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
        
        //post  //untuk submit
            $('#Form_PostOpname').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostOpname").click(); 
            });
        
            $("#BtnSave_PostOpname").click(function () {
                var data = new FormData();

                if($("#CheckDulu_FormApprove").is(":checked"))
                data.append('CheckDulu_FormApprove', $("#CheckDulu_FormApprove").val());

                //defaut
                data.append('IdProjectDefault_DefaultFormPost', $("#IdProjectDefault_DefaultFormPost").val()); //defalurt
                data.append('IdSpkUpahHd_DefaultFormPost', $("#IdSpkUpahHd_DefaultFormPost").val()); //default
                data.append('TabWindowDefault_FormPost', $("#TabWindowDefault_FormPost").val()); //default

                //header 
                data.append('IdOpnameUpahHd_FormPost', $("#IdOpnameUpahHd_FormPost").val()); 
                data.append('TotalOpname_FormPost', $("#TotalOpname_FormPost").val()); 
                data.append('SisaTagihan_FormPost', $("#SisaTagihan_FormPost").val()); 
                data.append('JumlahPekerja_FormPost', $("#JumlahPekerja_FormPost").val()); 
                
                //hutang mandor
                data.append('GrandTotalHutangMandor_FormPost', $("#GrandTotalHutangMandor_FormPost").val()); 

                //nopfit   
                data.append('NmProjectDefault_FormPost', $("#NmProjectDefault_FormPost").val()); 
                data.append('TelegramNotif_FormPost', $("#TelegramNotif_FormPost").val()); 
                
                
                $("#Loading_PostOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_PostOpname.php',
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
                            $("#Form_PostOpname").modal('hide'); 
                        } else {
                            $("#PesanError_PostOpname").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
        
        //posting pm
            $('#Form_PostOpname_1').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostOpname_1").click(); 
            });

            $("#BtnSave_PostOpname_1").click(function () {
                var data = new FormData();

                if($("#CheckDulu_FormApprove").is(":checked"))
                data.append('CheckDulu_FormApprove', $("#CheckDulu_FormApprove").val());

                //defaut
                data.append('IdProjectDefault_DefaultFormPost_1', $("#IdProjectDefault_DefaultFormPost_1").val()); //defalurt
                data.append('IdSpkUpahHd_DefaultFormPost_1', $("#IdSpkUpahHd_DefaultFormPost_1").val()); //default
                data.append('TabWindowDefault_FormPost_1', $("#TabWindowDefault_FormPost_1").val()); //default

                //header 
                data.append('IdOpnameUpahHd_FormPost_1', $("#IdOpnameUpahHd_FormPost_1").val()); 
                data.append('TotalOpname_FormPost_1', $("#TotalOpname_FormPost_1").val()); 
                data.append('SisaTagihan_FormPost_1', $("#SisaTagihan_FormPost_1").val()); 
                data.append('JumlahPekerja_FormPost_1', $("#JumlahPekerja_FormPost_1").val()); 
                
                //hutang mandor
                data.append('GrandTotalHutangMandor_FormPost_1', $("#GrandTotalHutangMandor_FormPost_1").val()); 
                data.append('LihatDetailPekerjaanPost_1', $("#LihatDetailPekerjaanPost_1").val()); 
                

                //nopfit   
                data.append('NmProjectDefault_FormPost_1', $("#NmProjectDefault_FormPost_1").val()); 
                data.append('TelegramNotif_FormPost_1', $("#TelegramNotif_FormPost_1").val()); 

                //task
                data.append('IdTaskHd_FormPost_1', $("#IdTaskHd_FormPost_1").val()); 
                
                
                
                $("#Loading_PostOpname_1").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_PostOpname_1.php',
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
                        $("#Loading_PostOpname_1").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_PostOpname_1").modal('hide'); 
                        } else {
                            $("#PesanError_PostOpname_1").html(response.pesan).show();
                            $("#Loading_PostOpname_1").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
            $("#BtnReject_PostOpname_1").click(function () {
                var data = new FormData();

                if($("#CheckDulu_FormApprove").is(":checked"))
                data.append('CheckDulu_FormApprove', $("#CheckDulu_FormApprove").val());

                //defaut
                data.append('IdProjectDefault_DefaultFormPost_1', $("#IdProjectDefault_DefaultFormPost_1").val()); //defalurt
                data.append('IdSpkUpahHd_DefaultFormPost_1', $("#IdSpkUpahHd_DefaultFormPost_1").val()); //default
                data.append('TabWindowDefault_FormPost_1', $("#TabWindowDefault_FormPost_1").val()); //default

                //header 
                data.append('IdOpnameUpahHd_FormPost_1', $("#IdOpnameUpahHd_FormPost_1").val()); 
                data.append('TotalOpname_FormPost_1', $("#TotalOpname_FormPost_1").val()); 
                data.append('SisaTagihan_FormPost_1', $("#SisaTagihan_FormPost_1").val()); 
                data.append('JumlahPekerja_FormPost_1', $("#JumlahPekerja_FormPost_1").val()); 
                
                //hutang mandor
                data.append('GrandTotalHutangMandor_FormPost_1', $("#GrandTotalHutangMandor_FormPost_1").val()); 
                data.append('LihatDetailPekerjaanPost_1', $("#LihatDetailPekerjaanPost_1").val()); 

                data.append('AlasanPenolakanPosting', $("#AlasanPenolakanPosting").val()); 
                
                

                //nopfit   
                data.append('NmProjectDefault_FormPost_1', $("#NmProjectDefault_FormPost_1").val()); 
                data.append('TelegramNotif_FormPost_1', $("#TelegramNotif_FormPost_1").val()); 

                //task
                data.append('IdTaskHd_FormPost_1', $("#IdTaskHd_FormPost_1").val()); 
                
                
                
                $("#Loading_PostOpname_1").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_RejectOpname_1.php',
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
                        $("#Loading_PostOpname_1").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_PostOpname_1").modal('hide'); 
                        } else {
                            $("#PesanError_PostOpname_1").html(response.pesan).show();
                            $("#Loading_PostOpname_1").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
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
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_ApproveOpname.php',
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

                data.append('AlasanPenolakanApproval', $("#AlasanPenolakanApproval").val()); 
                
                

                if($("#CheckDulu_FormApprove").is(":checked"))
                    data.append('CheckDulu_FormApprove', $("#CheckDulu_FormApprove").val());
                
                //notif
                data.append('NmProject_FormApprove', $("#NmProject_FormApprove").val()); 
                data.append('TelegramNotif_FormApprove', $("#TelegramNotif_FormApprove").val()); 
                
                
                $("#Loading_ApproveOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_RejectOpname.php',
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

 
        //delete
            $('#Form_DelOpname').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelOpname").click(); 
            });
        
            $("#BtnSave_DelOpname").click(function () {
                var data = new FormData();

                if($("#CheckDulu_FormApprove").is(":checked"))
                    data.append('CheckDulu_FormApprove', $("#CheckDulu_FormApprove").val());

                //defaut
                data.append('IdProjectDefault_DefaultFormDel', $("#IdProjectDefault_DefaultFormDel").val()); //defalurt
                data.append('IdSpkUpahHd_DefaultFormDel', $("#IdSpkUpahHd_DefaultFormDel").val()); //default
                data.append('TabWindowDefault_FormDel', $("#TabWindowDefault_FormDel").val()); //default

                //header 
                data.append('IdOpnameUpahHd_FormDel', $("#IdOpnameUpahHd_FormDel").val()); 

                //CN
                data.append('JumlahData_DelCn', $("#JumlahData_DelCn").val());
                var JumlahData_DelCn_Ajax = $("#JumlahData_DelCn").val();
                
                for (i = 1; i <= JumlahData_DelCn_Ajax; i++){
                    data.append('IdUpahCnDt_DelCn' + i, $("#IdUpahCnDt_DelCn-" + i).val());
                }
                
                
                
                $("#Loading_DelOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_DelOpname.php',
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
                        $("#Loading_DelOpname").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_DelOpname").modal('hide'); 
                        } else {
                            $("#PesanError_DelOpname").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
    //CREDIT NOTE
        //Add Credit Note
            $('#Form_AddCreditNote').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddCreditNote").click(); 
            });
    
            $("#BtnSave_AddCreditNote").click(function () {
                var data = new FormData();

                if($("#CheckDulu_FormAddCreditNote").is(":checked"))
                    data.append('CheckDulu_FormAddCreditNote', $("#CheckDulu_FormAddCreditNote").val());

                //defaut
                data.append('IdProjectDefault_FormAddCreditNote', $("#IdProjectDefault_FormAddCreditNote").val()); //defalurt
                data.append('IdSpkUpahHdDefault_FormAddCreditNote', $("#IdSpkUpahHdDefault_FormAddCreditNote").val()); //default
                data.append('TabWindowDefault_FormAddCreditNote', $("#TabWindowDefault_FormAddCreditNote").val()); //default

                //isi 
                data.append('IdMandorCreditNote_FormAddCreditNote', $("#IdMandorCreditNote_FormAddCreditNote").val()); 
                data.append('NmMandorCreditNote_FormAddCreditNote', $("#NmMandorCreditNote_FormAddCreditNote").val()); 
                data.append('Ket_FormAddCreditNote', $("#Ket_FormAddCreditNote").val()); 
                data.append('TotalPengambilan_FormAddCreditNote', $("#TotalPengambilan_FormAddCreditNote").val()); 
                data.append('TglUpahCnDt_FormAddCreditNote', $("#TglUpahCnDt_FormAddCreditNote").val()); 
                data.append('PersenGrossup_FormAddCreditNote', $("#PersenGrossup_FormAddCreditNote").val()); 

                //fotp
                data.append('FotoBukti_FormAddCreditNote', $("#FotoBukti_FormAddCreditNote")[0].files[0]);

                //nopfit   
                data.append('NmProjectDefault_FormAddCreditNote', $("#NmProjectDefault_FormAddCreditNote").val()); 
                data.append('TelegramNotif_FormAddCreditNote', $("#TelegramNotif_FormAddCreditNote").val()); 
                
                
                $("#Loading_AddCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_AddCreditNote.php',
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
                        $("#Loading_AddCreditNote").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_AddCreditNote").modal('hide'); 
                        } else {
                            $("#PesanError_AddCreditNote").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
        
    
        //Delete credit note
            $('#Form_DelCreditNote').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelCreditNote").click(); 
            });
    
            $("#BtnSave_DelCreditNote").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_FormDelCreditNote', $("#IdProjectDefault_FormDelCreditNote").val()); //defalurt
                data.append('IdSpkUpahHd_DefaultFormDelCreditNote', $("#IdSpkUpahHd_DefaultFormDelCreditNote").val()); //default

                //isi 
                data.append('IdUpahCnDt_FormDelCreditNote', $("#IdUpahCnDt_FormDelCreditNote").val()); 
                data.append('IdMandorCreditNote_FormDelCreditNote', $("#IdMandorCreditNote_FormDelCreditNote").val()); 
                data.append('NmMandorCreditNote_FormDelCreditNote', $("#NmMandorCreditNote_FormDelCreditNote").val()); 
                data.append('TotalUpahCnDt_FormDelCreditNote', $("#TotalUpahCnDt_FormDelCreditNote").val()); 
                data.append('FotoBuktiUpahCnDt_FormDelCreditNote', $("#FotoBuktiUpahCnDt_FormDelCreditNote").val()); 
                

                
                $("#Loading_DelCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_DelCreditNote.php',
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
                        $("#Loading_DelCreditNote").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_DelCreditNote").modal('hide'); 
                        } else {
                            $("#PesanError_DelCreditNote").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //Posting credit note // PM
            $('#Form_PostCreditNote').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostCreditNote").click(); 
            });
    
            $("#BtnSave_PostCreditNote").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_FormPostCreditNote', $("#IdProjectDefault_FormPostCreditNote").val()); //defalurt
                data.append('IdSpkUpahHd_DefaultFormPostCreditNote', $("#IdSpkUpahHd_DefaultFormPostCreditNote").val()); //default

                //isi 
                data.append('IdUpahCnDt_FormPostCreditNote', $("#IdUpahCnDt_FormPostCreditNote").val()); 
                data.append('IdMandorCreditNote_FormPostCreditNote', $("#IdMandorCreditNote_FormPostCreditNote").val()); 
                data.append('NmMandorCreditNote_FormPostCreditNote', $("#NmMandorCreditNote_FormPostCreditNote").val()); 
                data.append('TotalUpahCnDt_FormPostCreditNote', $("#TotalUpahCnDt_FormPostCreditNote").val()); 
               

                //nopfit   
                data.append('NmProjectDefault_FormPostCreditNote', $("#NmProjectDefault_FormPostCreditNote").val()); 
                data.append('TelegramNotif_FormPostCreditNote', $("#TelegramNotif_FormPostCreditNote").val()); 

                //task
                data.append('IdTaskHd_FormPostCreditNote', $("#IdTaskHd_FormPostCreditNote").val()); 

                
                $("#Loading_PostCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_PostCreditNote.php',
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
                        $("#Loading_PostCreditNote").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_PostCreditNote").modal('hide'); 
                        } else {
                            $("#PesanError_PostCreditNote").html(response.pesan).show();
                            $("#Loading_PostCreditNote").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
            $("#BtnSave_RejectPmCreditNote").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_FormPostCreditNote', $("#IdProjectDefault_FormPostCreditNote").val()); //defalurt
                data.append('IdSpkUpahHd_DefaultFormPostCreditNote', $("#IdSpkUpahHd_DefaultFormPostCreditNote").val()); //default

                //isi 
                data.append('IdUpahCnDt_FormPostCreditNote', $("#IdUpahCnDt_FormPostCreditNote").val()); 
                data.append('IdMandorCreditNote_FormPostCreditNote', $("#IdMandorCreditNote_FormPostCreditNote").val()); 
                data.append('NmMandorCreditNote_FormPostCreditNote', $("#NmMandorCreditNote_FormPostCreditNote").val()); 
                data.append('TotalUpahCnDt_FormPostCreditNote', $("#TotalUpahCnDt_FormPostCreditNote").val()); 
               
                data.append('AlasanTolak_FormPostCreditNote', $("#AlasanTolak_FormPostCreditNote").val()); 
                

                //nopfit   
                data.append('NmProjectDefault_FormPostCreditNote', $("#NmProjectDefault_FormPostCreditNote").val()); 
                data.append('TelegramNotif_FormPostCreditNote', $("#TelegramNotif_FormPostCreditNote").val()); 

                //task
                data.append('IdTaskHd_FormPostCreditNote', $("#IdTaskHd_FormPostCreditNote").val()); 

                
                $("#Loading_PostCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_RejectPmCreditNote.php',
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
                        $("#Loading_PostCreditNote").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_PostCreditNote").modal('hide'); 
                        } else {
                            $("#PesanError_PostCreditNote").html(response.pesan).show();
                            $("#Loading_PostCreditNote").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });

    
    
        //Approval credit note
            $('#Form_ApproveCreditNote').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_ApproveCreditNote").click(); 
            });

            $("#BtnSave_ApproveCreditNote").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_FormPostCreditNote', $("#IdProjectDefault_FormApproveCreditNote").val()); //defalurt
                data.append('IdSpkUpahHd_DefaultFormPostCreditNote', $("#IdSpkUpahHd_DefaultFormApproveCreditNote").val()); //default

                //isi 
                data.append('IdUpahCnDt_FormPostCreditNote', $("#IdUpahCnDt_FormApproveCreditNote").val()); 
                data.append('IdMandorCreditNote_FormPostCreditNote', $("#IdMandorCreditNote_FormApproveCreditNote").val()); 
                data.append('NmMandorCreditNote_FormPostCreditNote', $("#NmMandorCreditNote_FormApproveCreditNote").val()); 
                data.append('TotalUpahCnDt_FormPostCreditNote', $("#TotalUpahCnDt_FormApproveCreditNote").val()); 
               

                //nopfit   
                data.append('NmProjectDefault_FormPostCreditNote', $("#NmProjectDefault_FormApproveCreditNote").val()); 
                data.append('TelegramNotif_FormPostCreditNote', $("#TelegramNotif_FormApproveCreditNote").val()); 

                //task
                data.append('IdTaskHd_FormPostCreditNote', $("#IdTaskHd_FormApproveCreditNote").val()); 

                
                $("#Loading_ApproveCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_ApproveCreditNote.php',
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
                        $("#Loading_ApproveCreditNote").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_ApproveCreditNote").modal('hide'); 
                        } else {
                            $("#PesanError_ApproveCreditNote").html(response.pesan).show();
                            $("#Loading_ApproveCreditNote").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
            $("#BtnSave_RejectCreditNote").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_FormPostCreditNote', $("#IdProjectDefault_FormApproveCreditNote").val()); //defalurt
                data.append('IdSpkUpahHd_DefaultFormPostCreditNote', $("#IdSpkUpahHd_DefaultFormApproveCreditNote").val()); //default

                //isi 
                data.append('IdUpahCnDt_FormPostCreditNote', $("#IdUpahCnDt_FormApproveCreditNote").val()); 
                data.append('IdMandorCreditNote_FormPostCreditNote', $("#IdMandorCreditNote_FormApproveCreditNote").val()); 
                data.append('NmMandorCreditNote_FormPostCreditNote', $("#NmMandorCreditNote_FormApproveCreditNote").val()); 
                data.append('TotalUpahCnDt_FormPostCreditNote', $("#TotalUpahCnDt_FormApproveCreditNote").val()); 
         
                data.append('AlasanTolak_FormApproveCreditNote', $("#AlasanTolak_FormApproveCreditNote").val()); 

                //nopfit   
                data.append('NmProjectDefault_FormPostCreditNote', $("#NmProjectDefault_FormApproveCreditNote").val()); 
                data.append('TelegramNotif_FormPostCreditNote', $("#TelegramNotif_FormApproveCreditNote").val()); 

                //task
                data.append('IdTaskHd_FormPostCreditNote', $("#IdTaskHd_FormApproveCreditNote").val()); 

                
                $("#Loading_ApproveCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Save_RejectOdCreditNote.php',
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
                        $("#Loading_ApproveCreditNote").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_ApproveCreditNote").modal('hide'); 
                        } else {
                            $("#PesanError_ApproveCreditNote").html(response.pesan).show();
                            $("#Loading_ApproveCreditNote").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
    
    //DOKUMENTASI
        //add document
            $('#Form_AddDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddDoc").click(); 
            });
    
            $("#BtnSave_AddDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdSpkUpahHd_FormAddDoc', $("#IdSpkUpahHd_FormAddDoc").val());
                data.append('IdProjectDefault_FormAddDoc', $("#IdProjectDefault_FormAddDoc").val());
                data.append('IdTaskHd_FormAddDoc', $("#IdTaskHd_FormAddDoc").val());
                
                //content
                data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
                data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);
                data.append('IdOpnameUpahHd_FormAddDoc', $("#IdOpnameUpahHd_FormAddDoc").val());

                $("#Loading_AddDoc").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/AddDocument/Save_AddDoc.php',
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
                    data.append('IdTaskHd_FormDelDoc', $("#IdTaskHd_FormDelDoc").val());
                    
                    //content
                    data.append('IdMsDoc_FormDelDoc', $("#IdMsDoc_FormDelDoc").val());
                    data.append('FileLokasi_FormDelDoc', $("#FileLokasi_FormDelDoc").val());
                    data.append('NmFile_FormDelDoc', $("#NmFile_FormDelDoc").val());
                    data.append('IdTrUpload_FormDelDoc', $("#IdTrUpload_FormDelDoc").val());
                    data.append('IdOpnameUpahHd_FormDelDoc', $("#IdOpnameUpahHd_FormDelDoc").val());
                


                
                    

                    $("#Loading_DelDoc").show();
            
                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/AddDocument/Save_DelDoc.php',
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


    //RETENSI
        //Add Retensi
        $('#Form_AddRetensi').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddRetensi").click(); 
        });

        $("#BtnSave_AddRetensi").click(function () {
            var data = new FormData();

            //defaut
            data.append('IdProjectDefault_FormAddRetensi', $("#IdProjectDefault_FormAddRetensi").val()); //defalurt
            data.append('IdSpkUpahHdDefault_FormAddRetensi', $("#IdSpkUpahHdDefault_FormAddRetensi").val()); //default
            data.append('TabWindowDefault_FormAddRetensi', $("#TabWindowDefault_FormAddRetensi").val()); //default

            //content 
            data.append('UpahMaxPayOff_FormAddRetensi', $("#UpahMaxPayOff_FormAddRetensi").val()); 
            data.append('TotalNetDppPayment', $("#TotalNetDppPayment").val()); 
            data.append('TotalNetPphPayment', $("#TotalNetPphPayment").val()); 
            data.append('TotalBayarNetto', $("#TotalBayarNetto").val()); 
            data.append('SisaKasbon', $("#SisaKasbon").val()); 
            
            
    
            $("#Loading_AddRetensi").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Retensi/SaveRetensi.php',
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
                    $("#Loading_AddRetensi").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddRetensi").modal('hide'); 
                    } else {
                        $("#PesanError_AddRetensi").html(response.pesan).show();
                        $("#Loading_AddRetensi").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //submit
        $('#Form_SubmitRetensi').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_SubmitRetensi").click(); 
        });

        $("#BtnSave_SubmitRetensi").click(function () {
            var data = new FormData();

            //defaut
            data.append('IdProjectDefault_FormSubmitRetensi', $("#IdProjectDefault_DefaultFormSubmitRetensi").val()); //defalurt
            data.append('IdSpkUpahHdDefault_FormSubmitRetensi', $("#IdSpkUpahHd_DefaultFormSubmitRetensi").val()); //default

            //content 
            data.append('IdOpnameUpahHd_FormSubmitRetensi', $("#IdOpnameUpahHd_FormSubmitRetensi").val()); 
            data.append('CatatanHd_FormSubmitRetensi', $("#CatatanHd_FormSubmitRetensi").val()); 
            data.append('TotalBayarNetto', $("#TotalBayarNetto").val()); 
            
            
            
    
            $("#Loading_SubmitRetensi").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Retensi/SaveSubmitRetensi.php',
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
                    $("#Loading_SubmitRetensi").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_SubmitRetensi").modal('hide'); 
                    } else {
                        $("#PesanError_SubmitRetensi").html(response.pesan).show();
                        $("#Loading_SubmitRetensi").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //Post PM
        $('#Form_PostRetensi').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostRetensi").click(); 
        });


        $("#BtnSave_PostRetensi").click(function () {
            var data = new FormData();

            //defaut
            data.append('IdProjectDefault_FormPostRetensi', $("#IdProjectDefault_DefaultFormPostRetensi").val()); //defalurt
            data.append('IdSpkUpahHd_FormPostRetensi', $("#IdSpkUpahHd_DefaultFormPostRetensi").val()); //default
            data.append('IdTaskHd_FormPostRetensi', $("#IdTaskHd_FormPostRetensi").val()); 

            //content 
            data.append('IdOpnameUpahHd_FormPostRetensi', $("#IdOpnameUpahHd_FormPostRetensi").val()); 
            data.append('CatatanHd_FormPostRetensi', $("#CatatanHd_FormPostRetensi").val()); 
            data.append('TotalBayarNetto', $("#TotalBayarNetto").val()); 
            data.append('IdTaskHd_FormPostRetensi', $("#IdTaskHd_FormPostRetensi").val()); 

            
            
            $("#Loading_PostRetensi").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Retensi/SavePostRetensi.php',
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
                    $("#Loading_PostRetensi").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_PostRetensi").modal('hide'); 
                    } else {
                        $("#PesanError_PostRetensi").html(response.pesan).show();
                        $("#Loading_PostRetensi").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        $("#BtnReject_PostRetensi").click(function () {
            var data = new FormData();

            //defaut
            data.append('IdProjectDefault_FormPostRetensi', $("#IdProjectDefault_DefaultFormPostRetensi").val()); //defalurt
            data.append('IdSpkUpahHd_FormPostRetensi', $("#IdSpkUpahHd_DefaultFormPostRetensi").val()); //default
            data.append('IdTaskHd_FormPostRetensi', $("#IdTaskHd_FormPostRetensi").val()); 

            //content 
            data.append('IdOpnameUpahHd_FormPostRetensi', $("#IdOpnameUpahHd_FormPostRetensi").val()); 
            data.append('CatatanHd_FormPostRetensi', $("#CatatanHd_FormPostRetensi").val()); 
            data.append('TotalBayarNetto', $("#TotalBayarNetto").val()); 
            data.append('IdTaskHd_FormPostRetensi', $("#IdTaskHd_FormPostRetensi").val()); 

            data.append('AlasanPenolakanPosting_FormPostRetensi', $("#AlasanPenolakanPosting_FormPostRetensi").val()); 



            
            
            
            $("#Loading_PostRetensi").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Retensi/SavePostRetensi_reject.php',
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
                    $("#Loading_PostRetensi").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_PostRetensi").modal('hide'); 
                    } else {
                        $("#PesanError_PostRetensi").html(response.pesan).show();
                        $("#Loading_PostRetensi").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //approval OD
        $('#Form_ApproveRetensi').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ApproveRetensi").click(); 
        });

        $("#BtnReject_ApproveRetensi").click(function () {
            var data = new FormData();

            //defaut
            data.append('IdProjectDefault_FormApproveRetensi', $("#IdProjectDefault_DefaultFormApproveRetensi").val()); //defalurt
            data.append('IdSpkUpahHd_FormApproveRetensi', $("#IdSpkUpahHd_DefaultFormApproveRetensi").val()); //default
            data.append('IdTaskHd_FormApproveRetensi', $("#IdTaskHd_FormApproveRetensi").val()); 

            //content 
            data.append('IdOpnameUpahHd_FormApproveRetensi', $("#IdOpnameUpahHd_FormApproveRetensi").val()); 
            data.append('CatatanHd_FormApproveRetensi', $("#CatatanHd_FormApproveRetensi").val()); 
            data.append('TotalBayarNetto', $("#TotalBayarNetto").val()); 
            data.append('IdTaskHd_FormApproveRetensi', $("#IdTaskHd_FormApproveRetensi").val()); 

            data.append('AlasanPenolakanPosting_FormApproveRetensi', $("#AlasanPenolakanPosting_FormApproveRetensi").val()); 

            $("#Loading_ApproveRetensi").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Retensi/SaveApproveRetensi_reject.php',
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
                    $("#Loading_ApproveRetensi").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveRetensi").modal('hide'); 
                    } else {
                        $("#PesanError_ApproveRetensi").html(response.pesan).show();
                        $("#Loading_ApproveRetensi").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        $("#BtnSave_ApproveRetensi").click(function () {
            var data = new FormData();

            //defaut
            data.append('IdProjectDefault_FormApproveRetensi', $("#IdProjectDefault_DefaultFormApproveRetensi").val()); //defalurt
            data.append('IdSpkUpahHd_FormApproveRetensi', $("#IdSpkUpahHd_DefaultFormApproveRetensi").val()); //default
            data.append('IdTaskHd_FormApproveRetensi', $("#IdTaskHd_FormApproveRetensi").val()); 

            //content 
            data.append('IdOpnameUpahHd_FormApproveRetensi', $("#IdOpnameUpahHd_FormApproveRetensi").val()); 
            data.append('CatatanHd_FormApproveRetensi', $("#CatatanHd_FormApproveRetensi").val()); 
            data.append('TotalBayarNetto', $("#TotalBayarNetto").val()); 
            data.append('IdTaskHd_FormApproveRetensi', $("#IdTaskHd_FormApproveRetensi").val()); 

            $("#Loading_ApproveRetensi").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Retensi/SaveApproveRetensi.php',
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
                    $("#Loading_ApproveRetensi").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveRetensi").modal('hide'); 
                    } else {
                        $("#PesanError_ApproveRetensi").html(response.pesan).show();
                        $("#Loading_ApproveRetensi").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });





        

    
    
            




});