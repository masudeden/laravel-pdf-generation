<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class SmsLog extends Model
{
    protected $table = 'sms_logs';
    protected $guarded = ['id'];
    public $timestamps = true;

    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }

    public function member()
    {
        return $this->belongsTo('App\Models\Member', 'member_id');
    }

    public function memberNidInfo()
    {
        return $this->hasOne('App\Models\MemberNidInfo', 'member_id');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'created_by');
    }
}
