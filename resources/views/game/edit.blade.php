{{-- <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modifier le Match</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f6fa; padding:20px; }
    h1 { text-align:center; margin-bottom:30px; }
    form { max-width:500px; margin:auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1); }
    label { display:block; margin-top:15px; font-weight:bold; }
    input, select { width:100%; padding:8px; margin-top:5px; border-radius:6px; border:1px solid #ccc; }
    button { margin-top:20px; padding:10px 16px; border:none; border-radius:6px; background:#ffc107; color:#000; cursor:pointer; transition:0.3s; }
    button:hover { background:#e0a800; }
  </style>
</head>
<body>

<h1>Modifier le Match</h1>

<form action="{{ route('game.update', $game) }}" method="POST">
  @csrf
  @method('PUT')

  <label for="home_team_id">Équipe Domicile</label>
  <select name="home_team_id" id="home_team_id" required>
    @foreach($teams as $team)
      <option value="{{ $team->id }}" {{ $team->id == $game->home_team_id ? 'selected' : '' }}>
        {{ $team->name }}
      </option>
    @endforeach
  </select>

  <label for="away_team_id">Équipe Extérieure</label>
  <select name="away_team_id" id="away_team_id" required>
    @foreach($teams as $team)
      <option value="{{ $team->id }}" {{ $team->id == $game->away_team_id ? 'selected' : '' }}>
        {{ $team->name }}
      </option>
    @endforeach
  </select>

  <label for="match_date">Date du Match</label>
  <input type="date" name="match_date" id="match_date" value="{{ $game->match_date }}" required>

  <label for="venue">Lieu</label>
  <input type="text" name="venue" id="venue" value="{{ $game->venue }}">

  <button type="submit">Modifier le match</button>
</form>

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Ajouter un Match</title>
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
    input,select{width:100%;background:#0f1729;border:1px solid var(--border);border-radius:12px;color:var(--text);padding:12px}
    .btn{margin-top:18px;padding:12px 16px;border-radius:12px;border:0;background:var(--success);color:#fff;cursor:pointer}
    .btn:hover{opacity:.95;transform:translateY(-1px)}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <div>AmiirFoot • Matchs</div>
    <a class="btn" style="background:transparent;border:1px solid var(--border)" href="{{ url()->previous() }}">← Retour</a>
  </div>
</header>

<main>
  <div class="card">
    <h1>Ajouter un Match</h1>
    <form action="{{ route('game.store') }}" method="POST">
      @csrf
      <label for="home_team_id">Équipe Domicile</label>
      <select name="home_team_id" id="home_team_id" required>
        <option value="">-- Choisir une équipe --</option>
        @foreach($teams as $team)
          <option value="{{ $team->id }}">{{ $team->name }}</option>
        @endforeach
      </select>

      <label for="away_team_id">Équipe Extérieure</label>
      <select name="away_team_id" id="away_team_id" required>
        <option value="">-- Choisir une équipe --</option>
        @foreach($teams as $team)
          <option value="{{ $team->id }}">{{ $team->name }}</option>
        @endforeach
      </select>

      <label for="match_date">Date du Match</label>
      <input type="date" name="match_date" id="match_date" required>

      <label for="venue">Lieu</label>
      <input type="text" name="venue" id="venue" placeholder="Ex: Stade XYZ">

      <button type="submit" class="btn">Ajouter le match</button>
    </form>
  </div>
</main>
</body>
</html>