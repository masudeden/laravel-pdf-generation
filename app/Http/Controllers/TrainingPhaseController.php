<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainingPhase;
use Session;
use Redirect;
use Validator;
use Helper;

class TrainingPhaseController extends Controller
{
    private $controller = "TrainingPhase";

    public function index(Request $request)
    {
        $qpArr = $request->all();
        $searchText = $request->fil_search;
        // $status = $request->status;

        $targetArr = TrainingPhase::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->where('name', 'like', "%$searchText%");
            });
            // ->when($status, function ($query, $status) {
            //     return $query->where('status', $status);
            // });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        return view('training-parameter.training-phase.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('training-parameter.training-phase.create')->with(compact('orderList', 'lastOrderNumber', 'qpArr'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'order' => 'required',
            'status' => 'required'
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('training-phase/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $validatedData = $validator->validated();
        $validatedData = array_merge($request->all(), $validatedData);

        $target = TrainingPhase::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('training-phase');
        } else {
            Session::flash('error', $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('training-phase/create');
        }
    }

    public function edit(Request $request, TrainingPhase $trainingPhase)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($trainingPhase)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('training-phase');
        }

        return view('training-parameter.training-phase.edit')->with(compact('qpArr', 'trainingPhase', 'orderList'));
    }

    public function update(Request $request, TrainingPhase $trainingPhase)
    {
        $rules = [
            'name' => 'required',
            'order' => 'required',
            'status' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('training-phase/' . $trainingPhase->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $presentOrder = $trainingPhase->order;
        $validatedData = $validator->validated();
        $validatedData = array_merge($request->all(), $validatedData);

        $trainingPhase->update($validatedData);

        if ($request->order != $presentOrder) {
            Helper::updateOrder($this->controller, $request->order, $trainingPhase->id, $presentOrder);
        }

        Session::flash('success', $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
        return Redirect::to('training-phase');
    }

    public function destroy(Request $request, TrainingPhase $trainingPhase)
    {
        if ($trainingPhase->delete()) {
            Helper::deleteOrder($this->controller, $trainingPhase->order);
            Session::flash('success', $trainingPhase->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', $trainingPhase->name . trans('english.COULD_NOT_BE_DELETED'));
        }

        return Redirect::to('training-phase');
    }
}
