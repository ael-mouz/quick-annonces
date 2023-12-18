@extends('layouts.app')

@section('title', 'Modifier la ville')

@section('content')
    <div class="qa-card p-4 qa-form">
        <form action="{{ route('update_city', $city->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('components.sidebar.menu-title', ['title' => 'Modifier la ville'])
            @include('pages.city._form')
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('show_city') }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
@endsection
