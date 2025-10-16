<div>
     <div class="row justify-content-around margin-right-10 ">
        {{-- content left side --}}
        <div class="col-md-6 margin-top-20 margin-bottom-20 " style="border-right: 2px solid rgb(192, 190, 190) " >
            <div class="form-group">
                    <label class="col-md-4 control-label text-bold">{{ trans('english.NUMBER_OF_TRAINEE') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-8">
                        {{ Form::text('total_trainee', $previousData->total_trainee ?? NULL, ['id' => 'total_trainee', 'class' => 'form-control integer-only ', 'placeholder' => '']) }}
                
                            <div id="total_trainee-error"></div> {{-- Placeholder for email errors --}}
                    
                    </div>
            </div>
            <div class="form-group">
                    <label class="col-md-4 control-label text-bold">{{ trans('english.START_DATE') }} :<span class="required"> *</span></label>
                    <div class="col-md-8">
                        {{ Form::text('start_date', $previousData->start_date ??null, ['id' => 'start_date', 'class' => 'form-control d-picker ', 'placeholder' => '']) }}
                            <div id="start_date-error"></div> {{-- Placeholder for  errors --}}
                    </div>
            </div>

            
            <div class="form-group">
                    <label class="col-md-4 control-label text-bold">{{ trans('english.ALLOWANCE_AVAILABLE') }}</label>
                    <div class="col-md-8">
                            <div class="md-checkbox has-success margin-top-10">
                                {{-- <input type="hidden" name="has_allowance" value=2> --}}
                                {!! Form::checkbox('has_allowance', 1, $previousData->has_allowance?? false, [
                                    'id' => 'hasAllowance',
                                    'class' => 'md-check',
                                ]) !!}
                                <label for="hasAllowance">
                                    <span class="inc"></span>
                                    <span class="check mark-caheck"></span>
                                    <span class="box mark-caheck"></span>
                                </label> <span class="text-bold">@lang('english.YES') </span> 
                            </div>
                </div>
            </div>

            <div class="form-group">
                    <label class="col-md-4 control-label text-bold">{{ trans('english.GRADING_REQUIRED') }}</label>
                    <div class="col-md-8">
                            <div class="md-checkbox has-success margin-top-10">
                                {{-- <input type="hidden" name="has_grading" value=2> --}}
                                {!! Form::checkbox('has_grading', 1, $previousData->has_grading ??false, [
                                    'id' => 'hasGrading',
                                    'class' => 'md-check',
                                ]) !!}
                                <label for="hasGrading">
                                    <span class="inc"></span>
                                    <span class="check mark-caheck"></span>
                                    <span class="box mark-caheck"></span>
                                </label> <span class="text-bold">@lang('english.YES') </span> 
                            </div>
                </div>
            </div> 

            <div class="form-group">
                    <label class="col-md-4 control-label text-bold">{{ trans('english.MEMBER_INVITATION_STATUS') }} :</label>
                    <div class="col-md-8">
                        <div class="btn-group" data-toggle="buttons" id="invitationSwitch">
                            @php
                                $isOptionOn = !isset($previousData->invitation_option) ?true :($previousData->invitation_option=='ON' ?true:false);
                                $isOptionOff = isset($previousData->invitation_option) && $previousData->invitation_option=='OFF' ? true:false;
                            @endphp
                            <label @class([
                                'btn',
                                'btn-primary active'=>$isOptionOn,
                                'btn-default'=> !$isOptionOn,
                            ])>
                                <input type="radio" name="invitation_option" value="ON" id="invitationOption1" autocomplete="off" @checked($isOptionOn)> Active
                            </label>
                            <label @class([
                                'btn',
                                'btn-primary active'=>$isOptionOff,
                                'btn-default'=>!$isOptionOff

                            ])>
                                <input type="radio" name="invitation_option" value="OFF" id="invitationOption2" autocomplete="off" @checked($isOptionOff)> Inactive
                            </label>
                            </div>
                    </div>
            </div> 
            

        </div>
        {{-- content left side --}}

        {{-- content right side --}}
        <div class="col-md-6 margin-top-20">
                <div class="form-group">
                    <label class="col-md-4 control-label text-bold" for="duration">{{ trans('english.TRAINING_DURATION') }} (@lang('english.DAYS'))
                        :<span class="required"> *</span></label>
                    <div class="col-md-8">
                        {{ Form::text('duration',$previousData->duration ??null, ['id' => 'duration', 'class' => 'form-control', 'placeholder' => '']) }}
                            <div id="duration-error"></div> {{-- Placeholder for email errors --}}
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label text-bold">{{ trans('english.END_DATE') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-8">
                        {{ Form::text('end_date', $previousData->end_date ??null, ['id' => 'end_date', 'class' => 'form-control d-picker', 'placeholder' => '']) }}
                        <div id="end_date-error"></div> {{-- Placeholder for email errors --}}
                    </div>
                </div>
                <div class="form-group">
                        <label class="col-md-4 control-label text-bold">{{ trans('english.PARADE_STATE_REQUIRED') }}</label>
                        <div class="col-md-8">
                                <div class="md-checkbox has-success margin-top-10">
                                    {{-- <input type="hidden" name="has_parade_state" value=2> --}}
                                    {!! Form::checkbox('has_parade_state', 1, $previousData->has_parade_state ?? false, [
                                        'id' => 'hasParadeState',
                                        'class' => 'md-check',
                                    ]) !!}
                                    <label for="hasParadeState">
                                        <span class="inc"></span>
                                        <span class="check mark-caheck"></span>
                                        <span class="box mark-caheck"></span>
                                    </label> <span class="text-bold">@lang('english.YES') </span> 
                                </div>
                    </div>
                </div>
                

                <div class="form-group">
                    <label class="col-md-4 control-label  text-bold" style="padding-right: 5px">{{ trans('english.MEMBER_ENROLLMENT_STATUS')}} :</label>
                    <div class="col-md-8">
                        <div class="btn-group" data-toggle="buttons" id="enrollmentSwitch">
                            @php
                                $isOptionOn = !isset($previousData->enrollment_option) ?true :($previousData->enrollment_option=='ON' ?true:false);
                                $isOptionOff = isset($previousData->enrollment_option) && $previousData->enrollment_option=='OFF' ? true:false;
                            @endphp
                            <label @class([
                                'btn',
                                'btn-primary active'=>$isOptionOn,
                                'btn-default'=> !$isOptionOn,
                            ])
                            
                            @style([
                                'border-left-radius:8px'
                            ])
                            >
                                <input type="radio" name="enrollment_option"  value="ON" id="enrollmentOption1" autocomplete="off" @checked($isOptionOn)> Active
                            </label>
                            <label @class([
                                'btn',
                                'btn-primary active'=>$isOptionOff,
                                'btn-default'=>!$isOptionOff

                            ])>
                                <input type="radio" name="enrollment_option" value="OFF" id="enrollmentOption2" autocomplete="off" @checked($isOptionOff)> Inactive
                            </label>
                            </div>
                    </div>
                </div>
        </div>
        {{-- content right side --}}
        </div>

          <div class="container-fluid">

             <div class="row">
                    <div class="form-group col-md-6">
                        <label class="col-md-4 control-label text-bold">{{ trans('english.CERTIFICATION_REQUIRED') }}</label>
                        <div class="col-md-8">
                                <div class="md-checkbox has-success margin-top-10">
                                    {{-- <input type="hidden" name="has_certification" > --}}
                                    {!! Form::checkbox('has_certification', 1, $previousData->has_certification ?? false, [
                                        'id' => 'hasCertification',
                                        'class' => 'md-check',
                                    ]) !!}
                                    <label for="hasCertification">
                                        <span class="inc"></span>
                                        <span class="check mark-caheck"></span>
                                        <span class="box mark-caheck"></span>
                                    </label> <span class="text-bold">@lang('english.YES') </span> 
                                </div>
                        </div>
                    </div>
            </div>

            
             <div @class(['dashboard-stat-v2 dashboard-stat container-fluid','display-none'])  id="afterHasCertificationChecked">

                <div class="margin-top-10">
                     <legend class="text-bold section-title">@lang('english.CERTIFICATION_AUTHORITY')</legend>
                </div>

                <div class="margin-top-10 row">
                    <div class="col-md-6 "  style="border-right: 2px solid rgb(192, 190, 190) ">
                            <fieldset>
                                        <legend class="text-bold">@lang('english.FIRST_AUTHORITY_INFO')</legend>

                                        <div class="form-group">
                                            <label class="col-md-4 control-label text-bold">{{ trans('english.ROLE') }}   :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::text('certificate_authority[p1][role]', Request::get('certificate_authority_role'), ['id' => 'contactPersonName', 'class' => 'form-control', 'placeholder' => 'e.g., Course Adjutant']) }}
                                              
                                                 <div id="certificate_authority.p1.role-error"></div> {{-- Placeholder for email errors --}}
                                            </div>
                                        </div>
                                       
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label text-bold">{{ trans('english.NAME') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::text('certificate_authority[p1][name]', Request::get('certificate_authority_name'), ['id' => 'contactPersonMobileNo', 'class' => 'form-control', 'placeholder' => 'e.g., Md Xxxxx']) }}
                                               <div id="certificate_authority.p1.name-error"></div> {{-- Placeholder for email errors --}}
                                            </div>
                                        </div>
                                         <div class="form-group">
                                                <label class="control-label col-md-4 text-bold"> @lang('english.SIGNATURE'): <span class="required"> *</span>  </label>
                                                <div class="col-md-8">
                                                    <div class="fileinput fileinput-new"
                                                        data-provides="fileinput">
                                                        <div class="fileinput-new thumbnail"style="width: 100px; height: 80px;">
                                                            <img src="{{ URL::to('/') }}/public/img/no-image.png" alt="">
                                                        </div>
                                                        <div class="fileinput-preview fileinput-exists thumbnail"
                                                            style="max-width: 100px; max-height: 80px;">
                                                        </div>
                                                        <div>
                                                            <span class="btn default btn-file">
                                                                <span class="fileinput-new"> Select Image </span>
                                                                <span class="fileinput-exists"> Change </span>
                                                                {{ Form::file('certificate_authority[p1][signature]', ['id' => 'sortpicture']) }}
                                                            </span>
                                                            <span
                                                                class="help-block text-danger">{{ $errors->first('signature') }}</span>
                                                            <a href="javascript:;"
                                                                class="btn red fileinput-exists"
                                                                data-dismiss="fileinput">
                                                                {{ trans('english.REMOVE') }} </a>
                                                        </div>
                                                    </div>

                                                    <div class="clearfix margin-top-10">
                                                        <span  class="label label-danger">{{ trans('english.NOTE') }}</span> {{ trans('english.IMAGE_DESCRIPTION') }}
                                                    </div>
                                                      <div id="certificate_authority.p1.signature-error"></div> {{-- Placeholder for email errors --}}
                                                </div>
                                         </div>
                            </fieldset>
                    </div>

                    <div class="col-md-6 ">

                            <fieldset>
                                        <legend class="text-bold">@lang('english.SECOND_AUTHORITY_INFO')</legend>

                                         <div class="form-group">
                                            <label
                                                class="col-md-4 control-label text-bold">{{ trans('english.ROLE') }}:<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::text('certificate_authority[p2][role]', Request::get('certificate_authority_role'), ['id' => 'contactPersonName', 'class' => 'form-control', 'placeholder' => 'e.g., Course OIC']) }}
                                                    <div id="certificate_authority.p2.role-error"></div> {{-- Placeholder for email errors --}}
                                            </div>
                                        </div>
                                       
                                        <div class="form-group">
                                            <label  class="col-md-4 control-label text-bold">{{ trans('english.NAME') }} :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::text('certificate_authority[p2][name]', Request::get('certificate_authority_name'), ['id' => 'contactPersonMobileNo', 'class' => 'form-control', 'placeholder' => 'e.g., Md Yyyyyyy']) }}
                                                  <div id="certificate_authority.p2.name-error"></div> {{-- Placeholder for email errors --}}
                                            </div>
                                        </div>
                                         <div class="form-group">
                                                <label class="control-label col-md-4 text-bold"> @lang('english.SIGNATURE'): <span class="required"> *</span>  </label>
                                                <div class="col-md-8">
                                                    <div class="fileinput fileinput-new"
                                                        data-provides="fileinput">
                                                        <div class="fileinput-new thumbnail"style="width: 100px; height: 80px;">
                                                            <img src="{{ URL::to('/') }}/public/img/no-image.png" alt="">
                                                        </div>
                                                        <div class="fileinput-preview fileinput-exists thumbnail"
                                                            style="max-width: 100px; max-height: 80px;">
                                                        </div>
                                                        <div>
                                                            <span class="btn default btn-file">
                                                                <span class="fileinput-new"> Select Image </span>
                                                                <span class="fileinput-exists"> Change </span>
                                                                {{ Form::file('certificate_authority[p2][signature]', ['id' => 'sortpicture']) }}
                                                            </span>
                                                            <span
                                                                class="help-block text-danger">{{ $errors->first('signature') }}</span>
                                                            <a href="javascript:;"
                                                                class="btn red fileinput-exists"
                                                                data-dismiss="fileinput">
                                                                {{ trans('english.REMOVE') }} </a>
                                                        </div>
                                                    </div>

                                                    <div class="clearfix margin-top-10">
                                                        <span  class="label label-danger">{{ trans('english.NOTE') }}</span> {{ trans('english.IMAGE_DESCRIPTION') }}
                                                    </div>

                                                     <div id="certificate_authority.p2.signature-error"></div> {{-- Placeholder for email errors --}}
                                                </div>
                                         </div>
                            </fieldset>
                    </div>
             
                </div>
      
            </div>

            <div class="row margin-top-15">
                <div class="form-group col-md-6">
                        <label class="col-md-4 control-label text-bold">{{ trans('english.HAS_PHASE') }}</label>
                        <div class="col-md-8">
                                <div class="md-checkbox has-success margin-top-10">
                                    {{-- <input type="hidden" name="has_phase" value=2> --}}
                                    {!! Form::checkbox('has_phase', 1,$previousData->has_phase ?? false, [
                                        'id' => 'hasPhase',
                                        'class' => 'md-check',
                                    ]) !!}
                                    <label for="hasPhase">
                                        <span class="inc"></span>
                                        <span class="check mark-caheck"></span>
                                        <span class="box mark-caheck"></span>
                                    </label><span class="text-bold">@lang('english.YES') </span> 

                                        <div id="has_phase-error"></div> {{-- Placeholder for errors --}}
                                </div>
                        </div>
                </div>
            </div>
        

             <div @class(['dashboard-stat-v2 dashboard-stat container-fluid',   'display-none'=>$trainingInfo->phases->isEmpty()])  id="afterHasPhaseChecked">

                <div class="form-group margin-top-10 ">
                            {{-- <label class="control-label col-md-3" for="siblingName">@lang('english.NAME') :</label> --}}
                                <div class="col-md-3 text-center col-md-offset-1">
                                <label class="control-label text-bold" for="phaseId">@lang('english.PHASE')</label>
                                
                            </div>
                            <div class="col-md-2 text-center">
                                        <label class="control-label  text-bold" for="noOfTraineeForPhase">@lang('english.NO_OF_TRAINEE')</label>
                            </div>
                        
                                <div class="col-md-2 text-center">
                                    <label class="control-label text-bold" for="phaseStartDate">@lang('english.START_DATE')</label>
                            </div>
                                <div class="col-md-2 text-center">
                                    <label class="control-label text-bold " for="phaseEndDate">@lang('english.END_DATE')</label>
                            </div>
                        
                </div>
                {{-- Phase Repeater Start --}}
                <div class="phaseRepeater margin-bottom-20">
                        <!--
                            The value given to the data-repeater-list attribute will be used as the
                            base of rewritten name attributes.  In this example, the first
                            data-repeater-item's name attribute would become sibling[0][sibling_name],
                            and the second data-repeater-item would become sibling[1][sibling_name]
                        -->
                    <div data-repeater-list="phase" >
                        @forelse ($trainingInfo->phases as $perPhase)
                            <div data-repeater-item>
                                <div class="form-group ">
                                    {{-- <label class="control-label col-md-3" for="siblingName">@lang('english.NAME') :</label> --}}
                                        <div class="col-md-3 col-md-offset-1">
                                        {!! Form::select('training_phase_id', $phaseList->prepend(trans('english.SELECT_PHASE_OPT'),'0'), $perPhase->pivot->training_phase_id, ['id' => 'training_phase_id', 'class' => 'form-control repeater-phase repeater-input-list', 'tabindex'=>'1']) !!}
                                            <div id="{{"phase.$loop->index.training_phase_id-error"}}" class="input-error"></div> {{-- Placeholder for errors --}}
                                    </div>
                                    <div class="col-md-2 ">
                                        {!! Form::text('number_of_trainee', $perPhase->pivot->number_of_trainee, ['id'=> 'number_of_trainee', 'class' => 'form-control repeater-input-list integer-only  ', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                        <div id="{{ "phase.$loop->index.number_of_trainee-error" }}"  class="input-error"></div> {{-- Placeholder for errors --}}
                                    </div>
                                    {{-- <label class="control-label col-md-2" for="relationId">@lang('label.RELATION') :</label> --}}
                                    
                                        <div class="col-md-2">
                                        {!! Form::text('start_date', $perPhase->pivot->start_date, ['id'=> 'start_date', 'class' => 'form-control d-picker repeater-input-list ', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                        <div id="{{"phase.$loop->index.start_date-error"}}" class="input-error"></div> {{-- Placeholder for errors --}}
                                    </div>
                                        <div class="col-md-2 ">
                                        {!! Form::text('end_date', $perPhase->pivot->end_date, ['id'=> 'end_date', 'class' => 'form-control d-picker repeater-input-list', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                        <div id="{{"phase.$loop->index.end_date-error"}}"  class="input-error"></div> {{-- Placeholder for errors --}}
                                    </div>
                                
                                    <div class="col-md-2">
                                            <button data-repeater-delete class = "btn btn-danger btn-circle " type="button" >
                                                <i class = "fas fa-trash"></i>
                                            </button>
                                    </div>   
                                </div>  

                            </div>
                        @empty
                            <div data-repeater-item>
                                <div class="form-group ">
                                    {{-- <label class="control-label col-md-3" for="siblingName">@lang('english.NAME') :</label> --}}
                                        <div class="col-md-3 col-md-offset-1">
                                        {!! Form::select('training_phase_id', $phaseList->prepend(trans('english.SELECT_PHASE_OPT'),'0'), null, ['id' => 'training_phase_id', 'class' => 'form-control repeater-phase repeater-input-list', 'tabindex'=>'1']) !!}
                                            <div id="phase.0.training_phase_id-error" class="input-error"></div> {{-- Placeholder for errors --}}
                                    </div>
                                    <div class="col-md-2 ">
                                        {!! Form::text('number_of_trainee', null, ['id'=> 'number_of_trainee', 'class' => 'form-control repeater-input-list integer-only ', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                        <div id="phase.0.number_of_trainee-error" class="input-error"></div> {{-- Placeholder for errors --}}
                                    </div>
                                    {{-- <label class="control-label col-md-2" for="relationId">@lang('label.RELATION') :</label> --}}
                                    
                                        <div class="col-md-2">
                                        {!! Form::text('start_date', null, ['id'=> 'start_date', 'class' => 'form-control d-picker repeater-input-list ', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                        <div id="phase.0.start_date-error" class="input-error"></div> {{-- Placeholder for errors --}}
                                    </div>
                                        <div class="col-md-2 ">
                                        {!! Form::text('end_date', null, ['id'=> 'end_date', 'class' => 'form-control d-picker repeater-input-list', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                        <div id="phase.0.end_date-error" class="input-error"></div> {{-- Placeholder for errors --}}
                                    </div>
                                
                                    <div class="col-md-2">
                                            <button data-repeater-delete class = "btn btn-danger btn-circle " type="button" >
                                                <i class = "fas fa-trash"></i>
                                            </button>
                                    </div>   
                                </div>      
                            </div>
                        @endforelse

                    </div>
                    <div class="row display-flex justify-content-end">
                        <div class="col-md-2">
                                <button class = "btn btn-primary btn-circle " type="button" data-repeater-create  >
                                <i class = "fas fa-plus"></i>
                            </button>                                   
                        </div>
                    </div>
                </div>
                {{-- Phase Repeater End --}}
            </div>

            <div class="row margin-top-15">
                <div class="form-group col-md-6">
                        <label class="col-md-4 control-label text-bold">{{ trans('english.HAS_SESSION') }}</label>
                        <div class="col-md-8">
                            <div class="md-checkbox has-success margin-top-10">
                                {{-- <input type="hidden" name="has_session" value=2> --}}
                                {!! Form::checkbox('has_session', 1, $previousData->has_session ?? false, [  'id' => 'hasSession',  'class' => 'md-check',      ]) !!}
                                <label for="hasSession">
                                    <span class="inc"></span>
                                    <span class="check mark-caheck"></span>
                                    <span class="box mark-caheck"></span>
                                </label> <span class="text-bold">@lang('english.YES') </span> 
                            </div>
                        </div>
                </div>
            </div>


            {{-- Adding Session Section --}}
            <div @class([' dashboard-stat-v2 dashboard-stat container-fluid margin-bottom-20','display-none'=>$trainingInfo->sessions->isEmpty()])id="afterHasSessionChecked">

                    
                    <div class="form-group margin-top-10">
                                        
                        <div class="col-md-3 text-right">  <label class="control-label text-bold" for="phaseId">@lang('english.SESSION')</label></div>
                        <div class="col-md-3 text-right"><label class="control-label text-bold" for="noOfTraineeForPhase">@lang('english.START_DATE')</label> </div>
                        <div class="col-md-3 text-right"> <label class="control-label text-bold" for="phaseStartDate">@lang('english.END_DATE')</label></div>
                    </div>

                    <div class="sessionRepeater margin-bottom-20">
                            <!--
                                The value given to the data-repeater-list attribute will be used as the
                                base of rewritten name attributes.  In this example, the first
                                data-repeater-item's name attribute would become sibling[0][sibling_name],
                                and the second data-repeater-item would become sibling[1][sibling_name]
                            -->
                        <div data-repeater-list="session">

                            @forelse ($trainingInfo->sessions as $perSession )

                            <div data-repeater-item>
                                        <div class="form-group ">
                                                <div class="col-md-3 col-md-offset-1">
                                                {!! Form::select('training_session_id',$sessionList->prepend(trans('english.SELECT_SESSION_OPT'),'0'), $perSession->pivot->training_session_id, ['id' => 'training_session_id', 'class' => 'form-control repeater-session repeater-input-list', 'tabindex'=>'1']) !!}
                                                    <div id="{{ "session.$loop->index.training_session_id-error" }}" class="input-error"></div> {{-- Placeholder for errors --}}
                                            </div>
                                        <div class="col-md-3">
                                                {!! Form::text('start_date', $perSession->pivot->start_date, ['id'=> 'start_date', 'class' => 'form-control d-picker repeater-input-list', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                                <div id="{{ "session.$loop->index.start_date-error" }}" class="input-error"></div> {{-- Placeholder for errors --}}
                                            </div>
                                                <div class="col-md-3 ">
                                                {!! Form::text('end_date', $perSession->pivot->end_date, ['id'=> 'end_date', 'class' => 'form-control d-picker repeater-input-list', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                                <div id="{{ "session.$loop->index.end_date-error" }}" class="input-error"></div> {{-- Placeholder for errors --}}
                                            </div>
                                            
                                            <div class="col-md-2">
                                                    <button data-repeater-delete class = "btn btn-danger btn-circle " type="button">
                                                        <i class = "fas fa-trash"></i>
                                                    </button>
                                                
                                            </div>
                                        </div>
                                    </div> 
                                
                            @empty
                                    <div data-repeater-item>
                                        <div class="form-group ">
                                                <div class="col-md-3 col-md-offset-1">
                                                {!! Form::select('training_session_id', $sessionList->prepend(trans('english.SELECT_SESSION_OPT'),'0'), null, ['id' => 'training_session_id', 'class' => 'form-control repeater-session repeater-input-list', 'tabindex'=>'1']) !!}
                                                    <div id="session.0.training_session_id-error" class="input-error"></div> {{-- Placeholder for errors --}}
                                            </div>
                                        <div class="col-md-3">
                                                {!! Form::text('start_date', null, ['id'=> 'start_date', 'class' => 'form-control d-picker repeater-input-list', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                                <div id="session.0.start_date-error" class="input-error"></div> {{-- Placeholder for errors --}}
                                            </div>
                                                <div class="col-md-3 ">
                                                {!! Form::text('end_date', null, ['id'=> 'end_date', 'class' => 'form-control d-picker repeater-input-list', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                                <div id="session.0.end_date-error" class="input-error"></div> {{-- Placeholder for errors --}}
                                            </div>
                                            
                                            <div class="col-md-2">
                                                    <button data-repeater-delete class = "btn btn-danger btn-circle " type="button" >
                                                        <i class = "fas fa-trash"></i>
                                                    </button>
                                                
                                            </div>
                                        </div>
                                    </div>                                  
                            @endforelse

                            
                        

                        </div>
                        <div class="row display-flex justify-content-end">
                            <div class="col-md-2">
                                    <button class = "btn btn-primary btn-circle " type="button" data-repeater-create  >
                                    <i class = "fas fa-plus"></i> 
                                </button>                                   
                            </div>
                        </div>
                    </div>
                    {{-- <label class="col-md-4 control-label text-bold">{{ trans('english.TOTAL_NUMBER_OF_SESSION') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-8">
                        {{ Form::text('total_session', Request::get('total_session'), ['id' => 'total_session', 'class' => 'form-control', 'placeholder' => '']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('total_session') }}</span>
                </div> --}}
            </div>
            {{-- End Session Section --}}


         </div>
        
        {{-- Trainee Preferences Start --}}
        <div class="container-fluid" >
            <div class="panel panel-default">
                    <div class="">
                    <h1 class="panel-title">
                        <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">
                                @lang('english.TRAINEE_SELECTION_PREFERENCES')
                        </a>
                    </h1>
                    </div>
                    @php
                        $jsonData =json_encode($trainingPreferencesData);
                        $hasPrevData= collect(json_decode($jsonData,true))->flatten()->filter()->isNotEmpty();
                    @endphp
                    <div id="collapseTwo" @class(['panel-collapse collapse container-fluid','in'=>$hasPrevData])>
                        <div class="panel-body">
                            {{-- Checkbox section --}}
                            <div class="row">
                                {{-- member category --}}
                                <div class=" col-sm-6 col-md-4">
                                    <div class="section-block">        
                                      <label class="control-label section-title">{{ trans('english.MEMBER_CATEGORY') }}</label>
                                       <div class="md-checkbox has-success margin-top-10">
                                            {!! Form::checkbox('member_category[vdp]', 1, $trainingPreferencesData?->member_category?->vdp =='1' ?? false, [  'id' => 'member_category_vdp',   'class' => 'md-check',  ]) !!}
                                            <label for="member_category_vdp">
                                                <span class="inc "></span>
                                                <span class="check mark-caheck green"></span>
                                                <span class="box mark-caheck"></span>
                                            </label> <span class="text-bold">@lang('english.VDP') </span> 
                                        </div>
                                         <div class="md-checkbox has-success margin-top-10">
                                            {!! Form::checkbox('member_category[tdp]', 1, $trainingPreferencesData?->member_category?->tdp=='1' ?? false, [  'id' => 'member_category_tdp',   'class' => 'md-check',  ]) !!}
                                            <label for="member_category_tdp">
                                                <span class="inc "></span>
                                                <span class="check mark-caheck green"></span>
                                                <span class="box mark-caheck"></span>
                                            </label> <span class="text-bold">@lang('english.TDP') </span> 
                                        </div>

                                            <div class="md-checkbox has-success margin-top-10">
                                            {!! Form::checkbox('member_category[ansar]', 1, $trainingPreferencesData?->member_category?->ansar=='1' ?? false, [  'id' => 'member_category_ansar',   'class' => 'md-check',  ]) !!}
                                            <label for="member_category_ansar">
                                                <span class="inc "></span>
                                                <span class="check mark-caheck green"></span>
                                                <span class="box mark-caheck"></span>
                                            </label> <span class="text-bold">@lang('english.ANSAR') </span> 
                                        </div>
                                    </div>
                                </div>
                                {{-- Member Type --}}
                                <div class=" col-sm-6 col-md-4">
                                      <div class="section-block">
                                         <label class="control-label section-title">{{ trans('english.MEMBER_TYPE') }} </label>

                                         <div class="md-checkbox has-success margin-top-10">
                                            {!! Form::checkbox('member_type[trained]', 1, $trainingPreferencesData?->member_type?->trained =='1' ?? false, [  'id' => 'memberTrained',   'class' => 'md-check',  ]) !!}
                                            <label for="memberTrained">
                                                <span class="inc "></span>
                                                <span class="check mark-caheck green"></span>
                                                <span class="box mark-caheck"></span>
                                            </label> <span class="text-bold">@lang('english.TRAINED_MEMBER') </span> 
                                         </div>

                                        <div class="md-checkbox has-success margin-top-10">
                                            {!! Form::checkbox('member_type[untrained]',1, $trainingPreferencesData?->member_type?->untrained =='1' ?? false, [  'id' => 'memberUntrained',   'class' => 'md-check',  ]) !!}
                                            <label for="memberUntrained">
                                                <span class="inc "></span>
                                                <span class="check mark-caheck green"></span>
                                                <span class="box mark-caheck"></span>
                                            </label> <span class="text-bold">@lang('english.UNTRAINED_MEMBER') </span> 
                                        </div>

                                      </div>

                                </div>
                                {{-- Gender --}}
                                <div class=" col-sm-12 col-md-4">
                                    <div class="section-block">
                                            <label class="control-label section-title">{{ trans('english.GENDER') }}</label>

                                            <div class="md-checkbox has-success margin-top-10">
                                                {!! Form::checkbox('gender[male]', 1, $trainingPreferencesData?->gender?->male=='1' ?? false, [  'id' => 'male',   'class' => 'md-check',  ]) !!}
                                                <label for="male">
                                                    <span class="inc "></span>
                                                    <span class="check mark-caheck green"></span>
                                                    <span class="box mark-caheck"></span>
                                                </label> <span class="text-bold">@lang('english.MALE') </span> 
                                            </div>

                                            <div class="md-checkbox has-success margin-top-10">
                                                {!! Form::checkbox('gender[female]', 1, $trainingPreferencesData?->gender?->female == '1' ?? false, [  'id' => 'female',   'class' => 'md-check',  ]) !!}
                                                <label for="female">
                                                    <span class="inc "></span>
                                                    <span class="check mark-caheck green"></span>
                                                    <span class="box mark-caheck"></span>
                                                </label> <span class="text-bold">@lang('english.FEMALE') </span> 
                                            </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                    <div class="col-md-6">
                                            {{-- Age Range --}}
                                            <div class="section-block">
                                                <label class="section-title">{{ trans('english.AGE_RANGE') }} </label>
                                                <div class="row">
                                                        <div class="col-sm-6 text-center">
                                                            <label class="text-bold">{{ trans('english.MIN_AGE') }}</label>
                                                            {{ Form::text('age[min_age]', $trainingPreferencesData?->age->min_age ?? null, ['id' => 'min_age', 'class' => 'form-control integer-only', 'placeholder' => 'e.g., 18']) }}
                                                                <div id="min_age-error"></div> {{-- Placeholder for email errors --}}   
                                                        </div>
                                                        <div class="col-sm-6 text-center">
                                                            <label class="text-bold">{{ trans('english.MAX_AGE') }}</label>
                                                            {{ Form::text('age[max_age]',$trainingPreferencesData?->age->max_age ?? null, ['id' => 'max_age', 'class' => 'form-control integer-only', 'placeholder' => 'e.g., 35']) }}
                                                            <div id="max_age-error"></div> {{-- Placeholder for email errors --}}
                                                        </div>             
                                                </div>   
                                            </div> 
                                    </div>
                                    <div class="col-md-6">
                                          {{-- Educational Qualification --}}
                                            <div class="section-block">
                                                    <label class="section-title">{{ trans('english.EDUCATIONAL_QUALIFICATIONS') }}</label>
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                                <div class="text-center">
                                                                    <label class="text-bold" for="minEducationId">{{ trans('english.MIN_EDUCATION') }}</label>
                                                                    {{ Form::select('education[min_education_id]', $educationLevelList->prepend(trans('english.SELECT_EDUCATION_QUALIFICATION'),'0'), $trainingPreferencesData?->education->min_education_id ?? null, ['class' => 'form-control dopdownselect', 'id' => 'minEducationId']) }}             
                                                                    <div id="min_education_id-error"></div> {{-- Placeholder for email errors --}}
                                                                </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="text-center">
                                                                <label class="text-bold" for="maxEducationId">{{ trans('english.MAX_EDUCATION') }}</label>
                                                                {{ Form::select('education[max_education_id]', $educationLevelList->prepend(trans('english.SELECT_EDUCATION_QUALIFICATION'),'0'), $trainingPreferencesData?->education->max_education_id?? null, ['class' => 'form-control dopdownselect', 'id' => 'maxEducationId']) }}        
                                                                <div id="max_education_id-error"></div> {{-- Placeholder for email errors --}}
                                                            </div>

                                                        </div>
                                                    </div>
                                            </div>   
                                    </div>


                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                     
                                    {{-- Height --}}
                                    <div class="section-block">

                                        <label class="control-label section-title">{{ trans('english.HEIGHT') }}</label>
                                            <div class="row">
                                                <div class="col-sm-6 col-md-6 text-center">

                                                    <label class="control-label text-bold ">{{ trans('english.MALE') }}</label>
                                                    <div class="row">
                                                        <div class="col-xs-6">
                                                            <div class="">
                                                                <label class="text-center text-bold">{{ trans('english.FEET') }}</label>
                                                                <div class="input-group">
                                                                    {{ Form::text('height[male][feet]', $trainingPreferencesData?->height->male->feet ?? null, ['id' => 'feet_male', 'class' => 'form-control integer-only', 'placeholder' => 'ft']) }}
                                                                    <span class="input-group-addon addon-min">ft</span>                                   
                                                                </div>
                                                                    <div id="feet_male-error"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xs-6">
                                                            <div>
                                                                    <label class="text-center text-bold">{{ trans('english.INCH') }}</label>
                                                                    <div class="input-group">
                                                                        {{ Form::text('height[male][inch]', $trainingPreferencesData?->height->male->inch ?? null, ['id' => 'inch_male', 'class' => 'form-control integer-only', 'placeholder' => 'in']) }}
                                                                        <span class="input-group-addon addon-min">in</span>                        
                                                                    </div>
                                                                    <div id="inch_male-error"></div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-sm-6  col-md-6 text-center">
                                                    <label class="control-label text-bold ">{{ trans('english.FEMALE') }}</label>
                                                    <div class="row">
                                                        <div class="col-xs-6">
                                                            <div class="">
                                                                <label class="text-center text-bold">{{ trans('english.FEET') }}</label>
                                                                <div class="input-group">
                                                                        {{ Form::text('height[female][feet]', $trainingPreferencesData?->height->female->feet ??null, ['id' => 'feet_female', 'class' => 'form-control integer-only', 'placeholder' => 'ft']) }}
                                                                        <span class="input-group-addon addon-min">ft</span>     
                                                                </div>
                                                                <div id="feet_female-error"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xs-6">
                                                            <div>
                                                                    <label class="text-center text-bold">{{ trans('english.INCH') }}</label>
                                                                    <div class="input-group">
                                                                        {{ Form::text('height[female][inch]', $trainingPreferencesData?->height->female->inch ?? null , ['id' => 'inch_female', 'class' => 'form-control integer-only', 'placeholder' => 'in']) }}
                                                                            <span class="input-group-addon addon-min">in</span>        
                                                                    </div>
                                                                    <div id="inch_female-error"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                </div>               
                                            </div>
                                    </div>

                                </div>
                                <div class="col-md-6">
                                     {{-- Weight --}}
                                    <div class="section-block">
                                        <label class="control-label section-title">{{ trans('english.WEIGHT') }} </label>
                                            <div class="row margin-top-20">
                                                <div class="col-sm-6 col-md-6">
                                                        <div class="text-center">
                                                            <label class="text-bold">{{ trans('english.KG')}} (@lang('english.MALE'))</label>
                                                            <div class="input-group">
                                                                {{ Form::text('weight[male]',$trainingPreferencesData?->weight->male ?? null, ['id' => 'weight_male', 'class' => 'form-control integer-only', 'placeholder' => 'e.g., 65']) }}
                                                                <span class="input-group-addon addon-min">@lang('english.KG')</span>                                                                       
                                                            </div>
                                                            <div id="weight_male-error"></div> {{-- Placeholder for email errors --}}  
                                                        </div>
                                                </div>
                                                <div class="col-sm-6 col-md-6">
                                                    <div class="text-center">
                                                        <label class="text-bold ">@lang('english.KG') (@lang('english.FEMALE'))</label>
                                                        <div class="input-group">
                                                            {{ Form::text('weight[female]', $trainingPreferencesData?->weight->female ?? null , ['id' => 'weight_female', 'class' => 'form-control integer-only', 'placeholder' => 'e.g., 55']) }}
                                                            <span class="input-group-addon addon-min">@lang('english.KG')</span>   
                                                        </div>
                                                        <div id="weight_female-error"></div> {{-- Placeholder for email errors --}}
                                                    </div>

                                                </div>
                                            </div>
                                        
                                    </div>

                                </div>
                            </div>
                       
                          
                         

                        </div>
                    </div>
                </div>
        </div>
        {{-- Trainee Preferences End --}}
                    
        <div class = "form-actions">
            <div class=" text-center margin-bottom-20" >
                <button class = "button-submit btn btn-circle green" type="button">
                    <i class = "fas fa-check"></i> @lang('english.SUBMIT')
                </button>

                
                <a href = "{{ URL::to('#') }}" class = "btn btn-circle btn-outline grey-salsa">  <i class="fas fa-ban"></i> @lang('english.CANCEL')</a>
            </div>
    </div> 
</div>

<script type="text/javascript">

     $(function(){
        
        $('#invitationSwitch input').on('change', function() {
            var isChecked = $(this).is(':checked');
            var buttonText = $(this).parent().text().trim();


            if (isChecked) {
            // Remove active class from other button and add to current
            $('#invitationSwitch label').removeClass('active btn-primary').addClass('btn-default');
            $(this).parent().addClass('active btn-primary').removeClass('btn-default');

            // Perform actions based on the state (e.g., console log)
            if (buttonText === 'Active') {
                console.log('Switch is ON');
                // Add your ON-state specific logic here
            } else {
                console.log('Switch is OFF');
                // Add your OFF-state specific logic here
            }
            }
        });

        $('#enrollmentSwitch input').on('change', function() {
            var isChecked = $(this).is(':checked');
            var buttonText = $(this).parent().text().trim();


            if (isChecked) {
            // Remove active class from other button and add to current
            $('#enrollmentSwitch label').removeClass('active btn-primary').addClass('btn-default');
            $(this).parent().addClass('active btn-primary').removeClass('btn-default');

            // Perform actions based on the state (e.g., console log)
            if (buttonText === 'Active') {
                console.log('Switch is ON');
                // Add your ON-state specific logic here
            } else {
                console.log('Switch is OFF');
                // Add your OFF-state specific logic here
            }
            }
        });


         $("#hasCertification").on('click',function(){
            if($(this).is(":checked")){
               $("#afterHasCertificationChecked").removeClass('display-none');
                
            }else{
               $("#afterHasCertificationChecked").addClass('display-none');
            }
        });

        $("#hasPhase").on('click',function(){
            if($(this).is(":checked")){
               $("#afterHasPhaseChecked").removeClass('display-none');
                
            }else{
               $("#afterHasPhaseChecked").addClass('display-none');
            }
        });
        
        $("#hasSession").on('click',function(){
            if($(this).is(":checked")){
               $("#afterHasSessionChecked").removeClass('display-none');
                
            }else{
               $("#afterHasSessionChecked").addClass('display-none');
            }
        });

        $('.phaseRepeater').repeater({

            show: function () {
                $(this).slideDown();

                var newInput = $(this).find('.repeater-input-list').each(function(){
                     let input = $(this).attr("name");
                      let newString = input.replaceAll("[", ".").replaceAll("]", "") +"-error";
                        $(this).next(".input-error").attr('id',newString);
              
               });

                $("select.repeater-phase").last().val($("select.repeater-phase option:first").val()); 
               
                  $(".d-picker").flatpickr({
                    dateFormat: 'Y-m-d',
                });

            },

         
            hide: function (deleteElement) {
                    $(this).slideUp(deleteElement);
                
            },

            isFirstItemUndeletable: true
        });
        $('.sessionRepeater').repeater({

            show: function () {
                $(this).slideDown();

                var newInput = $(this).find('.repeater-input-list').each(function(){
                     let input = $(this).attr("name");
                      let newString = input.replaceAll("[", ".").replaceAll("]", "") +"-error";
                        $(this).next(".input-error").attr('id',newString);
              
               });

                 $("select.repeater-session").last().val($("select.repeater-session option:first").val()); 
               
                  $(".d-picker").flatpickr({
                    dateFormat: 'Y-m-d',
                });

            },

         
            hide: function (deleteElement) {
                    $(this).slideUp(deleteElement);
            },

            isFirstItemUndeletable: true
        });

        $(".d-picker").flatpickr({
            dateFormat: 'Y-m-d',
        });
       })

</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>