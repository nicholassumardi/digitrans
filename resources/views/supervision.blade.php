<style>
    #datatable_serverside tbody tr.selected td {
        background-color: #94c44b !important;
        color: black !important;
        font-weight: 1000 !important;
    }

    #dropdownCol {
        max-height: 350px;
        overflow: auto;
    }

    .cards tbody tr {
        float: left;
        width: 19rem;
        margin: 0.5rem;
        border: 0.0625rem solid rgba(0, 0, 0, .125);
        border-radius: .25rem;
        box-shadow: 0.25rem 0.25rem 0.5rem rgba(0, 0, 0, 0.25);
    }

    .borderDatatable {
        border: 2px solid var(--primary) !important;
    }

    .cards tbody td {
        display: block;
    }

    .cards thead {
        visibility: hidden;
        /*display: none;*/
    }

    /* roughly prevents the thead from occupying space */
    .cards thead tr:nth-child(1) {
        position: absolute !important;
        top: -9999px !important;
        left: -9999px !important;
    }

    .cards td:before {
        content: attr(data-label);
        position: relative;
        float: left;
        color: #808080;
        min-width: 4rem;
        margin-left: 0;
        margin-right: 1rem;
        text-align: left;
    }

    tr.selected td:before {
        color: #CCC;
    }

    .table .avatar {
        width: 50px;
    }

    .cards .avatar {
        width: 150px;
        margin: 15px;
    }

    .spacing-text {
        line-height: 31px !important;
    }
</style>

