$(document).ready(function () {

    $("#pesan-sukses").hide();

    //======> FORCE MAJUERE
    //add force majure
    $('#Form_AddHujan').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddHujan").click(); 
    });

    $("#BtnSave_AddHujan").click(function () {

        $('#BtnSave_AddHujan').prop('disabled', true);
        $('#BtnClose_AddHujan').prop('disabled', true);
        $("#Loading_AddHujan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/Adjustment/AdjustmentDetail/Hujan/Save_AddHujan?nocache=" + new Date();

        //default
        form_data.append('a_IdHd', $("#IdHd_FormAddHujan").val());
        form_data.append('a_IdProject', $("#IdProject_FormAddHujan").val());

        //content
        form_data.append('a_NmProject', $("#NmProject_FormAddHujan").val());
        form_data.append('a_StartEven', $("#StartEven_FormAddSlot").val());
        form_data.append('a_EndEven', $("#EndEven_FormAddSlot").val());
        form_data.append('a_KetEven', $("#KetEven_FormAddHujan").val());
        form_data.append('a_TipePayrollAdj', $("#TipePayrollAdj_FormAddHujan").val());
        form_data.append('a_TglPayrollAdj', $("#TglPayrollAdj_FormAddHujan").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddHujan").hide();

                if (response.status == "sukses") { 

                    Swal.fire({
                        position: "top-end",
                        icon: 'success',
                        title: 'Success',
                        timer: 3000, 
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        color: "#ffffff",
                        html: `<b>${response.pesan}</b>`,
                        customClass: {
                            popup: 'swal2-custom-popup' 
                        }
                    });

                    $("#view").html(response.html);
                    $("#Form_AddHujan").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddHujan').prop('disabled', false);
                    $('#BtnClose_AddHujan').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddHujan").html(response.pesan).show();
                    $("#Loading_AddHujan").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddHujan').prop('disabled', false);
                    $('#BtnClose_AddHujan').prop('disabled', false);
                }
            }
        });
    });

    //edit force majure
    $('#Form_EditHujan').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditHujan").click(); 
    });

    $("#BtnSave_EditHujan").click(function () {

        $('#BtnSave_EditHujan').prop('disabled', true);
        $('#BtnClose_EditHujan').prop('disabled', true);
        $("#Loading_EditHujan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/Adjustment/AdjustmentDetail/Hujan/Save_EditHujan?nocache=" + new Date();

        //default
        form_data.append('a_IdHd', $("#IdHd_FormEditHujan").val());
        form_data.append('a_IdProject', $("#IdProject_FormEditHujan").val());

        //content
        form_data.append('a_IdEvenDt', $("#IdEvenDt_FormEditHujan").val());
        form_data.append('a_NmProject', $("#NmProject_FormEditHujan").val());
        form_data.append('a_StartEven', $("#StartEven_FormEditHujan").val());
        form_data.append('a_EndEven', $("#EndEven_FormEditHujan").val());
        form_data.append('a_KetEven', $("#KetEven_FormEditHujan").val());
        form_data.append('a_TipePayrollAdj', $("#TipePayrollAdj_FormEditHujan").val());
        form_data.append('a_TglPayrollAdj', $("#TglPayrollAdj_FormEditHujan").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_EditHujan").hide();

                if (response.status == "sukses") { 

                    Swal.fire({
                        position: "top-end",
                        icon: 'success',
                        title: 'Success',
                        timer: 3000, 
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        color: "#ffffff",
                        html: `<b>${response.pesan}</b>`,
                        customClass: {
                            popup: 'swal2-custom-popup' 
                        }
                    });

                    $("#view").html(response.html);
                    $("#Form_EditHujan").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_EditHujan').prop('disabled', false);
                    $('#BtnClose_EditHujan').prop('disabled', false);
                    
                } else {
                    $("#PesanError_EditHujan").html(response.pesan).show();
                    $("#Loading_EditHujan").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_EditHujan').prop('disabled', false);
                    $('#BtnClose_EditHujan').prop('disabled', false);
                }
            }
        });
    });

    //delete fm
    $('#Form_DelHujan').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelHujan").click(); 
    });

    $("#BtnSave_DelHujan").click(function () {

        $('#BtnSave_DelHujan').prop('disabled', true);
        $('#BtnClose_DelHujan').prop('disabled', true);
        $("#Loading_DelHujan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/Adjustment/AdjustmentDetail/Hujan/Save_DelHujan?nocache=" + new Date();

        //default
        form_data.append('a_IdHd', $("#IdHd_FormDelHujan").val());
        form_data.append('a_IdProject', $("#IdProject_FormDelHujan").val());

        //content
        form_data.append('a_IdEvenDt', $("#IdEvenDt_FormDelHujan").val());
        form_data.append('a_NmProject', $("#NmProject_FormDelHujan").val());
        form_data.append('a_StartEven', $("#StartEven_FormDelHujan").val());
        form_data.append('a_EndEven', $("#EndEven_FormDelHujan").val());
        form_data.append('a_KetEven', $("#KetEven_FormDelHujan").val());
        form_data.append('a_TipePayrollAdj', $("#TipePayrollAdj_FormDelHujan").val());
        form_data.append('a_TglPayrollAdj', $("#TglPayrollAdj_FormDelHujan").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelHujan").hide();

                if (response.status == "sukses") { 

                    Swal.fire({
                        position: "top-end",
                        icon: 'success',
                        title: 'Success',
                        timer: 3000, 
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        color: "#ffffff",
                        html: `<b>${response.pesan}</b>`,
                        customClass: {
                            popup: 'swal2-custom-popup' 
                        }
                    });

                    $("#view").html(response.html);
                    $("#Form_DelHujan").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelHujan').prop('disabled', false);
                    $('#BtnClose_DelHujan').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelHujan").html(response.pesan).show();
                    $("#Loading_DelHujan").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelHujan').prop('disabled', false);
                    $('#BtnClose_DelHujan').prop('disabled', false);
                }
            }
        });
    });








});