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
use App\Models\UserGroup;
use App\Models\UserGroupType;

class UserGroupController extends Controller
{
    private $controller = "UserGroup";

    public function index(Request $request)
    {
        $qpArr = $request->all();

        $searchText = $request->fil_search;

        $targetArr = UserGroup::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the userGroup index
        return view('userGroup.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('userGroup.create')->with(compact('orderList', 'lastOrderNumber'));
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
            return Redirect::to('userGroup/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $target = UserGroup::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('userGroup');
        }else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('userGroup/create');
        }
    }

    public function edit(UserGroup $userGroup)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($userGroup)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('userGroup');
        }

        // show the edit form and pass the data
        return view('userGroup.edit')->with(compact('userGroup', 'orderList'));
    }

    public function update(Request $request, UserGroup $userGroup)
    {
        $presentOrder = $userGroup->order;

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
            return Redirect::to('userGroup/' . $userGroup->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $userGroup->update($validatedData);

        if ($userGroup) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $userGroup->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('userGroup');
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('userGroup/' . $userGroup->id . '/edit');
        }
    }

    public function destroy(UserGroup $userGroup)
    {
        //Check Dependency before deletion
        $dependencyArr = [
            'User' => 'user_group_id'
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $userGroup->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('userGroup');
            }
        }


        if ($userGroup->delete()) {
            Helper::deleteOrder($this->controller, $userGroup->order);

            Session::flash('success', $userGroup->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('userGroup');
        } else {
            Session::flash('error', $userGroup->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('userGroup');
        }
    }
}
