<div class="qa-card p-4" id="register">
    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        @include('components.sidebar.menu-title', ['title' => 'Créer un compte'])
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="username">Nom d'utilisateur</label>
                <input id="username" type="text" class="form-control @error('username') is-invalid @enderror"
                    name="username" value="{{ old('username') }}" autocomplete="off" required>
                @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="first_name">Prénom</label>
                <input id="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror"
                    name="first_name" value="{{ old('first_name') }}" required>
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="last_name">Nom</label>
                <input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror"
                    name="last_name" value="{{ old('last_name') }}" required>
                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                    name="email" value="{{ old('email') }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password">Mot de passe</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" autocomplete="new-password" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" type="password" class="form-control" name="password_confirmation"
                    autocomplete="new-password" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="phone">Téléphone</label>
                <input id="phone" type="tel" class="form-control @error('phone') is-invalid @enderror"
                    name="phone" value="{{ old('phone') }}" placeholder="06XXXXXXXX" required>
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="gender">Sexe</label>
                <select id="gender" class="form-select @error('gender') is-invalid @enderror" name="gender" required>
                    <option value="" disabled @selected(!old('gender'))>Choisir…</option>
                    <option value="Homme" @selected(old('gender') === 'Homme')>Homme</option>
                    <option value="Femme" @selected(old('gender') === 'Femme')>Femme</option>
                </select>
                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
            </div>
        </div>
    </form>
</div>
