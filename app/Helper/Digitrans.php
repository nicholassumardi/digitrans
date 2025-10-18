<?php

namespace App\Helper;

use App\Models\Coa;
use App\Models\JournalDetail;
use App\Models\Receipt;
use Illuminate\Support\Facades\DB;

class Digitrans
{

    public static function totalProfitLossYearly($year)
    {
        $result = [];

        for ($i = 1; $i < 13; $i++) {
            $filter = $year . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);

            $profit = Coa::where('parent_id', '!=', 0)
                ->whereIn('code', ['11001', '11002', '11003', '13001', '13002', '13003'])
                ->whereExists(function ($query) use ($filter) {
                    $query->select('created_at')
                        ->from('journals')
                        ->where(function ($query) use ($filter) {
                            $query->where('created_at', 'like', "%$filter%");
                        });
                })
                ->where('status', 1)
                ->get();

            $total_profit = 0;

            foreach ($profit as $row) {
                $total_profit += $row->balance('debit', $row->code, $filter);
            }

            $loss = Coa::where('parent_id', '!=', 0)
                ->whereIn('code', ['6001', '6002', '6003', '10001', '10002', '10003', '10004', '10005', '12001', '12002', '12003', '12004', '12005', '12006', '12007', '12008', '12009', '12010', '12011', '12012', '12013', '12014', '14001', '14002', '14003'])
                ->whereExists(function ($query) use ($filter) {
                    $query->select('created_at')
                        ->from('journals')
                        ->where(function ($query) use ($filter) {
                            $query->where('created_at', 'like', "%$filter%");
                        });
                })
                ->where('status', 1)
                ->get();

            $total_loss = 0;

            foreach ($loss as $row) {
                $total_loss += $row->balance('credit', $row->code, $filter);
            }

            $result[] = [
                'month'        => $filter,
                'total_profit'  => $total_profit,
                'total_loss'    => $total_loss,
            ];
        }


