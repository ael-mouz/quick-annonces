<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Erreur du serveur · Quick Annonces</title>
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center">
    <div class="qa-card qa-empty m-3" style="max-width: 480px">
        <a href="{{ url('/announcements') }}"><img src="{{ asset('img/logo.png') }}" alt="Quick Annonces" style="width: 200px; opacity: 1"></a>
        <h1 class="qa-page-title mt-2">500 · Erreur du serveur</h1>
        <p class="mt-2">Une erreur est survenue. Réessayez dans un instant.</p>
        <a href="{{ url('/announcements') }}" class="btn btn-primary">Retour aux annonces</a>
    </div>
</body>
</html>
