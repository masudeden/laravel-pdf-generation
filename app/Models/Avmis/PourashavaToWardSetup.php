<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class PourashavaToWardSetup extends Model
{
    protected $table = 'pourashava_to_ward_setup';
    protected $connection ='avmis';

 
    public function ward()
    {
        return $this->belongsTo('App\Models\Ward', 'ward_id');
    }
}
