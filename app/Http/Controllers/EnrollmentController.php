<?php

namespace App\Http\Controllers;



use App\Models\AcademicLevel;
use App\Models\Avmis\District;
use App\Models\Avmis\Member;
use App\Models\Avmis\Union;
use App\Models\Avmis\Upazila;
use App\Models\DistrictTraineeQuota;
use App\Models\Enrollment;
use App\Models\Training;
use App\Models\TrainingPreference;
use App\Models\TrainingYear;
use App\Models\UpazilaTraineeQuota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;



class EnrollmentController extends Controller
{

    public function index(Request $request)  {
         $totalTraineeQuota =null;
          
         $activeTrainingYear = TrainingYear::active()->with('trainings')->first();

         $annualTrainingList = $activeTrainingYear->trainings->pluck('title','id');

         if ($request->generate == true) {
                 
                 $authAddress = User::roleWiseAddress();

                
                $districtList = District::query()
                                          ->when($authAddress->range,fn($query,$range)=>$query->where('division_id',$range->id))
                                          ->when($authAddress->district,fn($query,$district)=>$query->where('id',$district->id))
                                          ->when($authAddress->upazila,fn($query,$upazila)=>$query->where('id',$upazila->district->id))
                                         ->orderBy('name','asc')
                                         ->pluck('name','id')
                                         ->toArray();

                $upazilaList = Upazila::query()
                                         ->when($authAddress->range,fn($query,$range)=>$query->whereIn('district_id',$range->districts->pluck('id')))
                                         ->when($authAddress->district,fn($query,$district)=>$query->where('district_id',$district->id))
                                         ->when($authAddress->upazila,fn($query,$upazila)=>$query->where('id',$upazila->id))
                                         ->orderBy('name','asc')
                                         ->pluck('name','id')
                                         ->toArray();

                $unionList =   Union::query()
                                        ->when($authAddress->range,fn($query,$range)=>$query->whereIn('upazila_id',$range->districts->map(fn($district)=>$district->upazilas->pluck('id'))->flatten()))
                                        ->when($authAddress->district,fn($query,$district)=>$query->whereIn('upazila_id',$district->upazilas->pluck('id')))
                                        ->when($authAddress->upazila,fn($query,$upazila)=>$query->where('upazila_id',$upazila->id))                           
                                        ->orderBy('name','asc')
                                        ->pluck('name','id')
                                        ->toArray();

                  if (!empty($authAddress->range)) {

                  } else if ( !empty($authAddress->district)) {

                       $totalTraineeQuota =  DistrictTraineeQuota::where('training_year_id',$request->training_year_id)
                                                            ->where('training_id',$request->training_id)
                                                            ->when($request->phase_id != "null" ,fn($query)=>$query->where('phase_id',$request->phase_id))
                                                            ->where('district_id',$authAddress->district->id)
                                                            ->value('total_trainee');

                  } else if (!empty($authAddress->upazila )) {
                    $totalTraineeQuota =  UpazilaTraineeQuota::where('training_year_id',$request->training_year_id)
                                                            ->where('training_id',$request->training_id)
                                                            ->when($request->phase_id != "null" ,fn($query,$phaseId)=>$query->where('phase_id',$request->phase_id))
                                                            ->where('upazila_id',$authAddress->upazila->id)
                                                            ->value('total_trainee');
                  }else{

                    $totalTraineeQuota =  DistrictTraineeQuota::where('training_year_id',$request->training_year_id)
                                                            ->where('training_id',$request->training_id)
                                                            ->when($request->phase_id != "null" ,fn($query)=>$query->where('phase_id',$request->phase_id))
                                                            ->sum('total_trainee');


                  }

   
                $academicLevelList = AcademicLevel::orderBy('education_deg_eng','asc')->pluck('education_deg_eng','id')->toArray();

                $phaseList = Training::find($request->training_id)->phases()->wherePivot('training_year_id',$request->training_year_id)->pluck('name','id')->prepend(__('english.SELECT_PHASE_OPT'),'0');
                
                $trainingPreferences = TrainingPreference::where('training_year_id',$request->training_year_id)->where('training_id',$request->training_id)->value('preferences');

                $previousEnrollmentData =Enrollment::where('training_year_id',$request->training_year_id)->where('training_id',$request->training_id)->when($request->phase_id,fn($query,$phaseId)=>$query->where('phase_id',$phaseId))->get()->keyBy('member_id');

                $otherTrainingEnrollmentHistory = Enrollment::with(['member','training','phase'])->where('training_year_id',$request->training_year_id)
                                                            ->when($request->phase_id,function($query,$PhaseId) use($request){
                                                                 $query->where('training_id',$request->training_id)
                                                                        ->whereNot('phase_id',$PhaseId);    
                                                            }
                                                            
                                                            ,function($query) use($request){
                                                               $query->whereNot('training_id',$request->training_id);                                                                    
                                                            })->get()->map(function ($item){

                                                                return [
                                                                        'member_id'=>$item->member_id,
                                                                         'training_name'=>$item->fullTrainingName,

                                                                        ];
                                                            })->pluck('training_name','member_id');


               if ( empty($trainingPreferences) ) {
                     Session::flash('error', $request->title . trans('english.PREFERENCE_HAS_NOT_BEEN_SET'));
                      return redirect("/trainee-management/trainee-enrollment?&training_id={$request->training_id}&phase_id={$request->phase_id}");
                    
               }

                 $targetArr = Member::with([
                                            'memberNidInfo:member_id,nid_no,name,date_of_birth',
                                            'permanentAddress:member_id,address_type,district_id,upazila_id,union_id',
                                            'permanentAddress.district:id,name',
                                            'permanentAddress.upazila:id,name',
                                            'permanentAddress.union:id,name',
                                            'memberPersonalInfo:member_id,height_ft,height_inch,weight',
                                            'latestAcademicLevel'
                                        ])
                                        ->select('id','gender','mobile_no','training_status')
                                    

                                        // Start Preferences Checking
                                        // ->memberType([$trainingPreferences->member_category->vdp,$trainingPreferences->member_category->tdp])
                                        ->ageRangeFilter($trainingPreferences->age->min_age,$trainingPreferences->age->max_age)
                                        ->educationRangeFilter($trainingPreferences->education->min_education_id,$trainingPreferences->education->max_education_id)
                                        ->weightRangeFilter($trainingPreferences->weight->male,$trainingPreferences->weight->female)
                                        ->heightRangeFilter($trainingPreferences->height->male,$trainingPreferences->height->female)
                                        ->when($trainingPreferences->member_type->untrained,fn($query,$untrained)=>$query->where('training_status','2'))
                                        ->when($trainingPreferences->member_type->trained,fn($query)=>$query->where('training_status','1'))
                                        ->when($trainingPreferences->member_category->vdp && !$trainingPreferences->member_category->tdp,fn($query)=>$query->whereHas('permanentAddress',fn($q)=>$q->where('address_type','1')))
                                        ->when($trainingPreferences->member_category->tdp && !$trainingPreferences->member_category->vdp,fn($query)=>$query->whereHas('permanentAddress',fn($q)=>$q->whereNot('address_type','1')))
                                        ->when($trainingPreferences->gender->male && !$trainingPreferences->gender->female,fn($query)=>$query->where('gender','1'))
                                        ->when($trainingPreferences->gender->female && !$trainingPreferences->gender->male,fn($query)=>$query->where('gender','2'))
                                        ->when($authAddress->range,function($query,$range){    
                                                      $query->whereRelation('permanentAddress','division_id',$range->id);
                                        })
                                        ->when($authAddress->district,fn($query,$district)=>$query->whereRelation('permanentAddress','district_id',$district->id))
                                         ->when($authAddress->upazila,fn($query,$upazila)=>$query->whereRelation('permanentAddress','upazila_id',$upazila->id))
                                        ->when( $request->fil_search, function($query, $searchText ) {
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

                                        
                                        })->paginate(Session::get('paginatorCount'))->withQueryString();

                                        // dd($targetArr->getCollection()->first()->memberPersonalInfo->height);
                
                return view('traineeManagement.enrollment.index',compact('activeTrainingYear','annualTrainingList','targetArr','phaseList','districtList','upazilaList','unionList','academicLevelList','previousEnrollmentData','authAddress','totalTraineeQuota','otherTrainingEnrollmentHistory'));
         }
   
         return view('traineeManagement.enrollment.index',compact('activeTrainingYear','annualTrainingList','totalTraineeQuota'));      
    }

