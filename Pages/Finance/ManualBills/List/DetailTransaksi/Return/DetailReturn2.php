<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//mengambil session login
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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/NotifTelegramVuk.php');

$NilaiValidasi2 = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi2']));
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['IdMvb']));

if ($NilaiValidasi2 == 1) {

    //echo 'NilaiValidasi2 = ' . $NilaiValidasi2 . '<br>';
    //echo 'IdMvb = ' . $IdMvb . '<br>';

    $IdMvbDtRetur = $_POST['IdMvbDtRetur']; // array
    $NilaiDppRetur = $_POST['NilaiDppRetur']; // array

    echo "<table class='table table-sm table-hover' style='width:100%'>";
    echo "<thead class='bg-primary'>
                <tr>
                    <th class='col-sm-auto'>ID Retur</th>
                    <th class='col-sm-auto'>Desc</th>
                    <th class='col-sm-auto'>Account</th>
                    <th class='text-right col-sm-2'>Return</th>
                    <th class='text-right col-sm-2'>Dpp Lain</th>
                    <th class='text-right col-sm-2'>PPN</th>
                    <th class='text-right col-sm-2'>PPH</th>
                </tr>
            </thead>
            <tbody>
    ";

    $Gt_DppRetur = 0;
    $Gt_NilaiPpnRetur = 0;
    $Gt_NilaiPphRetur = 0;
    $Gt_DppLainRetur = 0;

    $JumlahDataKirim = count($IdMvbDtRetur);


    for ($i = 0; $i < count($IdMvbDtRetur); $i++) {

        $IdReturDt = mysqli_real_escape_string($koneksi, $IdMvbDtRetur[$i]);
        $DppReturDt = mysqli_real_escape_string($koneksi, $NilaiDppRetur[$i]);



        if ($DppReturDt > 0) {
            $tax_map = [];
            $q02 = mysqli_query($koneksi, "SELECT
                                                ms_tax.IdTax,
                                                ms_tax.NmTax,
                                                ms_tax.KetTax,
                                                ms_tax.NilaiTax,
                                                ms_tax.KoefDpp
                                            FROM
                                                ms_tax
                                        ");
            while ($data_q02 = mysqli_fetch_assoc($q02)) {
                $IdTax = $data_q02['IdTax'];
                $NmTax = $data_q02['NmTax'];
                $KetTax  = $data_q02['KetTax'];
                $NilaiTax = $data_q02['KetTax'];

                $tax_map[$IdTax] = [
                    'KetTax' => $data_q02['KetTax'],
                    'NilaiTax' => $data_q02['NilaiTax'],
                    'KoefDpp' => $data_q02['KoefDpp']
                ];
            }

            $q200 = mysqli_query($koneksi, "SELECT
                                                tr_manualbill_dt.NmDetailMvb AS NmDetailMvb_val2,
                                                tr_manualbill_dt.KdCoaDetail AS KdCoaDetail_val2,
                                                mscoa4_detail.NmCoaDetail AS NmCoaDetail_val2,
                                                tr_manualbill_dt.IdPpn,
                                                tr_manualbill_dt.IdPph,
                                                tr_manualbill_dt.KdMsCoaProjectDt AS KdCoaRap_val2
                                            FROM
                                                tr_manualbill_dt
                                                JOIN mscoa4_detail ON tr_manualbill_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail
                                            WHERE
                                                tr_manualbill_dt.IdMvbDt = '$IdReturDt'
            
        
                                            ");
            $data_q200 = mysqli_fetch_assoc($q200);
            $NmDetailMvb_val2 = $data_q200['NmDetailMvb_val2'];
            $KdCoaDetail_val2 = $data_q200['KdCoaDetail_val2'];
            $NmCoaDetail_val2 = $data_q200['NmCoaDetail_val2'];

            $IdPpn = $data_q200['IdPpn'];
            $NmPpn = isset($tax_map[$IdPpn]) ? $tax_map[$IdPpn]['KetTax'] : '-';

            $IdPph = $data_q200['IdPph'];
            $NmPph = isset($tax_map[$IdPph]) ? $tax_map[$IdPph]['KetTax'] : '-';

            $PersenPpn = isset($tax_map[$IdPpn]) ? $tax_map[$IdPpn]['NilaiTax'] : 0;
            $PersenPPh = isset($tax_map[$IdPph]) ? $tax_map[$IdPph]['NilaiTax'] : 0;

            $DppReturDt1 = trim(preg_replace("/[^0-9,]/", "", $DppReturDt), ".,");
            $DppReturPakai = trim(preg_replace("/[,]/", ".", $DppReturDt1), ".,"); //harga koma


            $NilaiPpnDt = (($DppReturPakai * $PersenPpn) / 100);
            $NilaiPphDt = 0 - (($DppReturPakai * $PersenPPh) / 100);

            $SubtotalRetur = $DppReturPakai + $NilaiPpnDt + $NilaiPphDt;

            $Gt_DppRetur = ($Gt_DppRetur + $DppReturPakai);
            $Gt_NilaiPpnRetur = ($Gt_NilaiPpnRetur + $NilaiPpnDt);
            $Gt_NilaiPphRetur = ($Gt_NilaiPphRetur + $NilaiPphDt);

            $KdCoaRap_val2 = $data_q200['KdCoaRap_val2'];

            $KoefPpn = isset($tax_map[$IdPpn]) ? $tax_map[$IdPpn]['KoefDpp'] : 0;
            $KoefPph = isset($tax_map[$IdPph]) ? $tax_map[$IdPph]['KoefDpp'] : 0;

            $DppLainReturDt = $DppReturPakai * $KoefPpn;
            $Gt_DppLainRetur = ($Gt_DppLainRetur + $DppLainReturDt);



            echo "
                <tr>
                    <td>$IdReturDt</td>
                    <td>$NmDetailMvb_val2</td>
                    <td>$KdCoaDetail_val2 - $NmCoaDetail_val2</td>
                    <td class='text-right'>$DppReturDt</td>
                    <td class='text-right'>" . number_format($DppLainReturDt, 2, ',', '.') . "</td>
                    <td class='text-right'>
                        " . number_format($NilaiPpnDt, 2, ',', '.') . " <br>
                        <quote class='text-muted'>$NmPpn</quote>
                    </td>
                    <td class='text-right'>
                        " . number_format($NilaiPphDt, 2, ',', '.') . " <br>
                        <quote class='text-muted'>$NmPph</quote>
                    </td>
                </tr>
            ";

            echo "
                    <input type='number' id = 'IdReturDtKirim-$i' value='$IdReturDt' hidden readonly>
                    <input type='number' id = 'KdCoaDetailKirim-$i' value='$KdCoaDetail_val2' hidden readonly>
                    <input type='text' id = 'NmDetailMvbKirim-$i' value='$NmDetailMvb_val2' hidden readonly>
                    <input type='text' id = 'DppReturDtKirim-$i' value='$DppReturPakai' hidden readonly>
                    <input type='text' id = 'IdPpnKirim-$i' value='$IdPpn' hidden readonly>
                    <input type='text' id = 'IdPphKirim-$i' value='$IdPph' hidden readonly>
                    <input type='text' id = 'NilaiPpnKirim-$i' value='$NilaiPpnDt' hidden readonly>
                    <input type='text' id = 'NilaiPphKirim-$i' value='$NilaiPphDt' hidden readonly>
                    <input type='text' id = 'SubtotalReturKirim-$i' value='$SubtotalRetur' hidden readonly>
                    <input type='text' id = 'KdMsCoaProjectDtKirim-$i' value='$KdCoaRap_val2' hidden readonly>
                    <input type='text' id = 'DppLainReturDtKirim-$i' value='$DppLainReturDt' hidden readonly>
                ";
        }
    }

    $Gt_DppRetur_round = round($Gt_DppRetur);
    $Gt_NilaiPpnRetur_round = round($Gt_NilaiPpnRetur);
    $Gt_NilaiPphRetur_round = round($Gt_NilaiPphRetur);
    $Gt_DppLainRetur_round = round($Gt_DppLainRetur);


    $Gt_Refund = $Gt_DppRetur_round +  $Gt_NilaiPpnRetur_round + $Gt_NilaiPphRetur_round;

    echo "
            <input type='number' id = 'JumlahDataKirim' value='$JumlahDataKirim' hidden readonly>
            <input type='number' id = 'DppReturKirim' value='$Gt_DppRetur_round' hidden readonly>
            <input type='number' id = 'NilaiPpnReturKirim' value='$Gt_NilaiPpnRetur_round' hidden readonly>
            <input type='number' id = 'NilaiPphReturKirim' value='$Gt_NilaiPphRetur_round' hidden readonly>
            <input type='number' id = 'DppLainReturKirim' value='$Gt_DppLainRetur_round' hidden readonly>
            <input type='number' id = 'TotalRefundKirim' value='$Gt_Refund' hidden readonly>
        ";


    echo "  </tbody>
            <tfoot>
                <tr>
                    <th colspan='3'>TOTAL</th>
                    <th class='text-right'>" . number_format($Gt_DppRetur_round, 2, ',', '.') . "</th>
                    <th class='text-right'>" . number_format($Gt_DppLainRetur_round, 2, ',', '.') . "</th>
                    <th class='text-right'>" . number_format($Gt_NilaiPpnRetur_round, 2, ',', '.') . "</th>
                    <th class='text-right'>" . number_format($Gt_NilaiPphRetur_round, 2, ',', '.') . "</th>
                </tr>
                <tr class='bg-secondary'>
                    <th colspan='6'>TOTAL REFUND</th>
                    <th class='text-right'>" . number_format($Gt_Refund, 2, ',', '.') . "</th>
                </tr>
            </tfoot>  
    </table>
    ";
?>

    

    <?php
}
