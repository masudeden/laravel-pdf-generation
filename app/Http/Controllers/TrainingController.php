<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use App\Models\TrainingCategory;
use Session;
use Redirect;
use Validator;
use Helper;

class TrainingController extends Controller
{
    private $controller = "Training";

    public function index(Request $request)
    {
        $qpArr = $request->all();
        $searchText = $request->fil_search;
        $status = $request->status;

        $targetArr = Training::with('trainingCategory')
            ->orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->where('title', 'like', "%$searchText%")
                             ->orWhereHas('trainingCategory', function ($q) use ($searchText) {
                                 $q->where('name', 'like', "%$searchText%");
                             });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        return view('training-parameter.training.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $trainingCategoryList = TrainingCategory::pluck('name', 'id')->prepend(__('english.SELECT_TRAINING_CATEGORY_OPT'), '');
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('training-parameter.training.create')->with(compact(
            'trainingCategoryList', 'orderList', 'lastOrderNumber', 'qpArr'
        ));
    }

    public function store(Request $request)
    {
        $rules = [
            'training_category_id' => 'required',
            'title' => 'required',
            'training_title_bn' => 'required',
            'code' => 'required|unique:trainings,code',
            'description' => 'nullable',
            'order' => 'required',
            'status' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('training/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $validatedData = $validator->validated();
        $validatedData = array_merge($request->all(), $validatedData);

        $target = Training::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', $request->title . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('training');
        } else {
            Session::flash('error', $request->title . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('training/create');
        }
    }

    public function edit(Request $request, Training $training)
    {
        $qpArr = $request->all();
        $trainingCategoryList = TrainingCategory::pluck('name', 'id')->prepend(__('english.SELECT_TRAINING_CATEGORY_OPT'), '');
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($training)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('training');
        }

        return view('training-parameter.training.edit')->with(compact(
            'qpArr', 'training', 'trainingCategoryList', 'orderList'
        ));
    }

    public function update(Request $request, Training $training)
    {
        $rules = [
            'training_category_id' => 'required',
            'title' => 'required',
            'training_title_bn' => 'required',
            'code' => 'required|unique:trainings,code,' . $training->id,
            'description' => 'nullable',
            'order' => 'required',
            'status' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('training/' . $training->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $presentOrder = $training->order;
        $validatedData = $validator->validated();
        $validatedData = array_merge($request->all(), $validatedData);

        $training->update($validatedData);

        if ($request->order != $presentOrder) {
            Helper::updateOrder($this->controller, $request->order, $training->id, $presentOrder);
        }

        Session::flash('success', $request->title . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
        return Redirect::to('training');
    }

    public function destroy(Request $request, Training $training)
    {
        if ($training->delete()) {
            Helper::deleteOrder($this->controller, $training->order);
            Session::flash('success', $training->title . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', $training->title . trans('english.COULD_NOT_BE_DELETED'));
        }

        return Redirect::to('training');
    }
}
