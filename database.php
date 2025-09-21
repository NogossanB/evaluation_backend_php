<?php
//connexion à la base de données
$host ="localhost";
$db="panier1";
$user="root";
$mdp="";

try{
    $connexion = new PDO("mysql:host=$host;dbname=$db",$user,$mdp);
}catch(PDOException $e){
    die($e->getMessage());
}
?>