<?php

namespace App\Http\Controllers;

use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class TrainingYearController extends Controller
{

    private $controller = "TrainingYear";
    
    public function index(Request $request)
    {
       // passing param for custom function
        $qpArr = $request->all();
        $searchText = $request->fil_search;
        $status = $request->status;

        $targetArr = TrainingYear::orderBy('order', 'asc')
        ->when($searchText, function ($query, $searchText) {
            return $query->where('title', 'like', "%$searchText%");
        })
        ->when(isset($status) && $status !== '', function ($query) use ($status) {
            return $query->where('status', $status);
        });
       

         $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the training Category index
        return view('training-parameter.training-year.index')->with(compact('targetArr', 'qpArr'));
    }
    public function create(Request $request)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);


        return view('training-parameter.training-year.create')->with(compact('orderList', 'lastOrderNumber', 'qpArr'));
    }
    public function store(Request $request)
    {     
        $rules = [
            'title' => 'required',
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
            'order' => 'required|integer',
        ];

        $messages = [
            'title.required' => 'Please Enter a Year/Session Title',
            'start_date.required' => 'Please Select a Start date',
            'end_date.required' => 'Please select an End date',
            'start_date.date' => "Please enter a valid date",
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validatedData = $validator->validated();

        $target = TrainingYear::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', $request->title . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return redirect('training-year');
        } else {
            Session::flash('error', $request->title . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return redirect('training-year/create');
        }

    }
    public function edit(Request $request, TrainingYear $trainingYear)
        {
            $qpArr = $request->all();
            $orderList = ['' => __('english.SELECT_ORDER_OPT')] + Helper::getOrderList($this->controller, 2);

            if (empty($trainingYear)) {
                Session::flash('error', trans('english.INVALID_DATA_ID'));
                return redirect('training-year');
            }

            return view('training-parameter.training-year.edit')
                ->with(compact('qpArr', 'trainingYear', 'orderList'));
        }

    public function update(Request $request, TrainingYear $trainingYear)
        {
            $rules = [
                'title'=>'required',
                'start_date'=>'required|date|before:end_date',
                'end_date'=>'required|date|after:start_date',
                'order' => 'required|integer',
            ];

            $message = [
                'title.required'=>'Please Enter a Year/Session Title',
                'start_date.required'=>'Please Select a Start date',
                'end_date.required'=>'Please select an End date',
                'start_date.date'=>"Please enter a valid date",
            ];

            $validator = Validator::make($request->all(), $rules, $message);

            if ($validator->fails()) {
                return Redirect::to('training-year/' . $trainingYear->id . '/edit')
                    ->withErrors($validator)
                    ->withInput($request->all());
            }

            $presentOrder = $trainingYear->order;

            $trainingYear->title = $request->title;
            $trainingYear->start_date = $request->start_date;
            $trainingYear->end_date = $request->end_date;
            $trainingYear->order = $request->order; 

            if($trainingYear->save()){
                // check if order changed
                if($request->order != $presentOrder){
                    Helper::updateOrder('TrainingYear', $request->order, $trainingYear->id, $presentOrder);
                }

                 Session::flash('success', $request->title . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY')); 
            }else{
               ession::flash('error', $request->title . trans('english.COULD_NOT_BE_UPDATED'));
                return Redirect::to('training-year/' . $trainingYear->id . '/edit');
            }
            return redirect(route('training-year.index'));
        }

   public function destroy(Request $request, TrainingYear $trainingYear)
        {
            if ($trainingYear->delete()) {
                Helper::deleteOrder($this->controller, $trainingYear->order);
                Session::flash('success', $trainingYear->title . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            } else {
                Session::flash('error', $trainingYear->title . trans('english.COULD_NOT_BE_DELETED'));
            }
            return redirect(route('training-year.index'));
        }


    public function changeStatus(Request $request,TrainingYear $trainingYear ){
        
         $trainingYearInfo = TrainingYear::find($request->id);

         if($trainingYearInfo){

               $messageSuccess='';
               $messageFail='';

               switch ($request->status) {
                case 1:
                    $messageSuccess=__('english.HAS_BEEN_ACTIVATED');
                    $messageFail=__('english.COULD_NO_BE_ACTIVATED');
                    break;
                
                case 2:
                 $messageSuccess=__('english.HAS_BEEN_CLOSED');
                 $messageFail=__('english.COULD_NOT_BE_CLOSED');
                    break;
               }

               $trainingYearInfo->status=$request->status;

               if($trainingYearInfo->save()){
                    return Response::json(['success' => true, 'message' => $trainingYearInfo->name . ' ' .$messageSuccess], 200);
               }else{
                     return Response::json(array('success' => false, 'message' =>$messageFail), 401);
               }

         }else{
          return Response::json(array('success' => false, 'message' => __('english.NOT_FOUND')), 401);

         }    
    }
}
