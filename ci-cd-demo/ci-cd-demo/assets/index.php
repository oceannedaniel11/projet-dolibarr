<?php
$releasePath = __DIR__ . '/release.json';
$release = array(
    'application' => 'Portail de démonstration CI/CD',
    'version' => '1.0.0',
    'environment' => 'Préproduction',
    'company' => 'LER2TELECOM SAS'
);

if (is_file($releasePath)) {
    $content = file_get_contents($releasePath);
    $decoded = json_decode($content, true);
    if (is_array($decoded)) {
        $release = array_merge($release, $decoded);
    }
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo h($release['application']); ?> | LER2TELECOM</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <div class="brand"><span class="brand-mark">L</span><span>LER2TELECOM</span></div>
        <span class="environment">ENVIRONNEMENT DE PRÉPRODUCTION</span>
    </header>

    <main class="container">
        <section class="hero">
            <p class="eyebrow">PORTAIL DE VALIDATION TECHNIQUE</p>
            <h1>Déploiement automatisé<br><span>CI/CD</span></h1>
            <p class="intro">Cette page confirme la mise en ligne de la démonstration par le pipeline d’intégration et de déploiement continus.</p>
            <div class="status"><span class="status-dot"></span> Application déployée</div>
        </section>

        <section class="cards" aria-label="Informations de déploiement">
            <article class="card"><p>Application</p><h2><?php echo h($release['application']); ?></h2></article>
            <article class="card"><p>Version</p><h2><?php echo h($release['version']); ?></h2></article>
            <article class="card"><p>Environnement</p><h2><?php echo h($release['environment']); ?></h2></article>
            <article class="card"><p>Version PHP</p><h2><?php echo h(PHP_VERSION); ?></h2></article>
        </section>

        <section class="pipeline">
            <div><span class="step-number">01</span><strong>Code source</strong><small>GitHub</small></div>
            <span class="connector"></span>
            <div><span class="step-number">02</span><strong>Vérification</strong><small>Syntaxe PHP</small></div>
            <span class="connector"></span>
            <div><span class="step-number">03</span><strong>Déploiement</strong><small>FTP / LWS</small></div>
            <span class="connector"></span>
            <div><span class="step-number">04</span><strong>Validation</strong><small>Préproduction</small></div>
        </section>

        <section class="details">
            <div><span>Serveur</span><strong><?php echo h(isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : 'Non disponible'); ?></strong></div>
            <div><span>Date et heure du serveur</span><strong><?php echo date('d/m/Y à H:i:s'); ?></strong></div>
            <div><span>Contrôle de santé</span><strong><a href="health.php">Consulter health.php →</a></strong></div>
        </section>
        <footer>© <?php echo date('Y'); ?> LER2TELECOM SAS — Démonstration du pipeline CI/CD</footer>
    </main>
</body>
</html>
