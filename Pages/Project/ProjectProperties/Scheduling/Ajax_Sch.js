$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
        $('#Form_AddSch').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddSch").click(); 
        });

        $("#Btn_AddSch").click(function () {
            $("#PesanError_AddSch, #Loading_AddSch, #BtnReset_AddSch").hide();
            $("#ModalTitle_AddSch").html("Add New Project Schedule");
        });
    
        $("#BtnSave_AddSch").click(function () {
            var data = new FormData();
    
            data.append('IdProject', $("#IdProject").val());
            data.append('KetProjectSchHd', $("#KetProjectSchHd").val());
    
            $("#Loading_AddSch").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/Scheduling/Save_AddSch.php',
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
                    $("#Loading_AddSch").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddSch").modal('hide'); 
                    } else {
                        $("#PesanError_AddSch").html(response.pesan).show();
                        $("#Loading_AddSch").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //DELETE HEADER
        $('#Form_DelSchHd').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelSchHd").click(); 
        });
    
        $("#BtnSave_DelSchHd").click(function () {
            var data = new FormData();

            if($("#CheckDulu_DelSchHd").is(":checked"))
                data.append('CheckDulu_DelSchHd', $("#CheckDulu_DelSchHd").val());
    
            data.append('IdProject_FormDelSchHd', $("#IdProject_FormDelSchHd").val());
            data.append('IdSchHd_FormDelSchHd', $("#IdSchHd_FormDelSchHd").val());
            data.append('NmProject_FormDelSchHd', $("#NmProject_FormDelSchHd").val());
    
            $("#Loading_DelSchHd").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProperties/Scheduling/Save_DelSchHd.php',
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
                    $("#Loading_DelSchHd").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelSchHd").modal('hide'); 
                    } else {
                        $("#PesanError_DelSchHd").html(response.pesan).show();
                        $("#Loading_DelSchHd").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

    
    
    

});