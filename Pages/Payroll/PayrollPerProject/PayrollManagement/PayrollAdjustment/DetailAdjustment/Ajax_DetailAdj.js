$(document).ready(function () {

    $("#pesan-sukses").hide();

    //delete all adjustmet
    $('#Form_DelAdj').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelAdj").click(); 
    });

    $("#BtnSave_DelAdj").click(function () {

        //$('#BtnSave_VoidPayment').prop('disabled', true);
        //$('#BtnClose_VoidPayment').prop('disabled', true);
        $("#Loading_DelAdj").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/DetailAdjustment/Save_DelAdj?nocache=" + new Date();

        //default
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormDelAdj").val());
        form_data.append('a_AsalBack', $("#AsalBack_FormDelAdj").val());
        form_data.append('a_IdHd', $("#IdHd_FormDelAdj").val());
        form_data.append('a_NmProjectDefault', $("#NmProjectDefault_FormDelAdj").val());

                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelAdj").hide();

                if (response.status == "sukses") { 
                    window.location.href = 'media?page=a400&'+response.pesan
                } else {
                    $("#PesanError_DelAdj").html(response.pesan).show();
                    $("#Loading_DelAdj").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                }
            }
        });
    });







    //add kategory
    $('#Form_AddKategori').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddKategori").click(); 
    });

    $("#BtnSave_AddKategori").click(function () {

        //$('#BtnSave_VoidPayment').prop('disabled', true);
        //$('#BtnClose_VoidPayment').prop('disabled', true);
        $("#Loading_AddKategori").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/DetailAdjustment/Save_AddKat?nocache=" + new Date();

        //default
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddKategori").val());
        form_data.append('a_AsalBack', $("#AsalBack_FormAddKategori").val());
        form_data.append('a_IdHd', $("#IdHd_FormAddKategori").val());
        form_data.append('a_NmProjectDefault', $("#NmProjectDefault_FormAddKategori").val());

        //content
        form_data.append('a_IdCriteria', $("#IdCriteria_FormAddKategori").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddKategori").hide();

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
                    $("#Form_AddKategori").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddKategori").html(response.pesan).show();
                    $("#Loading_AddKategori").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                }
            }
        });
    });


    //delete kategory + delete all detaul deta
    $('#Form_DelAllDetail').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelAllDetail").click(); 
    });

    $("#BtnSave_DelAllDetail").click(function () {

        //$('#BtnSave_VoidPayment').prop('disabled', true);
        //$('#BtnClose_VoidPayment').prop('disabled', true);
        $("#Loading_DelAllDetail").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/DetailAdjustment/Save_DelAllDetail?nocache=" + new Date();

        //default
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormDelAllDetail").val());
        form_data.append('a_AsalBack', $("#AsalBack_FormDelAllDetail").val());
        form_data.append('a_IdHd', $("#IdHd_FormDelAllDetail").val());
        form_data.append('a_NmProjectDefault', $("#NmProjectDefault_FormDelAllDetail").val());

        //content
        form_data.append('a_IdKatHd', $("#IdKatHd_FormDelAllDetail").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelAllDetail").hide();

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
                    $("#Form_DelAllDetail").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelAllDetail").html(response.pesan).show();
                    $("#Loading_DelAllDetail").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                }
            }
        });
    });

    //add detail
    $('#Form_AddDetail').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddDetail").click(); 
    });

    $("#BtnSave_AddDetail").click(function () {

        //$('#BtnSave_VoidPayment').prop('disabled', true);
        //$('#BtnClose_VoidPayment').prop('disabled', true);
        $("#Loading_AddDetail").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/DetailAdjustment/Save_AddDetail?nocache=" + new Date();

        //default
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddDetail").val());
        form_data.append('a_AsalBack', $("#AsalBack_FormAddDetail").val());
        form_data.append('a_IdHd', $("#IdHd_FormAddDetail").val());
        form_data.append('a_NmProject', $("#NmProjectDefault_FormAddDetail").val());

        //content
        form_data.append('a_IdKatHd', $("#IdKatHd_FormAddDetail").val());
        form_data.append('a_NominalKoreksi', $("#NominalKoreksi_FormAddDetail").val());
        form_data.append('a_KetAdj', $("#KetAdj_FormAddDetail").val());

        form_data.append('a_TambahKurang', $("#TambahKurang_FormAddDetail").val());

        

        //multiple select
        var selectedEmployees = $("#IdEmployee_FormAddDetail").val();
        if (selectedEmployees != null) {
            selectedEmployees.forEach(function (val) {
                form_data.append('a_IdEmployee[]', val);
            });
        }





        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddDetail").hide();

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
                    $("#Form_AddDetail").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddDetail").html(response.pesan).show();
                    $("#Loading_AddDetail").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                }
            }
        });
    });

    //delete detail
    $('#Form_DelDetail').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelDetail").click(); 
    });

    $("#BtnSave_DelDetail").click(function () {

        //$('#BtnSave_VoidPayment').prop('disabled', true);
        //$('#BtnClose_VoidPayment').prop('disabled', true);
        $("#Loading_DelDetail").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/DetailAdjustment/Save_DelDetail?nocache=" + new Date();

        //default
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormDelDetail").val());
        form_data.append('a_AsalBack', $("#AsalBack_FormDelDetail").val());
        form_data.append('a_IdHd', $("#IdHd_FormDelDetail").val());
        form_data.append('a_NmProject', $("#NmProjectDefault_FormDelDetail").val());

        //content
        form_data.append('a_IdKatDt', $("#IdKatDt_FormDelDetail").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelDetail").hide();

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
                    $("#Form_DelDetail").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelDetail").html(response.pesan).show();
                    $("#Loading_DelDetail").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                }
            }
        });
    });

    //submit adjustment
    $('#Form_SubmitAdj').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_SubmitAdj").click(); 
    });

    $("#BtnSave_SubmitAdj").click(function () {

        //$('#BtnSave_VoidPayment').prop('disabled', true);
        //$('#BtnClose_VoidPayment').prop('disabled', true);
        $("#Loading_SubmitAdj").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/DetailAdjustment/Save_SubmitAdj?nocache=" + new Date();

        //default
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormSubmitAdj").val());
        form_data.append('a_AsalBack', $("#AsalBack_FormSubmitAdj").val());
        form_data.append('a_IdHd', $("#IdHd_FormSubmitAdj").val());
        form_data.append('a_NmProjectDefault', $("#NmProjectDefault_FormSubmitAdj").val());

        //content

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_SubmitAdj").hide();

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
                    $("#Form_SubmitAdj").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                    
                } else {
                    $("#PesanError_SubmitAdj").html(response.pesan).show();
                    $("#Loading_SubmitAdj").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                }
            }
        });
    });

    //Unsubmit adjustment
    $('#Form_UnsubmitAdj').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_UnsubmitAdj").click(); 
    });

    $("#BtnSave_UnsubmitAdj").click(function () {

        //$('#BtnSave_VoidPayment').prop('disabled', true);
        //$('#BtnClose_VoidPayment').prop('disabled', true);
        $("#Loading_UnsubmitAdj").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/DetailAdjustment/Save_UnsubmitAdj?nocache=" + new Date();

        //default
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormUnsubmitAdj").val());
        form_data.append('a_AsalBack', $("#AsalBack_FormUnsubmitAdj").val());
        form_data.append('a_IdHd', $("#IdHd_FormUnsubmitAdj").val());
        form_data.append('a_NmProjectDefault', $("#NmProjectDefault_FormUnsubmitAdj").val());

        //content

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_UnsubmitAdj").hide();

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
                    $("#Form_UnsubmitAdj").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                    
                } else {
                    $("#PesanError_UnsubmitAdj").html(response.pesan).show();
                    $("#Loading_UnsubmitAdj").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                }
            }
        });
    });

    //Posting adjustment
    $('#Form_PostAdj').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_PostAdj").click(); 
    });

    $("#BtnSave_PostAdj").click(function () {

        //$('#BtnSave_VoidPayment').prop('disabled', true);
        //$('#BtnClose_VoidPayment').prop('disabled', true);
        $("#Loading_PostAdj").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/DetailAdjustment/Save_PostAdj?nocache=" + new Date();

        //default
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormPostAdj").val());
        form_data.append('a_AsalBack', $("#AsalBack_FormPostAdj").val());
        form_data.append('a_IdHd', $("#IdHd_FormPostAdj").val());
        form_data.append('a_NmProjectDefault', $("#NmProjectDefault_FormPostAdj").val());

        //content

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_PostAdj").hide();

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
                    $("#Form_PostAdj").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                    
                } else {
                    $("#PesanError_PostAdj").html(response.pesan).show();
                    $("#Loading_PostAdj").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_VoidPayment').prop('disabled', false);
                    //$('#BtnClose_VoidPayment').prop('disabled', false);
                }
            }
        });
    });



    







});