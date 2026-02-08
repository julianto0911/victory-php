<?php
//mengambil  StatusInputan
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusInputan AS StatusInputan_Global,
                                    NmEmployee AS NmEmployee_Global,
                                    StatusEmployee AS StatusEmployee_Global,
                                    DraftId AS DraftId_Global
                                FROM
                                    payroll_ms_employee
                                WHERE
                                    IdEmployee = '" . $IdEmployee . "' AND
                                    IdProject = '" . $IdProjectDefault . "'
                                ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusInputan_Global = $data_q1['StatusInputan_Global'];
$NmEmployee_Global = $data_q1['NmEmployee_Global'];
$DraftId_Global = $data_q1['DraftId_Global'];

if ($StatusInputan_Global == 'd') {
    $StatusInputan_Global_Kata = ' <span class="right badge badge-danger text-sm col-2"> DRAFT</span>';
} else {
    $StatusInputan_Global_Kata = ' <span class="right badge badge-success text-sm col-2"> APPROVED</span>';
}

$StatusEmployee_Global  = $data_q1['StatusEmployee_Global'];
if ($StatusEmployee_Global == 'A') {
    $StatusEmployee_GlobalKata = '<quote class="text-success"> <i class="fa-solid fa-user-check"></i> Active Employee</quote>   ';
} else if ($StatusEmployee_Global == 'P') {
    $StatusEmployee_GlobalKata = '<quote class="text-warning"> <i class="fa-solid fa-user-slash"></i> Passive Employee</quote>   ';
} else if ($StatusEmployee_Global == 'B') {
    $StatusEmployee_GlobalKata = '<quote class="text-danger"> <i class="fa-solid fa-user-slash"></i> BlackList Employee</quote>   ';
}


/*
    echo 'NmEmployee_Global = '.$NmEmployee_Global.'<br>';
    echo 'IdEmployee = '.$IdEmployee.'<br>';
    echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    echo 'NmEmployee = '.$NmEmployee.'<br>';
    echo 'TabWindow = '.$TabWindow.'<br>';
    echo 'StatusInputan_Global = '.$StatusInputan_Global.'<br>';
    */


?>

<div class="row">
    <div class="col-sm">
        <button type="button" onclick="self.close()" class="btn btn-outline-danger btn-solid btn-xs col-3">Close Window </button>

        <?php
        if ($StatusInputan_Global == 'd' and in_array('136_y', $ValidasiApprove)) {
            echo '<a data-toggle="modal" data-target="#Form_ApproveDetail" onclick="ApproveDetail();" class="btn btn-outline-success btn-xs col-3">Approve Data</a>';
        }
        ?>

    </div>

    <div class="col-sm text-right align-middle">
        <?php echo $StatusInputan_Global_Kata; ?>
    </div>

</div>

<br>

