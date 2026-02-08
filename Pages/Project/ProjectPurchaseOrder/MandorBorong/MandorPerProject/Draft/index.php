<table id="TableDraft" class="table table-bordered table-hover table-sm" style="width: 100%;">
    <thead>
        <tr class="text-center">
            <th>No</th>
            <th>Document & Date</th>
            <th>Job Detail</th>
            <th>Spk Note</th>
            <th>Status</th>
            <th class=" col-sm-1">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $q1 = mysqli_query($koneksi, "SELECT
                                                        tr_spk_upah_hd.IdSpkUpahHd,
                                                        tr_spk_upah_hd.TglCreateSpkUpahHd,
                                                        tr_spk_upah_hd.NmPekerjaan,
                                                        tr_spk_upah_hd.IdMandor,
                                                        ms_mandor.NmMandor,
                                                        tr_spk_upah_hd.Retensi,
                                                        tr_spk_upah_hd.TglMulai,
                                                        tr_spk_upah_hd.TglSelesai,
                                                        tr_spk_upah_hd.StatusSpkUpahHd,
                                                        tr_spk_upah_hd.KetSpkUpahHd,
                                                        tr_spk_upah_hd.TotalSpk,
                                                        tr_spk_upah_hd.JumlahPekerja,
                                                        ms_jenis_pekerjaan.NmJenisPekerjaan,
                                                        ms_jenis_pekerjaan.UpahMaxPayOff,
                                                        ms_jenis_pekerjaan.DaysClosingPeriode
                                                    FROM
                                                        tr_spk_upah_hd,
                                                        ms_mandor,
                                                        ms_jenis_pekerjaan
                                                    WHERE
                                                        tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                                        tr_spk_upah_hd.IdProject = '" . $IdProjectDefault . "' AND
                                                        tr_spk_upah_hd.KdMsCoaProjectHd = '4' AND
                                                        tr_spk_upah_hd.StatusSpkUpahHd in('a','m','n','p','q') AND
                                                        ms_jenis_pekerjaan.IdJenisPekerjaan = tr_spk_upah_hd.IdJenisPekerjaan
                                                    ORDER BY
                                                    tr_spk_upah_hd.IdSpkUpahHd
                                                ");

        while ($data_q1 = mysqli_fetch_array($q1)) {
            $IdSpkUpahHd = $data_q1['IdSpkUpahHd'];
            $TglCreateSpkUpahHd = $data_q1['TglCreateSpkUpahHd'];
            $NmPekerjaan = $data_q1['NmPekerjaan'];
            $IdMandor = $data_q1['IdMandor'];
            $NmMandor = $data_q1['NmMandor'];
            $TglMulai = $data_q1['TglMulai'];
            $TglSelesai = $data_q1['TglSelesai'];
            $Retensi = $data_q1['Retensi'];
            $KetSpkUpahHd = $data_q1['KetSpkUpahHd'];
            $TotalSpk  = $data_q1['TotalSpk'];
            $JumlahPekerja = $data_q1['JumlahPekerja'];

            $NmJenisPekerjaan = $data_q1['NmJenisPekerjaan'];
            $UpahMaxPayOff = $data_q1['UpahMaxPayOff'];
            $DaysClosingPeriode = $data_q1['DaysClosingPeriode'];

            $StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];
            if ($StatusSpkUpahHd == 'a') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock-open text-info"></i>New';
            } 
            else if ($StatusSpkUpahHd == 'm') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock-open text-info"></i> Draft Submitted';
            } 
            else if ($StatusSpkUpahHd == 'n') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock-open text-warning"></i>  Waiting for tax review';
            } 
            else if ($StatusSpkUpahHd == 'p') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock-open text-warning"></i>   Waiting for PM Approval';
            } 
            else if ($StatusSpkUpahHd == 'q') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock-open text-warning"></i>    Waiting for OD Approval';
            }
            else if ($StatusSpkUpahHd == 'b') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock text-warning"></i>     Wait HO Approval';
            } 
            else if ($StatusSpkUpahHd == 'c') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock text-danger"></i>      SPK Released';
            } 
            else if ($StatusSpkUpahHd == 'd') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock text-danger"></i>       Opname Running';
            } 
            else if ($StatusSpkUpahHd == 'e') {
                $StatusSpkUpahHd_table = '<i class="fa-solid fa-lock text-purple"></i>        Wait Close Approval';
            }

        ?>

            <tr>
                <td><?php echo $no; ?></td>
                <td>
                    <?php echo $IdSpkUpahHd; ?>
                    <br> <br>
                    <dl class="row">
                        <dt class="col-sm-4">Create</dt>
                        <dd class="col-sm-8"><?php echo datetoindo($TglCreateSpkUpahHd); ?></dd>
                        <dt class="col-sm-4">Start</dt>
                        <dd class="col-sm-8"><?php echo datetoindo($TglMulai); ?></dd>
                        <dt class="col-sm-4">Finish</dt>
                        <dd class="col-sm-8"><?php echo datetoindo($TglSelesai); ?></dd>
                    </dl>
                </td>

                <td>
                    <b><?php echo strtoupper($NmJenisPekerjaan); ?></b>
                    <quote class="text-muted"><?php echo $NmPekerjaan; ?></quote>
                    <br> <br>

                    <dl class="row">
                        <dt class="col-sm-4">Mandor</dt>
                        <dd class="col-sm-8"><?php echo $IdMandor . '-' . $NmMandor; ?></dd>
                        <dt class="col-sm-4">Est Pekerja</dt>
                        <dd class="col-sm-8"><?php echo number_format($JumlahPekerja, 0, ',', '.'); ?> Orang</dd>
                        <dt class="col-sm-4">Nilai Spk</dt>
                        <dd class="col-sm-8">Rp. <?php echo number_format($TotalSpk, 2, ',', '.'); ?></dd>
                        <dt class="col-sm-4">Retensi</dt>
                        <dd class="col-sm-8"><?php echo number_format($Retensi, 0, ',', '.'); ?> %</dd>
                    </dl>
                </td>

                <td><?php echo $KetSpkUpahHd; ?></td>
                <td><?php echo $StatusSpkUpahHd_table; ?></td>
                <td class="">
                    <?php
                        if(in_array('74_y',$ValidasiAccess)){
                            ?>
                                <a href="media?page=c252&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2='.$IdSpkUpahHd.'&detail_3=1&detail_4=Qs&detail_5=0'); ?>" class="btn btn-outline-info btn-xs col-12">View & Setup</a>
                            <?php
                        }
                        else {
                            ?>
                                <a  class="btn btn-outline-info btn-xs col-12 disabled">View & Setup</a>
                            <?php
                        }
                    ?>

                    <br><br>
                    <?php
                        if(in_array('74_y',$ValidasiInput)){
                            ?>
                                <a data-toggle="modal" data-target="#Form_DelSpk" onclick="DelSpk(<?php echo $no; ?>);" class="btn btn-outline-danger btn-xs col-12">Delete</a>
                            <?php
                        }
                        else {
                            ?>
                                <a class="btn btn-outline-danger btn-xs col-12 disabled">Delete</a>
                            <?php
                        }
                    ?>
                </td>
            </tr>

            <input type="text" id="IdSpkUpahHd_view-<?php echo $no; ?>" value="<?php echo $IdSpkUpahHd; ?>" hidden readonly>
            <input type="text" id="NmPekerjaan_view-<?php echo $no; ?>" value="<?php echo $NmPekerjaan; ?>" hidden readonly>
            <input type="text" id="NmMandor_view-<?php echo $no; ?>" value="<?php echo $NmMandor; ?>" hidden readonly>
            <input type="text" id="IdMandor_view-<?php echo $no; ?>" value="<?php echo $IdMandor; ?>" hidden readonly>

            <?php
            $no++;
        }
        ?>
        <input type="text" id="IdProjectDefault" value="<?php echo $IdProjectDefault; ?>" hidden  readonly>
        <input type="text" id="NmProjectDefault" value="<?php echo $NmProject; ?>"  hidden readonly>
        <input type="number" id="TabWindow_view" value="1"   readonly hidden>
    </tbody>
</table>

<!-- table properties -->
<script>
    $(function() {
        $('#TableDraft').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "order": [ 4, "desc" ],
        });
    });
</script>

<!-- Delete spk -->
<script>
    function DelSpk(no) {
        $("#PesanError_DelSpk, #Loading_DelSpk, #BtnReset_DelSpk").hide();
        $("#ModalTitle_DelSpk").html("Delete Draft SPK");
        $('#Form_DelSpk').modal({backdrop: 'static', keyboard: false}) 

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefaultDelForm").val(IdProjectDefault).attr("readonly", "readonly");

        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view-" + no).val();
        $("#IdSpkUpahHd_DelForm").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var NmPekerjaan_view = $("#NmPekerjaan_view-" + no).val();
        $("#NmPekerjaan_DelForm").val(NmPekerjaan_view).attr("readonly", "readonly");

        var NmMandor_view = $("#NmMandor_view-" + no).val();
        $("#NmMandor_DelForm").val(NmMandor_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_DelForm").val(TabWindow_view).attr("readonly", "readonly");

    }
</script>