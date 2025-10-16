@if ($pourashavaType == 'permanent')
    <select name="pourashava_id" id="pourashavaId" class="form-control js-source-states">
        @foreach ($pourashavaList as $id => $name)
            <option value="{{ $id }}"
                {{ old('pourashava_id', $newCreatedPourashavaId ?? null) == $id ? 'selected' : '' }}>
                {{ $name }}
            </option>
        @endforeach
    </select>
@elseif ($pourashavaType == 'present')
    <select name="pourashava_id_p" id="pourashavaIdp" class="form-control js-source-states">
        @foreach ($pourashavaList as $id => $name)
            <option value="{{ $id }}"
                {{ old('pourashava_id_p', $newCreatedPourashavaId ?? null) == $id ? 'selected' : '' }}>
                {{ $name }}
            </option>
        @endforeach
    </select>
@endif
