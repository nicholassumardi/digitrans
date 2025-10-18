<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrantAccess extends Model
{
    use HasFactory;

    protected $table      = 'grant_accesses';
    protected $primaryKey = 'id';
    protected $fillable   = [
        'role_id',
        'access_id',
        'status',
    ];

    public function access()
    {
        return $this->belongsTo('App\Models\access');
    }
}
