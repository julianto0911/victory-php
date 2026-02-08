$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add new payment
    $('#Form_AddPayment').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddPayment").click(); 
    });

    $("#BtnSave_AddPayment").click(function () {
        $('#BtnSave_AddPayment').prop('disabled', true);
        $('#BtnClose_AddPayment').prop('disabled', true);
        $("#Loading_AddPayment").show();

        var form_data = new FormData();

        //default
        form_data.append('a_IdNcbHd', $("#IdNcbHd_FormAdd").val());
        form_data.append('a_StatusNcbHd', $("#StatusNcbHd_Index_FormAdd").val());
        form_data.append('a_CashBank_Index', $("#CashBank_Index_FormAdd").val());
        form_data.append('a_IdCashBankDetail', $("#IdCashBankDetail_FormAdd").val());
        form_data.append('a_TipeTransHd', $("#TipeTransHd_FormAdd").val());

        //content
        form_data.append('a_IdMsVoucher', $("#IdMsVoucher_FormAdd").val());
        form_data.append('a_TotalNcbHd', $("#TotalNcbHd_FormAdd").val()); //
        form_data.append('a_TotalPaidBefore', $("#Gt_PayKata_FormAdd").val());
        
        form_data.append('a_BiayaBank', $("#BiayaBank_FormAdd").val());
        form_data.append('a_PayDate', $("#PayDate_FormAdd").val());
        form_data.append('a_NoRef', $("#NoRef_FormAdd").val());

        form_data.append('a_FotoBukti', $("#FotoBukti_FormAdd")[0].files[0]);

        //new
        form_data.append('a_TipeSelisihKurs', $("#TipeSelisihKurs_FormAdd").val());
        form_data.append('a_NilaiSelisihKurs', $("#NilaiSelisihKurs_FormAdd").val());
        form_data.append('a_TipePembulatan', $("#TipePembulatan_FormAdd").val());
        form_data.append('a_NilaiPembulatan', $("#NilaiPembulatan_FormAdd").val());
        form_data.append('a_TotalPaidNow', $("#TotalPaidNowKata_FormAdd").val());

        form_data.append('action', 'add'); // Add action parameter
        
        $.ajax({
            url: 'Pages/Finance/CashBank/Outflow/controllers/payment_controller.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function (response) { 
                $("#Loading_AddPayment").hide();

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
                    $("#Form_AddPayment").modal('hide'); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddPayment').prop('disabled', false);
                    $('#BtnClose_AddPayment').prop('disabled', false);
                } else {
                    $("#PesanError_AddPayment").html(response.pesan).show();
                    $("#Loading_AddPayment").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddPayment').prop('disabled', false);
                    $('#BtnClose_AddPayment').prop('disabled', false);
                }
            }
        });
    });

    //delete
    $('#Form_DelPayment').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelPayment").click(); 
    });

    $("#BtnSave_DelPayment").click(function () {

        $('#BtnSave_DelPayment').prop('disabled', true);
        $('#BtnClose_DelPayment').prop('disabled', true);
        $("#Loading_DelPayment").show();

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

        form_data.append('action', 'delete'); // Add action parameter
        
        $.ajax({
            url: 'Pages/Finance/CashBank/Outflow/controllers/payment_controller.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function (response) { 
                $("#Loading_DelPayment").hide();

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
                    $("#Form_DelPayment").modal('hide'); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelPayment').prop('disabled', false);
                    $('#BtnClose_DelPayment').prop('disabled', false);

                } else {
                    $("#PesanError_DelPayment").html(response.pesan).show();
                    $("#Loading_DelPayment").hide();
                    
                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelPayment').prop('disabled', false);
                    $('#BtnClose_DelPayment').prop('disabled', false);
                }
            }
            
        });
    });

    //Post
    $('#Form_PostPayment').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_PostPayment").click(); 
    });

    $("#BtnSave_PostPayment").click(function () {

        $('#BtnSave_PostPayment').prop('disabled', true);
        $('#BtnClose_PostPayment').prop('disabled', true);
        $("#Loading_PostPayment").show();

        var form_data = new FormData();

        //default
        form_data.append('a_IdNcbHd', $("#IdNcbHd_FormPost").val());
        form_data.append('a_StatusNcbHd', $("#StatusNcbHd_Index_FormPost").val());
        form_data.append('a_CashBank_Index', $("#CashBank_Index_FormPost").val());
        form_data.append('a_IdCashBankDetail', $("#IdCashBankDetail_FormPost").val());
        form_data.append('a_TipeTransHd', $("#TipeTransHd_FormPost").val());
        
        //content
        form_data.append('a_IdNcbPayment', $("#IdNcbPayment_FormPost").val());
        
        form_data.append('a_TglBayar', $("#TglBayar_FormPost").val());
        form_data.append('a_FotoBukti', $("#FotoBukti_FormPost").val());
        form_data.append('a_IdMsVoucher', $("#IdMsVoucher_FormPost").val());
        form_data.append('a_KdCoaSumberDana', $("#KdCoaSumberDana_Index_FormPost").val());

        //new
        form_data.append('a_TotalNcbHd', $("#TotalNcbHd_FormPost").val());
        form_data.append('a_TipeSelisihKurs', $("#TypeKurs_FormPost").val());
        form_data.append('a_NilaiSelisihKurs', $("#NilaiKurs_FormPost").val());
        form_data.append('a_TipePembulatan', $("#TypePembulatan_FormPost").val());
        form_data.append('a_NilaiPembulatan', $("#NilaiPembulatan_FormPost").val());
        form_data.append('a_TotalBayar', $("#TotalBayar_FormPost").val());
        form_data.append('a_BiayaBank', $("#BiayaBank_FormPost").val());

        form_data.append('action', 'post'); // Add action parameter
        
        $.ajax({
            url: 'Pages/Finance/CashBank/Outflow/controllers/payment_controller.php',
            dataType: 'json', 
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function (response) { 
                $("#Loading_PostPayment").hide();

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
                    $("#Form_PostPayment").modal('hide'); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostPayment').prop('disabled', false);
                    $('#BtnClose_PostPayment').prop('disabled', false);
                } else {
                    $("#PesanError_PostPayment").html(response.pesan).show();
                    $("#Loading_PostPayment").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostPayment').prop('disabled', false);
                    $('#BtnClose_PostPayment').prop('disabled', false);
                }
            }
            
        });
    });

    //SETTING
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

            form_data.append('action', 'change_bank'); // Add action parameter
            
            $.ajax({
                url: 'Pages/Finance/CashBank/Outflow/controllers/setting_controller.php',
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

            form_data.append('action', 'reopen'); // Add action parameter
            
            $.ajax({
                url: 'Pages/Finance/CashBank/Outflow/controllers/setting_controller.php',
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
            
            $("#PesanError_ReopenComplete").show();

            form_data.append('action', 'void_complete'); // Add action parameter
            
            $.ajax({
                url: 'Pages/Finance/CashBank/Outflow/controllers/setting_controller.php',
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


    //VOID PAYMENT
        $('#Form_VoidPayment').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_VoidPayment").click(); 
        });

        $("#BtnSave_VoidPayment").click(function () {

            //$('#BtnSave_VoidPayment').prop('disabled', true);
            //$('#BtnClose_VoidPayment').prop('disabled', true);
            $("#Loading_VoidPayment").show();

            var form_data = new FormData();
            form_data.append('action', 'void'); // Add action parameter
            var url = "Pages/Finance/CashBank/Outflow/controllers/payment_controller.php?nocache=" + new Date();

            //default
            form_data.append('a_IdNcbHd', $("#IdNcbHd_FormVoidPayment").val());
            form_data.append('a_TipeTransHd', $("#TipeTransHd_FormVoidPayment").val());
            form_data.append('a_StatusNcbHd', $("#StatusNcbHd_FormVoidPayment").val());
            form_data.append('a_CashBank_Index', $("#CashBank_FormVoidPayment").val());
            form_data.append('a_IdCashBankDetail', $("#IdCashBankDetail_FormVoidPayment").val());
            
            //content
            form_data.append('a_IdNcbPayment', $("#IdNcbPayment_FormVoidPayment").val());
            form_data.append('a_AlasanVoid', $("#AlasanVoid_FormVoidPayment").val()); 
            form_data.append('a_IdMsVoucher', $("#IdMsVoucher_FormVoidPayment").val()); 


            if($("#CheckDulu").is(":checked"))
                    form_data.append('CheckDulu', $("#CheckDulu").val());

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
                        $("#PesanError_VoidPayment").html(response.pesan).show();
                        $("#Loading_VoidPayment").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_VoidPayment').prop('disabled', false);
                        $('#BtnClose_VoidPayment').prop('disabled', false);
                    }
                }
            });
        });





});
