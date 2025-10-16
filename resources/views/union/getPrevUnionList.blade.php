@if ($unionList->isNotEmpty())
    <h3 class="text-center preview-header">
        @lang('english.ALREADY_CREATED') @lang('english.UNION') @lang('english.LIST')
    </h3>
    <div class="table-container">
        <table class="table table-hover preview-data-list">
            <thead>
                <tr>
                    <th class="text-center">@lang('english.SL_NO')</th>
                    <th class="text-center">@lang('english.UNION')</th>
                    <th class="text-center">@lang('english.GEO_CODE')</th>
                </tr>
            </thead>
            <tbody>
                @php $sl= 1; @endphp

                @foreach ($unionList as $union)
                    <tr>
                        <td class="vcenter text-center"> {{ $sl++ }} </td>
                        <td class="vcenter text-center"> {{ $union->name }} </td>
                        <td class="vcenter text-center"> {{ $union->geo_code }}</td>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-center"> {{ count($unionList) }} @lang('english.UNIONS_CREATED')
    </p>
@else
    <div class="no-data-found">
        {!! Helper::load_svg('img/svg/no_data_found.svg') !!}
    </div>
@endif
