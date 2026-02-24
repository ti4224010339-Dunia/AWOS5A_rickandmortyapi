<?php
// URL de la API (personajes)
$url = "https://rickandmortyapi.com/api/character";

// Obtener respuesta JSON
$response = file_get_contents($url);

// Convertir JSON a array asociativo
$data = json_decode($response, true);

// Validar que existan resultados
$characters = $data['results'] ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Rick and Morty - Personajes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .card {
            background: white;
            width: 200px;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        img {
            width: 100%;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<h1>Personajes de Rick and Morty</h1>

<div class="container">
    <?php foreach ($characters as $character): ?>
        <div class="card">
            <img src="<?= $character['image'] ?>" alt="<?= $character['name'] ?>">
            <h3><?= $character['name'] ?></h3>
            <p><strong>Especie:</strong> <?= $character['species'] ?></p>
            <p><strong>Estado:</strong> <?= $character['status'] ?></p>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
