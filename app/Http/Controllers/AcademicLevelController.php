<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicLevel;
use Session;
use Redirect;
use Validator;
use Helper;

class AcademicLevelController extends Controller
{
    private $controller = "AcademicLevel";

    // List / Index
    public function index(Request $request)
    {
        $qpArr = $request->all();
        $searchText = $request->fil_search;

        $targetArr = AcademicLevel::orderBy('order', 'asc')
            ->when($searchText, function($query, $searchText){
                $query->where('education_deg_bng', 'like', "%$searchText%")
                      ->orWhere('education_deg_eng', 'like', "%$searchText%");
            });

         $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // Updated view path
        return view('training-parameter.academic-level.index')->with(compact('targetArr', 'qpArr'));
    }

    // Create Form
    public function create()
    {
        $orderList = ['' => __('english.SELECT_ORDER_OPT')] + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('training-parameter.academic-level.create')->with(compact('orderList', 'lastOrderNumber'));
    }

    // Store Data
    public function store(Request $request)
    {
        $rules = [
            'education_deg_bng' => 'required',
            'education_deg_eng' => 'required',
            'order' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('academic-level/create')
                ->withErrors($validator)
                ->withInput();
        }

        $validatedData = $validator->validated();

        $target = AcademicLevel::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('academic-level');
        } else {
           ession::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('academic-level/create');
        }
    }

    // Edit Form
    public function edit(AcademicLevel $academicLevel)
    {
        if (empty($academicLevel)) {
             Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('academic-level');
        }

        $orderList = ['' => __('english.SELECT_ORDER_OPT')] + Helper::getOrderList($this->controller, 2);

        return view('training-parameter.academic-level.edit')->with(compact('academicLevel', 'orderList'));
    }

    // Update Data
    public function update(Request $request, AcademicLevel $academicLevel)
    {
        $rules = [
            'education_deg_bng' => 'required',
            'education_deg_eng' => 'required',
            'order' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('academic-level/' . $academicLevel->id . '/edit')
                ->withErrors($validator)
                ->withInput();
        }

        $validatedData = $validator->validated();

        $updated = $academicLevel->update($validatedData);

        if ($updated) {
            Session::flash('success', $request->education_deg_eng . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('academic-level');
        } else {
            Session::flash('error', $request->education_deg_eng . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('academic-level/' . $academicLevel->id . '/edit');
        }
    }



    // Delete Data
    public function destroy(AcademicLevel $academicLevel)
    {
        // Check Dependency here if required

        if ($academicLevel->delete()) {
            Helper::deleteOrder($this->controller, $academicLevel->order);
             Session::flash('success', $academicLevel->education_deg_eng . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
             Session::flash('error', $academicLevel->education_deg_eng . trans('english.COULD_NOT_BE_DELETED'));
        }

        return Redirect::to('academic-level');
    }
}
