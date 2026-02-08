<div class="row">
    <div class="col-sm">
        <blockquote class='bg-dark quote-secondary'>
            <div class="row">
                <div class="col-sm text-right">
                    <a data-toggle="modal" data-target="#Form_EditPrimary" onclick="EditPrimary();" class="btn btn-solid btn-xs btn-warning col-2">Edit</a>
                </div>
            </div>



            <dl class="row">
                <?php
                $q2 = mysqli_query($koneksi, "SELECT
                                                    payroll_ms_employee.IdTypePengenal,
                                                    ms_tipe_pengenal.NmTypePengenal,
                                                    payroll_ms_employee.IdNumber,
                                                    payroll_ms_employee.IdCountry,
                                                    ms_country.NmCountry,
                                                    payroll_ms_employee.NoKartuKeluarga,
                                                    payroll_ms_employee.Gender,
                                                    payroll_ms_employee.BirthPlace,
                                                    payroll_ms_employee.BirthDate,
                                                    payroll_ms_employee.AlamatKtp,
                                                    payroll_ms_employee.StatusEmployee,
                                                    payroll_ms_employee.KetEmployee
                                                FROM
                                                    payroll_ms_employee,
                                                    ms_tipe_pengenal,
                                                    ms_country
                                                WHERE
                                                    payroll_ms_employee.IdEmployee = '" . $IdEmployee . "' AND
                                                    payroll_ms_employee.IdProject = '" . $IdProjectDefault . "' AND
                                                    payroll_ms_employee.IdTypePengenal = ms_tipe_pengenal.IdTypePengenal AND
                                                    payroll_ms_employee.IdCountry = ms_country.IdCountry

                    
                    
                                                ");
                $data_q2 = mysqli_fetch_assoc($q2);
                $NmTypePengenal = $data_q2['NmTypePengenal'];
                $NoKtpPassport = $data_q2['IdNumber'];
                $NmCountry = $data_q2['NmCountry'];
                $NoKartuKeluarga  = $data_q2['NoKartuKeluarga'];
                $Gender = $data_q2['Gender'];

                if ($Gender == 'M') {
                    $GenderKata = 'Male';
                } else if ($Gender == 'F') {
                    $GenderKata = 'Female';
                }

                $BirthPlace = $data_q2['BirthPlace'];
                $BirthDate = $data_q2['BirthDate'];
                $AlamatKtp  = $data_q2['AlamatKtp'];



                $KetEmployee = $data_q2['KetEmployee'];

                $IdTypePengenal = $data_q2['IdTypePengenal'];
                $IdCountry = $data_q2['IdCountry'];

                $StatusEmployeePrim = $data_q2['StatusEmployee'];


                ?>


                <dt class="col-sm-4 text-bold"><?php echo $StatusEmployee_GlobalKata; ?></dt>
                <dd class="col-sm-8 text-bold"> &nbsp;</dd>
                <dt class="col-sm-4 text-muted">ID Employee</dt>
                <dd class="col-sm-8 text-bold"><?php echo $IdEmployee; ?></dd>
                <dt class="col-sm-4 text-muted">Employee Name</dt>
                <dd class="col-sm-8 text-bold"><?php echo $NmEmployee_Global; ?></dd>
                <dt class="col-sm-4 text-muted">Gender</dt>
                <dd class="col-sm-8 text-bold"><?php echo $GenderKata; ?></dd>
                <dt class="col-sm-4 text-muted">Birth Information</dt>
                <dd class="col-sm-8 text-bold"><?php echo ucfirst(strtolower($BirthPlace)) . ', ' . datetoindo($BirthDate); ?></dd>
                <dt class="col-sm-4 text-muted">Address ( Base On Id Card )</dt>
                <dd class="col-sm-8 text-bold"><?php echo $AlamatKtp; ?></dd>
                <dt class="col-sm-4 text-muted">Identity</dt>
                <dd class="col-sm-8 text-bold">
                    <quote class="text-warning h6"><?php echo strtoupper($NmTypePengenal) . '</quote> <br> ' . $NoKtpPassport; ?>
                </dd>
                <dt class="col-sm-4 text-muted">Family Certificate</dt>
                <dd class="col-sm-8 text-bold">
                    <quote class="text-warning h6"><?php echo strtoupper($NmCountry) . '</quote> <br> ' . $NoKartuKeluarga; ?>
                </dd>
                <dt class="col-sm-4 text-muted">Notes</dt>
                <dd class="col-sm-8 text-bold"><?php echo $KetEmployee; ?></dd>
            </dl>
        </blockquote>

        <input type="number" id="IdTypePengenal_View" value="<?php echo $IdTypePengenal; ?>" hidden readonly>
        <input type="text" id="NoKtpPassport_View" value="<?php echo $NoKtpPassport; ?>" hidden readonly>
        <input type="number" id="IdCountry_View" value="<?php echo $IdCountry; ?>" hidden readonly>
        <input type="text" id="NoKartuKeluarga_View" value="<?php echo $NoKartuKeluarga; ?>" hidden readonly>
        <input type="text" id="BirthPlace_View" value="<?php echo $BirthPlace; ?>" hidden readonly>
        <input type="text" id="BirthDate_View" value="<?php echo DatePendek($BirthDate); ?>" hidden readonly>

        <input type="text" id="Gender_View" value="<?php echo $Gender; ?>" hidden readonly>
        <input type="text" id="StatusEmployeePrim_View" value="<?php echo $StatusEmployeePrim; ?>" hidden readonly>
        <input type="text" id="AlamatKtp_View" value="<?php echo $AlamatKtp; ?>" hidden readonly>



    </div>
    <div class="col-sm-2 text-right">
        <?php
        //mengambil foto diri
        //setting id documant foto diri
        $IdFotoDiri = 29; //from ms_project_documentations

        $q11 = mysqli_query($koneksi, "SELECT
                                                NmFile AS NmFileFotoDiri,
                                                FileLokasi AS FileLokasiFotoDiri
                                            FROM
                                                tr_transaksi_upload
                                            WHERE
                                                tr_transaksi_upload.TypeTransaksi = 'EMP' AND
                                                tr_transaksi_upload.DocNumber = '" . $IdEmployee . "' AND
                                                tr_transaksi_upload.IdMsDoc = '" . $IdFotoDiri . "'
                                            ");
        $ada_q11 = mysqli_num_rows($q11);
        if ($ada_q11 == 0) {
            echo '<img src="UploadFile/ManagementAsset/NoImage.png" style="width: 100%; height:auto; ">';
        } else {
            $data_q11 = mysqli_fetch_assoc($q11);
            $NmFileFotoDiri = $data_q11['NmFileFotoDiri'];
            $FileLokasiFotoDiri  = $data_q11['FileLokasiFotoDiri'];

            echo '<img src="' . $FileLokasiFotoDiri . $NmFileFotoDiri . '" style="width: 100%; height:auto; ">';
        }







        ?>




    </div>
</div>


<!-- edit bank -->
<script>
    function EditPrimary() {
        $("#PesanError_EditPrimary, #BtnReset_EditPrimary, #Loading_EditPrimary").hide();
        $("#ModalTitle_EditPrimary").html("Edit Primary Data");
        /*
        $('#Form_EditPrimary').modal({
            backdrop: 'static',
            keyboard: false
        })
        */
        $('#Form_EditPrimary')
            .attr('aria-hidden', 'false')
            .modal({
                backdrop: 'static',
                keyboard: false
            });


        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
        $("#IdProject_FormEditPrimary").val(IdProject_DetailGlobal).attr("readonly", "readonly");

        var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
        $("#IdEmployee_FormEditPrimary").val(IdEmployee_DetailGlobal);

        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
        $("#NmEmployee_FormEditPrimary").val(NmEmployee_DetailGlobal);


        //konten
        var IdTypePengenal_View = $("#IdTypePengenal_View").val();
        $("#IdTypePengenal_FormEditPrimary").val(IdTypePengenal_View);

        var NoKtpPassport_View = $("#NoKtpPassport_View").val();
        $("#NoKtpPassport_FormEditPrimary").val(NoKtpPassport_View);

        var IdCountry_View = $("#IdCountry_View").val();
        $("#IdCountry_FormEditPrimary").val(IdCountry_View);

        var BirthPlace_View = $("#BirthPlace_View").val();
        $("#BirthPlace_FormEditPrimary").val(BirthPlace_View);

        var BirthDate_View = $("#BirthDate_View").val();
        $("#BirthDate_FormEditPrimary").val(BirthDate_View);

        var Gender_View = $("#Gender_View").val();
        $("#Gender_FormEditPrimary").val(Gender_View);

        var StatusEmployeePrim_View = $("#StatusEmployeePrim_View").val();
        $("#StatusEmployeePrim_FormEditPrimary").val(StatusEmployeePrim_View);

        var AlamatKtp_View = $("#AlamatKtp_View").val();
        $("#AlamatKtp_FormEditPrimary").val(AlamatKtp_View);


        var NoKartuKeluarga_View = $("#NoKartuKeluarga_View").val();
        $("#NoKartuKeluarga_FormEditPrimary").val(NoKartuKeluarga_View);



    }
</script>