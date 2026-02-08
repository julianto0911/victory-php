$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD PROGRESS FROM TIMELINE
        $('#Form_AddWorkPerProject').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddWorkPerProject").click(); 
        });

        $("#BtnSave_AddWorkPerProject").click(function () {
            var data = new FormData();

            //default
            data.append('IdProject_FormAdd', $("#IdProject_FormAdd").val());

            //konten
            data.append('IdTrProjectDoc', $("#IdTrProjectDoc").val());
            data.append('TglAwalProgress_FormAdd', $("#TglAwalProgress_FormAdd").val());
            data.append('TglAkhirProgress_FormAdd', $("#TglAkhirProgress_FormAdd").val());
            data.append('KetPengajuanHd_FormAdd', $("#KetPengajuanHd_FormAdd").val());
            data.append('IdSchDt_FormAdd', $("#IdSchDt_FormAdd").val());
    
            $("#Loading_AddWorkPerProject").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProgress/Work/WorkPerProject/Save_AddWorkPerProject.php',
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
                    $("#Loading_AddWorkPerProject").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddWorkPerProject").modal('hide'); 
                    } else {
                        $("#PesanError_AddWorkPerProject").html(response.pesan).show();
                        $("#Loading_AddWorkPerProject").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //ADD PENGAJUAN OWNDER
        $('#Form_AddPengajuanOwner').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddPengajuanOwner").click(); 
        });
    
        $("#BtnSave_AddPengajuanOwner").click(function () {
            var data = new FormData();

            //default
            data.append('IdProject_FormAddPengajuanOwner', $("#IdProject_FormAddPengajuanOwner").val());

            //konten
            data.append('TotalBobotBq_FormAddPengajuanOwner', $("#TotalBobotBq_FormAddPengajuanOwner").val());

            data.append('JumlahDataProgressIntern_FormAddPengajuanOwner', $("#JumlahDataProgressIntern_FormAddPengajuanOwner").val());
            var JumlahDataAjax = $("#JumlahDataProgressIntern_FormAddPengajuanOwner").val();

            for(i=1; i<=JumlahDataAjax; i++){
                
                if ($("#IdTrPengajuanHd_FormAddPengajuanOwner-" + i).is(":checked"))
                data.append('IdTrPengajuanHd_FormAddPengajuanOwner' + i, $("#IdTrPengajuanHd_FormAddPengajuanOwner-" + i).val());
            }
            
    
            $("#Loading_AddPengajuanOwner").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectProgress/Work/WorkPerProject/PengajuanKeOwner/Save_AddPengajuanOwner.php',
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
                    $("#Loading_AddPengajuanOwner").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddPengajuanOwner").modal('hide'); 
                    } else {
                        $("#PesanError_AddPengajuanOwner").html(response.pesan).show();
                        $("#Loading_AddPengajuanOwner").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });





});