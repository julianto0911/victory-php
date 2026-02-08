<?php
if (isset($_GET['page']) && $_GET['page'] == 't100') {

    if (isset($_GET['q'])) {
        $keywordCek = $_GET['q'];
        $keyword = strtoupper(str_replace(' ', '', $keywordCek));

        //==================> FILTER CONTENT
        //echo 'keyword = ' . $keyword . '<br>';



        if (substr($keyword, 0, 1) === '#') {
            // Memecah berdasarkan tanda #
            $partsInv = explode("#", $keyword);

            // Cek apakah bagian setelah # ada
            if (isset($partsInv[1])) {
                $invNo = mysqli_real_escape_string($koneksi, $partsInv[1]);

                $q000 = mysqli_query($koneksi, "
                                            SELECT IdTransaksi AS IdTransaksiInv
                                            FROM tr_finance_invtagihan
                                            WHERE InvNo = '$invNo'
                                        ");

                if ($data_q000 = mysqli_fetch_assoc($q000)) {
                    $IdTransaksiInv = $data_q000['IdTransaksiInv'];

                    $parts = explode("/", $IdTransaksiInv);
                }
            }
        } else {
            //==================> DOCYUMENT 3 DIGIT
            $parts = explode("/", $keyword);
        }

        $KodeTransaksiUtama = $parts[1];

?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
        </head>

        <body>
            <section class="content-header">
                <div class="container-fluid">

                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <!---- YOUR FILTER --->
                    <div class="row">
                        <div class="col-sm">
                            <div class="callout callout-info">
                                <h5 class="text-info">Your Keywords</h5>

                                <p><?php echo $keyword; ?></p>
                            </div>

                        </div>
                    </div>

                    <!---- REDERECT --->
                    <?php
                    //============> SETTING
                    $IdTaskHd = 0;

                    //============> MATERIAL MPO
                    if ($KodeTransaksiUtama == 'MPO') {
                        //ambil transaksi
                        $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_po_hd.IdPoHd AS IdPoSearch,
                                                                        tr_po_hd.IdProject AS IdProjectSearch
                                                                    FROM
                                                                        tr_po_hd
                                                                    WHERE
                                                                        tr_po_hd.IdPoHd = '$keyword' or tr_po_hd.IdPoHd = '$IdTransaksiInv'
                                                                    ");
                        $ada_q00 = mysqli_num_rows($q00);

                        if ($ada_q00 == 0) {
                            echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                            exit();
                        } else {
                            $data_q00 = mysqli_fetch_assoc($q00);

                            $IdProjectSearch = $data_q00['IdProjectSearch'];
                            $IdPoSearch = $data_q00['IdPoSearch'];

                            $LinkMonitoring = "media?page=J201&" . (
                                'detail_1=' . $IdProjectSearch .
                                    '&detail_2=' . $IdPoSearch .
                                    '&detail_3=Finance' .
                                    '&detail_4=' . $IdTaskHd
                            );
                        }
                    }


                    //============> SUBKON SPK SPS
                    else if ($KodeTransaksiUtama == 'SPS') {
                        //ambil transaksi
                        $q00 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_subkon_hd.IdSpkSubkonHd AS IdPoSearch,
                                                            tr_spk_subkon_hd.IdProject AS IdProjectSearch
                                                        FROM
                                                            tr_spk_subkon_hd
                                                        WHERE
                                                            tr_spk_subkon_hd.IdSpkSubkonHd = '$keyword' OR tr_spk_subkon_hd.IdSpkSubkonHd = '$IdTransaksiInv'
                                                        ");
                        $ada_q00 = mysqli_num_rows($q00);

                        if ($ada_q00 == 0) {
                            echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                            exit();
                        } else {
                            $data_q00 = mysqli_fetch_assoc($q00);

                            $IdProjectSearch = $data_q00['IdProjectSearch'];
                            $IdPoSearch = $data_q00['IdPoSearch'];

                            $LinkMonitoring = "media?page=s301&" . (
                                'detail_1=' . $IdProjectSearch .
                                    '&detail_2=' . $IdPoSearch .
                                    '&detail_3=Finance' .
                                    '&detail_4=' . $IdTaskHd .
                                    '&detail_5=2'
                            );
                        }
                    }

                    //============> SUBKON OPNAME SOS
                    else if ($KodeTransaksiUtama == 'SOS') {
                        //cari dulu nbomor spknya
                        $q11 = mysqli_query($koneksi, "SELECT
                                                                        tr_opname_subkon_hd.IdSpkSubkonHd
                                                                    FROM
                                                                        tr_opname_subkon_hd
                                                                    WHERE
                                                                        tr_opname_subkon_hd.IdOpnameSubkonHd = '$keyword'  OR tr_opname_subkon_hd.IdOpnameSubkonHd = '$IdTransaksiInv'
                                                                ");
                        $ada_q11 = mysqli_num_rows($q11);

                        if ($ada_q11 == 0) {
                            echo "<script>
                                                    alert('Nomor transaksi tidak ditemukan.');
                                                    history.back();
                                                </script>";
                            exit();
                        } else {
                            $data_q11 = mysqli_fetch_assoc($q11);
                            $IdSpkSubkonHd_Key = $data_q11['IdSpkSubkonHd'];

                            $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_spk_subkon_hd.IdSpkSubkonHd AS IdPoSearch,
                                                                        tr_spk_subkon_hd.IdProject AS IdProjectSearch
                                                                    FROM
                                                                        tr_spk_subkon_hd
                                                                    WHERE
                                                                        tr_spk_subkon_hd.IdSpkSubkonHd = '$IdSpkSubkonHd_Key'  OR tr_spk_subkon_hd.IdSpkSubkonHd = '$IdTransaksiInv'
                                                                    ");
                            $ada_q00 = mysqli_num_rows($q00);

                            if ($ada_q00 == 0) {
                                echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                                exit();
                            } else {
                                $data_q00 = mysqli_fetch_assoc($q00);

                                $IdProjectSearch = $data_q00['IdProjectSearch'];
                                $IdPoSearch = $data_q00['IdPoSearch'];

                                $LinkMonitoring = "media?page=s301&" . (
                                    'detail_1=' . $IdProjectSearch .
                                        '&detail_2=' . $IdPoSearch .
                                        '&detail_3=Finance' .
                                        '&detail_4=' . $IdTaskHd .
                                        '&detail_5=2'
                                );
                            }


                            //
                        }
                    }


                    //============> MANDOR BORONG SPK SPU
                    else if ($KodeTransaksiUtama == 'SPU') {
                        //ambil transaksi
                        $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_spk_upah_hd.IdSpkUpahHd AS IdPoSearch,
                                                                        tr_spk_upah_hd.IdProject AS IdProjectSearch
                                                                    FROM
                                                                        tr_spk_upah_hd
                                                                    WHERE
                                                                        tr_spk_upah_hd.IdSpkUpahHd = '$keyword' OR tr_spk_upah_hd.IdSpkUpahHd = '$IdTransaksiInv'
                                                                    ");
                        $ada_q00 = mysqli_num_rows($q00);

                        if ($ada_q00 == 0) {
                            echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                            exit();
                        } else {
                            $data_q00 = mysqli_fetch_assoc($q00);

                            $IdProjectSearch = $data_q00['IdProjectSearch'];
                            $IdPoSearch = $data_q00['IdPoSearch'];

                            $LinkMonitoring = "media?page=c268&" . (
                                'detail_1=' . $IdProjectSearch .
                                    '&detail_2=' . $IdPoSearch .
                                    '&detail_3=Finance' .
                                    '&detail_4=' . $IdTaskHd
                            );
                        }
                    }


                    //============> MANDOR BORONG OPNAME SOU
                    else if ($KodeTransaksiUtama == 'SOU') {
                        //cari dulu nbomor spknya
                        $q11 = mysqli_query($koneksi, "SELECT
                                                                        tr_opname_upah_hd.IdSpkUpahHd
                                                                    FROM
                                                                        tr_opname_upah_hd
                                                                    WHERE
                                                                        tr_opname_upah_hd.IdOpnameUpahHd = '$keyword' OR tr_opname_upah_hd.IdOpnameUpahHd = '$IdTransaksiInv'
                                                                ");
                        $ada_q11 = mysqli_num_rows($q11);

                        if ($ada_q11 == 0) {
                            echo "<script>
                                                    alert('Nomor transaksi tidak ditemukan.');
                                                    history.back();
                                                </script>";
                            exit();
                        } else {
                            $data_q11 = mysqli_fetch_assoc($q11);
                            $IdSpkUpahHd_Key = $data_q11['IdSpkUpahHd'];

                            $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_spk_upah_hd.IdSpkUpahHd AS IdPoSearch,
                                                                        tr_spk_upah_hd.IdProject AS IdProjectSearch
                                                                    FROM
                                                                        tr_spk_upah_hd
                                                                    WHERE
                                                                        tr_spk_upah_hd.IdSpkUpahHd = '$IdSpkUpahHd_Key' OR tr_spk_upah_hd.IdSpkUpahHd = '$IdTransaksiInv'
                                                                    ");
                            $ada_q00 = mysqli_num_rows($q00);

                            if ($ada_q00 == 0) {
                                echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                                exit();
                            } else {
                                $data_q00 = mysqli_fetch_assoc($q00);

                                $IdProjectSearch = $data_q00['IdProjectSearch'];
                                $IdPoSearch = $data_q00['IdPoSearch'];

                                $LinkMonitoring = "media?page=c268&" . (
                                    'detail_1=' . $IdProjectSearch .
                                        '&detail_2=' . $IdPoSearch .
                                        '&detail_3=Finance' .
                                        '&detail_4=' . $IdTaskHd
                                );
                            }


                            //
                        }
                    }


                    //============> ALAT BELI SBA
                    else if ($KodeTransaksiUtama == 'SBA') {
                        //ambil transaksi
                        $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_spk_alatbeli_hd.IdSpkAlatbeliHd AS IdPoSearch,
                                                                        tr_spk_alatbeli_hd.IdProject AS IdProjectSearch
                                                                    FROM
                                                                        tr_spk_alatbeli_hd
                                                                    WHERE
                                                                        tr_spk_alatbeli_hd.IdSpkAlatbeliHd = '$keyword' OR tr_spk_alatbeli_hd.IdSpkAlatbeliHd = '$IdTransaksiInv'
                                                                    ");
                        $ada_q00 = mysqli_num_rows($q00);

                        if ($ada_q00 == 0) {
                            echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                            exit();
                        } else {
                            $data_q00 = mysqli_fetch_assoc($q00);

                            $IdProjectSearch = $data_q00['IdProjectSearch'];
                            $IdPoSearch = $data_q00['IdPoSearch'];

                            $LinkMonitoring = "media?page=c297&" . (
                                'detail_2=' . $IdProjectSearch .
                                    '&detail_1=' . $IdPoSearch .
                                    '&detail_3=Finance' .
                                    '&detail_4=' . $IdTaskHd
                            );
                        }
                    }

                    //============> ALAT SEWA SMA
                    else if ($KodeTransaksiUtama == 'SSA') {
                        //ambil transaksi
                        $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd AS IdPoSearch,
                                                                        tr_spk_finalsewaalat_hd.IdProject AS IdProjectSearch
                                                                    FROM
                                                                        tr_spk_finalsewaalat_hd
                                                                    WHERE
                                                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd = '$keyword' OR tr_spk_finalsewaalat_hd.IdSpkSewaHd = '$IdTransaksiInv'
                                                                    ");
                        $ada_q00 = mysqli_num_rows($q00);

                        if ($ada_q00 == 0) {
                            echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                            exit();
                        } else {
                            $data_q00 = mysqli_fetch_assoc($q00);

                            $IdProjectSearch = $data_q00['IdProjectSearch'];
                            $IdPoSearch = $data_q00['IdPoSearch'];

                            $LinkMonitoring = "media?page=C287&" . (
                                'detail_2=' . $IdProjectSearch .
                                    '&detail_1=' . $IdPoSearch .
                                    '&detail_3=Finance' .
                                    '&detail_4=' . $IdTaskHd
                            );
                        }
                    }

                    //============> ALAT MAINTAIN SMA
                    else if ($KodeTransaksiUtama == 'SMA') {
                        //ambil transaksi
                        $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd AS IdPoSearch,
                                                                        tr_spk_maintainalat_hd.IdProject AS IdProjectSearch
                                                                    FROM
                                                                        tr_spk_maintainalat_hd
                                                                    WHERE
                                                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd = '$keyword'
                                                                    ");
                        $ada_q00 = mysqli_num_rows($q00);

                        if ($ada_q00 == 0) {
                            echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                            exit();
                        } else {
                            $data_q00 = mysqli_fetch_assoc($q00);

                            $IdProjectSearch = $data_q00['IdProjectSearch'];
                            $IdPoSearch = $data_q00['IdPoSearch'];

                            $LinkMonitoring = "media?page=c293&" . (
                                'detail_2=' . $IdProjectSearch .
                                    '&detail_1=' . $IdPoSearch .
                                    '&detail_3=Finance' .
                                    '&detail_4=' . $IdTaskHd
                            );
                        }
                    }



                    //============> FINANCE SALES INVOICE
                    else if ($KodeTransaksiUtama == 'INV') {
                        //ambil transaksi
                        $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_inv_hd.IdInvHd AS IdPoSearch
                                                                    FROM
                                                                        tr_inv_hd
                                                                    WHERE
                                                                        tr_inv_hd.IdInvHd = '$keyword' OR tr_inv_hd.IdInvHd = '$IdTransaksiInv'
                                                                    ");
                        $ada_q00 = mysqli_num_rows($q00);

                        if ($ada_q00 == 0) {
                            echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                            exit();
                        } else {
                            $data_q00 = mysqli_fetch_assoc($q00);

                            $IdPoSearch = $data_q00['IdPoSearch'];

                            $LinkMonitoring = "media?page=d252&" . (
                                'detail_1=' . $IdPoSearch .
                                    '&detail_3=Finance'
                            );
                        }
                    }


                    //============> FINANCE INFLOW VIN
                    else if ($KodeTransaksiUtama == 'VIN') {
                        //cari dulu nbomor spknya
                        $q11 = mysqli_query($koneksi, "SELECT
                                                                        sys_voucher_inflow.IdTransaksi AS IdNcb_Key
                                                                    FROM
                                                                        sys_voucher_inflow
                                                                    WHERE
                                                                        sys_voucher_inflow.IdMsVoucher = '$keyword' OR sys_voucher_inflow.IdMsVoucher = '$IdTransaksiInv'
                                                                ");
                        $ada_q11 = mysqli_num_rows($q11);

                        if ($ada_q11 == 0) {
                            echo "<script>
                                                    alert('Nomor transaksi tidak ditemukan.');
                                                    history.back();
                                                </script>";
                            exit();
                        } else {
                            $data_q11 = mysqli_fetch_assoc($q11);
                            $IdNcb_Key = $data_q11['IdNcb_Key'];

                            $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_ncb_hd.IdNcbHd AS IdPoSearch,
                                                                        tr_ncb_hd.KeluarMasuk AS KeluarMasukSearch,
                                                                        tr_ncb_hd.TipeTransHd AS TipeTransHdSearch
                                                                    FROM
                                                                        tr_ncb_hd
                                                                    WHERE
                                                                        tr_ncb_hd.IdNcbHd = '$IdNcb_Key' OR tr_ncb_hd.IdNcbHd = '$IdTransaksiInv'
                                                                    ");
                            $ada_q00 = mysqli_num_rows($q00);

                            if ($ada_q00 == 0) {
                                echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                                exit();
                            } else {
                                $data_q00 = mysqli_fetch_assoc($q00);

                                $IdPoSearch = $data_q00['IdPoSearch'];
                                $KeluarMasukSearch = $data_q00['KeluarMasukSearch'];
                                $TipeTransHdSearch = $data_q00['TipeTransHdSearch'];

                                $LinkMonitoring = "media?page=d233&" . (
                                    'detail_1=1' .
                                        '&detail_2=' . $KeluarMasukSearch .
                                        '&detail_3=' . $IdPoSearch .
                                        '&detail_4=' . $TipeTransHdSearch
                                );
                            }
                        }
                    }



                    //============> FINANCE OUTFLOW VCR
                    else if ($KodeTransaksiUtama == 'VCR') {
                        //cari dulu nbomor spknya
                        $q11 = mysqli_query($koneksi, "SELECT
                                                                        sys_voucher.IdTransaksi AS IdNcb_Key
                                                                    FROM
                                                                        sys_voucher
                                                                    WHERE
                                                                        sys_voucher.IdMsVoucher = '$keyword' OR sys_voucher.IdMsVoucher = '$IdTransaksiInv'
                                                                ");
                        $ada_q11 = mysqli_num_rows($q11);

                        if ($ada_q11 == 0) {
                            echo "<script>
                                                    alert('Nomor transaksi tidak ditemukan.');
                                                    history.back();
                                                </script>";
                            exit();
                        } else {
                            $data_q11 = mysqli_fetch_assoc($q11);
                            $IdNcb_Key = $data_q11['IdNcb_Key'];

                            $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_ncb_hd.IdNcbHd AS IdPoSearch,
                                                                        tr_ncb_hd.KeluarMasuk AS KeluarMasukSearch,
                                                                        tr_ncb_hd.TipeTransHd AS TipeTransHdSearch
                                                                    FROM
                                                                        tr_ncb_hd
                                                                    WHERE
                                                                        tr_ncb_hd.IdNcbHd = '$IdNcb_Key' OR tr_ncb_hd.IdNcbHd = '$IdTransaksiInv'
                                                                    ");
                            $ada_q00 = mysqli_num_rows($q00);

                            if ($ada_q00 == 0) {
                                echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                                exit();
                            } else {
                                $data_q00 = mysqli_fetch_assoc($q00);

                                $IdPoSearch = $data_q00['IdPoSearch'];
                                $KeluarMasukSearch = $data_q00['KeluarMasukSearch'];
                                $TipeTransHdSearch = $data_q00['TipeTransHdSearch'];

                                $LinkMonitoring = "media?page=d232&" . (
                                    'detail_1=2' .
                                        '&detail_2=' . $KeluarMasukSearch .
                                        '&detail_3=' . $IdPoSearch .
                                        '&detail_4=' . $TipeTransHdSearch
                                );
                            }
                        }
                    }


                    //============> FINANCE INTERNAL FLOW VIT
                    else if ($KodeTransaksiUtama == 'VIT') {
                        //cari dulu nbomor spknya
                        $q11 = mysqli_query($koneksi, "SELECT
                                                                        sys_voucher_internaltransfer.IdTransaksi AS IdNcb_Key
                                                                    FROM
                                                                        sys_voucher_internaltransfer
                                                                    WHERE
                                                                        sys_voucher_internaltransfer.IdMsVoucher = '$keyword' OR sys_voucher_internaltransfer.IdMsVoucher = '$IdTransaksiInv'
                                                                ");
                        $ada_q11 = mysqli_num_rows($q11);

                        if ($ada_q11 == 0) {
                            echo "<script>
                                                    alert('Nomor transaksi tidak ditemukan.');
                                                    history.back();
                                                </script>";
                            exit();
                        } else {
                            $data_q11 = mysqli_fetch_assoc($q11);
                            $IdNcb_Key = $data_q11['IdNcb_Key'];

                            $q00 = mysqli_query($koneksi, "SELECT
                                                                        tr_internaltransfer.IdIntTrans AS IdPoSearch
                                                                    FROM
                                                                        tr_internaltransfer
                                                                    WHERE
                                                                        tr_internaltransfer.IdIntTrans = '$IdNcb_Key' OR tr_internaltransfer.IdIntTrans = '$IdTransaksiInv'
                                                                    ");
                            $ada_q00 = mysqli_num_rows($q00);

                            if ($ada_q00 == 0) {
                                echo "<script>
                                                alert('Nomor transaksi tidak ditemukan.');
                                                history.back();
                                            </script>";
                                exit();
                            } else {
                                $data_q00 = mysqli_fetch_assoc($q00);

                                $IdPoSearch = $data_q00['IdPoSearch'];

                                $LinkMonitoring = "media?page=d235&" . (
                                    'detail_1=5' .
                                        '&detail_2=' . $IdPoSearch
                                );
                            }
                        }
                    }



                    //SHORTCUT
                    //=======> REPORT
                    else if ($KodeTransaksiUtama == '07301') {
                        $LinkMonitoring = "media?page=r502";
                    } else if ($KodeTransaksiUtama == '07302') {
                        $LinkMonitoring = "media?page=r503";
                    } else if ($KodeTransaksiUtama == '07303') {
                        $LinkMonitoring = "media?page=r504";
                    }


                    //you are lost
                    else {
                        echo "<script>
                                    alert('Sorry, you are lost.');
                                    history.back();
                                </script>";
                        exit();
                    }


                    echo "<script>window.location.href = '$LinkMonitoring';</script>";
                    ?>

                </div>
            </section>
        </body>

        </html>

<?php

    } else {
        echo 'Parameter q tidak dikirim.';
    }
}
