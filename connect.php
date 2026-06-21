<?php
// Promijeni ove podatke samo ako XAMPP/MySQL koristi drugo korisničko ime ili lozinku.
$servername = 'localhost';
$username = 'root';
$password = '';
$database = 'newsweek_projekt';

$dbc = mysqli_connect($servername, $username, $password, $database);

if (!$dbc) {
    die('Greška pri spajanju s bazom: ' . mysqli_connect_error());
}

mysqli_set_charset($dbc, 'utf8mb4');
