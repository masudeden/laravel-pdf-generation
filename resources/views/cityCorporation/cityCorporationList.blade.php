@if ($cityCorporationType == 'permanent')
    <select name="city_corporation_id" id="cityCorporationId" class="form-control js-source-states">
        @foreach ($cityCorporationList as $id => $name)
            <option value="{{ $id }}"
                {{ old('city_corporation_id', $newCreatedCityCorporationId ?? null) == $id ? 'selected' : '' }}>
                {{ $name }}
            </option>
        @endforeach
    </select>
@elseif ($cityCorporationType == 'present')
    <select name="city_corporation_id_p" id="cityCorporationIdp" class="form-control js-source-states">
        @foreach ($cityCorporationList as $id => $name)
            <option value="{{ $id }}"
                {{ old('city_corporation_id_p', $newCreatedCityCorporationId ?? null) == $id ? 'selected' : '' }}>
                {{ $name }}
            </option>
        @endforeach
    </select>
@endif
