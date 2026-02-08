<?php session_start(); ?>
<div id='Detail_Pekerjaan_div'>
<?php
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];
    
    $IdProjectAccess = $_SESSION['IdProjectAccess'];
    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    include('../../../../../../../Function/CompressImage.php');
    
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);
    
    if($NilaiValidasi == 1){
        $IdProjectDefault_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAdd'])); 
        $IdSpkSubkonHdDefault_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHdDefault_FormAdd'])); 
        $TabWindowDefault_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormAdd'])); 
        $TglMulaiOpname = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMulaiOpname']))); 
        $TglSelesaiOpname = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSelesaiOpname']))); 

        //cek apa spk yang sama masih ada yang belum terpost
        $q100 = mysqli_query($koneksi,"SELECT
                                            IdOpnameSubkonHd
                                        FROM
                                            tr_opname_subkon_hd
                                        WHERE
                                            StatusOpnameSubkonHd = 'a' AND
                                            IdSpkSubkonHd = '".$IdSpkSubkonHdDefault_FormAdd."'
                                    ");
        $MasihAdaDataYangBelumDipost = mysqli_num_rows($q100);

        if($MasihAdaDataYangBelumDipost == 0){
            if($TglMulaiOpname !='--' AND $TglSelesaiOpname !='--' ){
                if($TglMulaiOpname < $TglSelesaiOpname){
                        //mengambil detail pekerjaan default
                            $no = 1;
                            $q1 = mysqli_query($koneksi,"SELECT
                                                            tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                            tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                            ms_item_satuan.NmMsItemSat,
                                                            tr_spk_subkon_dt.VolLap AS VolSpk,
                                                            tr_spk_subkon_dt.IdSpkSubkonDt,
                                                            tr_spk_subkon_dt.TypePekerjaan,
                                                            tr_spk_subkon_dt.Urutan
                                                        FROM
                                                            tr_spk_subkon_dt,
                                                            ms_item_satuan
                                                        WHERE
                                                            tr_spk_subkon_dt.IdSpkSubkonHd = '".$IdSpkSubkonHdDefault_FormAdd."' AND
                                                            tr_spk_subkon_dt.StatusSubkonDt = 'b' AND
                                                            tr_spk_subkon_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat
                                                        ORDER BY
                                                            tr_spk_subkon_dt.TypePekerjaan ASC,
                                                            tr_spk_subkon_dt.Urutan ASC
                                                        ");
                            ?>
                                <div class="card border border-success ">
                                    <div class="card-body bg-black">
                                        <table  class="table table-hover table-sm table-bordered" style="width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Pekerjaan</th>
                                                    <th colspan="2" class="text-center">Satuan</th>
                                                    <th class="text-right">SPK</th>
                                                    <th class="text-right">Sampai Periode Lalu</th>
                                                    <th class="text-right">Sampai Hari ini </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    while($data_q1 = mysqli_fetch_array($q1)){
                                                        $IdSpkSubkonDt = $data_q1['IdSpkSubkonDt'];
                                                        $KdPekerjaanSubkonDt = $data_q1['KdPekerjaanSubkonDt'];
                                                        $NmPekerjaanSubkonDt = $data_q1['NmPekerjaanSubkonDt'];
                                                        $NmMsItemSat = $data_q1['NmMsItemSat'];
                                                        $VolSpk = $data_q1['VolSpk'];
                                                        $TypePekerjaan = $data_q1['TypePekerjaan'];
                                                        $Urutan = $data_q1['Urutan'];

                                                         //mengambil last vol
                                                         $q2 =  mysqli_query($koneksi,"SELECT
                                                                                            SUM(tr_opname_subkon_dt.OpnameVolumeInstall) AS LastVolInstall
                                                                                        FROM
                                                                                            tr_opname_subkon_dt,
                                                                                            tr_spk_subkon_dt
                                                                                        WHERE
                                                                                            tr_opname_subkon_dt.IdSpkSubkonDt = '".$IdSpkSubkonDt."' AND
                                                                                            tr_opname_subkon_dt.IdSpkSubkonDt =  tr_spk_subkon_dt.IdSpkSubkonDt AND
                                                                                            tr_spk_subkon_dt.IdSpkSubkonHd = '".$IdSpkSubkonHdDefault_FormAdd."'
                                                                                    ");
                                                        $data_q2 = mysqli_fetch_array($q2);


                                                        //install
                                                            $LastVolInstall_cek = $data_q2['LastVolInstall'];

                                                            if($LastVolInstall_cek){
                                                                $LastVolInstall = $LastVolInstall_cek;
                                                                $LastProgInstall = ($LastVolInstall/$VolSpk)*100;
                                                            }
                                                            else {
                                                                $LastVolInstall = 0;
                                                                $LastProgInstall = 0;
                                                            }

                                                            $MaxVolInstall = $VolSpk-$LastVolInstall;
                                                            $MaxProgInstall = 100-$LastProgInstall;

                                                                                
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $Urutan; ?></td>
                                                                <td>
                                                                    <quote class="text-warning"><b><?php echo strtoupper($TypePekerjaan); ?></b></quote><br>
                                                                    <quote class="text-muted"><?php echo $KdPekerjaanSubkonDt; ?></quote><br>
                                                                    <?php echo $NmPekerjaanSubkonDt; ?>
                                                                </td>
                                                                <td><?php echo $NmMsItemSat; ?></td>
                                                                <td class="text-right">
                                                                    Progress<br><br>
                                                                    <quote class="text-success">Vol</quote>
                                                                </td>
                                                                <td class="text-right">
                                                                    100 %<br><br>
                                                                    <quote class="text-success"><?php echo $VolSpk; ?></quote>
                                                                    <input type="number" class="form-control text-right" id='VolSpk_FormAdd-<?php echo $no; ?>'  required value="<?php echo $VolSpk; ?>" hidden>
                                                                </td>
                                                                <!-- samapi periode lalu -->
                                                                <td class="text-right">
                                                                    <?php echo number_format($LastProgInstall,2,',','.'); ?> %<br><br>
                                                                    
                                                                    <?php
                                                                    //pembulatan last vol
                                                                    if (strpos($LastVolInstall, ".") !== false) {
                                                                    	// Is float
                                                                    	$decimals = strlen($LastVolInstall) - (strpos($LastVolInstall, ".") + 1);
                                                                    } else {
                                                                    	// Is integer == no decimals
                                                                    	$decimals = 0;
                                                                    }
                                                                    
                                                                    echo '<quote class="text-success">'. number_format($LastVolInstall, $decimals, ',', '.').'</quote>';
                                                                    
                                                                    ?>
                                                                    
                                                                    
                                                                    <!--<quote class="text-success"><?php echo number_format($LastVolInstall,2,',','.'); ?></quote> -->
                                                                    <input type="number" class="form-control form-control-sm text-right" id='LastVolInstall_FormAdd-<?php echo $no; ?>' value="<?php echo $LastVolInstall; ?>" readonly hidden>
                                                                    <input type="number" class="form-control form-control-sm text-right" id='MaxVolInstall_FormAdd-<?php echo $no; ?>' value="<?php echo $MaxVolInstall; ?>" readonly hidden>
                                                                </td>
                                                                <td class="text-right">
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <div class="input-group input-group-sm mb-3">
                                                                                <input type="number" class="form-control  text-right" id='ProgOpnameInstall_FormAdd-<?php echo $no; ?>'  required placeholder="Progress" onkeyup="kalkulator(<?php echo $no; ?>)" max="100">
                                                                                <div class="input-group-append">
                                                                                    <span class="input-group-text">%</span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <div class="form-group">
                                                                                <input type="number" class = 'form-control form-control-sm text-right border border-success' id='VolOpnameInstall_FormAdd-<?php echo $no; ?>'  placeholder="vol" spellcheck="false">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>


                                                            </tr>
                                                            <input type="number" id="IdSpkSubkonDt_FormAdd-<?php echo $no; ?>" value="<?php echo $IdSpkSubkonDt; ?>" hidden readonly>
                                                        <?php
                                                        $no++;
                                                    }
                                                ?>
                                                <input type="number" id="JumlahData_FormAdd" value="<?php echo $no-1; ?>" hidden>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            <?php

                }
                else {
                    echo '<quote class="text-danger"><i class="fa-solid fa-triangle-exclamation"></i> Tanggal mulai tidak boleh lebih besar dari tanggal selesai.</quote>';
                }
            }
            else {
                echo '<quote class="text-danger"><i class="fa-solid fa-triangle-exclamation"></i> Silahkan isi tanggal periode pekerjaan dulu.</quote>';
            }
        }
        else {
            echo '<quote class="text-danger"><i class="fa-solid fa-triangle-exclamation"></i> Anda belum bisa menerbitkan Opname baru untuk SPK ini karena masih ada opname yang belum terposting.</quote>';
        }
    }
    else{
        echo '';
    }
?>



<!-- remove arrow @ input text -->
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>

    
<!-- fungsi calculator install -->
    <script>
        function kalkulator(no){	
            var ProgOpnameInstall_FormAdd = document.getElementById('ProgOpnameInstall_FormAdd-'+no).value;
            var VolSpk_FormAdd = document.getElementById('VolSpk_FormAdd-'+no).value;
            
            NewVolOpnameInstall = ((VolSpk_FormAdd*ProgOpnameInstall_FormAdd)/100);

            document.getElementById('VolOpnameInstall_FormAdd-'+no).value = NewVolOpnameInstall;	
                            
        }			
    </script>	




</div>
    
