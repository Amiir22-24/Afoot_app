{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        .container { max-width: 900px; margin: 50px auto; font-family: Arial, sans-serif; }
        h1 { text-align: center; margin-bottom: 20px; }
        .btn-add { display: inline-block; padding: 10px 15px; background-color: #4CAF50; color: white; text-decoration: none; margin-bottom: 20px; border-radius: 5px; }
        .btn-add:hover { background-color: #45a049; }
        .goal-table { width: 100%; border-collapse: collapse; }
        .goal-table th, .goal-table td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        .goal-table th { background-color: #f2f2f2; }
    </style>

</head>
<body>
    
    <div class="container">
    <h1>Liste des buts</h1>
    @auth
    <a href="{{ route('goals.create') }}" class="btn-add">Ajouter un but</a>
    @endauth

    <table class="goal-table">
        <thead>
            <tr>
                <th>Joueur</th>
                <th>Match</th>
                <th>Minute</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($goals as $goal)
            <tr>
                <td>{{ $goal->player->name }}</td>
                <td>{{ $goal->match->name ?? 'Match inconnu' }}</td>
                <td>{{ $goal->minute }}'</td>
                <td>
                    <a href="{{ route('goals.show', $goal->id) }}">Voir</a>
                    @auth
                    | <a href="{{ route('goals.edit', $goal->id) }}">Modifier</a>
                    @endauth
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
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Liste des Buts</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#0b1220;--card:#121a2b;--muted:#8ea0c0;--text:#eaf1ff;--border:#243049;--accent:#1f7cff;--success:#23a36d}
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#0b1220,#0e1526);color:var(--text);font-family:Inter}
    header{position:sticky;top:0;background:rgba(11,18,32,.75);backdrop-filter:blur(8px);border-bottom:1px solid var(--border)}
    .nav{max-width:1100px;margin:auto;display:flex;justify-content:space-between;align-items:center;padding:14px 18px}
    main{max-width:1100px;margin:28px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:18px}
    .actions{margin-bottom:12px}
    .btn{border:1px solid var(--border);background:var(--success);color:#fff;padding:10px 14px;border-radius:12px;text-decoration:none}
    table{width:100%;border-collapse:collapse;border:1px solid var(--border);border-radius:14px;overflow:hidden}
    th,td{padding:12px;border-bottom:1px solid var(--border);text-align:left}
    th{background:#0f1729;color:var(--muted)}
    tr:hover td{background:#0f1930}
    .link{color:var(--accent);text-decoration:none}
    .link:hover{text-decoration:underline}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <div>AmiirFoot • Buts</div>
    <a class="btn" style="background:transparent;border:1px solid var(--border);color:var(--text)" href="{{ url()->previous() }}">← Retour</a>
  </div>
</header>

<main>
  <div class="card">
    <h1>Liste des buts</h1>

    @auth
      <div class="actions">
        <a href="{{ route('goals.create') }}" class="btn">➕ Ajouter un but</a>
      </div>
    @endauth

    <table>
      <thead>
        <tr>
          <th>Joueur</th>
          <th>Match</th>
          <th>Minute</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      @foreach($goals as $goal)
        <tr>
          <td>{{ $goal->player->name }}</td>
          <td>{{ $goal->match->name ?? 'Match inconnu' }}</td>
          <td>{{ $goal->minute }}'</td>
          <td>
            <a class="link" href="{{ route('goals.show', $goal->id) }}">Voir</a>
            @auth
              | <a class="link" href="{{ route('goals.edit', $goal->id) }}">Modifier</a>
            @endauth
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</main>
</body>
</html>