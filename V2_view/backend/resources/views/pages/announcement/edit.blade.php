@extends('layouts.app')

@section('title', 'Modifier l\'annonce')

@section('content')
    <div class="qa-card p-4 qa-form" style="max-width: 820px">
        <form action="{{ route('update_announcement', $announcement->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('components.sidebar.menu-title', ['title' => 'Modifier votre annonce'])
            @unless (auth()->user()->isAdmin())
                <p class="small text-muted">Après modification, l'annonce sera de nouveau vérifiée par un administrateur.</p>
            @endunless
            @include('pages.announcement._form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('my_announcement') }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
@endsection
