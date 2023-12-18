@extends('layouts.app')

@section('title', 'Déposer une annonce')

@section('content')
    <div class="qa-card p-4 qa-form" style="max-width: 820px">
        <form action="{{ route('store_announcement') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('components.sidebar.menu-title', ['title' => 'Déposer votre annonce'])
            @include('pages.announcement._form')
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ url()->previous() }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary">Publier l'annonce</button>
            </div>
        </form>
    </div>
@endsection
