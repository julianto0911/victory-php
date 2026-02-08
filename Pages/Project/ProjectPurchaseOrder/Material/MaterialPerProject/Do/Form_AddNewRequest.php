<div id="Form_AddNewRequest" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddNewRequest"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddNewRequest" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-square-poll-horizontal"></i></span>
                                    </div>
                                    <select class="form-control form-control-sm" id="KdMsCoaProjectHd" required style="width: 80%;">
                                        <option value="" selected disabled>Choose request</option>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT 
                                                                            KdMsCoaProjectHd, NmMsCoaProjectHd 
                                                                        FROM 
                                                                            ms_coa_project_hd 
                                                                        WHERE 
                                                                            KdMsCoaProjectHd not in('" . $CoaHdGakMasuk_1 . "','" . $CoaHdGakMasuk_2 . "','" . $CoaHdGakMasuk_3 . "','" . $CoaHdGakMasuk_4 . "','" . $CoaHdGakMasuk_5 . "') AND 
                                                                            StatusMsCoaProjectHd = 'y' AND
                                                                            KdMsCoaProjectHd = 2
                                                                        ORDER BY 
                                                                            KdMsCoaProjectHd
                                                                        ");

                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $KdMsCoaProjectHd = $data_q2['KdMsCoaProjectHd'];
                                            $NmMsCoaProjectHd = $data_q2['NmMsCoaProjectHd'];
                                            echo "<option value=" . $KdMsCoaProjectHd . ">" . $NmMsCoaProjectHd . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group date" id="reservationdate101" data-target-input="nearest">
                                        <div class="input-group-append" data-target="#reservationdate101" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <input type="text" class="form-control datetimepicker-input form-control-sm" data-target="#reservationdate101" id='TglPasang' placeholder="Install Date" />
                                    </div>
                                </div>
                            </div>

                        </div>

                        <input type="text" id="IdProjectDefaultForm_1" hidden readonly>
                        <input type="number" id="KdMsCoaProjectHd" value="2" hidden readonly>
                        <input type="text" id="PakaiRapDefault_FormAddRequest" hidden readonly>


                        <div class="form-group" id="Detail_Order_Controller"></div> <!-- MENUJU KE CONTROLLER -->

                    </div>

                    <button type="reset" id="BtnReset_AddNewRequest"></button>

                </form>

            </div>

        </div>
    </div>
</div>


<!-- go to controller  -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#KdMsCoaProjectHd').change(function() {

            var KdMsCoaProjectHd = $('#KdMsCoaProjectHd').val();
            var IdProjectDefaultForm_1 = $('#IdProjectDefaultForm_1').val();


            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/Detail_Order_Controller.php',
                data: 'KdMsCoaProjectHd=' + KdMsCoaProjectHd + '&IdProjectDefaultForm_1=' + IdProjectDefaultForm_1,
                success: function(data) {

                    $("#Detail_Order_Controller").html(data);
                }
            });
        });
    });
</script>

<!--  date picker -->
<script>
    $('#reservationdate101').datetimepicker({
        format: 'DD-MM-YYYY',
    });
</script>