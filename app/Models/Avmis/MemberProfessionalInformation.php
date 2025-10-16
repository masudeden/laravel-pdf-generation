<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MemberProfessionalInformation extends Model
{
    protected $connection ='avmis';
    protected $table = 'member_professional_information';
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

    public function civilCaseCategory()
    {
        return $this->belongsTo('App\Models\CivilCaseCategory', 'civil_case_cat_id');
    }
}
