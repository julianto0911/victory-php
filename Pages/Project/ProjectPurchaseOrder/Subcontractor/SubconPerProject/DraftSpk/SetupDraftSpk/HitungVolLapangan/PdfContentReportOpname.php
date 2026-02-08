<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Vol Draft | <?php echo $IdDoc; ?></title>

            <!--
            <style>
                @media print {
                    .table th { 
                        background-color: #08204d !important;
                        -webkit-print-color-adjust: exact;
                    } 
                }
            </style>
            -->

            <style>
                table, th, td {
                    border: 1px solid black;
                    border-collapse: collapse;
                    font-size: small;
                   
                }
            </style>

        </head>
        <body>
            <div class="wrapper">
                <section class="invoice">
                    <div class="row">
                        <div class="col-sm" style="text-align: right;">
                            - DRAFT - <br>
                            Perhitungan Volume lapangan <br>
                            <?php echo $IdDoc; ?><br>
                            <?php echo $NmPekerjaanHd; ?><br>
                        </div>
                    </div>

                    <br>
                    

                    <?php
                        //mengambil NamaYangInput
                        $q100 = mysqli_query($koneksi, "SELECT
                                                            UserName AS NamaYangInput,
                                                            SignFile AS SignFileYangInput
                                                        FROM
                                                            ms_user
                                                        WHERE
                                                            UserId = '".$UserId."' 
                                                    ");
                        $data_q100 = mysqli_fetch_array($q100);
                        $NamaYangInput = $data_q100['NamaYangInput'];
                        $SignYangInput = $data_q100['SignFileYangInput'];

                       

                       

                        //fatch data
                        $q1 = mysqli_query($koneksi,"SELECT
                                                        tr_spk_subkon_dt.TypePekerjaan 
                                                    FROM
                                                        tr_spk_subkon_dt
                                                    WHERE
                                                        tr_spk_subkon_dt.IdSpkSubkonHd = '".$IdDoc."' AND
                                                        StatusSubkonDt = 'm' 
                                                ");
                        while($data_q1 = mysqli_fetch_assoc($q1)){
                            $TypePekerjaan = $data_q1['TypePekerjaan'];

                           

                            ?>
                                <div class="row">
                                    <div class="col-sm">
                                        <b><?php echo strtoupper($TypePekerjaan); ?></b>
                                    </div>
                                </div>

                                <table class="table table-sm" style="width: 100%;">
                                    <tr>
                                        <td style="width: 5%; text-align: center;">No</td>
                                        <td style="text-align: center;">Description</td>
                                        <td style="text-align: center; width: 10%;" >Unit</td>
                                        <td style="width: 15%; text-align:center;">Vol Est</td>
                                        <td style="width: 15%; text-align:center;">Vol Lap</td>
                                        <td style="width: 15%; text-align:center;">Note</td>
                                    </tr>

                                    <?php
                                        $q2 = mysqli_query($koneksi," SELECT
                                                                        tr_spk_subkon_dt.VolSubkonDt AS VolEst,
                                                                        ms_item_satuan.NmMsItemSat,
                                                                        tr_spk_subkon_dt.Urutan,
                                                                        tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                        tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                        tr_spk_subkon_dt.UraianSubkonDt
                                                                    FROM
                                                                        tr_spk_subkon_dt,
                                                                        ms_item_satuan
                                                                    WHERE
                                                                        tr_spk_subkon_dt.IdSpkSubkonHd = '".$IdDoc."' AND
                                                                        StatusSubkonDt = 'm' AND
                                                                        ms_item_satuan.IdMsItemSat = tr_spk_subkon_dt.IdMsSatuanSubkonDt AND
                                                                        tr_spk_subkon_dt.TypePekerjaan  = '".$TypePekerjaan."'
                                                                ");
                                        
                                        while($data_q2 = mysqli_fetch_assoc($q2)){
                                            $Urutan = $data_q2['Urutan'];
                                            $VolEst = $data_q2['VolEst'];
                                            $NmMsItemSat = $data_q2['NmMsItemSat'];

                                            $KdPekerjaanSubkonDt = $data_q2['KdPekerjaanSubkonDt'];
                                            $NmPekerjaanSubkonDt = $data_q2['NmPekerjaanSubkonDt'];
                                            $UraianSubkonDt = $data_q2['UraianSubkonDt'];

                                            //echo 'Urutan = '.$Urutan.'<br>';
                                            //echo 'VolEst = '.$VolEst.'<br>';
                                            //echo 'NmMsItemSat = '.$NmMsItemSat.'<br>';
                                            ?>

                                                <tr>
                                                    <td  style="text-align: center;"><?php echo $Urutan; ?></td>
                                                    <td>
                                                        <?php echo $KdPekerjaanSubkonDt; ?><br>
                                                        <?php echo $NmPekerjaanSubkonDt; ?><br>
                                                        <small><?php echo $UraianSubkonDt; ?></small>
                                                    </td>
                                                    <td style="text-align: center;"><?php echo $NmMsItemSat; ?></td>
                                                    <td style="text-align: center;"><?php echo number_format($VolEst, 2, ',', '.'); ?></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                
                                            <?php
                                        }
                                    ?>

                                </table>
                                                          
                                <br>

                            <?php
                        }
                    ?>

                    <div class="row">
                        <div class="col-sm">
                            Prepared By, <br>
                            <br>
                            <br>
                            <br>
                            <b><?php echo $NamaYangInput; ?></b><br><i>Quantity Surveyor</i>
                        </div>                    
                    </div>



                  







                </section>
            </div>
        </body>
    </html>

