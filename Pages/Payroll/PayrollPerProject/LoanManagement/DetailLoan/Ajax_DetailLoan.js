$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD LOAN
    $('#Form_AddLoan').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddLoan").click(); 
    });

    $("#BtnSave_AddLoan").click(function () {

        $('#BtnSave_AddLoan').prop('disabled', true);
        $('#BtnClose_AddLoan').prop('disabled', true);
        $("#Loading_AddLoan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/LoanManagement/DetailLoan/Save_AddLoan?nocache=" + new Date();

        //default
        form_data.append('a_IdEmpLoan', $("#IdEmpLoan_FormAddLoan").val());
        form_data.append('a_IdProject', $("#IdProjectDefault_FormAddLoan").val());

        //content
        form_data.append('a_IdEmployee', $("#IdEmployee_FormAddLoan").val());
        form_data.append('a_JumlahKasbon', $("#JumlahKasbon_FormAddLoan").val());
        form_data.append('a_BayarBerapaKali', $("#BayarBerapaKali_FormAddLoan").val());
        form_data.append('a_CicilanPerBulan', $("#CicilanPerBulan_FormAddLoan").val());
        form_data.append('a_TujuanKasbon', $("#TujuanKasbon_FormAddLoan").val());
        form_data.append('a_FirstInstalment', $("#FirstInstalment_FormAddLoan").val());

        //default
        if($("#SaldoAwal_FormAddLoan").is(":checked"))
        form_data.append('a_SaldoAwal', $("#SaldoAwal_FormAddLoan").val());

                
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
                    $("#Form_AddLoan").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddLoan').prop('disabled', false);
                    $('#BtnClose_AddLoan').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddLoan").html(response.pesan).show();
                    $("#Loading_AddLoan").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddLoan').prop('disabled', false);
                    $('#BtnClose_AddLoan').prop('disabled', false);
                }
            }
        });
    });

    //SUBMIT LOAN
    $('#Form_SubmitLoan').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_SubmitLoan").click(); 
    });

    $("#BtnSave_SubmitLoan").click(function () {

        $('#BtnSave_SubmitLoan').prop('disabled', true);
        $('#BtnClose_SubmitLoan').prop('disabled', true);
        $("#Loading_SubmitLoan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/LoanManagement/DetailLoan/Save_SubmitLoan?nocache=" + new Date();

        //default
        form_data.append('a_IdEmpLoan', $("#IdEmpLoan_FormSubmitLoan").val());
        form_data.append('a_IdProject', $("#IdProjectDefault_FormSubmitLoan").val());

        //content
        form_data.append('a_IdEmployee', $("#IdEmployee_FormSubmitLoan").val());
        form_data.append('a_IdEmpLoanDt', $("#IdEmpLoanDt_FormSubmitLoan").val());

                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_SubmitLoan").hide();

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
                    $("#Form_SubmitLoan").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SubmitLoan').prop('disabled', false);
                    $('#BtnClose_SubmitLoan').prop('disabled', false);
                    
                } else {
                    $("#PesanError_SubmitLoan").html(response.pesan).show();
                    $("#Loading_SubmitLoan").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SubmitLoan').prop('disabled', false);
                    $('#BtnClose_SubmitLoan').prop('disabled', false);
                }
            }
        });
    });

    //PM POSTING LOAN
    $('#Form_PostingLoan').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_PostingLoan").click(); 
    });

    $("#BtnSave_PostingLoan").click(function () {

        $('#BtnSave_PostingLoan').prop('disabled', true);
        $('#BtnClose_PostingLoan').prop('disabled', true);
        $("#Loading_PostingLoan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/LoanManagement/DetailLoan/Save_PostingLoan?nocache=" + new Date();

        //default
        form_data.append('a_IdEmpLoan', $("#IdEmpLoan_FormPostingLoan").val());
        form_data.append('a_IdProject', $("#IdProjectDefault_FormPostingLoan").val());

        //content
        form_data.append('a_IdEmployee', $("#IdEmployee_FormPostingLoan").val());
        form_data.append('a_IdEmpLoanDt', $("#IdEmpLoanDt_FormPostingLoan").val());

                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_PostingLoan").hide();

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
                    $("#Form_PostingLoan").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostingLoan').prop('disabled', false);
                    $('#BtnClose_PostingLoan').prop('disabled', false);
                    
                } else {
                    $("#PesanError_PostingLoan").html(response.pesan).show();
                    $("#Loading_PostingLoan").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostingLoan').prop('disabled', false);
                    $('#BtnClose_PostingLoan').prop('disabled', false);
                }
            }
        });
    });

    //APPROVE LOAN
    $('#Form_ApproveLoan').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_ApproveLoan").click(); 
    });

    $("#BtnSave_ApproveLoan").click(function () {

        $('#BtnSave_ApproveLoan').prop('disabled', true);
        $('#BtnClose_ApproveLoan').prop('disabled', true);
        $("#Loading_ApproveLoan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/LoanManagement/DetailLoan/Save_ApproveLoan?nocache=" + new Date();

        //default
        form_data.append('a_IdEmpLoan', $("#IdEmpLoan_FormApproveLoan").val());
        form_data.append('a_IdProject', $("#IdProjectDefault_FormApproveLoan").val());

        //content
        form_data.append('a_IdEmployee', $("#IdEmployee_FormApproveLoan").val());
        form_data.append('a_IdEmpLoanDt', $("#IdEmpLoanDt_FormApproveLoan").val());

                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_ApproveLoan").hide();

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
                    $("#Form_ApproveLoan").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_ApproveLoan').prop('disabled', false);
                    $('#BtnClose_ApproveLoan').prop('disabled', false);
                    
                } else {
                    $("#PesanError_ApproveLoan").html(response.pesan).show();
                    $("#Loading_ApproveLoan").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_ApproveLoan').prop('disabled', false);
                    $('#BtnClose_ApproveLoan').prop('disabled', false);
                }
            }
        });
    });

    //DELETE LOAN
    $('#Form_DelLoan').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelLoan").click(); 
    });

    $("#BtnSave_DelLoan").click(function () {

        $('#BtnSave_DelLoan').prop('disabled', true);
        $('#BtnClose_DelLoan').prop('disabled', true);
        $("#Loading_DelLoan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/LoanManagement/DetailLoan/Save_DelLoan?nocache=" + new Date();

        //default
        form_data.append('a_IdEmpLoan', $("#IdEmpLoan_FormDelLoan").val());
        form_data.append('a_IdProject', $("#IdProjectDefault_FormDelLoan").val());

        //content
        form_data.append('a_IdEmployee', $("#IdEmployee_FormDelLoan").val());
        form_data.append('a_IdEmpLoanDt', $("#IdEmpLoanDt_FormDelLoan").val());


        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelLoan").hide();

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
                    $("#Form_DelLoan").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelLoan').prop('disabled', false);
                    $('#BtnClose_DelLoan').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelLoan").html(response.pesan).show();
                    $("#Loading_DelLoan").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelLoan').prop('disabled', false);
                    $('#BtnClose_DelLoan').prop('disabled', false);
                }
            }
        });
    });

    //UNSUBMIT LOAN
    $('#Form_UnsubmitLoan').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_UnsubmitLoan").click(); 
    });

    $("#BtnSave_UnsubmitLoan").click(function () {

        $('#BtnSave_UnsubmitLoan').prop('disabled', true);
        $('#BtnClose_UnsubmitLoan').prop('disabled', true);
        $("#Loading_UnsubmitLoan").show();

        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/LoanManagement/DetailLoan/Save_UnsubmitLoan?nocache=" + new Date();

        //default
        form_data.append('a_IdEmpLoan', $("#IdEmpLoan_FormUnsubmitLoan").val());
        form_data.append('a_IdProject', $("#IdProjectDefault_FormUnsubmitLoan").val());

        //content
        form_data.append('a_IdEmployee', $("#IdEmployee_FormUnsubmitLoan").val());
        form_data.append('a_IdEmpLoanDt', $("#IdEmpLoanDt_FormUnsubmitLoan").val());

                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_UnsubmitLoan").hide();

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
                    $("#Form_UnsubmitLoan").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UnsubmitLoan').prop('disabled', false);
                    $('#BtnClose_UnsubmitLoan').prop('disabled', false);
                    
                } else {
                    $("#PesanError_UnsubmitLoan").html(response.pesan).show();
                    $("#Loading_UnsubmitLoan").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UnsubmitLoan').prop('disabled', false);
                    $('#BtnClose_UnsubmitLoan').prop('disabled', false);
                }
            }
        });
    });


    






});