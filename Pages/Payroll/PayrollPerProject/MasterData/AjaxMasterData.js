$(document).ready(function () {

    $("#pesan-sukses").hide();

    //APPROVE DATA
        //delete all
        $('#FormTambahReminder').on('hidden.bs.modal', function (e) { 
            $("#BtnResetTambahReminder").click(); 
        });

        $("#BtnSave_DelAllPendData").click(function () {
            var data = new FormData();
    
            if($("#CheckDulu_FormDelAll").is(":checked"))
                data.append('CheckDulu_FormDelAll', $("#CheckDulu_FormDelAll").val());

            data.append('IdProjectDefault_FormDelAllPendData', $("#IdProjectDefault_FormDelAllPendData").val());
    
            $("#Loading_DelAllPendData").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/MasterData/SaveDelAll_PendingData.php',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                dataType: "json",
                beforeSend: function (e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function (response) { 
                    $("#Loading_DelAllPendData").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelAllPendData").modal('hide'); 
                    } else {
                        $("#PesanError_DelAllPendData").html(response.pesan).show();
                        $("#Loading_DelAllPendData").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });



        //DRAFT DATA
        $('#Form_DelEmp').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelEmp").click(); 
        });

        $("#BtnSave_DelEmp").click(function () {

            $('#BtnSave_DelEmp').prop('disabled', true);
            $('#BtnClose_DelEmp').prop('disabled', true);
            $("#Loading_DelEmp").show();
    
            var form_data = new FormData();
    
             //url form no cache
            var url = "Pages/Payroll/PayrollPerProject/MasterData/Save_DelDraft?nocache=" + new Date();
    
            //default
            form_data.append('a_IdProject', $("#IdProjectDefaultFormDel").val());

            //Content
            form_data.append('a_IdEmployee', $("#IdEmployeeFormDel").val());
                    
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_DelEmp").hide();
    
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
                        $("#Form_DelEmp").modal('hide');
                        $("#form input, #form select").val(""); 
    
                        //mengaktifkan kembali tombol
                        $('#BtnSave_DelEmp').prop('disabled', false);
                        $('#BtnClose_DelEmp').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_DelEmp").html(response.pesan).show();
                        $("#Loading_DelEmp").hide();
    
                        //mengaktifkan kembali tombol
                        $('#BtnSave_DelEmp').prop('disabled', false);
                        $('#BtnClose_DelEmp').prop('disabled', false);
                    }
                }
            });
        });







});

