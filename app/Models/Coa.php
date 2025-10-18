<?php

namespace App\Models;

use App\Models\Journal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mockery\Undefined;

use function PHPUnit\Framework\isNull;

class Coa extends Model
{

    use HasFactory, SoftDeletes;

    protected $table      = 'coas';
    protected $primaryKey = 'id';
    protected $dates      = ['deleted_at'];
    protected $fillable   = [
        'code',
        'name',
        'parent_id',
        'description',
        'status'
    ];

    public function status()
    {
        switch ($this->status) {
            case '1':
                $status = 'Aktif';
                break;
            case '2':
                $status = 'Tidak Aktif';
                break;
            default:
                $status = 'Tidak Valid';
                break;
        }

        return $status;
    }

    public function parent()
    {
        if ($this->parent_id == 0) {
            $parent = 'Parent';
        } else {
            $parent = Coa::find($this->parent_id)->withTrashed()->name;
        }

        return $parent;
    }

    public function sub()
    {
        return $this->hasMany('App\Models\Coa', 'parent_id')->withTrashed();
    }

    public function journalDetail()
    {
        return $this->hasMany('App\Models\JournalDetail');
    }

    public function balance2($param, $identifier = null, $date = null, $parent = false)
    {
        $code    = [];
        $sub_coa = Coa::where('parent_id', $identifier)->withTrashed()->get();

        foreach ($sub_coa as $sc) {
            $code[] = $sc['code'];
        }

        if ($param == 'debit') {
            if ($parent) {
                $query = JournalDetail::select('nominal')->whereIn('coa_id', $code)->where('created_at', 'like', "$date%")->sum('nominal');
            } else {
                $query = JournalDetail::select('nominal')->where('coa_id', $identifier)->where('created_at', 'like', "$date%")->sum('nominal');
            }
        } else if ($param == 'credit') {
            if ($parent) {
                $query = JournalDetail::select('nominal')->whereIn('coa_id', $code)->where('created_at', 'like', "$date%")->sum('nominal');
            } else {
                $query = JournalDetail::select('nominal')->where('coa_id', $identifier)->where('created_at', 'like', "$date%")->sum('nominal');
            }
        } else {
            $query = 0;
        }

        return $query;
    }

    public function percentage($number, $total)
    {

        if ($total == 0) {
            return;
        } else {
            return (float)($number / $total) * 100;;
        }
    }

    public function balance($filter, $branch)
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

            $query_debit =  JournalDetail::where('branch', $branch)->where('type', 1)->where('coa_id', $this->id)->whereRaw($where_date)->whereYear('created_at', substr($filter != '' ? $filter : $currentDate, 0, 4))->sum('nominal');

