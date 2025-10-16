<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\Center;
use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use Helper;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class CenterController extends Controller
{
    private $controller = "Center";

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();
        $divisionId = $request->division_id;
        $districtId = $request->district_id;
        $upazilaId = $request->upazila_id;
        $searchText = $request->fil_search;
        $status = $request->status;
        $divisionList = Division::status('1')->orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_DIVISION_OPT'), '')->toArray();
        $districtList = District::status('1')->orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_DISTRICT_OPT'), '')->toArray();
        $upazilaList = Upazila::status('1')->orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_UPAZILA_OPT'), '')->toArray();

        $targetArr = Center::with('upazila.district.range.division')->orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })

            ->when($divisionId, function ($query, $divisionId) {
                return $query->searchDivisionWise($divisionId);
            })
            ->when($districtId, function ($query, $districtId) {
                return $query->searchDistrictWise($districtId);
            })
            ->when($upazilaId, function ($query, $upazilaId) {
                return $query->searchUpazilaWise($upazilaId);
            })
            ->when($status, function ($query, $status) {
                return $query->status($status);
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the Center index
        return view('center.index')->with(compact('targetArr', 'qpArr', 'divisionList', 'districtList', 'upazilaList'));
    }

    public function create(Request $request)
    {
        $data['qpArr'] = $request->all();
        $data['orderList'] = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $data['lastOrderNumber'] = Helper::getLastOrder($this->controller, 1);
        $data['divisionList'] = Division::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($division) {
                return [$division->id => $division->name . ' (' . $division->geo_code . ')'];
            })
            ->prepend(__('english.SELECT_DIVISION_OPT'), '')
            ->toArray();
        $data['appointmentList'] = Appointment::status('1')->orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_APPOINTMENT_OPT'), '')->toArray();
        $data['districtList'] = ['' => __('english.SELECT_DISTRICT_OPT')];
        $data['upazilaList'] = ['' => __('english.SELECT_UPAZILA_OPT')];

        return view('center.create', $data);
    }

    public function store(Request $request)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'name_bn' => 'nullable',
            'code' => 'required|unique:centers',
            'order' => 'required',
            'division_id' => 'required',
            'district_id' => 'required',
            'upazila_id' => 'required',
            'village' => 'required',
            'appointment_id' => 'required',
            'contact_person_name' => 'required',
            'contact_person_mobile_no' => 'required',
        ]);

        $validator->setAttributeNames([
            'name' => 'Center Name',
            'code' => 'Center Code',
            'upazila_id' => 'Upazila',
            'division_id' => 'Division',
            'district_id' => 'District',
            'village' => 'Village Name',
            'appointment_id' => 'Appointment',
            'contact_person_name' => 'Contact Person\'s Name',
            'contact_person_mobile_no' => 'Contact Person\'s Number',
        ]);

        if ($validator->fails()) {
            $data = [];
            if ((!empty($request->division_id))) {
                $data['districtList'] = District::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_DISTRICT_OPT'), '')->toArray();
            }
            if ((!empty($request->district_id))) {
                $data['upazilaList'] = Upazila::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_UPAZILA_OPT'), '')->toArray();
            }
            session()->flash('data', $data);
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Retrieve the validated data
        $validatedData = $validator->validated();

        $data = array_merge($request->all(), $validatedData);

        // Save the data to the database
        $target = Center::create($data);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('center' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('center/create' . $pageNumber);
        }
    }

    public function edit(Request $request, Center $center)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($center)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('center');
        }

        $divisionList = Division::status('1')->orderBy('order', 'asc')->get()
            ->mapWithKeys(function ($division) {
                return [$division->id => $division->name . ' (' . $division->geo_code . ')'];
            })
            ->prepend(__('english.SELECT_DIVISION_OPT'), '')
            ->toArray();

        $districtList = District::status('1')->orderBy('order', 'asc')->get()
            ->mapWithKeys(function ($district) {
                return [$district->id => $district->name . ' (' . $district->geo_code . ')'];
            })
            ->prepend(__('english.SELECT_DISTRICT_OPT'), '')->toArray();

        $upazilaList = Upazila::status('1')->orderBy('order', 'asc')->get()
            ->mapWithKeys(function ($upazila) {
                return [$upazila->id => $upazila->name . ' (' . $upazila->geo_code . ')'];
            })->prepend(__('english.SELECT_UPAZILA_OPT'), '')->toArray();

        $appointmentList = Appointment::status('1')->orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_APPOINTMENT_OPT'), '')->toArray();

        // show the edit form and pass the data
        return view('center.edit')->with(compact('center', 'orderList', 'qpArr', 'divisionList', 'districtList', 'upazilaList', 'appointmentList'));
    }

    public function update(Request $request, Center $center)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $presentOrder = $center->order;

        // validate
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'name_bn' => 'nullable',
            'code' => 'required|unique:centers,code,' . $center->id,
            'order' => 'required',
            'division_id' => 'required',
            'district_id' => 'required',
            'upazila_id' => 'required',
            'village' => 'required',
            'appointment_id' => 'required',
            'contact_person_name' => 'required',
            'contact_person_mobile_no' => 'required',
        ]);

        $validator->setAttributeNames([
            'name' => 'Center Name',
            'code' => 'Center Code',
            'upazila_id' => 'Upazila',
            'division_id' => 'Division',
            'district_id' => 'District',
            'village' => 'Village Name',
            'appointment_id' => 'Appointment',
            'contact_person_name' => 'Contact Person\'s Name',
            'contact_person_mobile_no' => 'Contact Person\'s Number',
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

        $center->update($data);
        if ($center) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $center->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('center' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('center/' . $center->id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, Center $center)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        //Check Dependency before deletion
        $dependencyArr = [

        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $center->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('center' . $pageNumber);
            }
        }

        if ($center->delete()) {
            Helper::deleteOrder($this->controller, $center->order);
            Session::flash('success', $center->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('center' . $pageNumber);
        } else {
            Session::flash('error', $center->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('center' . $pageNumber);
        }
    }

    public function getDistrict(Request $request)
    {
        $divisionId = $request->division_id;

        $districtList = District::status('1')
            ->where('division_id', $divisionId)
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($district) {
                return [$district->id => $district->name . ' (' . $district->geo_code . ')'];
            })
            ->prepend(__('english.SELECT_DISTRICT_OPT'), '')
            ->toArray();

        $html = view('center.getDistrict', compact('districtList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getUpazila(Request $request)
    {
        $districtId = $request->district_id;
        $upazilaList = Upazila::orderBy('order', 'asc')
            ->status('1')->where('district_id', $districtId)
            ->get()
            ->mapWithKeys(function ($upazila) {
                return [$upazila->id => $upazila->name . ' (' . $upazila->geo_code . ')'];
            })
            ->prepend(__('english.SELECT_UPAZILA_OPT'), '')
            ->toArray();

        $html = view('center.getUpazila', compact('upazilaList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getCenterInfo(Request $request)
    {
        $id = $request->center_id;

        $data = Center::findOrFail($id);
        $view = view('center.centerDetailModal', compact('data'))->render();
        return response()->json(['html' => $view]);
    }
}
