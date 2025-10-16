<?php

namespace App\Models\Avmis;

use App\Models\DistrictTraineeQuota;
use Illuminate\Database\Eloquent\Model;


class District extends Model
{


    protected $table = 'districts';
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

    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (isset($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }

    public function scopeSearchDivisionWise($query, $divisionId)
    {
        if (!empty($divisionId)) {
            return $query->whereHas('range.division', function ($q) use ($divisionId) {
                $q->where('division_id', $divisionId);
            });
        }
        return $query;
    }

    public function scopeSearchRangeWise($query, $rangeId)
    {
        if (!empty($rangeId)) {
            return $query->whereHas('range', function ($q) use ($rangeId) {
                $q->where('range_id', $rangeId);
            });
        }
        return $query;
    }

    public function range()
    {
        return $this->belongsTo(Range::class, 'range_id');
    }
    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
    public function cityCorporations()
    {
        return $this->hasMany(CityCorporation::class, 'district_id', 'id');
    }

    public function pourashavas()
    {
        return $this->hasMany(Pourashava::class, 'district_id', 'id');
    }

    public function upazilas(){

        return $this->hasMany(Upazila::class,'district_id','id');
    }
 
}
