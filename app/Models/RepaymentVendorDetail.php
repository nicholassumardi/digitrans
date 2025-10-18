<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RepaymentVendorDetail extends Model
{
    use HasFactory;
    protected $table      = 'repayment_vendor_details';
    protected $primaryKey = 'id';
    protected $fillable   = [
        'repayment_id',
        'vendor_id',
    ];

    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor')->withTrashed();
    }

    public function repayment()
    {
        return $this->belongsTo('App\Models\Repayment')->withTrashed();
    }

}
