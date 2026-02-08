<div class="row">
    <div class="col">
        <table class="table table-sm table-hover" style="width: 100%;" id="tableExc">
            <thead>
                <tr>
                    <th style="width: 5%;">Exc ID</th>
                    <th style="width: 5%;">Type</th>
                    <th>Date</th>
                    <th>ID</th>
                    <th>Desc</th>
                    <th class="text-right col-2">Debt</th>
                    <th class="text-right col-2">Credit</th>
                    <th class="text-center">Pos</th>
                    <th>Notes</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q3000 = mysqli_query($koneksi, "SELECT
                                                    tr_rekon_exception.IdRekonExc,
                                                    tr_rekon_exception.IdGlDt,
                                                    tr_rekon_exception.KetGl,
                                                    tr_rekon_exception.CatatanExc,
                                                    tr_rekon_exception.TipeTransaksi
                                                FROM
                                                    tr_rekon_exception
                                                WHERE
                                                    tr_rekon_exception.IdTrRekonHd = '$IdTrRekonHd'
                                                ");
                while ($data_q3000 = mysqli_fetch_assoc($q3000)) {
                    $IdRekonExc = $data_q3000['IdRekonExc'];
                    $TipeTransaksi = $data_q3000['TipeTransaksi'];
                    $IdGlDt  = $data_q3000['IdGlDt'];
                    $KetGl  = $data_q3000['KetGl'];
                    $CatatanExc  = $data_q3000['CatatanExc'];

                    if ($TipeTransaksi == '1') {
                        $TipeTransaksiKata = 'STATEMENT';
                    } else if ($TipeTransaksi == '2') {
                        $TipeTransaksiKata = 'GL';
                    }



                    //Stetemgn
                    if ($TipeTransaksi == '2') {
                        $q3100 = mysqli_query($koneksi, "SELECT
                                                            tr_gl_dt.Posisi,
                                                            tr_gl_dt.NilaiDt,
                                                            tr_gl_hd.TglGlHd
                                                        FROM    
                                                            tr_gl_hd 
                                                            JOIN tr_gl_dt ON tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd
                                                        WHERE
                                                            tr_gl_dt.IdGlDt = '$IdGlDt'
                                                        ");
                    }

                    //GL
                    else if ($TipeTransaksi == '1') {
                        $q3100 = mysqli_query($koneksi, "SELECT
                                                            tr_rekon_rekor.PosisiRekor AS Posisi,
                                                            tr_rekon_rekor.JumlahRekor AS NilaiDt,
                                                            tr_rekon_rekor.TglRekor AS TglGlHd
                                                        FROM    
                                                            tr_rekon_rekor
                                                        WHERE
                                                            tr_rekon_rekor.IdRekonRekorDt = '$IdGlDt'
                                                        ");
                    }

                    $data_q3100 = mysqli_fetch_assoc($q3100);
                    $Posisi = $data_q3100['Posisi'];
                    $NilaiDt = $data_q3100['NilaiDt'];
                    $TglGlHd = $data_q3100['TglGlHd'];

                    if ($Posisi == 'D') {
                        $PosisiKata = '<span class="badge badge-success text-sm col-sm">IN</span>';
                        $NilaiDebet = number_format($NilaiDt);
                        $NilaiCredit = '-';
                    } else {
                        $PosisiKata = '<span class="badge badge-danger text-sm col-sm">OUT</span>';
                        $NilaiDebet = '-';
                        $NilaiCredit = number_format($NilaiDt);
                    }


                ?>
                    <tr>
                        <td style='width: 5%;'><?php echo $IdRekonExc; ?></td>
                        <td><?php echo $TipeTransaksiKata; ?></td>
                        <td><?php echo  DateTigaDigit($TglGlHd); ?></td>
                        <td><?php echo $IdGlDt; ?></td>
                        <td><?php echo $KetGl; ?></td>
                        <td class='text-right'><?php echo $NilaiDebet; ?></td>
                        <td class='text-right'><?php echo $NilaiCredit; ?></td>
                        <td style='width: 5%;'><?php echo $PosisiKata; ?></td>
                        <td><?php echo $CatatanExc; ?></td>
                        <td style='width: 3%;'>
                            <?php
                            if ($StatusRekonHd_Dba == 'b') {
                                echo '<a data-toggle="modal" data-target="#Form_CancelVoid" onclick="CancelVoid(' . $IdRekonExc . ')" class="btn btn-danger btn-xs" title="cancel ecxeption"><i class="fa-solid fa-trash-can"></i></a>';
                            }
                            ?>
                        </td>
                    </tr>

                    <input id="IdRekonExc_view-<?php echo $IdRekonExc; ?>" value="<?php echo $IdRekonExc; ?>" hidden readonly>
                <?php
                }

                ?>
            </tbody>
        </table>

        <script>
            $(function() {
                $('#tableExc').DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                    "responsive": true
                });
            });
        </script>

        <!--  cancel rekon -->
        <script>
            function CancelVoid(Id) {
                $("#PesanError_CancelVoid, #BtnReset_CancelVoid, #Loading_CancelVoid").hide();
                $("#ModalTitle_CancelVoid").html("Cancel Exception");
                $('#Form_CancelVoid').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                //default
                var IdTrRekonHd_Match_View = $("#IdTrRekonHd_Match_View").val();
                $("#IdTrRekonHd_FormCancelVoid").val(IdTrRekonHd_Match_View).attr("readonly", "readonly");

                //content
                var IdRekonExc_view = $("#IdRekonExc_view-" + Id).val();
                $("#IdRekonExc_FormCancelVoid").val(IdRekonExc_view).attr("readonly", "readonly");

            }
        </script>
    </div>
</div>