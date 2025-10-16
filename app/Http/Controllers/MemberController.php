<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Avmis\Member;
use App\Models\AcademicLevel;
use App\Models\Avmis\District;
use App\Models\Avmis\Union;
use App\Models\Avmis\Upazila;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $qpArr      = $request->all();
        $searchText = $request->fil_search;

          $targetArr = Member::with([
                'memberNidInfo:member_id,nid_no,name,date_of_birth',
                'permanentAddress:member_id,district_id,upazila_id,union_id',
                'permanentAddress.district:id,name',
                'permanentAddress.upazila:id,name',
                'permanentAddress.union:id,name',
                'memberPersonalInfo:member_id,height_ft,weight',
                'latestAcademicLevel'  
         
            ])

            ->select('id','mobile_no','training_status')
            ->when($request->fil_search, function($query, $searchText) {
                $query->where('id', 'like', "%$searchText%")
                    ->orWhere('mobile_no', 'like', "%$searchText%")
                    ->orWhereHas('nidInfo', function($q) use ($searchText) {
                        $q->where('name', 'like', "%$searchText%");
                    });
            })
            ->when($request->nid_search, function($query, $nidSearch) {
                $query->WhereHas('nidInfo', function($q) use ($nidSearch) {
                    $q->where('nid_no', 'like', "%$nidSearch%");
                });
            })
            ->when($request->is_trained, function($query, $isTrained){
                $query->where('training_status',$isTrained);
            })
            ->when($request->district_id, function($query, $districtId) {
                $query->whereHas('permanentAddress', function($q) use ($districtId) {
                    $q->where('district_id', $districtId);
                });
            })
            ->when($request->upazila_id, function($query, $upazilaId){
                $query->whereHas('permanentAddress',function($q) use ($upazilaId) {
                    $q->where('upazila_id', $upazilaId);
                });
            })
            ->when($request->union_id, function($query, $unionId){
                $query->whereHas('permanentAddress', function($q) use ($unionId){
                    $q->where('union_id', $unionId);
                });
            })
            ->when($request->education_deg_eng, function($query, $academiclevelID){
                $query->whereHas('latestAcademicLevel.academicLevel', function ($q) use ($academiclevelID){
                     $q->where('id', $academiclevelID); 
                });

             
            });


           
    
         $districtList = District::orderBy('name','asc')->pluck('name','id')->toArray();
         $upazilaList = Upazila::orderBy('name','asc')->pluck('name','id')->toArray();
         $unionList = Union::orderBy('name','asc')->pluck('name','id')->toArray();
         $academicLevelList = AcademicLevel::orderBy('education_deg_eng','asc')->pluck('education_deg_eng','id')->toArray();
   


         $targetArr = $targetArr->paginate(Session::get('paginatorCount'))->withQueryString();




        return view('member-information.member.index', compact('targetArr', 'qpArr','districtList','upazilaList','unionList','academicLevelList'));
    }
}
