@extends('layouts.app')

@section('title', 'Validation des annonces')

@section('content')
    <h1 class="qa-page-title mb-3">Annonces en attente de validation</h1>
    @if ($announcement->isEmpty())
        @include('components.announcement.empty', [
            'title' => 'Aucune annonce en attente',
            'text' => 'Toutes les annonces ont été traitées.',
        ])
    @else
        @include('pages.announcement._table', ['actions' => ['validate', 'delete'], 'showOwner' => true])
    @endif
@endsection
