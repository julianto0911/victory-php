$(document).ready(function () {

    $("#pesan-sukses").hide();

    //DOCUMENT
        //Add Document
            $('#Form_AddDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddDoc").click(); 
            });

            $("#BtnSave_AddDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdEmployee_FormAddDoc', $("#IdEmployee_FormAddDoc").val());
                data.append('NmEmployee_FormAddDoc', $("#NmEmployee_FormAddDoc").val());
                data.append('IdProject_FormAddDoc', $("#IdProject_FormAddDoc").val());
                
                //content
                data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
                data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);

                $("#Loading_AddDoc").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailDocument/Save_AddDoc.php',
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
    
        //Del Document
            $('#Form_DelDoc').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelDoc").click(); 
            });
    
            $("#BtnSave_DelDoc").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdEmployee_FormDelDoc', $("#IdEmployee_FormDelDoc").val());
                data.append('NmEmployee_FormDelDoc', $("#NmEmployee_FormDelDoc").val());
                data.append('IdProject_FormDelDoc', $("#IdProject_FormDelDoc").val());
                
                //content
                data.append('IdTrUpload_FormDelDoc', $("#IdTrUpload_FormDelDoc").val());
                data.append('FileLokasi_FormDelDoc', $("#FileLokasi_FormDelDoc").val());
                data.append('NmFile_FormDelDoc', $("#NmFile_FormDelDoc").val());

                $("#Loading_DelDoc").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailDocument/Save_DelDoc.php',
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

    //BANK DATA
        //Add Bank
            $('#Form_AddBank').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddBank").click(); 
            });

            $("#BtnSave_AddBank").click(function () {
                var data = new FormData();

                if($("#AsDefault_FormAddbank").is(":checked"))
                data.append('AsDefault_FormAddbank', $("#AsDefault_FormAddbank").val());

                //defauilet
                data.append('IdEmployee_FormAddbank', $("#IdEmployee_FormAddbank").val());
                data.append('NmEmployee_FormAddBank', $("#NmEmployee_FormAddBank").val());
                data.append('IdProject_FormAddBank', $("#IdProject_FormAddBank").val());
                
                //content
                data.append('IdBankUmum_FormAddbank', $("#IdBankUmum_FormAddbank").val());
                data.append('NoRekening_FormAddbank', $("#NoRekening_FormAddbank").val());
                data.append('NmRekening_FormAddbank', $("#NmRekening_FormAddbank").val());
                data.append('NmCabang_FormAddbank', $("#NmCabang_FormAddbank").val());
                data.append('CatCabang_FormAddbank', $("#CatCabang_FormAddbank").val());

                $("#Loading_AddBank").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailBank/Save_Bank.php',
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
                        $("#Loading_AddBank").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_AddBank").modal('hide'); 
                        } else {
                            $("#PesanError_AddBank").html(response.pesan).show();
                            $("#Loading_AddBank").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //edit bank
            $('#Form_EditBank').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditBank").click(); 
            });
    
            $("#BtnSave_EditBank").click(function () {
                var data = new FormData();

                if($("#AsDefault_FormEditBank").is(":checked"))
                data.append('AsDefault_FormEditBank', $("#AsDefault_FormEditBank").val());

                //default
                data.append('IdEmployee_FormEditBank', $("#IdEmployee_FormEditBank").val());
                data.append('NmEmployee_FormEditBank', $("#NmEmployee_FormEditBank").val());
                data.append('IdProject_FormEditBank', $("#IdProject_FormEditBank").val());
                
                //content
                data.append('IdEmpBank_FormEditBank', $("#IdEmpBank_FormEditBank").val());
                data.append('IdBankUmum_FormEditBank', $("#IdBankUmum_FormEditBank").val());
                data.append('NoRekening_FormEditBank', $("#NoRekening_FormEditBank").val());
                data.append('NmRekening_FormEditBank', $("#NmRekening_FormEditBank").val());
                data.append('NmCabang_FormEditBank', $("#NmCabang_FormEditBank").val());
                data.append('CatCabang_FormEditBank', $("#CatCabang_FormEditBank").val());
                data.append('StatusRekening_FormEditBank', $("#StatusRekening_FormEditBank").val());

                $("#Loading_EditBank").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailBank/Save_EditBank.php',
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
                        $("#Loading_EditBank").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_EditBank").modal('hide'); 
                        } else {
                            $("#PesanError_EditBank").html(response.pesan).show();
                            $("#Loading_EditBank").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //Del bank
            $('#Form_DelBank').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelBank").click(); 
            });

            $("#BtnSave_DelBank").click(function () {
                var data = new FormData();

                //default
                data.append('IdEmployee_FormDelBank', $("#IdEmployee_FormDelBank").val());
                data.append('NmEmployee_FormDelBank', $("#NmEmployee_FormDelBank").val());
                data.append('IdProject_FormDelBank', $("#IdProject_FormDelBank").val());
                
                //content
                data.append('IdEmpBank_FormDelBank', $("#IdEmpBank_FormDelBank").val());
                data.append('NoRekening_FormDelBank', $("#NoRekening_FormDelBank").val());
                data.append('NmRekening_FormDelBank', $("#NmRekening_FormDelBank").val());

                $("#Loading_DelBank").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailBank/Save_DelBank.php',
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
                        $("#Loading_DelBank").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_DelBank").modal('hide'); 
                        } else {
                            $("#PesanError_DelBank").html(response.pesan).show();
                            $("#Loading_DelBank").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

    //CONTACT DETAIL
        //Add Contact
            $('#Form_AddContact').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddContact").click(); 
            });
    
            $("#BtnSave_AddContact").click(function () {
                var data = new FormData();

                if($("#AsDefault_FormAddContact").is(":checked"))
                data.append('AsDefault_FormAddContact', $("#AsDefault_FormAddContact").val());

                //defauilet
                data.append('IdEmployee_FormAddContact', $("#IdEmployee_FormAddContact").val());
                data.append('NmEmployee_FormAddContact', $("#NmEmployee_FormAddContact").val());
                data.append('IdProject_FormAddContact', $("#IdProject_FormAddContact").val());
                
                //content
                data.append('NmConcactTipe_FormAddContact', $("#NmConcactTipe_FormAddContact").val());
                data.append('NoContact_FormAddContact', $("#NoContact_FormAddContact").val());
                data.append('CatContact_FormAddContact', $("#CatContact_FormAddContact").val());

                $("#Loading_AddContact").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailContact/Save_Contact.php',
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
                        $("#Loading_AddContact").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_AddContact").modal('hide'); 
                        } else {
                            $("#PesanError_AddContact").html(response.pesan).show();
                            $("#Loading_AddContact").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        //edit Contact
            $('#Form_EditContact').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditContact").click(); 
            });

            $("#BtnSave_EditContact").click(function () {
                var data = new FormData();

                if($("#AsDefault_FormEditContact").is(":checked"))
                data.append('AsDefault_FormEditContact', $("#AsDefault_FormEditContact").val());

                //defauilet
                data.append('IdEmployee_FormEditContact', $("#IdEmployee_FormEditContact").val());
                data.append('NmEmployee_FormEditContact', $("#NmEmployee_FormEditContact").val());
                data.append('IdProject_FormEditContact', $("#IdProject_FormEditContact").val());
                
                //content
                data.append('IdPayrollContact_FormEditContact', $("#IdPayrollContact_FormEditContact").val());
                data.append('NmConcactTipe_FormEditContact', $("#NmConcactTipe_FormEditContact").val());
                data.append('NoContact_FormEditContact', $("#NoContact_FormEditContact").val());
                data.append('CatContact_FormEditContact', $("#CatContact_FormEditContact").val());
                data.append('StatusContact_FormEditContact', $("#StatusContact_FormEditContact").val());

                $("#Loading_EditContact").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailContact/Save_EditContact.php',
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
                        $("#Loading_EditContact").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_EditContact").modal('hide'); 
                        } else {
                            $("#PesanError_EditContact").html(response.pesan).show();
                            $("#Loading_EditContact").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        //delete Contact
            $('#Form_DelContact').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelContact").click(); 
            });

            $("#BtnSave_DelContact").click(function () {
                var data = new FormData();

                //defauilet
                data.append('IdEmployee_FormDelContact', $("#IdEmployee_FormDelContact").val());
                data.append('NmEmployee_FormDelContact', $("#NmEmployee_FormDelContact").val());
                data.append('IdProject_FormDelContact', $("#IdProject_FormDelContact").val());
                
                //content
                data.append('IdPayrollContact_FormDelContact', $("#IdPayrollContact_FormDelContact").val());
                data.append('NmConcactTipe_FormDelContact', $("#NmConcactTipe_FormDelContact").val());
                data.append('NoContact_FormDelContact', $("#NoContact_FormDelContact").val());

                $("#Loading_DelContact").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailContact/Save_DelContact.php',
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
                        $("#Loading_DelContact").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_DelContact").modal('hide'); 
                        } else {
                            $("#PesanError_DelContact").html(response.pesan).show();
                            $("#Loading_DelContact").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

    //PRIMARY DATA
        //edit
            $('#Form_EditPrimary').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditPrimary").click(); 
            });
    
            $("#BtnSave_EditPrimary").click(function () {
                var data = new FormData();
    
                //defauilet
                data.append('IdEmployee_FormEditPrimary', $("#IdEmployee_FormEditPrimary").val());
                data.append('NmEmployee_FormEditPrimary', $("#NmEmployee_FormEditPrimary").val());
                data.append('IdProject_FormEditPrimary', $("#IdProject_FormEditPrimary").val());
    
                //content
                data.append('IdTypePengenal_FormEditEmp', $("#IdTypePengenal_FormEditPrimary").val());
                data.append('IdNumber_FormEditEmp', $("#NoKtpPassport_FormEditPrimary").val());
                data.append('IdCountry_FormEditEmp', $("#IdCountry_FormEditPrimary").val());
                data.append('NoKk_FormEditEmp', $("#NoKartuKeluarga_FormEditPrimary").val());
                data.append('BirthPlace_FormEditEmp', $("#BirthPlace_FormEditPrimary").val());
                data.append('BirthDate_FormEditEmp', $("#BirthDate_FormEditPrimary").val());
                data.append('AlamatKtp_FormEditEmp', $("#AlamatKtp_FormEditPrimary").val());
                data.append('KetEmployee_FormEditEmp', $("#KetEmployee_FormEditPrimary").val());
                data.append('StatusEmployee_FormEditEmp', $("#StatusEmployeePrim_FormEditPrimary").val());
                data.append('Gender_FormEditEmp', $("#Gender_FormEditPrimary").val());
                
                $("#Loading_EditPrimary").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailPrimaryData/Save_PrimaryData.php',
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
                        $("#Loading_EditPrimary").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_EditPrimary").modal('hide'); 
                        } else {
                            $("#PesanError_EditPrimary").html(response.pesan).show();
                            $("#Loading_EditPrimary").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
    //JOBDESK DATA
        //edit
            $('#Form_EditJob').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditJob").click(); 
            });
    
            $("#BtnSave_EditJob").click(function () {
                var data = new FormData();
    
                //default
                data.append('IdEmp_FormEditJob', $("#IdEmp_FormEditJob").val());
                data.append('NmEmp_FormEditJob', $("#NmEmp_FormEditJob").val());
                data.append('IdProject_FormEditJob', $("#IdProject_FormEditJob").val());
    
                //content
                data.append('StartWork_FormEditJob', $("#StartWork_FormEditJob").val());
                data.append('IdRecruit_FormEditJob', $("#IdRecruit_FormEditJob").val());
                data.append('StatusKerja_FormEditJob', $("#StatusKerja_FormEditJob").val());

                data.append('IdUserLevel_FormEditJob', $("#IdUserLevel_FormEditJob").val());
                data.append('IdJobdeskDiv_FormEditJob', $("#IdJobdeskDiv_FormEditJob").val());
                data.append('IdDuty_FormEditJob', $("#IdDuty_FormEditJob").val());

                data.append('IdDivision_FormEditJob', $("#IdDivision_FormEditJob").val());
                data.append('FingerCode_FormEditJob', $("#FingerCode_FormEditJob").val());
                data.append('EquipCode_FormEditJob', $("#EquipCode_FormEditJob").val());

                data.append('IdMsCuti_FormEditJob', $("#IdMsCuti_FormEditJob").val());
                
                $("#Loading_EditJob").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailJobDeskData/Save_JobDesk.php',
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
                        $("#Loading_EditJob").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_EditJob").modal('hide'); 
                        } else {
                            $("#PesanError_EditJob").html(response.pesan).show();
                            $("#Loading_EditJob").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
    //TAX
        //edit
            $('#Form_EditTax').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditTax").click(); 
            });
    
            $("#BtnSave_EditTax").click(function () {
                var data = new FormData();
    
                 //default
                data.append('IdEmp_FormEditTax', $("#IdEmp_FormEditTax").val());
                data.append('NmTax_FormEditTax', $("#NmTax_FormEditTax").val());
                data.append('IdProject_FormEditTax', $("#IdProject_FormEditTax").val());
                data.append('a_NmProject', $("#NmProject_FormEditTax").val());
                
    
                //content
                data.append('IdSubjectPajak_FormEditTax', $("#IdSubjectPajak_FormEditTax").val());
                data.append('IdStatusPtkp_FormEditTax', $("#IdStatusPtkp_FormEditTax").val());
                data.append('Npwp_FormEditTax', $("#Npwp_FormEditTax").val());
                
                $("#Loading_EditTax").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailTaxData/Save_EditTax.php',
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
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        //Add dummy data
            $('#Form_AddSplit').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddSplit").click(); 
            });

            $("#BtnSave_AddSplit").click(function () {

                $('#BtnSave_DelSplit').prop('disabled', true);
                $('#BtnClose_DelSplit').prop('disabled', true);
                $("#Loading_DelSplit").show();

                var form_data = new FormData();
                var url = "Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailTaxData/Save_SplitTax?nocache=" + new Date();
    
                 //default
                form_data.append('a_IdEmp', $("#IdEmp_FormAddSplit").val());
                form_data.append('a_NmTax', $("#NmTax_FormAddSplit").val());
                form_data.append('a_IdProject', $("#IdProject_FormAddSplit").val());
                form_data.append('a_NmProject', $("#NmProject_FormAddSplit").val());
    
                //content
                form_data.append('a_RasioDummy', $("#RasioDummy_FormAddSplit").val());
                form_data.append('a_NmEmpDummy', $("#NmEmpDummy_FormAddSplit").val());
                form_data.append('a_IdNumber', $("#IdNumber_FormAddSplit").val());
                form_data.append('a_IdStatusPtkp', $("#IdStatusPtkp_FormAddSplit").val());
                form_data.append('a_NoKartuKeluarga', $("#NoKartuKeluarga_FormAddSplit").val());

                
                form_data.append('a_IdBankUmum', $("#IdBankUmum_FormAddSplit").val());
                form_data.append('a_NoRekening', $("#NoRekening_FormAddSplit").val());
                form_data.append('a_NmRekening', $("#NmRekening_FormAddSplit").val());
                form_data.append('a_KetEmpDt', $("#KetEmpDt_FormAddSplit").val());
                

                //foto
                form_data.append('a_ktpUpload', $("#ktpUpload_FormAddSplit")[0].files[0]);
                
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        
                        $("#Loading_AddSplit").hide();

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
                            $("#Form_AddSplit").modal('hide');
                            $("#form input, #form select").val(""); 

                            //mengaktifkan kembali tombol
                            $('#BtnClose_DelSplit').prop('disabled', false);
                            $('#BtnSave_DelSplit').prop('disabled', false);
                            
                        } else {
                            $("#PesanError_AddSplit").html(response.pesan).show();
                            $("#Loading_AddSplit").hide();

                            //mengaktifkan kembali tombol
                            $('#BtnClose_DelSplit').prop('disabled', false);
                            $('#BtnSave_DelSplit').prop('disabled', false);
                        }
                    }
                });
            });

        //Edit Dummy data
            $('#Form_EditTax').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditTax").click(); 
            });

            $("#BtnSave_EditSplit").click(function () {

                $('#BtnSave_DelSplit').prop('disabled', true);
                $('#BtnClose_DelSplit').prop('disabled', true);
                $("#Loading_DelSplit").show();

                var form_data = new FormData();
                var url = "Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailTaxData/Save_EditDummy?nocache=" + new Date();
    
                 //default
                form_data.append('a_IdEmp', $("#IdEmp_FormEditSplit").val());
                form_data.append('a_NmTax', $("#NmTax_FormEditSplit").val());
                form_data.append('a_IdProject', $("#IdProject_FormEditSplit").val());
                form_data.append('a_NmProject', $("#NmProject_FormEditSplit").val());
                
    
                //content
                form_data.append('a_IdMsEmpDtDummy', $("#IdMsEmpDtDummy_FormEditSplit").val());
                form_data.append('a_StatusEmpDtDummy', $("#StatusEmpDtDummy_FormEditSplit").val());
                form_data.append('a_KetEmpDt', $("#KetEmpDt_FormEditSplit").val());
                
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        
                        $("#Loading_EditSplit").hide();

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
                            $("#Form_EditSplit").modal('hide');
                            $("#form input, #form select").val(""); 

                            //mengaktifkan kembali tombol
                            $('#BtnClose_DelSplit').prop('disabled', false);
                            $('#BtnSave_DelSplit').prop('disabled', false);
                            
                        } else {
                            $("#PesanError_EditSplit").html(response.pesan).show();
                            $("#Loading_EditSplit").hide();

                            //mengaktifkan kembali tombol
                            $('#BtnClose_DelSplit').prop('disabled', false);
                            $('#BtnSave_DelSplit').prop('disabled', false);
                        }
                    }
                });
            });

        //delete dummy
            $('#Form_DelSplit').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelSplit").click(); 
            });

            $("#BtnSave_DelSplit").click(function () {

                $('#BtnSave_DelSplit').prop('disabled', true);
                $('#BtnClose_DelSplit').prop('disabled', true);
                $("#Loading_DelSplit").show();

                var form_data = new FormData();
                var url = "Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailTaxData/Save_DelDummy?nocache=" + new Date();
    
                 //default
                form_data.append('a_IdEmp', $("#IdEmp_FormDelSplit").val());
                form_data.append('a_NmTax', $("#NmTax_FormDelSplit").val());
                form_data.append('a_IdProject', $("#IdProject_FormDelSplit").val());
                form_data.append('a_NmProject', $("#NmProject_FormDelSplit").val());
    
                //content
                form_data.append('a_IdMsEmpDtDummy', $("#IdMsEmpDtDummy_FormDelSplit").val());
                
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        
                        $("#Loading_DelSplit").hide();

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
                            $("#Form_DelSplit").modal('hide');
                            $("#form input, #form select").val(""); 

                            //mengaktifkan kembali tombol
                            $('#BtnClose_DelSplit').prop('disabled', false);
                            $('#BtnSave_DelSplit').prop('disabled', false);
                            
                        } else {
                            $("#PesanError_DelSplit").html(response.pesan).show();
                            $("#Loading_DelSplit").hide();

                            //mengaktifkan kembali tombol
                            $('#BtnClose_DelSplit').prop('disabled', false);
                            $('#BtnSave_DelSplit').prop('disabled', false);
                        }
                    }
                });
            });

        //default split dummy
            $('#Form_AddDefaultSplit').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddDefaultSplit").click(); 
            });

            $("#BtnSave_AddDefaultSplit").click(function () {

                //$('#BtnSave_AddDefaultSplit').prop('disabled', true);
                //$('#BtnClose_AddDefaultSplit').prop('disabled', true);
                $("#Loading_AddDefaultSplit").show();

                var form_data = new FormData();
                var url = "Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailTaxData/Save_AddDefaultDummy?nocache=" + new Date();
    
                 //default
                form_data.append('a_IdEmp', $("#IdEmp_FormAddDefaultSplit").val());
                form_data.append('a_NmTax', $("#NmTax_FormAddDefaultSplit").val());
                form_data.append('a_IdProject', $("#IdProject_FormAddDefaultSplit").val());
                form_data.append('a_NmProject', $("#NmProject_FormAddDefaultSplit").val());
    
                //content
                form_data.append('a_RasioDummy', $("#RasioDummy_FormAddDefaultSplit").val());
                form_data.append('a_KetEmpDt', $("#KetEmpDt_FormAddDefaultSplit").val());
                
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        
                        $("#Loading_AddDefaultSplit").hide();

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
                            $("#Form_AddDefaultSplit").modal('hide');
                            $("#form input, #form select").val(""); 

                            //mengaktifkan kembali tombol
                            //$('#BtnClose_AddDefaultSplit').prop('disabled', false);
                            //$('#BtnSave_AddDefaultSplit').prop('disabled', false);
                            
                        } else {
                            $("#PesanError_AddDefaultSplit").html(response.pesan).show();
                            $("#Loading_AddDefaultSplit").hide();

                            //mengaktifkan kembali tombol
                            //$('#BtnClose_AddDefaultSplit').prop('disabled', false);
                            //$('#BtnSave_AddDefaultSplit').prop('disabled', false);
                        }
                    }
                });
            });






    
    //SALARY
        //edit basic
            $('#Form_EditSalary').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditSalary").click(); 
            });   
    
            $("#BtnSave_EditSalary").click(function () {
                var data = new FormData();
    
                 //default
                data.append('IdEmployee_FormSalary', $("#IdEmployee_FormSalary").val());
                data.append('NmEmployee_FormSalary', $("#NmEmployee_FormSalary").val());
                data.append('IdProject_FormSalary', $("#IdProject_FormSalary").val());
    
                //content
                data.append('GpProrate_FormSalary', $("#GpProrate_FormSalary").val());  
                data.append('GajiPokok_FormSalary', $("#GajiPokok_FormSalary").val());

                data.append('ThrPeriode_FormSalary', $("#ThrPeriode_FormSalary").val());
                data.append('ThrCond_FormSalary', $("#ThrCond_FormSalary").val());  

                data.append('UangLembur_FormSalary', $("#UangLembur_FormSalary").val());
                data.append('UangMakan_FormSalary', $("#UangMakan_FormSalary").val());
                
                data.append('TunjAbsen_FormSalary', $("#TunjAbsen_FormSalary").val());
                data.append('Other_FormSalary', $("#Other_FormSalary").val());
                
                data.append('CatSalary_FormSalary', $("#CatSalary_FormSalary").val());    
                
                data.append('BesarThr_FormSalary', $("#BesarThr_FormSalary").val());
                data.append('LemburCond_FormSalary', $("#LemburCond_FormSalary").val());

                if($("#ConfData_FormSalary").is(":checked"))
                    data.append('ConfData_FormSalary', $("#ConfData_FormSalary").val());


                
                $("#Loading_EditSalary").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailSalary/Save_Salary.php',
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
                        $("#Loading_EditSalary").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_EditSalary").modal('hide'); 
                        } else {
                            $("#PesanError_EditSalary").html(response.pesan).show();
                            $("#Loading_EditSalary").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        //delete basic
            $('#Form_DelSalary').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelSalary").click(); 
            });   

            $("#BtnSave_DelSalary").click(function () {
                var data = new FormData();
    
                 //default
                data.append('IdEmployee_FormSalaryDel', $("#IdEmployee_FormSalaryDel").val());
                data.append('NmEmployee_FormSalaryDel', $("#NmEmployee_FormSalaryDel").val());
                data.append('IdProject_FormSalaryDel', $("#IdProject_FormSalaryDel").val());
                    
                $("#Loading_DelSalary").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailSalary/SaveDel_Salary.php',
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
                        $("#Loading_DelSalary").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_DelSalary").modal('hide'); 
                        } else {
                            $("#PesanError_DelSalary").html(response.pesan).show();
                            $("#Loading_DelSalary").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        //add additional
            $('#Form_AddAdditional').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddAdditional").click(); 
            });

            $("#BtnSave_AddAdditional").click(function () {

                $("#Loading_AddAdditional").show();
                
                var form_data = new FormData();
                var url = "Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailSalary/Save_AddAdditional?nocache=" + new Date();
    
                 //default
                form_data.append('a_IdEmployee', $("#IdEmployee_FormAddAdditional").val());
                form_data.append('a_NmEmployee', $("#NmEmployee_FormAddAdditional").val());
                form_data.append('a_IdProject', $("#IdProject_FormAddAdditional").val());

                //content
                form_data.append('a_IdJaminan', $("#IdJaminan_FormAddAdditional").val());
                form_data.append('a_BaseAmountOption', $("#BaseAmountOption_FormAddAdditional").val());
                form_data.append('a_KetEmpJaminan', $("#KetEmpJaminan_FormAddAdditional").val());
                form_data.append('a_IdProject', $("#IdProject_FormAddAdditional").val());
                            
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_AddAdditional").hide();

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
                            $("#Form_AddAdditional").modal('hide');
                            $("#form input, #form select").val(""); 
                        } else {
                            $("#PesanError_AddAdditional").html(response.pesan).show();
                            $("#Loading_AddAdditional").hide();
                        }
                    }
                });
            });

        //del additiobnal
            $('#Form_DelAdditional').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelAdditional").click(); 
            });

            $("#BtnSave_DelAdditional").click(function () {

                $("#Loading_DelAdditional").show();
                
                var form_data = new FormData();
                var url = "Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailSalary/Save_DelAdditional?nocache=" + new Date();
    
                 //default
                form_data.append('a_IdEmployee', $("#IdEmployee_FormDelAdditional").val());
                form_data.append('a_NmEmployee', $("#NmEmployee_FormDelAdditional").val());
                form_data.append('a_IdProject', $("#IdProject_FormDelAdditional").val());

                //content
                form_data.append('a_IdEmpJaminan', $("#IdEmpJaminan_FormDelAdditional").val());
                            
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_DelAdditional").hide();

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
                            $("#Form_DelAdditional").modal('hide');
                            $("#form input, #form select").val(""); 
                        } else {
                            $("#PesanError_DelAdditional").html(response.pesan).show();
                            $("#Loading_DelAdditional").hide();
                        }
                    }
                });
            });

        //edit additiobnal
            $('#Form_EditAdditional').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditAdditional").click(); 
            });

            $("#BtnSave_EditAdditional").click(function () {

                $("#Loading_EditAdditional").show();
                
                var form_data = new FormData();
                var url = "Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/DetailSalary/Save_EditAdditional?nocache=" + new Date();
    
                 //default
                form_data.append('a_IdEmployee', $("#IdEmployee_FormEditAdditional").val());
                form_data.append('a_NmEmployee', $("#NmEmployee_FormEditAdditional").val());
                form_data.append('a_IdProject', $("#IdProject_FormEditAdditional").val());

                //content
                form_data.append('a_StatusEmpJaminan', $("#StatusEmpJaminan_FormEditAdditional").val());
                form_data.append('a_IdEmpJaminan', $("#IdEmpJaminan_FormEditAdditional").val());
                form_data.append('a_IdJaminan', $("#IdJaminan_FormEditAdditional").val());
                form_data.append('a_BaseAmountOption', $("#BaseAmountOption_FormEditAdditional").val());
                form_data.append('a_KetEmpJaminan', $("#KetEmpJaminan_FormEditAdditional").val());
 
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_DelAdditional").hide();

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
                            $("#Form_EditAdditional").modal('hide');
                            $("#form input, #form select").val(""); 
                        } else {
                            $("#PesanError_EditAdditional").html(response.pesan).show();
                            $("#Loading_EditAdditional").hide();
                        }
                    }
                });
            });




















    //DRAFT APPROVAL
        $('#Form_ApproveDetail').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AppDet").click(); 
        });

        $("#BtnSave_AppDet").click(function () {

            //$('#BtnSave_AppDet').prop('disabled', true);
            //$('#BtnClose_AppDet').prop('disabled', true);
            $("#Loading_AppDet").show();
    
            var form_data = new FormData();
    
             //url form no cache
            var url = "Pages/Payroll/PayrollPerProject/MasterData/DetailEmpData/Save_ApproveDetail?nocache=" + new Date();
    
            //default
            form_data.append('a_NmProject', $("#NmProject_Form").val());
            form_data.append('a_DraftId', $("#DraftId_Form").val()); //nanti jadi IdEmplouee
            form_data.append('a_NmEmployee', $("#NmEmployee_Form").val());
            form_data.append('a_IdProject', $("#IdProject_Form").val());
                        
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AppDet").hide();
    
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
                        $("#Form_ApproveDetail").modal('hide');
                        $("#form input, #form select").val(""); 
    
                        //mengaktifkan kembali tombol
                        //$('#BtnSave_AppDet').prop('disabled', false);
                        //$('#BtnClose_AppDet').prop('disabled', false);

                        window.location.href = 'media?page=a104&'+response.pesanLink
                        
                    } else {
                        $("#PesanError_AppDet").html(response.pesan).show();
                        $("#Loading_AppDet").hide();
    
                        //mengaktifkan kembali tombol
                        //$('#BtnSave_AppDet').prop('disabled', false);
                        //$('#BtnClose_AppDet').prop('disabled', false);
                    }
                }
            });
        });





});