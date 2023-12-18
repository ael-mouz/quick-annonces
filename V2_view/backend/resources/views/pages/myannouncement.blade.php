@extends('layouts.app')

@section('title', 'Mes annonces')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="qa-page-title">Mes annonces</h1>
        <a href="{{ route('create_announcement') }}" class="btn btn-primary">+ Déposer une annonce</a>
    </div>
    @if ($announcement->isEmpty())
        @include('components.announcement.empty', [
            'title' => "Vous n'avez pas encore d'annonce",
            'text' => 'Déposez votre première annonce gratuitement.',
        ])
    @else
        @include('pages.announcement._table', ['actions' => ['edit', 'delete']])
    @endif
@endsection
