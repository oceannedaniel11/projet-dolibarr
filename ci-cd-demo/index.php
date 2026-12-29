
<?php
$version = '1.0.2';
$deploymentInfo = require __DIR__ . '/deployment-info.php';
$commit = $deploymentInfo['commit'] ?? 'Non disponible';

$php = PHP_VERSION;
$serveur = $_SERVER['SERVER_SOFTWARE'] ?? 'Non communiqué';
$date = date('d/m/Y H:i:s');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LER2TELECOM - Préproduction</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            margin: 0;
            color: #243247;
        }
        header {
            background: #07345a;
            color: white;
            padding: 25px 8%;
        }
        main {
            max-width: 850px;
            margin: 45px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
        }
        .success {
            color: #16834a;
            font-weight: bold;
        }
        .info {
            background: #f2f5f9;
            padding: 15px;
            margin: 12px 0;
            border-radius: 7px;
        }
        footer {
            text-align: center;
            color: #718096;
            padding: 20px;
        }
    </style>
</head>
<body>

<header>
    <h1>LER2TELECOM</h1>
    <p>Transformation digitale · Solutions technologiques</p>
</header>

<main>
    <p>ENVIRONNEMENT DE PRÉPRODUCTION</p>

   <h2>Plateforme de validation et de déploiement automatisé</h2>

    <h3 class="success">✓ Déploiement effectué avec succès</h3>

    <p>La nouvelle version est accessible sur le serveur de préproduction.</p>

    <div class="info">
        Version déployée : <strong><?= htmlspecialchars($version) ?></strong>
    </div>

    <div class="info">
        Identifiant du commit : <strong><?= htmlspecialchars($commit) ?></strong>
    </div>

    <div class="info">
        Environnement : <strong>PRÉPRODUCTION</strong>
    </div>

    <h3>Informations techniques</h3>

    <div class="info">PHP : <?= htmlspecialchars($php) ?></div>
    <div class="info">Serveur : <?= htmlspecialchars($serveur) ?></div>
    <div class="info">Date : <?= htmlspecialchars($date) ?></div>

</main>

<footer>
    LER2TELECOM · Démonstrateur CI/CD · 2026
</footer>

</body>
</html>


