<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UnionToWardSetup extends Model
{
    protected $table = 'union_to_ward_setup';
    protected $connection ='avmis';


    public function ward()
    {
        return $this->belongsTo('App\Models\Ward', 'ward_id');
    }
}
