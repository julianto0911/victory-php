$(document).ready(function () {

    $("#pesan-sukses").hide();

    //DOCUMENTATION
        //Add Document
        $('#Form_AddDoc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddDoc").click(); 
        });

        $("#BtnSave_AddDoc").click(function () {
            var data = new FormData();

            //defauilet
            data.append('a_IdMvb', $("#IdMvb_FormAddDoc").val());
            data.append('a_TabWindow', $("#TabWindow_FormAddDoc").val());

            //content
            data.append('a_IdProject', $("#IdProject_FormAddDoc").val());
            data.append('IdMsDoc_FormAddDoc', $("#IdMsDoc_FormAddDoc").val());
            data.append('Foto_FormAddDoc', $("#Foto_FormAddDoc")[0].files[0]);

            data.append('a_KetUpload', $("#KetUpload_FormAddDoc").val());


            $("#Loading_AddDoc").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/ManualBills/List/DetailTransaksi/Dokumentasi/Save_AddDoc.php',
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
                    $("#Loading_AddDoc").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddDoc").modal('hide'); 
                    } else {
                        $("#PesanError_AddDoc").html(response.pesan).show();
                        $("#Loading_AddDoc").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //Delete Document
        $('#Form_DelDoc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelDoc").click(); 
        });

        $("#BtnSave_DelDoc").click(function () {
            var data = new FormData();

            //defauilet
            data.append('a_IdMvb', $("#IdMvb_FormDelDoc").val());
            data.append('a_TabWindow', $("#TabWindow_FormDelDoc").val());
            
            //content
            data.append('a_IdProject', $("#IdProjectDefault_FormDelDoc").val());
            data.append('IdMsDoc_FormDelDoc', $("#IdMsDoc_FormDelDoc").val());
            data.append('FileLokasi_FormDelDoc', $("#FileLokasi_FormDelDoc").val());
            data.append('NmFile_FormDelDoc', $("#NmFile_FormDelDoc").val());
            data.append('IdTrUpload_FormDelDoc', $("#IdTrUpload_FormDelDoc").val());


            $("#Loading_DelDoc").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/ManualBills/List/DetailTransaksi/Dokumentasi/Save_DelDoc.php',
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
                    $("#Loading_DelDoc").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelDoc").modal('hide'); 
                    } else {
                        $("#PesanError_DelDoc").html(response.pesan).show();
                        $("#Loading_DelDoc").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

    //TAX
        //add new tax
        $('#Form_AddTax').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddTax").click(); 
        });
        
        $("#BtnSave_AddTax").click(function () {
            var data = new FormData();

            //defauilet
            data.append('a_IdMvb', $("#IdMvb_FormAddTax").val());
            data.append('a_TabWindow', $("#TabWindow_FormAddTax").val());

            //content
            data.append('a_IdProject', $("#IdProject_FormAddTax").val());
            data.append('a_NoFp', $("#NoFp_FormAddTax").val());
            data.append('a_TglFaktur', $("#TglFaktur_FormAddTax").val());
            data.append('a_IdTax', $("#IdTax_FormAddTax").val());
            data.append('a_NoDoc', $("#NoDoc_FormAddTax").val());
            data.append('a_Amount', $("#Amount_FormAddTax").val());
            data.append('a_TotalDpp', $("#TotalDpp_FormAddTax").val());

            data.append('a_TotalDppLain', $("#TotalDppLain_FormAddTax").val());

            $("#Loading_AddTax").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/ManualBills/List/DetailTransaksi/Tax/Save_AddTax.php',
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
                    $("#Loading_AddTax").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddTax").modal('hide'); 
                    } else {
                        $("#PesanError_AddTax").html(response.pesan).show();
                        $("#Loading_AddTax").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //Delete tax
        $('#Form_DelTax').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelTax").click(); 
        });
        
        $("#BtnSave_DelTax").click(function () {
            var data = new FormData();

            //defauilet
            data.append('a_IdMvb', $("#IdMvb_FormDelTax").val());
            data.append('a_TabWindow', $("#TabWindow_FormDelTax").val());

            //content
            data.append('a_NoFp', $("#NoFp_FormDelTax").val());
            data.append('a_IdTaxHd', $("#IdTaxHd_FormDelTax").val());
            

            $("#Loading_DelTax").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/ManualBills/List/DetailTransaksi/Tax/Save_DelTax.php',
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
                    $("#Loading_DelTax").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelTax").modal('hide'); 
                    } else {
                        $("#PesanError_DelTax").html(response.pesan).show();
                        $("#Loading_DelTax").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //edit tax allocate
        $('#Form_EditTax').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditTax").click(); 
        });

        $("#BtnSave_EditTax").click(function () {
            var data = new FormData();

            //defauilet
            data.append('a_IdProjectDefault', $("#IdProjectDefault_FormEditTax").val());
            data.append('a_AsalTransaksi', $("#AsalTransaksi_FormEditTax").val());
            data.append('a_IdPoHd', $("#IdPoHd_FormEditTax").val());

            //cpntent
            data.append('a_ComInv', $("#ComInv_FormEditTax").val());
            data.append('a_TglFaktur', $("#TglFaktur_FormEditTax").val());
            data.append('a_IdTaxHd', $("#IdTaxHd_FormEditTax").val());
            data.append('a_TaxAllocate', $("#TaxAllocate_FormEditTax").val());
            data.append('a_NoFaktur', $("#NoFaktur_FormEditTax").val());

            $("#Loading_EditTax").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/ManualBills/List/DetailTransaksi/Tax/Save_EditTax.php',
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
                    $("#Loading_EditTax").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
                        $("#form input, #form select").val(""); 
                        $("#Form_EditTax").modal('hide'); 
                    } else {
                        $("#PesanError_EditTax").html(response.pesan).show();
                        $("#Loading_EditTax").hide();
                    }
                },
                /*
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
                */
            });
        });

        //posting
        $('#Form_PostTax').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostTax").click(); 
        });

        $("#BtnSave_PostTax").click(function () {
            var data = new FormData();

            //defauilet
            data.append('a_IdProjectDefault', $("#IdProjectDefault_FormPostTax").val());
            data.append('a_AsalTransaksi', $("#AsalTransaksi_FormPostTax").val());
            data.append('a_IdPoHd', $("#IdPoHd_FormPostTax").val());

            //cpntent
            data.append('a_ComInv', $("#ComInv_FormPostTax").val());
            data.append('a_TglFaktur', $("#TglFaktur_FormPostTax").val());
            data.append('a_IdTaxHd', $("#IdTaxHd_FormPostTax").val());
            data.append('a_TaxAllocate', $("#TaxAllocate_FormPostTax").val());
            data.append('a_NoFaktur', $("#NoFaktur_FormPostTax").val());

            $("#Loading_PostTax").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/ManualBills/List/DetailTransaksi/Tax/Save_PostTax.php',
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
                    $("#Loading_PostTax").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
                        $("#form input, #form select").val(""); 
                        $("#Form_PostTax").modal('hide'); 
                    } else {
                        $("#PesanError_PostTax").html(response.pesan).show();
                        $("#Loading_PostTax").hide();
                    }
                },
                /*
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
                */
            });
        });


    //SETTING
        //Void transaksi
        $('#Form_VoidMvb').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_VoidMvb").click(); 
        });

        $("#BtnSave_VoidMvb").click(function () {
            var form_data = new FormData();
    
            //url form no cache
            var url = "Pages/Finance/ManualBills/List/DetailTransaksi/Setting/Save_void.php?nocache=" + new Date();

            if($("#CheckDulu").is(":checked"))
                form_data.append('a_CheckDulu', $("#CheckDulu").val());
            
            //defauilet
            form_data.append('a_IdMvb', $("#IdMvb_FormVoidMvb").val());
            form_data.append('a_TabWindow', $("#TabWindow_FormVoidMvb").val());
                
            //content
            form_data.append('a_InputByDba', $("#InputByDba_FormVoidMvb").val());
            form_data.append('a_PostByDba', $("#PostByDba_FormVoidMvb").val());
            form_data.append('a_KpiScore', $("#KpiScore_FormVoidMvb").val());
            form_data.append('a_AlasanVoid', $("#AlasanVoid_FormVoidMvb").val());
    
            $("#Loading_VoidMvb").show();
    
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_VoidMvb").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_VoidMvb").modal('hide'); 
                    } else {
                        $("#PesanError_VoidMvb").html(response.pesan).show();
                        $("#Loading_VoidMvb").hide();
                    }
                }
            });
        });


    //RETURN
        //Add
        $('#Form_AddReturn').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddReturn").click(); 
        });

        $("#BtnSave_AddReturn").click(function () {

            $("#Loading_AddReturn").show();

            var form_data = new FormData();
            var url = "Pages/Finance/ManualBills/List/DetailTransaksi/Return/Save_AddReturn?nocache=" + new Date();
            
            
            //defauilet
            form_data.append('a_IdMvb', $("#IdMvb_FormAddReturn").val());
            form_data.append('a_TabWindow', $("#TabWindow_FormAddReturn").val());
                
            //content detail
            form_data.append('JumlahDataKirim', $("#JumlahDataKirim").val());
            var JumlahDataAjax = $("#JumlahDataKirim").val();

            for(i=0; i<JumlahDataAjax; i++){
                form_data.append('IdReturDtKirim'+i, $("#IdReturDtKirim-"+i).val());
                form_data.append('KdCoaDetailKirim'+i, $("#KdCoaDetailKirim-" + i).val());
                form_data.append('NmDetailMvbKirim'+i, $("#NmDetailMvbKirim-" + i).val());
                form_data.append('DppReturDtKirim'+i, $("#DppReturDtKirim-" + i).val());
                form_data.append('IdPpnKirim'+i, $("#IdPpnKirim-" + i).val());
                form_data.append('IdPphKirim'+i, $("#IdPphKirim-" + i).val());
                form_data.append('NilaiPpnKirim'+i, $("#NilaiPpnKirim-" + i).val());
                form_data.append('NilaiPphKirim'+i, $("#NilaiPphKirim-" + i).val());
                form_data.append('SubtotalReturKirim'+i, $("#SubtotalReturKirim-" + i).val());
                form_data.append('KdMsCoaProjectDtKirim'+i, $("#KdMsCoaProjectDtKirim-" + i).val());
                form_data.append('DppLainReturDtKirim'+i, $("#DppLainReturDtKirim-" + i).val());
            }

            form_data.append('a_RtrDate', $("#RtrDate_FormAddReturn").val());
            form_data.append('a_KetReturBill', $("#KetReturBill_FormAddReturn").val());

            form_data.append('a_DppReturKirim', $("#DppReturKirim").val());
            form_data.append('a_NilaiPpnReturKirim', $("#NilaiPpnReturKirim").val());
            form_data.append('a_NilaiPphReturKirim', $("#NilaiPphReturKirim").val());
            form_data.append('a_DppLainReturKirim', $("#DppLainReturKirim").val());
            form_data.append('a_TotalRefundKirim', $("#TotalRefundKirim").val());
    
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddReturn").hide();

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
                        $("#Form_AddReturn").modal('hide');
                        $("#form input, #form select").val(""); 

                        //mengaktifkan kembali tombol
                        //$('#BtnSave_VoidPayment').prop('disabled', false);
                        //$('#BtnClose_VoidPayment').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_AddReturn").html(response.pesan).show();
                        $("#Loading_AddReturn").hide();

                        //mengaktifkan kembali tombol
                        //$('#BtnSave_VoidPayment').prop('disabled', false);
                        //$('#BtnClose_VoidPayment').prop('disabled', false);
                    }
                }
            });
        });

        //delete
        $('#Form_DelReturn').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelReturn").click(); 
        });

        $("#BtnSave_DelReturn").click(function () {

            $("#Loading_DelReturn").show();

            var form_data = new FormData();
            var url = "Pages/Finance/ManualBills/List/DetailTransaksi/Return/Save_DelReturn?nocache=" + new Date();
            
            //defauilet
            form_data.append('a_IdMvb', $("#IdMvb_FormDelReturn").val());
            form_data.append('a_TabWindow', $("#TabWindow_FormDelReturn").val());
                
            //content detail
            form_data.append('a_IdProject', $("#IdProject_FormDelReturn").val());
            form_data.append('a_IdReturBillHd', $("#IdReturBillHd_FormDelReturn").val());
    
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_DelReturn").hide();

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
                        $("#Form_DelReturn").modal('hide');
                        $("#form input, #form select").val(""); 

                        //mengaktifkan kembali tombol
                        //$('#BtnSave_VoidPayment').prop('disabled', false);
                        //$('#BtnClose_VoidPayment').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_DelReturn").html(response.pesan).show();
                        $("#Loading_DelReturn").hide();

                        //mengaktifkan kembali tombol
                        //$('#BtnSave_VoidPayment').prop('disabled', false);
                        //$('#BtnClose_VoidPayment').prop('disabled', false);
                    }
                }
            });
        });

        //posting
        $('#Form_PostReturn').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostReturn").click(); 
        });

        $("#BtnSave_PostReturn").click(function () {

            $("#Loading_PostReturn").show();

            var form_data = new FormData();
            var url = "Pages/Finance/ManualBills/List/DetailTransaksi/Return/Save_PostReturn?nocache=" + new Date();
            
            //defauilet
            form_data.append('a_IdMvb', $("#IdMvb_FormPostReturn").val());
            form_data.append('a_TabWindow', $("#TabWindow_FormPostReturn").val());
                
            //content detail
            form_data.append('a_IdProject', $("#IdProject_FormPostReturn").val());
            form_data.append('a_IdReturBillHd', $("#IdReturBillHd_FormPostReturn").val());
            form_data.append('a_LanjutFp', $("#LanjutFp_FormPostReturn").val());
            form_data.append('a_IdTaxHd', $("#IdTaxHd_FormPostReturn").val());
            form_data.append('a_IdPpn', $("#IdPpn_FormPostReturn").val());
            form_data.append('a_IdPph', $("#IdPph_FormPostReturn").val());
            form_data.append('a_InvNo', $("#InvNo_FormPostReturn").val());
            form_data.append('a_LanjutPph', $("#LanjutPph_FormPostReturn").val());
            form_data.append('a_IdPphHd', $("#IdPphHd_FormPostReturn").val());
            form_data.append('a_IdSupplier', $("#IdSupplier_FormPostReturn").val());
            form_data.append('a_KdCoaDetailRetur', $("#KdCoaDetailReturDba_FormPostReturn").val());
            
            
    
            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_PostReturn").hide();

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
                        $("#Form_PostReturn").modal('hide');
                        $("#form input, #form select").val(""); 

                        //mengaktifkan kembali tombol
                        //$('#BtnSave_VoidPayment').prop('disabled', false);
                        //$('#BtnClose_VoidPayment').prop('disabled', false);
                        
                    } else {
                        $("#PesanError_PostReturn").html(response.pesan).show();
                        $("#Loading_PostReturn").hide();

                        //mengaktifkan kembali tombol
                        //$('#BtnSave_VoidPayment').prop('disabled', false);
                        //$('#BtnClose_VoidPayment').prop('disabled', false);
                    }
                }
            });
        });







});
