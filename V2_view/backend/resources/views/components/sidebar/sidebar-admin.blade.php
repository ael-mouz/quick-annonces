@php
    $items = [
        ['announcement', 'Accueil'],
        ['my_announcement', 'Mes annonces'],
        ['create_announcement', 'Déposer une annonce'],
        ['validate_announcement_page', 'Validation des annonces'],
        ['show_city', 'Gestion des villes'],
        ['show_category', 'Gestion des catégories'],
        ['show_users', 'Gestion des membres'],
        ['delete_announcements_page', 'Gestion des annonces'],
    ];
@endphp
<div class="side-bar" id="side-bar">
    <div class="qa-panel">
        @include('components.sidebar.menu-title', ['title' => 'Menu'])
        <ul class="qa-menu">
            @foreach ($items as [$route, $label])
                <li><a href="{{ route($route) }}" class="{{ request()->routeIs($route) ? 'active' : '' }}">{{ $label }}</a></li>
            @endforeach
        </ul>
    </div>
</div>
