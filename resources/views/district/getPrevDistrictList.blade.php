@if ($prevDistrictList->isNotEmpty())
    <h3 class="text-center preview-header">
        @lang('english.ALREADY_CREATED') @lang('english.DISTRICT') @lang('english.LIST')
    </h3>
    <div class="table-container">
        <table class="table table-hover preview-data-list">
            <thead>
                <tr>
                    <th class="text-center">@lang('english.SL_NO')</th>
                    <th class="text-center">@lang('english.DISTRICT')</th>
                    <th class="text-center">@lang('english.GEO_CODE')</th>
                </tr>
            </thead>
            <tbody>
                @php $sl= 1; @endphp

                @foreach ($prevDistrictList as $district)
                    <tr>
                        <td class="vcenter text-center"> {{ $sl++ }} </td>
                        <td class="vcenter text-center"> {{ $district->name }} </td>
                        <td class="vcenter text-center"> {{ $district->geo_code }}</td>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-center"> {{ count($prevDistrictList) }} @lang('english.DISTRICTS_CREATED')
    </p>
@else
    <div class="no-data-found">
        {!! Helper::load_svg('img/svg/no_data_found.svg') !!}
    </div>
@endif
