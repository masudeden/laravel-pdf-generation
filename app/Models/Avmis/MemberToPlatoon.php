<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;

class MemberToPlatoon extends Model
{
    protected $connection ='avmis';
    protected $table = 'member_to_platoon';
    protected $guarded = ['id'];
    public $timestamps = false;


    public static function boot()
    {
        parent::boot();
    }

    public function member()
    {
        return $this->belongsTo('App\Models\Member', 'member_id');
    }
    public function upazila()
    {
        return $this->belongsTo('App\Models\Upazila', 'upazila_id');
    }

    public function union()
    {
        return $this->belongsTo('App\Models\Union', 'union_id');
    }

    public function cityCorporation()
    {
        return $this->belongsTo('App\Models\CityCorporation', 'city_corporation_id');
    }

    public function pourashava()
    {
        return $this->belongsTo('App\Models\Pourashava', 'pourashava_id');
    }

    public function ward()
    {
        return $this->belongsTo('App\Models\Ward', 'ward_id');
    }
}
