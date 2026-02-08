$(document).ready(function () {

    $("#pesan-sukses").hide();

    //======> SCHEDULE
    //Add
    $('#Form_AddSlot').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddSlot").click(); 
    });

    $("#BtnSave_AddSlot").click(function () {

        $('#BtnSave_AddSlot').prop('disabled', true);
        $('#BtnClose_AddSlot').prop('disabled', true);
        $("#Loading_AddSlot").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/Jadwal/Save_AddSlot?nocache=" + new Date();

        //default
        form_data.append('a_IdProject', $("#IdProject_FormAddSlot").val());
        form_data.append('a_NmProject', $("#NmProject_FormAddSlot").val());
        
        //content
        form_data.append('a_NmSlot', $("#NmSlot_FormAddSlot").val());
        form_data.append('a_StartSlot', $("#StartSlot_FormAddSlot").val());
        form_data.append('a_EndSlot', $("#EndSlot_FormAddSlot").val());
        form_data.append('a_KetSlot', $("#KetSlot_FormAddSlot").val());
        
        form_data.append('a_BreakOut', $("#BreakOut_FormAddSlot").val());
        form_data.append('a_BreakIn', $("#BreakIn_FormAddSlot").val());

        //default
        if($("#AsDefault_FormAddSlot").is(":checked"))
                form_data.append('a_AsDefault', $("#AsDefault_FormAddSlot").val());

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
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/Jadwal/Save_EditSlot?nocache=" + new Date();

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

        //default
        if($("#AsDefault_FormEditSlot").is(":checked"))
                form_data.append('a_AsDefault', $("#AsDefault_FormEditSlot").val());
        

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
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/Jadwal/Save_DelSlot?nocache=" + new Date();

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


    //SHIFT ASSIGNMENT
    //Add
    $('#Form_AddNewAssign').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddNewAssign").click(); 
    });

    $("#BtnSave_AddNewAssign").click(function () {

        $('#BtnSave_AddNewAssign').prop('disabled', true);
        $('#BtnClose_AddNewAssign').prop('disabled', true);
        $("#Loading_AddNewAssign").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/ShiftAssign/Save_AddNewAssign?nocache=" + new Date();

        //default
        form_data.append('a_IdProject', $("#IdProject_FormAddNewAssign").val());
        form_data.append('a_NmProject', $("#NmProject_FormAddNewAssign").val());

        //content
        form_data.append('a_StartDate', $("#StartDate_FormAddNewAssign").val());
        form_data.append('a_Ket', $("#Ket_FormAddNewAssign").val());
        form_data.append('a_IdSlot', $("#IdSlot_FormAddNewAssign").val());

        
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

                $("#Loading_AddNewAssign").hide();

                if (response.status == "sukses") { 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddNewAssign').prop('disabled', false);
                    $('#BtnClose_AddNewAssign').prop('disabled', false);

                    window.location.href = 'media?page=a430&'+response.pesan
                } else {
                    $("#PesanError_AddNewAssign").html(response.pesan).show();
                    $("#Loading_AddNewAssign").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddNewAssign').prop('disabled', false);
                    $('#BtnClose_AddNewAssign').prop('disabled', false);
                }
            }
        });

    });


    //PAYROLL PROCESSING
    //Add
    $('#Form_AddNew').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddNew").click(); 
    });

    $("#BtnSave_AddNew").click(function () {

        $('#BtnSave_AddNew').prop('disabled', true);
        $('#BtnClose_AddNew').prop('disabled', true);
        $("#Loading_AddNew").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/Save_AddNew?nocache=" + new Date();

        //default
        form_data.append('a_IdProject', $("#IdProject_FormAddNew").val());
        form_data.append('a_NmProject', $("#NmProject_FormAddNew").val());

        //content
        form_data.append('a_Periode', $("#Periode_FormAddNew").val());
        form_data.append('a_KetHd', $("#KetHd_FormAddNew").val());
        form_data.append('a_FullDay', $("#FullDay_FormAddNew").val());

        

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 

                $("#Loading_AddNew").hide();

                if (response.status == "sukses") { 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddNew').prop('disabled', false);
                    $('#BtnClose_AddNew').prop('disabled', false);

                    window.location.href = 'media?page=a440&'+response.pesan
                } else {
                    $("#PesanError_AddNew").html(response.pesan).show();
                    $("#Loading_AddNew").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddNew').prop('disabled', false);
                    $('#BtnClose_AddNew').prop('disabled', false);
                }
            }
        });

    });


    //PAYROLL ADNUSTMENT
    //add
    $('#Form_AddAdj').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddAdj").click(); 
    });

    $("#BtnSave_AddAdj").click(function () {

        $('#BtnSave_AddAdj').prop('disabled', true);
        $('#BtnClose_AddAdj').prop('disabled', true);
        $("#Loading_AddAdj").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/Save_AddAdj?nocache=" + new Date();

        //default
        form_data.append('a_NmProject', $("#NmProject_FormAddAdj").val());
        form_data.append('a_IdProject', $("#IdProject_FormAddAdj").val());

        //content
        form_data.append('a_Periode', $("#Periode_FormAddAdj").val());
        form_data.append('a_KetPayrollAdj', $("#KetPayrollAdj_FormAddAdj").val());

        form_data.append('a_TipePayrollAdj', $("#TipePayrollAdj_FormAddAdj").val());
        form_data.append('a_InputSite', $("#InputSite_FormAddAdj").val());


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

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddAdj').prop('disabled', false);
                    $('#BtnClose_AddAdj').prop('disabled', false);

                    window.location.href = 'media?page=a610&'+response.pesan
                } else {
                    $("#PesanError_AddAdj").html(response.pesan).show();
                    $("#Loading_AddAdj").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddAdj').prop('disabled', false);
                    $('#BtnClose_AddAdj').prop('disabled', false);
                }
            }
        });

    });














});