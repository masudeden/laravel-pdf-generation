<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Religion;
use Validator;
use Session;
use Redirect;
use Helper;

class UserReligionController extends Controller
{
    private $controller = "Religion";

    public function index(Request $request)
    {
        $qpArr = $request->all();
        $searchText = $request->fil_search;

        $targetArr = Religion::orderBy('id', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->where('name', 'like', '%' . $searchText . '%');
            });
        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        return view('religion.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create()
    {
        return view('religion.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|unique:religions,name'
        ];
        $attributes = ['name' => 'Name'];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return Redirect::to('religion/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $religion = Religion::create($request->all());

        if ($religion) {
            Session::flash('success', $request->name . ' has been created successfully');
            return Redirect::to('religion');
        } else {
            Session::flash('error', $request->name . ' could not be created');
            return Redirect::to('religion/create');
        }
    }

    public function edit(Religion $religion)
    {
        if (empty($religion)) {
            Session::flash('error', 'Invalid data ID');
            return redirect('religion');
        }

        return view('religion.edit')->with(compact('religion'));
    }

    public function update(Request $request, Religion $religion)
    {
        $rules = ['name' => 'required|unique:religions,name,' . $religion->id];
        $attributes = ['name' => 'Name'];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return Redirect::to('religion/' . $religion->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $religion->update($request->all());

        Session::flash('success', $request->name . ' has been updated successfully');
        return Redirect::to('religion');
    }

    public function destroy(Religion $religion)
    {
        // Check for dependencies if needed
        if ($religion->delete()) {
            Session::flash('success', $religion->name . ' has been deleted successfully');
        } else {
            Session::flash('error', $religion->name . ' could not be deleted');
        }

        return Redirect::to('religion');
    }
}
