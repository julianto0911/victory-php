$(document).ready(function () {

    $("#pesan-sukses").hide();

    //==========> OVERTIME REQUEST
    //add
    $('#Form_AddOvertime').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddOvertime").click(); 
    });


    $("#BtnSave_AddOvertime").click(function () {

        $('#BtnSave_AddOvertime').prop('disabled', true);
        $('#BtnClose_AddOvertime').prop('disabled', true);
        $("#Loading_AddOvertime").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/Transaksi/OvertimeReq/Transaction/Save_AddOvertime?nocache=" + new Date();

        //default
        form_data.append('a_IdProject', $("#IdProject_Form").val());
        form_data.append('a_NmProject', $("#NmProject_Form").val());

        //content
        form_data.append('a_IdJobdescMain', $("#IdJobdescMain_Form").val());
        form_data.append('a_OvertimeDate', $("#OvertimeDate_Form").val());
        form_data.append('a_IdMandor', $("#IdMandor_Form").val());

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

                $("#Loading_AddOvertime").hide();

                if (response.status == "sukses") { 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddOvertime').prop('disabled', false);
                    $('#BtnClose_AddOvertime').prop('disabled', false);

                    window.location.href = 'media?page=a220&'+response.pesan
                } else {
                    $("#PesanError_AddOvertime").html(response.pesan).show();
                    $("#Loading_AddOvertime").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddOvertime').prop('disabled', false);
                    $('#BtnClose_AddOvertime').prop('disabled', false);
                }
            }
        });

    });


    //TIME SLOT
    //Add
    $('#Form_AddSlot').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddSlot").click(); 
    });

    $("#BtnSave_AddSlot").click(function () {

        $('#BtnSave_AddSlot').prop('disabled', true);
        $('#BtnClose_AddSlot').prop('disabled', true);
        $("#Loading_AddSlot").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/Transaksi/OvertimeReq/TimeSlot/Save_AddSlot?nocache=" + new Date();

        //default
        form_data.append('a_IdProject', $("#IdProject_FormAddSlot").val());
        form_data.append('a_NmProject', $("#NmProject_FormAddSlot").val());
        
        //content
        form_data.append('a_NmSlot', $("#NmSlot_FormAddSlot").val());
        form_data.append('a_StartSlot', $("#StartSlot_FormAddSlot").val());
        form_data.append('a_EndSlot', $("#EndSlot_FormAddSlot").val());
        form_data.append('a_KetSlot', $("#KetSlot_FormAddSlot").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddSlot").hide();

                if (response.status == "sukses") { 

                    Swal.fire({
                        position: "top-end",
                        icon: 'success',
                        title: 'Success',
                        timer: 3000,  // Menutup otomatis dalam 3 detik
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        color: "#ffffff",
                        html: `<b>${response.pesan}</b>`,
                        customClass: {
                            popup: 'swal2-custom-popup'  // Tambah CSS kustom jika perlu
                        }
                    });

                    $("#view").html(response.html);
                    $("#Form_AddSlot").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddSlot').prop('disabled', false);
                    $('#BtnClose_AddSlot').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddSlot").html(response.pesan).show();
                    $("#Loading_AddSlot").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddSlot').prop('disabled', false);
                    $('#BtnClose_AddSlot').prop('disabled', false);
                }
            }
        });

    });

    //edit
    $('#Form_EditSlot').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditSlot").click(); 
    });

    $("#BtnSave_EditSlot").click(function () {

        $('#BtnSave_EditSlot').prop('disabled', true);
        $('#BtnClose_EditSlot').prop('disabled', true);
        $("#Loading_EditSlot").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/Transaksi/OvertimeReq/TimeSlot/Save_EditSlot?nocache=" + new Date();

        //default
        form_data.append('a_IdProject', $("#IdProject_FormEditSlot").val());
        form_data.append('a_NmProject', $("#NmProject_FormEditSlot").val());
        
        //content
        form_data.append('a_NmSlot', $("#NmSlot_FormEditSlot").val());
        form_data.append('a_StartSlot', $("#StartSlot_FormEditSlot").val());
        form_data.append('a_EndSlot', $("#EndSlot_FormEditSlot").val());
        form_data.append('a_KetSlot', $("#KetSlot_FormEditSlot").val());
        form_data.append('a_IdSlot', $("#IdSlot_FormEditSlot").val());
        form_data.append('a_StatusSlot', $("#StatusSlot_FormEditSlot").val());
        

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_EditSlot").hide();

                if (response.status == "sukses") { 

                    Swal.fire({
                        position: "top-end",
                        icon: 'success',
                        title: 'Success',
                        timer: 3000,  // Menutup otomatis dalam 3 detik
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        color: "#ffffff",
                        html: `<b>${response.pesan}</b>`,
                        customClass: {
                            popup: 'swal2-custom-popup'  // Tambah CSS kustom jika perlu
                        }
                    });

                    $("#view").html(response.html);
                    $("#Form_EditSlot").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_EditSlot').prop('disabled', false);
                    $('#BtnClose_EditSlot').prop('disabled', false);
                    
                } else {
                    $("#PesanError_EditSlot").html(response.pesan).show();
                    $("#Loading_EditSlot").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_EditSlot').prop('disabled', false);
                    $('#BtnClose_EditSlot').prop('disabled', false);
                }
            }
        });

    });

    //del
    $('#Form_DelSlot').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelSlot").click(); 
    });

    $("#BtnSave_DelSlot").click(function () {
        $('#BtnSave_DelSlot').prop('disabled', true);
        $('#BtnClose_DelSlot').prop('disabled', true);
        $("#Loading_DelSlot").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/Transaksi/OvertimeReq/TimeSlot/Save_DelSlot?nocache=" + new Date();

        //default
        form_data.append('a_IdProject', $("#IdProject_FormDelSlot").val());
        form_data.append('a_NmProject', $("#NmProject_FormDelSlot").val());
        
        //content
        form_data.append('a_NmSlot', $("#NmSlot_FormDelSlot").val());
        form_data.append('a_StartSlot', $("#StartSlot_FormDelSlot").val());
        form_data.append('a_EndSlot', $("#EndSlot_FormDelSlot").val());
        form_data.append('a_KetSlot', $("#KetSlot_FormDelSlot").val());
        form_data.append('a_IdSlot', $("#IdSlot_FormDelSlot").val());
        form_data.append('a_StatusSlot', $("#StatusSlot_FormDelSlot").val());
        

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelSlot").hide();

                if (response.status == "sukses") { 

                    Swal.fire({
                        position: "top-end",
                        icon: 'success',
                        title: 'Success',
                        timer: 3000,  // Menutup otomatis dalam 3 detik
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        color: "#ffffff",
                        html: `<b>${response.pesan}</b>`,
                        customClass: {
                            popup: 'swal2-custom-popup'  // Tambah CSS kustom jika perlu
                        }
                    });

                    $("#view").html(response.html);
                    $("#Form_DelSlot").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelSlot').prop('disabled', false);
                    $('#BtnClose_DelSlot').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelSlot").html(response.pesan).show();
                    $("#Loading_DelSlot").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelSlot').prop('disabled', false);
                    $('#BtnClose_DelSlot').prop('disabled', false);
                }
            }
        });

    });



});