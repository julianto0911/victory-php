$(document).ready(function () {

    $("#pesan-sukses").hide();
    
    $('#Form_AddBupot').on('hidden.bs.modal', function (e) { 
        $("#BtnClose_AddBupot").click(); 
    });

    $("#BtnSave_AddBupot").click(function () {

        //$('#BtnSave_AddBupot').prop('disabled', true);
        //$('#BtnClose_AddBupot').prop('disabled', true);
        $("#Loading_AddBupot").show();

        var form_data = new FormData();
        var url = "Pages/Tax/PphMix/TerimaBupot/Save_AddBupot?nocache=" + new Date();

        //content
        form_data.append('a_IdTaxHd', $("#IdTaxHd_FormAddBupot").val());
        form_data.append('a_NoBupot', $("#NoBupot_FormAddBupot").val());
        form_data.append('a_FotoBupot', $("#FotoBupot_FormAddBupot")[0].files[0]);

        form_data.append('a_IdProject', $("#IdProject_FormAddBupot").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddBupot").hide();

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
                    $("#Form_AddBupot").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddBupot').prop('disabled', false);
                    $('#BtnClose_AddBupot').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddBupot").html(response.pesan).show();
                    $("#Loading_AddBupot").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddBupot').prop('disabled', false);
                    $('#BtnClose_AddBupot').prop('disabled', false);
                }
            }
        });
    });


});