<?php
require 'header.php';
require 'database.php';

$logged_in = !empty($_SESSION['user_id']);

if (isset($_POST['add_to_cart'])) {
    $product_id = (int) $_POST['product_id'];
    $quantity   = (int) $_POST['quantity'];

    if ($product_id > 0) {
        $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + $quantity;
    }

    header("Location: cart.php");
    exit;
  }

// Initialiser le panier si besoin
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Ajouter au panier 
if (isset($_POST['add_to_cart'])) {
    $product_id = (int) $_POST['product_id'];
    $quantity   = max(1, (int) $_POST['quantity']);

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: cart.php");
    exit;
}

// Supprimer un produit 
if (isset($_GET['remove'])) {
    $product_id = (int) $_GET['remove'];
    unset($_SESSION['cart'][$product_id]);

    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'];
?>

<h1>Votre panier</h1>

<?php if (empty($cart)): ?>
  <p>Votre panier est vide.</p>
  <p><a href="products.php">Voir les produits</a></p>
<?php else: ?>
  <?php
  
  // Charger les infos de TOUS les produits du panier
  $ids = implode(',', array_map('intval', array_keys($cart)));
  $sql = "SELECT id, name, price FROM products WHERE id IN ($ids)";
  $db_products = $connexion->query($sql);
  $products = $db_products->fetchAll(PDO::FETCH_ASSOC);

  $total = 0;
  ?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">

      <?php if ($logged_in && !empty($cart)): ?>

        <!-- Tableau du panier uniquement pour l'utilisateur -->
        <div class="card shadow-sm">
          <div class="card-body">
            <h3 class="card-title mb-4 text-center">🛒 Votre panier</h3>
            <div class="table-responsive">
              <table class="table table-sm align-middle text-center">
                <thead class="table-light">
                  <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix</th>
                    <th>Total</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($products as $p): 
                    $p_id = $p['id'];
                    $qty = $cart[$p_id];
                    $line_total = $qty * $p['price'];
                    $total += $line_total;
                  ?>
                  <tr>
                    <td>
                      <a href="product_detail.php?product_id=<?= $p_id ?>" class="text-decoration-none">
                        <?= htmlspecialchars($p['name']) ?>
                      </a>
                    </td>
                    <td><?= $qty ?></td>
                    <td><?= number_format($p['price'], 2) ?> €</td>
                    <td><?= number_format($line_total, 2) ?> €</td>
                    <td>
                      <a href="cart.php?remove=<?= $p_id ?>" class="btn btn-sm btn-outline-danger">
                        Supprimer
                      </a>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                  <tr class="table-secondary">
                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                    <td colspan="2"><strong><?= number_format($total, 2) ?> €</strong></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      <?php elseif ($logged_in && empty($cart)): ?>
        <!-- Panier vide -->
        <div class="alert alert-info text-center">
          Votre panier est vide.<br>
          <a href="products.php" class="btn btn-sm btn-dark mt-2">Voir les produits</a>
        </div>

      <?php else: ?>
        <!-- Utilisateur non connecté -->
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <h4 class="mb-3"> Vous n'êtes pas connecté</h4>
            <p>Connectez-vous pour accéder à votre panier.</p>
            <a href="login.php" class="btn btn-dark me-2">Connexion</a>
            <a href="register.php" class="btn btn-outline-dark">Créer un compte</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
          <div class="d-flex justify-content-between mt-3">
              <a href="products.php" class="btn btn-outline-dark btn-sm">Continuer mes achats</a>

              <a href="checkout.php" class="btn btn-dark btn-sm">Valider la commande</a>
            </div>
</div>
<?php endif; ?>

<p><a href="products.php">Continuer vos achats</a></p>


<?php
require 'footer.php';
?>