

<?php
include 'header.php';

$logged_in = !empty($_SESSION['user_id']);
$access  = 'visiteur';

// Si connecté, on recharge le prénom depuis la base
if ($logged_in) {
    $access = $connexion->prepare("SELECT first_name FROM users WHERE id = :id");
    $access->execute([':id' => $_SESSION['user_id']]);
    $session_user = $access->fetchColumn() ?: 'Utilisateur';
}
?>


 <!-- Message d'authentification -->
    <div class="d-flex align-items-center">

      <?php if ($logged_in): ?>
        <span class="d-block w-100 text-center my-2">
          Bonjour, <strong><?= htmlspecialchars($session_user) ?> !</strong>
        </span>
      <?php endif; ?>

    </div>

    
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <div class="carousel-item active">
      <img src="img/library-header3.jpg" class="d-block w-100" alt="librairie, livres, romans, BD, mangas, essais" style="object-fit: cover; height: 400px;">
      <div class="carousel-caption d-none d-md-block">
        <h2 class="fw-bold">Nouvelle parution</h2>
        <a href="products.php" class="btn btn-dark">Voir les produits</a>
      </div>
    </div>

  </div>
</div>

  <section class="py-5">
    <div class="container my-5">
      <div class="row justify-content-center">
        <div class="col-lg-6">

          <h2 id="about-us">Qui sommes nous ?</h2>
          <p class="lead">Librairie familiale depuis trois générations, nous partageons avec passion le goût des livres et des belles histoires.</p>
          <p class="mb-0">Derrière chaque livre se cache une aventure, et derrière chaque lecteur une histoire à écrire. Notre librairie est née de cette passion : rassembler des univers différents sur nos étagères pour que chacun puisse trouver la page qui lui ressemble. Ici, chaque nouvelle parution est une invitation au voyage, chaque ouvrage un compagnon de route.</p>

        </div>
      </div>
    </div>


<section id="contact" class="contact-section py-5">

    <div class="container">
      <h1 class="mb-4 text-center">Nous contacter</h1>
      <hr class="mb-5">

      <div class="row">
        <!-- Coordonnées -->
        <div class="col-md-6 text-dark">
  <ul class="list-unstyled fs-5">
    <li class="mb-3 d-flex align-items-center">
      <i class="bi bi-geo-alt-fill me-2"></i>
      1 Place Saint-Michel, Paris 6<sup>ème</sup>
    </li>
    <li class="mb-3 d-flex align-items-center">
      <i class="bi bi-envelope-fill me-2"></i>
      <a href="mailto:contact@library.com" class="text-decoration-none text-dark">
        contact@library.com
      </a>
    </li>
    <li class="mb-3 d-flex align-items-center">
      <i class="bi bi-telephone-fill me-2"></i>
      <a href="tel:+0123456789" class="text-decoration-none text-dark">
        01-23-45-67-89
      </a>
    </li>
  </ul>
</div>


        <!-- Carte Google Maps -->
        <div class="col-md-6">
          <div class="ratio ratio-4x3">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2625.246695617809!2d2.341203075058635!3d48.853506001052104!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e671de2c502319%3A0x32a2024530404ed1!2sPl.%20Saint-Michel%2C%20Paris!5e0!3m2!1sfr!2sfr!4v1758215819328!5m2!1sfr!2sfr" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
          </div>
        </div>
      </div>
    </div>

</section>
</section>

<?php
include 'footer.php';
?>

