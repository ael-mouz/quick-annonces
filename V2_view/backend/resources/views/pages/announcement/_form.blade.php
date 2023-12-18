@php $ann = $announcement ?? null; @endphp
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="title">Titre</label>
        <input id="title" type="text" name="title" class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $ann?->title) }}" maxlength="255" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="category">Catégorie</label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            <option value="" disabled @selected(!old('category', $ann?->category))>Choisir…</option>
            @foreach ($category->groupBy('cat') as $cat => $subs)
                <optgroup label="{{ ucfirst($cat) }}">
                    @foreach ($subs as $sub)
                        <option value="{{ $sub->id }}" @selected(old('category', $ann?->category) == $sub->id)>{{ $sub->sub_cat }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="city">Ville</label>
        <select id="city" name="city" class="form-select @error('city') is-invalid @enderror" required>
            <option value="" disabled @selected(!old('city', $ann?->city))>Choisir…</option>
            @foreach ($city as $ct)
                <option value="{{ $ct->id }}" @selected(old('city', $ann?->city) == $ct->id)>{{ $ct->name }}</option>
            @endforeach
        </select>
        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="description">Description</label>
        <textarea id="description" name="description" rows="5"
            class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $ann?->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="price">Prix (DH)</label>
        <input id="price" type="number" min="0" step="0.01" name="price"
            class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $ann?->price) }}" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="email">Email de contact</label>
        <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $ann?->email ?? auth()->user()->email) }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="phone">Téléphone</label>
        <input id="phone" type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
            value="{{ old('phone', $ann?->phone ?? auth()->user()->phone) }}">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Photos <span class="text-muted fw-normal">(1 à 5, la première est la photo principale)</span></label>
        <div class="qa-file-grid">
            @foreach (\App\Models\Announcement::PICTURES as $i => $field)
                @php $current = $ann && $ann->{$field} ? \App\Models\Announcement::pictureUrl($ann->{$field}) : null; @endphp
                <div class="qa-file @error($field) is-invalid @enderror">
                    <label for="{{ $field }}" class="qa-file-drop">
                        <img src="{{ $current ?? asset('img/placeholder.svg') }}" alt="" data-preview="{{ $field }}"
                            class="{{ $current ? 'has-image' : '' }}">
                        <span>{{ $i === 0 ? 'Photo principale' . (!$ann ? ' *' : '') : 'Photo ' . ($i + 1) }}</span>
                    </label>
                    <input id="{{ $field }}" type="file" name="{{ $field }}" accept="image/*" class="visually-hidden"
                        data-preview-input="{{ $field }}" @required($i === 0 && !$ann)>
                    @error($field)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    @if ($current && $i > 0)
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="checkbox" name="remove_pictures[]"
                                value="{{ $field }}" id="remove_{{ $field }}">
                            <label class="form-check-label small" for="remove_{{ $field }}">Retirer</label>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="form-text">JPG, PNG, GIF ou WEBP, 4 Mo maximum par photo.</div>
    </div>
</div>

@push('scripts')
    <script>
        document.querySelectorAll('[data-preview-input]').forEach(function(input) {
            input.addEventListener('change', function() {
                const img = document.querySelector('[data-preview="' + input.dataset.previewInput + '"]');
                if (input.files && input.files[0]) {
                    img.src = URL.createObjectURL(input.files[0]);
                    img.classList.add('has-image');
                }
            });
        });
    </script>
@endpush
