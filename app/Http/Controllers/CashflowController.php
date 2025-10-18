<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\Journal;
use App\Models\JournalDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashflowController extends Controller
{

    public function index(Request $request)
    {
        // $coa     = [1002, 1003, 2001, 2002, 2003, 2004];
        // $coa = Coa::where('status', 1)->where('parent_id', 0)->get();
        $journal_in = JournalDetail::where(function ($query) use ($request) {
            if ($request->start_date && $request->finish_date) {
                $query->whereBetween('created_at', [$request->start_date, $request->finish_date]);
            } else if ($request->start_date) {
                $query->whereDate('created_at', $request->start_date);
            } else if ($request->finish_date) {
                $query->whereDate('created_at', $request->finish_date);
            } else {
                $query->whereMonth('created_at', date('m'));
            }
        })->where('type', 1)
            ->oldest()
            ->groupBy(['coa_id', DB::raw('DATE(created_at)')])
            ->get();


        $journal_out = JournalDetail::where(function ($query) use ($request) {
            if ($request->start_date && $request->finish_date) {
                $query->whereBetween('created_at', [$request->start_date, $request->finish_date]);
            } else if ($request->start_date) {
                $query->whereDate('created_at', $request->start_date);
            } else if ($request->finish_date) {
                $query->whereDate('created_at', $request->finish_date);
            } else {
                $query->whereMonth('created_at', date('m'));
            }
        })->where('type', 2)
            ->oldest()
            ->groupBy(['coa_id', DB::raw('DATE(created_at)')])
            ->get();


        $data = [
            // 'journal_in'  => $journal->whereIn('coa_debit', $coa)->oldest()->groupBy(DB::raw('DATE(created_at)'))->get(),
            // 'journal_out' => $journal->whereIn('coa_credit', $coa)->oldest()->groupBy(DB::raw('DATE(created_at)'))->get(),
            'title'         => 'Digitrans - Arus Kas',
            'journal_in' => $journal_in,
            'journal_out' => $journal_out,
            'start_date'    => $request->start_date,
            'finish_date'   => $request->finish_date,
            'content'       => 'accounting.cashflow'
        ];

        return view('layouts.index', ['data' => $data]);
    }
}
