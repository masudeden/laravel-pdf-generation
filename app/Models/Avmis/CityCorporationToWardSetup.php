<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;


class CityCorporationToWardSetup extends Model
{
    protected $table = 'city_corporation_to_ward_setup';
    protected $connection ='avmis';


    public function ward()
    {
        return $this->belongsTo('App\Models\Ward', 'ward_id');
    }
}
