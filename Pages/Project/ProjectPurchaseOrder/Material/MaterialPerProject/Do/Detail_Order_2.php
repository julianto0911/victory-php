<div class="row">
    <div class="col-sm">
        <div class="input-group mb-3">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa-solid fa-copyright"></i></span>
            </div>
            <select class="form-control select2" id="IdMsMerek" required style="width: 90%;">
                <option value="" selected disabled hidden>Choose Item Brand</option>
                <?php
                $q1 = mysqli_query($koneksi, "SELECT IdMsMerek, NmMsMerek FROM ms_inventory_merek WHERE StatusMsMerek = 'y' ORDER BY NmMsMerek");
                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $IdMsMerek = $data_q1['IdMsMerek'];
                    $NmMsMerek = $data_q1['NmMsMerek'];


                    if ($IdMsMerek < 10) {
                        $IdMsMerek_tampil = '00' . $IdMsMerek;
                    } else if ($IdMsMerek < 100) {
                        $IdMsMerek_tampil = '0' . $IdMsMerek;
                    } else {
                        $IdMsMerek_tampil = $IdMsMerek;
                    }


                    echo "<option value=" . $IdMsMerek . ">" . $IdMsMerek_tampil . ' - ' . $NmMsMerek . "</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <input type="text" id="IdProjectDefaultForm_1" value="<?php echo $IdProjectDefaultForm_1; ?>" hidden>
</div>

<div class="form-group" id="Detail_Order_2_1"></div> <!-- MENUJU KE NAMA BARANG -->

<!-- Detail_Order_2_1 -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdMsMerek').change(function() {

            var IdMsMerek = $('#IdMsMerek').val();
            var IdProjectDefaultForm_1 = $('#IdProjectDefaultForm_1').val();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/Detail_Order_2_1.php',
                data: 'IdMsMerek=' + IdMsMerek + '&IdProjectDefaultForm_1=' + IdProjectDefaultForm_1,
                success: function(data) {

                    $("#Detail_Order_2_1").html(data);
                }
            });
        });
    });
</script>

<!-- select2 properties -->
<script>
    $(function() {
        $('.select2').select2({

        })
    })
</script>