$(document).ready(function () {

    $("#pesan-sukses").hide();

    //====================> ITEM
        //add
            $('#Form_AddItemBeli').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddItemBeli").click(); 
            });
    
            $("#BtnSave_AddItemBeli").click(function () {
                var form_data = new FormData();
                
                //default
                form_data.append('IdProjectDefault_FormAddItemBeli', $("#IdProjectDefault_FormAddItemBeli").val()); 
                form_data.append('IdSpkAlatbeliHd_FormAddItemBeli', $("#IdSpkAlatbeliHd_FormAddItemBeli").val());
                form_data.append('Asal_FormAddItemBeli', $("#Asal_FormAddItemBeli").val());
                form_data.append('IdTrRapHd_FormAddItemBeli', $("#IdTrRapHd_FormAddItemBeli").val());

                //tele
                form_data.append('TelegramNotif_FormAddItemBeli', $("#TelegramNotif_FormAddItemBeli").val());
                form_data.append('NmProject_FormAddItemBeli', $("#NmProject_FormAddItemBeli").val());


                //isi klasifikasi alat
                form_data.append('IdAssetProject_FormAddItem', $("#IdAssetProject_FormAddItem").val());
                form_data.append('IdMsMainAlat_FormAddItem', $("#IdMsMainAlat_FormAddItem").val());

                form_data.append('IdMsItemSat_FormAddItem', $("#IdMsItemSat_FormAddItem").val());
                form_data.append('Qty_FormAddItem', $("#Qty_FormAddItem").val());
                form_data.append('HargaSatuan_FormAddItem', $("#HargaSatuan_FormAddItem").val());
                form_data.append('Subtotal_FormAddItem', $("#Subtotal_FormAddItem").val());

                form_data.append('IdPph_AddForm', $("#IdPph_AddForm").val());
                form_data.append('IdPpn_AddForm', $("#IdPpn_AddForm").val());
                form_data.append('IdBea_AddForm', $("#IdBea_AddForm").val());
                form_data.append('Uraian_FormAddItem', $("#Uraian_FormAddItem").val());

                //budgeting
                form_data.append('IdTrRapHd_FormAddItem', $("#IdTrRapHd_FormAddItem").val());
                form_data.append('KdMsCoaProjectDt_FormAddItem', $("#KdMsCoaProjectDt_FormAddItem").val());
                form_data.append('HasilValidasiRap_FormAddItem', $("#HasilValidasiRap_FormAddItem").val());
                
                $("#Loading_AddItemBeli").show();

                $.ajax({
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Setup/Save_AddItemBeli.php',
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
                        $("#Loading_AddItemBeli").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_AddItemBeli").modal('hide'); 
                        } else {
                            $("#PesanError_AddItemBeli").html(response.pesan).show();
                            $("#Loading_AddItemBeli").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText);
                    }
                });
            });

        //del
            $('#Form_DelItem').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelItem").click(); 
            }); 
    
            $("#BtnSave_DelItem").click(function () {
                var form_data = new FormData();
                
                //default
                form_data.append('IdProjectDefault_FormDelItem', $("#IdProjectDefault_FormDelItem").val()); 
                form_data.append('IdSpkAlatbeliHd_FormDelItem', $("#IdSpkAlatbeliHd_FormDelItem123").val());
                form_data.append('Asal_FormDelItem', $("#Asal_FormDelItem").val());
                form_data.append('IdTrRapHd_FormDelItem', $("#IdTrRapHd_FormDelItem").val());


                //isi klasifikasi alat
                form_data.append('IdAlatBeliDt_FormDelItem', $("#IdAlatBeliDt_FormDelItem").val());
                form_data.append('IdAssetProject_FormDelItem', $("#IdAssetProject_FormDelItem").val());
                form_data.append('NmAsset_FormDelItem', $("#NmAsset_FormDelItem").val());
                
        
                $("#Loading_DelItem").show();
        
                $.ajax({
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Setup/Save_DelItem.php',
                    cache: false,
                    type: 'POST',
                    data: form_data,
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
                        $("#Loading_DelItem").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_DelItem").modal('hide'); 
                        } else {
                            $("#PesanError_DelItem").html(response.pesan).show();
                            $("#Loading_DelItem").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) { 
                        alert(xhr.responseText);
                    }
                });
            });

    //===================> OTHER COST
        //add
            $('#Form_AddOtherCost').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddOtherCost").click(); 
            });

            $("#BtnSave_AddOtherCost").click(function () {
                var form_data = new FormData();

                //default
                form_data.append('IdPoHd_Default_FormAddCost', $("#IdPoHd_Default_FormAddCost").val());
                form_data.append('IdProject_Default_FormAddCost', $("#IdProject_Default_FormAddCost").val()); 
                form_data.append('Asal_FormAddCost', $("#Asal_FormAddCost").val());
                form_data.append('IdTrRapHd_FormAddCost', $("#IdTrRapHd_FormAddCost").val());

                //tele
                form_data.append('TelegramNotif_FormAddCost', $("#TelegramNotif_FormAddCost").val());
                form_data.append('NmProject_FormAddCost', $("#NmProject_FormAddCost").val());
                
                //content
                form_data.append('IdGeneralCost_FormAddCost', $("#IdGeneralCost_FormAddCost").val());
                form_data.append('JumlahBiayaKotor_FormAddCost', $("#JumlahBiayaKotor_FormAddCost").val());
                form_data.append('IdTax_FormAddCost', $("#IdTax_FormAddCost").val());
                form_data.append('PakaiRap_FormAddCost', $("#PakaiRap_FormAddCost").val()); 
                form_data.append('Ket_FormAddCost', $("#Ket_FormAddCost").val()); 

                form_data.append('NilaiValidasi_FormAddCost', $("#NilaiValidasi_FormAddCost").val()); 
                form_data.append('TotalSummary_FormAddCost', $("#TotalSummary_FormAddCost").val()); 
                form_data.append('TotalThisOrder_FormAddCost', $("#TotalThisOrder_FormAddCost").val()); 

                form_data.append('KdMsCoaProjectDt_FormAddCost', $("#KdMsCoaProjectDt_FormAddCost").val()); 
                form_data.append('IdPph_FormAddCost', $("#IdPph_FormAddCost").val()); 
                

                $("#Loading_AddOtherCost").show();

                $.ajax({
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Setup/Save_OtherCost.php',
                    cache: false,
                    type: 'POST',
                    data: form_data,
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
                        $("#Loading_AddOtherCost").hide();

                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();

                            $("#form input, #form select").val(""); 
                            $("#Form_AddOtherCost").modal('hide'); 
                        } else {
                            $("#PesanError_AddOtherCost").html(response.pesan).show();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });

        //del
            $('#Form_DelOtherCost').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelOtherCost").click(); 
            });
    
            $("#BtnSave_DelOtherCost").click(function () {
                var form_data = new FormData();
    
                //default
                form_data.append('IdPoHd_FormDelOtherCost', $("#IdPoHd_FormDelOtherCost").val());
                form_data.append('IdProject_FormDelOtherCost', $("#IdProject_FormDelOtherCost").val());
                form_data.append('Asal_FormDelOtherCost', $("#Asal_FormDelOtherCost").val());
                form_data.append('IdTrRapHd_FormDelOtherCost', $("#IdTrRapHd_FormDelOtherCost").val());
                
                //content
                form_data.append('IdPoCostDt_FormDelOtherCost', $("#IdPoCostDt_FormDelOtherCost").val());
                form_data.append('NmGeneralCost_FormDelOtherCost', $("#NmGeneralCost_FormDelOtherCost").val());
    
                $("#Loading_DelOtherCost").show();
    
                $.ajax({
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Setup/Save_DelOtherCost.php',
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
                        $("#Loading_DelOtherCost").hide();
    
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
    
                            $("#form input, #form select").val(""); 
                            $("#Form_DelOtherCost").modal('hide'); 
                        } else {
                            $("#PesanError_DelOtherCost").html(response.pesan).show();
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
                var url = "Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Setup/Save_RubahUrut?nocache=" + new Date();

                //default
                form_data.append('a_IdProject', $("#IdProjectDefault_FormRubahUrutan").val()); 
                form_data.append('a_IdSpkAlatbeliHd', $("#IdSpkAlatbeliHd_FormRubahUrutan").val());
                form_data.append('a_Asal', $("#Asal_FormRubahUrutan").val());
                form_data.append('a_IdTrRapHd', $("#IdTrRapHd_FormRubahUrutan").val());

                //content
                form_data.append('a_IdAlatBeliDt', $("#IdAlatBeliDt_FormRubahUrutan").val());
                form_data.append('a_UrutanDt', $("#UrutanDt_FormRubahUrutan").val());
                        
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