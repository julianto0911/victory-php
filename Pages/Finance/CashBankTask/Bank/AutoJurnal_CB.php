<?php
    //CREATE DOCUMENT
        $tgl = date('y');
        $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM  tr_gl_hd WHERE IdGlHd LIKE 'VUK/TGL/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -7);
        if ($no_urut == "") {
            $new_urut = 1;
        } 
        else {
            $new_urut = $no_urut + 1;
        }
        $IdGlHd = "VUK/TGL/".$tgl."/".sprintf("%07s", $new_urut);

    

    //DATA HEADER
        if($KeluarMasuk_FormApproveBank == 'i'){
            $PosisiHeader = 'd';
        }
        else{
            $PosisiHeader = 'c';
        }

    //INSERT 
        //data header jurnal
            $q8 = mysqli_query($koneksi,"INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('".$IdGlHd."', '".$TglCashBankAsli_FormApproveBank."', '".$IdTrCashBankHd_FormApproveBank."', 'y', '".$KetHd_FormApproveBank."', 'c', '".$UserId."', now())
                                        ");
        //data detail dari header
            $q10 = mysqli_query($koneksi,"INSERT INTO  
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt)
                                                    VALUES
                                                    ('".$IdGlHd."', '".$KdCoaDetail_Header_FormApproveBank."', '".$IdProject_FormApproveBank."', '".$PosisiHeader."', '".$TotalCashBank_FormApproveBank."','".$IdReferensi_FormApproveBank."','".$KetHd_FormApproveBank."')
                                                ");

        if($q8){
            //DATA DETAIL
            $q7 = mysqli_query($koneksi,"SELECT
                                            ms_cashbank.KdCoaDetail AS KdCoaDetail_Detail,
                                            ms_cashbank.KeluarMasukMsCashBank AS KeluarMasukMsCashBank_Detail,
                                            tr_cashbank_dt.KetDt AS KetDt_Detail,
                                            tr_cashbank_dt.TotalDt AS TotalDt_Detail,
                                            tr_cashbank_dt.NoRefDt AS NoRefDt_Detail
                                        FROM
                                            tr_cashbank_dt,
                                            ms_cashbank
                                        WHERE
                                            tr_cashbank_dt.IdTrCashBankHd = '".$IdTrCashBankHd_FormApproveBank."' AND
                                            tr_cashbank_dt.IdMsCashBank = ms_cashbank.IdMsCashBank
                                        ");
                $JumlahDataDetail = mysqli_num_rows($q7);
                $$JumlahBerhasilQ9 = 0;

                while($data_q7 = mysqli_fetch_array($q7)){
                    $KdCoaDetail_Detail = $data_q7['KdCoaDetail_Detail'];
                    $KeluarMasukMsCashBank_Detail = $data_q7['KeluarMasukMsCashBank_Detail'];
                    $KetDt_Detail = $data_q7['KetDt_Detail'];
                    $TotalDt_Detail  = $data_q7['TotalDt_Detail'];
                    $NoRefDt_Detail  = $data_q7['NoRefDt_Detail']; 

                    if($KeluarMasukMsCashBank_Detail == 'o'){
                        $PosisiDetail = 'd';
                    }
                    else{
                        $PosisiDetail = 'c';
                    }

                    $q9 = mysqli_query($koneksi,"INSERT INTO  
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt)
                                                    VALUES
                                                    ('".$IdGlHd."', '".$KdCoaDetail_Detail."', '".$IdProject_FormApproveBank."', '".$PosisiDetail."', '".$TotalDt_Detail."' , '".$NoRefDt_Detail."', '".$KetDt_Detail."')
                                                ");
                    if($q9){
                        $JumlahBerhasilQ9++;
                    }
                }

                if($JumlahDataDetail == $JumlahBerhasilQ9){
                    ob_start();
                    include "View_Bank.php";
                    
                    $html = ob_get_contents();
                            ob_end_clean();
                                
                    $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                Transaksi Bank No '.$IdTrCashBankHd_FormApproveBank.' berhasil diapprove.',
                                    'html' => $html
                                );
                }
                else {
                    $gagal_q9 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_gl_dt
                                                        WHERE
                                                            IdGlHd = '".$IdGlHd."' AND
                                                            IdProject= '".$IdProject_FormApproveBank."'                    
                                                    ");
                    $gagal_q8 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            IdGlHd = '".$IdGlHd."' AND
                                                            TglGlHd = '".$TglCashBankAsli_FormApproveBank."' AND
                                                            NoRef = '".$IdTrCashBankHd_FormApproveBank."' AND
                                                            AutoJurnal = 'y' AND
                                                            KetGlHd = '".$KetHd_FormApproveBank."' AND
                                                            StatusGlHd = 'c' AND
                                                            LastUpdateBy = '".$UserId."' 
                                                        ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                    );                                                    
                }
        }
        else {
            $gagal_q8 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_gl_hd
                                                    WHERE
                                                        IdGlHd = '".$IdGlHd."' AND
                                                        TglGlHd = '".$TglCashBankAsli_FormApproveBank."' AND
                                                        NoRef = '".$IdTrCashBankHd_FormApproveBank."' AND
                                                        AutoJurnal = 'y' AND
                                                        KetGlHd = '".$KetHd_FormApproveBank."' AND
                                                        StatusGlHd = 'c' AND
                                                        LastUpdateBy = '".$UserId."' 
                                             ");
            $gagal_q10 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_gl_dt
                                                    WHERE
                                                        IdGlHd = '".$IdGlHd."' AND
                                                        IdProject= '".$IdProject_FormApproveBank."'                    
                                                ");
             $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
            );
        }



    


?>