<?php
    $BackFromTask = $_GET['BackFromTask'];
    if($BackFromTask){
        
        include 'Function/DatePendek.php';

        $IdTaskHd = $_GET['detail_1'];
        $IdPoHd_cek = $_GET['detail_3'];
        $IdPoHd = substr($IdPoHd_cek,0,18);
        $JenisTransaksi = $_GET['detail_2'];

        ?>
            <div class="callout callout-warning">
                <p>
                    <i class="fa-solid fa-circle-info fa-beat text-warning"></i>  Your last view : <br>
                    Task #<?php echo $IdTaskHd; ?> | Transaction No : <?php echo $IdPoHd; ?> | Transaksi <?php echo $JenisTransaksi; ?>
                </p>
            </div>
        <?php
    }
    
    $MyIdJabatan  = $IdUserLevel;
    echo 'MyIdDivision = '.$MyIdDivision.'<br>';
    //echo 'IdUserLevel = '.$IdUserLevel.'<br>';
    echo 'MyIdJabatan = '.$MyIdJabatan.'<br>';

?>
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title text-sm">Your Task List</h3>
        <div class="card-tools">                     
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Task #</th>
                            <th>From</th>
                            <th>Description</th>
                            <th>Vendor</th>
                            <th>Status</th>
                            <th>Transaction No</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            include 'Function/datetimeFunc.php';
                            $q1 = mysqli_query($koneksi,"SELECT
                                                                tr_task_hd.IdTaskHd,
                                                                tr_task_hd.InputBy,
                                                                tr_task_hd.InputDate,
                                                                sys_division.NmDivision AS NmDivPengirim,
                                                                tr_task_hd.KetTaskHd,
                                                                tr_task_hd.IdProject AS IdProjectPengirim,
                                                                tr_project.NmProject AS NmProjectPengirim,
                                                                tr_task_hd.TypeTransaksi,
                                                                tr_task_hd.NoTransaksi,
                                                                tr_task_hd.StatustaskHd,
                                                                tr_task_hd.IdJabatan_Tujuan
                                                            FROM
                                                                tr_task_hd,
                                                                sys_division,
                                                                tr_project
                                                            WHERE
                                                                tr_task_hd.IdDiv_Tujuan = '".$MyIdDivision."' AND
                                                                StatusTaskHd != 'c' AND
                                                                tr_task_hd.IdDiv_Asal = sys_division.IdDivison AND
                                                                tr_task_hd.IdProject = tr_project.IdProject
                                                            ");

                            while($data_q1 = mysqli_fetch_assoc($q1)){
                                $IdTaskHd = $data_q1['IdTaskHd'];
                                $InputDate = $data_q1['InputDate'];

                                $InputBy = $data_q1['InputBy'];
                                $NmDivPengirim = $data_q1['NmDivPengirim'];

                                $KetTaskHd = $data_q1['KetTaskHd'];
                                $IdProjectPengirim = $data_q1['IdProjectPengirim'];
                                $NmProjectPengirim = $data_q1['NmProjectPengirim'];

                                $TypeTransaksi = $data_q1['TypeTransaksi'];
                                $NoTransaksi  = $data_q1['NoTransaksi'];

                                $StatustaskHd  = $data_q1['StatustaskHd'];
                                $IdJabatan_Tujuan = $data_q1['IdJabatan_Tujuan'];

                                echo 'IdJabatan_Tujuan = '.$IdJabatan_Tujuan;

                                if($IdJabatan_Tujuan == 100 or ($IdJabatan_Tujuan == $MyIdJabatan)){
                                

                                //Pembuat task
                                    $q2 = mysqli_query($koneksi,"SELECT
                                                                        UserName AS NmPengirimTask
                                                                    FROM
                                                                        ms_user
                                                                    WHERE
                                                                        UserId = '".$InputBy."'
                                                                    ");
                                    $data_q2 = mysqli_fetch_assoc($q2);
                                    $NmPengirimTask = $data_q2['NmPengirimTask'];

                                //type transaksi
                                    if($TypeTransaksi == 'SPS'){
                                        $TypeTransaksiKata = '<quote class="text-muted">Transaksi Subkon</quote>';
                                    }
                                    else if($TypeTransaksi == 'MPO'){
                                        $TypeTransaksiKata = '<quote class="text-muted">Transaksi Materials</quote>';
                                    }
                                    else if($TypeTransaksi == 'SPU' or $TypeTransaksi == 'SOU' or $TypeTransaksi == 'MSU'){
                                        $TypeTransaksiKata = '<quote class="text-muted">Transaksi Mandor borong</quote>';


                                        //Vendor
                                        $q5 = mysqli_query($koneksi,"SELECT
                                                                        ms_mandor.NmMandor AS NmVendorss,
                                                                        tr_spk_upah_hd.IdMandor AS IdVendorss
                                                                    FROM
                                                                        tr_spk_upah_hd,
                                                                        ms_mandor
                                                                    WHERE
                                                                        tr_spk_upah_hd.IdSpkUpahHd = '".$NoTransaksi."' AND
                                                                        tr_spk_upah_hd.IdProject = '".$IdProjectPengirim."' AND
                                                                        ms_mandor.IdMandor = tr_spk_upah_hd.IdMandor
                                                                    ");
                                    }
                                    else if($TypeTransaksi == 'SSA'){
                                        $TypeTransaksiKata = '<quote class="text-muted">Transaksi Sewa Alat</quote>';
                                    }
                                    else if($TypeTransaksi == 'PPO'){
                                        $TypeTransaksiKata = '<quote class="text-muted">Transaksi Preliminaries</quote>';
                                    }
                                    else if($TypeTransaksi == 'SBA'){
                                        $TypeTransaksiKata = '<quote class="text-muted">Transaksi Pembelian Asset</quote>';
                                    }
                                    
                                
                                //status
                                    if($StatustaskHd == 'a'){
                                        $StatusKata = '<quote class="text-info">New</quote>';
                                    }
                                    else if($StatustaskHd == 'b'){
                                        $StatusKata = '<quote class="text-warning">On Process</quote>';
                                    }

                                //vendor
                                    $data_q5 = mysqli_fetch_assoc($q5);
                                        $NmVendorss = $data_q5['NmVendorss'];
                                        $IdVendorss = $data_q5['IdVendorss'];
                                    
                                ?>
                                    <tr>
                                        <td class="align-middle"><?php echo $IdTaskHd; ?></td>
                                        <td>
                                            <quote class="text-muted"><?php echo $NmDivPengirim; ?></quote><br>
                                            <?php echo $NmPengirimTask.' - '.DatetimeFunc($InputDate); ?>
                                        </td>
                                        <td class="align-middle">
                                            <quote class="text-muted"><?php echo '#'.$IdProjectPengirim.'-'.$NmProjectPengirim; ?></quote><br>
                                            <?php echo $KetTaskHd; ?>
                                        </td>
                                        <td>
                                            <quote class="text-muted"><?php echo '# '.$IdVendorss; ?></quote><br>
                                            <?php echo $NmVendorss; ?>
                                        </td>
                                        <td class="align-middle">
                                            <?php echo $StatusKata;?>
                                        </td>
                                        <td> 
                                            <?php echo $TypeTransaksiKata; ?><br>
                                             <?php echo $NoTransaksi; ?>
                                        </td>
                                        <td class="text-right align-middle">
                                            <?php
                                                if($TypeTransaksi == 'SPU'){ //mandor borong --> ke draft
                                                    ?>
                                                        <a href="media?page=c252&<?php echo ('detail_1='.$IdProjectPengirim.'&detail_2='.$NoTransaksi.'&detail_3=1&detail_4=Tax&detail_5='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                                    <?php
                                                }
                                                else if($TypeTransaksi == 'SOU'){ //opname mandor borong
                                                    ?>
                                                        <a href="media?page=c257&<?php echo ('detail_1='.$IdProjectPengirim.'&detail_2='.$NoTransaksi.'&detail_3=4&detail_5='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a> 
                                                    <?php
                                                }
                                                else if($TypeTransaksi == 'MSU'){ //opname mandor borong --> ke monitoring
                                                    ?>
                                                        <a href="media?page=c268&<?php echo ('detail_1='.$IdProjectPengirim.'&detail_2='.$NoTransaksi.'&detail_3=Finance&detail_4='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a> 
                                                    <?php
                                                }

                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                }
                            }

                        ?>
                        
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>