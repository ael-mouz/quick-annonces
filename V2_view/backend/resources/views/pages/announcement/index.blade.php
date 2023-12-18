@extends('layouts.app', ['showSteps' => true])

@section('title', $title)

@section('content')
    @php
        $baseRoute = $group ? $group . '_announcements' : 'announcement';
        $groupCategories = $group
            ? $category->filter(fn ($c) => mb_strtolower($c->cat) === \App\Models\Category::GROUPS[$group])
            : $category;
    @endphp

    <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
        <div>
            <h1 class="qa-page-title">{{ $title }}</h1>
            <p class="text-muted mb-0">
                {{ $announcement->total() }} {{ $announcement->total() > 1 ? 'annonces' : 'annonce' }}
                @if (request('search'))
                    pour « {{ request('search') }} »
                @endif
            </p>
        </div>
    </div>

    <form action="{{ route($baseRoute) }}" method="GET" class="qa-card p-3 mb-4">
        @if (request('search'))
            <input type="hidden" name="search" value="{{ request('search') }}">
        @endif
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="category">Catégorie</label>
                <select id="category" name="category" class="form-select">
                    <option value="">Toutes</option>
                    @foreach ($groupCategories->groupBy('cat') as $cat => $subs)
                        <optgroup label="{{ ucfirst($cat) }}">
                            @foreach ($subs as $sub)
                                <option value="{{ $sub->id }}" @selected(request('category') == $sub->id)>{{ $sub->sub_cat }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="city">Ville</label>
                <select id="city" name="city" class="form-select">
                    <option value="">Toutes</option>
                    @foreach ($city as $ct)
                        <option value="{{ $ct->id }}" @selected(request('city') == $ct->id)>{{ $ct->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-4 order-md-2">
                <label class="form-label" for="min_price">Prix min (DH)</label>
                <input id="min_price" type="number" min="0" name="min_price" class="form-control"
                    value="{{ request('min_price') }}">
            </div>
            <div class="col-6 col-md-4 order-md-3">
                <label class="form-label" for="max_price">Prix max (DH)</label>
                <input id="max_price" type="number" min="0" name="max_price" class="form-control"
                    value="{{ request('max_price') }}">
            </div>
            <div class="col-md-4 order-md-1">
                <label class="form-label" for="sort">Trier par</label>
                @php $sortValue = request('sort', 'created_at') . '|' . request('order', 'desc'); @endphp
                <select id="sort" class="form-select" onchange="const [s,o]=this.value.split('|');this.form.sort.value=s;this.form.order.value=o;">
                    <option value="created_at|desc" @selected($sortValue === 'created_at|desc')>Plus récentes</option>
                    <option value="created_at|asc" @selected($sortValue === 'created_at|asc')>Plus anciennes</option>
                    <option value="price|asc" @selected($sortValue === 'price|asc')>Prix croissant</option>
                    <option value="price|desc" @selected($sortValue === 'price|desc')>Prix décroissant</option>
                    <option value="title|asc" @selected($sortValue === 'title|asc')>Titre (A-Z)</option>
                </select>
                <input type="hidden" name="sort" value="{{ request('sort', 'created_at') }}">
                <input type="hidden" name="order" value="{{ request('order', 'desc') }}">
            </div>
            <div class="col-md-4 order-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">Filtrer</button>
            </div>
        </div>
        @if (request()->hasAny(['search', 'category', 'city', 'min_price', 'max_price']))
            <div class="mt-2">
                <a href="{{ route($baseRoute) }}" class="small">Réinitialiser les filtres</a>
            </div>
        @endif
    </form>

    @if ($announcement->isEmpty())
        @include('components.announcement.empty', [
            'title' => 'Aucune annonce trouvée',
            'text' => 'Essayez une autre recherche ou retirez quelques filtres.',
        ])
    @else
        <div class="row g-3 g-lg-4">
            @foreach ($announcement as $ann)
                <div class="col-sm-6 col-md-4 col-xxl-3">
                    @include('components.announcement.card', ['ann' => $ann])
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $announcement->links('vendor.pagination.bootstrap-5') }}
        </div>
    @endif
@endsection
