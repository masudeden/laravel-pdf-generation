@if ($address == 'present')
    {!! Form::select('union_id_p', $unionList, Request::get('union_id_p'), [
        'class' => 'form-control js-source-states',
        'id' => 'unionIdp',
    ]) !!}
@elseif(($address == 2) || ($address == 3))
    {{-- for union and ward platoon --}}
    {{ Form::select('pl_union_id', $unionList, Request::get('pl_union_id'), ['class' => 'form-control dopdownselect', 'id' => 'plUnionId']) }}
@else
    {{ Form::select('union_id', $unionList, Request::get('union_id'), ['class' => 'form-control dopdownselect', 'id' => 'unionId']) }}
@endif
