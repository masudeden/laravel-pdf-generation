<div>

    <div class="row container-fluid">

        <div>
            <h5 class="text-bold m-2">@lang('english.TOTAL_TRAINEE_QUOTA') : {{ $totalTraineeQuota }}</h5>
        </div>

    </div>

    <div class="row container-fluid">
               
                <div id="saveBtnGroup" class="display-none">
                    <div class="btn-group" id="saveAll">
                        <button  type="button" class="btn btn-success">
                            <i class="fa fa-save"></i> @lang('english.SAVE_ALL')
                        </button>
                    </div>

                    <div class="btn-group" id="cancelAll">
                        <button  type="button" class="btn btn-danger">
                            <i class="fas fa-times"></i> @lang('english.CANCEL')
                        </button>
                    </div>
                </div>
          

            <div class="btn-group" id="editAll">
                <button  type="button" class="btn btn-success">
                    <i class="fa fa-edit"></i> @lang('english.EDIT_ALL')
                </button>
            </div>
    </div>
                    

   <div id="showTable" >
        <table class="table table-bordered table-hover table-striped" id="districtQuotaTable">

            <thead>

                <tr>
                        <th>@lang("english.SL_NO")</th>
                        <th>@lang("english.DISTRICT")</th>
                        <th>@lang("english.NUMBER_OF_TRAINEE")</th>
                </tr>

            </thead>

            <tbody >
                @foreach ($districtList as $id => $district  )
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$district->name}}</td>
                  
                            <td>  
                                <div class="display-none show-quota-input"><input name={{ "quotas[".$district->id."]" }} type="number" class="form-control total-input" value="{{$previousQuota[$district->id] ?? null}}" min="0"></div>
                                <div class="view-only-quota"> {{$previousQuota[$district->id] ?? ''}}</div>  
                            </td>
                        
                    </tr> 
                @endforeach
            </tbody>

               <tfoot>
                <tr >
                    <td colspan="2">@lang('english.TOTAL')</td>
                    <td id="calculateTotalQuota" >{{ $totalAssignedQuota }}</td>
                </tr>
            </tfoot>
        </table>
   </div>
        
                    

</div>

<script type="text/javascript">
  $(function(){

         $("#districtQuotaTable").DataTable({
                paging: false,
                scrollCollapse: true,
                scrollY: '450px',      
            });

        $(document).on('keyup',".total-input",function(){

            let maximum = {{ Js::from($totalTraineeQuota) }};
            let calculativeTotal =0;
            $( ".total-input" ).each(function( index ) {
                let inputValue = parseInt($(this).val());
                    if(! isNaN(inputValue)){
                     calculativeTotal += inputValue ;
                    }
            });
            if(calculativeTotal > maximum){
                 $('#saveAll').find($(":button")).prop('disabled', true);
            }else{
                  $('#saveAll').find($(":button")).prop('disabled', false);
            }
            $(".dataTables_scrollFoot #calculateTotalQuota").text(calculativeTotal);
        });



  });

</script>
