<div class="row">
    <div class="col-sm">

        <!-- SEARCH AREA -->
        <form id="form_filter" method="post" autocomplete="off">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="form-group">
                        <select class="form-control select2" name="IdProjectIndex" required Id="IdProjectIndex">
                            <option value="" selected disabled>Please select project</option>
                            <?php

                            $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $IdProject = $data_q1['IdProject'];
                                $NmProject = $data_q1['NmProject'];
                                echo "<option value=" . $IdProject . ">" . $NmProject . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                </div>
            </div>
        </form>

        <div id="Pesan"></div>

        <!--RESULT AREA -->
        <div id="list">
            <div class="text-center"><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='60px' width='120px' id="loaderIcon-Broker" style="display:none" /></div>
            <span id="DataList" class="text-left"></span>
        </div>

        <!-- Dropdown/submit select project -->
        <script type="text/javascript">
            $(document).ready(function() {
                $('#IdProjectIndex').change(function() {
                    var IdProjectIndex = $('#IdProjectIndex').val();

                    $("#loaderIcon-Broker").show();

                    $.ajax({
                        cache: false,
                        type: 'post',
                        url: 'Pages/Project/Dashboard/SaveStep1.php',
                        data: {
                            d_IdProjectIndex: IdProjectIndex,
                        },
                        success: function(data) {
                            if (data == 'false') {
                                $('#Pesan').html('<div class="callout callout-danger"> Semua filter harus diisi! </div>');
                                $("#ResultId").hide();
                                $("#loaderIcon-Broker").hide();
                            } else if (data == 'true') {
                                FetchRecord();
                                $('#Pesan').html('');
                            }
                        }
                    })
                })
            })
        </script>

        <!-- fetch data -->
        <script type="text/javascript">
            $(document).ready(function() {
                //menampilkan data saat load
                FetchRecord();
            })
        </script>

        <!-- fetch menampilkan data detail -->
        <script type="text/javascript">
            function FetchRecord() {
                var IdProjectIndex = $('#IdProjectIndex').val();

                $.ajax({
                    cache: false,
                    type: 'post',
                    url: 'Pages/Project/Dashboard/GetDataIndex.php',
                    data: {
                        c_IdProjectIndex: IdProjectIndex,
                    },

                    success: function(data) {
                        if (data != '') {
                            $('#DataList').html(data);
                        }
                    }
                })
            }
        </script>

    </div>
</div>