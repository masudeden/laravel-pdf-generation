@include('website.layouts.header')
{{-- start banner --}}
<div class="text-center bg-image banner">
    <div class="mask" style="height: 17vh;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="text-white">
                <h1 class="mb-3 text-white">@lang('bangla.SIGN_IN')</h1>

                <div class="breadcrumbs">
                    <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i class="fa fa-home"></i>
                        @lang('bangla.HOME')</a> >>
                    @lang('bangla.SIGN_IN')

                </div>

            </div>
        </div>
    </div>
</div>
{{-- end banner --}}

<div class="main-content become-a-member-body">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/other_page/top_left_shape.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/other_page/top_right_shape.png') }}" alt="featured Image" />
    </span>

    <div class="container">

        <div class="row justify-content-center member-request-div">
            <div class="step-1-otp-send">
                <div class="apply-card login-content">
                    @include('website.layouts.flash')
                    <div class="row">
                        <div class="col-md-5">
                            <div class="left-side-content text-center">
                                <div class="logo-sign-up-page">
                                    {!! Helper::load_svg('img/svg/logo.svg') !!}
                                </div>
                                <p>@lang('bangla.ANSAR_AND_VDP_MGT')</p>
                                <p>@lang('bangla.INFO_SYSTEM')</p>
                            </div>
                        </div>



                        <div class="col-md-7 login-from">
                            <img class="right-side-one" src="public/img/dashboard/Right-Side_01.png">
                            <div class="login-right-side">

                                {{-- <div class="age-limit-note">
                                    <span class="label "><i class="fas fa-exclamation-triangle"></i></span>
                                    @lang('bangla.RULES_FOR_APPLICATION'):
                                    @if (!empty($ageLimitNote1))
                                        <li>
                                            {{ $ageLimitNote1 ?? '' }}
                                        </li>
                                    @endif

                                    <li>
                                        {{ $ageLimitNote2 . $ageLimitNote3 ?? '' }}
                                    </li>
                                </div> --}}


                                <form class="sign-form " method="POST" action="{{ route('members.signed-in') }}">
                                    @csrf
                                    <div class="form-group">
                                        <label for="mobile_no">@lang('bangla.MOBILE_NO') <span class="text-danger">
                                                *</span></label>
                                        <div class="input-group">
                                            <button type="button"
                                                class="btn btn-light input-group-text before-mobile-num">
                                                +88
                                            </button>
                                            <input type="text" name="mobile_no" value="{{ old('mobile_no') }}"
                                                class="form-control integer-only" id="mobileNo"
                                                placeholder="@lang('bangla.ENTER_YOUR_VALID_MOBILE_NO')" />
                                        </div>
                                        <span class="text-danger">{{ $errors->first('mobile_no') }}</span>
                                    </div>


                                    <div class="form-group">
                                        <label for="password" class="label-with-forgot">@lang('bangla.PASSWORD')&nbsp;<span class="text-danger">
                                                 *</span>
                                            <a href="{{ route('members.forgotPassForm') }}" class="forgot-pass">@lang('bangla.FORGOT_PASSWORD') ?</a>
                                        </label>
                                        <div class="input-group">
                                            <input id="password" class="form-control" type="password"
                                                autocomplete="off" placeholder="@lang('bangla.ENTER_YOUR_PASSWORD')" name="password" />
                                            <button type="button" class="btn btn-light input-group-text pass-show-hide"
                                                onclick="togglePassword('password', this)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                            </div>
                            <div class="form-action">
                                <button type="submit" id="submitBtn"
                                    class="btn bg-success button-animated">@lang('bangla.SIGN_IN') <i
                                        class="fa fa-play"></i></button>
                            </div>

                            <div class="text-center register-message">
                                <span class="dont-have-account">@lang('bangla.DONT_HAVE_ACCOUNT')</span>
                                <a href="{{ route('members.apply') }}" class="apply-here">
                                    @lang('bangla.APPLY_HERE')
                                </a>
                            </div>
                            </form>
                            {{-- wave loader --}}
                            @include('website.frontend.template.members.loaderWave')
                            <img class="right-side-two" src="public/img/dashboard/Right-Side_02.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/other_page/bottom_left_shape.png') }}" alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/other_page/bottom_right_shape.png') }}" alt="featured Image" />
    </span>
</div>

@include('website.layouts.footer')
