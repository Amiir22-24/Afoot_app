{{-- <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Détails du Match</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f6fa; padding:20px; }
    h1 { text-align:center; margin-bottom:30px; }
    .card { max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1); }
    .teams { font-size:20px; font-weight:bold; margin-bottom:10px; text-align:center; }
    p { margin:8px 0; font-size:16px; }
    .back-btn { display:block; margin:20px auto; text-align:center; text-decoration:none; padding:10px 16px; background:#007bff; color:#fff; border-radius:6px; transition:0.3s; }
    .back-btn:hover { background:#0056b3; }
  </style>
</head>
<body>

<h3>Buts du match</h3>
@if($game->goals->count())
    <ul>
        @foreach($game->goals as $goal)
            <li>
                {{ $goal->minute }}’ - 
                {{ $goal->player->name }} ({{ $goal->team->name }})
                
                <form action="{{ route('goals.destroy', [$game, $goal]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">🗑 Supprimer</button>
                </form>
            </li>
        @endforeach
    </ul>
@else
    <p>Aucun but enregistré pour ce match.</p>
@endif

<b>
    <a href="{{ route('goal.create', $game) }}">Ajouter un but pour le match :</a>
   <h2>{{ $game->homeTeam->name ?? 'Equipe manquante' }} vs 
    {{ $game->awayTeam->name ?? 'Equipe manquante' }}</h2>
</b>

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Détails Match</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#0b1220;--card:#121a2b;--muted:#8ea0c0;--text:#eaf1ff;--border:#243049;--accent:#1f7cff;--danger:#ef4444;--success:#23a36d}
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0e1526);color:var(--text);font-family:Inter}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border)}
    .nav{max-width:1000px;margin:auto;display:flex;justify-content:space-between;align-items:center;padding:14px 18px}
    main{max-width:900px;margin:28px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px;margin-bottom:16px}
    .teams{font-size:22px;font-weight:800;text-align:center;margin:0 0 12px}
    .muted{color:var(--muted)}
    ul{margin:0;padding-left:18px}
    li{margin:8px 0}
    .btn{border:1px solid var(--border);background:#101a2d;color:var(--text);padding:8px 12px;border-radius:10px;text-decoration:none}
    .btn:hover{transform:translateY(-1px)}
    .btn-success{background:var(--success);border-color:transparent;color:#fff}
    .btn-danger{background:transparent;border-color:#3b2430;color:#ffb4b4}
    form{display:inline}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <div>AmiirFoot • Match</div>
    <a class="btn" href="{{ url()->previous() }}">← Retour</a>
  </div>
</header>

<main>
  <div class="card">
    <h2 class="teams">{{ $game->homeTeam->name ?? 'Equipe manquante' }} vs {{ $game->awayTeam->name ?? 'Equipe manquante' }}</h2>
    <p class="muted" style="text-align:center">Date : {{ $game->match_date }} • Lieu : {{ $game->venue ?? 'Non défini' }}</p>
  </div>

  <div class="card">
    <h3>Buts du match</h3>

    @if($game->goals->count())
      <ul>
        @foreach($game->goals as $goal)
          <li>
            {{ $goal->minute }}’ — <strong>{{ $goal->player->name }}</strong> ({{ $goal->team->name }})
            <form action="{{ route('goals.destroy', [$game, $goal]) }}" method="POST" onsubmit="return confirm('Supprimer ce but ?');" style="margin-left:8px">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger">🗑 Supprimer</button>
            </form>
          </li>
        @endforeach
      </ul>
    @else
      <p>Aucun but enregistré pour ce match.</p>
    @endif

    <div style="margin-top:12px">
      <a class="btn btn-success" href="{{ route('goal.create', $game) }}">➕ Ajouter un but</a>
    </div>
  </div>
</main>
</body>
</html>