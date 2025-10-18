<div id="content" class="main-content">
    <div class="layout-px-spacing">
        <div class="row layout-top-spacing" id="cancel-row">
            <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
                @if($errors->any())
                <div class="alert alert-warning" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><svg aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-x">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg></button>
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @elseif(session('success'))
                <div class="alert bg-success" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><svg aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-x">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg></button>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-check">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    {{ session('success') }}
                </div>
                @elseif(session('failed'))
                <div class="alert bg-danger" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><svg aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-x">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg></button>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-x">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                    {{ session('failed') }}
                </div>
                @endif
                <div class="widget-content widget-content-area br-6">
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <h5 class="mt-2">Buat Pembelian</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="alert alert-arrow-left alert-icon-left alert-light-warning" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-alert-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12" y2="16"></line>
                                </svg>
                                <code class="font-weight-bold">
									Please Choose Debit and Credit carefully.
									</code>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="alert alert-arrow-left alert-icon-left alert-light-warning" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-alert-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12" y2="16"></line>
                                </svg>
                                <code class="font-weight-bold">
									Choosing Credit with parent code 1000 or 1100, Paid Off must equal grandtotal.
									</code>
                            </div>
                        </div>
                    </div>
                    <form action="{{ url('purchase/edit/'.$repayment->id) }}" method="POST" id="form_data">
                        @csrf
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-8">
                                    <label>Vendor :</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-11">
                                    <select name="vendor_id" id="vendor_id" class="select2 form-control"
                                        style="width:100%;" required>
                                        <option value="">-- Pilih --</option>
                                        @foreach($vendor as $v)
                                        <option value="{{ $v->id }}" {{ $v->id == old('vendor_id') ? 'selected' : ''
                                            }}>{{
                                            $v->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button class="btn btn-lg btn-success" type="button" onclick="addContent()"><i
                                            class="bi bi-plus-square"></i></button>
                                </div>
                            </div>

                        </div>
                        <div class="form-group">
                            <hr class="bg-success">
                            <table class="table table-bordered table-striped">
                                <thead class="table-primary">
                                    <tr class="text-center font-weight-bold">
                                        <td>Vendor</td>
                                        <td>#</td>
                                    </tr>
                                </thead>
                                <tbody id="data_vendor">

                                </tbody>
                            </table>
                        </div>
                        <div class="form-group">
                            <hr class="bg-success">
                        </div>
                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered table-striped">
                                <thead class="table-primary">
                                    <tr class="text-center font-weight-bold">
                                        <td>#</td>
                                        <td>Order</td>
                                        <td>No SJ</td>
                                        <td>Qty</td>
                                        <td>Berat</td>
                                        <td>Harga Per Kg</td>
                                        <td>Total</td>
                                        <td>Pecah</td>
                                        <td>Telat</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(old('repayment_detail'))
                                    @php
                                    $letter_way = App\Models\LetterWay::whereHas('order', function($query) {
                                    $query->where('vendor_id', old('vendor_id'));
                                    })
                                    ->whereNotExists(function($query) {
                                    $query->select(DB::raw(1))
                                    ->from('repayment_details')
                                    ->whereColumn('repayment_details.letter_way_id', 'letter_ways.id');
                                    })
                                    ->where('status', 2)
                                    ->get();
                                    @endphp
                                    @foreach($letter_way as $key => $lw)
                                    @php
                                    $price = $lw->destination->destinationPrice->last();
                                    $find_id = in_array($lw->id, old('repayment_detail'));
                                    $statsTelat = "";
                                    $pecah = "";
                                    if($lw->legalize_received_date > $lw->order->date) {
                                    $datetime1 = new DateTime($lw->legalize_received_date);
                                    $datetime2 = new DateTime($lw->order->date);
                                    $interval = $datetime1->diff($datetime2);
                                    $statsTelat = 'Telat: ' . $interval->format('%a') . "Hari";
                                    } else {
                                    $statsTelat = '-';
                                    }
                                    @endphp

                                    <tr class="text-center">
                                        <td class="align-middle">
                                            <input type="checkbox" name="repayment_detail[]" value="{{ $lw->id }}"
                                                onclick="grandtotal()" {{ $find_id ? 'checked' : '' }}>
                                        </td>
                                        <td class="align-middle">{{ $lw->order->code }}</td>
                                        <td class="align-middle">{{ $lw->number }}</td>
                                        <td class="align-middle">{{ $lw->qty }} {{ $lw->order->unit->name }}</td>
                                        <td class="align-middle">{{ $lw->weight }} Kg</td>
                                        <td class="align-middle">Rp {{ number_format($price->price_vendor) }}</td>
                                        <td class="align-middle">
                                            Rp {{ number_format($price->price_vendor * ($lw->weight * $lw->qty)) }}
                                        </td>
                                        <td class="align-middle">{{ $lw->ttbr_qty }} {{ $lw->order->unit->name }}</td>
                                        <td class="align-middle">{{ $statsTelat }}</td>
                                    </tr>
                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-5">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="text-center form-group">
                                        <label>Tanggal Pembelian</label>
                                        <input type="date" class="form-control" name="created_at" id="created_at"
                                            value="{{date('Y-m-d', strtotime($repayment->created_at))}}" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center form-group">
                                        <label>Jatuh Tempo</label>
                                        <input type="date" class="form-control" name="due_date" id="due_date"
                                            value="{{$repayment->due_date}}" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center form-group">
                                        <label>Nomor Refrensi</label>
                                        <input type="text" class="form-control" name="reference" id="reference"
                                            placeholder="Masukan nomor refrensi"
                                            value="{{ old('reference') ? old('reference') : ($repayment->reference ? $repayment->reference : '') }}">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="text-center form-group">
                                        <label>Pajak (PPn)</label>
                                        <div class="form-group input-group">
                                            <input type="number" class="form-control" name="tax" id="tax"
                                                value="{{ old('tax') ? old('tax') :  ($repayment->tax ? $repayment->tax : 0) }}"
                                                placeholder="0" onkeyup="grandtotal()">
                                            <div class="input-group-append">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center form-group">
                                        <label>Pajak (PPh)</label>
                                        <div class="form-group input-group">
                                            <input type="number" class="form-control" name="tax_pph" id="tax_pph"
                                                value="{{ old('tax_pph') ? old('tax_pph') : ($repayment->tax_pph ? $repayment->tax_pph : 0) }}"
                                                placeholder="0" step="any">
                                            <div class="input-group-append">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Debit :</label>
                                        <select name="coa_debit" id="coa_debit" class="form-control select2"
                                            style="width:100%;">
                                            @foreach($coa_debit as $cb)
                                            <optgroup label="{{ $cb->code }}&nbsp;&nbsp;&nbsp;&nbsp;{{ $cb->name }}">
                                                @foreach($cb->sub->where('status', 1) as $s)
                                                <option value="{{ $s->id }}">
                                                    {{ $s->code }}&nbsp;&nbsp;&nbsp;&nbsp;{{ $s->name }}
                                                </option>
                                                @endforeach
                                            </optgroup>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Credit :</label>
                                        <select name="coa_credit" id="coa_credit" class="form-control select2"
                                            style="width:100%;">
                                            @foreach($coa_credit as $cc)
                                            <optgroup label="{{ $cc->code }}&nbsp;&nbsp;&nbsp;&nbsp;{{ $cc->name }}">
                                                @foreach($cc->sub->where('status', 1) as $s)
                                                <option value="{{ $s->id }}">
                                                    {{ $s->code }}&nbsp;&nbsp;&nbsp;&nbsp;{{ $s->name }}
                                                </option>
                                                @endforeach
                                            </optgroup>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="text-center form-group">
                                        <label>Grandtotal</label>
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="hidden" class="form-control" name="total" id="total">
                                            <input type="text" class="form-control" name="total1" id="total1"
                                                placeholder="0" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="text-center form-group">
                                        <label>Terbayar</label>
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="text" class="form-control" name="paid_off" id="paid_off"
                                                placeholder="0" onkeyup="formatRupiah(this)"
                                                value="{{$repayment->paid_off}}">
                                        </div>
                                        <small id="message_paid_off"></small>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="text-center form-group">
                                        <label>Tagihan</label>
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                <span class="input-group-text">Rp</span>
                                            </div>

                                            <input type="hidden" class="form-control" name="newbill" id="newbill">
                                            <input type="text" class="form-control" name="bill" id="bill"
                                                placeholder="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <hr class="bg-success d-none" id="hr_coa">
                        </div>
                        <div class="d-none" id="row_coa">
                            <b>Pembayaran</b> <br><br>
                        </div>
                        <div class="row d-none" id="row_coa2">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Debit :</label>
                                    <select name="coa_debit_pembayaran" id="coa_debit_pembayaran"
                                        class="form-control select2" style="width:100%;" disabled>
                                        @foreach($coa_credit as $cb)
                                        <optgroup label="{{ $cb->code }}&nbsp;&nbsp;&nbsp;&nbsp;{{ $cb->name }}">
                                            @foreach($cb->sub->where('status', 1) as $s)
                                            <option value="{{ $s->id }}">
                                                {{ $s->code }}&nbsp;&nbsp;&nbsp;&nbsp;{{ $s->name }}
                                            </option>
                                            @endforeach
                                        </optgroup>
                                        @endforeach
                                    </select>

                                    <input type="hidden" id="coa_credit_value" value="{{ $s->code }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Credit :</label>
                                    <select name="coa_credit_pembayaran" id="coa_credit_pembayaran"
                                        class="form-control select2" style="width:100%;">
                                        @foreach($coa_credit as $cc)
                                        @if (substr($cc->code,0,1) != '2')
                                        <optgroup label="{{ $cc->code }}&nbsp;&nbsp;&nbsp;&nbsp;{{ $cc->name }}">
                                            @foreach($cc->sub->where('status', 1) as $s)
                                            <option value="{{ $s->id }}">
                                                {{ $s->code }}&nbsp;&nbsp;&nbsp;&nbsp;{{ $s->name }}
                                            </option>
                                            @endforeach
                                        </optgroup>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <hr class="bg-success">
                        </div>
                        <div class="form-group text-right">
                            <a href="{{ url('purchase') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" id="btn_create" class="btn btn-primary">Buat</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(function() {
		$('#datatable').DataTable();
		$('.select2').select2({
			placeholder: '-- Pilih --'
		});

		$("#form_data").submit(function() {
			$("#coa_debit_pembayaran").attr("disabled", false);
		});
		$("#coa_credit").change(function () { 
			$('#coa_debit_pembayaran').val($('#coa_credit').val()).trigger('change');
		});

		
		const hutang_id = ['38','39','40','41','42'];
		const bank_and_kas_id = ['2','3','5','6','7','8'];

		
		$('#paid_off, #coa_credit').on('keyup change', function () {
			var total    = parseFloat($('#total').val());
			var paid_off = $('#paid_off').val().replace(/[^,\d]/g, '').replace(/,/g, '.');
		// console.log(total);	
			grandtotal()
			if($('#paid_off').val() != 0 && hutang_id.includes($("#coa_credit").val())){
				if($('#paid_off').val()){
					$('#btn_create').attr('disabled', false);
					$('#hr_coa').removeClass('d-none');
					$('#row_coa').removeClass('d-none');
					$('#row_coa2').removeClass('d-none');
				}else{
					$('#hr_coa').addClass('d-none');
					$('#row_coa').addClass('d-none');
					$('#row_coa2').addClass('d-none');
				}
			}else if(paid_off != total && bank_and_kas_id.includes($('#coa_credit').val())){
				$('#btn_create').attr('disabled', true);
				$('#hr_coa').addClass('d-none');
				$('#row_coa').addClass('d-none');
				$('#row_coa2').addClass('d-none');
			}else{
				$('#btn_create').attr('disabled', false);
				$('#hr_coa').addClass('d-none');
				$('#row_coa').addClass('d-none');
				$('#row_coa2').addClass('d-none');
			}
		});


		$('#data_vendor').on('click', '.delete_data_vendor', function() {
		let vendor_id   = $('.vendor_id option:selected');
		var vendorName = [];

		$.ajax({
			url: '{{ url("purchase/get_letter_way") }}',
			type: 'POST',
			dataType: 'JSON',
			data: {
				vendor_id: $(this).val()
			},
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			beforeSend: function() {
				loadingOpen('.widget-content');
				// $('#datatable').DataTable().clear().draw();
			},
			success: function(response) {
				loadingClose('.widget-content');
				$.each(response, function(i, val) {
					if(!vendorName.includes(val.vendor_name)){
						vendorName.push(val.vendor_name);
					}	
				})
				var className = '.'+vendorName;
				$('#datatable').DataTable().rows(className).remove().draw();
				// console.log(vendorName)
				// $('td').find().closest('tr').remove();
			},
			error: function() {
				loadingClose('.widget-content');
				notif('Server Error!', '#DC3545');
			}
		});

		// console.log(rowData);
		// console.log(vendorName);
		vendorList.pop(vendor_id.text());
		$(this).closest('tr').remove();

	});


	$('#paid_off').keyup(function() {
			var total    = parseFloat($('#total').val());
			var paid_off = $('#paid_off').val().replace(/[^,\d]/g, '').replace(/,/g, '.');
		
			if(paid_off != '') {
				if(paid_off > total) {
					$('#paid_off').addClass('is-invalid');
					$('#message_paid_off').addClass('badge badge-danger');
					$('#message_paid_off').text('Pembayaran melampaui jumlah tagihan');
					$('#btn_create').attr('disabled', false);
				} else {
					$('#paid_off').removeClass('is-invalid');
					$('#message_paid_off').removeClass('badge badge-danger');
					$('#message_paid_off').text('');
					$('#btn_create').attr('disabled', false);
				}
			} else {
				$('#paid_off').removeClass('is-invalid');
				$('#message_paid_off').removeClass('badge badge-danger');
				$('#message_paid_off').text('');
				$('#btn_create').attr('disabled', false);	
			}
		});

		grandtotal();


        var vendorIdList = <?= json_encode($repayment->repaymentVendorDetail()->get()) ?>;
        vendorIdList.forEach(row => {
             $('#vendor_id').val(row['vendor_id']).attr("selected","selected").trigger('change');
             addContent();
             vendorId.push(row['vendor_id'])
        }); 
	});

	function grandtotal() {
		$.ajax({
			url: '{{ url("purchase/total_repayment") }}',
			type: 'GET',
			dataType: 'JSON',
			data: $('#form_data').serialize(),
			success: function(response) {
				$('#total').val(response.total);
				$('#total1').val(response.newtotal);
				$('#bill').val(response.bill);
				$('#newbill').val(response.newbill);
			}
		});
	}

	function getLetterWay() {
        var letterWayId = [];
        var letterWayIdHaveDetail = <?= json_encode($repayment->repaymentDetail()->get()) ?>;
        letterWayIdHaveDetail.forEach(row => {
            letterWayId.push(row['letter_way_id']);
        }); 
		$.ajax({
			url: '{{ url("purchase/get_letter_way") }}',
			type: 'POST',
			dataType: 'JSON',
			data: {
				vendor_id: $('#vendor_id').val(),
                id: '{{$repayment->id}}'
			},
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			beforeSend: function() {
				loadingOpen('.widget-content');
				// $('#datatable').DataTable().clear().draw();
			},
			success: function(response) {
				loadingClose('.widget-content');
				$.each(response, function(i, val) {
					var rowNode = $('#datatable').DataTable().row.add([
						`<input class="`+val.vendor_name+`" type="checkbox" id="` + val.id + `" name="repayment_detail[]" value="` + val.id + `" onclick="grandtotal()" `+ (letterWayId.includes(val.id) == true ? "checked": "") +`>`,
						val.order_code,
						val.number,
						val.qty,
						val.weight,
						val.price,
						val.total,
						val.pecah,
						val.status_telat,
					]).draw().node();

					$(rowNode).addClass(val.vendor_name);
				});
				grandtotal();
			},
			error: function() {
				loadingClose('.widget-content');
				notif('Server Error!', '#DC3545');
			}
		});
	}



	let vendorList = [];
	function addContent() {
      let vendor_id   = $('#vendor_id option:selected');
		
      if(vendor_id.val()) {
		if(!vendorList.includes(vendor_id.text())) {
			vendorList.push(vendor_id.text());
			getLetterWay();
			$('#data_vendor').append(`
				<tr class="text-center">
				   <input type="hidden" name="vendor_detail[]" value="` + vendor_id.val() + `">
				   <td class="align-middle"><span>`+ vendor_id.text() +`</span></td>   
				   <td class="align-middle">
					  <button type="button" value="`+ vendor_id.val() +`" class="btn bg-danger btn-sm delete_data_vendor"><i class="bi bi-trash"></i></button>   
				   </td>
				</tr>
			`);
			}else{
				swalInit.fire('Ooppsss!', 'Duplicate field is not allowed', 'info');
			}
      } else {
         swalInit.fire('Ooppsss!', 'Please entry all field', 'info');
      }
   }
  
   
    </script>