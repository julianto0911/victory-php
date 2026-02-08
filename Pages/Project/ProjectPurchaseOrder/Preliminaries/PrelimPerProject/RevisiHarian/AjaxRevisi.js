$(document).ready(function () {

    $("#pesan-sukses").hide();

    //Upload ganti foto
    $('#Form_GantiFoto').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_GantiFoto").click(); 
    });

    $("#BtnSave_GantiFoto").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProject', $("#IdProject_FormSubmitKalender").val());
        data.append('a_IdTaskHdInduk', $("#IdTaskHdInduk_FormSubmitKalender").val());
        data.append('a_IdPrelim1Lama', $("#IdPrelim1Lama_FormSubmitKalender").val());

        data.append('a_FotoPrelim1New', $("#FotoPrelim1New_FormGantiFoto")[0].files[0]);

        //content
        data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormSubmitKalender").val());
        data.append('a_NmPenerima', $("#NmPenerima_FormSubmitKalender").val());

        $("#Loading_GantiFoto").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/RevisiHarian/Save_GantiFoto.php',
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
                $("#Loading_GantiFoto").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_GantiFoto").modal('hide'); 
                } else {
                    $("#PesanError_GantiFoto").html(response.pesan).show();
                    $("#Loading_GantiFoto").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

    //add new detail
    $('#Form_AddNewDetail').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddNewDetail").click(); 
    });

    $("#BtnSave_AddNewDetail").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProject', $("#IdProject_FormAddNewDetail").val());
        data.append('a_IdTaskHdInduk', $("#IdTaskHdInduk_FormAddNewDetail").val());
        data.append('a_IdPrelim1Lama', $("#IdPrelim1Lama_FormAddNewDetail").val());

        //content
        data.append('a_NilaiDpp', $("#NilaiDpp_FormAddNewDetail").val());
        data.append('a_IdPph', $("#IdPph_FormAddNewDetail").val());
        data.append('a_IdPpn', $("#IdPpn_FormAddNewDetail").val());
        data.append('a_IdMsPrelim', $("#IdMsPrelim_FormAddNewDetail").val());
        data.append('a_IdPrelim1Pgt', $("#IdPrelim1_Pgt_FormAddNewDetail").val());
        data.append('a_KetPrelimReq', $("#KetPrelimReq_FormAddNewDetail").val());
        

        $("#Loading_AddNewDetail").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/RevisiHarian/Save_AddNewDetail.php',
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
                $("#Loading_AddNewDetail").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_AddNewDetail").modal('hide'); 
                } else {
                    $("#PesanError_AddNewDetail").html(response.pesan).show();
                    $("#Loading_AddNewDetail").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

    //delete new detail
    $('#Form_DelNewDetail').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelNewDetail").click(); 
    });

    $("#BtnSave_DelNewDetail").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProject', $("#IdProject_FormDelNewDetail").val());
        data.append('a_IdTaskHdInduk', $("#IdTaskHdInduk_FormDelNewDetail").val());
        data.append('a_IdPrelim1Lama', $("#IdPrelim1Lama_FormDelNewDetail").val());

        //content
        data.append('a_IdPrelimReqDtPgt', $("#IdPrelimReqDtPgt_FormDelNewDetail").val());
        data.append('a_IdMsPrelim_Pgt', $("#IdMsPrelim_Pgt_FormDelNewDetail").val());
        data.append('a_NmMsPrelim_Pgt', $("#NmMsPrelim_Pgt_FormDelNewDetail").val());  
        data.append('a_IdPrelim1_Pgt1', $("#IdPrelim1_Pgt1_FormDelNewDetail").val());  
        
        

        $("#Loading_DelNewDetail").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/RevisiHarian/Save_DelNewDetail.php',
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
                $("#Loading_DelNewDetail").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_DelNewDetail").modal('hide'); 
                } else {
                    $("#PesanError_DelNewDetail").html(response.pesan).show();
                    $("#Loading_DelNewDetail").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });
    

});