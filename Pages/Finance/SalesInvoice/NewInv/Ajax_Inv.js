$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
    $('#Form_AddRev').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_AddRev").click(); 
    });

    $("#BtnSave_AddRev").click(function () {
        var form_data = new FormData();

         //url form no cache
        var url = "Pages/Finance/SalesInvoice/NewInv/Save_rev?nocache=" + new Date();

        //default
        form_data.append('a_IdInvHd', $("#IdInvHd_FormAddRev").val());
        form_data.append('a_AsalTransaksi', $("#AsalTransaksi_FormAddRev").val());

        //content
        form_data.append('a_JumlahData', $("#coaTableBody tr").length);
        var JumlahDataAjax = $("#coaTableBody tr").length;

        for(i=1; i<=JumlahDataAjax; i++){
            form_data.append('IdInvDt' + i, $("#IdInvDt-" + i).val());
            form_data.append('KdCoaInvDt' + i, $("#KdCoaInvDt-" + i).val());
            form_data.append('NmInvDt' + i, $("#NmInvDt-" + i).val());
            form_data.append('NoKontrak' + i, $("#NoKontrak-" + i).val());
            form_data.append('IdMsItemSat' + i, $("#IdMsItemSat-" + i).val());
            form_data.append('QtyInvDt' + i, $("#QtyInvDt-" + i).val());
            form_data.append('UnitPriceInvDt' + i, $("#UnitPriceInvDt-" + i).val());
            form_data.append('SubtotalInvDt' + i, $("#SubtotalInvDt-" + i).val());
        }

        form_data.append('a_DppNilaiLain', $("#DppNilaiLain").val());
        form_data.append('a_DppFull', $("#totalSubtotalInput").val());
        form_data.append('a_IdPpnRevMix', $("#IdPpnRev").val());
        form_data.append('a_NilaiPpn', $("#NilaiPpn").val());
        form_data.append('a_IdPphMix', $("#IdPph").val());
        form_data.append('a_NilaiPph', $("#NilaiPph").val());
        form_data.append('a_GrandTotal', $("#GrandTotal").val());
        form_data.append('a_TaxInvDateRev', $("#TaxInvDateRev_Form").val());
        form_data.append('a_RevKe', $("#RevKePakai_FormAddRev").val());
        form_data.append('a_TaxAlloRev', $("#TaxAlloRev_Form").val());
        form_data.append('a_StatusCode', $("#StatusCode").val());

        form_data.append('a_PpnTerpakai', $("#PpnTerpakai_Form").val());
        
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_AddRev").hide();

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
                    $("#Form_AddRev").modal('hide');
                    $("#form input, #form select").val(""); 

                } else {
                    $("#PesanError_AddRev").html(response.pesan).show();
                    $("#Loading_AddRev").hide();
                }
            }
        });
    });

    //Delete
    $('#Form_DelRev').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelRev").click(); 
    });

    $("#BtnSave_DelRev").click(function () {
        var form_data = new FormData();
        var url = "Pages/Finance/SalesInvoice/NewInv/Save_DelRev?nocache=" + new Date();

        //default
        form_data.append('a_IdInvHd', $("#IdInvHd_FormDelRev").val());
        form_data.append('a_AsalTransaksi', $("#AsalTransaksi_FormDelRev").val());

        //content
        form_data.append('a_IdInvHdRev', $("#IdInvHdRev_FormDelRev").val()); //numerik
        form_data.append('a_RevKeBawah', $("#RevKeBawah_FormDelRev").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_DelRev").hide();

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
                    $("#Form_DelRev").modal('hide');
                    $("#form input, #form select").val(""); 

                } else {
                    $("#PesanError_DelRev").html(response.pesan).show();
                    $("#Loading_DelRev").hide();
                }
            }
        });
    });

    //Posting
    $('#Form_PostRev').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_PostRev").click(); 
    });

    $("#BtnSave_PostRev").click(function () {
        var form_data = new FormData();
        var url = "Pages/Finance/SalesInvoice/NewInv/Save_PostRev?nocache=" + new Date();

        //default
        form_data.append('a_IdInvHd', $("#IdInvHd_FormPostRev").val());
        form_data.append('a_AsalTransaksi', $("#AsalTransaksi_FormPostRev").val());

        //content
        form_data.append('a_IdInvHdRev', $("#IdInvHdRev_FormPostRev").val()); //numerik
        form_data.append('a_RevKeBawah', $("#RevKeBawah_FormPostRev").val());

        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_PostRev").hide();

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
                    $("#Form_PostRev").modal('hide');
                    $("#form input, #form select").val(""); 

                } else {
                    $("#PesanError_PostRev").html(response.pesan).show();
                    $("#Loading_PostRev").hide();
                }
            }
        });
    });





});