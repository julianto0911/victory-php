$(document).ready(function () {

    $("#pesan-sukses").hide();

    //IMPORT CSV
    $('#Form_UploadRekor').on('hidden.bs.modal', function (e) {
        $("#BtnReset_UploadRekor").click();
    });

    
    $("#BtnSave_UploadRekor").click(function () {

        $('#BtnSave_UploadRekor').prop('disabled', true);
        $('#BtnClose_UploadRekor').prop('disabled', true);
        $("#Loading_UploadRekor").show();

        var form_data = new FormData();
        var url = "Pages/Finance/BankRekon/NewRecon/Save_UploadRekor?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHd_FormUpload").val());
            
        //content
        form_data.append('a_IdMsBank', $("#IdMsBank_FormUpload").val());
        form_data.append('a_Periode', $("#Periode_FormUpload").val());

        form_data.append('a_FileCsv', $("#FileCsv_UploadRekor")[0].files[0]);

        $.ajax({
            cache: false,
            url: url,
            enctype: 'multipart/form-data',
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_UploadRekor").hide();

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
                    $("#Form_UploadRekor").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UploadRekor').prop('disabled', false);
                    $('#BtnClose_UploadRekor').prop('disabled', false);
                    
                } else {
                    $("#PesanError_UploadRekor").html(response.pesan).show();
                    $("#Loading_UploadRekor").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UploadRekor').prop('disabled', false);
                    $('#BtnClose_UploadRekor').prop('disabled', false);
                }
            }
        });
    });
    
   /*
    $("#BtnSave_UploadRekor").click(function () {
        var form_data = new FormData();
        var url = "Pages/Finance/BankRekon/NewRecon/Save_UploadRekor.php?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHd_FormUpload").val());
            
        //content
        form_data.append('a_IdMsBank', $("#IdMsBank_FormUpload").val());
        form_data.append('a_Periode', $("#Periode_FormUpload").val());

        form_data.append('a_FileCsv', $("#FileCsv_UploadRekor")[0].files[0]);

        $("#Loading_UploadRekor").show();

        $.ajax({
            cache: false,
            url: url,
            enctype: 'multipart/form-data',
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_UploadRekor").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_UploadRekor").modal('hide'); 
                } else {
                    $("#PesanError_UploadRekor").html(response.pesan).show();
                    $("#Loading_UploadRekor").hide();
                }
            }
        });
    });
    */

    //ARRANGE
    $('#Form_FinalRekor').on('hidden.bs.modal', function (e) {
        $("#BtnReset_FinalRekor").click();
    });

    $("#BtnSave_FinalRekor").click(function () {
        var form_data = new FormData();

        //url form no cache
        var url = "Pages/Finance/BankRekon/NewRecon/Save_FinalRekon.php?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHdFinal_FinalRekor").val());
            
        //content
        form_data.append('a_JumlahNyangkut_GL', $("#JumlahNyangkut_GL_FinalRekor").val());
        form_data.append('a_JumlahNyangkut_Stat', $("#JumlahNyangkut_Stat_FinalRekor").val());
        form_data.append('a_SaldoAwal_Final', $("#SaldoAwal_Final_FinalRekor").val());
        form_data.append('a_SaldoMove_Final', $("#SaldoMove_Final_FinalRekor").val());
        form_data.append('a_SaldoAkhir_Final', $("#SaldoAkhir_Final_FinalRekor").val());

        $("#Loading_FinalRekor").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_FinalRekor").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_FinalRekor").modal('hide'); 
                } else {
                    $("#PesanError_FinalRekor").html(response.pesan).show();
                    $("#Loading_FinalRekor").hide();
                }
            }
        });
    });

    //RESET REKOR
    $('#Form_ResetRekor').on('hidden.bs.modal', function (e) {
        $("#BtnReset_ResetRekor").click();
    });

    $("#BtnSave_ResetRekor").click(function () {
        var form_data = new FormData();

        //url form no cache
        var url = "Pages/Finance/BankRekon/NewRecon/SaveResetRekor.php?nocache=" + new Date();

        //defauilet
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHd_FormResetRekor").val());

        //content
        form_data.append('a_IdMsBank', $("#IdMsBank_FormResetRekor").val());
        form_data.append('a_Periode', $("#Periode_FormResetRekor").val());

        $("#Loading_ResetRekor").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_ResetRekor").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_ResetRekor").modal('hide'); 
                } else {
                    $("#PesanError_ResetRekor").html(response.pesan).show();
                    $("#Loading_ResetRekor").hide();
                }
            }
        });
    });

    //MANUAL STATEMENT TO GL
    $('#Form_ManualRekon').on('hidden.bs.modal', function (e) {
        $("#BtnReset_ManualRekon").click();
    });

    $("#BtnSave_ManualRekon").click(function () {
        var form_data = new FormData();

        //url form no cache
        var url = "Pages/Finance/BankRekon/NewRecon/Save_ManualRekon.php?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHd_ManualForm").val());


        //content
        form_data.append('JumlahDataManual', $("#JumlahDataManual").val());
        var JumlahDataManualAjax = $("#JumlahDataManual").val();
        for(k=1; k<=JumlahDataManualAjax; k++){
            if($("#IdGlDt_Manual-"+k).is(":checked"))
                form_data.append('IdGlDt_Manual'+k,$("#IdGlDt_Manual-"+k).val());
                form_data.append('NilaiDt_Manual'+k,$("#NilaiDt_Manual-"+k).val());
                form_data.append('IdGlHd_Manual'+k,$("#IdGlHd_Manual-"+k).val());
                form_data.append('KetGL_Manual'+k,$("#KetGL_Manual-"+k).val());
        }

        form_data.append('JumlahRekorRight_ManualForm', $("#JumlahRekorRight_ManualForm").val());
        form_data.append('TglRekor_Statement', $("#TglRekor_Statement").val());
        form_data.append('IdRekonRekorDt_Statement', $("#IdRekonRekorDt_Statement").val());
        
        $("#Loading_ManualRekon").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_ManualRekon").hide();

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
                    $("#Form_ManualRekon").modal('hide'); 
                } else {
                    $("#PesanError_ManualRekon").html(response.pesan).show();
                    $("#Loading_ManualRekon").hide();
                }
            }
        });
    });


    //Cancel Recon yang sudah match
    $('#Form_CancelRekon').on('hidden.bs.modal', function (e) {
        $("#BtnReset_CancelRekon").click();
    });

    $("#BtnSave_CancelRekon").click(function () {
        var form_data = new FormData();

        //url form no cache
        var url = "Pages/Finance/BankRekon/NewRecon/Save_CancelRekon.php?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHd_CancelRekon").val());

        //content
        form_data.append('a_IdRekonRekorDt_CancelRekon', $("#IdRekonRekorDt_CancelRekon").val());
        
        $("#Loading_CancelRekon").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_CancelRekon").hide();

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
                    $("#Form_CancelRekon").modal('hide'); 
                } else {
                    $("#PesanError_CancelRekon").html(response.pesan).show();
                    $("#Loading_CancelRekon").hide();
                }
            }
        });
    });


    //MANUAL REKON 1GL TO MANY STATEMENT
    $('#Form_ManualManyStateToOneGl').on('hidden.bs.modal', function (e) {
        $("#BtnReset_ManualManyStateToOneGl").click();
    });

    $("#BtnSave_ManualManyStateToOneGl").click(function () {
        var form_data = new FormData();

        //url form no cache
        var url = "Pages/Finance/BankRekon/NewRecon/Save_ManualManyStateToOneGl?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHd_Gl").val());

        //content
        form_data.append('JumlahDataManual', $("#JumlahDataGl_Gl").val());
        var JumlahDataManualAjax = $("#JumlahDataGl_Gl").val();
        for(k=1; k<=JumlahDataManualAjax; k++){
            if($("#IdGlDt_Manual-"+k).is(":checked"))
                form_data.append('IdGlDt_Manual'+k,$("#IdGlDt_Manual-"+k).val());
                form_data.append('NilaiDt_Manual'+k,$("#NilaiDt_Manual-"+k).val());
                form_data.append('KetGL_Manual'+k,$("#KetGL_Manual-"+k).val());
                form_data.append('TglStatementDetail'+k,$("#TglStatementDetail-"+k).val());
        }

        form_data.append('JumlahRekorRight_ManualForm', $("#NilaiDt_Gl").val()); //nilai induk gl
        form_data.append('TglRekor_Statement', $("#TglGlHd_Gl").val());
        form_data.append('IdRekonRekorDt_Statement', $("#IdGlD_Gl").val()); //id gl
        form_data.append('KetGl_Statement', $("#KetGL_Gl").val()); 
        form_data.append('IdGlHd_Gl', $("#IdGlHd_Gl").val()); 
        
        
        $("#Loading_ManualManyStateToOneGl").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_ManualManyStateToOneGl").hide();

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
                    $("#Form_ManualManyStateToOneGl").modal('hide'); 
                } else {
                    $("#PesanError_ManualManyStateToOneGl").html(response.pesan).show();
                    $("#Loading_ManualManyStateToOneGl").hide();
                }
            }
        });
    });

    //===> exception Void GL
    //add
    $('#Form_MasukVoid').on('hidden.bs.modal', function (e) {
        $("#BtnReset_MasukVoid").click();
    });

    $("#BtnSave_MasukVoid").click(function () {

        $('#BtnSave_MasukVoid').prop('disabled', true);
        $('#BtnClose_MasukVoid').prop('disabled', true);
        $("#Loading_MasukVoid").show();

        var form_data = new FormData();
        var url = "Pages/Finance/BankRekon/NewRecon/Save_MasukVoid?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHdFinal_FormMasukVoid").val());

        //content
        form_data.append('a_IdGlDt', $("#IdGlD_Gl_FormMasukVoid").val());
        form_data.append('a_NilaiDt', $("#NilaiDt_FormMasukVoid").val()); 
        form_data.append('a_Catatan', $("#Catatan_FormMasukVoid").val()); 
        form_data.append('a_KetGL', $("#KetGL_Gl_FormMasukVoid").val()); 
        form_data.append('a_Posisi', $("#Posisi_Gl_FormMasukVoid").val()); 
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_MasukVoid").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_MasukVoid").modal('hide'); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_MasukVoid').prop('disabled', false);
                    $('#BtnClose_MasukVoid').prop('disabled', false);
                } else {
                    $("#PesanError_MasukVoid").html(response.pesan).show();
                    $("#Loading_MasukVoid").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_MasukVoid').prop('disabled', false);
                    $('#BtnClose_MasukVoid').prop('disabled', false);
                }
            }
        });
    });

    //deelet
    $('#Form_CancelVoid').on('hidden.bs.modal', function (e) {
        $("#BtnReset_CancelVoid").click();
    });

    $("#BtnSave_CancelVoid").click(function () {

        $('#BtnSave_CancelVoid').prop('disabled', true);
        $('#BtnClose_CancelVoid').prop('disabled', true);
        $("#Loading_CancelVoid").show();

        var form_data = new FormData();
        var url = "Pages/Finance/BankRekon/NewRecon/Save_CancelVoid?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHd_FormCancelVoid").val());

        //content
        form_data.append('a_IdRekonExc', $("#IdRekonExc_FormCancelVoid").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_CancelVoid").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_CancelVoid").modal('hide'); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_CancelVoid').prop('disabled', false);
                    $('#BtnClose_CancelVoid').prop('disabled', false);
                } else {
                    $("#PesanError_MasukVoid").html(response.pesan).show();
                    $("#Loading_CancelVoid").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_CancelVoid').prop('disabled', false);
                    $('#BtnClose_CancelVoid').prop('disabled', false);
                }
            }
        });
    });


    //===> exception Void Statement
    //add
    $('#Form_MasukVoidStat').on('hidden.bs.modal', function (e) {
        $("#BtnReset_MasukVoidStat").click();
    });

    $("#BtnSave_MasukVoidStat").click(function () {

        $('#BtnSave_MasukVoidStat').prop('disabled', true);
        $('#BtnClose_MasukVoidStat').prop('disabled', true);
        $("#Loading_MasukVoidStat").show();

        var form_data = new FormData();
        var url = "Pages/Finance/BankRekon/NewRecon/Save_MasukVoidStat?nocache=" + new Date();
        
        //defauilet
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHdFinal_FormMasukVoidStat").val());

        //content
        form_data.append('a_IdGlDt', $("#IdGlD_Gl_FormMasukVoidStat").val());
        form_data.append('a_NilaiDt', $("#NilaiDt_FormMasukVoidStat").val()); 
        form_data.append('a_Catatan', $("#Catatan_FormMasukVoidStat").val()); 
        form_data.append('a_KetGL', $("#KetGL_Gl_FormMasukVoidStat").val()); 
        form_data.append('a_Posisi', $("#Posisi_Gl_FormMasukVoidStat").val()); 
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_MasukVoid").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_MasukVoidStat").modal('hide'); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_MasukVoidStat').prop('disabled', false);
                    $('#BtnClose_MasukVoidStat').prop('disabled', false);
                } else {
                    $("#PesanError_MasukVoidStat").html(response.pesan).show();
                    $("#Loading_MasukVoidStat").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_MasukVoidStat').prop('disabled', false);
                    $('#BtnClose_MasukVoidStat').prop('disabled', false);
                }
            }
        });
    });

    //===> Reopen transactuionb
    $('#Form_VoidRekon').on('hidden.bs.modal', function (e) {
        $("#BtnReset_VoidRekon").click();
    });

    $("#BtnSave_VoidRekon").click(function () {
        var form_data = new FormData();
        var url = "Pages/Finance/BankRekon/NewRecon/Save_VoidRekon?nocache=" + new Date();
        form_data.append('a_IdTrRekonHd', $("#IdTrRekonHd_FormVoidRekon").val());
        
        $("#Loading_VoidRekon").show();

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_VoidRekon").hide();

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
                    $("#form input, #form select").val(""); 
                    $("#Form_VoidRekon").modal('hide'); 
                } else {
                    $("#PesanError_VoidRekon").html(response.pesan).show();
                    $("#Loading_VoidRekon").hide();
                }
            }
        });
    });


});