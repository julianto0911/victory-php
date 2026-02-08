$(document).ready(function () {

    $("#pesan-sukses").hide();

    //POSTING
        $('#Form_PostBank').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostBank").click(); 
        });

        $("#BtnSave_RejectBank").click(function () {
            var data = new FormData();

            data.append('BtnSave_RejectBank', $("#BtnSave_RejectBank").val());

            if($("#CheckDulu_Reject").is(":checked"))
                data.append('CheckDulu_Reject', $("#CheckDulu_Reject").val());
            
            if($("#CheckDulu_Posting").is(":checked"))
                data.append('CheckDulu_Posting', $("#CheckDulu_Posting").val());
            
            //default
            data.append('IdMsBank_FormPostBank', $("#IdMsBank_FormPostBank").val());
            data.append('TypeCashBank_FormPostBank', $("#TypeCashBank_FormPostBank").val());
            
            //konten
            data.append('IdTrCashBankHd_FormPostBank', $("#IdTrCashBankHd_FormPostBank").val());
            data.append('IdReferensi_FormPostBank', $("#IdReferensi_FormPostBank").val());
            data.append('IdProject_FormPostBank', $("#IdProject_FormPostBank").val());
            data.append('TypeTransaksi_FormPostBank', $("#TypeTransaksi_FormPostBank").val());
            data.append('IdLawanTransaksi_FormPostBank', $("#IdLawanTransaksi_FormPostBank").val());
            
            $("#Loading_PostBank").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBankTask/Bank/Save_PostingBank.php',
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
                    $("#Loading_PostBank").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_PostBank").modal('hide'); 
                    } else {
                        $("#PesanError_PostBank").html(response.pesan).show();
                        $("#Loading_PostBank").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });

        $("#BtnSave_PostBank").click(function () {
            var data = new FormData();

            data.append('BtnSave_PostBank', $("#BtnSave_PostBank").val());

            if($("#CheckDulu_Reject").is(":checked"))
                data.append('CheckDulu_Reject', $("#CheckDulu_Reject").val());
            
            if($("#CheckDulu_Posting").is(":checked"))
                data.append('CheckDulu_Posting', $("#CheckDulu_Posting").val());
            
            //default
            data.append('IdMsBank_FormPostBank', $("#IdMsBank_FormPostBank").val());
            data.append('TypeCashBank_FormPostBank', $("#TypeCashBank_FormPostBank").val());

            //konten
            data.append('IdTrCashBankHd_FormPostBank', $("#IdTrCashBankHd_FormPostBank").val());
            data.append('IdReferensi_FormPostBank', $("#IdReferensi_FormPostBank").val());
            data.append('IdProject_FormPostBank', $("#IdProject_FormPostBank").val());
            data.append('TypeTransaksi_FormPostBank', $("#TypeTransaksi_FormPostBank").val());
            data.append('IdLawanTransaksi_FormPostBank', $("#IdLawanTransaksi_FormPostBank").val());
            

            $("#Loading_PostBank").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBankTask/Bank/Save_PostingBank.php',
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
                    $("#Loading_PostBank").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_PostBank").modal('hide'); 
                    } else {
                        $("#PesanError_PostBank").html(response.pesan).show();
                        $("#Loading_PostBank").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });
    
    //APPROVE
        $('#Form_ApproveBank').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ApproveBank").click(); 
        });
    
        $("#BtnSave_RejectBank_Approve").click(function () {
            var data = new FormData();

            data.append('BtnSave_RejectBank_Approve', $("#BtnSave_RejectBank_Approve").val());

            if($("#CheckDulu_Reject_Approve").is(":checked"))
                data.append('CheckDulu_Reject_Approve', $("#CheckDulu_Reject_Approve").val());
            
            if($("#CheckDulu_Approve").is(":checked"))
                data.append('CheckDulu_Approve', $("#CheckDulu_Approve").val());
            
            //default
            data.append('IdMsBank_FormApproveBank', $("#IdMsBank_FormApproveBank").val());
            data.append('TypeCashBank_FormApproveBank', $("#TypeCashBank_FormApproveBank").val());
            
            //konten
            data.append('IdTrCashBankHd_FormApproveBank', $("#IdTrCashBankHd_FormApproveBank").val());
            data.append('IdReferensi_FormApproveBank', $("#IdReferensi_FormApproveBank").val());
            data.append('IdProject_FormApproveBank', $("#IdProject_FormApproveBank").val());
            data.append('TypeTransaksi_FormApproveBank', $("#TypeTransaksi_FormApproveBank").val());
            data.append('IdLawanTransaksi_FormApproveBank', $("#IdLawanTransaksi_FormApproveBank").val());
            

            $("#Loading_ApproveBank").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBankTask/Bank/Save_ApproveBank.php',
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
                    $("#Loading_ApproveBank").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveBank").modal('hide'); 
                    } else {
                        $("#PesanError_ApproveBank").html(response.pesan).show();
                        $("#Loading_ApproveBank").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });
    
        $("#BtnSave_ApproveBank").click(function () {
            var data = new FormData();

            data.append('BtnSave_ApproveBank', $("#BtnSave_ApproveBank").val());

            if($("#CheckDulu_Reject_Approve").is(":checked"))
                data.append('CheckDulu_Reject_Approve', $("#CheckDulu_Reject_Approve").val());
            
            if($("#CheckDulu_Approve").is(":checked"))
                data.append('CheckDulu_Approve', $("#CheckDulu_Approve").val());
            
            //default 
            data.append('IdMsBank_FormApproveBank', $("#IdMsBank_FormApproveBank").val());
            data.append('TypeCashBank_FormApproveBank', $("#TypeCashBank_FormApproveBank").val());
            
            //konten
            data.append('IdTrCashBankHd_FormApproveBank', $("#IdTrCashBankHd_FormApproveBank").val());
            data.append('IdReferensi_FormApproveBank', $("#IdReferensi_FormApproveBank").val());
            data.append('IdProject_FormApproveBank', $("#IdProject_FormApproveBank").val());
            data.append('TypeTransaksi_FormApproveBank', $("#TypeTransaksi_FormApproveBank").val());
            data.append('IdLawanTransaksi_FormApproveBank', $("#IdLawanTransaksi_FormApproveBank").val());
            data.append('KeluarMasuk_FormApproveBank', $("#KeluarMasuk_FormApproveBank").val());
            data.append('KdCoaDetail_Header_FormApproveBank', $("#KdCoaDetail_Header_FormApproveBank").val());
            data.append('TotalCashBank_FormApproveBank', $("#TotalCashBank_FormApproveBank").val());
            data.append('TglCashBankAsli_FormApproveBank', $("#TglCashBankAsli_FormApproveBank").val());
            data.append('KetHd_FormApproveBank', $("#KetHd_FormApproveBank").val());
            
            $("#Loading_ApproveBank").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBankTask/Bank/Save_ApproveBank.php',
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
                    $("#Loading_ApproveBank").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveBank").modal('hide'); 
                    } else {
                        $("#PesanError_ApproveBank").html(response.pesan).show();
                        $("#Loading_ApproveBank").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });

});