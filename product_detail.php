
<?php
include 'header.php';

$is_logged_in = !empty($_SESSION['user_id']);

// Recupérer l'ID du produit en fonction du produit selectionné

$product_id = isset($_GET['product_id']) ? (int) $_GET['product_id'] : 0;

if ($product_id > 0) {
    $sql = "SELECT * FROM products WHERE id = :id"; 
    $query_product = $connexion->prepare($sql);
    $query_product->execute([':id' => $product_id]);
    $product = $query_product->fetch(PDO::FETCH_ASSOC);
}
?>

<section class="product-detail">

<!-- Affichage produit -->
  <?php if (!empty($product)): ?>
<div class="container my-5">
  <div class="row g-4 align-items-center">


    <div class="col-md-6 text-center">
      <img src="<?= htmlspecialchars($product['image_url']) ?>" 
           alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid " style="max-width: 350px; height: auto;">
    </div>

    <div class="col-md-6 d-flex flex-column justify-content-center">
      <h1 class="mb-3 text-center text-md-start"><?= htmlspecialchars($product['name']) ?></h1>
      <p class="text-muted text-center text-md-start"><strong>Catégorie : </strong><?= htmlspecialchars($product['category']) ?></p>
      <p class="text-muted text-center text-md-start"><?= htmlspecialchars($product['description']) ?></p>

      <p class="text-center text-md-start">
        <span class="fw-bold">Stock restant :</span> <?= htmlspecialchars($product['stock']) ?>
      </p>
      <p class="fs-4 text-center text-md-start">
        <span class="fw-bold">Prix :</span> <?= number_format($product['price'], 2) ?> €
      </p>
    </div>
  </div>
</div>

<?php if ($is_logged_in): ?>
  <!-- Formulaire visible seulement pour les membres connectés -->
  <form method="post" action="cart.php">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <input type="number" name="quantity" value="1" min="1" max="10">
    <button type="submit" name="add_to_cart">Ajouter au panier</button>
  </form>
<?php else: ?>
  <!-- Système d'authentification pour les visiteurs -->
  <p><a href="login.php" class="text-decoration-none">Connectez-vous </a> ou <a href="register.php" class="text-decoration-none">créez un compte </a>pour acheter ce produit</p>
<?php endif; ?>

<?php else: ?>
  <p>Produit introuvable.</p>
<?php endif; ?>


<?php
include 'footer.php';
?>    



