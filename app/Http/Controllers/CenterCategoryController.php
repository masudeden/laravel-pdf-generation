<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CenterCategory;
use Session;
use Redirect;
use Validator;
use Helper;

class CenterCategoryController extends Controller
{
    private $controller = "CenterCategory";

    public function index(Request $request)
    {
        $qpArr = $request->all();
        $searchText = $request->fil_search;
     //    $status = $request->status;

        $targetArr = CenterCategory::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->where('title', 'like', "%$searchText%");
            });
          //   ->when($status, function ($query, $status) {
          //       return $query->where('status', $status);
          //   });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        return view('training-parameter.center-category.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('training-parameter.center-category.create')->with(compact('orderList', 'lastOrderNumber', 'qpArr'));
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required',
            'order' => 'required',
            'status' => 'required'
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('center-category/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $validatedData = $validator->validated();
        $validatedData = array_merge($request->all(), $validatedData);

        $target = CenterCategory::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', $request->title . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('center-category');
        } else {
            Session::flash('error', $request->title . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('center-category/create');
        }
    }

    public function edit(Request $request, CenterCategory $centerCategory)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($centerCategory)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('center-category');
        }

        return view('training-parameter.center-category.edit')->with(compact('qpArr', 'centerCategory', 'orderList'));
    }

    public function update(Request $request, CenterCategory $centerCategory)
    {
        $rules = [
            'title' => 'required',
            'order' => 'required',
            'status' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('center-category/' . $centerCategory->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $presentOrder = $centerCategory->order;
        $validatedData = $validator->validated();
        $validatedData = array_merge($request->all(), $validatedData);

        $centerCategory->update($validatedData);

        if ($request->order != $presentOrder) {
            Helper::updateOrder($this->controller, $request->order, $centerCategory->id, $presentOrder);
        }

        Session::flash('success', $request->title . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
        return Redirect::to('center-category');
    }

    public function destroy(Request $request, CenterCategory $centerCategory)
    {
        if ($centerCategory->delete()) {
            Helper::deleteOrder($this->controller, $centerCategory->order);
            Session::flash('success', $centerCategory->title . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', $centerCategory->title . trans('english.COULD_NOT_BE_DELETED'));
        }

        return Redirect::to('center-category');
    }
}
