{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    
    <div class="container">
    <h2>Ajouter un but pour le match {{ $game->homeTeam->name }} vs {{ $game->awayTeam->name }}</h2>

    <form action="{{ route('goal.store', $game->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="player_id" class="form-label">Joueur</label>
            <select name="player_id" id="player_id" class="form-select" required>
                @foreach($players as $player)
                    <option value="{{ $player->id }}">{{ $player->name }} ({{ $player->team->name }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="minute" class="form-label">Minute du but</label>
            <input type="number" name="minute" id="minute" class="form-control" min="1" max="120" required>
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>
</div>

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Ajouter un But | {{ $game->homeTeam->name }} vs {{ $game->awayTeam->name }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#0b1220;--card:#121a2b;--muted:#8ea0c0;--text:#eaf1ff;--border:#243049;--success:#23a36d}
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0e1526);color:var(--text);font-family:Inter}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border)}
    .nav{max-width:900px;margin:auto;display:flex;justify-content:space-between;align-items:center;padding:14px 18px}
    main{max-width:720px;margin:28px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px}
    label{display:block;color:var(--muted);margin:14px 0 6px;font-weight:600}
    select,input{width:100%;background:#0f1729;border:1px solid var(--border);border-radius:12px;color:var(--text);padding:12px}
    .btn{margin-top:18px;padding:12px 16px;border-radius:12px;border:0;background:var(--success);color:#fff;cursor:pointer}
    .btn:hover{opacity:.95;transform:translateY(-1px)}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <div>AmiirFoot • Buts</div>
    <a class="btn" style="background:transparent;border:1px solid var(--border)" href="{{ url()->previous() }}">← Retour</a>
  </div>
</header>

<main>
  <div class="card">
    <h2>Ajouter un but — {{ $game->homeTeam->name }} vs {{ $game->awayTeam->name }}</h2>

    <form action="{{ route('goal.store', $game->id) }}" method="POST">
      @csrf
      <label for="player_id">Joueur</label>
      <select name="player_id" id="player_id" required>
        @foreach($players as $player)
          <option value="{{ $player->id }}">{{ $player->name }} ({{ $player->team->name }})</option>
        @endforeach
      </select>

      <label for="minute">Minute du but</label>
      <input type="number" name="minute" id="minute" min="1" max="120" required>

      <button type="submit" class="btn">Enregistrer</button>
    </form>
  </div>
</main>
</body>
</html>