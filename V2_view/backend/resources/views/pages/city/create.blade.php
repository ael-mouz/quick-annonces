@extends('layouts.app')

@section('title', 'Ajouter une ville')

@section('content')
    <div class="qa-card p-4 qa-form">
        <form action="{{ route('store_city') }}" method="POST">
            @csrf
            @include('components.sidebar.menu-title', ['title' => 'Ajouter une ville'])
            @include('pages.city._form')
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('show_city') }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </div>
        </form>
    </div>
@endsection
