<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class OtpMobileNoLog extends Model
{

    protected $table = 'otp_mobile_no_setup_logs';
    protected $guarded = ['id'];
    public $timestamps = false;


    public function admin()
    {
        return $this->belongsTo('App\Models\User', 'admin_id');
    }

}
