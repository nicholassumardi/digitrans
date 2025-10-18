<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $table      = 'fee_details';
    protected $primaryKey = 'id';
    protected $dates      = ['deleted_at'];
    protected $fillable   = [
        'fee_id',
        'coa_id',
        'type',
        'total'
    ];

    public function fee()
    {
        return $this->belongsTo('App\Models\Fee')->withTrashed();
    }
    public function coa()
    {
        return $this->belongsTo('App\Models\Coa')->withTrashed();
    }
}
