<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Documentation</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>

    <div class="card-body">

        <?php
        if ($StatusSalesHd == 'e') {
            echo "
                    <div class='row form-group'>
                        <div class = 'col-6'><i class='fa-solid fa-square-caret-right text-info'></i> Proforma Inv</div>
                        <div class = 'col-6 text-right'><a href='Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Report/SalesInvoice?" . ('detail_1=' . $IdDraftHd . '&detail_2=Pro') . "' rel='noopener' target='tabInv'>Show</a></div>
                    </div>
                ";
        }

        if ($StatusSalesHd == 'f' or $StatusSalesHd == 'g') {
            echo "
                    <div class='row form-group'>
                        <div class = 'col-6'><i class='fa-solid fa-square-caret-right text-info'></i> Proforma Inv</div>
                        <div class = 'col-6 text-right'><a href='Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Report/SalesInvoice?" . ('detail_1=' . $IdDraftHd . '&detail_2=Pro') . "' rel='noopener' target='tabInv'>Show</a></div>
                    </div>

                    <div class='row form-group'>
                        <div class = 'col-6'><i class='fa-solid fa-square-caret-right text-info'></i> Sales Inv</div>
                        <div class = 'col-6 text-right'><a href='Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Report/SalesInvoice?" . ('detail_1=' . $IdDraftHd . '&detail_2=Inv') . "' rel='noopener' target='tabInv'>Show</a></div>
                    </div>
                ";
        }
        ?>

    </div>
</div>