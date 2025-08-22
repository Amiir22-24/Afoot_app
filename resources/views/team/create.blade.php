<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajouter une équipe</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: #f5f6fa;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      background: #fff;
      padding: 30px 25px;
      border-radius: 12px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
      width: 100%;
      max-width: 500px;
    }

    h1 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    .mb-3 {
      margin-bottom: 18px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      font-size: 14px;
      color: #444;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      outline: none;
      transition: border 0.3s;
    }

    input:focus, textarea:focus {
      border-color: #007bff;
    }

    textarea {
      min-height: 80px;
      resize: vertical;
    }

    .btn-success {
      display: block;
      width: 100%;
      padding: 12px;
      background: #28a745;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    .btn-success:hover {
      background: #1e7e34;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Ajouter une équipe</h1>
    <form action="{{ route('team.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="name" required>
      </div>

      <div class="mb-3">
        <label>Description</label>
        <textarea name="description"></textarea>
      </div>

      <div class="mb-3">
        <label for="logo">Logo de l'équipe :</label>
        <input type="file" name="logo" accept="image/*" required>
      </div>

      <div class="mb-3">
        <label>Année de création</label>
        <input type="number" name="founded">
      </div>

      <button type="submit" class="btn-success">Enregistrer</button>
    </form>
  </div>
</body>
</html>