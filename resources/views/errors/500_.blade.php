@include('website.layouts.header')
@section('error')
    <div class="container">
        <div class="text-center">
            <img src="{{ URL::to('/') }}/public/img/404_error_img.png" alt="oops" height="200px" width="auto" />
            <h1 class="bold">@lang('english.500_SERVER_ERROR')</h1>
            <h3 class="bold">@lang('english.500_DETAILS_1')</h3>
            <p>@lang('english.500_DETAILS_2')</p>

            <p>
                <button type="button" class="btn btn-md purple-studio" onclick="history.back()">
                    @lang('english.CLICK_HERE_TO_GO_BACK')
                </button>
            </p>
        </div>
    </div>

    @include('website.layouts.footer')
