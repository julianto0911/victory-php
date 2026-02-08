$(document).ready(function () {

    $("#pesan-sukses").hide();

    //ADD
    $('#Form_Add').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Add").click(); 
    });

    $("#BtnSave_Add").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProjectAsal', $("#IdProjectDefault_FormAdd").val());

        //content
        data.append('a_IdEmployee', $("#IdEmployee_FormAdd").val());
        data.append('a_TypeTransfer', $("#TypeTransfer_FormAdd").val());
        data.append('a_KetTransfer', $("#KetTransfer_FormAdd").val());
        data.append('a_IdProjectTujuan', $("#IdProjectTujuan_FormAdd").val());
        data.append('a_TglTrTransfer', $("#TglTrTransfer_FormAdd").val());

    
        $("#Loading_Add").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Save_Add.php',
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
                $("#Loading_Add").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Add").modal('hide'); 
                } else {
                    $("#PesanError_Add").html(response.pesan).show();
                    $("#Loading_Add").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });


    //Edit
    $('#Form_Edit').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Edit").click(); 
    });

    $("#BtnSave_Edit").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProjectAsal', $("#IdProjectDefault_FormEdit").val());

        //content
        data.append('a_IdProjectTujuan', $("#IdProjectTujuan_FormAdd").val());
        data.append('a_IdEmployee', $("#IdEmployee_FormEdit").val());
        data.append('a_TypeTransfer', $("#TransferType_FormEdit").val());
        data.append('a_KetTransfer', $("#KetTransfer_FormEdit").val());
        data.append('a_IdTrTransfer', $("#IdTrTransfer_FormEdit").val());
        data.append('a_TglTrTransfer', $("#TglTrTransfer_FormEdit").val());
        

        $("#Loading_Edit").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Save_Edit.php',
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
                $("#Loading_Edit").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Edit").modal('hide'); 
                } else {
                    $("#PesanError_Edit").html(response.pesan).show();
                    $("#Loading_Edit").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

    //Del
    $('#Form_Del').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Del").click(); 
    });

    $("#BtnSave_Del").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProjectAsal', $("#IdProjectDefault_FormDel").val());

        //content
        data.append('a_IdEmployee', $("#IdEmployee_FormDel").val());
        data.append('a_IdTrTransfer', $("#IdTrTransfer_FormDel").val());
        

        $("#Loading_Del").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Save_Del.php',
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
                $("#Loading_Del").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Del").modal('hide'); 
                } else {
                    $("#PesanError_Del").html(response.pesan).show();
                    $("#Loading_Del").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

    //submit
    $('#Form_Submit').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Submit").click(); 
    });

    $("#BtnSave_Submit").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProjectAsal', $("#IdProjectDefault_FormSubmit").val());

        //content
        if($("#CheckDulu_FormSubmit").is(":checked"))
            data.append('a_CheckDulu', $("#CheckDulu_FormSubmit").val());

        data.append('a_IdEmployee', $("#IdEmployee_FormSubmit").val());
        data.append('a_IdTrTransfer', $("#IdTrTransfer_FormSubmit").val());
        

        $("#Loading_Submit").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Save_Submit.php',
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
                $("#Loading_Submit").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Submit").modal('hide'); 
                } else {
                    $("#PesanError_Submit").html(response.pesan).show();
                    $("#Loading_Submit").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

    //view
    $('#Form_View').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_View").click(); 
    });

    //unsubmit
    $('#Form_Unsubmit').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Unsubmit").click(); 
    });

    $("#BtnSave_Unsubmit").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProjectAsal', $("#IdProjectDefault_FormUnsubmit").val());

        //content
        data.append('a_IdEmployee', $("#IdEmployee_FormUnsubmit").val());
        data.append('a_IdTrTransfer', $("#IdTrTransfer_FormUnsubmit").val());
        
        $("#Loading_Unsubmit").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Save_Unsubmit.php',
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
                $("#Loading_Unsubmit").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Unsubmit").modal('hide'); 
                } else {
                    $("#PesanError_Unsubmit").html(response.pesan).show();
                    $("#Loading_Unsubmit").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

    //Post
    $('#Form_Post').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Post").click(); 
    });

    $("#BtnReject_Post").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProjectAsal', $("#IdProjectDefault_FormPost").val());

        //content
        data.append('a_IdEmployee', $("#IdEmployee_FormPost").val());
        data.append('a_IdTrTransfer', $("#IdTrTransfer_FormPost").val());

        data.append('a_AlasanTolakPm', $("#AlasanTolakPm_FormPost").val());
        
        $("#Loading_Post").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Save_RejectPost.php',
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
                $("#Loading_Post").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Post").modal('hide'); 
                } else {
                    $("#PesanError_Post").html(response.pesan).show();
                    $("#Loading_Post").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

    $("#BtnApprove_Post").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProjectAsal', $("#IdProjectDefault_FormPost").val());

        //content
        data.append('a_IdEmployee', $("#IdEmployee_FormPost").val());
        data.append('a_IdTrTransfer', $("#IdTrTransfer_FormPost").val());
        
        $("#Loading_Post").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Save_ApprovePost.php',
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
                $("#Loading_Post").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Post").modal('hide'); 
                } else {
                    $("#PesanError_Post").html(response.pesan).show();
                    $("#Loading_Post").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

    //approve
    $('#Form_Approve').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_Approve").click(); 
    });

    $("#BtnReject_Approve").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProjectAsal', $("#IdProjectDefault_FormApprove").val());

        //content
        data.append('a_IdEmployee', $("#IdEmployee_FormApprove").val());
        data.append('a_IdTrTransfer', $("#IdTrTransfer_FormApprove").val());

        data.append('a_AlasanTolak', $("#AlasanTolakPm_FormApprove").val());
        
        $("#Loading_Approve").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Save_RejectApprove.php',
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
                $("#Loading_Approve").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Approve").modal('hide'); 
                } else {
                    $("#PesanError_Approve").html(response.pesan).show();
                    $("#Loading_Approve").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });

    $("#BtnApprove_Approve").click(function () {
        var data = new FormData();

        //default
        data.append('a_IdProjectAsal', $("#IdProjectDefault_FormApprove").val());

        //content
        data.append('a_IdEmployee', $("#IdEmployee_FormApprove").val());
        data.append('a_IdTrTransfer', $("#IdTrTransfer_FormApprove").val());
        
        $("#Loading_Approve").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Save_ApproveApprove.php',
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
                $("#Loading_Approve").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_Approve").modal('hide'); 
                } else {
                    $("#PesanError_Approve").html(response.pesan).show();
                    $("#Loading_Approve").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) { 
                alert(xhr.responseText); 
            }
        });
    });









});