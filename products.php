
  <style>
.card-img-top {
    height: 250px; 
    object-fit: cover;    
}
  </style>


<?php
include 'header.php';
?>

<?php
// Préparez la requête
$sql = "SELECT * FROM users WHERE id = :id"; 
$user = $connexion->prepare($sql);


$user->execute(['id' => 1]);


?>

<div class="text-center p-4">
    <h1>Nos produits</h1>
    <p class="mx-auto" style="max-width: 500px;">
      Plongez dans notre univers littéraire : des histoires qui font rêver, réfléchir et voyager. De la dernière parution aux grands classiques, trouvez le livre qui vous ressemble.
    </p>
</div>

<?php
require_once 'database.php';

// Récupération des produits
$sql = "SELECT * FROM products";
$stmt = $connexion->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-5">
  <!-- Affichage produits -->
  <div class="row g-4">
    <?php foreach ($products as $product): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100 border-0 shadow-sm">

          <a href="product_detail.php?product_id=<?= $product['id'] ?>">
            <img src="<?= htmlspecialchars($product['image_url']) ?>"
                class="card-img-top"
                alt="<?= htmlspecialchars($product['name']) ?>">
          </a>

          

          <div class="card-body d-flex flex-column text-center">
            <h5 class="card-title mb-2">
              <a href="product_detail.php?product_id=<?= $product['id'] ?>" 
                 class="text-decoration-none text-dark">
                <?= htmlspecialchars($product['name']) ?>
              </a>
            </h5>
            <p class="card-text text-muted small mb-2"><strong>Catégorie : </strong>
              <?= htmlspecialchars($product['category']) ?>
            </p>
            <p class="fw-bold mb-3">
              <?= number_format($product['price'], 2) ?> €
            </p>
             <p><a href="product_detail.php?product_id=<?= $product['id'] ?>" class="text-decoration-none">En savoir plus</a></p>

            <!-- Bouton acheter -->
            <?php if (!empty($_SESSION['user_id'])): ?>
              <form method="post" action="cart.php" class="mt-auto">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                  <div class="mb-2">
                    <label for="qty-<?= $product['id'] ?>" class="form-label small">Quantité</label>
                    <input type="number" id="qty-<?= $product['id'] ?>" name="quantity" value="1" min="1" max="10" class="form-control text-center">
                  </div>
                <button type="submit" name="add_to_cart" class="btn btn-dark w-100">
                  Acheter
                </button>
              </form>
            <?php else: ?>
              <a href="login.php" class="btn btn-outline-dark w-100 mt-auto">Se connecter pour acheter</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php
include 'footer.php';
?>



