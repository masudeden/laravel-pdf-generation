<?php

namespace App\Models;

use App\Models\Avmis\Member;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
class TrainingResult extends Model
{
    use HasFactory;
    protected $table = 'training_results';
    protected $guarded = [];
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

    
    public function member()
    {
        return $this->belongsTo(Member::class,'trainee_id','id');

    }

    public function training()
    {
        return $this->belongsTo(Training::class,'training_id','id');
    }

    public function phase()
    {
        return $this->hasOne(TrainingPhase::class,'id','phase_id');
    }

    public function trainingYear(){
        return $this->hasOne(TrainingYear::class,'id','training_year_id');
    }

    public function getFullTrainingNameAttribute()
    {
        return $this->phase? "{$this->training->title} ( {$this->phase->name} )":" {$this->training->title}";
    }

  
}