<div id="content" class="main-content">
    <div class="layout-px-spacing">
        <div class="layout-top-spacing row">
            <div class="col-md-4 mb-4">
                <div class="card component-card_7 bg-warning">
                    <div class="card-body">
                        <h1 class="rating-count">{{ App\Models\Order::whereIn('status', [1,2])->count() }}</h1>
                        <div class="rating-stars">
                            <small class="r-rating-num text-uppercase font-weight-bold">Total Order Aktif</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card component-card_7 bg-dark">
                    <div class="card-body">
                        <h1 class="rating-count">{{ number_format(App\Helper\Digitrans::retainedEarning(date('Y-m'),
                            ''),2,',','.'), }}</h1>
                        <div class="rating-stars">
                            <small class="r-rating-num text-uppercase font-weight-bold">NETT Profit {{date('M
                                Y')}}</small>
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
        <div class="row layout-top-spacing" id="cancel-row">
            <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
                <div class="widget-content widget-content-area br-6">
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <h5 class="mt-2">Supervision</h5>
                        </div>
                        <div class="col-md-12 mt-5">
                            <div class="form-group">
                                <label>Tanggal Order:</label>
                                <div class="input-group">
                                    <input type="date" name="start_date" id="start_date" max="{{ date('Y-m-d') }}"
                                        class="form-control">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">s/d</span>
                                    </div>
                                    <input type="date" name="finish_date" id="finish_date" max="{{ date('Y-m-d') }}"
                                        class="form-control">
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col">
                                            <label>Archived :</label>
                                            <select name="seen_status" id="seen_status" class="select2 form-control"
                                                style="width:100%;">
                                                <option value="">-- Pilih --</option>
                                                <option value="1">No</option>
                                                <option value="0">Yes</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <hr class="bg-success">
                            </div>
                        </div>
                        <div class="col-md-12 text-right">
                            <button type="button" class="btn btn-secondary" onclick="reset()"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-refresh-ccw">
                                    <polyline points="1 4 1 10 7 10"></polyline>
                                    <polyline points="23 20 23 14 17 14"></polyline>
                                    <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15">
                                    </path>
                                </svg>&nbsp;Reset</button>
                            <button type="button" class="btn btn-success" onclick="loadDataTable()"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-filter">
                                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                </svg>&nbsp;Filter</button>
                            </svg>&nbsp;</button>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="float-md-left float-right mt-3 mr-4">
                                <div class="col"> <button class="btn btn-danger" id="btn-delete-row"
                                        onclick="deleteRow()"><i class="bi bi-trash"></i>
                                        Delete
                                        Rows</button></div>
                            </div>
                            <div class="row float-right mt-3 mr-4">
                                <button onclick="selectAllRow()" class="btn btn-success">(Un) Select All
                                    Rows</button>
                            </div>
                            <div class="row float-right mt-3 mr-4">
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button"
                                        id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        <i class="bi bi-list-ul"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" id="dropdownCol">

                                    </div>
                                </div>
                                <input type="checkbox" data-toggle="toggle" id="changeCard"
                                    data-on="<i class='bi bi-card-list'></i> Card"
                                    data-off="<i class='bi bi-table'></i> Table" data-onstyle="secondary">

                            </div>

                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatable_serverside"
                                    class="table table-bordered table table-striped table-hover nowrap"
                                    style="width:100%">
                                    <thead>
                                        <tr class="text-center">
                                            <th>#</th>
                                            <th>Date</th>
                                            <th>OM</th>
                                            <th>Vendor</th>
                                            <th>Customer</th>
                                            <th>INV</th>
                                            <th>KWI</th>
                                            <th>DIBAYAR (Customer)</th>
                                            <th>Bupot (Customer)</th>
                                            <th>TAG</th>
                                            <th>BAYAR (Vendor)</th>
                                            <th>Bupot (Vendor)</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>



    <script>
        $(function() {
            
            loadDataTable();
            getColName();
            $('.select2').select2({
                placeholder: '-- Pilih --'
            });
            $(function() {
                $('.sidebarCollapse').trigger('click');
            });
            $('#dropdownCol').click(function (e) { 
                e.stopPropagation();
                
            });
            
            select2ServerSide('#filter_order_id', '{{ url("select2_serverside/order") }}');
            $('#datatable_serverside tbody').on('click', 'td.details-control', function() {
                var tr    = $(this).closest('tr');
                var badge = tr.find('span.badge');
                var icon  = tr.find('i.fas');
                var row   = $('#datatable_serverside').DataTable().row(tr);

                if(row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                    badge.first().removeClass('badge-danger');
                    badge.first().addClass('badge-success');
                    icon.first().removeClass('fa-minus');
                    icon.first().addClass('fa-plus');
                } else {
                    row.child(subOrder(row.data())).show();
                    tr.addClass('shown');
                    badge.first().removeClass('badge-success');
                    badge.first().addClass('badge-danger');
                    icon.first().removeClass('fa-plus');
                    icon.first().addClass('fa-minus');
                }
          });
        }); 

        function getColName(){
            var colNames = [];
             $("thead tr th").each(function () {
                colNames.push($(this).text());
            }); 
            
            $('#dropdownCol').append(
                `<div class="form-check">
                    <input class="form-check-input" type="checkbox" id="toggleAll">
                    <label class="form-check-label text-dark font-weight-bold" for="toggleAll" style="font-size:12px;">
                        Select All
                    </label>
                </div>
                <hr>`
             );

             $.each(colNames, function (index, value) { 
                $('#dropdownCol').append(
                `<div class="form-check">
                    <input class="form-check-input toggle-vis" type="checkbox" data-column="`+index+`" id="flexCheckDefault`+index+`">
                    <label class="form-check-label text-dark font-weight-bold" for="flexCheckDefault`+index+`" style="font-size:12px;">
                       `+value+`
                    </label>
                </div>`  
                );
            });              

            $('.toggle-vis').on('change', function (e) {
                e.preventDefault();
                // Get the column API object
                var column =   $('#datatable_serverside').DataTable().column($(this).attr('data-column'));
                // Toggle the visibility
                column.visible(!column.visible());
            });

            $("#toggleAll").change(function (e) { 
                $('input:checkbox').not(this).prop('checked', this.checked);
                $('.toggle-vis').trigger('change');
            });
        }


        $('#datatable_serverside').on('click', 'tbody tr', function () {
                $(this).toggleClass('selected');
                
                var arrId = [];
                
                $('#datatable_serverside tr.selected').each(function(){
                    arrId.push($(this).find('.code').text());
                });
                
                $('#btn-delete-row').val(arrId.join());
        });


        function deleteRow(){
            swal({
                title: 'Anda yakin ingin menghapus?',
                text: 'Data yang dihapus tidak dapat dikembalikan lagi.',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal!',
                reverseButtons: true,
                padding: '2em'
            }).then(function(result) {
                if(result.value) {
                    $.ajax({
                        url: '{{ url("supervision/delete_row") }}',
                        type: 'PATCH',
                        dataType: 'JSON',
                        data: {
                            code: $('#btn-delete-row').val()
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if(response.status == 200){
                                $('#datatable_serverside').DataTable().ajax.reload(null, false);
                                notif(response.message, '#198754');
                            }else{
                                notif(response.message, '#DC3545');
                            }
                        },
                        error: function() {
                            notif('Server Error!', '#DC3545');
                        }
                    });
                }
            });
        }



        $('#changeCard').change(function (e) { 
            $("#datatable_serverside").toggleClass("cards");
            $("#datatable_serverside thead").toggle();
            $("#card-toggle .fa").toggleClass("fa-table");
            $("#card-toggle .fa").toggleClass("fa-id-badge");
        
            if($("#datatable_serverside").hasClass("cards")){
                var max = 0;
                $('#datatable_serverside tr').each(function() {
                    max = Math.max($(this).height(), max);
                }).height(max);
                // var labels = [];
                // $("#datatable_serverside thead th").each(function () {
                // labels.push($(this).text());
                // });


                // $("#datatable_serverside tbody tr").each(function () {
                //     $(this).find('td').each(function (column) {
                //         $(this).attr('data-label', labels[column]);
                //     });
                // });
            } else {
                $("#datatable_serverside tr").each(function(){
                    $(this).height("auto");
                });

                // $('#datatable_serverside tbody td').each(function () {
                //      $(this).removeAttr('data-label');
                // });
            }
        
        });

        function selectAllRow(){
		    $('#datatable_serverside tbody tr').trigger('click');
	    }

        function reset() {
            $('#start_date').val('');
            $('#finish_date').val('');
            $('#seen_status').val('').trigger('change');
            $('input:checkbox').prop('checked', false);
            loadDataTable();
        }
        
        function loadDataTable() {
            $('#datatable_serverside').DataTable({
                serverSide: true,
                deferRender: true,
                select: true,
                destroy: true,
                "autoWidth": false,
                order: [[1, 'asc']],
                iDisplayInLength: 10,
                scrollX: true,
                fixedColumns: {
                    left: 3,
                },
                ajax: {
                    url: '{{ url("supervision/datatable") }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        start_date: $('#start_date').val(),
                        finish_date: $('#finish_date').val(),
                        seen : $('#seen_status').val()
                    },
                    beforeSend: function() {
                        loadingOpen('#datatable_serverside');
                    },
                    complete: function() {
                        loadingClose('#datatable_serverside');
                    },
                    error: function() {
                        notif('Server Error!', '#DC3545');
                        loadingClose('#datatable_serverside');
                    }
                },
                columns: [
                    { name: null, orderable: false, searchable: false, className: 'text-center align-middle details-control' },
                    { name: 'date', searchable: false, className: 'text-center align-middle code' },
                    { name: 'code', searchable: false, className: 'text-center align-middle code' },
                    { name: 'vendor_id', className: 'text-center align-middle' },
                    { name: 'code', className: 'text-center align-middle'},
                    { name: 'date', orderable: false, className: 'text-center align-middle' },
                    { name: 'date', orderable: false, className: 'text-center align-middle' },
                    { name: 'date', orderable: false, className: 'text-center align-middle' },
                    { name: 'date', orderable: false, className: 'text-center align-middle' },
                    { name: 'date', orderable: false, className: 'text-center align-middle borderDatatable' },
                    { name: 'date', orderable: false,  className: 'text-center align-middle borderDatatable' },
                    { name: 'vendor_id', orderable: false, className: 'text-center align-middle borderDatatable' },
                ]
            });
        }

     

        function subOrder(data) {
            var tbody = '';
        
            $.ajax({
                url: '{{ url("supervision/get_sub_order") }}',
                type: 'POST',
                async: false,
                data: {
                    code: data[2]
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if(response.length > 0) {
                        $.each(response, function(i, val) {
                            tbody += `
                                <tr class="text-center">
                                    <td class="align-middle">` + val.number + `</td>
                                    <td class="align-middle">` + val.send_back + `</td>
                                    <td class="align-middle">` + val.legalize + `</td>
                                    <td class="align-middle">` + val.legalize_send_back + `</td>
                                    <td class="align-middle">` + val.ttbr + `</td>
                                </tr>
                            `;
                        });
                    } else {
                        tbody += `
                            <tr class="text-center">
                                <td class="align-middle" colspan="5">Tidak ada sub</td>
                            </tr>
                        `;
                    }
                },
                error: function() {
                    notif('Server Error!', '#DC3545');
                }
            });

            return `
                <div class="table-responsive" style="overflow:hidden;">
                    <table class="table table-bordered">
                        <thead class="table-secondary">
                            <tr class="text-center">
                                <td>No</td>
                                <td>SJ Balik</td>
                                <td>SJ Legalisir</td>
                                <td>SJ Legalisir Balik</td>
                                <td>TTBR</td>
                            </tr>
                        </thead>
                        <tbody>` + tbody + `</tbody>
                    </table>
                </div>
            `;
        }
       
        function linkToDetailSJ(id){

            return  window.open('{{ url("report/letter_way?show") }}' + '?' + id, '_blank');
            
        }
    </script>