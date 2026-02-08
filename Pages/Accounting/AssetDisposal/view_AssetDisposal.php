<div class="row">
    <div class="col-12 col">
        <div class="card card-warning card-tabs">
            <div class="card-header p-0 pt-1">
                <div class="nav nav-tabs" id="product-tab" role="tablist">
                    <?php
                    $tabs = [
                        ['id' => 1, 'label' => 'Setting', 'file' => 'Setting/index.php'],
                        ['id' => 2, 'label' => 'Outstanding', 'file' => 'Outstanding/index.php'],
                        ['id' => 3, 'label' => 'Completed', 'file' => 'Complete/index.php'],
                        // ... tambahkan tab lainnya
                    ];

                    foreach ($tabs as $tab) {
                        $active = ($TabWindow == $tab['id']) ? 'active' : '';
                        echo "<a class='nav-item nav-link tab-yellow text-uppercase $active' id='tab_{$tab['id']}_id' data-toggle='tab' href='#tab_{$tab['id']}' role='tab' aria-controls='tab_{$tab['id']}_aria' aria-selected='" . ($active ? 'true' : 'false') . "'>{$tab['label']}</a>";
                    }
                    ?>
                </div>
            </div>
            <div class="card-body">
                <div class="tab-content" id="nav-tabContent">
                    <?php
                    foreach ($tabs as $tab) {
                        $show = ($TabWindow == $tab['id']) ? 'show active' : '';
                        echo "<div class='tab-pane fade $show' id='tab_{$tab['id']}' role='tabpanel' aria-labelledby='tab_{$tab['id']}_id'>";

                        // Hanya tampilkan tombol di tab Outstanding
                        if ($tab['id'] == 2) {
                            echo '<button id="refreshOutstandingBttn" type="button" class="btn btn-xs btn-outline-success form-group" onclick="refreshOutstanding(2)">
                                        <i id="refreshOutstandingIcon" class="fa-solid fa-rotate-right"></i> Refresh
                                    </button>
                                ';
                        }

                        echo "<div id='Disposal-container-{$tab['id']}'>";
                        include $tab['file'];
                        echo "</div>";


                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function refreshOutstanding(Id) {
        let btn = document.getElementById('refreshOutstandingBttn');
        let icon = document.getElementById('refreshOutstandingIcon');

        // animasi spin
        icon.classList.add('fa-spin-pulse'); // bisa juga 'fa-spin'
        btn.disabled = true;

        fetch('Pages/Accounting/AssetDisposal/Outstanding/index.php', {
                cache: 'no-store'
            })
            .then(response => response.text())
            .then(html => {
                document.getElementById('Disposal-container-' + Id).innerHTML = html; // ✅ konsisten
                $('#IdOustandingTable').DataTable({
                    paging: false,
                    lengthChange: true,
                    searching: true,
                    ordering: true,
                    info: true,
                    autoWidth: true,
                    responsive: true,
                    order: [6, "desc"]
                });
            })
            .catch(error => {
                document.getElementById('Disposal-container-' + Id).innerHTML = '<p style="color:red;">Gagal memuat data</p>';
                console.error(error);
            })
            .finally(() => {
                icon.classList.remove('fa-spin-pulse'); // hapus animasi
                btn.disabled = false;
            });
    }
</script>