<?php
    session_start();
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
    

    //TabWindow
    $IdProject_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormProses'])); 

    $NilaiValidasi_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormProses'])); 

    $Retensi_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['Retensi_FormProses'])); 

    $NmProject_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormProses'])); 
    $NoRequest_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['NoRequest_FormProses'])); 
    $KetInv_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['KetInv_FormProses']));

    $DppTagihan_FormProses_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['DppTagihan_New_FormProses'])); 
    $DppTagihan_FormProses = preg_replace('/\D/','',$DppTagihan_FormProses_Kotor);

    $IdTax_Ppn_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['IdTax_Ppn_FormProses'])); 
    $PersenPpn_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['PersenPpn_FormProses'])); 
    $NilaiPpn_FormProses_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['NilaiPpn_FormProses'])); 
    $NilaiPpn_FormProses = preg_replace('/\D/','',$NilaiPpn_FormProses_Kotor);

    $IdTax_pph_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['IdTax_FormProses'])); 
    $PersenPph_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['PersenPph_FormProses'])); 
    $NilaiPph_FormProses_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['NilaiPph_FormProses'])); 
    $NilaiPph_FormProses = preg_replace('/\D/','',$NilaiPph_FormProses_Kotor);

    $TotalTagihan_FormProses_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormProses'])); 
    $TotalTagihan_FormProses = preg_replace('/\D/','',$TotalTagihan_FormProses_Kotor);

    $IdMsBank_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['IdMsBank_FormProses'])); 
    $PerluTtdBasah_FormProses = mysqli_real_escape_string($koneksi, trim($_POST['PerluTtdBasah_FormProses'])); 

    if($NilaiValidasi_FormProses == '1'){
        if($Retensi_FormProses != '' AND $IdProject_FormProses != '' AND $NoRequest_FormProses != '' AND $DppTagihan_FormProses != '' AND $IdTax_Ppn_FormProses != 'null' AND $PersenPpn_FormProses != '' AND $NilaiPpn_FormProses != '' AND $IdTax_pph_FormProses != 'null' AND $PersenPph_FormProses != '' AND $NilaiPph_FormProses != '' AND $TotalTagihan_FormProses != '' AND $IdMsBank_FormProses != 'null' AND $PerluTtdBasah_FormProses != 'null'){
            //cek apa nomor referensi ada double tagihan
            $q2 = mysqli_query($koneksi,"SELECT IdInv
                                            FROM
                                                tr_finance_invoicing
                                            WHERE
                                                NoReferensi = '".$NoRequest_FormProses."'
                                        ");
            $ada_q2 = mysqli_num_rows($q2);

            if($ada_q2 == 0){
                //cek status pengajuan harus tr_project_progress_pengajuan_hd == g
                $q3 = mysqli_query($koneksi,"SELECT
                                                    StatusRealisasiHd
                                                FROM
                                                     tr_project_realisasi_hd
                                                WHERE
                                                    IdTrRealisasiHd = '".$NoRequest_FormProses."' AND  
                                                    IdProject = '".$IdProject_FormProses."'
                                            ");
                $data_q3 = mysqli_fetch_array($q3);
                $StatusPengajuanHd = $data_q3['StatusRealisasiHd'];

                if($StatusPengajuanHd == 'd'){
                    //mengubah status  tr_project_progress_pengajuan_hd g --> h
                    $q4 = mysqli_query($koneksi,"UPDATE
                                                    tr_project_realisasi_hd
                                                SET
                                                    StatusRealisasiHd = 'e'
                                                WHERE
                                                    StatusRealisasiHd = 'd' AND
                                                    IdTrRealisasiHd = '".$NoRequest_FormProses."' AND
                                                    IdProject = '".$IdProject_FormProses."'
                                                ");
                    if($q4){
                        //membuat nomor document
                        $tgl = date('Y');
                        $query = mysqli_query($koneksi, "SELECT MAX(IdInv) as maxid FROM  tr_finance_invoicing WHERE IdInv LIKE 'VUK/INV/$tgl/%'");
                        $result = mysqli_fetch_array($query);
                        $maxid = $result['maxid'];
                        $no_urut = substr($maxid, -5);
                        if ($no_urut == "") {
                            $new_urut = 1;
                        } else {
                            $new_urut = $no_urut + 1;
                        }
                        $IdInv = "VUK/INV/" . $tgl . "/" . sprintf("%05s", $new_urut);

                        //insert ke data ke tr_finance_invoicing
                        $q10 = mysqli_query($koneksi,"INSERT INTO
                                                        tr_finance_invoicing
                                                        (IdInv, NoReferensi, DateInv, IdProject, DppInv, IdTaxPpn, NilaiPpn, IdTaxPph, NilaiPph, TotalInv, PersenRetensi, KetInv, StatusInv, LastUpdateBy, LastUpdateDate, Payment_IdMsBank, PerluTtdBasah, SisaTagihan)
                                                        VALUES
                                                        ('".$IdInv."','".$NoRequest_FormProses."','".date('Y-m-d')."','".$IdProject_FormProses."','".$DppTagihan_FormProses."','".$IdTax_Ppn_FormProses."','".$NilaiPpn_FormProses."','".$IdTax_pph_FormProses."','".(0-$NilaiPph_FormProses)."','".$TotalTagihan_FormProses."','".$Retensi_FormProses."','".$KetInv_FormProses."','a','".$UserId."',now(),'".$IdMsBank_FormProses."','".$PerluTtdBasah_FormProses."','".$TotalTagihan_FormProses."')
                                                    ");
                        
                        if($q10){
                            $TabWindow = $IdProject_FormProses;
                            ob_start();
                            include "../View_InvProject.php";
                            $html = ob_get_contents();
                            ob_end_clean();
                                    
                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Invoice No '.$IdInv.' untuk project '.$NmProject_FormProses.' berhasil di buat. ',
                                            'html' => $html
                            );
                        }
                        else {
                            //gagal q1
                            $gagal_q10 = mysqli_query($koneksi,"DELETE FROM 
                                                                    tr_finance_invoicing
                                                                WHERE
                                                                    IdInv = '".$IdInv."' AND
                                                                    NoReferensi = '".$NoRequest_FormProses."' AND
                                                                    DateInv = '".date('Y-m-d')."' AND
                                                                    IdProject = '".$IdProject_FormProses."' AND
                                                                    LastUpdateBy = '".$UserId."' AND
                                                                    StatusInv = 'a'
                                                            ");
                                                            
                            $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_project_realisasi_hd
                                                                SET
                                                                    StatusRealisasiHd = 'd'
                                                                WHERE
                                                                    StatusRealisasiHd = 'e' AND
                                                                    IdTrRealisasiHd = '".$NoRequest_FormProses."' AND
                                                                    IdProject = '".$IdProject_FormProses."'
                                                                ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan diulang kembali !',
                            );
                        }
                    }
                    else {
                        $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                tr_project_realisasi_hd
                                                            SET
                                                                StatusRealisasiHd = 'd'
                                                            WHERE
                                                                StatusPengajuanHd = 'e' AND
                                                                IdTrRealisasiHd = '".$NoRequest_FormProses."' AND
                                                                IdProject = '".$IdProject_FormProses."'
                                                            ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses invoice gagal, silahkan ualangi kembali !',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Invoice tidak dapat diproses karena Nomor pengajuan sudah berubah status !',
                    );
                }
            }
            else{
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Invoice tidak dapat diproses karena No referensi sudah ada di database invoice !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi semua data yang diperlukan !',
            );
        }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan buka view transaksi detail terlebih dahulu !',
        );
    }

    echo json_encode($response);
?>