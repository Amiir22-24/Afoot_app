{{-- <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Equipes de Football</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f6fa;
      margin: 0;
      padding: 0;
    }

    /* ---------- HEADER ---------- */
    header {
      background: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 40px;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    header .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    header .logo img {
      height: 40px;
    }

    header .actions {
      display: flex;
      gap: 15px;
    }

    header .actions button {
      padding: 8px 14px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      transition: 0.3s;
    }

    .btn-login {
      background: #007bff;
      color: #fff;
    }
    .btn-login:hover {
      background: #0056b3;
    }

    .btn-add {
      background: #28a745;
      color: #fff;
    }
    .btn-add:hover {
      background: #1e7e34;
    }

    .btn-match {
      background: #17a2b8;
      color: #fff;
    }
    .btn-match:hover {
      background: #117a8b;
    }

    /* ---------- CONTAINER & CARDS ---------- */
    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      max-width: 1200px;
      width: 100%;
      margin: 40px auto;
      padding: 0 20px;
    }

    .card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100px;
      height: 100px;
      object-fit: contain;
      margin-bottom: 15px;
    }

    .card h3 {
      margin: 10px 0 5px;
      font-size: 18px;
      color: #333;
    }

    .card p {
      font-size: 14px;
      margin: 3px 0;
      color: #555;
    }

    .card .buttons {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-top: 12px;
    }

    .card button {
      padding: 10px 15px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      transition: background 0.3s;
    }

    .btn-details {
      background: #007bff;
      color: #fff;
    }
    .btn-details:hover {
      background: #0056b3;
    }

    .btn-edit {
      background: #ffc107;
      color: #000;
    }
    .btn-edit:hover {
      background: #e0a800;
    }

    .btn-delete {
      background: #dc3545;
      color: #fff;
    }
    .btn-delete:hover {
      background: #b02a37;
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header>
    <div class="logo">
      <img src="{{ asset('Liga.jpeg') }}" alt="Logo Championnat">
      <h2>La Liga</h2>
    </div>

    <div class="actions">
      <!-- Bouton Liste des Matchs (visible pour tous) -->
      <a href="{{ route('game.index') }}">
        <button class="btn-match">Liste des matchs</button>
      </a>

      @auth
        <!-- Utilisateur connecté -->
        <a href="{{ route('team.create') }}">
          <button class="btn-add">Ajouter une équipe</button>
        </a>

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
          @csrf
          <button type="submit" class="btn-logout">Déconnexion</button>
        </form>
      @endauth

      @guest
        <!-- Utilisateur non connecté -->
        <a href="{{ route('login') }}">
          <button class="btn-login">Se connecter</button>
        </a>
      @endguest
    </div>
  </header>

  <!-- CONTAINER -->
  <div class="container">
    @foreach ($teams as $team)
      <div class="card">
        <img src="{{ asset('storage/'.$team->logo) }}" alt="{{ $team->name }}">
        <h3>{{ $team->name }}</h3>
        <p>Année de création: {{ $team->year }}</p>
        <p>Nombre de joueurs: {{ $team->players_count }} joueurs</p>
        <div class="buttons">
          <a href="{{ route('player.index', ['team_id' => $team->id]) }}">
              <button class="btn-details">Détails de l'équipe</button>
          </a>
          @if (session('logged_in'))
            <button class="btn-edit">Modifier</button>
            <button class="btn-delete">Supprimer</button>
          @endif
        </div>
      </div>
    @endforeach
  </div>

</body>
</html> --}}

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Equipes de Football</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f6fa;
      margin: 0;
      padding: 0;
    }

    /* ---------- HEADER ---------- */
    header {
      background: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 40px;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    header .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    header .logo img {
      height: 40px;
    }

    header .actions {
      display: flex;
      gap: 15px;
    }

    header .actions button {
      padding: 8px 14px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      transition: 0.3s;
    }

    .btn-login {
      background: #007bff;
      color: #fff;
    }
    .btn-login:hover {
      background: #0056b3;
    }

    .btn-add {
      background: #28a745;
      color: #fff;
    }
    .btn-add:hover {
      background: #1e7e34;
    }

    .btn-match {
      background: #17a2b8;
      color: #fff;
    }
    .btn-match:hover {
      background: #117a8b;
    }

    .btn-logout {
      background: #6c757d;
      color: #fff;
    }
    .btn-logout:hover {
      background: #5a6268;
    }

    /* ---------- CONTAINER & CARDS ---------- */
    .container {
      display: grid;
      grid-template-columns: repeat(4, 1fr); /* 4 colonnes fixes */
      gap: 20px;
      max-width: 1200px;
      width: 100%;
      margin: 40px auto;
      padding: 0 20px;
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .container {
        grid-template-columns: repeat(3, 1fr);
      }
    }
    @media (max-width: 768px) {
      .container {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 480px) {
      .container {
        grid-template-columns: 1fr;
      }
    }

    .card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100px;
      height: 100px;
      object-fit: contain;
      margin-bottom: 15px;
    }

    .card h3 {
      margin: 10px 0 5px;
      font-size: 18px;
      color: #333;
    }

    .card p {
      font-size: 14px;
      margin: 3px 0;
      color: #555;
    }

    .card .buttons {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-top: 12px;
    }

    .card button {
      padding: 10px 15px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      transition: background 0.3s;
    }

    .btn-details {
      background: #007bff;
      color: #fff;
    }
    .btn-details:hover {
      background: #0056b3;
    }

    .btn-edit {
      background: #ffc107;
      color: #000;
    }
    .btn-edit:hover {
      background: #e0a800;
    }

    .btn-delete {
      background: #dc3545;
      color: #fff;
    }
    .btn-delete:hover {
      background: #b02a37;
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header>
    <div class="logo">
      <img src="{{ asset('Liga.png') }}" alt="Logo Championnat">
      <h2>La Liga</h2>
    </div>

    <div class="actions">
      <!-- Bouton Liste des Matchs -->
      <a href="{{ route('game.index') }}">
        <button class="btn-match">Liste des matchs</button>
      </a>

      @auth
        <!-- Utilisateur connecté -->
        <a href="{{ route('team.create') }}">
          <button class="btn-add">Ajouter une équipe</button>
        </a>

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
          @csrf
          <button type="submit" class="btn-logout">Déconnexion</button>
        </form>
      @endauth

      @guest
        <!-- Utilisateur non connecté -->
        <a href="{{ route('login') }}">
          <button class="btn-login">Se connecter</button>
        </a>
      @endguest
    </div>
  </header>

  <!-- CONTAINER -->
  <div class="container">
    @foreach ($teams as $team)
      <div class="card">
        <img src="{{ asset('storage/'.$team->logo) }}" alt="{{ $team->name }}">
        <h3>{{ $team->name }}</h3>
        <p>Année de création: {{ $team->year }}</p>
        <p>Nombre de joueurs: {{ $team->players_count }} joueurs</p>
        <div class="buttons">
          <a href="{{ route('player.index', ['team_id' => $team->id]) }}">
            <button class="btn-details">Détails de l'équipe</button>
          </a>

          @auth
            <a href="{{ route('team.edit', $team->id) }}">
              <button class="btn-edit">Modifier</button>
            </a>

            <form action="{{ route('team.destroy', $team->id) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-delete" onclick="return confirm('Voulez-vous vraiment supprimer cette équipe ?')">
                Supprimer
              </button>
            </form>
          @endauth
        </div>
      </div>
    @endforeach
  </div>

</body>
</html>