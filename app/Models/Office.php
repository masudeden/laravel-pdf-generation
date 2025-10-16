<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Office extends Model
{
    protected $table = 'offices';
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
                ->orWhere('contact_person_name', 'LIKE', '%' . $searchText . '%')
                ->orWhere('contact_person_mobile', 'LIKE', '%' . $searchText . '%')
                ->orWhere('contact_person_email', 'LIKE', '%' . $searchText . '%');;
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

    public function scopeSearchDivisionWise($query, $sessionId)
    {
        if (!empty($sessionId)) {
            return $query->whereHas('union.upazila.district.range.division', function ($q) use ($sessionId) {
                $q->where('division_id', $sessionId);
            });
        }
        return $query;
    }

    public function scopeSearchDistrictWise($query, $districtId)
    {
        if (!empty($districtId)) {
            return $query->whereHas('union.upazila.district', function ($q) use ($districtId) {
                $q->where('district_id', $districtId);
            });
        }
        return $query;
    }

    public function scopeSearchUpazilaWise($query, $upazilaId)
    {
        if (!empty($upazilaId)) {
            return $query->whereHas('union.upazila', function ($q) use ($upazilaId) {
                $q->where('upazila_id', $upazilaId);
            });
        }
        return $query;
    }

    public function scopeSearchWardWise($query, $wardId)
    {
        if (!empty($wardId)) {
            return $query->whereHas('ward', function ($q) use ($wardId) {
                $q->where('ward_id', $wardId);
            });
        }
        return $query;
    }

    public function scopeSearchOfficeTypeWise($query, $officeTypeId)
    {
        if (!empty($officeTypeId)) {
            return $query->whereHas('officeType', function ($q) use ($officeTypeId) {
                $q->where('office_type_id', $officeTypeId);
            });
        }
        return $query;
    }


    public function ward()
    {
        return $this->belongsTo('App\Models\Ward', 'ward_id');
    }

    public function officeType()
    {
        return $this->belongsTo('App\Models\OfficeType', 'office_type_id');
    }

    public function appointment()
    {
        return $this->belongsTo('App\Models\Appointment', 'appointment_id');
    }

    public function union()
    {
        return $this->belongsTo('App\Models\Union', 'union_id');
    }    
}
