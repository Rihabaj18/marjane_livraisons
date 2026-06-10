<?php
// ============================================================
//  index.php  —  Point d'entrée, routing simple
// ============================================================
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page = $_GET['page'] ?? 'dashboard';
$pages_autorisees = ['dashboard', 'commandes', 'reception', 'anomalies', 'rapports'];

if (!in_array($page, $pages_autorisees)) {
    $page = 'dashboard';
}

// Seuls les responsables et admins peuvent accéder aux rapports et commandes
$page_responsable = ['commandes', 'rapports'];
if (in_array($page, $page_responsable) && $_SESSION['user_role'] === 'magasinier') {
    $page = 'dashboard';
}

$titre_pages = [
    'dashboard'  => 'Tableau de bord',
    'commandes'  => 'Commandes fournisseurs',
    'reception'  => 'Réception au quai',
    'anomalies'  => 'Anomalies',
    'rapports'   => 'Rapports',
];
$titre = $titre_pages[$page];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Marjane — <?= $titre ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-circle">M</div>
    <div>
      <strong>Marjane</strong>
      <small>Livraisons</small>
    </div>
  </div>

  <nav class="sidebar-nav">
    <a href="?page=dashboard"  class="nav-item <?= $page==='dashboard'  ? 'active':'' ?>">
      <span class="nav-icon">&#9783;</span> Tableau de bord
    </a>
    <a href="?page=reception"  class="nav-item <?= $page==='reception'  ? 'active':'' ?>">
      <span class="nav-icon">&#9634;</span> Réception quai
    </a>
    <a href="?page=anomalies"  class="nav-item <?= $page==='anomalies'  ? 'active':'' ?>">
      <span class="nav-icon">&#9888;</span> Anomalies
    </a>

    <?php if ($_SESSION['user_role'] !== 'magasinier'): ?>
    <div class="nav-separator">Gestion</div>
    <a href="?page=commandes"  class="nav-item <?= $page==='commandes'  ? 'active':'' ?>">
      <span class="nav-icon">&#9776;</span> Commandes
    </a>
    <a href="?page=rapports"   class="nav-item <?= $page==='rapports'   ? 'active':'' ?>">
      <span class="nav-icon">&#9998;</span> Rapports
    </a>
    <?php endif; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="user-info">
      <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_nom'], 0, 1)) ?></div>
      <div>
        <strong><?= htmlspecialchars($_SESSION['user_nom']) ?></strong>
        <small><?= ucfirst($_SESSION['user_role']) ?></small>
      </div>
    </div>
    <a href="logout.php" class="btn-logout" title="Déconnexion">&#10006;</a>
  </div>
</aside>

<!-- ===== CONTENU PRINCIPAL ===== -->
<main class="main-content">

  <!-- Topbar mobile -->
  <header class="topbar">
    <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
      &#9776;
    </button>
    <h1 class="page-title"><?= $titre ?></h1>
  </header>

  <!-- Page courante -->
  <div class="page-body">
    <?php require_once "pages/{$page}.php"; ?>
  </div>

</main>

<script src="assets/js/app.js"></script>
</body>
</html>
