<?php

namespace App\Models;

use App\Models\Avmis\CityCorporation;
use App\Models\Avmis\District;
use App\Models\Avmis\Pourashava;
use App\Models\Avmis\Range;
use App\Models\Avmis\Upazila;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable {

    use Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $hidden = array('password', 'remember_token');
    protected $guarded = ['id'];

    //disable the created_at and updated_at columns
    public $timestamps = true;

    // public static function boot() {
    //     parent::boot();
    //     static::creating(function($post) {
    //         $post->created_by = isset(Auth::user()->id) ? Auth::user()->id : null;
    //         $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
    //     });

    //     static::updating(function($post) {
    //         $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
    //     });
    // }

    // Define a scope for searching by title
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('users.full_name', 'LIKE', '%' . $searchText . '%')
            ->orWhere('users.username', 'LIKE', '%' . $searchText . '%')
            ->orWhere('users.email', 'LIKE', '%' . $searchText . '%')
            ->orWhere('users.phone_no', 'LIKE', '%' . $searchText . '%')
            ->orWhere('user_groups.name', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('users.status', $status);
        }
        return $query;
    }

    public function scopeSearchUserGroupTypeWise($query, $userGroupTypeId)
    {
        if (!empty($userGroupTypeId)) {
            return $query->whereHas('userGroupType', function ($q) use ($userGroupTypeId) {
                $q->where('user_group_type_id', $userGroupTypeId);
            });
        }
        return $query;
    }

    public function scopeSearchUserGroupWise($query, $userGroupId)
    {
        if (!empty($userGroupId)) {
            return $query->whereHas('userGroup', function ($q) use ($userGroupId) {
                $q->where('user_group_id', $userGroupId);
            });
        }
        return $query;
    }

    public function scopeSearchRankWise($query, $rankId)
    {
        if (!empty($rankId)) {
            return $query->whereHas('rank', function ($q) use ($rankId) {
                $q->where('rank_id', $rankId);
            });
        }
        return $query;
    }

    public function scopeSearchBranchWise($query, $branchId)
    {
        if (!empty($branchId)) {
            return $query->whereHas('branch', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        }
        return $query;
    }

    public function scopeSearchAppointmentWise($query, $appointmentId)
    {
        if (!empty($appointmentId)) {
            return $query->whereHas('appointment', function ($q) use ($appointmentId) {
                $q->where('appointment_id', $appointmentId);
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

    public function scopeSearchDistrictWise($query, $districtId)
    {
        if (!empty($districtId)) {
            return $query->whereHas('district', function ($q) use ($districtId) {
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

    public function scopeSearchCenterWise($query, $centerId)
    {
        if (!empty($centerId)) {
            return $query->whereHas('center', function ($q) use ($centerId) {
                $q->where('center_id', $centerId);
            });
        }
        return $query;
    }

    public function scopeSearchCityCorporationWise($query, $cityCorporationId)
    {
        if (!empty($cityCorporationId)) {
            return $query->whereHas('cityCorporation', function ($q) use ($cityCorporationId) {
                $q->where('city_corporation_id', $cityCorporationId);
            });
        }
        return $query;
    }

    public function scopeSearchPourashavaWise($query, $pourashavaId)
    {
        if (!empty($pourashavaId)) {
            return $query->whereHas('pourashava', function ($q) use ($pourashavaId) {
                $q->where('pourashava_id', $pourashavaId);
            });
        }
        return $query;
    }

    public function scopeRoleWiseAddress()    
    {
        $user = Auth::user()->load([
                                'upazila' => [
                                    'district' => ['division']
                                ],
                                'district' => [
                                    'division'
                                ],
                                'range'
                            ]);

        if($user->upazila_id){
            $user->range_id = $user->upazila->district->range->id;
            $user->district_id = $user->upazila->district->id;
        }else if($user->district_id){
            $user->range_id = $user->district->range->id;
        }
        return $user;
    }

    public function userGroup() {
        return $this->belongsTo('App\Models\UserGroup', 'user_group_id');
    }

    public function userGroupType()
    {
        return $this->belongsTo('App\Models\UserGroupType', 'user_group_type_id');
    }

    public function rank() {

        return $this->belongsTo('App\Models\Rank', 'rank_id');
    }

    public function appointment() {
        return $this->belongsTo('App\Models\Appointment', 'appointment_id');
    }

    public function designation() {
        return $this->belongsTo('App\Models\Designation', 'designation_id');
    }

    public function directorate() {
        return $this->belongsTo('App\Models\Directorate', 'directorate_id');
    }
    public function branch() {
        return $this->belongsTo('App\Models\Branch', 'branch_id');
    }
    public function center() {
        return $this->belongsTo('App\Models\Center', 'center_id');
    }

    public function grade() {
        return $this->belongsTo('App\Models\Grade', 'grade_id');
    }

    public function cityCorporation() {
        return $this->belongsTo(CityCorporation::class, 'city_corporation_id');
    }

    public function pourashava() {
        return $this->belongsTo(Pourashava::class, 'pourashava_id');
    }

    public function upazila() {
        return $this->belongsTo(Upazila::class, 'upazila_id');
    }
    public function district() {
        return $this->belongsTo(District::class, 'district_id');
    }
    public function range() {
        return $this->belongsTo(Range::class, 'range_id');
    }

    public function userPermission()
    {
        return $this->hasOne('App\Models\UserPermission', 'user_id');
    }
}
