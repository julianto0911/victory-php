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
                <a data-toggle="modal" data-target="#Form_AddContact" onclick="AddContact();" class="btn btn-info btn-solid btn-xs col-12" > Add Contact Detail</a>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <blockquote class='bg-dark quote-primary'>
                    <table class="table table-sm table-hover" style="width: 100%;" id="TableContactId">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Type</th>
                                <th>Detail</th>
                                <th  class="text-center">As Default</th>
                                <th>Note</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $NoCont = 1;
                                $q61 = mysqli_query($koneksi,"SELECT
                                                                    IdPayrollContact,
                                                                    NmConcactTipe,
                                                                    NoContact,
                                                                    CatContact,
                                                                    AsDefaultContact,
                                                                    StatusContact
                                                                FROM
                                                                    payroll_ms_employee_contact
                                                                WHERE
                                                                    IdEmployee = '".$IdEmployee."'
                                                            ");
                                while($data_q61 = mysqli_fetch_assoc($q61)){
                                    $NmConcactTipe = $data_q61['NmConcactTipe'];
                                    $NoContact = $data_q61['NoContact'];

                                    $AsDefaultContact = $data_q61['AsDefaultContact'];
                                    if($AsDefaultContact == 'y'){
                                        $NmDefaultContact = '<quote class="text-success"><i class="fa-solid fa-square-check"></i></quote>';
                                    }
                                    else if($AsDefaultContact == 'n'){
                                        $NmDefaultContact = '';
                                    }

                                    $CatContact = $data_q61['CatContact'];
                                    $StatusContact = $data_q61['StatusContact'];
                                    if($StatusContact == 'y'){
                                        $StatusContactKata = '<quote class="text-success">ACTIVE</quote>';
                                    }
                                    else {
                                        $StatusContactKata = '<quote class="text-danger">PASSIVE</quote>';    
                                    }

                                    $IdPayrollContact = $data_q61['IdPayrollContact'];                                

                                    ?>
                                        <tr>
                                            <td><?php echo $NoCont; ?></td>
                                            <td><?php echo $NmConcactTipe; ?></td>
                                            <td><?php echo $NoContact; ?></td>
                                            <td class="text-center"><?php echo $NmDefaultContact; ?></td>
                                            <td><?php echo $CatContact; ?></td>
                                            <td class="text-center"><?php echo $StatusContactKata; ?></td>
                                            <td  class="text-center">
                                                <a data-toggle="modal" data-target="#Form_EditContact" onclick="EditContact(<?php echo $NoCont; ?>);" class="btn btn-solid btn-xs btn-warning">Edit</a>
                                                <a data-toggle="modal" data-target="#Form_DelContact" onclick="DelContact(<?php echo $NoCont; ?>);" class="btn btn-solid btn-xs btn-danger">Del</a>
                                            </td>
                                        </tr>

                                        <input type="text" id="IdPayrollContact_View-<?php echo $NoCont; ?>" value="<?php echo $IdPayrollContact; ?>" readonly hidden>
                                        <input type="text" id="NmConcactTipe_View-<?php echo $NoCont; ?>" value="<?php echo $NmConcactTipe; ?>"  readonly hidden>
                                        <input type="text" id="NoContact_View-<?php echo $NoCont; ?>" value="<?php echo $NoContact; ?>" readonly hidden>
                                        <input type="text" id="CatContact_View-<?php echo $NoCont; ?>" value="<?php echo $CatContact; ?>" readonly hidden>
                                        <input type="text" id="AsDefaultContact_View-<?php echo $NoCont; ?>" value="<?php echo $AsDefaultContact; ?>" readonly hidden>
                                        <input type="text" id="StatusContact_View-<?php echo $NoCont; ?>" value="<?php echo $StatusContact; ?>" readonly hidden>

                                    <?php
                                    $NoCont++;
                                }
                            ?>
                        </tbody>
                    </table>
                </blockquote>
            </div>
        </div>
    </div>
</div>

<!-- table properties -->
    <script>
        $(function() {
            $('#TableContactId').DataTable({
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

<!-- add contact -->
    <script>
        function AddContact() {
            $("#PesanError_AddContact, #BtnReset_AddContact, #Loading_AddContact").hide();
            $("#ModalTitle_AddContact").html("Add Contact Detail");
            $('#Form_AddContact').modal({backdrop: 'static', keyboard: false})  

            var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
            $("#IdProject_FormAddContact").val(IdProject_DetailGlobal).attr("readonly","readonly");

            var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
            $("#IdEmployee_FormAddContact").val(IdEmployee_DetailGlobal).attr("readonly","readonly");

            var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
            $("#NmEmployee_FormAddContact").val(NmEmployee_DetailGlobal).attr("readonly","readonly");
        }
    </script>

<!-- edit contact -->
    <script>
        function EditContact(NoCont) {
            $("#PesanError_EditContact, #BtnReset_EditContact, #Loading_EditContact").hide();
            $("#ModalTitle_EditContact").html("Edit Contact Detail");
            $('#Form_EditContact').modal({backdrop: 'static', keyboard: false})  

            var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
            $("#IdProject_FormEditContact").val(IdProject_DetailGlobal).attr("readonly","readonly");

            var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
            $("#IdEmployee_FormEditContact").val(IdEmployee_DetailGlobal).attr("readonly","readonly");

            var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
            $("#NmEmployee_FormEditContact").val(NmEmployee_DetailGlobal).attr("readonly","readonly");


            //konten
            var IdPayrollContact_View = $("#IdPayrollContact_View-"+NoCont).val();
            $("#IdPayrollContact_FormEditContact").val(IdPayrollContact_View).attr("readonly","readonly");

            var NmConcactTipe_View = $("#NmConcactTipe_View-"+NoCont).val();
            $("#NmConcactTipe_FormEditContact").val(NmConcactTipe_View);

            var NoContact_View = $("#NoContact_View-"+NoCont).val();
            $("#NoContact_FormEditContact").val(NoContact_View);

            var CatContact_View = $("#CatContact_View-"+NoCont).val();
            $("#CatContact_FormEditContact").val(CatContact_View);

            var AsDefaultContact_View = $("#AsDefaultContact_View-"+NoCont).val();
            if(AsDefaultContact_View == 'y'){
                $("#AsDefault_FormEditContact").attr("checked", true);
            }
            else {
                $("#AsDefault_FormEditContact").attr("checked", false);
            }

            var StatusContact_View = $("#StatusContact_View-"+NoCont).val();
            $("#StatusContact_FormEditContact").val(StatusContact_View);

        }
    </script>

<!-- del contact -->
    <script>
        function DelContact(NoCont){
            $("#PesanError_DelContact, #BtnReset_DelContact, #Loading_DelContact").hide();
            $("#ModalTitle_DelContact").html("Delete Contact Detail");
            $('#Form_DelContact').modal({backdrop: 'static', keyboard: false})  

            var IdProject_DetailGlobal = $("#IdProject_DetailGlobal").val();
            $("#IdProject_FormDelContact").val(IdProject_DetailGlobal).attr("readonly","readonly");

            var IdEmployee_DetailGlobal = $("#IdEmployee_DetailGlobal").val();
            $("#IdEmployee_FormDelContact").val(IdEmployee_DetailGlobal).attr("readonly","readonly");

            var NmEmployee_DetailGlobal = $("#NmEmployee_DetailGlobal").val();
            $("#NmEmployee_FormDelContact").val(NmEmployee_DetailGlobal).attr("readonly","readonly");


            //konten
            var IdPayrollContact_View = $("#IdPayrollContact_View-"+NoCont).val();
            $("#IdPayrollContact_FormDelContact").val(IdPayrollContact_View).attr("readonly","readonly");

            var NmConcactTipe_View = $("#NmConcactTipe_View-"+NoCont).val();
            $("#NmConcactTipe_FormDelContact").val(NmConcactTipe_View).attr("readonly","readonly");

            var NoContact_View = $("#NoContact_View-"+NoCont).val();
            $("#NoContact_FormDelContact").val(NoContact_View).attr("readonly","readonly");
        }
    </script>