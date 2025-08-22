{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
.container { max-width: 600px; margin: auto; padding: 20px; }
.form-group { margin-bottom: 15px; }
label { display: block; margin-bottom: 5px; }
input, select { width: 100%; padding: 8px; box-sizing: border-box; }
button { padding: 10px 15px; background-color: #28a745; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
button:hover { background-color: #218838; }
</style>

</head>
<body>
    
    <div class="container">
    <h2>Ajouter un Joueur</h2>
    <form action="{{ route('player.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Âge</label>
            <input type="number" name="age" min="15" max="50">
        </div>
        <div class="form-group">
            <label>Position</label>
            <input type="text" name="position" placeholder="ex: Attaquant, Défenseur">
        </div>
        <div class="form-group">
            <label>Équipe</label>
            <select name="team_id" id="team_id" required>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Photo</label>
            <input type="file" name="photo">
        </div>
        <button type="submit">Ajouter</button>
    </form>
</div>
</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ajouter un Joueur</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#0b1220;--card:#121a2b;--muted:#8ea0c0;--text:#eaf1ff;--border:#243049;--success:#23a36d}
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0e1526);color:var(--text);font-family:Inter,system-ui,Arial,sans-serif}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border)}
    .nav{max-width:900px;margin:auto;display:flex;align-items:center;justify-content:space-between;padding:14px 18px}
    main{max-width:720px;margin:28px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px}
    label{display:block;color:var(--muted);margin:14px 0 6px;font-weight:600}
    input,select{width:100%;background:#0f1729;border:1px solid var(--border);border-radius:12px;color:var(--text);padding:12px}
    .row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .btn{margin-top:18px;padding:12px 16px;border-radius:12px;border:0;background:var(--success);color:#fff;cursor:pointer}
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
    <h2>Ajouter un Joueur</h2>
    <form action="{{ route('player.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <label>Nom</label>
      <input type="text" name="name" required>

      <div class="row">
        <div>
          <label>Âge</label>
          <input type="number" name="age" min="15" max="50">
        </div>
        <div>
          <label>Position</label>
          <input type="text" name="position" placeholder="ex: Attaquant, Défenseur">
        </div>
      </div>

      <label>Équipe</label>
      <select name="team_id" id="team_id" required>
        @foreach($teams as $team)
          <option value="{{ $team->id }}">{{ $team->name }}</option>
        @endforeach
      </select>

      <label>Photo</label>
      <input type="file" name="photo" accept="image/*">

      <button type="submit" class="btn">Enregistrer</button>
    </form>
  </div>
</main>
</body>
</html>