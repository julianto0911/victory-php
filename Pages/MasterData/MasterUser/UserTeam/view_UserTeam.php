<?php 

function findTeams($teams, $projectID,$userID){
    foreach ($teams as $team) {
        if ($team['project_id'] == $projectID && $team['user_id'] == $userID) {
            return "checked";
        }
    }
    return "";
}
?>

<div class="card">
    <div class="card-body">
        <div class='row'>
            <div class="col">
                User Id : <?php echo $UserIdTable; ?>
            </div>
            <div class="col">
                Name : <?php echo $UserNameTable; ?>
            </div>
        </div>
    </div>
</div>

<input id="UserIdPilih" value="<?php echo $UserIdTable; ?>" hidden>

<div class="card">
    <div class="card-body">
        <div class="row ">
            <?php 
            foreach ($projects as $project) {
                $IdProject = $project['id'];
                $NmProject = $project['name'];

                $Check = findTeams($teams, $IdProject, $UserIdTable);  

                echo '<div class="col-6 form-group">';
                echo '  <div class="custom-control custom-checkbox">';
                echo '      <input class="custom-control-input checkbox-project" type="checkbox" id="IdProject_Form-' . $IdProject . '" value="' . $IdProject . '" ' . $Check . '>';
                echo '      <label for="IdProject_Form-' . $IdProject . '" class="custom-control-label">' . $IdProject . '-' . $NmProject . '</label>';

                echo "
                        <span id='Note_Access-$IdProject'></span> 
                        <img src='<?php echo IMAGES_BASE_PATH; ?>/loader.gif' height='30px' width='60px' id='loaderIcon-Access-$IdProject; ?>' style='display:none' />
                    ";
                echo '  </div>';
                echo '</div>';
            ?>
                <script type="text/javascript">
                    $(document).ready(function() {
                        $("#IdProject_Form-<?php echo $IdProject; ?>").on('change', function() {
                            var IdProjectPilih = $('#IdProject_Form-<?php echo $IdProject; ?>').val();
                            var UserIdPilih = $('#UserIdPilih').val();

                            if ($(this).is(':checked')) {
                                var NilaiValidasi_Access = 1;
                            } else {
                                var NilaiValidasi_Access = 0;
                            }

                            $("#loaderIcon-Access-<?php echo $IdProject; ?>").show();

                            $.ajax({
                                type: 'POST',
                                url: 'Pages/MasterData/MasterUser/UserTeam/SaveTeam.php',
                                data: 'NilaiValidasi_Access=' + NilaiValidasi_Access + '&IdProjectPilih=' + IdProjectPilih + '&UserIdPilih=' + UserIdPilih,
                                success: function(data) {

                                    $("#Note_Access-<?php echo $IdProject; ?>").html(data);
                                    $("#loaderIcon-Access-<?php echo $IdProject; ?>").hide();
                                }
                            });
                        });
                    });
                </script>

            <?php
            }

            ?>
        </div>
    </div>
</div>