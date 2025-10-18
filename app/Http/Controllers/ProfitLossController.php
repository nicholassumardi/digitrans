<?php

namespace App\Http\Controllers;

use App\Helper\Digitrans;
use App\Models\Coa;
use Illuminate\Http\Request;

class ProfitLossController extends Controller
{

    public function index(Request $request)
    {

        // $coa_profit = Coa::where('parent_id', '!=', 0)
        //     ->whereIn('code', ['11001', '11002', '11003', '13001', '13002', '13003'])
        //     ->whereExists(function ($query) use ($request) {
        //         $query->select('created_at')
        //             ->from('journals')
        //             ->where(function ($query) use ($request) {
        //                 if ($request->start_date && $request->finish_date) {
        //                     $query->whereBetween('created_at', [$request->start_date, $request->finish_date]);
        //                 } else if ($request->start_date) {
        //                     $query->whereDate('created_at', $request->start_date);
        //                 } else if ($request->finish_date) {
        //                     $query->whereDate('created_at', $request->finish_date);
        //                 }
        //             });
        //     })
        //     ->where('status', 1)
        //     ->get();

        // $coa_loss = Coa::where('parent_id', '!=', 0)
        //     ->whereIn('code', ['6001', '6002', '6003', '10001', '10002', '10003', '10004', '10005', '12001', '12002', '12003', '12004', '12005', '12006', '12007', '12008', '12009', '12010', '12011', '12012', '12013', '12014', '14001', '14002', '14003'])
        //     ->whereExists(function ($query) use ($request) {
        //         $query->select('created_at')
        //             ->from('journals')
        //             ->where(function ($query) use ($request) {
        //                 if ($request->start_date && $request->finish_date) {
        //                     $query->whereBetween('created_at', [$request->start_date, $request->finish_date]);
        //                 } else if ($request->start_date) {
        //                     $query->whereDate('created_at', $request->start_date);
        //                 } else if ($request->finish_date) {
        //                     $query->whereDate('created_at', $request->finish_date);
        //                 }
        //             });
        //     })
        //     ->where('status', 1)
        //     ->get();


        $year = $request->year ? $request->year : date('Y');
        $filter = $request->filter ? $request->filter : '';

        $date_start = $request->date_start ? $request->date_start : '';
        $date_end = $request->date_end ? $request->filter_end : '';

        $filter_start = $request->filter_start ? $request->filter_start : ($request->date_start ? $request->date_start : ($request->filter ? $request->filter : ''));
        $filter_end = $request->filter_end ? $request->filter_end : ($request->date_end ? $request->date_end : ($request->filter ? null : ''));
        $branch = $request->branch ? $request->branch : '';
        $mode = $request->mode ? $request->mode : '1';


        $data = [
            // 'coa_profit'  => $coa_profit,
            // 'coa_loss'    => $coa_loss,
            'total_nett'     => Digitrans::totalNett($year, $branch),
            'title'          => 'Digitrans - Laba Rugi',
            'start_date'     => $request->start_date,
            'year'           => $year,
            'filter'         => $filter,
            'date_start'     => $date_start,
            'date_end'       => $date_end,
            'filter_start'   => $filter_start,
            'filter_end'     => $filter_end,
            'branch'         => $branch,
            'mode'           => $mode,
            'coa'            => Coa::where('status', 1)->orderBy('code')->get(),
            'finish_date'    => $request->finish_date,
            'content'        => 'accounting.profit_loss'
        ];

        return view('layouts.index', ['data' => $data]);
    }
}