<!-- tab -->
<div class="row">
    <div class="col-sm">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                    <?php
                    //1
                    if ($TabWindow == 1) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">PRIMARY </a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_1" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">PRIMARY </a>
                        </li>
                    <?php
                    }

                    //2
                    if ($TabWindow == 2) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">JOB DESC</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_2" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">JOB DESC</a>
                        </li>
                    <?php
                    }

                    //3
                    if ($TabWindow == 3) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">TAX DATA</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_3" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">TAX DATA</a>
                        </li>
                    <?php
                    }

                    //4
                    if ($TabWindow == 4) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_4" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">DOCUMENTATIONS</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_4" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">DOCUMENTATIONS</a>
                        </li>
                    <?php
                    }

                    //5
                    if ($TabWindow == 5) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_5" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">BANK</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_5" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">BANK</a>
                        </li>
                    <?php
                    }

                    //6
                    if ($TabWindow == 6) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_6" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">CONTACT</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_6" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">CONTACT</a>
                        </li>
                    <?php
                    }

                    //7
                    if ($TabWindow == 7) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_7" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">MEDICAL</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_7" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">MEDICAL</a>
                        </li>
                    <?php
                    }

                    //8
                    if ($TabWindow == 8) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_8" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">SALARY</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_8" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">SALARY</a>
                        </li>
                    <?php
                    }

                    //9
                    if ($TabWindow == 9) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_9" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">LEGAL</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_9" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">LEGAL</a>
                        </li>
                    <?php
                    }
                    //10
                    if ($TabWindow == 10) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_10" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">RECORD</a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#Tab_10" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">RECORD</a>
                        </li>
                    <?php
                    }


                    ?>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <?php
                    //1
                    if ($TabWindow == 1) {
                    ?>
                        <div class="tab-pane fade show active" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                        <?php
                    } else {
                        ?>
                            <div class="tab-pane fade" id="Tab_1" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                            <?php
                        }

                        include 'DetailPrimaryData/index.php';
                            ?>

                            </div>

                            <?php
                            //2
                            if ($TabWindow == 2) {
                            ?>
                                <div class="tab-pane fade show active" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                <?php
                            } else {
                                ?>
                                    <div class="tab-pane fade" id="Tab_2" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <?php
                                }

                                include 'DetailJobDeskData/index.php';
                                    ?>
                                    </div>

                                    <?php
                                    //3
                                    if ($TabWindow == 3) {
                                    ?>
                                        <div class="tab-pane fade show active" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                        <?php
                                    } else {
                                        ?>
                                            <div class="tab-pane fade" id="Tab_3" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                            <?php
                                        }

                                        include 'DetailTaxData/index.php';
                                            ?>
                                            </div>

                                            <?php
                                            //4
                                            if ($TabWindow == 4) {
                                            ?>
                                                <div class="tab-pane fade show active" id="Tab_4" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                <?php
                                            } else {
                                                ?>
                                                    <div class="tab-pane fade" id="Tab_4" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                    <?php
                                                }

                                                include 'DetailDocument/index.php';
                                                    ?>
                                                    </div>

                                                    <?php
                                                    //5
                                                    if ($TabWindow == 5) {
                                                    ?>
                                                        <div class="tab-pane fade show active" id="Tab_5" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                        <?php
                                                    } else {
                                                        ?>
                                                            <div class="tab-pane fade" id="Tab_5" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                            <?php
                                                        }

                                                        include 'DetailBank/index.php';
                                                            ?>
                                                            </div>
                                                            <?php
                                                            //6
                                                            if ($TabWindow == 6) {
                                                            ?>
                                                                <div class="tab-pane fade show active" id="Tab_6" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                                <?php
                                                            } else {
                                                                ?>
                                                                    <div class="tab-pane fade" id="Tab_6" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                                    <?php
                                                                }

                                                                include 'DetailContact/index.php';
                                                                    ?>
                                                                    </div>
                                                                    <?php
                                                                    //7
                                                                    if ($TabWindow == 7) {
                                                                    ?>
                                                                        <div class="tab-pane fade show active" id="Tab_7" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                                        <?php
                                                                    } else {
                                                                        ?>
                                                                            <div class="tab-pane fade" id="Tab_7" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                                            <?php
                                                                        }

                                                                        //include 'DetailDocument/index.php';
                                                                        echo 'UNDER DEVELOPMENT'
                                                                            ?>
                                                                            </div>
                                                                            <?php
                                                                            //8
                                                                            if ($TabWindow == 8) {
                                                                            ?>
                                                                                <div class="tab-pane fade show active" id="Tab_8" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                                                <?php
                                                                            } else {
                                                                                ?>
                                                                                    <div class="tab-pane fade" id="Tab_8" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                                                    <?php
                                                                                }

                                                                                include 'DetailSalary/index.php';
                                                                                    ?>
                                                                                    </div>
                                                                                    <?php
                                                                                    //9 LEGAL
                                                                                    if ($TabWindow == 9) {
                                                                                    ?>
                                                                                        <div class="tab-pane fade show active" id="Tab_9" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                                                        <?php
                                                                                    } else {
                                                                                        ?>
                                                                                            <div class="tab-pane fade" id="Tab_9" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                                                            <?php
                                                                                        }

                                                                                        include 'DetailLegal/index.php';
                                                                                            ?>
                                                                                            </div>
                                                                                            <?php
                                                                                            //10
                                                                                            if ($TabWindow == 10) {
                                                                                            ?>
                                                                                                <div class="tab-pane fade show active" id="Tab_10" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                                                                <?php
                                                                                            } else {
                                                                                                ?>
                                                                                                    <div class="tab-pane fade" id="Tab_10" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                                                                                    <?php
                                                                                                }

                                                                                                include 'DetailRecord/index.php';
                                                                                                    ?>
                                                                                                    </div>

                                                                                                </div>

                                                                                        </div>
                                                                                </div>


                                                                        </div>
                                                                </div>

                                                                <input type="number" id="IdProject_DetailGlobal" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                                                                <input type="text" id="IdEmployee_DetailGlobal" value="<?php echo $IdEmployee; ?>" readonly hidden>
                                                                <input type="text" id="NmEmployee_DetailGlobal" value="<?php echo $NmEmployee; ?>" readonly hidden>
                                                                <input type="text" id="NmProject_DetailGlobal" value="<?php echo $NmProject; ?>" readonly hidden>

                                                                <input type="text" id="DraftId_DetailGlobal" value="<?php echo $DraftId_Global; ?>" readonly hidden>

                                                                <!-- Image slide -->
                                                                <script>
                                                                    $(document).ready(function() {
                                                                        $('.product-image-thumb').on('click', function() {
                                                                            var $image_element = $(this).find('img')
                                                                            $('.product-image').prop('src', $image_element.attr('src'))
                                                                            $('.product-image-thumb.active').removeClass('active')
                                                                            $(this).addClass('active')
                                                                        })
                                                                    })
                                                                </script>

                                                                <!-- approval draft to master -->
                                                                <script>
                                                                    function ApproveDetail() {
                                                                        $("#PesanError_AppDet, #BtnReset_AppDet, #Loading_AppDet").hide();
                                                                        $("#ModalTitle_AppDet").html("Draft Approval");
                                                                        $('#Form_ApproveDetail').modal({
                                                                            backdrop: 'static',
                                                                            keyboard: false
                                                                        }).on('shown.bs.modal', function() {
                                                                            // Fix aria-hidden warning
                                                                            $(this).removeAttr('aria-hidden');
                                                                        });

                                                                        var DraftId_DetailGlobal = $("#DraftId_DetailGlobal").val();
                                                                        $("#DraftId_Form").val(DraftId_DetailGlobal).attr("readonly", "readonly");

                                                                        var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
                                                                        $("#NmEmployee_Form").val(NmEmployee_DetailGlobal).attr("readonly", "readonly");

                                                                        var NmProject_DetailGlobal = $("#NmProject_DetailGlobal").val();
                                                                        $("#NmProject_Form").val(NmProject_DetailGlobal).attr("readonly", "readonly");

                                                                        var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
                                                                        $("#IdProject_Form").val(IdProject_DetailGlobal).attr("readonly", "readonly");
                                                                    }
                                                                </script>