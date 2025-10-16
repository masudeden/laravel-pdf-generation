<div class="apply-card login-content reset-pass-block last-step">
    <div class="row">
        <div class="col-md-6">
            <div class="left-side-content text-center">
                <div class="logo-sign-up-page">
                    {!! Helper::load_svg('img/svg/logo.svg') !!}
                </div>
                <p>@lang('bangla.ANSAR_AND_VDP_MGT')</p>
                <p>@lang('bangla.INFO_SYSTEM')</p>
            </div>
        </div>

        <div class="col-md-6 login-from">
            <img class="right-side-one" src="public/img/dashboard/Right-Side_01.png">
            <div class="login-right-side">
                <form class="sign-form " method="POST" action="#" id="changePassForm">
                    @csrf
                    <div class="form-group">
                        <label for="password">@lang('bangla.PASSWORD')<span class="text-danger">*
                            </span></label>
                        <div class="input-group">
                            <input id="password" class="form-control" type="password" autocomplete="off"
                                placeholder="@lang('bangla.ENTER_YOUR_PASSWORD')" name="password" required />
                            <button type="button" class="btn btn-light input-group-text pass-show-hide"
                                onclick="togglePassword('password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <span class="text-danger" id="passwordError">{{ $errors->first('password') }}</span><br>
                        <span class="help-block text-danger">* {{ trans('bangla.COMPLEX_PASSWORD_INSTRUCTION') }}</span>
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">@lang('bangla.CONFIRM_PASSWORD')<span class="text-danger">*
                            </span></label>
                        <div class="input-group">
                            <input id="password_confirmation" class="form-control" type="password" autocomplete="off"
                                placeholder="@lang('bangla.CONFIRM_YOUR_PASSWORD')" name="password_confirmation" required />
                            <button type="button" class="btn btn-light input-group-text pass-show-hide"
                                onclick="togglePassword('password_confirmation', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <span class="text-danger"
                            id="confirmPasswordError">{{ $errors->first('password_confirmation') }}</span>

                    </div>



            </div>
            <div class="form-action">
                <button type="button" id="submitBtn"
                    class="btn bg-success button-animated change-pass">@lang('bangla.CHANGE_PASSWORD')
                    <i class="fa fa-check"></i></button>
            </div>
            </form>
            {{-- wave loader --}}
            @include('website.frontend.template.members.loaderWave')
            <img class="right-side-two" src="public/img/dashboard/Right-Side_02.png">
        </div>
    </div>
</div>
