$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
        $('#Form_AddProject').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddProject").click(); 
        });

        $("#Btn_AddProject").click(function () {
            $("#PesanError_AddProject, #Loading_AddProject, #BtnReset_AddProject").hide();
            $("#ModalTitle_AddProject").html("Add New Project");
        });

        $("#BtnSave_AddProject").click(function () {
            var data = new FormData();
    
            data.append('NmProject', $("#NmProject").val());
            data.append('IdMsProjectType', $("#IdMsProjectType").val());
            data.append('AlmtProject', $("#AlmtProject").val());

            data.append('TglMulaiProject', $("#TglMulaiProject").val());
            data.append('TglSelesaiProject', $("#TglSelesaiProject").val());

            data.append('IdCustomer', $("#IdCustomer").val());
            data.append('DppNilaiKontrak', $("#DppNilaiKontrak").val());
        
            $("#Loading_AddProject").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectList/Save_AddProject.php',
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
                    $("#Loading_AddProject").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddProject").modal('hide'); 
                    } else {
                        $("#PesanError_AddProject").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

});