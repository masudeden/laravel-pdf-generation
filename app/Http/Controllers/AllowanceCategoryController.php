<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AllowanceCategory;
use Session;
use Redirect;
use Validator;
use Helper;

class AllowanceCategoryController extends Controller
{
    private $controller = "AllowanceCategory";

    public function index(Request $request)
    {
        $qpArr = $request->all();
        $searchText = $request->fil_search;
        // $status = $request->status;

        $targetArr = AllowanceCategory::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->where('title', 'like', "%$searchText%")
                             ->orWhere('title_bn', 'like', "%$searchText%");
            });
            // ->when($status, function ($query, $status) {
            //     return $query->where('status', $status);
            // });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        return view('training-parameter.allowance-category.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('training-parameter.allowance-category.create')->with(compact('orderList', 'lastOrderNumber', 'qpArr'));
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required',
            'title_bn' => 'required',
            'order' => 'required',
            'status' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('allowance-category/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $validatedData = $validator->validated();
        $validatedData = array_merge($request->all(), $validatedData);

        $target = AllowanceCategory::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', $request->title . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('allowance-category');
        } else {
            Session::flash('error', $request->title . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('allowance-category/create');
        }
    }

    public function edit(Request $request, AllowanceCategory $allowanceCategory)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($allowanceCategory)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('allowance-category');
        }

        return view('training-parameter.allowance-category.edit')->with(compact('qpArr', 'allowanceCategory', 'orderList'));
    }

    public function update(Request $request, AllowanceCategory $allowanceCategory)
    {
        $rules = [
            'title' => 'required',
            'title_bn' => 'required',
            'order' => 'required',
            'status' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('allowance-category/' . $allowanceCategory->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $presentOrder = $allowanceCategory->order;
        $validatedData = $validator->validated();
        $validatedData = array_merge($request->all(), $validatedData);

        $allowanceCategory->update($validatedData);

        if ($request->order != $presentOrder) {
            Helper::updateOrder($this->controller, $request->order, $allowanceCategory->id, $presentOrder);
        }

        Session::flash('success', $request->title . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
        return Redirect::to('allowance-category');
    }

    public function destroy(Request $request, AllowanceCategory $allowanceCategory)
    {
        if ($allowanceCategory->delete()) {
            Helper::deleteOrder($this->controller, $allowanceCategory->order);
            Session::flash('success', $allowanceCategory->title . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', $allowanceCategory->title . trans('english.COULD_NOT_BE_DELETED'));
        }

        return Redirect::to('allowance-category');
    }
}
