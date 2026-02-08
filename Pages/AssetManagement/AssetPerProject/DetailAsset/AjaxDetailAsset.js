$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add spec
        $('#Form_AddSpec').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddSpec").click(); 
        });
    
        $("#BtnSave_AddSpec").click(function () {
            var data = new FormData();
                
            //defauilt
            data.append('IdProjectDefault_FormAddSpec', $("#IdProjectDefault_FormAddSpec").val());
            data.append('IdAssetProject_FormAddSpec', $("#IdAssetProject_FormAddSpec").val());
            
            //konten
            data.append('Brand_FormAddSpec', $("#Brand_FormAddSpec").val());
            data.append('Model_FormAddSpec', $("#Model_FormAddSpec").val());
            data.append('Color_FormAddSpec', $("#Color_FormAddSpec").val());
            data.append('BahanBakar_FormAddSpec', $("#BahanBakar_FormAddSpec").val());
            data.append('Dimensi_FormAddSpec', $("#Dimensi_FormAddSpec").val());
            data.append('KetAssetSpec_FormAddSpec', $("#KetAssetSpec_FormAddSpec").val());
            data.append('NoUnit_FormAddSpec', $("#NoUnit_FormAddSpec").val());
            data.append('NoRangka_FormAddSpec', $("#NoRangka_FormAddSpec").val());
            data.append('NoMesin_FormAddSpec', $("#NoMesin_FormAddSpec").val());

            data.append('a_NoPol', $("#NoPol_FormAddSpec").val());

    
            $("#Loading_AddSpec").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/AssetPerProject/DetailAsset/Spec/Save_AddSpec.php',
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
                    $("#Loading_AddSpec").hide();
    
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
                        $("#Form_AddSpec").modal('hide'); 
                    } else {
                        $("#PesanError_AddSpec").html(response.pesan).show();
                        $("#Loading_AddSpec").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });
    
    //edit spec
        $('#Form_EditSpec').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditSpec").click(); 
        });

        $("#BtnSave_EditSpec").click(function () {
            var data = new FormData();
                
            //defauilt
            data.append('IdProjectDefault_FormEditSpec', $("#IdProjectDefault_FormEditSpec").val());
            data.append('IdAssetProject_FormEditSpec', $("#IdAssetProject_FormEditSpec").val());

            //konten
            data.append('IdAssetSpec_FormEditSpec', $("#IdAssetSpec_FormEditSpec").val());
            data.append('Brand_FormEditSpec', $("#Brand_FormEditSpec").val());
            data.append('Model_FormEditSpec', $("#Model_FormEditSpec").val());
            data.append('Color_FormEditSpec', $("#Color_FormEditSpec").val());
            data.append('BahanBakar_FormEditSpec', $("#BahanBakar_FormEditSpec").val());
            data.append('Dimensi_FormEditSpec', $("#Dimensi_FormEditSpec").val());
            data.append('KetAssetSpec_FormEditSpec', $("#KetAssetSpec_FormEditSpec").val());
            data.append('NoUnit_FormEditSpec', $("#NoUnit_FormEditSpec").val());
            data.append('NoRangka_FormEditSpec', $("#NoRangka_FormEditSpec").val());
            data.append('NoMesin_FormEditSpec', $("#NoMesin_FormEditSpec").val());
            data.append('a_NoPol', $("#NoPol_FormEditSpec").val());
            

            $("#Loading_EditSpec").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/AssetPerProject/DetailAsset/Spec/Save_EditSpec.php',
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
                    $("#Loading_EditSpec").hide();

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
                        $("#Form_EditSpec").modal('hide'); 
                    } else {
                        $("#PesanError_EditSpec").html(response.pesan).show();
                        $("#Loading_EditSpec").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });
    
    //edit overview
        $('#Form_EditOver').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditOver").click(); 
        });
    
        $("#BtnSave_EditOver").click(function () {
            var data = new FormData();
                
            //defauilt
            data.append('IdProjectDefault_FormEditOver', $("#IdProjectDefault_FormEditOver").val());
            data.append('IdAssetProject_FormEditOver', $("#IdAssetProject_FormEditOver").val());

            //konten
            data.append('NmAsset_FormEditOver', $("#NmAsset_FormEditOver").val());

            $("#Loading_EditOver").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/AssetPerProject/DetailAsset/Overview/Save_EditOver.php',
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
                    $("#Loading_EditOver").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_EditOver").modal('hide'); 
                    } else {
                        $("#PesanError_EditOver").html(response.pesan).show();
                        $("#Loading_EditOver").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });
    
    //ADD PHOTO
        $('#Form_AddPic').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddPic").click(); 
        });
    
        $("#BtnSave_AddPic").click(function () {
            var data = new FormData();
                
            //defauilt
            data.append('IdProjectDefault_FormAddPic', $("#IdProjectDefault_FormAddPic").val());
            data.append('IdAssetProject_FormAddPic', $("#IdAssetProject_FormAddPic").val());

            //konten
            data.append('NmAsset_FormAddPic', $("#NmAsset_FormAddPic").val());
            data.append('Foto_FormAddPic', $("#Foto_FormAddPic")[0].files[0]);

            $("#Loading_AddPic").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/AssetPerProject/DetailAsset/Overview/Save_AddPic.php',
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
                    $("#Loading_AddPic").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddPic").modal('hide'); 
                    } else {
                        $("#PesanError_AddPic").html(response.pesan).show();
                        $("#Loading_AddPic").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });
    
    //DEL FOTO
        $('#Form_DelPic').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelPic").click(); 
        });

        $("#BtnSave_DelPic").click(function () {
            var data = new FormData();
                
            //defauilt
            data.append('IdProjectDefault_FormDelPic', $("#IdProjectDefault_FormDelPic").val());
            data.append('IdAssetProject_FormDelPic', $("#IdAssetProject_FormDelPic").val());

            //konten
            data.append('IdAssetFoto_FormDelPic', $("#IdAssetFoto_FormDelPic").val());
            data.append('Foto_FormDelPic', $("#Foto_FormDelPic").val());

            $("#Loading_DelPic").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/AssetPerProject/DetailAsset/Overview/Save_DelPic.php',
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
                    $("#Loading_DelPic").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelPic").modal('hide'); 
                    } else {
                        $("#PesanError_DelPic").html(response.pesan).show();
                        $("#Loading_DelPic").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });
    
    //ADD ACCOUNTING
        $('#Form_AddAcc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddAcc").click(); 
        });
        
        $("#BtnSave_AddAcc").click(function () {
            var data = new FormData();
                
            //defauilt
            data.append('IdProjectDefault_FormAddAcc', $("#IdProjectDefault_FormAddAcc").val());
            data.append('IdAssetProject_FormAddAcc', $("#IdAssetProject_FormAddAcc").val());

            //konten
            data.append('NmAsset_FormAddAcc', $("#NmAsset_FormAddAcc").val());
            data.append('IdMsAssetGroup_FormAddAcc', $("#IdMsAssetGroup_FormAddAcc").val());
            data.append('KdCoaDetail_FormAddAcc', $("#KdCoaDetail_FormAddAcc").val());

            $("#Loading_AddAcc").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/AssetPerProject/DetailAsset/Accounting/Save_AddAcc.php',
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
                    $("#Loading_AddAcc").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddAcc").modal('hide'); 
                    } else {
                        $("#PesanError_AddAcc").html(response.pesan).show();
                        $("#Loading_AddAcc").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });

    //EDUIT ACCOUNTING
        $('#Form_EditAcc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditAcc").click(); 
        });

        $("#BtnSave_EditAcc").click(function () {
            var data = new FormData();
                
            //defauilt
            data.append('IdProjectDefault_FormEditAcc', $("#IdProjectDefault_FormEditAcc").val());
            data.append('IdAssetProject_FormEditAcc', $("#IdAssetProject_FormEditAcc").val());

            //konten
            data.append('NmAsset_FormEditAcc', $("#NmAsset_FormEditAcc").val());
            data.append('IdMsAssetGroup_FormEditAcc', $("#IdMsAssetGroup_FormEditAcc").val());
            data.append('KdCoaDetail_FormEditAcc', $("#KdCoaDetail_FormEditAcc").val());

            $("#Loading_EditAcc").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/AssetPerProject/DetailAsset/Accounting/Save_EditAcc.php',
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
                    $("#Loading_EditAcc").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_EditAcc").modal('hide'); 
                    } else {
                        $("#PesanError_EditAcc").html(response.pesan).show();
                        $("#Loading_EditAcc").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });

    //LOCK ASSET
        $('#Form_LockAsset').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_LockAsset").click(); 
        });

        $("#BtnSave_LockAsset").click(function () {
            var data = new FormData();

            if($("#CheckDulu_FormLockAsset").is(":checked"))
                data.append('CheckDulu_FormLockAsset', $("#CheckDulu_FormLockAsset").val());
                
            //defauilt
            data.append('IdProjectDefault_FormLockAsset', $("#IdProjectDefault_FormLockAsset").val());
            data.append('IdAssetProject_FormLockAsset', $("#IdAssetProject_FormLockAsset").val());

            //konten
            data.append('NmAsset_FormLockAsset', $("#NmAsset_FormLockAsset").val());
            data.append('TanggalPerolehan_FormLockAsset', $("#TanggalPerolehan_FormLockAsset").val());
            data.append('HargaPerolehanLock_FormLockAsset', $("#HargaPerolehanLock_FormLockAsset").val());

            $("#Loading_LockAsset").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/AssetPerProject/DetailAsset/Save_LockAsset.php',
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
                    $("#Loading_LockAsset").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_LockAsset").modal('hide'); 
                    } else {
                        $("#PesanError_LockAsset").html(response.pesan).show();
                        $("#Loading_LockAsset").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });


    //LOCATION
        $('#Form_AddLoc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddLoc").click(); 
        });

        
        $("#BtnSave_AddLoc").click(function () {
            $('#BtnSave_AddLoc').prop('disabled', true);
            $('#BtnClose_AddLoc').prop('disabled', true);
            $("#Loading_AddLoc").show();

            var form_data = new FormData();
            var url = "Pages/AssetManagement/AssetPerProject/DetailAsset/Location/SaveLoc?nocache=" + new Date();

             //defauilt
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddLoc").val());
            form_data.append('a_IdAssetProject', $("#IdAssetProject_FormAddLoc").val());

             //konten
            form_data.append('a_NmAsset', $("#NmAsset_FormAddLoc").val());
            form_data.append('a_IdProjectLokasiAlat', $("#IdProjectLokasiAlat_FormAddLoc").val());

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddLoc").hide();
    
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
                        $("#Form_AddLoc").modal('hide');
                        $("#form input, #form select").val(""); 
    
                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddLoc').prop('disabled', false);
                        $('#BtnClose_AddLoc').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_AddLoc").html(response.pesan).show();
                        $("#Loading_AddLoc").hide();
    
                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddLoc').prop('disabled', false);
                        $('#BtnClose_AddLoc').prop('disabled', false);
                    }
                }
            });


        });


    //REMINDER
        //add
        $('#Form_AddReminder').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddReminder").click(); 
        });

        $("#BtnSave_AddReminder").click(function () {
            $('#BtnSave_AddReminder').prop('disabled', true);
            $('#BtnClose_AddReminder').prop('disabled', true);
            $("#Loading_AddReminder").show();

            var form_data = new FormData();
            var url = "Pages/AssetManagement/AssetPerProject/DetailAsset/Reminder/Save_AddReminder?nocache=" + new Date();

             //defauilt
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddReminder").val());
            form_data.append('a_IdAssetProject', $("#IdAssetProject_FormAddReminder").val());

             //konten
            form_data.append('a_NmAsset', $("#NmAsset_FormAddReminder").val());
            form_data.append('a_TglReminder', $("#TglReminder_FormAddReminder").val());
            form_data.append('a_IdTipeReminder', $("#IdTipeReminder_FormAddReminder").val());
            form_data.append('a_KetReminder', $("#KetReminder_FormAddReminder").val());

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddReminder").hide();
    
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
                        $("#Form_AddReminder").modal('hide');
                        $("#form input, #form select").val(""); 
    
                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddReminder').prop('disabled', false);
                        $('#BtnClose_AddReminder').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_AddReminder").html(response.pesan).show();
                        $("#Loading_AddReminder").hide();
    
                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddReminder').prop('disabled', false);
                        $('#BtnClose_AddReminder').prop('disabled', false);
                    }
                }
            });


        });

        //del
        $('#Form_DelReminder').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelReminder").click(); 
        });

        $("#BtnSave_DelReminder").click(function () {
            $('#BtnSave_DelReminder').prop('disabled', true);
            $('#BtnClose_DelReminder').prop('disabled', true);
            $("#Loading_DelReminder").show();

            var form_data = new FormData();
            var url = "Pages/AssetManagement/AssetPerProject/DetailAsset/Reminder/Save_DelReminder?nocache=" + new Date();

             //defauilt
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormDelReminder").val());
            form_data.append('a_IdAssetProject', $("#IdAssetProject_FormDelReminder").val());

             //konten
            form_data.append('a_NmAsset', $("#NmAsset_FormDelReminder").val());
            form_data.append('a_TglReminder', $("#TglReminder_FormDelReminder").val());
            form_data.append('a_IdReminderHd', $("#IdReminderHd_FormDelReminder").val());
            
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_DelReminder").hide();
    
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
                        $("#Form_DelReminder").modal('hide');
                        $("#form input, #form select").val(""); 
    
                        //mengaktifkan kembali tombol
                        $('#BtnSave_DelReminder').prop('disabled', false);
                        $('#BtnClose_DelReminder').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_DelReminder").html(response.pesan).show();
                        $("#Loading_DelReminder").hide();
    
                        //mengaktifkan kembali tombol
                        $('#BtnSave_DelReminder').prop('disabled', false);
                        $('#BtnClose_DelReminder').prop('disabled', false);
                    }
                }
            });
        });

        //update
        $('#Form_EditReminder').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditReminder").click(); 
        });

        $("#BtnSave_EditReminder").click(function () {
            $('#BtnSave_EditReminder').prop('disabled', true);
            $('#BtnClose_EditReminder').prop('disabled', true);
            $("#Loading_EditReminder").show();

            var form_data = new FormData();
            var url = "Pages/AssetManagement/AssetPerProject/DetailAsset/Reminder/Save_EditReminder?nocache=" + new Date();

             //defauilt
            form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormEditReminder").val());
            form_data.append('a_IdAssetProject', $("#IdAssetProject_FormEditReminder").val());

             //konten
            form_data.append('a_NmAsset', $("#NmAsset_FormEditReminder").val());
            form_data.append('a_TglReminder', $("#TglReminder_FormEditReminder").val());
            form_data.append('a_IdReminderHd', $("#IdReminderHd_FormEditReminder").val());

            form_data.append('a_TglReminder', $("#TglReminder_FormEditReminder").val());
            form_data.append('a_KetReminder', $("#KetReminder_FormEditReminder").val());
            form_data.append('a_Aktif', $("#Aktif_FormEditReminder").val());
            
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_EditReminder").hide();
    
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
                        $("#Form_EditReminder").modal('hide');
                        $("#form input, #form select").val(""); 
    
                        //mengaktifkan kembali tombol
                        $('#BtnSave_EditReminder').prop('disabled', false);
                        $('#BtnClose_EditReminder').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_EditReminder").html(response.pesan).show();
                        $("#Loading_EditReminder").hide();
    
                        //mengaktifkan kembali tombol
                        $('#BtnSave_EditReminder').prop('disabled', false);
                        $('#BtnClose_EditReminder').prop('disabled', false);
                    }
                }
            });
        });
        
        
        //DISPOSAL
            //add
            $('#Form_AddDisposal').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddDisposal").click(); 
            });
    
            $("#BtnSave_AddDisposal").click(function () {
                $('#BtnSave_AddDisposal').prop('disabled', true);
                $('#BtnClose_AddDisposal').prop('disabled', true);
                $("#Loading_AddDisposal").show();
    
                var form_data = new FormData();
                var url = "Pages/AssetManagement/AssetPerProject/DetailAsset/Disposal/Save_disposal?nocache=" + new Date();
    
                 //defauilt
                form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormAddDisposal").val());
                form_data.append('a_IdAssetProject', $("#IdAssetProject_FormAddDisposal").val());
    
                 //konten
                form_data.append('a_NmAsset', $("#NmAsset_FormAddDisposal").val());
                form_data.append('a_KetReq', $("#KetReq_FormAddDisposal").val());
    
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_AddDisposal").hide();
        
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
                            $("#Form_AddDisposal").modal('hide');
                            $("#form input, #form select").val(""); 
        
                            //mengaktifkan kembali tombol
                            $('#BtnSave_AddDisposal').prop('disabled', false);
                            $('#BtnClose_AddDisposal').prop('disabled', false);
                            
                        } else {
                            $("#PesanError_AddDisposal").html(response.pesan).show();
                            $("#Loading_AddDisposal").hide();
        
                            //mengaktifkan kembali tombol
                            $('#BtnSave_AddDisposal').prop('disabled', false);
                            $('#BtnClose_AddDisposal').prop('disabled', false);
                        }
                    }
                });
            });
    
            //delete
            $('#Form_DelDisposal').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelDisposal").click(); 
            });
    
            $("#BtnSave_DelDisposal").click(function () {
                $('#BtnSave_DelDisposal').prop('disabled', true);
                $('#BtnClose_DelDisposal').prop('disabled', true);
                $("#Loading_DelDisposal").show();
    
                var form_data = new FormData();
                var url = "Pages/AssetManagement/AssetPerProject/DetailAsset/Disposal/Save_Deldisposal?nocache=" + new Date();
    
                 //defauilt
                form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormDelDisposal").val());
                form_data.append('a_IdAssetProject', $("#IdAssetProject_FormDelDisposal").val());
    
                 //konten
                form_data.append('a_NmAsset', $("#NmAsset_FormDelDisposal").val());
                form_data.append('a_KetReq', $("#KetReq_FormDelDisposal").val());
                form_data.append('a_IdDisposalHd', $("#IdDisposalHd_FormDelDisposal").val());
    
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_DelDisposal").hide();
        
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
                            $("#Form_DelDisposal").modal('hide');
                            $("#form input, #form select").val(""); 
        
                            //mengaktifkan kembali tombol
                            $('#BtnSave_DelDisposal').prop('disabled', false);
                            $('#BtnClose_DelDisposal').prop('disabled', false);
                            
                        } else {
                            $("#PesanError_DelDisposal").html(response.pesan).show();
                            $("#Loading_DelDisposal").hide();
        
                            //mengaktifkan kembali tombol
                            $('#BtnSave_DelDisposal').prop('disabled', false);
                            $('#BtnClose_DelDisposal').prop('disabled', false);
                        }
                    }
                });
            });
    
            //Posting
            $('#Form_PostDisposal').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_PostDisposal").click(); 
            });
    
            $("#BtnSave_PostDisposal").click(function () {
                $('#BtnSave_PostDisposal').prop('disabled', true);
                $('#BtnClose_PostDisposal').prop('disabled', true);
                $("#Loading_PostDisposal").show();
    
                var form_data = new FormData();
                var url = "Pages/AssetManagement/AssetPerProject/DetailAsset/Disposal/Save_PostDisposal?nocache=" + new Date();
    
                 //defauilt
                form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormPostDisposal").val());
                form_data.append('a_IdAssetProject', $("#IdAssetProject_FormPostDisposal").val());
    
                 //konten
                form_data.append('a_NmAsset', $("#NmAsset_FormPostDisposal").val());
                form_data.append('a_KetReq', $("#KetReq_FormPostDisposal").val());
                form_data.append('a_IdDisposalHd', $("#IdDisposalHd_FormPostDisposal").val());
    
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_DelDisposal").hide();
        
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
                            $("#Form_PostDisposal").modal('hide');
                            $("#form input, #form select").val(""); 
        
                            //mengaktifkan kembali tombol
                            $('#BtnSave_PostDisposal').prop('disabled', false);
                            $('#BtnClose_PostDisposal').prop('disabled', false);
                            
                        } else {
                            $("#PesanError_PostDisposal").html(response.pesan).show();
                            $("#Loading_PostDisposal").hide();
        
                            //mengaktifkan kembali tombol
                            $('#BtnSave_PostDisposal').prop('disabled', false);
                            $('#BtnClose_PostDisposal').prop('disabled', false);
                        }
                    }
                });
            });

        











    });