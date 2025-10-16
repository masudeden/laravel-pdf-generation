<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MemberTrainingInfo extends Model
{
    protected $connection ='avmis';
    protected $table = 'member_training_information';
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

    public function training()
    {
        return $this->belongsTo('App\Models\Training', 'training_id');
    }
    public function center()
    {
        return $this->belongsTo('App\Models\Center', 'center_id');
    }
    public function member()
    {
        return $this->belongsTo('App\Models\Member', 'member_id');
    }
    // public function designation()
    // {
    //     return $this->belongsTo(Designation::class);
    // }
}
