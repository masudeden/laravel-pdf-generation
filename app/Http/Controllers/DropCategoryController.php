<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DropCategory;
use Session;
use Validator;
use Redirect;

class DropCategoryController extends Controller
{
    private $controller = "DropCategory";

    public function index(Request $request)
    {
        $qpArr = $request->all();
        $searchText = $request->fil_search;

        $targetArr = DropCategory::orderBy('id', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->where('name', 'like', "%$searchText%");
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        return view('training-parameter.drop-category.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create()
    {
        return view('training-parameter.drop-category.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'status' => 'required|in:1,2',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('drop-category/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $dropCategory = DropCategory::create($request->only('name','status'));

        if ($dropCategory) {
            Session::flash('success', $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('drop-category');
        } else {
            Session::flash('error', $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('drop-category/create');
        }
    }

    public function edit(DropCategory $dropCategory)
    {
        if (empty($dropCategory)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('drop-category');
        }

        return view('training-parameter.drop-category.edit')->with(compact('dropCategory'));
    }

    public function update(Request $request, DropCategory $dropCategory)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'status' => 'required|in:1,2',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('drop-category/' . $dropCategory->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $updated = $dropCategory->update($request->only('name','status'));

        if ($updated) {
            Session::flash('success', $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('drop-category');
        } else {
            Session::flash('error', $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('drop-category/' . $dropCategory->id . '/edit');
        }
    }

    public function destroy(DropCategory $dropCategory)
    {
        if ($dropCategory->delete()) {
             Session::flash('success', $dropCategory->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', $dropCategory->name . trans('english.COULD_NOT_BE_DELETED'));
        }

        return Redirect::to('drop-category');
    }
}
