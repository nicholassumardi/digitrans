<style>
    .bg-cyan {
        background-color: var(--cyan);
    }

    hr {
        margin: 1rem 0;
        color: inherit;
        background-color: currentColor;
        border: 0;
        opacity: 0.25;
    }

    .modal-dialog {
        max-width: 100vw !important;
        margin: 0;
        top: 0;
        bottom: 0;
        left: 0;
        right: 0;
        height: 100vh !important;
        width: 100vw !important;
        display: flex !important;
    }

    .modal-content {
        height: auto;
        height: 100vh;
        border-radius: 0;
        border: none;
        overflow-y: auto;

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
    <div class="layout-px-spacing">
        <div class="row layout-top-spacing" id="cancel-row">
            <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
                <div class="widget-content widget-content-area br-6">
                    <div class="row mb-5 no-print">
                        <div class="col-md-6">
                            <h5 class="mt-2">Neraca</h5>
                        </div>
                    </div>
                    <div class="card mb-5">
                        <div class="card-header bg-secondary text-center p-3">
                            <h6 class="font-weight-bold text-uppercase text-white">PT. Digital Trans Indonesia</h6>
                            <h6 class="font-weight-bold text-uppercase text-white">Laporan Neraca</h6>
                            <h6 class="font-weight-bold text-uppercase text-white">{{$filter == '' ? 'Semua Periode' :
                                date('M Y',strtotime($filter));
                                }}</h6>
                        </div>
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
                                                <option value="2" {{ $mode=='2' ? 'selected' : '' }}>Date</option>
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
                                    <div class="col-md-3 text-left mode1">
                                        <label style="margin-bottom: 0rem;">Month Year</label>
                                        <input type="month" name="filter" id="filter" class="form-control"
                                            value="{{$filter}}">
                                    </div>
                                    <div class="col-md-3 text-left d-none mode2">
                                        <div class="form-group">
                                            <label style="margin-bottom: 0rem;">Date</label>
                                            <input type="date" name="date" id="date" class="form-control"
                                                style="height:32px;" value="{{$date}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-center mt-3">
                                    <div class="col-md-3">
                                        <button class="btn bg-success btn-md mr-3" onclick="submitFilter()"><i
                                                class="bi bi-search"></i> Process</button>
                                        <a href="#" class="btn bg-danger btn-md" onclick="reset()"><i
                                                class="bi bi-arrow-repeat"></i>
                                            Reset</a>
                                    </div>

                                </div>
                            </div>
                        </form>
                        <div class="container-fluid mb-3">
                            <div class="row justify-content-around"
                                style="font-size:12px;font-weight:700;max-height:450px;overflow: auto;">
                                <div class="col-md-6">
                                    <div class="card">
                                        <h2 class="card-header text-center bg-success text-dark"
                                            style="font-weight: 700;">
                                            ASSETS</h2>

                                        {{-- SUM GRANDTOTAL --}}
                                        @php $total_assets = 0; @endphp


                                        @foreach ($coa->where('parent_id', 0) as $coaParent)
                                        @if (substr($coaParent->code,0,1) == '1')

                                        {{-- SUM PARENT COA --}}
                                        @php $total_each_assets = 0; @endphp


                                        <div class="card-body">
                                            <div class="card ">
                                                <div class="card-body bg-cyan">
                                                    <h5 class="card-title text-white" style="font-weight:700;">
                                                        {{$coaParent->name}}</h5>
                                                </div>
                                                @foreach ($coaParent->child() as $coaChild)

                                                {{-- SUM TOTAL EACH COA --}}
                                                @php $total_nodes_coa_assets = 0; @endphp

                                                @php
                                                $total_nodes_coa_assets += $coaChild->balance($filter, $branch);
                                                $total_each_assets += $coaChild->balance($filter, $branch);
                                                $total_assets += $coaChild->balance($filter, $branch);
                                                @endphp


                                                <ul class="list-group list-group-flush">
                                                    <li class="d-flex justify-content-between list-group-item">
                                                        <a href="#" class="text-primary showDetailAsset"
                                                            style="font-weight:700; font-size: 8pt" id="showDetail"
                                                            data-value="{{$coaChild->id}}">
                                                            {{$coaChild->name}}</a>
                                                        <p class=" text-dark" style="font-weight:700; font-size: 8pt">
                                                            Rp {{ number_format($total_nodes_coa_assets, 2, ',', '.') }}
                                                        </p>
                                                    </li>
                                                </ul>
                                                @endforeach
                                                <div
                                                    class="text-white card-footer bg-cyan d-flex justify-content-between">
                                                    <h5 class="text-white" style="font-weight:700;">Total</h5>
                                                    <h5 class="text-white" style="font-weight:700;">Rp {{
                                                        number_format($total_each_assets, 2, ',', '.') }}</h5>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        @endforeach

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <h2 class="card-header text-center bg-danger text-dark"
                                            style="font-weight: 700;">
                                            LIABILITIES</h2>

                                        {{-- SUM GRANDTOTAL --}}
                                        @php $total_liabilities = 0; @endphp

                                        @foreach ($coa->where('parent_id', 0) as $coaParent)
                                        @if (substr($coaParent->code,0,1) == '2' || substr($coaParent->code,0,1) == '3')

                                        {{-- SUM PARENT COA --}}
                                        @php $total_each_liabilities = 0; @endphp

                                        <div class="card-body">
                                            <div class="card ">
                                                <div class="card-body bg-cyan">
                                                    <h5 class="card-title text-white" style="font-weight:700;">
                                                        {{$coaParent->name}}</h5>
                                                </div>
                                                @foreach ($coaParent->child() as $coaChild)

                                                {{-- SUM TOTAL EACH COA --}}
                                                @php $total_nodes_coa_liabilities = 0; @endphp

                                                @php
                                                $total_nodes_coa_liabilities += $coaChild->balance($filter, $branch);
                                                $total_each_liabilities += $coaChild->balance($filter, $branch);
                                                $total_liabilities += $coaChild->balance($filter, $branch);
                                                @endphp


                                                <ul class="list-group list-group-flush">
                                                    <li class="d-flex justify-content-between list-group-item">
                                                        <a href="#" class="text-primary showDetailLiability"
                                                            style="font-weight:700; font-size: 8pt" id="showDetail"
                                                            data-value="{{$coaChild->id}}">
                                                            {{$coaChild->name}}</a>
                                                        <p class="text-dark" style="font-weight:700; font-size: 8pt">
                                                            Rp {{ substr($coaChild->code,0,4) == '3003' ?
                                                            number_format($total_nodes_coa_liabilities +
                                                            $retained_earning, 2, ',',
                                                            '.'):number_format($total_nodes_coa_liabilities, 2, ',',
                                                            '.') }}
                                                        </p>

                                                    </li>
                                                </ul>
                                                @endforeach
                                                </ul>
                                                <div
                                                    class="text-white card-footer bg-cyan d-flex justify-content-between">
                                                    <h5 class="text-white" style="font-weight:700;">Total</h5>
                                                    <h5 class="text-white" style="font-weight:700;">
                                                        Rp {{ substr($coaChild->code,0,4) == '3003' ?
                                                        number_format($total_each_liabilities + $retained_earning, 2,
                                                        ',',
                                                        '.'):number_format($total_each_liabilities, 2, ',',
                                                        '.') }}

                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        @endforeach
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md">
                                <div class="text-white card-footer bg-cyan d-flex justify-content-between">
                                    <h5 class="text-white" style="font-weight:700;">TOTAL ASSETS</h5>
                                    <h5 class="text-white" style="font-weight:700;"> Rp {{ number_format($total_assets,
                                        2, ',', '.') }}</h5>
                                </div>
                            </div>
                            <div class="col-md">
                                <div class="text-white card-footer bg-cyan d-flex justify-content-between">
                                    <h5 class="text-white" style="font-weight:700;">TOTAL LIABILITIES</h5>
                                    <h5 class="text-white" style="font-weight:700;"> Rp {{
                                        number_format($total_liabilities + $retained_earning, 2, ',', '.') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade bd-example-modal-lg" id="exampleModalLong" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalLongTitle"> </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="card table-responsive" style="font-weight: 1000; overflow-y: hidden;">
                                <table>
                                    <thead class="text-center text-white table table-striped table-bordered mb-5">
                                        <tr>
                                            <th>Transaction</th>
                                            <th>Type</th>
                                            <th>Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-dark table-bordered" id="rowDebit">

                                    </tbody>
                                    <tfoot class="text-center text-white table table-striped table-bordered">

                                    </tfoot>
                                </table>

                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card table-responsive" style="font-weight: 1000; overflow-y: hidden;">
                                <table>
                                    <thead class="text-center text-white table table-striped table-bordered mb-5">
                                        <tr>
                                            <th>Transaction</th>
                                            <th>Type</th>
                                            <th>Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-dark table-bordered" id="rowCredit">

                                    </tbody>
                                    <tfoot class="text-center text-white table table-striped table-bordered">

                                    </tfoot>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <h3 class="mr-3 bg-success" id="totalDebit"></h3>
                    <h3 class="mr-3 bg-danger" id="totalCredit"></h3>
                    <h3 class="bg-secondary" id="totalDetail"></h3>
                    <button type="button" class="btn btn-secondary ml-auto" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            @if($mode == '1')
				$('.mode2').addClass('d-none');
				$('.mode1').removeClass('d-none');
			@elseif($mode == '2')
				$('.mode1').addClass('d-none');
				$('.mode2').removeClass('d-none');
			@endif
        


        });
        $('.bd-example-modal-lg').on('hidden.bs.modal', function () {
            $('#rowDebit, #rowCredit').html('');
        })

        function changeMode(val){
			if(val == '1'){
				$('.mode1').removeClass('d-none');
				$('.mode2').addClass('d-none');
			}else if(val == '2'){
				$('.mode2').removeClass('d-none');
				$('.mode1').addClass('d-none');
			}
		}


        function reset(){
            window.location = window.location.href.split("?")[0];
    
        }

        	
        function submitFilter() {
            loadingOpen('.content');
			$("#form_filter").submit(function(e){
				var isValid = true;
				
				if($('#mode').val() == '1'){
					$('#date').val('');
				}else if($('#mode').val() == '2'){
					if($('#date').val() == ''){
						isValid = false;
					}
					$('#filter').val('');
				}
				
				if(isValid == false){
					notif('error', 'bg-danger', 'Please check your inputs form.');
					e.preventDefault(e);
				}
				
				loadingClose('.content');
			});
        }
        

        $('.showDetailAsset, .showDetailLiability').click(function (e) { 
            $('.bd-example-modal-lg').modal('toggle');
            $('#ModalLongTitle').text('Detail'+$(this).text())
            e.preventDefault();

            $.ajax({
                url: '{{ url("accounting/balance_sheet/get_detail") }}',
                type: 'GET',
                async: false,
                data: {
                    id: $(this).data('value'),
                    branch: $('#branch').val(),
                    date: $("#filter").val()
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function(){
                    loadingOpen('.bd-example-modal-lg');
                },
                success: function(response) {
                    loadingClose('.bd-example-modal-lg');
                  
                    if(response.data_debit.length > 0){
                        $.each(response.data_debit, function(i, val) {
                        $('#rowDebit').append(
                            `<tr class="text-center bg-light">
                                <td class="text-left" style="padding: 5px;">
                                    `+val.description+`
                                </td>
                                <td>
                                    `+val.type+`
                                </td>
                                <td>
                                    `+val.nominal.toLocaleString("id-ID", {style:"currency", currency:"IDR"})+`
                                </td>
                            </tr>`
                        );
                    });
                    }else{
                        $('#rowDebit').append(
                            `<tr class="text-center bg-light">
                                <td colspan="3">
                                    No Data
                                </td>
                            </tr>`
                        );
                    }
                   
                    if(response.data_credit.length > 0){
                    $.each(response.data_credit, function(i, val) {
                        $('#rowCredit').append(
                            `<tr class="text-center bg-light">
                                <td class="text-left" style="padding: 5px;">
                                    `+val.description+`
                                </td>
                                <td>
                                    `+val.type+`
                                </td>
                                <td>
                                    `+val.nominal.toLocaleString("id-ID", {style:"currency", currency:"IDR"})+`
                                </td>
                            </tr>`
                        );
                    });  
                    }
                    else{
                        $('#rowCredit').append(
                            `<tr class="text-center bg-light">
                                <td colspan="3">
                                    No Data
                                </td>
                            </tr>`
                        );
                    }

                    $('#totalDebit').text('Total Debit : Rp. ' + response.total_debit.toLocaleString("id-ID"));
                    $('#totalCredit').text('Total Credit : Rp. ' + response.total_credit.toLocaleString("id-ID"));
                    $('#totalDetail').text('Total : Rp. ' + response.total.toLocaleString("id-ID"));
                
                },
                error: function() {
                    notif('Server Error!', '#DC3545');
                }
            });
        });
    </script>