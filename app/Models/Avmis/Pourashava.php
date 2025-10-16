<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Pourashava extends Model
{


    protected $table = 'pourashavas';
    protected $connection ='avmis';


 
    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('name', 'LIKE', '%' . $searchText . '%')
                ->orWhere('name_bn', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    public function scopeSadarThana($query, $sadarThana)
    {
        if (!empty($sadarThana)) {
            return $query->where('is_sadar_thana', $sadarThana);
        }
        return $query;
    }


    public function scopeSearchDivisionWise($query, $divisionId)
    {
        if (!empty($divisionId)) {
            return $query->whereHas('upazila.district.range.division', function ($q) use ($divisionId) {
                $q->where('division_id', $divisionId);
            });
        }
        return $query;
    }

    public function scopeSearchRangeWise($query, $rangeId)
    {
        if (!empty($rangeId)) {
            return $query->whereHas('upazila.district.range', function ($q) use ($rangeId) {
                $q->where('range_id', $rangeId);
            });
        }
        return $query;
    }

    public function scopeSearchDistrictWise($query, $districtId)
    {
        if (!empty($districtId)) {
            return $query->whereHas('district', function ($q) use ($districtId) {
                $q->where('district_id', $districtId);
            });
        }
        return $query;
    }

    public function upazila()
    {
        return $this->belongsTo('App\Models\Upazila', 'upazila_id');
    }
    public function district()
    {
        return $this->belongsTo('App\Models\District', 'district_id');
    }

    // Define a Pourashava Type for type check
    public function scopePourashavaType($query, $pourashavaTypeId)
    {
        if (!empty($pourashavaTypeId)) {
            return $query->where('type', $pourashavaTypeId);
        }
        return $query;
    }


    public function scopeSearchUpazilaWise($query, $upazilaId)
    {
        if (!empty($upazilaId)) {
            return $query->whereHas('upazila', function ($q) use ($upazilaId) {
                $q->where('upazila_id', $upazilaId);
            });
        }
        return $query;
    }

    public function wards()
    {
        return $this->belongsToMany(Ward::class, PourashavaToWardSetup::class)->withTimestamps();
    }
}
