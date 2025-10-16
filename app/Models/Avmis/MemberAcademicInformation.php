<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\AcademicLevel;

class MemberAcademicInformation extends Model
{
    protected $connection ='avmis';
    protected $table = 'member_academic_information';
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
 
    public function member(){
        return $this->belongsTo(Member::class,'member_id','id');
    }
    public function academicLevel()
    {
        return $this->belongsTo(AcademicLevel::class, 'academic_level_id', 'id');
    }
}
