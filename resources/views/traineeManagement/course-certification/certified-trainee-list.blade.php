<div >
    <table class="table table-bordered table-hover" id="TrainingResultList">
        <thead>
            <tr>
                <th class="vcenter">@lang('english.ID')</th>
                <th class="vcenter">@lang('english.NAME')</th>
                <th class="text-center vcenter">@lang('english.MOBILE_NO')</th>
                <th class="text-center vcenter">@lang('english.NID_NO')</th>
                <th class="text-center vcenter">@lang('english.DATE_OF_BIRTH')</th>
                <th class="text-center vcenter">@lang('english.DISTRICT')</th>
                <th class="text-center vcenter">@lang('english.UPAZILA')</th>
                <th class="text-center vcenter">@lang('english.UNION')</th>
                <th class="text-center vcenter">@lang('english.COMPLETED_TRAINING')</th>
                <th class="text-center vcenter">@lang('english.ACTION')</th>
            </tr>
        </thead>
        <tbody>
            @if (!$targetArr->isEmpty())
                @foreach ($targetArr as $target)
                
                    <tr>
                    
                        <td class="vcenter">{{ $target->member->id }}</td>
                        <td class="vcenter">{{ $target->member->memberNidInfo->name ?? '' }}</td>
                        <td class="vcenter">{{ $target->member->mobile_no }}</td>
                        <td class="vcenter">{{ $target->member->memberNidInfo->nid_no ?? '' }}</td>
                        <td class="vcenter">{{ $target->member->memberNidInfo->date_of_birth ?? '' }}</td>
                        <td class="vcenter text-center">{{ $target->member->permanentAddress->district->name ?? 'N/A' }}</td>
                        <td class="vcenter text-center">{{ $target->member->permanentAddress->upazila->name ?? 'N/A' }}</td>
                        <td class="vcenter text-center">{{ $target->member->permanentAddress->union->name ?? 'N/A' }}</td>
                        <td class="vcenter text-center">{{ $target->fullTrainingName }}</td>
                        <td class="vcenter text-center">
                   
                        <a class='btn btn-success  btn-xs green tooltips ' href="{{ route('courseCertification.generate',[$target->member->id,'training_year_id'=>request()->training_year_id,'training_id'=>request()->training_id,'phase_id'=>request()->phase_id]) }}" data-placement="top" data-rel="tooltip" data-original-title="View Certificate" >
                          <i class="fas fa-eye"></i>
                       </a>
                
                     
                
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="15" class="text-center">@lang('english.NO_DATA_FOUND')</td>
                </tr>
            @endif
        </tbody>
    </table>
        {!! Form::close() !!}
</div>

    <script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>

    <script type="text/javascript">
      $(function() {
        $(".tooltips").tooltip();

    });  
    </script>
