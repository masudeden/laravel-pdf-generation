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
use App\Models\Rank;

class RankController extends Controller
{
    private $controller = "Rank";

    public function index(Request $request)
    {
        $qpArr = $request->all();

        $searchText = $request->fil_search;

        $targetArr = Rank::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the rank index
        return view('rank.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('rank.create')->with(compact('orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'name' => 'required',
            'code' => 'required|unique:ranks',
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
            return Redirect::to('rank/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $target = Rank::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('rank');
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('rank/create');
        }
    }

    public function edit(Rank $rank)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($rank)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('rank');
        }

        // show the edit form and pass the data
        return view('rank.edit')->with(compact('rank', 'orderList'));
    }

    public function update(Request $request, Rank $rank)
    {
        $presentOrder = $rank->order;

        // validate
        $rules = array(
            'name' => 'required',
            'code' => 'required|unique:ranks,code,' . $rank->id,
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
            return Redirect::to('rank/' . $rank->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $rank->update($validatedData);

        if ($rank) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $rank->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('rank');
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('rank/' . $rank->id . '/edit');
        }
    }

    public function destroy(Rank $rank)
    {
        //Check Dependency before deletion
        $dependencyArr = [
            'User' => 'rank_id'
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $rank->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('rank');
            }
        }


        if ($rank->delete()) {
            Helper::deleteOrder($this->controller, $rank->order);

            Session::flash('success', $rank->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('rank');
        } else {
            Session::flash('error', $rank->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('rank');
        }
    }
}
