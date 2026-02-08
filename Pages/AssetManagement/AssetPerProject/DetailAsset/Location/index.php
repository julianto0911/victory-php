<div class="row">
    <div class="col-sm">
        <a data-toggle="modal" data-target="#Form_AddLoc" onclick="AddLoc();" class="btn btn-primary btn-xs col-3">Add/Change</a>
    </div>
</div>

<br>

<?php
if ($IdProjectLokasiAlat) {

?>
    <div class="row text-center">
        <div class="col-sm">
            <h3><i class="fa-solid fa-location-pin"></i> <?php echo '#' . $IdProjectLokasiAlat . ' - ' . $NmProjectLokasiAlat; ?></h3>
        </div>
    </div>

    <br>

    <div class="row">
        <div class="col-sm">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.590339382139!2d106.77875611087845!3d-6.185541493776167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f6fa8a1e1fbd%3A0xcd80fc9eb51a2578!2sVictory%20Utama%20Karya%20Construction%20Company!5e0!3m2!1sen!2sid!4v1746586072832!5m2!1sen!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>

<?php
}
?>

<!-- add spec -->
<script>
    function AddLoc() {
        $("#PesanError_AddLoc, #Loading_AddLoc, #BtnReset_AddLoc").hide();
        $("#ModalTitle_AddLoc").html("Add/Change Location");


        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormAddLoc").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormAddLoc").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormAddLoc").val(NmAsset_view).attr("readonly", "readonly");


        var IdProjectLokasiAlat_view = $("#IdProjectLokasiAlat_view").val();
        $("#IdProjectLokasiAlat_FormAddLoc").val(IdProjectLokasiAlat_view).select2();


    }
</script>