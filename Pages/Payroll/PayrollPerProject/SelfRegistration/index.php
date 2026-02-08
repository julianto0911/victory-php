<?php
session_start();

include '../../../../Connection/DbaConnection.php';
$IdProjectDefault = $_GET['detail_1'];
$q1 = mysqli_query($koneksi, "SELECT
                                        NmProject AS NmProjectDefault
                                    FROM
                                        tr_project
                                    WHERE
                                        IdProject = '$IdProjectDefault'
                                ");
$data_q1 = mysqli_fetch_assoc($q1);
$NmProjectDefault = $data_q1['NmProjectDefault'];


?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self Registration</title>

    <!-- Bootstrap & jQuery Steps -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-steps@1.1.0/demo/css/jquery.steps.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="../../.././../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">

    <!-- tesseract -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tesseract.js/4.0.2/tesseract.min.js"></script>

    <!-- Signature Pad JS -->
    <link href="https://getbootstrap.com/docs/4.4/examples/jumbotron/jumbotron.css" rel="stylesheet">
    <style>
        .kbw-signature {
            width: 300px;
            height: 300px;
        }
    </style>

    <style>
        body {
            background-color: #f8f9fa;
        }

        .wizard>.content>.body {
            /*padding: 15px !important;*/
            position: relative;
            min-height: 20dvh;
            overflow-y: auto;

            /*height: calc(100dvh - 500px); */
            /* Sesuaikan 150px ini dengan tinggi header/footer */
        }

        .wizard>.actions a {
            background-color: #007bff !important;
            color: white !important;
            border-radius: 5px;
            padding: 8px 16px;
            text-decoration: none;
        }

        .wizard>.actions a:hover {
            background-color: #0056b3 !important;
        }

        .wizard>.actions a.disabled {
            opacity: 0.5;
            pointer-events: none;
        }

        .wizard>.actions {
            text-align: right !important;
        }

        .wizard>.steps>ul {
            display: flex;
            justify-content: space-between;
            flex-wrap: nowrap;
            overflow-x: auto;
            list-style: none;
        }

        .wizard>.steps>ul::-webkit-scrollbar {
            display: none;
        }

        .wizard>.steps>ul>li {
            flex: 0 0 auto;
            min-width: 100px;
            text-align: center;
            background-color: #f1f1f1;
            margin: 0 4px;
            font-size: 13px;
            font-weight: 500;

            min-height: 20px;
            line-height: 20px;

        }

        @media (max-width: 576px) {
            .wizard>.steps>ul>li {
                width: 100% !important;
                float: none !important;
                margin-bottom: 25px;

                height: 20px;
                /* Ubah tinggi kotak biru di sini */
                line-height: 10px;
                /* Sesuaikan agar teks tetap vertikal tengah */
                font-size: 14px;
                text-align: center;
                font-weight: bold;
            }

            .wizard>.actions>ul {
                display: flex;
                justify-content: space-between;
            }

            .wizard>.actions>ul>li {
                width: 48%;
                text-align: center;
            }
        }

        label.error {
            font-size: 12px;
            /* Font kecil */
            color: #6c757d;
            /* Abu-abu */
            font-style: italic;
            /* Miring */
            display: block;
            text-align: right;
            /* Rata kanan */
            margin-top: 4px;
        }

        .custom-file-label {
            height: 30px;
            font-size: 12px;
        }
    </style>
</head>

<body class="">
    <div class="container mt-4 mb-5">
        <form action="proses.php" method="post" id="example-form" enctype="multipart/form-data" autocomplete="off">
            
            <h3>Opening</h3>
            <section>
                <div class="form-group text-sm">
                    <h2 class="text-center"><?php echo '#' . $IdProjectDefault . ' - ' . strtoupper($NmProjectDefault); ?></h2>
                    <br>

                    <b>Berikut yang perlu anda siapkan sebelum melanjutkan registrasi mandiri ini :</b>
                    <br>
                    1. Foto KTP (Wajib). <br>
                    2. Foto KK (Wajib).<br>
                    3. Pas Foto (Wajib).<br>
                    4. Foto Full Badan (Wajib).<br>
                    5. Foto NPWP (Optional).<br>
                    6. Foto Ijazah (Optional).<br>
                    7. Foto SKCK (Optional).<br>
                    <br>

                    <b>Catatan :</b>
                    <br>
                    1. Data anda belum tersimpan sebelum anda menekan tombol Finish diakhir registrasi.<br>
                    2. Anda akan mendapatkan nomor registrasi setelah proses selesai. Harap catat atau screenshot nomor tersebut.<br>
                    3. Anda harus download 2 file saat registrasi selesai. (Surat lamaran dengan tandatangan digital dan Surat lamaran untuk tandatangan basah).<br>
                    4. Berikan document lamaran tersebut pada team HR anda untuk proses lebih lanjut.
                </div>
            </section>

            <h3>Identitas</h3>
            <section>
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted text-xs">Identitas</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="ktpUpload" accept="image/*" onchange="processKTP(event)" name="ktpUpload" required>
                                <label class="custom-file-label" for="ktpUpload">Required</label>
                            </div>
                        </div>

                        <!-- Preview Gambar -->
                        <div class="form-group">
                            <div class="text-center">
                                <img id="ktpPreview" src="" alt="Preview KTP" class="" style="max-width: 300px; display: none">
                            </div>
                        </div>
                    </div>

                    <!-- Hasil OCR KTP -->
                    <textarea id="ocrResult" class="form-control" rows="5" readonly hidden></textarea>


                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted text-xs">NPWP</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="npwpUpload" accept="image/*" onchange="processNPWP(event)" name="npwpUpload">
                                <label class="custom-file-label" for="npwpUpload">Optional</label>
                            </div>
                        </div>

                        <!-- Preview Gambar -->
                        <div class="form-group">
                            <div class="text-center">
                                <img id="npwpPreview" src="" alt="Preview NPWP" class="" style="max-width: 300px; display: none">
                            </div>
                        </div>
                    </div>

                    <!-- Hasil OCR NPWP -->
                    <textarea id="ocrResultNpwp" class="form-control" rows="5" readonly hidden></textarea>
                </div>

                <div class="form-group">
                    <label class="text-muted text-xs">No Identitas</label>
                    <input type="number" id="nomorKtp" class="form-control form-control-sm" placeholder="No KTP/NIK"
                        name="nomorKtp" maxlength="16"
                        onkeypress="return hanyaAngka(event)"
                        title="Masukkan 16 digit angka NIK" required>
                </div>

                <div class="form-group">
                    <label class="text-muted text-xs">Jenis Identitas</label>
                    <select class="form-control form-control-sm" id="selectedPengenal" name="selectedPengenal" required>
                        <option value="" selected disabled>Jenis Pengenal</option>
                        <?php
                        $q3 = mysqli_query($koneksi, "SELECT IdTypePengenal, NmTypePengenal FROM ms_tipe_pengenal WHERE StatusTipePengenal = 'y'");
                        while ($data_q3 = mysqli_fetch_assoc($q3)) {
                            $IdTypePengenal = $data_q3['IdTypePengenal'];
                            $NmTypePengenal = $data_q3['NmTypePengenal'];
                            echo "<option value='$IdTypePengenal'>$NmTypePengenal</option>";
                        }
                        ?>
                    </select>
                </div>


                <div class="form-group">
                    <label class="text-muted text-xs">Npwp</label>
                    <input type="number" id="nomorNpwp" class="form-control form-control-sm" placeholder="Optional" name="nomorNpwp" maxlength="16">
                </div>

            </section>

            <h3>Data Pribadi</h3>
            <section>
                <div class="form-group">
                    <label class="text-muted text-xs">Nama Lengkap</label>
                    <input type="text" id="nama" class="form-control" placeholder="Nama Lengkap" name="nama"
                        pattern="^[A-Za-z\s]{2,}$" title="Nama hanya boleh berisi huruf dan spasi" required>

                </div>

                <div class="form-group">
                    <label class="text-muted text-xs">Alamat</label>
                    <input type="text" placeholder="Address" class="form-control" name="AlamatKtp" id="AlamatKtp" required>
                </div>

                <div class="form-group">
                    <label class="text-muted text-xs">Tempat, Tanggal lahir</label>
                    <div class="row">
                        <div class="col-sm">
                            <input type="text" placeholder="Tempat" class="form-control" name="BirthPlace" id="BirthPlace" pattern="^[A-Za-z\s]{2,}$" title="Tempat lahir hanya boleh berisi huruf dan spasi" required>
                        </div>

                        <div class="col-sm">
                            <input type="date" class="form-control" name="BirthDate" id="BirthDate" required>
                        </div>
                    </div>
                </div>




                <div class="form-group">
                    <label class="text-muted text-xs">Jenis Kelamin</label>
                    <select class="form-control" id="selectedGender" name="selectedGender" required>
                        <option value="" selected disabled>Jenis Kelamin</option>
                        <option value="M">Pria</option>
                        <option value="F">Wanita</option>
                    </select>
                </div>
            </section>

            <h3>Data Keluarga</h3>
            <section>
                <div class="form-group">
                    <label class="text-muted text-xs">Kartu Keluarga</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input btn" id="kkUpload" accept="image/*" onchange="processKK(event)" name="kkUpload" required>
                        <label class="custom-file-label" for="kkUpload">Required</label>
                    </div>
                </div>

                <div class="form-group">
                    <!-- Preview Gambar -->
                    <div class="mt-3 text-center">
                        <img id="kkPreview" src="" alt="Preview KK" class="img-fluid rounded shadow" style="max-width: 250px; display: none;">
                    </div>
                </div>

                <!-- Hasil OCR -->
                <textarea id="ocrResultKK" class="form-control" rows="5" readonly hidden></textarea>

                <div class="form-group">
                    <label class="text-muted text-xs">No Kartu Keluarga</label>
                    <input type="number" id="nomorKK" class="form-control form-control-sm" placeholder="Required"
                        name="nomorKK" maxlength="16"
                        onkeypress="return hanyaAngka(event)"
                        title="Masukkan 16 digit angka KK" required>
                </div>

                <div class="form-group">
                    <label class="text-muted text-xs">Warga Negara</label>
                    <select class="form-control form-control-sm" id="selectedCountry" name="selectedCountry" required>
                        <option value="" selected disabled>Pilih Warga Negara</option>
                        <?php
                        $q2 = mysqli_query($koneksi, "SELECT IdCountry, NmCountry FROM ms_country WHERE StatusCountry = 'y'");
                        while ($data_q2 = mysqli_fetch_assoc($q2)) {
                            $IdCountry = $data_q2['IdCountry'];
                            $NmCountry = $data_q2['NmCountry'];
                            echo "<option value='$IdCountry'>$NmCountry</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="text-muted text-xs">Status PTKP</label>
                    <select class="form-control form-control-sm" id="selectedPtkp" name="selectedPtkp" required>
                        <option value="" selected disabled>Pilih Status PTKP</option>
                        <?php
                        $q4 = mysqli_query($koneksi, "SELECT IdStatusPtkp, NmStatusPtkp, KetStatusPtkp FROM ms_status_ptkp WHERE StatusId = 'y'");
                        while ($data_q4 = mysqli_fetch_assoc($q4)) {
                            $IdStatusPtkp = $data_q4['IdStatusPtkp'];
                            $NmStatusPtkp = $data_q4['NmStatusPtkp'];
                            $KetStatusPtkp = $data_q4['KetStatusPtkp'];
                            echo "<option value='$IdStatusPtkp'>$NmStatusPtkp - $KetStatusPtkp</option>";
                        }
                        ?>
                    </select>
                </div>


            </section>

            <h3>Kontak & Bank</h3>
            <section>
                <div class="form-group">
                    <label class="text-muted text-xs">Posisi yang dinginkan</label>
                    <select class="form-control" id="selectedDuty" name="selectedDuty" required>
                        <option value="" selected disabled>required</option>
                        <?php
                        $q6 = mysqli_query($koneksi, "SELECT IdDuty, NmDuty FROM ms_duty WHERE StatusDuty = 'y'");
                        while ($data_q6 = mysqli_fetch_assoc($q6)) {
                            $IdDuty = $data_q6['IdDuty'];
                            $NmDuty = $data_q6['NmDuty'];
                            echo "<option value='$IdDuty'>$NmDuty</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="text-muted text-xs">Nomor HP</label>
                    <input type="tel"
                        placeholder="required"
                        class="form-control"
                        name="NoContact"
                        required
                        pattern="^08[0-9]{8,12}$"
                        onkeypress="return hanyaAngka(event)"
                        title="Masukkan nomor HP yang valid, contoh: 081234567890">
                </div>
                <div class="form-group">
                    <label class="text-muted text-xs">Email</label>
                    <input type="email" placeholder="Optional" class="form-control" name="EmpEmail">
                </div>

                <div class="form-group">
                    <label class="text-muted text-xs">Rekening Bank</label>
                    <select class="form-control" id="selectedBank" name="selectedBank">
                        <option value="" selected disabled>Optional</option>
                        <?php
                        $q5 = mysqli_query($koneksi, "SELECT IdBankUmum, NmBankUmum FROM ms_bank_umum WHERE StatusBankUmum = 'y'");
                        while ($data_q5 = mysqli_fetch_assoc($q5)) {
                            $IdBankUmum = $data_q5['IdBankUmum'];
                            $NmBankUmum = $data_q5['NmBankUmum'];
                            echo "<option value='$IdBankUmum'>$NmBankUmum</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="text-muted text-xs">Nomor Rekening</label>
                    <input type="number"
                        placeholder="Optional"
                        class="form-control"
                        name="NoRekening"
                        pattern="^[0-9]+$"
                        onkeypress="return hanyaAngka(event)"
                        title="Masukkan hanya angka untuk nomor rekening">
                </div>
            </section>

            <h3>Foto</h3>
            <section>
                <div class="row">

                    <!-- PAS Foto -->
                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted text-xs">Pas Photo</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input btn" id="pasfotoUpload" accept="image/*" onchange="processPAS(event)" name="pasfotoUpload" required>
                                <label class="custom-file-label" for="pasfotoUpload">Required</label>
                            </div>
                        </div>
                    </div>


                    <!-- Full Body Foto -->
                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted text-xs">Full Body Foto</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input btn" id="fulfotoUpload" accept="image/*" onchange="processFUL(event)" name="fulfotoUpload" required>
                                <label class="custom-file-label" for="fulfotoUpload">Required</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Jiazsqah -->
                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted text-xs">Ijazah</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input btn" id="ijazahUpload" accept="image/*" onchange="processIJA(event)" name="ijazahUpload">
                                <label class="custom-file-label" for="ijazahUpload">Optional</label>
                            </div>
                        </div>
                    </div>

                    <!-- SKCK -->
                    <div class="col-sm">
                        <div class="form-group">
                            <label class="text-muted text-xs">SKCK</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input btn" id="skckUpload" accept="image/*" onchange="processSKCK(event)" name="skckUpload">
                                <label class="custom-file-label" for="skckUpload">Optional</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-auto">
                        <img id="pasPreview" src="" alt="Preview PAS" class="img-fluid rounded shadow" style="width: 177px; height:236px; display: none;">
                    </div>
                    <div class="col-auto">
                        <img id="fulPreview" src="" alt="Preview FUL" class="img-fluid rounded shadow" style="width: 177px; height:236px; display: none;">
                    </div>
                    <div class="col-auto">
                        <img id="ijaPreview" src="" alt="Preview IJA" class="img-fluid rounded shadow" style="width: 177px; height:236px; display: none;">
                    </div>
                    <div class="col-auto">
                        <img id="skckPreview" src="" alt="Preview SKCK" class="img-fluid rounded shadow" style="width: 177px; height:236px; display: none;">
                    </div>
                </div>

            </section>

            <h3>Review</h3>
            <section>
                <div id="reviewContainer">
                    <!-- Data akan dimuat otomatis lewat JavaScript -->
                </div>
                <input type="hidden" id="IdProjectDefault" name="IdProjectDefault" value="<?php echo $IdProjectDefault; ?>">
            </section>

            <h3>Sign</h3>
            <section>
                <div class="form-group">
                    <label class="text-muted text-xs"></label>
                    <div class="icheck-primary d-inline">
                        <input type="checkbox" id="agreeTerms" name="terms" value="1" required>
                        <label for="agreeTerms" class="text-sm">
                            Dengan menandatangani formulir ini, saya menyatakan bahwa saya telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang berlaku di PT Victory Utama Karya.
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <div id="signatureContainer"></div>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    <button type="button" class="btn btn-outline-danger btn-xs" id="clear">Clear</button>
                </div>

                <br>
                <i class="text-xs">Setelah submit, anda akan mendapatkan nomor registrasi, Harap screenshot nomor tersebut untuk pengecekan proses registrasi anda.</i>
            </section>

        </form>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-steps/1.1.0/jquery.steps.min.js"></script>

    <!--step -->
    <script>
        $(function() {
            var form = $("#example-form");

            form.validate({
                errorPlacement: function(error, element) {
                    element.before(error);
                },


                //rules
                rules: {
                    email: {
                        email: true
                    },
                    nomorKtp: {
                        required: true,
                        digits: true,
                        minlength: 16,
                        maxlength: 16
                    },
                    nomorKK: {
                        required: true,
                        digits: true,
                        minlength: 16,
                        maxlength: 16
                    }
                },
                messages: {
                    nomorKtp: {
                        required: "Nomor KTP wajib diisi",
                        digits: "Hanya boleh angka",
                        minlength: "Nomor KTP harus 16 digit",
                        maxlength: "Nomor KTP harus 16 digit"
                    },
                    nomorKtp: {
                        required: "Nomor KK wajib diisi",
                        digits: "Hanya boleh angka",
                        minlength: "Nomor KK harus 16 digit",
                        maxlength: "Nomor KK harus 16 digit"
                    }

                }

            });

            form.steps({
                headerTag: "h3",
                bodyTag: "section",
                transitionEffect: "slideLeft",
                autoFocus: true,
                onStepChanging: function(event, currentIndex, newIndex) {
                    if (newIndex < currentIndex) return true;
                    form.validate().settings.ignore = ":disabled,:hidden";
                    return form.valid();
                },
                onFinishing: function(event, currentIndex) {
                    form.validate().settings.ignore = ":disabled";
                    return form.valid();
                },
                onFinished: function(event, currentIndex) {
                    form.submit();
                },

                onStepChanged: function(event, currentIndex, priorIndex) {
                    if (currentIndex === 7) { // 1 = step ke-2
                        $('#signatureContainer').signature('destroy'); // jika perlu reset
                        $('#signatureContainer').signature({
                            color: '#0080FF'
                        }); // inisialisasi ulang
                    }
                }


            });
        });
    </script>




    <!--- KTP -->
    <script>
        // Contoh penggunaan:
        const rawDate = document.getElementById("BirthDate").value;
        const formatted = formatDateToDDMMYYYY(rawDate);
        document.getElementById("reviewTanggal").innerText = formatted;

        function ucwords(str) {
            return str.toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
        }

        function processKTP(event) {
            const input = event.target;
            const file = input.files[0];

            if (file) {
                Tesseract.recognize(file, 'ind', {
                    logger: m => console.log(m),
                    tessedit_char_whitelist: '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz '
                }).then(({
                    data: {
                        text
                    }
                }) => {
                    console.log("OCR Output:", text);
                    document.getElementById("ocrResult").value = text;
                    extractData(text);
                });

                // Tampilkan preview gambar
                const preview = document.getElementById("ktpPreview");
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        }

        function extractData(text) {
            const nik = text.match(/\d{16}/);
            const nama = text.match(/Nama\s*:\s*(.+)/i);
            const alamat = text.match(/Alamat\s*:\s*(.+)/i);
            const tempatLahir = text.match(/Lahir\s*:\s*([\w\s]+)/i); // Ambil hanya kota
            const tanggalLahir = text.match(/Lahir\s*:\s*[\w\s]+,\s*(\d{2}-\d{2}-\d{4})/i); // Ambil tanggal setelah koma
            const gender = text.match(/Jenis Kelamin\s*:\s*(Laki-laki|Perempuan)/i);

            document.getElementById("nomorKtp").value = nik ? nik[0] : "";
            document.getElementById("nama").value = nama ? ucwords(nama[1].trim()) : "";
            document.getElementById("AlamatKtp").value = alamat ? ucwords(alamat[1].trim()) : "";
            document.getElementById("BirthPlace").value = tempatLahir ? ucwords(tempatLahir[1].trim()) : "";
            //document.getElementById("BirthDate").value = tanggalLahir ? tanggalLahir[1] : "";

            // Format tanggal jadi dd/mm/yyyy
            if (tanggalLahir) {
                const parts = tanggalLahir[1].split("-");
                const formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`; // yyyy-mm-dd
                document.getElementById("BirthDate").value = formattedDate;
            }


            // Set otomatis ke 'KTP' jika ada NIK
            if (nik) {
                selectedPengenal("1", "KTP"); // Pastikan ID "1" sesuai database
            }

            if (gender) {
                const genderValue = gender[1].toLowerCase() === 'laki-laki' ? 'M' :
                    gender[1].toLowerCase() === 'perempuan' ? 'F' : '0';
                document.getElementById("selectedGender").value = genderValue;
            }

            document.getElementById("selectedGender").scrollIntoView({
                behavior: 'smooth'
            });
        }

        // Fungsi untuk mengubah dropdown negara
        function selectedPengenal(id, name) {
            const selectElement = document.getElementById("selectedPengenal");
            selectElement.value = id; // ini yang penting, ini benar-benar memilih option berdasarkan value-nya
        }
    </script>

    <!--- KK-->
    <script>
        function processKK(event) {
            const inputkk = event.target;
            const previewkk = document.getElementById("kkPreview");
            const labelkk = document.querySelector("label[for='kkUpload']");
            const resultBoxkk = document.getElementById("ocrResultKK"); // Perbaiki ID
            const filekk = inputkk.files[0];

            if (filekk) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewkk.src = e.target.result;
                    previewkk.style.display = "block";
                };
                reader.readAsDataURL(filekk);

                labelkk.textContent = filekk.name; // Tampilkan nama file
                labelkk.style.display = "block"; // Pastikan label terlihat

                // Jalankan OCR
                Tesseract.recognize(filekk, "ind", {
                    logger: (m) => console.log(m),
                }).then(({
                    data: {
                        text
                    }
                }) => {
                    resultBoxkk.value = text;
                    extractKKData(text);
                });
            }
        }

        function extractKKData(text) {
            let nomorKK = (text.match(/\d{16}/) || [""])[0];

            let match = text.match(/No\.?\s*KK\s*[:\s]*([\d]{16})/i);
            if (match) {
                nomorKK = match[1];
            }

            document.getElementById("nomorKK").value = nomorKK;

            // Jika ditemukan teks "KARTU KELUARGA", set negara ke Indonesia
            if (text.includes("KARTU KELUARGA") || text.includes("KELUARGA")) {
                setSelectedCountry("1", "Indonesia"); // Pastikan ID "1" sesuai database
            }
        }

        function setSelectedCountry(id, name) {
            const countrySelect = document.getElementById("selectedCountry");

            // Set value select
            countrySelect.value = id;

            // Optional: jika ingin memastikan option dengan ID tersebut ada
            const optionExists = [...countrySelect.options].some(opt => opt.value === id);
            if (!optionExists) {
                const newOption = new Option(name, id);
                countrySelect.add(newOption);
                countrySelect.value = id;
            }

            // Set hidden input jika ada
            const countryInput = document.getElementById("countryInput");
            if (countryInput) {
                countryInput.value = id;
            }
        }
    </script>

    <!--- NPWP -->
    <script>
        function processNPWP(event) {
            const inputnpwp = event.target;
            const previewnpwp = document.getElementById("npwpPreview");
            const labelnpwp = document.querySelector("label[for='npwpUpload']");
            const resultBoxnpwp = document.getElementById("ocrResultNpwp");
            const filenpwp = inputnpwp.files[0];

            if (filenpwp) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewnpwp.src = e.target.result;
                    previewnpwp.style.display = "block";
                };
                reader.readAsDataURL(filenpwp);

                labelnpwp.textContent = filenpwp.name; // Tampilkan nama file
                labelnpwp.style.display = "block"; // Pastikan label terlihat

                // Jalankan OCR
                Tesseract.recognize(filenpwp, "ind", {
                    logger: (m) => console.log(m),
                }).then(({
                    data: {
                        text
                    }
                }) => {
                    resultBoxnpwp.value = text;
                    extractNPWPData(text);
                });
            }
        }

        function extractNPWPData(text) {
            // Regex untuk format NPWP standar
            const match = text.match(/\d{2}\.?\d{3}\.?\d{3}\.?\d-\d{3}\.?\d{3}/);

            // Kalau ketemu, simpan tanpa titik dan strip
            const nomorNPWP = match ? match[0].replace(/[^\d]/g, "") : "";

            // Tampilkan hasil di input
            document.getElementById("nomorNpwp").value = nomorNPWP;
        }
    </script>

    <!--- Photo -->
    <script>
        function processPAS(event) {
            const input = event.target;
            const file = input.files[0];

            if (file) {
                // Tampilkan preview gambar
                const preview = document.getElementById("pasPreview");
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        }

        function processFUL(event) {
            const input = event.target;
            const file = input.files[0];

            if (file) {
                // Tampilkan preview gambar
                const preview = document.getElementById("fulPreview");
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        }

        function processIJA(event) {
            const input = event.target;
            const file = input.files[0];

            if (file) {
                // Tampilkan preview gambar
                const preview = document.getElementById("ijaPreview");
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        }

        function processSKCK(event) {
            const input = event.target;
            const file = input.files[0];

            if (file) {
                // Tampilkan preview gambar
                const preview = document.getElementById("skckPreview");
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        }
    </script>

    <!-- review -->
    <script>
        function populateReview() {
            const review = document.getElementById("reviewContainer");
            const data = {
                "No Identitas": document.getElementById("nomorKtp").value,
                "Jenis Identitas": document.getElementById("selectedPengenal").selectedOptions[0]?.text || "",
                "Nama": document.getElementById("nama").value,
                "Alamat": document.getElementById("AlamatKtp").value,
                "Tempat Lahir": document.getElementById("BirthPlace").value,
                "Tanggal Lahir": document.getElementById("BirthDate").value,
                "Jenis Kelamin": document.getElementById("selectedGender").selectedOptions[0]?.text || "",
                "Nomor KK": document.getElementById("nomorKK").value,
                "Warga Negara": document.getElementById("selectedCountry").selectedOptions[0]?.text || "",
                "Status PTKP": document.getElementById("selectedPtkp").selectedOptions[0]?.text || "",
                "No HP": document.querySelector("[name='NoContact']").value,
                "Email": document.querySelector("[name='EmpEmail']").value,
                "Bank": document.getElementById("selectedBank").selectedOptions[0]?.text || "",
                "Nomor Rekening": document.querySelector("[name='NoRekening']").value,
                "Nomor NPWP": document.querySelector("[name='nomorNpwp']").value,
                "Posisi yang Diinginkan": document.getElementById("selectedDuty").selectedOptions[0]?.text || ""
            };

            let html = '<ul class="list-group">';
            for (const key in data) {
                html += `<li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>${key}</strong>
                        <span>${data[key]}</span>
                        </li>`;
            }
            html += '</ul>';

            review.innerHTML = html;
        }

        $(document).ready(function() {
            // Tambahkan listener tanpa menginisialisasi ulang plugin steps
            $("#example-form").on("stepChanged", function(event, currentIndex, priorIndex) {
                if (currentIndex === 5) {
                    populateReview();
                }
            });
        });
    </script>

    <script>
        function hanyaAngka(evt) {
            const charCode = evt.which ? evt.which : evt.keyCode;
            // Hanya izinkan angka (0–9)
            if (charCode < 48 || charCode > 57) {
                evt.preventDefault(); // stop input selain angka
                return false;
            }
            return true;
        }
    </script>

    <!-- sign pad-->
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="../../../../Library/Signature1/js/jquery.signature.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>

    <script>
        $(function() {
            var signatureContainer = $('#signatureContainer').signature({
                color: '#0080FF'
            });

            $('#clear').click(function(e) {
                e.preventDefault();
                signatureContainer.signature('clear');
            });

            $('#example-form').on('submit', function(e) {
                // Cek kalau kosong
                if (signatureContainer.signature('isEmpty')) {
                    alert('Silakan isi tanda tangan terlebih dahulu.');
                    e.preventDefault();
                    return false;
                }

                // Ambil tanda tangan dalam bentuk DataURL (base64 PNG)
                const signatureDataURL = signatureContainer.signature('toDataURL');

                // Buat input hidden untuk dikirim
                $('<input>').attr({
                    type: 'hidden',
                    name: 'signature_image',
                    value: signatureDataURL
                }).appendTo('#example-form');
            });

            $('#clear').click(function(e) {
                e.preventDefault(); // <- ini penting biar tidak reload
                signatureContainer.signature('clear');
            });

        });
    </script>




</body>

</html>