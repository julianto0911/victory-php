<?php
if (!in_array('57_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row text-center form-group">

        <div class="col-1">
            <button id="RefreshPurcO" class="btn btn-xs btn-outline-success" title="Refresh PO" disabled>
                <i class="fa-solid fa-rotate-right" id="RefreshIconPurcO"></i> Refresh
            </button>
        </div>

        <div class="col-1">
            <div class="custom-control custom-checkbox mb-2">
                <input type="checkbox" id="SelectAllPurcO" class="custom-control-input custom-control-input-primary">
                <label for="SelectAllPurcO" class="custom-control-label">Select All</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllPurcO-a" id="SelectAllPurcO-a" class="custom-control-input custom-control-input-primary" value="a">
                <label for="SelectAllPurcO-a" class="custom-control-label">Open</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllPurcO-b" id="SelectAllPurcO-b" class="custom-control-input custom-control-input-primary" value="b">
                <label for="SelectAllPurcO-b" class="custom-control-label">Waiting for approval</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllPurcO-c" id="SelectAllPurcO-c" class="custom-control-input custom-control-input-primary" value="c">
                <label for="SelectAllPurcO-c" class="custom-control-label">PO Release</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllPurcO-d" id="SelectAllPurcO-d" class="custom-control-input custom-control-input-primary" value="d">
                <label for="SelectAllPurcO-d" class="custom-control-label">Full Received</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllPurcO-e" id="SelectAllPurcO-e" class="custom-control-input custom-control-input-primary" value="e">
                <label for="SelectAllPurcO-e" class="custom-control-label">Partial Received</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllPurcO-v" id="SelectAllPurcO-v" class="custom-control-input custom-control-input-primary" value="v">
                <label for="SelectAllPurcO-v" class="custom-control-label">Voided</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllPurcO-y" id="SelectAllPurcO-y" class="custom-control-input custom-control-input-primary" value="y">
                <label for="SelectAllPurcO-y" class="custom-control-label">Canceled</label>
            </div>
        </div>
    </div>

    <hr style="border: 1px solid #6c757d;" class="mt-0">

    <span id="DetailPurcO"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30" width="60" id="loaderIcon-DetailPurcO" style="display:none;" />

    <script type="text/javascript">
        $(document).ready(function() {

            var IdProject_Default = $('#IdProject_Default').val();
            var storageKey = 'SelectAllPurcOStatus';

            // Fungsi load data
            function loadDetailPurcO(PurcO) {
                $("#loaderIcon-DetailPurcO").show();
                $("#RefreshIconPurcO").addClass("fa-spin");

                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/index.php',
                    data: {
                        PurcO: PurcO, // array Do
                        a_IdProject: IdProject_Default
                    },
                    success: function(data) {
                        $("#DetailPurcO").html(data);
                        $("#loaderIcon-DetailPurcO").hide();
                        $("#RefreshIconPurcO").removeClass("fa-spin");
                    },
                    error: function() {
                        $("#loaderIcon-DetailPurcO").hide();
                        $("#RefreshIconPurcO").removeClass("fa-spin");
                        alert("Gagal memuat data!");
                    }
                });
            }

            // Fungsi untuk enable/disable tombol Refresh
            function checkRefreshButtonDo() {
                var anyChecked = $("input[name^='SelectAllPurcO-']:checked").length > 0;
                $("#RefreshPurcO").prop("disabled", !anyChecked);
            }

            // Fungsi untuk update tombol + load data + simpan ke localStorage
            function triggerLoadDo() {
                var PurcO = [];
                var checkedStatus = {};

                $("input[name^='SelectAllPurcO-']").each(function() {
                    var id = $(this).attr("id");
                    var checked = $(this).is(":checked");
                    checkedStatus[id] = checked;
                    if (checked) {
                        PurcO.push($(this).val());
                    }
                });

                // Simpan status checkbox ke localStorage
                localStorage.setItem(storageKey, JSON.stringify(checkedStatus));

                checkRefreshButtonDo();

                if (PurcO.length > 0) {
                    loadDetailPurcO(PurcO);
                } else {
                    $("#DetailPurcO").empty();
                }
            }

            // Restore status dari localStorage
            function restoreCheckboxState() {
                var saved = localStorage.getItem(storageKey);
                if (saved) {
                    var checkedStatus = JSON.parse(saved);
                    $("input[name^='SelectAllPurcO-']").each(function() {
                        var id = $(this).attr("id");
                        if (checkedStatus.hasOwnProperty(id)) {
                            $(this).prop("checked", checkedStatus[id]);
                        }
                    });
                    // Update "Select All" checkbox juga
                    var total = $("input[name^='SelectAllPurcO-']").length;
                    var checkedCount = $("input[name^='SelectAllPurcO-']:checked").length;
                    $("#SelectAllPurcO").prop("checked", total === checkedCount);
                }
            }

            // Event Select All
            $(document).on("change", "#SelectAllPurcO", function() {
                var checked = $(this).is(':checked');
                $("input[name^='SelectAllPurcO-']").prop("checked", checked);
                triggerLoadDo();
            });

            // Event saat checkbox kategori dicentang / dilepas
            $(document).on("change", "input[name^='SelectAllPurcO-']", function() {
                var total = $("input[name^='SelectAllPurcO-']").length;
                var checkedCount = $("input[name^='SelectAllPurcO-']:checked").length;
                $("#SelectAllPurcO").prop("checked", total === checkedCount);
                triggerLoadDo();
            });

            // Tombol Refresh diklik
            $(document).on("click", "#RefreshPurcO", function() {
                triggerLoadDo();
            });

            // Saat halaman pertama kali load
            restoreCheckboxState();
            checkRefreshButtonDo();

            // Jalankan load awal jika ada yang sudah tercentang
            if ($("input[name^='SelectAllPurcO-']:checked").length > 0) {
                triggerLoadDo();
            }

        });
    </script>

<?php
}
