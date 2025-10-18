<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GeneralEntryDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $table      = 'general_entry_details';
    protected $primaryKey = 'id';
    protected $dates      = ['deleted_at'];
    protected $fillable   = [
        'general_entries_id',
        'coa_id',
        'type',
        'total'
    ];

    public function generalEntry()
    {
        return $this->belongsTo('App\Models\GeneralEntry', 'general_entries_id', 'id')->withTrashed();
    }
    public function coa()
    {
        return $this->belongsTo('App\Models\Coa')->withTrashed();
    }
}
