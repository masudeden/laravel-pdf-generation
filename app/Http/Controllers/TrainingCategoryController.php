<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainingCategory;
use Helper;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class TrainingCategoryController extends Controller
{
    private $controller = "TrainingCategory";

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $searchText = $request->fil_search;
        $status = $request->status;

        $targetArr = TrainingCategory::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($status, function ($query, $status) {
                return $query->status($status);// Use the status scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the training Category index
        return view('trainingCategory.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $data['qpArr'] = $request->all();
        $data['orderList'] = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $data['lastOrderNumber'] = Helper::getLastOrder($this->controller, 1);
        return view('trainingCategory.create', $data);
    }

    public function store(Request $request)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'name_bn' => 'nullable',
            'code' => 'required|unique:training_categories',
            'order' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Retrieve the validated data
        $validatedData = $validator->validated();

        $data = array_merge($request->all(), $validatedData);

        // Save the data to the database
        $target = TrainingCategory::create($data);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('training-category' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('training-category/create' . $pageNumber);
        }
    }

    public function edit(Request $request, TrainingCategory $trainingCategory)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($trainingCategory)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('training-category');
        }
        // show the edit form and pass the data
        return view('trainingCategory.edit')->with(compact('trainingCategory', 'orderList', 'qpArr'));
    }

    public function update(Request $request, TrainingCategory $trainingCategory)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $presentOrder = $trainingCategory->order;

        // validate
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'name_bn' => 'nullable',
            'code' => 'required|unique:training_categories,code,' . $trainingCategory->id,
            'order' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $data = array_merge($request->all(), $validatedData);

        $trainingCategory->update($data);
        if ($trainingCategory) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $trainingCategory->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('training-category' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('training-category/' . $trainingCategory->id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, TrainingCategory $trainingCategory)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        //Check Dependency before deletion
        $dependencyArr = [
            'Training' => 'training_category_id'
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $trainingCategory->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('training-category' . $pageNumber);
            }
        }

        if ($trainingCategory->delete()) {
            Helper::deleteOrder($this->controller, $trainingCategory->order);
            Session::flash('success', $trainingCategory->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('training-category' . $pageNumber);
        } else {
            Session::flash('error', $trainingCategory->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('training-category' . $pageNumber);
        }
    }
}
