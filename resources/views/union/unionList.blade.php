@if($unionType == 'permanent')
    {{ Form::select('union_id', $unionList, old('union_id', $newCreatedUnionId ?? null), ['class' => 'form-control js-source-states', 'id' => 'unionId']) }}
@elseif($unionType == 'present')
    {{ Form::select('union_id_p', $unionList, old('union_id_p', $newCreatedUnionId ?? null), ['class' => 'form-control js-source-states', 'id' => 'unionIdp']) }}
@endif
