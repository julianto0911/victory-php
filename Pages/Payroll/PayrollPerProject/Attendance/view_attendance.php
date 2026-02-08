<div class="row">

    <!-- left -->
    <div class="col-sm-3">

        <!-- tampil -->
        <div id="list" class="text-center">
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='60px' width='120px' id="loaderIcon-Broker" style="display:none" />
            <span id="tbmBarcodeArea" class="text-left"></span>
        </div>

        <!-- fetch data qr-->
        <script type="text/javascript">
            $(document).ready(function() {
                //menampilkan data saat load
                FetchRecordTbm();
            })
        </script>

        <script type="text/javascript">
            //fetch menampilkan data detail
            function FetchRecordTbm() {
                var projectId = $("#IdProjectTransaksiDefault_view").val();
                var tglHariIni = $("#TglHariIni_view").val();
                var TimeZoneServer = $("#TimeZoneServer").val();
                var UmurBarcodeTbm = $("#UmurBarcodeTbm").val();
                var BarcodeAutoRefresh = $("#BarcodeAutoRefresh").val();

                $.ajax({
                    cache: false,
                    type: 'post',
                    url: 'Pages/Payroll/PayrollPerProject/Attendance/Get_TBM_Barcode.php',
                    data: {
                        c_tglHariIni: tglHariIni,
                        c_ZonaWaktu: TimeZoneServer,
                        c_IdEmpProjectLocation: projectId,
                        c_UmurBarcodeTbm: UmurBarcodeTbm,
                        c_BarcodeAutoRefresh: BarcodeAutoRefresh
                    },

                    success: function(data) {
                        if (data != '') {
                            $('#tbmBarcodeArea').html(data);
                        }
                    }
                })
            }
        </script>
    </div>

    <!-- tengah -->
    <div class="col-sm-6">
        <div class="row">
            <div class="col-sm">
                <div class="card bg-light border border-primary shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <h5 class="text-primary mb-0" id="calendarDay"></h5>
                            <h6 class="text-dark" id="calendarDate"></h6>
                        </div>
                        <div class="display-4 font-weight-bold text-primary" id="calendarTime"></div>
                        <div class=""><i class="fa-solid fa-globe"></i> <?php echo $ZonaWaktu; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-sm">
                <input type="text"
                    class="form-control text-center"
                    style="height: 70px; font-size: 1.5rem;"
                    placeholder="Scan your QR here..."
                    id="InputQR"
                    autocomplete="off"
                    onpaste="return false;"
                    oncontextmenu="return false;"
                    spellcheck="false"
                    autofocus>
            </div>
        </div>

        <div id="alert" class="text-center mt-3"></div>


        <div class="row justify-content-center">

            <?php
            if (in_array('161_y', $ValidasiPost)) {
                echo '
                                    <div class="mb-2">
                                        <a  class="btn btn-app" title="TBM Barcode" id="CreateBarcode">
                                            <i class="fas fa-qrcode"></i> TBM
                                        </a>
                                    </div>
                                ';
            } else {
                echo '
                                <div class="mb-2">
                                    <a class="btn btn-app disabled" title="TBM Barcode">
                                        <i class="fas fa-qrcode"></i> TBM
                                    </a>
                                </div>
                                ';
            }
            ?>

            <?php
            if (in_array('161_y', $ValidasiInput)) {
                echo '
                            <div class="mb-2">
                                <a data-toggle="modal" data-target="#Form_AddAdj" onclick="AddAdj()" class="btn btn-app" title="Force majeure">
                                    <i class="fas fa-bullhorn"></i> FM
                                </a>
                            </div>
                        ';
            } else {
                echo '
                            <div class="mb-2">
                                <a class="btn btn-app disabled" title="Force majeure">
                                    <i class="fas fa-bullhorn"></i> FM
                                </a>
                            </div>
                        ';
            }
            ?>

        </div>

        <?php
        $q00 = mysqli_query($koneksi, "SELECT
                                            tr_payroll_adjustment.IdHd,
                                            tr_payroll_adjustment.TipePayrollAdj
                                        FROM
                                            tr_payroll_adjustment
                                        WHERE
                                            tr_payroll_adjustment.IdProject = '$IdProjectDefault' and
                                            tr_payroll_adjustment.TglPayrollAdj = '$TglHariIni'
                                    ");

        $Ada_q00 = mysqli_num_rows($q00);

        if ($Ada_q00 > 0) {
        ?>
            <div class="col">
                <div class="card bg-light border border-warning shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm text-center text-warning">
                                <h5>Today's Event</h5>
                            </div>
                        </div>

                        <div class="mb-2">
                            <table class="table table-sm table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Description</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($data_q00 = mysqli_fetch_assoc($q00)) {
                                        $IdHd = $data_q00['IdHd'];
                                        $TipePayrollAdj = $data_q00['TipePayrollAdj'];

                                        if ($TipePayrollAdj == 'A') {
                                            $TipePayrollAdjKata = 'Hujan';
                                        }

                                        $enc = urlencode(("detail_1=$IdProjectDefault&detail_2=$IdHd&detail_3=Attendance"));

                                        echo "
                                        <tr>
                                            <td>$IdHd</td>
                                            <td>$TipePayrollAdjKata</td>
                                            <td class='text-right'>
                                                <a href='media?page=a600&$enc' class='btn btn-solid btn-info btn-xs'>view</a>
                                            </td>
                                        </tr>
                                    ";
                                    }
                                    ?>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        <?php
        }
        ?>


    </div>


    <!-- daftar absen -->
    <div class="col-sm">
        <div class="card bg-light border border-warning shadow-sm">
            <div class="card-body">
                <div class="mb-2">
                    <div id="list">
                        <div id="DataList"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    function submitQR() {
        var qrValue = $("#InputQR").val().trim();
        var idprojectValue = $("#IdProjectTransaksiDefault_view").val().trim();
        var tglHariIni = $("#TglHariIni_view").val().trim();
        var timeZoneServer = $("#TimeZoneServer").val().trim();
        var umurBarcode = $("#UmurBarcode").val().trim();

        if (qrValue === '') {
            $('#alert').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data!)</div><br>');
            return;
        }

        var form_data = new FormData();
        form_data.append('InputQR', qrValue);
        form_data.append('a_IdProject', idprojectValue);
        form_data.append('a_tglHariIni', tglHariIni);
        form_data.append('a_TimeZoneServer', timeZoneServer);
        form_data.append('a_umurBarcode', umurBarcode);

        $.ajax({
            url: 'Pages/Payroll/PayrollPerProject/Attendance/Save_InputQr.php',
            type: 'POST',
            data: form_data,
            dataType: 'text',
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                data = data.trim();

                if (data === 'kosong') {
                    $('#alert').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data!)</div><br>');
                } else if (data === 'true') {
                    FetchRecord();
                    $('#alert').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data successfully saved</div><br>');
                } else if (data === 'BarcodeExpired') {
                    $('#alert').html('<div class="text-danger"><i class="fa-solid fa-square-check"></i> The barcode has expired. 条码已过期</div><br>');
                } else if (data === 'BarcodeNotAvail') {
                    $('#alert').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> QR code not available. 二维码不可用</div><br>');
                } else {
                    $('#alert').html('<div class="text-warning"><i class="fa-solid fa-triangle-exclamation"></i> Unknown response: ' + data + '</div><br>');
                }

                // reset input
                $('#InputQR').val('').focus();
                $('#BtnReset_AddDetail').click();
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', error);
                $('#alert').html('<div class="text-danger"><i class="fa-solid fa-bug"></i> Server error!</div><br>');
                $('#InputQR').val('').focus();
            }
        });
    }

    // Trigger on Enter
    $('#InputQR').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            submitQR();
        }
    });

    // Prevent manual paste or space key
    $('#InputQR').on('paste', function(e) {
        e.preventDefault();
        return false;
    }).on('keypress', function(e) {
        if (e.which === 32) {
            e.preventDefault();
            return false;
        }
    });
