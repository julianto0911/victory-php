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
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');


date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProject_FromAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FromAddDetail']));
$IdPrelim1_FromAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelim1_FromAddDetail']));
$TglDoc_FromAddDetail  = mysqli_real_escape_string($koneksi, trim($_POST['TglDoc_FromAddDetail']));
$IdPrelimTgl_FromAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimTgl_FromAddDetail']));

//content
$IdPrelimReqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd'])); //IdBarang
$KetPrelimReq = mysqli_real_escape_string($koneksi, trim($_POST['KetPrelimReq']));

//price
//$NilaiDpp_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['NilaiDpp']));
//$NilaiDpp = preg_replace('/\D/', '', $NilaiDpp_Kotor); //dpp satuan
//$NilaiDpp = trim(preg_replace("/[,]/", ".", $NilaiDpp_Kotor), ".,");

$NilaiDpp_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['NilaiDpp']));
$NilaiDpp_Kotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiDpp_Kotor), ".,");
$NilaiDpp = trim(preg_replace("/[,]/", ".", $NilaiDpp_Kotor1), ".,"); //harga koma


//qty
$Qty_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['Qty']));
$Qty_Kotor1 = trim(preg_replace("/[^0-9,]/", "", $Qty_Kotor), ".,");
$Qty = trim(preg_replace("/[,]/", ".", $Qty_Kotor1), ".,"); //harga koma

//PPN
$IdPpn_cek = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn']));
$PecahPpn = explode(",", $IdPpn_cek);
$IdPpn = $PecahPpn[0];
$PersenPpn = $PecahPpn[1];


//pph
$IdPph_cek = mysqli_real_escape_string($koneksi, trim($_POST['IdPph']));
$PecahPph = explode(",", $IdPph_cek);
$IdPph = $PecahPph[0];
$PersenPph = $PecahPph[1];

