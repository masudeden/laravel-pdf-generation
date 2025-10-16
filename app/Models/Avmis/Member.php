<?php

namespace App\Models\Avmis;

use App\Models\Enrollment;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\HasApiTokens;

class Member extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'members';
    protected $connection ='avmis';


    // Define a scope for searching by title
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('mobile_no', 'LIKE', '%' . $searchText . '%')
                ->orWhere('vdp_id', 'LIKE', '%' . $searchText . '%')
                ->orWhere('ansar_id', 'LIKE', '%' . $searchText . '%')
                ->orWhere('email', 'LIKE', '%' . $searchText . '%')
                ->orWhereHas('memberNidInfo', function ($q) use ($searchText) {
                    $q->where('name', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('name_bn', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('nid_no', 'like', "%{$searchText}%");
                });
        }
        return $query;
    }
    public function scopeTrained($query, $trained)
    {
        if (!empty($trained)) {
            return $query->where('training_status', $trained);
        }
        return $query;
    }

    public function scopeMemberType($query,$type=[]) 
    {
        if($type){
            return $query->whereIn('training_status',$type);
        }
        return $query;

    }

    public function scopeAgeRangeFilter($query,$minAge,$maxAge)
    {
           if(!empty($minAge && $maxAge)){
               $query->whereHas('memberNidInfo',function($q) use ($minAge,$maxAge){
                           $minBirthdate = Carbon::now()->subYears($maxAge)->startOfDay();
                           $maxBirthdate = Carbon::now()->subYears($minAge)->endOfDay();
                           $q->whereBetween('date_of_birth', [$minBirthdate, $maxBirthdate]);
               });
           }
             return $query;
    }

    public function scopeEducationRangeFilter($query,$minEdu,$maxEdu)
    {
        if ( !empty($minEdu && $maxEdu )) {
                $query->whereHas('latestAcademicLevel',fn($q)=>$q->whereBetween('academic_level_id',[$minEdu,$maxEdu]));
        }
    }

    public function scopeWeightRangeFilter($query,$maleWeight,$femaleWeight)
    {
           $query->where(function($query)use($maleWeight){

                   $query->when($maleWeight,function($query1) use($maleWeight){
                                  $query1->where('gender','1')->whereHas('memberPersonalInfo',fn($q)=>$q->where('weight','<=',$maleWeight));
                   });
           })->orWhere(function($query)use($femaleWeight){
                $query->when($femaleWeight,function($query1) use($femaleWeight){
                    $query1->where('gender','2')->whereHas('memberPersonalInfo',fn($q)=>$q->where('weight','<=',$femaleWeight));
                });
           });
                   

    }

    public function scopeHeightRangeFilter($query,$maleHeight,$femaleHeight)
    {
            $query->where(function($query)use($maleHeight){

                   $query->when($maleHeight->feet && $maleHeight->inch,function($query1) use($maleHeight){
                                  $query1->where('gender','1')->whereHas('memberPersonalInfo',fn($q)=>$q->where('height_ft','>=',$maleHeight->feet)->where('height_inch','>=',$maleHeight->inch));
                   });
           })->orWhere(function($query)use($femaleHeight){
                $query->when($femaleHeight->feet && $femaleHeight->inch,function($query1) use($femaleHeight){
                    $query1->where('gender','2')->whereHas('memberPersonalInfo',fn($q)=>$q->where('height_ft','>=',$femaleHeight->feet)->where('height_inch','>=',$femaleHeight->inch));
                });
           });
    }

    public function scopeNidVerifyOrNonVerify($query, $nidVerifyOrNonVerify)
    {
        if (!empty($nidVerifyOrNonVerify)) {
            return $query->where('nid_verified', $nidVerifyOrNonVerify);
        }
        return $query;
    }

    // Define a scope for nid check
    public function scopeNid($query, $nid)
    {
        if (!empty($nid)) {
            return $query->whereHas('memberNidInfo', function ($q) use ($nid) {
                $q->where('nid_no', 'LIKE', "%{$nid}%");
            });
        }
        return $query;
    }

    // Define a scope for platoon check
    public function scopePlatoon($query, $platoon)
    {
        if (!empty($platoon)) {
            return $query->whereHas('memberToPlatoon', function ($q) use ($platoon) {
                $q->where('platoon_type_id', $platoon);
            });
        }
        return $query;
    }

    // Define a scope for ansar Designation check
    public function scopeAnsarDesignation($query, $designationId)
    {
        if (!empty($designationId)) {
            return $query->whereHas('memberToPlatoon', function ($q) use ($designationId) {
                $q->where('ansar_designation_id', $designationId);
            });
        }
        return $query;
    }

    // Define a scope for Upazila  Platoon check
    public function scopeUpazilaPlatoon($query, $upazilaIdp)
    {
        if (!empty($upazilaIdp)) {
            return $query->whereHas('memberToPlatoon', function ($q) use ($upazilaIdp) {
                $q->where('upazila_id', $upazilaIdp);
            });
        }
        return $query;
    }
    // Define a scope for Union  Platoon check
    public function scopeUnionPlatoon($query, $unionIdp)
    {
        if (!empty($unionIdp)) {
            return $query->whereHas('memberToPlatoon', function ($q) use ($unionIdp) {
                $q->where('union_id', $unionIdp);
            });
        }
        return $query;
    }
    public function scopeCityCorporationPlatoon($query, $cityCorporationIdp)
    {
        if (!empty($cityCorporationIdp)) {
            return $query->whereHas('memberToPlatoon', function ($q) use ($cityCorporationIdp) {
                $q->where('city_corporation_id', $cityCorporationIdp);
            });
        }
        return $query;
    }
    public function scopePourashavaPlatoon($query, $pourashavaIdp)
    {
        if (!empty($pourashavaIdp)) {
            return $query->whereHas('memberToPlatoon', function ($q) use ($pourashavaIdp) {
                $q->where('pourashava_id', $pourashavaIdp);
            });
        }
        return $query;
    }

    public function scopeAnsarTypeWiseMemberShow($query, $ansarType)
    {
        if (!empty($ansarType)) {
            return $query->whereHas('memberToPlatoon', function ($q) use ($ansarType) {
                $q->whereIn('ansar_type', $ansarType);
            });
        }
        return $query;
    }

    // Define a scope for Division check
    public function scopeDivisionWise($query, $divisionId)
    {
        if (!empty($divisionId)) {
            return $query->whereHas('memberPermanentAddressInfo', function ($q) use ($divisionId) {
                $q->where('division_id', $divisionId);
            });
        }
        return $query;
    }
    // Define a scope for District check
    public function scopeDistrictWise($query, $districtId)
    {
        if (!empty($districtId)) {
            return $query->whereHas('memberPermanentAddressInfo', function ($q) use ($districtId) {
                $q->where('district_id', $districtId);
            });
        }
        return $query;
    }
    // Define a scope for Upazila check
    public function scopeUpazilaWise($query, $upazilaId)
    {
        if (!empty($upazilaId)) {
            return $query->whereHas('memberPermanentAddressInfo', function ($q) use ($upazilaId) {
                $q->where('upazila_id', $upazilaId);
            });
        }
        return $query;
    }

    // Define a scope for Range wise member check
    // public function scopeRangeWise($query, $rangeId)
    // {
    //     if (!empty($rangeId)) {

    //         $districtIds = District::where('range_id', $rangeId)->pluck('id')->toArray();

    //         return $query->whereHas('memberPermanentAddressInfo', function ($q) use ($districtIds) {
    //             $q->whereIn('district_id', $districtIds);
    //         });
    //     }
    //     return $query;
    // }

    //admins upazila/thana or range or district wise member show
    public function scopeAdminWiseMemberShow($query, $adminRangeId, $adminDistrictId, $adminUpazilaOrThanaId, $memberType)
    {

        if (!empty($adminRangeId)) {

            $districtIds = District::where('range_id', Auth::user()->range_id)->pluck('id')->toArray();

            if ($memberType == 'vdp') {
                return $query->whereHas('permanentAddress', function ($q) use ($districtIds) {
                    $q->whereIn('district_id', $districtIds);
                });
            } else if ($memberType == 'ansar') {
                return $query->whereHas('memberToPlatoon', function ($q) use ($districtIds) {
                    $q->whereIn('upazila_id', function ($subQuery) use ($districtIds) {
                        $subQuery->select('id')->from('upazilas')->whereIn('district_id', $districtIds);
                    });
                });
            }
        } else if (!empty($adminDistrictId)) {
            if ($memberType == 'vdp') {
                return $query->whereHas('permanentAddress', function ($q) use ($adminDistrictId) {
                    $q->where('district_id', $adminDistrictId);
                });
            } else if ($memberType == 'ansar') {
                return $query->whereHas('memberToPlatoon', function ($q) use ($adminDistrictId) {
                    $q->whereIn('upazila_id', function ($subQuery) use ($adminDistrictId) {
                        $subQuery->select('id')->from('upazilas')->where('district_id', $adminDistrictId);
                    });
                });
            }
        } else if (!empty($adminUpazilaOrThanaId)) {
            if ($memberType == 'vdp') {
                return $query->whereHas('permanentAddress', function ($q) use ($adminUpazilaOrThanaId) {
                    $q->where('upazila_id', $adminUpazilaOrThanaId);
                });
            } else if ($memberType) {
                return $query->whereHas('memberToPlatoon', function ($q) use ($adminUpazilaOrThanaId) {
                    $q->where('upazila_id', $adminUpazilaOrThanaId);
                });
            }
        }
        return $query;
    }

    public function memberNidInfo()
    {
        return $this->hasOne(MemberNidInfo::class, 'member_id');
    }
    public function memberStatus()
    {
        return $this->belongsTo('App\Models\MemberStatus');
    }
    public function memberPresentAddressInfo()
    {
        return $this->hasOne('App\Models\Avmis\MemberPresentAddressInfo', 'member_id');
    }
    public function permanentAddress()
    {
        return $this->hasOne('App\Models\Avmis\MemberPermanentAddressInfo', 'member_id');
    }
    public function memberTrainingInfo()
    {
        return $this->hasMany(MemberTrainingInfo::class, 'member_id');
    }
    public function memberToPlatoon()
    {
        return $this->hasOne('App\Models\Avmis\MemberToPlatoon', 'member_id');
    }

    public function memberRelatives()
    {
        return $this->hasMany(MemberRelativesInformation::class);
    }
    public function memberPersonalInfo()
    {
        return $this->hasOne(MemberPersonalInfo::class);
    }
    public function memberAcademicInformation()
    {
        return $this->hasMany(MemberAcademicInformation::class);
    }
    public function latestAcademicLevel()
    {
        return $this->hasOne(MemberAcademicInformation::class, 'member_id', 'id')
                    ->latestOfMany()
                    ->with('academicLevel');
    }

    public function memberFamilyGeneralInfo()
    {
        return $this->hasOne(MemberFamilyGeneralInfo::class);
    }
    public function memberFamilyInformation()
    {
        return $this->hasMany(MemberFamilyInformation::class);
    }
    public function memberVerificationInfo()
    {
        return $this->hasOne(MemberOtherInfo::class);
    }

    public function memberProfessionalInformation()
    {
        return $this->hasMany(MemberProfessionalInformation::class);
    }
    public function memberFinancialStates()
    {
        return $this->hasMany(MemberFinancialStates::class);
    }
    public function memberPoliticalStatus()
    {
        return $this->hasMany(MemberPoliticalStatus::class);
    }

    public function memberEliminationInfo()
    {
        return $this->hasMany(MemberEliminationInfo::class);
    }
    public function memberBlackListInfo()
    {
        return $this->hasMany(MemberBlackListInfo::class);
    }

    public function latestRemarks()
    {
        return $this->hasOne(MemberRemarks::class)
            ->when(!in_array(Auth::user()->user_group_id, [1, 10]), function ($query) {
                return $query->where('created_by', Auth::id());
            })
            ->latest('created_at');
    }
    public function memberMfsInfo()
    {
        return $this->hasOne(MemberMfsInfo::class);
    }
    public function training(){

        return $this->hasOne(Enrollment::class);
    }

}
