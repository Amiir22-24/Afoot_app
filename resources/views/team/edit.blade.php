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
    <h2>Modifier l'Équipe</h2>
    <form action="{{ route('team.update', $team->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label>Nom de l'équipe</label>
            <input type="text" name="name" value="{{ old('name', $team->name) }}" required>
        </div>
        <div>
            <label>Description</label>
            <textarea name="description">{{ old('description', $team->description) }}</textarea>
        </div>
        <div>
            <label>Logo</label>
            <input type="file" name="logo">
            @if($team->logo)
                <img src="{{ asset('storage/' . $team->logo) }}" alt="Logo" width="100">
            @endif
        </div>
        <div>
            <label>Année de création</label>
            <input type="number" name="founded" value="{{ old('founded', $team->founded) }}" min="1800" max="{{ date('Y') }}">
        </div>
        <button type="submit">Mettre à jour</button>
    </form>
</div>

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modifier l'Équipe</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f6fa; margin:0; padding:20px; }
    .container { max-width:600px; margin:auto; background:#fff; padding:25px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
    h2 { text-align:center; color:#007bff; margin-bottom:20px; }
    label { display:block; margin-top:15px; font-weight:bold; }
    input, textarea, select {
      width:100%; padding:10px; margin-top:5px;
      border:1px solid #ccc; border-radius:6px;
    }
    button {
      margin-top:20px; width:100%; padding:12px;
      border:none; border-radius:6px;
      background:#ffc107; color:#000;
      font-weight:bold; cursor:pointer;
      transition:0.3s;
    }
    button:hover { background:#e0a800; }
    img { margin-top:10px; border-radius:6px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Modifier l'Équipe</h2>
    <form action="{{ route('team.update', $team->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <label>Nom de l'équipe</label>
      <input type="text" name="name" value="{{ old('name', $team->name) }}" required>

      <label>Description</label>
      <textarea name="description">{{ old('description', $team->description) }}</textarea>

      <label>Logo</label>
      <input type="file" name="logo">
      @if($team->logo)
        <img src="{{ asset('storage/' . $team->logo) }}" alt="Logo" width="100">
      @endif

      <label>Année de création</label>
      <input type="number" name="founded" value="{{ old('founded', $team->founded) }}" min="1800" max="{{ date('Y') }}">

      <button type="submit">Mettre à jour</button>
    </form>
  </div>
</body>
</html>