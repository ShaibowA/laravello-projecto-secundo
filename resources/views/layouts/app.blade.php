<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Répertoire Téléphonique</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="container mt-4">
<nav class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        @php
            $currentUser = App\Models\User::find(session('user_id'));
            $isAdminPage = request()->routeIs('admin.*');
        @endphp
    </div>
    
    <div class="d-flex align-items-center gap-3">
        <span class="text-muted">Connecté : {{ session('user_name') }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Déconnexion</button>
        </form>
    </div>
</nav>

    @yield('content')
</body>

</html>