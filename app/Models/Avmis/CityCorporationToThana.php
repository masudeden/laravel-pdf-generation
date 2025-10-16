<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;


class CityCorporationToThana extends Model
{
    protected $table = 'city_corporation_to_thana_setup';
    protected $connection ='avmis';

    public function thana()
    {
        return $this->belongsTo('App\Models\Upazila', 'thana_id');
    }
}
