<?php

namespace App\Http\Controllers;

use App\Models\LetterWay;
use App\Models\Order;
use Illuminate\Http\Request;

class SupervisionController extends Controller
{
    //

    public function index()
    {

        $data = [
            'title'   => 'Digitrans - Supervision',
            'content' => 'supervision'
        ];

        return view('layouts.index', ['data' => $data]);
    }


    public function datatable(Request $request)
    {
        $column = [
            'id',
            'code',
            'date',
            'vendor_id',
        ];

        $start  = $request->start;
        $length = $request->length;
        $order  = $column[$request->input('order.0.column')];
        $dir    = $request->input('order.0.dir');
        $search = $request->input('search.value');
        $seen   = is_null($request->seen) ?  '1' : $request->seen;

        $total_data = Order::where('seen', $seen)->count();

        $query_data = Order::where('seen', $seen)->where(function ($query) use ($search, $request) {
            if ($search) {
                $query->where(function ($query) use ($search, $request) {
                    $query->where('code', 'like', "%$search%")
                        ->orWhereHas('vendor', function ($query) use ($search) {
                            $query->where('name', 'like', "%$search%");
                        });
                    $query->whereHas('orderCustomerDetail', function ($query) use ($search, $request) {
                        $query->whereHas('customer', function ($query) use ($search, $request) {
                            $query->where('name', 'like', "%$search%");
                        });
                    });
                });
            }

            if ($request->start_date && $request->finish_date) {
                $query->whereBetween('date', [$request->start_date, $request->finish_date]);
            } else if ($request->start_date) {
                $query->whereDate('date', $request->start_date);
            } else if ($request->finish_date) {
                $query->whereDate('date', $request->finish_date);
            }
        })
            ->offset($start)
            ->limit($length)
            ->orderBy($order, $dir)
            ->get();

        $total_filtered = Order::where('seen', $seen)->where(function ($query) use ($search, $request) {
            if ($search) {
                $query->where(function ($query) use ($search, $request) {
                    $query->where('code', 'like', "%$search%")
                        ->orWhereHas('vendor', function ($query) use ($search) {
                            $query->where('name', 'like', "%$search%");
                        });
                    $query->whereHas('orderCustomerDetail', function ($query) use ($search, $request) {
                        $query->whereHas('customer', function ($query) use ($search, $request) {
                            $query->where('name', 'like', "%$search%");
                        });
                    });
                });
            }

            if ($request->start_date && $request->finish_date) {
                $query->whereBetween('date', [$request->start_date, $request->finish_date]);
            } else if ($request->start_date) {
                $query->whereDate('date', $request->start_date);
            } else if ($request->finish_date) {
                $query->whereDate('date', $request->finish_date);
            }
        })

            ->count();

        $response['data'] = [];
        if ($query_data <> FALSE) {

            foreach ($query_data as $val) {
                $cust_nm = "";
                $invoice = "";
                $receipt = "";
                $isPaidOff = "";
                $repayment = "";
                $isRepaymentPaidoff = "";
                $witholdingTaxCustomer = "";
                $witholdingTaxVendor = "";
                foreach ($val->orderCustomerDetail as $key => $char) {
                    $cust_nm .= $char->customer->name . "<br>";
                }
                foreach ($val->letterWay as $key => $char) {
                    $invoice .=  $char->invoiceDetail ?  '<a  href="' . url('sales/invoice/detail', $char->invoiceDetail->invoice->id) . '" target="_blank"  class="text-primary">' . '<p  class="text-primary">' .    $char->invoiceDetail->invoice->code . '</p><br<br>' .  '</a>' : "";

                    $receipt .=  $char->invoiceDetail ? ($char->invoiceDetail->invoice->receiptDetail ?
                        '<a  href="' . url('sales/receipt/detail', $char->invoiceDetail->invoice->receiptDetail->receipt->id) . '" target="_blank">' . '<p  class="text-primary">' .   $char->invoiceDetail->invoice->receiptDetail->receipt->code . '</p><br<br>' . '</a>' : "") : "";

                    $repayment .=  $char->repaymentDetail ?
                        '<a  href="' . url('purchase/detail', $char->repaymentDetail->repayment->id) . '" target="_blank">' . '<p  class="text-primary">' .   $char->repaymentDetail->repayment->code . '</p><br<br>' . '</a>' : "";

                    $witholdingTaxCustomer .=  $char->invoiceDetail ? ($char->invoiceDetail->invoice->receiptDetail ?
                        '<a  href="' . url('sales/receipt/witholding_tax', $char->invoiceDetail->invoice->receiptDetail->receipt->id) . '" target="_blank">' . '<p  class="text-primary">BUPOT ' .   $char->invoiceDetail->invoice->receiptDetail->receipt->code . '</p>' . '</a>' : "") : "";

                    $witholdingTaxVendor .= $char->repaymentDetail ?
                        '<a  href="' . url('purchase/witholding_tax', $char->repaymentDetail->repayment->id) . '" target="_blank">' . '<p  class="text-primary">BUPOT ' .   $char->repaymentDetail->repayment->code . '</p>' . '</a>' : "";


                    if ($char->invoiceDetail) {
                        if ($char->invoiceDetail->invoice->receiptDetail) {
                            $paid = $char->invoiceDetail->invoice->receiptDetail->receipt->paid_off;
                            $total = $char->invoiceDetail->invoice->receiptDetail->receipt->total;
                            $isPaidOff .= $paid == $total ? "<b class=" . 'text-success' . " style= " . 'line-height:31px !important;' . ">Lunas</b><br>" : ($paid == 0 ? "<b class=" . 'text-danger' . " style= " . 'line-height:31px !important;' . ">Belum Bayar<b><br>" : "<b class=" . 'text-warning' . " style= " . 'line-height:31px !important;' . ">Belum Lunas<b><br>");
                        } else {
                            $isPaidOff .= "";
                        }
                    }
                    if ($char->repaymentDetail) {
                        $paid =  $char->repaymentDetail->repayment->paid_off;
                        $total =  $char->repaymentDetail->repayment->total;
                        $isRepaymentPaidoff .= $paid == $total ? "<b class=" . 'text-success' . " style= " . 'line-height:31px !important;' . ">Lunas</b><br>" : ($paid == 0 ? "<b class=" . 'text-danger' . " style= " . 'line-height:31px !important;' . ">Belum Bayar<b><br>" : "<b class=" . 'text-warning' . " style= " . 'line-height:31px !important;' . ">Belum Lunas<b><br>");
                    }
                }


                $response['data'][] = [
                    '<span class="badge badge-success"><i class="fas fa-plus"></i></span>',
                    date('d M Y', strtotime($val->date)),
                    $val->code,
                    $val->vendor->name,
                    $cust_nm,
                    $invoice,
                    $receipt,
                    $isPaidOff,
                    $witholdingTaxCustomer,
                    $repayment,
                    $isRepaymentPaidoff,
                    $witholdingTaxVendor,

                ];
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

    public function getSubOrder(Request $request)
    {
        $parent   = Order::where('code', $request->code)->first();
        $data     = LetterWay::where('order_id', $parent->id)->get();
        $response = [];

        foreach ($data as $d) {
            $received_date =  is_null($d->received_date) ? 'Not Yet Returned' : date('d-M-Y', strtotime($d->received_date));
            $legalize_received_date =  is_null($d->legalize_received_date) ? 'Not Yet Returned' : date('d-M-Y', strtotime($d->legalize_received_date));
            $legalize_send_back_received_date =  is_null($d->legalize_send_back_received_date) ? 'Not Yet Returned' : date('d-M-Y', strtotime($d->legalize_send_back_received_date));
            $ttbr_received_date =  is_null($d->ttbr_received_date) ? 'Not Yet Returned' : date('d-M-Y', strtotime($d->ttbr_received_date));
            $response[] = [
                'number'       => '<a href="#" onclick="linkToDetailSJ(' . $d->id . ')" target="_blank" data-title="Lampiran Surat Jalan Balik" class="text-primary">' . $d->number . '</a>',

                'send_back'    => '<a href="' . $d->sendBackAttachment() . '" data-lightbox="' . $d->sendBackAttachment() . '" data-title="Lampiran Surat Jalan Balik"><img src="' . $d->sendBackAttachment() . '" style="max-width:70px; max-height:70px;" class="img-fluid img-thumbnail"></a><br><p>' .  $received_date . '</p>',

                'legalize'  => '<a href="' . $d->legalizeAttachment() . '" data-lightbox="' . $d->legalizeAttachment() . '" data-title="Lampiran Surat Jalan Legalisir"><img src="' . $d->legalizeAttachment() . '" style="max-width:70px; max-height:70px;" class="img-fluid img-thumbnail"></a><br><p>' .  $legalize_received_date . '</p>',

                'legalize_send_back' => '<a href="' . $d->legalizeSendBackAttachment() . '" data-lightbox="' . $d->legalizeSendBackAttachment() . '" data-title="Lampiran Surat Jalan Legalisir Balik"><img src="' . $d->legalizeSendBackAttachment() . '" style="max-width:70px; max-height:70px;" class="img-fluid img-thumbnail"></a><br><p>' .   $legalize_send_back_received_date . '</p>',

                'ttbr' => '<a href="' . $d->ttbrAttachment() . '" data-lightbox="' . $d->ttbrAttachment() . '" data-title="Lampiran Surat Jalan TTBR"><img src="' . $d->ttbrAttachment() . '" style="max-width:70px; max-height:70px;" class="img-fluid img-thumbnail"></a><br><span>' .  $ttbr_received_date . '</span>'


            ];
        }

        return response()->json($response);
    }

    public function deleteRow(Request $request)
    {
        $code = explode(',', $request->code);
        $query = Order::whereIn('code', $code)->update([
            'seen' => 0
        ]);


        if ($query) {
            $response = [
                'status' => 200,
                'message' => "Data updated successfully",
            ];
        } else {
            $response = [
                'status' => 500,
                'message' => "Failed to update data",
            ];
        }
        return response()->json($response);
    }
}
