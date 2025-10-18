<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\Fee;
use App\Models\FeeDetail;
use App\Models\Journal;
use App\Models\JournalDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FeeController extends Controller
{

    public function index()
    {
        $data = [
            'title'   => 'Digitrans - Biaya',
            'coa'     => Coa::where('parent_id', 0)->orderBy('code')->get(),
            'content' => 'accounting.fee'
        ];

        return view('layouts.index', ['data' => $data]);
    }

    public function datatable(Request $request)
    {
        $column = [
            'id',
            'attachment',
            'created_at',
            'code',
            'user_id',
            'coa_debit',
            'coa_credit',
            'description',
            'total'
        ];

        $start  = $request->start;
        $length = $request->length;
        $order  = $column[$request->input('order.0.column')];
        $dir    = $request->input('order.0.dir');
        $search = $request->input('search.value');

        $total_data = Fee::count();

        $query_data = Fee::where(function ($query) use ($search, $request) {
            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%$search%")
                        ->orWhere('description', 'like', "%$search%")
                        ->orWhereHas('user', function ($query) use ($search) {
                            $query->where('name', 'like', "%$search%");
                        })
                        ->orWhereHas('feeDetail', function ($query) use ($search) {
                            $query->whereHas('coa', function ($query) use ($search) {
                                $query->where('name', 'like', "%$search%");
                            });
                        });
                });
            }

            if ($request->start_date && $request->finish_date) {
                $new_start_date = date('Y-m-d 00:00:00', strtotime($request->start_date));

                $new_end_date = date('Y-m-d 23:59:59', strtotime($request->finish_date));
                $query->whereBetween('created_at', [$new_start_date, $new_end_date]);
            } else if ($request->start_date) {
                $new_start_date = date('Y-m-d 00:00:00', strtotime($request->start_date));
                $query->whereDate('created_at', $new_start_date);
            } else if ($request->finish_date) {
                $new_end_date = date('Y-m-d 23:59:59', strtotime($request->finish_date));
                $query->whereDate('created_at', $new_end_date);
            }
        })
            ->offset($start)
            ->limit($length)
            ->orderBy($order, $dir)
            ->get();

        $total_filtered = Fee::where(function ($query) use ($search, $request) {
            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%$search%")
                        ->orWhere('description', 'like', "%$search%")
                        ->orWhereHas('user', function ($query) use ($search) {
                            $query->where('name', 'like', "%$search%");
                        })
                        ->orWhereHas('feeDetail', function ($query) use ($search) {
                            $query->orWhereHas('coa', function ($query) use ($search) {
                                $query->where('name', 'like', "%$search%");
                            });
                        });
                });
            }

            if ($request->start_date && $request->finish_date) {
                $new_start_date = date('Y-m-d 00:00:00', strtotime($request->start_date));

                $new_end_date = date('Y-m-d 23:59:59', strtotime($request->finish_date));
                $query->whereBetween('created_at', [$new_start_date, $new_end_date]);
            } else if ($request->start_date) {
                $new_start_date = date('Y-m-d 00:00:00', strtotime($request->start_date));
                $query->whereDate('created_at', $new_start_date);
            } else if ($request->finish_date) {
                $new_end_date = date('Y-m-d 23:59:59', strtotime($request->finish_date));
                $query->whereDate('created_at', $new_end_date);
            }
        })
            ->count();

        $response['data'] = [];
        if ($query_data <> FALSE) {
            $nomor = $start + 1;
            foreach ($query_data as $val) {
                $attachment = '<a href="' . $val->attachment() . '" data-lightbox="' . $val->attachment() . '" data-title="' . $val->code . '"><img src="' . $val->attachment() . '" class="img-thumbnail img-fluid" style="max-width:50px; max-height:50px;"></a>';
                $coa_debit = "";
                $coa_credit = "";
                foreach ($val->feeDetail->where('type', 1) as $c) {
                    $coa_debit .=  $c->coa->name . ", ";
                }

                foreach ($val->feeDetail->where('type', 2) as $c) {
                    $coa_credit .=  $c->coa->name . ", ";
                }
                $response['data'][] = [
                    $nomor,
                    $attachment,
                    date('d M Y', strtotime($val->created_at)),
                    $val->code,
                    '<a href="' . url('user') . '" class="text-primary">' . $val->user->name . '</a>',
                    $coa_debit,
                    $coa_credit,
                    $val->description,
                    'Rp ' . number_format($val->total, 2, ',', '.'),
                    '
                        <button type="button" class="btn btn-danger btn-sm" onclick="destroy(' . $val->id . ')"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg> Hapus</button>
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

    public function create(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'attachment'  => 'mimes:jpeg,jpg,png',
            'description' => 'required',
            'type'        => 'required',
            'coa_debit'   => 'required',
            'coa_credit'  => 'required',
            'total'       => 'required'
        ], [
            'attachment.mimes'     => 'Foto harus berformat jpeg, jpg, png.',
            'description.required' => 'Mohon mengisi keterangan.',
            'type.required'        => 'Mohon memilih jenis.',
            'coa_debit.required'   => 'Mohon memilih coa debet.',
            'coa_credit.required'  => 'Mohon memilih coa kredit.',
            'total.required'       => 'Mohon mengisi nominal.'
        ]);

        if ($validation->fails()) {
            $response = [
                'status' => 422,
                'error'  => $validation->errors()
            ];
        } else {
            $query = Fee::create([
                'user_id'     => session('id'),
                'coa_debit'   => $request->coa,
                'coa_credit'  => $request->coa,
                'attachment'  => $request->has('attachment') ? $request->file('attachment')->store('public/fee/attachment') : null,
                'code'        => Fee::generateCode($request->type),
                'description' => $request->description,
                'type'        => $request->type,
                'total'       => str_replace(',', '.', str_replace('.', '', $request->total))
            ]);

            if ($query) {

                foreach (array_combine($request->coa_debit, $request->total_debit) as $coa_id => $total) {
                    FeeDetail::create([
                        'fee_id' => $query->id,
                        'coa_id' => $coa_id,
                        'type'   => 1,
                        'total'  => str_replace(',', '.', str_replace('.', '', $total)),
                    ]);
                }

                foreach (array_combine($request->coa_credit, $request->total_credit) as $coa_id => $total) {
                    FeeDetail::create([
                        'fee_id' => $query->id,
                        'coa_id' => $coa_id,
                        'type'   => 2,
                        'total'  => str_replace(',', '.', str_replace('.', '', $total)),
                    ]);
                }
                $current_date  = date('Y-m-d');
                $created_at = date('Y-m-d', strtotime($query->created_at));
                if ($current_date >= '2023-09-01' && $created_at >= '2023-09-01') {
                    $queryJournal = Journal::create([
                        'user_id'       => session('id'),
                        'fee_id'        => $query->id,
                        'date'          => $current_date,
                        'description'   => $query->code
                    ]);


                    if ($queryJournal) {
                        foreach (array_combine($request->coa_debit, $request->total_debit) as $coa => $total) {
                            JournalDetail::create([
                                'journal_id'     => $queryJournal->id,
                                'coa_id'         => $coa,
                                'description'    => $query->description,
                                'type'           => 1,
                                'nominal'        => str_replace(',', '.', str_replace('.', '', $total)),
                                'branch'         => 1,
                            ]);
                        }

                        foreach (array_combine($request->coa_credit, $request->total_credit) as $coa => $total) {
                            JournalDetail::create([
                                'journal_id' => $queryJournal->id,
                                'coa_id'     => $coa,
                                'type'       => 2,
                                'nominal'    => str_replace(',', '.', str_replace('.', '', $total)),
                                'branch'     => 1,
                            ]);
                        }
                    }
                }




                // if($request->type == 1) {
                //     Journal::create([
                //         'coa_debit'   => $query->coa_debit,
                //         'coa_credit'  => $query->coa_credit,
                //         'nominal'     => $query->total,
                //         'description' => $query->code
                //     ]);
                // } else {
                //     Journal::create([
                //         'coa_debit'   => $query->coa_credit,
                //         'coa_credit'  => $query->coa_debit,
                //         'nominal'     => $query->total,
                //         'description' => $query->code
                //     ]);
                // }

                activity()
                    ->performedOn(new Fee())
                    ->causedBy(session('id'))
                    ->withProperties($query)
                    ->log('Menambah data biaya ' . $query->code);

                $response = [
                    'status'  => 200,
                    'message' => 'Data telah diproses.'
                ];
            } else {
                $response = [
                    'status'  => 500,
                    'message' => 'Data gagal diproses.'
                ];
            }
        }

        return response()->json($response);
    }

    public function destroy(Request $request)
    {
        $findCode = Fee::where('id', $request->id)->first();
        $delJurnal = Journal::where('description', $findCode->code)->delete();

        $query = Fee::where('id', $request->id)->delete();

        if ($query) {
            activity()
                ->performedOn(new Fee())
                ->causedBy(session('id'))
                ->log('Menghapus data biaya');

            $response = [
                'status'  => 200,
                'message' => 'Data telah dihapus.'
            ];
        } else {
            $response = [
                'status'  => 500,
                'message' => 'Data gagal dihapus.'
            ];
        }

        return response()->json($response);
    }
}
