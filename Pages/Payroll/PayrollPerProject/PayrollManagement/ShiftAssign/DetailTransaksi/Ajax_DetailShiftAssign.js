$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add selected single
    $('#Form_AddSingleSw').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddSingleSw").click(); 
    });

    $("#BtnSave_AddSingleSw").click(function () {

        $('#BtnSave_AddSingleSw').prop('disabled', true);
        $('#BtnClose_AddSingleSw').prop('disabled', true);
        $("#Loading_AddSingleSw").show();

        var form_data = new FormData();

         //url form no cache
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/ShiftAssign/DetailTransaksi/Save_AddSingleSw?nocache=" + new Date();

        //default
        form_data.append('b_IdProject', $("#IdProject_FormAddSingleSw").val());
        form_data.append('b_LastIdShift', $("#LastIdShift_FormAddSingleSw").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormAddSingleSw").val());

        //content
        form_data.append('b_IdEmp', $("#IdEmp_FormAddSingleSw").val());
        form_data.append('b_KetDt', $("#KetDt_FormAddSingleSw").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddSingleSw").hide();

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
                    $("#Form_AddSingleSw").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddSingleSw').prop('disabled', false);
                    $('#BtnClose_AddSingleSw').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddSingleSw").html(response.pesan).show();
                    $("#Loading_AddSingleSw").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddSingleSw').prop('disabled', false);
                    $('#BtnClose_AddSingleSw').prop('disabled', false);
                }
            }
        });
    });

    //deelte
    $('#Form_DelSw').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelSw").click(); 
    });

    $("#BtnSave_DelSw").click(function () {

        $('#BtnSave_DelSw').prop('disabled', true);
        $('#BtnClose_DelSw').prop('disabled', true);
        $("#Loading_DelSw").show();

        var form_data = new FormData();

         //url form no cache
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/ShiftAssign/DetailTransaksi/Save_DelSw?nocache=" + new Date();

        //default
        form_data.append('b_IdProject', $("#IdProject_FormDel").val());
        form_data.append('b_LastIdShift', $("#LastIdShift_FormDel").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormDel").val());

        //content
        form_data.append('b_IdDtSel', $("#IdDtSel_FormDel").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelSw").hide();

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
                    $("#Form_DelSw").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelSw').prop('disabled', false);
                    $('#BtnClose_DelSw').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelSw").html(response.pesan).show();
                    $("#Loading_DelSw").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelSw').prop('disabled', false);
                    $('#BtnClose_DelSw').prop('disabled', false);
                }
            }
        });
    });

    //add group
    $('#Form_AddGroupSw').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddGroupSw").click(); 
    });

    $("#BtnSave_AddGroupSw").click(function () {

        $('#BtnSave_AddGroupSw').prop('disabled', true);
        $('#BtnClose_AddGroupSw').prop('disabled', true);
        $("#Loading_AddGroupSw").show();

        var form_data = new FormData();

         //url form no cache
        var url = "Pages/Payroll/PayrollPerProject/PayrollManagement/ShiftAssign/DetailTransaksi/Save_AddGroupSw?nocache=" + new Date();

        //default
        form_data.append('b_IdProject', $("#IdProject_FormAddGroupSw").val());
        form_data.append('b_LastIdShift', $("#LastIdShift_FormAddGroupSw").val());
        form_data.append('b_TabWindow', $("#TabWindow_FormAddGroupSw").val());

        //content
        form_data.append('b_IdCriteria', $("#IdCriteria_FormAddGroupSw").val());
        form_data.append('b_IdDivJob', $("#IdDivJob_FormAddGroupSw").val());

        //detail 
        form_data.append('b_JumlahData', $("#JumlahData_FormAddGroupSw").val());
        var JumlahDataAjax = $("#JumlahData_FormAddGroupSw").val();

        for(i=1; i<=JumlahDataAjax; i++){
            if($("#IdEmpFormAddGroupSw-" + i).is(":checked"))
                form_data.append('b_IdEmp' + i, $("#IdEmpFormAddGroupSw-" + i).val());
        }
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddGroupSw").hide();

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
                    $("#Form_AddGroupSw").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddGroupSw').prop('disabled', false);
                    $('#BtnClose_AddGroupSw').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddGroupSw").html(response.pesan).show();
                    $("#Loading_AddGroupSw").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddGroupSw').prop('disabled', false);
                    $('#BtnClose_AddGroupSw').prop('disabled', false);
                }
            }
        });
    });



    

});