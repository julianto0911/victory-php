<?php
    //card header
            if($StatusSubkonHd != 'v'){
                ?>
                    <div class="card card-outline card-primary collapsed-card">
                        <div class="card-header">
                            <h3 class="card-title text-sm">Legal Review</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-plus fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times  fa-xs"></i>
                                </button>
                            </div>
                        </div>
                <?php
            }
            else {
                ?>
                    <div class="card card-warning">
                        <div class="card-header">
                            <h3 class="card-title text-sm">Legal Review</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times  fa-xs"></i>
                                </button>
                            </div>
                        </div>
                <?php
            }
        ?>   


    <div class="card-body">
        <div class="col-sm">
            <?php
                $TglHariIni = datetoindo(date('Y-m-d'));

                $q1000 = mysqli_query($koneksi,"SELECT
                                                    tr_spk_subkon_hd.NmPekerjaanSubkonHd AS NmPekerjaanLegal,
                                                    ms_supplier.NmSupplier AS NmSupplierLegal,
                                                    ms_supplier.AlmtSupplier AS AlmtSupplierLegal,
                                                    ms_supplier.Pic AS NmPicLegal,
                                                    tr_spk_subkon_hd.TglMulaiSubkonHd AS TglMulaiLegal,
                                                    tr_spk_subkon_hd.TglSelesaiSubkonHd AS TglSelesaiLegal,
                                                    tr_spk_subkon_hd.TotalDpp  AS TotalDppLegal
                                                FROM
                                                    tr_spk_subkon_hd,
                                                    ms_supplier,
                                                    tr_subkon_komp_hd
                                                WHERE
                                                    tr_spk_subkon_hd.IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                    tr_spk_subkon_hd.IdProject = '".$IdProjectDefault."' AND
                                                    tr_subkon_komp_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                    tr_subkon_komp_hd.StatusSubkonKompHd = 'b' AND
                                                    tr_subkon_komp_hd.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd;
                                            ");
                $data_q1000 = mysqli_fetch_assoc($q1000);
                $NmPekerjaanLegal = $data_q1000['NmPekerjaanLegal'];
                $NmSupplierLegal = $data_q1000['NmSupplierLegal'];
                $AlmtSupplierLegal = $data_q1000['AlmtSupplierLegal'];
                $NmPicLegal = $data_q1000['NmPicLegal'];

                $TglMulaiLegal = datetoindo($data_q1000['TglMulaiLegal']);
                $TglSelesaiLegal = datetoindo($data_q1000['TglSelesaiLegal']);

                $TotalDppLegal = $data_q1000['TotalDppLegal'];


                if($StatusSubkonHd == 'v'){
                    //CEK APA SUDAH PERNAH DIEDIT DI tr_legaldoc_hd
                    $q2000 = mysqli_query($koneksi,"SELECT
                                                        IsiContract AS IsiContractLama
                                                    FROM
                                                        tr_legaldoc_hd
                                                    WHERE
                                                        DocNo = '".$IdDraftHd."' AND
                                                        IdProject = '".$IdProjectDefault."'
                                                    ");
                    $ada_q2000 = mysqli_num_rows($q2000);
                    
                    if($ada_q2000 > 0){
                        $data_q2000 = mysqli_fetch_assoc($q2000);
                        $IsiContractLama = $data_q2000['IsiContractLama'];
                        
                        
                        
                        ?>
                             <textarea class="summernote" id="IsiContract_FormAddIsiDraft">
                                 <?php echo  $IsiContractLama; ?>
                             </textarea>
                        <?php
                    }
                    else {
                        ?>
                            <textarea class="summernote" id="IsiContract_FormAddIsiDraft">
                        Perjanjian <?php echo $NmPekerjaanLegal; ?> di proyek <?php echo $NmProject; ?> yang beralamat di <?php echo $AlmtProject; ?> bernomor <?php echo $IdDraftHd; ?> dibuat di Jakarta 
                        pada hari ini tanggal <?php echo $TglHariIni; ?> oleh dan antara :

                        <br><br>

                        I.	PT VICTORY UTAMA KARYA, berkedudukan di Jl. Prof. Dr. Latumenten No.33 Season City Unit A19-20 - Jakarta Barat 11320, 
                            dalam hal ini diwakili oleh Wini Novianty dalam kedudukannya selaku Operasional Direktur, 
                            dari dan karenanya sah, berwenang bertindak untuk dan atas nama PT Victory Utama Karya (selanjutnya disebut “Pihak Pertama”); dan

                        <br><br>

                        II. <?php echo $NmSupplierLegal; ?> suatu badan usaha yang didirikan berdasarkan ketentuan hukum dan perundang-undangan Negara Republik Indonesia, berkedudukan di
                            <?php echo $AlmtSupplierLegal; ?> dalam hal ini diwakili oleh <?php echo $NmPicLegal; ?> dalam kedudukanya selaku Direktur, 
                            dari dan oleh karena itu sah bertindak untuk dan atas nama <?php echo $NmSupplierLegal; ?> (selanjutnya disebut sebagai “Pihak Kedua”).

                        <br><br>

                        Pihak Pertama dan Pihak Kedua bersama-sama disebut Para Pihak. Para Pihak dengan ini menerangkan terlebih dahulu hal-hal sebagai berikut:
                        <br>
                        A.  Bahwa Pihak Pertama sedang melaksanakan pembangunan dan atau fasilitas pendukung di area <?php echo $NmProject; ?> (selanjutnya disebut “Proyek”);
                        <br>
                        B.  Bahwa Para Pihak telah menandatangani Perjanjian <?php echo $NmPekerjaanLegal; ?> di <?php echo $NmProject; ?> No: <?php echo $IdDraftHd; ?> (“Perjanjian”) 
                            dimana Pihak Kedua berkewajiban untuk melakukan Pekerjaan di Proyek 
                        <br>
                        C.  Pihak Pertama dapat menyetujui SPH tersebut dengan syarat dan ketentuan yang akan dituangkan dalam Variasi ini.

                        <br><br>

                        PASAL 1 <br>
                        KETENTUAN UMUM<br>
                        
                        1.  Dalam Perjanjian ini, <?php echo $NmPekerjaanLegal; ?> di Proyek sebagaimana diuraikan dalam SPH. <br>
                        2.  Perjanjian ini mengatur mengenai hak dan kewajiban Para Pihak sehubungan dengan instruksi Pihak Pertama kepada Pihak Kedua untuk melaksanakan <?php echo $NmPekerjaanLegal; ?>.
                        3.  Pihak Kedua dalam melaksanakan Pengadaan & Pengiriman wajib tunduk pada ketentuan-ketentuan dalam Perjanjian ini.

                        <br><br>

                        PASAL 2 <br>
                        PELAKSANAAN PEKERJAAN<br>

                        1.  Pihak Pertama dengan ini menginstruksikan Pihak Kedua untuk melaksanakan <?php echo $NmPekerjaanLegal; ?>, sesuai dengan spesifikasi dalam SPH.<br>
                        2.	Pihak Kedua melaksanakan kewajibannya berdasarkan Perjanjian ini sebagai Pihak independen. Tidak ada satu ketentuan yang terkandung dalam Perjanjian ini akan dianggap menciptakan sebuah asosiasi, kemitraan, 
                            usaha patungan, atau hubungan prinsipal dan agen atau majikan dan karyawan antara Para Pihak atau untuk memberikan hak kepada salah satu Pihak, kekuasaan atau wewenang, baik tersurat 
                            maupun tersirat, untuk menciptakan tugas atau kewajiban atas nama Pihak lainnya selain hal-hal yang diatur dalam Perjanjian ini.<br>
                        3.	Pihak Kedua mengakui bahwa Pihak Pertama mengandalkan kemampuan profesional dan pengalaman Pihak Kedua. 
                            Oleh karena itu, Pihak Kedua wajib melaksanakan Pekerjaan sesuai dengan praktik-praktik, prosedur, standard of care dan teknik yang telah diakui, 
                            peraturan perundang-undangan yang berlaku dan tingkat pengetahuan, keterampilan dan pertimbangan yang sewajarnya dimiliki oleh kontraktor yang serupa dengan 
                            Pihak Kedua dalam melaksanakan Pekerjaan.

                        <br><br>

                        PASAL 3 <br>
                        JANGKA WAKTU<br>

                        1.	Perjanjian ini berlaku efektif secara retroaktif terhitung sejak tanggal <?php echo $TglHariIni; ?> dan akan berakhir ketika Masa Pemeliharaan sebagaimana dimaksud Pasal 5 telah berakhir (“Jangka Waktu Perjanjian”). <br>
                        2.	PIHAK KEDUA harus memulai Pekerjaan pada tanggal <?php echo $TglMulaiLegal; ?>  dan menyelesaikan Pekerjaan dengan progres 100% pada tanggal <?php echo $TglSelesaiLegal; ?>  dengan baik dan sempurna dengan mengikuti/dikoordinasi oleh wakil PEMBERI TUGAS.
                        3.	Pihak Kedua menyatakan kesanggupannya untuk menyelesaikan Pekerjaan pada Waktu Penyelesaian Pekerjaan. <br>
                        4.	Apabila Pihak Kedua karena kelalaiannya maupun karena sebab apapun yang bukan kesalahan Pihak Pertama, gagal untuk melaksanakan dan menyelesaikan Pekerjaan sesuai dengan ketentuan Perjanjian ini termasuk namun 
                            tidak terbatas pada Waktu Penyelesaian Pekerjaan, maka Pihak Pertama berhak untuk mengakhiri Perjanjian ini secara sepihak dan mengenakan Denda kepada Pihak Kedua. Pihak Kedua setuju untuk membayar Denda tersebut sepenuhnya. <br>

                        <br><br>

                        PASAL 4 <br>
                        HARGA PEKERJAAN DAN PEMBAYARAN <br>

                        1.	Harga <?php echo $NmPekerjaanLegal; ?> dan jenis pekerjaan detail akan di uraikan pada lampiran terpisah bernomor <?php echo $IdDraftHd; ?>.<br>
                        2.  Jika terdapat retensi, akan dibayarkan dengan kondisi sebagai berikut: 
                            Selesainya Masa Pemeliharaan selama 365 (tiga ratus enam puluh lima) hari kalender (“Masa Pemeliharaan”) terhitung sejak 
                            ditandatanganinya BAST I oleh Para Pihak, dengan kondisi defect list telah selesai diperbaiki yang dibuktikan dengan ditandatanganinya 
                            Berita Acara Penyelesaian Defect (“BAST II”). <br>
                        3.	Pembayaran akan dilakukan dengan cara sebagai berikut : <br>
                            a.	DP 20%, discounter asuransi  <br>
                            b.	Monthly progress, pot DP & Retensi Proposional  <br>
                            c.	Retensi 5%, selama 12 bulan  <br>
                            d.	Jaminan pelaksanaan 5%, discounter asuransi selama project berjalan +3 bulan  <br>
                        4.	Ketika mengirim tagihan, Pihak Kedua wajib melampirkan dokumen berikut:  <br>
                            a.	Invoice  <br>
                            b.	Faktur Pajak  <br>
                            c.	Berita acara yang sudah ditandatangani oleh PARA PIHAK disertai dengan dokumentasi pekerjaan (Photo); dan  <br>
                            d.	dokumen lain yang dipersyaratkan oleh Pihak Pertama.  <br>

                        Pembayaran akan dilakukan dalam waktu 14 (empat belas) hari untuk Down Payment (DP) & 14 (empat belas) hari untuk tagihan progres setelah Pihak Pertama menerima tagihan yang dilampirkan dokumen pendukung dengan lengkap dan benar sesuai arahan Pihak.

                        <br><br>

                        PASAL 5 <br>
                        PENUTUP <br>

                        1.	Ketentuan-ketentuan dalam Perjanjian akan berlaku terhadap pelaksanaan Pekerjaan. <br>
                        2.	Variasi ini berlaku efektif secara retroaktif terhitung sejak tanggal <?php echo $TglHariIni; ?> dan akan berakhir ketika masa garansi sebagaimana dimaksud Pasal 1 ayat 3 Variasi ini telah berakhir. <br>
                        <br>
                        Demikian Variasi ini dibuat dalam rangkap 2 (dua) asli masing-masing bermeterai cukup, mempunyai kekuatan hukum yang sama dan ditandatangani oleh Para Pihak pada hari dan tanggal sebagaimana disebutkan pada bagian awal Variasi ini

                    </textarea>
                        <?php
                    }
                    
                }
                else {
                    $q1001 = mysqli_query($koneksi,"SELECT
                                                        IsiContract
                                                    FROM
                                                        tr_legaldoc_hd
                                                    WHERE
                                                        TypeTransaksi = 'SPS' AND
                                                        DocNo = '".$IdDraftHd."' AND
                                                        IdProject = '".$IdProjectDefault."'
                                                    ");
                    $data_q1001 = mysqli_fetch_assoc($q1001);
                    $IsiContract = $data_q1001['IsiContract'];

                    echo $IsiContract;

                }
            ?>

        </div>
    </div>
</div>

<!-- Summmernote -->
    <script type="text/javascript">
        $(function() {
            $('.summernote').summernote({
                height: 500,
                spellCheck: false,
                placeholder: 'Keterangan Barang (Optional)',
                toolbar: [
                    // [groupName, [list of button]]
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']]
                ]
            });
        });
    </script>