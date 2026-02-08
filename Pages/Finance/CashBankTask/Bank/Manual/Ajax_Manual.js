$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD DETAIL
        $('#Form_AddDetail').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddDetail").click(); 
        });

        $("#BtnSave_AddDetail").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdTrCashBankHd_FormAddDetail', $("#IdTrCashBankHd_FormAddDetail").val());

            //kontent
            data.append('IdMsCashBank_FormAddDetail', $("#IdMsCashBank_FormAddDetail").val());
            data.append('TotalDt_FormAddDetail', $("#TotalDt_FormAddDetail").val());
            data.append('NoRefDt_FormAddDetail', $("#NoRefDt_FormAddDetail").val());
            data.append('KetDt_FormAddDetail', $("#KetDt_FormAddDetail").val());
            data.append('KeluarMasuk_FormAddDetail', $("#KeluarMasuk_FormAddDetail").val());

            
            
    
            $("#Loading_AddDetail").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBankTask/Bank/Manual/Save_AddDetail.php',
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
                    $("#Loading_AddDetail").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddDetail").modal('hide'); 
                    } else {
                        $("#PesanError_AddDetail").html(response.pesan).show();
                        $("#Loading_AddDetail").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });
    
    //DELETE DETAIL
        $('#Form_DelDetail').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelDetail").click(); 
        });
    
        $("#BtnSave_DelDetail").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdTrCashBankHd_FormDelDetail', $("#IdTrCashBankHd_FormDelDetail").val());

            //kontent
            data.append('NmMsCashBank_FormDelDetail', $("#NmMsCashBank_FormDelDetail").val());
            data.append('NoRefDt_FormDelDetail', $("#NoRefDt_FormDelDetail").val());
            data.append('IdTrCashBankDt_FormDelDetail', $("#IdTrCashBankDt_FormDelDetail").val());
            data.append('KeluarMasuk_FormDelDetail', $("#KeluarMasuk_FormDelDetail").val());
            
    
            $("#Loading_DelDetail").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBankTask/Bank/Manual/Save_DelDetail.php',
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
                    $("#Loading_DelDetail").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelDetail").modal('hide'); 
                    } else {
                        $("#PesanError_DelDetail").html(response.pesan).show();
                        $("#Loading_DelDetail").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });
      

});