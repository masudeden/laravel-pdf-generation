<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Center extends Model
{
    protected $table = 'centers';
    protected $guarded = ['id'];
    public $timestamps = true;

    public static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            $post->created_by = isset(Auth::user()->id) ? Auth::user()->id : null;
            $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        });

        static::updating(function ($post) {
            $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        });
    }

    // Define a scope for searching by title
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('name', 'LIKE', '%' . $searchText . '%')
            ->orWhere('code', 'LIKE', '%' . $searchText . '%');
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

    public function scopeSearchDivisionWise($query, $divisionId)
    {
        if (!empty($divisionId)) {
            return $query->whereHas('upazila.district.range.division', function ($q) use ($divisionId) {
                $q->where('division_id', $divisionId);
            });
        }
        return $query;
    }
    public function scopeSearchDistrictWise($query, $districtId)
    {
        if (!empty($districtId)) {
            return $query->whereHas('upazila.district', function ($q) use ($districtId) {
                $q->where('district_id', $districtId);
            });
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

    public function upazila()
    {
        return $this->belongsTo('App\Models\Upazila', 'upazila_id');
    }

    public function appoinment()
    {
        return $this->belongsTo('App\Models\Appointment', 'appointment_id');
    }
}
