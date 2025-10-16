<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\TrainingResult;
use App\Models\TrainingYear;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseCertificationController extends Controller
{
    //


    public function index ( Request $request )
    {
        $activeTrainingYear = TrainingYear::active()->with('trainings')->first();
        $annualTrainingList = $activeTrainingYear->trainings->pluck('title', 'id');
       
        return view('traineeManagement.course-certification.index', compact('activeTrainingYear', 'annualTrainingList'));
    }

    public function showCertifiedTrainees(Request $request)
    {

        $trainingYearId = $request->training_year_id;
        $trainingId = $request->training_id;
        $phaseId = $request->phase_id;

        $targetArr = TrainingResult::with([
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
                                            ->when($phaseId, fn($q) => $q->where('phase_id', $phaseId))
                                            ->get();

                                            

     
        $previousEnrollmentData = TrainingResult::where('training_year_id', $request->training_year_id)->where('training_id', $request->training_id)->when($request->phase_id, fn($query, $phaseId) => $query->where('phase_id', $phaseId))->get()->keyBy('trainee_id');

        $view = view('traineeManagement.course-certification.certified-trainee-list', compact('targetArr', 'previousEnrollmentData'))->render();

        return response()->json(['html' => $view]);

    }

    public function generateCertificate(Request $request,$traineeId)
    {

        $resultQuery = TrainingResult::with(['member.memberNidInfo','member.permanentAddress','training'])
                                       ->where('training_year_id',$request->training_year_id)
                                        ->where('training_id',$request->training_id);
                                        
        $totalQualifiedTraineeList = $resultQuery->get();
        
        
        $traineeInfo = $resultQuery->where('trainee_id',$traineeId)->first();

        $trainingConfigurationInfo =DB::table('training_configurations')->where('training_year_id',$request->training_year_id)->where('training_id',$request->training_id)->first();

        $trainingInfo = Training::find($request->training_id);

        $traineeRank = $totalQualifiedTraineeList->search(fn($item,$key)=>$item->trainee_id==$traineeId);

    if ($request->query('view') === 'print') {
        return view('traineeManagement.course-certification.print-certificate', compact(
            'request','traineeId','traineeInfo','trainingConfigurationInfo','trainingInfo','traineeRank'
        ));
    } elseif ($request->query('view') === 'pdf') {
        $pdf = Pdf::loadView('traineeManagement.course-certification.pdf-certificate', compact(
            'request','traineeId','traineeInfo','trainingConfigurationInfo','trainingInfo','traineeRank'
        ))->setPaper('a4', 'landscape')->setOption(['defaultFont' => 'sans-serif']);
        return $pdf->download('Course_Certificate.pdf');
    }



      return view('traineeManagement.course-certification.generate-certificate',compact('traineeId','traineeInfo','trainingConfigurationInfo','trainingInfo','traineeRank'));

    }
}
