@if ($districtType == 'permanent')
    {{ Form::select('upazila_id', $upazilaList, old('upazila_id', $newCreatedUpazilaId ?? null), ['class' => 'form-control js-source-states', 'id' => 'upazilaId']) }}
@elseif($districtType == 'present')
    {{ Form::select('upazila_id_p', $upazilaList, old('upazila_id_p', $newCreatedUpazilaId ?? null), ['class' => 'form-control js-source-states', 'id' => 'upazilaIdp']) }}
@endif
