$(document).ready(function () {

    $("#pesan-sukses").hide();

    //PROSES NEW INV
        $('#Form_Proses').on('hidden.bs.modal', function (e) { 
            $("#BtnReset_Proses").click(); 
        });

        $("#BtnSave_Proses").click(function () {
            var data = new FormData();

            //tabwoind
            data.append('IdProject_FormProses', $("#IdProject_FormProses").val());
            
            //konten
            data.append('NilaiValidasi_FormProses', $("#NilaiValidasi_FormProses").val());
            data.append('NmProject_FormProses', $("#NmProject_FormProses").val());
            data.append('NoRequest_FormProses', $("#NoRequest_FormProses").val());
            data.append('KetInv_FormProses', $("#KetInv_FormProses").val());

            data.append('Retensi_FormProses', $("#Retensi_FormProses").val());
            data.append('DppTagihan_New_FormProses', $("#DppTagihan_New_FormProses").val());

            data.append('IdTax_Ppn_FormProses', $("#IdTax_Ppn_FormProses").val());
            data.append('PersenPpn_FormProses', $("#PersenPpn_FormProses").val());
            data.append('NilaiPpn_FormProses', $("#NilaiPpn_FormProses").val());
            
            data.append('IdTax_FormProses', $("#IdTax_FormProses").val());
            data.append('PersenPph_FormProses', $("#PersenPph_FormProses").val());
            data.append('NilaiPph_FormProses', $("#NilaiPph_FormProses").val());

            data.append('TotalTagihan_FormProses', $("#TotalTagihan_FormProses").val());

            data.append('IdMsBank_FormProses', $("#IdMsBank_FormProses").val());
            data.append('PerluTtdBasah_FormProses', $("#PerluTtdBasah_FormProses").val());


            $("#Loading_Proses").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/Invoicing/Project/NewRequest/Save_Proses.php',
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
                    $("#Loading_Proses").hide();

                    if (response.status == "sukses") { 
                        $("#view").html(response.html);
                        $("#pesan-sukses").html(response.pesan).fadeIn();

                        $("#form input, #form select").val(""); 
                        $("#Form_Proses").modal('hide'); 
                    } else {
                        $("#PesanError_Proses").html(response.pesan).show();
                        $("#Loading_Proses").hide();
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) { 
                    alert(xhr.responseText); 
                }
            });
        });

   

    





});