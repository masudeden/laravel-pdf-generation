<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TrainingYear extends Model
{
    use HasFactory;
    protected $guarded =[];

     public static function boot() {
        parent::boot();
        static::creating(function($model) {
            $model->created_by = Auth::id();
            $model->updated_by = Auth::id();
        });

        static::updating(function($model) {
            $model->updated_by = Auth::id();
        });
    }


     public function scopeActive($query) {
            $query->where('status', '1');
     }

     public function trainings(){
        return $this->belongsToMany(Training::class,'training_year_to_training')->withTimestamps();
     }


}
