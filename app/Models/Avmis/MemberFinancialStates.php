<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MemberFinancialStates extends Model
{
    protected $connection ='avmis';
    protected $table = 'member_financial_states';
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
    public function memberRelativesRelation()
    {
        return $this->belongsTo(MemberRelativesRelation::class, 'family_relation_id');
    }
    public function memberFamilyProfession()
    {
        return $this->belongsTo(MemberFamilyProfession::class, 'profession_id');
    }
}
