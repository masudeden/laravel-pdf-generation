<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Training extends Model
{
    protected $table = 'trainings';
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

    public function scopeActive($query) 
    {
            $query->where('status', '1');
    }

    // Define a scope for searching by title
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('training_title', 'LIKE', '%' . $searchText . '%')
                ->orWhere('code', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }

    public function scopeSearchTypeWise($query, $trainingTypeId)
    {
        if (!empty($trainingTypeId)) {
            return $query->where('training_type_id', 'LIKE', '%' . $trainingTypeId . '%');
        }
        return $query;
    }
    public function scopeSearchCategoryWise($query, $trainingCategoryId)
    {
        if (!empty($trainingCategoryId)) {
            return $query->whereHas('trainingCategory', function ($q) use ($trainingCategoryId) {
                $q->where('training_category_id', $trainingCategoryId);
            });
        }
        return $query;
    }

    public function trainingCategory()
    {
        return $this->belongsTo(TrainingCategory::class);
    }

    public function years(){
        return $this->belongsToMany(TrainingYear::class,'training_year_to_training')->withTimestamps();
    }
    public function phases(){

        return $this->belongsToMany(TrainingPhase::class,'training_to_phase')->withTimestamps()->withPivot('training_year_id','number_of_trainee','start_date','end_date');
    }
    
    public function sessions(){
        return $this->belongsToMany(TrainingSession::class,'training_to_session')->withTimestamps()->withPivot('training_year_id','start_date','end_date');
    }

}
