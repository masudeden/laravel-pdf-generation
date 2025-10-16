@extends('layouts.default')

@section('content')

 <!-- BEGIN CONTENT BODY-->

  <div class="page-content">
       <!-- BEGIN PORTLET-->
        @include('includes.flash')
        <!-- END PORTLET-->
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-badge"></i>{{ __('english.UPAZILA_LEVEL_QUOTA')  }} @lang('english.SETUP')
                        </div>
                    </div>
                    <div class="portlet-body">
                          {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
                      
                      {{-- Filter Area --}}
                          <div class="row">
 
                                <div class="form-group col-md-3">
                                    <label class="control-label col-md-5" for="trainingYearId">@lang('english.TRAINING_YEAR') :</label>
                                    <div class="col-md-7 ">
                                        <div class="control-label pull-left"> <strong> {{$activeTrainingYear->title}} </strong>
                                            {!! Form::hidden('training_year_id', $activeTrainingYear->id,['id'=>'trainingYearId']) !!}
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group col-md-3">
                                        <label class="col-md-4 control-label">{{ __('english.TRAINING') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('training_id', $annualTrainingList->prepend(trans('english.SELECT_TRAINING_OPT'),'0'), Request::get('training_id'), ['class' => 'form-control dopdownselect', 'id' => 'trainingId']) }}             
                                        </div>
                                </div>
                                                      
                                <div id="showPhases" class="display-none form-group col-md-3">
                                        <label class="col-md-4 control-label">{{ __('english.PHASE') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8" id="showPhaseDropDownList">
                                        </div>
                                </div>
                                   
                                <div id="showDistricts" class="display-none form-group col-md-3">
                                        <label class="col-md-4 control-label">{{ __('english.DISTRICT') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8" id="showDistrictDropDownList">
                                        </div>
                                </div>
                                 
                          </div>

                        {{-- District Content Area --}}

                        <div class="row container-fluid margin-top-20 ">
                              
                            <div id="showUpazilaData"> </div>

                        </div>
                        {!! Form::close() !!} 
                    
                    
                     </div>
                 
                </div>
            </div>
        </div>

  </div>
 <!-- END CONTENT BODY -->

 <!--Start JS -->

 <script type="text/javascript">

    $(function(){
      
         $("#trainingId").on('change',function(){
               $("#showDistrict").html('');
               let trainingId =$(this).val();
               let trainingYearId =$("#trainingYearId").val();
               if(trainingId !=0){
                     $.ajax({
                                url: "{{route('getPhase')}}",
                                type: "POST",
                                datatype: 'json',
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
                                    $('#showPhaseDropDownList').html(res.html);
                                    if(res.html.length !==0){       
                                        $('#showPhases').removeClass('display-none');
                                              
                                    }else{
                                        $('#showPhases').addClass('display-none');
                                          getDistrict();
                                               
                                    }
                                    App.unblockUI();
                                    
                                    
                                },
                                error: function (jqXhr, ajaxOptions, thrownError) {

                                }
                     });
                 }
         });

        $(document).on('change',"#phaseId",function(){
            $("#showDistrict").html('');
            let trainingYearId =$("#trainingYearId").val();
            let trainingId =$("#trainingId").val();
            let phaseId=$(this).val();

            if(trainingId!= 0 && phaseId!= 0){
              getDistrict();
            }      
        });

        function getDistrict(){

             $.ajax({
                                url: "{{route('getDistrict')}}",
                                type: "POST",
                                datatype: 'json',
                                data: {
                                    _token: "{{ csrf_token() }}",          
                                    },

                                beforeSend: function() {
                                        App.blockUI({
                                            boxed: true,
                                            zIndex: 20000,
                                        });
                                },  
                                success: function (res) {                      
                                    $('#showDistrictDropDownList').html(res.html);
                                    if(res.html.length !==0){       
                                        $('#showDistricts').removeClass('display-none');
                                              
                                    }else{
                                        $('#showDistricts').addClass('display-none');
                                                                                       
                                    }
                                    App.unblockUI();
                                    
                                    
                                },
                                error: function (jqXhr, ajaxOptions, thrownError) {

                                }
                     });

            
        }

        $(document).on('change',"#districtId",function(){
            let trainingYearId =$("#trainingYearId").val();
            let trainingId =$("#trainingId").val();
            let phaseId=$("#phaseId").val();
            let districtId=$(this).val();


            var options = {
                            closeButton: true,
                            debug: false,
                            positionClass: "toast-bottom-right",
                            onclick: null
                        };

             if(trainingId !=0){
                     $.ajax({
                                url: "{{route('upazilaLevelQuota.getUpazilaData')}}",
                                type: "POST",
                                datatype: 'json',
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    training_year_id:trainingYearId,            
                                    training_id: trainingId,
                                    phase_id:phaseId,
                                    district_id:districtId,
                                    },

                                beforeSend: function() {
                                        App.blockUI({
                                            boxed: true,
                                            zIndex: 20000,
                                        });
                                },  
                                success: function (res) {                      
                      
                                    if(res.html.length !==0){       
                                        $('#showUpazilaData').html(res.html);
                                              
                                    }else{
                                                                      
                                    }
                                    App.unblockUI();
                                    
                                    
                                },
                                error: function (jqXhr, ajaxOptions, thrownError) {

                                   if(jqXhr.status =='401'){
                                     toastr.error(jqXhr.responseJSON.message, '', options);

                                   }else{
                                     toastr.error('Error', 'Something went wrong', options);
                                
                                   }
                                     App.unblockUI();

                                }
                     });
                 }
            
        });

        $(document).on('click',"#editAll",function(){
            $(this).addClass('display-none');
            $(".show-quota-input").removeClass('display-none');
            $(".view-only-quota").addClass('display-none');
            $("#saveBtnGroup").removeClass('display-none');
        });

         $(document).on('click',"#cancelAll,#saveAll",function(){
             $("#saveBtnGroup").addClass('display-none');
            $(".show-quota-input").addClass('display-none');
            $(".view-only-quota").removeClass('display-none');
            $("#editAll").removeClass('display-none');
            let elementId = $(this).attr("id");
      
        });

        $(document).on('click',"#saveAll",function(){
            let trainingYearId =$("#trainingYearId").val();
            let trainingId =$("#trainingId").val();
            let phaseId=$("#phaseId").val();
            let districtId=$("#districtId").val();
            // Submitting Form Data after click save all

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
                        url: "{{route('upazilaLevelQuota.saveQuota')}}",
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
                            toastr.success(res, '@lang("english.UPAZILA_LEVEL_QUOTA") '+' @lang("english.UPDATED_SUCCESSFULLY")', options);  
                            
                            $("#districtId").trigger('change'); 
                            App.unblockUI();
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                toastr.error(jqXhr.responseJSON.message, '', options);

                            } else if (jqXhr.status ==401){
                                 toastr.error(jqXhr.responseJSON.message, '', options);
                               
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


@endsection

