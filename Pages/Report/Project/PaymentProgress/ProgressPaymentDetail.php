<?php
    if(isset($_POST['BttnSearch'])){
        $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject'])); 

        $q1 = mysqli_query($koneksi,"SELECT
                                        NmProject,
                                        AlmtProject
                                    FROM
                                        tr_project
                                    WHERE
                                        IdProject = '".$IdProject."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $NmProject = $data_q1['NmProject'];
        $AlmtProject = $data_q1['AlmtProject'];

        ?>
            <!-- FILTER AREA -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            FILTER : <br>
                            <div class="row">
                                <div class="col-1">
                                    <li>Project
                                </div>
                                <div class="col-sm">
                                    : <?php echo $NmProject; ?></li>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-1">
                                    <li>Alamat
                                </div>
                                <div class="col-sm">
                                    : <?php echo $AlmtProject; ?></li>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- RESULT AREA -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            <table class="table table-sm table-hover table-bordered" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>NO</th>
                                        <th class="text-center">DESCRIPTION</th>
                                        <th class="text-center">PENGAJUAN</th>
                                        <th class="text-center">REALISASI</th>
                                        <th class="text-center">INVOICE <small><quote class="text-muted">Incl Tax</quote></small></th>
                                        <th class="text-center">PAYMENT <small><quote class="text-muted">Incl Tax</quote></small></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        //pengajuan
                                        $no = 0;
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        IdTrPengajuanOwnerHd,
                                                                        TglPengajuanOwnerHd,
                                                                        PersenEnd AS PersenEnd_PengajuanOwner,
                                                                        PersenCurrent AS PersenCurrent_PengajuanOwner,
                                                                        TglAwal AS TglAwal_PengajuanOwner,
                                                                        TglAkhir AS TglAkhir_PengajuanOwner
                                                                    FROM
                                                                        tr_project_pengajuanowner_hd
                                                                    WHERE
                                                                        IdProject = '".$IdProject."' AND
                                                                        StatusPengajuanHd = 'd'
                                                                    ");
                                        while($data_q2 = mysqli_fetch_array($q2)){
                                            $IdTrPengajuanOwnerHd = $data_q2['IdTrPengajuanOwnerHd'];
                                            $TglPengajuanOwnerHd = $data_q2['TglPengajuanOwnerHd'];
                                            $PersenEnd_PengajuanOwner = $data_q2['PersenEnd_PengajuanOwner'];
                                            $PersenCurrent_PengajuanOwner = $data_q2['PersenCurrent_PengajuanOwner'];
                                            $TglAwal_PengajuanOwner = $data_q2['TglAwal_PengajuanOwner'];
                                            $TglAkhir_PengajuanOwner = $data_q2['TglAkhir_PengajuanOwner'];

                                            if($PersenEnd_PengajuanOwner == 0){
                                                $Uraian_ProgresOwner = 'Pengajuan Uang Muka';
                                            }
                                            else {
                                                $Uraian_ProgresOwner = 'Progress claim ke '.$no;
                                            }

                                            
                                            //REALISASI
                                            $q3 = mysqli_query($koneksi, "SELECT
                                                                                TglRealisasiHd,
                                                                                IdTrRealisasiHd,
                                                                                PersenCurrent AS PersenCurrent_Realisasi,
                                                                                PersenEnd AS PersenEnd_Realisasi
                                                                            FROM
                                                                                tr_project_realisasi_hd
                                                                            WHERE
                                                                                IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                                                IdProject = '".$IdProject."' AND
                                                                                StatusRealisasiHd = 'e'
                                                                        ");
                                                                        
                                            $data_q3 = mysqli_fetch_array($q3);
                                                $IdTrRealisasiHd = $data_q3['IdTrRealisasiHd'];
                                                $TglRealisasiHd = $data_q3['TglRealisasiHd'];

                                                $PersenCurrent_Realisasi = $data_q3['PersenCurrent_Realisasi'];
                                                $PersenEnd_Realisasi = $data_q3['PersenEnd_Realisasi'];

                                            //INVOICE
                                            $q4 = mysqli_query($koneksi,"SELECT
                                                                                IdInv,
                                                                                DateInv,
                                                                                TotalInv
                                                                            FROM
                                                                                tr_finance_invoicing
                                                                            WHERE
                                                                                StatusInv in ('c','d') AND
                                                                                NoReferensi = '".$IdTrRealisasiHd."' AND
                                                                                IdProject = '".$IdProject."'
                                                                        ");
                                            $data_q4 = mysqli_fetch_array($q4);
                                                $IdInv = $data_q4['IdInv'];
                                                $DateInv = $data_q4['DateInv'];
                                                $TotalInv  = $data_q4['TotalInv'];





                                            ?>
                                                <tr>
                                                    <td><?php echo $no+1; ?></td>
                                                    <td>
                                                        <?php echo $Uraian_ProgresOwner; ?><br>
                                                        <qupte class="text-muted"><?php echo datetoindo($TglAwal_PengajuanOwner).' - '.datetoindo($TglAkhir_PengajuanOwner); ?></qupte>
                                                    </td>
                                                    <td>
                                                        <div class="row text-muted">
                                                            <div class="col-sm">
                                                                Document No
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo $IdTrPengajuanOwnerHd; ?>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                Tanggal
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo datetoindo($TglPengajuanOwnerHd); ?>
                                                            </div>
                                                        </div>
                                                        <div class="row text-lime">
                                                            <div class="col-sm">
                                                                Progress Current
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo $PersenCurrent_PengajuanOwner; ?> %
                                                            </div>
                                                        </div>
                                                        <div class="row text-warning">
                                                            <div class="col-sm">
                                                                Progress Kumulatif
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo $PersenEnd_PengajuanOwner; ?> %
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="row text-muted">
                                                            <div class="col-sm">
                                                                Document No
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo $IdTrRealisasiHd; ?>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                Tanggal
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo datetoindo($TglRealisasiHd); ?>
                                                            </div>
                                                        </div>
                                                        <div class="row text-lime">
                                                            <div class="col-sm">
                                                                Progress Current
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo $PersenCurrent_Realisasi; ?> %
                                                            </div>
                                                        </div>
                                                        <div class="row text-warning">
                                                            <div class="col-sm">
                                                                Progress Kumulatif
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo $PersenEnd_Realisasi; ?> %
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="row text-muted">
                                                            <div class="col-sm">
                                                                Document No
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo $IdInv; ?>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                Tanggal
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo datetoindo($DateInv); ?>
                                                            </div>
                                                        </div>
                                                        <div class="row text-info text-bold">
                                                            <div class="col-sm">
                                                                Total Tagihan
                                                            </div>
                                                            <div class="col-sm">
                                                                : <?php echo number_format($TotalInv,0,',','.'); ?>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?php
                                                            $UrutanPembayaran = 1;
                                                            $TotalPembayaran = 0;
                                                            $q5 = mysqli_query($koneksi,"SELECT
                                                                                            TglCashBank,
                                                                                            TotalCashBank,
                                                                                            IdTrCashBankHd
                                                                                        FROM
                                                                                            tr_cashbank_hd
                                                                                        WHERE
                                                                                            IdReferensi = '".$IdInv."' AND
                                                                                            IdProject = '".$IdProject."' AND
                                                                                            StatusCashBank = 'c'
                                                                                        ");
                                                            while($data_q5 = mysqli_fetch_array($q5)){
                                                                $TglCashBank = $data_q5['TglCashBank'];
                                                                $TotalCashBank = $data_q5['TotalCashBank'];
                                                                $IdTrCashBankHd  = $data_q5['IdTrCashBankHd'];

                                                                $TotalPembayaran = $TotalCashBank + $TotalPembayaran;

                                                                ?>
                                                                        <div class="row">
                                                                            <div class="col-sm">
                                                                                <li><?php echo datetoindo($TglCashBank); ?>
                                                                            </div>
                                                                            <div class="col-sm">
                                                                                <?php echo $IdTrCashBankHd; ?>
                                                                            </div>
                                                                            <div class="col-sm text-right">
                                                                                <?php echo number_format($TotalCashBank,0,',','.'); ?></li>
                                                                            </div>
                                                                        </div>
                                                                <?php
                                                                $UrutanPembayaran++;
                                                            }

                                                            if($TotalPembayaran >0){
                                                                ?>
                                                                    <div class="row text-info text-bold">
                                                                        <div class="col-sm">
                                                                            Total Pembayaran
                                                                        </div>
                                                                        <div class="col-sm text-right">
                                                                            : <?php echo number_format($TotalPembayaran,0,',','.'); ?>
                                                                        </div>
                                                                    </div>

                                                                    <?php
                                                                        //cek status pembayaranb
                                                                        if($TotalInv == $TotalPembayaran){
                                                                            $ResumePembayaran = '<span class = "badge badge-success text-xs">LUNAS</span>';
                                                                        }
                                                                        else{
                                                                            $ResumePembayaran = '<span class = "badge badge-danger text-xs">BELUM LUNAS</span>';;
                                                                        }
                                                                    ?>

                                                                    <div class="row text-info text-bold">
                                                                        <div class="col-sm">
                                                                            
                                                                        </div>
                                                                        <div class="col-sm text-right">
                                                                            <?php echo $ResumePembayaran; ?>
                                                                        </div>
                                                                    </div>

                                                                <?php
                                                            }  
                                                            else{
                                                                ?>
                                                                    <div class="lockscreen-wrapper -center">
                                                                        <div class="text-center text-danger">
                                                                            Belum Ada Pembayaran
                                                                        </div>
                                                                    </div>
                                                                <?php
                                                            }  
                                                        ?>
                                                    </td>
                                                </tr>
                                            <?php
                                            $no++;
                                        }
                                    ?>

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php
    }
?>