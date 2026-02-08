$(document).ready(function () {

    $("#pesan-sukses").hide();

    //add Drraft Spk
        $('#Form_AddNewRequest').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_AddNewRequest").click(); 
        });
    
        $("#BtnSave_AddNewUpah").click(function () {
            var data = new FormData();
    
            //default
            data.append('IdProjectDefaultForm_1', $("#IdProjectDefaultForm_1").val());

            //content
            data.append('TglPasang', $("#TglPasang").val());
            data.append('IdMandor', $("#IdMandor").val());
            data.append('Retensi', $("#Retensi").val());
            data.append('JumlahPekerja', $("#JumlahPekerja").val());
            data.append('IdJenisPekerjaan', $("#IdJenisPekerjaan").val());
            data.append('NmPekerjaanHd', $("#NmPekerjaanHd").val());
           
            data.append('TglMulai', $("#TglMulai").val());
            data.append('TglSelesai', $("#TglSelesai").val());

            data.append('IdKetentuan', $("#IdKetentuan").val());

            data.append('KetSpkUpahHd', $("#KetSpkUpahHd").val());
            data.append('TabWindow', $("#TabWindow").val());
            
        
            $("#Loading_AddNewRequest").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Save_AddDraft.php',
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
                    $("#Loading_AddNewRequest").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_AddNewRequest").modal('hide'); 
                    } else {
                        $("#PesanError_AddNewRequest").html(response.pesan).show();
                        $("#Loading_AddNewRequest").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });
    
    //delte dragt
        $('#Form_DelSpk').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_DelSpk").click(); 
        });
    
        $("#BtnSave_DelSpk").click(function () {
            var data = new FormData();
            
            //default
            data.append('IdProjectDefaultDelForm', $("#IdProjectDefaultDelForm").val()); 
            data.append('TabWindow_DelForm', $("#TabWindow_DelForm").val()); 


            if($("#CheckDulu").is(":checked"))
            data.append('CheckDulu', $("#CheckDulu").val());

            data.append('IdSpkUpahHd_DelForm', $("#IdSpkUpahHd_DelForm").val());
            data.append('NmMandor_DelForm', $("#NmMandor_DelForm").val());
            data.append('NmPekerjaan_DelForm', $("#NmPekerjaan_DelForm").val());
        
            $("#Loading_DelSpk").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Draft/Save_DelUpah.php',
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
                    $("#Loading_DelSpk").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_DelSpk").modal('hide'); 
                    } else {
                        $("#PesanError_DelSpk").html(response.pesan).show();
                        $("#Loading_DelSpk").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });


});