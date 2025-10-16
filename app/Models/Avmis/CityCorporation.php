<?php

namespace App\Models\Avmis;


use Illuminate\Database\Eloquent\Model;


class CityCorporation extends Model
{


    protected $table = 'city_corporations';
    protected $connection ='avmis';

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

    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('name', 'LIKE', '%' . $searchText . '%')
                ->orWhere('name_bn', 'LIKE', '%' . $searchText . '%')
                ->orWhere('code', 'LIKE', '%' . $searchText . '%');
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

    public function district()
    {
        return $this->belongsTo('App\Models\District', 'district_id');
    }
    public function thanas()
    {
        return $this->belongsToMany(Upazila::class, CityCorporationToThana::class, null, 'thana_id')->withTimestamps();
    }
    public function cityCorporationToThanas()
    {
        return $this->hasMany(CityCorporationToThana::class, 'city_corporation_id', 'id');
    }
}
