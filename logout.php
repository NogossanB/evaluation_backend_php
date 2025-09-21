<?php
include 'header.php';
// Vide toutes les variables de session
$_SESSION = array();

// Détruit la session
session_destroy();

?>
<div class="container text-center py-5">

    <a href="index.php">
        <img src="img/library-logo-header.png" alt="Logo du site" class="mb-4" style="max-width: 150px;">
    </a>

  <h1 class="mb-3">
    <i class="bi bi-box-arrow-right me-2"></i> Vous êtes déconnecté
  </h1>
  <p class="lead">Merci de votre visite. À très bientôt !</p>

  <div class="mt-4">
    <a href="index.php" class="btn btn-dark me-2">
      <i class="bi bi-house-door-fill me-1"></i> Retour à l'accueil
    </a>
    <a href="login.php" class="btn btn-outline-dark">
      <i class="bi bi-box-arrow-in-right me-1"></i> Se reconnecter
    </a>
  </div>

  <hr class="my-5">

  <p class="text-muted small">
    <i class="bi bi-book me-1"></i> Continuez à parcourir nos 
    <a href="products.php">produits</a> en tant que visiteur.
  </p>
</div>

<?php
include 'footer.php';
?>