@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">

        <!-- BEGIN PORTLET-->
        @include('includes.flash')
        <!-- END PORTLET-->
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-badge"></i>{{ __('english.TRAINEE_ENROLLMENT') }}
                        </div>
                    </div>
                    <div class="portlet-body">         
                            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
                        <div class="row container">
                                <div class="form-group col-md-4">
                                    <label class="control-label col-md-6" for="trainingYearId">@lang('english.TRAINING_YEAR') :</label>
                                    <div class="col-md-6 ">
                                        <div class="control-label pull-left"> <strong> {{$activeTrainingYear->title}} </strong>
                                            {!! Form::hidden('training_year_id', $activeTrainingYear->id,['id'=>'trainingYearId']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-md-4">
                                        <label class="col-md-4 control-label">{{ __('english.TRAINING') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{-- @dump(Request::get('training_id')) --}}
                                            {{ Form::select('training_id', $annualTrainingList->prepend(trans('english.SELECT_TRAINING_OPT'),'0'), Request::get('training_id'), ['class' => 'form-control dopdownselect', 'id' => 'trainingId']) }}             
                                            <div id="training_id-error"></div> {{-- Placeholder for email errors --}}
                                        </div>
                                </div>

                                @if (request()->generate == 'true' && sizeOf($phaseList) > 1)

                                     <div class="form-group col-md-4">
                                        <label class="col-md-4 control-label">{{ __('english.PHASE') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{-- @dump(Request::get('training_id')) --}}
                                            {{ Form::select('phase_id', $phaseList, Request::get('phase_id'), ['class' => 'form-control dopdownselect', 'id' => 'phaseId']) }}             
                                            <div id="phase_id-error"></div> {{-- Placeholder for email errors --}}
                                        </div>
                                    </div>

                                @else
                                   <div class="form-group col-md-4">

                                        <div id="showPhases" class="display-none">

                                             <label class="col-md-4 control-label">{{ __('english.PHASE') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8" id="showDropDownList">
                                               
                                            <div id="training_id-error"></div> {{-- Placeholder for email errors --}}
                                        </div>


                                        </div>

                                   </div>
                                    
                                @endif

                             
                        </div>
                       
        
                          {{-- Form Content Area Start --}}
                        <div class="row container-fluid margin-top-20">

                            @if (request()->generate == 'true')
                                <div id='showContent'>
                                    {{-- Filter Area start --}}
                                    <div class="row">
                                    
                                        {{-- District Dropdown --}}
                                        <div class="col-md-4">
                                            <div class="form-group row">
                                                <label class="control-label col-md-4" for="districtId">
                                                    @lang('english.DISTRICT') :
                                                </label>
                                                @php
                                                    $districtId='';
                                                    $disabled='';

                                                    if (!empty($authAddress->district)) {
                                                        $districtId= $authAddress->district->id;
                                                    } else if (!empty($authAddress->upazila)) {
                                                        $districtId= $authAddress->upazila->district->id;
                                                    }

                                                    if(Arr::exists($districtList,$districtId )){
                                                        $disabled ='disabled';
                                                    }
                                                @endphp
                                
                                                <div class="col-md-8">
                                                    {!! Form::select('district_id',['' => __('english.SELECT_DISTRICT')] + $districtList,$districtId ?? Request::get('district_id'), [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'districtId',
                                                            $disabled
                                                        ]) 
                                                    !!}
                                                </div>
                                            </div>
                                        </div>
                                        {{-- upazila dropdown --}}
                                        <div class="col-md-4">
                                            <div class="form-group row">
                                                <label class="control-label col-md-4" for="upazilaId">
                                                    @lang('english.UPAZILA') :
                                                </label>
                                                 @php
                                                    $upazilaId='';
                                                    $disabled='';

                                                    if (!empty($authAddress->upazila)) {
                                                        $upazilaId= $authAddress->upazila->id;
                                                    }

                                                    if(Arr::exists($upazilaList,$upazilaId )){
                                                        $disabled ='disabled';
                                                    }
                                                @endphp
                                                <div class="col-md-8" id="showUpazila">
                                                    {!! Form::select('upazila_id',   ['' => __('english.SELECT_UPAZILA')] + $upazilaList,$upazilaId ?? Request::get('upazila_id'), [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'upazilaId',
                                                            $disabled
                                                        ]) 
                                                    !!}
                                                </div>
                                            </div>
                                        </div>
                                        
                                        {{-- Union dropdown --}}
                                        <div class="col-md-4">
                                            <div class="form-group row">
                                                <label class="control-label col-md-4" for="unionId">
                                                    @lang('english.UNION') :
                                                </label>
                                                <div class="col-md-8" id="showUnion">
                                                    {!! Form::select('union_id',  ['' => __('english.SELECT_UNION_OPT')] + $unionList, Request::get('union_id'), [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'unionId'
                                                        ]) 
                                                    !!}
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                             {{-- ID / Name / Mobile Search --}}
                                        <div class="col-md-4">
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
                                        <div class="col-md-4">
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
                                      
                                        {{-- Filter Button --}}
                                        <div class="col-md-2">
                                            <div class="form">
                                                <button class="btn btn-md green-seagreen btn-outline filter-submit margin-bottom-20">
                                                    <i class="fa fa-search"></i> {{ __('english.FILTER') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- End Filter Area --}}

                                    @if(!empty($totalTraineeQuota))
                                        <div class="row container-fluid">
                                            <div>
                                                <h5 class="text-bold m-2">@lang('english.TOTAL_TRAINEE_QUOTA') : {{ $totalTraineeQuota }}</h5>
                                            </div>
                                        </div>

                                    {{-- Member List start --}}    
                                        <div>
                                                <!-- Table -->
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th class="vcenter">
                                                                    <div class="md-checkbox has-success">
                                                                    
                                                                        {!! Form::checkbox('check_all',1,false, ['id' => 'checkAll', 'class'=> 'md-check']) !!}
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
                                                                @php
                                                                    $page = Request::get('page', 1);
                                                                    $sl = ($page - 1) * Session::get('paginatorCount', 10);
                                                                @endphp
                                                                @foreach ($targetArr as $target)
                                                                 @php
                                                                    $checked='';
                                                                    $disable='';
                                                                    $class = 'trainee-check';
                                                                     if(!empty($previousEnrollmentData[$target->id])){
                                                                        $checked='checked';
                                                                     }
                                                                     if ($otherTrainingEnrollmentHistory->has($target->id)){
                                                                        $disable = 'disabled';
                                                                        $class='' ;
                                                                     }
                                                                 @endphp

                                                                 {{-- @dump($disable) --}}
                                                  
                                                                    <tr>
                                                                        <td class="vcenter">
                                                                                <div class="md-checkbox has-success" >
                                                                                    {!! Form::checkbox('trainee_id[]'.'',$target->id, null, ['id' => $target->id, 'class'=> "md-check {$class}",$checked,$disable]) !!}
                                                                                    <label for="{!! $target->id !!}">
                                                                                        <span class="inc"></span>
                                                                                        <span class="check mark-caheck"></span>
                                                                                        <span class="box mark-caheck"></span>
                                                                                    </label>
                                                                                </div>

                                                                                {{ Form::hidden('previous_selected_id[]', $previousEnrollmentData[$target->id]['member_id'] ??'') }}
                                                                        </td>
                                                                        <td class="vcenter">{{ $target->id }}</td>
                                                                        <td class="vcenter">{{ $target->memberNidInfo->name ?? ' ' }}</td>
                                                                        <td class="vcenter text-center">{{ $target->mobile_no }}</td>
                                                                        <td class="vcenter text-center">{{ $target->memberNidInfo->nid_no ?? ' ' }}</td>
                                                                        <td class="vcenter text-center">{{ $target->memberNidInfo->date_of_birth ?? ' ' }}</td>
                                                                        <td class="vcenter text-center">{{ Carbon\Carbon::parse($target->memberNidInfo->date_of_birth)->age ?? '' }}</td>
                                                                        <td class="vcenter text-center">{{ $target->memberPersonalInfo->height ?? 'N/A'}}</td>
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
                                                                        <td class="vcenter text-center">{{ isset($previousEnrollmentData[$target->id]['training_id']) ?  $annualTrainingList[$previousEnrollmentData[$target->id]['training_id']] : ($otherTrainingEnrollmentHistory->has($target->id) ? $otherTrainingEnrollmentHistory[$target->id] :  '')}}</td>
                                                        
                                                                    </tr>
                                                                @endforeach
                                                            @else
                                                                <tr>
                                                                    <td colspan="9" class="text-center">@lang('english.NO_DATA_FOUND')</td>
                                                                </tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                       <div class="form-actions">
                                                        <div class="row margin-bottom-20">
                                                            @php
                                                                $isSuperAdmin = Auth::user()->user_group_id == '1';
                                                               
                                                            @endphp
                                                            <div @class([
                                                                      'col-md-5',
                                                                      'col-md-offset-4'=> $isSuperAdmin,
                                                                      'col-md-offset-5'=> !$isSuperAdmin
                                                                      ])>
                                                             
                                                                @can('super-admin')

                                                                   <button class="btn btn-circle green button-submit " type="button" id="buttonSaveAsDraft" >
                                                                        <i class="fa fa-check"></i> @lang('english.SAVE_AS_DRAFT')
                                                                    </button>
                                
                                                                  <button class="btn btn-circle green button-submit " type="button" id="buttonSubmit" >
                                                                    <i class="fa fa-check"></i> @lang('english.SUBMIT')
                                                                  </button>
                                                                   <a href="{{ URL::to('/') }}" class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>                                                                   
                                                                @endcan

                                                                @php
                                                                    $forwarded = $previousEnrollmentData->where('status','2')->where('updated_by',Auth::id())->first();
                                                                @endphp

                                                              
                                                                @can('uavdo')

                                                                    @if (empty($forwarded))
                                                                        
                                                                        <button class="btn btn-circle green button-submit " type="button" id="buttonSaveAsDraft" >
                                                                            <i class="fa fa-check"></i> @lang('english.SAVE_AS_DRAFT')
                                                                        </button>
                                                                        
                                                                        <button class="btn btn-circle green-seagreen button-submit"  type="button" id="buttonFwdToDca" disabled>
                                                                            <i class="fa fa-check"></i> @lang('english.FORWARD_TO_DCA')
                                                                        </button>
                                                                        <a href="{{ URL::to('/') }}" class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>                                                                 
                                                                    
                                                                    @else

                                                                       <span class="label label-danger">@lang('english.FORWARDED_TO_DCA') ( {{$forwarded->updated_at->diffForHumans()  }} )</span>
                                                                    
                                                                    
                                                                    @endif


                                                                 @endcan
                                                              
                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                {!! Form::close() !!} 

                                                @include('layouts.paginator')
                                        </div>
                                      @else
                                        <div class=" row text-center">
                                            <span class="label label-danger">@lang('english.NO_QUOTAS_FOUND')</span>
                                        </div>
                                      @endif
                                    {{-- Member List End --}}


                                </div>

                            @endif
                                            
                        </div> 
                                
                    </div>
                    {{-- Form Content Area End --}}
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->
    <!-- if submit wt chack End -->
<script type="text/javascript">
    $(document).ready(function () {
         
        // //
        // // Pipelining function for DataTables. To be used to the `ajax` option of DataTables
        // //
        // $.fn.dataTable.pipeline = function ( opts ) {
        //     // Configuration options
        //     var conf = $.extend( {
        //         pages: 10,     // number of pages to cache
        //         url: '',      // script url
        //         data: null,   // function or object with parameters to send to the server
        //                     // matching how `ajax.data` works in DataTables
        //         method: 'GET' // Ajax HTTP method
        //     }, opts );
        
        //     // Private variables for storing the cache
        //     var cacheLower = -1;
        //     var cacheUpper = null;
        //     var cacheLastRequest = null;
        //     var cacheLastJson = null;
        
        //     return function ( request, drawCallback, settings ) {
        //         var ajax          = false;
        //         var requestStart  = request.start;
        //         var drawStart     = request.start;
        //         var requestLength = request.length;
        //         var requestEnd    = requestStart + requestLength;
                
        //         if ( settings.clearCache ) {
        //             // API requested that the cache be cleared
        //             ajax = true;
        //             settings.clearCache = false;
        //         }
        //         else if ( cacheLower < 0 || requestStart < cacheLower || requestEnd > cacheUpper ) {
        //             // outside cached data - need to make a request
        //             ajax = true;
        //         }
        //         else if ( JSON.stringify( request.order )   !== JSON.stringify( cacheLastRequest.order ) ||
        //                 JSON.stringify( request.columns ) !== JSON.stringify( cacheLastRequest.columns ) ||
        //                 JSON.stringify( request.search )  !== JSON.stringify( cacheLastRequest.search )
        //         ) {
        //             // properties changed (ordering, columns, searching)
        //             ajax = true;
        //         }
                
        //         // Store the request for checking next time around
        //         cacheLastRequest = $.extend( true, {}, request );
        
        //         if ( ajax ) {
        //             // Need data from the server
        //             if ( requestStart < cacheLower ) {
        //                 requestStart = requestStart - (requestLength*(conf.pages-1));
        
        //                 if ( requestStart < 0 ) {
        //                     requestStart = 0;
        //                 }
        //             }
                    
        //             cacheLower = requestStart;
        //             cacheUpper = requestStart + (requestLength * conf.pages);
        
        //             request.start = requestStart;
        //             request.length = requestLength*conf.pages;
        
        //             // Provide the same `data` options as DataTables.
        //             if ( $.isFunction ( conf.data ) ) {
        //                 // As a function it is executed with the data object as an arg
        //                 // for manipulation. If an object is returned, it is used as the
        //                 // data object to submit
        //                 var d = conf.data( request );
        //                 if ( d ) {
        //                     $.extend( request, d );
        //                 }
        //             }
        //             else if ( $.isPlainObject( conf.data ) ) {
        //                 // As an object, the data given extends the default
        //                 $.extend( request, conf.data );
        //             }
        
        //             settings.jqXHR = $.ajax( {
        //                 "type":     conf.method,
        //                 "url":      conf.url,
        //                 "data":     request,
        //                 "dataType": "json",
        //                 "cache":    false,
        //                 "success":  function ( json ) {
        //                     cacheLastJson = $.extend(true, {}, json);
        
        //                     if ( cacheLower != drawStart ) {
        //                         json.data.splice( 0, drawStart-cacheLower );
        //                     }
        //                     json.data.splice( requestLength, json.data.length );
                            
        //                     drawCallback( json );
        //                 }
        //             } );
        //         }
        //         else {
        //             json = $.extend( true, {}, cacheLastJson );
        //             json.draw = request.draw; // Update the echo for each response
        //             json.data.splice( 0, requestStart-cacheLower );
        //             json.data.splice( requestLength, json.data.length );
        
        //             drawCallback(json);
        //         }
        //     }
        // };
        
        // // Register an API method that will empty the pipelined data, forcing an Ajax
        // // fetch on the next draw (i.e. `table.clearPipeline().draw()`)
        // $.fn.dataTable.Api.register( 'clearPipeline()', function () {
        //     return this.iterator( 'table', function ( settings ) {
        //         settings.clearCache = true;
        //     } );
        // } ); 

          let totalQuota = {{ Js::from($totalTraineeQuota) }}
          let checkedTotal = $('.trainee-check:checked').length;

          let remainQuota = totalQuota - checkedTotal;

          if(remainQuota <= 0 ){
                $('.trainee-check:not(:checked)').prop('disabled',true);
                $('#checkAll').prop('disabled', true);
          }
          
            if( totalQuota ==  checkedTotal )  {
                 $("#buttonFwdToDca").prop('disabled',false);
                 $('.trainee-check:not(:checked)').prop('disabled',true);
                 $('#checkAll').prop('disabled', true);
            }else{
                $("#buttonFwdToDca").prop('disabled',true)   
                 $('.trainee-check:not(:checked)').prop('disabled',false);
                 $('#checkAll').prop('disabled', false);
            }


        $("#trainingId").on('change',function(){
               $("#showContent").html('');
               let trainingId =$(this).val();
               let trainingYearId =$("#trainingYearId").val();
               if(trainingId !=0){

                     $.ajax({
                                url: "{{route('enrollment.getPhaseDropDown')}}",
                                type: "POST",
                                datatype: 'json',
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    training_id: trainingId,
                                    training_year_id:trainingYearId,            
                                    },

                                beforeSend: function() {
                                        App.blockUI({
                                            boxed: true,
                                            zIndex: 20000,
                                        });
                                },  
                                success: function (res) {                      
                                    $('#showDropDownList').html(res);
                                    if(res.length !==0){       
                                        $('#showPhases').removeClass('display-none');
                                          displayPhase =false;
                                        
                                    }else{
                                        $('#showPhases').addClass('display-none');
                                        getTraineeListView(trainingYearId,trainingId);
                                               
                                    }
                                    App.unblockUI();
                                    
                                    
                                },
                                error: function (jqXhr, ajaxOptions, thrownError) {

                                }
                     });
          }
        });

        $(document).on('change',"#phaseId",function(){
            $("#showContent").html('');
            let trainingYearId =$("#trainingYearId").val();
            let trainingId =$("#trainingId").val();
            let phaseId=$(this).val();

            if(trainingId!= 0 && phaseId!= 0){
              getTraineeListView(trainingYearId,trainingId,phaseId)
            }      
        });
                   
        function getTraineeListView(trainingYearId,trainingId,phaseId=null){ 
            let url =`trainee-enrollment?generate=true&training_year_id=${trainingYearId}&training_id=${trainingId}&phase_id=${phaseId}`;
            window.location.href = url;           
        }
        
        $(document).on('change','#checkAll' ,function() {
            var isChecked = $(this).is(':checked');
            $('.trainee-check').prop('checked', isChecked);
            checkedTotal = $('.trainee-check:checked').length;
            remainQuota = totalQuota - checkedTotal;

            if(remainQuota< 0){
                   $("#buttonFwdToDca").prop('disabled',true); 
                   $("#buttonSaveAsDraft").prop('disabled',true);
                   $("#buttonSubmit").prop('disabled',true);
            }



        });

        $(document).on('change','.trainee-check' ,function() {

               checkedTotal = $('.trainee-check:checked').length;
              remainQuota = totalQuota - checkedTotal;

              if(remainQuota <= 0){
                $('.trainee-check:not(:checked)').prop('disabled',true);
                $('#checkAll').prop('disabled', true);
              }else{
                 $('.trainee-check:not(:checked)').prop('disabled',false);
                   $('#checkAll').prop('disabled', false);
                   $("#buttonFwdToDca").prop('disabled',false); 
                   $("#buttonSaveAsDraft").prop('disabled',false);
                   $("#buttonSubmit").prop('disabled',false);
              }

            if( totalQuota ==  checkedTotal )  {
                 $("#buttonFwdToDca").prop('disabled',false);
                 $('.trainee-check:not(:checked)').prop('disabled',true);
                 $('#checkAll').prop('disabled', true);
            }else{
                $("#buttonFwdToDca").prop('disabled',true)
                  $("#buttonSubmit").prop('disabled',true);   
                 $('.trainee-check:not(:checked)').prop('disabled',false);
                 $('#checkAll').prop('disabled', false);
            }
            if ($('.trainee-check:checked').length === $('.trainee-check').length) {
                $('#checkAll').prop('checked', true);
            } else {
                $('#checkAll').prop('checked', false);
            }
        });

        $(document).on('click', '.button-submit', function (e) {
            e.preventDefault();

              let saveMethod = $(this).attr('id');

          
            var form_data = new FormData($('#submitForm')[0]);
                 form_data.append('saveMethod',saveMethod)

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            swal({
                title: 'Are you sure?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{route('enrollment.saveEnrollment')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        beforeSend: function() {
                                App.blockUI({
                                    boxed: true,
                                    zIndex: 20000,
                                });
                        },
                        success: function (res) {
                            toastr.success(res, '@lang("english.TRAINING_SETUP_SAVED_SUCCESSFULLY")', options);
                            location.reload(true);       
                             App.unblockUI();   
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                toastr.error(jqXhr.responseJSON.message, '', options);

                            } else if (jqXhr.status ==401){
                                 toastr.error(jqXhr.responseJSON.message, '', options);
                               
                            }else if(jqXhr.status ==422){

                                 var errors = jqXhr.responseJSON.errors;
                                $('.error-message').remove();

                                 $.each(errors, function(field, messages) {
                                    var errorHtml = '<div class="error-message text-danger help-block">' + messages.join('<br>') + '</div>';
                                    document.getElementById(`${field}-error`).innerHTML=errorHtml;
                                });

                            }
                            
                            
                            else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            App.unblockUI();
                        }
                    });
                }

            });

        });

        $(document).on('click','.filter-submit',function(e){
            e.preventDefault();
             let trainingYearId = $("#trainingYearId").val();
             let trainingId = $("#trainingId").val();
             let phaseId = $("#phaseId").val();
             let filSearch = $("#filSearch").val();
             let nidSearch = $("#nidSearch").val();
             let districtId = $("#districtId").val();
             let upazilaId = $("#upazilaId").val();
             let unionId = $("#unionId").val();

            let url =`trainee-enrollment?generate=true&training_year_id=${trainingYearId}&training_id=${trainingId}&phase_id=${phaseId}&fil_search=${filSearch}&nid_search=${nidSearch}&district_id=${districtId}&upazila_id=${upazilaId}&union_id=${unionId}`;
            window.location.href = url;
        });

        $(document).on('change','#districtId',function(){

            let districtId = $(this).val();

            if(districtId){
                        $.ajax({
                                url: "{{route('getUpazila')}}",
                                type: "POST",
                                datatype: 'json',
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    district_id: districtId,           
                                    },

                                beforeSend: function() {
                                        App.blockUI({
                                            boxed: true,
                                            zIndex: 20000,
                                        });
                                        //   $('#showUpazila').html('');
                                },  
                                success: function (res) {                      
                                    $('#showUpazila').html(res.html);
                                    $('.js-source-states').select2();
                                                                    
                                    App.unblockUI();         
                                    
                                },
                                error: function (jqXhr, ajaxOptions, thrownError) {

                                }
                     });

            }
           
            
        });

        $(document).on('change','#upazilaId',function(){

          let  upazilaId= $(this).val();

           if(upazilaId){
       

                 $.ajax({
                         url:"{{ route('getUnion') }}",
                         type:"POST",
                         datatype:"json",
                         data:{
                            _token:"{{ csrf_token() }}",
                            upazila_id:upazilaId,
                         },
                         beforeSend: function(){
                                App.blockUI({
                                            boxed: true,
                                            zIndex: 20000,
                                        });        
                         },
                         success:function(res){
                              $('#showUnion').html(res.html);
                              $('.js-source-states').select2();                               
                               App.unblockUI();      

                         },
                         error:function(jqXhr, ajaxOptions, thrownError){

                         }
                 });
           } 

        });


    });
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>

@stop
