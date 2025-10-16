@if ($address == 'present')
    {!! Form::select('upazila_id_p', $upazilaList, Request::get('upazila_id_p'), [
        'class' => 'form-control js-source-states',
        'id' => 'upazilaIdp',
    ]) !!}
@else
    {{ Form::select('upazila_id', $upazilaList, Request::get('upazila_id'), ['class' => 'form-control dopdownselect', 'id' => 'upazilaId']) }}
@endif
