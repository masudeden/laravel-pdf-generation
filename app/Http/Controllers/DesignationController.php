<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Redirect;
use Helper;
use Validator;
use App\Models\Designation;

class DesignationController extends Controller
{
    private $controller = "Designation";

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $searchText = $request->fil_search;
        $status = $request->status;

        $nameArr = Designation::select('name')->orderBy('id', 'asc')->get();
        $targetArr = Designation::orderBy('training_designation', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($status, function ($query, $status) {
                return $query->status($status);
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        // load the view and pass the designation index
        return view('designation.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('designation.create')->with(compact('orderList', 'lastOrderNumber', 'qpArr'));
    }

    public function store(Request $request)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $rules = array(
            'name' => 'required',
            'code' => 'required|unique:designations',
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
            return Redirect::to('designation/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }
        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $target = Designation::create($validatedData);
        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('designation' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('designation/create' . $pageNumber);
        }
    }

    public function edit(Request $request, Designation $designation)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($designation)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('designation');
        }
        return view('designation.edit')->with(compact('qpArr', 'designation', 'orderList'));
    }

    public function update(Request $request, Designation $designation)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $presentOrder = $designation->order;
        // validate
        $rules = array(
            'name' => 'required',
            'code' => 'required|unique:designations,code,' . $designation->id,
            'order' => 'required',
        );
        $attributes = [
            'name' => 'Name',
            'code' => 'Code',
            'order' => 'Order',
        ];
        $message = [];
        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Redirect::to('designation/' . $designation->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }
        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data
        $trainingDesignation = isset($request->training_designation) ? 2 : 1;
        $validatedData['training_designation'] = $trainingDesignation;

        // Merge all request data (validated data + invalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $designation->update($validatedData);

        if ($designation) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $designation->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('designation' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('designation/' . $designation->id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, Designation $designation)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //Check Dependency before deletion
        $dependencyArr = [
            'User' => 'designation_id',
            'MemberTrainingInfo' => 'designation_id'
        ];
        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $designation->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('designation');
            }
        }

        if ($designation->delete()) {
            Helper::deleteOrder($this->controller, $designation->order);

            Session::flash('error', $designation->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('designation' . $pageNumber);
        } else {
            Session::flash('error', $designation->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('designation' . $pageNumber);
        }
    }
}
