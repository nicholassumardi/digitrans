<style>
    @media print {
        .main-content {
            margin-left: 0 !important;
            margin-top: -1400px !important;
            padding-bottom: 0 !important;
            margin-bottom: 500px !important;
        }

        .layout-px-spacing {
            padding: 0 !important;
            min-height: 0 !important;
        }


        div .card .table-responsive {
            max-height: 3300px !important;
        }

        .widget-content-area {
            padding: 0 !important;
        }

        .main-container {
            min-height: 0 !important;
        }

        .no-print {
            display: none;
        }
    }

    .bg-gray {
        background-color: var(--gray);
    }


    th {
        background: var(--cyan);
        position: sticky;
        top: 0;
    }

    tfoot td {
        background: var(--cyan);
        position: sticky;
        bottom: 0;
    }

    tbody td {
        height: 50px;
    }

    hr {
        margin: 1rem 0;
        color: inherit;
        background-color: currentColor;
        border: 0;
        opacity: 0.25;
    }
</style>

<div id="content" class="main-content">
    <div class="layout-px-spacing" style=" min-height: 0 !important;">
        <div class="row layout-top-spacing" id="cancel-row">
            <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
                <div class="widget-content widget-content-area br-6">
                    <div class="card">
                        <div class="card-header header-elements-inline">
                            <h3 class="card-title"></h3>
                            <div class="col-md-12 text-right">
                                <a href="{{ url('accounting/profit_loss') }}" class="btn btn-secondary"
                                    onclick="reset()"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="feather feather-refresh-ccw">
                                        <polyline points="1 4 1 10 7 10"></polyline>
                                        <polyline points="23 20 23 14 17 14"></polyline>
                                        <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15">
                                        </path>
                                    </svg>&nbsp;Reset</a>
                            </div>
                        </div>
                        <div class="card-body py-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <form method="GET" id="form_filter_year">
                                        <center class="d-block">
                                            <div class="row justify-content-center">
                                                @csrf
                                                <div class="col-md-3 text-left">
                                                    <div class="form-group">
                                                        <label>Year</label>
                                                        <select name="year" id="year" class="select2 form-control"
                                                            onchange="submitFilterYear()">
                                                            @for($i=date('Y');$i > (date('Y')-5);$i--)
                                                            <option value="{{ $i }}" {{ $i==$year ? 'selected' : '' }}>
                                                                {{ $i
                                                                }}
                                                            </option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 text-left">
                                                    <div class="form-group">
                                                        <label style="margin-bottom: 0rem;">Branch</label>
                                                        <select name="branch" id="year" class="form-control"
                                                            onchange="submitFilterYear()">
                                                            <option value="" {{ $branch=='' ? 'selected' : '' }}>All
                                                            </option>
                                                            <option value="1" {{ $branch=='1' ? 'selected' : '' }}>
                                                                Digitrans
                                                            </option>
                                                            <option value="2" {{ $branch=='2' ? 'selected' : '' }}>Balai
                                                                Lelang
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </center>
                                    </form>
                                    <div id="chartdiv" style="height: 100vh !important;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="layout-px-spacing">
        <div class="row layout-top-spacing" id="cancel-row">
            <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
                <div class="widget-content widget-content-area br-6">
                    <div class="row mb-5 no-print">
                        <div class="col-md-6">
                            <h5 class="mt-2">Laba Rugi</h5>
                        </div>
                        <div class="col-md-12 mt-5">

                            <form method="GET" id="form_filter">
                                @csrf
                                <div class="container mt-5 mb-5">
                                    <div class="row justify-content-center">
                                        <div class="col-md-3 text-left">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0rem;">Mode</label>
                                                <select name="mode" id="mode" class="form-control"
                                                    onchange="changeMode(this.value)">
                                                    <option value="1" {{ $mode=='1' ? 'selected' : '' }}>Month</option>
                                                    <option value="2" {{ $mode=='2' ? 'selected' : '' }}>Month to Month
                                                    </option>
                                                    <option value="3" {{ $mode=='3' ? 'selected' : '' }}>Date to Date
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 text-left">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0rem;">Branch</label>
                                                <select name="branch" id="branch" class="form-control">
                                                    <option value="" {{ $branch=='' ? 'selected' : '' }}>All</option>
                                                    <option value="1" {{ $branch=='1' ? 'selected' : '' }}>Digitrans
                                                    </option>
                                                    <option value="2" {{ $branch=='2' ? 'selected' : '' }}>Balai Lelang
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center">
                                        <div class="col-md-3 text-left mode1">
                                            <label style="margin-bottom: 0rem;">Month Year</label>
                                            <input type="month" name="filter" id="filter" class="form-control"
                                                value="{{$filter}}">
                                        </div>
                                        <div class="col-md-6 d-none mode2">
                                            <div class="input-group">
                                                <input type="month" name="filter_start" id="filter_start"
                                                    class="form-control" value="{{$filter_start}}">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">s/d</span>
                                                </div>
                                                <input type="month" name="filter_end" id="filter_end"
                                                    class="form-control" value="{{$filter_end}}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 d-none mode3">
                                            <div class="input-group">
                                                <input type="date" name="date_start" id="date_start"
                                                    max="{{ date('Y-m-d') }}" class="form-control"
                                                    value="{{$date_start}}">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">s/d</span>
                                                </div>
                                                <input type="date" name="date_end" id="date_end"
                                                    max="{{ date('Y-m-d') }}" class="form-control"
                                                    value="{{$date_end}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center mt-3">
                                        <div class="col-md-4">
                                            <button class="btn bg-success btn-md mr-1" onclick="submitFilter()"><i
                                                    class="bi bi-search"></i> Process</button>
                                            <a href="{{url('/accounting/profit_loss')}}" class="btn bg-danger btn-md"><i
                                                    class="bi bi-arrow-repeat"></i>
                                                Reset</a>
                                            <button type="button" class="btn btn-info" onclick="window.print()"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-printer">
                                                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                                    <path
                                                        d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                                    </path>
                                                    <rect x="6" y="14" width="12" height="8"></rect>
                                                </svg>&nbsp;Cetak</button>

                                        </div>

                                    </div>

                                </div>
                            </form>


                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <hr class="bg-success">
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="invoice-header-section">
                            <div class="invoice-container">
                                <div id="ct">
                                    <div class="invoice-0001">
                                        <div class="content-section animated animatedFadeInUp fadeInUp">
                                            <div class="inv--product-table-section">
                                                <div class="card-header bg-secondary text-center p-3">
                                                    <h6 class="font-weight-bold text-uppercase text-white">PT. Digital
                                                        Trans Indonesia</h6>
                                                    <h6 class="font-weight-bold text-uppercase text-white">Laporan Laba
                                                        Rugi</h6>
                                                    <h6 class="font-weight-bold text-uppercase text-white">
                                                        @if($start_date && $finish_date)
                                                        {{ date('d M Y', strtotime($start_date)) }} - {{ date('d M Y',
                                                        strtotime($finish_date)) }}
                                                        @elseif($start_date)
                                                        {{ date('d M Y', strtotime($start_date)) }}
                                                        @elseif($finish_date)
                                                        {{ date('d M Y', strtotime($finish_date)) }}
                                                        @else
                                                        Semua Periode
                                                        @endif
                                                    </h6>
                                                </div>
                                                @php
                                                $total_penjualan_dagang= 0;
                                                $total_biaya = 0;
                                                $total_beban = 0;
                                                $total_beban_pemeliharaan = 0;
                                                $total_beban_penyusutan = 0;
                                                $total_pendapatan = 0;
                                                $total_beban_lainnya = 0;


                                                $total_actual = 0;
                                                $percentage_actual = 0;
                                                @endphp

                                                @foreach ($coa->where('parent_id',0) as $coaParent)

                                                @foreach ($coaParent->child() as $coaChild)
                                                @if (substr($coaChild->code,0,1) == '4')
                                                @php
                                                $total_penjualan_dagang += $coaChild->balancePL($filter_start,
                                                $filter_end, $branch);
                                                @endphp

                                                @elseif (substr($coaChild->code,0,1) == '5')
                                                @php
                                                $total_biaya += $coaChild->balancePL($filter_start, $filter_end,
                                                $branch);
                                                @endphp

                                                @elseif (substr($coaChild->code,0,1) == '6')
                                                @if (substr($coaChild->code,0,2) == '60')
                                                @php
                                                $total_beban += $coaChild->balancePL($filter_start, $filter_end,
                                                $branch);
                                                @endphp
                                                @elseif (substr($coaChild->code,0,2) == '61')
                                                @php
                                                $total_beban_pemeliharaan += $coaChild->balancePL($filter_start,
                                                $filter_end, $branch);
                                                @endphp
                                                @elseif (substr($coaChild->code,0,2) == '62')
                                                @php
                                                $total_beban_penyusutan += $coaChild->balancePL($filter_start,
                                                $filter_end, $branch);
                                                @endphp
                                                @endif

                                                @elseif (substr($coaChild->code,0,1) == '7')
                                                @if (substr($coaChild->code,0,2) == '70')
                                                @php
                                                $total_pendapatan += $coaChild->balancePL($filter_start, $filter_end,
                                                $branch);
                                                @endphp
                                                @elseif (substr($coaChild->code,0,2) == '71')
                                                @php
                                                $total_beban_lainnya += $coaChild->balancePL($filter_start, $filter_end,
                                                $branch);
                                                @endphp
                                                @endif

                                                @endif
                                                @endforeach

                                                @endforeach
                                                <div class="card table-responsive"
                                                    style="font-weight: 1000; max-height:650px;overflow: auto;">
                                                    <table>
                                                        <thead
                                                            class="text-center text-white table table-striped table-bordered mb-5">
                                                            <tr>
                                                                <th>Description</th>
                                                                <th>Actual</th>
                                                                <th>%</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="text-dark table-bordered">
                                                            @foreach ($coa->where('parent_id',
                                                            0) as $coaParent)
                                                            @if (substr($coaParent->code,0,1) == '4' ||
                                                            substr($coaParent->code,0,1) == '5' ||
                                                            substr($coaParent->code,0,1) == '6' ||
                                                            substr($coaParent->code,0,1) == '7')
                                                            @php
                                                            $percentage_each_parent = 0;
                                                            @endphp
                                                            <tr class="bg-primary">
                                                                <td class="bg primary" style="padding: 5px;">
                                                                    {{$coaParent->name}}
                                                                </td>
                                                                <td>

                                                                </td>
                                                                <td>

                                                                </td>
                                                            </tr>


                                                            @foreach ($coaParent->child() as $coaChild)
                                                            @php
                                                            $total_each_coa=0;
                                                            $precentage_each_coa = 0;
                                                            @endphp
                                                            @php
                                                            $total_each_coa += $coaChild->balancePL($filter_start,
                                                            $filter_end, $branch);
                                                            $percentage_each_coa = $coaChild->percentage(
                                                            $total_each_coa, $total_penjualan_dagang);
                                                            $percentage_each_parent += $percentage_each_coa;
                                                            @endphp
                                                            <tr class="text-right">
                                                                <td class="text-left" style="padding: 5px;">
                                                                    {{$coaChild->name}}
                                                                </td>
                                                                <td style="padding: 5px;">
                                                                    Rp. {{number_format( $total_each_coa, 2, ',', '.')
                                                                    }}
                                                                </td>
                                                                <td style="padding: 10px;">
                                                                    {{number_format($percentage_each_coa, 2, ',',
                                                                    '.')}} %
                                                                </td>
                                                            </tr>
                                                            @endforeach

                                                            <tr class="text-center bg-primary">
                                                                <td class="text-left" style="padding: 5px;">
                                                                    Total
                                                                </td>
                                                                <td>
                                                                    @if (substr($coaChild->code,0,1) == '4')
                                                                    Rp. {{number_format( $total_penjualan_dagang, 2,
                                                                    ',', '.')
                                                                    }}
                                                                    @elseif (substr($coaChild->code,0,1) == '5')
                                                                    Rp. {{number_format( $total_biaya, 2, ',', '.')
                                                                    }}
                                                                    @elseif (substr($coaChild->code,0,1) == '6')

                                                                    @if (substr($coaChild->code,0,2) == '60')
                                                                    Rp. {{number_format( $total_beban, 2, ',', '.')
                                                                    }}

                                                                    @elseif (substr($coaChild->code,0,2) == '61')
                                                                    Rp. {{number_format( $total_beban_pemeliharaan, 2,
                                                                    ',', '.')
                                                                    }}

                                                                    @elseif (substr($coaChild->code,0,2) == '62')
                                                                    Rp. {{number_format($total_beban_penyusutan, 2,
                                                                    ',', '.')
                                                                    }}
                                                                    @endif

                                                                    @elseif (substr($coaChild->code,0,1) == '7')
                                                                    @if (substr($coaChild->code,0,2) == '70')
                                                                    Rp. {{number_format($total_pendapatan, 2,
                                                                    ',', '.')
                                                                    }}

                                                                    @elseif (substr($coaChild->code,0,2) == '71')
                                                                    Rp. {{number_format($total_beban_lainnya, 2,
                                                                    ',', '.')
                                                                    }}
                                                                    @endif

                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    {{number_format($percentage_each_parent, 2, ',',
                                                                    '.')}} %
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="height:20px; border:none !important;"></td>
                                                            </tr>

                                                            @endif
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot
                                                            class="text-center text-white table table-striped table-bordered">
                                                            @php
                                                            $total_actual = $total_penjualan_dagang - $total_biaya
                                                            - $total_beban - $total_beban_pemeliharaan -
                                                            $total_beban_penyusutan - $total_pendapatan
                                                            -$total_beban_lainnya;

                                                            $percentage_actual = $total_penjualan_dagang == 0 ?
                                                            0:(float)(
                                                            $total_actual/
                                                            $total_penjualan_dagang) * 100;
                                                            @endphp
                                                            <td class="text-left"> Nett Profit :</td>
                                                            <td> Rp. {{number_format( $total_actual, 2, ',', '.')}}
                                                            </td>
                                                            <td> {{number_format( $percentage_actual, 2, ',', '.')}} %
                                                            </td>
                                                        </tfoot>
                                                    </table>

                                                </div>

                                                <div class="card-footer text-right">

                                                    <div class="row">
                                                        <div class="col-md-9 col-sm-9 col-xs-9">
                                                            <h6
                                                                class="text-right text-dark font-weight-bold text-uppercase">
                                                                Nett Profit : Rp. {{number_format( $total_actual, 2,
                                                                ',', '.')}}</h6>
                                                        </div>
                                                        <div class="col-md-3 col-sm-3 col-xs-3">
                                                            <h6
                                                                class="text-right text-dark font-weight-bold text-uppercase">

                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
        $(function () {
            $('#filter').on('change', function () {
                var filter = $(this).val()
                console.log(filter)
            });
            $('#filter_end').on('change', function () {
                var date = $(this).val()
                console.log(date)
            });
            $('#filter_start').on('change', function () {
                var date = $(this).val()
                console.log(date)
            });
            $('#date_end').on('change', function () {
                var date = $(this).val()
                console.log(date)
            });
            $('#date_start').on('change', function () {
                var date = $(this).val()
                console.log(date)
            });


             
            @if($mode == '1')
				$('.mode2').addClass('d-none');
				$('.mode3').addClass('d-none');
				$('.mode1').removeClass('d-none');
			@elseif($mode == '2')
				$('.mode1').addClass('d-none');
				$('.mode3').addClass('d-none');
				$('.mode2').removeClass('d-none');
            @elseif($mode == '3')
                $('.mode1').addClass('d-none');
                $('.mode2').addClass('d-none');
				$('.mode3').removeClass('d-none');
			@endif
        });
        
        function changeMode(val){
			if(val == '1'){
				$('.mode1').removeClass('d-none');
				$('.mode2').addClass('d-none');
				$('.mode3').addClass('d-none');
			}else if(val == '2'){
				$('.mode2').removeClass('d-none');
				$('.mode1').addClass('d-none');
				$('.mode3').addClass('d-none');
			}else{
                $('.mode3').removeClass('d-none');
				$('.mode1').addClass('d-none');
				$('.mode2').addClass('d-none');
            }
		}
        

        function submitFilter() {
            loadingOpen('.content');
			$("#form_filter").submit(function(e){
				var isValid = true;
				
				if($('#mode').val() == '1'){
					$('#filter_start').val('');
					$('#filter_end').val('');
					$('#date_start').val('');
					$('#date_end').val('');
				}else if($('#mode').val() == '2'){
					if(!$('#filter_start').val() && !$('#filter_end').val()){
						isValid = false;
					}
					$('#filter').val('');
					$('#date_start').val('');
					$('#date_end').val('');
				}else{
                    if(!$('#date_start').val() && !$('#date_end').val()){
						isValid = false;
					}
					$('#filter').val('');
					$('#filter_start').val('');
					$('#filter_end').val('');
                }
				
				if(isValid == false){
					notif('error', 'bg-danger', 'Please check your inputs form.');
					e.preventDefault(e);
				}
				
				loadingClose('.content');
			});
        }

    </script>
    <script>
        function submitFilterYear() {
            loadingOpen('.content');
            $('#form_filter_year').submit();
        }
        
        am4core.ready(function() {

        am4core.useTheme(am4themes_animated);

        var chart = am4core.create("chartdiv", am4charts.XYChart);

        chart.legend = new am4charts.Legend();

        var data = [
			@php
				foreach($total_nett as $row){
			@endphp
				{
				  "month": "{{ date('M',strtotime($row['month'])) }}",
				  "total_actual": {{ $row['total_actual'] }},
				},
			@php
				}
			@endphp
			];
      
        /* Create axes */
        var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
        categoryAxis.dataFields.category = "month";
        categoryAxis.renderer.grid.template.disabled = true;
        categoryAxis.renderer.cellStartLocation = 0.1;
        categoryAxis.renderer.cellEndLocation = 0.9;
        categoryAxis.renderer.minGridDistance = 30;

        /* Create value axis */
        var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
        valueAxis.renderer.grid.template.disabled = false;

        /* Create series */
        var columnSeries = chart.series.push(new am4charts.ColumnSeries());
        columnSeries.name = "NETT PROFIT";
        columnSeries.dataFields.valueY = "total_actual";
        columnSeries.dataFields.categoryX = "month";

        columnSeries.columns.template.tooltipText = "[#fff font-size: 15px]{name} in {categoryX}:\n[/][#fff font-size: 20px]{valueY}[/] [#fff]{additional}[/]";
        columnSeries.columns.template.propertyFields.fillOpacity = "fillOpacity";
        columnSeries.columns.template.propertyFields.stroke = "stroke";
        columnSeries.columns.template.propertyFields.strokeWidth = "strokeWidth";
        columnSeries.columns.template.propertyFields.strokeDasharray = "columnDash";
        columnSeries.tooltip.label.textAlign = "middle";
        columnSeries.fill = am4core.color("#6c32cc");
        columnSeries.columns.template.width = am4core.percent(100);


        
        chart.data = data;

        });
    </script>