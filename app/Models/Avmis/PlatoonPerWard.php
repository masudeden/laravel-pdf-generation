<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;


class PlatoonPerWard extends Model
{
    protected $table = 'platoons_per_wards';
    protected $connection ='avmis';

    // public static function boot()
    // {
    //     parent::boot();
    //     static::creating(function ($post) {
    //         $post->created_by = isset(Auth::user()->id) ? Auth::user()->id : null;
    //         $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
    //     });

    //     static::updating(function ($post) {
    //         $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
    //     });
    // }

}
