$(document).ready(function () {
    //======> OUTSTANDIUNG
    
    //add action
    $('#Form_AddAction').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddAction").click(); 
    });

    $("#BtnSave_AddAction").click(function () {

        //$('#BtnSave_AddAction').prop('disabled', true);
        //$('#BtnClose_AddAction').prop('disabled', true);
        $("#Loading_AddAction").show();

        var form_data = new FormData();
        var url = "Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/Save_AddAction?nocache=" + new Date();

        //default
        form_data.append('a_IdDisposalHd', $("#IdDisposalHd_FormAction").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormAction").val());

        //content
        form_data.append('a_TglDisposal', $("#TglDisposal_FormAction").val());
        form_data.append('a_AccAction', $("#AccAction_FormAction").val());
        form_data.append('a_AccRemark', $("#AccRemark_FormAction").val());
        form_data.append('a_TanggalPenyusutanAkhirGlobal', $("#TanggalPenyusutanAkhirGlobal_FormAction").val());

        form_data.append('a_DppFull', $("#NilaiJual_FormAction").val());
        form_data.append('a_IdPpn', $("#IdPpn_FormAction").val());
        form_data.append('a_NilaiPpn', $("#NilaiPpn_FormAction").val());
        form_data.append('a_DppLain', $("#DppLain_FormAction").val());
        form_data.append('a_NetAmount', $("#NetAmount_FormAction").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddAction").hide();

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
                    $("#Form_AddAction").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddAction').prop('disabled', false);
                    $('#BtnClose_AddAction').prop('disabled', false);
                    
                } else {
                    $("#PesanError_AddAction").html(response.pesan).show();
                    $("#Loading_AddAction").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_AddAction').prop('disabled', false);
                    $('#BtnClose_AddAction').prop('disabled', false);
                }
            }
        });
    });

    //delete action
    $('#Form_DelAction').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelAction").click(); 
    });

    $("#BtnSave_DelAction").click(function () {

        $('#BtnSave_DelAction').prop('disabled', true);
        $('#BtnClose_DelAction').prop('disabled', true);
        $("#Loading_DelAction").show();

        var form_data = new FormData();
        var url = "Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/Save_DelAction?nocache=" + new Date();

        //default
        form_data.append('a_IdDisposalHd', $("#IdDisposalHd_FormDelAction").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormDelAction").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelAction").hide();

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
                    $("#Form_DelAction").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelAction').prop('disabled', false);
                    $('#BtnClose_DelAction').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelAction").html(response.pesan).show();
                    $("#Loading_DelAction").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelAction').prop('disabled', false);
                    $('#BtnClose_DelAction').prop('disabled', false);
                }
            }
        });
    });

    //Edit action
    $('#Form_EditAction').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditAction").click(); 
    });

    $("#BtnSave_EditAction").click(function () {

        $('#BtnSave_EditAction').prop('disabled', true);
        $('#BtnClose_EditAction').prop('disabled', true);
        $("#Loading_EditAction").show();

        var form_data = new FormData();
        var url = "Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/Save_EditAction?nocache=" + new Date();

        //default
        form_data.append('a_IdDisposalHd', $("#IdDisposalHd_FormEditAction").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormEditAction").val());

        //content
        form_data.append('a_TglDisposal', $("#TglDisposal_FormEditAction").val());
        form_data.append('a_AccAction', $("#AccAction_FormEditAction").val());
        form_data.append('a_AccRemark', $("#AccRemark_FormEditAction").val());
        form_data.append('a_TanggalPenyusutanAkhirGlobal', $("#TanggalPenyusutanAkhirGlobal_FormEditAction").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_EditAction").hide();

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
                    $("#Form_EditAction").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_EditAction').prop('disabled', false);
                    $('#BtnClose_EditAction').prop('disabled', false);
                    
                } else {
                    $("#PesanError_EditAction").html(response.pesan).show();
                    $("#Loading_EditAction").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_EditAction').prop('disabled', false);
                    $('#BtnClose_EditAction').prop('disabled', false);
                }
            }
        });
    });

     //Submit action
    $('#Form_SubmitAction').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_SubmitAction").click(); 
    });

    $("#BtnSave_SubmitAction").click(function () {
        $('#BtnSave_SubmitAction').prop('disabled', true);
        $('#BtnClose_SubmitAction').prop('disabled', true);
        $("#Loading_SubmitAction").show();

        var form_data = new FormData();
        var url = "Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/Save_SubmitAction?nocache=" + new Date();

        //default
        form_data.append('a_IdDisposalHd', $("#IdDisposalHd_FormSubmitAction").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormSubmitAction").val());

        //content
        form_data.append('a_BookValue', $("#BookValue_FormSubmitAction").val());
        form_data.append('a_HargaPerolehan', $("#HargaPerolehan_FormSubmitAction").val());
        form_data.append('a_IdProjectOwner', $("#IdProjectOwner_FormSubmitAction").val());
        form_data.append('a_Coa_AkumPenyusutan', $("#Coa_AkumPenyusutan_FormSubmitAction").val());
        form_data.append('a_TotalAkumulasiPenyusutan', $("#TotalAkumulasiPenyusutan_FormSubmitAction").val());
        form_data.append('a_Coa_Aktiva', $("#Coa_Aktiva_FormSubmitAction").val());
        form_data.append('a_AccTglDisposal', $("#AccTglDisposalPakai_FormSubmitAction").val());

        
        
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_SubmitAction").hide();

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
                    $("#Form_SubmitAction").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SubmitAction').prop('disabled', false);
                    $('#BtnClose_SubmitAction').prop('disabled', false);
                    
                } else {
                    $("#PesanError_SubmitAction").html(response.pesan).show();
                    $("#Loading_SubmitAction").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SubmitAction').prop('disabled', false);
                    $('#BtnClose_SubmitAction').prop('disabled', false);
                }
            }
        });
    });

     //UnSubmit action
    $('#Form_UnsubmitAction').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_UnsubmitAction").click(); 
    });

    $("#BtnSave_UnsubmitAction").click(function () {
        $('#BtnSave_UnsubmitAction').prop('disabled', true);
        $('#BtnClose_UnsubmitAction').prop('disabled', true);
        $("#Loading_UnsubmitAction").show();

        var form_data = new FormData();
        var url = "Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/Save_UnsubmitAction?nocache=" + new Date();

        //default
        form_data.append('a_IdDisposalHd', $("#IdDisposalHd_FormUnsubmitAction").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormUnsubmitAction").val());

        //content
        form_data.append('a_IdProjectOwner', $("#IdProjectOwner_FormUnsubmitAction").val());
        
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_UnsubmitAction").hide();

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
                    $("#Form_UnsubmitAction").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UnsubmitAction').prop('disabled', false);
                    $('#BtnClose_UnsubmitAction').prop('disabled', false);
                    
                } else {
                    $("#PesanError_UnsubmitAction").html(response.pesan).show();
                    $("#Loading_UnsubmitAction").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UnsubmitAction').prop('disabled', false);
                    $('#BtnClose_UnsubmitAction').prop('disabled', false);
                }
            }
        });
    });

    //Posting
    $('#Form_PostingAction').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_PostingAction").click(); 
    });

    $("#BtnSave_PostingAction").click(function () {
        $('#BtnSave_PostingAction').prop('disabled', true);
        $('#BtnClose_PostingAction').prop('disabled', true);
        $("#Loading_PostingAction").show();

        var form_data = new FormData();
        var url = "Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/Save_PostAction?nocache=" + new Date();

        //default
        form_data.append('a_IdDisposalHd', $("#IdDisposalHd_FormPostingAction").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormPostingAction").val());

        //content
        form_data.append('a_IdProjectOwner', $("#IdProjectOwner_FormPostingAction").val());
        form_data.append('a_AccTglDisposal', $("#AccTglDisposalPakai_FormPostingAction").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_PostingAction").hide();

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
                    $("#Form_PostingAction").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostingAction').prop('disabled', false);
                    $('#BtnClose_PostingAction').prop('disabled', false);
                    
                } else {
                    $("#PesanError_PostingAction").html(response.pesan).show();
                    $("#Loading_PostingAction").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostingAction').prop('disabled', false);
                    $('#BtnClose_PostingAction').prop('disabled', false);
                }
            }
        });
    });

    //=====> REJECT
    $('#Form_RejectOutstanding').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_RejectOutstanding").click(); 
    });

    $("#BtnSave_RejectOutstanding").click(function () {
        //$('#BtnSave_RejectOutstanding').prop('disabled', true);
        //$('#BtnClose_RejectOutstanding').prop('disabled', true);
        $("#Loading_RejectOutstanding").show();

        var form_data = new FormData();
        var url = "Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/Save_RejectOutstanding?nocache=" + new Date();

        //default
        form_data.append('a_IdDisposalHd', $("#IdDisposalHd_FormReject").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormReject").val());

        //content
        form_data.append('a_AlasanReject', $("#AlasanReject_FormReject").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_RejectOutstanding").hide();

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
                    $("#Form_RejectOutstanding").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_RejectOutstanding').prop('disabled', false);
                    $('#BtnClose_RejectOutstanding').prop('disabled', false);
                    
                } else {
                    $("#PesanError_RejectOutstanding").html(response.pesan).show();
                    $("#Loading_RejectOutstanding").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_RejectOutstanding').prop('disabled', false);
                    $('#BtnClose_RejectOutstanding').prop('disabled', false);
                }
            }
        });
    });


    //======> TAX
    //Allocate tax inv
        $('#Form_EditTax').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditTax").click(); 
        });

        $("#BtnSave_EditTax").click(function () {
            var data = new FormData();

            //defauilet
            data.append('a_IdProjectDefault', $("#IdProjectDefault_FormEditTax").val());
            data.append('a_IdDisposalHd', $("#IdDisposalHd_FormEditTax").val());

            //cpntent
            data.append('a_IdTaskHd', $("#IdTaskHd_FormEditTax").val());
            data.append('a_IdPoHd', $("#IdPoHd_FormEditTax").val());

            //
            data.append('a_ComInv', $("#ComInv_FormEditTax").val());
            data.append('a_TglFaktur', $("#TglFaktur_FormEditTax").val());
            data.append('a_IdTaxHd', $("#IdTaxHd_FormEditTax").val());
            data.append('a_TaxAllocate', $("#TaxAllocate_FormEditTax").val());
            data.append('a_NoFaktur', $("#NoFaktur_FormEditTax").val());
            data.append('a_DppNilaiLain', $("#DppNilaiLain_FormEditTax").val());
            

            $("#Loading_EditTax").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/Save_EditTax.php',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_EditTax").hide();
    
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
            data.append('a_IdDisposalHd', $("#IdDisposalHd_FormPostTax").val());

            
            data.append('a_IdTaskHd', $("#IdTaskHd_FormPostTax").val());
            data.append('a_IdPoHd', $("#IdPoHd_FormPostTax").val());

            //cpntent
            data.append('a_ComInv', $("#ComInv_FormPostTax").val());
            data.append('a_TglFaktur', $("#TglFaktur_FormPostTax").val());
            data.append('a_IdTaxHd', $("#IdTaxHd_FormPostTax").val());
            data.append('a_TaxAllocate', $("#TaxAllocate_FormPostTax").val());
            data.append('a_NoFaktur', $("#NoFaktur_FormPostTax").val());
            data.append('a_TaxAmount', $("#TaxAmount_FormPostTax").val());
            
            

            $("#Loading_PostTax").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/Save_PostTax.php',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_PostTax").hide();
    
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





});