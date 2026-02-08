<div class="row">
    <div class="col-sm">
        <div class="row">
            <div class="col-sm">
                <blockquote class='bg-dark quote-secondary'>
                    <dl class="row">
                        <dt class="col-sm-4 text-bold"><?php echo $StatusEmployee_GlobalKata; ?></dt>
                        <dd class="col-sm-8 text-bold"> &nbsp;</dd>
                        <dt class="col-sm-4 text-muted">ID Employee</dt>
                        <dd class="col-sm-8 text-bold"><?php echo $IdEmployee; ?></dd>
                        <dt class="col-sm-4 text-muted">Employee Name</dt>
                        <dd class="col-sm-8 text-bold"><?php echo $NmEmployee_Global; ?></dd>
                    </dl>
                </blockquote>
            </div>


            <div class="col-sm-2">
                <a data-toggle="modal" data-target="#Form_AddBank" onclick="AddBank();" class="btn btn-info btn-solid btn-xs col-12" > Add Bank Detail</a>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <blockquote class='bg-dark quote-primary '>
                            <table class="table-sm table table-hover" id="TableBankId" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Account No</th>
                                        <th>Account Name</th>
                                        <th>Bank</th>
                                        <th>Branch</th>
                                        <th class="text-center">As Default</th>
                                        <th>Notes</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $NoBank = 1;
                                        $q51 = mysqli_query($koneksi,"SELECT
                                                                            payroll_ms_employee_bank.IdEmpBank, 
                                                                            payroll_ms_employee_bank.NoRekening,
                                                                            payroll_ms_employee_bank.NmRekening,
                                                                            payroll_ms_employee_bank.IdBankUmum,
                                                                            ms_bank_umum.NmBankUmum,
                                                                            payroll_ms_employee_bank.NmCabang,
                                                                            payroll_ms_employee_bank.AsDefault,
                                                                            payroll_ms_employee_bank.StatusRekening,
                                                                            payroll_ms_employee_bank.CatCabang
                                                                        FROM
                                                                            payroll_ms_employee_bank,
                                                                            ms_bank_umum
                                                                        WHERE
                                                                            payroll_ms_employee_bank.IdEmployee = '".$IdEmployee."' AND
                                                                            payroll_ms_employee_bank.IdBankUmum = ms_bank_umum.IdBankUmum
                                                                    ");

                                        while($data_q51 = mysqli_fetch_assoc($q51)){
                                            $IdEmpBank = $data_q51['IdEmpBank'];
                                            $NoRekening = $data_q51['NoRekening'];
                                            $NmRekening = $data_q51['NmRekening'];
                                            $NmBankUmum = $data_q51['NmBankUmum'];
                                            $NmCabang = $data_q51['NmCabang'];

                                            $AsDefault = $data_q51['AsDefault'];
                                            if($AsDefault == 'y'){
                                                $NmAsDefault = '<quote class="text-success"><i class="fa-solid fa-square-check"></i></quote>';
                                            }
                                            else if($AsDefault == 'n'){
                                                $NmAsDefault = '';
                                            }

                                            $StatusRekening = $data_q51['StatusRekening'];
                                            if($StatusRekening == 'y'){
                                                $StatusRekeningKata = '<quote class="text-success">ACTIVE</quote>';
                                            }
                                            else {
                                                $StatusRekeningKata = '<quote class="text-danger">PASSIVE</quote>';    
                                            }

                                            $CatCabang = $data_q51['CatCabang'];
                                            $IdBankUmum = $data_q51['IdBankUmum'];



                                            ?>
                                                
                                                <tr>
                                                    <td style="width: 5%;"><?php echo $NoBank; ?></td>
                                                    <td><?php echo $NoRekening; ?></td>
                                                    <td><?php echo $NmRekening; ?></td>
                                                    <td><?php echo $NmBankUmum; ?></td>
                                                    <td><?php echo $NmCabang; ?></td>
                                                    <td class="text-center col-1"><?php echo $NmAsDefault; ?></td>
                                                    <td><?php echo $CatCabang; ?></td>
                                                    <td class="text-center col-1" ><?php echo $StatusRekeningKata; ?></td>
                                                    <td class="text-center">
                                                        <a data-toggle="modal" data-target="#Form_EditBank" onclick="EditBank(<?php echo $NoBank; ?>);" class="btn btn-solid btn-xs btn-warning">Edit</a>
                                                        <a data-toggle="modal" data-target="#Form_DelBank" onclick="DelBank(<?php echo $NoBank; ?>);" class="btn btn-solid btn-xs btn-danger">Del</a>
                                                    </td>
                                                </tr>

                                                <input type="number" id="IdEmpBank_View-<?php echo $NoBank; ?>" value="<?php echo $IdEmpBank; ?>" hidden readonly>
                                                <input type="number" id="IdBankUmum_View-<?php echo $NoBank; ?>" value="<?php echo $IdBankUmum; ?>" hidden readonly>
                                                <input type="number" id="NoRekening_View-<?php echo $NoBank; ?>" value="<?php echo $NoRekening; ?>" hidden readonly>
                                                <input type="text" id="NmRekening_View-<?php echo $NoBank; ?>" value="<?php echo $NmRekening; ?>" hidden readonly>
                                                <input type="text" id="NmCabang_View-<?php echo $NoBank; ?>" value="<?php echo $NmCabang; ?>" hidden readonly>
                                                <input type="text" id="CatCabang_View-<?php echo $NoBank; ?>" value="<?php echo $CatCabang; ?>" hidden readonly>
                                                <input type="text" id="AsDefault_View-<?php echo $NoBank; ?>" value="<?php echo $AsDefault; ?>" hidden readonly>
                                                <input type="text" id="StatusRekening_View-<?php echo $NoBank; ?>" value="<?php echo $StatusRekening; ?>" hidden readonly>

                                            <?php
                                            $NoBank++;
                                        }
                                    ?>
                                        
                                </tbody>
                            </table>
                            <!-- table properties -->

                </blockquote>
            </div>
        </div>

        


    </div>
</div>

<!-- table properties -->
    <script>
        $(function() {
            $('#TableBankId').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": false,
                "autoWidth": true,
                "responsive": true,
            });
        });
    </script>  
 

