<div class="row">
    <!-- Item List -->
    <div class="col-sm">
        <!-- input barang -->

        <?php
        //echo 'StatusStockOutCek = ' . $StatusStockOutCek . '<br>';
        if ($StatusStockOutCek == 'a') {
        ?>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <select class="select2 form-control" id="IdMsMerek_AddKeluarMaterial" style="width: 100%;">
                                    <option value="" hidden selected disabled>Brand</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdMsMerek, NmMsMerek FROM ms_inventory_merek WHERE StatusMsMerek = 'y' ORDER BY NmMsMerek");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdMsMerek = $data_q1['IdMsMerek'];
                                        $NmMsMerek = $data_q1['NmMsMerek'];

                                        if ($IdMsMerek <= 9) {
                                            $IdMsMerek_Code = '00' . $IdMsMerek;
                                        } else if ($IdMsMerek <= 99) {
                                            $IdMsMerek_Code = '0' . $IdMsMerek;
                                        } else {
                                            $IdMsMerek_Code = $IdMsMerek;
                                        }

                                        echo "<option value=" . $IdMsMerek . ">" . $IdMsMerek_Code . " - " . $NmMsMerek . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm">
                            <span id="Detail_AddKeluarMaterial_0"></span>
                            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-AddKeluarMaterial_0" style="display:none" />
                        </div>
                    </div>

                </div>
            </div>
        <?php
        }
        ?>

        <!-- detail barang -->
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            ITEM DETAIL
                        </div>
                    </div>
                </div>

                <div id="list">
                    <div id="DataList"></div>
                </div>
            </div>
        </div>
    </div>


    <div class="col-sm-4">

        <!-- pengambil -->
        <div class="card col-12">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            PENGAMBIL BARANG
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <div class="progress progress-xxs">
                                <div class="progress-bar bg-danger progress-bar-striped" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                if ($StatusStockOutCek == 'a') {
                ?>
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <?php
                                if ($IdEmployeeCek == '') {
                                    //belum ada foto barang
                                ?>
                                    <select class="form-control select2 form-control-sm" id="IdEmployee" required style="width: 100%;" name="IdEmployee">
                                        <option value="" hidden selected disabled>Select one</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdEmployee, NmEmployee FROM payroll_ms_employee WHERE StatusEmployee = 'A' AND IdProject = '" . $IdProject . "' ORDER BY NmEmployee");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdEmployee = $data_q1['IdEmployee'];
                                            $NmEmployee = $data_q1['NmEmployee'];
                                            echo "<option value=" . $IdEmployee . ">" . $IdEmployee . "-" . $NmEmployee . "</option>";
                                        }
                                        ?>
                                    </select>
                                <?php
                                } else {
                                    //sudah ada foto barang
                                ?>
                                    <select class="form-control select2 form-control-sm" id="IdEmployee" required style="width: 100%;" name="IdEmployee">
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdEmployee, NmEmployee FROM payroll_ms_employee WHERE StatusEmployee = 'A' AND IdProject = '" . $IdProject . "' ORDER BY NmEmployee");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdEmployee = $data_q1['IdEmployee'];
                                            $NmEmployee = $data_q1['NmEmployee'];

                                            if ($IdEmployeeCek == $IdEmployee) {
                                                echo "<option value=" . $IdEmployee . " selected>" . $IdEmployee . "-" . $NmEmployee . "</option>";
                                            } else {
                                                echo "<option value=" . $IdEmployee . ">" . $IdEmployee . "-" . $NmEmployee . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>

                <div id="FotoDiv">
                    <?php
                    if ($IdEmployeeCek != '') {
                    ?>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <?php
                                    if ($FotoEmployeeCek == 'pdf' or $FotoEmployeeCek == 'PDF') {
                                    ?>
                                        <embed type="application/pdf" src="<?php echo $FileLokasiEmployeeCek; ?>/<?php echo $FotoEmployeeCek; ?>" class="col-sm" height="400px"></embed>
                                    <?php
                                    } else {
                                    ?>
                                        <img src="<?php echo $FileLokasiEmployeeCek; ?>/<?php echo $FotoEmployeeCek; ?>" width="100%">
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>

                <span id="DetailEmployee"></span>
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailEmployee" style="display:none" />
            </div>
        </div>

        <!-- document foto pengambilan-->
        <div class="card col-12">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        FOTO SAAT PENGAMBILAN BARANG
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <div class="progress progress-xxs">
                                            <div class="progress-bar bg-danger progress-bar-striped" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <?php
                            if ($FotoPengambilCek != '') {
                            ?>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <?php

                                            $fileType = pathinfo($FotoPengambilCek, PATHINFO_EXTENSION);

                                            if ($fileType == 'pdf' or $fileType == 'PDF') {
                                            ?>
                                                <embed type="application/pdf" src="UploadFile/Logistik/PengeluaranBarang/Pengambil/<?php echo $IdProject; ?>/<?php echo $FotoPengambilCek; ?>" class="col-sm" height="400px"></embed>
                                            <?php
                                            } else {
                                            ?>
                                                <img src="UploadFile/Logistik/PengeluaranBarang/Pengambil/<?php echo $IdProject; ?>/<?php echo $FotoPengambilCek; ?>" width="100%">
                                            <?php
                                            }

                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                if ($StatusStockOutCek == 'a') {
                                ?>
                                    <div class="row">
                                        <div class="col-sm">
                                            <div class="form-group">
                                                <div class="input-group small">
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" id="FotoPengambilan" name="FotoPengambilan">
                                                        <label class="custom-file-label" for="Doc_1">Upload Document or Foto(Optional)</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                }
                            } else {
                                ?>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <div class="input-group small">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="FotoPengambilan"  name="FotoPengambilan">
                                                    <label class="custom-file-label" for="Doc_1">Upload Document or Foto(Optional)</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- keterangan -->

        <div class="card col-12">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <?php
                        if ($StatusStockOutCek == 'a') {
                        ?>
                            <div class='form-group'>
                                <?php
                                if ($KetHeaderCek == '') {
                                    echo '<textarea class="form-control form-control-sm" id="KetHeader" placeholder="Keterangan Header (Optional)" name="KetHeader"></textarea>';
                                } else {
                                    echo '<textarea class="form-control form-control-sm" id="KetHeader" name="KetHeader">' . $KetHeaderCek . '</textarea>';
                                }
                                ?>
                            </div>
                        <?php
                        } else {
                            echo $KetHeaderCek;
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>


<input type="text" id="StatusStockOutCek_Default" value="<?php echo $StatusStockOutCek; ?>" readonly hidden>


<!-- detail employee foto -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdEmployee').change(function() {

            var IdEmployee = $('#IdEmployee').val();
            var IdProject = $('#IdProject').val();

            $("#loaderIcon-DetailEmployee").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PengeluaranMaterial/Detail_Employee.php',
                data: 'IdEmployee=' + IdEmployee + '&IdProject=' + IdProject,
                success: function(data) {

                    $("#DetailEmployee").html(data);
                    $("#loaderIcon-DetailEmployee").hide();
                }
            });
        });
    });
