<?php
include_once "../../config/database.php";
include_once "../../classes/likes.php";

$id_project = isset($_GET['id']) ? $_GET['id'] : '';

// instantiate database and objects
$database = new Database("portfolio_database");
$db = $database->get_connection();
$likes = new Likes($db);
// Set ID page
$likes->id_project = $id_project;
// query products
$stmt = $likes->get_likes();

/*
$pdo = new PDO('mysql:host=localhost;dbname=likes_counter', 'username', 'password');
$stmt = $pdo->prepare('SELECT count FROM likes');
$stmt->execute();
$count = $stmt->fetchColumn();
*/
echo $likes->count;
