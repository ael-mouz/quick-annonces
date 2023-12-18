@php $current = old('cat', isset($category) ? mb_strtolower($category->cat) : null); @endphp
<div class="mb-3">
    <label class="form-label" for="cat">Catégorie principale</label>
    <select id="cat" name="cat" class="form-select @error('cat') is-invalid @enderror" required>
        @foreach ($groups as $slug => $value)
            <option value="{{ $value }}" @selected($current === $value)>{{ $labels[$slug] }}</option>
        @endforeach
    </select>
    @error('cat')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label" for="sub_cat">Sous-catégorie</label>
    <input id="sub_cat" type="text" name="sub_cat" class="form-control @error('sub_cat') is-invalid @enderror"
        value="{{ old('sub_cat', $category->sub_cat ?? '') }}" required>
    @error('sub_cat')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label" for="description">Description</label>
    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror"
        required>{{ old('description', $category->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
