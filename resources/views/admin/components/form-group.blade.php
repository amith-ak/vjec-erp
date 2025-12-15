<div class="col-sm-6 mb-3 form-group">
    <label for="{{ $id }}" class="form-label">{{ $label }}@if($required)<span class="text-danger">*</span>@endif</label>
    <input type="{{ $type }}" class="form-control" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" {{ $required ? 'required' : '' }}>
    @error($name)
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>