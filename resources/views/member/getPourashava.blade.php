@if ($address == 'present')
    {!! Form::select('pourashava_id_p', $pourashavaList, Request::get('pourashava_id_p'), [
        'class' => 'form-control js-source-states',
        'id' => 'pourashavaIdp',
    ]) !!}
@else
    {{ Form::select('pourashava_id', $pourashavaList, Request::get('pourashava_id'), ['class' => 'form-control dopdownselect', 'id' => 'pourashavaId']) }}
@endif
