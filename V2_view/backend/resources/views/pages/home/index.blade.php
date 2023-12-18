@extends('layouts.app', ['showSteps' => true])

@section('title', 'Bienvenue')

@section('content')
    @include('components.auth.register')
@endsection
