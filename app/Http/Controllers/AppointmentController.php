<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Redirect;
use Helper;
use Validator;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    private $controller = "Appointment";

    public function index(Request $request)
    {
        $qpArr = $request->all();

        $searchText = $request->fil_search;

        $targetArr = Appointment::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the appointment index
        return view('appointment.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('appointment.create')->with(compact('orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'name' => 'required',
            'code' => 'required|unique:appointments',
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
            return Redirect::to('appointment/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $target = Appointment::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('appointment');
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('appointment/create');
        }
    }

    public function edit(Appointment $appointment)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($appointment)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('appointment');
        }

        // show the edit form and pass the data
        return view('appointment.edit')->with(compact('appointment', 'orderList'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $presentOrder = $appointment->order;

        // validate
        $rules = array(
            'name' => 'required',
            'code' => 'required|unique:appointments,code,' . $appointment->id,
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
            return Redirect::to('appointment/' . $appointment->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $appointment->update($validatedData);

        if ($appointment) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $appointment->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('appointment');
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('appointment/' . $appointment->id . '/edit');
        }
    }

    public function destroy(Appointment $appointment)
    {
        //Check Dependency before deletion
        $dependencyArr = [
            'User' => 'appointment_id'
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $appointment->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('appointment');
            }
        }


        if ($appointment->delete()) {
            Helper::deleteOrder($this->controller, $appointment->order);

            Session::flash('success', $appointment->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('appointment');
        } else {
            Session::flash('error', $appointment->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('appointment');
        }
    }
}
