<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainingYear;
use App\Models\Training;
use App\Models\TrainingResult;
use Illuminate\Support\Facades\Auth;
use App\Models\Enrollment;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Response;

class TrainingResultController extends Controller
{
    public function index(Request $request)
    {
        $activeTrainingYear = TrainingYear::active()->with('trainings')->first();
        $annualTrainingList = $activeTrainingYear->trainings->pluck('title', 'id');
       
        return view('traineeManagement.result-submission.index', compact('activeTrainingYear', 'annualTrainingList'));
    }
    public function getPhaseData(Request $request)
    {
        $view = '';
        $phaseList = Training::find($request->training_id)->phases()->wherePivot('training_year_id', $request->training_year_id)->pluck('name', 'id')->prepend(__('english.SELECT_PHASE_OPT'), '0');

        if (sizeof($phaseList) > 1) {
            return view('partials.dropdown-view', ['list' => $phaseList])->fragment('phase-dropdown');
        } else {
            return response()->json($view);
        }
    }
    public function fetchTraineeData(Request $request)
    {
        $trainingYearId = $request->training_year_id;
        $trainingId = $request->training_id;
        $phaseId = $request->phase_id;

        $query = Enrollment::with([
                                'member:id,mobile_no,training_status',
                                'member.memberNidInfo:member_id,nid_no,name,date_of_birth',
                                'member.permanentAddress:member_id,address_type,district_id,upazila_id,union_id',
                                'member.permanentAddress.district:id,name',
                                'member.permanentAddress.upazila:id,name',
                                'member.permanentAddress.union:id,name',
                                'member.memberPersonalInfo:member_id,height_ft,weight',
                                'member.latestAcademicLevel',
                            ])
                            ->where('training_year_id', $trainingYearId)
                            ->where('training_id', $trainingId)
                            ->when($phaseId, fn($q) => $q->where('phase_id', $phaseId));

        $targetArr = $query->get();
        $trainingTitle = $trainingId ? Training::find($trainingId)?->title : '';
        $previousEnrollmentData = TrainingResult::where('training_year_id', $request->training_year_id)->where('training_id', $request->training_id)->when($request->phase_id, fn($query, $phaseId) => $query->where('phase_id', $phaseId))->get()->keyBy('trainee_id');

        $view = view('traineeManagement.result-submission.enrolled-list', compact('targetArr', 'trainingTitle', 'previousEnrollmentData'))->render();

        return response()->json(['html' => $view]);
    }
    public function saveTrainingResult(Request $request)
    {
        $saveMethod = $request->saveMethod;
        $status = null;

        if ($saveMethod === 'saveAsDraft') {
            $status = 'Drafted';
        } elseif ($saveMethod === 'forwardToDca') {
            $status = 'Pending';
        } else if ($saveMethod =='submit') {
            $status = 'Approved';
        }



        if ($request->missing('trainee_id')) {
            return response()->json([
                'success' => false,
                'message' => __('english.PLEASE_SELECT_TRAINEE')
            ], 400);
        }
        $previousSelectedTraineeId = Arr::whereNotNull($request->previous_selected_id);


        $dataset = [];
        foreach ($request->trainee_id as $id) {
            $dataset[$id]['training_year_id'] = $request->training_year_id;
            $dataset[$id]['training_id'] = $request->training_id;
            $dataset[$id]['phase_id'] = $request->phase_id ?? null;
            $dataset[$id]['trainee_id'] = $id;
            $dataset[$id]['status'] = $status;
            $dataset[$id]['created_by'] = Auth::id();
            $dataset[$id]['updated_by'] = Auth::id();
        }

        if (!empty($previousSelectedTraineeId)) {

            $removeAbleIdList =  array_diff($previousSelectedTraineeId, $request->trainee_id);
            TrainingResult::where('training_year_id', $request->training_year_id)->where('training_id', $request->training_id)->whereIn('trainee_id', $removeAbleIdList)->delete();
        }

        $upsert = TrainingResult::upsert($dataset, ['training_year_id', 'training_id', 'trainee_id'], ['status', 'updated_by']);
        if (!$upsert) {
            return Response::json([
                'success' => false,
                'message' =>$status ==='Approved' ? __('english.FAILED_TO_SUBMIT')  :($status === 'Drafted'? __('english.c'): __('english.FAILED_TO_FORWARDED_TO_DCA')),
            ], 401);
        }
          return Response::json([
                'success' => true,
                'message' =>$status ==='Approved' ? __('english.RESULT_HAS_BEEN_SUBMITTED') :( $status === 'Drafted'? __('english.RESULT_HAS_BEEN_SAVED_AS_DRAFT') : __('english.RESULT_HAS_BEEN_FORWARDED_TO_DCA')),
            ], 200);
        
    }
}