$qPph = mysqli_query($koneksi, "SELECT
                                    PotPut AS PotPutPph
                                FROM
                                    ms_tax
                                WHERE
                                    ms_tax.IdTax = '" . $IdPph_cek . "'
                            ");
$data_qPph = mysqli_fetch_array($qPph);
$PotPutPph = $data_qPph['PotPutPph'];

//Perhitung
$SubtotalDpp = $Qty * $NilaiDpp;
$JumlahPpn =  ($SubtotalDpp * $PersenPpn) / 100;
if ($PotPutPph == 'potong') {
    $JumlahPph = 0 - (($SubtotalDpp * $PersenPph) / 100);
} else if ($PotPutPph == 'pungut') {
    $JumlahPph = (($SubtotalDpp * $PersenPph) / 100);
}
$JumlahBayar = $SubtotalDpp + $JumlahPpn + $JumlahPph;

//foto
$FotoNama = $_FILES['file']['name'];

if ($IdProject_FromAddDetail != '' and $IdPrelim1_FromAddDetail != '' and $IdPrelimReqHd != '' and $IdPrelimReqHd != 'null' and $TglDoc_FromAddDetail != '' and $IdPrelimTgl_FromAddDetail != '' and $NilaiDpp > 0  and $Qty > 0) {
    //cek status tr_prelim status masih == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_dpo_1.StatusDpo1
                                    FROM
                                        tr_dpo_1
                                    WHERE
                                        tr_dpo_1.IdDpo1  = '" . $IdPrelimTgl_FromAddDetail . "'
                                    ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTrPrelim = $data_q1['StatusDpo1'];

    //echo 'StatusTrPrelim = ' . $StatusTrPrelim . '<br>';
    //echo 'IdPrelimTgl_FromAddDetail = ' . $IdPrelimTgl_FromAddDetail . '<br>';

    if ($StatusTrPrelim == 'a') {
        //cek status tr_dpo_2 == a
        $q3 = mysqli_query($koneksi, "SELECT
                                            StatusDpo2
                                        FROM
                                            tr_dpo_2
                                        WHERE
                                            IdDpo2 = '" . $IdPrelim1_FromAddDetail . "'
                                    ");

        $data_q3 = mysqli_fetch_assoc($q3);
        $StatusPrelim1 = $data_q3['StatusDpo2'];

        if ($StatusPrelim1 == 'a') {
            //componen pajak harus sama
            $q8 = mysqli_query($koneksi, "SELECT
                                                IdPpn AS IdPpnCekDba,
                                                IdPph AS IdPphCekDba
                                            FROM
                                                tr_dpo_3
                                            WHERE
                                                tr_dpo_3.IdDpo2 = '$IdPrelim1_FromAddDetail'
                                        ");
            $data_q8 = mysqli_fetch_assoc($q8);
            $IdPpnCekDba = $data_q8['IdPpnCekDba'];
            $IdPphCekDba = $data_q8['IdPphCekDba'];

            if ($IdPpnCekDba == '') {
                $IdPpnCekDba = $IdPpn;
            }
            if ($IdPphCekDba == '') {
                $IdPphCekDba = $IdPph;
            }


            if (($IdPpnCekDba == $IdPpn and $IdPphCekDba == $IdPph)) {


                //cek apa sudah ada item yang sama
                $q4 = mysqli_query($koneksi, "SELECT
                                                IdDpo3
                                            FROM
                                                tr_dpo_3
                                            WHERE
                                                IdBarang = '$IdPrelimReqHd' AND
                                                IdDpo2 = '$IdPrelim1_FromAddDetail' AND
                                                IdProject = '$IdProject_FromAddDetail'
                                        ");
                $ada_q4 = mysqli_num_rows($q4);

                if ($ada_q4 == 0) {
                    //check budget
                    //cek apa project pakai budget
                    $q7 = mysqli_query($koneksi, "SELECT
                                                    PakaiRap
                                                FROM
                                                    tr_project_setting
                                                WHERE
                                                    IdProject = '" . $IdProject_FromAddDetail . "' 
                                                ");
                    $data_q7 = mysqli_fetch_assoc($q7);
                    $PakaiRap = $data_q7['PakaiRap'];



                    if ($PakaiRap == 'y') {
                        //mengambil coa barang
                        $q11 = mysqli_query($koneksi, "SELECT
                                                            ms_inventory_barang.KdMsCoaProjectDt AS CoaBudgetBiaya
                                                        FROM
                                                            ms_inventory_barang
                                                        WHERE
                                                            ms_inventory_barang.IdBarang = '" . $IdPrelimReqHd . "' AND
                                                            ms_inventory_barang.StatusBarang = 'y' 
                                                        ");

                        $data_q11 = mysqli_fetch_assoc($q11);
                        $CoaBudgetBiaya = $data_q11['CoaBudgetBiaya'];

                        //echo '$CoaBudgetBiaya = '.$CoaBudgetBiaya.'<br>';

                        //mengambil budget rap
                        $q22 = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_project_rap_dt.SubtotalRapDetail) as TotalRap
                                                        FROM
                                                            tr_project_rap_dt,
                                                            tr_project_rap_hd
                                                        WHERE
                                                            tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd AND
                                                            tr_project_rap_hd.IdProject = '" . $IdProject_FromAddDetail . "' AND
                                                            tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                            tr_project_rap_dt.KdMsCoaProjectDt = '" . $CoaBudgetBiaya . "'
                                                        ");
                        $data_q22 = mysqli_fetch_array($q22);
                        $TotalRap_Dba = $data_q22['TotalRap'];
                        
                        //echo '$TotalRap_Dba = '.$TotalRap_Dba.'<br>';

                        if ($TotalRap_Dba == '') {
                            $TotalRap = 0;
                        } else {
                            $TotalRap = $TotalRap_Dba;
                        }
                        
                        //echo '$TotalRap = '.$TotalRap.'<br>';

                        //mengambil budget yang sudah terpakai di material
                        $q3_PoDt = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_po_dt.Subtotal) AS TotalBudgetTerpakai_Po
                                                        FROM
                                                            tr_po_dt,
                                                            ms_inventory_barang,
                                                            tr_po_hd
                                                        WHERE
                                                            tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                            ms_inventory_barang.KdMsCoaProjectDt = '$CoaBudgetBiaya' AND
                                                            tr_po_hd.IdPoHd = tr_po_dt.IdPoHd AND
                                                            tr_po_hd.IdProject = '$IdProject_FromAddDetail' AND
                                                            tr_po_hd.StatusPoHd not in ('r','y')
                                                    ");
                        $data_q3PoDt = mysqli_fetch_assoc($q3_PoDt);
                        $TotalBudgetTerpakai_Po = $data_q3PoDt['TotalBudgetTerpakai_Po'];

                        $q3_Dpo = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_dpo_3.SubtotalDpp) AS TotalBudgetTerpakai_Dpo
                                                        FROM
                                                            tr_dpo_3,
                                                            ms_inventory_barang
                                                        WHERE
                                                            tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang AND
                                                            ms_inventory_barang.KdMsCoaProjectDt = '$CoaBudgetBiaya' AND
                                                            tr_dpo_3.IdProject = '$IdProject_FromAddDetail'
                                                    ");
                        $data_q3_Dpo = mysqli_fetch_assoc($q3_Dpo);
                        $TotalBudgetTerpakai_Dpo = $data_q3_Dpo['TotalBudgetTerpakai_Dpo'];
                        
                        //echo '$TotalRap_Dba = '.$TotalRap_Dba.'<br>';
                        //echo '$TotalBudgetTerpakai_Po = '.$TotalBudgetTerpakai_Po.'<br>';
                        //echo '$TotalBudgetTerpakai_Dpo = '.$TotalBudgetTerpakai_Dpo.'<br>';


                        $TotalBudgetTerpakai_cek = $TotalBudgetTerpakai_Po +  $TotalBudgetTerpakai_Dpo;

                        //echo 'TotalBudgetTerpakai_cek = ' . $TotalBudgetTerpakai_cek . '<br>';
                        //echo 'TotalBudgetTerpakai_Po = ' . $TotalBudgetTerpakai_Po . '<br>';
                        //echo 'TotalBudgetTerpakai_Dpo = ' . $TotalBudgetTerpakai_Dpo . '<br>';

                        if ($TotalBudgetTerpakai_cek == '') {
                            $TotalBudgetTerpakai = 0;
                        } else {
                            $TotalBudgetTerpakai = $TotalBudgetTerpakai_cek;
                        }

                        $LimitBudget = $TotalRap - $TotalBudgetTerpakai;
                        $SelisihPemakaian = $LimitBudget - $SubtotalDpp;

                        if ($SelisihPemakaian >= 0) {
                            $ValidasiRap = 'Pass';
                        } else {
                            $ValidasiRap = 'Fail';
                        }
                    } else {
                        $ValidasiRap = 'Pass';
                    }
                    
                    

                    if ($ValidasiRap == 'Pass') {
                        if ($FotoNama != '' and $FotoNama != 'undefined') {
                            //upload foto
                            //MEMBUAT FOLDER
                            if ((file_exists("../../../../../../../../UploadFile/Project/Material/Dpo/FotoBarang/$IdProject_FromAddDetail")) && (is_dir("../../../../../../../../UploadFile/Project/Material/Dpo/FotoBarang/$IdProject_FromAddDetail"))) {
                                //folder sudah ada
                                $BuatFolder = true;
                            } else {
                                $BuatFolder = mkdir("../../../../../../../../UploadFile/Project/Material/Dpo/FotoBarang/$IdProject_FromAddDetail", 0777, true);
                            }

                            $uploadPath = "../../../../../../../../UploadFile/Project/Material/Dpo/FotoBarang/$IdProject_FromAddDetail/";
                            $RandomDate_doc = date('dmYHis');

                            // File info 
                            $fileName_1 = basename($_FILES["file"]["name"]);
                            $fileName = $RandomDate_doc . '-' . $fileName_1;
                            $imageUploadPath = $uploadPath . $fileName;
                            $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

                            // Image temp source 
                            $imageTemp = $_FILES["file"]["tmp_name"];

                            // Tipe format yang diperbolehkan 
                            $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'JPG', 'PNG', 'JPEG', 'GIF');
                            if (in_array($fileType, $allowTypes)) {

                                // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
                                $compressedImage = compressImage($imageTemp, $imageUploadPath, 25);

                                if ($compressedImage) {
                                    $lanjut = 'Lanjut';
                                } else {
                                    $FileHapus = $uploadPath . $fileName;
                                    unlink($FileHapus);

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
                                    );
                                }
                            } else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maaf, hanya JPG, JPEG, PNG, & GIF yang diperbolehkan. !',
                                );
                            }
                        } else {
                            $lanjut = 'Lanjut';
                        }

                        if ($lanjut == 'Lanjut') {
                            //insert tr_prelim_request_dt 
                            $q2 = mysqli_query($koneksi, "INSERT INTO tr_dpo_3
                                                            (IdDpo2, IdProject, IdBarang, KdMsCoaProjectHd, Totalkeluar,  KetDpo3, StatusDpo3, LastUpdateBy, LastUpdateDate, NilaiDpp, Qty, SubtotalDpp, NilaiPpn, NilaiPph, IdPpn, IdPph, FotoBarang)
                                                            VALUES
                                                            ('" . $IdPrelim1_FromAddDetail . "', '" . $IdProject_FromAddDetail . "', '" . $IdPrelimReqHd . "', 2, '" . $JumlahBayar . "', '" . $KetPrelimReq . "', 'a', '" . $UserId . "', now(), '" . $NilaiDpp . "', '" . $Qty . "', '" . $SubtotalDpp . "', '" . $JumlahPpn . "', '" . $JumlahPph . "', '" . $IdPpn . "', '" . $IdPph . "', '" . $fileName . "')
                                                        ");

                            if ($q2) {
                                echo 'true';
                            } else {
                                //gagal q2
                                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_dpo_3
                                                                    WHERE
                                                                        IdDpo2 = '" . $IdPrelim1_FromAddDetail . "' AND
                                                                        IdProject = '" . $IdProject_FromAddDetail . "' AND
                                                                        IdBarang = '" . $IdPrelimReqHd . "' AND
                                                                        KdMsCoaProjectHd = '2' AND
                                                                        Totalkeluar = '" . $JumlahBayar . "' AND
                                                                        KetDpo3 = '" . $KetPrelimReq . "' AND
                                                                        StatusDpo3 = 'a' AND
                                                                        LastUpdateBy = '" . $UserId . "' AND
                                                                        NilaiDpp = '" . $NilaiDpp . "' AND
                                                                        IdPpn = '" . $IdPpn . "' AND
                                                                        IdPph = '" . $IdPph . "' AND
                                                                        NilaiPpn = '" . $JumlahPpn . "' AND
                                                                        NilaiPph = '" . $JumlahPph . "'
                                                                    ");


                                echo 'false';
                            }
                        } else {
                            echo 'false';
                        }
                    } else {
                        echo 'StatusRapFail';
                    }
                } else {
                    echo 'AdaBarangDouble';
                }
            } else {
                echo 'PajakBeda';
            }
        } else {
            echo 'StatusFotoBerubah';
        }
    } else {
        echo 'StatusBerubah';
    }
} else {
    echo 'kosong';
}
