@extends('layouts.app')

@section('title', 'Gestion des annonces')

@section('content')
    <h1 class="qa-page-title mb-3">Gestion des annonces</h1>
    @if ($announcement->isEmpty())
        @include('components.announcement.empty', ['title' => 'Aucune annonce'])
    @else
        @include('pages.announcement._table', ['actions' => ['edit', 'delete'], 'showOwner' => true])
    @endif
@endsection
