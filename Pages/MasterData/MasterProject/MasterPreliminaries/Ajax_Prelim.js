$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add
        $('#Form_AddPrelim').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddPrelim").click(); 
        });

        $("#Btn_AddPrelim").click(function () {
            $("#PesanError_AddPrelim, #Loading_AddPrelim, #BtnReset_AddPrelim").hide();
            $("#ModalTitle_AddPrelim").html("Add New Expense / Preliminaries");
            $('#Form_AddPrelim').modal({
                backdrop: 'static',
                keyboard: false
            });
        });

        $("#BtnSave_AddPrelim").click(function () {
            var data = new FormData();
            
            data.append('NmMsPrelim', $("#NmMsPrelim").val());
            data.append('KdMsCoaProjectDt', $("#KdMsCoaProjectDt").val());
            data.append('KetMsPrelim', $("#KetMsPrelim").val());

            $("#Loading_AddPrelim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/MasterPreliminaries/Save_AddPrelim.php',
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
                    $("#Loading_AddPrelim").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddPrelim").modal('hide'); 
                    } else {
                        $("#PesanError_AddPrelim").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
                }
            });
        });
    
    //edit budget
        $('#Form_EditPrelim').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditPrelim").click(); 
        });
    
        $("#BtnSave_EditPrelim").click(function () {
            var data = new FormData();
            
            data.append('IdMsPrelim_FormAdd', $("#IdMsPrelim_FormAdd").val());
            data.append('StatusMsPrelim_FormAdd', $("#StatusMsPrelim_FormAdd").val());
            data.append('NmMsPrelim_FormAdd', $("#NmMsPrelim_FormAdd").val());
            data.append('KdMsCoaProjectDt_FormAdd', $("#KdMsCoaProjectDt_FormAdd").val());
            data.append('KetMsPrelim_FormAdd', $("#KetMsPrelim_FormAdd").val());

            $("#Loading_EditPrelim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/MasterPreliminaries/Save_EditPrelim.php',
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
                    $("#Loading_EditPrelim").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_EditPrelim").modal('hide'); 
                    } else {
                        $("#PesanError_EditPrelim").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

    //Delete
        $('#Form_DelPrelim').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelPrelim").click(); 
        });

        $("#BtnSave_DelPrelim").click(function () {
            var data = new FormData();
            
            data.append('IdMsPrelim_FormDel', $("#IdMsPrelim_FormDel").val());
            data.append('StatusMsPrelim_FormDel', $("#StatusMsPrelim_FormDel").val());
            data.append('NmMsPrelim_FormDel', $("#NmMsPrelim_FormDel").val());
            data.append('KdMsCoaProjectDt_FormDel', $("#KdMsCoaProjectDt_FormDel").val());
            data.append('KetMsPrelim_FormDel', $("#KetMsPrelim_FormDel").val());

            $("#Loading_DelPrelim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/MasterPreliminaries/Save_DelPrelim.php',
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
                    $("#Loading_DelPrelim").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelPrelim").modal('hide'); 
                    } else {
                        $("#PesanError_DelPrelim").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

    //edit Accounting
        $('#Form_EditAcc').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_EditAcc").click(); 
        });
    
        $("#BtnSave_EditAcc").click(function () {
            var data = new FormData();
            
            data.append('IdMsPrelim_FormAdd', $("#IdMsPrelim_FormAcc").val());
            data.append('StatusMsPrelim_FormAdd', $("#StatusMsPrelim_FormAcc").val());
            data.append('NmMsPrelim_FormAdd', $("#NmMsPrelim_FormAcc").val());
            data.append('KdMsCoaProjectDt_FormAdd', $("#KdCoaAcc_FormAcc").val());
            data.append('KetMsPrelim_FormAdd', $("#KetMsPrelim_FormAcc").val());

            $("#Loading_EditAcc").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/MasterProject/MasterPreliminaries/Save_EditAcc.php',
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

    // Lock
        // $('#Form_LockPrelim').on('hidden.bs.modal', function (e) { 
        //     $("#BtnReset_LockPrelim").click(); 
        // });

        // $("#BtnSave_LockPrelim").click(function () {
        //     var data = new FormData();
            
        //     data.append('IdMsPrelim_FormAdd', $("#IdMsPrelim_FormLock").val());
        //     data.append('StatusMsPrelim_FormAdd', $("#StatusMsPrelim_FormLock").val());
        //     data.append('NmMsPrelim_FormAdd', $("#NmMsPrelim_FormLock").val());
        //     data.append('KdMsCoaProjectDt_FormAdd', $("#KdCoaAcc_FormLock").val());
        //     data.append('KetMsPrelim_FormAdd', $("#KetMsPrelim_FormLock").val());

        //     $("#Loading_LockPrelim").show();

        //     $.ajax({
        //         type: 'POST',
        //         url: 'Pages/MasterData/MasterProject/MasterPreliminaries/Save_LockPrelim.php',
        //         data: data,
        //         processData: false,
        //         contentType: false,
        //         cache: false,
        //         dataType: "json",
        //         beforeSend: function (e) {
        //             if (e && e.overrideMimeType) {
        //                 e.overrideMimeType("application/json;charset=UTF-8");
        //             }
        //         },
        //         success: function (response) { 
        //             $("#Loading_LockPrelim").hide();

        //             if (response.status == "sukses") { 
        //                 $("#view").html(response.html);
        //                 $("#pesan-sukses").html(response.pesan).fadeIn();

        //                 $("#form input, #form select").val(""); 
        //                 $("#Form_LockPrelim").modal('hide'); 
        //             } else {
        //                 $("#PesanError_LockPrelim").html(response.pesan).show();
        //                 $("#Loading_LockPrelim").hide();
        //             }
        //         },
        //         error: function (xhr, ajaxOptions, thrownError) { 
        //             alert(xhr.responseText); 
        //         }
        //     });
        // });





});