$(document).ready(function () {

    $("#pesan-sukses").hide();

    //MANUAL
    //Add new Trans
            $('#Form_AddCashBank').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddCashBank").click(); 
            });
    
            $("#Btn_AddCashBank").click(function () {
                $("#PesanError_AddCashBank, #Loading_AddCashBank, #BtnReset_AddCashBank, #DetailController_Div").hide();
                $("#ModalTitle_AddCashBank").html("Add New Transaction");
            });
    
            $("#BtnSave_AddCashBank").click(function () {
                var data = new FormData();
                
                data.append('IdProject_FormAdd', $("#IdProject_FormAdd").val());
                data.append('IdLawanTransaksi_FormAdd', $("#IdLawanTransaksi_FormAdd").val());
                data.append('KeluarMasuk_FormAdd', $("#KeluarMasuk_FormAdd").val());
                data.append('TglCashBank_FormAdd', $("#TglCashBank_FormAdd").val());
                data.append('TypeCashBank_FormAdd', $("#TypeCashBank_FormAdd").val());
                data.append('IdMasukDana_FormAdd', $("#IdMasukDana_FormAdd").val());
                data.append('KetHd_FormAdd', $("#KetHd_FormAdd").val());
                
                $("#Loading_AddCashBank").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/Manual/Save_AddCashBank_Hd.php',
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
                        $("#Loading_AddCashBank").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_AddCashBank").modal('hide'); 
                        } else {
                            $("#PesanError_AddCashBank").html(response.pesan).show();
                            $("#Loading_AddCashBank").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
    



    //INFLOW
        //dari INV
            $('#Form_Utama_I_Inv').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_Utama_I_Inv").click(); 
            });

            $("#BtnSave_Utama_I_Inv").click(function () {
                var data = new FormData();
                
                data.append('NilaiValidasi_FormOT', $("#NilaiValidasi_FormOT").val());
                data.append('IdTrans_I_Inv_Form', $("#IdTrans_I_Inv_Form").val());
                data.append('NmProject_I_Inv_Form', $("#NmProject_I_Inv_Form").val());
                data.append('TypeTrans_I_Inv_Form', $("#TypeTrans_I_Inv_Form").val());
                data.append('IdProject_I_Inv_Form', $("#IdProject_I_Inv_Form").val());
                data.append('TotalInv_FormOT', $("#TotalInv_FormOT").val());
                data.append('SisaTagihan_FormOT', $("#SisaTagihan_FormOT").val());
                data.append('JumlahPembayaran_FormOT', $("#JumlahPembayaran_FormOT").val());
                data.append('TglTerima_FormOT', $("#TglTerima_FormOT").val());
                data.append('CashBank', $("#CashBank").val());
                data.append('IdMasukDana_FormOT', $("#IdMasukDana_FormOT").val());
                data.append('NoRefCashBank_FormOT', $("#NoRefCashBank_FormOT").val());
                data.append('NmLawanTrans_I_Inv_Form', $("#NmLawanTrans_I_Inv_Form").val());
                data.append('IdLawanTrans_I_Inv_Form1', $("#IdLawanTrans_I_Inv_Form1").val());


                $("#Loading_Utama_I_Inv").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Inflow/Inv/Save__Utama_I_Inv.php',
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
                        $("#Loading_Utama_I_Inv").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_Utama_I_Inv").modal('hide'); 
                        } else {
                            $("#PesanError_Utama_I_Inv").html(response.pesan).show();
                            $("#Loading_Utama_I_Inv").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
    
    //OUTFLOW
        //Mpo
            $('#Form_Utama').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_Utama").click(); 
            });
    
            $("#BtnSave_Utama").click(function () {
                var data = new FormData();
                
                data.append('NilaiValidasi_Form', $("#NilaiValidasi_Form").val());
                data.append('IdTrans_Form', $("#IdTrans_Form").val());
                data.append('NmProject_Form', $("#NmProject_Form").val());
                data.append('TypeTrans_Form', $("#TypeTrans_Form").val());
                data.append('IdProject_Form', $("#IdProject_Form").val());
                data.append('GrandTotal_Form', $("#GrandTotal_Form").val());
                data.append('SisaTagihan_Form', $("#SisaTagihan_Form").val());
                data.append('JumlahPembayaran_Form', $("#JumlahPembayaran_Form").val());
                data.append('TglBayar_Form', $("#TglBayar_Form").val());
                data.append('UploadInv_Form', $("#UploadInv_Form").val());
                data.append('IdLawanTrans_Form', $("#IdLawanTrans_Form1").val());
                

                data.append('CashBank', $("#CashBank").val());
                data.append('IdMasukDana_FormOT', $("#IdMasukDana_FormOT").val());
                data.append('NoRefCashBank_FormOT', $("#NoRefCashBank_FormOT").val());
                
                $("#Loading_Utama").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Mpo/Save_Proses.php',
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
                        $("#Loading_Utama").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_Utama").modal('hide'); 
                        } else {
                            $("#PesanError_Utama").html(response.pesan).show();
                            $("#Loading_Utama").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //Ppo
            $('#Form_UtamaPpo').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_UtamaPpo").click(); 
            });
    
            $("#BtnSave_UtamaPpo").click(function () {
                var data = new FormData();
                
                data.append('IdPrelimReqHd_FormPpo', $("#IdPrelimReqHd_FormPpo").val());
                data.append('NmProject_FormPpo', $("#NmProject_FormPpo").val());
                data.append('TypeTrans_FormPpo', $("#TypeTrans_FormPpo").val());
                data.append('IdProject_FormPpo', $("#IdProject_FormPpo").val());
                data.append('TotalDibayar_FormPpo', $("#TotalDibayar_FormPpo").val());
                data.append('SisaPembayaran_FormPpo', $("#SisaPembayaran_FormPpo").val());
                data.append('JumlahPembayaran_FormPpo', $("#JumlahPembayaran_FormPpo").val());
                data.append('TglBayar_FormPpo', $("#TglBayar_FormPpo").val());
                data.append('IdLawanTrans_FormPpo', $("#IdLawanTrans_FormPpo").val());
                

                data.append('CashBank_FormPpo', $("#CashBank_FormPpo").val());
                data.append('IdMasukDana_FormPpo', $("#IdMasukDana_FormPpo").val());
                data.append('NoRefCashBank_FormPpo', $("#NoRefCashBank_FormPpo").val());
                
                $("#Loading_UtamaPpo").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Ppo/SaveProses_Ppo.php',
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
                        $("#Loading_UtamaPpo").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_UtamaPpo").modal('hide'); 
                        } else {
                            $("#PesanError_UtamaPpo").html(response.pesan).show();
                            $("#Loading_UtamaPpo").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //SPA
            $('#Form_UtamaSpa').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_UtamaSpa").click(); 
            });

            //reject
            $("#BtnReject_UtamaSpa").click(function () {
                var data = new FormData();

                if($("#CheckDuluReject").is(":checked"))
                    data.append('CheckDuluReject', $("#CheckDuluReject").val());
                
                if($("#CheckDuluProses").is(":checked"))
                    data.append('CheckDuluProses', $("#CheckDuluProses").val());

                
                data.append('IdSpkAlatHd_Spa_FormSpa', $("#IdSpkAlatHd_Spa_FormSpa").val());
                data.append('NmProject_FormSpa', $("#NmProject_FormSpa").val());
                data.append('IdProject_FormSpa', $("#IdProject_FormSpa").val());
                data.append('IdLawanTrans_FormSpa', $("#IdLawanTrans_FormSpa").val());
                data.append('NmLawanTrans_FormSpa', $("#NmLawanTrans_FormSpa").val());
                data.append('NilaiValidasi_FormSpa', $("#NilaiValidasi_FormSpa").val());

                data.append('BtnReject_UtamaSpa', $("#BtnReject_UtamaSpa").val());


                $("#Loading_UtamaSpa").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Spa/SaveProses_Spa.php',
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
                        $("#Loading_UtamaSpa").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_UtamaSpa").modal('hide'); 
                        } else {
                            $("#PesanError_UtamaSpa").html(response.pesan).show();
                            $("#Loading_UtamaSpa").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
            //proses
            $("#BtnSave_UtamaSpa").click(function () {
                var data = new FormData();

                if($("#CheckDuluReject").is(":checked"))
                    data.append('CheckDuluReject', $("#CheckDuluReject").val());
                
                if($("#CheckDuluProses").is(":checked"))
                    data.append('CheckDuluProses', $("#CheckDuluProses").val());

                
                data.append('IdSpkAlatHd_Spa_FormSpa', $("#IdSpkAlatHd_Spa_FormSpa").val());
                data.append('NmProject_FormSpa', $("#NmProject_FormSpa").val());
                data.append('IdProject_FormSpa', $("#IdProject_FormSpa").val());
                data.append('IdLawanTrans_FormSpa', $("#IdLawanTrans_FormSpa").val());
                data.append('NmLawanTrans_FormSpa', $("#NmLawanTrans_FormSpa").val());
                data.append('NilaiValidasi_FormSpa', $("#NilaiValidasi_FormSpa").val());
                data.append('TypeTrans_FormSpa', $("#TypeTrans_FormSpa").val());
                

                data.append('BtnSave_UtamaSpa', $("#BtnSave_UtamaSpa").val());

                data.append('UploadInv_FormSpa', $("#UploadInv_FormSpa").val());

                data.append('GrandTotal_FormSpa', $("#GrandTotal_FormSpa").val());
                data.append('SisaTagihan_FormSpa', $("#SisaTagihan_FormSpa").val());
                data.append('JumlahPembayaran_FormSpa', $("#JumlahPembayaran_FormSpa").val());
                data.append('TglBayar_FormSpa', $("#TglBayar_FormSpa").val());

                data.append('CashBank_FormSpa', $("#CashBank_FormSpa").val());
                data.append('NoRefCashBank_FormSpa', $("#NoRefCashBank_FormSpa").val());
                data.append('IdMasukDana_FormSpa', $("#IdMasukDana_FormSpa").val());



                $("#Loading_UtamaSpa").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Spa/SaveProses_Spa.php',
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
                        $("#Loading_UtamaSpa").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_UtamaSpa").modal('hide'); 
                        } else {
                            $("#PesanError_UtamaSpa").html(response.pesan).show();
                            $("#Loading_UtamaSpa").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
        //SOU ---> opname upah
            $('#Form_UtamaSou').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_UtamaSou").click(); 
            });
    
            //reject
            $("#BtnReject_UtamaSou").click(function () {
                var data = new FormData();

                if($("#CheckDuluReject_FormSou").is(":checked"))
                    data.append('CheckDuluReject_FormSou', $("#CheckDuluReject_FormSou").val());
                
                if($("#CheckDuluProses_FormSou").is(":checked"))
                    data.append('CheckDuluProses_FormSou', $("#CheckDuluProses_FormSou").val());

                data.append('IdOpnameUpahHd_FormSou', $("#IdOpnameUpahHd_FormSou").val());
                data.append('NmProject_FormSou', $("#NmProject_FormSou").val());
                data.append('IdProject_FormSou', $("#IdProject_FormSou").val());
                data.append('IdLawanTrans_FormSou', $("#IdLawanTrans_FormSou").val());
                data.append('NmLawanTrans_FormSou', $("#NmLawanTrans_FormSou").val());
                data.append('NilaiValidasi_FormSou', $("#NilaiValidasi_FormSou").val());
                data.append('TypeTrans_FormSou', $("#TypeTrans_FormSou").val());

                data.append('BtnReject_UtamaSou', $("#BtnReject_UtamaSou").val());


                $("#Loading_UtamaSou").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Sou/SaveProses_Sou.php',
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
                        $("#Loading_UtamaSou").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_UtamaSou").modal('hide'); 
                        } else {
                            $("#PesanError_UtamaSou").html(response.pesan).show();
                            $("#Loading_UtamaSou").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
            //proses
            $("#BtnSave_UtamaSou").click(function () {
                var data = new FormData();

                if($("#CheckDuluReject_FormSou").is(":checked"))
                    data.append('CheckDuluReject_FormSou', $("#CheckDuluReject_FormSou").val());
                
                if($("#CheckDuluProses_FormSou").is(":checked"))
                    data.append('CheckDuluProses_FormSou', $("#CheckDuluProses_FormSou").val());
               
                data.append('IdOpnameUpahHd_FormSou', $("#IdOpnameUpahHd_FormSou").val());
                data.append('NmProject_FormSou', $("#NmProject_FormSou").val());
                data.append('IdProject_FormSou', $("#IdProject_FormSou").val());
                data.append('IdLawanTrans_FormSou', $("#IdLawanTrans_FormSou").val());
                data.append('NmLawanTrans_FormSou', $("#NmLawanTrans_FormSou").val());
                data.append('NilaiValidasi_FormSou', $("#NilaiValidasi_FormSou").val());
                data.append('TypeTrans_FormSou', $("#TypeTrans_FormSou").val());
                
                data.append('BtnSave_UtamaSou', $("#BtnSave_UtamaSou").val());

                data.append('GrandTotal_FormSou', $("#GrandTotal_FormSou").val());
                data.append('SisaTagihan_FormSou', $("#SisaTagihan_FormSou").val());
                data.append('JumlahPembayaran_FormSou', $("#JumlahPembayaran_FormSou").val());
                data.append('TglBayar_FormSou', $("#TglBayar_FormSou").val());

                data.append('CashBank_FormSou', $("#CashBank_FormSou").val());
                data.append('NoRefCashBank_FormSou', $("#NoRefCashBank_FormSou").val());
                data.append('IdMasukDana_FormSou', $("#IdMasukDana_FormSou").val());

                $("#Loading_UtamaSou").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Sou/SaveProses_Sou.php',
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
                        $("#Loading_UtamaSou").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_UtamaSou").modal('hide'); 
                        } else {
                            $("#PesanError_UtamaSou").html(response.pesan).show();
                            $("#Loading_UtamaSou").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });
    
            
    
    
            
        




});