<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrainingConfiguration;
use App\Models\AcademicLevel;
use App\Models\Training;
use App\Models\TrainingPhase;
use App\Models\TrainingPreference;
use App\Models\TrainingSession;
use App\Models\TrainingYear;
use App\Models\Ward;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class TrainingConfigurationController extends Controller
{
    public function allocateTrainingIndex(Request $request){
       $activeTrainingYear = TrainingYear::active()->with('trainings')->first();
       $trainingList =Training::pluck('title','id');
       $msg = '';
      $disabled = '';
      return view('training-configuration.yearWise-training-allocation.index',['activeTrainingYear'=>$activeTrainingYear,'trainingList'=>$trainingList,'msg'=>$msg,'disabled'=>$disabled]);
    }

    public function saveTrainingAllocation(Request $request){

           $trainingYear=TrainingYear::find($request->training_year_id);

           if($trainingYear->trainings()->sync($request->training_id)){
             return Response::json(['success' => true], 200);
           }else{
            return Response::json(array('success'=>false,'message'=>__('english.COULD_NOT_ALLOCATE_TRAININGS'),401));
           }
      
    }

    public function trainingSetupView(Request $request){
         $activeTrainingYear = TrainingYear::active()->with('trainings')->first();
         $annualTrainingList = $activeTrainingYear->trainings->pluck('title','id');
      

         return view('training-configuration.training-setup.index',compact('activeTrainingYear','annualTrainingList'));

    }

    public function showTrainingSetup(Request $request){

      $phaseList = TrainingPhase::pluck('name','id');
      $sessionList =TrainingSession::pluck('name','id');
      $educationLevelList =AcademicLevel::pluck('education_deg_eng','id');
      $previousData = DB::table('training_configurations')
                     ->where('training_year_id',$request->training_year_id)
                     ->where('training_id',$request->training_id)
                     ->first();
       $trainingInfo = Training::where('id',$request->training_id)
                                ->with(['phases'=>fn($query)=>$query->where('training_year_id',$request->training_year_id),
                                'sessions'=>fn($query)=>$query->where('training_year_id',$request->training_year_id)])
                                ->first();
        $trainingPreferencesData = TrainingPreference::where('training_year_id',$request->training_year_id)
                                                       ->where('training_id',$request->training_id)
                                                       ->value('preferences');

                                                                     
     $view =  view('training-configuration.training-setup.view-setup', compact('sessionList','phaseList','educationLevelList','previousData','trainingInfo','trainingPreferencesData'))->render();     

      return response()->json(['html' =>$view]);
    }

    public function saveTrainingSetup(StoreTrainingConfiguration $request)
    {
          $validatedData = $request->safe()->collect();

          $validatedPreferencesData = $validatedData->only('member_category','member_type','gender','height','age','weight','education');

          $mergedPreferencesData = collect(TrainingPreference::PREFERENCE_OBJECT)->replaceRecursive($validatedPreferencesData);

          $training =Training::find($request->training_id);

 

          DB::beginTransaction();

          try {

            $setup= DB::table('training_configurations')->updateOrInsert(
              ['training_year_id'=>$validatedData->get('training_year_id'),'training_id'=>$validatedData->get('training_id')],
              [
                'total_trainee'=>$validatedData->get('total_trainee'),
                'duration'=>$validatedData->get('duration'),
                'start_date'=>$validatedData->get('start_date'),
                'end_date'=>$validatedData->get('end_date'),
                'has_phase'=>$validatedData->get('has_phase')??'0',
                'has_session'=>$validatedData->get('has_session') ??'0',
                'has_allowance'=>$validatedData->get('has_allowance')??'0',
                'has_parade_state'=>$validatedData->get('has_parade_state') ?? '0',
                'has_grading'=>$validatedData->get('has_grading') ?? '0',
                'has_certification'=>$validatedData->get('has_certification') ??'0',
                'invitation_option'=>$validatedData->get('invitation_option'),
                'enrollment_option'=>$validatedData->get('enrollment_option'),
                'created_by'=>Auth::id(),
                'updated_by'=>Auth::id(),
              ]
            );


            if($request->has('has_certification')){

              
            }
            
            if($request->has('has_phase')){

              $payload =collect($validatedData->get('phase'))
                      ->transform(fn($item,$key)=>['training_year_id'=>$validatedData->get('training_year_id'), ...$item])
                      ->keyBy('training_phase_id');
    
              $training->phases()->sync($payload);
            
            }
            if($request->has('has_session')){
              $payload = collect($validatedData->get('session'))
                        ->transform(fn($item,$key)=>['training_year_id'=>$validatedData->get('training_year_id'),...$item])
                        ->keyBy('training_session_id');
                $training->sessions()->sync($payload);        

            }

           $updateOrInsert = TrainingPreference::updateOrCreate(['training_year_id'=>$validatedData->get('training_year_id'),'training_id'=>$validatedData->get('training_id')],
                                                                ['preferences'=>$mergedPreferencesData]);
                    
            // dd($updateOrInsert);                                    
          } catch (Exception $e) {
                    // dd($e);
            DB::rollBack();
            
          }
          DB::commit();
          

    }
}
