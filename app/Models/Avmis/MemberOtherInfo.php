<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MemberOtherInfo extends Model
{
    protected $connection ='avmis';
    protected $table = 'member_other_info';
    protected $guarded = ['id'];
    public $timestamps = true;


    public static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            $post->created_by = isset(Auth::user()->id) ? Auth::user()->id : null;
            $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        });

        static::updating(function ($post) {
            $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        });
    }
    // public function religion()
    // {
    //     return $this->belongsTo(Religion::class);
    // }
}
