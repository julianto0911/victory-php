$(document).ready(function () {

    $("#pesan-sukses").hide();

    //IMPORT DRAFT
        $('#Form_AddDraft').on('hidden.bs.modal', function (e) {
            $("#BtnReset_AddDraft").click();
        });

        $("#BtnSave_AddDraft").click(function () {
            var data = new FormData();

            //default
            data.append('IdProject_FormDraft', $("#IdProject_FormDraft").val());

            //content
            data.append('FileDraft', $("#FileDraft")[0].files[0]);

            $("#Loading_AddDraft").show();
    
            $.ajax({
                type: 'POST',
                enctype: 'multipart/form-data',
                url: 'Pages/Payroll/PayrollPerProject/MasterData/ImportData/Save_ImportDraft.php',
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
                    $("#Loading_AddDraft").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddDraft").modal('hide'); 
                    } else {
                        $("#PesanError_AddDraft").html(response.pesan).show();
                        $("#Loading_AddDraft").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //DELETE ALL
        $('#Form_DelAll').on('hidden.bs.modal', function (e) {
            $("#BtnReset_DelAll").click();
        });
    
        $("#BtnSave_DelAll").click(function () {
            var data = new FormData();

            if($("#CheckDuluDelAll").is(":checked"))
            data.append('CheckDuluDelAll', $("#CheckDuluDelAll").val());

            //default
            data.append('IdProject_FormDelAll', $("#IdProject_FormDelAll").val());

            //content
            data.append('NmProject_FormDelAll', $("#NmProject_FormDelAll").val());
            
            $("#Loading_DelAll").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/MasterData/ImportData/Save_DeleteAll.php',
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
                    $("#Loading_DelAll").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelAll").modal('hide'); 
                    } else {
                        $("#PesanError_DelAll").html(response.pesan).show();
                        $("#Loading_DelAll").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //Finalize the process
        $('#Form_Selesai').on('hidden.bs.modal', function (e) {
            $("#BtnReset_Selesai").click();
        });
    
        $("#BtnSave_Selesai").click(function () {
            var data = new FormData();

            if($("#CheckDuluSelesai").is(":checked"))
            data.append('CheckDuluSelesai', $("#CheckDuluSelesai").val());

            //default
            data.append('IdProject_FormSelesai', $("#IdProject_FormSelesai").val());

            //content
            data.append('NmProject_FormSelesai', $("#NmProject_FormSelesai").val());
            
            $("#Loading_Selesai").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/MasterData/ImportData/Save_Selesai.php',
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
                    $("#Loading_Selesai").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_Selesai").modal('hide'); 
                    } else {
                        $("#PesanError_Selesai").html(response.pesan).show();
                        $("#Loading_Selesai").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    
    







    //PRIMARY DATA
        //edit import primari data
            $('#Form_EditEmp').on('hidden.bs.modal', function (e) {
                $("#BtnReset_EditEmp").click();
            });

            $("#BtnSave_EditEmp").click(function () {
                var data = new FormData();
    
                //default
                data.append('IdProject_FormEditEmp', $("#IdProject_FormEditEmp").val());
    
                //content
                data.append('IdEmp_FormEditEmp', $("#IdEmp_FormEditEmp").val());
                data.append('NmEmp_FormEditEmp', $("#NmEmp_FormEditEmp").val());
                data.append('IdTypePengenal_FormEditEmp', $("#IdTypePengenal_FormEditEmp").val());
                data.append('IdNumber_FormEditEmp', $("#IdNumber_FormEditEmp").val());
                data.append('IdCountry_FormEditEmp', $("#IdCountry_FormEditEmp").val());
                data.append('NoKk_FormEditEmp', $("#NoKk_FormEditEmp").val());
                data.append('BirthPlace_FormEditEmp', $("#BirthPlace_FormEditEmp").val());
                data.append('BirthDate_FormEditEmp', $("#BirthDate_FormEditEmp").val());
                data.append('AlamatKtp_FormEditEmp', $("#AlamatKtp_FormEditEmp").val());
                data.append('KetEmployee_FormEditEmp', $("#KetEmployee_FormEditEmp").val());
                data.append('StatusEmployee_FormEditEmp', $("#StatusEmployee_FormEditEmp").val());
                data.append('Gender_FormEditEmp', $("#Gender_FormEditEmp").val());
                
                $("#Loading_EditEmp").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/ImportData/PrimaryData/Save_EditEmp.php',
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
                        $("#Loading_EditEmp").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_EditEmp").modal('hide'); 
                        } else {
                            $("#PesanError_EditEmp").html(response.pesan).show();
                            $("#Loading_EditEmp").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        //delete
            $('#Form_DelEmp').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelEmp").click(); 
            })

            $("#BtnSave_DelEmp").click(function () {
                var data = new FormData();

                if($("#CheckDulu").is(":checked"))
                data.append('CheckDulu', $("#CheckDulu").val());
    
                //default
                data.append('IdProject_FormDelEmp', $("#IdProject_FormDelEmp").val());
    
                //content
                data.append('IdEmp_FormDelEmp', $("#IdEmp_FormDelEmp").val());
                data.append('NmEmp_FormDelEmp', $("#NmEmp_FormDelEmp").val());
                
                $("#Loading_DelEmp").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/ImportData/PrimaryData/Save_DelEmp.php',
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
                        $("#Loading_DelEmp").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_DelEmp").modal('hide'); 
                        } else {
                            $("#PesanError_DelEmp").html(response.pesan).show();
                            $("#Loading_DelEmp").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

    //TAX DATA
        //edit
            $('#Form_EditTax').on('hidden.bs.modal', function (e) {
                $("#BtnReset_EditTax").click();
            });
    
            $("#BtnSave_EditTax").click(function () {
                var data = new FormData();
    
                //default
                data.append('IdProject_FormEditTax', $("#IdProject_FormEditTax").val());
    
                //content
                data.append('IdEmp_FormEditTax', $("#IdEmp_FormEditTax").val());
                data.append('NmTax_FormEditTax', $("#NmTax_FormEditTax").val());
                data.append('IdSubjectPajak_FormEditTax', $("#IdSubjectPajak_FormEditTax").val());
                data.append('IdStatusPtkp_FormEditTax', $("#IdStatusPtkp_FormEditTax").val());
                data.append('Npwp_FormEditTax', $("#Npwp_FormEditTax").val());
                
                $("#Loading_EditTax").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/ImportData/TaxData/Save_EditTax.php',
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
    
    //JOB DATA
        //edit
            $('#Form_EditJob').on('hidden.bs.modal', function (e) {
                $("#BtnReset_EditJob").click();
            });   
    
            $("#BtnSave_EditJob").click(function () {
                var data = new FormData();
    
                //default
                data.append('IdProject_FormEditJob', $("#IdProject_FormEditJob").val());
    
                //content
                data.append('IdEmp_FormEditJob', $("#IdEmp_FormEditJob").val());
                data.append('NmEmp_FormEditJob', $("#NmEmp_FormEditJob").val());

                data.append('StartWork_FormEditJob', $("#StartWork_FormEditJob").val());
                data.append('IdRecruit_FormEditJob', $("#IdRecruit_FormEditJob").val());
                data.append('StatusKerja_FormEditJob', $("#StatusKerja_FormEditJob").val());

                data.append('IdUserLevel_FormEditJob', $("#IdUserLevel_FormEditJob").val());
                data.append('IdJobdeskDiv_FormEditJob', $("#IdJobdeskDiv_FormEditJob").val());
                data.append('IdDuty_FormEditJob', $("#IdDuty_FormEditJob").val());

                data.append('IdDivision_FormEditJob', $("#IdDivision_FormEditJob").val());
                data.append('FingerCode_FormEditJob', $("#FingerCode_FormEditJob").val());
                data.append('EquipCode_FormEditJob', $("#EquipCode_FormEditJob").val());
                
                $("#Loading_EditJob").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/ImportData/JobData/Save_EditJob.php',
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

    //BANK DATA
        //edit
            $('#Form_EditBank').on('hidden.bs.modal', function (e) {
                $("#BtnReset_EditBank").click();
            }); 

            $("#BtnSave_EditBank").click(function () {
                var data = new FormData();
    
                //default
                data.append('IdProject_FormEditBank', $("#IdProject_FormEditBank").val());
    
                //content
                data.append('IdEmp_FormEditBank', $("#IdEmp_FormEditBank").val());
                data.append('NmEmp_FormEditBank', $("#NmEmp_FormEditBank").val());

                data.append('IdBankUmum_FormEditBank', $("#IdBankUmum_FormEditBank").val());
                data.append('NoRekening_FormEditBank', $("#NoRekening_FormEditBank").val());
                data.append('NmRekening_FormEditBank', $("#NmRekening_FormEditBank").val());

                data.append('NmCabang_FormEditBank', $("#NmCabang_FormEditBank").val());
                data.append('CatRekening_FormEditBank', $("#CatRekening_FormEditBank").val());
                data.append('IdEmpBank1_FormEditBank', $("#IdEmpBank1_FormEditBank").val());

                
                
                $("#Loading_EditBank").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Payroll/PayrollPerProject/MasterData/ImportData/BankData/Save_EditBank.php',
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
    
    
    
    




});