            $query_credit =  JournalDetail::where('branch', $branch)->where('type', 2)->where('coa_id', $this->id)->whereRaw($where_date)->whereYear('created_at', substr($filter != '' ? $filter : $currentDate, 0, 4))->sum('nominal');
        } else {

            $query_debit =  JournalDetail::where('type', 1)->where('coa_id', $this->id)->whereRaw($where_date)->whereYear('created_at', substr($filter != '' ? $filter : $currentDate, 0, 4))->sum('nominal');

            $query_credit =  JournalDetail::where('type', 2)->where('coa_id', $this->id)->whereRaw($where_date)->whereYear('created_at', substr($filter != '' ? $filter : $currentDate, 0, 4))->sum('nominal');
        }

        $arr = ['1', '5', '6'];
        if (in_array(substr($this->code, 0, 1), $arr)) {
            $query_total_balance = $query_debit - $query_credit;
        } else {
            $query_total_balance = $query_debit - $query_credit > 0 ? ($query_debit - $query_credit) * -1 : abs($query_debit - $query_credit);
        }
        return $query_total_balance;
    }


    public function balanceGraph($filter, $branch)
    {
        $where_date = "LEFT(created_at, 7) = '$filter'";

        if ($branch) {

            $query_debit =  JournalDetail::where('branch', $branch)->where('type', 1)->where('coa_id', $this->id)->whereRaw($where_date)->sum('nominal');

            $query_credit =  JournalDetail::where('branch', $branch)->where('type', 2)->where('coa_id', $this->id)->whereRaw($where_date)->sum('nominal');
        } else {

            $query_debit =  JournalDetail::where('type', 1)->where('coa_id', $this->id)->whereRaw($where_date)->sum('nominal');

            $query_credit =  JournalDetail::where('type', 2)->where('coa_id', $this->id)->whereRaw($where_date)->sum('nominal');
        }

        $arr = ['1', '5', '6'];
        if (in_array(substr($this->code, 0, 1), $arr)) {
            $query_total_balance = $query_debit - $query_credit;
        } else {
            $query_total_balance = $query_debit - $query_credit > 0 ? ($query_debit - $query_credit) * -1 : abs($query_debit - $query_credit);
        }
        return $query_total_balance;
    }

    public function balancePL($filter_start, $filter_end, $branch)
    {
        $currentDate = date('Y-m');

        if ($filter_start != '' || $filter_end != '') {
            if (strlen($filter_start) == 7 && strlen($filter_end) == 7) {
                $where_date = "LEFT(created_at, 7) BETWEEN '$filter_start' AND '$filter_end'";
            } elseif (strlen($filter_start) == 10 && strlen($filter_end) == 10) {
                $where_date = "DATE(created_at) BETWEEN '$filter_start' AND '$filter_end'";
            } elseif (strlen($filter_start) == 7 && strlen($filter_end) == null) {
                $where_date = "LEFT(created_at, 7) = '$filter_start'";
            }
        } else {
            $where_date = "LEFT(created_at, 7) <= '$currentDate'";
        }


        if ($branch) {

            $query_debit =  JournalDetail::where('branch', $branch)->where('type', 1)->where('coa_id', $this->id)->whereRaw($where_date)->whereYear('created_at', substr($filter_start != '' ? $filter_start : $currentDate, 0, 4))->sum('nominal');

            $query_credit =  JournalDetail::where('branch', $branch)->where('type', 2)->where('coa_id', $this->id)->whereRaw($where_date)->whereYear('created_at', substr($filter_start != '' ? $filter_start : $currentDate, 0, 4))->sum('nominal');
        } else {

            $query_debit =  JournalDetail::where('type', 1)->where('coa_id', $this->id)->whereRaw($where_date)->whereYear('created_at', substr($filter_start != '' ? $filter_start : $currentDate, 0, 4))->sum('nominal');

            $query_credit =  JournalDetail::where('type', 2)->where('coa_id', $this->id)->whereRaw($where_date)->whereYear('created_at', substr($filter_start != '' ? $filter_start : $currentDate, 0, 4))->sum('nominal');
        }

        $arr = ['1', '5', '6'];
        if (in_array(substr($this->code, 0, 1), $arr)) {
            $query_total_balance = $query_debit - $query_credit;
        } else {
            $query_total_balance = $query_debit - $query_credit > 0 ? ($query_debit - $query_credit) * -1 : abs($query_debit - $query_credit);
        }
        return $query_total_balance;
    }

    public function getChild($param, $identifier = null, $parent = false)
    {
        $code    = [];
        $sub_coa = Coa::where('parent_id', $identifier)->withTrashed()->get();

        foreach ($sub_coa as $sc) {
            $code[] = $sc['code'];
        }

        if ($param == 'debit') {
            if ($parent) {
                $query = Journal::select('description', 'nominal')->whereIn('coa_debit', $code)->get();
            } else {
                $query = Journal::select('description', 'nominal')->where('coa_debit', $identifier)->get();
            }
        } else if ($param == 'credit') {
            if ($parent) {
                $query = Journal::select('description', 'nominal')->whereIn('coa_credit', $code)->get();
            } else {
                $query = Journal::select('description', 'nominal')->where('coa_credit', $identifier)->get();
            }
        } else {
            $query = 0;
        }

        return $query;
    }

    public function getNominal($param = null)
    {
        (float)$query = 0;

        $data = Journal::where('description', $param)->get();


        foreach ($data as  $d) {

            if ($data->first()) {
                if ((float)$query < 0) {
                    (float)$query =   -(float)$d->nominal - $query;
                } else {
                    (float)$query =  $query - (float)$d->nominal;
                }
            }
        }
        return (float)$query;
    }

    public function child()
    {
        $query = Coa::where('parent_id', $this->id)->orderBy('code')->get();
        return $query;
    }
}
