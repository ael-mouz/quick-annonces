<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') · @endif Quick Annonces</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}" rel="stylesheet">
</head>

<body>
    @include('components.header-home')
    @include('components.alerts.alert')

    <main class="qa-main container-xxl px-3 px-lg-4 py-4">
        @guest
            @if (!empty($showSteps))
                @include('components.about-us')
            @endif
        @endguest

        <div class="row g-4">
            <aside class="col-lg-3 order-2 order-lg-1">
                @if (auth()->check() && auth()->user()->isAdmin())
                    @include('components.sidebar.sidebar-admin')
                @else
                    @include('components.sidebar.sidebar-member')
                @endif
            </aside>
            <div class="col-lg-9 order-1 order-lg-2" id="content">
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="qa-footer py-3 mt-4">
        <div class="container-xxl px-3 px-lg-4 d-flex flex-wrap justify-content-between gap-2">
            <span>© {{ date('Y') }} Quick Annonces · Achetez - Vendez en un Click</span>
            <a href="{{ route('announcement') }}" class="text-white">Toutes les annonces</a>
        </div>
    </footer>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        setTimeout(function() {
            document.querySelectorAll('.qa-toasts .alert').forEach(function(alert) {
                alert.style.opacity = '0';
                setTimeout(function() { alert.remove(); }, 300);
            });
        }, 5000);
    </script>
    @stack('scripts')
</body>

</html>
