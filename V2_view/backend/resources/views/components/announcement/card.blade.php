<a href="{{ route('show_announcement', $ann->id) }}" class="ad-card">
    <img class="ad-card-img" src="{{ $ann->cover_url }}" alt="{{ $ann->title }}" loading="lazy">
    <div class="ad-card-body">
        <span class="qa-badge align-self-start">{{ $ann->categoryRelation?->sub_cat }}</span>
        <h3 class="ad-card-title">{{ $ann->title }}</h3>
        <span class="ad-price">@money($ann->price)</span>
        <div class="ad-meta">
            <span>{{ $ann->cityRelation?->name }}</span>
            <span>{{ $ann->created_at?->format('d/m/Y') }}</span>
        </div>
    </div>
</a>
