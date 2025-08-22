<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajouter un Match</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f6fa; padding:20px; }
    h1 { text-align:center; margin-bottom:30px; }
    form { max-width:500px; margin:auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1); }
    label { display:block; margin-top:15px; font-weight:bold; }
    input, select { width:100%; padding:8px; margin-top:5px; border-radius:6px; border:1px solid #ccc; }
    button { margin-top:20px; padding:10px 16px; border:none; border-radius:6px; background:#28a745; color:#fff; cursor:pointer; transition:0.3s; }
    button:hover { background:#1e7e34; }
  </style>
</head>
<body>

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

  <button type="submit">Ajouter le match</button>
</form>

</body>
</html>