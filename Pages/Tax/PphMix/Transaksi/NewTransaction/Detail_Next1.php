<?php
ini_set('session.cookie_lifetime', 0);
session_start();

// Setup awal
include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');

header('Content-Type: application/json');

date_default_timezone_set('Asia/Jakarta');


$inputData = file_get_contents('php://input');
$data = json_decode($inputData, true);

if ($data === null) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
    exit;
}

$dataTax = $data['dataTax'];
$dataProject = $data['dataProject'];

$IdPphArray = [];
$TotalCheck = 0;
foreach ($dataTax as $tax) {
    $IdPphArray[] = $tax['a_IdPph'];
    $TotalCheck += $tax['a_NilaiNext1'];
    $TaxPeriode = $tax['a_TaxPeriode'];
}

$IdProjectArray = array_column($dataProject, 'a_IdProject');

$IdPhpString = implode(",", $IdPphArray);
$IdProjectString = implode(",", $IdProjectArray);

if ($TotalCheck <= 0) {
    echo 'check salah satu';
    exit;
}

if (empty($TaxPeriode)) {
    echo 'Tax periode belum diisi !';
    exit;
}

/*
list($Bulan, $Tahun) = explode('-', $TaxPeriode);
$StartDate = "$Tahun-$Bulan-01";
$EndDate = "$Tahun-$Bulan-31";
*/
list($bulan, $tahun) = explode('-', $TaxPeriode);

// Buat tanggal awal bulan
$StartDate = date('Y-m-d', strtotime("first day of $tahun-$bulan"));

// Buat tanggal akhir bulan
$EndDate = date('Y-m-d', strtotime("last day of $tahun-$bulan"));

/*
echo '$TaxPeriode = '.$TaxPeriode.'<br>';
echo '$StartDate = '.$StartDate.'<br>';
echo '$EndDate = '.$EndDate.'<br>';
*/

// Query tunggal
$query = "
            SELECT 
                a.IdTaxHd,
                a.NoDoc AS ComInvNo,
                a.TglFaktur,
                a.NoReferensi,
                a.Dpp,
                -a.Amount AS NilaiPajak,
                b.StatusFinInvTag,
                c.KetTax,
                b.IdSupplier,
                b.IdProject,
                d.NmProject,
                b.IdFinInvTag,
                IFNULL(e.NmSupplier, f.NmMandor) AS NmSupplier,
                IFNULL(e.Npwp, f.NoIdPengenal) AS TaxId,
                IF(e.NmSupplier IS NOT NULL, 'NPWP', 'NIK') AS TaxDoc
            FROM 
                tr_tax_hd a
                JOIN tr_finance_invtagihan b ON a.NoDoc = b.InvNo AND a.NoReferensi = b.IdTransaksi
                JOIN ms_tax c ON a.IdTax = c.IdTax
                JOIN tr_project d ON b.IdProject = d.IdProject
                LEFT JOIN ms_supplier e ON b.IdSupplier = e.IdSupplier AND b.IdSupplier REGEXP '^[0-9]+$'
                LEFT JOIN ms_mandor f ON b.IdSupplier = f.IdMandor AND NOT b.IdSupplier REGEXP '^[0-9]+$'
            WHERE 
                a.StatusTaxHd = 'a'
                AND a.IdTax IN ($IdPhpString)
                AND b.IdProject IN ($IdProjectString)
                AND b.StatusFinInvTag IN ('c','y')
                AND a.TglFaktur BETWEEN '$StartDate' AND '$EndDate'
            GROUP BY a.IdTaxHd
            ORDER BY a.IdTaxHd
            ";


$result = mysqli_query($koneksi, $query);

$No = 1;
$Gt_NilaiDpp = 0;
$Gt_NilaiPph = 0;

echo '<div class="card">';
echo '<div class="card-body">';
echo '<table class="table table-sm table-hover" style="width: 100%;">';
echo '<thead><tr>';
echo '<th>No</th><th>Id</th><th>Vendor</th><th>Tax Doc</th><th>Tax Id</th><th>Operating Unit</th>';
echo '<th>Commercial Inv</th><th>Commercial Inv Date</th><th>Reference</th><th>Tax Description</th>';
echo '<th class="text-right">Dpp</th><th class="text-right">Amount</th><th class="text-right">Select</th>';
echo '</tr></thead><tbody>';