</script>


<!-- fetch data -->
<script type="text/javascript">
    $(document).ready(function() {
        //menampilkan data saat load
        FetchRecord();
    })
</script>

<!-- fache muncul data -->
<script type="text/javascript">
    //fetch menampilkan data detail
    function FetchRecord() {
        var c_IdProject = $('#IdProjectTransaksiDefault_view').val();
        var c_TglHariIni = $('#TglHariIni_view').val();

        $.ajax({
            type: 'post',
            url: 'Pages/Payroll/PayrollPerProject/Attendance/GetDataAttendance.php',
            data: {
                c_IdProject: c_IdProject,
                c_TglHariIni: c_TglHariIni
            },

            success: function(data) {
                if (data != '') {
                    $('#DataList').html(data);
                }
            }
        })
    }
</script>

<!-- widget calender dan jam -->
<script>
    function updateCalendarWidget() {
        const timezone = document.getElementById('TimeZoneServer').value || 'Asia/Jakarta';

        const now = new Date();

        const formatterDate = new Intl.DateTimeFormat('en-US', {
            timeZone: timezone,
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        const formatterTime = new Intl.DateTimeFormat('en-US', {
            timeZone: timezone,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });

        const partsDate = formatterDate.formatToParts(now);
        const partsTime = formatterTime.formatToParts(now);

        const day = partsDate.find(p => p.type === 'weekday').value;
        const month = partsDate.find(p => p.type === 'month').value;
        const date = partsDate.find(p => p.type === 'day').value;
        const year = partsDate.find(p => p.type === 'year').value;

        const hours = partsTime.find(p => p.type === 'hour').value;
        const minutes = partsTime.find(p => p.type === 'minute').value;
        const seconds = partsTime.find(p => p.type === 'second').value;

        document.getElementById('calendarDay').innerText = day;
        document.getElementById('calendarDate').innerText = `${month} ${date}, ${year}`;
        document.getElementById('calendarTime').innerText = `${hours}:${minutes}:${seconds}`;
    }

    updateCalendarWidget();
    setInterval(updateCalendarWidget, 1000);
</script>

<!--- add adjustment -->
<script>
    function AddAdj() {
        $("#PesanError_AddAdj, #BtnReset_AddAdj, #Loading_AddAdj").hide();
        $("#ModalTitle_AddAdj").html("Add Ajustment");

        $('#Form_AddAdj').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_AddAjd').focus();
        });

        //content 
        var IdProjectTransaksiDefault_view = $("#IdProjectTransaksiDefault_view").val();
        $("#IdProject_FormAddAdj").val(IdProjectTransaksiDefault_view).attr("readonly", "readonly");

        var NmProjectTransaksiDefault_view = $("#NmProjectTransaksiDefault_view").val();
        $("#NmProject_FormAddAdj").val(NmProjectTransaksiDefault_view).attr("readonly", "readonly");

        var TglHariIni_view = $("#TglHariIni_view").val();
        $("#TglHariIni_FormAddAdj").val(TglHariIni_view).attr("readonly", "readonly");

        var TglHariIniKata_view = $("#TglHariIniKata_view").val();
        $("#TglHariIniKata_FormAddAdj").val(TglHariIniKata_view).attr("readonly", "readonly");





    }
