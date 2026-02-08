<div class="row">
    <div class="col text-center">
        <select class="select2" id="IdProjectHd" style="width: 100%;">
            <option value="" hidden disabled selected>SELECT A PROJECT</option>
            <?php

            $q1 = mysqli_query($koneksi, "SELECT
                                                IdProject,
                                                NmProject
                                            FROM
                                                tr_project
                                            WHERE
                                                IdProject not in('14','0')
                                            ORDER BY
                                                IdProject
                                        ");
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdProject = $data_q1['IdProject'];
                $NmProject = $data_q1['NmProject'];

                echo "<option value='$IdProject'>$IdProject - $NmProject</option>";
            }

            ?>
        </select>
    </div>
</div>

<span id="DetailProject"></span>
<img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailProject" style="display:none" />

<script>
    $(document).ready(function() {
        $('#IdProjectHd').change(function() {

            var IdProjectHd = $('#IdProjectHd').val();

            $("#loaderIcon-DetailProject").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Report/Project/BudgetingNew/View_Budgeting_dt.php',
                data: 'IdProjectHd=' + IdProjectHd,
                
                /*
                success: function(data) {
                    $("#DetailProject").html(data);
                    $("#loaderIcon-DetailProject").hide();
                }
                */
                success: function(data) {

                    $("#DetailProject").html(data);
                
                    // RESET STATE EXPAND
                    allExpanded = false;
                
                    // Reset label tombol Expand All
                    $('[id^="ToggleAllCards"]').html('<i class="fas fa-plus"></i> Expand All');
                
                    $("#loaderIcon-DetailProject").hide();
                }


            });
        });
    });
</script>


<!-- expand -->
<script>
    let allExpanded = false;

    // TOGGLE ALL
    $(document).on('click','[id^="ToggleAllCards"]',function(){
    
        const $btn = $(this);
        const cards = $('#DetailProject .card');
    
        if(!cards.length){
            return;
        }
    
        if(!allExpanded){
    
            cards.filter('.collapsed-card').each(function(){
                $(this).CardWidget("expand");
            });
    
            $btn.html('<i class="fas fa-minus"></i> Collapse All');
            allExpanded = true;
    
        } else {
    
            cards.not('.collapsed-card').each(function(){
                $(this).CardWidget("collapse");
            });
    
            $btn.html('<i class="fas fa-plus"></i> Expand All');
            allExpanded = false;
        }
    });

    // SYNC STATE JIKA CARD DIKLIK SATUAN
    $(document).on(
        'expanded.lte.cardwidget collapsed.lte.cardwidget',
        '#DetailProject .card',
        function(){
    
            const cards = $('#DetailProject .card');
            const open  = cards.not('.collapsed-card').length;
    
            allExpanded = (cards.length === open);
    
            $('[id^="ToggleAllCards"]').html(
                allExpanded
                    ? '<i class="fas fa-minus"></i> Collapse All'
                    : '<i class="fas fa-plus"></i> Expand All'
            );
        }
    );

</script>

<!-- expand -->
<script>
    // override collapse behaviour (works for dynamically injected cards)
    $(document).on('click', '[data-card-widget="collapse"]', function(e){
        // stop any other handlers (AdminLTE direct handler) to avoid conflicts
        e.stopImmediatePropagation();
        e.preventDefault();
    
        const $btn = $(this);
        const $card = $btn.closest('.card');
        // target both body and footer so layout behaves like AdminLTE collapse
        const $content = $card.find('.card-body, .card-footer');
    
        // If card currently collapsed (has class) -> expand
        if ($card.hasClass('collapsed-card')) {
            $content.stop(true, true).slideDown(150, function(){
                $card.removeClass('collapsed-card');
                // swap icon if exists
                $btn.find('i').removeClass('fa-plus').addClass('fa-minus');
                // trigger event so other code (like your allExpanded sync) hears it
                $card.trigger('expanded.lte.cardwidget');
            });
        } else {
            // collapse
            $content.stop(true, true).slideUp(150, function(){
                $card.addClass('collapsed-card');
                $btn.find('i').removeClass('fa-minus').addClass('fa-plus');
                $card.trigger('collapsed.lte.cardwidget');
            });
        }
    });
</script>