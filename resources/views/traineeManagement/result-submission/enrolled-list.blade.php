<div class="table-responsive">
    <table class="table table-bordered table-hover" id="TrainingResultList">
        <thead>
            <tr>
                <th class="vcenter">
                    <div class="md-checkbox has-success">
                        {!! Form::checkbox('check_all', 1, false, [
                            'id' => 'checkAll',
                            'class' => 'md-check',
                            !empty($previousEnrollmentData->first()) && $previousEnrollmentData->first()->status == 'Pending' ? 'disabled' : '',
                        ]) !!}


                        <label for="checkAll">
                            <span class="inc"></span>
                            <span class="check mark-caheck"></span>
                            <span class="box mark-caheck"></span>
                        </label>&nbsp;&nbsp;
                        <span class="bold">@lang('english.ALL')</span>
                    </div>
                </th>
                <th class="vcenter">@lang('english.ID')</th>
                <th class="vcenter">@lang('english.NAME')</th>
                <th class="text-center vcenter">@lang('english.MOBILE_NO')</th>
                <th class="text-center vcenter">@lang('english.NID_NO')</th>
                <th class="text-center vcenter">@lang('english.DATE_OF_BIRTH')</th>
                <th class="text-center vcenter">@lang('english.AGE')</th>
                <th class="text-center vcenter">@lang('english.HEIGHT')</th>
                <th class="text-center vcenter">@lang('english.WEIGHT')</th>
                <th class="text-center vcenter">@lang('english.ACADEMIC_LEVEL')</th>
                <th class="text-center vcenter">@lang('english.DISTRICT')</th>
                <th class="text-center vcenter">@lang('english.UPAZILA')</th>
                <th class="text-center vcenter">@lang('english.UNION')</th>
                <th class="text-center vcenter">@lang('english.TRAINING_TYPE')</th>
                <th class="text-center vcenter">@lang('english.ASSIGNED_TRAINING')</th>
            </tr>
        </thead>
        <tbody>
            @if (!$targetArr->isEmpty())
                @foreach ($targetArr as $target)
                    @php
                        $checked = '';
                        if (!empty($previousEnrollmentData[$target->member_id])) {
                            $checked = 'checked';
                        }
                    @endphp
                    <tr>
                        <td class="vcenter">
                            <div class="md-checkbox has-success">
                                {!! Form::checkbox('trainee_id[]', $target->member_id, null, [
                                    'id' => $target->member_id,
                                    'class' => 'md-check trainee-check',
                                    $checked,
                                    isset($previousEnrollmentData[$target->member_id]) &&
                                    $previousEnrollmentData[$target->member_id]['status'] == 'Pending'
                                        ? 'disabled'
                                        : '',
                                ]) !!}
                                <label for="{{ $target->member_id }}">
                                    <span class="inc"></span>
                                    <span class="check mark-caheck"></span>
                                    <span class="box mark-caheck"></span>
                                </label>
                            </div>
                            {{ Form::hidden('previous_selected_id[]', $previousEnrollmentData[$target->member_id]['trainee_id'] ?? '') }}
                        </td>
                        <td class="vcenter">{{ $target->member_id }}</td>
                        <td class="vcenter">{{ $target->member->memberNidInfo->name ?? '' }}</td>
                        <td class="vcenter">{{ $target->member->mobile_no }}</td>
                        <td class="vcenter">{{ $target->member->memberNidInfo->nid_no ?? '' }}</td>
                        <td class="vcenter">{{ $target->member->memberNidInfo->date_of_birth ?? '' }}</td>
                        <td class="vcenter">
                            {{ Carbon\Carbon::parse($target->member->memberNidInfo->date_of_birth)->age ?? '' }}
                        </td>
                        <td class="vcenter text-center">{{ $target->member->memberPersonalInfo->height_ft ?? 'N/A' }}
                        </td>
                        <td class="vcenter text-center">{{ $target->member->memberPersonalInfo->weight ?? 'N/A' }}</td>
                        <td class="vcenter text-center">
                            {{ $target->member->latestAcademicLevel->academicLevel->education_deg_eng ?? 'N/A' }}
                        </td>
                        <td class="vcenter text-center">
                            {{ $target->member->permanentAddress->district->name ?? 'N/A' }}</td>
                        <td class="vcenter text-center">{{ $target->member->permanentAddress->upazila->name ?? 'N/A' }}
                        </td>
                        <td class="vcenter text-center">{{ $target->member->permanentAddress->union->name ?? 'N/A' }}
                        </td>
                        <td class="vcenter text-center">
                            @if ($target->member->training_status == 1)
                                <span class="label label-sm label-success">@lang('english.TRAINED')</span>
                            @elseif($target->member->training_status == 2)
                                <span class="label label-sm label-warning">@lang('english.UNTRAINED')</span>
                            @else
                                <span class="label label-sm label-secondary">N/A</span>
                            @endif
                        </td>
                        <td class="vcenter text-center">{{ $trainingTitle }}</td>

                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="15" class="text-center">@lang('english.NO_DATA_FOUND')</td>
                </tr>
            @endif
        </tbody>
    </table>
    @if($targetArr->isNotEmpty())
    <div class="form-actions">
        <div class="row margin-bottom-20 margin-top-20">
            <div class="col-md-offset-5 col-md-5">

                @can('super-admin')

                   <button class="btn btn-circle green button-submit" type="button" id="saveAsDraft">
                       <i class="fas fa-save"></i> @lang('english.SAVE_AS_DRAFT')
                    </button>

                       <button class="btn btn-circle  green-soft button-submit" type="button" id="submit">
                        <i class="fa fa-check"></i> @lang('english.SUBMIT')
                    </button>

                     <div class="btn btn-circle btn-outline grey-salsa">
                       <i class="fas fa-times"> </i>
                       <a href="{{ URL::to('/') }}" >@lang('english.CANCEL')</a>
                    </div>
                    
                @endcan

                @can('uavdo')
                    
                    @if (!empty($previousEnrollmentData->first()) && $previousEnrollmentData->first()->status == 'Pending')
                        <div class="label label-danger text-center">
                            {{ __('english.RESULT_HAS_BEEN_FORWARDED_TO_DCA') }}
                        </div>
                    @else
                        <button class="btn btn-circle green button-submit" type="button" id="saveAsDraft">
                            <i class="fa fa-check"></i> @lang('english.SAVE_AS_DRAFT')
                        </button>
                        <button class="btn btn-circle green button-submit" type="button" id="forwardToDca">
                            <i class="fa fa-check"></i> @lang('english.FORWARDED_TO_DCA')
                        </button>
                        <a href="{{ URL::to('/') }}" class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
                    @endif
                        
                @endcan
               
            </div>
        </div>
    </div>
    @endif

    {!! Form::close() !!}
</div>
