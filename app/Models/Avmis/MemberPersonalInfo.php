<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MemberPersonalInfo extends Model
{
    protected $table = 'member_personal_info';
    protected $connection = 'avmis';
    protected $guarded = ['id'];
    public $timestamps = true;
      protected $appends = [
        'height'
    ];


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
    public function member(){
        return $this->belongsTo(Member::class, 'member_id','id');
    }

     public function getHeightAttribute()
    {
        return $this->height_ft.'` '.(!empty($this->height_inch) ? $this->height_inch.'``':''); 
    }
    
}
