<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequestDate extends Model
{
   protected $fillable = ['leave_request_id', 'date'];
}