<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel dengan Header Sticky</title>
    
    
    <!--
    <style>
        /* Pembungkus tabel dengan overflow scroll */
        .table-wrapper {
            max-height: 1000px;
            /* Tentukan tinggi yang sesuai untuk tabel */
            overflow-y: auto;
            /* Menambahkan scroll vertikal */
            border: 0px solid #ccc;
            /* Menambahkan border untuk pembungkus */
        }

        /* Set sticky pada header */
        th {
            position: sticky;
            top: 0;
            background-color: #212529;
            z-index: 1;
        }
    </style>
-->
</head>

<body>
    <!-- Pembungkus tabel untuk scroll -->
    <table class="table table-sm table-hover" id="TableMatchId" style="width: 100%;">
        <thead>
            <tr>
                <th>NO</th>
                <th>Date</th>
                <th>ST ID</th>
                <th style="width: 20%;">Statement Desc</th>
                <th>General Ledger</th>
                <th class="text-right">Debit</th>
                <th class="text-right">Credit</th>
                <th class="text-right">Balance</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($StatusRekonHd_Dba == 'c') {
                echo "
                        <tr>
                            <td>0</td>
                            <td>" . datetigadigit($TglAwal) . "</td>
                            <td>-</td>
                            <td>Opening Balance</td>
                            <td>-</td>
                            <td class='text-right'>" . number_format($SaldoAwal, 2, ',', '.') . "</td>
                            <td class='text-right'>-</td>
                            <td class='text-right'>" . number_format($SaldoAwal, 2, ',', '.') . "</td>
                            <td class='text-right'></td>
                        </tr>
                    ";

                $RowBalance = $SaldoAwal;
            } else {
                $RowBalance = 0;
            }

            $Urut_Stat = 1;


            $q1 = mysqli_query($koneksi, "SELECT
                                                IdRekonRekorDt  AS Id_Match_Stat,
                                                TglRekor AS Tgl_Match_Stat,
                                                KetRekor AS Ket_Match_Stat,
                                                PosisiRekor AS Posisi_Match_Stat,
                                                JumlahRekor AS NilaiMutasi_Match_Stat
                                            FROM
                                                tr_rekon_rekor
                                            WHERE
                                                tr_rekon_rekor.IdTrRekonHd = '$IdTrRekonHd' AND
                                                tr_rekon_rekor.IdRekonRekorDt in(SELECT IdRekonRekorDt from tr_rekon_gldt)
                                            ");

            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $Id_Match_Stat = $data_q1['Id_Match_Stat'];
                $Tgl_Match_Stat = $data_q1['Tgl_Match_Stat'];
                $Ket_Match_Stat = $data_q1['Ket_Match_Stat'];
                $Posisi_Match_Stat = $data_q1['Posisi_Match_Stat'];
                $NilaiMutasi_Match_Stat = $data_q1['NilaiMutasi_Match_Stat'];


                if ($Posisi_Match_Stat == 'D') {
                    $RowBalance = $RowBalance + $NilaiMutasi_Match_Stat;
                } else {
                    $RowBalance = $RowBalance - $NilaiMutasi_Match_Stat;
                }






            ?>
                <tr>
                    <td><?php echo $Urut_Stat; ?></td>
                    <td><?php echo DateTigaDigit($Tgl_Match_Stat); ?></td>
                    <td><?php echo $Id_Match_Stat; ?></td>
                    <td><?php echo $Ket_Match_Stat; ?></td>
                    <td>
                        <?php
                        //mengambil tr_rekon_gldt
                        $q2 = mysqli_query($koneksi, "SELECT
                                                                    IdGlDt AS Id_Match_GL,
                                                                    KetGl AS Ket_Match_GL
                                                                FROM
                                                                    tr_rekon_gldt
                                                                WHERE
                                                                    tr_rekon_gldt.IdRekonRekorDt = '$Id_Match_Stat'
                                                            ");
                        while ($data_q2 = mysqli_fetch_assoc($q2)) {
                            $Id_Match_GL = $data_q2['Id_Match_GL'];
                            $Ket_Match_GL = $data_q2['Ket_Match_GL'];

                            echo '<div class = "row">';
                            echo '<div class = "col-sm-4">';
                            echo $Id_Match_GL;
                            echo '</div>';
                            echo '<div class = "col-sm">';
                            echo $Ket_Match_GL;
                            echo '</div>';
                            echo '</div>';
                        }
                        ?>
                    </td>
                    <td class="text-right">
                        <?php
                        if ($Posisi_Match_Stat == 'D') {
                            echo number_format($NilaiMutasi_Match_Stat, 2, ',', '.');
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td class="text-right">
                        <?php
                        if ($Posisi_Match_Stat == 'C') {
                            echo number_format($NilaiMutasi_Match_Stat, 2, ',', '.');
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td class="text-right"><?php echo number_format($RowBalance, 2, ',', '.'); ?></td>
                    <td class="text-center">
                        <?php
                        if ($StatusRekonHd_Dba != 'c') {
                            echo '<a data-toggle="modal" data-target="#Form_CancelRekon" onclick="CancelRekon(' . $Urut_Stat . ')" class="btn btn-danger btn-xs" title="cancel recon"><i class="fa-solid fa-trash-can"></i></a>';
                        }
                        ?>
                    </td>
                </tr>

                <input type="text" id="IdRekonRekorDt_Match_View-<?php echo $Urut_Stat; ?>" value="<?php echo $Id_Match_Stat; ?>" hidden readonly>
                <input type="text" id="KetRekor_Match_View-<?php echo $Urut_Stat; ?>" value="<?php echo $Ket_Match_Stat; ?>" hidden readonly>
                <input type="text" id="NilaiMutasi_Match_View-<?php echo $Urut_Stat; ?>" value="<?php echo number_format($NilaiMutasi_Match_Stat, 2, ',', '.'); ?>" hidden readonly>

                <input type="text" id="TglRekor_Match_View-<?php echo $Urut_Stat; ?>" value="<?php echo datetoindo($Tgl_Match_Stat); ?>" hidden readonly>

            <?php
                $Urut_Stat++;
            }
            ?>

            <input type="text" id="IdTrRekonHd_Match_View" value="<?php echo $IdTrRekonHd; ?>" hidden readonly>
        </tbody>
    </table>


    <!--  cancel rekon -->
    <script>
        function CancelRekon(Id) {
            $("#PesanError_CancelRekon, #BtnReset_CancelRekon, #Loading_CancelRekon").hide();
            $("#ModalTitle_CancelRekon").html("Cancel Reconcile");
            $('#Form_CancelRekon').modal({
                backdrop: 'static',
                keyboard: false
            });

            //default
            var IdTrRekonHd_Match_View = $("#IdTrRekonHd_Match_View").val();
            $("#IdTrRekonHd_CancelRekon").val(IdTrRekonHd_Match_View).attr("readonly", "readonly");

            //content
            var IdRekonRekorDt_Match_View = $("#IdRekonRekorDt_Match_View-" + Id).val();
            $("#IdRekonRekorDt_CancelRekon").val(IdRekonRekorDt_Match_View).attr("readonly", "readonly");

            var KetRekor_Match_View = $("#KetRekor_Match_View-" + Id).val();
            $("#KetRekor_CancelRekon").val(KetRekor_Match_View).attr("readonly", "readonly");

            var NilaiMutasi_Match_View = $("#NilaiMutasi_Match_View-" + Id).val();
            $("#NilaiMutasi_CancelRekon").val(NilaiMutasi_Match_View).attr("readonly", "readonly");

            var TglRekor_Match_View = $("#TglRekor_Match_View-" + Id).val();
            $("#TglRekor_CancelRekon").val(TglRekor_Match_View).attr("readonly", "readonly");

        }
    </script>
    

    <!-- table properties -->
    <script> 
        $(function() {
            $('#TableMatchId').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": false,
                "autoWidth": true,
                "responsive": true,
                "scrollY": "1000px",
                "scrollCollapse": true,
                "order": [
                    [1, "asc"],
                ],
                "language": {
                    "decimal": ",",
                    "thousands": "."
                },
                "buttons": ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#TableMatchId_wrapper .col-md-6:eq(0)');
        });
    </script>


</body>

</html>