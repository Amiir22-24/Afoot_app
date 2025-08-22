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
    <h1>Modifier un but</h1>
    <form action="{{ route('goals.update', $goal->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Joueur :</label>
        <select name="player_id">
            @foreach($players as $player)
            <option value="{{ $player->id }}" @if($goal->player_id == $player->id) selected @endif>{{ $player->name }}</option>
            @endforeach
        </select>

        <label>Match :</label>
        <select name="match_id">
            @foreach($matches as $match)
            <option value="{{ $match->id }}" @if($goal->match_id == $match->id) selected @endif>{{ $match->name }}</option>
            @endforeach
        </select>

        <label>Minute :</label>
        <input type="number" name="minute" min="1" max="120" value="{{ $goal->minute }}" required>

        <button type="submit">Modifier</button>
    </form>
</div>

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Modifier un But</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#0b1220;--card:#121a2b;--muted:#8ea0c0;--text:#eaf1ff;--border:#243049;--warn:#ffc107}
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0e1526);color:var(--text);font-family:Inter}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border)}
    .nav{max-width:900px;margin:auto;display:flex;justify-content:space-between;align-items:center;padding:14px 18px}
    main{max-width:720px;margin:28px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px}
    label{display:block;color:var(--muted);margin:14px 0 6px;font-weight:600}
    select,input{width:100%;background:#0f1729;border:1px solid var(--border);border-radius:12px;color:var(--text);padding:12px}
    .btn{margin-top:18px;padding:12px 16px;border-radius:12px;border:0;background:var(--warn);color:#000;cursor:pointer}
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
    <h1>Modifier un but</h1>
    <form action="{{ route('goals.update', $goal->id) }}" method="POST">
      @csrf @method('PUT')

      <label>Joueur</label>
      <select name="player_id">
        @foreach($players as $player)
          <option value="{{ $player->id }}" @if($goal->player_id == $player->id) selected @endif>{{ $player->name }}</option>
        @endforeach
      </select>

      <label>Match</label>
      <select name="match_id">
        @foreach($matches as $match)
          <option value="{{ $match->id }}" @if($goal->match_id == $match->id) selected @endif>{{ $match->name }}</option>
        @endforeach
      </select>

      <label>Minute</label>
      <input type="number" name="minute" min="1" max="120" value="{{ $goal->minute }}" required>

      <button type="submit" class="btn">Modifier</button>
    </form>
  </div>
</main>
</body>
</html>