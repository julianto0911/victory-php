$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add new opname
    $('#Form_AddNewOp').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddNewOp").click(); 
    });

    $("#BtnSave_AddNewOp").click(function () {

        //$('#BtnSave_AddNewOp').prop('disabled', true);
        //$('#BtnClose_AddNewOp').prop('disabled', true);
        $("#Loading_AddNewOp").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/NewOpname/Save_AddNewOp?nocache=" + new Date();

        //default
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddNewOp").val());
        form_data.append('a_IdSpkUpahHdDefault', $("#IdSpkUpahHdDefault_FormAddNewOp").val());
        form_data.append('a_TabWindowDefault', $("#TabWindowDefault_FormAddNewOp").val());

        //content
        form_data.append('a_JumlahTukang', $("#JumlahTukang_FormAddNewOp").val());
        form_data.append('a_TglOp', $("#TglOp_FormAddNewOp").val());
        form_data.append('a_StartOp', $("#StartOp_FormAddNewOp").val());
        form_data.append('a_EndOp', $("#EndOp_FormAddNewOp").val());
        form_data.append('a_CatOpnameHd', $("#CatOpnameHd_FormAddNewOp").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddNewOp").hide();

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
                    $("#Form_AddNewOp").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddNewOp').prop('disabled', false);
                    $('#BtnClose_AddNewOp').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddNewOp").html(response.pesan).show();
                    $("#Loading_AddNewOp").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddNewOp').prop('disabled', false);
                    $('#BtnClose_AddNewOp').prop('disabled', false);
                }
            }
        });
    });


});