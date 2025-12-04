<?php

$host = "localhost";
$port = "5433"; // port par défaut PostgreSQL
$dbname = "phpmacshopping";
$user = "postgres"; // ton nom d'utilisateur PostgreSQL (souvent "postgres" par défaut)
$password = "Jeanne"; // remplace par ton mot de passe PostgreSQL

// Chaîne de connexion PostgreSQL
$conn_string = "host=$host port=$port dbname=$dbname user=$user password=$password";

// Connexion
$con = pg_connect($conn_string);

if (!$con) {
    die("Connexion échouée : " . pg_last_error());
}
// Ne rien afficher ici


?>
