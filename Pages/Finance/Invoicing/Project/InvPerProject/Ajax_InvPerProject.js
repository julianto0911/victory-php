$(document).ready(function () {

    $("#pesan-sukses").hide();

    //POSTING
        $('#Form_PostInv').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostInv").click(); 
        });

        $("#BtnSave_RejectInv").click(function () {
            var data = new FormData();

            if($("#CheckReject_FormAddInv").is(":checked"))
                data.append('CheckReject_FormAddInv', $("#CheckReject_FormAddInv").val());
            
            data.append('BtnSave_RejectInv', $("#BtnSave_RejectInv").val());
            
            data.append('IdInv_FormAddInv', $("#IdInv_FormAddInv").val());
            data.append('IdProject_FormAddInv', $("#IdProject_FormAddInv").val());
            data.append('NoReferensi_FormAddInv', $("#NoReferensi_FormAddInv").val());

            $("#Loading_PostInv").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/Invoicing/Project/InvPerProject/Save_PostInv.php',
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
                    $("#Loading_PostInv").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_PostInv").modal('hide'); 
                    } else {
                        $("#PesanError_PostInv").html(response.pesan).show();
                        $("#Loading_PostInv").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        $("#BtnSave_PostInv").click(function () {
            var data = new FormData();

            if($("#CheckPosting_FormAddInv").is(":checked"))
                data.append('CheckPosting_FormAddInv', $("#CheckPosting_FormAddInv").val());
            
            data.append('BtnSave_PostInv', $("#BtnSave_PostInv").val());
            
            data.append('IdInv_FormAddInv', $("#IdInv_FormAddInv").val());
            data.append('IdProject_FormAddInv', $("#IdProject_FormAddInv").val());
            data.append('NoReferensi_FormAddInv', $("#NoReferensi_FormAddInv").val());

            $("#Loading_PostInv").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/Invoicing/Project/InvPerProject/Save_PostInv.php',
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
                    $("#Loading_PostInv").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_PostInv").modal('hide'); 
                    } else {
                        $("#PesanError_PostInv").html(response.pesan).show();
                        $("#Loading_PostInv").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    
    //APPROVE
        $('#Form_ApproveInv').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ApproveInv").click(); 
        });

        $("#BtnSave_RejectApprove").click(function () {
            var data = new FormData();

            if($("#CheckReject_FormAddInv").is(":checked"))
                data.append('CheckReject_FormApproveInv', $("#CheckReject_FormAddInv").val());
            
            data.append('BtnSave_RejectApprove', $("#BtnSave_RejectApprove").val());
            
            data.append('IdInv_FormAddInv', $("#IdInv_FormApproveInv").val());
            data.append('IdProject_FormAddInv', $("#IdProject_FormApproveInv").val());
            data.append('NoReferensi_FormAddInv', $("#NoReferensi_FormApproveInv").val());

            $("#Loading_ApproveInv").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/Invoicing/Project/InvPerProject/Save_ApproveInv.php',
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
                    $("#Loading_ApproveInv").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveInv").modal('hide'); 
                    } else {
                        $("#PesanError_ApproveInv").html(response.pesan).show();
                        $("#Loading_ApproveInv").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
        $("#BtnSave_ApproveInv").click(function () {
            var data = new FormData();

            if($("#CheckPosting_FormAddInv").is(":checked"))
                data.append('CheckApprove_FormAddInv', $("#CheckPosting_FormAddInv").val());
            
            data.append('BtnSave_ApproveInv', $("#BtnSave_ApproveInv").val());
            
            data.append('IdInv_FormAddInv', $("#IdInv_FormApproveInv").val());
            data.append('IdProject_FormAddInv', $("#IdProject_FormApproveInv").val());
            data.append('NoReferensi_FormAddInv', $("#NoReferensi_FormApproveInv").val());

            $("#Loading_ApproveInv").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/Invoicing/Project/InvPerProject/Save_ApproveInv.php',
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
                    $("#Loading_ApproveInv").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_ApproveInv").modal('hide'); 
                    } else {
                        $("#PesanError_ApproveInv").html(response.pesan).show();
                        $("#Loading_ApproveInv").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
        
    
        
    
        
    
    




});