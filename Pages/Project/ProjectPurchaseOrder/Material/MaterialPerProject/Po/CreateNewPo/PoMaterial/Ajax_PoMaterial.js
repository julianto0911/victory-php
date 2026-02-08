$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add barang po
        $('#Form_AddBarangPo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddBarangPo").click(); 
        });

        $("#BtnSave_AddBarangPo").click(function () {
            var data = new FormData();
            //defgault
            data.append('IdPoHd_Default_FormAdd', $("#IdPoHd_Default_FormAdd").val()); //d
            data.append('IdProject_Default_FormAdd', $("#IdProject_Default_FormAdd").val()); //d
            data.append('Ppn_Default_FormAdd', $("#Ppn_Default_FormAdd").val()); //d
            data.append('PphId_FormAdd', $("#PphId_FormAdd").val()); //d
            data.append('KoefDpp_FormAdd', $("#KoefDpp_FormAdd").val());

            //content          
            data.append('IdBarang', $("#IdBarang").val());
            data.append('QtyOrder', $("#QtyOrder").val());
            data.append('HargaSatuanOrder', $("#HargaSatuanOrder").val());
            data.append('NilaiValidasi', $("#NilaiValidasi").val());
            data.append('TotalSummary', $("#TotalSummary").val());

            data.append('PakaiRap_FormAdd', $("#PakaiRap_FormAdd").val());
            data.append('PakaiKomparasiHarga_FormAdd', $("#PakaiKomparasiHarga_FormAdd").val());

            data.append('NilaiValidasi', $("#NilaiValidasi").val());
            data.append('TotalSummary', $("#TotalSummary").val());
            data.append('TotalThisOrder', $("#TotalThisOrder").val());

            data.append('IdPoReqDt', $("#IdPoReqDt").val());

            data.append('IdPpnKomparasi_Form1', $("#IdPpnKomparasi_Form1").val()); //ini
            

            $("#Loading_AddBarangPo").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/PoMaterial/Save_AddBarang.php',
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
                    $("#Loading_AddBarangPo").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddBarangPo").modal('hide'); 
                    } else {
                        $("#PesanError_AddBarangPo").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });
    
    //delete barang
        $('#Form_DelBarangPo').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelBarangPo").click(); 
        });
    
        $("#BtnSave_DelBarangPo").click(function () {
            var data = new FormData();

            data.append('IdBarang_FormDel', $("#IdBarang_FormDel").val());
            data.append('IdPoReqDt_FormDel', $("#IdPoReqDt_FormDel").val());
            data.append('IdPoDt_FormDel', $("#IdPoDt_FormDel").val());
            data.append('IdPoHd_FormDel', $("#IdPoHd_FormDel").val());
            data.append('IdProject_FormDel', $("#IdProject_FormDel").val());
            data.append('HargaSatuan_FormDel', $("#HargaSatuan_FormDel").val());
            data.append('Ppn_Default_FormDel', $("#Ppn_Default_FormDel").val());
            data.append('PphId_FormDel', $("#PphId_FormDel").val());

            data.append('KoefDpp_FormDel', $("#KoefDpp_FormDel").val());

            $("#Loading_DelBarangPo").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/PoMaterial/Save_DeleteBarangPo.php',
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
                    $("#Loading_DelBarangPo").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelBarangPo").modal('hide'); 
                    } else {
                        $("#PesanError_DelBarangPo").html(response.pesan).show();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });
    
    //Add other cost
        $('#Form_AddOtherCost').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddOtherCost").click(); 
        });
    
        $("#BtnSave_AddOtherCost").click(function () {
            var data = new FormData();

            //default
            data.append('IdPoHd_Default_FormAddCost', $("#IdPoHd_Default_FormAddCost").val());
            data.append('IdProject_Default_FormAddCost', $("#IdProject_Default_FormAddCost").val());
            data.append('Ppn_Default_FormAddCost', $("#Ppn_Default_FormAddCost").val());
            data.append('PphId_FormAddCost', $("#PphId_FormAddCost").val());
            data.append('KoefDpp_FormAddCost', $("#KoefDpp_FormAddCost").val());

            
            //content
            data.append('IdGeneralCost_FormAddCost', $("#IdGeneralCost_FormAddCost").val());
            data.append('JumlahBiayaKotor_FormAddCost', $("#JumlahBiayaKotor_FormAddCost").val());
            data.append('IdPpn_FormAddCost', $("#IdTax_FormAddCost").val()); 
            data.append('PakaiRap_FormAddCost', $("#PakaiRap_FormAddCost").val()); 
            data.append('Ket_FormAddCost', $("#Ket_FormAddCost").val()); 

            data.append('NilaiValidasi_FormAddCost', $("#NilaiValidasi_FormAddCost").val()); 
            data.append('TotalSummary_FormAddCost', $("#TotalSummary_FormAddCost").val()); 
            data.append('TotalThisOrder_FormAddCost', $("#TotalThisOrder_FormAddCost").val()); 

            data.append('KdMsCoaProjectDt_FormAddCost', $("#KdMsCoaProjectDt_FormAddCost").val()); 
            data.append('IdPph_FormAddCost', $("#IdPph_FormAddCost").val()); 

            $("#Loading_AddOtherCost").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/PoMaterial/Save_OtherCost.php',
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
                    $("#Loading_AddOtherCost").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddOtherCost").modal('hide'); 
                    } else {
                        $("#PesanError_AddOtherCost").html(response.pesan).show();
                        $("#Loading_AddOtherCost").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });
    
    //delete other cost
        $('#Form_DelOtherCost').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelOtherCost").click(); 
        });
        
        $("#BtnSave_DelOtherCost").click(function () {
            var data = new FormData();

            //default
            data.append('IdPoHd_FormDelOtherCost', $("#IdPoHd_FormDelOtherCost").val());
            data.append('IdProject_FormDelOtherCost', $("#IdProject_FormDelOtherCost").val());
            data.append('Ppn_Default_FormDelOtherCost', $("#Ppn_Default_FormDelOtherCost").val());
            data.append('PphId_FormDelOtherCost', $("#PphId_FormDelOtherCost").val());
            data.append('KoefDpp_FormDelOtherCost', $("#KoefDpp_FormDelOtherCost").val());

            

            //content
            data.append('IdPoCostDt_FormDelOtherCost', $("#IdPoCostDt_FormDelOtherCost").val());
            data.append('NmGeneralCost_FormDelOtherCost', $("#NmGeneralCost_FormDelOtherCost").val());

            $("#Loading_DelOtherCost").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/PoMaterial/Save_DelOtherCost.php',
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
                    $("#Loading_DelOtherCost").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelOtherCost").modal('hide'); 
                    } else {
                        $("#PesanError_DelOtherCost").html(response.pesan).show();
                        $("#Loading_DelOtherCost").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText); 
                }
            });
        });


});