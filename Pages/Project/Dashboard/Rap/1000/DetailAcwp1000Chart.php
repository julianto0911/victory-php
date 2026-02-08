<!DOCTYPE html>
<html>

<head>
    <script type="text/javascript">
        google.charts.load('current', {
            'packages': ['corechart']
        });
        google.charts.setOnLoadCallback(drawChart1000);

        function drawChart1000() {

            var projectIndex = '<?php echo $IdProjectIndex; ?>'; // Mengambil nilai PHP ke JavaScript

            $.getJSON('Pages/Project/Dashboard/Rap/1000/Get_DetailAcwp1000Chart?projectIndex=' + projectIndex, function(jsonData) {

                var data = new google.visualization.DataTable(jsonData);

                var options = {
                    title: 'ACWP (1000 - Preliminaries)',
                    backgroundColor: '#ffffff', // Background hitam
                    hAxis: {
                        title: 'week',
                        textStyle: {
                            fontSize: 10, // Menentukan ukuran font pada hAxis
                        },
                        slantedText: false, // Membuat teks menjadi tegak (bukan miring)
                        slantedTextAngle: 0 // Rotasi teks 90 derajat untuk teks vertikal
                    },
                    vAxis: {
                        title: 'cost',
                        minValue: 0,
                        textStyle: {
                            fontSize: 10, // Menentukan ukuran font pada hAxis
                        },
                    },
                    legend: {
                        position: 'right',
                        //alignment: 'end',
                        textStyle: {
                            fontSize: 10, // Menentukan ukuran font pada hAxis
                        }, // Memindahkan legend ke bawah grafik
                    },
                    colors: ['red', 'green', 'purple', 'blue'],
                    lineWidth: 1, // Makes the line thicker
                    pointSize: 1, // Adds points on the line
                    curveType: 'function' // Smoothens the line curve
                };
                var chart = new google.visualization.LineChart(document.getElementById('chart_div1000test'));
                chart.draw(data, options);
                
                
                
                 // MEMASUKKAN DATA KE TABEL
                let tableBody = "";
                jsonData.rows.forEach(row => {
                    tableBody += `<tr>
                        <td>${row.c[0].v}</td>
                        <td>${row.c[2].v.toLocaleString()}</td>
                        <td class="text-right">${row.c[3].v.toLocaleString()}</td>
                        <td class="text-right">${row.c[1].v.toLocaleString()}</td>
                    </tr>`;
                });
                $("#table_dataDetail1000").html(tableBody);
            });
        }


        $(document).ready(function() {
            $('[data-card-widget="maximize"], [data-card-widget="collapse"], [data-card-widget="remove"]').on('click', function() {
                setTimeout(function() {
                    drawChart1000();
                }, 300);
            });
        });
    </script>
</head>

<body>
     <div class="card">
        <div class="card-header border-transparent">
            <h3 class="card-title"><span class="badge badge-warning d-inline-block text-center text-sm" style="width: 100px;">1000</span> &nbsp; &nbsp; Actual Cost for Work Performed</h3>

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

        <div class="card-body p-0">
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-outline card-warning">
                        <div class="card-header">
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

                        <div class="card-body p-0" style="height: 400px;">
                            <div id="chart_div1000test" style="width: 100%; height: 100%;"></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card card-outline card-warning">
                        <div class="card-header">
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
                                        <th>Week</th>
                                        <th>Periode</th>
                                        <th class="text-right">Actual Cost</th>
                                        <th class="text-right">Cumulative</th>
                                    </tr>
                                </thead>
                                <tbody id="table_dataDetail1000">
                                    <!-- Data akan dimasukkan oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>