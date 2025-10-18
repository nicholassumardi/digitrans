<?php

namespace App\Http\Controllers;

use App\Helper\Digitrans;
use App\Models\Coa;
use App\Models\JournalDetail;
use Illuminate\Http\Request;

class BalanceSheetController extends Controller
{

    public function index(Request $request)
    {
        // $coa_asset = Coa::where('status', 1)
        //     ->whereIn('code', ['1001', '1002', '2001', '2002', '2003', '2004', '3001', '3002', '3003', '4001', '4002', '4003', '5001', '5002', '5003', '5004', '7001', '7002', '8001', '8002', '8003', '9001', '9002', '9003', '11001', '11002'])
        //     ->get();

        // $coa_liability = Coa::where('status', 1)
        //     ->whereIn('code', ['6001', '6002', '6003', '10001', '10002', '10003', '10004', '10005', '12004', '12006', '12011'])
        //     ->get();
        $mode = $request->mode ? $request->mode : '1';
        $branch = $request->branch ? $request->branch : '';
        $filter = $request->filter ? $request->filter : ($request->date ? $request->date : '');
        $date = $request->date ? $request->date : '';
        $data = [
            'title'             => 'Digitrans - Neraca',
            'mode'              => $mode,
            'branch'            => $branch,
            'filter'            => $filter,
            'date'              => $date,
            'retained_earning'  => Digitrans::retainedEarning($filter, $branch),
            'coa'               => Coa::where('status', 1)->orderBy('code')->get(),
            'content'           => 'accounting.balance_sheet'
        ];

        return view('layouts.index', ['data' => $data]);
    }

    public function getDetail(Request $request)
    {
        $branch = $request->branch ? $request->branch : '';
        $filter = $request->filter ? $request->filter : ($request->date ? $request->date : '');
        $coa_id     = $request->id;

        $journalDetailDebit = Digitrans::getDetailTransactionForBalanceSheet($filter, $branch, $coa_id, 1);
        $journalDetailCredit = Digitrans::getDetailTransactionForBalanceSheet($filter, $branch, $coa_id, 2);
        $totalDebit = 0;
        $totalCredit = 0;
        $responseDebit = [];
        $responseCredit = [];



        foreach ($journalDetailDebit as $val) {
            $totalDebit += substr($val->coa->code, 0, 1) == 1 ? $val->nominal : $val->nominal * -1;
            $responseDebit[] = [
                'description' => $val->journal->description,
                'type'        => $val->type == 1 ? 'Debit' : 'Credit',
                'nominal'     => $val->nominal,
            ];
        }

        foreach ($journalDetailCredit as $val) {
            $totalCredit += substr($val->coa->code, 0, 1) == 1 ? $val->nominal * -1 : $val->nominal;
            $responseCredit[] = [
                'description' => $val->journal->description,
                'type'        => $val->type == 2 ? 'Credit' : 'Debit',
                'nominal'     => $val->nominal,
            ];
        }

        return response()->json([
            'status'        => 200,
            'message'       => 'success',
            'data_debit'    =>  $responseDebit,
            'data_credit'   =>  $responseCredit,
            'total_debit'   =>  $totalDebit,
            'total_credit'  =>  $totalCredit,
            'total'         =>  $totalDebit + $totalCredit
        ]);
    }
}
