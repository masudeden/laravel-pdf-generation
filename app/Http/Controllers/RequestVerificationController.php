<?php

namespace App\Http\Controllers;

use App\Models\Avmis\Member;
use App\Models\Avmis\Upazila;
use App\Models\Enrollment;
use App\Models\Training;
use App\Models\TrainingPhase;
use App\Models\TrainingResult;
use App\Models\TrainingYear;
use App\Models\User;
use App\Models\UserGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class RequestVerificationController extends Controller
{


     #region enrollment request
     public function getEnrollmentRequest(Request $request)
     {


          Gate::authorize('dca');

          $authAddress = User::roleWiseAddress();

          $districtId = $authAddress->district?->id;

          $uavdoList = User::searchUserGroupWise(5)->whereIn('upazila_id',Upazila::where('district_id',$districtId)->pluck('id'))->get();

          $trainingYearList = TrainingYear::active()->pluck('title','id');
          
          $trainingList = Training::active()->pluck('title','id');


          $phaseList = TrainingPhase::active()->pluck('name','id');


         $requestList = Enrollment::query()
                                    ->where('status','2')
                                    ->whereIn('updated_by',$uavdoList->pluck('id'))
                                    ->get()
                                    ->groupBy([function($item, $key){

                                       if(!empty($item->phase_id)){
                                        return $item->phase_id;
                                       }else{
                                        return $item->training_id;
                                       }
                                    },'updated_by'],preserveKeys: true)
                                    ->transform(function($item,$key){                                    
                                        return   $item->transform(function($item1,$key1){
                                            return [
                                             'training_year_id'=>$item1->first()->training_year_id,
                                             'training_id'=>$item1->first()->training_id,
                                             'phase_id'=>$item1->first()->phase_id,
                                             'forward_date'=>$item1->first()->updated_at->format('F j, Y'),
                                             'forwarded_by'=>$item1->first()->updated_by,
                                             'total_trainee'=>$item1->count(),                          
                                                  ];
                                          });        
                                    });

            return view('traineeManagement.verify-request.enrollment-request.index',compact('requestList','trainingYearList','trainingList','phaseList'));                     
                                                                            
     }

     public function getEnrolledTrainees (Request $request)
     {

                $memberIdArray = Enrollment::query()
                                             ->where('training_year_id',$request->training_year_id)
                                             ->where('training_id',$request->training_id)
                                             ->when($request->phase_id, fn($query,$phaseId)=>$query->where('phase_id',$phaseId))
                                             ->where('updated_by',$request->uavdo_id)
                                             ->pluck('member_id');    
                 $traineeList = Member::with([
                                            'memberNidInfo:member_id,nid_no,name,date_of_birth',
                                            'permanentAddress:member_id,address_type,district_id,upazila_id,union_id',
                                            'permanentAddress.district:id,name',
                                            'permanentAddress.upazila:id,name',
                                            'permanentAddress.union:id,name',
                                            'memberPersonalInfo:member_id,height_ft,height_inch,weight',
                                            'latestAcademicLevel'
                                        ])
                                        ->whereIn('id',$memberIdArray)
                                        ->select('id','gender','mobile_no','training_status')
                                        ->get();

                  $trainingYearInfo = TrainingYear::find($request->training_year_id); 

                  $trainingInfo =Training::find($request->training_id);
                  
                  $phaseInfo = TrainingPhase::find($request->phase_id);

                  $uavdoInfo = User::find($request->uavdo_id);

           
          $view = view('traineeManagement.verify-request.enrollment-request.viewTraineeModal',compact('traineeList','trainingYearInfo','trainingInfo','phaseInfo','uavdoInfo'))->render();

          return response()->json(['html'=>$view]);
     }

     public function updateEnrollmentRequest(Request $request)
     {

          
          $request->validate([
               'training_year_id' => 'required',
               'training_id' => 'required',
               'phase_id' => 'nullable',
               'uavdo_id'=>'required',
               ]);


        $action = $request->action;
          $status = '';
          if($action =='approve'){
               $status = '3';
               $message = 'Request has been Approved Successfully !';
          }else if($action =='revert'){
               $status = '1';
               $message = 'Request has been Reverted';
          }

          $update = Enrollment::query()
                               ->where('training_year_id', $request->training_year_id)
                               ->where('training_id', $request->training_id)
                               ->when($request->phase_id,fn($query,$phaseId)=>$query->where('phase_id',$phaseId))
                               ->where('updated_by',$request->uavdo_id)
                               ->update(
                                   [
                                     'status' => $status,
                                     'verified_by'=>Auth::id(),
                                     'verified_at'=>now()
                                                              
                                   ]          
                              );

            if($update){

               return response()->json(['success'=>true,'message'=>$message]);
            }else{
               return response()->json(['success'=>false,'message'=>__('english.COULD_NOT_BE_UPDATED')]);
            }                 



     }
     #endregion
     
     #region result request

     public function showResultRequest(Request $request)
     {
          //  Check auth user role as DCA for execute this function 
           Gate::authorize('dca');

          $authAddress = User::roleWiseAddress();

          $districtId = $authAddress->district?->id;

          $uavdoList = User::searchUserGroupWise(5)->whereIn('upazila_id',Upazila::where('district_id',$districtId)->pluck('id'))->get();

          $trainingYearList = TrainingYear::active()->pluck('title','id');
          
          $trainingList = Training::active()->pluck('title','id');

          $phaseList = TrainingPhase::active()->pluck('name','id');

          $requestList = TrainingResult::query()
                              ->where('status','Pending')
                              ->whereIn('updated_by',$uavdoList->pluck('id'))
                              ->get()
                              ->groupBy([function($item, $key){

                              if(!empty($item->phase_id)){
                              return $item->phase_id;
                              }else{
                              return $item->training_id;
                              }
                              },'updated_by'],preserveKeys: true)
                              ->transform(function($item,$key){                                    
                              return   $item->transform(function($item1,$key1){
                                   return [
                                   'training_year_id'=>$item1->first()->training_year_id,
                                   'training_id'=>$item1->first()->training_id,
                                   'phase_id'=>$item1->first()->phase_id,
                                   'forward_date'=>$item1->first()->updated_at->format('F j, Y'),
                                   'forwarded_by'=>$item1->first()->updated_by,
                                   'total_trainee'=>$item1->count(),                          
                                        ];
                                   });        
                              });


       return view('traineeManagement.verify-request.result-request.index',compact('requestList','trainingYearList','trainingList','phaseList'));   

     }

     public function showPassedTrainees(Request $request)
     {

            $memberIdArray = TrainingResult::query()
                                             ->where('training_year_id',$request->training_year_id)
                                             ->where('training_id',$request->training_id)
                                             ->when($request->phase_id, fn($query,$phaseId)=>$query->where('phase_id',$phaseId))
                                             ->where('updated_by',$request->uavdo_id)
                                             ->pluck('trainee_id');    
                 $traineeList = Member::with([
                                            'memberNidInfo:member_id,nid_no,name,date_of_birth',
                                            'permanentAddress:member_id,address_type,district_id,upazila_id,union_id',
                                            'permanentAddress.district:id,name',
                                            'permanentAddress.upazila:id,name',
                                            'permanentAddress.union:id,name',
                                            'memberPersonalInfo:member_id,height_ft,height_inch,weight',
                                            'latestAcademicLevel'
                                        ])
                                        ->whereIn('id',$memberIdArray)
                                        ->select('id','gender','mobile_no','training_status')
                                        ->get();

                  $trainingYearInfo = TrainingYear::find($request->training_year_id); 

                  $trainingInfo =Training::find($request->training_id);
                  
                  $phaseInfo = TrainingPhase::find($request->phase_id);

                  $uavdoInfo = User::find($request->uavdo_id);

           
          $view = view('traineeManagement.verify-request.result-request.viewPassedTraineeModal',compact('traineeList','trainingYearInfo','trainingInfo','phaseInfo','uavdoInfo'))->render();

          return response()->json(['html'=>$view]);

     }

     public function updateResultRequest(Request $request)
     {

               
          $request->validate([
               'training_year_id' => 'required',
               'training_id' => 'required',
               'phase_id' => 'nullable',
               'uavdo_id'=>'required',
               ]);


        $action = $request->action;
          $status = '';
          if($action =='approve'){
               $status = 'Forwarded';
               $message = 'Request has been Approved Successfully !';
          }else if($action =='revert'){
               $status = 'Drafted';
               $message = 'Request has been Reverted';
          }

          $update = TrainingResult::query()
                                   ->where('training_year_id', $request->training_year_id)
                                   ->where('training_id', $request->training_id)
                                   ->when($request->phase_id,fn($query,$phaseId)=>$query->where('phase_id',$phaseId))
                                   ->where('updated_by',$request->uavdo_id)
                                   ->update(
                                        [
                                        'status' => $status,
                                        'verified_by'=>Auth::id(),
                                        'verified_at'=>now()
                                                                 
                                        ]          
                                   );

            if($update){

               return response()->json(['success'=>true,'message'=>$message]);
            }else{
               return response()->json(['success'=>false,'message'=>__('english.COULD_NOT_BE_UPDATED')]);
            }                 


     }

     #endregion 
}
