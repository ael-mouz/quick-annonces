@extends('layouts.app')

@section('title', 'Gestion des villes')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="qa-page-title">Gestion des villes</h1>
        <a href="{{ route('create_city') }}" class="btn btn-primary">+ Ajouter une ville</a>
    </div>
    @if ($city->isEmpty())
        @include('components.announcement.empty', ['title' => 'Aucune ville'])
    @else
        <div class="qa-card overflow-hidden">
            <div class="table-responsive">
                <table class="table qa-table">
                    <thead>
                        <tr>
                            <th>Ville</th>
                            <th>Code postal</th>
                            <th>Annonces</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($city as $ct)
                            <tr>
                                <td class="fw-semibold">{{ $ct->name }}</td>
                                <td>{{ $ct->zip_code }}</td>
                                <td>{{ $ct->announcements_count }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('edit_city', $ct->id) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                                    <form action="{{ route('delete_city', $ct->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Supprimer cette ville ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-4">{{ $city->links('vendor.pagination.bootstrap-5') }}</div>
    @endif
@endsection
