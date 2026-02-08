$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add detail
        $('#Form_AddItemSpk').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddItemSpk").click(); 
        });

        $("#BtnSave_AddItemSpk").click(function () {

            $('#BtnSave_AddItemSpk').prop('disabled', true);
            $('#BtnClose_AddItemSpk').prop('disabled', true);
            $("#Loading_AddItemSpk").show();


            var form_data = new FormData();
            var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Setup/Save_AddDetailItemSpk?nocache=" + new Date();

            //default
            form_data.append('IdProjectDefault_FormAddIsiDraft', $("#IdProjectDefault_FormAddIsiDraft").val());
            form_data.append('Asal_FormAddIsiDraft', $("#Asal_FormAddIsiDraft").val());
            form_data.append('IdSpkSewaAlatHd_FormAddIsiDraft', $("#IdSpkSewaAlatHd_FormAddIsiDraft").val());
            form_data.append('AvailBudget_FormAddIsiDraft', $("#AvailBudget_FormAddIsiDraft").val());
            form_data.append('PakaiRap_FormAddIsiDraft', $("#PakaiRap_FormAddIsiDraft").val());
            
            //tele
            form_data.append('TelegramNotif_FormAddIsiDraft', $("#TelegramNotif_FormAddIsiDraft").val());
            form_data.append('NmProjectDefault_FormAddIsiDraft', $("#NmProjectDefault_FormAddIsiDraft").val());

            //content
            form_data.append('NmAlatDt_FormAddIsiDraft', $("#NmAlatDt_FormAddIsiDraft").val());
            form_data.append('QtyAlatDt_FormAddIsiDraft', $("#QtyAlatDt_FormAddIsiDraft").val());
            form_data.append('IdMsItemSat_FormAddIsiDraft', $("#IdMsItemSat_FormAddIsiDraft").val());
            form_data.append('IdPpn_FormAddIsiDraft', $("#IdPpn_FormAddIsiDraft").val());
            form_data.append('IdPph_FormAddIsiDraft', $("#IdPph_FormAddIsiDraft").val());
            form_data.append('DppSatuan_FormAddIsiDraft', $("#DppSatuan_FormAddIsiDraft").val());
            form_data.append('UraianSewaDt_FormAddIsiDraft', $("#UraianSewaDt_FormAddIsiDraft").val());
            form_data.append('KdMsCoaProjectDt_FormAddIsiDraft', $("#KdMsCoaProjectDt_FormAddIsiDraft").val());

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddItemSpk").hide();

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
                        $("#Form_AddItemSpk").modal('hide');
                        $("#form input, #form select").val(""); 

                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddItemSpk').prop('disabled', false);
                        $('#BtnClose_AddItemSpk').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_AddItemSpk").html(response.pesan).show();
                        $("#Loading_AddItemSpk").hide();

                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddItemSpk').prop('disabled', false);
                        $('#BtnClose_AddItemSpk').prop('disabled', false);
                    }
                }
            });

        });

    
    //delete detail
        $('#Form_HapusIsiDraft').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_HapusIsiDraft").click(); 
        });
    
        $("#BtnSave_HapusIsiDraft").click(function () {
            var form_data = new FormData();

            //default
            form_data.append('IdProjectDefault_FormHapusIsiDraft', $("#IdProjectDefault_FormHapusIsiDraft").val());
            form_data.append('Asal_FormHapusIsiDraft', $("#Asal_FormHapusIsiDraft").val());
            form_data.append('IdSpkSewaAlatHd_FormHapusIsiDraft', $("#IdSpkSewaAlatHd_FormHapusIsiDraft").val());
            form_data.append('AvailBudget_FormHapusIsiDraft', $("#AvailBudget_FormHapusIsiDraft").val());
            form_data.append('PakaiRap_FormHapusIsiDraft', $("#PakaiRap_FormHapusIsiDraft").val());
            

            //tele
            form_data.append('TelegramNotif_FormHapusIsiDraft', $("#TelegramNotif_FormHapusIsiDraft").val());
            form_data.append('NmProjectDefault_FormHapusIsiDraft', $("#NmProjectDefault_FormHapusIsiDraft").val());

            //content
            form_data.append('IdSpkSewaDt_FormHapusIsiDraft', $("#IdSpkSewaDt_FormHapusIsiDraft").val());
            form_data.append('NmAlatSewaDt_FormHapusIsiDraft', $("#NmAlatSewaDt_FormHapusIsiDraft").val());
            

            $("#Loading_HapusIsiDraft").show();

            $.ajax({
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Setup/Save_HapusIsiDraft.php',
                cache: false,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                beforeSend: function (e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function (response) { 
                    $("#Loading_HapusIsiDraft").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_HapusIsiDraft").modal('hide'); 
                    } else {
                        $("#PesanError_HapusIsiDraft").html(response.pesan).show();
                        $("#Loading_HapusIsiDraft").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //rubah urut
            $('#Form_RubahUrutan').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_RubahUrutan").click(); 
            });

            $("#BtnSave_RubahUrutan").click(function () {
                $('#BtnSave_RubahUrutan').prop('disabled', true);
                $('#BtnClose_RubahUrutan').prop('disabled', true);
                $("#Loading_RubahUrutan").show();

                var form_data = new FormData();

                //url form no cache
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Setup/Save_RubahUrut?nocache=" + new Date();

                //default
                form_data.append('a_IdProject', $("#IdProjectDefault_FormRubahUrutan").val()); 
                form_data.append('a_IdSpkSewaAlatHd', $("#IdSpkSewaAlatHd_FormRubahUrutan").val());
                form_data.append('a_Asal', $("#Asal_FormRubahUrutan").val());
                form_data.append('a_PakaiRap', $("#PakaiRap_FormRubahUrutan").val());
                form_data.append('a_AvailBudget', $("#AvailBudget_FormRubahUrutan").val());
                
                //content
                form_data.append('a_IdSpkSewaDt', $("#IdSpkSewaDt_FormRubahUrutan").val());
                form_data.append('a_UrutanDt', $("#UrutanDt_FormRubahUrutan").val());
                form_data.append('a_NmAlatSewaDt', $("#NmAlatSewaDt_FormRubahUrutan").val());

                
                        
                $.ajax({
                    cache: false,
                    url: url,
                    type: 'POST',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) { 
                        $("#Loading_RubahUrutan").hide();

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
                            $("#Form_RubahUrutan").modal('hide');
                            $("#form input, #form select").val(""); 

                            //mengaktifkan kembali tombol
                            $('#BtnSave_RubahUrutan').prop('disabled', false);
                            $('#BtnClose_RubahUrutan').prop('disabled', false);
                            
                        } else {
                            $("#PesanError_RubahUrutan").html(response.pesan).show();
                            $("#Loading_RubahUrutan").hide();

                            //mengaktifkan kembali tombol
                            $('#BtnSave_RubahUrutan').prop('disabled', false);
                            $('#BtnClose_RubahUrutan').prop('disabled', false);
                        }
                    }
                });
            });

});