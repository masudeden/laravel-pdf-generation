<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpazilaTraineeQuota extends Model
{
    protected $table = 'upazila_trainee_quotas';
    protected $guarded = ['id'];
    public $timestamps = true;
    
    public function upazila() {
        return $this->belongsTo(Upazila::class);
    }
    public function training()
    {
        return $this->belongsTo(Training::class);
    }
    
}
