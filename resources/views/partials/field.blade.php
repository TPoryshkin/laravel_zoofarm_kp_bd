{{-- $name, $label, $type, $value, $options (для select) --}}
<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    @if($type === 'select')
        <select class="form-select" name="{{ $name }}" id="{{ $name }}">
            @if($nullable ?? false)<option value="">—</option>@endif
            @foreach($options as $k => $v)
                <option value="{{ $k }}" @selected((string) old($name, $value) === (string) $k)>{{ $v }}</option>
            @endforeach
        </select>
    @else
        <input class="form-control" type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $value) }}" @if($type==='number') step="any" @endif>
    @endif
</div>
