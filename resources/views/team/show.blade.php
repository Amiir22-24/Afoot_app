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
    <h2>Détails de l'Équipe</h2>
    <p><strong>Nom :</strong> {{ $team->name }}</p>
    <p><strong>Description :</strong> {{ $team->description }}</p>
    <p><strong>Année de création :</strong> {{ $team->founded }}</p>
    @if($team->logo)
        <p><strong>Logo :</strong></p>
        <img src="{{ asset('storage/' . $team->logo) }}" alt="Logo" width="150">
    @endif
    <a href="{{ route('teams.edit', $team->id) }}">Modifier</a>
    <form action="{{ route('teams.destroy', $team->id) }}" method="POST" style="display:inline;">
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
  <title>Détails Équipe | {{ $team->name }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#0b1220; --card:#121a2b; --muted:#8ea0c0; --text:#eaf1ff;
      --primary:#23a36d; --primary-2:#1e8a5c; --accent:#1f7cff; --danger:#ef4444; --border:#243049;
    }
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0b1220 40%,#0e1526);color:var(--text);font-family:Inter,system-ui,Arial,sans-serif}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border);z-index:99}
    .nav{max-width:1100px;margin:auto;display:flex;align-items:center;justify-content:space-between;padding:14px 18px}
    .brand{font-weight:800;letter-spacing:.3px}
    .pill{padding:8px 12px;border:1px solid var(--border);border-radius:10px;color:var(--muted);text-decoration:none}
    main{max-width:900px;margin:28px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px;box-shadow:0 10px 35px rgba(0,0,0,.35)}
    .title{font-size:22px;margin:0 0 14px}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
    .item strong{display:block;color:var(--muted);font-weight:600;margin-bottom:6px}
    .logo{border-radius:12px;border:1px solid var(--border);max-width:180px;background:#0a1323;padding:10px}
    .row{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
    .btn{appearance:none;border:1px solid var(--border);background:#101a2d;color:var(--text);padding:10px 14px;border-radius:12px;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:.2s}
    .btn:hover{transform:translateY(-1px);border-color:#2d3a5b}
    .btn-primary{background:var(--accent);border-color:transparent}
    .btn-primary:hover{background:#1a68d6}
    .btn-danger{background:transparent;border-color:#3b2430;color:#ffb4b4}
    .btn-danger:hover{background:#2a1621}
    form{display:inline}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <div class="brand">AmiirFoot • Back-Office</div>
    <a class="pill" href="{{ url()->previous() }}">← Retour</a>
  </div>
</header>

<main>
  <div class="card">
    <h2 class="title">Détails de l'Équipe</h2>
    <div class="grid">
      <div class="item">
        <strong>Nom</strong>
        <div>{{ $team->name }}</div>
      </div>
      <div class="item">
        <strong>Année de création</strong>
        <div>{{ $team->founded }}</div>
      </div>
      <div class="item" style="grid-column:1/-1">
        <strong>Description</strong>
        <div>{{ $team->description }}</div>
      </div>
      @if($team->logo)
      <div class="item">
        <strong>Logo</strong>
        <img class="logo" src="{{ asset('storage/' . $team->logo) }}" alt="Logo {{ $team->name }}">
      </div>
      @endif
    </div>

    <div class="row">
      <a class="btn btn-primary" href="{{ route('teams.edit', $team->id) }}">✏️ Modifier</a>
      <form action="{{ route('teams.destroy', $team->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression de l’équipe ?');">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger">🗑 Supprimer</button>
      </form>
    </div>
  </div>
</main>
</body>
</html>