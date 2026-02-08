$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
        $('#Form_AddRapList').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddRapList").click(); 
        });

        $("#Btn_AddRapList").click(function () {
            $("#PesanError_AddRapList, #Loading_AddRapList, #BtnReset_AddRapList").hide();
            $("#ModalTitle_AddRapList").html("Add New RAP");
        });

        $("#BtnSave_AddRapList").click(function () {
            var data = new FormData();
            
            data.append('IdProject', $("#IdProject").val());
            data.append('KetTrRapHd', $("#KetTrRapHd").val());

            $("#Loading_AddRapList").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapList/Save_RapList.php',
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
                    $("#Loading_AddRapList").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddRapList").modal('hide'); 
                    } else {
                        $("#PesanError_AddRapList").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });
    
    //POSTING
        $('#Form_PostingRapList').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostingRapList").click(); 
        });
    
        $("#BtnSave_PostingRapList").click(function () {
            var data = new FormData();
            
            if($("#CheckDuluPosting").is(":checked"))
                data.append('CheckDuluPosting', $("#CheckDuluPosting").val());
            
            data.append('IdTrRapHd_PostingForm', $("#IdTrRapHd_PostingForm").val());
            data.append('NmProjectView_PostingForm', $("#NmProjectView_PostingForm").val());
            data.append('IdProjectView_PostingForm', $("#IdProjectView_PostingForm").val());
            

            $("#Loading_PostingRapList").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapList/Save_PostingRapList.php',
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
                    $("#Loading_PostingRapList").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_PostingRapList").modal('hide'); 
                    } else {
                        $("#PesanError_PostingRapList").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });

    //APPROVED
        $('#Form_ApprRapList').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AppRapList").click(); 
        });

        $("#BtnSave_ApprRapList").click(function () {
            var data = new FormData();
            
            if($("#CheckDuluAppForm").is(":checked"))
                data.append('CheckDuluAppForm', $("#CheckDuluAppForm").val());
            
            data.append('IdTrRapHd_AppForm', $("#IdTrRapHd_AppForm").val());
            data.append('NmProjectView_AppForm', $("#NmProjectView_AppForm").val());
            data.append('IdProjectView_AppForm', $("#IdProjectView_AppForm").val());
            

            $("#Loading_AppRapList").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectRap/RapList/Save_ApproveRapList.php',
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
                    $("#Loading_AppRapList").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_ApprRapList").modal('hide'); 
                    } else {
                        $("#PesanError_AppRapList").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });









});