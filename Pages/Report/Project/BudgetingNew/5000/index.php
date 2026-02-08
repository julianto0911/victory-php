<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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
include('../../../../../../Function/DateTigaDigit.php');
include('../../../../../../Function/MixFuncAll.php');


if (!in_array('45_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabSet = 5;
?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Report | Budgeting</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jszip/jszip.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/pdfmake/pdfmake.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/pdfmake/vfs_fonts.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/js/buttons.print.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    </head>

    <body>

        <section class="content">
            <div class="container-fluid">

                <div class="row align-items-center form-group">
                    <div class="col-sm-auto">
                        <div class="form-group mb-0">
                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                <input type="checkbox" class="custom-control-input" id="Validasi<?php echo $TabSet; ?>">
                                <label class="custom-control-label" for="Validasi<?php echo $TabSet; ?>">Show Data</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-auto">
                        <!-- Tombol Refresh -->
                        <button id="RefreshDetail<?php echo $TabSet; ?>" class="btn btn-xs btn-outline-success" title="Refresh Data" disabled>
                            <i class="fa-solid fa-rotate-right" id="RefreshIcon<?php echo $TabSet; ?>"></i> Refresh
                        </button>
                    </div>
                    
                    <div class="col-sm-auto">
                        <small class="text-muted">
                            Last Reload: <span id="LastRefresh<?php echo $TabSet; ?>">-</span>
                        </small>
                    </div>

                    <div class="col"></div>

                    <div class="col text-right">
                        <i class="fa-solid fa-signal text-success"></i> SBA Module
                        <i class="fa-solid fa-signal text-success"></i> SMA Module
                        <i class="fa-solid fa-signal text-success"></i> SSA Module
                        <i class="fa-solid fa-signal text-success"></i> MVB Module
                    </div>

                    <input id="IdProjectHd" value="<?php echo $IdProjectHd; ?>" hidden>
                    <input id="NmProjectHd" value="<?php echo $NmProjectHd; ?>" hidden>
                    <input id="TabSet<?php echo $TabSet; ?>" value="<?php echo $TabSet; ?>" hidden>
                </div>

                <span id="Detail<?php echo $TabSet; ?>"></span>
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30" width="60" id="loaderIcon<?php echo $TabSet; ?>" style="display:none" />
                
                <!-- last refresh -->
                <script>
                    function formatDateTime(dt) {

                        const bulan = [
                            "Jan", "Feb", "Mar", "Apr", "May", "Jun",
                            "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                        ];
                    
                        const pad = n => n.toString().padStart(2,'0');
                    
                        return pad(dt.getDate()) + " " +
                               bulan[dt.getMonth()] + " " +
                               dt.getFullYear() + " " +
                               pad(dt.getHours()) + ":" +
                               pad(dt.getMinutes()) + ":" +
                               pad(dt.getSeconds());
                    }

                </script>

                <script type="text/javascript">
                    $(document).ready(function() {

                        // Fungsi load data
                        function loadDetail<?php echo $TabSet; ?>() {
                            $("#loaderIcon<?php echo $TabSet; ?>").show();
                            $("#RefreshIcon<?php echo $TabSet; ?>").addClass("fa-spin");

                            var NilaiValidasi<?php echo $TabSet; ?> = $("#Validasi<?php echo $TabSet; ?>").is(':checked') ? 1 : 0;
                            var IdProjectHd = $('#IdProjectHd').val();
                            var NmProjectHd = $('#NmProjectHd').val();
                            var TabSet = $('#TabSet<?php echo $TabSet; ?>').val();


                            $.ajax({
                                cache: false,
                                type: 'POST',
                                url: 'Pages/Report/Project/BudgetingNew/5000/indexDt.php',
                                data: {
                                    NilaiValidasi<?php echo $TabSet; ?>: NilaiValidasi<?php echo $TabSet; ?>,
                                    IdProjectHd: IdProjectHd,
                                    NmProjectHd: NmProjectHd,
                                    TabSet: TabSet,
                                },
                                /*
                                success: function(data) {
                                    $("#Detail<?php echo $TabSet; ?>").html(data);
                                    $("#loaderIcon<?php echo $TabSet; ?>").hide();
                                    $("#RefreshIcon<?php echo $TabSet; ?>").removeClass("fa-spin");
                                },
                                */
                                success: function(data) {

                                    $("#Detail<?php echo $TabSet; ?>").html(data);
                                
                                    // == UPDATE LAST REFRESH TIME ==
                                    var now = new Date();
                                    $("#LastRefresh<?php echo $TabSet; ?>").text(formatDateTime(now));
                                
                                    // UI effect
                                    $("#loaderIcon<?php echo $TabSet; ?>").hide();
                                    $("#RefreshIcon<?php echo $TabSet; ?>").removeClass("fa-spin");
                                },
                                error: function() {
                                    $("#loaderIcon<?php echo $TabSet; ?>").hide();
                                    $("#RefreshIcon<?php echo $TabSet; ?>").removeClass("fa-spin");
                                    alert("Gagal memuat data!");
                                }
                            });
                        }

                        // Saat toggle switch berubah
                        $("#Validasi<?php echo $TabSet; ?>").on('change', function() {
                            if ($(this).is(':checked')) {
                                $("#RefreshDetail<?php echo $TabSet; ?>").prop("disabled", false);
                                loadDetail<?php echo $TabSet; ?>();
                            } else {
                                $("#RefreshDetail<?php echo $TabSet; ?>").prop("disabled", true);
                                $("#Detail<?php echo $TabSet; ?>").empty();
                            }
                        });

                        // Klik tombol refresh
                        $("#RefreshDetail<?php echo $TabSet; ?>").on('click', function() {
                            loadDetail<?php echo $TabSet; ?>();
                        });

                    });
                </script>

            </div>
        </section>

    </body>

    </html>
<?php
}
?>