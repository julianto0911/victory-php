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






    if($TypeTransaksi_FormApproveBank == 'SPA'){
        include 'SPA/Autojurnal_Spa.php';
    }

?>