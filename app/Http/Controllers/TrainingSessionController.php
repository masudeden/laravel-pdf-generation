<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainingSession;
use Session;
use Redirect;
use Validator;
use Helper;

class TrainingSessionController extends Controller
{
    private $controller = "TrainingSession";

    public function index(Request $request)
    {
        $qpArr = $request->all();
        $searchText = $request->fil_search;
        // $status = $request->status;

        $targetArr = TrainingSession::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->where('name', 'like', "%$searchText%");
            });
            // ->when($status, function ($query, $status) {
            //     return $query->where('status', $status);
            // });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        return view('training-parameter.training-session.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('training-parameter.training-session.create')->with(compact('orderList', 'lastOrderNumber', 'qpArr'));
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
            return Redirect::to('training-session/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $validatedData = $validator->validated();
        $validatedData = array_merge($request->all(), $validatedData);

        $target = TrainingSession::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('training-session');
        } else {
            Session::flash('error', $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('training-session/create');
        }
    }

    public function edit(Request $request, TrainingSession $trainingSession)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($trainingSession)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('training-session');
        }

        return view('training-parameter.training-session.edit')->with(compact('qpArr', 'trainingSession', 'orderList'));
    }

    public function update(Request $request, TrainingSession $trainingSession)
    {
        $rules = [
            'name' => 'required',
            'order' => 'required',
            'status' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('training-session/' . $trainingSession->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $presentOrder = $trainingSession->order;
        $validatedData = $validator->validated();
        $validatedData = array_merge($request->all(), $validatedData);

        $trainingSession->update($validatedData);

        if ($request->order != $presentOrder) {
            Helper::updateOrder($this->controller, $request->order, $trainingSession->id, $presentOrder);
        }

        Session::flash('success', $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
        return Redirect::to('training-session');
    }

    public function destroy(Request $request, TrainingSession $trainingSession)
    {
        if ($trainingSession->delete()) {
            Helper::deleteOrder($this->controller, $trainingSession->order);
            Session::flash('success', $trainingSession->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', $trainingSession->name . trans('english.COULD_NOT_BE_DELETED'));
        }

        return Redirect::to('training-session');
    }
}
