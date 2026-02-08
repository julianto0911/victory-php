<?php
if (!in_array('9_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <div class="row text-center form-group">

        <div class="col-1">
            <button id="RefreshDo" class="btn btn-xs btn-outline-success" title="Refresh DO" disabled>
                <i class="fa-solid fa-rotate-right" id="RefreshIconDo"></i> Refresh
            </button>
        </div>

        <div class="col-1">
            <div class="custom-control custom-checkbox mb-2">
                <input type="checkbox" id="SelectAllDo" class="custom-control-input custom-control-input-primary">
                <label for="SelectAllDo" class="custom-control-label">Select All</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllDo-h" id="SelectAllDo-h" class="custom-control-input custom-control-input-primary" value="h">
                <label for="SelectAllDo-h" class="custom-control-label">Open</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllDo-a" id="SelectAllDo-a" class="custom-control-input custom-control-input-primary" value="a">
                <label for="SelectAllDo-a" class="custom-control-label">Waiting For PM Approval</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllDo-b" id="SelectAllDo-b" class="custom-control-input custom-control-input-primary" value="b">
                <label for="SelectAllDo-b" class="custom-control-label">Approved</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllDo-c" id="SelectAllDo-c" class="custom-control-input custom-control-input-primary" value="c">
                <label for="SelectAllDo-c" class="custom-control-label">On Order</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllDo-d" id="SelectAllDo-d" class="custom-control-input custom-control-input-primary" value="d">
                <label for="SelectAllDo-d" class="custom-control-label">Full GR</label>
            </div>
        </div>

        <div class="col">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" name="SelectAllDo-f" id="SelectAllDo-f" class="custom-control-input custom-control-input-primary" value="f">
                <label for="SelectAllDo-f" class="custom-control-label">Partial GR</label>
            </div>
        </div>
    </div>

    <hr style="border: 1px solid #6c757d;" class="mt-0">



    <span id="DetailDo"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height="30" width="60" id="loaderIcon-DetailDo" style="display:none;" />

    <script type="text/javascript">
        $(document).ready(function() {

            var IdProject_Default = $('#IdProject_Default').val();
            var storageKey = 'SelectAllDoStatus';

            // Fungsi load data
            function loadDetailDo(Do) {
                $("#loaderIcon-DetailDo").show();
                $("#RefreshIconDo").addClass("fa-spin");

                $.ajax({
                    cache: false,
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Do/index.php',
                    data: {
                        Do: Do, // array Do
                        a_IdProject: IdProject_Default
                    },
                    success: function(data) {
                        $("#DetailDo").html(data);
                        $("#loaderIcon-DetailDo").hide();
                        $("#RefreshIconDo").removeClass("fa-spin");
                    },
                    error: function() {
                        $("#loaderIcon-DetailDo").hide();
                        $("#RefreshIconDo").removeClass("fa-spin");
                        alert("Gagal memuat data!");
                    }
                });
            }

            // Fungsi untuk enable/disable tombol Refresh
            function checkRefreshButtonDo() {
                var anyChecked = $("input[name^='SelectAllDo-']:checked").length > 0;
                $("#RefreshDo").prop("disabled", !anyChecked);
            }

            // Fungsi untuk update tombol + load data + simpan ke localStorage
            function triggerLoadDo() {
                var Do = [];
                var checkedStatus = {};

                $("input[name^='SelectAllDo-']").each(function() {
                    var id = $(this).attr("id");
                    var checked = $(this).is(":checked");
                    checkedStatus[id] = checked;
                    if (checked) {
                        Do.push($(this).val());
                    }
                });

                // Simpan status checkbox ke localStorage
                localStorage.setItem(storageKey, JSON.stringify(checkedStatus));

                checkRefreshButtonDo();

                if (Do.length > 0) {
                    loadDetailDo(Do);
                } else {
                    $("#DetailDo").empty();
                }
            }

            // Restore status dari localStorage
            function restoreCheckboxState() {
                var saved = localStorage.getItem(storageKey);
                if (saved) {
                    var checkedStatus = JSON.parse(saved);
                    $("input[name^='SelectAllDo-']").each(function() {
                        var id = $(this).attr("id");
                        if (checkedStatus.hasOwnProperty(id)) {
                            $(this).prop("checked", checkedStatus[id]);
                        }
                    });
                    // Update "Select All" checkbox juga
                    var total = $("input[name^='SelectAllDo-']").length;
                    var checkedCount = $("input[name^='SelectAllDo-']:checked").length;
                    $("#SelectAllDo").prop("checked", total === checkedCount);
                }
            }

            // Event Select All
            $(document).on("change", "#SelectAllDo", function() {
                var checked = $(this).is(':checked');
                $("input[name^='SelectAllDo-']").prop("checked", checked);
                triggerLoadDo();
            });

            // Event saat checkbox kategori dicentang / dilepas
            $(document).on("change", "input[name^='SelectAllDo-']", function() {
                var total = $("input[name^='SelectAllDo-']").length;
                var checkedCount = $("input[name^='SelectAllDo-']:checked").length;
                $("#SelectAllDo").prop("checked", total === checkedCount);
                triggerLoadDo();
            });

            // Tombol Refresh diklik
            $(document).on("click", "#RefreshDo", function() {
                triggerLoadDo();
            });

            // Saat halaman pertama kali load
            restoreCheckboxState();
            checkRefreshButtonDo();

            // Jalankan load awal jika ada yang sudah tercentang
            if ($("input[name^='SelectAllDo-']:checked").length > 0) {
                triggerLoadDo();
            }

        });
    </script>




<?php
}
?>