<?php
session_start();
$like_count = $_POST['count'];
$id_project = $_POST['id_project'];

include_once "../../config/database.php";
include_once "../../classes/likes.php";
// instantiate database and objects
$database = new Database("portfolio_database");
$db = $database->get_connection();
$likes = new Likes($db);

// get posted data
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id_project)){
    $likes->id_project = $data->id_project;
    $likes->count = $data->count;
    if($stmt = $likes->delete_likes()){
        http_response_code(201);
        echo json_encode(array("message" => "Likes deleted!"));
        // Détruire le cookie
        // $_SESSION['liked'] = false;
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to update likes."));
    }
}else{
    http_response_code(400);
    echo json_encode(array("message" => "Donnée incomplète."));
}