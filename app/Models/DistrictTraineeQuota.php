<?php

namespace App\Models;

use App\Models\Avmis\District;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistrictTraineeQuota extends Model
{
        protected $table = 'district_trainee_quotas';
        protected $guarded = ['id'];
        public $timestamps = true;
        public function district()
        {
        return $this->belongsTo(District::class);
        }

        public function training()
        {
        return $this->belongsTo(Training::class);
        }
}
