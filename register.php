
<?php
session_start();
include 'header.php';

// Vérification des paramètres du formulaire d'inscription 
if (isset($_POST["valider"])) {
    
    // Paramètres
    $email = htmlspecialchars($_POST["email"]);
    $password = htmlspecialchars($_POST["password"]);
    $password_confirmation = htmlspecialchars($_POST["pwd-confirm"]);
    $name = htmlspecialchars($_POST["name"]);
    $lname = htmlspecialchars($_POST["lname"]);    

    if (empty($email) || empty($password) || empty($password_confirmation) || empty($name) || empty($lname)) {
        $error = "<p style='text-align: center; color: red;'>Tous les champs doivent être remplis</p>";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "<p style='text-align: center; color: red;'>Veuillez entrer un email valide</p>";
    } 
    elseif ($password != $password_confirmation) {
        $error = "<p style='text-align: center; color: red;'>Les mots de passe ne correspondent pas</p>";
    } 
    else {
        // Hashage du mot de passe après confirmation
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

      try {

            $newUser = "INSERT INTO users (email, password, first_name, last_name) VALUES (:email, :password,:first_name,:last_name)";

            $verify_user = $connexion->prepare($newUser);

            $verify_user->execute([
                                ':email'     => $email,
                                ':password'  => $password_hashed,
                                ':first_name'=> $name,
                                ':last_name' => $lname]);


            if ($verify_user) {

                $_SESSION['message'] = "Inscription réussie ! Connectez-vous.";
                header("Location: login.php");
                exit;
    
        } else {
            echo "Erreur lors de l'enregistrement de l'utilisateur.";
        }

        } catch (PDOException $e) {
            echo "Erreur lors de l'enregistrement : " . $e->getMessage();
        }
    }
    

}
?>

<div class="text-center p-4">
    <h1>Rejoignez-nous !</h1>
        <p class="mx-auto" style="max-width: 560px;">
        Inscrivez-vous dès aujourd’hui et profitez d’une expérience personnalisée : recevez nos nouveautés en avant-première, accédez à des offres exclusives réservées à nos membres et suivez facilement vos commandes depuis votre espace personnel.
        </p>
</div>

<div class="container mt-5 p-4">
  <div class="row align-items-center">
    <!-- Image à gauche -->
    <div class="col-md-6 d-none d-md-block">
      <img src="https://images.unsplash.com/photo-1664459606733-dba5e7f1097a?q=80&w=387&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Inscription" class="img-fluid">
    </div>

    <!-- Formulaire à droite -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0 p-4">
        <h2 class="mb-4 text-center">Créer un compte</h2>

        <form action="register.php" method="post">
          <div class="mb-3">
            <label for="name" class="form-label">Prénom *</label>
            <input type="text" class="form-control" name="name" placeholder="Votre prénom..." required>
          </div>

          <div class="mb-3">
            <label for="lname" class="form-label">Nom *</label>
            <input type="text" class="form-control" name="lname" placeholder="Votre nom..." required>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Adresse Email *</label>
            <input type="email" class="form-control" name="email" placeholder="votre@mail.fr" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Mot de passe *</label>
            <input type="password" class="form-control" name="password" required>
          </div>

          <div class="mb-3">
            <label for="pwd-confirm" class="form-label">Répétez le mot de passe *</label>
            <input type="password" class="form-control" name="pwd-confirm" required>
          </div>

          <div class="d-flex justify-content-between mt-4">
            <button type="submit" class="btn btn-dark" name="valider">S'inscrire</button>
            <a href="login.php" class="btn btn-outline-secondary">Déjà inscrit ?</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
include 'footer.php';
?>    