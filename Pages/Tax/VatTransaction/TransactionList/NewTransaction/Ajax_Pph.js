$(document).ready(function () {

    $("#pesan-sukses").hide();

    //SUBMIT TO FINANCE
    $('#Form_SubmitToFinance').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_SubmitToFinance").click(); 
    });

    $("#BtnSave_SubmitToFinance").click(function () {

        $('#BtnSave_SubmitToFinance').prop('disabled', true);
        $('#BtnClose_SubmitToFinance').prop('disabled', true);
        $("#Loading_SubmitToFinance").show();

        var form_data = new FormData();
        var url = "Pages/Tax/VatTransaction/TransactionList/NewTransaction/Save_AddSubmitToFinance.php?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTaxPphHd', $("#IdTaxPphHd_FormAdd").val());
            
        //content
        form_data.append('a_TotalPajak', $("#TotalPajak_FormAdd").val());
        form_data.append('a_IdBilling', $("#IdBilling_FormAdd").val());
        form_data.append('a_FotoIdBilling', $("#FotoIdBilling")[0].files[0]);

        //
        form_data.append('a_TotalPpn_In', $("#TotalPpn_In_FormAdd").val());
        form_data.append('a_TotalPpn_Out', $("#TotalPpn_Out_FormAdd").val());

        $("#Loading_SubmitToFinance").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_SubmitToFinance").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_SubmitToFinance").modal('hide'); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SubmitToFinance').prop('disabled', false);
                    $('#BtnClose_SubmitToFinance').prop('disabled', false);
                } else {
                    $("#PesanError_SubmitToFinance").html(response.pesan).show();
                    $("#Loading_SubmitToFinance").hide();

                    $('#BtnSave_SubmitToFinance').prop('disabled', false);
                    $('#BtnClose_SubmitToFinance').prop('disabled', false);
                }
            }
        });
    });

});