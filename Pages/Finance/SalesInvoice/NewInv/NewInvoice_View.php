<div class="row">
    <div class="col-sm">
        <!-- BUTTON -->
        <div class="row">
            <div class="col-sm-1">
                <?php
                if ($AsalTransaksi == 'Finance') {
                    echo '<a href="media?page=d250" class="btn btn-xs btn-secondary col-sm form-group"><i class="fa-solid fa-backward"></i> Back</a>';
                } else if ($AsalTransaksi == 'TaxVat') {
                    echo '<a href="media?page=f200&' . ('detail_1=' . $TabWindow) . '" class="btn btn-xs btn-secondary col-sm form-group"><i class="fa-solid fa-backward"></i> Back</a>';
                } else {
                    echo '<a href="media?page=f000" class="btn btn-xs btn-secondary col-sm form-group"><i class="fa-solid fa-backward"></i> Back</a>';
                }
                ?>
            </div>

            <!-- Default status -->
            <?php
            $q0 = mysqli_query($koneksi, "SELECT
                                                tr_inv_hd.StatusInvHd AS StatusInvHd_Index,
                                                tr_inv_hd.IdCustomer AS IdCustomer_Index,
                                                tr_inv_hd.KdCoaDetailAr AS KdCoaDetailAr_Index,
                                                tr_inv_hd.IdMsBankIn AS IdMsBankIn_Index,
                                                tr_inv_hd.IdProject AS IdProject_Index,
                                                tr_inv_hd.TglInv AS TglInv_Index,
                                                tr_inv_hd.InvDueDate AS InvDueDate_Index,
                                                tr_inv_hd.IdCurrency AS IdCurrency_Index,
                                                tr_inv_hd.IdPpn AS IdPpn_Index,
                                                tr_inv_hd.IdPph AS IdPph_Index,
                                                tr_inv_hd.TaxAllocate AS TaxAllocate_Index,
                                                tr_inv_hd.TransCode AS TransCode_Index,
                                                tr_inv_hd.StatusCode AS StatusCode_Index,
                                                tr_inv_hd.NoFaktur AS NoFaktur_Index,
                                                tr_inv_hd.NilaiPpn AS NilaiPpn_Index,
                                                tr_inv_hd.NilaiPph AS NilaiPph_Index,
                                                tr_inv_hd.TotalInv AS TotalInv_Index,
                                                tr_inv_hd.IdMsBankIn2 AS IdMsBankIn_Index2,
                                                tr_inv_hd.DppNilaiLain AS DppNilaiLain_Index2
                                            FROM
                                                tr_inv_hd
                                            WHERE
                                                tr_inv_hd.IdInvHd = '$IdInvHd' 
                                        ");
            $data_q0 = mysqli_fetch_assoc($q0);
            $StatusInvHd_Index = $data_q0['StatusInvHd_Index'];
            $IdCustomer_Index  = $data_q0['IdCustomer_Index'];
            $KdCoaDetailAr_Index = $data_q0['KdCoaDetailAr_Index'];
            $IdMsBankIn_Index  = $data_q0['IdMsBankIn_Index'];
            $IdProject_Index = $data_q0['IdProject_Index'];
            $TglInv_Index  = $data_q0['TglInv_Index'];
            $InvDueDate_Index  = $data_q0['InvDueDate_Index'];
            $IdCurrency_Index = $data_q0['IdCurrency_Index'];
            $IdMsBankIn_Index2 = $data_q0['IdMsBankIn_Index2'];

            //tax
            $IdPpn_Index = $data_q0['IdPpn_Index'];
            $IdPph_Index = $data_q0['IdPph_Index'];
            $TaxAllocate_Index  = $data_q0['TaxAllocate_Index'];
            $TransCode_Index  = $data_q0['TransCode_Index'];
            $StatusCode_Index  = $data_q0['StatusCode_Index'];
            $NoFaktur_Index  = $data_q0['NoFaktur_Index'];

            $NilaiPpn_Index  = $data_q0['NilaiPpn_Index'];
            $NilaiPph_Index  = $data_q0['NilaiPph_Index'];
            $TotalInv_Index = $data_q0['TotalInv_Index'];

            $DppNilaiLain_Index2  = $data_q0['DppNilaiLain_Index2'];

            //echo 'StatusInvHd_Index = ' . $StatusInvHd_Index . '<br>';

            //tax index
            $q80 = mysqli_query($koneksi, "SELECT
                                                ms_tax.KoefDpp AS KoefDpp_Index,
                                                ms_tax.NmTax AS NmTax_Index,
                                                ms_tax.KetTax AS KetTax_Index
                                            FROM
                                                ms_tax
                                            WHERE
                                                ms_tax.IdTax = '$IdPpn_Index'
                                        ");

            $data_q80 = mysqli_fetch_assoc($q80);
            $KoefDpp_Index = $data_q80['KoefDpp_Index'];
            $NmTax_Index = $data_q80['NmTax_Index'];
            $KetTax_Index = $data_q80['KetTax_Index'];

            //echo 'StatusInvHd_Index xxxxx = ' . $StatusInvHd_Index . '<br>';

            if ($StatusInvHd_Index == 'a') {
                $StatusInvHd_IndexKata = '<span class = "badge badge-info text-sm col-sm"> DRAFT OPEN </span>';
            } else if ($StatusInvHd_Index == 'b') {
                $StatusInvHd_IndexKata = '<span class = "badge badge-info text-sm col-sm"> DRAFT TAX </span>';
            } else if ($StatusInvHd_Index == 'c') {
                $StatusInvHd_IndexKata = '<span class = "badge badge-info text-sm col-sm"> DRAFT Wait for Posting </span>';
            } else if ($StatusInvHd_Index == 'd') {
                $StatusInvHd_IndexKata = '<span class = "badge badge-success text-sm col-sm"> invoice Issued </span>';
            } else if ($StatusInvHd_Index == 'e') {
                $StatusInvHd_IndexKata = '<span class = "badge badge-danger text-sm col-sm"> P A I D </span>';
            } else if ($StatusInvHd_Index == 'v') {
                $StatusInvHd_IndexKata = '<span class = "badge badge-danger text-sm col-sm"> Void </span>';
            }


            //BUTTON
            if ($StatusInvHd_Index == 'a') {
                if (in_array('113_y', $ValidasiInput)) {
                    echo '<div class="col-sm-1">';
                    echo '<input type="submit" name="SaveInv" value="Save" class="btn btn-outline-info btn-xs col-sm text-white" onclick="return confirm(`Apakah anda yakin akan save data ini ?`)" />';
                    echo '</div>';
                    echo '<div class="col-sm-1">';
                    echo '<input type="submit" name="SaveDel" value="Delete" class="btn btn-outline-danger btn-xs col-sm text-white" onclick="return confirm(`Data akan dihapus. apakah anda yakin akan melanjutkan ?`)" />';
                    echo '</div>';
                    echo '<div class="col-sm-1">';
                    echo '<input type="submit" name="SaveSubmit" value="Submit" class="btn btn-outline-info btn-xs col-sm text-white" onclick="return confirm(`Data yang sudah disubmit akan dikunci. apakah anda yakin akan melanjutkan ?`)" />';
                    echo '</div>';
                }
            } else if ($StatusInvHd_Index == 'b') {
                if (in_array('113_y', $ValidasiInput)) {
                    echo '<div class="col-sm-1">';
                    echo '<input type="submit" name="SaveUnsubmit" value="Unsubmit" class="btn btn-outline-info btn-xs col-sm text-white" onclick="return confirm(`Data akan dibuka kembali. apakah anda yakin akan melanjutkan ?`)" />';
                    echo '</div>';
                }
                if (in_array('113_y', $ValidasiPost)) {
                    echo '<div class="col-sm-1">';
                    echo '<input type="submit" name="SaveInvTax" value="Save" class="btn btn-outline-warning btn-xs col-sm text-white" onclick="return confirm(`Apakah anda yakin akan save data ini ?`)" />';
                    echo '</div>';
                    echo '<div class="col-sm-1">';
                    echo '<input type="submit" name="SaveSubmitTax" value="Submit" class="btn btn-outline-warning btn-xs col-sm text-white" onclick="return confirm(`Data yang sudah disubmit akan dikunci. apakah anda yakin akan melanjutkan ?`)" />';
                    echo '</div>';
                }
            } else if ($StatusInvHd_Index == 'c') {
                if (in_array('113_y', $ValidasiPost)) {
                    echo '<div class="col-sm-1">';
                    echo '<input type="submit" name="SaveUnsubmitTax" value="Unsubmit" class="btn btn-outline-warning btn-xs col-sm" onclick="return confirm(`Data akan dibuka kembali, apakah anda yakin akan melanjutkan ?`)" />';
                    echo '</div>';
                }
                if (in_array('113_y', $ValidasiApprove)) {
                    echo '<div class="col-sm-1">';
                    echo '<input type="submit" name="SavePosting" value="Posting" class="btn btn-outline-success btn-xs col-sm" onclick="return confirm(`Proforma invoice akan menjadi Invoice, apakah anda yakin akan melanjutkan ?`)" />';
                    echo '</div>';
                }
            } else if ($StatusInvHd_Index == 'd') {
                echo '<div class="col-sm-1">';
                echo '<input type="submit" name="SaveVoid" value="Void" class="btn btn-danger btn-xs col-sm" onclick="return confirm(`Are you sure you want to void this data. 确定要作废此数据吗 ?`)" />';
                echo '</div>';

                echo '<div class="col-sm-1">
                          <a data-toggle="modal" data-target="#Form_AddRev" onclick="AddRev()" class="btn btn-warning btn-xs">Revision</a>
                    </div>
                ';
            }

            ?>

            <div class="col-sm"></div>

            <div class="col-sm-2">
                <?php

                if ($StatusInvHd_Index == 'c') {
                    echo '<a href="Pages\Finance\SalesInvoice\Report\Invoice?' . ('detail_1=' . $IdInvHd) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> PRO/' . $IdInvHd . '</a>';
                } else if ($StatusInvHd_Index == 'd' or $StatusInvHd_Index == 'e') {
                    echo '<a href="Pages\Finance\SalesInvoice\Report\Invoice?' . ('detail_1=' . $IdInvHd) . '" class="btn btn-outline-secondary btn-xs col-sm text-white" target="_new"><i class="fa-regular fa-file-lines"></i> ' . $IdInvHd . '</a>';
                }
                ?>
            </div>

            <div class="col-sm-2">
                <?php echo $StatusInvHd_IndexKata; ?>
            </div>

        </div>


        <input type="text" id="NilaiPpn_Index" value="<?php echo $NilaiPpn_Index; ?>" hidden readonly>
        <input type="text" id="NilaiPph_Index" value="<?php echo $NilaiPph_Index; ?>" hidden readonly>
        <input type="text" id="StatusInvHd_Index" value="<?php echo $StatusInvHd_Index; ?>" hidden readonly>
        <input type="text" id="AsalTransaksi_Index" value="<?php echo $AsalTransaksi; ?>" readonly name="AsalTransaksi_Index" hidden>
        <input type="text" id="KoefDpp_Index" value="<?php echo $KoefDpp_Index; ?>" readonly name="KoefDpp_Index" hidden>
        <input type="text" id="NmTax_Index" value="<?php echo $NmTax_Index; ?>" readonly name="NmTax_Index" hidden>
        <input type="text" id="KetTax_Index" value="<?php echo $KetTax_Index; ?>" readonly name="KetTax_Index" hidden>
        <input type="text" id="DppNilaiLain_Index" value="<?php echo $DppNilaiLain_Index2; ?>" readonly name="DppNilaiLain_Index" hidden>

        <!-- INVOICE HEADER -->
        <div class="callout callout-info">
            <h6 class="text-info"><i>Header Informations</i></h6>
            <div class="row">
                <!-- check -->
                <div class="col-sm" style="margin-right: 25px;">
                    <div class="row">
                        <label for="IdInvHd" class="col-sm col-form-label text-muted">Invoice No</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control form-control-sm" id="IdInvHd" readonly value="<?php echo $IdInvHd; ?>" required name="IdInvHd">
                        </div>
                    </div>

                    <div class="row">
                        <label for="IdCustomer" class="col-sm col-form-label text-muted">Customer</label>
                        <div class="col-sm-9">
                            <?php
                            if ($StatusInvHd_Index == 'a') {
                                echo '<select class="form-control select2" id="IdCustomer" required style="width: 100%;" name="IdCustomer">';
                            } else {
                                echo '<select class="form-control form-control-sm" id="IdCustomer" required style="width: 100%; pointer-events: none;" name="IdCustomer">';
                            }
                            ?>
                            <option value="" hidden selected disabled>客户</option>
                            <?php
                            $q1 = mysqli_query($koneksi, "SELECT IdCustomer, NmCustomer, Gelar FROM ms_customer WHERE StatusCust = 'y' ORDER BY NmCustomer");
                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdCustomer = $data_q1['IdCustomer'];
                                $NmCustomer = $data_q1['NmCustomer'];
                                $Gelar_dba = $data_q1['Gelar'];

                                if ($Gelar_dba != 'NONE') {
                                    $Gelar = ', ' . $Gelar_dba;
                                } else {
                                    $Gelar = '';
                                }


                                if ($IdCustomer_Index == $IdCustomer) {
                                    //echo "<option value=" . $IdCustomer . " selected>" . $IdCustomer . ' - ' . $IdCustomer . $Gelar . "</option>";
                                    echo "<option value='" . htmlspecialchars($IdCustomer) . "' selected>" . htmlspecialchars($IdCustomer . ' - ' . $NmCustomer . $Gelar) . "</option>";
                                    // kenapa ini kalo di ganti  echo "<option value=" . $IdCustomer . " selected>" . $IdCustomer . ' - ' . $NmCustomer . $Gelar . "</option>"; gak bisa ?
                                } else {
                                    echo "<option value='" . htmlspecialchars($IdCustomer) . "'>" . htmlspecialchars($IdCustomer . ' - ' . $NmCustomer . $Gelar) . "</option>";
                                }
                            }
                            ?>
                            </select>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 4px;">
                        <label for="KdCoaDetailAr" class="col-sm col-form-label text-muted">AR Account</label>
                        <div class="col-sm-9">
                            <?php
                            if ($StatusInvHd_Index == 'a') {
                                echo '<select class="form-control select2" id="KdCoaDetailAr" required style="width: 100%;" name="KdCoaDetailAr">';
                            } else {
                                echo '<select class="form-control form-control-sm" id="KdCoaDetailAr" required style="width: 100%; pointer-events: none;" name="KdCoaDetailAr">';
                            }
                            ?>
                            <option value="" hidden selected disabled>科目</option>
                            <?php
                            $q5 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail");
                            while ($data_q5 = mysqli_fetch_array($q5)) {
                                $KdCoaDetail = $data_q5['KdCoaDetail'];
                                $NmCoaDetail = $data_q5['NmCoaDetail'];

                                if ($KdCoaDetailAr_Index == $KdCoaDetail) {
                                    echo "<option value=" . $KdCoaDetail . " selected>" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                } else {
                                    echo "<option value=" . $KdCoaDetail . ">" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                }
                            }
                            ?>
                            </select>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 4px;">
                        <label for="IdMsBank" class="col-sm-3 col-form-label text-muted">Bank Inflow 1</label>
                        <div class="col-sm">
                            <?php
                            if ($StatusInvHd_Index == 'a') {
                                echo '<select class="form-control select2" id="IdMsBank" required style="width: 100%;" name="IdMsBank">';
                            } else {
                                echo '<select class="form-control form-control-sm" id="IdMsBank" required style="width: 100%; pointer-events: none;" name="IdMsBank">';
                            }
                            ?>

                            <option value="" hidden selected disabled>银行账户</option>
                            <?php
                            $q9 = mysqli_query($koneksi, "SELECT IdMsBank, NoRekening, KetMsBank FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY KetMsBank");
                            while ($data_q9 = mysqli_fetch_array($q9)) {
                                $IdMsBank = $data_q9['IdMsBank'];
                                $NoRekening = $data_q9['NoRekening'];
                                $KetMsBank = $data_q9['KetMsBank'];

                                if ($IdMsBankIn_Index == $IdMsBank) {
                                    echo "<option value=" . $IdMsBank . " selected>" . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                } else {
                                    echo "<option value=" . $IdMsBank . ">" . $NoRekening . ' - ' . $KetMsBank . "</option>";
                                }
                            }
                            ?>
                            </select>
                        </div>

                    </div>
                    <div class="row" style="margin-top: 4px;">
                        <label for="IdMsBank" class="col-sm-3 col-form-label text-muted">Bank Inflow 2</label>

                        <div class="col-sm">
                            <?php
                            if ($StatusInvHd_Index == 'a') {
                                echo '<select class="form-control select2" id="IdMsBank2"  style="width: 100%;" name="IdMsBank2">';
                            } else {
                                echo '<select class="form-control form-control-sm" id="IdMsBank2"  style="width: 100%; pointer-events: none;" name="IdMsBank2">';
                            }
                            ?>

                            <option value="" hidden selected disabled>(Optional)</option>
                            <?php
                            $q92 = mysqli_query($koneksi, "SELECT IdMsBank, NoRekening, KetMsBank FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY KetMsBank");
                            while ($data_q92 = mysqli_fetch_array($q92)) {
                                $IdMsBank2 = $data_q92['IdMsBank'];
                                $NoRekening2 = $data_q92['NoRekening'];
                                $KetMsBank2 = $data_q92['KetMsBank'];


                                if ($IdMsBankIn_Index2 == $IdMsBank2) {
                                    echo "<option value=" . $IdMsBank2 . " selected>" . $NoRekening2 . ' - ' . $KetMsBank2 . "</option>";
                                } else {
                                    echo "<option value=" . $IdMsBank2 . ">" . $NoRekening2 . ' - ' . $KetMsBank2 . "</option>";
                                }
                            }
                            ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-sm" style="margin-left: 25px;">
                    <div class="row" style="margin-bottom: 4px;">
                        <label for="IdProject" class="col-sm col-form-label text-muted">Project</label>
                        <div class="col-sm-9">
                            <?php
                            if ($StatusInvHd_Index == 'a') {
                                echo '<select class="form-control form-control-sm select2" id="IdProject" required style="width: 100%;" name="IdProject">';
                            } else {
                                echo '<select class="form-control form-control-sm" id="IdProject" required style="width: 100%; pointer-events: none;" name="IdProject">';
                            }
                            ?>

                            <option value="" hidden selected disabled>经营单位</option>
                            <?php
                            $q6 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY IdProject");
                            while ($data_q6 = mysqli_fetch_array($q6)) {
                                $IdProject = $data_q6['IdProject'];
                                $NmProject = $data_q6['NmProject'];

                                if ($IdProject_Index == $IdProject) {
                                    echo "<option value=" . $IdProject . " selected>" . $IdProject . ' - ' . $NmProject . "</option>";
                                } else {
                                    echo "<option value=" . $IdProject . ">" . $IdProject . ' - ' . $NmProject . "</option>";
                                }
                            }
                            ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <label for="TglInvForm" class="col-sm col-form-label text-muted">Invoice Date</label>
                        <div class="col-sm-9">
                            <div class="input-group date" id="TglInv" data-target-input="nearest">
                                <?php
                                if ($TglInv_Index != '') {
                                ?>
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglInv" id="TglInvForm" placeholder="开票日期 " required name='TglInvForm' value="<?php echo DatePendek($TglInv_Index); ?>" />
                                <?php
                                } else {
                                ?>
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglInv" id="TglInvForm" placeholder="开票日期 " required name='TglInvForm' />
                                <?php
                                }
                                ?>
                                <div class="input-group-append" data-target="#TglInv" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label for="InvDueDate" class="col-sm col-form-label text-muted">InvDueDate</label>
                        <div class="col-sm-9">
                            <div class="input-group date" id="InvDueDate" data-target-input="nearest">
                                <?php
                                if ($InvDueDate_Index != '') {
                                ?>
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDueDate" id="InvDueDateForm" placeholder="截止日期 " required name=' InvDueDateForm' value=" <?php echo DatePendek($InvDueDate_Index); ?>" />
                                <?php
                                } else {
                                ?>
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDueDate" id="InvDueDateForm" placeholder="截止日期 " required name='InvDueDateForm' />
                                <?php
                                }
                                ?>
                                <div class="input-group-append" data-target="#InvDueDate" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <label for="IdCurrency" class="col-sm col-form-label text-muted">Currency</label>
                        <div class="col-sm-9">
                            <?php
                            if ($StatusInvHd_Index == 'a') {
                                echo '<select class="form-control form-control-sm" id="IdCurrency" required style="width: 100%;" name="IdCurrency">';
                            } else {
                                echo '<select class="form-control form-control-sm" id="IdCurrency" required style="width: 100%; pointer-events: none;" name="IdCurrency">';
                            }
                            ?>
                            <option value="" hidden selected disabled>币种</option>
                            <?php
                            $q2 = mysqli_query($koneksi, "SELECT IdCurrency, NmCurrency, KetCurrency FROM sys_currency WHERE StatusCurrency = 'y' ORDER BY NmCurrency");
                            while ($data_q2 = mysqli_fetch_array($q2)) {
                                $IdCurrency = $data_q2['IdCurrency'];
                                $NmCurrency = $data_q2['NmCurrency'];
                                $KetCurrency = $data_q2['KetCurrency'];

                                if ($IdCurrency_Index == $IdCurrency) {
                                    echo "<option value=" . $IdCurrency . " selected>" . $NmCurrency . ' - ' . $KetCurrency . "</option>";
                                } else {
                                    echo "<option value=" . $IdCurrency . ">" . $NmCurrency . ' - ' . $KetCurrency . "</option>";
                                }
                            }
                            ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- start tab -->
        <div class="row">
            <div class="col-sm">
                <div class="card card-warning card-outline card-outline-tabs bg-dark">

                    <div class="card-header p-0 border-bottom-0 bg-default">
                        <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">

                            <!--- tab header induk -->
                            <li class="nav-item">
                                <a class="nav-link active" id="custom-content-below-home-tab" data-toggle="pill" href="#custom-content-below-home" role="tab" aria-controls="custom-content-below-home" aria-selected="true">R - 0</a>
                            </li>

                            <!-- mencari jumlah revisi  dari tr_inv_hd_rev -->
                            <?php
                            $q10 = mysqli_query($koneksi, "SELECT
                                                                tr_inv_hd_rev.RevKe
                                                            FROM
                                                                tr_inv_hd_rev
                                                            WHERE
                                                                tr_inv_hd_rev.IdInvHd = '$IdInvHd'
                                                            ");
                            while ($data_q10 = mysqli_fetch_assoc($q10)) {
                                $RevKe = $data_q10['RevKe'];
                                echo "
                                        <li class='nav-item'>
                                            <a class='nav-link' id='TabId-$RevKe' data-toggle='pill' href='#Tab-$RevKe' role='tab' aria-controls='Tab-$RevKe' aria-selected='false'>R - $RevKe</a>
                                        </li>
                                    ";
                            }
                            ?>
                        </ul>
                    </div>

                    <div class="card-body">
                        <div class="tab-content" id="custom-tabs-four-tabContent">

                            <!--- TAB BAWAH INDUK -->
                            <div class="tab-pane fade show active" id="custom-content-below-home" role="tabpanel" aria-labelledby="custom-content-below-home-tab">

                                <!-- INVOICE TAXES -->
                                <?php
                                if ($StatusInvHd_Index != 'a' and in_array('113_y', $ValidasiPost)) {
                                ?>
                                    <div class="callout callout-warning">
                                        <h6 class="text-warning"><i>Taxes Detail</i></h6>

                                        <div class="row">
                                            <div class="col-sm" style="margin-right: 25px;">
                                                <div class="row">
                                                    <label for="IdType" class="col-sm col-form-label text-muted">Transaction Code</label>
                                                    <div class="col-sm-9">
                                                        <?php
                                                        if ($StatusInvHd_Index == 'c' or  $StatusInvHd_Index == 'd' or  $StatusInvHd_Index == 'v') {
                                                            echo '<select class="form-control form-control-sm" id="IdType" required style="width: 100%; pointer-events: none;" name="IdType">';
                                                        } else {
                                                            echo '<select class="form-control form-control-sm" id="IdType" required style="width: 100%;" name="IdType">';
                                                        }
                                                        ?>
                                                        <option value="" hidden selected disabled>交易代码</option>
                                                        <?php
                                                        $q3 = mysqli_query($koneksi, "SELECT IdType, NmType FROM ms_fp_type WHERE StatusType = 'y' ORDER BY IdType");
                                                        while ($data_q3 = mysqli_fetch_array($q3)) {
                                                            $IdType = $data_q3['IdType'];
                                                            $NmType = $data_q3['NmType'];

                                                            if ($TransCode_Index == $IdType) {
                                                                echo "<option value=" . $IdType . " selected>" . $IdType . ' - ' . $NmType . "</option>";
                                                            } else {
                                                                echo "<option value=" . $IdType . ">" . $IdType . ' - ' . $NmType . "</option>";
                                                            }
                                                        }
                                                        ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <label for="IdStatusFp" class="col-sm col-form-label text-muted">Status</label>
                                                    <div class="col-sm-9">
                                                        <?php
                                                        if ($StatusInvHd_Index == 'c' or  $StatusInvHd_Index == 'd'  or  $StatusInvHd_Index == 'v') {
                                                            echo '<select class="form-control form-control-sm" id="IdStatusFp" required name="IdStatusFp" style="width: 100%; pointer-events: none;">';
                                                        } else {
                                                            echo '<select class="form-control form-control-sm" id="IdStatusFp" required name="IdStatusFp">';
                                                        }
                                                        ?>

                                                        <option value="" selected disabled>状况代码</option>

                                                        <?php
                                                        if ($StatusCode_Index == '0') {
                                                            echo '
                                                                <option value="0" selected>0 - Normal</option>
                                                                <option value="1">1 - Pembetulan</option>
                                                            ';
                                                        }
                                                        
                                                        else if ($StatusCode_Index == '1') {
                                                            echo '
                                                                    <option value="0">0 - Normal</option>
                                                                    <option value="1" selected>1 - Pembetulan</option>
                                                                '; 
                                                        }  
                                                        
                                                        else if ($StatusCode_Index == '2') {
                                                            echo '
                                                                    <option value="0">0 - Normal</option>
                                                                    <option value="1">1 - Pembetulan</option>
                                                                    <option value="2" selected>2 - Pembetulan</option>
                                                                '; 
                                                        } else if ($StatusCode_Index == '3') {
                                                            echo '
                                                                    <option value="0">0 - Normal</option>
                                                                    <option value="1">1 - Pembetulan</option>
                                                                    <option value="2">2 - Pembetulan</option>
                                                                    <option value="3" selected>3 - Pembetulan</option>
                                                                '; 
                                                        } else if ($StatusCode_Index == '4') {
                                                            echo '
                                                                    <option value="0">0 - Normal</option>
                                                                    <option value="1">1 - Pembetulan</option>
                                                                    <option value="2">2 - Pembetulan</option>
                                                                    <option value="3">3 - Pembetulan</option>
                                                                    <option value="4" selected>4 - Pembetulan</option>
                                                                '; 
                                                        }
                                                        else {
                                                            echo '
                                                                    <option value="0">0 - Normal</option>
                                                                    <option value="1">1 - Pembetulan</option>
                                                                    <option value="2">2 - Pembetulan</option>
                                                                    <option value="3">3 - Pembetulan</option>
                                                                    <option value="4">4 - Pembetulan</option>
                                                                '; 
                                                        }
                                                        
                                                        ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <label for="NoFaktur" class="col-sm col-form-label text-muted">Nomor Faktur</label>
                                                    <div class="col-sm-9">
                                                        <?php
                                                        //echo 'StatusInvHd_Index = ' . $StatusInvHd_Index . '<br>';
                                                        if ($StatusInvHd_Index == 'c' or  $StatusInvHd_Index == 'd'  or  $StatusInvHd_Index == 'v') {
                                                            echo '<input type="text" class = "form-control form-control-sm" required id="NoFaktur" name="NoFaktur" readonly value="' . $NoFaktur_Index . '">';
                                                        } else if ($StatusInvHd_Index == 'b') {
                                                            echo '<input type="text" class = "form-control form-control-sm" id="NoFaktur" name="NoFaktur" required  value="' . $NoFaktur_Index . '">';
                                                        } else {
                                                            echo '<input type="text" class = "form-control form-control-sm" id="NoFaktur" name="NoFaktur" placeholder="税务发票序列号">';
                                                        }
                                                        ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-sm" style="margin-left: 25px;">
                                                <div class="row">
                                                    <label for="TaxAlloForm" class="col-sm col-form-label text-muted">Tax Allocation</label>
                                                    <div class="col-sm-9">
                                                        <div class="input-group date" id="TaxAllo" data-target-input="nearest">
                                                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TaxAllo" id="TaxAlloForm" placeholder="开票日期 " required name="TaxAlloForm" value="<?php echo $TaxAllocate_Index; ?>" />
                                                            <div class="input-group-append" data-target="#TaxAllo" data-toggle="datetimepicker">
                                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <label for="IdPpn" class="col-sm col-form-label text-muted">PPN</label>
                                                    <div class="col-sm-9">
                                                        <?php
                                                        if ($StatusInvHd_Index == 'c' or  $StatusInvHd_Index == 'd'  or  $StatusInvHd_Index == 'v') {
                                                            echo '<select name="IdPpn" id="IdPpn" class="form-control form-control-sm" required style="width: 100%;  pointer-events: none;">';
                                                        } else {
                                                            echo '<select name="IdPpn" id="IdPpn" class="form-control form-control-sm" required>';
                                                        }
                                                        ?>

                                                        <option value="" selected disabled>税</option>
                                                        <?php
                                                        $qPpn = mysqli_query($koneksi, "SELECT IdTax as IdPpn, KetTax as KetPpn FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' ORDER BY NmTax");
                                                        while ($data_qPpn = mysqli_fetch_array($qPpn)) {
                                                            $IdPpn = $data_qPpn['IdPpn'];
                                                            $KetPpn = $data_qPpn['KetPpn'];

                                                            if ($IdPpn_Index == $IdPpn) {
                                                                echo "<option value=" . $IdPpn . " selected>" . $KetPpn . "</option>";
                                                            } else {
                                                                echo "<option value=" . $IdPpn . ">" . $KetPpn . "</option>";
                                                            }
                                                        }
                                                        ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <label for="IdPph" class="col-sm col-form-label text-muted">PPh</label>
                                                    <div class="col-sm-9">
                                                        <?php
                                                        if ($StatusInvHd_Index == 'c' or  $StatusInvHd_Index == 'd' or  $StatusInvHd_Index == 'v') {
                                                            echo '<select name="IdPph" id="IdPph" class="form-control form-control-sm" required style="width: 100%;  pointer-events: none;">';
                                                        } else {
                                                            echo '<select name="IdPph" id="IdPph" class="form-control form-control-sm" required>';
                                                        }
                                                        ?>
                                                        <option value="" selected disabled>税</option>
                                                        <?php
                                                        $qPph = mysqli_query($koneksi, "SELECT IdTax as IdPph, KetTax as KetPph FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH' ORDER BY NmTax");
                                                        while ($data_qPph = mysqli_fetch_array($qPph)) {
                                                            $IdPph = $data_qPph['IdPph'];
                                                            $KetPph = $data_qPph['KetPph'];

                                                            if ($IdPph_Index == $IdPph) {
                                                                echo "<option value=" . $IdPph . " selected>" . $KetPph . "</option>";
                                                            } else {
                                                                echo "<option value=" . $IdPph . ">" . $KetPph . "</option>";
                                                            }
                                                        }
                                                        ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- dropdown Dpp Nilai lain -->
                                        <script type="text/javascript">
                                            $(document).ready(function() {
                                                $('#IdPpn').change(function() {

                                                    var IdPpn = $('#IdPpn').val();
                                                    var Gt_Dpp = $('#Gt_Dpp').val();

                                                    $("#loaderIcon-DetailDppNilaiLain").show();

                                                    $.ajax({
                                                        type: 'POST',
                                                        url: 'Pages/Finance/SalesInvoice/NewInv/DetailDppNilaiLain.php',
                                                        data: 'IdPpn=' + IdPpn + '&Gt_Dpp=' + Gt_Dpp,
                                                        success: function(data) {

                                                            $("#DetailDppNilaiLain").html(data);
                                                            $("#loaderIcon-DetailDppNilaiLain").hide();
                                                        }
                                                    });
                                                });
                                            });
                                        </script>

                                        <!-- dropdown ppn -->
                                        <script type="text/javascript">
                                            $(document).ready(function() {
                                                $('#IdPpn').change(function() {

                                                    var IdPpn = $('#IdPpn').val();
                                                    var Gt_Dpp = $('#Gt_Dpp').val();

                                                    $("#loaderIcon-DetailPpn").show();

                                                    $.ajax({
                                                        type: 'POST',
                                                        url: 'Pages/Finance/SalesInvoice/NewInv/DetailPpn.php',
                                                        data: 'IdPpn=' + IdPpn + '&Gt_Dpp=' + Gt_Dpp,
                                                        success: function(data) {

                                                            $("#DetailPpn").html(data);
                                                            $("#loaderIcon-DetailPpn").hide();
                                                        }
                                                    });
                                                });
                                            });
                                        </script>

                                        <!-- dropdown pph -->
                                        <script type="text/javascript">
                                            $(document).ready(function() {
                                                $('#IdPph').change(function() {

                                                    var IdPph = $('#IdPph').val();
                                                    var Gt_Dpp = $('#Gt_Dpp').val();

                                                    $("#loaderIcon-DetailPph").show();

                                                    $.ajax({
                                                        type: 'POST',
                                                        url: 'Pages/Finance/SalesInvoice/NewInv/DetailPph.php',
                                                        data: 'IdPph=' + IdPph + '&Gt_Dpp=' + Gt_Dpp,
                                                        success: function(data) {

                                                            $("#DetailPph").html(data);
                                                            $("#loaderIcon-DetailPph").hide();
                                                        }
                                                    });
                                                });
                                            });
                                        </script>

                                    </div>
                                <?php
                                }
                                ?>

                                <!-- DETAIL ITEM -->
                                <div class="callout callout-success">

                                    <div id="alertDt"></div>

                                    <div class="row">
                                        <div class="col-sm">
                                            <?php
                                            if ($StatusInvHd_Index == 'a') {
                                            ?>
                                                <div class="card">
                                                    <div class="card-body">
                                                        <form method="post">

                                                            <div class="row form-group">
                                                                <div class="col-sm-2">
                                                                    <label for="KdCoaInvDt" class="text-muted small">Account</label>
                                                                    <select class="form-control select2" id="KdCoaInvDt">
                                                                        <option value="" hidden selected disabled>Account</option>
                                                                        <?php
                                                                        $q7 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail");
                                                                        while ($data_q7 = mysqli_fetch_array($q7)) {
                                                                            $KdCoaDetail = $data_q7['KdCoaDetail'];
                                                                            $NmCoaDetail = $data_q7['NmCoaDetail'];
                                                                            echo "<option value=" . $KdCoaDetail . ">" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>

                                                                <div class="col-sm-3">
                                                                    <label for="NmInvDt" class="text-muted small">Contract Details</label>
                                                                    <input type="text" class="form-control" placeholder="Contract Details (Optional)" spellcheck="false" id="NoKontrak" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                                                                </div>
                                                                <div class="col-sm-1">
                                                                    <label for="IdMsItemSat" class="text-muted small">UOM</label>
                                                                    <select class="form-control select2" id="IdMsItemSat">
                                                                        <option value="" hidden selected disabled>UOM</option>
                                                                        <?php
                                                                        $q8 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                                                        while ($data_q8 = mysqli_fetch_array($q8)) {
                                                                            $IdMsItemSat = $data_q8['IdMsItemSat'];
                                                                            $NmMsItemSat = $data_q8['NmMsItemSat'];
                                                                            echo "<option value=" . $IdMsItemSat . ">" . $NmMsItemSat . "</option>";
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>

                                                                <div class="text-center col-sm-1">
                                                                    <label for="QtyInvDt" class="text-muted small">Qty</label>
                                                                    <input type="text" class="form-control text-right" placeholder="Qty" spellcheck="false" id="QtyInvDt" onchange="kalkulator()">
                                                                </div>

                                                                <div class="text-center" style="width: 70px;">
                                                                    <label for="PluasMinus" class="text-muted small">Type</label>
                                                                    <select class="form-control" id='PlusMinus'>
                                                                        <option value=""></option>
                                                                        <option value="Plus">Dr</option>
                                                                        <option value="Minus">Cr</option>
                                                                    </select>
                                                                </div>

                                                                <div class="col-sm text-center">
                                                                    <label for="UnitPriceInvDt" class="text-muted small text-right">Unit Price</label>
                                                                    <input type="text" class="form-control text-right" placeholder="Unit Price" spellcheck="false" id="UnitPriceInvDt" onchange="kalkulator()">
                                                                </div>
                                                                <div class="col-sm text-center">
                                                                    <label for="SubtotalInvDt" class="text-muted small text-right">Line Amount</label>
                                                                    <input type="text" class="form-control text-right" placeholder="Amount" spellcheck="false" id="SubtotalInvDt" readonly>
                                                                </div>

                                                            </div>

                                                            <div class="row form-group">
                                                                <div class="col-sm">
                                                                    <input type="text" class="form-control" placeholder="Description" spellcheck="false" id="NmInvDt">
                                                                </div>
                                                                <div class="col-sm-1">
                                                                    <div>
                                                                        <input type="button" class="btn btn-success text-bold col-sm" id="SubmitDt" value=" ADD ">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Qty format number -->
                                                            <script type="text/javascript">
                                                                var rupiah = document.getElementById('QtyInvDt');
                                                                rupiah.addEventListener('keyup', function(e) {
                                                                    // tambahkan 'Rp.' pada saat form di ketik
                                                                    // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                                                                    rupiah.value = formatRupiah(this.value, '');
                                                                });

                                                                /* Fungsi formatRupiah */
                                                                function formatRupiah(angka, prefix) {
                                                                    var number_string = angka.replace(/[^,\d]/g, '').toString(),
                                                                        split = number_string.split(','),
                                                                        sisa = split[0].length % 3,
                                                                        rupiah = split[0].substr(0, sisa),
                                                                        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                                                                    // tambahkan titik jika yang di input sudah menjadi angka ribuan
                                                                    if (ribuan) {
                                                                        separator = sisa ? '.' : '';
                                                                        rupiah += separator + ribuan.join('.');
                                                                    }

                                                                    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                                                                    return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
                                                                }
                                                            </script>

                                                            <!-- unit price format number -->
                                                            <script type="text/javascript">
                                                                var rupiahUp = document.getElementById('UnitPriceInvDt');
                                                                rupiahUp.addEventListener('keyup', function(e) {
                                                                    // tambahkan 'Rp.' pada saat form di ketik
                                                                    // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                                                                    rupiahUp.value = formatRupiah(this.value, '');
                                                                });

                                                                /* Fungsi formatRupiah */
                                                                function formatRupiah(angka, prefix) {
                                                                    var number_string = angka.replace(/[^,\d]/g, '').toString(),
                                                                        split = number_string.split(','),
                                                                        sisa = split[0].length % 3,
                                                                        rupiahUp = split[0].substr(0, sisa),
                                                                        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                                                                    // tambahkan titik jika yang di input sudah menjadi angka ribuan
                                                                    if (ribuan) {
                                                                        separator = sisa ? '.' : '';
                                                                        rupiahUp += separator + ribuan.join('.');
                                                                    }

                                                                    rupiahUp = split[1] != undefined ? rupiahUp + ',' + split[1] : rupiahUp;
                                                                    return prefix == undefined ? rupiahUp : (rupiahUp ? '' + rupiahUp : '');
                                                                }
                                                            </script>

                                                            <!-- kalkulator -->
                                                            <script>
                                                                function kalkulator() {
                                                                    var QtyDtKotor = document.getElementById('QtyInvDt').value;
                                                                    var QtyDtKotor1 = QtyDtKotor.replace(/\./g, '');
                                                                    var QtyDt = QtyDtKotor1.replace(/,/g, '.');

                                                                    var UnitPriceDtKotor = document.getElementById('UnitPriceInvDt').value;
                                                                    var UnitPriceDtKotor1 = UnitPriceDtKotor.replace(/\./g, '');
                                                                    var UnitPriceDt = UnitPriceDtKotor1.replace(/,/g, '.');

                                                                    Subtotal = QtyDt * UnitPriceDt;

                                                                    // Fix: Properly format number with decimal handling
                                                                    var parts = Subtotal.toString().split('.');
                                                                    var integerPart = parts[0];
                                                                    var decimalPart = parts[1] || '';
                                                                    // Limit decimal to 2 places
                                                                    if (decimalPart.length > 2) {
                                                                        decimalPart = decimalPart.substring(0, 2);
                                                                    }
                                                                    
                                                                    // Format integer part with thousand separators
                                                                    var sisa = integerPart.length % 3;
                                                                    var rupiahSt = integerPart.substr(0, sisa);
                                                                    var ribuan = integerPart.substr(sisa).match(/\d{3}/g);
                                                                    
                                                                    if (ribuan) {
                                                                        var separator = sisa ? '.' : '';
                                                                        rupiahSt += separator + ribuan.join('.');
                                                                    } else if (rupiahSt === '') {
                                                                        rupiahSt = integerPart;
                                                                    }
                                                                    
                                                                    // Add decimal part back if exists
                                                                    if (decimalPart !== '') {
                                                                        rupiahSt += ',' + decimalPart;
                                                                    }

                                                                    document.getElementById('SubtotalInvDt').value = '' + rupiahSt;

                                                                }
                                                            </script>

                                                            <!-- submit detail data -->
                                                            <script type="text/javascript">
                                                                $('#SubmitDt').on('click', function() {
                                                                    var form_data = new FormData();

                                                                    //default
                                                                    form_data.append('a_IdInvHd', $("#IdInvHd").val());

                                                                    //content
                                                                    form_data.append('a_KdCoaInvDt', $("#KdCoaInvDt").val());
                                                                    form_data.append('a_NmInvDt', $("#NmInvDt").val());
                                                                    form_data.append('a_IdMsItemSat', $("#IdMsItemSat").val());
                                                                    form_data.append('a_QtyInvDt', $("#QtyInvDt").val());
                                                                    form_data.append('a_UnitPriceInvDt', $("#UnitPriceInvDt").val());
                                                                    form_data.append('a_SubtotalInvDt', $("#SubtotalInvDt").val());

                                                                    form_data.append('a_PlusMinus', $("#PlusMinus").val());
                                                                    form_data.append('a_NoKontrak', $("#NoKontrak").val());



                                                                    $.ajax({
                                                                        url: 'Pages/Finance/SalesInvoice/NewInv/Save_Detail.php', // <-- point to server-side PHP script 
                                                                        dataType: 'text', // <-- what to expect back from the PHP script, if anything
                                                                        cache: false,
                                                                        contentType: false,
                                                                        processData: false,
                                                                        data: form_data,
                                                                        type: 'post',
                                                                        success: function(data) {
                                                                            if (data == 'Kosong') {
                                                                                $('#alertDt').html(
                                                                                    '<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div><br>'
                                                                                );
                                                                            } else if (data == 'true') {
                                                                                FetchRecord();
                                                                                $('#alertDt').html(
                                                                                    '<div class="text-success"><i class="fa-solid fa-square-check"></i> Data successfully saved</div><br>'
                                                                                );

                                                                                //reset form
                                                                                $("#KdCoaInvDt").val('').select2();
                                                                                $("#NmInvDt").val('');
                                                                                $("#IdMsItemSat").val('').select2();
                                                                                $("#QtyInvDt").val('');
                                                                                $("#UnitPriceInvDt").val('');
                                                                                $("#SubtotalInvDt").val('');
                                                                                $("#PlusMinus").val('');
                                                                                $("#NoKontrak").val('');



                                                                            } else if (data == 'StatusBerubah') {
                                                                                $('#alertDt').html(
                                                                                    '<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Tanggal Berubah)</div><br>'
                                                                                );
                                                                            } else {
                                                                                $('#alertDt').html(
                                                                                    '<div class="text-danger">Add Data Failed</div><br>'
                                                                                );
                                                                            }
                                                                        }
                                                                    });

                                                                });
                                                            </script>
                                                        </form>
                                                    </div>
                                                </div>
                                            <?php
                                            }
                                            ?>

                                            <div id="list">
                                                <div id="DataList"></div>
                                            </div>

                                            <!-- fetch data -->
                                            <script type="text/javascript">
                                                $(document).ready(function() {
                                                    //menampilkan data saat load
                                                    FetchRecord();
                                                })
                                            </script>

                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- TAB BAWAH ISI-->
                            <?php
                            $q11 = mysqli_query($koneksi, "SELECT
                                                                tr_inv_hd_rev.RevKe,
                                                                tr_inv_hd_rev.StatusCode AS  StatusCode_Rev,
                                                                tr_inv_hd_rev.TaxAllocate AS TaxAllocate_Rev,
                                                                tr_inv_hd_rev.IdPpn AS IdPpn_Rev,
                                                                tr_inv_hd_rev.IdPph AS IdPph_Rev,
                                                                tr_inv_hd_rev.IdInvHdRev AS IdInvHdRev_Rev,
                                                                tr_inv_hd_rev.NilaiPpn AS NilaiPpn_Rev,
                                                                tr_inv_hd_rev.NilaiPph AS NilaiPph_Rev,
                                                                tr_inv_hd_rev.TotalInv AS TotalInv_Rev,
                                                                tr_inv_hd_rev.TotalDpp AS TotalDpp_Rev,
                                                                tr_inv_hd_rev.DppNilaiLain AS DppNilaiLain_Rev,
                                                                tr_inv_hd_rev.StatusInvHdRev AS StatusInvHdRev_Rev
                                                            FROM
                                                                tr_inv_hd_rev
                                                            WHERE
                                                                tr_inv_hd_rev.IdInvHd = '$IdInvHd'
                                                            ");
                            while ($data_q11 = mysqli_fetch_assoc($q11)) {
                                $RevKeBawah = $data_q11['RevKe'];
                                $StatusCode_Rev  = $data_q11['StatusCode_Rev'];
                                $TaxAllocate_Rev = $data_q11['TaxAllocate_Rev'];

                                $IdPpn_Rev = $data_q11['IdPpn_Rev'];
                                $IdPph_Rev = $data_q11['IdPph_Rev'];

                                $IdInvHdRev_Rev = $data_q11['IdInvHdRev_Rev'];


                                $TotalDpp_Rev = $data_q11['TotalDpp_Rev'];
                                $DppNilaiLain_Rev = $data_q11['DppNilaiLain_Rev'];
                                $NilaiPpn_Rev = $data_q11['NilaiPpn_Rev'];
                                $NilaiPph_Rev = $data_q11['NilaiPph_Rev'];
                                $TotalInv_Rev = $data_q11['TotalInv_Rev'];

                                $StatusInvHdRev_Rev = $data_q11['StatusInvHdRev_Rev'];

                            ?>
                                <div class='tab-pane fade' id='Tab-<?php echo $RevKeBawah; ?>' role='tabpanel' aria-labelledby='custom-content-below-profile-tab'>
                                    <!-- INVOICE TAXES REVISION-->
                                    <?php
                                    //echo 'StatusInvHd_Index = ' . $StatusInvHd_Index . '<br>';
                                    //echo 'Tab = ' . $RevKeBawah . '<br>';
                                    if ($StatusInvHd_Index == 'd' or $StatusInvHd_Index == 'e' or $StatusInvHd_Index == 'v') {
                                    ?>
                                        <div class="callout callout-warning">

                                            <div class="row">
                                                <div class="col-sm">
                                                    <h6 class="text-warning"><i>Taxes Detail</i></h6>
                                                </div>
                                                <?php
                                                if ($StatusInvHdRev_Rev == 'a') {
                                                    echo '
                                                        <div class="col-sm text-right form-group">
                                                            <a data-toggle="modal" data-target="#Form_DelRev" onclick="DelRev(' . $RevKeBawah . ')" class="btn btn-danger btn-xs" style="text-decoration: none;" title="Delete">Del</a>
                                                            <a data-toggle="modal" data-target="#Form_PostRev" onclick="PostRev(' . $RevKeBawah . ')" class="btn bg-fuchsia btn-xs" style="text-decoration: none;" title="Posting">Post</a>
                                                        </div>
                                                    ';
                                                }
                                                ?>

                                            </div>

                                            <div class="row">
                                                <div class="col-sm" style="margin-right: 25px;">
                                                    <div class="row">
                                                        <label for="IdType-<?php echo $RevKeBawah; ?>" class="col-sm col-form-label text-muted">Transaction Code</label>
                                                        <div class="col-sm-9">
                                                            <select class="form-control form-control-sm" id="IdType-<?php echo $RevKeBawah; ?>" required style="width: 100%;" name="IdType-<?php echo $RevKeBawah; ?>" disabled>
                                                                <?php
                                                                $q3 = mysqli_query($koneksi, "SELECT IdType, NmType FROM ms_fp_type WHERE StatusType = 'y' ORDER BY IdType");
                                                                while ($data_q3 = mysqli_fetch_array($q3)) {
                                                                    $IdType = $data_q3['IdType'];
                                                                    $NmType = $data_q3['NmType'];

                                                                    if ($TransCode_Index == $IdType) {
                                                                        echo "<option value=" . $IdType . " selected>" . $IdType . ' - ' . $NmType . "</option>";
                                                                    } else {
                                                                        echo "<option value=" . $IdType . ">" . $IdType . ' - ' . $NmType . "</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <label for="IdStatusFp-<?php echo $RevKeBawah; ?>" class="col-sm col-form-label text-muted">Status</label>
                                                        <div class="col-sm-9">
                                                            <select class="form-control form-control-sm" id="IdStatusFp-<?php echo $RevKeBawah; ?>" required name="IdStatusFp-<?php echo $RevKeBawah; ?>" disabled>
                                                                <?php
                                                                if ($StatusCode_Rev == '0') {
                                                                    echo '
                                                                        <option value="0" selected>0 - Normal</option>
                                                                        <option value="1">1 - Pembetulan</option>
                                                                    ';
                                                                } else {
                                                                    echo '
                                                                        <option value="0">0 - Normal</option>
                                                                        <option value=' . $StatusCode_Rev . ' selected>' . $StatusCode_Rev . ' - Pengganti</option>
                                                                    ';
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <label for="NoFaktur-<?php echo $RevKeBawah; ?>" class="col-sm col-form-label text-muted">Nomor Faktur</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control form-control-sm" id="NoFaktur-<?php echo $RevKeBawah; ?>" name="NoFaktur-<?php echo $RevKeBawah; ?>" value="<?php echo $NoFaktur_Index; ?>" disabled>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm" style="margin-left: 25px;">
                                                    <div class="row">
                                                        <label for="TaxAlloForm-<?php echo $RevKeBawah; ?>" class="col-sm col-form-label text-muted">Tax Allocation</label>
                                                        <div class="col-sm-9">
                                                            <div class="input-group date" id="TaxAllo" data-target-input="nearest">
                                                                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TaxAllo" id="TaxAlloForm-<?php echo $RevKeBawah; ?>" placeholder="开票日期 " required name="TaxAlloForm-<?php echo $RevKeBawah; ?>" value="<?php echo $TaxAllocate_Rev; ?>" disabled />
                                                                <div class="input-group-append" data-target="#TaxAllo" data-toggle="datetimepicker">
                                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <label for="IdPpn-<?php echo $RevKeBawah; ?>" class="col-sm col-form-label text-muted">PPN</label>
                                                        <div class="col-sm-9">
                                                            <select name="IdPpn-<?php echo $RevKeBawah; ?>'" id="IdPpn-<?php echo $RevKeBawah; ?>" class="form-control form-control-sm" required disabled>
                                                                <?php
                                                                $qPpn = mysqli_query($koneksi, "SELECT IdTax as IdPpn, KetTax as KetPpn FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPN' ORDER BY NmTax");
                                                                while ($data_qPpn = mysqli_fetch_array($qPpn)) {
                                                                    $IdPpn = $data_qPpn['IdPpn'];
                                                                    $KetPpn = $data_qPpn['KetPpn'];

                                                                    if ($IdPpn_Rev == $IdPpn) {
                                                                        echo "<option value=" . $IdPpn . " selected>" . $KetPpn . "</option>";
                                                                    } else {
                                                                        echo "<option value=" . $IdPpn . ">" . $KetPpn . "</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <label for="IdPph-<?php echo $RevKeBawah; ?>" class="col-sm col-form-label text-muted">PPh</label>
                                                        <div class="col-sm-9">
                                                            <select name="IdPph-<?php echo $RevKeBawah; ?>" id="IdPph-<?php echo $RevKeBawah; ?>" class="form-control form-control-sm" required disabled>
                                                                <?php
                                                                $qPph = mysqli_query($koneksi, "SELECT IdTax as IdPph, KetTax as KetPph FROM ms_tax WHERE StatusTax = 'y' AND NmTax = 'PPH' ORDER BY NmTax");
                                                                while ($data_qPph = mysqli_fetch_array($qPph)) {
                                                                    $IdPph = $data_qPph['IdPph'];
                                                                    $KetPph = $data_qPph['KetPph'];

                                                                    if ($IdPph_Rev == $IdPph) {
                                                                        echo "<option value=" . $IdPph . " selected>" . $KetPph . "</option>";
                                                                    } else {
                                                                        echo "<option value=" . $IdPph . ">" . $KetPph . "</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <input type="number" value="<?php echo $IdInvHdRev_Rev; ?>" id="IdInvHdRev_Rev_view-<?php echo $RevKeBawah; ?>" readonly hidden>
                                            <input type="number" value="<?php echo $RevKeBawah; ?>" id="RevKeBawah_view-<?php echo $RevKeBawah; ?>" readonly hidden>
                                        </div>
                                    <?php
                                    }
                                    ?>

                                    <!-- DETAIL ITEM -->
                                    <div class="callout callout-success">

                                        <div id="alertDt"></div>

                                        <div class="row">
                                            <div class="col-sm">
                                                <table class="table table-sm table-hover" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Account</th>
                                                            <th>Description</th>
                                                            <th>Contract</th>
                                                            <th>Uom</th>
                                                            <th class='text-right'>Qty</th>
                                                            <th class='text-right'>Unit Price</th>
                                                            <th class='text-right'>Line Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $NoUrutDet = 1;
                                                        $q12 = mysqli_query($koneksi, "SELECT
                                                                                    tr_inv_dt_rev.IdInvDt AS IdInvDt_RevDt,
                                                                                    tr_inv_dt_rev.KdCoaInvDt AS KdCoaInvDt_RevDt,
                                                                                    tr_inv_dt_rev.NmInvDt AS NmInvDt_RevDt,
                                                                                    tr_inv_dt_rev.IdMsItemSat AS IdMsItemSat_RevDt,
                                                                                    tr_inv_dt_rev.QtyInvDt AS QtyInvDt_RevDt,
                                                                                    tr_inv_dt_rev.UnitPriceInvDt AS UnitPriceInvDt_RevDt,
                                                                                    tr_inv_dt_rev.SubtotalInvDt AS SubtotalInvDt_RevDt,
                                                                                    tr_inv_dt_rev.NoKontrak AS NoKontrak_RevDt,
                                                                                    tr_inv_dt_rev.IdInvDtAsal AS IdInvDtAsal_RevDt,
                                                                                    mscoa4_detail.NmCoaDetail AS NmCoaDetail_RevDt,
                                                                                    ms_item_satuan.NmMsItemSat AS NmMsItemSat_Rev
                                                                                FROM
                                                                                    tr_inv_dt_rev
                                                                                    JOIN mscoa4_detail ON tr_inv_dt_rev.KdCoaInvDt = mscoa4_detail.KdCoaDetail
                                                                                    JOIN ms_item_satuan ON tr_inv_dt_rev.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                                                WHERE
                                                                                    tr_inv_dt_rev.IdInvHdRev  ='$IdInvHdRev_Rev'
                                                                                ");
                                                        while ($data_q12 = mysqli_fetch_assoc($q12)) {
                                                            $IdInvDt_RevDt = $data_q12['IdInvDt_RevDt'];
                                                            $KdCoaInvDt_RevDt = $data_q12['KdCoaInvDt_RevDt'];
                                                            $NmInvDt_RevDt = $data_q12['NmInvDt_RevDt'];
                                                            $IdMsItemSat_RevDt = $data_q12['IdMsItemSat_RevDt'];
                                                            $QtyInvDt_RevDt = $data_q12['QtyInvDt_RevDt'];
                                                            $UnitPriceInvDt_RevDt = $data_q12['UnitPriceInvDt_RevDt'];
                                                            $SubtotalInvDt_RevDt = $data_q12['SubtotalInvDt_RevDt'];
                                                            $NoKontrak_RevDt = $data_q12['NoKontrak_RevDt'];
                                                            $IdInvDtAsal_RevDt = $data_q12['IdInvDtAsal_RevDt'];

                                                            $NmCoaDetail_RevDt = $data_q12['NmCoaDetail_RevDt'];
                                                            $NmMsItemSat_Rev  = $data_q12['NmMsItemSat_Rev'];

                                                            echo "
                                                                <tr>
                                                                    <td scope='row'>$NoUrutDet</td>
                                                                    <td>$KdCoaInvDt_RevDt - $NmCoaDetail_RevDt</td>
                                                                    <td>$NmInvDt_RevDt </td>
                                                                    <td>$NoKontrak_RevDt</td>
                                                                    <td>$NmMsItemSat_Rev</td>
                                                                    <td class='text-right'>" . number_format($QtyInvDt_RevDt, 2, ',', '.') . "</td>
                                                                    <td class='text-right'>" . number_format($UnitPriceInvDt_RevDt, 2, ',', '.') . "</td>
                                                                    <td class='text-right'>" . number_format($SubtotalInvDt_RevDt, 2, ',', '.') . "</td>
                                                                </tr>
                                                            ";

                                                            $NoUrutDet++;
                                                        }



                                                        ?>
                                                    </tbody>

                                                    <tfoot>
                                                        <tr>
                                                            <th colspan="7" class="text-right">
                                                                <div class="row text-right">
                                                                    <div class="col-sm">
                                                                        Untaxed Amount / 未含税金额
                                                                    </div>
                                                                </div>
                                                                <div class="row text-right">
                                                                    <div class="col-sm">
                                                                        DPP Nilai Lain
                                                                    </div>
                                                                </div>
                                                                <div class="row text-right">
                                                                    <div class="col-sm">
                                                                        PPN / 税
                                                                    </div>
                                                                </div>
                                                                <div class="row text-right">
                                                                    <div class="col-sm">
                                                                        PPh / 税
                                                                    </div>
                                                                </div>
                                                                <div class="row text-right">
                                                                    <div class="col-sm">
                                                                        Total / 总计
                                                                    </div>
                                                                </div>
                                                            </th>

                                                            <th class="text-right">
                                                                <div class="row text-right">
                                                                    <div class="col-sm">
                                                                        <?php echo number_format($TotalDpp_Rev, 2, ',', '.'); ?>
                                                                    </div>
                                                                </div>
                                                                <div class="row text-right">
                                                                    <div class="col-sm">
                                                                        <div id="DppLainDiv"><?php echo number_format($DppNilaiLain_Rev, 2, ',', '.'); ?><input type="number" id="DppNilaiLain" value="<?php echo $DppNilaiLainCek2; ?>" name="DppNilaiLain" hidden readonly></div>
                                                                    </div>
                                                                </div>
                                                                <div class="row text-right">
                                                                    <div class="col-sm">
                                                                        <div id="PpnDiv"><?php echo number_format($NilaiPpn_Rev, 2, ',', '.'); ?><input type="number" id="NilaiPpn" value="<?php echo $NilaiPpn; ?>" name="NilaiPpn" hidden readonly></div>
                                                                    </div>
                                                                </div>
                                                                <div class="row text-right">
                                                                    <div class="col-sm">
                                                                        <div id="PphDiv"><?php echo number_format($NilaiPph_Rev, 2, ',', '.'); ?><input type="number" id="NilaiPph" value="<?php echo $NilaiPph; ?>" name="NilaiPph" hidden readonly></div>
                                                                        <span id="DetailPph"></span>
                                                                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPph" style="display:none" />
                                                                    </div>
                                                                </div>
                                                                <div class="row text-right">
                                                                    <div class="col-sm">
                                                                        <?php echo number_format($TotalInv_Rev, 2, ',', '.'); ?>
                                                                    </div>
                                                                </div>

                                                            </th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            <?php
                            }
                            ?>

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- end of tab -->

    </div>

    <!-- date properties -->
    <script>
        $('#TglInv').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#TaxAllo').datetimepicker({
            format: 'MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#InvDueDate').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>


    <!-- fetch data view -->
    <script type="text/javascript">
        //fetch menampilkan data detail
        function FetchRecord() {
            var IdInvHd = $('#IdInvHd').val();
            var NilaiPpn_Index = $('#NilaiPpn_Index').val();
            var NilaiPph_Index = $('#NilaiPph_Index').val();
            var StatusInvHd_Index = $('#StatusInvHd_Index').val();
            var KoefDpp_Index = $('#KoefDpp_Index').val();
            var NmTax_Index = $('#NmTax_Index').val();
            var KetTax_Index = $('#KetTax_Index').val();

            $.ajax({
                type: 'post',
                url: 'Pages/Finance/SalesInvoice/NewInv/GetDataDetail.php',
                data: {
                    IdInvHd: IdInvHd,
                    NilaiPpn_Index: NilaiPpn_Index,
                    NilaiPph_Index: NilaiPph_Index,
                    StatusInvHd_Index: StatusInvHd_Index,
                    KoefDpp_Index: KoefDpp_Index,
                    NmTax_Index: NmTax_Index,
                    KetTax_Index: KetTax_Index,
                },

                success: function(data) {
                    if (data != '') {
                        $('#DataList').html(data);
                    }
                }
            })
        }
    </script>


    <!-- Add revision -->
    <script>
        function AddRev() {
            $("#PesanError_AddRev, #BtnReset_AddRev, #Loading_AddRev, #IdDiv1").hide();
            $("#ModalTitle_AddRev").html("Add Revision");
            $('#Form_AddRev').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                // Fix aria-hidden warning
                $(this).removeAttr('aria-hidden');
            });

            var IdInvHd = $("#IdInvHd").val();
            $("#IdInvHd_FormAddRev").val(IdInvHd).attr("readonly", "readonly");

            var AsalTransaksi_Index = $("#AsalTransaksi_Index").val();
            $("#AsalTransaksi_FormAddRev").val(AsalTransaksi_Index).attr("readonly", "readonly");





        }
    </script>

    <!-- Del revison -->
    <script>
        function DelRev(Id) {
            $("#PesanError_DelRev, #BtnReset_DelRev, #Loading_DelRev").hide();
            $("#ModalTitle_DelRev").html("Del Revision");
            $('#Form_DelRev').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                $(this).removeAttr('aria-hidden');
            });

            var IdInvHd = $("#IdInvHd").val();
            $("#IdInvHd_FormDelRev").val(IdInvHd).attr("readonly", "readonly");

            var AsalTransaksi_Index = $("#AsalTransaksi_Index").val();
            $("#AsalTransaksi_FormDelRev").val(AsalTransaksi_Index).attr("readonly", "readonly");

            //content
            var IdInvHdRev_Rev_view = $("#IdInvHdRev_Rev_view-" + Id).val();
            $("#IdInvHdRev_FormDelRev").val(IdInvHdRev_Rev_view).attr("readonly", "readonly");

            var RevKeBawah_view = $("#RevKeBawah_view-" + Id).val();
            $("#RevKeBawah_FormDelRev").val(RevKeBawah_view).attr("readonly", "readonly");

        }
    </script>

    <!-- Post revison -->
    <script>
        function PostRev(Id) {
            $("#PesanError_PostRev, #BtnReset_PostRev, #Loading_PostRev").hide();
            $("#ModalTitle_PostRev").html("Posting Revision");
            $('#Form_PostRev').modal({
                backdrop: 'static',
                keyboard: false
            }).on('shown.bs.modal', function() {
                $(this).removeAttr('aria-hidden');
            });

            var IdInvHd = $("#IdInvHd").val();
            $("#IdInvHd_FormPostRev").val(IdInvHd).attr("readonly", "readonly");

            var AsalTransaksi_Index = $("#AsalTransaksi_Index").val();
            $("#AsalTransaksi_FormPostRev").val(AsalTransaksi_Index).attr("readonly", "readonly");

            //content
            var IdInvHdRev_Rev_view = $("#IdInvHdRev_Rev_view-" + Id).val();
            $("#IdInvHdRev_FormPostRev").val(IdInvHdRev_Rev_view).attr("readonly", "readonly");

            var RevKeBawah_view = $("#RevKeBawah_view-" + Id).val();
            $("#RevKeBawah_FormPostRev").val(RevKeBawah_view).attr("readonly", "readonly");

        }
    </script>

</div>