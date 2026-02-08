$(document).ready(function () {

    $("#pesan-sukses").hide();

    //Save Proses Beli
        $('#Form_ProsesBeli').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ProsesBeli").click(); 
        });

        $("#BtnSave_ProsesBeli").click(function () {
            var data = new FormData();
            
            data.append('NmProject_FormProsesBeli', $("#NmProject_FormProsesBeli").val());
            data.append('IdAssetProject_FormProsesBeli', $("#IdAssetProject_FormProsesBeli").val());
            data.append('NmAsset_FormProsesBeli', $("#NmAsset_FormProsesBeli").val());
            data.append('TanggalPerolehan_FormProsesBeli', $("#TanggalPerolehan_FormProsesBeli").val());
            data.append('IdMsItemSat_FormProsesBeli', $("#IdMsItemSat_FormProsesBeli").val());
            data.append('Qty_FormProsesBeli', $("#Qty_FormProsesBeli").val());
            data.append('HargaPerolehan_FormProsesBeli', $("#HargaPerolehan_FormProsesBeli").val());
            data.append('IdProject_FormProsesBeli', $("#IdProject_FormProsesBeli").val());
            data.append('Klasifikasi_FormProsesBeli', $("#Klasifikasi_FormProsesBeli").val());
            data.append('NilaiValidasi_FormProsesBeli', $("#NilaiValidasi_FormProsesBeli").val());

            data.append('a_IdAssetKatNew', $("#IdAssetKat_FormProsesBeli").val());


            data.append('a_IdAssetKatOld', $("#IdAssetKatDetail_FormProsesBeli").val());
            data.append('a_KdCoaAktivaOld', $("#KdCoaAktivaDetail_FormProsesBeli").val());


            

            $("#Loading_ProsesBeli").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/Dashboard/Save_Asset.php',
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
                    $("#Loading_ProsesBeli").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_ProsesBeli").modal('hide'); 
                    } else {
                        $("#PesanError_ProsesBeli").html(response.pesan).show();
                        $("#Loading_ProsesBeli").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //MANUAL INPUT
        //add
        $('#Form_AddAsset').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddAsset").click(); 
        });
    
        $("#Btn_AddAsset").click(function () {
            $("#PesanError_AddAsset, #Loading_AddAsset, #BtnReset_AddAsset").hide();
            $("#ModalTitle_AddAsset").html("Add Manual Asset");
            $('#Form_AddAsset').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                // Fix aria-hidden warning
                $(this).removeAttr('aria-hidden');
            });
        });
    
        $("#BtnSave_AddAsset").click(function () {
            var data = new FormData();
            
            data.append('NmAsset_AddAsset', $("#NmAsset_AddAsset").val());
            data.append('IdAssetGroup_AddAsset', $("#IdAssetGroup_AddAsset").val());
            data.append('TanggalPerolehan_AddAsset', $("#TanggalPerolehan_AddAsset").val());
            data.append('HargaPerolehan_AddAsset', $("#HargaPerolehan_AddAsset").val());
            data.append('Qty_AddAsset', $("#Qty_AddAsset").val());
            data.append('IdMsItemSat_AddAsset', $("#IdMsItemSat_AddAsset").val());
            data.append('IdProject_AddAsset', $("#IdProject_AddAsset").val());    
            data.append('IdAssetKat_AddAsset', $("#IdAssetKat_AddAsset").val());    
            data.append('a_IdProjectLocation', $("#IdProjectLocation_AddAsset").val());
            

            $("#Loading_AddAsset").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/Dashboard/ManualAsset/SaveAddManualAsset.php',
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
                    $("#Loading_AddAsset").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddAsset").modal('hide'); 
                    } else {
                        $("#PesanError_AddAsset").html(response.pesan).show();
                        $("#Loading_AddAsset").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
        //posting
        $('#Form_PostManual').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostManual").click(); 
        });
    
        $("#BtnSave_PostManual").click(function () {
            var data = new FormData();
            
            data.append('IdTrAsset_PostManual', $("#IdTrAsset_PostManual").val());
            data.append('IdAssetProject_PostManual', $("#IdAssetProject_PostManual").val());
            data.append('NmAsset_PostManual', $("#NmAsset_PostManual").val());
            data.append('IdProject_PostManual', $("#IdProject_PostManual").val());
            data.append('Qty_PostManual', $("#Qty_PostManual").val());
            data.append('TanggalPerolehan_PostManual', $("#TanggalPerolehan_PostManual").val());
            data.append('IdMsItemSat_PostManual', $("#IdMsItemSat_PostManual").val());
            data.append('HargaPerolehan_PostManual', $("#HargaPerolehan_PostManual").val());

            data.append('IdAssetGroup_PostManual', $("#IdAssetGroup_PostManual").val());
            data.append('IdAssetKat_PostManual', $("#IdAssetKat_PostManual").val());

            data.append('NmProject_PostManual', $("#NmProject_PostManual").val());
            data.append('a_IdProjectLocation', $("#IdProjectLocation_PostManual").val());


            $("#Loading_PostManual").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/Dashboard/ManualAsset/SavePostManualAsset.php',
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
                    $("#Loading_PostManual").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_PostManual").modal('hide'); 
                    } else {
                        $("#PesanError_PostManual").html(response.pesan).show();
                        $("#Loading_PostManual").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
        //delete
        $('#Form_DelManual').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelManual").click(); 
        });
    
        $("#BtnSave_DelManual").click(function () {
            var data = new FormData();
            
            data.append('IdTrAsset_DelManual', $("#IdTrAsset_DelManual").val());
            data.append('IdAssetProject_DelManual', $("#IdAssetProject_DelManual").val());
            data.append('NmAsset_DelManual', $("#NmAsset_DelManual").val());
            data.append('IdProject_DelManual', $("#IdProject_DelManual").val());

            $("#Loading_DelManual").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/Dashboard/ManualAsset/SaveDelManualAsset.php',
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
                    $("#Loading_DelManual").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelManual").modal('hide'); 
                    } else {
                        $("#PesanError_DelManual").html(response.pesan).show();
                        $("#Loading_DelManual").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
        //edit
        $('#Form_EditManual').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditManual").click(); 
        });
    
        $("#BtnSave_EditManual").click(function () {
            var data = new FormData();
            
            data.append('IdAssetProject_EditManual', $("#IdAssetProject_EditManual").val());
            data.append('NmAsset_EditManual', $("#NmAsset_EditManual").val());
            data.append('IdAssetGroup_EditManual', $("#IdAssetGroup_EditManual").val());
            data.append('TanggalPerolehan_EditManual', $("#TanggalPerolehan_EditManual").val());
            data.append('HargaPerolehan_EditManual', $("#HargaPerolehan_EditManual").val());
            data.append('Qty_EditManual', $("#Qty_EditManual").val());
            data.append('IdMsItemSat_EditManual', $("#IdMsItemSat_EditManual").val());
            data.append('IdProject_EditManual', $("#IdProject_EditManual").val());    
            data.append('IdTrAsset_EditManual', $("#IdTrAsset_EditManual").val());  
            data.append('IdAssetKat_EditManual', $("#IdAssetKat_EditManual").val());  
            data.append('a_IdProjectLocation', $("#IdProjectLocation_EditManual").val());

            
            $("#Loading_EditManual").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/AssetManagement/Dashboard/ManualAsset/SaveEditManualAsset.php',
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
                    $("#Loading_EditManual").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_EditManual").modal('hide'); 
                    } else {
                        $("#PesanError_EditManual").html(response.pesan).show();
                        $("#Loading_EditManual").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    
    
    
    




});