$(document).ready(function () {

    $("#pesan-sukses").hide();

    //===============================================================> MATERIAL TRANSFER
        $('#Form_AddTransfer').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddTransfer").click(); 
        });
    
        $("#BtnSave_AddTransfer").click(function () {
            var data = new FormData();
    
            //default            
            data.append('IdProjectAsal_FormAddTransfer', $("#IdProjectAsal_FormAddTransfer").val());
            data.append('NmProjectAsal_FormAddTransfer', $("#NmProjectAsal_FormAddTransfer").val());
            

            //content
            data.append('IdProjectTujuan_FormAddTransfer', $("#IdProjectTujuan_FormAddTransfer").val());
            data.append('KetMac_FormAddTransfer', $("#KetMac_FormAddTransfer").val());
            data.append('TglMacHd_FormAddTransfer', $("#TglMacHd_FormAddTransfer").val());
    
            $("#Loading_AddTransfer").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/SaveMaterialTransfer.php',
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
                    $("#Loading_AddTransfer").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddTransfer").modal('hide'); 
                    } else {
                        $("#PesanError_AddTransfer").html(response.pesan).show();
                        $("#Loading_AddTransfer").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
        
        
    //===============================================================> PENERIMAAN MATERIAL
        $('#Form_DelPm').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelPm").click(); 
        });
    
        $("#BtnSave_DelPm").click(function () {
            var data = new FormData();

            if($("#CheckDulu_FormDelPm").is(":checked"))
            data.append('CheckDulu_FormDelPm', $("#CheckDulu_FormDelPm").val());

            data.append('IdGrHd_FormDelPm', $("#IdGrHd_FormDelPm").val());
            data.append('IdProject', $("#IdProject_FormDelPm").val());
            data.append('IdSupplier', $("#IdSupplier_FormDelPm").val());

            $("#Loading_DelPm").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PenerimaanMaterial/Save_Del_Pm.php',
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
                    $("#Loading_DelPm").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelPm").modal('hide'); 
                    } else {
                        $("#PesanError_DelPm").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText);
                }
            });
        });



    //===============================================================> TRANSAKSI PERSEDIAAN
        //add new
        $('#Form_AddPersediaan').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddPersediaan").click(); 
        });

        $("#BtnSave_AddPersediaan").click(function () {

            $('#BtnSave_AddPersediaan').prop('disabled', true);
            $('#BtnClose_AddPersediaan').prop('disabled', true);
            $("#Loading_AddPersediaan").show();

            var form_data = new FormData();
            var url = "Pages/Project/ProjectLogistik/LogistikPerProject/TransaksiPersediaan/Save_AddPersediaan?nocache=" + new Date(); 

            //default
            form_data.append('a_IdProject', $("#IdProject_FormAddPersediaan").val());
            form_data.append('a_NmProject', $("#NmProject_FormAddPersediaan").val());

            //content
            form_data.append('a_IdLogSet', $("#IdLogSet_FormAddPersediaan").val());
            form_data.append('a_KetPersHd', $("#KetPersHd_FormAddPersediaan").val());
            form_data.append('a_PersDateHd', $("#PersDateHd_Form").val());

            IdProject_FormAddPersediaan

            $.ajax({
                cache: false,
                url: url,
                type: 'POST',
                data: form_data,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) { 
                    $("#Loading_AddPersediaan").hide();

                    if (response.status == "sukses") { 
                        window.location.href = 'media?page=c236&'+response.pesan
                    } else {
                        $("#PesanError_AddPersediaan").html(response.pesan).show();
                        $("#Loading_AddPersediaan").hide();


                        //mengaktifkan kembali tombol
                        $('#BtnSave_AddPersediaan').prop('disabled', false);
                        $('#BtnClose_AddPersediaan').prop('disabled', false);
                    }
                }
            });
        });
    
});