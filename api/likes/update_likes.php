<?php
session_start();
$like_count = $_POST['count'];
$id_project = $_POST['id_project'];

include_once "../../config/database.php";
include_once "../../classes/likes.php";
// Vérifier si l'utilisateur a déjà aimé la publication
// if (!isset($_SESSION['liked'])) {
// Mettre à jour le nombre de "j'aime" dans la base de 
// instantiate database and objects
$database = new Database("portfolio_database");
$db = $database->get_connection();
$likes = new Likes($db);

// get posted data
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_project)){
    $likes->id_project = $data->id_project;
    $likes->count = $data->count;
    if($stmt = $likes->insert_likes()){
        http_response_code(201);
        echo json_encode(array("message" => "Likes updated!"));
        // Enregistrer que l'utilisateur a aimé la publication
        // $_SESSION['liked'] = true;
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to update likes."));
    }
}else{
    http_response_code(400);
    echo json_encode(array("message" => "Donnée incomplète."));
}

/*
$pdo = new PDO('mysql:host=localhost;dbname=likes_counter', 'username', 'password');
$stmt = $pdo->prepare('UPDATE likes SET count = count + 1');
$stmt->execute();
*/