<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Redirect;
use Validator;
use App\Models\GradeType;
use Helper;

class GradeTypeController extends Controller
{
    private $controller = "GradeType";

    public function index(Request $request)
    {
        $qpArr = $request->all();
        $searchText = $request->fil_search;

        $targetArr = GradeType::orderBy('id', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->where('grade_base', 'LIKE', "%$searchText%")
                             ->orWhere('mark_base', 'LIKE', "%$searchText%")
                             ->orWhere('qualify_base', 'LIKE', "%$searchText%");
            })
            ->paginate(Session::get('paginatorCount', 10));

        return view('training-parameter.grade-type.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create()
    {
        return view('training-parameter.grade-type.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'grade_base' => 'required',
            'mark_base' => 'required',
            'qualify_base' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('grade-type/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $target = GradeType::create($request->all());

        if ($target) {
           Session::flash('success', $request->grade_base . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('grade-type');
        } else {
           Session::flash('error',  $request->grade_base . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('grade-type/create');
        }
    }

    public function edit(GradeType $gradeType)
    {
        if (empty($gradeType)) {
            Session::flash('error', 'Invalid Data ID');
            return redirect('grade-type');
        }

        return view('training-parameter.grade-type.edit')->with(compact('gradeType'));
    }

    public function update(Request $request, GradeType $gradeType)
    {
        $rules = [
            'grade_base' => 'required',
            'mark_base' => 'required',
            'qualify_base' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('grade-type/' . $gradeType->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        $updated = $gradeType->update($request->all());

        if ($updated) {
            Session::flash('success',$request->grade_base. trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('grade-type');
        } else {
            Session::flash('error',$request->grade_base. trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('grade-type/' . $gradeType->id . '/edit');
        }
    }


    public function destroy(GradeType $gradeType)
    {
        if ($gradeType->delete()) {
            Session::flash('success',$gradeType->grade_base. trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', $gradeType->grade_base . trans('english.COULD_NOT_BE_DELETED'));
        }

        return Redirect::to('grade-type');
    }
}
