@extends('layouts.default')

@section('content')
<div class="page-content">
    @include('includes.flash')

    <div class="row">
        <div class="col-md-12">
            <div class="portlet box green">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="icon-badge"></i>{{ trans('english.ACADEMIC_LEVEL') }}
                    </div>
                    <div class="actions">
                        {{-- @if (Helper::isPermissionExists('academic-level.create')) --}}
                            <a href="{{ url('academic-level/create') }}" class="btn btn-default btn-sm">
                                <i class="fa fa-plus"></i> {{ trans('english.CREATE') }} @lang('english.ACADEMIC_LEVEL')
                            </a>
                        {{-- @endif --}}
                    </div>
                </div>

               <div class="portlet-body">

              <!-- Filter / Search -->
                {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'academic-level']) }}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="filSearch">@lang('english.SEARCH')</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search', Request::get('fil_search'), [
                                    'class' => 'form-control tooltips',
                                    'id' => 'filSearch',
                                   'title' => __('english.BENGALI_NAME') . ' / ' . __('english.ENGLISH_NAME'),
                                   'placeholder' => __('english.BENGALI_NAME') . ' / ' . __('english.ENGLISH_NAME'),
                                    'autocomplete'=>'off'
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form">
                            <button type="submit" class="btn btn-md green-seagreen btn-outline filter-submit margin-bottom-20">
                                <i class="fa fa-search"></i> {{ __('english.FILTER') }}
                            </button>
                        </div>
                    </div>
                </div>
                {{ Form::close() }}
                <!-- End Filter -->


                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="text-center vcenter">@lang('english.SL_NO')</th>
                                <th class="vcenter">@lang('english.BENGALI_NAME')</th>
                                <th class="vcenter">@lang('english.ENGLISH_NAME')</th>
                                <th class="text-center vcenter">@lang('english.ORDER')</th>
                                <th class="text-center vcenter">@lang('english.ACTION')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!$targetArr->isEmpty()) 
                                @php
                                    $page = Request::get('page',1);
                                    $sl = ($page-1) * Session::get('paginatorCount',10);
                                @endphp
                                @foreach($targetArr as $target)
                                    <tr>
                                        <td class="text-center vcenter">{{ ++$sl }}</td>
                                        <td class="vcenter">{{ $target->education_deg_bng }}</td>
                                        <td class="vcenter">{{ $target->education_deg_eng }}</td>
                                        <td class="text-center vcenter">{{ $target->order }}</td>

                                       {{-- @if (Helper::isPermissionExists('academic-level.edit') || Helper::isPermissionExists('academic-level.destroy')) --}}
                                        <td class="td-actions text-center vcenter">
                                            <div class="width-inherit">
                                                {{ Form::open(['url' => 'academic-level/' . $target->id, 'method'=>'DELETE','id' => 'delete']) }}
                                                
                                                {{-- @if (Helper::isPermissionExists('academic-level.edit')) --}}
                                                    <a class="btn btn-xs btn-primary tooltips" title="Edit"
                                                        href="{{ url('academic-level/' . $target->id . '/edit') }}">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                {{-- @endif --}}

                                                {{-- @if (Helper::isPermissionExists('academic-level.destroy')) --}}
                                                    <button class="btn btn-xs btn-danger tooltips"
                                                        title="Delete" type="submit" data-placement="top"
                                                        data-rel="tooltip" data-original-title="Delete">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                {{-- @endif --}}

                                                {{ Form::close() }}
                                            </div>
                                        </td>
                                    {{-- @endif --}}

                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="vcenter text-center">@lang('english.NO_DATA_FOUND')</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @include('layouts.paginator')
            </div>

            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Script -->
<script type="text/javascript">
    $(document).on("submit", '#delete', function(e) {
        e.preventDefault();
        var form = this;
        swal({
                title: 'Are you sure you want to delete?',
                text: '',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, delete",
                closeOnConfirm: false
            },
            function(isConfirm) {
                if (isConfirm) {
                    toastr.info("Loading...", "Please Wait.", { "closeButton": true });
                    form.submit();
                }
            });
    });
</script>
@stop
