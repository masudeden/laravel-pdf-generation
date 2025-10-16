<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TrainingPreference extends Model
{
    use HasFactory;

    protected $primaryKey = null;
    public $incrementing = false;
    protected $guarded =[];
    protected $table = 'training_preferences';
    protected $casts =['preferences'=>'object'];

    const PREFERENCE_OBJECT =[
                "member_category"=> [
                    "vdp"=>null,
                    "tdp"=>null,
                    "ansar"=>null,
                ],
                "member_type"=>[
                    "trained"=>null,
                    "untrained"=>null,
                ],
                "gender"=>[
                    "male"=>null,
                    "female"=>null,
                ],
                "age"=>[
                    "min_age"=>null,
                    "max_age"=>null,
                ],
                "height"=>[
                    "male"=>[
                        "feet"=>null,
                        "inch"=>null,
                    ],
                    "female"=>[
                        "feet"=>null,
                        "inch"=>null,
                    ]
                ],
                "weight"=>[
                    "male"=>null,
                    "female"=>null,
                ],
                "education"=>[
                    "min_education_id"=>null,
                    "min_education_id"=>null,
                ],
    ];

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


}
