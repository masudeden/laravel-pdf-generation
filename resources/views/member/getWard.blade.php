@if ($address == 'present')
    {!! Form::select('ward_id_p', $wardList, Request::get('ward_id_p'), [
        'class' => 'form-control js-source-states',
        'id' => 'wardIdp',
    ]) !!}
@elseif ($address == 3)
    {{ Form::select('pl_ward_id', $wardList, Request::get('pl_ward_id'), ['class' => 'form-control dopdownselect', 'id' => 'plWardId']) }}
@else
    {{ Form::select('ward_id', $wardList, Request::get('ward_id'), ['class' => 'form-control dopdownselect', 'id' => 'wardId']) }}
@endif
