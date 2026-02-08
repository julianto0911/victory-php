$(document).ready(function () {

    $("#pesan-sukses").hide();

    //OPNAME
        //add
            $('#Form_AddOpname').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddOpname").click(); 
            });
        
            $("#BtnSave_AddOpname").click(function () {
                var data = new FormData();

                //DEFAULT
                data.append('IdProjectDefault_FormAdd', $("#IdProjectDefault_FormAdd").val()); 
                data.append('IdSpkSubkonHdDefault_FormAdd', $("#IdSpkSubkonHdDefault_FormAdd").val()); 
                data.append('TabWindowDefault_FormAdd', $("#TabWindowDefault_FormAdd").val()); 
                data.append('IdTaskHdDefault_FormAdd', $("#IdTaskHdDefault_FormAdd").val()); 

                //header 
                data.append('TglMulaiOpname', $("#TglMulaiOpname").val()); 
                data.append('TglSelesaiOpname', $("#TglSelesaiOpname").val()); 
                data.append('CatOpnameHd', $("#CatOpnameHd").val()); 

                //pekerjaan detail
                data.append('JumlahData_FormAdd', $("#JumlahData_FormAdd").val());
                var JumlahDataAjax = $("#JumlahData_FormAdd").val();

                for(i=1; i<=JumlahDataAjax; i++){
                    data.append('IdSpkSubkonDt_FormAdd' + i, $("#IdSpkSubkonDt_FormAdd-" + i).val());

                    data.append('VolSpk_FormAdd' + i, $("#VolSpk_FormAdd-" + i).val());
                                       
                    data.append('LastVolInstall_FormAdd' + i, $("#LastVolInstall_FormAdd-" + i).val());
                    data.append('VolOpnameInstall_FormAdd' + i, $("#VolOpnameInstall_FormAdd-" + i).val());

                    data.append('MaxVolInstall_FormAdd' + i, $("#MaxVolInstall_FormAdd-" + i).val());
                    data.append('MaxVolSupply_FormAdd' + i, $("#MaxVolSupply_FormAdd-" + i).val());
                    
      
                }

                //hutang subkon
                data.append('GrandTotalCn_FormAdd', $("#GrandTotalCn_FormAdd").val()); 
                data.append('JumlahDataCreditNote_FormAdd', $("#JumlahDataCreditNote_FormAdd").val());
                var JumlahDataCreditNoteAjax = $("#JumlahDataCreditNote_FormAdd").val();
            
                for (j = 1; j <= JumlahDataCreditNoteAjax; j++){
                    if($("#IdUpahCnDt_FormAdd-" + j).is(":checked"))
                        data.append('IdUpahCnDt_FormAdd' + j, $("#IdUpahCnDt_FormAdd-" + j).val());
                }

    

                $("#Loading_AddOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/Save_AddOpnameSubkon.php',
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
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });




            });
    
        //posting --> submit
            $('#Form_PostOpname').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostOpname").click(); 
            });
    
            $("#BtnSave_SubmitOpname").click(function () {
                var data = new FormData();
    
                //defaut
                data.append('IdProjectDefault_DefaultFormPost', $("#IdProjectDefault_DefaultFormPost").val()); 
                data.append('IdSpkUpahHd_DefaultFormPost', $("#IdSpkUpahHd_DefaultFormPost").val());
                data.append('TabWindowDefault_FormPost', $("#TabWindowDefault_FormPost").val()); 
                data.append('IdTaskHdDefault_FormPost', $("#IdTaskHdDefault_FormPost").val()); 

                //header 
                data.append('IdOpnameUpahHd_FormPost', $("#IdOpnameUpahHd_FormPost").val()); 
                
                data.append('TotalInstall_FormPost', $("#TotalInstall_FormPost").val()); 
                data.append('TotalOpname_FormPost', $("#TotalOpname_FormPost").val()); 
                
                //hutang mandor
                data.append('GrandTotalHutangMandor_FormPost', $("#GrandTotalHutangMandor_FormPost").val()); 
                
                
                $("#Loading_PostOpname").show();
    
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/Save_SubmitOpname.php',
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
    
    
        //RESPON PM
            $('#Form_ResponPm').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_ResponPm").click(); 
            });
    
            //reject
            $("#BtnSave_RejectPm").click(function () {
                var data = new FormData();
    
                //defaut
                data.append('IdProjectDefault_DefaultFormResponPm', $("#IdProjectDefault_DefaultFormResponPm").val()); 
                data.append('IdSpkUpahHd_DefaultFormResponPm', $("#IdSpkUpahHd_DefaultFormResponPm").val());
                data.append('TabWindowDefault_FormResponPm', $("#TabWindowDefault_FormResponPm").val()); 
                data.append('IdTaskHdDefault_FormResponPm', $("#IdTaskHdDefault_FormResponPm").val()); 

                //validasi buka switch
                data.append('ValidasiBuka_FormPost', $("#ValidasiBuka_FormPost").val()); 
                
                //header 
                data.append('IdOpnameUpahHd_FormResponPm', $("#IdOpnameUpahHd_FormResponPm").val()); 
                data.append('AlasanPenolakan_FormResponPm', $("#AlasanPenolakan_FormResponPm").val()); 

                
                                
                
                $("#Loading_ResponPm").show();
    
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/Save_RejectPm.php',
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
                        $("#Loading_ResponPm").hide();
    
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
    
                            $("#form input, #form select").val(""); 
                            $("#Form_ResponPm").modal('hide'); 
                        } else {
                            $("#PesanError_ResponPm").html(response.pesan).show();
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
    
                //defaut
                data.append('IdProjectDefault_DefaultFormResponPm', $("#IdProjectDefault_DefaultFormResponPm").val()); 
                data.append('IdSpkUpahHd_DefaultFormResponPm', $("#IdSpkUpahHd_DefaultFormResponPm").val());
                data.append('TabWindowDefault_FormResponPm', $("#TabWindowDefault_FormResponPm").val()); 
                data.append('IdTaskHdDefault_FormResponPm', $("#IdTaskHdDefault_FormResponPm").val()); 

                //validasi buka switch
                data.append('ValidasiBuka_FormPost', $("#ValidasiBuka_FormPost").val()); 
                
                //header 
                data.append('IdOpnameUpahHd_FormResponPm', $("#IdOpnameUpahHd_FormResponPm").val()); 
      
                $("#Loading_ResponPm").show();
    
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/Save_ApprovePm.php',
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
                        $("#Loading_ResponPm").hide();
    
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
    
                            $("#form input, #form select").val(""); 
                            $("#Form_ResponPm").modal('hide'); 
                        } else {
                            $("#PesanError_ResponPm").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });


        //RESPON OD
            $('#Form_ResponOd').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_ResponOd").click(); 
            });

            //reject
            $("#BtnSave_RejectOd").click(function () {
                var data = new FormData();
    
                //defaut
                data.append('IdProjectDefault_DefaultFormResponOd', $("#IdProjectDefault_DefaultFormResponOd").val()); 
                data.append('IdSpkUpahHd_DefaultFormResponOd', $("#IdSpkUpahHd_DefaultFormResponOd").val());
                data.append('TabWindowDefault_FormResponOd', $("#TabWindowDefault_FormResponOd").val()); 
                data.append('IdTaskHdDefault_FormResponOd', $("#IdTaskHdDefault_FormResponOd").val()); 

                //validasi buka switch
                data.append('ValidasiBuka_FormPost', $("#ValidasiBuka_FormPost").val()); 
                
                //header 
                data.append('IdOpnameUpahHd_FormResponOd', $("#IdOpnameUpahHd_FormResponOd").val()); 
                data.append('AlasanPenolakan_FormResponOd', $("#AlasanPenolakan_FormResponOd").val()); 

                
                                
                
                $("#Loading_ResponOd").show();
    
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/Save_RejectOd.php',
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
                        $("#Loading_ResponOd").hide();
    
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
    
                            $("#form input, #form select").val(""); 
                            $("#Form_ResponOd").modal('hide'); 
                        } else {
                            $("#PesanError_ResponOd").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });

            //approve
            $("#BtnSave_ApproveOd").click(function () {
                var data = new FormData();
    
                //defaut
                data.append('IdProjectDefault_DefaultFormResponOd', $("#IdProjectDefault_DefaultFormResponOd").val()); 
                data.append('IdSpkUpahHd_DefaultFormResponOd', $("#IdSpkUpahHd_DefaultFormResponOd").val());
                data.append('TabWindowDefault_FormResponOd', $("#TabWindowDefault_FormResponOd").val()); 
                data.append('IdTaskHdDefault_FormResponOd', $("#IdTaskHdDefault_FormResponOd").val()); 

                //validasi buka switch
                data.append('ValidasiBuka_FormPost', $("#ValidasiBuka_FormPost").val()); 
                
                //header 
                data.append('IdOpnameUpahHd_FormResponOd', $("#IdOpnameUpahHd_FormResponOd").val());                                 
                
                $("#Loading_ResponOd").show();
    
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/Save_ApproveOd.php',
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
                        $("#Loading_ResponOd").hide();
    
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
    
                            $("#form input, #form select").val(""); 
                            $("#Form_ResponOd").modal('hide'); 
                        } else {
                            $("#PesanError_ResponOd").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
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
                data.append('IdProjectDefault_FormEdit', $("#IdProjectDefault_DefaultFormEdit").val()); //default
                data.append('IdSpkSubkonHdDefault_FormEdit', $("#IdSpkUpahHd_DefaultFormEdit").val()); //default
                data.append('TabWindowDefault_FormEdit', $("#TabWindowDefault_FormEdit").val()); 
                data.append('IdTaskHdDefault_FormEdit', $("#IdTaskHdDefault_FormEdit").val()); 

                //header 
                data.append('CatatanHd_FormEdit', $("#CatatanHd_FormEdit").val()); 
                data.append('IdOpnameUpahHd_FormEdit', $("#IdOpnameUpahHd_FormEdit").val()); 
            

                //pekerjaan detail
                data.append('JumlahData_FormAdd', $("#JumlahData_FormAdd").val());
                var JumlahDataAjax = $("#JumlahData_FormAdd").val();

                for(i=1; i<=JumlahDataAjax; i++){
                    data.append('IdSpkSubkonDt_FormAdd' + i, $("#IdSpkSubkonDt_FormAdd-" + i).val());
                    data.append('VolSpk_FormAdd' + i, $("#VolSpk_FormAdd-" + i).val());

                    data.append('LastVolInstall_FormAdd' + i, $("#LastVolInstall_FormAdd-" + i).val());
                    data.append('VolOpnameInstall_FormAdd' + i, $("#VolOpnameInstall_FormAdd-" + i).val());

                    data.append('MaxVolInstall_FormAdd' + i, $("#MaxVolInstall_FormAdd-" + i).val());
                    
                    data.append('IdOpnameSubkonDt_FormAdd' + i, $("#IdOpnameSubkonDt_FormAdd-" + i).val());
                }

      
                //hutang mandor
                data.append('JumlahDataCreditNote_FormEdit', $("#JumlahDataCreditNote_FormEdit").val());
                var JumlahDataCreditEditAjax = $("#JumlahDataCreditNote_FormEdit").val();
            
                for (j = 1; j <= JumlahDataCreditEditAjax; j++){
                    if($("#Checklist-" + j).is(":checked"))
                        data.append('Checklist' + j, $("#Checklist-" + j).val());
                        data.append('IdUpahCnDt_FormEdit' + j, $("#IdUpahCnDt_FormEdit-" + j).val());
                        data.append('TotalUpahCnDt_FormEdit' + j, $("#TotalUpahCnDt_FormEdit-" + j).val());

                        
                }



                $("#Loading_EditOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/Save_EditOpnameSubkon.php',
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

                //defaut
                data.append('IdProjectDefault_DefaultFormDel', $("#IdProjectDefault_DefaultFormDel").val()); //defalurt
                data.append('IdSpkSubkonHd_DefaultFormDel', $("#IdSpkUpahHd_DefaultFormDel").val()); //default
                data.append('TabWindowDefault_FormPost', $("#TabWindowDefault_FormPost").val()); //default
                data.append('IdTaskHdDefault_FormPost', $("#IdTaskHdDefault_FormPost").val()); 

                //header 
                data.append('IdOpnameSubkonHd_FormDel', $("#IdOpnameUpahHd_FormDel").val()); 
                
                $("#Loading_DelOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/Save_DelOpnameSubkon.php',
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



        //revoke opname
        $('#Form_RevokeOp').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_RevokeOp").click(); 
        });


        $("#BtnSave_RevokeOp").click(function () {

            $('#BtnSave_RevokeOp').prop('disabled', true);
            $('#BtnClose_RevokeOp').prop('disabled', true);
            $("#Loading_RevokeOp").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/Save_RevokeOp?nocache=" + new Date();

            //defaut
            form_data.append('a_IdProject', $("#IdProjectDefault_DefaultFormRevokeOp").val()); 
            form_data.append('a_IdSpkUpahHd', $("#IdSpkUpahHd_DefaultFormRevokeOp").val());
            form_data.append('a_TabWindow', $("#TabWindowDefault_FormRevokeOp").val()); 
            form_data.append('a_IdTaskHd', $("#IdTaskHdDefault_FormRevokeOp").val()); 

            //content
            form_data.append('a_IdOpnameUpahHd', $("#IdOpnameUpahHd_FormRevokeOp").val());

            if($("#Check_FormRevokeOp").is(":checked"))
                form_data.append('Check_FormRevokeOp', $("#Check_FormRevokeOp").val());

            
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_RevokeOp").hide();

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
                        $("#Form_RevokeOp").modal('hide');
                        $("#form input, #form select").val(""); 

                        //mengaktifkan kembali tombol
                        $('#BtnSave_RevokeOp').prop('disabled', false);
                        $('#BtnClose_RevokeOp').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_RevokeOp").html(response.pesan).show();
                        $("#Loading_RevokeOp").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_RevokeOp').prop('disabled', false);
                        $('#BtnClose_RevokeOp').prop('disabled', false);
                    }
                }
            });
        });
    
    
    

    //CREDIT NOTE
        //Add Credit Note
            $('#Form_AddCreditNote').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddCreditNote").click(); 
            });
        
            $("#BtnSave_AddCreditNote").click(function (){
                var data = new FormData();

                if($("#CheckDulu_FormAddCreditNote").is(":checked"))
                    data.append('CheckDulu_FormAddCreditNote', $("#CheckDulu_FormAddCreditNote").val());

                //defaut
                data.append('IdProjectDefault_FormAddCreditNote', $("#IdProjectDefault_FormAddCreditNote").val()); 
                data.append('IdSpkSubkonHdDefault_FormAddCreditNote', $("#IdSpkSubkonHdDefault_FormAddCreditNote").val()); 
                data.append('TabWindowDefault_FormAddCreditNote', $("#TabWindowDefault_FormAddCreditNote").val()); 
                data.append('IdTaskHd_FormAddCreditNote', $("#IdTaskHd_FormAddCreditNote").val()); 

                //isi 
                data.append('IdSupplierDefault_FormAddCreditNote', $("#IdSupplierDefault_FormAddCreditNote").val()); 
                data.append('NmSupplier_FormAddCreditNote', $("#NmSupplier_FormAddCreditNote").val()); 
                data.append('Ket_FormAddCreditNote', $("#Ket_FormAddCreditNote").val()); 
                data.append('TotalPengambilan_FormAddCreditNote', $("#TotalPengambilan_FormAddCreditNote").val()); 
                data.append('TglUpahCnDt_FormAddCreditNote', $("#TglUpahCnDt_FormAddCreditNote").val()); 

                //fotp
                data.append('FotoBukti_FormAddCreditNote', $("#FotoBukti_FormAddCreditNote")[0].files[0]);
                               
                $("#Loading_AddCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/CreditNote/Save_AddCreditNote.php',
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
    
        //Posting credit note
            $('#Form_PostCreditNote').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostCreditNote").click(); 
            });
    
            //Approve PM
            $("#BtnSave_PostCreditNote").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_FormPostCreditNote', $("#IdProjectDefault_FormPostCreditNote").val()); 
                data.append('IdSpkSubkonHd_DefaultFormPostCreditNote', $("#IdSpkSubkonHd_DefaultFormPostCreditNote").val()); 
                data.append('TabWindowDefault_FormPostCreditNote', $("#TabWindowDefault_FormPostCreditNote").val()); 
                data.append('IdTaskHd_FormPostCreditNote', $("#IdTaskHd_FormPostCreditNote").val()); 

                //content
                data.append('IdSubkonCnDt_FormPostCreditNote', $("#IdSubkonCnDt_FormPostCreditNote").val()); 
                data.append('IdSupplierCreditNote_FormPostCreditNote', $("#IdSupplierCreditNote_FormPostCreditNote").val()); 
                data.append('NmSupplierCreditNote_FormPostCreditNote', $("#NmSupplierCreditNote_FormPostCreditNote").val()); 
                data.append('TotalSubkonCnDt_FormPostCreditNote', $("#TotalSubkonCnDt_FormPostCreditNote").val()); 

                
                $("#Loading_PostCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/CreditNote/Save_PmApproveCn.php',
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
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
            //reject
            $("#BtnSave_RejectCreditNote").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_FormPostCreditNote', $("#IdProjectDefault_FormPostCreditNote").val()); 
                data.append('IdSpkSubkonHd_DefaultFormPostCreditNote', $("#IdSpkSubkonHd_DefaultFormPostCreditNote").val()); 
                data.append('TabWindowDefault_FormPostCreditNote', $("#TabWindowDefault_FormPostCreditNote").val()); 
                data.append('IdTaskHd_FormPostCreditNote', $("#IdTaskHd_FormPostCreditNote").val()); 

                
                data.append('IdSubkonCnDt_FormPostCreditNote', $("#IdSubkonCnDt_FormPostCreditNote").val()); 
                data.append('IdSupplierCreditNote_FormPostCreditNote', $("#IdSupplierCreditNote_FormPostCreditNote").val()); 
                data.append('NmSupplierCreditNote_FormPostCreditNote', $("#NmSupplierCreditNote_FormPostCreditNote").val()); 
                data.append('TotalSubkonCnDt_FormPostCreditNote', $("#TotalSubkonCnDt_FormPostCreditNote").val()); 

                data.append('AlasanTolak_FormPostCreditNote', $("#AlasanTolak_FormPostCreditNote").val()); 

                
                $("#Loading_PostCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/CreditNote/Save_PmRejectCn.php',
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
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });

    
        //edit credit notre
            $('#Form_EditCreditNote').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditCreditNote").click(); 
            });
    
            $("#BtnSave_EditCreditNote").click(function () {
                var data = new FormData();

                if($("#CheckDulu_FormEditCreditNote").is(":checked"))
                    data.append('CheckDulu_FormEditCreditNote', $("#CheckDulu_FormEditCreditNote").val());

                //defaut
                data.append('IdProjectDefault_DefaultFormEditCreditNote', $("#IdProjectDefault_DefaultFormEditCreditNote").val()); 
                data.append('IdSpkUpahHd_DefaultFormEditCreditNote', $("#IdSpkUpahHd_DefaultFormEditCreditNote").val()); 
                data.append('IdTaskHd_FormEditCreditNote', $("#IdTaskHd_FormEditCreditNote").val()); 
                data.append('TabWindowDefault_FormEditCreditNote', $("#TabWindowDefault_FormEditCreditNote").val()); 

                //isi 
                data.append('IdUpahCnDt_FormEditCreditNote', $("#IdUpahCnDt_FormEditCreditNote").val()); 
                data.append('IdMandorCreditNote_FormEditCreditNote', $("#IdMandorCreditNote_FormEditCreditNote").val()); 
                data.append('NmMandorCreditNote_FormEditCreditNote', $("#NmMandorCreditNote_FormEditCreditNote").val()); 
                data.append('KetUpahCnDt_FormEditCreditNote', $("#KetUpahCnDt_FormEditCreditNote").val()); 
                data.append('TotalUpahCnDt_FormEditCreditNote', $("#TotalUpahCnDt_FormEditCreditNote").val()); 
                data.append('TglUpahCnDt_FormEditCreditNote', $("#TglUpahCnDt_FormEditCreditNote").val()); 

                //fotp
                data.append('FotoBukti_FormEditCreditNote', $("#FotoBukti_FormEditCreditNote")[0].files[0]);
                data.append('FotoBuktiLama', $("#FotoBuktiLama").val());

                
                
                
                $("#Loading_EditCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/CreditNote/Save_EditCreditNote.php',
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
                        $("#Loading_EditCreditNote").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_EditCreditNote").modal('hide'); 
                        } else {
                            $("#PesanError_EditCreditNote").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //delete credit notre
            $('#Form_DelCreditNote').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelCreditNote").click(); 
            });
    
            $("#BtnSave_DelCreditNote").click(function () {
                var data = new FormData();

                ////defalurt
                data.append('IdProjectDefault_FormDelCreditNote', $("#IdProjectDefault_FormDelCreditNote").val()); 
                data.append('IdSpkUpahHd_DefaultFormDelCreditNote', $("#IdSpkUpahHd_DefaultFormDelCreditNote").val()); 
                data.append('TabWindowDefault_FormDelCreditNote', $("#TabWindowDefault_FormDelCreditNote").val()); 
                data.append('IdTaskHd_FormDelCreditNote', $("#IdTaskHd_FormDelCreditNote").val()); 


                //isi 
                data.append('IdUpahCnDt_FormDelCreditNote', $("#IdUpahCnDt_FormDelCreditNote").val()); 
                data.append('IdMandorCreditNote_FormDelCreditNote', $("#IdMandorCreditNote_FormDelCreditNote").val()); 
                data.append('NmMandorCreditNote_FormDelCreditNote', $("#NmMandorCreditNote_FormDelCreditNote").val()); 
                data.append('TotalUpahCnDt_FormDelCreditNote', $("#TotalUpahCnDt_FormDelCreditNote").val()); 
                data.append('FotoBuktiUpahCnDt_FormDelCreditNote', $("#FotoBuktiUpahCnDt_FormDelCreditNote").val()); 
                
                $("#Loading_DelCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/CreditNote/Save_DelCreditNote.php',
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
                            $("#Loading_DelCreditNote").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //OD Approval credit note
            $('#Form_OdApprovalCn').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_OdApprovalCn").click(); 
            });
    
            //reject
            $("#BtnSave_OdRejectCn").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_FormOdApprovalCn', $("#IdProjectDefault_FormOdApprovalCn").val()); 
                data.append('IdSpkSubkonHd_FormOdApprovalCn', $("#IdSpkSubkonHd_FormOdApprovalCn").val()); 
                data.append('TabWindowDefault_FormOdApprovalCn', $("#TabWindowDefault_FormOdApprovalCn").val()); 
                data.append('IdTaskHd_FormOdApprovalCn', $("#IdTaskHd_FormOdApprovalCn").val()); 

                
                data.append('IdSubkonCnDt_FormOdApprovalCn', $("#IdSubkonCnDt_FormOdApprovalCn").val()); 
                data.append('IdSupplierCreditNote_FormOdApprovalCn', $("#IdSupplierCreditNote_FormOdApprovalCn").val()); 
                data.append('NmSupplierCreditNote_FormOdApprovalCn', $("#NmSupplierCreditNote_FormOdApprovalCn").val()); 
                data.append('TotalSubkonCnDt_FormOdApprovalCn', $("#TotalSubkonCnDt_FormOdApprovalCn").val()); 

                data.append('AlasanTolak_FormOdApprovalCn', $("#AlasanTolak_FormOdApprovalCn").val()); 

                
                $("#Loading_OdApprovalCn").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/CreditNote/Save_OdRejectCn.php',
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
                        $("#Loading_OdApprovalCn").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_OdApprovalCn").modal('hide'); 
                        } else {
                            $("#PesanError_OdApprovalCn").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });

             //Approve
            $("#BtnSave_OdApprovalCn").click(function () {
                var data = new FormData();

                //defaut
                data.append('IdProjectDefault_FormOdApprovalCn', $("#IdProjectDefault_FormOdApprovalCn").val()); 
                data.append('IdSpkSubkonHd_FormOdApprovalCn', $("#IdSpkSubkonHd_FormOdApprovalCn").val()); 
                data.append('TabWindowDefault_FormOdApprovalCn', $("#TabWindowDefault_FormOdApprovalCn").val()); 
                data.append('IdTaskHd_FormOdApprovalCn', $("#IdTaskHd_FormOdApprovalCn").val()); 

                
                data.append('IdSubkonCnDt_FormOdApprovalCn', $("#IdSubkonCnDt_FormOdApprovalCn").val()); 
                data.append('IdSupplierCreditNote_FormOdApprovalCn', $("#IdSupplierCreditNote_FormOdApprovalCn").val()); 
                data.append('NmSupplierCreditNote_FormOdApprovalCn', $("#NmSupplierCreditNote_FormOdApprovalCn").val()); 
                data.append('TotalSubkonCnDt_FormOdApprovalCn', $("#TotalSubkonCnDt_FormOdApprovalCn").val()); 

                
                $("#Loading_OdApprovalCn").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/CreditNote/Save_OdApproveCn.php',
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
                        $("#Loading_OdApprovalCn").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_OdApprovalCn").modal('hide'); 
                        } else {
                            $("#PesanError_OdApprovalCn").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });
    
    
    //LAMPIRAN OPNAME
        //ADD Document
        $('#Form_AddDoc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddDoc").click(); 
        });   
    
        //Save Docuemt
        $("#BtnSave_AddDoc").click(function () {
            var data = new FormData();

            //defauilet
            data.append('IdSpkUpahHd_FormAddDoc', $("#IdSpkUpahHd_FormAddDoc").val());
            data.append('IdProjectDefault_FormAddDoc', $("#IdProjectDefault_FormAddDoc").val());
            data.append('IdTaskHd_FormAddDoc', $("#IdTaskHd_FormAddDoc").val());
            data.append('TabWindowDefault_FormAddDoc', $("#TabWindowDefault_FormAddDoc").val());
            
            //content
            data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
            data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);
            data.append('IdOpnameUpahHd_FormAddDoc', $("#IdOpnameUpahHd_FormAddDoc").val());

            $("#Loading_AddDoc").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/AddDocument/Save_AddDoc.php',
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
    
        //DELETE DOC
        $('#Form_DelDoc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelDoc").click(); 
        });  
        
        //delete
        $("#BtnSave_DelDoc").click(function () {
            var data = new FormData();

            //defauilet
            data.append('IdSpkUpahHd_FormDelDoc', $("#IdSpkUpahHd_FormDelDoc").val());
            data.append('IdProjectDefault_FormDelDoc', $("#IdProjectDefault_FormDelDoc").val());
            data.append('IdTaskHd_FormDelDoc', $("#IdTaskHd_FormDelDoc").val());
            data.append('TabWindowDefault_FormDelDoc', $("#TabWindowDefault_FormDelDoc").val());
            
            //content
            data.append('IdMsDoc_FormDelDoc', $("#IdMsDoc_FormDelDoc").val());
            data.append('FileLokasi_FormDelDoc', $("#FileLokasi_FormDelDoc").val());
            data.append('NmFile_FormDelDoc', $("#NmFile_FormDelDoc").val());
            data.append('IdTrUpload_FormDelDoc', $("#IdTrUpload_FormDelDoc").val());
            data.append('IdOpnameUpahHd_FormDelDoc', $("#IdOpnameUpahHd_FormDelDoc").val());
    

            $("#Loading_DelDoc").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/AddDocument/Save_DelDoc.php',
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
    

});