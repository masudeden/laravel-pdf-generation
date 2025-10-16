<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use DB;
use URL;
use Session;
use Redirect;
use Helper;
use Validator;
use Response;
use App\Models\Grade;

class GradeController extends Controller
{
    private $controller = "Grade";

    public function index(Request $request)
    {
        $qpArr = $request->all();

        $searchText = $request->fil_search;

        $targetArr = Grade::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the grade index
        return view('grade.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('grade.create')->with(compact('orderList', 'lastOrderNumber','qpArr'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'name' => 'required',
            'code' => 'required|unique:grades',
            'order' => 'required'
        );

        $attributes = [
            'name' => 'Name',
            'code' => 'Code',
            'order' => 'Order',
        ];

        $message = [];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Redirect::to('grade/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $target = Grade::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('grade');
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('grade/create');
        }
    }

    public function edit(Grade $grade)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($grade)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('grade');
        }

        // show the edit form and pass the data
        return view('grade.edit')->with(compact('grade', 'orderList'));
    }

    public function update(Request $request, Grade $grade)
    {
        $presentOrder = $grade->order;

        // validate
        $rules = array(
            'name' => 'required',
            'code' => 'required|unique:grades,code,' . $grade->id,
            'order' => 'required'
        );

        $attributes = [
            'name' => 'Name',
            'code' => 'Code',
            'order' => 'Order',
        ];

        $message = [];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Redirect::to('grade/' . $grade->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $grade->update($validatedData);

        if ($grade) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $grade->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('grade');
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('grade/' . $grade->id . '/edit');
        }
    }

    public function destroy(Grade $grade)
    {
        //Check Dependency before deletion
        $dependencyArr = [
            'User' => 'grade_id'
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $grade->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('grade');
            }
        }


        if ($grade->delete()) {
            Helper::deleteOrder($this->controller, $grade->order);

            Session::flash('success', $grade->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('grade');
        } else {
            Session::flash('error', $grade->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('grade');
        }
    }
}
