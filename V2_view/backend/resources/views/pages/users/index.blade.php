@extends('layouts.app')

@section('title', 'Gestion des membres')

@section('content')
    <h1 class="qa-page-title mb-3">Gestion des membres</h1>
    @if ($users->isEmpty())
        @include('components.announcement.empty', ['title' => 'Aucun membre'])
    @else
        <div class="qa-card overflow-hidden">
            <div class="table-responsive">
                <table class="table qa-table">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Nom complet</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Sexe</th>
                            <th>Rôle</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="fw-semibold">{{ $user->username }}</td>
                                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td class="text-nowrap">(+212) {{ ltrim($user->phone, '0') }}</td>
                                <td>{{ $user->gender }}</td>
                                <td>
                                    <span class="qa-badge {{ $user->isAdmin() ? 'qa-badge-warning' : '' }}">
                                        {{ $user->isAdmin() ? 'Admin' : 'Membre' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Supprimer ce membre et ses annonces ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-4">{{ $users->links('vendor.pagination.bootstrap-5') }}</div>
    @endif
@endsection
