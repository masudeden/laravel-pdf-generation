@if ($pourashavaList->isNotEmpty())
    <h3 class="text-center preview-header">
        @lang('english.ALREADY_CREATED') @lang('english.POURASHAVA') @lang('english.LIST')
    </h3>
    <div class="table-container">
        <table class="table table-hover preview-data-list">
            <thead>
                <tr>
                    <th class="text-center">@lang('english.SL_NO')</th>
                    <th class="vcenter text-center">@lang('english.POURASHAVA')</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pourashavaList as $pourashava)
                    <tr>
                        <td class="vcenter text-center"> {{ $loop->iteration }} </td>
                        <td class="vcenter text-center"> {{ $pourashava->name }} </td>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-center"> {{ count($pourashavaList) }} @lang('english.POURASHAVA_CREATED')
    </p>
@else
    <div class="no-data-found">
        {!! Helper::load_svg('img/svg/no_data_found.svg') !!}
    </div>
@endif