</script>

<!-- Script anti manual input -->
<script>
    let buffer = '';
    let lastKeyTime = Date.now();
    let typingTimeout = null;

    const SCANNER_THRESHOLD_MS = 50; // Maksimum delay antar karakter (scanner cepat, manual lambat)

    $('#InputQR').on('keydown', function(e) {
        const now = Date.now();
        const timeDiff = now - lastKeyTime;
        lastKeyTime = now;

        // Jika terlalu lama antar input, anggap manual → reset buffer
        if (timeDiff > SCANNER_THRESHOLD_MS) {
            buffer = '';
        }

        clearTimeout(typingTimeout);
        typingTimeout = setTimeout(() => {
            const scannedVal = $('#InputQR').val().trim();
            if (scannedVal.length > 0) {
                submitQR();
                buffer = '';
            }
        }, 100);
    });


    // Blok paste
    $('#InputQR').on('paste', function(e) {
        e.preventDefault();
        return false;
    });

    // Blok spasi & enter manual
    $('#InputQR').on('keydown', function(e) {
        if (e.key === ' ' || e.key === 'Enter') {
            e.preventDefault();
            return false;
        }
    });

    // Blok klik kanan
    $('#InputQR').on('contextmenu', function(e) {
        e.preventDefault();
        return false;
    });
</script>

<!-- create barcode -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#CreateBarcode').click(function() {
            var projectId = $("#IdProjectTransaksiDefault_view").val();
            var tglHariIni = $("#TglHariIni_view").val();
            var TimeZoneServer = $("#TimeZoneServer").val();
            var UmurBarcodeTbm = $("#UmurBarcodeTbm").val();
            var BarcodeAutoRefresh = $("#BarcodeAutoRefresh").val();

            $("#tbmBarcodeArea").html('<i class="fa fa-spinner fa-spin"></i> Loading...');

            $.ajax({
                cache: false,
                type: 'post',
                url: 'Pages/Payroll/PayrollPerProject/Attendance/Save_TbmBarcode.php',
                data: {
                    d_tglHariIni: tglHariIni,
                    d_ZonaWaktu: TimeZoneServer,
                    d_IdEmpProjectLocation: projectId,
                    d_UmurBarcodeTbm: UmurBarcodeTbm,
                    d_BarcodeAutoRefresh: BarcodeAutoRefresh
                },
                success: function(data) {
                    if (data == 'false') {
                        $('#Pesan').html('<div class="callout callout-danger"> Semua filter harus diisi! </div>');
                        $("#ResultIdTbm").hide();
                    } else if (data == 'true') {
                        FetchRecordTbm();
                        $('#Pesan').html('');
                    }

                }
            })

        })
    })
</script>