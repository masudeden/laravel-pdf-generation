@extends('layouts.default')
@section('content')
<div class="page-content">
    @include('includes.flash')
    <div class="row">
        <div class="col-md-12">
            <div class="portlet box green">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="icon-badge"></i> @lang('english.GRADE_TYPES')
                    </div>
                    <div class="actions">
                        <a href="{{ url('grade-type/create') }}" class="btn btn-default btn-sm">
                           <i class="fa fa-plus"></i> {{ trans('english.CREATE') }} @lang('english.GRADE_TYPES')
                        </a>
                    </div>
                </div>

                <div class="portlet-body">

                    <!-- Filter / Search -->
                    {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'grade-type']) }}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="filSearch">@lang('english.SEARCH')</label>
                                <div class="col-md-8">
                                    {!! Form::text('fil_search', Request::get('fil_search'), [
                                        'class' => 'form-control tooltips',
                                        'id' => 'filSearch',
                                        'placeholder' => __('english.GRADE') . ' / ' . __('english.MARK') . ' / ' . __('english.QUALIFY_BASE'),
                                        'autocomplete'=>'off'
                                    ]) !!}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form">
                                <button type="submit" class="btn btn-md green-seagreen btn-outline filter-submit margin-bottom-20">
                                    <i class="fa fa-search"></i> @lang('english.FILTER')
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
                                    <th class="vcenter">@lang('english.GRADE_BASE')</th>
                                    <th class="vcenter">@lang('english.MARK_BASE')</th>
                                    <th class="vcenter">@lang('english.QUALIFY_BASE')</th>
                                    <th class="td-actions text-center vcenter">@lang('english.ACTION')</th>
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
                                        <td class="vcenter">{{ $target->grade_base }}</td>
                                        <td class="vcenter">{{ $target->mark_base }}</td>
                                        <td class="vcenter">{{ $target->qualify_base }}</td>

                                        <td class="td-actions text-center vcenter">
                                            <div class="width-inherit">
                                                {{ Form::open(['url' => 'grade-type/' . $target->id, 'method' => 'DELETE','id' => 'delete']) }}
                                                    
                                                    <a class="btn btn-xs btn-primary tooltips" title="Edit"
                                                        href="{{ url('grade-type/' . $target->id . '/edit') }}">
                                                        <i class="fa fa-edit"></i>
                                                    </a>

                                                    <button class="btn btn-xs btn-danger tooltips"
                                                        title="Delete" type="submit" data-placement="top"
                                                        data-rel="tooltip" data-original-title="Delete">
                                                        <i class="fa fa-trash"></i>
                                                    </button>

                                                {{ Form::close() }}
                                            </div>
                                        </td>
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

@endsection
