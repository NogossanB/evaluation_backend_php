<?php
session_start();

include 'header.php';

$error = "";

// Si le formulaire est soumis (le bouton "Se connecter" a été cliqué)
if (isset($_POST['email']) && isset($_POST['password'])) {
    
    $email = $_POST['email'];
    $password = $_POST['password'];


    if ($email === "" || $password === "") {
        $error = "Veuillez entrer un email et un mot de passe.";
    } else {
        
        // On prépare une requête pour trouver l'utilisateur avec cet email
        $sql = "SELECT * FROM users WHERE email = :email";
        $login_user = $connexion->prepare($sql);
        $login_user->execute([':email' => $email]);
        $user = $login_user->fetch(PDO::FETCH_ASSOC);

        // Si l'utilisateur existe
        if ($user) {

            if (password_verify($password, $user['password'])) {

                // On enregistre les infos de l'utilisateur dans la session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_id'] = $user['id'];

                // Redirection vers la page d'accueil 
                header("Location: index.php");
                exit;
            } else {
                $error = "Mot de passe incorrect.";
            }
        } else {
            $error = "Aucun utilisateur trouvé avec cet email.";
        }
    }
}
?>




 <?php
      
    if (isset($_SESSION['message'])) {
      echo "<div class='alert alert-success'>" . $_SESSION['message'] . "</div>";
      unset($_SESSION['message']); 
      }
    ?>

<div class="container" style="max-width:420px;margin:32px auto;">
  <h1>Se connecter</h1>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" action="login.php">
    <div class="form-group">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    </div>

    <div class="form-group">
      <label for="password">Mot de passe</label>
      <input id="password" name="password" type="password" class="form-control" required>
    </div>

    <button class="btn btn-secondary btn-block" type="submit">Se connecter</button>
  </form>

  <p class="mt-3">
    Pas encore de compte ? <a href="register.php">S'inscrire</a>
  </p>
</div>

<?php include 'footer.php'; ?>

