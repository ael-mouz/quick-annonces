<form method="POST" action="{{ route('login') }}">
    @csrf
    @include('components.sidebar.menu-title', ['title' => 'Se connecter'])
    <div class="mb-2">
        <label for="login-username" class="visually-hidden">Nom d'utilisateur ou email</label>
        <input id="login-username" type="text" class="form-control" name="username" value="{{ old('username') }}"
            placeholder="Nom d'utilisateur ou email" autocomplete="username" required>
    </div>
    <div class="mb-2">
        <label for="login-password" class="visually-hidden">Mot de passe</label>
        <input id="login-password" type="password" class="form-control" name="password" placeholder="Mot de passe"
            autocomplete="current-password" required>
    </div>
    <div class="d-flex align-items-center justify-content-between gap-2">
        <div class="form-check m-0">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Se souvenir</label>
        </div>
        <button type="submit" class="btn btn-primary">Connexion</button>
    </div>
    <p class="small text-muted mt-3 mb-0">Pas encore de compte ? <a href="{{ route('home') }}#register">Inscrivez-vous</a></p>
</form>
