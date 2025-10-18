<?php

namespace App\Http\Controllers;

use DateTime;
use App\Models\Claim;
use App\Models\Vendor;
use App\Models\Journal;
use App\Models\LetterWay;
use App\Models\Repayment;
use App\Models\ClaimDetail;
use App\Models\Coa;
use App\Models\GrantAccess;
use App\Models\JournalDetail;
use App\Models\Photo;
use App\Models\Receipt;
use Illuminate\Http\Request;
use App\Models\RepaymentDetail;
use App\Models\RepaymentVendorDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PurchaseController extends Controller
{

    public function index()
    {
        $data = [
            'title'        => 'Digitrans - Pembelian',
            'vendor'       => Vendor::where('status', 1)->get(),
            'coa_debit'    => Coa::where('code', 2000)->where('parent_id', 0)->where('status', 1)->get(),
            'coa_credit'   => Coa::whereIn('code', [1000, 1100])->where('parent_id', 0)->where('status', 1)->get(),
            'content'      => 'purchase'
        ];

        return view('layouts.index', ['data' => $data]);
    }

    public function datatable(Request $request)
    {
        $column = [
            'id',
            'code',
            'vendor_id',
            'paidable',
            'status',
            'due_date',
            'total',
            'paid_off',
            'created_at'
        ];

        $start  = $request->start;
        $length = $request->length;
        $order  = $column[$request->input('order.0.column')];
        $dir    = $request->input('order.0.dir');
        $search = $request->input('search.value');

        $total_data = Repayment::count();

        $query_data = Repayment::where(function ($query) use ($search, $request) {
            if ($search) {
                $query->where(function ($query) use ($search, $request) {
                    $query->where('code', 'like', "%$search%")
                        ->orWhereHas('vendor', function ($query) use ($search) {
                            $query->where('name', 'like', "%$search%");
                        });
                });
            }

            if ($request->vendor_id) {
                $query->where('vendor_id', $request->vendor_id);
            }

            if ($request->start_date && $request->finish_date) {
                $query->whereDate('created_at', '>=', $request->start_date)
                    ->whereDate('created_at', '<=', $request->finish_date);
            } else if ($request->start_date) {
                $query->whereDate('created_at', $request->start_date);
            } else if ($request->finish_date) {
                $query->whereDate('created_at', $request->finish_date);
            }
        })
            ->offset($start)
            ->limit($length)
            ->orderBy($order, $dir)
            ->get();

        $total_filtered = Repayment::where(function ($query) use ($search, $request) {
            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%$search%")
                        ->orWhereHas('vendor', function ($query) use ($search) {
                            $query->where('name', 'like', "%$search%");
                        });
                });
            }

            if ($request->vendor_id) {
                $query->where('vendor_id', $request->vendor_id);
            }

            if ($request->start_date && $request->finish_date) {
                $query->whereDate('created_at', '>=', $request->start_date)
                    ->whereDate('created_at', '<=', $request->finish_date);
            } else if ($request->start_date) {
                $query->whereDate('created_at', $request->start_date);
            } else if ($request->finish_date) {
                $query->whereDate('created_at', $request->finish_date);
            }
        })
            ->count();

        $response['data'] = [];
        if ($query_data <> FALSE) {
            $nomor = $start + 1;
            $grantaccess = GrantAccess::where('role_id', session('role_id'))
                ->where('access_id', 1)
                ->where('status', 1)
                ->first();
            foreach ($query_data as $val) {
                $rest            = ($val->total - $val->claim) - $val->paid_off;
                $total_repayment = $val->total - $val->claim;
                $current_date    = strtotime(date('Y-m-d'));
                $due_date        = strtotime($val->due_date);
                $vendor_name = "";
                foreach ($val->repaymentVendorDetail as $v) {
                    $vendor_name .= $v->vendor->name . ", ";
                }

                if ($current_date == $due_date) {
                    $status = '<span class="text-info font-weight-bold">Jatuh tempo hari ini</span>';
                } else if ($current_date > $due_date) {
                    $status = '<span class="text-danger font-weight-bold">Lewat jatuh tempo</span>';
                } else {
                    $day    = ($due_date - $current_date) / 60 / 60 / 24;
                    $status = '<span class="text-success font-weight-bold">Jatuh tempo ' . $day . ' hari lagi</span>';
                }

                if ($val->paid_off > 0 && $val->paid_off < $total_repayment) {
                    $paid_off_status = "Belum Lunas";
                    $paidable = '<span class="text-warning font-weight-bold">Belum Lunas</span>';
                    $btn_paid = '<button type="button" class="btn btn-success btn-sm" id="btn_paid_off" onclick="paid(' . $val->id . ', ' . $val->paid_off . ', `' . $val->code . '`, ' . $total_repayment . ', ' . $rest . ', `' . $paid_off_status . '`)" value="' . $val->id . '"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg> Bayar</button>';
                } else if ($val->paid_off == $total_repayment) {
                    $paid_off_status = "Lunas";
                    $paidable = '<span class="text-success font-weight-bold">Lunas</span>';
                    $btn_paid = '<button type="button" class="btn btn-success btn-sm" id="btn_paid_off" onclick="paid(' . $val->id . ', ' . $val->paid_off . ', `' . $val->code . '`, ' . $total_repayment . ', ' . $rest . ', `' . $paid_off_status . '`)" value="' . $val->id . '"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg> Bayar</button>';
                } else {
                    $paid_off_status = "Belum Dibayar";
                    $paidable = '<span class="text-danger font-weight-bold">Belum Dibayar</span>';
                    $btn_paid = '<button type="button" class="btn btn-success btn-sm" id="btn_paid_off" onclick="paid(' . $val->id . ', ' . $val->paid_off . ', `' . $val->code . '`, ' . $total_repayment . ', ' . $rest . ', `' . $paid_off_status . '`)" value="' . $val->id . '"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg> Bayar</button>';
                }
                if ($grantaccess) {
                    $btnEdit =  '<a href="' . url('purchase/edit/' . $val->id) . '" class="btn btn-warning btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Edit</a>';
                } else {
                    $btnEdit = '';
                }

                $response['data'][] = [
                    $nomor,
                    $val->code,
                    $vendor_name,
                    $paidable,
                    $status,
                    date('F d, Y', strtotime($val->due_date)),
                    'Rp ' . number_format($total_repayment, 2, ',', '.'),
                    'Rp ' . number_format($val->paid_off, 2, ',', '.'),
                    date('d M Y', strtotime($val->created_at)),
                    '
                        ' . $btn_paid . '
                        <a href="' . url('purchase/claim/' . $val->id) . '" class="btn btn-warning btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-gift"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg> Klaim</a>
                        <a href="' . url('purchase/witholding_tax/' . $val->id) . '" class="btn btn-pink btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cloud-upload" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.406 1.342A5.53 5.53 0 0 1 8 0c2.69 0 4.923 2 5.166 4.579C14.758 4.804 16 6.137 16 7.773 16 9.569 14.502 11 12.687 11H10a.5.5 0 0 1 0-1h2.688C13.979 10 15 8.988 15 7.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 2.825 10.328 1 8 1a4.53 4.53 0 0 0-2.941 1.1c-.757.652-1.153 1.438-1.153 2.055v.448l-.445.049C2.064 4.805 1 5.952 1 7.318 1 8.785 2.23 10 3.781 10H6a.5.5 0 0 1 0 1H3.781C1.708 11 0 9.366 0 7.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383z"/>
                        <path fill-rule="evenodd" d="M7.646 4.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 5.707V14.5a.5.5 0 0 1-1 0V5.707L5.354 7.854a.5.5 0 1 1-.708-.708l3-3z"/>
                      </svg> Upload Bupot</a>
                        ' .  $btnEdit . '
                        <a href="' . url('purchase/detail/' . $val->id) . '" class="btn btn-secondary btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-printer"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg> Detail</a>
                    '
                ];
                $nomor++;
            }
        }

        $response['recordsTotal'] = 0;
        if ($total_data <> FALSE) {
            $response['recordsTotal'] = $total_data;
        }

        $response['recordsFiltered'] = 0;
        if ($total_filtered <> FALSE) {
            $response['recordsFiltered'] = $total_filtered;
        }

        return response()->json($response);
    }

    public function grandtotal(Request $request)
    {
        $repayment = Repayment::where(function ($query) use ($request) {
            if ($request->vendor_id) {
                $query->where('vendor_id', $request->vendor_id);
            }
            if ($request->start_date && $request->finish_date) {
                $query->whereDate('created_at', '>=', $request->start_date)
                    ->whereDate('created_at', '<=', $request->finish_date);
            } else if ($request->start_date) {
                $query->whereDate('created_at', $request->start_date);
            } else if ($request->finish_date) {
                $query->whereDate('created_at', $request->finish_date);
            }
        })
            ->sum('total');

        return response()->json('Rp ' . number_format($repayment, 2, ',', '.'));
    }

    public function getLetterWay(Request $request)
    {
        $response = [];
        if ($request->id) {
            $data = LetterWay::where(function ($query) use ($request) {
                $query->whereHas('order', function ($query) use ($request) {
                    $query->where('vendor_id', $request->vendor_id);
                });

                $query->whereDoesntHave('repaymentDetail')->orWhereHas('repaymentDetail', function ($query) use ($request) {
                    $query->where('repayment_id', $request->id);
                });
            })
                ->groupBy('id')
                ->get();
        } else {
            $data = LetterWay::whereHas('order', function ($query) use ($request) {
                $query->where('vendor_id', $request->vendor_id);
            })
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('repayment_details')
                        ->whereColumn('repayment_details.letter_way_id', 'letter_ways.id');
                })
                ->groupBy('id')
                ->get();
        }


        foreach ($data as $d) {
            $statsTelat = "";
            $pecah = "";
            $namaVendor = explode(' ', str_replace('.', ' ', $d->order->vendor->name));
            if ($d->legalize_received_date > $d->order->date) {
                $datetime1 = new DateTime($d->legalize_received_date);
                $datetime2 = new DateTime($d->order->date);
                $interval = $datetime1->diff($datetime2);
                $statsTelat = 'Telat: ' . $interval->format('%a') . "Hari";
            } else {
                $statsTelat = '-';
            }
            $price      = $d->destination->destinationPrice->last();
            $response[] = [
                'id'         => $d->id,
                'order_code' => $d->order->code,
                'number'     => $d->number,
                'qty'        => $d->qty - $d->ttbr_qty . ' ' . $d->order->unit->name,
                'weight'     => $d->weight . ' Kg',
                'price'      => 'Rp ' . number_format($price->price_vendor, 2, ',', '.'),
                'total'      => 'Rp ' . number_format(($price->price_vendor * ($d->weight)), 2, ',', '.'),
                'pecah'      => $d->ttbr_qty . ' ' . $d->order->unit->name,
                'status_telat' => $statsTelat,
                'vendor_name' => $namaVendor[0],
            ];
        }

        return response()->json($response);
    }

    public function totalRepayment(Request $request)
    {
        $total = 0;
        $tax      = $request->has('tax') ? (float)$request->tax : 0;
        $paid_off = $request->has('paid_off') ? (float)str_replace(',', '.', str_replace('.', '', $request->paid_off)) : 0;
        if ($request->has('repayment_detail')) {
            foreach ($request->repayment_detail as $rd) {
                $letter_way = LetterWay::find($rd);
                $price      = $letter_way->destination->destinationPrice->last();
                $total     += $price->price_vendor * ($letter_way->weight);
            }
        }
        $total_tax      = ($tax / 100) * $total;
        if ($total > 0) {
            $grandtotal = $total + $total_tax;
            $bill =  ($total + $total_tax) - $paid_off;
        } else {
            $grandtotal = 0;
            $bill = 0;
        }

        return response()->json([
            'newtotal'  => number_format($grandtotal, 2, ',', '.'),
            'total'     => $grandtotal,
            'bill'      => number_format($bill, 2, ',', '.'),
            'newbill'   => $bill,
        ]);
    }

    public function create(Request $request)
    {
        session()->forget('checked');
        if ($request->has('_token')) {
            $validation = Validator::make($request->all(), [
                'vendor_id'        => 'required',
                'due_date'         => 'required',
                'repayment_detail' => 'required'
            ], [
                'vendor_id.required'        => 'Mohon memilih vendor.',
                'due_date.required'         => 'Jatuh tempo tidak boleh kosong.',
                'repayment_detail.required' => 'Mohon memilih salah satu surat jalan.'
            ]);

            if ($validation->fails()) {
                return redirect()->back()->withErrors($validation)->withInput();
            } else {
                $query = Repayment::create([
                    'user_id'     => session('id'),
                    'vendor_id'   => $request->vendor_id,
                    'code'        => Repayment::generateCode(),
                    'reference'   => $request->reference,
                    'tax'         => str_replace(',', '', $request->tax),
                    'tax_pph'     => str_replace(',', '', $request->tax_pph),
                    'paid_off'    => str_replace(',', '.', str_replace('.', '', $request->paid_off)),
                    'due_date'    => $request->due_date,
                    'total'       => str_replace(',', '', $request->total)
                ]);

                if ($query) {

                    foreach ($request->vendor_detail as $vd) {
                        RepaymentVendorDetail::Create([
                            'repayment_id' => $query->id,
                            'vendor_id' => $vd
                        ]);
                    }
                    foreach ($request->repayment_detail as $rd) {
                        $data  = LetterWay::find($rd);
                        $price = $data->destination->destinationPrice->last();
                        $total = $price->price_vendor * ($data->weight);

                        RepaymentDetail::create([
                            'repayment_id'  => $query->id,
                            'letter_way_id' => $rd,
                            'price'         => $price->price_vendor,
                            'total'         => $total
                        ]);
                    }

                    $created_at = date('Y-m-d', strtotime($query->created_at));
                    $current_date  = date('Y-m-d');
                    if ($current_date >= '2023-09-01' && $created_at >= '2023-09-01') {
                        $queryJournal = Journal::create([
                            'user_id'       => session('id'),
                            'repayment_id'  => $query->id,
                            'date'          => $current_date,
                            'description'   => $query->code
                        ]);

                        if ($queryJournal) {
                            $hutangId = ['38', '39', '40', '41', '42'];
                            $tax = (float)$query->tax;
                            $tax_pph = (float)$query->tax_pph;
                            $total_tax  = ($tax / 100) *  $query->total;
                            $total_after_tax = $query->total - $total_tax;
                            $total_tax_pph = ($tax_pph / 100) *  $query->total;
                            $total_after_pph = $query->total - $total_tax_pph;


                            // kasus hutang
                            if (in_array($request->coa_credit, $hutangId)) {
                                if ($query->paid_off > 0 && $query->paid_off < $query->total) {
                                    // Create Debit 
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit,
                                        'type'       => 1,
                                        'nominal'    => $total_after_tax,
                                        'branch'     => 1,
                                    ]);

                                    if ($query->tax > 0) {
                                        //Create Debit Tax PPn
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 71,
                                            'type'       => 1,
                                            'nominal'    => $total_tax,
                                            'branch'     => 1,
                                        ]);
                                    }
                                    //Create Credit
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit,
                                        'type'       => 2,
                                        'nominal'    => $query->total,
                                        'branch'     => 1,
                                    ]);

                                    // Create Debit Pembayaran
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit_pembayaran,
                                        'type'       => 1,
                                        'nominal'    => $query->paid_off,
                                        'branch'     => 1,
                                    ]);

                                    // Create Credit Pembayaran
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit_pembayaran,
                                        'type'       => 2,
                                        'nominal'    => $query->paid_off,
                                        'branch'     => 1,
                                    ]);

                                    // kasus lunas bank/ kas
                                } else if (($query->paid_off == $query->total)) {
                                    // Create Debit 
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit,
                                        'type'       => 1,
                                        'nominal'    => $total_after_tax,
                                        'branch'     => 1,
                                    ]);

                                    if ($query->tax > 0) {
                                        //Create Debit Tax PPn
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 71,
                                            'type'       => 1,
                                            'nominal'    => $total_tax,
                                            'branch'     => 1,
                                        ]);
                                    }
                                    //Create Credit
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit,
                                        'type'       => 2,
                                        'nominal'    => $query->total,
                                        'branch'     => 1,
                                    ]);

                                    // Create Debit Pembayaran
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit_pembayaran,
                                        'type'       => 1,
                                        'nominal'    => $query->total,
                                        'branch'     => 1,
                                    ]);

                                    // Create Credit Pembayaran
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit_pembayaran,
                                        'type'       => 2,
                                        'nominal'    => $total_after_pph,
                                        'branch'     => 1,
                                    ]);
                                    if ($query->tax_pph > 0) {
                                        //Create Credit PPh
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 81,
                                            'type'       => 2,
                                            'nominal'    => $total_tax_pph,
                                            'branch'     => 1,
                                        ]);
                                    }
                                } else {
                                    // Create Debit 
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit,
                                        'type'       => 1,
                                        'nominal'    => $total_after_tax,
                                        'branch'     => 1,
                                    ]);

                                    if ($query->tax > 0) {
                                        //Create Debit Tax PPn
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 71,
                                            'type'       => 1,
                                            'nominal'    => $total_tax,
                                            'branch'     => 1,
                                        ]);
                                    }
                                    //Create Credit
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit,
                                        'type'       => 2,
                                        'nominal'    => $query->total,
                                        'branch'     => 1,
                                    ]);
                                }
                            } else {
                                if ($query->paid_off == $query->total) {
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit,
                                        'type'       => 1,
                                        'nominal'    => $total_after_tax,
                                        'branch'     => 1,
                                    ]);

                                    if ($query->tax > 0) {
                                        //Create Debit Tax PPn
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 71,
                                            'type'       => 1,
                                            'nominal'    => $total_tax,
                                            'branch'     => 1,
                                        ]);
                                    }
                                    //Create Credit
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit,
                                        'type'       => 2,
                                        'nominal'    => $total_after_pph,
                                        'branch'     => 1,
                                    ]);

                                    if ($query->tax_pph > 0) {
                                        //Create Credit PPh
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 81,
                                            'type'       => 2,
                                            'nominal'    => $total_tax_pph,
                                            'branch'     => 1,
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                    activity()
                        ->performedOn(new Repayment())
                        ->causedBy(session('id'))
                        ->withProperties($query)
                        ->log('Menambah data pembelian ' . $query->code);

                    session()->flash('success', 'Pelunasan berhasil di buat.');
                    return redirect()->back();
                } else {
                    session()->flash('failed', 'Pelunasan gagal di buat.');
                    return redirect()->back();
                }
            }
        } else {
            $data = [
                'title'       => 'Digitrans - Buat Pelunasan',
                'vendor'      => Vendor::select('id', 'name')->where('status', 1)->get(),
                'coa_debit'   => Coa::where('code', 5000)->where('parent_id', 0)->where('status', 1)->get(),
                'coa_credit'  => Coa::whereIn('code', [1000, 1100, 2000])->where('parent_id', 0)->where('status', 1)->get(),
                'content'     => 'purchase_create'
            ];

            return view('layouts.index', ['data' => $data]);
        }
    }
    public function edit(Request $request, $id)
    {
        session()->forget('checked');
        if ($request->has('_token')) {
            $validation = Validator::make($request->all(), [
                'vendor_id'        => 'required',
                'due_date'         => 'required',
                'repayment_detail' => 'required'
            ], [
                'vendor_id.required'        => 'Mohon memilih vendor.',
                'due_date.required'         => 'Jatuh tempo tidak boleh kosong.',
                'repayment_detail.required' => 'Mohon memilih salah satu surat jalan.'
            ]);

            if ($validation->fails()) {
                return redirect()->back()->withErrors($validation)->withInput();
            } else {
                RepaymentVendorDetail::where('repayment_id', $id)->delete();
                RepaymentDetail::where('repayment_id', $id)->delete();
                $data = Repayment::where('id', $id)->first();
                $query = tap($data)->update([
                    'user_id'     => session('id'),
                    'vendor_id'   => $request->vendor_id,
                    'reference'   => $request->reference,
                    'tax'         => str_replace(',', '', $request->tax),
                    'tax_pph'     => str_replace(',', '', $request->tax_pph),
                    'paid_off'    => str_replace(',', '.', str_replace('.', '', $request->paid_off)),
                    'due_date'    => $request->due_date,
                    'total'       => str_replace(',', '', $request->total),
                    'created_at'  => date('Y-m-d H:i:s', strtotime($request->created_at))
                ]);

                if ($query) {

                    foreach ($request->vendor_detail as $vd) {
                        RepaymentVendorDetail::Create([
                            'repayment_id' => $query->id,
                            'vendor_id' => $vd
                        ]);
                    }
                    foreach ($request->repayment_detail as $rd) {
                        $data  = LetterWay::find($rd);
                        $price = $data->destination->destinationPrice->last();
                        $total = $price->price_vendor * ($data->weight);

                        RepaymentDetail::create([
                            'repayment_id'  => $query->id,
                            'letter_way_id' => $rd,
                            'price'         => $price->price_vendor,
                            'total'         => $total
                        ]);
                    }

                    $created_at = date('Y-m-d', strtotime($query->created_at));
                    $current_date  = date('Y-m-d');
                    if ($current_date >= '2023-09-01' && $created_at >= '2023-09-01') {
                        $dataJournal = Journal::where('repayment_id', $query->id)->first();
                        $queryJournal =  tap($dataJournal)->update([
                            'user_id'       => session('id'),
                            'repayment_id'  => $query->id,
                            'date'          => $current_date,
                            'description'   => $query->code,
                            'created_at'    => $query->created_at

                        ]);
                        JournalDetail::where('journal_id', $queryJournal->id)->delete();
                        $queryClaim = Claim::where('claimable_type', 'repayments')->where('claimable_id', $query->id)->first();
                        if ($queryClaim != null) {
                            ClaimDetail::where('claim_id', $queryClaim->id)->delete();
                            $queryClaimJournal = Journal::where('claim_id', $queryClaim->id)->first();
                            $queryClaim->forceDelete();
                            if ($queryClaimJournal != null) {
                                JournalDetail::where('journal_id', $queryClaimJournal->id)->delete();
                                $queryClaimJournal->forceDelete();
                            }
                        }

                        if ($queryJournal) {
                            $hutangId = ['38', '39', '40', '41', '42'];
                            $tax = (float)$query->tax;
                            $tax_pph = (float)$query->tax_pph;
                            $total_tax  = ($tax / 100) *  $query->total;
                            $total_after_tax = $query->total - $total_tax;
                            $total_tax_pph = ($tax_pph / 100) *  $query->total;
                            $total_after_pph = $query->total - $total_tax_pph;


                            // kasus hutang
                            if (in_array($request->coa_credit, $hutangId)) {
                                if ($query->paid_off > 0 && $query->paid_off < $query->total) {
                                    // Create Debit 
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit,
                                        'type'       => 1,
                                        'nominal'    => $total_after_tax,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);

                                    if ($query->tax > 0) {
                                        //Create Debit Tax PPn
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 71,
                                            'type'       => 1,
                                            'nominal'    => $total_tax,
                                            'branch'     => 1,
                                            'created_at' => $query->created_at
                                        ]);
                                    }
                                    //Create Credit
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit,
                                        'type'       => 2,
                                        'nominal'    => $query->total,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);

                                    // Create Debit Pembayaran
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit_pembayaran,
                                        'type'       => 1,
                                        'nominal'    => $query->paid_off,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);

                                    // Create Credit Pembayaran
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit_pembayaran,
                                        'type'       => 2,
                                        'nominal'    => $query->paid_off,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);

                                    // kasus lunas bank/ kas
                                } else if (($query->paid_off == $query->total)) {
                                    // Create Debit 
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit,
                                        'type'       => 1,
                                        'nominal'    => $total_after_tax,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);

                                    if ($query->tax > 0) {
                                        //Create Debit Tax PPn
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 71,
                                            'type'       => 1,
                                            'nominal'    => $total_tax,
                                            'branch'     => 1,
                                            'created_at' => $query->created_at
                                        ]);
                                    }
                                    //Create Credit
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit,
                                        'type'       => 2,
                                        'nominal'    => $query->total,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);

                                    // Create Debit Pembayaran
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit_pembayaran,
                                        'type'       => 1,
                                        'nominal'    => $query->total,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);

                                    // Create Credit Pembayaran
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit_pembayaran,
                                        'type'       => 2,
                                        'nominal'    => $total_after_pph,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);
                                    if ($query->tax_pph > 0) {
                                        //Create Credit PPh
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 81,
                                            'type'       => 2,
                                            'nominal'    => $total_tax_pph,
                                            'branch'     => 1,
                                            'created_at' => $query->created_at
                                        ]);
                                    }
                                } else {
                                    // Create Debit 
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit,
                                        'type'       => 1,
                                        'nominal'    => $total_after_tax,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);

                                    if ($query->tax > 0) {
                                        //Create Debit Tax PPn
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 71,
                                            'type'       => 1,
                                            'nominal'    => $total_tax,
                                            'branch'     => 1,
                                            'created_at' => $query->created_at
                                        ]);
                                    }
                                    //Create Credit
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit,
                                        'type'       => 2,
                                        'nominal'    => $query->total,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);
                                }
                            } else {
                                if ($query->paid_off == $query->total) {
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_debit,
                                        'type'       => 1,
                                        'nominal'    => $total_after_tax,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);

                                    if ($query->tax > 0) {
                                        //Create Debit Tax PPn
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 71,
                                            'type'       => 1,
                                            'nominal'    => $total_tax,
                                            'branch'     => 1,
                                            'created_at' => $query->created_at
                                        ]);
                                    }
                                    //Create Credit
                                    JournalDetail::create([
                                        'journal_id' => $queryJournal->id,
                                        'coa_id'     => $request->coa_credit,
                                        'type'       => 2,
                                        'nominal'    => $total_after_pph,
                                        'branch'     => 1,
                                        'created_at' => $query->created_at
                                    ]);

                                    if ($query->tax_pph > 0) {
                                        //Create Credit PPh
                                        JournalDetail::create([
                                            'journal_id' => $queryJournal->id,
                                            'coa_id'     => 81,
                                            'type'       => 2,
                                            'nominal'    => $total_tax_pph,
                                            'branch'     => 1,
                                            'created_at' => $query->created_at
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                    activity()
                        ->performedOn(new Repayment())
                        ->causedBy(session('id'))
                        ->withProperties($query)
                        ->log('Menambah data pembelian ' . $query->code);

                    session()->flash('success', 'Pelunasan berhasil di buat.');
                    return redirect()->back();
                } else {
                    session()->flash('failed', 'Pelunasan gagal di buat.');
                    return redirect()->back();
                }
            }
        } else {
            $data = [
                'title'       => 'Digitrans - Buat Pelunasan',
                'vendor'      => Vendor::select('id', 'name')->where('status', 1)->get(),
                'coa_debit'   => Coa::where('code', 5000)->where('parent_id', 0)->where('status', 1)->get(),
                'coa_credit'  => Coa::whereIn('code', [1000, 1100, 2000])->where('parent_id', 0)->where('status', 1)->get(),
                'repayment'   => Repayment::where('id', $id)->first(),
                'content'     => 'purchase_edit'
            ];

            return view('layouts.index', ['data' => $data]);
        }
    }
    public function claim(Request $request, $id)
    {

        $repayment  = Repayment::find($id);
        $letter_way = [];
        $coa = Coa::where('parent_id', 0)->where('status', 1)->orderBy('code')->get();
        $isJournalExist = Journal::where('repayment_id', $repayment->id)->first();

        if ($repayment->paid_off > 0 && $isJournalExist) {
            $journal = Journal::where('repayment_id', $repayment->id)->first();
            $getTotalCoaDebit = JournalDetail::whereHas('coa', function ($query) {
                $query->where('id', '!=', '71');
            })
                ->where('journal_id', $journal->id)
                ->where('type', 1)
                ->get();

            if ($getTotalCoaDebit->count() > 1) {
                $setCoaCredit = JournalDetail::whereHas('coa', function ($query) {
                    $query->where('code', 'like', '%2%');
                })
                    ->where('journal_id', $journal->id)
                    ->where('type', 1)
                    ->first();

                $setCoaDebit = JournalDetail::whereHas('coa', function ($query) {
                    $query->where('code', 'not like', '%2%');
                })
                    ->where('journal_id', $journal->id)
                    ->where('type', 2)
                    ->first();
            } else {
                $setCoaCredit = JournalDetail::whereHas('coa', function ($query) {
                    $query->where('code', 'like', '%5%');
                })
                    ->where('journal_id', $journal->id)
                    ->where('type', 1)
                    ->first();

                $setCoaDebit = JournalDetail::whereHas('coa', function ($query) {
                    $query->where('code', 'not like', '%2%');
                })
                    ->where('journal_id', $journal->id)
                    ->where('type', 2)
                    ->first();
            }
        } else {
            $getTotalCoaDebit = null;
            $setCoaDebit = null;
            $setCoaCredit = null;
        }

        foreach ($repayment->repaymentDetail as $rd) {
            $deadline        = $rd->letterWay->order->deadline;
            $order_date      = date('Y-m-d', strtotime("+$deadline day", strtotime($rd->letterWay->order->date)));
            $letter_way_date = date('Y-m-d', strtotime($rd->letterWay->updated_at));
            $ttbr_qty        = $rd->letterWay->ttbr_qty;
            $difference_late = strtotime($letter_way_date) - strtotime($order_date);
            $total_late      = $difference_late / 60 / 60 / 24;

            if ($ttbr_qty > 0) {
                if ($repayment->claims) {
                    $letter_way_id = null;
                    $data_claim    = ClaimDetail::where('claim_details.letter_way_id', $rd->letterWay->id)
                        ->where('claims.claimable_type', 'repayments')
                        ->leftJoin('claims', 'claims.id', '=', 'claim_details.claim_id')
                        ->first();

                    $claim_rupiah    = $data_claim ? $data_claim->rupiah : 0;
                    $claim_tolerance = $data_claim ? $data_claim->tolerance : 0;
                    $rupiah          = $data_claim ? 'Rp ' . number_format($claim_rupiah, 2, ',', '.') : 'Rp 0,00';
                    $tolerance       = $data_claim ? 'Rp ' . number_format($claim_tolerance, 2, ',', '.') : 'Rp 0,00';
                    $total           = $claim_rupiah - $claim_tolerance;
                } else {
                    $letter_way_id = '<input type="hidden" name="claim_detail_letter_way_id[]" value="' . $rd->letterWay->id . '">';
                    $total         = 0;

                    $rupiah = '
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" name="claim_detail_rupiah[]" class="form-control form-control-sm" step="any">
                            </div>
                        </div>
                    ';

                    $tolerance = '
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" name="claim_detail_tolerance[]" class="form-control form-control-sm" step="any">
                            </div>
                        </div>
                    ';
                }

                $letter_way['destroy'][] = (object)[
                    'number'        => $rd->letterWay->number,
                    'letter_way_id' => $letter_way_id,
                    'type'          => 'destroy',
                    'late'          => '<input type="hidden" name="claim_detail_late[]" value="0">',
                    'percentage'    => '<input type="hidden" name="claim_detail_percentage[]" value="0">',
                    'status'        => 'Pecah <b>' . $ttbr_qty . '</b>',
                    'rupiah'        => $rupiah,
                    'tolerance'     => $tolerance,
                    'total'         => 'Rp ' . number_format($total, 2, ',', '.')
                ];
            } else if ($letter_way_date > $order_date) {
                if ($repayment->claims) {
                    $letter_way_id = null;
                    $late          = null;
                    $data_claim    = ClaimDetail::where('claim_details.letter_way_id', $rd->letterWay->id)
                        ->where('claims.claimable_type', 'repayments')
                        ->leftJoin('claims', 'claims.id', '=', 'claim_details.claim_id')
                        ->first();

                    $claim_percentage = $data_claim ? $data_claim->percentage : 0;
                    $percentage       = $claim_percentage . '%';
                    $calculate_by     = $repayment->flag == 1 ? $rd->letterWay->weight : $rd->letterWay->qty;
                    $price            = $rd->letterWay->destination->destinationPrice->last();
                    $price_vendor     = $price ? $price->price_vendor : 0;
                    $total            = $total_late * ($calculate_by * $price_vendor) * ($claim_percentage / 100);
                } else {
                    $letter_way_id = '<input type="hidden" name="claim_detail_letter_way_id[]" value="' . $rd->letterWay->id . '">';
                    $late          = '<input type="hidden" name="claim_detail_late[]" value="' . $total_late . '">';
                    $total         = 0;

                    $percentage = '
                        <div class="form-group">
                            <div class="input-group">
                                <input type="number" name="claim_detail_percentage[]" class="form-control form-control-sm" step="any">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                    ';
                }

                $letter_way['late'][] = (object)[
                    'number'        => $rd->letterWay->number,
                    'letter_way_id' => $letter_way_id,
                    'type'          => 'late',
                    'status'        => 'Terlambat <b>' . $total_late . '</b> Hari',
                    'late'          => $late,
                    'percentage'    => $percentage,
                    'rupiah'        => '<input type="hidden" name="claim_detail_rupiah[]" value="0">',
                    'tolerance'     => '<input type="hidden" name="claim_detail_tolerance[]" value="0">',
                    'total'         => 'Rp ' . number_format($total, 2, ',', '.')
                ];
            } else {
                $letter_way['fine'][] = (object)[
                    'number' => $rd->letterWay->number
                ];
            }
        }

        if ($request->has('_token')) {
            $query = Claim::create([
                'claimable_type' => 'repayments',
                'claimable_id'   => $repayment->id,
                'date'           => date('Y-m-d'),
                'description'    => $request->description
            ]);

            if ($query) {
                $total_claim = 0;
                if ($request->claim_detail_letter_way_id) {
                    foreach ($request->claim_detail_letter_way_id as $key => $cdlwi) {
                        $letter_way       = LetterWay::find($cdlwi);
                        $claim_rupiah     = (float)str_replace(',', '', $request->claim_detail_rupiah[$key]);
                        $claim_tolerance  = (float)str_replace(',', '', $request->claim_detail_tolerance[$key]);
                        $claim_percentage = (float)$request->claim_detail_percentage[$key];

                        if ($request->claim_type[$key] == 'destroy') {
                            $total_claim += $claim_rupiah - $claim_tolerance;
                        } else {
                            $claim_late   = $request->claim_detail_late[$key];
                            $price        = $letter_way->destination->destinationPrice->last();
                            $price_vendor = $price ? $price->price_vendor : 0;
                            $calculate_by = $request->flag == 1 ? $letter_way->weight : $letter_way->qty;
                            $total_claim += $total_late * ($calculate_by * $price_vendor) * ($claim_percentage / 100);
                        }

                        ClaimDetail::create([
                            'claim_id'      => $query->id,
                            'letter_way_id' => $cdlwi,
                            'percentage'    => $claim_percentage,
                            'rupiah'        => $claim_rupiah,
                            'tolerance'     => $claim_tolerance
                        ]);
                    }
                }

                $repayment->update(['claim' => $total_claim]);

                $created_at = date('Y-m-d', strtotime($repayment->created_at));
                $current_date  = date('Y-m-d');
                if ($current_date >= '2023-09-01' && $created_at >= '2023-09-01') {
                    if ($total_claim > 0) {
                        $queryJournal = Journal::create([
                            'user_id'     => session('id'),
                            'claim_id'    => $query->id,
                            'date'        => $current_date,
                            'description' => $repayment->description
                        ]);
                        if ($queryJournal) {
                            JournalDetail::create([
                                'journal_id'  => $queryJournal->id,
                                'coa_id'      => $request->coa_debit,
                                'type'        => 1,
                                'description' => $query->description,
                                'nominal'     => $total_claim,
                                'branch'      => 1,
                            ]);

                            JournalDetail::create([
                                'journal_id'  => $queryJournal->id,
                                'coa_id'      => $request->coa_credit,
                                'type'        => 2,
                                'nominal'     => $total_claim,
                                'branch'      => 1,
                            ]);
                        }
                    }
                }
                activity()
                    ->performedOn(new Claim())
                    ->causedBy(session('id'))
                    ->withProperties($query)
                    ->log('Menambah data klaim pembelian');

                session()->flash('success', 'Klaim pembelian berhasil dibuat.');
                return redirect()->back();
            } else {
                session()->flash('failed', 'Klaim pembelian gagal dibuat.');
                return redirect()->back();
            }
        } else {
            $data = [
                'title'             => 'Klaim - ' . $repayment->code,
                'repayment'         => $repayment,
                'letter_way'        => $letter_way,
                'coa'               => $coa,
                'getTotalCoaDebit'  => $getTotalCoaDebit,
                'setCoaDebit'       => $setCoaDebit,
                'setCoaCredit'      => $setCoaCredit,
                'content'           => 'purchase_claim'
            ];

            return view('layouts.index', ['data' => $data]);
        }
    }

    public function paid(Request $request)
    {
        $repayment = Repayment::find($request->id);
        $paid_off = (float)str_replace(',', '.', str_replace('.', '', $request->paid_off));
        $paid_off_accumulation  = $repayment->paid_off + $paid_off;
        $tax_pph = (float)$repayment->tax_pph;
        $total_tax_pph =  ($tax_pph / 100) *  $repayment->total;
        $total_after_pph = $paid_off - $total_tax_pph;
        $queryJournal = Journal::where('repayment_id', $repayment->id)->first();
        $query     = Repayment::where('id', $request->id)->update(['paid_off' => $paid_off_accumulation]);


        if ($query) {
            $created_at = date('Y-m-d', strtotime($repayment->created_at));
            $current_date  = date('Y-m-d');
            if ($current_date >= '2023-09-01' && $created_at >= '2023-09-01') {
                if ($paid_off_accumulation != $repayment->total) {
                    // Create Debit Pembayaran
                    JournalDetail::create([
                        'journal_id' => $queryJournal->id,
                        'coa_id'     => $request->coa_debit,
                        'type'       => 1,
                        'nominal'    => $paid_off,
                        'branch'     => 1,
                    ]);

                    // Create Credit Pembayaran
                    JournalDetail::create([
                        'journal_id' => $queryJournal->id,
                        'coa_id'     => $request->coa_credit,
                        'type'       => 2,
                        'nominal'    => $paid_off,
                        'branch'     => 1,
                    ]);
                } else {
                    // Create Debit Pembayaran
                    JournalDetail::create([
                        'journal_id' => $queryJournal->id,
                        'coa_id'     => $request->coa_debit,
                        'type'       => 1,
                        'nominal'    => $paid_off,
                        'branch'     => 1,
                    ]);

                    //Create Credit
                    JournalDetail::create([
                        'journal_id' => $queryJournal->id,
                        'coa_id'     => $request->coa_credit,
                        'type'       => 2,
                        'nominal'    => $total_after_pph,
                        'branch'     => 1,
                    ]);

                    //Create Credit PPh
                    if ($repayment->tax_pph > 0) {
                        JournalDetail::create([
                            'journal_id' => $queryJournal->id,
                            'coa_id'     => 81,
                            'type'       => 2,
                            'nominal'    => $total_tax_pph,
                            'branch'     => 1,
                        ]);
                    }
                }
            }
            activity()
                ->performedOn(new Repayment())
                ->causedBy(session('id'))
                ->log('Melakukan pembayaran tagihan pembelian ' . $repayment->code);

            $response = [
                'status'  => 200,
                'message' => 'Data berhasil diproses'
            ];
        } else {
            $response = [
                'status'  => 500,
                'message' => 'Data gagal diproses'
            ];
        }

        return response()->json($response);
    }

    public function detail($id)
    {
        $repayment = Repayment::find($id);
        $data      = [
            'title'     => 'Digitrans - ' . $repayment->code,
            'repayment' => $repayment,
            'content'   => 'purchase_detail'
        ];

        return view('layouts.index', ['data' => $data]);
    }

    public function getDebit(Request $request)
    {
        $journal = Journal::where('repayment_id', $request->id)->first();
        $query = JournalDetail::whereHas('coa', function ($query) use ($request) {
            $query->where('code', 'like', '%2%');
        })
            ->where('journal_id', $journal->id)
            ->where('type', 2)
            ->first();

        if ($query) {
            $response = [
                'coa_id' => $query->coa_id,
            ];
        }
        return response()->json($response);
    }

    public function addPicture(Request $request)
    {
        $file_name =  $request->file('file')->getClientOriginalName();

        if ($request->type != 'bupot_vendor') {
            $query = Photo::create([
                'photo_type' => $request->type,
                'photo_id'   => $request->photoable_id,
                'name'       => $request->file('file') ? $request->file('file')->getClientOriginalName() : '',
                'path'       => $request->file('file') ? $request->file('file')->storeAs('public/claim', $file_name) : '',
                'date'       => date('Y-m-d')
            ]);
        } else {
            $query = Photo::create([
                'photo_type' => $request->type,
                'photo_id'   => $request->photoable_id,
                'name'       => $request->file('file') ? $request->file('file')->getClientOriginalName() : '',
                'path'       => $request->file('file') ? $request->file('file')->storeAs('public/bukti-potong/vendor', $file_name) : '',
                'date'       => date('Y-m-d')
            ]);
        }


        if ($query) {
            $response = [
                'success' =>  $file_name
            ];
        } else {
            $response = [
                'success' =>  'error'
            ];
        }
        return response()->json($response);
    }
    public function getPicture(Request $request)
    {

        $images = Photo::where([
            ['photo_type', $request->type],
            ['photo_id', $request->photoable_id]
        ])->get()->toArray();
        foreach ($images as $image) {
            $tableImages[] = $image['name'];
        }

        if ($request->type != 'bupot_vendor') {
            $storeFolder = public_path('storage/claim');
            $file_path = public_path('storage/claim/');
            $files = scandir($storeFolder);
            $data = [];
            foreach ($files as $file) {
                if (in_array($file, $tableImages)) {
                    $obj['name'] = $file;
                    $file_path = public_path('storage/claim/') . $file;
                    $obj['size'] = filesize($file_path);
                    $obj['path'] = url('storage/claim/' . $file);
                    $data[] = $obj;
                }
            }
        } else {
            $storeFolder = public_path('storage/bukti-potong/vendor');
            $file_path = public_path('storage/bukti-potong/vendor/');
            $files = scandir($storeFolder);
            $data = [];
            foreach ($files as $file) {
                if (in_array($file, $tableImages)) {
                    $obj['name'] = $file;
                    $file_path = public_path('storage/bukti-potong/vendor/') . $file;
                    $obj['size'] = filesize($file_path);
                    $obj['path'] = url('storage/bukti-potong/vendor/' . $file);
                    $data[] = $obj;
                }
            }
        }
        return response()->json($data);
    }


    public function destroyPicture(Request $request)
    {
        $file_name =  $request->get('filename');
        Photo::where('name', $file_name)->delete();
        $path = $request->type != 'bupot_vendor' ?  public_path('storage/claim/') . $file_name : public_path('storage/bukti-potong/vendor/')  . $file_name;
        if (file_exists($path)) {
            unlink($path);
        }
        return response()->json(['success' => $file_name]);
    }



    public function witholdingTax(Request $request, $id)
    {
        $data = [
            'title'       => 'Digitrans - Bukti Potong',
            'repayment'   =>  Repayment::where('id', $id)->first(),
            'content'     => 'purchase_witholding_tax'
        ];

        return view('layouts.index', ['data' => $data]);
    }
}