while ($row = mysqli_fetch_assoc($result)) {

    //cek dibayar/velum
    $StatusFinInvTag = $row['StatusFinInvTag'];
    $IdFinInvTag = $row['IdFinInvTag'];
    
    
    
    if ($StatusFinInvTag == 'c') {
        $q100 = mysqli_query($koneksi, "SELECT
                                            tr_ncb_dt.IdNcbDt
                                        FROM
                                            tr_ncb_dt
                                            JOIN tr_ncb_payment ON tr_ncb_dt.IdNcbHd = tr_ncb_payment.IdNcbHd
                                        WHERE
                                            tr_ncb_dt.NoDetailTrans = '$IdFinInvTag' AND
                                            tr_ncb_payment.StatusNcbPayment = 'b'
                                    ");
        $ada_q100 = mysqli_num_rows($q100);

        if ($ada_q100 >= 1) {
            $CekPembayaran = true;
        } else {
            $CekPembayaran = false;
        }
    } else {
        $CekPembayaran = true;
    }
    
    
    /*
    echo '$StatusFinInvTag = '.$StatusFinInvTag.'<br>';
    echo '$IdFinInvTag = '.$IdFinInvTag.'<br>';
    echo 'IdTaxHd = '.$row['IdTaxHd'].'<br>';
    echo '$IdPhpString = '.$IdPhpString.'<br>';
    echo '$CekPembayaran = '.$CekPembayaran.'<br>';
    echo '<br>';
    */


    if ($CekPembayaran) {
        $Gt_NilaiDpp += $row['Dpp'];
        $Gt_NilaiPph += $row['NilaiPajak'];

        echo '<tr>';
        echo '<td>' . $No . '</td>';
        echo '<td>' . htmlspecialchars($row['IdTaxHd']) . '</td>';
        echo '<td>' . htmlspecialchars($row['NmSupplier']) . '</td>';
        echo '<td>' . $row['TaxDoc'] . '</td>';
        echo '<td>' . htmlspecialchars($row['TaxId']) . '</td>';
        echo '<td>' . $row['IdProject'] . ' - ' . htmlspecialchars($row['NmProject']) . '</td>';
        echo '<td>' . htmlspecialchars($row['ComInvNo']) . '</td>';
        echo '<td>' . DateToIndo($row['TglFaktur']) . '</td>';
        echo '<td>' . htmlspecialchars($row['NoReferensi']) . '</td>';
        echo '<td>' . htmlspecialchars($row['KetTax']) . '</td>';
        echo '<td class="text-right">' . number_format($row['Dpp'], 2, ',', '.') . '</td>';
        echo '<td class="text-right">' . number_format($row['NilaiPajak'], 2, ',', '.') . '</td>';
        echo '<td class="text-right"><input type="checkbox" id="IdTaxHd-' . $No . '" name="IdTaxHd-' . $No . '" value="' . $row['IdTaxHd'] . '" checked></td>';
        echo '</tr>';
        $No++;
    }
}

echo '</tbody><tfoot><tr>';
echo '<th colspan="10">TOTAL</th>';
echo '<th class="text-right">' . number_format($Gt_NilaiDpp, 2, ',', '.') . '</th>';
echo '<th class="text-right">' . number_format($Gt_NilaiPph, 2, ',', '.') . '</th>';
echo '<th></th>';
echo '</tr></tfoot></table>';

echo '<br><div class="row"><div class="col-sm text-right">';
if ($No > 1) {
    echo '<input type="submit" name="Save_AddNew" value="Save" class="btn btn-success btn-xs col-sm-2 form-group" onclick="return confirm(\'Apakah anda yakin akan Save data ini ?\');" />';
}
echo '</div></div>';
echo '</div></div>';
echo '<input type="number" id="JumlahData" name="JumlahData" value="' . ($No - 1) . '" hidden readonly>';
echo '<input type="text" id="TaxPeriode" name="TaxPeriode" value="' . $TaxPeriode . '" hidden readonly>';
echo '<input type="text" id="Gt_NilaiDpp" name="Gt_NilaiDpp" value="' . $Gt_NilaiDpp . '" hidden readonly>';
echo '<input type="text" id="Gt_NilaiPph" name="Gt_NilaiPph" value="' . $Gt_NilaiPph . '" hidden readonly>';
