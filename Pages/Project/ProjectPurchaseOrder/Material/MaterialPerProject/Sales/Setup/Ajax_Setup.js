$(document).ready(function () {

    $("#pesan-sukses").hide();

    //SAVE DRAFT
    $('#Form_SaveDraft').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_SaveDraft").click(); 
    });

    $("#BtnSave_SaveDraft").click(function () {

        $('#BtnSave_SaveDraft').prop('disabled', true);
        $('#BtnClose_SaveDraft').prop('disabled', true);
        $("#Loading_SaveDraft").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_AddDraft?nocache=" + new Date();

        //default
        form_data.append('a_IdDraftHd', $("#IdDraftHd_FormSaveDraft").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormSaveDraft").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormSaveDraft").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormSaveDraft").val());

        //content
        form_data.append('a_IdCustomer', $("#IdCustomer_FormSaveDraft").val());
        form_data.append('a_InvoiceNote', $("#InvoiceNote_FormSaveDraft").val());
        form_data.append('a_InvDate', $("#InvDate_Form").val());

        //Huitungan
        form_data.append('a_TotalDpp', $("#TotalDpp_FormSaveDraft").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_SaveDraft").hide();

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
                    $("#Form_SaveDraft").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SaveDraft').prop('disabled', false);
                    $('#BtnSave_SaveDraft').prop('disabled', false);
                    
                } else {
                    $("#PesanError_SaveDraft").html(response.pesan).show();
                    $("#Loading_SaveDraft").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SaveDraft').prop('disabled', false);
                    $('#BtnSave_SaveDraft').prop('disabled', false);
                }
            }
        });
    });


    //SUBMIT DRAFT
    $('#Form_SubmitDraft').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_SubmitDraft").click(); 
    });

    $("#BtnSave_SubmitDraft").click(function () {

        $('#BtnSave_SubmitDraft').prop('disabled', true);
        $('#BtnClose_SubmitDraft').prop('disabled', true);
        $("#Loading_SubmitDraft").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_SubmitDraft?nocache=" + new Date();

        //default
        form_data.append('a_IdDraftHd', $("#IdDraftHd_FormSubmitDraft").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormSubmitDraft").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormSubmitDraft").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormSubmitDraft").val());

        //content
        form_data.append('a_IdCustomer', $("#IdCustomer_FormSubmitDraft").val());
        form_data.append('a_InvoiceNote', $("#InvoiceNote_FormSubmitDraft").val());
        form_data.append('a_InvDate', $("#InvDate_FormSubmitDraft").val());

        

        //hituingan
        form_data.append('a_TotalDpp', $("#TotalDpp_FormSubmitDraft").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_SubmitDraft").hide();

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
                    $("#Form_SubmitDraft").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SubmitDraft').prop('disabled', false);
                    $('#BtnSave_SubmitDraft').prop('disabled', false);
                    
                } else {
                    $("#PesanError_SubmitDraft").html(response.pesan).show();
                    $("#Loading_SubmitDraft").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_SubmitDraft').prop('disabled', false);
                    $('#BtnSave_SubmitDraft').prop('disabled', false);
                }
            }
        });
    });


    //UNSUBMIT DRAFT
    $('#Form_UnsubmitDraft').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_UnsubmitDraft").click(); 
    });

    $("#BtnSave_UnsubmitDraft").click(function () {

        $('#BtnSave_UnsubmitDraft').prop('disabled', true);
        $('#BtnClose_UnsubmitDraft').prop('disabled', true);
        $("#Loading_UnsubmitDraft").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_UnsubmitDraft?nocache=" + new Date();

        //default
        form_data.append('a_IdDraftHd', $("#IdDraftHd_FormUnsubmitDraft").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormUnsubmitDraft").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormUnsubmitDraft").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormUnsubmitDraft").val());

        //content
        form_data.append('a_IdCustomer', $("#IdCustomer_FormUnsubmitDraft").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_UnsubmitDraft").hide();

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
                    $("#Form_UnsubmitDraft").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UnsubmitDraft').prop('disabled', false);
                    $('#BtnSave_UnsubmitDraft').prop('disabled', false);
                    
                } else {
                    $("#PesanError_UnsubmitDraft").html(response.pesan).show();
                    $("#Loading_UnsubmitDraft").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UnsubmitDraft').prop('disabled', false);
                    $('#BtnSave_UnsubmitDraft').prop('disabled', false);
                }
            }
        });
    });

    //POSTING DRAFT
    $('#Form_PostDraft').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_PostDraft").click(); 
    });

    $("#BtnSave_PostDraft").click(function () {

        $('#BtnSave_PostDraft').prop('disabled', true);
        $('#BtnClose_PostDraft').prop('disabled', true);
        $("#Loading_PostDraft").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_PostDraft?nocache=" + new Date();

        //default
        form_data.append('a_IdDraftHd', $("#IdDraftHd_FormPostDraft").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormPostDraft").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormPostDraft").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormPostDraft").val());

        //content
        form_data.append('a_IdCustomer', $("#IdCustomer_FormPostDraft").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_PostDraft").hide();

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
                    $("#Form_PostDraft").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostDraft').prop('disabled', false);
                    $('#BtnSave_PostDraft').prop('disabled', false);
                    
                } else {
                    $("#PesanError_PostDraft").html(response.pesan).show();
                    $("#Loading_PostDraft").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostDraft').prop('disabled', false);
                    $('#BtnSave_PostDraft').prop('disabled', false);
                }
            }
        });
    });

    //UNPOST DRAFT
    $('#Form_UnpostDraft').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_UnpostDraft").click(); 
    });

    $("#BtnSave_UnpostDraft").click(function () {

        $('#BtnSave_UnpostDraft').prop('disabled', true);
        $('#BtnClose_UnpostDraft').prop('disabled', true);
        $("#Loading_UnpostDraft").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_UnpostDraft?nocache=" + new Date();

        //default
        form_data.append('a_IdDraftHd', $("#IdDraftHd_FormUnpostDraft").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormUnpostDraft").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormUnpostDraft").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormUnpostDraft").val());

        //content
        form_data.append('a_IdCustomer', $("#IdCustomer_FormUnpostDraft").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_UnpostDraft").hide();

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
                    $("#Form_UnpostDraft").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UnpostDraft').prop('disabled', false);
                    $('#BtnSave_UnpostDraft').prop('disabled', false);
                    
                } else {
                    $("#PesanError_UnpostDraft").html(response.pesan).show();
                    $("#Loading_UnpostDraft").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_UnpostDraft').prop('disabled', false);
                    $('#BtnSave_UnpostDraft').prop('disabled', false);
                }
            }
        });
    });

    //SEND TO TAX
    $('#Form_FinInput').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_FinInput").click(); 
    });

    $("#BtnSave_FinInput").click(function () {

        $('#BtnSave_FinInput').prop('disabled', true);
        $('#BtnClose_FinInput').prop('disabled', true);
        $("#Loading_FinInput").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_FinInput?nocache=" + new Date();

        //default
        form_data.append('a_IdDraftHd', $("#IdDraftHd_FormFinInput").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormFinInput").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormFinInput").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormFinInput").val());

        //content
        form_data.append('a_IdCustomer', $("#IdCustomer_FormFinInput").val());
        form_data.append('a_InvoiceNote', $("#InvoiceNote_FormFinInput").val());
        form_data.append('a_InvDate', $("#InvDate_FormFinInput").val());

        form_data.append('a_InvDueDate', $("#InvDueDate_FormFinInput").val());

        //hituingan
        form_data.append('a_TotalDpp', $("#TotalDpp_FormSubmitDraft").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_FinInput").hide();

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
                    $("#Form_FinInput").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_FinInput').prop('disabled', false);
                    $('#BtnClose_FinInput').prop('disabled', false);
                    
                } else {
                    $("#PesanError_FinInput").html(response.pesan).show();
                    $("#Loading_FinInput").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_FinInput').prop('disabled', false);
                    $('#BtnClose_FinInput').prop('disabled', false);
                }
            }
        });
    });

    //SEND TO APPROVAL
    $('#Form_TaxInput').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_TaxInput").click(); 
    });

    $("#BtnSave_TaxInput").click(function () {

        $('#BtnSave_TaxInput').prop('disabled', true);
        $('#BtnClose_TaxInput').prop('disabled', true);
        $("#Loading_TaxInput").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_TaxInput?nocache=" + new Date();

        //default
        form_data.append('a_IdDraftHd', $("#IdDraftHd_FormTaxInput").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormTaxInput").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormTaxInput").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormTaxInput").val());

        //content
        form_data.append('a_IdCustomer', $("#IdCustomer_FormTaxInput").val());
        form_data.append('a_IdPpn', $("#IdPpn_FormTaxInput").val());
        form_data.append('a_IdPph', $("#IdPph_FormTaxInput").val());
        form_data.append('a_TotalDpp', $("#TotalDpp_FormTaxInput").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_TaxInput").hide();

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
                    $("#Form_TaxInput").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_TaxInput').prop('disabled', false);
                    $('#BtnClose_TaxInput').prop('disabled', false);
                    
                } else {
                    $("#PesanError_TaxInput").html(response.pesan).show();
                    $("#Loading_TaxInput").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_TaxInput').prop('disabled', false);
                    $('#BtnClose_TaxInput').prop('disabled', false);
                }
            }
        });
    });

    //APPROVAL
    $('#Form_Approve').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Approve").click(); 
    });

    $("#BtnSave_Approve").click(function () {

        $('#BtnSave_Approve').prop('disabled', true);
        $('#BtnClose_Approve').prop('disabled', true);
        $("#Loading_Approve").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_Approve?nocache=" + new Date();

        //default
        form_data.append('a_IdDraftHd', $("#IdDraftHd_FormApprove").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormApprove").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormApprove").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormApprove").val());

        //content
        form_data.append('a_IdCustomer', $("#IdCustomer_FormApprove").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_Approve").hide();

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
                    $("#Form_Approve").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Approve').prop('disabled', false);
                    $('#BtnClose_Approve').prop('disabled', false);
                    
                } else {
                    $("#PesanError_Approve").html(response.pesan).show();
                    $("#Loading_Approve").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Approve').prop('disabled', false);
                    $('#BtnClose_Approve').prop('disabled', false);
                }
            }
        });
    });



    //TAX
    //Edit or alocatee
    $('#Form_EditTax').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditTax").click(); 
    });

    $("#BtnSave_EditTax").click(function () {
        $('#BtnSave_EditTax').prop('disabled', true);
        $('#BtnClose_EditTax').prop('disabled', true);
        $("#Loading_EditTax").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Tax/Save_EditTax?nocache=" + new Date();

        //defauilet
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormEditTax").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormEditTax").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormEditTax").val());
        form_data.append('a_IdPoHd', $("#IdPoHd_FormEditTax").val()); //idfradt

        //cpntent
        form_data.append('a_ComInv', $("#ComInv_FormEditTax").val());
        form_data.append('a_TglFaktur', $("#TglFaktur_FormEditTax").val());
        form_data.append('a_IdTaxHd', $("#IdTaxHd_FormEditTax").val());
        form_data.append('a_TaxAllocate', $("#TaxAllocate_FormEditTax").val());
        form_data.append('a_NoFaktur', $("#NoFaktur_FormEditTax").val());
        form_data.append('a_DppAtasPpn', $("#DppAtasPpn_FormEditTax").val());
        

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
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

                    //mengaktifkan kembali tombol
                    $('#BtnSave_EditTax').prop('disabled', false);
                    $('#BtnClose_EditTax').prop('disabled', false);
                } else {
                    $("#PesanError_EditTax").html(response.pesan).show();
                    $("#Loading_EditTax").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_EditTax').prop('disabled', false);
                    $('#BtnClose_EditTax').prop('disabled', false);
                }
            },
        });
    });

    //Poating
    $('#Form_PostTax').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_PostTax").click(); 
    });

    $("#BtnSave_PostTax").click(function () {
        $('#BtnSave_PostTax').prop('disabled', true);
        $('#BtnClose_PostTax').prop('disabled', true);
        $("#Loading_PostTax").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Tax/Save_PostTax?nocache=" + new Date();

        //defauilet
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormPostTax").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormPostTax").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormPostTax").val());
        form_data.append('a_IdPoHd', $("#IdPoHd_FormPostTax").val()); //idfradt

        //cpntent
        form_data.append('a_ComInv', $("#ComInv_FormPostTax").val());
        form_data.append('a_TglFaktur', $("#TglFaktur_FormPostTax").val());
        form_data.append('a_IdTaxHd', $("#IdTaxHd_FormPostTax").val());
        form_data.append('a_TaxAllocate', $("#TaxAllocate_FormPostTax").val());
        form_data.append('a_NoFaktur', $("#NoFaktur_FormPostTax").val());
        form_data.append('a_DppAtasPpn', $("#DppAtasPpn_FormPostTax").val());
        

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_PostTax").hide();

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
                    $("#Form_PostTax").modal('hide'); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostTax').prop('disabled', false);
                    $('#BtnClose_PostTax').prop('disabled', false);
                } else {
                    $("#PesanError_PostTax").html(response.pesan).show();
                    $("#Loading_PostTax").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_PostTax').prop('disabled', false);
                    $('#BtnClose_PostTax').prop('disabled', false);
                }
            },
        });
    });


    //DELETE
    $('#Form_DelDraft').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelDraft").click(); 
    });

    $("#BtnSave_DelDraft").click(function () {

        $('#BtnSave_DelDraft').prop('disabled', true);
        $('#BtnClose_DelDraft').prop('disabled', true);
        $("#Loading_DelDraft").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_DelDraft?nocache=" + new Date();

        //default
        form_data.append('a_IdDraftHd', $("#IdDraftHd_FormDelDraft").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormDelDraft").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormDelDraft").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormDelDraft").val());

        //content
        form_data.append('a_IdCustomer', $("#IdCustomer_FormDelDraft").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelDraft").hide();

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

                    /*
                    $("#view").html(response.html);
                    $("#Form_DelDraft").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelDraft').prop('disabled', false);
                    $('#BtnSave_DelDraft').prop('disabled', false);
                    */

                    window.location.href = 'media?page=J001&'+response.pesan
                    
                } else {
                    $("#PesanError_DelDraft").html(response.pesan).show();
                    $("#Loading_DelDraft").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_Draft').prop('disabled', false);
                    $('#BtnSave_DelDraft').prop('disabled', false);
                }
            }
        });
    });


    //DELETE DETAIL ITEMS
    $('#Form_DelItems').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelItems").click(); 
    });

    $("#BtnSave_DelItems").click(function () {

        $('#BtnSave_DelItems').prop('disabled', true);
        $('#BtnClose_DelItems').prop('disabled', true);
        $("#Loading_DelItems").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_DelItems?nocache=" + new Date();

        //default
        form_data.append('a_IdDraftHd', $("#IdDraftHd_FormDelItems").val());
        form_data.append('a_PakaiRap', $("#PakaiRap_FormDelItems").val());
        form_data.append('a_TabWindow', $("#TabWindow_FormDelItems").val());
        form_data.append('a_IdProjectDefault', $("#IdProjectDefault_FormDelItems").val());

        //content
        form_data.append('a_IdCustomer', $("#IdCustomer_FormDelItems").val());
        form_data.append('a_IdSalesDt', $("#IdSalesDt_FormDelItems").val());

        
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelItems").hide();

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
                    $("#Form_DelItems").modal('hide');
                    $("#form input, #form select").val(""); 

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelItems').prop('disabled', false);
                    $('#BtnClose_DelItems').prop('disabled', false);
                    
                } else {
                    $("#PesanError_DelItems").html(response.pesan).show();
                    $("#Loading_DelItems").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_DelItems').prop('disabled', false);
                    $('#BtnClose_DelItems').prop('disabled', false);
                }
            }
        });
    });



});