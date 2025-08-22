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
    <h2>Détails du Joueur</h2>
    <p><strong>Nom :</strong> {{ $player->name }}</p>
    <p><strong>Âge :</strong> {{ $player->age ?? '-' }}</p>
    <p><strong>Position :</strong> {{ $player->position ?? '-' }}</p>
    <p><strong>Équipe :</strong> {{ $player->team->name }}</p>
    @if($player->photo)
        <p><strong>Photo :</strong></p>
        <img src="{{ asset('storage/' . $player->photo) }}" alt="Photo" width="150">
    @endif
    <a href="{{ route('player.edit', $player->id) }}">Modifier</a>
    <form action="{{ route('player.destroy', $player->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">Supprimer</button>
    </form>
</div>

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $player->name }} | Profil Joueur</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#0b1220;--card:#121a2b;--muted:#8ea0c0;--text:#eaf1ff;--border:#243049;--accent:#1f7cff;--danger:#ef4444}
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0e1526);color:var(--text);font-family:Inter,system-ui,Arial,sans-serif}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border)}
    .nav{max-width:1000px;margin:auto;display:flex;align-items:center;justify-content:space-between;padding:14px 18px}
    main{max-width:900px;margin:28px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px}
    .grid{display:grid;grid-template-columns:160px 1fr;gap:18px}
    .photo{width:160px;height:160px;border-radius:14px;object-fit:cover;border:1px solid var(--border);background:#0a1323}
    .label{color:var(--muted);font-weight:600;margin-bottom:4px}
    .field{margin-bottom:10px}
    .row{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}
    .btn{appearance:none;border:1px solid var(--border);background:#101a2d;color:var(--text);padding:10px 14px;border-radius:12px;cursor:pointer;text-decoration:none}
    .btn:hover{transform:translateY(-1px)}
    .btn-primary{background:var(--accent);border-color:transparent}
    .btn-danger{background:transparent;border-color:#3b2430;color:#ffb4b4}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <div>AmiirFoot • Joueurs</div>
    <a class="btn" href="{{ url()->previous() }}">← Retour</a>
  </div>
</header>

<main>
  <div class="card">
    <div class="grid">
      <div>
        @if($player->photo)
          <img class="photo" src="{{ asset('storage/' . $player->photo) }}" alt="Photo {{ $player->name }}">
        @endif
      </div>
      <div>
        <div class="field"><div class="label">Nom</div>{{ $player->name }}</div>
        <div class="field"><div class="label">Âge</div>{{ $player->age ?? '-' }}</div>
        <div class="field"><div class="label">Position</div>{{ $player->position ?? '-' }}</div>
        <div class="field"><div class="label">Équipe</div>{{ $player->team->name }}</div>

        <div class="row">
          <a class="btn btn-primary" href="{{ route('player.edit', $player->id) }}">✏️ Modifier</a>
          <form action="{{ route('player.destroy', $player->id) }}" method="POST" onsubmit="return confirm('Supprimer ce joueur ?');">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑 Supprimer</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
</body>
</html>