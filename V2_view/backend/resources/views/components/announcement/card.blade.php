<a href="{{ route('show_announcement', $ann->id) }}" class="listing-card">
    <div class="listing-card-media">
        <img class="listing-card-img" src="{{ $ann->thumb_url }}" alt="{{ $ann->title }}" loading="lazy">
        <span class="qa-badge">{{ $ann->categoryRelation?->sub_cat }}</span>
    </div>
    <div class="listing-card-body">
        <h3 class="listing-card-title">{{ $ann->title }}</h3>
        <span class="listing-price">@money($ann->price)</span>
        <div class="listing-meta">
            <span class="meta-city">{{ $ann->cityRelation?->name }}</span>
            <span class="meta-date">{{ $ann->created_at?->format('d/m/Y') }}</span>
        </div>
    </div>
</a>
