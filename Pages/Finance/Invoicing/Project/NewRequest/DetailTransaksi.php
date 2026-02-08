<?php session_start(); ?>
<div id="DetailNewRequest_div">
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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/Enkripsi/function.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 

    if($NilaiValidasi == 1){
        $NoRequest_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['NoRequest_FormProses'])); 
        $CekType_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['CekType_FormProses'])); 
        $IdProject_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormProses'])); 
        $DppNilaiKontrak_FormProses  = mysqli_real_escape_string($koneksi, trim($_POST['DppNilaiKontrak_FormProses'])); 

        //cek type request
        //REALISASI PROGRESS WORK from tr_project_progress_pengajuan_hd
        if($CekType_FormProses == 'WIR'){
            $q1 = mysqli_query($koneksi,"SELECT
                                            PersenCurrent
                                        FROM
                                            tr_project_realisasi_hd
                                        WHERE
                                            IdTrRealisasiHd = '".$NoRequest_FormProses."' AND
                                            IdProject = '".$IdProject_FormProses."' AND
                                            StatusRealisasiHd = 'd'
                                        ");
            $data_q1 = mysqli_fetch_array($q1);
            $RealisasiPersenCurrent = $data_q1['PersenCurrent'];

            $DppTagihan = ($RealisasiPersenCurrent * $DppNilaiKontrak_FormProses)/100;

            ?>
            <!-- DETAIL UANG -->
            <div class="card">
                <div class="card-body border border-warning">
                    <table class="table table-hover">
                        <tbody>
                            <!-- Retensi -->
                            <tr>
                                <td class="align-middle" colspan="2">RETENSI</td>
                                <td class="align-middle">
                                    <select class="form-control form-control-sm text-right"  id="Retensi_FormProses" name="Retensi_FormProses" required onchange="kalkulator()">  
                                        <option value="" selected disabled>Nilai Retensi</option>
                                        <option value="0">0 % </option>
                                        <option value="5">5 % </option>
                                    </select>
                                </td>
                            </tr>

                            <!-- dpp -->
                            <tr>
                                    <?php 
                                        if($RealisasiPersenCurrent == 0){
                                            ?>
                                                <td class="align-middle"><quote class="text-muted">Nilai Kontrak(DPP) </quote><br>Rp. <?php echo number_format($DppNilaiKontrak_FormProses,0,',','.');?></td>
                                                <td class="align-middle">UANG MUKA<br>Progress : <?php echo $RealisasiPersenCurrent; ?> % </td>
                                                <td>
                                                    <input type="text" class="form-control text-right border-success" id="DppTagihan_FormProses" value="Rp. <?php echo number_format($DppTagihan,0,',','.'); ?>"  onkeyup="kalkulator()" onfocus="this.value=''">
                                                    <input type="text" class="form-control text-right border-success text-center" id="DppTagihan_New_FormProses"  hidden>
                                                </td>
                                            <?php
                                        }
                                        else{
                                            ?>
                                                <td class="align-middle"><quote class="text-muted">Nilai Kontrak(DPP) </quote><br>Rp. <?php echo number_format($DppNilaiKontrak_FormProses,0,',','.');?></td>
                                                <td class="align-middle"><quote class="text-muted">Progress : </quote><br><?php echo $RealisasiPersenCurrent; ?> % </td>
                                                <td>
                                                    <input type="text" class="form-control text-right border-success" id="DppTagihan_FormProses" value="Rp. <?php echo number_format($DppTagihan,0,',','.'); ?>" hidden>
                                                    <input type="text" class="form-control text-right border-success" id="DppTagihan_New_FormProses"  onkeyup="kalkulator()" readonly>
                                                </td>
                                            <?php
                                        }
                                    ?>
                            </tr>


                            <!-- PPN -->
                            <tr>
                                <td class="align-middle">
                                    <select class="form-control"  id="IdTax_Ppn_FormProses" name="IdTax_Ppn_FormProses" required>  
                                        <option value="" selected disabled>Pilih PPN</option>
                                        <option value="0">No PPN</option>
                                            <?php
                                                $q51 = mysqli_query($koneksi, "SELECT IdTax, KetTax FROM ms_tax WHERE NmTax = 'PPN' AND StatusTax = 'y' ORDER BY NmTax");
                                                        while ($data_q51 = mysqli_fetch_array($q51)) {
                                                            $IdTax = $data_q51['IdTax'];
                                                            $KetTax = $data_q51['KetTax'];
                                                            
                                                            echo "<option value=" . $IdTax . ">" .$KetTax. " </option>";
                                                        }
                                            ?>
                                    </select>
                                </td>
                                <td>
                                    <select class="form-control" name="PersenPpn_FormProses" id="PersenPpn_FormProses" onchange="kalkulator()">
                                        <option value=""></option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control text-right border-success" id="NilaiPpn_FormProses" readonly>
                                </td>
                            </tr>


                            <!-- PPH -->
                            <tr>
                                <td class="align-middle">
                                    <select class="form-control"  id="IdTax_FormProses" name="IdTax_FormProses" required>  
                                        <option value="" selected disabled>Pilih PPH</option>
                                        <option value="0">No PPH</option>
                                            <?php
                                                $q5 = mysqli_query($koneksi, "SELECT IdTax, KetTax FROM ms_tax WHERE NmTax = 'PPH' AND StatusTax = 'y' ORDER BY NmTax");
                                                        while ($data_q5 = mysqli_fetch_array($q5)) {
                                                            $IdTax = $data_q5['IdTax'];
                                                            $KetTax = $data_q5['KetTax'];
                                                            
                                                            echo "<option value=" . $IdTax . ">" .$KetTax. " </option>";
                                                        }
                                            ?>
                                    </select>
                                </td>
                                <td>
                                    <select class="form-control" name="PersenPph_FormProses" id="PersenPph_FormProses" onchange="kalkulator()">
                                        <option value=""></option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control text-right border-danger" id="NilaiPph_FormProses" readonly>
                                </td>
                            </tr>

                            <!-- GRAND TOTAL -->
                            <tr>
                                <td colspan="2" class="text-bold align-middle text-right">TOTAL INVOICE</td>
                                <td>
                                    <input type="text" class="form-control text-right" id="TotalTagihan_FormProses" readonly>
                                </td>
                            </tr>


                        </tbody>
                    </table>
                </div>
            </div>

            <!-- DETAIL LAIN -->
            <div class="card">
                <div class="card-body border border-info">
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <select class="form-control select2"  id="IdMsBank_FormProses" required>  
                                    <option value="" hidden selected disabled>Silahkan Pilih Bank Account</option>
                                        <?php
                                            $q2 = mysqli_query($koneksi, "SELECT IdMsBank , NmMsBank, NoRekening, KetMsBank FROM ms_bank WHERE StatusMsBank = 'y' ORDER BY NmMsBank");
                                                while ($data_q2 = mysqli_fetch_array($q2)) {
                                                    $IdMsBank = $data_q2['IdMsBank'];
                                                    $NmMsBank = $data_q2['NmMsBank'];
                                                    $NoRekening = $data_q2['NoRekening'];
                                                    $KetMsBank = $data_q2['KetMsBank'];

                                                    echo "<option value=" . $IdMsBank . ">" .$NmMsBank.' / '.$NoRekening.' / '.$KetMsBank."</option>";
                                                }
                                        ?>
                                </select>
                            </div>                              
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <select class="form-control form-control-sm"  id="PerluTtdBasah_FormProses" required>  
                                    <option value="" hidden selected disabled>Apakah Invoice ini memerlukan tandatangan basah ?</option>
                                    <option value="y">Ya, Invoice ini harus menggunakan tandatangan basah dari approval</option>
                                    <option value="n">Tidak, Invoice ini dapat dibuatkan tandatangan template saja dari approval</option>
                                </select>
                            </div>                              
                        </div>
                    </div>
                </div>
            </div>

            <input type="number" id="NilaiValidasi_FormProses" value="<?php echo $NilaiValidasi; ?>" readonly hidden>

            <!-- chain combo pph-->
                <script type="text/javascript">
                    $("#IdTax_FormProses").change(function(){
                        var IdTax_FormProses = $("#IdTax_FormProses").val();
                            $.ajax({
                                type: 'POST',
                                url: "Pages/Finance/Invoicing/Project/NewRequest/DetailPph.php",
                                data: {IdTax_FormProses: IdTax_FormProses},
                                cache: false,
                                success: function(msg){
                                $("#PersenPph_FormProses").html(msg);
                                }
                            });
                        });
                </script>

            <!-- chain combo pph-->
                <script type="text/javascript">
                    $("#IdTax_Ppn_FormProses").change(function(){
                        var IdTax_Ppn_FormProses = $("#IdTax_Ppn_FormProses").val();
                            $.ajax({
                                type: 'POST',
                                url: "Pages/Finance/Invoicing/Project/NewRequest/DetailPpn.php",
                                data: {IdTax_Ppn_FormProses: IdTax_Ppn_FormProses},
                                cache: false,
                                success: function(msg){
                                $("#PersenPpn_FormProses").html(msg);
                                }
                            });
                        });
                </script>
            
            <!-- DppTagihan_FormProses -->
                <script type="text/javascript">
                    var rupiah = document.getElementById('DppTagihan_FormProses');
                    rupiah.addEventListener('keyup', function(e){
                        // tambahkan 'Rp.' pada saat form di ketik
                        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                        rupiah.value = formatRupiah(this.value, '');
                    });

                    /* Fungsi formatRupiah */
                    function formatRupiah(angka, prefix){
                        var number_string = angka.replace(/[^,\d]/g, '').toString(),
                        split   		= number_string.split(','),
                        sisa     		= split[0].length % 3,
                        rupiah     		= split[0].substr(0, sisa),
                        ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

                        // tambahkan titik jika yang di input sudah menjadi angka ribuan
                        if(ribuan){
                            separator = sisa ? '.' : '';
                            rupiah += separator + ribuan.join('.');
                        }

                        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                        return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
                    }
                </script>

            <!-- NilaiPpn_FormProses -->
                <script>
                    function kalkulator(){	
                        //RETENSI 
                        var Retensi_FormProses  = document.getElementById('Retensi_FormProses').value;

                        //DPP
                        var DppTagihan_FormProses_Kotor = document.getElementById('DppTagihan_FormProses').value;
                        var DppTagihan_FormProses = DppTagihan_FormProses_Kotor.replace(/\D/g, '');

                        //DPP NEW
                        NilaiRetensi = (Retensi_FormProses*DppTagihan_FormProses)/100;
                        DppNew = parseInt(DppTagihan_FormProses) - parseInt(NilaiRetensi);

                        var	number_string = DppNew.toString(),
                            sisa3 	= number_string.length % 3,
                            rupiah3 	= number_string.substr(0, sisa3),
                            ribuan3 	= number_string.substr(sisa3).match(/\d{3}/g);
                                
                        if (ribuan3) {
                            separator = sisa3 ? '.' : '';
                            rupiah3 += separator + ribuan3.join('.');
                        }

                        document.getElementById('DppTagihan_New_FormProses').value = 'Rp. ' + rupiah3;	


                        //PPN
                        var PersenPpn_FormProses = document.getElementById('PersenPpn_FormProses').value;
                        NilaiPpn = (DppNew*PersenPpn_FormProses)/100;

                        var	number_string = NilaiPpn.toString(),
                            sisa 	= number_string.length % 3,
                            rupiah 	= number_string.substr(0, sisa),
                            ribuan 	= number_string.substr(sisa).match(/\d{3}/g);
                                
                        if (ribuan) {
                            separator = sisa ? '.' : '';
                            rupiah += separator + ribuan.join('.');
                        }

                        document.getElementById('NilaiPpn_FormProses').value = 'Rp. ' + rupiah;	

                        //PPH
                        var PersenPph_FormProses = document.getElementById('PersenPph_FormProses').value;
                        NilaiPph = (DppNew*PersenPph_FormProses)/100;

                        var	number_string = NilaiPph.toString(),
                            sisa1 	= number_string.length % 3,
                            rupiah1 	= number_string.substr(0, sisa1),
                            ribuan1 	= number_string.substr(sisa1).match(/\d{3}/g);
                                
                        if (ribuan1) {
                            separator = sisa1 ? '.' : '';
                            rupiah1 += separator + ribuan1.join('.');
                        }

                        document.getElementById('NilaiPph_FormProses').value = 'Rp. ' + rupiah1;	

                        


                        //TOTAL TAGIHAN
                        TotalTagihan = parseInt(DppNew) + parseInt(NilaiPpn) - parseInt(NilaiPph);
                        var	number_string = TotalTagihan.toString(),
                            sisa2 	= number_string.length % 3,
                            rupiah2 	= number_string.substr(0, sisa2),
                            ribuan2 	= number_string.substr(sisa2).match(/\d{3}/g);
                                
                        if (ribuan2) {
                            separator = sisa2 ? '.' : '';
                            rupiah2 += separator + ribuan2.join('.');
                        }

                        document.getElementById('TotalTagihan_FormProses').value = 'Rp. ' + rupiah2;	
                        //document.getElementById('TotalTagihan_FormProses').value = 'Rp. ' + TotalTagihan;
            
                        
                        
                        	
                    }			
                </script>

            <?php

        }
    }
    else {

    }
?>
<!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>-->
</div>

    <script>
        $(function() {
            $('.select2').select2({
            })
        })
    </script>