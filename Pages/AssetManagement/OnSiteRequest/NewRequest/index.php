<?php
//batas hapus
$AmbilData = $_GET['Filter'];
//echo 'AmbilData = ' . $AmbilData;
//$HasilScanCamera = 'c22ba766ba364170504867ba60e0d342';
$IdAssetProject = paramDecrypt($AmbilData);

$q00 = mysqli_query($koneksi, "SELECT
                                    tr_asset_project_hd.NmAsset,
                                    tr_asset_project_hd.IdProjectLokasiAlat AS IdLokasiAsset,
                                    tr_project.NmProject AS NmLokasiAsset
                                FROM
                                    tr_asset_project_hd
                                    JOIN tr_project ON tr_asset_project_hd.IdProjectLokasiAlat = tr_project.IdProject
                                WHERE
                                    tr_asset_project_hd.IdAssetProject = '$IdAssetProject'
                            ");
$data_q00 = mysqli_fetch_assoc($q00);
$NmAsset = $data_q00['NmAsset'];
$IdLokasiAsset = $data_q00['IdLokasiAsset'];
$NmLokasiAsset = $data_q00['NmLokasiAsset'];

$tanggal30HariLalu = date('Y-m-d', strtotime('-30 days'));

//echo 'HasilScanCamera = ' . $HasilScanCamera . '<br>';
//echo 'IdAssetProject = ' . $IdAssetProject . '<br>';
//echo 'NmAsset = ' . $NmAsset . '<br>';


//batas hapus
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OR</title>

    <style>
        .sticky-card {
            position: sticky;
            top: 50px;
            /* jarak dari atas */
            z-index: 100;
            background-color: white;
            /* opsional: biar gak transparan pas scroll */
        }
    </style>

</head>

<body>
    <section class="content">
        <div class="container-fluid">
            <!-- Overlay loading -->
            <div id="loadingOverlay" style="
                                                display: none;
                                                position: fixed;
                                                z-index: 9999;
                                                top: 0; left: 0;
                                                width: 100%; height: 100%;
                                                background-color: rgba(0,0,0,0.5);
                                                text-align: center;
                                                color: white;
                                                font-size: 1.5em;
                                                padding-top: 20%;
                                            ">
                <div>
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" alt="Loading..." style="width: 80px; height: auto;">
                    <p>Loading... Please Wait</p>
                </div>
            </div>

            <br>
            <div class="card sticky-card" style="height: 100px;">
                <div class="card-body">
                    <div class="row text-center form-group">
                        <div class="col-sm">
                            <?php
                            echo '<quote class=""><i class="fa-solid fa-location-dot"></i> ' . $NmLokasiAsset . '</quote><br>';
                            echo '<quote class="text-lg text-bold">' . $IdAssetProject . '</quote><br>';
                            echo '<quote class="text-warning"><i>' . $NmAsset . '</i></quote>';
                            ?>
                        </div>
                    </div>
                </div>
            </div>


            <!-- one month history -->

            <?php
            //login oangnya tida sesuai dengan lokasi asset
            if (!in_array($IdLokasiAsset, $IdProjectAccess)) {
                echo '<div class="error-content text-center">';
                echo '<br><br>';
                echo '<h4><i class="fas fa-exclamation-triangle text-warning"></i> Lokasi asset anda tidak sesuai dengan hak akses anda.</h4>';
                echo '<p>Hubungi PIC Asset anda untuk mutasi asset sesuai lokasi anda</p>';
            } else {
                // one month history 
                $q01 = mysqli_query($koneksi, "SELECT
                                                    IdOnsiteReq,
                                                    ReqDate,
                                                    ToDo,
                                                    ReqDesc,
                                                    StatusOnsiteReq,
                                                    LastUpdateBy,
                                                    LastUpdateDate,
                                                    ProsesBy,
                                                    ProsesDate,
                                                    Solution
                                                from
                                                    tr_onsitereq_hd
                                                where
                                                    IdAssetProject = '$IdAssetProject' AND
                                                    ReqDate >= '$tanggal30HariLalu'
                                                ");

                $ada_q01 = mysqli_num_rows($q01);

                if ($ada_q01 > 0) {
                    echo '
                        <div class="card card-outline card-warning collapsed-card">
                            <div class="card-header">
                                <h3 class="card-title text-sm">Historical data for one month</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                        ';

                    echo '  <div class="table-responsive p-0">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Req By</th>
                                        <th>Req Date</th>
                                        <th>Processed</th>
                                        <th>Processed Date</th>
                                        <th>Solution</th>
                                    </tr>
                                </thead>
                                <tbody>';


                    while ($data_q01 = mysqli_fetch_assoc($q01)) {
                        $IdOnsiteReq = $data_q01['IdOnsiteReq'];
                        $ReqDate = $data_q01['ReqDate'];
                        $ReqDesc = $data_q01['ReqDesc'];
                        $LastUpdateBy = $data_q01['LastUpdateBy'];
                        $LastUpdateDate = $data_q01['LastUpdateDate'];
                        $ProsesBy = $data_q01['ProsesBy'];
                        $ProsesDate = $data_q01['ProsesDate'];
                        $Solution = $data_q01['Solution'];

                        $ToDo = $data_q01['ToDo'];
                        if ($ToDo == 1) {
                            $ToDoKata = 'Sparepart Request';
                        } else {
                            $ToDoKata = 'Service Request';
                        }

                        $StatusOnsiteReq = $data_q01['StatusOnsiteReq'];
                        if ($StatusOnsiteReq == 'a') {
                            $StatusKata = '<quote class="text-success">Waiting</quote>';
                        } else if ($StatusOnsiteReq == 'b') {
                            $StatusKata = '<quote class="text-warning">Processed</quote>';
                        } else if ($StatusOnsiteReq == 'c') {
                            $StatusKata = '<quote class="text-danger">Rejected</quote>';
                        }


                        echo '  <tr>
                                    <td>' . $IdOnsiteReq . '</td>
                                    <td>' . DateTigaDigit($ReqDate) . '</td>
                                    <td>' . $ToDoKata . '</td>
                                    <td>' . $ReqDesc . '</td>
                                    <td>' . $StatusKata . '</td>
                                    <td>' . $LastUpdateBy . '</td>
                                    <td>' . $LastUpdateDate . '</td>
                                    <td>' . $ProsesBy . '</td>
                                    <td>' . $ProsesDate . '</td>
                                    <td>' . $Solution . '</td>
                                </tr>';
                    }



                    echo '       </tbody>
                            </table>
                        ';

                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }

            ?>
                <!--<form action="Pages/AssetManagement/OnSiteRequest/NewRequest/proses.php" method="post" id="example-form" enctype="multipart/form-data" autocomplete="off" id="formTransaksi">-->
                <form action="Pages/AssetManagement/OnSiteRequest/NewRequest/proses.php" method="post" id="formTransaksi" enctype="multipart/form-data" autocomplete="off">

                    <div class="form-group row text-center">
                        <div class="col-sm">
                            <select id="ToDo" name="ToDo" class="form-control text-center" required>
                                <option value="" disabled selected>What do you want to do ?</option>
                                <option value="1">Request Spareparts</option>
                                <option value="2">Request Service & Maintenance</option>
                                <option value="3">Asset relocation (Under Development)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row text-center">
                        <div class="col-sm">
                            <textarea class="form-control" rows="3" placeholder="Input your request here" id="CatatanReq" required spellcheck="false" name="CatatanReq"></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm">
                            <div class="input-group form-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="AssetFoto" accept="image/*" onchange="processAssetFoto(event)" required name="AssetFoto">
                                    <label class="custom-file-label" for="AssetFoto">Upload Asset Photo</label>
                                </div>
                            </div>

                            <!-- Preview AssetFoto -->
                            <div class="form-group text-center">
                                <div class="text-center">
                                    <img id="assetfotoPreview" class="d-block mx-auto" style="max-width: 100px; display: none;">
                                </div>
                            </div>
                        </div>

                        <div class="col-sm">
                            <div class="input-group form-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="PartFoto" accept="image/*" onchange="processPartFoto(event)" required name="PartFoto">
                                    <label class="custom-file-label" for="PartFoto">Upload Damaged Parts</label>
                                </div>
                            </div>

                            <!-- Preview AssetFoto -->
                            <div class="form-group">
                                <div class="text-center">
                                    <img id="partfotoPreview" class="d-block mx-auto" style="max-width: 100px; display: none;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="text" value="<?php echo $IdAssetProject; ?>" readonly name="IdAssetProject" hidden>

                    <div class="form-group row text-center">
                        <div class="col-6 text-right">
                            <button type="button" onclick="window.location.href='media?page=h103'" class="btn btn-danger col-sm-4">Camera</button>
                        </div>
                        <div class="col-6 text-left">
                            <input type="submit" value="SUMBIT" class="btn btn-success col-sm-4" onclick="return confirm('Are you sure you want to submit this data ?'); ">
                        </div>
                    </div>
                </form>
                <!-- Loading -->
                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const form = document.getElementById("formTransaksi");
                        const overlay = document.getElementById("loadingOverlay");

                        form.addEventListener("submit", function() {
                            overlay.style.display = "block";
                        });
                    });
                </script>
            <?php
            }
            ?>


        </div>
    </section>

    <!-- upload foto -->
    <script>
        function processAssetFoto(event) {
            const input = event.target;
            const file = input.files[0];

            if (file) {
                // Tampilkan preview gambar
                const preview = document.getElementById("assetfotoPreview");
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        }

        function processPartFoto(event) {
            const input = event.target;
            const file = input.files[0];

            if (file) {
                // Tampilkan preview gambar
                const preview = document.getElementById("partfotoPreview");
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        }
    </script>

    <!-- nama file -->
    <script>
        document.querySelectorAll('.custom-file-input').forEach(function(input) {
            input.addEventListener('change', function(e) {
                var fileName = e.target.files[0]?.name;
                if (fileName) {
                    e.target.nextElementSibling.innerText = fileName;
                }
            });
        });
    </script>



</body>

</html>

<?php
/*
} else {
    echo "Akses tidak valid.";
}
*/
?>