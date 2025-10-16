@if ($cityCorporationList->isNotEmpty())
    <h3 class="text-center preview-header">
        @lang('english.ALREADY_CREATED') @lang('english.CITY_CORPORATION') @lang('english.LIST')
    </h3>
    <div class="table-container">
        <table class="table table-hover preview-data-list">
            <thead>
                <tr>
                    <th class="text-center">@lang('english.SL_NO')</th>
                    <th class="text-center">@lang('english.CITY_CORPORATION')</th>
                    <th class="text-center">@lang('english.CODE')</th>
                </tr>
            </thead>
            <tbody>
                @php $sl= 1; @endphp

                @foreach ($cityCorporationList as $cityCorporation)
                    <tr>
                        <td class="vcenter text-center"> {{ $sl++ }} </td>
                        <td class="vcenter text-center"> {{ $cityCorporation->name }} </td>
                        <td class="vcenter text-center"> {{ $cityCorporation->code }}</td>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-center"> {{ count($cityCorporationList) }} @lang('english.CITY_CORPORATION_CREATED')
    </p>
@else
    <div class="no-data-found">
        {!! Helper::load_svg('img/svg/no_data_found.svg') !!}
    </div>
@endif
