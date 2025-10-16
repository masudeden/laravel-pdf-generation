@if ($prevUpazilaList->isNotEmpty())
    <h3 class="text-center preview-header">
        @lang('english.ALREADY_CREATED') @lang('english.UPAZILLA') @lang('english.LIST')
    </h3>
    <div class="table-container">
        <table class="table table-hover preview-data-list">
            <thead>
                <tr>
                    <th class="text-center">@lang('english.SL_NO')</th>
                    <th class="text-center">@lang('english.UPAZILA')</th>
                    <th class="text-center">@lang('english.GEO_CODE')</th>
                </tr>
            </thead>
            <tbody>
                @php $sl= 1; @endphp

                @foreach ($prevUpazilaList as $upazila)
                    <tr>
                        <td class="vcenter text-center"> {{ $sl++ }} </td>
                        <td class="vcenter text-center"> {{ $upazila->name }} </td>
                        <td class="vcenter text-center"> {{ $upazila->geo_code }}</td>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-center"> {{ count($prevUpazilaList) }} @lang('english.UPAZILAS_CREATED')
    </p>
@else
    <div class="no-data-found">
        {!! Helper::load_svg('img/svg/no_data_found.svg') !!}
    </div>
@endif
