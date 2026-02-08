$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
        $('#Form_AddRapDetail').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddRapDetail").click(); 
        });
    
        $("#Btn_AddRapDetail").click(function () {
            $("#PesanError_AddRapDetail, #Loading_AddRapDetail, #BtnReset_AddRapDetail").hide();
            $("#ModalTitle_AddRapDetail").html("Add New Data");
        });
    
        $("#BtnSave_AddRapDetail").click(function () {
            var data = new FormData();
            
            data.append('KdMsCoaProjectDt', $("#KdMsCoaProjectDt").val());
            data.append('NmRapDetail', $("#NmRapDetail").val());
            data.append('IdMsItemSat', $("#IdMsItemSat").val());
            data.append('VolRapDetail', $("#VolRapDetail").val());
            data.append('HargaSatuanRapDetail', $("#HargaSatuanRapDetail").val());
            data.append('SubtotalRapDetail', $("#SubtotalRapDetail").val());
            data.append('KetRapDetail', $("#KetRapDetail").val());

            data.append('IdTrRapHd', $("#IdTrRapHd_IndexView").val());
            
            
    
            $("#Loading_AddRapDetail").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapList/RapDetail/Save_AddRapDetail.php',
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
                    $("#Loading_AddRapDetail").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddRapDetail").modal('hide'); 
                    } else {
                        $("#PesanError_AddRapDetail").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });
    
    //DELETE
        $('#Form_DeleteRapDet').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DeleteRapDet").click(); 
        });
    
        $("#BtnSave_DeleteRapDet").click(function () {
            var data = new FormData();

            if($("#CheckDulu_Delete").is(":checked"))
		    data.append('CheckDulu_Delete', $("#CheckDulu_Delete").val());

            data.append('KdMsCoaProjectDt_gabung_Form', $("#KdMsCoaProjectDt_gabung_Form").val());
            data.append('NmRapDetailForm', $("#NmRapDetailForm").val());

            data.append('IdTrRapDtForm', $("#IdTrRapDtForm").val());
            data.append('IdTrRapHd', $("#IdTrRapHd_IndexView").val());

            data.append('KdMsCoaProjectDtForm', $("#KdMsCoaProjectDtForm").val());
            
            $("#Loading_DeleteRapDet").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapList/RapDetail/Save_DeleteRapDetail.php',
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
                    $("#Loading_DeleteRapDet").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DeleteRapDet").modal('hide'); 
                    } else {
                        $("#PesanError_DeleteRapDet").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });
    
    //DETAIL
        $('#Form_InfoRapDet').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_InfoRapDet").click(); 
        });
    
    //SELESAI 
        $('#Form_RapSelesaiInput').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_RapSelesaiInput").click(); 
        });
    
        
    
        $("#BtnSave_RapSelesaiInput").click(function () {
            var data = new FormData();

            if($("#CheckDulu_Selesai").is(":checked"))
                data.append('CheckDulu_Selesai', $("#CheckDulu_Selesai").val());
            
            data.append('IdTrRapHd', $("#IdTrRapHd_selesai_form").val());
            data.append('IdProject_Posting_Form', $("#IdProject_Posting_Form").val());
            data.append('NmProject_selesai_form', $("#NmProject_selesai_form").val());
            data.append('IdProject_Posting_Form', $("#IdProject_IndexView2").val());

                 
            $("#Loading_RapSelesaiInput").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapList/RapDetail/Save_SelesaikanRapDetail.php',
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
                    $("#Loading_RapSelesaiInput").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_RapSelesaiInput").modal('hide'); 
                    } else {
                        $("#PesanError_RapSelesaiInput").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });
    
    
        
        

});