@extends('layouts.default')
@section('content')
<div class="page-content">
    @include('includes.flash')

    <div class="row">
        <div class="col-md-12">
            <div class="portlet box green">

                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-list"></i> @lang('english.TRAINING_LIST')
                    </div>
                    <div class="actions">
                        <a href="{{ url('training/create') }}" class="btn btn-default btn-sm">
                           <i class="fa fa-plus"></i> {{ trans('english.CREATE') }} @lang('english.TRAINING')
                        </a>
                    </div>
                </div>

                <div class="portlet-body">

                    <!-- Filter / Search -->
                    {{ Form::open(['role' => 'form','method' => 'GET','url' => 'training']) }}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="filSearch">@lang('english.SEARCH')</label>
                                <div class="col-md-8">
                                    {!! Form::text('fil_search', Request::get('fil_search'), [
                                        'class' => 'form-control',
                                        'id' => 'filSearch',
                                        'placeholder' => __('english.TRAINING_TITLE_OR_CATEGORY'),
                                        'autocomplete'=>'off'
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-md green-seagreen btn-outline filter-submit margin-bottom-20">
                                <i class="fa fa-search"></i> @lang('english.FILTER')
                            </button>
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
                                    <th class="vcenter">@lang('english.TRAINING_TITLE')</th>
                                    <th class="vcenter">@lang('english.TRAINING_TITLE_BN')</th>
                                    <th class="vcenter">@lang('english.TRAINING_CATEGORY')</th>             
                                    <th class="vcenter">@lang('english.CODE')</th>
                                    {{-- <th class="vcenter">@lang('english.DESCRIPTION')</th> --}}
                                    <th class="text-center vcenter">@lang('english.ORDER')</th>
                                    <th class="text-center vcenter">@lang('english.STATUS')</th>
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
                                            <td class="vcenter">{{ $target->title }}</td>
                                            <td class="vcenter">{{ $target->training_title_bn }}</td>
                                            <td class="vcenter">{{ $target->trainingCategory->name ?? '' }}</td>                                          
                                            <td class="vcenter">{{ $target->code }}</td>
                                            {{-- <td class="vcenter">{{ $target->description }}</td> --}}
                                            <td class="text-center vcenter">{{ $target->order }}</td>
                                            <td class="text-center vcenter">
                                                @if($target->status == 1)
                                                    <span class="label label-sm label-success">@lang('english.ACTIVE')</span>
                                                @else
                                                    <span class="label label-sm label-warning">@lang('english.INACTIVE')</span>
                                                @endif
                                            </td>
                                            <td class="td-actions text-center vcenter">
                                                <div class="width-inherit">
                                                    {{ Form::open(['url'=>'training/'.$target->id,'method'=>'DELETE','id'=>'delete']) }}

                                                        <a class="btn btn-xs btn-primary tooltips" title="@lang('english.EDIT')"
                                                            href="{{ url('training/'.$target->id.'/edit') }}">
                                                            <i class="fa fa-edit"></i>
                                                        </a>

                                                        <button class="btn btn-xs btn-danger tooltips" title="@lang('english.DELETE')" type="submit"
                                                            data-placement="top" data-rel="tooltip" data-original-title="@lang('english.DELETE')">
                                                            <i class="fa fa-trash"></i>
                                                        </button>

                                                    {{ Form::close() }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="vcenter text-center">@lang('english.NO_DATA_FOUND')</td>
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
