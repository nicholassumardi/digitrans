<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalOld extends Model
{
    use HasFactory;
    protected $table      = 'journals';
    protected $primaryKey = 'id';
    protected $fillable   = [
        'coa_debit',
        'coa_credit',
        'nominal',
        'description',
    ];

    public function detail($param = null)
    {
        if ($param) {
            $query = Journal::whereDate('created_at', $this->created_at)->groupBy($param)->get();
        } else {
            $query = Journal::whereDate('created_at', $this->created_at)->get();
        }

        return $query;
    }



    public function coaDebit()
    {
        return $this->belongsTo('App\Models\Coa', 'coa_debit', 'code')->withTrashed();
    }

    public function coaCredit()
    {
        return $this->belongsTo('App\Models\Coa', 'coa_credit', 'code')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User')->withTrashed();
    }

    public function invoice()
    {
        return $this->belongsTo('App\Models\Invoice')->withTrashed();
    }

    public function receipt()
    {
        return $this->belongsTo('App\Models\Receipt')->withTrashed();
    }

    public function repayment()
    {
        return $this->belongsTo('App\Models\Repayment')->withTrashed();
    }

    public function journalDetail()
    {
        return $this->hasMany('App\Models\JournalDetail');
    }
}
