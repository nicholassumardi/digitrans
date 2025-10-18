<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $table      = 'notifications';
    protected $primaryKey = 'id';
    protected $fillable   = [
        'user_id',
        'notificationable_type',
        'notificationable_id',
        'seen',
        'logs',
    ];

    public function notificationable()
    {
        return $this->morphTo();
    }

    private function checkExists($table_type, $col_id)
    {
        $isExist = false;
        $exist = Notification::where('notificationable_type', $table_type)
            ->where('notificationable_id', $col_id)
            ->first();

        if ($exist) {
            $isExist = true;
        }

        return $isExist;
    }

    public static function createNotification($table_type, $col_id, $logs, $date)
    {
        $user = User::orderBy('role_id')->get();
        if (!self::checkExists($table_type, $col_id)) {
            foreach ($user  as $row) {
                Notification::create([
                    'user_id'               => $row->id,
                    'notificationable_type' => $table_type,
                    'notificationable_id'   => $col_id,
                    'logs'                  => $logs,
                ]);
            }
        }
    }
}
