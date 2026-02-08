$(document).ready(function () {

    $("#pesan-sukses").hide();

    //delete foto
    $('#Form_DelFoto').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_DelFoto").click(); 
    });

    $("#BtnSave_DelFoto").click(function () {

        var data = new FormData();

        //checkbox
        if($("#CheckDulu_form_Post").is(":checked"))
            data.append('CheckDulu_form_Post', $("#CheckDulu_form_Post").val());

        //default
        data.append('a_IdPrelim1', $("#IdPrelim1_FormDelFoto").val());
        data.append('a_TglDoc', $("#TglDoc_FormDelFoto").val());
        data.append('a_IdProject', $("#IdProject_FormDelFoto").val());
        data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormDelFoto").val());
        
        $("#Loading_DelFoto").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/Save_DelFoto.php',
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
                $("#Loading_DelFoto").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_DelFoto").modal('hide'); 
                } else {
                    $("#PesanError_DelFoto").html(response.pesan).show();
                    $("#Loading_DelFoto").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText); 
            }
        });
    });

    //edit foto
    $('#Form_EditFoto').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_EditFoto").click(); 
    });

    $("#BtnSave_EditFoto").click(function () {

        var data = new FormData();

        //default
        data.append('a_IdPrelim1', $("#IdPrelim1_FormEditFoto").val());
        data.append('a_TglDoc', $("#TglDoc_FormEditFoto").val());
        data.append('a_IdProject', $("#IdProject_FormEditFoto").val());
        data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormEditFoto").val());

        //content
        data.append('a_NmPenerima', $("#NmPenerima_FormEditFoto").val());
        data.append('a_FotoLama', $("#FotoPrelim1_FormEditFoto").val());

        //pic
        data.append('a_FotoBaru', $("#FotoBaru_FormEditFoto")[0].files[0]);
        data.append('c_FotoBaru', $("#FotoBaru_FormEditFoto").val());
        
        $("#Loading_EditFoto").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/Save_EditFoto.php',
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
                $("#Loading_EditFoto").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_EditFoto").modal('hide'); 
                } else {
                    $("#PesanError_EditFoto").html(response.pesan).show();
                    $("#Loading_EditFoto").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText); 
            }
        });
    });

    //submit data
    $('#Form_SubmitKalender').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_SubmitKalender").click(); 
    });

    $("#BtnSave_SubmitKalender").click(function () {
        var data = new FormData();

        //default
        data.append('IdProject_FormSubmitKalender', $("#IdProject_FormSubmitKalender").val()); 
        data.append('TglDoc_FormSubmitKalender', $("#TglDoc_FormSubmitKalender").val()); 
        data.append('IdPrelimTgl_FormSubmitKalender', $("#IdPrelimTgl_FormSubmitKalender").val());
        data.append('a_NmProject', $("#NmProject_FormSubmitKalender").val());   
        

        if($("#CheckDulu_FormSubmitKalender").is(":checked"))
            data.append('CheckDulu_FormSubmitKalender', $("#CheckDulu_FormSubmitKalender").val());
        
        $("#Loading_SubmitKalender").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/Save_SubmitKalender.php',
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
                $("#Loading_SubmitKalender").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_SubmitKalender").modal('hide'); 
                } else {
                    $("#PesanError_SubmitKalender").html(response.pesan).show();
                    $("#Loading_SubmitKalender").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText); 
            }
        });
    });



    //Respon PM Daily
    $('#Form_ResponPm').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_ResponPm").click(); 
    });

    $("#BtnReject_ResponPm").click(function () {

        var data = new FormData();

        //default
        data.append('a_IdPrelim1', $("#IdPrelimTgl_FormResponPm").val());
        data.append('a_TglDoc', $("#TglDoc_FormResponPm").val());
        data.append('a_IdProject', $("#IdProject_FormResponPm").val());
        data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormResponPm").val());
        data.append('a_NmProject', $("#NmProject_FormResponPm").val());

        //content
        data.append('a_AlasanTolak', $("#AlasanTolak_FormResponPm").val());
        
        $("#Loading_ResponPm").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/Save_RejectPm.php',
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
                $("#Loading_ResponPm").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_ResponPm").modal('hide'); 
                } else {
                    $("#PesanError_ResponPm").html(response.pesan).show();
                    $("#Loading_ResponPm").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText); 
            }
        });
    });

    $("#BtnSave_ResponPm").click(function () {

        var data = new FormData();

        //default
        data.append('a_IdPrelim1', $("#IdPrelimTgl_FormResponPm").val());
        data.append('a_TglDoc', $("#TglDoc_FormResponPm").val());
        data.append('a_IdProject', $("#IdProject_FormResponPm").val());
        data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormResponPm").val());
        data.append('a_NmProject', $("#NmProject_FormResponPm").val());

        data.append('a_AlasanTolak', $("#AlasanTolak_FormResponPm").val());
        
        $("#Loading_ResponPm").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/Save_ApprovePm.php',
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
                $("#Loading_ResponPm").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_ResponPm").modal('hide'); 
                } else {
                    $("#PesanError_ResponPm").html(response.pesan).show();
                    $("#Loading_ResponPm").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText); 
            }
        });
    });

    //Respon OD Daily
    $('#Form_ResponOd').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_ResponOd").click(); 
    });

    $("#BtnReject_ResponOd").click(function () {

        var data = new FormData();

        //default
        data.append('a_IdPrelim1', $("#IdPrelimTgl_FormResponOd").val());
        data.append('a_TglDoc', $("#TglDoc_FormResponOd").val());
        data.append('a_IdProject', $("#IdProject_FormResponOd").val());
        data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormResponOd").val());
        data.append('a_NmProject', $("#NmProject_FormResponOd").val());

        //content
        data.append('a_AlasanTolak', $("#AlasanTolak_FormResponOd").val());
        
        $("#Loading_ResponOd").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/Save_RejectOd.php',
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
                $("#Loading_ResponOd").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_ResponOd").modal('hide'); 
                } else {
                    $("#PesanError_ResponOd").html(response.pesan).show();
                    $("#Loading_ResponOd").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText); 
            }
        });
    });

    $("#BtnSave_ResponOd").click(function () {

        var data = new FormData();

        //default
        data.append('a_IdPrelim1', $("#IdPrelimTgl_FormResponOd").val());
        data.append('a_TglDoc', $("#TglDoc_FormResponOd").val());
        data.append('a_IdProject', $("#IdProject_FormResponOd").val());
        data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormResponOd").val());
        data.append('a_NmProject', $("#NmProject_FormResponOd").val());
        
        $("#Loading_ResponOd").show();

        $.ajax({
            type: 'POST',
            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/Save_ApproveOd.php',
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
                $("#Loading_ResponOd").hide();

                if (response.status == "sukses") { 
                    $("#view").html(response.html);
                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    $("#form input, #form select").val(""); 
                    $("#Form_ResponOd").modal('hide'); 
                } else {
                    $("#PesanError_ResponOd").html(response.pesan).show();
                    $("#Loading_ResponOd").hide();
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.responseText); 
            }
        });
    });

    //VALIDATE
        //revisi satuan
        $('#Form_Kembalikan').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_Kembalikan").click(); 
        });

        $("#BtnSave_Kembalikan").click(function () {
            var data = new FormData();
    
            //default
            data.append('a_IdPrelim1', $("#IdPrelim1_FormKembalikan").val());
            data.append('a_TglDoc', $("#TglDoc_FormKembalikan").val());
            data.append('a_IdProject', $("#IdProject_FormKembalikan").val());
            data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormKembalikan").val());

            //content
            data.append('a_NmPenerima', $("#NmPenerima_FormKembalikan").val());
            data.append('a_Alasan', $("#Alasan_FormKembalikan").val());

            if($("#CheckDulu_FormKembalikan").is(":checked"))
                data.append('CheckDulu_FormKembalikan', $("#CheckDulu_FormKembalikan").val());
            
            $("#Loading_Kembalikan").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/Save_Kembalikan.php',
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
                    $("#Loading_Kembalikan").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_Kembalikan").modal('hide'); 
                    } else {
                        $("#PesanError_Kembalikan").html(response.pesan).show();
                        $("#Loading_Kembalikan").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //Validate all
        $('#Form_Validate').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_Validate").click(); 
        });

        $("#BtnSave_Validate").click(function () {
            var data = new FormData();
    
            //default
            data.append('a_TglDoc', $("#TglDoc_FormValidate").val());
            data.append('a_IdProject', $("#IdProject_FormFormValidate").val());
            data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormValidate").val());

            //content
            data.append('a_NmProject', $("#NmProject_FormValidate").val());
            data.append('a_TglDocKata', $("#TglDocKata_FormValidate").val());

            if($("#CheckDulu_FormValidate").is(":checked"))
                data.append('CheckDulu_FormValidate', $("#CheckDulu_FormValidate").val());
            
            $("#Loading_Validate").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/AddNewData/Save_Validate.php',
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
                    $("#Loading_Validate").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_Validate").modal('hide'); 
                    } else {
                        $("#PesanError_Validate").html(response.pesan).show();
                        $("#Loading_Validate").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //post response
        $('#Form_PostValidateResponse').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostValidateResponse").click(); 
        });

        //reject post response
        $("#BtnReject_FormPostValidateResponse").click(function () {
            var data = new FormData();
    
            //default
            data.append('a_TglDoc', $("#TglDoc_FormPostValidateResponse").val());
            data.append('a_IdProject', $("#IdProject_FormPostValidateResponse").val());
            data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormPostValidateResponse").val());

            //content
            data.append('a_NmProject', $("#NmProject_FormPostValidateResponse").val());
            data.append('a_TglDocKata', $("#TglDocKata_FormPostValidateResponse").val());

            if($("#CheckDulu_FormPostValidateResponse").is(":checked"))
                data.append('CheckDulu_FormPostValidateResponse', $("#CheckDulu_FormPostValidateResponse").val());

            data.append('a_AlasanPenolakan', $("#AlasanPenolakan_FormPostValidateResponse").val());
            
            $("#Loading_PostValidateResponse").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/AddNewData/Save_RejectPostValidasi.php',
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
                    $("#Loading_PostValidateResponse").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_PostValidateResponse").modal('hide'); 
                    } else {
                        $("#PesanError_PostValidateResponse").html(response.pesan).show();
                        $("#Loading_PostValidateResponse").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //Approve post response
        $("#BtnApprove_FormPostValidateResponse").click(function () {
            var data = new FormData();
    
            //default
            data.append('a_TglDoc', $("#TglDoc_FormPostValidateResponse").val());
            data.append('a_IdProject', $("#IdProject_FormPostValidateResponse").val());
            data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormPostValidateResponse").val());

            //content
            data.append('a_NmProject', $("#NmProject_FormPostValidateResponse").val());
            data.append('a_TglDocKata', $("#TglDocKata_FormPostValidateResponse").val());

            if($("#CheckDulu_FormPostValidateResponse").is(":checked"))
                data.append('CheckDulu_FormPostValidateResponse', $("#CheckDulu_FormPostValidateResponse").val());
            
            $("#Loading_PostValidateResponse").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/AddNewData/Save_ApprovePostValidasi.php',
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
                    $("#Loading_PostValidateResponse").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_PostValidateResponse").modal('hide'); 
                    } else {
                        $("#PesanError_PostValidateResponse").html(response.pesan).show();
                        $("#Loading_PostValidateResponse").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });
        
        //kembalikan ke proyek gelondong
        $('#Form_KembaliKeProject').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_KembaliKeProject").click(); 
        });

        $("#BtnSave_KembaliKeProject").click(function () {
            var data = new FormData();
    
            //default
            data.append('a_IdPrelim1', $("#IdPrelim1_FormKembaliKeProject").val());
            data.append('a_TglDoc', $("#TglDoc_FormKembaliKeProject").val());
            data.append('a_IdProject', $("#IdProject_FormKembaliKeProject").val());
            data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormKembaliKeProject").val());

            //content
            data.append('a_NmPenerima', $("#NmPenerima_FormKembaliKeProject").val());
            data.append('a_Alasan', $("#Alasan_FormKembaliKeProject").val());

            if($("#CheckDulu_FormKembaliKeProject").is(":checked"))
                data.append('CheckDulu_FormKembaliKeProject', $("#CheckDulu_FormKembaliKeProject").val());
            
            $("#BtnReset_KembaliKeProject").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/AddNewData/Save_KembaliKeProject.php',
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
                    $("#BtnReset_KembaliKeProject").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_KembaliKeProject").modal('hide'); 
                    } else {
                        $("#PesanError_KembaliKeProject").html(response.pesan).show();
                        $("#BtnReset_KembaliKeProject").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });


    //VOID DPO
    $('#Form_VoidDpo').on('hidden.bs.modal', function (e) { 
        $("#BtnReset_VoidDpo").click(); 
    });


    $("#BtnSave_VoidDpo").click(function () {

        $('#BtnSave_VoidDpo').prop('disabled', true);
        $('#BtnClose_VoidDpo').prop('disabled', true);
        $("#Loading_VoidDpo").show();

        var form_data = new FormData();
        var url = "Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/Save_VoidDpo?nocache=" + new Date();

        //default
        form_data.append('a_IdProject', $("#IdProject_FormVoidDpo").val()); 
        form_data.append('a_TglDoc', $("#TglDoc_FormVoidDpo").val()); 
        form_data.append('a_IdPrelimTgl', $("#IdPrelimTgl_FormVoidDpo").val());
        form_data.append('a_NmProject', $("#NmProject_FormVoidDpo").val());   

        //content
        form_data.append('a_KpiScore', $("#KpiScore_FormVoidDpo").val());
        form_data.append('a_AlasanVoid', $("#AlasanVoid_FormVoidDpo").val());
                
        $.ajax({
            cache: false,
            url: url,
            type: 'POST',
            data: form_data,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) { 
                $("#Loading_VoidDpo").hide();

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
                    $("#Form_VoidDpo").modal('hide');
                    $("#form input, #form select").val(""); 

                    $("#pesan-sukses").html(response.pesan).fadeIn();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_VoidDpo').prop('disabled', false);
                    $('#BtnClose_VoidDpo').prop('disabled', false);
                    
                } else {
                    $("#PesanError_VoidDpo").html(response.pesan).show();
                    $("#Loading_VoidDpo").hide();

                    //mengaktifkan kembali tombol
                    $('#BtnSave_VoidDpo').prop('disabled', false);
                    $('#BtnClose_VoidDpo').prop('disabled', false);
                }
            }
        });
    });


    














});