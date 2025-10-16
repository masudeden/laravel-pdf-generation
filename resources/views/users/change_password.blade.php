@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">

        <!-- BEGIN PORTLET-->
        @include('includes.flash')
        <!-- END PORTLET-->
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-user"></i>{{ trans('english.CHANGE_PASSWORD') }}
                        </div>
                        <div class="tools">
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <div class="row">
                            <div class="col-md-6 col-md-offset-2">

                                <table class="table">
                                    <tr>
                                        <th rowspan="5">

                                            @if (isset($userInfo->photo))
                                                <img width="120" class="img-circle" height="120"
                                                    src="{{ asset($userInfo->photo) }}"
                                                    alt="{{ $userInfo->full_name }}">
                                            @else
                                                <img width="120" class="img-circle" height="120"
                                                    src="{{ URL::to('/') }}/public/img/unknown.png"
                                                    alt="{{ $userInfo->full_name }}">
                                            @endif

                                        </th>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="dashboard-profile-highlight">
                                                {{ (!empty($userInfo->rank->code) ? $userInfo->rank->code : '') . ' ' . $userInfo->full_name }}
                                                ({{ $userInfo->userGroup->name }}) </div>
                                            <div class="user-group">
                                                @if (!empty($userInfo->appointment))
                                                    <div class="user-group">
                                                        {{ trans('english.APPOINTMENT') }} :
                                                        {{ !empty($userInfo->appointment->name) ? $userInfo->appointment->name : '' }}
                                                    </div>
                                                @endif
                                                @if (!empty($userInfo->appointment))
                                                    <div class="user-group">
                                                        {{ trans('english.DESIGNATION') }} :
                                                        {{ !empty($userInfo->designation->name) ? $userInfo->designation->name : '' }}
                                                    </div>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- BEGIN FORM-->
                        {{ Form::open(['role' => 'form', 'url' => 'users/pup', 'files' => true, 'class' => 'form-horizontal', 'id' => 'pup']) }}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.PASSWORD') }}
                                            :</label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                {{ Form::password('password', ['id' => 'userPassword', 'class' => 'form-control', 'placeholder' => 'Password']) }}
                                                <span class="input-group-btn">
                                                    <button type="button"
                                                        class="btn btn-default user-show-password"
                                                        onclick="togglePassword('userPassword', this)">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                </span>
                                                <span class="input-group-addon">
                                                    <i class="fa fa-key"></i>
                                                </span>
                                            </div>
                                            <span
                                                class="help-block">{{ trans('english.COMPLEX_PASSWORD_INSTRUCTION') }}</span>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('password') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.CONFIRM_PASSWORD') }}
                                            :</label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                {{ Form::password('password_confirmation', ['id' => 'userConfirmPassword', 'class' => 'form-control', 'placeholder' => 'Confirm Password']) }}
                                                <span class="input-group-btn">
                                                    <button type="button"
                                                        class="btn btn-default user-show-password"
                                                        onclick="togglePassword('userConfirmPassword', this)">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                </span>
                                                <span class="input-group-addon">
                                                    <i class="fa fa-key"></i>
                                                </span>
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('password_confirmation') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9">
                                    <button type="submit" class="btn btn-circle green">Submit</button>
                                    <a href="javascript:history.back()">
                                        <button type="button"
                                            class="btn btn-circle grey-salsa btn-outline">Cancel</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        {{ Form::hidden('user_id', $user_id) }}
                        {{ Form::hidden('next_url', $next_url) }}
                        {{ Form::close() }}
                        <!-- END FORM-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->
    <script type="text/javascript">
        $(document).on("submit", '#pup', function(e) {
            //This function use for sweetalert confirm message
            e.preventDefault();
            var form = this;
            swal({
                    title: 'Are you sure you want to Submit?',
                    text: '<strong></strong>',
                    type: 'warning',
                    html: true,
                    allowOutsideClick: true,
                    showConfirmButton: true,
                    showCancelButton: true,
                    confirmButtonClass: 'btn-info',
                    cancelButtonClass: 'btn-danger',
                    confirmButtonText: 'Yes, I agree',
                    cancelButtonText: 'No, I do not agree',
                },
                function(isConfirm) {
                    if (isConfirm) {
                        toastr.info("Loading...", "Please Wait.", {
                            "closeButton": true
                        });
                        form.submit();
                    } else {
                        //swal(sa_popupTitleCancel, sa_popupMessageCancel, "error");

                    }
                });
        });
    </script>
@stop
