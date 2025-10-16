@extends('layouts.default')

@section('content')
    <div class="page-content">
        @include('includes.flash')

        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-badge"></i>{{ trans('english.MEMBERS_INFORMATION') }}
                        </div>
                    </div>
                    <div class="portlet-body">

                        <!-- Filter / Search -->
                        {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'member-info']) }}
                        <div class="row">

                            {{-- ID / Name / Mobile Search --}}
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="control-label col-md-4" for="filSearch">
                                        @lang('english.SEARCH') :
                                    </label>
                                    <div class="col-md-8">
                                        {!! Form::text('fil_search', Request::get('fil_search'), [
                                            'class' => 'form-control tooltips',
                                            'id' => 'filSearch',
                                            'title' => __('english.ID') . ' / ' . __('english.NAME') . ' / ' . __('english.MOBILE_NO'),
                                            'placeholder' => __('english.ID') . ' / ' . __('english.NAME') . ' / ' . __('english.MOBILE_NO'),
                                            'autocomplete' => 'off',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>

                            {{-- NID Number Search --}}
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="control-label col-md-4" for="nidSearch">
                                        @lang('english.NID_NO') :
                                    </label>
                                    <div class="col-md-8">
                                        {!! Form::text('nid_search', Request::get('nid_search'), [
                                            'class' => 'form-control tooltips',
                                            'id' => 'nidSearch',
                                            'title' => __('english.NID_NO'),
                                            'placeholder' => __('english.NID_NO'),
                                            'autocomplete' => 'off',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            {{-- Trained / Untrained Dropdown --}}
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="control-label col-md-4" for="isTrained">
                                        @lang('english.MEMBER_TYPE') :
                                    </label>
                                    <div class="col-md-8">
                                        {!! Form::select(
                                            'is_trained',
                                            [
                                                '' => __('english.TRAINED_AND_UNTRAINED_MEMBERS'),
                                                1 => __('english.TRAINED'),
                                                2 => __('english.UNTRAINED'),
                                            ],
                                            Request::get('is_trained'),
                                            [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'isTrained',
                                            ],
                                        ) !!}
                                    </div>
                                </div>
                            </div>

                            {{-- District Dropdown --}}
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="control-label col-md-4" for="districtId">
                                        @lang('english.DISTRICT') :
                                    </label>
                                    <div class="col-md-8">
                                        {!! Form::select('district_id', 
                                            ['' => __('english.SELECT_DISTRICT')] + $districtList, 
                                            Request::get('district_id'), [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'districtId'
                                            ]) 
                                        !!}
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="row">

                            {{-- upazila dropdown --}}
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="control-label col-md-4" for="upazilaId">
                                        @lang('english.UPAZILA') :
                                    </label>
                                    <div class="col-md-8">
                                        {!! Form::select('upazila_id', 
                                            ['' => __('english.SELECT_UPAZILA')] + $upazilaList, 
                                            Request::get('upazila_id'), [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'upazilaId'
                                            ]) 
                                        !!}
                                    </div>
                                </div>
                            </div>
                            

                             {{-- Union dropdown --}}
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="control-label col-md-4" for="unionId">
                                        @lang('english.UNION') :
                                    </label>
                                    <div class="col-md-8">
                                        {!! Form::select('union_id', 
                                            ['' => __('english.SELECT_UNION_OPT')] + $unionList, 
                                            Request::get('union_id'), [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'unionId'
                                            ]) 
                                        !!}
                                    </div>
                                </div>
                            </div>

                             {{-- academic level dropdown --}}
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="control-label col-md-4" for="academiclevelID">
                                        @lang('english.ACADEMIC_LEVEL'):
                                    </label>
                                    <div class="col-md-8">
                                        {!! Form::select('education_deg_eng', 
                                            ['' => __('english.SELECT_ACADEMIC_LEVEL_OPT')] + $academicLevelList, 
                                            Request::get('education_deg_eng'), [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'academiclevelID'
                                            ]) 
                                        !!}
                                    </div>
                                </div>
                            </div>



                            {{-- Filter Button --}}
                            <div class="col-md-2">
                                <div class="form">
                                    <button type="submit"
                                        class="btn btn-md green-seagreen btn-outline filter-submit margin-bottom-20">
                                        <i class="fa fa-search"></i> {{ __('english.FILTER') }}
                                    </button>
                                </div>
                            </div>
                        </div>


                        {{ Form::close() }}
                        <!-- End Filter -->

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center vcenter">@lang('english.SL_NO')</th>
                                        <th class="vcenter">@lang('english.ID')</th>
                                        <th class="vcenter">@lang('english.NAME')</th>
                                        <th class="text-center vcenter">@lang('english.MOBILE_NO')</th>
                                        <th class="text-center vcenter">@lang('english.NID_NO')</th>
                                        <th class="text-center vcenter">@lang('english.DATE_OF_BIRTH')</th>
                                        <th class="text-center vcenter">@lang('english.HEIGHT')</th>
                                        <th class="text-center vcenter">@lang('english.WEIGHT')</th>
                                        <th class="text-center vcenter">@lang('english.ACADEMIC_LEVEL')</th>
                                        <th class="text-center vcenter">@lang('english.DISTRICT')</th>
                                        <th class="text-center vcenter">@lang('english.UPAZILA')</th>
                                        <th class="text-center vcenter">@lang('english.UNION')</th>
                                        <th class="text-center vcenter">@lang('english.TRAINING_TYPE')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!$targetArr->isEmpty())
                                        @php
                                            $page = Request::get('page', 1);
                                            $sl = ($page - 1) * Session::get('paginatorCount', 10);
                                        @endphp
                                        @foreach ($targetArr as $target)
                                            <tr>
                                                <td class="text-center">{{ ++$sl }}</td>
                                                <td class="vcenter">{{ $target->id }}</td>
                                                <td class="vcenter">{{ $target->memberNidInfo->name ?? ' ' }}</td>
                                                <td class="vcenter text-center">{{ $target->mobile_no }}</td>
                                                <td class="vcenter text-center">{{ $target->memberNidInfo->nid_no ?? ' ' }}</td>
                                                <td class="vcenter text-center">{{ $target->memberNidInfo->date_of_birth ?? ' ' }}</td>
                                                <td class="vcenter text-center">{{ $target->memberPersonalInfo->height_ft ?? 'N/A'}}</td>
                                                <td class="vcenter text-center">{{ $target->memberPersonalInfo->weight ?? 'N/A'  }}</td>
                                               <td class="vcenter text-center">
                                                    {{ $target->latestAcademicLevel->academicLevel->education_deg_eng ?? 'N/A' }}
                                                </td>

                                                <td class="vcenter text-center">
                                                    {{ $target->permanentAddress->district->name ?? 'N/A' }}</td>
                                                <td class="vcenter text-center">
                                                    {{ $target->permanentAddress->upazila->name ?? 'N/A' }}</td>
                                                <td class="vcenter text-center">
                                                    {{ $target->permanentAddress->union->name ?? 'N/A' }}
                                                </td>
                                                <td class="vcenter text-center">
                                                    @if ($target->training_status == 1)
                                                        <span class="label label-sm label-success">@lang('english.TRAINED')</span>
                                                    @elseif($target->training_status == 2)
                                                        <span class="label label-sm label-warning">@lang('english.UNTRAINED')</span>
                                                    @else
                                                        <span class="label label-sm label-secondary">N/A</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="9" class="text-center">@lang('english.NO_DATA_FOUND')</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        @include('layouts.paginator')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
