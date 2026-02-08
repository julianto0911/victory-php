$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD 
        $('#Form_AddKonversi').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddKonversi").click(); 
        });

        $("#Btn_AddKonversi").click(function () {
            $("#PesanError_AddKonversi, #Loading_AddKonversi, #BtnReset_AddKonversi, #DetailRap_div").hide();
            $("#ModalTitle_AddKonversi").html("Pengajuan Konversi RAP");
        });

        $("#BtnSave_AddKonversi").click(function () {
            var data = new FormData();
    
            data.append('IdProject_FormAdd', $("#IdProject_FormAdd").val());
            data.append('IdTrRapHd_FormAdd', $("#IdTrRapHd_FormAdd").val());

            data.append('KdMsCoaProjectHd_Asal_FormAdd', $("#KdMsCoaProjectHd_FormAdd").val());
            data.append('KdMsCoaProjectHd_Tujuan_FormAdd', $("#KdMsCoaProjectHd_Tujuan_FormAdd").val());

            data.append('KdMsCoaProjectDt_Asal_FormAdd', $("#KdMsCoaProjectDt_FormAdd").val());
            data.append('KdMsCoaProjectDt_Tujuan_FormAdd', $("#KdMsCoaProjectDt_Tujuan_FormAdd").val());

            data.append('Available_Asal', $("#Available_Asal").val());
            data.append('Available_Tujuan', $("#Available_Tujuan").val());

            data.append('NilaiKonversi_Asal', $("#NilaiKonversi_Asal").val());
            data.append('NilaiKonversi_Tujuan', $("#NilaiKonversi_Tujuan").val());

            data.append('KetKonversi_FormAdd', $("#KetKonversi_FormAdd").val());
            
            $("#Loading_AddKonversi").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapKonversi/Save_AddKonversi.php',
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
                    $("#Loading_AddKonversi").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddKonversi").modal('hide'); 
                    } else {
                        $("#PesanError_AddKonversi").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //POSTING
        $('#Form_PostKonversi').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostKonversi").click(); 
        });
    
        $("#BtnSave_PostKonversi").click(function () {
            var data = new FormData();
    
            data.append('IdProject_FormPost', $("#IdProject_FormPost").val());
            data.append('IdKonversi_FormPost', $("#IdKonversi_FormPost").val());
            data.append('IdTrRapHd_FormPost', $("#IdTrRapHd_FormPost").val());

            data.append('KdMsCoaProjectDt_Asal_FormPost', $("#KdMsCoaProjectDt_Asal_FormPost").val());
            data.append('KdMsCoaProjectDt_Tujuan_FormPost', $("#KdMsCoaProjectDt_Tujuan_FormPost").val());

            

            if($("#CheckDulu_FormPost").is(":checked"))
            data.append('CheckDulu_FormPost', $("#CheckDulu_FormPost").val());
            
            $("#Loading_PostKonversi").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapKonversi/Save_PostKonversi.php',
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
                    $("#Loading_PostKonversi").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_PostKonversi").modal('hide'); 
                    } else {
                        $("#PesanError_PostKonversi").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //APPROVE
        $('#Form_ApproveKonversi').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ApproveKonversi").click(); 
        });
    
        $("#BtnSave_ApproveKonversi").click(function () {
            var data = new FormData();
    
            data.append('IdProject_FormPost', $("#IdProject_FormApprove").val());
            data.append('IdKonversi_FormPost', $("#IdKonversi_FormApprove").val());
            data.append('IdTrRapHd_FormPost', $("#IdTrRapHd_FormApprove").val());
            data.append('NilaiKonversi_FormApprove', $("#NilaiKonversi_FormApprove").val());

            

            data.append('KdMsCoaProjectDt_Asal_FormPost', $("#KdMsCoaProjectDt_Asal_FormPost").val());
            data.append('KdMsCoaProjectDt_Tujuan_FormPost', $("#KdMsCoaProjectDt_Tujuan_FormPost").val());

            

            if($("#CheckDulu_FormPost").is(":checked"))
            data.append('CheckDulu_FormPost', $("#CheckDulu_FormPost").val());
            
            $("#Loading_ApproveKonversi").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapKonversi/Save_ApproveKonversi.php',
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
                    $("#Loading_ApproveKonversi").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveKonversi").modal('hide'); 
                    } else {
                        $("#PesanError_ApproveKonversi").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //DELETE
        $('#Form_DelKonversi').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelKonversi").click(); 
        });
    
        $("#BtnSave_DelKonversi").click(function () {
            var data = new FormData();
    
            data.append('IdProject_FormPost', $("#IdProject_FormDel").val());
            data.append('IdKonversi_FormPost', $("#IdKonversi_FormDel").val());
            data.append('IdTrRapHd_FormPost', $("#IdTrRapHd_FormDel").val());
            data.append('NilaiKonversi_FormApprove', $("#NilaiKonversi_FormDel").val());

            

            data.append('KdMsCoaProjectDt_Asal_FormPost', $("#KdMsCoaProjectDt_Asal_FormDel").val());
            data.append('KdMsCoaProjectDt_Tujuan_FormPost', $("#KdMsCoaProjectDt_Tujuan_FormDel").val());

            

            if($("#CheckDulu_FormPost").is(":checked"))
            data.append('CheckDulu_FormPost', $("#CheckDulu_FormPost").val());
            
            $("#Loading_DelKonversi").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapKonversi/Save_DelKonversi.php',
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
                    $("#Loading_DelKonversi").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelKonversi").modal('hide'); 
                    } else {
                        $("#PesanError_DelKonversi").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    



});