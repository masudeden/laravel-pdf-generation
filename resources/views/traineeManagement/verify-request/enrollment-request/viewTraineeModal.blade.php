<div class="modal-content user-details-modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header">
        <div class="col-md-7 text-right">
            <h4 class="modal-title">@lang('english.TRAINEES')&nbsp;@lang('english.LIST') 
            </h4>
        </div>
        <div class="col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body user-info">


         <div class="row justify-content-center container-fluid">

            <div class="col-md-4">
                  <label class="control-label col-md-6 text-right text-bold" for="trainingYearId">@lang('english.TRAINING') :</label>
                    <div class="col-md-6  pull-left">
                        <div class="control-label text-bold"> {{ $trainingInfo->title ??'' }}</div>
                    </div>
            </div>

            @if(!empty($phaseInfo))
              <div class="col-md-4">
                    <label class="control-label col-md-6 text-right text-bold" for="trainingYearId">@lang('english.PHASE') :</label>
                    <div class="col-md-6 ">
                        <div class="control-label pull-left text-center text-bold"> {{ $phaseInfo->name ?? '' }} </div>
                    </div>
              </div>
             @endif
             
            <div class="col-md-4">
                  <label class="control-label col-md-6 text-right text-bold" for="trainingYearId">@lang('english.FORWARDED_BY') :</label>
                    <div class="col-md-6  pull-left">
                        <div class="control-label text-bold"> {{ $uavdoInfo->full_name ??'' }}</div>
                    </div>
            </div>
                     
         </div>


        <div class="table-responsive">

                   <table class="table table-striped table-bordered table-hover" id='traineeListTable'>
                                <thead>
                                    <tr>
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
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($traineeList->isNotEmpty())

                                          @foreach ($traineeList as $trainee )

                                            <tr>
                                                <td class="text-center vcenter">{{ $trainee->id }}</td>
                                                <td class="text-center vcenter">{{ $trainee->memberNidInfo->name }}</td>
                                                <td class="text-center vcenter">{{ $trainee->mobile_no }}</td>
                                                 <td class="vcenter text-center">{{ $trainee->memberNidInfo->nid_no ?? ' ' }}</td>
                                                <td class="vcenter text-center">{{ $trainee->memberNidInfo->date_of_birth ?? ' ' }}</td>
                                                <td class="vcenter text-center">{{ Carbon\Carbon::parse($trainee->memberNidInfo->date_of_birth)->age ?? '' }}</td>
                                                <td class="vcenter text-center">{{ $trainee->memberPersonalInfo->height ?? 'N/A'}}</td>
                                                <td class="vcenter text-center">{{ $trainee->memberPersonalInfo->weight ?? 'N/A'  }}</td>
                                                <td class="vcenter text-center"> {{ $trainee->latestAcademicLevel->academicLevel->education_deg_eng ?? 'N/A' }} </td>
                                                <td class="vcenter text-center"> {{ $trainee->permanentAddress->district->name ?? 'N/A' }}</td>
                                                <td class="vcenter text-center"> {{ $trainee->permanentAddress->upazila->name ?? 'N/A' }}</td>
                                                <td class="vcenter text-center"> {{ $trainee->permanentAddress->union->name ?? 'N/A' }}</td>
                                                <td class="vcenter text-center"> 
                                                    @if ($trainee->training_status == 1)
                                                        <span class="label label-sm label-success">@lang('english.TRAINED')</span>
                                                    @elseif($trainee->training_status == 2)
                                                        <span class="label label-sm label-warning">@lang('english.UNTRAINED')</span>
                                                    @else
                                                        <span class="label label-sm label-secondary">N/A</span>
                                                    @endif
                                                </td>
                                           </tr>   
                                              
                                          @endforeach
                                               
                                                  
                                    @else
                                        <tr>
                                            <td colspan="10">{{ trans('english.EMPTY_DATA') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>



        </div>

        <div class="row justify-content-center">

            <div>

             <button class="btn btn-info tooltips verify-action" id='approve'
                data-training_year_id="{{ $trainingYearInfo->id  }}"
                data-training_id="{{ $trainingInfo->id }}"
                data-phase_id="{{ $phaseInfo->id ?? null}}"
                data-uavdo_id="{{$uavdoInfo->id }}"                                                                 
                data-placement="top" data-rel="tooltip"
                data-original-title="Approve">
                <i class='fa fa-check'></i> @lang('english.APPROVE')
            </button>


            <button class="btn btn-danger  tooltips verify-action" id='revert'
                data-training_year_id="{{ $trainingYearInfo->id  }}"
                data-training_id="{{ $trainingInfo->id }}"
                data-phase_id="{{ $phaseInfo->id ?? null}}"
                data-uavdo_id="{{$uavdoInfo->id }}" 
                data-placement="top" data-rel="tooltip"
                data-original-title="Revert">
                <i class='fas fa-undo'></i> @lang('english.REVERT')
            </button>


            </div>

   

        </div>

    
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn red pull-right tooltips border-radius-10" title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}" alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}" alt="featured Image" />
    </span>

</div>

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
        $("#traineeListTable").DataTable();

    });
</script>
