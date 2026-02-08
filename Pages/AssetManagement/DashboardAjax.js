$(document).ready(function () {

    $("#pesan-sukses").hide();

    //REMINDER
    //proses
    $('#Form_ProsesRem').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_ProsesRem").click(); 
    });

    $("#BtnSave_ProsesRem").click(function () {

        $('#BtnSave_ProsesRem').prop('disabled', true);
        $('#BtnClose_ProsesRem').prop('disabled', true);
        $("#Loading_ProsesRem").show();

        var form_data = new FormData();
        var url = "Pages/AssetManagement/ReminderDashboard/Save_ProsesRem?nocache=" + new Date();

        //content
        form_data.append('a_IdAsset', $("#IdAsset_FormProsesRem").val());
        form_data.append('a_NmMsReminder', $("#NmMsReminder_FormProsesRem").val());
        form_data.append('a_NmAsset', $("#NmAsset_FormProsesRem").val());
        form_data.append('a_DueDate', $("#DueDate_FormProsesRem").val());
        form_data.append('a_IdReminderHd', $("#IdReminderHd_FormProsesRem").val());
        form_data.append('a_IdProjectLokasiAlat', $("#IdProjectLokasiAlat_FormProsesRem").val());
        
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_ProsesRem").hide();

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
                    $("#Form_ProsesRem").modal('hide');
                    $("#form input, #form select").val(""); 


                    //check coret to do list
                    $('#todolist-container').load('view_index.php', function() {
                        // Inisialisasi iCheck setelah konten dimuat
                        $('input[type="checkbox"]').iCheck({
                            checkboxClass: 'icheckbox_flat-blue',
                            handle: 'checkbox'
                        }).on('ifChanged', function() {
                            // Tambah/hapus class 'completed' saat checkbox di-toggle
                            $(this).closest('li').toggleClass('completed', this.checked);
                        });
            
                        // Paksa update state berdasarkan checked status
                        $('input[type="checkbox"]').each(function() {
                            $(this).closest('li').toggleClass('completed', this.checked);
                        });
                    });
                    
                    $('#BtnSave_ProsesRem').prop('disabled', false);
                    $('#BtnClose_ProsesRem').prop('disabled', false);
                    
                } else {
                    $("#PesanError_ProsesRem").html(response.pesan).show();
                    $("#Loading_ProsesRem").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_ProsesRem').prop('disabled', false);
                    $('#BtnClose_ProsesRem').prop('disabled', false);
                }
            }
        });
    });

    //delete
    $('#Form_DelRem').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelRem").click(); 
    });

    $("#BtnSave_DelRem").click(function () {

        $('#BtnSave_DelRem').prop('disabled', true);
        $('#BtnClose_DelRem').prop('disabled', true);
        $("#Loading_DelRem").show();

        var form_data = new FormData();
        var url = "Pages/AssetManagement/ReminderDashboard/Save_DelRem?nocache=" + new Date();

        //content
        form_data.append('a_IdAsset', $("#IdAsset_FormDelRem").val());
        form_data.append('a_NmMsReminder', $("#NmMsReminder_FormDelRem").val());
        form_data.append('a_NmAsset', $("#NmAsset_FormDelRem").val());
        form_data.append('a_DueDate', $("#DueDate_FormDelRem").val());
        form_data.append('a_IdReminderHd', $("#IdReminderHd_FormDelRem").val());
        form_data.append('a_IdProjectLokasiAlat', $("#IdProjectLokasiAlat_FormDelRem").val());
        
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelRem").hide();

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
                    $("#Form_DelRem").modal('hide');
                    $("#form input, #form select").val(""); 


                    //check coret to do list
                    $('#todolist-container').load('view_index.php', function() {
                        // Inisialisasi iCheck setelah konten dimuat
                        $('input[type="checkbox"]').iCheck({
                            checkboxClass: 'icheckbox_flat-blue',
                            handle: 'checkbox'
                        }).on('ifChanged', function() {
                            // Tambah/hapus class 'completed' saat checkbox di-toggle
                            $(this).closest('li').toggleClass('completed', this.checked);
                        });
            
                        // Paksa update state berdasarkan checked status
                        $('input[type="checkbox"]').each(function() {
                            $(this).closest('li').toggleClass('completed', this.checked);
                        });
                    });
                    
                    $('#BtnSave_DelRem').prop('disabled', false);
                    $('#BtnClose_DelRem').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelRem").html(response.pesan).show();
                    $("#Loading_DelRem").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelRem').prop('disabled', false);
                    $('#BtnClose_DelRem').prop('disabled', false);
                }
            }
        });
    });

});