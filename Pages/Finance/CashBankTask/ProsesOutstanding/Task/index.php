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
    


?>




<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" id='TaskIdTable' style='width:100%'>
            <thead>
                <tr>
                    <th>Task #</th>
                    <th>From</th>
                    <th>Description</th>
                    <th>Vendor</th>
                    <th>Status</th>
                    <th>Transaction No</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include 'Function/datetimeFunc.php';
                    //setting
                    $IdDivPages = 2; //tujuan task ke finance

                    //mengabil data dari tr_task_hd
                    $No = 1;
                    $q1 = mysqli_query($koneksi,"SELECT 
                                                    tr_task_hd.NoTransaksi,
                                                    sys_division.NmDivision,
                                                    tr_task_hd.KetTaskHd,
                                                    tr_task_hd.TypeTransaksi,
                                                    tr_task_hd.IdProject,
                                                    tr_task_hd.IdTaskHd,
                                                    tr_project.NmProject,
                                                    tr_task_hd.StatustaskHd,
                                                    tr_task_hd.InputBy AS RequestBy,
                                                    tr_task_hd.InputDate AS RequestDate
                                                FROM
                                                    tr_task_hd,
                                                    sys_division,
                                                    tr_project
                                                WHERE
                                                    tr_task_hd.IdDiv_Tujuan = '".$IdDivPages."' AND
                                                    tr_task_hd.StatusTaskHd != 'c' AND
                                                    tr_task_hd.IdDiv_Asal = sys_division.IdDivison AND
                                                    tr_task_hd.IdProject = tr_project.IdProject
                                                

                                                ");
                    while($data_q1 = mysqli_fetch_array($q1)){
                        $NoTransaksi = $data_q1['NoTransaksi'];
                        $NmDivision = $data_q1['NmDivision'];
                        $KetTaskHd = $data_q1['KetTaskHd'];
                        $TypeTransaksi = $data_q1['TypeTransaksi'];
                        $IdProject  = $data_q1['IdProject'];
                        $IdTaskHd  = $data_q1['IdTaskHd'];
                        $NmProject = $data_q1['NmProject'];

                        $StatustaskHd = $data_q1['StatustaskHd'];

                        $RequestBy = $data_q1['RequestBy'];
                        $RequestDate = $data_q1['RequestDate'];

                        //echo 'Request Date = '.DatetimeFunc($RequestDate).'<br>';


                        $q100 = mysqli_query($koneksi,"SELECT
                                            UserName AS NamaYangReq
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '".$RequestBy."' 
                                    ");
                        $data_q100 = mysqli_fetch_array($q100);                                
                        $NamaYangReq = $data_q100['NamaYangReq'];


                        if($TypeTransaksi == 'SPS' OR $TypeTransaksi == 'SP1'){ //SPK subkon
                            $TypeTransaksiKata = '<quote class="text-muted">Transaksi Subkon</quote>';
                        }
                        else if($TypeTransaksi == 'MPO'){
                            $TypeTransaksiKata = '<quote class="text-muted">Transaksi Materials</quote>';
                        }
                        else if($TypeTransaksi == 'SPU' or $TypeTransaksi == 'SOU' or $TypeTransaksi == 'MSU'){
                            $TypeTransaksiKata = '<quote class="text-muted">Transaksi Mandor borong</quote>';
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
                            //cek di masing
                            if($TypeTransaksi == 'MPO'){
                                $q4 = mysqli_query($koneksi,"SELECT
                                                                    StatusMaterialPay AS StatusTaskDetail
                                                                FROM
                                                                    tr_material_payment
                                                                WHERE
                                                                    IdPoHd = '".$NoTransaksi."' AND
                                                                    IdTaskHd = '".$IdTaskHd."'
                                                            ");
                                
                                
                            }
                            else if($TypeTransaksi == 'SPS' OR $TypeTransaksi == 'SP1'){
                                $q4 = mysqli_query($koneksi,"SELECT
                                                                    StatusSubPay AS StatusTaskDetail
                                                                FROM
                                                                    tr_subkon_payment
                                                                WHERE
                                                                    IdSpkSubkonHd = '".$NoTransaksi."' AND
                                                                    IdTaskHd = '".$IdTaskHd."'
                                                            ");


                            }
                            else if($TypeTransaksi == 'SPU' or $TypeTransaksi == 'SOU' or $TypeTransaksi == 'MSU'){
                                $q4 = mysqli_query($koneksi,"SELECT
                                                                    StatusUpahPay AS StatusTaskDetail
                                                                FROM
                                                                    tr_upah_payment
                                                                WHERE
                                                                    IdSpkUpahHd = '".$NoTransaksi."' AND
                                                                    IdTaskHd = '".$IdTaskHd."'
                                                            ");


                            }
                            else if($TypeTransaksi == 'SSA'){
                                $q4 = mysqli_query($koneksi,"SELECT
                                                                    StatusSewaPay AS StatusTaskDetail
                                                                FROM
                                                                    tr_sewaalat_payment
                                                                WHERE
                                                                    IdSpkSewaHd = '".$NoTransaksi."' AND
                                                                    IdTaskHd = '".$IdTaskHd."'
                                                            ");


                            }
                            else if($TypeTransaksi == 'PPO'){
                                $q4 = mysqli_query($koneksi,"SELECT
                                                                    StatusPrelimPay AS StatusTaskDetail
                                                                FROM
                                                                    tr_prelim_payment
                                                                WHERE
                                                                    IdPrelimHd = '".$NoTransaksi."' AND
                                                                    IdTaskHd = '".$IdTaskHd."'
                                                            ");


                            }
                            else if($TypeTransaksi == 'SBA'){
                                $q4 = mysqli_query($koneksi,"SELECT
                                                                    StatusSewaPay AS StatusTaskDetail
                                                                FROM
                                                                    tr_sewaalat_payment
                                                                WHERE
                                                                    IdSpkSewaHd = '".$NoTransaksi."' AND
                                                                    IdTaskHd = '".$IdTaskHd."'
                                                            ");


                            }
                            else if($TypeTransaksi == 'SMA'){
                                $q4 = mysqli_query($koneksi,"SELECT
                                                                    StatusSewaPay AS StatusTaskDetail
                                                                FROM
                                                                    tr_sewaalat_payment
                                                                WHERE
                                                                    IdSpkSewaHd = '".$NoTransaksi."' AND
                                                                    IdTaskHd = '".$IdTaskHd."'
                                                            ");


                            }


                            $data_q4 = mysqli_fetch_array($q4);
                            $StatusTaskDetail = $data_q4['StatusTaskDetail'];

                            if($StatusTaskDetail == 'a'){
                                $StatusKata = '<quote class="text-success"> Wait For Posting</quote>';
                            }                            
                            else if($StatusTaskDetail == 'b'){
                                $StatusKata = '<quote class="text-warning">  Wait For Approval</quote>';
                            }
                            else if($StatusTaskDetail == 'c'){
                                $StatusKata = '<quote class="text-danger">   Wait For Payment</quote>';
                            }
                            
                        }
                    

                        ?>
                            <tr>
                                <td class="align-middle"><?php echo $IdTaskHd; ?></td>
                                <td class="align-middle">
                                    <quote class="text-muted"><?php echo $NmDivision; ?></quote><br>
                                    <?php echo $NamaYangReq.' - '.DatetimeFunc($RequestDate); ?>
                                </td>
                                <td class="align-middle">
                                    <quote class="text-muted"><?php echo '#'.$IdProject.'-'.$NmProject; ?></quote><br>
                                    <?php echo ucfirst(strtolower($KetTaskHd)); ?>
                                </td>
                                <td>
                                    <?php
                                        if($TypeTransaksi == 'SPS' OR $TypeTransaksi == 'SP1'){
                                            //subkon
                                            $q5 = mysqli_query($koneksi,"SELECT
                                                                                ms_supplier.NmSupplier AS NmVendorss,
                                                                                tr_spk_subkon_hd.IdSupplier AS IdVendorss,
                                                                                tr_spk_subkon_hd.TotalSubkonHd AS TotalTagihans
                                                                            FROM
                                                                                tr_spk_subkon_hd,
                                                                                ms_supplier
                                                                            WHERE
                                                                                tr_spk_subkon_hd.IdSpkSubkonHd = '".$NoTransaksi."' AND
                                                                                tr_spk_subkon_hd.IdProject = '".$IdProject."' AND
                                                                                ms_supplier.IdSupplier = tr_spk_subkon_hd.IdSupplier
                                                                        ");
                                                                    
                                        }
                                        else if($TypeTransaksi == 'MPO'){
                                            //material
                                            $q5 = mysqli_query($koneksi,"SELECT
                                                                                ms_supplier.NmSupplier AS NmVendorss,
                                                                                tr_po_hd.IdSupplier AS IdVendorss,
                                                                                tr_po_hd.GrandTotalPoHd AS TotalTagihans
                                                                            FROM
                                                                                tr_po_hd,
                                                                                ms_supplier
                                                                            WHERE
                                                                                tr_po_hd.IdPoHd = '".$NoTransaksi."' AND
                                                                                tr_po_hd.IdProject = '".$IdProject."' AND
                                                                                ms_supplier.IdSupplier = tr_po_hd.IdSupplier
                                                                        ");
                                        }
                                        else if($TypeTransaksi == 'SPU' or $TypeTransaksi == 'SOU' or $TypeTransaksi == 'MSU'){
                                            //Mandor borong
                                            $q5 = mysqli_query($koneksi,"SELECT
                                                                                ms_mandor.NmMandor AS NmVendorss,
                                                                                tr_spk_upah_hd.IdMandor AS IdVendorss
                                                                            FROM
                                                                                tr_spk_upah_hd,
                                                                                ms_mandor
                                                                            WHERE
                                                                                tr_spk_upah_hd.IdSpkUpahHd = '".$NoTransaksi."' AND
                                                                                tr_spk_upah_hd.IdProject = '".$IdProject."' AND
                                                                                ms_mandor.IdMandor = tr_spk_upah_hd.IdMandor
                                                                        ");
                                        }
                                        else if($TypeTransaksi == 'SSA'){
                                            //material
                                            $q5 = mysqli_query($koneksi,"SELECT
                                                                                ms_supplier.NmSupplier AS NmVendorss,
                                                                                tr_spk_finalsewaalat_hd.IdSupplier AS IdVendorss
                                                                            FROM
                                                                                tr_spk_finalsewaalat_hd,
                                                                                ms_supplier
                                                                            WHERE
                                                                                tr_spk_finalsewaalat_hd.IdSpkSewaHd = '".$NoTransaksi."' AND
                                                                                tr_spk_finalsewaalat_hd.IdProject = '".$IdProject."' AND
                                                                                ms_supplier.IdSupplier = tr_spk_finalsewaalat_hd.IdSupplier
                                                                        ");
                                        }
                                        else if($TypeTransaksi == 'SBA'){
                                            //material
                                            $q5 = mysqli_query($koneksi,"SELECT
                                                                                ms_supplier.NmSupplier AS NmVendorss,
                                                                                tr_spk_alatbeli_hd.IdSupplier AS IdVendorss
                                                                            FROM
                                                                                tr_spk_alatbeli_hd,
                                                                                ms_supplier
                                                                            WHERE
                                                                                tr_spk_alatbeli_hd.IdSpkAlatbeliHd = '".$NoTransaksi."' AND
                                                                                tr_spk_alatbeli_hd.IdProject = '".$IdProject."' AND
                                                                                ms_supplier.IdSupplier = tr_spk_alatbeli_hd.IdSupplier
                                                                        ");
                                        }
                                        else if($TypeTransaksi == 'SMA'){
                                            //material
                                            $q5 = mysqli_query($koneksi,"SELECT
                                                                                ms_supplier.NmSupplier AS NmVendorss,
                                                                                tr_spk_maintainalat_hd.IdSupplier AS IdVendorss
                                                                            FROM
                                                                                tr_spk_maintainalat_hd,
                                                                                ms_supplier
                                                                            WHERE
                                                                                tr_spk_maintainalat_hd.IdSpkMainAlatHd = '".$NoTransaksi."' AND
                                                                                tr_spk_maintainalat_hd.IdProject = '".$IdProject."' AND
                                                                                ms_supplier.IdSupplier = tr_spk_maintainalat_hd.IdSupplier
                                                                        ");
                                        }
                                        

                                        $data_q5 = mysqli_fetch_assoc($q5);
                                        $NmVendorss = $data_q5['NmVendorss'];
                                        $IdVendorss = $data_q5['IdVendorss'];
                                        $TotalTagihans = $data_q5['TotalTagihans'];

                                        if($TypeTransaksi == 'PPO'){
                                            echo '<quote class="text-muted"># 00</quote><br>';
                                            echo 'Intern Process';
                                        }
                                        else {
                                            echo '<quote class="text-muted"># '.$IdVendorss.'</quote><br>';
                                             echo $NmVendorss;
                                        }
                                        
                                    ?>
                                </td>
                                <td>
                                    <?php echo $StatusKata;?>
                                </td>
                                <td>
                                    <?php echo $TypeTransaksiKata; ?><br>
                                    <?php echo $NoTransaksi; ?><br>
                                    <?php //echo number_format($TotalTagihans,0,',','.'); ?>
                                </td>
                                <td class="align-middle text-right">
                                    <?php
                                        /*
                                        if($TypeTransaksi == 'SPS' OR $TypeTransaksi == 'SP1' OR $TypeTransaksi == 'SOS'){ //SPK subkon
                                            ?>
                                                <a href="media?page=c281&<?php echo ('detail_1='.$IdProject.'&detail_2='.$NoTransaksi.'&detail_3=Finance&detail_4='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs" ><i class="fa-solid fa-paper-plane"></i></a>
                                            <?php
                                        }
                                        */
                                        if($TypeTransaksi == 'MPO'){ //Material Po
                                            ?>
                                                <a href="media?page=c215&<?php echo ('detail_1='.$IdProject.'&detail_2='.$NoTransaksi.'&detail_3=Finance&detail_4='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                            <?php
                                        }
                                        else if($TypeTransaksi == 'SPU' or $TypeTransaksi == 'SOU' or $TypeTransaksi == 'MSU'){ //upah
                                            ?>
                                                 <a href="media?page=c268&<?php echo ('detail_1='.$IdProject.'&detail_2='.$NoTransaksi.'&detail_3=Finance&detail_4='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a> 
                                            <?php
                                        }
                                        else if($TypeTransaksi == 'PPO'){ //Prelim
                                            ?>
                                                <a href="media?page=c233&<?php echo ('detail_1='.$IdProject.'&detail_2='.$NoTransaksi.'&detail_3=Finance&detail_5='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                            <?php
                                        }
                                        else if($TypeTransaksi == 'SSA'){ //Sewa Alat
                                            ?>
                                                <a href="media?page=C287&<?php echo ('detail_2='.$IdProject.'&detail_1='.$NoTransaksi.'&detail_3=Finance&detail_4='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                            <?php
                                        }
                                        else if($TypeTransaksi == 'SBA'){ //Beli Alat
                                            ?>
                                                <a href="media?page=c297&<?php echo ('detail_2='.$IdProject.'&detail_1='.$NoTransaksi.'&detail_3=Finance&detail_4='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                            <?php
                                        }
                                        else if($TypeTransaksi == 'SMA'){ //maintain Alat
                                            ?>
                                                <a href="media?page=c293&<?php echo ('detail_2='.$IdProject.'&detail_1='.$NoTransaksi.'&detail_3=Finance&detail_4='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                            <?php
                                        }
                                        else if($TypeTransaksi == 'SPS'){
                                            //draft
                                            ?>
                                                <a href="media?page=s201&<?php echo ('detail_1='.$IdProject.'&detail_2='.$NoTransaksi.'&detail_5='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                            <?php
                                        }
                                        else if($TypeTransaksi == 'SOS'){
                                            //Opname
                                                ?>
                                                    <a href="media?page=s401&<?php echo ('detail_1='.$IdProject.'&detail_2='.$NoTransaksi.'&detail_3=2&detail_5='.$IdTaskHd); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                                <?php
                                        }
                                        else if($TypeTransaksi == 'SP1'){
                                            //subkon monitoring
                                            ?>
                                                <a href="media?page=s301&<?php echo ('detail_1='.$IdProject.'&detail_2='.$NoTransaksi.'&detail_3=Finance&detail_4='.$IdTaskHd.'&detail_5=2'); ?>" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane"></i></a>
                                            <?php
                                        }
                                        
                                    ?>
                                </td>
                            </tr>
                        <?php
                        $No++;
                    }
                ?>
            </tbody>
        </table>  
        
        <script>
            $(function() {
                $('#TaskIdTable').DataTable({
                    "paging": false,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [[ 4, "DESC" ]],
                });
            });
        </script>


    </div>
</div>

    