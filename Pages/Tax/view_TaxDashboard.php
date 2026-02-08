<div class="row">
    <div class="col-sm-9">
        <div class="row">

            <!-- VAT INCOMING -->
            <div class="col-sm">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h5>VAT Incoming</h5>

                        <?php
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            IdTaxHd
                                                        FROM
                                                            tr_tax_hd
                                                        WHERE
                                                            StatusTaxHd = 'a' 
                                                        ");
                        $JumlahOpen = mysqli_num_rows($q2);

                        $q3 = mysqli_query($koneksi, "SELECT
                                                            IdTaxHd
                                                        FROM
                                                            tr_tax_hd
                                                        WHERE
                                                            StatusTaxHd = 'b' 
                                                        ");
                        $JumlahAllo = mysqli_num_rows($q3);


                        ?>
                        <div class="row">
                            <div class="col-sm">
                                Open
                            </div>
                            <div class="col-sm">
                                : <?php echo number_format($JumlahOpen); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                Allocated
                            </div>
                            <div class="col-sm">
                                : <?php echo number_format($JumlahAllo); ?>
                            </div>
                        </div>

                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-turn-down"></i>
                    </div>
                    <a href="?page=f100&<?php echo ('detail_1=2'); ?>" class="small-box-footer"> Enter <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <!-- VAT OUTGOING -->
            <div class="col-sm">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h5>VAT Outgoing</h5>

                        <?php
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            NoFaktur
                                                        FROM
                                                            tr_fakturpajak
                                                        WHERE
                                                            StatusFaktur = 'O' 
                                                        ");
                        $JumlahOpen = mysqli_num_rows($q2);

                        $q3 = mysqli_query($koneksi, "SELECT
                                                            NoFaktur
                                                        FROM
                                                            tr_fakturpajak
                                                        WHERE
                                                            StatusFaktur = 'U' 
                                                        ");
                        $JumlahUsed = mysqli_num_rows($q3);


                        ?>
                        <div class="row">
                            <div class="col-sm">
                                Available
                            </div>
                            <div class="col-sm">
                                : <?php echo number_format($JumlahOpen); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                Used
                            </div>
                            <div class="col-sm">
                                : <?php echo number_format($JumlahUsed); ?>
                            </div>
                        </div>

                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-turn-up"></i>
                    </div>
                    <a href="?page=f200&<?php echo ('detail_1=2'); ?>" class="small-box-footer"> Enter <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <!-- VAT TRANSACTION -->
            <div class="col-sm">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h5>VAT transaction</h5>

                        <?php

                        $q2 = mysqli_query($koneksi, "SELECT
                                                            IdTaxVatHd
                                                        FROM
                                                            tr_tax_vat_hd
                                                        WHERE
                                                            StatusTaxVatHd != 'e' 
                                                        ");
                        $JumlahOpen = mysqli_num_rows($q2);

                        $q3 = mysqli_query($koneksi, "SELECT
                                                            IdTaxVatHd
                                                        FROM
                                                            tr_tax_vat_hd
                                                        WHERE
                                                            StatusTaxVatHd = 'e' 
                                                    ");

                        $JumlahUsed = mysqli_num_rows($q3) - 1;


                        ?>
                        <div class="row">
                            <div class="col-sm">
                                On Progress
                            </div>
                            <div class="col-sm">
                                : <?php echo number_format($JumlahOpen); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                Completed
                            </div>
                            <div class="col-sm">
                                : <?php echo number_format($JumlahUsed); ?>
                            </div>
                        </div>

                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-retweet"></i>
                    </div>
                    <a href="?page=f400&<?php echo ('detail_1=1'); ?>" class="small-box-footer"> Enter <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm"></div>

            <div class="col-sm"></div>

            <!-- WHT -->
            <div class="col-sm">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h5>WHT</h5>

                        <?php

                        $q2 = mysqli_query($koneksi, "SELECT
                                                            IdTaxPphHd
                                                        FROM
                                                            tr_tax_pph_hd
                                                        WHERE
                                                            StatusTaxPphHd != 'e' 
                                                        ");
                        $JumlahOpen = mysqli_num_rows($q2);

                        $q3 = mysqli_query($koneksi, "SELECT
                                                        IdTaxPphHd
                                                    FROM
                                                        tr_tax_pph_hd
                                                    WHERE
                                                        StatusTaxPphHd = 'e'
                                                    ");

                        $JumlahUsed = mysqli_num_rows($q3);


                        ?>
                        <div class="row">
                            <div class="col-sm">
                                On Progress
                            </div>
                            <div class="col-sm">
                                : <?php echo number_format($JumlahOpen); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                Completed
                            </div>
                            <div class="col-sm">
                                : <?php echo number_format($JumlahUsed); ?>
                            </div>
                        </div>

                    </div>
                    <div class="icon ">
                        <i class="fa-solid fa-retweet"></i>
                    </div>
                    <a href="?page=f300&<?php echo ('detail_1=3'); ?>" class="small-box-footer"> Enter <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

        </div>
    </div>

    <!--- OUTSANDING NOTIF -->
    <div class="col-sm-3">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title text-sm">Outstanding Transactions</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand fa-xs"></i></button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus fa-xs"></i></button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times fa-xs"></i></button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-hover">
                    <tbody>
                        <?php
                        //FROM SALES INVOICE 
                        $q1 = mysqli_query($koneksi, "SELECT
                                                                    tr_inv_hd.IdInvHd
                                                                FROM
                                                                    tr_inv_hd
                                                                WHERE
                                                                    tr_inv_hd.StatusInvHd = 'b'
                                                            ");
                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdInvHd = $data_q1['IdInvHd'];
                        ?>

                            <tr>
                                <td scope="row">
                                    <a href="media?page=d252&<?php echo ('detail_1=' . $IdInvHd . '&detail_2=Tax'); ?>" class="text-white"><?php echo $IdInvHd; ?></a>
                                </td>
                                <td class="text-right"><span class="badge badge-success">SALES INV</span>
                            </tr>
                        <?php
                        }


                        //FROM ASSET DISPOSAL
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_tax_hd.NoReferensi,
                                                            tr_asset_disposal_hd.IdDisposalHd
                                                        from
                                                            tr_tax_hd
                                                            JOIN tr_asset_disposal_hd ON tr_tax_hd.NoDoc = tr_asset_disposal_hd.TransaksiNo
                                                        where
                                                            tr_tax_hd.NoReferensi like 'VUK/ASD/%' AND
                                                            tr_tax_hd.StatusTaxHd = 'a'
                                                        ");

                        while ($data_q2 = mysqli_fetch_assoc($q2)) {
                            $NoReferensi = $data_q2['NoReferensi'];
                            $IdDisposalHd = $data_q2['IdDisposalHd'];

                        ?>

                            <tr>
                                <td scope="row">
                                    <a href="media?page=k211&<?php echo ('detail_1=' . $IdDisposalHd . '&detail_2=2'); ?>" class="text-white"><?php echo $NoReferensi; ?></a>
                                </td>
                                <td class="text-right"><span class="badge badge-success">ASSET DISPOSAL</span>
                            </tr>
                        <?php
                        }


                        //FROM MATERIAL SALES
                        $q3 = mysqli_query($koneksi, "SELECT
                                                            tr_tax_hd.NoReferensi,
                                                            tr_material_sales_hd.IdDraftHd,
                                                            tr_project_setting.PakaiRap
                                                        from
                                                            tr_tax_hd
                                                            JOIN tr_material_sales_hd ON tr_tax_hd.NoDoc = tr_material_sales_hd.IdSalesHd
                                                            JOIN tr_project_setting ON tr_material_sales_hd.IdProject = tr_project_setting.IdProject
                                                        where
                                                            tr_tax_hd.NoDoc like 'VUK/IVM/%' AND
                                                            tr_tax_hd.StatusTaxHd = 'a'
                                                        ");

                        while ($data_q3 = mysqli_fetch_assoc($q3)) {
                            $NoReferensi = $data_q3['NoReferensi'];
                            $IdDraftHd  = $data_q3['IdDraftHd'];
                            $PakaiRap   = $data_q3['PakaiRap'];

                        ?>

                            <tr>
                                <td scope="row">
                                    <a href="media?page=J501&<?php echo ('detail_1=' . $IdDraftHd . '&detail_2=5&detail_3=' . $PakaiRap); ?>" class="text-white"><?php echo $NoReferensi; ?></a>
                                </td>
                                <td class="text-right"><span class="badge badge-success">MATERIAL SALES</span>
                            </tr>
                        <?php

                        }

                        ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>