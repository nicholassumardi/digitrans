<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Access extends Model
{
    use HasFactory;

    protected $table      = 'accesses';
    protected $primaryKey = 'id';
    protected $fillable   = [
        'name',
    ];

    public function grantAccess()
    {
        return $this->hasMany('App\Models\GrantAccess');
    }
}
