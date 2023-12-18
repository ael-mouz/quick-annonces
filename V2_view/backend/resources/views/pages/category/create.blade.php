@extends('layouts.app')

@section('title', 'Ajouter une catégorie')

@section('content')
    <div class="qa-card p-4 qa-form">
        <form action="{{ route('store_category') }}" method="POST">
            @csrf
            @include('components.sidebar.menu-title', ['title' => 'Ajouter une catégorie'])
            @include('pages.category._form')
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('show_category') }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </div>
        </form>
    </div>
@endsection