<!-- add bank -->
    <script>
        function AddBank() {
            $("#PesanError_AddBank, #BtnReset_AddBank, #Loading_AddBank").hide();
            $("#ModalTitle_AddBank").html("Add Bank Detail");
            $('#Form_AddBank').modal({backdrop: 'static', keyboard: false})  

            var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
            $("#IdProject_FormAddBank").val(IdProject_DetailGlobal).attr("readonly","readonly");

            var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
            $("#IdEmployee_FormAddbank").val(IdEmployee_DetailGlobal).attr("readonly","readonly");

            var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
            $("#NmEmployee_FormAddBank").val(NmEmployee_DetailGlobal).attr("readonly","readonly");
        }
    </script>

<!-- edit bank -->
    <script>
        function EditBank(NoBank) {
            $("#PesanError_EditBank, #BtnReset_EditBank, #Loading_EditBank").hide();
            $("#ModalTitle_EditBank").html("Edit Bank Detail");
            $('#Form_EditBank').modal({backdrop: 'static', keyboard: false})  

            var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
            $("#IdProject_FormEditBank").val(IdProject_DetailGlobal).attr("readonly","readonly");

            var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
            $("#IdEmployee_FormEditBank").val(IdEmployee_DetailGlobal).attr("readonly","readonly");

            var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
            $("#NmEmployee_FormEditBank").val(NmEmployee_DetailGlobal).attr("readonly","readonly");


            //konten
            var IdEmpBank_View = $("#IdEmpBank_View-"+NoBank).val();
            $("#IdEmpBank_FormEditBank").val(IdEmpBank_View).attr("readonly","readonly");

            var IdBankUmum_View = $("#IdBankUmum_View-"+NoBank).val();
            $("#IdBankUmum_FormEditBank").val(IdBankUmum_View).select2();

            var NoRekening_View = $("#NoRekening_View-"+NoBank).val();
            $("#NoRekening_FormEditBank").val(NoRekening_View);

            var NmRekening_View = $("#NmRekening_View-"+NoBank).val();
            $("#NmRekening_FormEditBank").val(NmRekening_View);

            var NmCabang_View = $("#NmCabang_View-"+NoBank).val();
            $("#NmCabang_FormEditBank").val(NmCabang_View);

            var CatCabang_View = $("#CatCabang_View-"+NoBank).val();
            $("#CatCabang_FormEditBank").val(CatCabang_View);

           
            var AsDefault_View = $("#AsDefault_View-"+NoBank).val();
            if(AsDefault_View == 'y'){
                $("#AsDefault_FormEditBank").attr("checked", true);
            }
            else {
                $("#AsDefault_FormEditBank").attr("checked", false);
            }

            var StatusRekening_View = $("#StatusRekening_View-"+NoBank).val();
            $("#StatusRekening_FormEditBank").val(StatusRekening_View);

          
        }
    </script>

<!-- edit bank -->
    <script>
        function DelBank(NoBank) {
            $("#PesanError_DelBank, #BtnReset_DelBank, #Loading_DelBank").hide();
            $("#ModalTitle_DelBank").html("Delete Bank Detail");
            $('#Form_DelBank').modal({backdrop: 'static', keyboard: false})  

            var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
            $("#IdProject_FormDelBank").val(IdProject_DetailGlobal).attr("readonly","readonly");

            var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
            $("#IdEmployee_FormDelBank").val(IdEmployee_DetailGlobal).attr("readonly","readonly");

            var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
            $("#NmEmployee_FormDelBank").val(NmEmployee_DetailGlobal).attr("readonly","readonly");


            //konten
            var IdEmpBank_View = $("#IdEmpBank_View-"+NoBank).val();
            $("#IdEmpBank_FormDelBank").val(IdEmpBank_View).attr("readonly","readonly");

            var IdBankUmum_View = $("#IdBankUmum_View-"+NoBank).val();
            $("#IdBankUmum_FormDelBank").val(IdBankUmum_View).attr("readonly","readonly");

            var NmRekening_View = $("#NmRekening_View-"+NoBank).val();
            $("#NmRekening_FormDelBank").val(NmRekening_View).attr("readonly","readonly");

            var NoRekening_View = $("#NoRekening_View-"+NoBank).val();
            $("#NoRekening_FormDelBank").val(NoRekening_View).attr("readonly","readonly");
        }
    </script>