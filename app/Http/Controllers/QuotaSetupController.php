<?php

namespace App\Http\Controllers;

use App\Models\Avmis\District;
use App\Models\Avmis\Upazila;
use App\Models\DistrictTraineeQuota;
use App\Models\TrainingYear;
use App\Models\UpazilaTraineeQuota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class QuotaSetupController extends Controller
{

    #region  District Level Quota 

    // District Level Quota Index

    public function districtQuotaIndex(Request $request)
    {

         $activeTrainingYear = TrainingYear::active()->with('trainings')->first();

         $annualTrainingList = $activeTrainingYear->trainings->pluck('title','id');
        
        return view('training-configuration.quota-setup.district-level.index',compact('activeTrainingYear','annualTrainingList'));

    }

    public function getDistrictData(Request $request)
    { 
        
      $totalTraineeQuota =null;

      $districtList = District::all();

      if(!empty($request->phase_id)){
          $totalTraineeQuota =DB::table('training_to_phase')->where('training_year_id',$request->training_year_id)->where('training_id',$request->training_id)->where('training_phase_id',$request->phase_id)->value('number_of_trainee');
      }else{
         $totalTraineeQuota = DB::table('training_configurations')->where('training_year_id',$request->training_year_id)->where('training_id',$request->training_id)->value('total_trainee');
      }

      $previousQuota =DistrictTraineeQuota::query()
                                            ->where('training_year_id',$request->training_year_id)
                                            ->where('training_id',$request->training_id)
                                            ->when($request->phase_id,fn($query,$phaseId)=>$query->where('phase_id',$phaseId))
                                            ->pluck('total_trainee','district_id');
       $totalAssignedQuota = $previousQuota->sum();
       
     
       $view = view('training-configuration.quota-setup.district-level.view-quota',compact('districtList','previousQuota','totalTraineeQuota','totalAssignedQuota'))->render();

       return response()->json(['html'=>$view]);
    }

    public function saveDistrictQuota(Request $request)
    {

        // dd($request->all());
            $request->validate([
                'quotas' => 'required|array',
            ]);

            $dataset =[];
            foreach ($request->quotas as $districtId=>$val) {
                $dataset[$districtId]['training_year_id'] = $request->training_year_id;
                $dataset[$districtId]['training_id'] = $request->training_id;
                $dataset[$districtId]['phase_id'] = $request->phase_id ?? null;
                $dataset[$districtId]['district_id'] = $districtId;
                $dataset[$districtId]['total_trainee'] = $val ?? null;
                $dataset[$districtId]['created_by'] = Auth::id();
                $dataset[$districtId]['updated_by'] = Auth::id();
            }

             
        
            $subQuery = DistrictTraineeQuota::query()
                                            ->where('training_year_id',$request->training_year_id)
                                            ->where('training_id',$request->training_id)
                                            ->when($request->phase_id,fn($query,$phaseId)=>$query->where('phase_id',$phaseId));
                                                     
               $subQuery->delete();

              if(!$subQuery->insert($dataset)){
                        return Response::json(['success' => false, 'message' => __('english.DISTRICT_LEVEL_QUOTA').__('english.CAN_NOT_BE_SAVED')], 401);
                    }
       
    }

    public function upazilaQuotaIndex(Request $request)
    {

         $activeTrainingYear = TrainingYear::active()->with('trainings')->first();
         $annualTrainingList = $activeTrainingYear->trainings->pluck('title','id');

           return view('training-configuration.quota-setup.upazila-level.index',compact('activeTrainingYear','annualTrainingList'));

    }

    public function getUpazilaData(Request $request)
    {

        $totalTraineeQuota =  DistrictTraineeQuota::query()
                                                    ->where('training_year_id',$request->training_year_id)
                                                    ->where('training_id',$request->training_id)
                                                    ->when($request->phase_id,fn($query,$phaseId)=>$query->where('phase_id',$phaseId))
                                                     ->where('district_id',$request->district_id)
                                                     ->value('total_trainee');

           if(empty($totalTraineeQuota)){
                    return Response::json(['success' => false, 'message' => __('english.NO_QUOTAS_FOUND')], 401);
           }
           
           $upazilaList = Upazila::where('district_id',$request->district_id)->get();
           
             $previousQuota =UpazilaTraineeQuota::query()
                                            ->where('training_year_id',$request->training_year_id)
                                            ->where('training_id',$request->training_id)
                                            ->where('district_id',$request->district_id)
                                            ->when($request->phase_id,fn($query,$phaseId)=>$query->where('phase_id',$phaseId))
                                            ->pluck('total_trainee','upazila_id');                           

              $totalAssignedQuota = $previousQuota->sum();


             $view = view('training-configuration.quota-setup.upazila-level.view-quota',compact('upazilaList','previousQuota','totalTraineeQuota','totalAssignedQuota'))->render();

              return response()->json(['html'=>$view]);      
       
    }

    public function saveUpazilaQuota(Request $request)
    {
          $request->validate([
                'quotas' => 'required|array',
            ]);

            $dataset =[];
            foreach ($request->quotas as $upazilaId=>$val) {
                $dataset[$upazilaId]['training_year_id'] = $request->training_year_id;
                $dataset[$upazilaId]['training_id'] = $request->training_id;
                $dataset[$upazilaId]['phase_id'] = $request->phase_id ?? null;
                $dataset[$upazilaId]['district_id'] = $request->district_id;
                $dataset[$upazilaId]['upazila_id'] =$upazilaId ;
                $dataset[$upazilaId]['total_trainee'] = $val ?? null;
                $dataset[$upazilaId]['created_by'] = Auth::id();
                $dataset[$upazilaId]['updated_by'] = Auth::id();
            }

            $subQuery = UpazilaTraineeQuota::query()
                                            ->where('training_year_id',$request->training_year_id)
                                            ->where('training_id',$request->training_id)
                                            ->where('district_id',$request->district_id)
                                            ->when($request->phase_id,fn($query,$phaseId)=>$query->where('phase_id',$phaseId));
                                                     
               $subQuery->delete();

              if(!$subQuery->insert($dataset)){
                        return Response::json(['success' => false, 'message' => __('english.UPAZILA_LEVEL_QUOTA').__('english.CAN_NOT_BE_SAVED')], 401);
                    }

    }

    #endregion

}
