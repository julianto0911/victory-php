<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/NotifTelegramVuk.php');


header('Content-Type: application/json'); // Memberitahu browser bahwa kita akan mengirimkan response dalam format JSON

// Membaca input JSON dari body request
$inputData = file_get_contents('php://input');

// Mengurai JSON menjadi array PHP
$data = json_decode($inputData, true);

// Periksa apakah penguraian JSON berhasil
if ($data === null) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
    exit;
}


// Ambil data tax dan project
$dataTax = $data['dataTax']; // Data Pph yang tercentang
$dataProject = $data['dataProject']; // Data Project yang tercentang


// Proses dataTax
$IdPphArray = []; // Array kosong untuk menampung data
$TotalCheck = 0;
foreach ($dataTax as $tax) {
    $IdPph = $tax['a_IdPph'];
    $NilaiNext1 = $tax['a_NilaiNext1'];
    $TotalCheck = $TotalCheck + $NilaiNext1;
    $TaxPeriode = $tax['a_TaxPeriode'];

    // Masukkan IdProject ke dalam array $contoh
    $IdPphArray[] = $IdPph;
}


// Proses dataProject
$IdProjectArray = [];
foreach ($dataProject as $project) {
    $IdProject = $project['a_IdProject'];

    $IdProjectArray[] = $IdProject;
}


//print_r($IdPphArray) . '<br>';
//print_r($IdProjectArray) . '<br>';

//Pecah
$IdPhpString = implode(",", $IdPphArray);
$IdProjectString = implode(",", $IdProjectArray);

/*
echo 'NilaiNext1 = ' . $NilaiNext1 . '<br>';
echo 'TotalCheck = ' . $TotalCheck . '<br>';
echo 'TaxPeriode = ' . $TaxPeriode . '<br>';
echo 'IdPhpString = ' . $IdPhpString . '<br>';
echo 'IdProjectString = ' . $IdProjectString . '<br>';
*/

