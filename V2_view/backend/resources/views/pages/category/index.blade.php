@extends('layouts.app')

@section('title', 'Gestion des catégories')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="qa-page-title">Gestion des catégories</h1>
        <a href="{{ route('create_category') }}" class="btn btn-primary">+ Ajouter une catégorie</a>
    </div>
    @if ($category->isEmpty())
        @include('components.announcement.empty', ['title' => 'Aucune catégorie'])
    @else
        <div class="qa-card overflow-hidden">
            <div class="table-responsive">
                <table class="table qa-table">
                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th>Sous-catégorie</th>
                            <th>Description</th>
                            <th>Annonces</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($category as $cat)
                            <tr>
                                <td><span class="qa-badge">{{ ucfirst($cat->cat) }}</span></td>
                                <td class="fw-semibold">{{ $cat->sub_cat }}</td>
                                <td class="text-muted">{{ $cat->description }}</td>
                                <td>{{ $cat->announcements_count }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('edit_category', $cat->id) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                                    <form action="{{ route('delete_category', $cat->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Supprimer cette catégorie ?')">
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
        <div class="d-flex justify-content-center mt-4">{{ $category->links('vendor.pagination.bootstrap-5') }}</div>
    @endif
@endsection
