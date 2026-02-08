$(document).ready(function () {

    $("#pesan-sukses").hide();


    //ADD ACTION
    $('#Form_Proses').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Proses").click(); 
    });

    $("#BtnSave_Proses").click(function () {

        $('#BtnSave_Proses').prop('disabled', true);
        $('#BtnClose_Proses').prop('disabled', true);
        $("#Loading_Proses").show();

        var form_data = new FormData();

         //url form no cache
        var url = "Pages/AssetManagement/OnSiteRequest/ProsesRequest/Save_ProsesRequest?nocache=" + new Date();

        //default
        form_data.append('a_TabWindow', $("#TabWindow_FormProses").val());
        form_data.append('a_IdOnsiteReq', $("#IdOnsiteReq_FormProses").val());
        form_data.append('a_IdProjectLokasiAlat', $("#IdProjectLokasiAlat_FormProses").val());
        form_data.append('a_IdAssetProject', $("#IdAssetProject_FormProses").val());
        form_data.append('a_NmAsset', $("#NmAsset_FormProses").val());
        

        //content
        form_data.append('a_IdSolusi', $("#IdSolusi_FormProses").val());

        
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_Proses").hide();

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
                    $("#Form_Proses").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Proses').prop('disabled', false);
                    $('#BtnClose_Proses').prop('disabled', false);
                    
                } else {
                    $("#PesanError_Proses").html(response.pesan).show();
                    $("#Loading_Proses").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Proses').prop('disabled', false);
                    $('#BtnClose_Proses').prop('disabled', false);
                }
            }
        });
    });


    //===============> 2000
    //Add Item 2000 DO
    $('#Form_AddDo2000').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddDo2000").click(); 
    });

    $("#BtnSave_AddDo2000").click(function () {

        $('#BtnSave_AddDo2000').prop('disabled', true);
        $('#BtnClose_AddDo2000').prop('disabled', true);
        $("#Loading_AddDo2000").show();

        var form_data = new FormData();
        var url = "Pages/AssetManagement/OnSiteRequest/ProsesRequest/Save_FormAddDo2000?nocache=" + new Date();

        //default
        form_data.append('a_TabWindow', $("#TabWindow_FormAddDo2000").val());
        form_data.append('a_IdOnsiteReq', $("#IdOnsiteReq_FormAddDo2000").val());
        form_data.append('a_IdSolusi', $("#IdSolusi_FormAddDo2000").val());

        //content
        form_data.append('a_IdBarang', $("#IdBarang_FormAddDo2000").val());
        form_data.append('a_IdProjectLokasiAlat', $("#IdProjectLokasiAlat_FormAddDo2000").val());
        form_data.append('a_QtyReq', $("#QtyReq_FormAddDo2000").val());

        form_data.append('a_IdAssetProject', $("#IdAssetProject_FormAddDo2000").val());
        form_data.append('a_NmAsset', $("#NmAsset_FormAddDo2000").val());
        
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddDo2000").hide();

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
                    $("#Form_AddDo2000").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddDo2000').prop('disabled', false);
                    $('#BtnClose_AddDo2000').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddDo2000").html(response.pesan).show();
                    $("#Loading_AddDo2000").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddDo2000').prop('disabled', false);
                    $('#BtnClose_AddDo2000').prop('disabled', false);
                }
            }
        });
    });


    //Del Item 2000 DO
    $('#Form_DelDo2000').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelDo2000").click(); 
    });

    $("#BtnSave_DelDo2000").click(function () {

        $('#BtnSave_DelDo2000').prop('disabled', true);
        $('#BtnClose_DelDo2000').prop('disabled', true);
        $("#Loading_DelDo2000").show();

        var form_data = new FormData();
        var url = "Pages/AssetManagement/OnSiteRequest/ProsesRequest/Save_FormDelDo2000?nocache=" + new Date();

        //default
        form_data.append('a_TabWindow', $("#TabWindow_FormDelDo2000").val());
        form_data.append('a_IdOnsiteReq', $("#IdOnsiteReq_FormDelDo2000").val());
        form_data.append('a_IdSolusi', $("#IdSolusi_FormDelDo2000").val());

        form_data.append('a_IdProjectLokasiAlat', $("#IdProjectLokasiAlat_FormDelDo2000").val());
        form_data.append('a_IdAssetProject', $("#IdAssetProject_FormDelDo2000").val());
        form_data.append('a_NmAsset', $("#NmAsset_FormDelDo2000").val());

        //content
        form_data.append('a_IdPoReqDt', $("#IdPoReqDt_FormDelDo2000").val());
        
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelDo2000").hide();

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
                    $("#Form_DelDo2000").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelDo2000').prop('disabled', false);
                    $('#BtnClose_DelDo2000').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelDo2000").html(response.pesan).show();
                    $("#Loading_DelDo2000").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelDo2000').prop('disabled', false);
                    $('#BtnClose_DelDo2000').prop('disabled', false);
                }
            }
        });
    });



    //===============> 5000
    //add
    $('#Form_AddDo5000').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddDo5000").click(); 
    });

    $("#BtnSave_AddDo5000").click(function () {

        $('#BtnSave_AddDo5000').prop('disabled', true);
        $('#BtnClose_AddDo5000').prop('disabled', true);
        $("#Loading_AddDo5000").show();

        var form_data = new FormData();
        var url = "Pages/AssetManagement/OnSiteRequest/ProsesRequest/Save_FormAddDo5000?nocache=" + new Date();

        //default
        form_data.append('a_TabWindow', $("#TabWindow_FormAddDo5000").val());
        form_data.append('a_IdOnsiteReq', $("#IdOnsiteReq_FormAddDo5000").val());
        form_data.append('a_IdSolusi', $("#IdSolusi_FormAddDo5000").val());

        //content
        form_data.append('a_KetAlatReqDt', $("#KetAlatReqDt_FormAddDo5000").val());
        form_data.append('a_IdProjectLokasiAlat', $("#IdProjectLokasiAlat_FormAddDo5000").val());

        form_data.append('a_IdAssetProject', $("#IdAssetProject_FormAddDo5000").val());
        form_data.append('a_NmAsset', $("#NmAsset_FormAddDo5000").val());
        
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddDo5000").hide();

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
                    $("#Form_AddDo5000").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddDo5000').prop('disabled', false);
                    $('#BtnClose_AddDo5000').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddDo5000").html(response.pesan).show();
                    $("#Loading_AddDo5000").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddDo5000').prop('disabled', false);
                    $('#BtnClose_AddDo5000').prop('disabled', false);
                }
            }
        });
    });

    //delete
    $('#FormDelDo5000').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddDo5000").click(); 
    });

    $("#BtnSave_DelDo5000").click(function () {

        $('#BtnSave_DelDo5000').prop('disabled', true);
        $('#BtnClose_DelDo5000').prop('disabled', true);
        $("#Loading_DelDo5000").show();

        var form_data = new FormData();
        var url = "Pages/AssetManagement/OnSiteRequest/ProsesRequest/Save_FormDelDo5000?nocache=" + new Date();

        //default
        form_data.append('a_TabWindow', $("#TabWindow_FormDelDo5000").val());
        form_data.append('a_IdOnsiteReq', $("#IdOnsiteReq_FormDelDo5000").val());
        form_data.append('a_IdSolusi', $("#IdSolusi_FormDelDo5000").val());

        form_data.append('a_IdProjectLokasiAlat', $("#IdProjectLokasiAlat_FormDelDo5000").val());
        form_data.append('a_IdAssetProject', $("#IdAssetProject_FormDelDo5000").val());
        form_data.append('a_NmAsset', $("#NmAsset_FormDelDo5000").val());

        //content
        form_data.append('a_IdPoReqDt', $("#IdPoReqDt_FormDelDo5000").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelDo5000").hide();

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
                    $("#Form_DelDo5000").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelDo5000').prop('disabled', false);
                    $('#BtnClose_DelDo5000').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelDo5000").html(response.pesan).show();
                    $("#Loading_DelDo5000").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelDo5000').prop('disabled', false);
                    $('#BtnClose_DelDo5000').prop('disabled', false);
                }
            }
        });
    });


    //==============> 2000 TRANSFER
    $('#Form_AddDo200T').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddDo200T").click(); 
    });

    $("#BtnSave_AddDo200T").click(function () {

        $('#BtnSave_AddDo200T').prop('disabled', true);
        $('#BtnClose_AddDo200T').prop('disabled', true);
        $("#Loading_AddDo200T").show();

        var form_data = new FormData();
        var url = "Pages/AssetManagement/OnSiteRequest/ProsesRequest/Save_FormAddDo200T.php?nocache=" + new Date();

        //default
        form_data.append('a_TabWindow', $("#TabWindow_FormAddDo200T").val());
        form_data.append('a_IdOnsiteReq', $("#IdOnsiteReq_FormAddDo200T").val());
        form_data.append('a_IdSolusi', $("#IdSolusi_FormAddDo200T").val());
        form_data.append('a_IdAssetProject', $("#IdAssetProject_FormAddDo200T").val());
        form_data.append('a_NmAsset', $("#NmAsset_FormAddDo200T").val());
        form_data.append('a_StatusOnsiteReq', $("#StatusOnsiteReq_FormAddDo200T").val());
        

        //content
        form_data.append('a_IdMacHd', $("#IdMacHd_FormAddDo200T").val());
        form_data.append('a_IdProjectLokasiAlat', $("#IdProjectLokasiAlat_FormAddDo200T").val());

        //detai;
        form_data.append('a_JumlahData', $("#JumlahData").val());
        var JumlahDataAjax = $("#JumlahData").val();
        for(k=1; k<=JumlahDataAjax; k++){
            if($("#IdMacDt-"+k).is(":checked"))
                form_data.append('IdMacDt'+k,$("#IdMacDt-"+k).val());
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
                $("#Loading_AddDo200T").hide();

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
                    $("#Form_AddDo200T").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddDo200T').prop('disabled', false);
                    $('#BtnClose_AddDo200T').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddDo200T").html(response.pesan).show();
                    $("#Loading_AddDo200T").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddDo200T').prop('disabled', false);
                    $('#BtnClose_AddDo200T').prop('disabled', false);
                }
            }
        });
    });

    //del
    $('#Form_DelDo200T').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelDo200T").click(); 
    });

    //save del 
    $("#BtnSave_DelDo200T").click(function () {

        $('#BtnSave_DelDo200T').prop('disabled', true);
        $('#BtnClose_DelDo200T').prop('disabled', true);
        $("#Loading_DelDo200T").show();

        var form_data = new FormData();
        var url = "Pages/AssetManagement/OnSiteRequest/ProsesRequest/Save_FormDelDo200T?nocache=" + new Date();

        //default
        form_data.append('a_TabWindow', $("#TabWindow_FormDelDo200T").val());
        form_data.append('a_IdOnsiteReq', $("#IdOnsiteReq_FormDelDo200T").val());
        form_data.append('a_IdSolusi', $("#IdSolusi_FormDelDo200T").val());

        form_data.append('a_IdProjectLokasiAlat', $("#IdProjectLokasiAlat_FormDelDo200T").val());
        form_data.append('a_IdAssetProject', $("#IdAssetProject_FormDelDo200T").val());
        form_data.append('a_NmAsset', $("#NmAsset_FormDelDo200T").val());


        //content
        form_data.append('a_IdMacDt', $("#IdMacDt_FormDelDo200T").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelDo200T").hide();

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
                    $("#Form_DelDo200T").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelDo200T').prop('disabled', false);
                    $('#BtnClose_DelDo200T').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelDo200T").html(response.pesan).show();
                    $("#Loading_DelDo200T").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelDo200T').prop('disabled', false);
                    $('#BtnClose_DelDo200T').prop('disabled', false);
                }
            }
        });
    });
    



});