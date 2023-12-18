<div class="side-bar" id="side-bar">
    @guest
        <div class="qa-panel" id="login">
            @include('components.auth.login')
        </div>
    @else
        <div class="qa-panel">
            @include('components.sidebar.menu-title', ['title' => 'Mon espace'])
            <ul class="qa-menu">
                <li><a href="{{ route('my_announcement') }}" class="{{ request()->routeIs('my_announcement') ? 'active' : '' }}">Mes annonces</a></li>
                <li><a href="{{ route('create_announcement') }}" class="{{ request()->routeIs('create_announcement') ? 'active' : '' }}">Déposer une annonce</a></li>
            </ul>
        </div>
    @endguest

    <div class="qa-panel d-none d-lg-block">
        @include('components.sidebar.menu-title', ['title' => 'Catégories'])
        <ul class="qa-menu">
            <li><a href="{{ route('announcement') }}" class="{{ request()->routeIs('announcement') ? 'active' : '' }}">Toutes les annonces</a></li>
            @foreach (\App\Models\Category::GROUP_LABELS as $slug => $label)
                <li><a href="{{ route($slug . '_announcements') }}" class="{{ request()->routeIs($slug . '_announcements') ? 'active' : '' }}">{{ $label }}</a></li>
            @endforeach
        </ul>
    </div>
</div>