</script>

<!-- image upload size -->
<style>
    .custom-file-label {
        height: 30px;
    }
</style>

<!-- Item Brand -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdMsMerek_AddKeluarMaterial').change(function() {

            var IdMsMerek_AddKeluarMaterial = $('#IdMsMerek_AddKeluarMaterial').val();
            var IdProject_AddKeluarMaterial = $('#IdProject').val();

            $("#loaderIcon-AddKeluarMaterial_0").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PengeluaranMaterial/Detail_AddKeluarMaterial_0.php',
                data: 'IdMsMerek_AddKeluarMaterial=' + IdMsMerek_AddKeluarMaterial + '&IdProject_AddKeluarMaterial=' + IdProject_AddKeluarMaterial,
                success: function(data) {

                    $("#Detail_AddKeluarMaterial_0").html(data);
                    $("#loaderIcon-AddKeluarMaterial_0").hide();
                }
            });
        });
    });
</script>

<!-- fetch data -->
<script type="text/javascript">
    $(document).ready(function() {
        //menampilkan data saat load
        FetchRecord();
    })
</script>


<!-- get data -->
<script type="text/javascript">
    //fetch menampilkan data detail
    function FetchRecord() {
        var b_IdProject = $('#IdProject').val();
        var b_IdProjectStockOut = $('#IdProjectStockOut').val();
        var b_StatusStockOutCek = $('#StatusStockOutCek_Default').val();



        $.ajax({
            type: 'post',
            url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PengeluaranMaterial/GetDataItem.php',
            data: {
                b_IdProject: b_IdProject,
                b_IdProjectStockOut: b_IdProjectStockOut,
                b_StatusStockOutCek: b_StatusStockOutCek,
            },

            success: function(data) {
                if (data != '') {
                    $('#DataList').html(data);
                }
            }
        })
    }
</script>