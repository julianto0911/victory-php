<!-- BENEFITS ACCOUNT -->
<blockquote class='bg-dark quote-secondary'>
    <dl class="row">
        <dt class="col-sm text-bold"><i>Employee Benefits List</i></dt>
        <dd class="col-sm"></dd>
    </dl>

    <table class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <tr>
                <th></th>
                <th>ID</th>
                <th>Name</th>
                <th class="text-center">Min Salary</th>
                <th class="text-right">Max Salary</th>
                <th class="text-right">% Company</th>
                <th class="text-right">% Employee</th>
                <th class="text-center">Masuk Penghasilan Bruto</th>
                <th>Account</th>
                <th>Bills</th>

            </tr>
        </thead>
        <tbody>
            <?php
            $q6001 = mysqli_query($koneksi, "SELECT
                                            ms_payroll_jaminan.*,
                                            ms_supplier.NmSupplier
                                        FROM
                                            ms_payroll_jaminan 
                                            JOIN ms_supplier ON ms_payroll_jaminan.IdSupplier = ms_supplier.IdSupplier
                                        ");

            while ($data_q6001 = mysqli_fetch_assoc($q6001)) {
                $IdJaminan = $data_q6001['IdJaminan'];
                $NmJaminan = $data_q6001['NmJaminan'];
                $Min = $data_q6001['Min'];
                $Max = $data_q6001['Max'];
                if ($Max == '1000000000000') {
                    $MaxKata = 'No LIMIT';
                } else {
                    $MaxKata = number_format($Max);
                }
                $PersenDibayarPerusahaan = $data_q6001['PersenDibayarPerusahaan'];
                $PersenDibayarEmployee = $data_q6001['PersenDibayarEmployee'];

                $MasukPenghasilanBruto = $data_q6001['MasukPenghasilanBruto'];

                $IdCoaDetailBenefits = $data_q6001['KdCoaDetail'];
                $NmCoaDetailBenefits = isset($coaDbaArray[$IdCoaDetailBenefits]) ? $coaDbaArray[$IdCoaDetailBenefits] : 'Not Found';

                $IdSupplier = $data_q6001['IdSupplier'];
                $NmSupplier = $data_q6001['NmSupplier'];

                $StatusJaminan = $data_q6001['StatusJaminan'];
                if ($StatusJaminan == 'O') {
                    $StatusJaminanKata = '<i class="fa-solid fa-lock-open text-success"></i>';
                } else {
                    $StatusJaminanKata = '<i class="fa-solid fa-lock text-danger"></i>';
                }

                echo "
                    <tr>
                        <td class='text-center'>$StatusJaminanKata</td>
                        <td>$IdJaminan</td>
                        <td>$NmJaminan</td>
                        <td class='text-center'>$Min</td>
                        <td class='text-right'>$MaxKata</td>
                        <td class='text-right'>$PersenDibayarPerusahaan</td>
                        <td class='text-right'>$PersenDibayarEmployee</td>
                        <td class='text-center'>$MasukPenghasilanBruto</td>
                        <td><quote class='text-muted'>$IdCoaDetailBenefits</quote><br>$NmCoaDetailBenefits</td>
                        <td><quote class='text-muted'>$IdSupplier</quote><br>$NmSupplier</td>
                    </tr>
                ";
            }
            ?>
        </tbody>
    </table>

</blockquote>



<!-- PAYROLL PROCCESSING ACCOUNT -->
<blockquote class='bg-dark quote-secondary'>
    <dl class="row">
        <dt class="col-sm text-bold"><i>Employee Payroll Processing Settings</i></dt>
        <dd class="col-sm"></dd>
    </dl>
    <div class="table-responsive p-0">
        <table class="table table-sm table-hover text-nowrap" style="width: 100%;">
            <thead>
                <tr>
                    <th></th>
                    <th>Project ID</th>
                    <th>Project Name</th>
                    <th>Biaya Gaji</th>
                    <th>Biaya Adjustment <i class="fa-solid fa-circle-info text-info" data-placement="top" title="Termasuk force majure, pinalty, tunjangan absen dan general adjustment" style="cursor: pointer; padding-left: 5px; font-size: 16px;"></i></th>
                    <th>Biaya Uang Makan</th>
                    <th>Biaya Lembur</th>
                    <th>Biaya THR</th>
                    <th>Biaya Tunj 21</th>
                    <th>Hutang Jamsostek </th>
                    <th>Hutang Pph 21 </th>
                    <th>Hutang Gaji</th>
                    <th>Bills</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $q6000 = mysqli_query($koneksi, "SELECT
                                                    ms_payroll_coa.IdBills AS IdSupplierPayroll,
                                                    ms_payroll_coa.*,
                                                    tr_project.NmProject,
                                                    ms_supplier.NmSupplier AS NmSupplierPayroll
                                                FROM
                                                    ms_payroll_coa
                                                    JOIN tr_project ON ms_payroll_coa.IdProject = tr_project.IdProject
                                                    JOIN ms_supplier ON ms_payroll_coa.IdBills = ms_supplier.IdSupplier
                                            ");
                while ($data_q6000 = mysqli_fetch_assoc($q6000)) {
                    $StatusPayrollCoa = $data_q6000['StatusPayrollCoa'];
                    if ($StatusPayrollCoa == 'O') {
                        $StatusPayrollCoaKata = '<i class="fa-solid fa-lock-open text-success"></i>';
                    } else {
                        $StatusPayrollCoaKata = '<i class="fa-solid fa-lock text-danger"></i>';
                    }

                    $IdProject = $data_q6000['IdProject'];
                    $NmProject = $data_q6000['NmProject'];
                    $IdCoaBiayaGaji = $data_q6000['CoaBiayaGaji'];
                    $IdCoaAdjustment = $data_q6000['CoaAdjustment'];
                    $IdCoaTunjUm = $data_q6000['CoaTunjUm'];
                    $IdCoaBiayaLembur = $data_q6000['CoaBiayaLembur'];
                    $IdCoaThr = $data_q6000['CoaThr'];
                    $IdCoaTunjTax = $data_q6000['CoaTunjTax'];
                    $IdCoaHutangBpjs = $data_q6000['CoaHutangBpjs'];
                    $IdCoaHutangPajak21 = $data_q6000['CoaHutangPajak'];
                    $IdCoaHutangGaji = $data_q6000['CoaHutangGaji'];

                    $IdSupplierPayroll  = $data_q6000['IdSupplierPayroll'];
                    $NmSupplierPayroll  = $data_q6000['NmSupplierPayroll'];



                    $NmCoaBiayaGaji = isset($coaDbaArray[$IdCoaBiayaGaji]) ? $coaDbaArray[$IdCoaBiayaGaji] : 'Not Found';
                    $NmCoaAdjustment = isset($coaDbaArray[$IdCoaAdjustment]) ? $coaDbaArray[$IdCoaAdjustment] : 'Not Found';
                    $NmCoaTunjUm = isset($coaDbaArray[$IdCoaTunjUm]) ? $coaDbaArray[$IdCoaTunjUm] : 'Not Found';
                    $NmCoaBiayaLembur = isset($coaDbaArray[$IdCoaBiayaLembur]) ? $coaDbaArray[$IdCoaBiayaLembur] : 'Not Found';
                    $NmCoaThr = isset($coaDbaArray[$IdCoaThr]) ? $coaDbaArray[$IdCoaThr] : 'Not Found';
                    $NmCoaTunjTax = isset($coaDbaArray[$IdCoaTunjTax]) ? $coaDbaArray[$IdCoaTunjTax] : 'Not Found';
                    $NmCoaHutangBpjs = isset($coaDbaArray[$IdCoaHutangBpjs]) ? $coaDbaArray[$IdCoaHutangBpjs] : 'Not Found';
                    $NmCoaHutangPajak21 = isset($coaDbaArray[$IdCoaHutangPajak21]) ? $coaDbaArray[$IdCoaHutangPajak21] : 'Not Found';
                    $NmCoaHutangGaji = isset($coaDbaArray[$IdCoaHutangGaji]) ? $coaDbaArray[$IdCoaHutangGaji] : 'Not Found';



                    echo "
                        <tr>
                            <td>$StatusPayrollCoaKata</td>
                            <td>$IdProject</td>
                            <td>$NmProject</td>
                            <td><quote class='text-muted'>$IdCoaBiayaGaji</quote><br>$NmCoaBiayaGaji</td>
                            <td><quote class='text-muted'>$IdCoaAdjustment</quote><br>$NmCoaAdjustment</td>
                            <td><quote class='text-muted'>$IdCoaTunjUm</quote><br>$NmCoaTunjUm</td>
                            <td><quote class='text-muted'>$IdCoaBiayaLembur</quote><br>$NmCoaBiayaLembur</td>
                            <td><quote class='text-muted'>$IdCoaThr</quote><br>$NmCoaThr</td>
                            <td><quote class='text-muted'>$IdCoaTunjTax</quote><br>$NmCoaTunjTax</td>
                            <td><quote class='text-muted'>$IdCoaHutangBpjs</quote><br>$NmCoaHutangBpjs</td>
                            <td><quote class='text-muted'>$IdCoaHutangPajak21</quote><br>$NmCoaHutangPajak21</td>
                            <td><quote class='text-muted'>$IdCoaHutangGaji</quote><br>$NmCoaHutangGaji</td>
                            <td><quote class='text-muted'>$IdSupplierPayroll</quote><br>$NmSupplierPayroll</td>
                        </tr>
                    ";
                }
                ?>
            </tbody>
        </table>
    </div>
</blockquote>
