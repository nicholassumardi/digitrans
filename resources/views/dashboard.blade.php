<style>
#chartdiv, #chart_order{
  width: 100%;
  height: 400px;
}
</style>
<div id="content" class="main-content">
    <div class="layout-px-spacing">
        <div class="layout-top-spacing row">
            <div class="col-md-4 mb-4">
                <div class="card component-card_7 bg-warning">
                    <div class="card-body">
                        <h1 class="rating-count">{{ App\Models\Order::count() }}</h1>
                        <div class="rating-stars">
                            <small class="r-rating-num text-uppercase font-weight-bold">Total Order</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card component-card_7 bg-dark">
                    <div class="card-body">
                        <h1 class="rating-count">{{ App\Models\LetterWay::count() }}</h1>
                        <div class="rating-stars">
                            <small class="r-rating-num text-uppercase font-weight-bold">Total Surat Jalan</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card component-card_7 bg-success">
                    <div class="card-body">
                        <h1 class="rating-count">{{ App\Models\User::count() }}</h1>
                        <div class="rating-stars">
                            <small class="r-rating-num text-uppercase font-weight-bold">Total User</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                <div class="card mt-4 mb-4">
                    <div class="card-body" style="max-height: 455px;min-height:400px;overflow:auto;">
                        <h5 class="text-center mb-3">Tahun {{ date('Y') }}</h5>
                        <canvas id="chart_order"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card mt-4 mb-4">
					<div class="card-header header-elements-inline ">
						<div class="header-elements">
							<div class="list-icons">
								<a class="list-icons-item" data-action="reload" onclick="reset()" data-popup="tooltip" title="Reset Filter"></a>
								<a class="list-icons-item" data-action="collapse"></a>
							</div>
						</div>
					</div>
					<div class="card-body" style="max-height: 455px;min-height:400px;overflow:auto;">
                        <h5 class="text-center mb-3 mt-3">{{$year - 1}} - {{ $year }} Repot Year on Year</h5>
						<div class="row">
							<div class="col-md-12">
								<form method="GET" id="form_filter_year">
									<center class="d-block">
										<div class="row justify-content-center">
											@csrf
											<div class="col-md-3 text-left">
												<div class="form-group">
													<label>Year</label>
													<select name="year" id="year" class="form-control" onchange="submitFilterYear()">
														@for($i=date('Y');$i > (date('Y')-5);$i--)
															<option value="{{ $i }}" {{ $i == $year ? 'selected' : '' }}>{{ $i }}</option>
														@endfor
													</select>
												</div>
											</div>
										</div>
									</center>
								</form>
								<div id="chartdiv"></div>
							</div>
						</div>
					</div>
				</div>
            </div>
        </div>
    </div>

    <script src="https://cdn.amcharts.com/lib/4/core.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>

    <script>
        $(function() {
        chartOrder();
    });

    function chartOrder() {
        var source = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        var config = {
            type: 'bar',
            data: {
                labels: source,
                datasets: [{
                    label: '',
                    fill: true,
                    backgroundColor: [
                        '#DC3545',
                        '#FFC107',
                        '#198754',
                        '#0D6EFD',
                        '#DC3545',
                        '#FFC107',
                        '#198754',
                        '#0D6EFD',
                        '#DC3545',
                        '#FFC107',
                        '#198754',
                        '#0D6EFD'
                    ],
                    data: [
                        '{{ $order["jan"] }}',
                        '{{ $order["feb"] }}',
                        '{{ $order["mar"] }}',
                        '{{ $order["apr"] }}',
                        '{{ $order["mei"] }}',
                        '{{ $order["jun"] }}',
                        '{{ $order["jul"] }}',
                        '{{ $order["agu"] }}',
                        '{{ $order["sep"] }}',
                        '{{ $order["okt"] }}',
                        '{{ $order["nov"] }}',
                        '{{ $order["des"] }}'
                    ]
                }]
            },
            options: {
                responsive: true,
                title: {
                    display: true,
                    text: 'Statistik Order Ditahun ' + '{{ date("Y") }}'
                },
                tooltips: {
                    mode: 'index',
                    intersect: true
                },
                hover: {
                    mode: 'nearest',
                    intersect: true
                },
                scales: {
                    xAxes: [{
                        stacked: true
                    }],
                    yAxes: [{
                        stacked: true
                    }]
                }
            }
        };

        var ctx = document.getElementById('chart_order').getContext('2d');
        new Chart(ctx, config);
    }



    am4core.ready(function() {
    am4core.useTheme(am4themes_animated);

    var chart4 = am4core.create("chartdiv", am4charts.XYChart);
    var lastYear = {{$year-1}},
    thisYear = {{$year}}
   
    chart4.legend = new am4charts.Legend();

    var data = [
    @php
        foreach($totalSales as $row){
    @endphp
        {
        "month": "{{ date('M',strtotime($row['month'])) }}",
        "last_year": {{ $row['total_sale_last_year'] }},
        "this_year": {{ $row['total_sale_this_year'] }},
        },
    @php
        }
    @endphp
    ];

    var categoryAxis = chart4.xAxes.push(new am4charts.CategoryAxis());
    categoryAxis.dataFields.category = "month";
    categoryAxis.renderer.grid.template.disabled = true;
    categoryAxis.renderer.cellStartLocation = 0.1;
    categoryAxis.renderer.cellEndLocation = 0.9;
    categoryAxis.renderer.minGridDistance = 30;

    var valueAxis = chart4.yAxes.push(new am4charts.ValueAxis());
    valueAxis.renderer.grid.template.disabled = true;

    var columnSeries = chart4.series.push(new am4charts.ColumnSeries());
    columnSeries.name = lastYear.toString();
    columnSeries.dataFields.valueY = "last_year";
    columnSeries.dataFields.categoryX = "month";

    columnSeries.columns.template.tooltipText = "[#fff font-size: 15px]{name} in {categoryX}:\n[/][#fff font-size: 20px]{valueY}[/] [#fff]{additional}[/]";
    columnSeries.columns.template.propertyFields.fillOpacity = "fillOpacity";
    columnSeries.columns.template.propertyFields.stroke = "stroke";
    columnSeries.columns.template.propertyFields.strokeWidth = "strokeWidth";
    columnSeries.columns.template.propertyFields.strokeDasharray = "columnDash";
    columnSeries.tooltip.label.textAlign = "middle";
    columnSeries.fill = am4core.color("#3399ff");
    columnSeries.columns.template.width = am4core.percent(100);

    var columnSeries1 = chart4.series.push(new am4charts.ColumnSeries());
    columnSeries1.name = thisYear.toString();
    columnSeries1.dataFields.valueY = "this_year";
    columnSeries1.dataFields.categoryX = "month";

    columnSeries1.columns.template.tooltipText = "[#fff font-size: 15px]{name} in {categoryX}:\n[/][#fff font-size: 20px]{valueY}[/] [#fff]{additional}[/]";
    columnSeries1.columns.template.propertyFields.fillOpacity = "fillOpacity";
    columnSeries1.columns.template.propertyFields.stroke = "stroke";
    columnSeries1.columns.template.propertyFields.strokeWidth = "strokeWidth";
    columnSeries1.columns.template.propertyFields.strokeDasharray = "columnDash";
    columnSeries1.tooltip.label.textAlign = "middle";
    columnSeries1.fill = am4core.color("#00e600");
    columnSeries1.columns.template.width = am4core.percent(100);

    chart4.data = data;
    });

    function submitFilterYear() {
        $('#form_filter_year').submit();
    }
    </script>