if ($TotalCheck > 0) {
    if ($TaxPeriode != '') {
        echo '<div class="card">';
        echo '<div class="card-body">';
        echo '<table class="table table-sm table-hover" style="width: 100%;">';
        echo '<thead>';
        echo '<tr>';
        echo '<th>No</th>';
        echo '<th>Id</th>';
        echo '<th>Vendor</th>';
        echo '<th>Tax Doc</th>';
        echo '<th>Tax Id</th>';
        echo '<th>Operating Unit</th>';
        echo '<th>Commercial Inv</th>';
        echo '<th>Commercial Inv Date</th>';
        echo '<th>Reference</th>';
        echo '<th>Tax Description</th>';
        echo '<th class="text-right">Dpp</th>';
        echo '<th class="text-right">Amount</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        //switch next 1 dicheck
        $No = 1;
        $Gt_NilaiDpp = 0;
        $Gt_NilaiPph = 0;


        $q1 = mysqli_query($koneksi, "SELECT 
                                                tr_tax_hd.IdTaxHd,
                                                ms_tax.KetTax,
                                                tr_tax_hd.NoDoc AS ComInvNo,
                                                tr_tax_hd.TglFaktur,
                                                tr_tax_hd.NoReferensi,
                                                tr_finance_invtagihan.IdSupplier,
                                                tr_tax_hd.Dpp,
                                                tr_tax_hd.Amount,
                                                tr_finance_invtagihan.IdProject,
                                                tr_project.NmProject
                                            FROM
                                                tr_tax_hd
                                                JOIN ms_tax ON tr_tax_hd.IdTax = ms_tax.IdTax
                                                JOIN tr_finance_invtagihan ON tr_tax_hd.NoDoc = tr_finance_invtagihan.InvNo
                                                JOIN tr_project ON tr_finance_invtagihan.IdProject = tr_project.IdProject
                                            WHERE
                                                tr_tax_hd.IdTax = ms_tax.IdTax AND
                                                tr_tax_hd.TglFaktur LIKE '$FilterMasa%' AND
                                                tr_tax_hd.NoDoc = tr_finance_invtagihan.InvNo AND
                                                tr_tax_hd.NoReferensi = tr_finance_invtagihan.IdTransaksi AND
                                                tr_tax_hd.StatusTaxHd = 'a' AND
                                                tr_tax_hd.IdTax in ($IdPhpString) AND
                                                tr_finance_invtagihan.IdProject in($IdProjectString)
                                            GROUP BY
                                                tr_tax_hd.IdTaxHd
                                        ");

        //$processedData = []; // ==> kalo di aktifkan ini
        while ($data_q1 = mysqli_fetch_assoc($q1)) {

            $IdTaxHd = $data_q1['IdTaxHd'];

            //Cek apakah IdTaxHd sudah pernah diproses
            if (isset($processedData[$IdTaxHd])) {
                continue; // Skip data yang sudah ada
            }

            //Simpan IdTaxHd ke dalam array
            $processedData[$IdTaxHd] = true;

            $KetTax = $data_q1['KetTax'];
            $ComInvNo  = $data_q1['ComInvNo'];
            $TglFaktur = $data_q1['TglFaktur'];
            $NoReferensi = $data_q1['NoReferensi'];
            $IdSupplier  = $data_q1['IdSupplier'];
            $Dpp  = $data_q1['Dpp'];
            $NilaiPajak = (0 - $data_q1['Amount']);

            $IdProjectTampil = $data_q1['IdProject'];
            $NmProjectTampil = $data_q1['NmProject'];

            if (is_numeric($IdSupplier)) {
                //ambil dari table suplier
                $TaxDoc = 'NPWP';
                $q2 = mysqli_query($koneksi, "SELECT
                                                        ms_supplier.NmSupplier,
                                                        ms_supplier.Npwp AS TaxId
                                                    FROM
                                                        ms_supplier
                                                    WHERE
                                                        ms_supplier.IdSupplier  = '$IdSupplier'
                                                    ");
            } else {
                //ambil dari table mandor
                $TaxDoc = 'NIK';
                $q2 = mysqli_query($koneksi, "SELECT
                                                            ms_mandor.NmMandor AS NmSupplier,
                                                            ms_mandor.NoIdPengenal  AS TaxId
                                                        FROM
                                                            ms_mandor
                                                        WHERE
                                                            ms_mandor.IdMandor  = '$IdSupplier'
                                                        ");
            }

            $data_q2 = mysqli_fetch_assoc($q2);
            $NmSupplier = $data_q2['NmSupplier'];
            $TaxId = $data_q2['TaxId'];

            $Gt_NilaiDpp = $Gt_NilaiDpp + $Dpp;
            $Gt_NilaiPph = $Gt_NilaiPph + $NilaiPajak;

            echo '<tr>';
            echo '<td>' . $No . '</td>';
            echo '<td>' . $IdTaxHd . '</td>';
            echo '<td>' . $NmSupplier . '</td>';
            echo '<td>' . $TaxDoc . '</td>';
            echo '<td>' . $TaxId . '</td>';
            echo '<td>' . $IdProjectTampil . ' - ' . $NmProjectTampil . '</td>';
            echo '<td>' . $ComInvNo . '</td>';
            echo '<td>' . DateToIndo($TglFaktur) . '</td>';
            echo '<td>' . $NoReferensi . '</td>';
            echo '<td>' . $KetTax . '</td>';
            echo '<td class="text-right">' . number_format($Dpp, 2, ',', '.') . '</td>';
            echo '<td class="text-right">' . number_format($NilaiPajak, 2, ',', '.') . '</td>';
            echo '</tr>';

            echo '<input type="number" id="IdTaxHd-' . $No . '" name="IdTaxHd-' . $No . '" value="' . $IdTaxHd . '"  hidden readonly>';

            $No++;
        }


        echo '</tbody>';

        echo '<tfoot>';
        echo '<tr>';
        echo '<th colspan="10">TOTAL</th>';
        echo '<th class="text-right">' . number_format($Gt_NilaiDpp, 2, ',', '.') . '</th>';
        echo '<th class="text-right">' . number_format($Gt_NilaiPph, 2, ',', '.') . '</th>';
        echo '</tr>';
        echo '</tfoot>';

        echo '</table>';

        echo '<br>';
        echo '<div class="row">';
        echo '<div class="col-sm text-right">';

        if ($No > 1) {
            echo '<input type="submit" name="Save_AddNew" value="Save" class="btn btn-success btn-xs col-sm-2 form-group" onclick="return confirm(`Apakah anda yakin akan Save data ini ?`);" />';
        }

        echo '</div>';
        echo '</div>';

        echo '</div>';
        echo '</div>';
        //END OF TABLE

        echo '<input type="number" id="JumlahData" name="JumlahData" value="' . ($No - 1) . '" hidden readonly>';
        echo '<input type="text" id="TaxPeriode" name="TaxPeriode" value="' . $TaxPeriode . '" hidden readonly>';
        echo '<input type="text" id="Gt_NilaiDpp" name="Gt_NilaiDpp" value="' . $Gt_NilaiDpp . '" hidden readonly>';
        echo '<input type="text" id="Gt_NilaiPph" name="Gt_NilaiPph" value="' . $Gt_NilaiPph . '" hidden readonly>';
    } else {
        //text periode belum diisi
        echo 'Tax periode belum diisi !';
    }
} else {
    echo 'check salah satu';
}
