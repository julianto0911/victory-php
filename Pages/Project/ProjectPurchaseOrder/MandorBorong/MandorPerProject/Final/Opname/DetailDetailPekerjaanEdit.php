<?php session_start(); ?>
<div id='DetailPekerjaan-Id'>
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
    
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if($NilaiValidasi == 1){
        $IdSpkUpahHd_DefaultFormEditDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormEditDetailPekerjaan'])); 
        $IdOpnameUpahHd_FormEditDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormEditDetailPekerjaan'])); 

        ?>
            <table  class="table table-striped table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th class="align-middle">No</th>
                        <th class="align-middle">Pekerjaan</th>
                        <th colspan="2" class="text-center align-middle">Satuan</th>
                        <th class="text-right">
                            Surat<br>
                            Perintah<br>
                            Kerja
                        </th>
                        <th class="text-right">
                            Sampai<br>
                            Periode<br>
                            Lalu
                        </th>
                        <th class="text-right" style="width: 15%;">
                            Sampai<br>
                            Hari<br>
                            ini
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        //mengambil data
                        $no=1;
                        $q1 = mysqli_query($koneksi,"SELECT
                                                        tr_opname_upah_dt.IdOpnameUpahDt,
                                                        tr_spk_upah_dt.KdPekerjaan,
                                                        tr_spk_upah_dt.NmPekerjaan,
                                                        ms_item_satuan.NmMsItemSat,
                                                        tr_spk_upah_dt.Volume,
                                                        tr_spk_upah_dt.IdSpkUpahDt,
                                                        tr_opname_upah_dt.OpnameVolume,
                                                        tr_spk_upah_group_dt.NmGroup,
                                                        tr_spk_upah_dt.UraianPekerjaan
                                                    FROM
                                                        tr_opname_upah_dt,
                                                        tr_spk_upah_dt,
                                                        ms_item_satuan,
                                                        tr_spk_upah_group_dt
                                                    WHERE
                                                        tr_opname_upah_dt.IdOpnameUpahHd = '".$IdOpnameUpahHd_FormEditDetailPekerjaan."' AND
                                                        tr_spk_upah_dt.IdSpkUpahDt = tr_opname_upah_dt.IdSpkUpahDt AND
                                                        tr_spk_upah_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat  AND
                                                        tr_spk_upah_dt.StatusSpkUpahDt = 'b' AND
                                                        tr_spk_upah_group_dt.KdPekerjaan = tr_spk_upah_dt.KdPekerjaan
                                                    ORDER BY
                                                        tr_opname_upah_dt.IdOpnameUpahDt


                                                    ");
                        while($data_q1 = mysqli_fetch_array($q1)){
                            $IdOpnameUpahDt = $data_q1['IdOpnameUpahDt'];
                            $KdPekerjaan = $data_q1['KdPekerjaan'];
                            $NmPekerjaan = $data_q1['NmPekerjaan'];
                            $NmMsItemSat = $data_q1['NmMsItemSat']; 
                            $VolSpk = $data_q1['Volume'];
                            $IdSpkUpahDt = $data_q1['IdSpkUpahDt'];
                            $VolOpname_only =  $data_q1['OpnameVolume'];
                            $NmGroup= $data_q1['NmGroup'];
                            $UraianPekerjaan = $data_q1['UraianPekerjaan'];
                            

                            //mengambil last vol
                            $q2 =  mysqli_query($koneksi,"SELECT
                                                        SUM(tr_opname_upah_dt.OpnameVolume) AS LastVol
                                                    FROM
                                                        tr_opname_upah_dt,
                                                        tr_spk_upah_dt
                                                    WHERE
                                                        tr_opname_upah_dt.IdSpkUpahDt = '".$IdSpkUpahDt."' AND
                                                        tr_opname_upah_dt.IdSpkUpahDt =  tr_spk_upah_dt.IdSpkUpahDt AND
                                                        tr_spk_upah_dt.IdSpkUpahHd = '".$IdSpkUpahHd_DefaultFormEditDetailPekerjaan."' AND
                                                        tr_opname_upah_dt.IdOpnameUpahHd != '".$IdOpnameUpahHd_FormEditDetailPekerjaan."'

                                                ");
                            $data_q2 = mysqli_fetch_array($q2);
                            $LastVol_cek = $data_q2['LastVol'];

                            if($LastVol_cek){
                                $LastVol = $LastVol_cek;
                                $LastProg = ($LastVol/$VolSpk)*100;
                            }
                            else {
                                $LastVol = 0;
                                $LastProg = 0;
                            }

                            $VolOpname = $VolOpname_only +  $LastVol;

                            $MaxVol = $VolSpk-$LastVol;
                            $MaxProg = 100-$LastProg;

                            $PersenProgEdit = ($VolOpname/$VolSpk)*100;


                                ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td>
                                            <quote class="text-warning"><?php echo strtoupper($NmGroup); ?></quote><br>
                                            <?php echo $NmPekerjaan; ?><br>
                                            <quote class="text-muted"><?php echo $UraianPekerjaan; ?></quote>
                                        </td>
                                        <td><?php echo $NmMsItemSat; ?></td>
                                        <td class="text-right">
                                            Progress<br><br>
                                            <quote class="text-success">Volume</quote>
                                        </td>
                                        <td class="text-right">
                                            100 %<br><br>
                                            <quote class="text-success"><?php echo number_format($VolSpk,2,',','.'); ?></quote>
                                            <input type="number" class="form-control text-right" id='VolSpk_FormEdit-<?php echo $no; ?>'  required value="<?php echo $VolSpk; ?>" hidden>
                                        </td>
                                        <td class="text-right">
                                            <?php echo number_format($LastProg,2,',','.'); ?> %<br><br>
                                            <quote class="text-success"><?php echo number_format($LastVol,2,',','.'); ?></quote>
                                            <input type="number" class="form-control text-right" id='LastVol_FormEdit-<?php echo $no; ?>'  required value="<?php echo $LastVol; ?>" hidden>
                                        </td>
                                        
                                        <td class="text-right">
                                            <div class="row">
                                                <div class="col-sm">
                                                    <div class="input-group input-group-sm mb-3">
                                                        <input type="number" class="form-control text-right" id='ProgOpname_FormEdit-<?php echo $no; ?>'  required placeholder="Progress" onkeyup="kalkulator2(<?php echo $no; ?>)" value="<?php echo number_format($PersenProgEdit, 2, '.', ''); ?>">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text">%</span>
                                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm">
                                                    <div class="form-group">
                                                        <input type="number" class = 'form-control form-control-sm text-right border border-success' id='VolOpname_FormEdit-<?php echo $no; ?>' value="<?php echo $VolOpname; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                                           
                                        </td>                                       
                                    </tr>

                                    <input type="number" id="IdOpnameUpahDt_FormEdit-<?php echo $no; ?>" value="<?php echo $IdOpnameUpahDt; ?>" hidden>
                                    <input type="number" id="IdSpkUpahDt_FormEdit-<?php echo $no; ?>" value="<?php echo $IdSpkUpahDt; ?>" hidden>
                                <?php
                            $no++;
                        }
                    ?>

                    <input type="number" id="JumlahData_FormEdit" value="<?php echo $no-1; ?>" readonly hidden>
                </tbody>
            </table>
        
        <?php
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
</div>

<!-- fungsi calculator subtotal -->
    <script>
        function kalkulator2(no){	
            var ProgOpname_FormEdit = document.getElementById('ProgOpname_FormEdit-'+no).value;
            var VolSpk_FormEdit = document.getElementById('VolSpk_FormEdit-'+no).value;
            
            NewVolOpname = ((VolSpk_FormEdit*ProgOpname_FormEdit)/100);  
            document.getElementById('VolOpname_FormEdit-'+no).value = NewVolOpname;	                         
        }			
    </script>	