        return $result;
    }

    public static function totalNett($year, $branch)
    {
        for ($i = 1; $i < 13; $i++) {
            $coa =  Coa::where('status', 1)->where('parent_id', 0)->get();
            $total_penjualan_dagang = 0;
            $total_biaya = 0;
            $total_beban = 0;
            $total_beban_pemeliharaan = 0;
            $total_beban_penyusutan = 0;
            $total_pendapatan = 0;
            $total_beban_lainnya = 0;
            $filter = $year . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);

            foreach ($coa as $coaParent) {
                foreach ($coaParent->child() as $coaChild) {
                    if (substr($coaChild->code, 0, 1) == '4') {
                        $total_penjualan_dagang += $coaChild->balanceGraph($filter, $branch);
                    } elseif (substr($coaChild->code, 0, 1) == '5') {
                        $total_biaya += $coaChild->balanceGraph($filter, $branch);
                    } elseif (substr($coaChild->code, 0, 1) == '6') {
                        if (substr($coaChild->code, 0, 2) == '60') {
                            $total_beban += $coaChild->balanceGraph($filter, $branch);
                        } elseif (substr($coaChild->code, 0, 2) == '61') {
                            $total_beban_pemeliharaan += $coaChild->balanceGraph($filter, $branch);
                        } elseif (substr($coaChild->code, 0, 2) == '62') {
                            $total_beban_penyusutan += $coaChild->balanceGraph($filter, $branch);
                        }
                    } elseif (substr($coaChild->code, 0, 1) == '7') {
                        if (substr($coaChild->code, 0, 2) == '70') {
                            $total_pendapatan += $coaChild->balanceGraph($filter, $branch);
                        } elseif (substr($coaChild->code, 0, 2) == '71') {
                            $total_beban_lainnya += $coaChild->balanceGraph($filter, $branch);
                        }
                    }
                }
            }
            $total_actual =  $total_penjualan_dagang - $total_biaya - $total_beban - $total_beban_pemeliharaan - $total_beban_penyusutan - $total_pendapatan - $total_beban_lainnya;
            $result[] = [
                'month'        => $filter,
                'total_actual' => $total_actual
            ];
        }


        return $result;
    }


    public function retainedEarning($filter, $branch)
    {
        $coa =  Coa::where('status', 1)->where('parent_id', 0)->get();
        $total_penjualan_dagang = 0;
        $total_biaya = 0;
        $total_beban = 0;
        $total_beban_pemeliharaan = 0;
        $total_beban_penyusutan = 0;
        $total_pendapatan = 0;
        $total_beban_lainnya = 0;

        foreach ($coa as $coaParent) {
            foreach ($coaParent->child() as $coaChild) {
                if (substr($coaChild->code, 0, 1) == '4') {
                    $total_penjualan_dagang += $coaChild->balance($filter, $branch);
                } elseif (substr($coaChild->code, 0, 1) == '5') {
                    $total_biaya += $coaChild->balance($filter, $branch);
                } elseif (substr($coaChild->code, 0, 1) == '6') {
                    if (substr($coaChild->code, 0, 2) == '60') {
                        $total_beban += $coaChild->balance($filter, $branch);
                    } elseif (substr($coaChild->code, 0, 2) == '61') {
                        $total_beban_pemeliharaan += $coaChild->balance($filter, $branch);
                    } elseif (substr($coaChild->code, 0, 2) == '62') {
                        $total_beban_penyusutan += $coaChild->balance($filter, $branch);
                    }
                } elseif (substr($coaChild->code, 0, 1) == '7') {
                    if (substr($coaChild->code, 0, 2) == '70') {
                        $total_pendapatan += $coaChild->balance($filter, $branch);
                    } elseif (substr($coaChild->code, 0, 2) == '71') {
                        $total_beban_lainnya += $coaChild->balance($filter, $branch);
                    }
                }
            }
        }

        $total_actual =  $total_penjualan_dagang - $total_biaya - $total_beban - $total_beban_pemeliharaan - $total_beban_penyusutan - $total_pendapatan - $total_beban_lainnya;


        return $total_actual;
    }


    public function getDetailTransactionForBalanceSheet($filter, $branch, $id, $type)
    {
        $currentDate = date('Y-m');
        if ($filter != '') {
            if (strlen($filter) == 7) {
                $where_date = "LEFT(created_at, 7) = '$filter'";
            } elseif (strlen($filter) == 10) {
                $where_date = "DATE(created_at) = '$filter'";
            }
        } else {
            $where_date = "LEFT(created_at, 7) <= '$currentDate'";
        }


        if ($branch) {
            $journalDetail = JournalDetail::where('coa_id', $id)->where('type', $type)->where('branch', $branch)->whereRaw($where_date)->whereYear('created_at', substr($filter != '' ? $filter : $currentDate, 0, 4))->get();
        } else {
            $journalDetail = JournalDetail::where('coa_id', $id)->where('type', $type)->whereRaw($where_date)->whereYear('created_at', substr($filter != '' ? $filter : $currentDate, 0, 4))->get();
        }

        return $journalDetail;
    }


    public static function getTotalSalesYearOnYear($year)
	{
		$result = [];
		
		for($i=1;$i<13;$i++){
 
			$filter = $year.'-'.str_pad($i, 2, '0', STR_PAD_LEFT);
            $filter_last_year = date('Y-m',strtotime('-1 year',strtotime($filter)));

            $saleLastYear = Receipt::where('created_at','like',"$filter_last_year%")
                    ->get();
    
            $totalsaleLastYear = 0;
            
            foreach($saleLastYear as $row){
                $totalsaleLastYear += $row->total;
            }
			
			$saleThisYear = Receipt::where('created_at','like',"$filter%")
					->get();
			
			$totalsaleThisYear = 0;
			
			foreach($saleThisYear as $row){
				$totalsaleThisYear += $row->total;
			}

			$result[] = [
				'month'			        => $filter,
				'total_sale_last_year'	=> $totalsaleLastYear,
				'total_sale_this_year'	=> $totalsaleThisYear,
			];
		}
		
		return $result;
	}
}
