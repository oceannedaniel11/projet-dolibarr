
<?php

$releaseFile = __DIR__ . '/release.json';

$release = [
    'application' => 'Portail de validation CI/CD',
    'version' => '1.0.0',
    'environment' => 'PREPRODUCTION',
    'commit' => 'À renseigner',
    'deployed_at' => date('c'),
];

if (is_file($releaseFile)) {
    $stored = json_decode((string) file_get_contents($releaseFile), true);

    if (is_array($stored)) {
        $release = array_merge($release, $stored);
    }
}

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$checks = [
    'PHP' => PHP_VERSION,
    'Serveur web' => $_SERVER['SERVER_SOFTWARE'] ?? 'Non communiqué',
    'Date serveur' => date('d/m/Y H:i:s'),
    'Dossier application' => basename(__DIR__),
];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Validation CI/CD — LER2TELECOM</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <span class="brand-mark">L</span>
        <span>LER2TELECOM
            <small>Transformation digitale · Solutions technologiques</small>
        </span>
    </div>
    <span class="env">ENVIRONNEMENT DE PRÉPRODUCTION</span>
</header>

<main class="container">
    <section class="hero">
        <div>
            <p class="eyebrow">PLATEFORME DE VALIDATION TECHNIQUE</p>
            <h1>Déploiement effectué.</h1>
            <p class="lead">
                Cette page confirme que les fichiers de démonstration
                sont accessibles depuis le serveur de préproduction.
            </p>
            <span class="status"><i></i> Application accessible</span>
        </div>
        <div class="hero-icon">✓</div>
    </section>

    <section class="cards">
        <article class="card">
            <span class="label">Application</span>
            <strong><?= h((string)$release['application']) ?></strong>
            <span class="muted">Portail de démonstration</span>
        </article>

        <article class="card">
            <span class="label">Version déployée</span>
            <strong><?= h((string)$release['version']) ?></strong>
            <span class="muted">Version de validation</span>
        </article>

        <article class="card">
            <span class="label">Environnement</span>
            <strong><?= h((string)$release['environment']) ?></strong>
            <span class="muted">Serveur LWS</span>
        </article>
    </section>

    <section class="panel">
        <h2>Informations techniques</h2>
        <?php foreach ($checks as $name => $value): ?>
            <div class="table-row">
                <span><?= h($name) ?></span>
                <strong><?= h($value) ?></strong>
            </div>
        <?php endforeach; ?>
    </section>
</main>

<footer>
    LER2TELECOM · Démonstrateur CI/CD · <?= date('Y') ?>
</footer>
</body>
</html>
 {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$checks = [
    'PHP' => PHP_VERSION,
    'Serveur web' => $_SERVER['SERVER_SOFTWARE'] ?? 'Non communiqué',
    'Date serveur' => date('d/m/Y H:i:s'),
    'Dossier application' => basename(__DIR__),
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Validation CI/CD — LER2TELECOM</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="brand"><span class="brand-mark">L</span><span>LER2TELECOM<small>Transformation digitale · Solutions technologiques</small></span></div>
  <span class="env">ENVIRONNEMENT DE PRÉPRODUCTION</span>
</header>
<main class="container">
  <section class="hero">
    <div>
      <p class="eyebrow">PLATEFORME DE VALIDATION TECHNIQUE</p>
      <h1>Déploiement effectué.</h1>
      <p class="lead">Cette page confirme que les fichiers de l’application de démonstration sont accessibles depuis le serveur de préproduction.</p>
      <span class="status"><i></i> Application accessible</span>
    </div>
    <div class="hero-icon" aria-hidden="true">✓</div>
  </section>

  <section class="cards">
    <article class="card"><span class="label">Application</span><strong><?= h((string)$release['application']) ?></strong><span class="muted">Portail de démonstration</span></article>
    <article class="card"><span class="label">Version déployée</span><strong><?= h((string)$release['version']) ?></strong><span class="muted">Version de validation</span></article>
    <article class="card"><span class="label">Environnement</span><strong><?= h((string)$release['environment']) ?></strong><span class="muted">Serveur LWS</span></article>
  </section>

  <section class="panel">
    <div class="panel-head"><div><p class="eyebrow">CONTRÔLE DE L’ENVIRONNEMENT</p><h2>Informations techniques</h2></div><span class="tag">PHP</span></div>
    <div class="table">
      <?php foreach ($checks as $name => $value): ?>
      <div class="table-row"><span><?= h($name) ?></span><strong><?= h($value) ?></strong></div>
      <?php endforeach; ?>
      <div class="table-row"><span>Identifiant du commit</span><strong><?= h((string)$release['commit']) ?></strong></div>
      <div class="table-row"><span>Déploiement déclaré</span><strong><?= h((string)$release['deployed_at']) ?></strong></div>
    </div>
  </section>

  <section class="panel steps">
    <p class="eyebrow">CYCLE DE LIVRAISON</p>
    <h2>Chaîne CI/CD du projet</h2>
    <div class="pipeline">
      <div class="step done"><b>01</b><strong>Git</strong><small>Code versionné</small></div>
      <div class="connector"></div>
      <div class="step done"><b>02</b><strong>GitHub Actions</strong><small>Workflow exécuté</small></div>
      <div class="connector"></div>
      <div class="step done"><b>03</b><strong>FTP / LWS</strong><small>Transfert des fichiers</small></div>
      <div class="connector"></div>
      <div class="step current"><b>04</b><strong>Préproduction</strong><small>Vérification manuelle</small></div>
    </div>
    <p class="note">Les étapes ci-dessus illustrent le processus de livraison. Le résultat réel de chaque exécution doit être vérifié dans l’historique GitHub Actions.</p>
  </section>

  <footer>LER2TELECOM · Démonstrateur de déploiement automatisé · <?= date('Y') ?></footer>
</main>
</body>
</html>
