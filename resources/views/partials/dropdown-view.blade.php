{{-- <x-common.dropdown :name="$name" :list="$list"  :id-name="$idName" :selected-id="$selectedId">


</x-common.dropdown> --}}


   @fragment('phase-dropdown')

      {{ Form::select('phase_id', $list, false, ['class' => 'form-control dopdownselect', 'id' =>"phaseId"]) }} 

   @endfragment

   @fragment('session-dropdown')

     {{ Form::select('session_id', $list, false, ['class' => 'form-control dopdownselect', 'id' =>"sessionId"]) }} 

   @endfragment

   @fragment('range-dropdown')
         {{ Form::select('range_id', $list, false, ['class' => 'form-control js-source-states', 'id' =>"rangeId"]) }} 
   
   @endfragment

   @fragment('district-dropdown')
         {{ Form::select('district_id', $list, false, ['class' => 'form-control js-source-states', 'id' =>"districtId"]) }} 
   
   @endfragment

   @fragment('upazila-dropdown')
         {{ Form::select('upazila_id', $list, false, ['class' => 'form-control js-source-states', 'id' =>"upazilaId"]) }} 
   
   @endfragment

   @fragment('union-dropdown')
         {{ Form::select('union_id', $list, false, ['class' => 'form-control js-source-states', 'id' =>"unionId"]) }} 
   
   @endfragment

