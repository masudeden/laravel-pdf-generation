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
                            <i class="icon-badge"></i>{{ __('english.TRAINING_SETUP') }}
                        </div>
                    </div>
                    <div class="portlet-body">         
                            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
                        <div class="row container">
                                <div class="form-group col-md-6">
                                    <label class="control-label col-md-6" for="trainingYearId">@lang('english.TRAINING_YEAR') :</label>
                                    <div class="col-md-6 ">
                                        <div class="control-label pull-left"> <strong> {{$activeTrainingYear->title}} </strong>
                                            {!! Form::hidden('training_year_id', $activeTrainingYear->id,['id'=>'trainingYearId']) !!}
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                        <label class="col-md-4 control-label">{{ __('english.TRAINING') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('training_id', $annualTrainingList->prepend(trans('english.SELECT_TRAINING_OPT'),'0'), Request::get('training_id'), ['class' => 'form-control dopdownselect', 'id' => 'trainingId']) }}             
                                            <div id="training_id-error"></div> {{-- Placeholder for email errors --}}
                                        </div>
                                </div>
                         </div>
                       
                          

                     {{-- Form Content Area Start --}}
                       <div class="row container-fluid">

                            <div id='showContent' class="dashboard-stat-v2 dashboard-stat">
                      
                            </div>                  
                        </div> 
                                {!! Form::close() !!} 
                       </div>
                    {{-- Form Content Area End --}}
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->
    <!-- if submit wt chack End -->
<script type="text/javascript">
    $(document).ready(function () {
        
        $("#trainingId").on('change',function(){
               let trainingId =$(this).val();
               let trainingYearId =$("#trainingYearId").val();
               if(trainingId!='0'){
                     $.ajax({
                        url: "{{route('trainingSetup.getPreviousData')}}",
                        type: "POST",
                        datatype: 'json',
                        // cache: false,
                        // contentType: false,
                        // processData: false,
                        data: {
                               _token: "{{ csrf_token() }}",
                               training_id: trainingId,
                               training_year_id:trainingYearId,            
                            },

                         beforeSend: function() {
                                App.blockUI({
                                    boxed: true,
                                    zIndex: 20000,
                                });
                        },  
                        success: function (res) {                      
                              $('#showContent').html(res.html);
                              App.unblockUI();
                              
                            
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {

                        }
                    });
                     
                
               }else{
                   
               }
          
        })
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
                        url: "{{route('trainingSetup.save')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        beforeSend: function() {
                                App.blockUI({
                                    boxed: true,
                                    zIndex: 20000,
                                });
                        },
                        success: function (res) {
                            toastr.success(res, '@lang("english.TRAINING_SETUP_SAVED_SUCCESSFULLY")', options);
                            
                            setTimeout(() => {
                                   $("#trainingId").trigger('change');  
                            }, 1000);
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            }else if(jqXhr.status ==422){

                                 var errors = jqXhr.responseJSON.errors;
                                $('.error-message').remove();

                                 $.each(errors, function(field, messages) {
                                    var errorHtml = '<div class="error-message text-danger help-block">' + messages.join('<br>') + '</div>';
                                    document.getElementById(`${field}-error`).innerHTML=errorHtml;
                                });

                            }
                            
                            
                            else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            App.unblockUI();
                        }
                    });
                }

            });

        });
    });
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>

@stop
