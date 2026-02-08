$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add new payment
    $('#Form_AddPayment').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddPayment").click(); 
    });

    $("#BtnSave_AddPayment").click(function () {
        var form_data = new FormData();

        //default
        form_data.append('a_IdNcbHd', $("#IdNcbHd_FormAdd").val());
        form_data.append('a_StatusNcbHd', $("#StatusNcbHd_Index_FormAdd").val());
        form_data.append('a_CashBank_Index', $("#CashBank_Index_FormAdd").val());
        form_data.append('a_IdCashBankDetail', $("#IdCashBankDetail_FormAdd").val());
        form_data.append('a_TipeTransHd', $("#TipeTransHd_FormAdd").val());

        
        
        //content
        form_data.append('a_IdMsVoucher', $("#IdMsVoucher_FormAdd").val());
        form_data.append('a_PayDate', $("#PayDate_FormAdd").val());
        form_data.append('a_NoRef', $("#NoRef_FormAdd").val());

        form_data.append('a_FotoBukti', $("#FotoBukti_FormAdd")[0].files[0]);

        //new
        form_data.append('a_TotalPaidBefore', $("#TotalNcbHdKata_FormAdd").val()); //total voucher

        
        form_data.append('a_TipePembulatan', $("#TipePembulatan_FormAdd").val());
        form_data.append('a_NilaiPembulatan', $("#NilaiPembulatan_FormAdd").val());
        form_data.append('a_TotalPaidNow', $("#TotalPaidNowKata_FormAdd").val()); //total receiced




        $("#Loading_AddPayment").show();

        $.ajax({
            url: 'Pages/Finance/CashBank/Inflow/Payment/SaveAddPayment.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function (response) { 
                $("#Loading_AddPayment").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();
                    
                    $("#form input, #form select").val(""); 
                    $("#Form_AddPayment").modal('hide'); 
                } else {
                    $("#PesanError_AddPayment").html(response.pesan).show();
                    $("#Loading_AddPayment").hide();
                }
            }
            
        });
    });

    //delete
    $('#Form_DelPayment').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelPayment").click(); 
    });

    $("#BtnSave_DelPayment").click(function () {
        var form_data = new FormData();

        //default
        form_data.append('a_IdNcbHd', $("#IdNcbHd_FormDel").val());
        form_data.append('a_StatusNcbHd', $("#StatusNcbHd_Index_FormDel").val());
        form_data.append('a_CashBank_Index', $("#CashBank_Index_FormDel").val());
        form_data.append('a_IdCashBankDetail', $("#IdCashBankDetail_FormDel").val());
        form_data.append('a_TipeTransHd', $("#TipeTransHd_FormDel").val());
        
        //content
        form_data.append('a_IdNcbPayment', $("#IdNcbPayment_FormDel").val());
        form_data.append('a_TotalNcbHd', $("#TotalNcbHd_FormDel").val());
        form_data.append('a_FotoBukti', $("#FotoBukti_FormDel").val());

        $("#Loading_DelPayment").show();

        $.ajax({
            url: 'Pages/Finance/CashBank/Inflow/Payment/SaveDelPayment.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function (response) { 
                $("#Loading_DelPayment").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();
                    
                    $("#form input, #form select").val(""); 
                    $("#Form_DelPayment").modal('hide'); 
                } else {
                    $("#PesanError_DelPayment").html(response.pesan).show();
                    $("#Loading_DelPayment").hide();
                }
            }
            
        });
    });

    //Post
    $('#Form_PostPayment').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_PostPayment").click(); 
    });

    $("#BtnSave_PostPayment").click(function () {
        var form_data = new FormData();

        //default
        form_data.append('a_IdNcbHd', $("#IdNcbHd_FormPost").val());
        form_data.append('a_StatusNcbHd', $("#StatusNcbHd_Index_FormPost").val());
        form_data.append('a_CashBank_Index', $("#CashBank_Index_FormPost").val());
        form_data.append('a_IdCashBankDetail', $("#IdCashBankDetail_FormPost").val());
        form_data.append('a_TipeTransHd', $("#TipeTransHd_FormPost").val());
        
        //content
        form_data.append('a_IdNcbPayment', $("#IdNcbPayment_FormPost").val());
        form_data.append('a_TotalNcbHd', $("#TotalNcbHd_FormPost").val()); //total voucher tanpa biaya
        form_data.append('a_TglBayar', $("#TglBayar_FormPost").val());
        form_data.append('a_FotoBukti', $("#FotoBukti_FormPost").val());
        form_data.append('a_IdMsVoucher', $("#IdMsVoucher_FormPost").val());
        form_data.append('a_KdCoaSumberDana', $("#KdCoaSumberDana_Index_FormPost").val());

        form_data.append('a_TotalBayar', $("#TotalBayar_FormPost").val());
        form_data.append('a_BiayaBank', $("#BiayaBank_FormPost").val());
        form_data.append('a_NilaiPembulatan', $("#NilaiPembulatan_FormPost").val());

        

        $("#Loading_PostPayment").show();

        $.ajax({
            url: 'Pages/Finance/CashBank/Inflow/Payment/SavePostPayment.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function (response) { 
                $("#Loading_PostPayment").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();
                    
                    $("#form input, #form select").val(""); 
                    $("#Form_PostPayment").modal('hide'); 
                } else {
                    $("#PesanError_PostPayment").html(response.pesan).show();
                    $("#Loading_PostPayment").hide();
                }
            }
            
        });
    });

    //SETTING
    //reopen transaksi
    $('#Form_Reopen').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Reopen").click(); 
    });

    $("#BtnSave_Reopen").click(function () {
        var form_data = new FormData();

        if($("#CheckDulu").is(":checked"))
            form_data.append('CheckDulu', $("#CheckDulu").val());

        //default
        form_data.append('a_IdNcbHd', $("#IdNcbHd_FormReopen").val());
        form_data.append('a_StatusNcbHd', $("#StatusNcbHd_Index_FormReopen").val());
        form_data.append('a_TipeTransHd', $("#TipeTransHd_FormReopen").val());

        //content
        form_data.append('a_IdMsVoucher', $("#IdMsVoucher_FormReopen").val());
        form_data.append('a_AlasanVoid', $("#AlasanVoid").val());
        
        $("#Loading_Reopen").show();

        $.ajax({
            url: 'Pages/Finance/CashBank/Inflow/Setting/Save_Reopen.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function (response) { 
                $("#Loading_Reopen").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();
                    
                    $("#form input, #form select").val(""); 
                    $("#Form_Reopen").modal('hide'); 
                } else {
                    $("#PesanError_Reopen").html(response.pesan).show();
                    $("#Loading_Reopen").hide();
                }
            }
            
        });
    });

    //void ganti bank
    $('#Form_RubahBank').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_RubahBank").click(); 
    });

    $("#BtnSave_RubahBank").click(function () {
        var form_data = new FormData();

        //default
        form_data.append('a_IdNcbHd', $("#IdNcbHd_FormRubahBank").val());
        form_data.append('a_StatusNcbHd', $("#StatusNcbHd_Index_FormRubahBank").val());
        form_data.append('a_TipeTransHd', $("#TipeTransHd_FormRubahBank").val());

        //content
        form_data.append('a_IdCashBankSetting', $("#IdCashBankSetting").val());
        form_data.append('a_IdDetailCashBankSetting', $("#IdDetailCashBankSetting").val());
        
        $("#Loading_RubahBank").show();

        $.ajax({
            url: 'Pages/Finance/CashBank/Inflow/Setting/Save_RubahBank.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function (response) { 
                $("#Loading_RubahBank").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();
                    
                    $("#form input, #form select").val(""); 
                    $("#Form_RubahBank").modal('hide'); 
                } else {
                    $("#PesanError_RubahBank").html(response.pesan).show();
                    $("#Loading_RubahBank").hide();
                }
            }
            
        });
    });

    //Complete transaksi
    $('#Form_ReopenComplete').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_ReopenComplete").click(); 
    });

    //==>change bank
    $("#BtnSave_1").click(function () {
        var form_data = new FormData();

        //default
        form_data.append('a_IdNcbHd', $("#IdNcbHd_FormReopenComplete").val());
        form_data.append('a_StatusNcbHd', $("#StatusNcbHd_Index_FormReopenComplete").val());
        form_data.append('a_TipeTransHd', $("#TipeTransHd_FormReopenComplete").val());

        //header
        form_data.append('a_AlasanVoid', $("#AlasanVoid_FormReopenComplete").val());
        form_data.append('a_Pilihan', $("#Pilihan").val());
        form_data.append('a_IdMsVoucher', $("#IdMsVoucher_FormReopenComplete").val());
        
        //Kpi
        form_data.append('a_InputByDba', $("#InputByDba_FormReopenComplete").val());
        form_data.append('a_PostByDba', $("#PostByDba_FormReopenComplete").val());
        form_data.append('a_KpiScore', $("#KpiScore_FormVoidMvb").val());
        

        //content type 1
        form_data.append('a_IdCashBankHdComp', $("#IdCashBankHdComp").val());
        form_data.append('a_IdCashBankDtComp', $("#IdCashBankDtComp").val());
        
        $("#Loading_ReopenComplete").hide();

        $.ajax({
            url: 'Pages/Finance/CashBank/Inflow/Setting/Save_Comp_1.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function (response) { 
                $("#Loading_Reopen").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();
                    
                    $("#form input, #form select").val(""); 
                    $("#Form_ReopenComplete").modal('hide'); 
                } else {
                    $("#PesanError_ReopenComplete").html(response.pesan).show();
                    $("#Loading_ReopenComplete").hide();
                }
            }
            
        });
    });







    
});