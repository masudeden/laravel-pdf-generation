@if ($address == 'present')
    {!! Form::select('thana_id_p', $thanaList, Request::get('thana_id_p'), [
        'class' => 'form-control js-source-states',
        'id' => 'thanaIdp',
    ]) !!}
@else
    {{ Form::select('thana_id', $thanaList, Request::get('thana_id'), ['class' => 'form-control dopdownselect', 'id' => 'thanaId']) }}
@endif
