$(document).ready(function () {

    $("#pesan-sukses").hide();

    $("#BtnSave_RubahPersen").click(function () {
        var data = new FormData();

        //default
        data.append('IdProject_FormRubah', $("#IdProject_FormRubah").val());
        data.append('IdProjectBqHd_FormRubah', $("#IdProjectBqHd_FormRubah").val());
        data.append('IdSetupHd_FormRubah', $("#IdSetupHd_FormRubah").val()); //tabwindow
        data.append('IdTrPengajuanHd_FormRubah', $("#IdTrPengajuanHd_FormRubah").val());

        //konten
        data.append('IdSetupDt_FormRubah', $("#IdSetupDt_FormRubah").val());
        data.append('PersenBobotTerakhir_FormRubah', $("#PersenBobotTerakhir_FormRubah").val());
        data.append('NmSetupDt_FormRubah', $("#NmSetupDt_FormRubah").val());
        data.append('PersenBobotTerakhir_Start_FormRubah', $("#PersenBobotTerakhir_Start_FormRubah").val());
        data.append('BobotSetupDt_FormRubah', $("#BobotSetupDt_FormRubah").val());
        
        

        $("#Loading_RubahPersen").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectProgress/Work/WorkPerProject/Pengajuan/SetupPengajuan/Save_RubahBobotPengajuan.php',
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
                $("#Loading_RubahPersen").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_RubahPersen").modal('hide'); 
                } else {
                    $("#PesanError_RubahPersen").html(response.pesan).show();
                    $("#Loading_RubahPersen").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                alert(xhr.responseText); // munculkan alert
            }
        });
    });

    
});

