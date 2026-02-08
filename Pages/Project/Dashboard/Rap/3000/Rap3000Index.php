<!DOCTYPE html>
<html>

<head>
    <script type="text/javascript">
        google.charts.load('current', {
            'packages': ['corechart']
        });
        google.charts.setOnLoadCallback(drawChart3000);

        function drawChart3000() {
            var projectIndex = '<?php echo $IdProjectIndex; ?>'; // Ambil nilai dari PHP

            $.getJSON('Pages/Project/Dashboard/Rap/3000/GetData_Rap3000.php?projectIndex=' + projectIndex, function(jsonData) {
                var data = new google.visualization.DataTable(jsonData);

                var options = {
                    title: 'Budget VS Actual (3000)',
                    backgroundColor: '#ffffff',
                    hAxis: {
                        textStyle: {
                            fontSize: 12
                        },
                        slantedText: true,
                        slantedTextAngle: 45
                    },
                    vAxis: {
                        minValue: 0
                    },
                    legend: {
                        position: 'right'
                    },
                    colors: ['green', 'red', 'navy', 'purple', 'pink', 'orange']
                };

                var chart = new google.visualization.ColumnChart(document.getElementById('chart_div3000'));
                chart.draw(data, options);

                // MEMASUKKAN DATA KE TABEL
                let tableBody = "";
                jsonData.rows.forEach(row => {
                    tableBody += `<tr>
                        <td>${row.c[0].v}</td>
                        <td class="text-right">${row.c[1].v.toLocaleString()}</td>
                        <td class="text-right">${row.c[2].v.toLocaleString()}</td>
                        <td class="text-right">${row.c[3].v.toLocaleString()}</td>
                    </tr>`;
                });
                $("#table_data3000").html(tableBody);
                $("#loaderIcon-Broker").hide(); //pindahin ke terakhir
            });
        }

        $(document).ready(function() {
            $('[data-card-widget="maximize"], [data-card-widget="collapse"], [data-card-widget="remove"]').on('click', function() {
                setTimeout(function() {
                    drawChart3000();
                }, 300);
            });
        });
    </script>
</head>

<body>
    <div class="card">
        <div class="card-header border-transparent">
            <h3 class="card-title"><span class="badge badge-warning d-inline-block text-center text-sm" style="width: 100px;">3000</span> &nbsp; &nbsp; Actual Cost for Work Performed</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand fa-xs"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header border-transparent">
                            <h3 class="card-title text-xs">Chart</h3>

                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand fa-xs"></i>
                                </button>
                            </div>
                        </div>

                        <div class="card-body p-0" style="height: 450px;">
                            <div id="chart_div3000" style="width: 100%; height: 100%;"></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header border-transparent">
                            <h3 class="card-title text-xs">Data</h3>

                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times fa-xs"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand fa-xs"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Kategori</th>
                                        <th class="text-right">Budget</th>
                                        <th class="text-right">Actual</th>
                                        <th class="text-right">Available</th>
                                    </tr>
                                </thead>
                                <tbody id="table_data3000">
                                    <!-- Data akan dimasukkan oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <div class="card-footer text-center">
            <a class="uppercase text-warning" href="media?page=p300&<?php echo ('detail_1=' . $IdProjectIndex); ?>" target="new">View Subcontractor Detail</a>
        </div>

    </div>
</body>

</html>