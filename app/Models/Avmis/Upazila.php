<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Upazila extends Model
{

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'upazilas';
    protected $connection ='avmis';


    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('name', 'LIKE', '%' . $searchText . '%')
                ->orWhere('name_bn', 'LIKE', '%' . $searchText . '%')
                ->orWhere('geo_code', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }
    public function scopeSearchDivisionWise($query, $divisionId)
    {
        if (!empty($divisionId)) {
            return $query->whereHas('district.range.division', function ($q) use ($divisionId) {
                $q->where('division_id', $divisionId);
            });
        }
        return $query;
    }

    public function scopeSearchRangeWise($query, $rangeId)
    {
        if (!empty($rangeId)) {
            return $query->whereHas('district.range', function ($q) use ($rangeId) {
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

    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('status', $status);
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
    public function scopeThana($query, $thana)
    {
        if (!empty($thana)) {
            return $query->where('is_thana', $thana);
        }
        return $query;
    }
    public function scopeUpazila($query, $upazila)
    {
        if (!empty($upazila)) {
            return $query->whereNot('is_thana', '1')
                ->whereNot('is_sadar_thana', '1');
        }
        return $query;
    }
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function wards()
    {
        return $this->belongsToMany(Ward::class, CityCorporationToWardSetup::class, 'thana_id', null)->withTimestamps();
    }
    public function pourashavas()
    {
        return $this->hasMany(Pourashava::class, 'upazila_id', 'id');
    }
   
}
