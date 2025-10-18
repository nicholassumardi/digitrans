<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalDetail extends Model
{
    use HasFactory;
    protected $table      = 'journal_details';
    protected $primaryKey = 'id';
    protected $fillable   = [
        'journal_id',
        'coa_id',
        'type',
        'nominal',
        'description',
        'branch',
        'created_at'
    ];

    // public function detail($param = null)
    // {
    //     if ($param) {
    //         $query = Journal::whereDate('created_at', $this->created_at)->groupBy($param)->get();
    //     } else {
    //         $query = Journal::whereDate('created_at', $this->created_at)->get();
    //     }

    //     return $query;
    // }


    public function type()
    {
        switch ($this->type) {
            case '1':
                $type = 'Debit';
                break;
            case '2':
                $type = 'Credit';
                break;
            default:
                $type = 'Invalid';
                break;
        }

        return $type;
    }


    public function branch()
    {
        switch ($this->branch) {
            case '1':
                $branch = 'DIGITRANS';
                break;
            case '2':
                $branch = 'BALAI LELANG';
                break;
            default:
                $branch = 'Invalid';
                break;
        }

        return $branch;
    }

    public function coa()
    {
        return $this->belongsTo('App\Models\Coa')->withTrashed();
    }

    public function journal()
    {
        return $this->belongsTo('App\Models\Journal');
    }

    public function balance()
    {
        $query = 0;
        $balance = JournalDetail::where('coa_id', $this->coa_id)->get();


        foreach ($balance as $b) {
            $query += $b->nominal;
        }


        return $query;
    }
}
