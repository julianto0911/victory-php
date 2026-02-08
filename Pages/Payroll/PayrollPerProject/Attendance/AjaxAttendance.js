$(document).ready(function () {

    $("#pesan-sukses").hide();

    //=========> ADJUSTMTN
    //Add
    $('#Form_AddAdj').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddAdj").click(); 
    });

    $("#BtnSave_AddAdj").click(function () {

        //$('#BtnSave_AddAdj').prop('disabled', true);
        //$('#BtnClose_AddAdj').prop('disabled', true);
        $("#Loading_AddAdj").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/Attendance/Adjustment/Save_AddAdj?nocache=" + new Date();

        //default
        form_data.append('a_IdProject', $("#IdProject_FormAddAdj").val());

        //comntent
        form_data.append('a_TglHariIni', $("#TglHariIni_FormAddAdj").val());
        form_data.append('a_TipeAdj', $("#TipeAdj_FormAddAdj").val());
        

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_AddAdj").hide();

                if (response.status == "sukses") { 
                    window.location.href = 'media?page=a600&'+response.pesan
                } else {
                    $("#PesanError_AddAdj").html(response.pesan).show();
                    $("#Loading_AddAdj").hide();
                }
            }
        });
    });
});