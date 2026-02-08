$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
        $('#Form_AddBq').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddBq").click(); 
        });
    
        $("#Btn_AddBq").click(function () {
            $("#PesanError_AddBq, #Loading_AddBq, #BtnReset_AddBq").hide();
            $("#ModalTitle_AddBq").html("Add New Bill Of Quantity");
        });
    
        $("#BtnSave_AddBq").click(function () {
            var data = new FormData();
                
            data.append('IdProject', $("#IdProject").val());
            data.append('KetProjectBqHd', $("#KetProjectBqHd").val());
    
            $("#Loading_AddBq").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/Save_AddBq.php',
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
                    $("#Loading_AddBq").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddBq").modal('hide'); 
                    } else {
                        $("#PesanError_AddBq").html(response.pesan).show();
                        $("#Loading_AddBq").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });
    
    //edit
        $('#Form_EditBq').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditBq").click(); 
        });

        $("#BtnSave_EditBq").click(function () {
            var data = new FormData();
                
            data.append('IdProjectBqHd_FormEdit', $("#IdProjectBqHd_FormEdit").val());
            data.append('IdProject_FormEdit', $("#IdProject_FormEdit").val());
            data.append('KetProjectBqHd_FormEdit', $("#KetProjectBqHd_FormEdit").val());
    
            $("#Loading_EditBq").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/Save_EditBq.php',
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
                    $("#Loading_EditBq").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_EditBq").modal('hide'); 
                    } else {
                        $("#PesanError_EditBq").html(response.pesan).show();
                        $("#Loading_EditBq").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });
    
    //del
        $('#Form_DelBq').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelBq").click(); 
        });
    
        $("#BtnSave_DelBq").click(function () {
            var data = new FormData();

            if($("#CheckDulu_FormDel").is(":checked"))
            data.append('CheckDulu_FormDel', $("#CheckDulu_FormDel").val());
                
            data.append('IdProjectBqHd_FormDel', $("#IdProjectBqHd_FormDel").val());
            data.append('IdProject_FormDel', $("#IdProject_FormDel").val());
    
            $("#Loading_DelBq").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/ProjectBillOfQuantity/Save_DelBq.php',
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
                    $("#Loading_DelBq").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelBq").modal('hide'); 
                    } else {
                        $("#PesanError_DelBq").html(response.pesan).show();
                        $("#Loading_DelBq").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });
    

        
        
    
    




});