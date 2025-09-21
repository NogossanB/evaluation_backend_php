<?php
require 'database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

      <!-- SEO -->
    <meta name="description" content="Decouvrez notre librairie en ligne : une large sélection de livres, nouveautés et classiques pour tous les passionnés de lecture.">

		<meta name="keywords" content="librairie, livres, romans, BD, mangas, essais, littérature, jeunesse, lecture, achat de livres,livres, romans, BD, mangas, essais, littérature, jeunesse, lecture, achat de livres">

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <link rel="icon" type="img/png" href="img/library-logo-header.png" />

    <title>Library </title>
    <style>

  .scrolling-text {
      display: inline-block;
      white-space: nowrap;
      animation: scroll-left 10s linear infinite;
}

@keyframes scroll-left {
  from { transform: translateX(100%); }
  to   { transform: translateX(-100%); }
}
</style>
    
</head>
<body>

<?php

?>

<?php
// Bonne pratique cela evite les erreurs
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = !empty($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? 'Visiteur';
?>
<header id="container">

    <nav  class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container d-flex justify-content-between align-items-center">

            <a class="navbar-brand" href="index.php">
            <img src="img/library-logo2.png" alt="librairie, livres, romans, BD, mangas, essais, littérature, jeunesse, lecture" height="50">
            </a>

            <!-- Menu -->
            <div class="collapse navbar-collapse justify-content-center" id="mainNav">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php">Produits</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#about-us">À propos</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
            </ul>
            </div>

            <div class="d-flex">
            <?php if ($is_logged_in): ?>
                <a class="nav-link" href="cart.php">Mon panier</a>
                <a class="nav-link text-danger" href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a class="nav-link" href="login.php">Connexion</a>
                <a class="nav-link" href="register.php">Inscription</a>
            <?php endif; ?>
            </div>

            <!-- Menu burger -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                        aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
                </button>
        </div>
    </nav>
</header>

<!-- Message overflow -->
<div class="bg-dark text-white overflow-hidden">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center py-1">
        <div class="scrolling-text">
           Bienvenue sur le site — Découvrez nos dernières parutions littéraires !
        </div>
      </div>
    </div>
  </div>
</div>


 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> 
</body>
</html>    
