$(document).ready(function () {

    $("#pesan-sukses").hide();

    //VOUCHER
        //add new voucher
            $('#Form_AddVoucher').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddVoucher").click(); 
            });

            $("#Btn_AddVoucher").click(function () {
                $("#PesanError_AddVoucher, #Loading_AddVoucher, #BtnReset_AddVoucher, #VoucherDetail").hide();
                $("#ModalTitle_AddVoucher").html("Create New Voucher");
                $('#Form_AddVoucher').modal({backdrop: 'static', keyboard: false});
            });
    
            $("#BtnSave_AddVoucher").click(function () {
                var data = new FormData();
                
                data.append('IdSupplier_FormAdd', $("#IdSupplier_FormAdd").val());
                data.append('DueDateVoucherHd_FormAdd', $("#DueDateVoucherHd_FormAdd").val());
                
                data.append('TypePayee', $("#TypePayee").val());
                
                data.append('JumlahAllData', $("#JumlahAllData").val());
                var JumlahDataAjax = $("#JumlahAllData").val();

                for(i=1; i<=JumlahDataAjax; i++){
                    if($("#IdFinInvTag_FormAdd-" + i).is(":checked"))
                        data.append('IdFinInvTag_FormAdd' + i, $("#IdFinInvTag_FormAdd-" + i).val());
                        data.append('IdTaskTag_FormAdd' + i, $("#IdTaskTag_FormAdd-" + i).val());
                        data.append('IdTransaksiTag_FormAdd' + i, $("#IdTransaksiTag_FormAdd-" + i).val());
                        data.append('TotalInvTag_FormAdd' + i, $("#TotalInvTag_FormAdd-" + i).val());
                        data.append('IdProjectTag_FormAdd' + i, $("#IdProjectTag_FormAdd-" + i).val());
                }
        
                $("#Loading_AddVoucher").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/VendorBill/Voucher/Save_Voucher.php',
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
                        $("#Loading_AddVoucher").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_AddVoucher").modal('hide'); 
                        } else {
                            $("#PesanError_AddVoucher").html(response.pesan).show();
                            $("#Loading_AddVoucher").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        //delete vouceher
            $('#Form_DelPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelPay").click(); 
            });

            $("#BtnSave_DelPay").click(function () {
                var data = new FormData();
                
                data.append('a_NmSupplier', $("#NmSupplier_FormDelPay").val());
                data.append('a_NoVoucher', $("#InvNo_FormDelPay").val());
                
                      
                $("#Loading_DelPay").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/VendorBill/TodayDeadline/Save_DelPay.php',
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
                        $("#Loading_DelPay").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_DelPay").modal('hide'); 
                        } else {
                            $("#PesanError_DelPay").html(response.pesan).show();
                            $("#Loading_DelPay").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

           

    
    
    //TODAY DEADLINE
        //Pay Now
            $('#Form_AddPay').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddPay").click(); 
            });
    
            $("#BtnSave_AddPay").click(function () {
                var data = new FormData();
                
                data.append('IdPayee_FormAddPay', $("#IdPayee_FormAddPay").val());
                data.append('NoId_FormAddPay', $("#NoId_FormAddPay").val());
                data.append('TypeVb_FormAddPay', $("#TypeVb_FormAddPay").val());
                data.append('CashBank_FormSps', $("#CashBank_FormSps").val());
                data.append('TglBayar_FormAddPay', $("#TglBayar_FormAddPay").val());
                data.append('TotalInv_FormAddPay', $("#TotalInv_FormAddPay").val());
                data.append('InvNo_FormAddPay', $("#InvNo_FormAddPay").val());
                data.append('NmSupplier_FormAddPay', $("#NmSupplier_FormAddPay").val());
                data.append('SchDate_FormAddPay', $("#SchDate_FormAddPay").val());
                

                data.append('IdMasukDana_FormSps', $("#IdMasukDana_FormSps").val());
                data.append('NoRefCashBank_FormSps', $("#NoRefCashBank_FormSps").val());
                data.append('BiayaBank_FormSps', $("#BiayaBank_FormSps").val());

                data.append('TypeVoucher_FormAddPay', $("#TypeVoucher_FormAddPay").val());
                      
                $("#Loading_AddPay").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/VendorBill/TodayDeadline/Save_AddPay.php',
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
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_AddPay").modal('hide'); 
                        } else {
                            $("#PesanError_AddPay").html(response.pesan).show();
                            $("#Loading_AddPay").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });

        

    //VENDOR BILL LIST
        //edit
            $('#Form_EditVbList').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_EditVbList").click(); 
            });

            $("#BtnSave_EditVbList").click(function () {
                var data = new FormData();
                
                data.append('IdFinInvTag_FormEditVbList', $("#IdFinInvTag_FormEditVbList").val());
                data.append('NmSupplier_FormEditVbList', $("#NmSupplier_FormEditVbList").val());

                data.append('InvNo_FormEditVbList', $("#InvNo_FormEditVbList").val());
                data.append('InvDate_FormEditVbList', $("#InvDate_FormEditVbList").val());
                data.append('InvDueDate_FormEditVbList', $("#InvDueDate_FormEditVbList").val());
                data.append('PaySchDate_FormEditVbList', $("#PaySchDate_FormEditVbList").val());
                
                $("#Loading_EditVbList").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/VendorBill/VendorBillList/Save_EditVbList.php',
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
                        $("#Loading_EditVbList").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_EditVbList").modal('hide'); 
                        } else {
                            $("#PesanError_EditVbList").html(response.pesan).show();
                            $("#Loading_EditVbList").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText); 
                    }
                });
            });


            
    
    









    

});