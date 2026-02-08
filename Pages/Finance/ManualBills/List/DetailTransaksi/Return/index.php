<div class="card card-outline card-warning">
    <div class="card-header">
        <h3 class="card-title text-sm">Return</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="row form-group">
            <div class="col-sm">
                <a data-toggle="modal" data-target="#Form_AddReturn" onclick="AddReturn();" class="btn btn-warning btn-xs">New</a>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <?php
                $q500 = mysqli_query($koneksi, "SELECT
                                                    tr_returbill_hd.IdReturBillHd,
                                                    tr_returbill_hd.RtrDate,
                                                    tr_returbill_hd.StatusReturBill,
                                                    tr_returbill_hd.KetReturBill,
                                                    tr_returbill_hd.TotalDpp,
                                                    tr_returbill_hd.TotalPpn,
                                                    tr_returbill_hd.TotalPph,
                                                    tr_returbill_hd.TotalInv,
                                                    tr_returbill_hd.TotalDppNilaiLain
                                                FROM
                                                    tr_returbill_hd
                                                WHERE
                                                    tr_returbill_hd.IdMvb = '$IdMvb'
                                                ");
                while ($data_q500 = mysqli_fetch_assoc($q500)) {
                    $IdReturBillHd = $data_q500['IdReturBillHd'];
                    $RtrDate = $data_q500['RtrDate'];
                    $KetReturBill = $data_q500['KetReturBill'];
                    $StatusReturBill = $data_q500['StatusReturBill'];
                    if ($StatusReturBill == 'a') {
                        $StatusReturBillKata = 'Open';
                    } else if ($StatusReturBill == 'b') {
                        $StatusReturBillKata = 'Posted';
                    }

                    $TotalDpp = $data_q500['TotalDpp'];
                    $TotalPpn = $data_q500['TotalPpn'];
                    $TotalPph = $data_q500['TotalPph'];
                    $TotalInv = $data_q500['TotalInv'];
                    $TotalDppNilaiLain = $data_q500['TotalDppNilaiLain'];

                    if ($TotalPpn > 0) {
                        //ambil faktur pajak
                        $q502 = mysqli_query($koneksi, "SELECT
                                                            tr_tax_hd.IdTaxHd,
                                                            tr_tax_hd.NoFaktur,
                                                            tr_tax_hd.StatusTaxHd
                                                        FROM
                                                            tr_tax_hd
                                                            JOIN ms_tax ON tr_tax_hd.IdTax = ms_tax.IdTax AND NmTax = 'PPN'
                                                        WHERE
                                                            tr_tax_hd.NoReferensi = '$IdMvb' AND
                                                            tr_tax_hd.KeluarMasuk ='i'
                                                    ");

                        $adaInputanFp = mysqli_num_rows($q502);

                        if ($adaInputanFp > 0) {
                            $data_q502 = mysqli_fetch_assoc($q502);
                            $NoFaktur = $data_q502['NoFaktur'];
                            $StatusTaxHd = $data_q502['StatusTaxHd'];
                            $IdTaxHd = $data_q502['IdTaxHd'];

                            if ($StatusTaxHd == 'c') {
                                $LanjutFp = 'A'; //faktur pakjak sudah dilaporkan ==> retur faktur pajak
                            } else if ($StatusTaxHd == 'b') {
                                $LanjutFp = 'B'; //faktur pajak belum dilaporkan ==> void yang lama
                            } else if ($StatusTaxHd == 'a') {
                                $LanjutFp = 'C'; //faktur pajak belum diposting ==> hapus yang lama
                            }
                        } else {
                            $LanjutFp = 'D'; //ada ppn tapi faktu pajak belum diinput
                        }
                    } else {
                        $LanjutFp = 'E'; //tidak ada faktur poakak
                    }

                    if ($LanjutFp == 'A') {
                        $LanjutKata = "Faktur pajak no $NoFaktur sudah pernah dilaporkan. <br>Transaksi ini akan membuat nota retur pajak saat transaksi retur ini diposting";
                    } else if ($LanjutFp == 'B') {
                        $LanjutKata = "Faktur pajak no $NoFaktur sudah di allocate dan posting. <br>Transaksi ini akan void faktur pajak tersebut saat retur ini diposting. Silahkan input kembali";
                    } else if ($LanjutFp == 'C') {
                        $LanjutKata = "Faktur pajak no $NoFaktur masih open. <br>Transaksi ini akan menghapus faktur pajak tersebut saat retur ini diposting . Silahkan input kembali";
                    } else if ($LanjutFp == 'D') {
                        $LanjutKata = "Belum ada faktur pajak yang diinput";
                    } else if ($LanjutFp == 'E') {
                        $LanjutKata = "Tidak ada faktur pajak";
                    }

                    //a ==> baru input
                    //b ==> sudah lapor

                    if ($TotalPph < 0) {
                        //ambil faktur pajak
                        $q503 = mysqli_query($koneksi, "SELECT
                                                            tr_tax_hd.IdTaxHd AS IdPphHd,
                                                            tr_tax_hd.NoFaktur AS NoBupotPph,
                                                            tr_tax_hd.StatusTaxHd AS StatusPphHd
                                                        FROM
                                                            tr_tax_hd
                                                            JOIN ms_tax ON tr_tax_hd.IdTax = ms_tax.IdTax AND NmTax = 'PPH'
                                                        WHERE
                                                            tr_tax_hd.NoReferensi = '$IdMvb' AND
                                                            tr_tax_hd.KeluarMasuk ='i'
                                                    ");

                        $adaInputanPph = mysqli_num_rows($q503);

                        if ($adaInputanPph > 0) {
                            $data_q503 = mysqli_fetch_assoc($q503);
                            $NoBupotPph = $data_q503['NoBupotPph'];
                            $StatusPphHd = $data_q503['StatusPphHd'];
                            $IdPphHd = $data_q503['IdPphHd'];

                            if ($StatusPphHd == 'a') {
                                $LanjutPph = 'M'; //pph belum dilaporkan ==> void
                            } else if ($StatusPphHd == 'b') {
                                $LanjutPph = 'N'; //pph sudah dilaporkan ==> retur pph
                            }
                        } else {
                            $LanjutPph = 'O'; //pph belum diinput
                        }
                    } else {
                        $LanjutPph = 'P'; //tidak ada pph
                    }


                    echo "
                            <blockquote class='bg-dark quote-info'>
                                <div class='row'>
                                    <div class='col-sm-11'>
                                        <div class='row'>
                                            <div class='col-sm-3'>Return ID</div>
                                            <div class='col-sm-1'>:</div>
                                            <div class='col-sm'>$IdReturBillHd</div>
                                        </div>
                                        <div class='row'>
                                            <div class='col-sm-3'>Return Date</div>
                                            <div class='col-sm-1'>:</div>
                                            <div class='col-sm'>" . datetoindo($RtrDate) . "</div>
                                        </div>
                                        <div class='row'>
                                            <div class='col-sm-3'>Status</div>
                                            <div class='col-sm-1'>:</div>
                                            <div class='col-sm'>$StatusReturBillKata</div>
                                        </div>
                                        <div class='row'>
                                            <div class='col-sm-3'>Description</div>
                                            <div class='col-sm-1'>:</div>
                                            <div class='col-sm'>$KetReturBill</div>
                                        </div>
                                        <div class='row form-group'>
                                            <div class='col-sm-3'>Tax Invoice</div>
                                            <div class='col-sm-1'>:</div>
                                            <div class='col-sm'>$LanjutKata</div>
                                        </div>
                                    </div>
                        ";

                    if ($StatusReturBill == 'a') {

                ?>
                        <div class='col-sm text-right'>
                            <div class='row form-group'>
                                <a data-toggle='modal' data-target='#Form_DelReturn' onclick='DelReturn(<?php echo $IdReturBillHd; ?>);' class='btn btn-danger btn-xs col-12'>DEL</a>
                            </div>
                            <div class='row form-group'>
                                <?php
                                if (in_array('112_y', $ValidasiPost)) {
                                    echo "<a data-toggle='modal' data-target='#Form_PostReturn' onclick='PostReturn($IdReturBillHd);' class='btn bg-fuchsia btn-xs col-12' style='width: 3%;'>Posting</a>";
                                }
                                ?>
                            </div>
                        </div>
                <?php
                    }
                    echo "       
                                </div>

                                <div class='row form-group'>
                                    <table class= 'table table-sm table-hover' style='width:100%'>
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Desc</th>
                                                <th>Account</th>
                                                <th>Budgeting</th>
                                                <th class='text-right'>Dpp Full</th>
                                                <th class='text-right'>Dpp Atas PPN</th>
                                                <th class='text-right'>Ppn</th>
                                                <th class='text-right'>Pph</th>
                                                <th class='text-right'>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                    ";

                    $q501 = mysqli_query($koneksi, "SELECT
                                                        tr_returbill_dt.IdReturBillDt,
                                                        tr_returbill_dt.IdMvbDt,
                                                        tr_returbill_dt.KdCoaDetail,
                                                        tr_returbill_dt.NmDetailMvb,
                                                        tr_returbill_dt.NilaiDpp,
                                                        tr_returbill_dt.IdPpn,
                                                        tr_returbill_dt.IdPph,
                                                        tr_returbill_dt.NilaiPpn,
                                                        tr_returbill_dt.NilaiPph,
                                                        tr_returbill_dt.Subtotal,
                                                        tr_returbill_dt.KdMsCoaProjectDt,
                                                        tr_returbill_dt.NilaiDppLain,
                                                        ms_coa_project_dt.NmMsCoaProjectDt,
                                                        mscoa4_detail.NmCoaDetail
                                                    FROM
                                                        tr_returbill_dt
                                                        JOIN ms_coa_project_dt ON tr_returbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt 
                                                        JOIN mscoa4_detail ON tr_returbill_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail
                                                    WHERE
                                                        tr_returbill_dt.IdReturBillHd = '$IdReturBillHd'
                                                    ");
                    while ($data_q501 = mysqli_fetch_assoc($q501)) {
                        $IdReturBillDt = $data_q501['IdReturBillDt'];
                        $IdMvbDt = $data_q501['IdMvbDt'];
                        $KdCoaDetail = $data_q501['KdCoaDetail'];
                        $NmDetailMvb = $data_q501['NmDetailMvb'];
                        $NilaiDpp = $data_q501['NilaiDpp'];
                        $IdPpn = $data_q501['IdPpn'];
                        $IdPph = $data_q501['IdPph'];
                        $NilaiPpn = $data_q501['NilaiPpn'];
                        $NilaiPph = $data_q501['NilaiPph'];
                        $Subtotal = $data_q501['Subtotal'];
                        $KdMsCoaProjectDt = $data_q501['KdMsCoaProjectDt'];
                        $NilaiDppLain = $data_q501['NilaiDppLain'];
                        $NmMsCoaProjectDt  = $data_q501['NmMsCoaProjectDt'];
                        $NmCoaDetail = $data_q501['NmCoaDetail'];

                        echo "
                                            <tr>
                                                <td>$IdMvbDt</td>
                                                <td>$NmDetailMvb</td>
                                                <td>
                                                    $KdCoaDetail<br>
                                                    <quote class='text-muted'>" . ucfirst(strtolower($NmCoaDetail)) . "</quote>
                                                </td>
                                                <td>
                                                    $KdMsCoaProjectDt <br>
                                                    <quote class='text-muted'>" . ucfirst(strtolower($NmMsCoaProjectDt)) . "</quote>
                                                </td>
                                                <td class='text-right align-middle'>" . number_format($NilaiDpp, 2, ',', '.') . "</td>
                                                <td class='text-right align-middle'>" . number_format($NilaiDppLain, 2, ',', '.') . "</td>
                                                <td class='text-right align-middle'>" . number_format($NilaiPpn, 2, ',', '.') . "</td>
                                                <td class='text-right align-middle'>" . number_format($NilaiPph, 2, ',', '.') . "</td>
                                                <td class='text-right align-middle'>" . number_format($Subtotal, 2, ',', '.') . "</td>
                                            </tr>
                        ";
                    }
                    echo "
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan='4'>TOTAL</th>
                                                <th class='text-right'>" . number_format($TotalDpp, 2, ',', '.') . "</th>
                                                <th class='text-right'>" . number_format($TotalDppNilaiLain, 2, ',', '.') . "</th>
                                                <th class='text-right'>" . number_format($TotalPpn, 2, ',', '.') . "</th>
                                                <th class='text-right'>" . number_format($TotalPph, 2, ',', '.') . "</th>
                                                <th class='text-right'>" . number_format($TotalInv, 2, ',', '.') . "</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </blockquote>
                        ";

                    echo "<input type='number' id='IdReturBillHd_view-$IdReturBillHd' value='$IdReturBillHd' hidden>";
                    echo "<input type='text' id='LanjutFp_view-$IdReturBillHd' value='$LanjutFp' hidden readonly>";
                    echo "<input type='text' id='LanjutPph_view-$IdReturBillHd' value='$LanjutPph' hidden readonly>";
                    echo "<input type='text' id='IdTaxHd_view-$IdReturBillHd' value='$IdTaxHd' hidden readonly>";

                    echo "<input type='text' id='IdPpn_view-$IdReturBillHd' value='$IdPpn' hidden readonly>";
                    echo "<input type='text' id='IdPph_view-$IdReturBillHd' value='$IdPph' hidden readonly>";

                    echo "<input type='text' id='IdPphHd_view-$IdReturBillHd' value='$IdPphHd' hidden readonly>";
                }

                echo "<input type='text' id='InvNo_view' value='$InvNo' hidden readonly>";
                ?>

            </div>
        </div>

    </div>
</div>

<script>
    function AddReturn() {
        $("#PesanError_AddReturn, #BtnReset_AddReturn, #Loading_AddReturn, #Detail1").hide();
        $("#ModalTitle_AddReturn").html("New Return Transaction");
        $('#Form_AddReturn').modal({
            backdrop: 'static',
            keyboard: false
        });

        var TabWindow_Index = $("#TabWindow_Index").val();
        $("#TabWindow_FormAddReturn").val(TabWindow_Index).attr("readonly", "readonly");

        var IdMvb_Index = $("#IdMvb_Index").val();
        $("#IdMvb_FormAddReturn").val(IdMvb_Index).attr("readonly", "readonly");

        var IdProjectDba_view = $("#IdProjectDba_view").val();
        $("#IdProject_FormAddReturn").val(IdProjectDba_view).attr("readonly", "readonly");

        var NmProjectDba_view = $("#NmProjectDba_view").val();
        $("#NmProjectDba_FormAddReturn").val(NmProjectDba_view).attr("readonly", "readonly");

    }

    function DelReturn(id) {
        $("#PesanError_DelReturn, #BtnReset_DelReturn, #Loading_DelReturn").hide();
        $("#ModalTitle_DelReturn").html("Delete Return Transaction");
        $('#Form_DelReturn').modal({
            backdrop: 'static',
            keyboard: false
        });

        var TabWindow_Index = $("#TabWindow_Index").val();
        $("#TabWindow_FormDelReturn").val(TabWindow_Index).attr("readonly", "readonly");

        var IdMvb_Index = $("#IdMvb_Index").val();
        $("#IdMvb_FormDelReturn").val(IdMvb_Index).attr("readonly", "readonly");

        var IdProjectDba_view = $("#IdProjectDba_view").val();
        $("#IdProject_FormDelReturn").val(IdProjectDba_view).attr("readonly", "readonly");

        var NmProjectDba_view = $("#NmProjectDba_view").val();
        $("#NmProjectDba_FormDelReturn").val(NmProjectDba_view).attr("readonly", "readonly");

        //content
        var IdReturBillHd_view = $("#IdReturBillHd_view-" + id).val();
        $("#IdReturBillHd_FormDelReturn").val(IdReturBillHd_view).attr("readonly", "readonly");
    }

    function PostReturn(id) {
        $("#PesanError_PostReturn, #BtnReset_PostReturn, #Loading_PostReturn").hide();
        $("#ModalTitle_PostReturn").html("Posting Return Transaction");
        $('#Form_PostReturn').modal({
            backdrop: 'static',
            keyboard: false
        });

        var TabWindow_Index = $("#TabWindow_Index").val();
        $("#TabWindow_FormPostReturn").val(TabWindow_Index).attr("readonly", "readonly");

        var IdMvb_Index = $("#IdMvb_Index").val();
        $("#IdMvb_FormPostReturn").val(IdMvb_Index).attr("readonly", "readonly");

        var IdProjectDba_view = $("#IdProjectDba_view").val();
        $("#IdProject_FormPostReturn").val(IdProjectDba_view).attr("readonly", "readonly");

        var NmProjectDba_view = $("#NmProjectDba_view").val();
        $("#NmProjectDba_FormPostReturn").val(NmProjectDba_view).attr("readonly", "readonly");

        //content
        var InvNo_view = $("#InvNo_view").val();
        $("#InvNo_FormPostReturn").val(InvNo_view).attr("readonly", "readonly");

        var IdReturBillHd_view = $("#IdReturBillHd_view-" + id).val();
        $("#IdReturBillHd_FormPostReturn").val(IdReturBillHd_view).attr("readonly", "readonly");

        var LanjutFp_view = $("#LanjutFp_view-" + id).val();
        $("#LanjutFp_FormPostReturn").val(LanjutFp_view).attr("readonly", "readonly");

        var IdTaxHd_view = $("#IdTaxHd_view-" + id).val();
        $("#IdTaxHd_FormPostReturn").val(IdTaxHd_view).attr("readonly", "readonly");

        var IdPpn_view = $("#IdPpn_view-" + id).val();
        $("#IdPpn_FormPostReturn").val(IdPpn_view).attr("readonly", "readonly");

        var IdPph_view = $("#IdPph_view-" + id).val();
        $("#IdPph_FormPostReturn").val(IdPph_view).attr("readonly", "readonly");

        var LanjutPph_view = $("#LanjutPph_view-" + id).val();
        $("#LanjutPph_FormPostReturn").val(LanjutPph_view).attr("readonly", "readonly");

        var IdPphHd_view = $("#IdPphHd_view-" + id).val();
        $("#IdPphHd_FormPostReturn").val(IdPphHd_view).attr("readonly", "readonly");

        var IdSupplier = $("#IdSupplier").val();
        $("#IdSupplier_FormPostReturn").val(IdSupplier).attr("readonly", "readonly");

        var KdCoaDetailReturDba_view = $("#KdCoaDetailReturDba_view").val();
        $("#KdCoaDetailReturDba_FormPostReturn").val(KdCoaDetailReturDba_view).attr("readonly", "readonly");


    }
</script>

<style>
    blockquote.quote-info {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }

    blockquote.quote-danger {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }
</style>