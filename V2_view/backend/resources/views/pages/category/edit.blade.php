@extends('layouts.app')

@section('title', 'Modifier la catégorie')

@section('content')
    <div class="qa-card p-4 qa-form">
        <form action="{{ route('update_category', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('components.sidebar.menu-title', ['title' => 'Modifier la catégorie'])
            @include('pages.category._form')
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('show_category') }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
@endsection
