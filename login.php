<?php
// ============================================================
//  login.php  —  Page d'authentification
// ============================================================
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'config/database.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mot_de_passe'] ?? '';

    if ($email && $mdp) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ? AND actif = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['user_nom'] = $user['prenom'] . ' ' . $user['nom'];
            $_SESSION['user_role']= $user['role'];
            header('Location: index.php');
            exit;
        } else {
            $erreur = 'Email ou mot de passe incorrect.';
        }
    } else {
        $erreur = 'Veuillez remplir tous les champs.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Marjane — Connexion</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">

  <div class="login-wrapper">

    <!-- Logo -->
    <div class="login-logo">
      <div class="logo-circle">M</div>
      <h1>Marjane</h1>
      <p>Suivi des livraisons fournisseurs</p>
    </div>

    <!-- Formulaire -->
    <div class="login-card">
      <h2>Connexion</h2>

      <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
      <?php endif; ?>

      <form method="POST" action="login.php">
        <div class="form-group">
          <label for="email">Adresse email</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="prenom.nom@marjane.ma"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
            required
            autofocus
          >
        </div>

        <div class="form-group">
          <label for="mot_de_passe">Mot de passe</label>
          <input
            type="password"
            id="mot_de_passe"
            name="mot_de_passe"
            placeholder="••••••••"
            required
          >
        </div>

        <button type="submit" class="btn btn-primary btn-full">
          Se connecter
        </button>
      </form>

      <div class="login-hint">
        <small>Comptes de démo : <strong>h.alaoui@marjane.ma</strong> (responsable)<br>
        ou <strong>y.bennani@marjane.ma</strong> (magasinier)<br>
        Mot de passe : <strong>marjane123</strong></small>
      </div>
    </div>

  </div>

</body>
</html>
