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
        data.append('NmSetupDt_FormRubah', $("#NmSetupDt_FormRubah").val());

        data.append('BobotBq_FormRubah', $("#BobotSetupDt_FormRubah").val());

        data.append('PersenStart_FormRubah', $("#PersenStart_FormRubah").val());
        data.append('PersenEnd_FormRubah', $("#PersenEnd_FormRubah").val());
        

        $("#Loading_RubahPersen").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectProgress/Work/WorkPerProject/Realisasi/SetupRealisasi/Save_RubahBobotPengajuan.php',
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

