<?php
include 'database.php';
include 'header.php';
require 'vendor/autoload.php';
?>

<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id'])) {
    die("Utilisateur non connecté !");
}

$user_id = $_SESSION['user_id'];
$amount = '';

$sql = "INSERT INTO orders (user_id, total_amount, status, created_at) 
        VALUES (:user_id, :total_amount, :status, :created_at)";

$order = $connexion->prepare($sql);
$order->execute([
  ':user_id' => $user_id,
  ':total_amount' => $amount,
  ':status' => 'succeeded',
  ':created_at' => date("Y-m-d H:i:s")
]);

echo "Commande enregistrée avec succès !";



\Stripe\Stripe::setApiKey('sk_test_1234');
// Clé API secrete 

$response = ["payment" => "error", "amount" => 0];

if(isset($_POST['stripeToken'],$_POST['amount'],$_POST['first-name'],$_POST['last-name'],$_POST['email'])){
    $token     = $_POST['stripeToken'];
    $amount    = $_POST['amount'];
    $firstName = $_POST['first-name'];
    $lastName  = $_POST['last-name'];
    $email     = $_POST['email'];

    $amount = (int) $amount * 100;

    try{
        $charge = \Stripe\Charge::create([
            'amount' => $amount,
            'currency' => 'eur',
            'description' => 'Paiement test',
            'source' => $token,
            'metadata' => [
                'first-name' => $firstName,
                'last-name' => $lastName
            ]

        ]);

        $response['message'] = 'success';
        $response['amount'] = (int) $amount / 100;
        echo "Paiement test réussi !";
        
    }catch (\Stripe\Exception\CardException $e){
        // Permet de gerer l'erreur en fichier json
        $response['message'] = $e->getMessage();
    }catch (\Exception $e){
        $response['message'] = $e->getMessage();
    }
}

// Voir le paiement et le total dans le fichier json
echo json_encode($response);
?>

<form action="checkout.php" method="post" id="payment-form" class="container mt-5 p-5 shadow rounded bg-white" style="max-width: 500px;">
  <h3 class="mb-4 text-center">Paiement</h3>

  <div class="mb-3">
    <label for="name" class="form-label">Prénom</label>
    <input type="text" name="name" class="form-control" required>
  </div>

  <div class="mb-3">
    <label for="lname" class="form-label">Nom</label>
    <input type="text" name="lname" class="form-control" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>


  <input type="hidden" name="amount" value="50">

  <!-- Champ Stripe Elements -->
  <div class="mb-3">
    <label for="card-element" class="form-label">Carte bancaire</label>
    <div id="card-element" class="form-control p-2">
    </div>
    <div id="card-errors" class="text-danger mt-2" role="alert"></div>
  </div>

<input type="submit" class="btn btn-dark w-100"></input>
</form>

<script src="https://js.stripe.com/v3"></script>
<script>
  // Initialise Stripe avec ma clé publique
  const stripe = Stripe("pk_test_1234");
  const elements = stripe.elements();

  const card = elements.create('card');
  card.mount('#card-element');

  card.on('change', function(event) {
    const displayError = document.getElementById('card-errors');
    displayError.textContent = event.error ? event.error.message : '';
  });

  let form = document.querySelector('#payment-form');
  form.addEventListener('submit', function(event){
    event.preventDefault();
    // Création d'une fonction du token de la carte obligatoire. Gerer les paiements et les erreurs
    stripe.createToken(card).then(function(result){
        if(result.error){
            let errorElement = document.querySelector('#card-errors');
            errorElement.textContent = result.error.message
        }else{
            stripeTokenHandler(result.token);
        }
    })
  });
  
  // Création de la fonction Token
  function stripeTokenHandler (token){
    let form = document.querySelector('#payment-form')
    let hiddenInput = document.createElement('input')
    hiddenInput.setAttribute('type','hidden')
    hiddenInput.setAttribute('name','stripeToken')
    hiddenInput.setAttribute('value',token.id)
    form.appendChild(hiddenInput);
    form.submit();
  }
</script>


<?php
include 'footer.php';
?>