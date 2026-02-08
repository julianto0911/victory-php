$(document).ready(function () {

    $("#pesan-sukses").hide();

    //TOPUP
        //Add Request
        $('#Form_ReqTopUp').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ReqTopUp").click(); 
        });

        $("#BtnSave_ReqTopUp").click(function () {
            var data = new FormData();

            //default
            data.append('IdProject_FormReqTopUp', $("#IdProject_FormReqTopUp").val()); 
            data.append('IdTaskHdInduk_FormReqTopUp', $("#IdTaskHdInduk_FormReqTopUp").val()); 
    
            //kontent
            data.append('JumlahRequest_FormReqTopUp', $("#JumlahRequest_FormReqTopUp").val());
            data.append('KetPermintaan_FormReqTopUp', $("#KetPermintaan_FormReqTopUp").val());
            
            $("#Loading_ReqTopUp").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Save_ReqTopUp.php',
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
                    $("#Loading_ReqTopUp").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ReqTopUp").modal('hide'); 
                    } else {
                        $("#PesanError_ReqTopUp").html(response.pesan).show();
                        $("#Loading_ReqTopUp").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

    //REIMBURSER
        //view
        $('#Form_ViewReim').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ViewReim").click(); 
        });


        //Delete
        $('#Form_DelReim').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelReim").click(); 
        });

        $("#BtnSave_DelReim").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefault_FormDelReim', $("#IdProjectDefault_FormDelReim").val()); 
            data.append('IdTaskHdInduk_FormDelReim', $("#IdTaskHdInduk_FormDelReim").val()); 

            //content
            data.append('Tipe_FormDelReim', $("#Tipe_FormDelReim").val());
            data.append('IdPrelimReqHd_FormDelReim', $("#IdPrelimReqHd_FormDelReim").val());
            data.append('NilaiValidasi_Form', $("#NilaiValidasi_Form").val());
            
            
            $("#Loading_DelReim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Save_DeleteReim.php',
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
                    $("#Loading_DelReim").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelReim").modal('hide'); 
                    } else {
                        $("#PesanError_DelReim").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //submit
        $('#Form_SubmitReim').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_SubmitReim").click(); 
        });

        $("#BtnSave_SubmitReim").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefault_FormSubmitReim', $("#IdProjectDefault_FormSubmitReim").val()); 
            data.append('IdTaskHdInduk_FormSubmitReim', $("#IdTaskHdInduk_FormSubmitReim").val()); 

            //content
            data.append('Tipe_FormSubmitReim', $("#Tipe_FormSubmitReim").val());
            data.append('IdPrelimReqHd_FormSubmitReim', $("#IdPrelimReqHd_FormSubmitReim").val());
            data.append('NilaiValidasi_Form', $("#NilaiValidasi_Form").val());
            
            
            $("#Loading_SubmitReim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Save_SubmitReim.php',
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
                    $("#Loading_SubmitReim").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_SubmitReim").modal('hide'); 
                    } else {
                        $("#PesanError_SubmitReim").html(response.pesan).show();
                        $("#Loading_SubmitReim").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });

        //PM response
        $('#Form_ResponPm').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ResponPm").click(); 
        });

        $("#BtnReject_ResponPm").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefault_FormResponPm', $("#IdProjectDefault_FormResponPm").val()); 
            data.append('IdTaskHdInduk_FormResponPm', $("#IdTaskHdInduk_FormResponPm").val()); 

            //content
            data.append('Tipe_FormResponPm', $("#Tipe_FormResponPm").val());
            data.append('IdPrelimReqHd_FormResponPm', $("#IdPrelimReqHd_FormResponPm").val());
            data.append('NilaiValidasi_Form', $("#NilaiValidasi_Form").val());
            data.append('IdTaskHdDetail_FormResponPm', $("#IdTaskHdDetail_FormResponPm").val());

            //alasan tolak
            data.append('AlasanTolak_FormResponPm', $("#AlasanTolak_FormResponPm").val());
            
            
            $("#Loading_ResponPm").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Save_RejectPm.php',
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
            data.append('IdProjectDefault_FormResponPm', $("#IdProjectDefault_FormResponPm").val()); 
            data.append('IdTaskHdInduk_FormResponPm', $("#IdTaskHdInduk_FormResponPm").val()); 

            //content
            data.append('Tipe_FormResponPm', $("#Tipe_FormResponPm").val());
            data.append('IdPrelimReqHd_FormResponPm', $("#IdPrelimReqHd_FormResponPm").val());
            data.append('NilaiValidasi_Form', $("#NilaiValidasi_Form").val());
            data.append('IdTaskHdDetail_FormResponPm', $("#IdTaskHdDetail_FormResponPm").val());
            
            
            $("#Loading_ResponPm").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Save_ApprovePm.php',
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


        //OD response
        $('#Form_ResponOd').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ResponOd").click(); 
        });

        $("#BtnReject_ResponOd").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefault_FormResponOd', $("#IdProjectDefault_FormResponOd").val()); 
            data.append('IdTaskHdInduk_FormResponOd', $("#IdTaskHdInduk_FormResponOd").val()); 

            //content
            data.append('Tipe_FormResponOd', $("#Tipe_FormResponOd").val());
            data.append('IdPrelimReqHd_FormResponOd', $("#IdPrelimReqHd_FormResponOd").val());
            data.append('NilaiValidasi_Form', $("#NilaiValidasi_Form").val());
            data.append('IdTaskHdDetail_FormResponOd', $("#IdTaskHdDetail_FormResponOd").val());

            //alasan tolak
            data.append('AlasanTolak_FormResponOd', $("#AlasanTolak_FormResponOd").val());
            
            
            $("#Loading_ResponOd").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Save_RejectOd.php',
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
            data.append('IdProjectDefault_FormResponOd', $("#IdProjectDefault_FormResponOd").val()); 
            data.append('IdTaskHdInduk_FormResponOd', $("#IdTaskHdInduk_FormResponOd").val()); 

            //content
            data.append('Tipe_FormResponOd', $("#Tipe_FormResponOd").val());
            data.append('IdPrelimReqHd_FormResponOd', $("#IdPrelimReqHd_FormResponOd").val());
            data.append('NilaiValidasi_Form', $("#NilaiValidasi_Form").val());
            data.append('IdTaskHdDetail_FormResponOd', $("#IdTaskHdDetail_FormResponOd").val());
            
            $("#Loading_ResponOd").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Save_ApproveOd.php',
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

    //REAL REIMBURSE
        $('#Form_AddReim').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddReim").click(); 
        });

        $("#BtnSave_AddReim").click(function () {
            var data = new FormData();

            //default
            data.append('IdProjectDefault_FormReim', $("#IdProjectDefault_FormReim").val()); 
            data.append('IdTaskHdInduk_FormReim', $("#IdTaskHdInduk_FormReim").val()); 

            //content
            data.append('JumlahData', $("#JumlahData").val());
            var JumlahDataAjax = $("#JumlahData").val();

            for(i=1; i<=JumlahDataAjax; i++){
                if($("#IdPrelimReqDt-" + i).is(":checked"))
                    data.append('IdPrelimReqDt' + i, $("#IdPrelimReqDt-" + i).val());
                    data.append('JumlahKeluar'+i, $("#JumlahKeluar-" + i).val());
            }
            
            $("#Loading_AddReim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Save_AddReim.php',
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
                    $("#Loading_AddReim").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddReim").modal('hide'); 
                    } else {
                        $("#PesanError_AddReim").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });





    //KALENDER
        //add date
            $('#Form_AddTanggal').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_AddTanggal").click(); 
            });
        
            $("#BtnSave_AddTanggal").click(function () {
                var data = new FormData();

                //default
                data.append('IdProject_FormAddTanggal', $("#IdProject_FormAddTanggal").val()); 
        
                //kontent
                data.append('TglDoc_FormAdd', $("#TglDoc_FormAdd").val());
                
                $("#Loading_AddTanggal").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Save_AddTgl.php',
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
                        $("#Loading_AddTanggal").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_AddTanggal").modal('hide'); 
                        } else {
                            $("#PesanError_AddTanggal").html(response.pesan).show();
                            $("#Loading_AddTanggal").hide();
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
                data.append('IdTaskHdInduk_FormSubmitKalender', $("#IdTaskHdInduk_FormSubmitKalender").val()); 

                //content
                data.append('TglDoc_FormSubmitKalender', $("#TglDoc_FormSubmitKalender").val()); 
                data.append('IdPrelimTgl_FormSubmitKalender', $("#IdPrelimTgl_FormSubmitKalender").val());            

                if($("#CheckDulu_FormSubmitKalender").is(":checked"))
                    data.append('CheckDulu_FormSubmitKalender', $("#CheckDulu_FormSubmitKalender").val());
                
                $("#Loading_SubmitKalender").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Save_SubmitKalender.php',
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

        //delete calender
            $('#Form_DelKalender').on('hidden.bs.modal', function (e) { 
                $("#BtnReset_DelKalender").click(); 
            });

            $("#BtnSave_DelKalender").click(function () {
                var data = new FormData();

                //default
                data.append('IdProject_FormDelKalender', $("#IdProject_FormDelKalender").val()); 
                data.append('IdTaskHdInduk_FormDelKalender', $("#IdTaskHdInduk_FormDelKalender").val()); 

                //content
                data.append('TglDoc_FormDelKalender', $("#TglDoc_FormDelKalender").val()); 
                data.append('IdPrelimTgl_FormDelKalender', $("#IdPrelimTgl_FormDelKalender").val());            

                if($("#Check_FormDelKalender").is(":checked"))
                    data.append('Check_FormDelKalender', $("#Check_FormDelKalender").val());
                
                $("#Loading_DelKalender").show();
        
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Save_DelKalender.php',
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
                        $("#Loading_DelKalender").hide();
        
                        if (response.status == "sukses") { 
                            $("#view").html(response.html);
                            $("#pesan-sukses").html(response.pesan).fadeIn();
        
                            $("#form input, #form select").val(""); 
                            $("#Form_DelKalender").modal('hide'); 
                        } else {
                            $("#PesanError_DelKalender").html(response.pesan).show();
                            $("#Loading_DelKalender").hide();
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        alert(xhr.responseText); 
                    }
                });
            });





        












    //TASK
        //Add Task
        $('#Form_AddTask').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddTask").click(); 
        });

        $("#BtnSave_AddTask").click(function () {
            var data = new FormData();

            //defauilet
            data.append('IdProjectDefault_FormAddTask', $("#IdProjectDefault_FormAddTask").val());
            
            //content
            data.append('IdDivTujuan_FormAddTask', $("#IdDivTujuan_FormAddTask").val());
            data.append('KetTask_FormAddTask', $("#KetTask_FormAddTask").val());
            data.append('IdDivPengirim_FormAddTask', $("#IdDivPengirim_FormAddTask").val());
            data.append('IdJabatanTujuan', $("#IdJabatanTujuan").val());
                           
            $("#Loading_AddTask").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Task/Save_AddTask.php',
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
                    $("#Loading_AddTask").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddTask").modal('hide'); 
                    } else {
                        $("#PesanError_AddTask").html(response.pesan).show();
                        $("#Loading_AddTask").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //del task
        $('#Form_DelTask').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelTask").click(); 
        });

        $("#BtnSave_DelTask").click(function () {
            var data = new FormData();

            //defauilet
            data.append('IdProjectDefault_FormDelTask', $("#IdProjectDefault_FormDelTask").val());
            data.append('IdDivPengirim_FormDelTask', $("#IdDivPengirim_FormDelTask").val());
            
            //content
            data.append('IdDiv_Asal_FormDelTask', $("#IdDiv_Asal_FormDelTask").val());
            data.append('IdDiv_Tujuan_FormDelTask', $("#IdDiv_Tujuan_FormDelTask").val());
            data.append('KetTaskHd_FormDelTask', $("#KetTaskHd_FormDelTask").val());
            data.append('IdTaskHd_FormDelTask', $("#IdTaskHapus_FormDelTask").val());

            
            

            $("#Loading_DelTask").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Task/Save_DelTask.php',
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
                    $("#Loading_DelTask").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_DelTask").modal('hide'); 
                    } else {
                        $("#PesanError_DelTask").html(response.pesan).show();
                        $("#Loading_DelTask").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //reject task manual
        $('#Form_RejectTaskManual').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_RejectTaskManual").click(); 
        });

        $("#BtnSave_RejectTaskManual").click(function () {
            var data = new FormData();

            //defauilet
            data.append('IdProjectDefault_FormRejectTask', $("#IdProjectDefault_FormRejectTask").val());
            data.append('IdTaskHd_FormRejectTask', $("#IdTaskHd_FormRejectTask").val()); 

            //content
            data.append('IdTaskHapus_FormRejectTask', $("#IdTaskHapus_FormRejectTask").val());
            data.append('AlasanPenolakan_FormRejectTask', $("#AlasanPenolakan_FormRejectTask").val());
            data.append('IdSpkSubkonHd_FormRejectTask', $("#IdSpkSubkonHd_FormRejectTask").val());

            data.append('keywordsTaskDetail_FormRejectTask', $("#keywordsTaskDetail_FormRejectTask").val());
            data.append('ManualTask_FormRejectTask', $("#ManualTask_FormRejectTask").val());
            
            
            $("#Loading_RejectTaskManual").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Task/Save_RejectManualTask.php',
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
                    $("#Loading_RejectTaskManual").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_RejectTaskManual").modal('hide'); 
                    } else {
                        $("#PesanError_RejectTaskManual").html(response.pesan).show();
                        $("#Loading_RejectTaskManual").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

    //FINANCE
        //ADD
        $('#Form_AddPay').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddPay").click(); 
        });

        //submit payment 
        $("#BtnSave_AddPay").click(function () {
            var data = new FormData();

            //defauilet
            data.append('IdProjectDefault_FormAddPay', $("#IdProjectDefault_FormAddPay").val());
            data.append('IdTaskHd_FormAddPay', $("#IdTaskHd_FormAddPay").val());
            data.append('NoTransaksi_FormAddPay', $("#NoTransaksi_FormAddPay").val());
            
            
            //content
            data.append('TypePayment', $("#TypePayment").val());
            data.append('JumlahTopup', $("#JumlahTopup").val());
            data.append('IdSumberDana', $("#IdSumberDana").val());
            data.append('IdSumberDanaDetail', $("#IdSumberDanaDetail").val());            
            
            $("#Loading_AddPay").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Finance/Save_AddPay.php',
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
                    $("#Loading_AddPay").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_AddPay").modal('hide'); 
                    } else {
                        $("#PesanError_AddPay").html(response.pesan).show();
                        $("#Loading_AddPay").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //DELETE
        $('#Form_DelPay').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelPay").click(); 
        });

        $("#BtnSave_DelPay").click(function () {
            var data = new FormData();

            //defauilet
            data.append('IdProjectDefault_FormDelPay', $("#IdProjectDefault_FormDelPay").val());
            data.append('IdTaskHdDefault_FormDelPay', $("#IdTaskHdDefault_FormDelPay").val()); //TASK INDUK
            data.append('NoTransaksi_FormDelPay', $("#NoTransaksi_FormDelPay").val());
                 
            //content
            data.append('IdPayGeneral_FormDelPay', $("#IdPayGeneral_FormDelPay").val());
            data.append('TotalTagihan_FormDelPay', $("#TotalTagihan_FormDelPay").val());        
            data.append('IdTaskGeneral_FormDelPay', $("#IdTaskGeneral_FormDelPay").val());  //fromn transaksi
            

            $("#Loading_DelPay").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Finance/Save_DelPay.php',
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
                    $("#Loading_DelPay").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelPay").modal('hide'); 
                    } else {
                        $("#PesanError_DelPay").html(response.pesan).show();
                        $("#Loading_DelPay").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //POSTING
        $('#Form_PostPay').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_PostPay").click(); 
        });

        $("#BtnSave_PostPay").click(function () {
            var data = new FormData();

            //defauilet
            data.append('IdProjectDefault_FormPostPay', $("#IdProjectDefault_FormPostPay").val());
            data.append('IdTaskHdDefault_FormPostPay', $("#IdTaskHdDefault_FormPostPay").val());
            data.append('NoTransaksi_FormPostPay', $("#NoTransaksi_FormPostPay").val());
                 
            //content
            data.append('IdPayGeneral_FormPostPay', $("#IdPayGeneral_FormPostPay").val());
            data.append('TotalTagihan_FormPostPay', $("#TotalTagihan_FormPostPay").val());
            data.append('IdTaskGeneral_FormPostPay', $("#IdTaskGeneral_FormPostPay").val());

            $("#Loading_PostPay").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Finance/Save_PostPay.php',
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
                    $("#Loading_PostPay").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_PostPay").modal('hide'); 
                    } else {
                        $("#PesanError_PostPay").html(response.pesan).show();
                        $("#Loading_PostPay").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        //APPROVAL
        $('#Form_ApprovePay').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_ApprovePay").click(); 
        });
            
        $("#BtnSave_RejectOwner").click(function () {
            var data = new FormData();

            //defauilet
            data.append('IdProjectDefault_FormApprovePay', $("#IdProjectDefault_FormApprovePay").val());
            data.append('IdTaskHdDefault_FormApprovePay', $("#IdTaskHdDefault_FormApprovePay").val()); //induk
            data.append('NoTransaksi_FormApprovePay', $("#NoTransaksi_FormApprovePay").val());
                 
            //content
            data.append('IdPayGeneral_FormApprovePay', $("#IdPayGeneral_FormApprovePay").val());
            data.append('TotalTagihan_FormApprovePay', $("#TotalTagihan_FormApprovePay").val());
            data.append('IdTaskGeneral_FormApprovePay', $("#IdTaskGeneral_FormApprovePay").val()); //transaksi

            //alasan
            data.append('AlasanTolak_FormApprovePay', $("#AlasanTolak_FormApprovePay").val());
            

            $("#Loading_ApprovePay").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Finance/Save_RejectOwner.php',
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
                    $("#Loading_ApprovePay").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ApprovePay").modal('hide'); 
                    } else {
                        $("#PesanError_ApprovePay").html(response.pesan).show();
                        $("#Loading_ApprovePay").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

        $("#BtnSave_ApprovePay").click(function () {
            var data = new FormData();

            //defauilet
            data.append('IdProjectDefault_FormApprovePay', $("#IdProjectDefault_FormApprovePay").val());
            data.append('IdTaskHdDefault_FormApprovePay', $("#IdTaskHdDefault_FormApprovePay").val()); //induk
            data.append('NoTransaksi_FormApprovePay', $("#NoTransaksi_FormApprovePay").val());
                 
            //content
            data.append('IdPayGeneral_FormApprovePay', $("#IdPayGeneral_FormApprovePay").val());
            data.append('TotalTagihan_FormApprovePay', $("#TotalTagihan_FormApprovePay").val());
            data.append('IdTaskGeneral_FormApprovePay', $("#IdTaskGeneral_FormApprovePay").val()); //transaksi

            $("#Loading_ApprovePay").show();
    
            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Finance/Save_ApprovePay.php',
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
                    $("#Loading_ApprovePay").hide();
    
                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();
    
                        $("#form input, #form select").val(""); 
                        $("#Form_ApprovePay").modal('hide'); 
                    } else {
                        $("#PesanError_ApprovePay").html(response.pesan).show();
                        $("#Loading_ApprovePay").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });



});