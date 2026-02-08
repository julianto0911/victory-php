$(document).ready(function () {

    $("#pesan-sukses").hide();

    //===============> IMPORT CSV
    //add inport
    $('#Form_AddImport').on('hidden.bs.modal', function (e) {
        $("#BtnReset_AddImport").click();
    });

    $("#BtnSave_AddImport").click(function () {

        $('#BtnSave_AddImport').prop('disabled', true);
        $('#BtnClose_AddImport').prop('disabled', true);
        $("#Loading_AddImport").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_AddImport?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormAddImport").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormAddImport").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormAddImport").val());
        form_data.append('b_NmProject', $("#NmProject_FormAddImport").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormAddImport").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormAddImport").val());

        //content
        form_data.append('b_FileNama', $("#File_UploadFinger").val());
        form_data.append('b_FileUploadFinger', $("#File_UploadFinger")[0].files[0]);

        $("#Loading_AddImport").show();

        $.ajax({
            cache: false,
            url: url,
            enctype: 'multipart/form-data',
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_AddImport").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_AddImport").modal('hide'); 

                     //mengaktifkan kembali tombol
                    $('#BtnSave_AddImport').prop('disabled', false);
                    $('#BtnClose_AddImport').prop('disabled', false);
                } else {
                    $("#PesanError_AddImport").html(response.pesan).show();
                    $("#Loading_AddImport").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddImport').prop('disabled', false);
                    $('#BtnClose_AddImport').prop('disabled', false);
                }
            }
            
        });
    });

    //delete
    $('#Form_DelImport').on('hidden.bs.modal', function (e) {
        $("#BtnReset_DelImport").click();
    });

    $("#BtnSave_DelImport").click(function () {

        $('#BtnSave_DelImport').prop('disabled', true);
        $('#BtnClose_DelImport').prop('disabled', true);
        $("#Loading_DelImport").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_DelImport?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormDelImport").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormDelImport").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormDelImport").val());
        form_data.append('b_NmProject', $("#NmProject_FormDelImport").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormDelImport").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormDelImport").val());

        $("#Loading_DelImport").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_DelImport").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_DelImport").modal('hide'); 

                     //mengaktifkan kembali tombol
                    $('#BtnSave_DelImport').prop('disabled', false);
                    $('#BtnClose_DelImport').prop('disabled', false);
                } else {
                    $("#PesanError_DelImport").html(response.pesan).show();
                    $("#Loading_DelImport").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelImport').prop('disabled', false);
                    $('#BtnClose_DelImport').prop('disabled', false);
                }
            }
            
        });
    });


    //Proses
    /*
    $('#Form_ProsesData').on('hidden.bs.modal', function (e) {
        $("#BtnReset_ProsesData").click();
    });


    $("#BtnSave_ProsesData").click(function () {
        $('#BtnSave_ProsesData').prop('disabled', true);
        $('#BtnClose_ProsesData').prop('disabled', true);
        $("#Loading_ProsesData").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_ProsesData?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormProsesData").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormProsesData").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormProsesData").val());
        form_data.append('b_NmProject', $("#NmProject_FormProsesData").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormProsesData").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormProsesData").val());

        $("#Loading_ProsesData").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_ProsesData").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_ProsesData").modal('hide'); 

                     //mengaktifkan kembali tombol
                    $('#BtnSave_ProsesData').prop('disabled', false);
                    $('#BtnClose_ProsesData').prop('disabled', false);
                } else {
                    $("#PesanError_ProsesData").html(response.pesan).show();
                    $("#Loading_ProsesData").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_ProsesData').prop('disabled', false);
                    $('#BtnClose_ProsesData').prop('disabled', false);
                }
            }
            
        });
    });
    */

    //=============> RESULT
    //delete result satuan
    $('#Form_DelResult').on('hidden.bs.modal', function (e) {
        $("#BtnReset_DelResult").click();
    });

    $("#BtnSave_DelResult").click(function () {
        $('#BtnSave_DelResult').prop('disabled', true);
        $('#BtnClose_DelResult').prop('disabled', true);
        $("#Loading_DelResult").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_DelResultSatuan?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormDelResult").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormDelResult").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormDelResult").val());
        form_data.append('b_NmProject', $("#NmProject_FormDelResult").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormDelResult").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormDelResult").val());

        //content
        form_data.append('a_IdResultRslt', $("#IdResultRslt_FormDelResult").val());


        $("#Loading_DelResult").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_ProsesData").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_DelResult").modal('hide'); 

                     //mengaktifkan kembali tombol
                    $('#BtnSave_DelResult').prop('disabled', false);
                    $('#BtnClose_DelResult').prop('disabled', false);
                } else {
                    $("#PesanError_DelResult").html(response.pesan).show();
                    $("#Loading_ProsesData").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelResult').prop('disabled', false);
                    $('#BtnClose_DelResult').prop('disabled', false);
                }
            }
            
        });
    });


    //============> SPECIAL DATE
    //add
    $('#Form_AddSpeDate').on('hidden.bs.modal', function (e) {
        $("#BtnReset_AddSpeDate").click();
    });

    $("#BtnSave_AddSpeDate").click(function () {
        $('#BtnSave_AddSpeDate').prop('disabled', true);
        $('#BtnClose_AddSpeDate').prop('disabled', true);
        $("#Loading_AddSpeDate").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_AddSpeDate?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormAddSpeDate").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormAddSpeDate").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormAddSpeDate").val());
        form_data.append('b_NmProject', $("#NmProject_FormAddSpeDate").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormAddSpeDate").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormAddSpeDate").val());

        //content
        form_data.append('a_TglSpecial', $("#TglSpecial_FormAddSpeDate").val());
        form_data.append('a_KetDate', $("#KetDate_FormAddSpeDate").val());

        form_data.append('a_TglAwal', $("#TglAwal_FormAddSpeDate").val());
        form_data.append('a_TglAkhir', $("#TglAkhir_FormAddSpeDate").val());


        $("#Loading_AddSpeDate").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_AddSpeDate").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_AddSpeDate").modal('hide'); 

                     //mengaktifkan kembali tombol
                    $('#BtnSave_AddSpeDate').prop('disabled', false);
                    $('#BtnClose_AddSpeDate').prop('disabled', false);
                } else {
                    $("#PesanError_AddSpeDate").html(response.pesan).show();
                    $("#Loading_AddSpeDate").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddSpeDate').prop('disabled', false);
                    $('#BtnClose_AddSpeDate').prop('disabled', false);
                }
            }
            
        });
    });

    //Update
    $('#Form_EditSpeDate').on('hidden.bs.modal', function (e) {
        $("#BtnReset_EditSpeDate").click();
    });

    $("#BtnSave_EditSpeDate").click(function () {
        //$('#BtnSave_AddSpeDate').prop('disabled', true);
        //$('#BtnClose_AddSpeDate').prop('disabled', true);
        $("#Loading_EditSpeDate").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_EditSpeDate?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormEditSpeDate").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormEditSpeDate").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormEditSpeDate").val());
        form_data.append('b_NmProject', $("#NmProject_FormEditSpeDate").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormEditSpeDate").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormEditSpeDate").val());

        //content
        form_data.append('a_IdPaySpeDay', $("#IdPaySpeDay_FormEditSpeDate").val());
        form_data.append('a_TglSpecial', $("#TglSpecial_FormEditSpeDate").val());
        form_data.append('a_KetDate', $("#KetDate_FormEditSpeDate").val());

        form_data.append('a_TglAwal', $("#TglAwal_FormEditSpeDate").val());
        form_data.append('a_TglAkhir', $("#TglAkhir_FormEditSpeDate").val());


        $("#Loading_EditSpeDate").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_EditSpeDate").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_EditSpeDate").modal('hide'); 

                     //mengaktifkan kembali tombol
                    //$('#BtnSave_AddSpeDate').prop('disabled', false);
                    //$('#BtnClose_AddSpeDate').prop('disabled', false);
                } else {
                    $("#PesanError_EditSpeDate").html(response.pesan).show();
                    $("#Loading_EditSpeDate").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_AddSpeDate').prop('disabled', false);
                    //$('#BtnClose_AddSpeDate').prop('disabled', false);
                }
            }
            
        });
    });

    //delete
    $('#Form_DelSpeDate').on('hidden.bs.modal', function (e) {
        $("#BtnReset_DelSpeDate").click();
    });

    $("#BtnSave_DelSpeDate").click(function () {
        //$('#BtnSave_AddSpeDate').prop('disabled', true);
        //$('#BtnClose_AddSpeDate').prop('disabled', true);
        $("#Loading_DelSpeDate").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_DelSpeDate?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormDelSpeDate").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormDelSpeDate").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormDelSpeDate").val());
        form_data.append('b_NmProject', $("#NmProject_FormDelSpeDate").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormDelSpeDate").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormDelSpeDate").val());

        //content
        form_data.append('a_IdPaySpeDay', $("#IdPaySpeDay_FormDelSpeDate").val());
        form_data.append('a_TglSpecial', $("#TglSpecial_FormDelSpeDate").val());
        form_data.append('a_KetDate', $("#KetDate_FormDelSpeDate").val());

        form_data.append('a_TglAwal', $("#TglAwal_FormDelSpeDate").val());
        form_data.append('a_TglAkhir', $("#TglAkhir_FormDelSpeDate").val());


        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_DelSpeDate").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_DelSpeDate").modal('hide'); 

                     //mengaktifkan kembali tombol
                    //$('#BtnSave_AddSpeDate').prop('disabled', false);
                    //$('#BtnClose_AddSpeDate').prop('disabled', false);
                } else {
                    $("#PesanError_DelSpeDate").html(response.pesan).show();
                    $("#Loading_DelSpeDate").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_AddSpeDate').prop('disabled', false);
                    //$('#BtnClose_AddSpeDate').prop('disabled', false);
                }
            }
            
        });
    });


    //======? KASBON
    //add kasbon
    $('#Form_AddLoan').on('hidden.bs.modal', function (e) {
        $("#BtnReset_AddLoan").click();
    });

    $("#BtnSave_AddLoan").click(function () {
        //$('#BtnSave_AddSpeDate').prop('disabled', true);
        //$('#BtnClose_AddSpeDate').prop('disabled', true);
        $("#Loading_AddLoan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_AddLoan?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormAddLoan").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormAddLoan").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormAddLoan").val());
        form_data.append('b_NmProject', $("#NmProject_FormAddLoan").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormAddLoan").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormAddLoan").val());

        //content
        form_data.append('a_TglAwal', $("#TglAwal_FormAddLoan").val());
        form_data.append('a_TglAkhir', $("#TglAkhir_FormAddLoan").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_AddLoan").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_AddLoan").modal('hide'); 

                     //mengaktifkan kembali tombol
                    //$('#BtnSave_AddSpeDate').prop('disabled', false);
                    //$('#BtnClose_AddSpeDate').prop('disabled', false);
                } else {
                    $("#PesanError_AddLoan").html(response.pesan).show();
                    $("#Loading_AddLoan").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_AddSpeDate').prop('disabled', false);
                    //$('#BtnClose_AddSpeDate').prop('disabled', false);
                }
            }
            
        });
    });

    //delete all kasbon
    $('#Form_DelAllLoan').on('hidden.bs.modal', function (e) {
        $("#BtnReset_DelAllLoan").click();
    });

    $("#BtnSave_DelAllLoan").click(function () {
        //$('#BtnSave_AddSpeDate').prop('disabled', true);
        //$('#BtnClose_AddSpeDate').prop('disabled', true);
        $("#Loading_DelAllLoan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_DelAllLoan?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormDelAllLoan").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormDelAllLoan").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormDelAllLoan").val());
        form_data.append('b_NmProject', $("#NmProject_FormDelAllLoan").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormDelAllLoan").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormDelAllLoan").val());

        //content
        form_data.append('a_TglAwal', $("#TglAwal_FormDelAllLoan").val());
        form_data.append('a_TglAkhir', $("#TglAkhir_FormDelAllLoan").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_DelAllLoan").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_DelAllLoan").modal('hide'); 

                     //mengaktifkan kembali tombol
                    //$('#BtnSave_AddSpeDate').prop('disabled', false);
                    //$('#BtnClose_AddSpeDate').prop('disabled', false);
                } else {
                    $("#PesanError_DelAllLoan").html(response.pesan).show();
                    $("#Loading_DelAllLoan").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_AddSpeDate').prop('disabled', false);
                    //$('#BtnClose_AddSpeDate').prop('disabled', false);
                }
            }
            
        });
    });

    //delete kasbon satuan
    $('#Form_DelLoanSat').on('hidden.bs.modal', function (e) {
        $("#BtnReset_DelLoanSat").click();
    });

    $("#BtnSave_DelLoanSat").click(function () {
        //$('#BtnSave_AddSpeDate').prop('disabled', true);
        //$('#BtnClose_AddSpeDate').prop('disabled', true);
        $("#Loading_DelLoanSat").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_DelLoanSat?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormDelLoanSat").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormDelLoanSat").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormDelLoanSat").val());
        form_data.append('b_NmProject', $("#NmProject_FormDelLoanSat").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormDelLoanSat").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormDelLoanSat").val());

        //content
        form_data.append('a_TglAwal', $("#TglAwal_FormDelLoanSat").val());
        form_data.append('a_TglAkhir', $("#TglAkhir_FormDelLoanSat").val());

        form_data.append('a_IdRptEmpLoanSatuan', $("#IdRptEmpLoanSatuan_FormDelLoanSat").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_DelLoanSat").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_DelLoanSat").modal('hide'); 

                     //mengaktifkan kembali tombol
                    //$('#BtnSave_AddSpeDate').prop('disabled', false);
                    //$('#BtnClose_AddSpeDate').prop('disabled', false);
                } else {
                    $("#PesanError_DelLoanSat").html(response.pesan).show();
                    $("#Loading_DelLoanSat").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_AddSpeDate').prop('disabled', false);
                    //$('#BtnClose_AddSpeDate').prop('disabled', false);
                }
            }
            
        });
    });


    //======> IMPORT QR DATA
    //add
    $('#Form_AddQr').on('hidden.bs.modal', function (e) {
        $("#BtnReset_AddQr").click();
    });

    
    $("#BtnSave_AddQr").click(function () {

        //$('#BtnSave_AddQr').prop('disabled', true);
        //$('#BtnClose_AddQr').prop('disabled', true);
        $("#Loading_AddQr").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Save_AddQr?nocache=" + new Date();
        
        //defauilet
        form_data.append('b_IdProject', $("#IdProject_FormAddQr").val());
        form_data.append('b_LastIdPay', $("#LastIdPay_FormAddQr").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormAddQr").val());
        form_data.append('b_NmProject', $("#NmProject_FormAddQr").val());

        form_data.append('b_Periode_Hd', $("#Periode_Hd_FormAddQr").val());
        form_data.append('b_TglCutoff_Hd', $("#TglCutoff_Hd_FormAddQr").val());

        $("#Loading_AddQr").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",

            success: function (response) { 
                $("#Loading_AddQr").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_AddQr").modal('hide'); 

                     //mengaktifkan kembali tombol
                    //$('#BtnSave_AddQr').prop('disabled', false);
                    //$('#BtnClose_AddQr').prop('disabled', false);
                } else {
                    $("#PesanError_AddQr").html(response.pesan).show();
                    $("#Loading_AddQr").hide();

                    //mengaktifkan kembali tombol
                    //$('#BtnSave_AddQr').prop('disabled', false);
                    //$('#BtnClose_AddQr').prop('disabled', false);
                }
            }
            
        });
    });













});