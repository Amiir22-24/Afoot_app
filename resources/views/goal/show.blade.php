{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        .container { max-width: 500px; margin: 50px auto; font-family: Arial, sans-serif; }
        h1 { text-align: center; margin-bottom: 20px; }
        .btn-back { display: inline-block; margin-top: 20px; padding: 10px 15px; background-color: #2196F3; color: white; text-decoration: none; border-radius: 5px; }
        .btn-back:hover { background-color: #0b7dda; }
    </style>

</head>
<body>
    
    <div class="container">
    <h1>Détails du but</h1>
    <p><strong>Joueur :</strong> {{ $goal->player->name }}</p>
    <p><strong>Match :</strong> {{ $goal->match->name ?? 'Match inconnu' }}</p>
    <p><strong>Minute :</strong> {{ $goal->minute }}'</p>
    <a href="{{ route('goals.index') }}" class="btn-back">Retour à la liste</a>
</div>

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Détail du But</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#0b1220;--card:#121a2b;--muted:#8ea0c0;--text:#eaf1ff;--border:#243049;--accent:#1f7cff}
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0e1526);color:var(--text);font-family:Inter}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border)}
    .nav{max-width:800px;margin:auto;display:flex;justify-content:space-between;align-items:center;padding:14px 18px}
    main{max-width:640px;margin:28px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px}
    .label{color:var(--muted);font-weight:600;margin-bottom:4px}
    .field{margin-bottom:12px}
    .btn{display:inline-block;margin-top:10px;padding:10px 14px;border:1px solid var(--border);border-radius:12px;text-decoration:none;color:#fff}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <div>AmiirFoot • But</div>
    <a class="btn" style="background:transparent" href="{{ url()->previous() }}">← Retour</a>
  </div>
</header>

<main>
  <div class="card">
    <h1>Détails du but</h1>
    <div class="field"><div class="label">Joueur</div>{{ $goal->player->name }}</div>
    <div class="field"><div class="label">Match</div>{{ $goal->match->name ?? 'Match inconnu' }}</div>
    <div class="field"><div class="label">Minute</div>{{ $goal->minute }}'</div>

    <a href="{{ route('goals.index') }}" class="btn">← Retour à la liste</a>
  </div>
</main>
</body>
</html>