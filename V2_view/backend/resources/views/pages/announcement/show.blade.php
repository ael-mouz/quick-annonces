@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('announcement') }}">Annonces</a></li>
            <li class="breadcrumb-item">{{ $announcement->categoryRelation?->sub_cat }}</li>
            <li class="breadcrumb-item active" aria-current="page">{{ $announcement->title }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="qa-card p-3">
                @php $pictures = $announcement->picture_urls ?: [$announcement->cover_url]; @endphp
                <img id="gallery-main" class="qa-gallery-main" src="{{ $pictures[0] }}" alt="{{ $announcement->title }}">
                @if (count($pictures) > 1)
                    <div class="qa-gallery-thumbs">
                        @foreach ($pictures as $i => $url)
                            <button type="button" class="{{ $i === 0 ? 'active' : '' }}" data-src="{{ $url }}"
                                aria-label="Photo {{ $i + 1 }}">
                                <img src="{{ $url }}" alt="">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="qa-card p-4 mt-4">
                <h2 class="h5 mb-3">Description</h2>
                <p class="mb-0" style="white-space: pre-line">{{ $announcement->description }}</p>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="qa-card p-4">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="qa-badge">{{ $announcement->categoryRelation?->sub_cat }}</span>
                    @include('components.announcement.status', ['ann' => $announcement])
                </div>
                <h1 class="h3 mb-2">{{ $announcement->title }}</h1>
                <div class="listing-price fs-3 mb-3">@money($announcement->price)</div>
                <dl class="qa-contact mb-0">
                    <dt>Ville</dt>
                    <dd>{{ $announcement->cityRelation?->name }}</dd>
                    <dt>Publiée le</dt>
                    <dd>{{ $announcement->created_at?->format('d/m/Y') }}</dd>
                    <dt>Vendeur</dt>
                    <dd>{{ $announcement->username }}</dd>
                </dl>
                <div class="d-grid gap-2 mt-3">
                    <a href="mailto:{{ $announcement->email }}?subject={{ rawurlencode('Annonce : ' . $announcement->title) }}"
                        class="btn btn-primary">Contacter par email</a>
                    @if ($announcement->phone)
                        <a href="tel:{{ $announcement->phone }}" class="btn btn-outline-primary">Appeler {{ $announcement->phone }}</a>
                    @endif
                </div>

                @if ($announcement->canBeManagedBy(auth()->user()))
                    <hr>
                    <div class="d-flex gap-2">
                        <a href="{{ route('edit_announcements', $announcement->id) }}" class="qa-action qa-action-edit qa-action-lg flex-grow-1">Modifier</a>
                        <form action="{{ route('delete_announcements', $announcement->id) }}" method="POST" class="flex-grow-1"
                            onsubmit="return confirm('Supprimer cette annonce ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="qa-action qa-action-delete qa-action-lg w-100">Supprimer</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <h2 class="h5 mt-5 mb-3">Annonces similaires</h2>
        <div class="row g-3">
            @foreach ($related as $ann)
                <div class="col-sm-6 col-xl-3">
                    @include('components.announcement.card', ['ann' => $ann])
                </div>
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.qa-gallery-thumbs button').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.getElementById('gallery-main').src = btn.dataset.src;
                document.querySelectorAll('.qa-gallery-thumbs button').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });
    </script>
@endpush
