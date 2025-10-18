<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{

    use HasFactory;

    protected $table      = 'journal';
    protected $primaryKey = 'id';
    protected $fillable   = [
        'user_id',
        'invoice_id',
        'receipt_id',
        'repayment_id',
        'fee_id',
        'claim_id',
        'date',
        'description',
        'created_at'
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

    public function claim()
    {
        return $this->belongsTo('App\Models\Claim')->withTrashed();
    }

    public function journalDetail()
    {
        return $this->hasMany('App\Models\JournalDetail');
    }
}
