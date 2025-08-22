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
    <h2>Modifier le Joueur</h2>
    <form action="{{ route('player.update', $player->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="name" value="{{ old('name', $player->name) }}" required>
        </div>
        <div class="form-group">
            <label>Âge</label>
            <input type="number" name="age" value="{{ old('age', $player->age) }}" min="15" max="50">
        </div>
        <div class="form-group">
            <label>Position</label>
            <input type="text" name="position" value="{{ old('position', $player->position) }}">
        </div>
        <div class="form-group">
            <label>Équipe</label>
            <select name="team_id" required>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}" {{ $player->team_id == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Photo</label>
            <input type="file" name="photo">
            @if($player->photo)
                <img src="{{ asset('storage/' . $player->photo) }}" alt="Photo" width="100">
            @endif
        </div>
        <button type="submit">Mettre à jour</button>
    </form>
</div>

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Modifier Joueur | {{ $player->name }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#0b1220;--card:#121a2b;--muted:#8ea0c0;--text:#eaf1ff;--border:#243049;--warn:#ffc107;--accent:#1f7cff}
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0e1526);color:var(--text);font-family:Inter,system-ui,Arial,sans-serif}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border)}
    .nav{max-width:900px;margin:auto;display:flex;align-items:center;justify-content:space-between;padding:14px 18px}
    main{max-width:720px;margin:28px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px}
    label{display:block;color:var(--muted);margin:14px 0 6px;font-weight:600}
    input,select{width:100%;background:#0f1729;border:1px solid var(--border);border-radius:12px;color:var(--text);padding:12px}
    .row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .preview{margin-top:10px;border:1px solid var(--border);border-radius:12px;max-width:140px}
    .btn{margin-top:18px;padding:12px 16px;border-radius:12px;border:0;background:var(--warn);color:#000;cursor:pointer}
    .btn:hover{opacity:.95;transform:translateY(-1px)}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <div>AmiirFoot • Joueurs</div>
    <a class="btn" style="background:transparent;border:1px solid var(--border)" href="{{ url()->previous() }}">← Retour</a>
  </div>
</header>

<main>
  <div class="card">
    <h2>Modifier le Joueur</h2>
    <form action="{{ route('player.update', $player->id) }}" method="POST" enctype="multipart/form-data">
      @csrf @method('PUT')

      <label>Nom</label>
      <input type="text" name="name" value="{{ old('name', $player->name) }}" required>

      <div class="row">
        <div>
          <label>Âge</label>
          <input type="number" name="age" value="{{ old('age', $player->age) }}" min="15" max="50">
        </div>
        <div>
          <label>Position</label>
          <input type="text" name="position" value="{{ old('position', $player->position) }}">
        </div>
      </div>

      <label>Équipe</label>
      <select name="team_id" required>
        @foreach($teams as $team)
          <option value="{{ $team->id }}" {{ $player->team_id == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
        @endforeach
      </select>

      <label>Photo</label>
      <input type="file" name="photo" accept="image/*">
      @if($player->photo)
        <img class="preview" src="{{ asset('storage/' . $player->photo) }}" alt="Photo {{ $player->name }}">
      @endif

      <button type="submit" class="btn">Mettre à jour</button>
    </form>
  </div>
</main>
</body>
</html>