<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UndertimeRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'created_by',
        'leave_type',
        'pay_type',
        'undertime_duration',
        'undertime_seconds',
        'date_of_leave',
    ];

    // Optional: Add relation to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function employee()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}