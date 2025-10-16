<?php

namespace App\Models\Avmis;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MemberPermanentAddressInfo extends Model
{
    protected $connection ='avmis';
    protected $table = 'member_permanent_addresses';
    protected $guarded = ['id'];
    public $timestamps = false;


    public static function boot()
    {
        parent::boot();
    }

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id','id');
    }

    public function cityCorporation()
    {
        return $this->belongsTo(CityCorporation::class, 'city_corporation_id');
    }

    public function pourashava()
    {
        return $this->belongsTo(Pourashava::class, 'pourashava_id');
    }

    public function upazila()
    {
        return $this->belongsTo(Upazila::class, 'upazila_id');
    }
    public function union()
    {
        return $this->belongsTo(Union::class, 'union_id');
    }
    public function ward()
    {
        return $this->belongsTo(Ward::class, 'ward_id');
    }
}
