<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>App Info</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid"></div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class='col-12'>
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <h5>Program Update Log</h5>
                            </div>
                            <br>
                            <div class="row">
                                <ul>
                                    <li><b>18 Des 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Transaksi Project Alat sewa</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Transaksi HO Alat sewa</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Transaksi Ho Material Access</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Transaksi Project Material Access & Dipisah Menu</li>
                                            <li><span class="right badge badge-primary text-xs">NEW </span> Input Manual Asset</li>
                                        </ul>
                                    </li>

                                    <br>
                                    <li><b>12 Des 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Penambahan Coa Header 6000 (Staft project)</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Update Rap index</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>05 Des 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Bill Of Quantity dirubah dari bobot ke harga satuan. bobot dihitung otomatis</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>29 Nov 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> User ID Join to Telegram BOT Channel</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Connecting Prelim to telegram BOT</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Pemisahan prelim project side menjadi submodule sendiri(karena hasil test lemot)</li>
                                            <li><span class="right badge badge-success text-xs">UPDATE </span> Penggabungan semua transaksi prelim(Orderlist, reimburse, finance dan task)</li>
                                            <li><span class="right badge badge-success text-xs">UPDATE </span> Create detail user access (Per pages/Per action button) </li>
                                        </ul>
                                    </li>

                                    <br>
                                    
                                    <li><b>28 Nov 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Pembuatan BOT notifikasi realtime pada telegram</li>
                                            <li>
                                                <span class="right badge badge-primary text-xs">UPDATE </span> SPK Upah<br>
                                                <quote class="text-muted">
                                                    <ul>
                                                        <li>Perapihan angka pembulatan untuk keperluan accounting</li>
                                                        <li>Sudah bisa reject approval spk</li>
                                                        <li>Kumpulkan transaksi realtime untuk SPK,Logistik,Finance,Document, dan Task dalam 1 transaksi/PO.</li>
                                                        <li>Menambahkan uraian pekerjaan pada spk detail</li>
                                                        <li>Connecting Upah dengan BOT telegram(realtime saat posting, approve dan new task)</li>
                                                        <li>Generate Certificate of payment upah (Otomatis terbentuk saat approval opname)</li>
                                                        <li>Compress all upload data/dpcument</li>
                                                        <li>Menambahkan upload document bentuk pdf</li>
                                                    </ul>
                                                </quote>
                                            </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Perubahan Format bobot Bill Of Quantity (4 digit dibelakang koma menjadi 8 digit)</li>
                                        </ul>
                                    </li>

                                    <br>


                                    <li><b>23 Nov 2023</b>
                                        <ul>
                                            <li>
                                                <span class="right badge badge-primary text-xs">UPDATE </span> SPK Subkon<br>
                                                <quote class="text-muted">
                                                    Credit note untuk subkon.<br>
                                                    Credit note compress document dan bisa upload pdf.<br>
                                                    Generate Certificate of payment subkon (Otomatis terbentuk saat approval opname).<br>
                                                    Kumpulkan transaksi realtime untuk SPK,Logistik,Finance,Document, dan Task dalam 1 transaksi/PO.
                                                </quote>
                                            </li>
                                            
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>22 Nov 2023</b>
                                        <ul>
                                            <li>
                                                <span class="right badge badge-primary text-xs">UPDATE </span> SPK Material Monitoring<br>
                                                <quote class="text-muted">
                                                    Report ketika close : PO original dan Po revised. Po Asli tidak hilang<br>
                                                    Compress document Spk.<br>
                                                    Kumpulkan transaksi realtime untuk PO,Logistik,Finance,Document, dan Task dalam 1 transaksi/PO.
                                                </quote>
                                            </li>
                                            <li>
                                                <span class="right badge badge-primary text-xs">UPDATE </span> Logistics<br>
                                                <quote class="text-muted">
                                                    Compress size document Logistics.
                                                </quote>
                                            </li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>15 Nov 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Preparing Online server for Live Transactions</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>13 Nov 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Grouping transaksi Material</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Grouping transaksi Subkontraktor</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>6 Nov 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Finance CashBank ( Upah order connection )</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Finance CashBank ( Subkon order connection )</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>6 Nov 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Asset Management Dashboard</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>30 Oct 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Sewa asset database</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Master Alat</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Head Office Alat module ( PPN, PPH, Bea, Other Cost, MultiCurrency, Term of Payment, Upload document)</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Branch Alat tab module ( Upload document)</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Fixed asset database</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Finance CashBank ( Alat order connection )</li>
                                        </ul>
                                    </li>

                                    <br>
                                    <li><b>22 Oct 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Finance CashBank ( Prelim order connection )</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>17 Oct 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Personal Dashboard ( Task Job List added )</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Finance CashBank ( Material order connection )</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Material Order (Tax component, Term of payment, Comparasion to Dpp added)</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>12 Oct 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master Barang double filter (loading berat solved)</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>11 Oct 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Project / Project Properties / Bill Of Quantity</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Project / Project Properties / Scheduling</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Project / Progress / Work</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Finance / Cash & Bank Dashboard</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Finance / Invoicing / Project</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Report / Project / Payment Progress</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>22 Sept 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-warning text-xs">DATABASE </span> Import database master barang per request debydinar4 19/09/2023 09:39:13</li>
                                            <li><span class="right badge badge-warning text-xs">DATABASE </span> Import database master barang per request gracedana8 22/09/2023 12:25:00</li>
                                            <li><span class="right badge badge-warning text-xs">DATABASE </span> Import database master barang per request debydinar4 22/09/2023 12:10:00</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Project Properties / Bill Of Quantity</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Project / Project Progress</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Finance / Invoicing</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Project Properties / Scheduling</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>18 Sept 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-warning text-xs">BIZNET SERVER </span> Synchronize apache, mysql, linux version </li>
                                            <li><span class="right badge badge-warning text-xs">DATABASE </span> Import database master barang per request gracedana8 18/09/2023 12:09:01</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Project / Project Properties / Bill Of Quantity</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>12 Sept 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Master / Project / Project Side - Penerimaan Barang Transaction Added</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Report / Inventory / StockCard Detail Added</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Report / Inventory / StockCard Gabungan Added</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Project / Project Side - Main Menu Updated Access privilege</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Project / Project Side - Penerimaan Barang Tab Updated Access privilege</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Project / Project Side - Pengeluaran Barang Tab Updated Access privilege</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Project / Project Side - kartu Stock Tab Updated Access privilege</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Head Office / Preliminaries Updated Access privilege</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Head Office / Materials Updated Access privilege</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Head Office / Upah Updated Access privilege</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Head Office / Subkon Updated Access privilege</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Head Office / Alat Updated Access privilege</li>
                                        </ul>
                                    </li>
                                    
                                    <br>

                                    <li><b>07 Sept 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-warning text-xs">DATABASE </span> Repair data excel import</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Project / Materials / Master Vendors Updated Access privilege</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Project / Upah / Tukang Updated Access privilege </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Project List Updated Access privilege </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Project Properties / Documentation Updated Access privilege </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Budgeting / Rap Index Updated Access privilege </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Budgeting / Rap Conversion Updated Access privilege </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Project  Updated Access privilege </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Project - Prelim Tab Updated Access privilege </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Project - Material Tab  Updated Access privilege </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Project - Upah Tab  Updated Access privilege </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Project - Subkon Tab  Updated Access privilege </li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Project / Transaction / Project - Alat Tab  Updated Access privilege </li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>06 Sept 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-warning text-xs">SERVER </span> Migrasi ke live server. </li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>04 Sept 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Project/Budgeting/Rap Conversion</quote> New sub-module added</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Menambahkan budget pada penabahan pekerjaan subkon</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>28 Agust 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>MasterData/Project/Setting/Term&Cond</quote> new master added</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Projects/PurchaseOrder/ProjectSide/Do Monitoring</quote> Alat Tab added</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> <quote class='text-warning'>Projects/PurchaseOrder/HeadOffice/Alat</quote> Closing PO</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / User Account updated</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / User Access updated</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Setting / Project Chart Of Account Updated</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Setting / Type of Documentations Updated</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Preliminaries / Expenses Updated</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Materials / Merek Updated</li>
                                            <li><span class="right badge badge-primary text-xs">UPDATE </span> Master / Materials / Barang Updated</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>21 Agust 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Projects/PurchaseOrder/HeadOffice/Alat</quote> New submodule Added ( On Progress )</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> Membuat Setting kategori pekerjaan mandor yang terhubung dengan payoff, closeing periode</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> Max input untuk Opname SPK upah (Request Per Meeting 14/08/2023/Ms.Wini) Done</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> Closing SPK Subcon untuk HO dan Project Added</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>14 Agust 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Projects/PurchaseOrder/ProjectSide/Subcontractor</quote> New Subtab Added</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> Digital Sign Mapping</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>Projects/PurchaseOrder/HeadOffice/Subcontractor</quote> draft, komparasi, hitung bersama, final spk</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>6 Agust 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Projects/PurchaseOrder/HeadOffice/Subcontractor</quote> New submodule Added ( On Progress )</li>
                                            <li><span class="right badge badge-secondary text-xs">Revised </span> Retensi SPK upah dibuat fix 5% (Request Per Meeting 31/07/2023/Ms.Wini) Done</li>
                                            <li><span class="right badge badge-secondary text-xs">Revised </span> Tambahkan jumlah pekerja di spk upah, opname mandor, dan buat rasio per tukang sebagai keterangan (Request Per Meeting 31/07/2023/Ms.Wini) Done</li>     
                                            <li><span class="right badge badge-secondary text-xs">Revised </span> Rubah opname upah dari volume base menjadi bisa progress dan bisa volume (Request Per Meeting 31/07/2023/Ms.Wini) Done</li>  
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>Projects/PurchaseOrder/Project/Do Monitoring/</quote> Delete detail opname Added</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>Projects/PurchaseOrder/Project/Do Monitoring/</quote> Close SPK Added</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>Projects/PurchaseOrder/Project/Do Monitoring/</quote> Credit Note mandor Added</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>Projects/PurchaseOrder/Project/HoSide/Upah</quote> RAP upah Budget view Added</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>31 July 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Projects/PurchaseOrder/HeadOffice/Upah</quote> New submodule Added</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Projects/PurchaseOrder/Project/Do Monitoring/</quote> Upah Tab Added</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Projects/MasterData/Project/Upah/</quote> Master Tukang Add Added</li>
                                            <li><span class="right badge badge-danger text-xs">Bugs Fixed </span>All Module : Table view fixed</li>
                                            <li><span class="right badge badge-secondary text-xs">Revised </span> <quote class='text-warning'>Projects/PurchaseOrder/HeadOffice/Preliminaries </quote> Show Validation of RAP by Project Manager prelim approval(Request Per Meeting 17/07/2023/Ms.Tika) Done</li>        
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>17 July 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Projects/PurchaseOrder/ProjectSide</quote> New tab Preliminaries Added</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Projects/PurchaseOrder/HeadOffice/Preliminaries</quote> Added</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>Link ext removed</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>Change Doc number for material purchase order (PUR -> MPO)</li>
                                            <li><span class="right badge badge-danger text-xs">Bugs Fixed </span> <quote class='text-warning'>Project/PurchaseOrder/ProjectSide</quote> Material tab : save,edit,approve button</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>10 July 2023</b>
                                        <ul>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>MasterData/Inventory/Master Vendors</quote> Added</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>MasterData/Project/Preliminaries</quote> Added</li>
                                            <li><span class="right badge badge-success text-xs">NEW </span> <quote class='text-warning'>Projects/PurchaseOrder/ProjectSide</quote> New tab Preliminaries ( on progress )</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>MasterData/Inventory/MasterBarang</quote> agar coa yang keluar hanya coa material saja</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>MasterData/Project/ChartOfAccount</quote> Button Update</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>MasterData/Project/TypeOfDocumentations</quote> Button Update</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>MasterData/Inventory/MasterBarang</quote> View Button Removed</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>Project/ProjectList</quote> Button Update, View Button removed</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>Project/ProjectRap/Budgeting</quote> Button Update</li>
                                            <li><span class="right badge badge-primary text-xs">Update </span> <quote class='text-warning'>Project/Logistics/ProjectSide</quote> Button Update</li>
                                            <li><span class="right badge badge-danger text-xs">Bugs Fixed </span> <quote class='text-warning'>MasterData/Project/TypeOfDocumentations</quote> Save new data error problem</li>
                                            <li><span class="right badge badge-danger text-xs">Bugs Fixed </span> <quote class='text-warning'>MasterData/Inventory/MasterBarang</quote> Add&Edit data Select Dark-mode are fixed</li>
                                            <li><span class="right badge badge-danger text-xs">Bugs Fixed </span> <quote class='text-warning'>Project/ProjectProperties/ProjectDocumentations</quote> Add&Edit data Select Dark-mode are fixed</li>
                                            <li><span class="right badge badge-danger text-xs">Bugs Fixed </span> <quote class='text-warning'>Project/ProjectRap/Budgeting</quote> Add&Edit data Select Dark-mode are fixed</li>
                                            <li><span class="right badge badge-danger text-xs">Bugs Fixed </span> <quote class='text-warning'>Project/ProjectRap/Budgeting</quote> table search @tab are fixed</li>
                                            <li><span class="right badge badge-danger text-xs">Bugs Fixed </span> <quote class='text-warning'>Project/PurchaseOrder/ProjectSide</quote> Add&Edit data Select Dark-mode are fixed</li>
                                            <li><span class="right badge badge-danger text-xs">Bugs Fixed </span> <quote class='text-warning'>Project/PurchaseOrder/HoSide</quote> Price Comparasion, Add New,  data Select Dark-mode are fixed</li>
                                        </ul>
                                    </li>

                                    <br>

                                    <li><b>05 July 2023</b>
                                        <ul>
                                            <li>Start Betatest @ Localhost Demo Server </li>
                                        </ul>
                                    </li>

                                    

                                    

                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>

