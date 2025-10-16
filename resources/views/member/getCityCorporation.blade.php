@if ($address == 'present')
    {!! Form::select('city_corporation_id_p', $cityCorporationList, Request::get('city_corporation_id_p'), [
        'class' => 'form-control js-source-states',
        'id' => 'cityCorporationIdp',
    ]) !!}
@else
    {{ Form::select('city_corporation_id', $cityCorporationList, Request::get('city_corporation_id'), ['class' => 'form-control dopdownselect', 'id' => 'cityCorporationId']) }}
@endif
