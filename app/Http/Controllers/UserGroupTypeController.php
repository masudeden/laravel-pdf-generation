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
use App\Models\UserGroupType;

class UserGroupTypeController extends Controller
{
    private $controller = "UserGroupType";

    public function index(Request $request)
    {
        $qpArr = $request->all();

        $searchText = $request->fil_search;

        $targetArr = UserGroupType::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the userGroupType index
        return view('userGroupType.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('userGroupType.create')->with(compact('orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'name' => 'required',
            'order' => 'required'
        );

        $attributes = [
            'name' => 'Name',
            'order' => 'Order',
        ];

        $message = [];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            // Check if the request is AJAX
            if ($request->ajax()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
            }

            return Redirect::to('userGroupType/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }


        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $target = UserGroupType::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('userGroupType');
        } else {
            if ($request->ajax()) {
                return Response::json(array('success' => false, 'message' => $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY')), 401);
            }
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('userGroupType/create');
        }
    }

    public function edit(UserGroupType $userGroupType)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($userGroupType)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('userGroupType');
        }

        // show the edit form and pass the data
        return view('userGroupType.edit')->with(compact('userGroupType', 'orderList'));
    }

    public function update(Request $request, UserGroupType $userGroupType)
    {
        $presentOrder = $userGroupType->order;

        // validate
        $rules = array(
            'name' => 'required',
            'order' => 'required',
        );

        $attributes = [
            'name' => 'Name',
            'order' => 'Order',
        ];

        $message = [];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Redirect::to('userGroupType/' . $userGroupType->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $userGroupType->update($validatedData);

        if ($userGroupType) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $userGroupType->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('userGroupType');
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('userGroupType/' . $userGroupType->id . '/edit');
        }
    }

    public function destroy(UserGroupType $userGroupType)
    {
        //Check Dependency before deletion
        $dependencyArr = [
            'User' => 'user_group_type_id'
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $userGroupType->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('userGroupType');
            }
        }


        if ($userGroupType->delete()) {
            Helper::deleteOrder($this->controller, $userGroupType->order);

            Session::flash('success', $userGroupType->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('userGroupType');
        } else {
            Session::flash('error', $userGroupType->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('userGroupType');
        }
    }
}
