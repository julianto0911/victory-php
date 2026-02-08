$(document).ready(function () {

    $("#pesan-sukses").hide();

    //===========> EMPLOYEE LOAN LEDGGER
    //add
    $('#Form_AddBuku').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddBuku").click(); 
    });

    $("#BtnSave_AddBuku").click(function () {
        var form_data = new FormData();
        var url = "Pages/Payroll/PayrollPerProject/LoanManagement/Save_AddBuku?nocache=" + new Date();

        form_data.append('a_IdEmployee', $("#IdEmployee_FormAddBuku").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddBuku").val());

        $("#Loading_AddBuku").show();

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddBuku").hide();

                    if (response.status == "sukses") { 
                        window.location.href = 'media?page=a710&'+response.pesan
                    } else {
                        $("#PesanError_AddBuku").html(response.pesan).show();
                        $("#Loading_AddBuku").hide();
                    }
                }
            });
    });

    

    
});