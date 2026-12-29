
<?php
$version = '1.0.1';
$environnement = 'PREPRODUCTION';
$date = date('d/m/Y H:i:s');
$serveur = $_SERVER['SERVER_SOFTWARE'] ?? 'Non communiqué';
$php = PHP_VERSION;
$dossier = basename(__DIR__);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LER2TELECOM - Test CI/CD</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            color: #243247;
        }

        header {
            background: #07345a;
            color: white;
            padding: 25px 8%;
        }

        header h1 {
            margin: 0;
            font-size: 26px;
        }

        header p {
            margin-bottom: 0;
            color: #d5e5f5;
        }

        main {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
        }

        .status {
            color: #16834a;
            font-weight: bold;
        }

        .version {
            color: #e67e22;
            font-weight: bold;
        }

        .info {
            background: #f5f8fc;
            padding: 15px;
            margin-top: 12px;
            border-radius: 7px;
        }

        footer {
            text-align: center;
            color: #718096;
            margin-top: 30px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<header>
    <h1>LER2TELECOM</h1>
    <p>Transformation digitale · Solutions technologiques</p>
</header>

<main>
    <div class="card">

        <p>ENVIRONNEMENT DE PRÉPRODUCTION</p>

        <h2>Deuxième test de déploiement</h2>

        <h3 class="status">
            ✓ Mise à jour déployée avec succès !
        </h3>

        <p>
            Cette nouvelle version confirme que les modifications
            enregistrées sur GitHub sont automatiquement transférées
            vers le serveur de préproduction LWS.
        </p>

        <div class="info">
            Application : <strong>Portail de validation CI/CD</strong>
        </div>

        <div class="info">
            Version déployée : <span class="version"><?= htmlspecialchars($version) ?></span>
        </div>

        <div class="info">
            Environnement : <strong><?= htmlspecialchars($environnement) ?></strong>
        </div>

        <h3>Informations techniques</h3>

        <div class="info">PHP : <?= htmlspecialchars($php) ?></div>

        <div class="info">Serveur : <?= htmlspecialchars($serveur) ?></div>

        <div class="info">Date serveur : <?= htmlspecialchars($date) ?></div>

        <div class="info">Dossier : <?= htmlspecialchars($dossier) ?></div>

    </div>

    <footer>
        LER2TELECOM · Démonstrateur CI/CD · Version 1.0.1
    </footer>
</main>

</body>
</html>
