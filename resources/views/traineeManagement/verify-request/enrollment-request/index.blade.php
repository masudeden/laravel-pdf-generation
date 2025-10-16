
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
                            <i class="icon-badge"></i>{{ trans('english.ENROLLMENT_REQUEST') }}
                        </div>
                    </div>
                    <div class="portlet-body">
                        <div class="row">
                            <!-- Begin Filter-->

                        

                        </div>

                        <div class="table-responsive margin-top-20">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ trans('english.SL_NO') }}</th>
                                        <th>{{ trans('english.TRAINING_YEAR') }}</th>
                                        <th class='text-center'>{{ trans('english.TRAINING') }}</th>
                                        <th class="text-center">{{ trans('english.PHASE') }}</th>
                                        <th class="text-center">{{ trans('english.TOTAL_TRAINEE') }}</th>
                                        <th class="text-center">{{ trans('english.FORWARD_DATE') }}</th>
                                        <th class="text-center">{{ trans('english.FORWARDED_BY') }}</th>
                                         <th class='text-center'>{{ trans('english.ACTION') }}</th>
                               
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!$requestList->isEmpty())

                                    @php
                                        $i=1;
                                    @endphp
                                       
                                     @foreach ( $requestList as  $trainings)

                                         @foreach ($trainings as $request )

                                           <tr>
                                                 <td>{{ $i++}}</td>
                                                <td>{{  $trainingYearList[$request['training_year_id']]}}</td>
                                                <td>{{ $trainingList[$request['training_id']]}}</td>
                                                <td>{{  $request['phase_id']? $phaseList[$request['phase_id']]:'' }}</td>
                                                <td>{{  $request['total_trainee']}}</td>
                                                <td>{{  $request['forward_date']}}</td>
                                                <td>{{  App\Models\User::find($request['forwarded_by'])->full_name}}</td>

                                                <td>

                                                                <button class="btn btn-primary btn-xs tooltips" id='listView'

                                                                   data-toggle="modal" data-target="#traineeListModal"
                                                                    data-training_year_id="{{$request['training_year_id']  }}"
                                                                    data-training_id="{{$request['training_id']  }}"
                                                                    data-phase_id="{{$request['phase_id']  }}"
                                                                    data-uavdo_id="{{$request['forwarded_by']  }}"
                                                                    data-placement="top" data-rel="tooltip"
                                                                    data-original-title="View List">
                                                                    <i class='fa fa-eye'></i>
                                                                </button>

                                                                <button class="btn btn-info btn-xs tooltips verify-action" id='approve'
                                                                    data-training_year_id="{{$request['training_year_id']  }}"
                                                                    data-training_id="{{$request['training_id']  }}"
                                                                    data-phase_id="{{$request['phase_id']  }}"
                                                                    data-uavdo_id="{{$request['forwarded_by']  }}"                                                                 
                                                                    data-placement="top" data-rel="tooltip"
                                                                    data-original-title="Approve">
                                                                    <i class='fa fa-check'></i>
                                                                </button>


                                                                <button class="btn btn-danger btn-xs tooltips verify-action" id='revert'
                                                                    data-training_year_id="{{$request['training_year_id']  }}"
                                                                    data-training_id="{{$request['training_id']  }}"
                                                                    data-phase_id="{{$request['phase_id']  }}"
                                                                    data-uavdo_id="{{$request['forwarded_by']  }}"
                                                                    data-placement="top" data-rel="tooltip"
                                                                    data-original-title="Revert">
                                                                    <i class='fas fa-undo'></i>
                                                                </button>

                                                </td>
                                           </tr>         
                                         @endforeach

                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="10">{{ trans('english.EMPTY_DATA') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>

                        </div>
                        <div class="row">
                            <div class="col-md-12">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->

     {{-- Trainee List Modal --}}
    <div id="traineeListModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-full modal-dialog-centered">
            <div class="col-md-12" id="showTraineeListModal">

            </div>
        </div>

    </div>

    <script type="text/javascript">

      $(function(){

         $(document).on("click", '#listView', function(e) {

           e.preventDefault();
           let trainingYearId = $(this).data('training_year_id');
           let trainingId = $(this).data('training_id');
           let phaseId = $(this).data('phase_id');
           let uavdoId = $(this).data('uavdo_id');
            
             $.ajax({
                url: "{{ route('getEnrolledTrainees') }}",
                type: "POST",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    training_year_id: trainingYearId,
                    training_id: trainingId,
                    phase_id: phaseId,
                    uavdo_id: uavdoId,
                },

                success: function(response) {
                    $('#showTraineeListModal').html(''); // blank before load.
                    $('#showTraineeListModal').html(response.html); // load here
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] +
                                '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON
                            .heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '',
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                    App.unblockUI();
                }
            });
        });

        $(document).on("click", '.verify-action', function(e) {
           
           e.preventDefault();
           let method = $(this).attr('id');
           let trainingYearId = $(this).data('training_year_id');
           let trainingId = $(this).data('training_id');
           let phaseId = $(this).data('phase_id');
           let uavdoId = $(this).data('uavdo_id');

           
             var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            swal({
                title: `Are you sure to  ${method} this request?`,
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
                        url: "{{route('updateEnrollmentRequest')}}",
                        type: "POST",
                        datatype: 'json',
                        headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                                training_year_id: trainingYearId,
                                training_id: trainingId,
                                phase_id: phaseId,
                                uavdo_id: uavdoId,
                                action:method,               
                        },
                        beforeSend: function() {
                                App.blockUI({
                                    boxed: true,
                                    zIndex: 20000,
                                });
                        },
                        success: function (res) {
                            toastr.success(res.message,'' ,options);
                            location.reload(true);       
                             App.unblockUI();   
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                toastr.error(jqXhr.responseJSON.message, '', options);

                            } else if (jqXhr.status ==401){
                                 toastr.error(jqXhr.responseJSON.message, '', options);
                               
                            }else if(jqXhr.status ==422){

                                 var errors = jqXhr.responseJSON.errors;
                                 console.log(errors);
                                 $.each(errors, function(field,message ) {
                                     toastr.error(message, '', options);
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

        // $(document).on("click", '#revert', function(e) {
          
        //    let trainingYearId = $(this).data('training_year_id');
        //    let trainingId = $(this).data('training_id');
        //    let phaseId = $(this).data('phase_id');
        //    let uavdoId = $(this).data('uavdo_id');


        //      var options = {
        //         closeButton: true,
        //         debug: false,
        //         positionClass: "toast-bottom-right",
        //         onclick: null
        //     };

        //     swal({
        //         title: 'Are you sure?',
        //         type: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#DD6B55',
        //         confirmButtonText: 'Yes, Save',
        //         cancelButtonText: 'No, Cancel',
        //         closeOnConfirm: true,
        //         closeOnCancel: true
        //     }, function (isConfirm) {
        //         if (isConfirm) {
        //             $.ajax({
        //                 url: "{{route('enrollment.saveEnrollment')}}",
        //                 type: "POST",
        //                 datatype: 'json',
        //                 cache: false,
        //                 contentType: false,
        //                 processData: false,
        //                 data: form_data,
        //                 beforeSend: function() {
        //                         App.blockUI({
        //                             boxed: true,
        //                             zIndex: 20000,
        //                         });
        //                 },
        //                 success: function (res) {
        //                     toastr.success(res, '@lang("english.TRAINING_SETUP_SAVED_SUCCESSFULLY")', options);
        //                     location.reload(true);       
        //                      App.unblockUI();   
        //                 },
        //                 error: function (jqXhr, ajaxOptions, thrownError) {
        //                     if (jqXhr.status == 400) {
        //                         toastr.error(jqXhr.responseJSON.message, '', options);

        //                     } else if (jqXhr.status ==401){
        //                          toastr.error(jqXhr.responseJSON.message, '', options);
                               
        //                     }else if(jqXhr.status ==422){

        //                          var errors = jqXhr.responseJSON.errors;
        //                         $('.error-message').remove();

        //                          $.each(errors, function(field, messages) {
        //                             var errorHtml = '<div class="error-message text-danger help-block">' + messages.join('<br>') + '</div>';
        //                             document.getElementById(`${field}-error`).innerHTML=errorHtml;
        //                         });

        //                     }
                            
                            
        //                     else {
        //                         toastr.error('Error', 'Something went wrong', options);
        //                     }
        //                     App.unblockUI();
        //                 }
        //             });
        //         }

        //     });
        // });






      })
       
       
          
    </script>
@endsection
