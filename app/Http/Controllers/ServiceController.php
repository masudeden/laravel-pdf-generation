<?php

namespace App\Http\Controllers;

use App\Models\Avmis\District;
use App\Models\Avmis\Union;
use App\Models\Avmis\Upazila;
use App\Models\Training;
use App\Models\TrainingPhase;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    //



    public function setAuthAddress()
    {
      return  User::roleWiseAddress();
    }
    public function getRange(Request $request)
    {
        $divisionId = $request->division_id;

        $rangeList = Range::orderBy('order', 'asc')->status('1')->where('division_id', $divisionId)
            ->pluck('name', 'id')->prepend(__('english.SELECT_RANGE_OPT'), '')->toArray();

        $html = view('users.getRange', compact('rangeList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getDistrict(Request $request)
    {
        $authAddress = User::roleWiseAddress();
        $districtList = District::query()
                                ->where('status','1')
                                ->when($authAddress->district,fn($query,$district)=>$query->where('id',$district->id))
                                ->when($authAddress->range,fn($query,$range)=>$query->where('division_id',$range->id))
                                ->when($authAddress->upazila,fn($query,$upazila)=>$query->where('id',$upazila->district->id))
                                ->when($request->range_id,fn($query,$rangeId)=>$query->where('range_id',$rangeId))
                                ->when($request->division_id,fn($query,$divisionId)=>$query->where('division_id',$divisionId))
                                ->orderBy('order', 'asc')
                                ->pluck('name','id');
                                
                 
                         
        $html = view('partials.dropdown-view',['list'=>$districtList->prepend(__('english.SELECT_DISTRICT_OPT'),'')])->fragment('district-dropdown');
        return response()->json(['html' => $html,'list'=>$districtList]);
    }

    public function getCityCorporation(Request $request)
    {
        $districtId = $request->district_id;

        $cityCorporationList = CityCorporation::status('1')
            ->where('district_id', $districtId)
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($cityCorp) {
                return [$cityCorp->id => $cityCorp->name . ' (' . $cityCorp->code . ')'];
            })
            ->prepend(__('english.SELECT_CITY_CORPORATION_OPT'), '')
            ->toArray();

        $html = view('users.getCityCorporation', compact('cityCorporationList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getUpazila(Request $request)
    {
       $authAddress = User::roleWiseAddress();

        $upazilaList = Upazila::query()
                                ->where('status','1')
                                ->when($authAddress->range,fn($query,$range)=>$query->whereIn('district_id',$range->districts->pluck('id')))
                                ->when($authAddress->district,fn($query,$district)=>$query->where('district_id',$district->id))
                                ->when($authAddress->upazila,fn($query,$upazila)=>$query->where('id',$upazila->id))
                                ->when($request->district_id,fn($query,$districtId)=>$query->where('district_id',$districtId))
                                ->orderBy('order', 'asc')
                                ->pluck('name','id');
                                
                 
                         
        $html = view('partials.dropdown-view',['list'=>$upazilaList->prepend(__('english.SELECT_UPAZILA_OPT'),'')])->fragment('upazila-dropdown');
        return response()->json(['html' => $html,'list'=>$upazilaList]);
    }

    public function getUnion(Request $request)
    {
        $authAddress = User::roleWiseAddress();
        $unionList = Union::query()
                          ->orderBy('order', 'asc')
                          ->status('1')
                           ->when($authAddress->range,fn($query,$range)=>$query->whereIn('upazila_id',$range->districts->map(fn($district)=>$district->upazilas->pluck('id'))->flatten()))
                            ->when($authAddress->district,fn($query,$district)=>$query->whereIn('upazila_id',$district->upazilas->pluck('id')))
                            ->when($authAddress->upazila,fn($query,$upazila)=>$query->where('upazila_id',$upazila->id))  
                          ->when($request->upazila_id,fn($query,$upazillaId)=>$query->where('upazila_id',$upazillaId))
                          ->pluck('name', 'id');
                         

        $html = view('partials.dropdown-view', ['list'=>$unionList ->prepend(__('english.SELECT_UNION_OPT'), '')])->fragment('union-dropdown');
        return response()->json(['html' => $html,'list'=>$unionList]);

    }

    public function getThana(Request $request)
    {
        $cityCorporationId = $request->city_corporation_id;

        $thanaList = CityCorporationToThana::join('upazilas', 'upazilas.id', 'city_corporation_to_thana_setup.thana_id')
            ->where('city_corporation_to_thana_setup.city_corporation_id', $cityCorporationId)
            ->orderBy('upazilas.order', 'asc')
            ->select('upazilas.id as upazila_id', 'upazilas.name as name', 'upazilas.geo_code as geo_code')
            ->get()
            ->mapWithKeys(function ($thana) {
                return [$thana->upazila_id => $thana->name . ' (' . $thana->geo_code . ')'];
            })
            ->prepend(__('english.SELECT_THANA_OPT'), '')
            ->toArray();

        $html = view('users.getThana', compact('thanaList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getPourashava(Request $request)
    {
        $upazilaId = $request->upazila_id;
        $districtId = $request->district_id;

        $pourashavaList = Pourashava::status('1')
            ->where('district_id', $districtId)
            ->orWhere('upazila_id', $upazilaId)
            ->orderBy('order', 'asc')
            ->pluck('name', 'id')->prepend(__('english.SELECT_POURASHAVA_OPT'), '')->toArray();

        $html = view('users.getPourashava', compact('pourashavaList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getPhase(Request $request)
    {
        $html ='';
        $phaseList=null;

        if(!empty($request->training_year_id) && !empty($request->training_id)){
              $phaseList = Training::find($request->training_id)->phases()->wherePivot('training_year_id',$request->training_year_id)->pluck('name','id');
        }else{
            $phaseList = TrainingPhase::pluck('name','id');
        }

        if($phaseList->isNotEmpty()){
            $html = view('partials.dropdown-view',['list'=>$phaseList->prepend(__('english.SELECT_PHASE_OPT'),'')])->fragment('phase-dropdown');
        }

     

         return response()->json(['html' => $html,'list'=>$phaseList]);
    }

}
