@php
    $groups = \App\Models\Category::GROUP_LABELS;
    $currentGroup = request()->route('group') ?? request()->route()?->defaults['group'] ?? null;
@endphp
<header>
    <div class="qa-topbar py-2">
        <div class="container-xxl px-3 px-lg-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                @auth
                    <strong>{{ auth()->user()->isAdmin() ? "Panneau d'administration" : 'Espace membre' }}</strong>
                @else
                    <strong>Nouveau !</strong> Créez un compte aujourd'hui pour déposer votre annonce gratuitement !
                @endauth
            </div>
            <div class="d-flex align-items-center gap-4">
                @auth
                    <span class="d-inline-flex align-items-center gap-2">
                        <img src="{{ asset('img/user.svg') }}" alt="">
                        Bienvenue <strong>{{ auth()->user()->username }}</strong>
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit"><img src="{{ asset('img/lock.svg') }}" alt=""> Se déconnecter</button>
                    </form>
                @else
                    <a href="{{ route('home') }}#register"><img src="{{ asset('img/user.svg') }}" alt=""> Créer un compte</a>
                    <a href="{{ route('home') }}#login"><img src="{{ asset('img/lock.svg') }}" alt=""> Se connecter</a>
                @endauth
            </div>
        </div>
    </div>

    <div class="qa-header">
        <div class="container-xxl px-3 px-lg-4 py-3">
            <div class="row align-items-center g-3">
                <div class="col-6 col-md-3">
                    <a href="{{ route('announcement') }}">
                        <img class="logo" src="{{ asset('img/logo.png') }}" alt="Quick Annonces">
                    </a>
                </div>
                <div class="col-6 col-md-3 order-md-3 text-end">
                    <a href="{{ route('create_announcement') }}" class="qa-cta">
                        <span class="qa-cta-icon"><img src="{{ asset('img/cart.svg') }}" alt=""></span>
                        <span class="qa-cta-label">DÉPOSER VOTRE <strong>ANNONCE</strong></span>
                    </a>
                </div>
                <div class="col-12 col-md-6 order-md-2">
                    <form action="{{ route('announcement') }}" method="GET" class="qa-search" role="search">
                        <div class="input-group">
                            <input type="search" class="form-control" placeholder="Que recherchez-vous ?"
                                name="search" value="{{ request('search') }}" aria-label="Rechercher">
                            <button type="submit" class="btn btn-primary">Chercher</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl px-3 px-lg-4 pt-3">
        <nav class="qa-nav" aria-label="Catégories">
            <a href="{{ route('announcement') }}"
                class="{{ request()->routeIs('announcement') ? 'active' : '' }}">Accueil</a>
            @foreach ($groups as $slug => $label)
                <a href="{{ route($slug . '_announcements') }}"
                    class="{{ $currentGroup === $slug ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</header>
