{{-- <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des Matchs</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f5f6fa; margin:0; padding:20px; }
    h1 { text-align:center; margin-bottom:20px; }
    .btn-add { background:#28a745; color:#fff; padding:10px 16px; border:none; border-radius:6px; cursor:pointer; transition:0.3s; text-decoration:none; display:inline-block; margin-bottom:20px; }
    .btn-add:hover { background:#1e7e34; }
    .game-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }
    .game-card:hover { transform: translateY(-3px); }
    .teams { font-size:18px; font-weight:bold; }
    .status { color:#555; }
    .btn { padding:8px 14px; border:none; border-radius:6px; cursor:pointer; }
    .btn-details { background:#007bff; color:#fff; }
    .btn-details:hover { background:#0056b3; }
  </style>
</head>
<body>
  <h1>Liste des Matchs</h1>

  <a href="{{ route('game.create') }}" class="btn-add">Ajouter un match</a>

  @foreach ($games as $game)
    <div class="game-card">
      <div class="teams">
        {{ $game->homeTeam->name }} ({{ $game->home_score ?? 0 }})
        vs
        {{ $game->awayTeam->name }} ({{ $game->away_score ?? 0 }})
      </div>
      <p>Date : {{ $game->match_date }}</p>
      <p>Lieu : {{ $game->venue ?? 'Non défini' }}</p>
      <p class="status">Statut : {{ $game->status ?? 'En attente' }}</p>
      <a href="{{ route('game.show', $game) }}"><button class="btn btn-details">Détails</button></a>
    </div>
  @endforeach

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Matchs | Listing</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#0b1220;--card:#121a2b;--muted:#8ea0c0;--text:#eaf1ff;--border:#243049;--accent:#1f7cff;--success:#23a36d}
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0e1526);color:var(--text);font-family:Inter,system-ui,Arial,sans-serif}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border)}
    .nav{max-width:1200px;margin:auto;display:flex;align-items:center;justify-content:space-between;padding:14px 18px}
    main{max-width:1200px;margin:28px auto;padding:0 16px}
    .actions{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px}
    .btn{border:1px solid var(--border);background:var(--success);color:#fff;padding:10px 14px;border-radius:12px;text-decoration:none}
    .grid{display:grid;grid-template-columns:repeat( auto-fit, minmax(280px,1fr) );gap:16px}
    .game-card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:18px;transition:.2s}
    .game-card:hover{transform:translateY(-3px)}
    .teams{font-size:18px;font-weight:700;margin-bottom:6px}
    .muted{color:var(--muted)}
    .btn-details{display:inline-block;margin-top:10px;background:var(--accent);border-radius:10px;padding:8px 12px;color:#fff;text-decoration:none}
    .score{font-weight:800}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <div>AmiirFoot • Matchs</div>
    <a class="btn" style="background:transparent;border:1px solid var(--border);color:var(--text)" href="{{ url()->previous() }}">← Retour</a>
  </div>
</header>

<main>
  <div class="actions">
    <a href="{{ route('game.create') }}" class="btn">➕ Ajouter un match</a>
  </div>

  <div class="grid">
    @foreach ($games as $game)
    <div class="game-card">
      <div class="teams">
        {{ $game->homeTeam->name }} <span class="score">({{ $game->home_score ?? 0 }})</span>
        vs
        {{ $game->awayTeam->name }} <span class="score">({{ $game->away_score ?? 0 }})</span>
      </div>
      <div class="muted">Date : {{ $game->match_date }}</div>
      <div class="muted">Lieu : {{ $game->venue ?? 'Non défini' }}</div>
      <div class="muted">Statut : {{ $game->status ?? 'En attente' }}</div>
      <a href="{{ route('game.show', $game) }}" class="btn-details">Détails</a>
    </div>
    @endforeach
  </div>
</main>
</body>
</html>