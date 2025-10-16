<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class OtpSendLog extends Model
{

    protected $table = 'otp_send_logs';
    protected $fillable = ['ip', 'mobile_no', 'email', 'attempt', 'category', 'send_time'];
    public $timestamps = false;

}
