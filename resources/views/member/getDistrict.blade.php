@if ($address == 'present')
    {!! Form::select('district_id_p', $districtList, Request::get('district_id_p'), [
        'class' => 'form-control js-source-states',
        'id' => 'districtIdp',
    ]) !!}
@else
    {{ Form::select('district_id', $districtList, Request::get('district_id'), ['class' => 'form-control dopdownselect', 'id' => 'districtId']) }}
@endif
