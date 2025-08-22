{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
.container { max-width: 900px; margin: auto; padding: 20px; }
.player-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
.player-table th, .player-table td { border: 1px solid #ddd; padding: 10px; text-align: center; }
.player-table th { background-color: #f4f4f4; }
.btn { display: inline-block; padding: 8px 12px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; }
.btn:hover { background-color: #0056b3; }
</style>
</head>
<body>
    
    <div class="container">
    <h2>Liste des Joueurs</h2>
    <a href="{{ route('player.create') }}" class="btn btn-primary">Ajouter un Joueur</a>
    <table class="player-table">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Nom</th>
                <th>Âge</th>
                <th>Position</th>
                <th>Équipe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($players as $player)
            <tr>
                <td>
                    @if($player->photo)
                        <img src="{{ asset('storage/' . $player->photo) }}" alt="Photo" width="50">
                    @endif
                </td>
                <td>{{ $player->name }}</td>
                <td>{{ $player->age ?? '-' }}</td>
                <td>{{ $player->position ?? '-' }}</td>
                <td>{{ $player->team->name }}</td>
                <td>
                    <a href="{{ route('player.show', $player->id) }}">Voir</a>
                    <a href="{{ route('player.edit', $player->id) }}">Modifier</a>
                    <form action="{{ route('player.destroy', $player->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Joueurs | Listing</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#0b1220;--card:#121a2b;--muted:#8ea0c0;--text:#eaf1ff;--border:#243049;--accent:#1f7cff;--success:#23a36d;--danger:#ef4444}
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0e1526);color:var(--text);font-family:Inter,system-ui,Arial,sans-serif}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border)}
    .nav{max-width:1200px;margin:auto;display:flex;align-items:center;justify-content:space-between;padding:14px 18px}
    .brand{font-weight:800}
    main{max-width:1200px;margin:28px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:18px}
    .title{margin:0 0 14px}
    .actions{display:flex;gap:10px;flex-wrap:wrap;margin:10px 0 18px}
    .btn{border:1px solid var(--border);background:#101a2d;color:var(--text);padding:10px 14px;border-radius:12px;text-decoration:none;display:inline-flex;align-items:center;gap:8px}
    .btn:hover{transform:translateY(-1px)}
    .btn-primary{background:var(--success);border-color:transparent}
    table{width:100%;border-collapse:collapse;overflow:hidden;border-radius:14px;border:1px solid var(--border)}
    th,td{padding:12px;border-bottom:1px solid var(--border);text-align:left}
    th{color:var(--muted);font-weight:600;background:#0f1729}
    tr:hover td{background:#0f1930}
    .photo{width:44px;height:44px;border-radius:10px;object-fit:cover;border:1px solid var(--border);background:#0a1323}
    .chip{display:inline-block;padding:6px 10px;border:1px solid var(--border);border-radius:999px;color:var(--muted);font-size:12px}
    .row-actions a,.row-actions form{display:inline-block;margin-right:6px}
    .link{color:var(--accent);text-decoration:none}
    .link:hover{text-decoration:underline}
    @media(max-width:800px){
      .hide-sm{display:none}
      th,td{font-size:14px}
    }
  </style>
</head>
<body>
<header>
  <div class="nav">
    <div class="brand">AmiirFoot • Joueurs</div>
    <a class="btn" href="{{ url()->previous() }}">← Retour</a>
  </div>
</header>

<main>
  <div class="card">
    <h2 class="title">Liste des Joueurs</h2>
    <div class="actions">
      <a href="{{ route('player.create') }}" class="btn btn-primary">➕ Ajouter un Joueur</a>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Photo</th>
            <th>Nom</th>
            <th class="hide-sm">Âge</th>
            <th>Position</th>
            <th>Équipe</th>
            <th style="width:210px">Actions</th>
          </tr>
        </thead>
        <tbody>
        @foreach($players as $player)
          <tr>
            <td>
              @if($player->photo)
                <img class="photo" src="{{ asset('storage/' . $player->photo) }}" alt="Photo {{ $player->name }}">
              @else
                <span class="chip">Aucune photo</span>
              @endif
            </td>
            <td>{{ $player->name }}</td>
            <td class="hide-sm">{{ $player->age ?? '-' }}</td>
            <td>{{ $player->position ?? '-' }}</td>
            <td>{{ $player->team->name }}</td>
            <td class="row-actions">
              <a class="link" href="{{ route('player.show', $player->id) }}">Voir</a>
              <a class="link" href="{{ route('player.edit', $player->id) }}">Modifier</a>
              <form action="{{ route('player.destroy', $player->id) }}" method="POST" onsubmit="return confirm('Supprimer ce joueur ?');" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="link" style="background:none;border:none;padding:0;cursor:pointer">Supprimer</button>
              </form>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  </div>
</main>
</body>
</html>