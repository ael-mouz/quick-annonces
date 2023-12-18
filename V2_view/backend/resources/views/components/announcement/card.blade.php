<a href="{{ route('show_announcement', $ann->id) }}" class="listing-card">
    <img class="listing-card-img" src="{{ $ann->cover_url }}" alt="{{ $ann->title }}" loading="lazy">
    <div class="listing-card-body">
        <span class="qa-badge align-self-start">{{ $ann->categoryRelation?->sub_cat }}</span>
        <h3 class="listing-card-title">{{ $ann->title }}</h3>
        <span class="listing-price">@money($ann->price)</span>
        <div class="listing-meta">
            <span>{{ $ann->cityRelation?->name }}</span>
            <span>{{ $ann->created_at?->format('d/m/Y') }}</span>
        </div>
    </div>
</a>
