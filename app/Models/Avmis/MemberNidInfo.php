<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;



class MemberNidInfo extends Model
{

    protected $connection ='avmis';
    protected $table = 'member_nid_info';
    protected $guarded = ['id'];
    public $timestamps = false;
    protected $primaryKey = 'member_id';
    public $incrementing = false; 
    protected $keyType = 'int';
    protected $appends = [
        'full_name'
    ];


    public static function boot()
    {
        parent::boot();
    }

    // public function member()
    // {
    //     return $this->belongsTo('App\Models\Member', 'member_id');
    // }
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'id');
    }

    public function getFullNameAttribute()
    {
        return $this->name;
    }





 



}
