$(document).ready(function () {

    $("#pesan-sukses").hide();

    //======== ASSET JOURNAL ======== /
        //ADD NEW JOURNAL
        $('#Form_AddJournal').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddJournal").click(); 
        });

        $("#BtnSave_AddJournal").click(function () {
            var data = new FormData();
            
            //cobntent
            data.append('a_JournalPeriodeForm', $("#JournalPeriodeForm").val());
            data.append('a_GtBiayaAll', $("#GtBiayaAll").val());
            data.append('a_GtQtyTotal', $("#GtQtyTotal").val());

            
            data.append('a_JumlahData', $("#JumlahData").val());
            var JumlahDataAjax = $("#JumlahData").val();
            
            for(i=1; i<=JumlahDataAjax; i++){
                data.append('a_ImpactItems' + i, $("#ImpactItems_detail-" + i).val());
                data.append('a_IdAssetKat' + i, $("#IdAssetKat_detail-" + i).val());
                data.append('a_GtNilaiPenyusutan'+i, $("#Gt_NilaiPenyusutan_detail-" + i).val());
            }

            $("#Loading_AddJournal").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/Assets/AssetJournal/Save_AddJournal.php',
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
                    $("#Loading_AddJournal").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddJournal").modal('hide'); 
                    } else {
                        $("#PesanError_AddJournal").html(response.pesan).show();
                        $("#Loading_AddJournal").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });


        //POSTING JOURNAL
        $('#Form_PostJournal').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostJournal").click(); 
        });

        $("#BtnSave_PostJournal").click(function () {
            var data = new FormData();
            
            //cobntent
            data.append('a_IdTrPenyusutanHd', $("#IdTrPenyusutanHd_FormPost").val());
            data.append('a_NilaiValidasi', $("#NilaiValidasi").val());

            $("#Loading_PostJournal").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/Assets/AssetJournal/Save_PostJournal.php',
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
                    $("#Loading_PostJournal").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_PostJournal").modal('hide'); 
                    } else {
                        $("#PesanError_PostJournal").html(response.pesan).show();
                        $("#Loading_PostJournal").hide();
                    }
                },
                
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
                
            });
        });

        //DELETE JOURNAL
        $('#Form_DelJournal').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelJournal").click(); 
        });

        $("#BtnSave_DelJournal").click(function () {
            var data = new FormData();
            
            //cobntent
            data.append('a_IdTrPenyusutanHd', $("#IdTrPenyusutanHd_FormDel").val());
            data.append('a_NilaiValidasi', $("#NilaiValidasi").val());

            $("#Loading_DelJournal").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/Assets/AssetJournal/Save_DelJournal.php',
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
                    $("#Loading_DelJournal").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelJournal").modal('hide'); 
                    } else {
                        $("#PesanError_DelJournal").html(response.pesan).show();
                        $("#Loading_DelJournal").hide();
                    }
                },
                
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
                
            });
        });


    //======== ASSET GROUP ======== /
        //new group
        $('#Form_AddGroup').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddGroup").click(); 
        });

        $("#BtnSave_AddGroup").click(function () {
            var data = new FormData();
            
            //cobntent
            data.append('a_NmAssetKat', $("#NmAssetKat_FormAdd").val());
            data.append('a_IdMsAssetGroup', $("#IdMsAssetGroup_FormAdd").val());
            data.append('a_KdCoaAktiva', $("#KdCoaAktiva_FormAdd").val());
            data.append('a_KdCoaBiaya', $("#KdCoaBiaya_FormAdd").val());
            data.append('a_KdCoaAkum', $("#KdCoaAkum_FormAdd").val());
            data.append('a_KetAssetKat', $("#KetAssetKat_FormAdd").val());


            $("#Loading_AddGroup").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/Assets/AssetGroup/Save_AddGroup.php',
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
                    $("#Loading_AddGroup").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddGroup").modal('hide'); 
                    } else {
                        $("#PesanError_AddGroup").html(response.pesan).show();
                        $("#Loading_AddGroup").hide();
                    }
                },

                /*
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
                */
            });
        });

        //delete
        $('#Form_DelGroup').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelGroup").click(); 
        });
        
        $("#BtnSave_DelGroup").click(function () {
            var data = new FormData();
            
            //cobntent
            data.append('a_NmAssetKat', $("#NmAssetKat_FormDel").val());
            data.append('a_IdAssetKat', $("#IdAssetKat_FormDel").val());


            $("#Loading_DelGroup").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/Assets/AssetGroup/Save_DelGroup.php',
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
                    $("#Loading_DelGroup").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelGroup").modal('hide'); 
                    } else {
                        $("#PesanError_DelGroup").html(response.pesan).show();
                        $("#Loading_DelGroup").hide();
                    }
                },

                /*
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
                */
            });
        });

        //edit
        $('#Form_DelGroup').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelGroup").click(); 
        });

        $("#BtnSave_EditGroup").click(function () {
            var data = new FormData();
            
            //cobntent
            data.append('a_IdAssetKat', $("#IdAssetKat_FormEdit").val());
            data.append('a_NmAssetKat', $("#NmAssetKat_FormEdit").val());
            data.append('a_IdMsAssetGroup', $("#IdMsAssetGroup_FormEdit").val());
            data.append('a_KdCoaAktiva', $("#KdCoaAktiva_FormEdit").val());
            data.append('a_KdCoaBiaya', $("#KdCoaBiaya_FormEdit").val());
            data.append('a_KdCoaAkum', $("#KdCoaAkum_FormEdit").val());
            data.append('a_KetAssetKat', $("#KetAssetKat_FormEdit").val());
            data.append('a_StatusAssetKat', $("#StatusAssetKat_FormEdit").val());
            

            $("#Loading_EditGroup").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Accounting/Assets/AssetGroup/Save_EditGroup.php',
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
                    $("#Loading_EditGroup").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_EditGroup").modal('hide'); 
                    } else {
                        $("#PesanError_EditGroup").html(response.pesan).show();
                        $("#Loading_EditGroup").hide();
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