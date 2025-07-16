<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    public function leaveType()
    {
     return $this->belongsTo(LeaveType::class);
    }
}