<div class="mb-3">
    <label class="form-label" for="name">Nom de la ville</label>
    <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $city->name ?? '') }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label" for="zip_code">Code postal</label>
    <input id="zip_code" type="number" min="0" name="zip_code" class="form-control @error('zip_code') is-invalid @enderror"
        value="{{ old('zip_code', $city->zip_code ?? '') }}" required>
    @error('zip_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
