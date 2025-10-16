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
                            <i class="icon-badge"></i>{{ __('english.ANNUAL_TRAINING_ALLOCATION') }}
                        </div>
                    </div>
                    <div class="portlet-body">         
                        {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
                        <div class="row ">
                            <div class="col-md-8 col-md-offset-2">
                                <div class="form-group">
                                    <label class="control-label col-md-6" for="trainingYearId">@lang('english.TRAINING_YEAR') :</label>
                                    <div class="col-md-6 ">
                                        <div class="control-label pull-left"> <strong> {{$activeTrainingYear->title}} </strong>
                                            {!! Form::hidden('training_year_id', $activeTrainingYear->id,['id'=>'trainingYearId']) !!}
                                        </div>
                                    </div>
                                </div>

                                <!--get module data-->
                                <div>
                                    @if(!empty($msg)) 
                                    <div class="alert alert-danger alert-dismissable">
                                        <p><i class="fa fa-bell-o fa-fw"></i>{!!$msg!!} </p>
                                    </div>
                                    @endif
                                    <table class="table  table-bordered table-hover" >
                                        <thead>
                                            <tr class="d-flex">
                                                <th class="vcenter col-md-4">
                                                      <div class="md-checkbox has-success">
                                                            {!! Form::checkbox('check_all',1,(count($trainingList)==count($activeTrainingYear->trainings) ? true:false), ['id' => 'checkAll', 'class'=> 'md-check']) !!}
                                                            <label for="checkAll">
                                                                <span class="inc"></span>
                                                                <span class="check mark-caheck"></span>
                                                                <span class="box mark-caheck"></span>
                                                            </label>&nbsp;&nbsp;
                                                            <span class="bold">@lang('english.CHECK_ALL')</span>
                                                        </div>
                                                   
                                                </th>
                                                <th class="vcenter col-md-8">@lang('english.TRAINING')</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!$trainingList->isEmpty())
                                            @foreach($trainingList as $id=>$target)
                                            <?php
                                            $checked = '';
                                            $title = __('english.CHECKED');

                                                if (in_array($id, $activeTrainingYear->trainings->pluck('id')->flatten()->toArray())) {
                                                    $checked = 'checked';
                                                    $title = __('english.UNCHECK');
                                                }
                                        
                                            ?>
                                            <tr class="d-flex clickable-row">
                                                <td class="vcenter col-md-4 ">
                                                    <div class="md-checkbox has-success tooltips" title="{{ $title }}" >
                                                        {!! Form::checkbox('training_id['.$id.']',$id, false, ['id' => $id, 'data-id'=>$id,'class'=> 'md-check training-year-to-training-check', $checked]) !!}
                                                        <label for="{!! $id !!}">
                                                            <span class="inc"></span>
                                                            <span class="check mark-caheck"></span>
                                                            <span class="box mark-caheck"></span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <td class="vcenter col-md-8">{!! $target!!}</td>


                                                @endforeach

                                                @else
                                            <tr>
                                                <td colspan="10" class="vcenter">@lang('english.NO_TRAINING_FOUND')</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                    <!-- if submit wt chack Start -->
                                    @if(empty($msg)) 
                                    <div class = "form-actions">
                                        <div class = "col-md-offset-4 col-md-8">
                                            <button class = "button-submit btn btn-circle green" type="button">
                                                <i class = "fa fa-check"></i> @lang('english.SUBMIT')
                                            </button>
                                            <a href = "{{ URL::to('moduleToBatch') }}" class = "btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}   
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->
    <!-- if submit wt chack End -->
<script type="text/javascript">
//    CHECK ALL
    $(document).ready(function () {
        @if(empty($msg)) 
        $('#checkAll').change(function () {  //'check all' change
            $('.training-year-to-training-check').prop('checked', $(this).prop('checked')); //change all 'checkbox' checked status
        });
        @endif

        $('.training-year-to-training-check').change(function () {
            if (this.checked == false) { //if this item is unchecked
                $('#checkAll').prop( "checked", false );//change 'check all' checked status to false
            }
            //check 'check all' if all checkbox items are checked
            if ($('.training-year-to-training-check:checked').length == $('.training-year-to-training-check').length) { 
                $('#checkAll').prop( "checked", true ); //change 'check all' checked status to true
            }
        });

         $(document).on('click', '.button-submit', function (e) {
            e.preventDefault();
            var form_data = new FormData($('#submitForm')[0]);
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            swal({
                title: 'Are you sure?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{route('allocateTraining.save')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '@lang("english.TRAINING_ALLOCATED_WITH_TRAINING_YEAR")', options);
                            
                            setTimeout(() => {
                                 location.reload(); 
                            }, 1000);
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            App.unblockUI();
                        }
                    });
                }

            });

        });

        $('.clickable-row').on('click', function(event) {
            // Prevent the click from bubbling up if the actual checkbox is clicked
            // if (event.target.type !== 'checkbox') {
                var $checkbox = $(this).find('.training-year-to-training-check');
                $checkbox.prop('checked', !$checkbox.prop('checked'));
                $checkbox.trigger('change'); // Trigger change event for other handlers
            // }
        });

    });
//    CHECK ALL
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>

@stop