    public function getPhaseData(Request $request){
        $view='';
        $phaseList = Training::find($request->training_id)->phases()->wherePivot('training_year_id',$request->training_year_id)->pluck('name','id')->prepend(__('english.SELECT_PHASE_OPT'),'0');
       
        if (sizeof($phaseList) > 1) {
                return view('partials.dropdown-view',['list'=>$phaseList])->fragment('phase-dropdown');
        } else {
                return response()->json($view);
        }   
    }
    
    public function saveEnrollment(Request $request)
    {

        
        if($request->missing('trainee_id')){
              return Response::json(['success' => false, 'message' => __('english.PLEASE_SELECT_TRAINEE')], 400);
        }

         $save_method = $request->saveMethod;
         $status= null;

         if($save_method == 'buttonSaveAsDraft'){
            $status = '1';
         } else if( $save_method == 'buttonFwdToDca') {
             $status = '2';
         } else if ( $save_method == 'buttonSubmit') {
            $status = '3';
         }



        $previousSelectedTraineeId=Arr::whereNotNull($request->previous_selected_id);

        $dataset=[];
        foreach ($request->trainee_id as $id) {
             $dataset[$id]['training_year_id'] = $request->training_year_id;
             $dataset[$id]['training_id'] = $request->training_id;
             $dataset[$id]['phase_id'] = $request->phase_id ?? null;
             $dataset[$id]['member_id'] = $id;
             $dataset[$id]['status'] = $status;
             $dataset[$id]['created_by'] = Auth::id();
             $dataset[$id]['updated_by'] = Auth::id();
        }

  

        if(!empty($previousSelectedTraineeId)){

            $removeAbleIdList =  array_diff($previousSelectedTraineeId,$request->trainee_id);
               Enrollment::where('training_year_id',$request->training_year_id)->where('training_id',$request->training_id)->whereIn('member_id',$removeAbleIdList)->delete();

        }

    

        $upsert =Enrollment::upsert($dataset,['training_year_id','training_id','member_id'],['updated_by','status']);

        if(!$upsert){
             return Response::json(['success' => false, 'message' => __('english.COULD_NOT_BE_SUBMITTED_SUCCESSFULLY')], 401);
        }
    }
}
