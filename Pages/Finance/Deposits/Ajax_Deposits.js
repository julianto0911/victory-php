$(document).ready(function () {

    $("#pesan-sukses").hide();

    //========> ADD NEW
    $("#BttnAddNewDepo").click(function () {
        $("#PesanError_AddNewDepo, #Loading_AddNewDepo, #BtnReset_AddNewDepo").hide();
        $("#ModalTitle_AddNewDepo").html("Add New Deposits");
        $('#Form_AddNewDepo').modal({
            backdrop: 'static',
            keyboard: false
        });
    });

    $("#BtnSave_AddNewDepo").click(function () {

        $('#BtnSave_AddNewDepo').prop('disabled', true);
        $('#BtnClose_AddNewDepo').prop('disabled', true);
        $("#Loading_AddNewDepo").show();

        var form_data = new FormData();
        var url = "Pages/Finance/Deposits/backend.php?action=add&nocache=" + new Date();

        //content
        form_data.append('a_IdVendor', $("#IdVendor_AddNewDepo").val());
        form_data.append('a_KdCoaAcc', $("#KdCoaAcc_AddNewDepo").val());
        form_data.append('a_TotalDeposit', $("#TotalDeposit_AddNewDepo").val());
        form_data.append('a_KetDeposit', $("#KetDeposit_AddNewDepo").val());

        form_data.append('a_IdProject', $("#IdProject_AddNewDepo").val());
        form_data.append('a_DateDepo', $("#DateDepo_AddNewDepo").val());
        form_data.append('a_TipeDeposit', $("#TipeDeposit_AddNewDepo").val());
        form_data.append('a_InvNo', $("#InvNo_AddNewDepo").val());
        
        

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddNewDepo").hide();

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

                    // Reload DataTable instead of replacing HTML
                    $('#DepoTableId').DataTable().ajax.reload(null, false);
                    $("#Form_AddNewDepo").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddNewDepo').prop('disabled', false);
                    $('#BtnClose_AddNewDepo').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddNewDepo").html(response.pesan).show();
                    $("#Loading_AddNewDepo").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddNewDepo').prop('disabled', false);
                    $('#BtnClose_AddNewDepo').prop('disabled', false);
                }
            }
        });
    });

    //========> SUBMIT
    $('#Form_SubmitDepo').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_SubmitDepo").click(); 
    });

    $("#BtnSave_SubmitDepo").click(function () {

        $('#BtnSave_SubmitDepo').prop('disabled', true);
        $('#BtnClose_SubmitDepo').prop('disabled', true);
        $("#Loading_SubmitDepo").show();

        var form_data = new FormData();
        var url = "Pages/Finance/Deposits/backend.php?action=submit&nocache=" + new Date();

        //content
        form_data.append('a_IdDraft', $("#IdDraft_FormSubmitDepo").val());


        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_SubmitDepo").hide();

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

                    // Reload DataTable instead of replacing HTML
                    $('#DepoTableId').DataTable().ajax.reload(null, false);
                    $("#Form_SubmitDepo").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SubmitDepo').prop('disabled', false);
                    $('#BtnClose_SubmitDepo').prop('disabled', false);
                    
                } else {
                    $("#PesanError_SubmitDepo").html(response.pesan).show();
                    $("#Loading_SubmitDepo").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SubmitDepo').prop('disabled', false);
                    $('#BtnClose_SubmitDepo').prop('disabled', false);
                }
            }
        });
    });

    //========> UNSUBMIT
    $('#Form_UnsubmitDepo').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_UnsubmitDepo").click(); 
    });

    $("#BtnSave_UnsubmitDepo").click(function () {

        $('#BtnSave_UnsubmitDepo').prop('disabled', true);
        $('#BtnClose_UnsubmitDepo').prop('disabled', true);
        $("#Loading_UnsubmitDepo").show();

        var form_data = new FormData();
        var url = "Pages/Finance/Deposits/backend.php?action=unsubmit&nocache=" + new Date();

        //content
        form_data.append('a_IdDraft', $("#IdDraft_FormUnsubmitDepo").val());


        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_UnsubmitDepo").hide();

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

                    // Reload DataTable instead of replacing HTML
                    $('#DepoTableId').DataTable().ajax.reload(null, false);
                    $("#Form_UnsubmitDepo").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UnsubmitDepo').prop('disabled', false);
                    $('#BtnClose_UnsubmitDepo').prop('disabled', false);
                    
                } else {
                    $("#PesanError_UnsubmitDepo").html(response.pesan).show();
                    $("#Loading_UnsubmitDepo").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UnsubmitDepo').prop('disabled', false);
                    $('#BtnClose_UnsubmitDepo').prop('disabled', false);
                }
            }
        });
    });

    //========> EDIT
    $('#Form_EditDepo').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditDepo").click(); 
    });

    $("#BtnSave_EditDepo").click(function () {

        $('#BtnSave_EditDepo').prop('disabled', true);
        $('#BtnClose_EditDepo').prop('disabled', true);
        $("#Loading_EditDepo").show();

        var form_data = new FormData();
        var url = "Pages/Finance/Deposits/backend.php?action=edit&nocache=" + new Date();

        //content
        form_data.append('a_IdDraft', $("#IdDraft_EditDepo").val());
        form_data.append('a_IdVendor', $("#IdVendor_EditDepo").val());
        form_data.append('a_KdCoaAcc', $("#KdCoaAcc_EditDepo").val());
        form_data.append('a_TotalDeposit', $("#TotalDeposit_EditDepo").val());
        form_data.append('a_KetDeposit', $("#KetDeposit_EditDepo").val());

        form_data.append('a_IdProject', $("#IdProject_EditDepo").val());
        form_data.append('a_DateDepo', $("#DateDepo_EditDepo").val());
        form_data.append('a_TipeDeposit', $("#TipeDeposit_EditDepo").val());
        form_data.append('a_InvNo', $("#InvNo_EditDepo").val());


        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_EditDepo").hide();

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

                    // Reload DataTable instead of replacing HTML
                    $('#DepoTableId').DataTable().ajax.reload(null, false);
                    $("#Form_EditDepo").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_EditDepo').prop('disabled', false);
                    $('#BtnClose_EditDepo').prop('disabled', false);
                    
                } else {
                    $("#PesanError_EditDepo").html(response.pesan).show();
                    $("#Loading_EditDepo").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_EditDepo').prop('disabled', false);
                    $('#BtnClose_EditDepo').prop('disabled', false);
                }
            }
        });
    });

    //========> DEL
    $('#Form_EditDepo').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditDepo").click(); 
    });

    $("#BtnSave_DelDepo").click(function () {

        $('#BtnSave_DelDepo').prop('disabled', true);
        $('#BtnClose_DelDepo').prop('disabled', true);
        $("#Loading_DelDepo").show();

        var form_data = new FormData();
        var url = "Pages/Finance/Deposits/backend.php?action=delete&nocache=" + new Date();

        //content
        form_data.append('a_IdDraft', $("#IdDraft_FormDelDepo").val());


        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelDepo").hide();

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

                    // Reload DataTable instead of replacing HTML
                    $('#DepoTableId').DataTable().ajax.reload(null, false);
                    $("#Form_DelDepo").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelDepo').prop('disabled', false);
                    $('#BtnClose_DelDepo').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelDepo").html(response.pesan).show();
                    $("#Loading_DelDepo").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelDepo').prop('disabled', false);
                    $('#BtnClose_DelDepo').prop('disabled', false);
                }
            }
        });
    });

    //========> POST
    $('#Form_PostDepo').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_PostDepo").click(); 
    });

    $("#BtnSave_PostDepo").click(function () {

        //$('#BtnSave_PostDepo').prop('disabled', true);
        //$('#BtnClose_PostDepo').prop('disabled', true);
        $("#Loading_PostDepo").show();

        var form_data = new FormData();
        var url = "Pages/Finance/Deposits/backend.php?action=post&nocache=" + new Date();

        //content
        form_data.append('a_IdDraft', $("#IdDraft_FormPostDepo").val());


        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_PostDepo").hide();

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

                    // Reload DataTable instead of replacing HTML
                    $('#DepoTableId').DataTable().ajax.reload(null, false);
                    $("#Form_PostDepo").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostDepo').prop('disabled', false);
                    $('#BtnClose_PostDepo').prop('disabled', false);
                    
                } else {
                    $("#PesanError_PostDepo").html(response.pesan).show();
                    $("#Loading_PostDepo").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostDepo').prop('disabled', false);
                    $('#BtnClose_PostDepo').prop('disabled', false);
                }
            }
        });
    });


});