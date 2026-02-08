$(document).ready(function () {
    //ADD new
    $("#Btn_Add").click(function () {
        $("#PesanError_Add, #Loading_Add, #BtnReset_Add").hide();
        $("#ModalTitle_Add").html("Add New Bank");
        $('#Form_Add').modal({
            backdrop: 'static',
            keyboard: false
        });
    });

    $('#Form_Add').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Add").click(); 
    });

    $("#BtnSave_Add").click(function () {

        $('#BtnSave_Add').prop('disabled', true);
        $('#BtnClose_Add').prop('disabled', true);
        $("#Loading_Add").show();

        var form_data = new FormData();
        var url = "Pages/MasterData/Finance/Bank/backend.php?action=add";

        form_data.append('a_NmBank', $("#NmBank_Form").val());
        form_data.append('a_NoRek', $("#NoRek_Form").val());
        form_data.append('a_NmRek', $("#NmRek_Form").val());
        form_data.append('a_CabRek', $("#CabRek_Form").val());
        form_data.append('a_SwiftCode', $("#SwiftCode_Form").val());
        form_data.append('a_KdCoaAcc', $("#KdCoaAcc_Form").val());
        form_data.append('a_IdRecon', $("#IdRecon_Form").val());
        form_data.append('a_Ket', $("#Ket_Form").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_Add").hide();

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

                    // Reload DataTable
                    $('#TableIdBank').DataTable().ajax.reload();
                    $("#Form_Add").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Add').prop('disabled', false);
                    $('#BtnClose_Add').prop('disabled', false);
                    
                } else {
                    $("#PesanError_Add").html(response.pesan).show();
                    $("#Loading_Add").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Add').prop('disabled', false);
                    $('#BtnClose_Add').prop('disabled', false);
                }
            }
        });
    });


    //EDIT
    $('#Form_Edit').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Edit").click(); 
    });

    $("#BtnSave_Edit").click(function () {

        $('#BtnSave_Edit').prop('disabled', true);
        $('#BtnClose_Edit').prop('disabled', true);
        $("#Loading_Edit").show();

        var form_data = new FormData();
        var url = "Pages/MasterData/Finance/Bank/backend.php?action=edit";

        form_data.append('a_IdBank', $("#IdMsBank_FormEdit").val());
        form_data.append('a_NmBank', $("#NmMsBank_FormEdit").val());
        form_data.append('a_NoRek', $("#NoRek_FormEdit").val());
        form_data.append('a_KdCoaAcc', $("#KdCoa_FormEdit").val());
        form_data.append('a_Ket', $("#Ket_FormEdit").val());
        form_data.append('a_Status', $("#Status_FormEdit").val());

        form_data.append('a_NmRek', $("#NmRek_FormEdit").val());
        form_data.append('a_CabRek', $("#CabRek_FormEdit").val());
        form_data.append('a_Swift', $("#Swift_FormEdit").val());
        form_data.append('a_IdRekon', $("#IdRekon_FormEdit").val());


        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_Edit").hide();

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

                    // Reload DataTable
                    $('#TableIdBank').DataTable().ajax.reload();
                    $("#Form_Edit").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Edit').prop('disabled', false);
                    $('#BtnClose_Edit').prop('disabled', false);
                    
                } else {
                    $("#PesanError_Edit").html(response.pesan).show();
                    $("#Loading_Edit").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Edit').prop('disabled', false);
                    $('#BtnClose_Edit').prop('disabled', false);
                }
            }
        });
    });

    //DEL
    $('#Form_Del').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Del").click(); 
    });

    $("#BtnSave_Del").click(function () {

        $('#BtnSave_Del').prop('disabled', true);
        $('#BtnClose_Del').prop('disabled', true);
        $("#Loading_Del").show();

        var form_data = new FormData();
        var url = "Pages/MasterData/Finance/Bank/backend.php?action=delete";

        form_data.append('a_IdBank', $("#IdMsBank_FormDel").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_Del").hide();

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

                    // Reload DataTable
                    $('#TableIdBank').DataTable().ajax.reload();
                    $("#Form_Del").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Del').prop('disabled', false);
                    $('#BtnClose_Del').prop('disabled', false);
                    
                } else {
                    $("#PesanError_Del").html(response.pesan).show();
                    $("#Loading_Del").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Del').prop('disabled', false);
                    $('#BtnClose_Del').prop('disabled', false);
                }
            }
        });
    });

});
