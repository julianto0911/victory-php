<?php
session_start();
include('../../Connection/DbaConnection.php');

// ==== PROSES SIMPAN OWNERSHIP ====
if (isset($_POST['Save_Owner'])) {
    $IdStockcard_Owner = mysqli_real_escape_string($koneksi, trim($_POST['IdStockcard_Owner']));
    $IdOwner_Owner     = mysqli_real_escape_string($koneksi, trim($_POST['IdOwner_Owner']));

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);

    try {
        $q100 = mysqli_query($koneksi, "
            UPDATE rpt_stockcard
            SET IdOwner = '$IdOwner_Owner'
            WHERE IdStockcard = '$IdStockcard_Owner'
        ");

        if ($q100) {
            mysqli_commit($koneksi);
            $_SESSION['msg_success'] = "OWNERSHIP <br> Change IdStockcard = $IdStockcard_Owner to IdOwner = $IdOwner_Owner <br> Success!";
        } else {
            mysqli_rollback($koneksi);
            $_SESSION['msg_error'] = "Ownership failed to change!";
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $_SESSION['msg_error'] = "Error: " . $e->getMessage();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ==== PROSES SIMPAN BATCH ====
if (isset($_POST['Save_Batch'])) {
    $IdStockcard_Batch = mysqli_real_escape_string($koneksi, trim($_POST['IdStockcard_Batch']));
    $IdBatch_Batch     = mysqli_real_escape_string($koneksi, trim($_POST['IdBatch_Batch']));

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);

    try {
        // Cek apakah ID stockcard ada
        $q200 = mysqli_query($koneksi, "
            SELECT KeluarMasuk
            FROM rpt_stockcard
            WHERE IdStockcard = '$IdStockcard_Batch'
            LIMIT 1
        ");
        $data_q200 = mysqli_fetch_assoc($q200);

        if (!$data_q200) {
            // Tidak ditemukan
            mysqli_rollback($koneksi);
            $_SESSION['msg_error'] = "Error: Stockcard ID <b>$IdStockcard_Batch</b> tidak ditemukan.";
        } else {
            $KeluarMasuk = $data_q200['KeluarMasuk'];

            if ($KeluarMasuk === 'i') {
                mysqli_rollback($koneksi);
                $_SESSION['msg_error'] = "Error: Gagal! <br>Batch hanya bisa diubah untuk kartu stock keluar";
            } else {
                // Lakukan update batch
                $q201 = mysqli_query($koneksi, "
                                        UPDATE rpt_stockcard
                                        SET BatchId = '$IdBatch_Batch'
                                        WHERE IdStockcard = '$IdStockcard_Batch'
                                    ");

                if ($q201) {
                    mysqli_commit($koneksi);
                    $_SESSION['msg_success'] = "BATCH <br> Change IdStockcard = $IdStockcard_Batch to IdBatch = $IdBatch_Batch <br> Success!";
                } else {
                    mysqli_rollback($koneksi);
                    $_SESSION['msg_error'] = "Error: Update batch gagal disimpan.";
                }
            }
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $_SESSION['msg_error'] = "Error: " . $e->getMessage();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

?>

<!-- ==== TAMPILAN PESAN ==== -->
<?php
if (isset($_SESSION['msg_success'])) {
    echo '<p style="color:green"><b>' . $_SESSION['msg_success'] . '</b></p>';
    unset($_SESSION['msg_success']);
} elseif (isset($_SESSION['msg_error'])) {
    echo '<p style="color:red"><b>' . $_SESSION['msg_error'] . '</b></p>';
    unset($_SESSION['msg_error']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner & Batch Helper</title>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        .select2-container .select2-selection--single {
            height: 35px !important;
            display: flex;
            align-items: center;
        }

        .select2-selection__rendered {
            line-height: 35px !important;
        }

        .select2-selection__arrow {
            height: 33px !important;
        }

        input[type="submit"],
        input[type="reset"] {
            height: 30px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
        }

        input[type="reset"] {
            background-color: red;
            width: 39%;
            float: left;
        }

        input[type="submit"] {
            background-color: green;
            width: 59%;
            float: right;
        }

        table {
            border-collapse: collapse;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>

<body>
    <h3>DATABASE BYPASS</h3>


    <!-- ==== FORM OWNERSHIP ==== -->
    <form method="POST" action="">
        <table width="40%">
            <tr>
                <td width="100%" valign="top">
                    <table width="100%" border="1" cellspacing="0" cellpadding="5">
                        <thead>
                            <tr>
                                <th colspan="2">OWNERSHIP SETTING</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td width="40%">Stockcard ID</td>
                                <td><input type="number" name="IdStockcard_Owner" style="width: 98%; height: 35px;"></td>
                            </tr>
                            <tr>
                                <td>Change to Ownership</td>
                                <td>
                                    <select name="IdOwner_Owner" style="width: 100%;" class="select2">
                                        <option value="">Select</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "
                                            SELECT IdProject, NmProject
                                            FROM tr_project
                                            WHERE StatusProject = 'a'
                                            ORDER BY NmProject
                                        ");
                                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                            $IdOwner = htmlspecialchars($data_q1['IdProject']);
                                            $NmOwner = htmlspecialchars($data_q1['NmProject']);
                                            echo "<option value='$IdOwner'>$NmOwner</option>";
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <input type="reset" value="Reset">
                                    <input type="submit" name="Save_Owner" value="Save" onclick="return confirm('Are you sure you want to change this ownership?');">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>
    </form>

    <br><br><br>

    <!-- ==== FORM BATCH ==== -->
    <form method="POST" action="">
        <table width="40%">
            <tr>
                <td width="100%" valign="top">
                    <table width="100%" border="1" cellspacing="0" cellpadding="5">
                        <thead>
                            <tr>
                                <th colspan="2">STOCK OUT BATCH</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td width="40%">Stockcard ID</td>
                                <td><input type="number" name="IdStockcard_Batch" style="width: 98%; height: 35px;"></td>
                            </tr>
                            <tr>
                                <td>Batch ID</td>
                                <td><input type="number" name="IdBatch_Batch" style="width: 98%; height: 35px;"></td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <input type="reset" value="Reset">
                                    <input type="submit" name="Save_Batch" value="Save" onclick="return confirm('Are you sure you want to change this batch?');">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>
    </form>

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                width: '100%'
            });
        });
    </script>

</body>

</html>