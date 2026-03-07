<?php

function home_page(){
    $page = 'accueil';
    // view page 
    include_once 'view/home_view.php';
}

function discover_page(){
    // view page 
    include_once 'view/discover_view.php';
}

function project_view(){
    include_once 'public/includes/comment_script.php';
    // include database and object files
    include_once "classes/comments.php";
    include_once "classes/project_content.php";
    include_once "config/database.php";
    // instantiate database and objects
    $database = new Database("portfolio_database");
    $db = $database->get_connection();
    $comments = new Comments($db);
    $project_content = new Project_content($db);
    // query products
    $url_project_name = $_GET['project'];
    // $url_project_name = htmlspecialchars($url_project_name);
    $stmt = $project_content->select_project_content($url_project_name);
    // Si aucun projet trouvé on redirige vers la page discover
    if (!$project_content->id) {
        header('Location: /decouvrir');
    }
    $stmt_comments = $comments->select_all_comments($project_content->id);
    
    // view page
    include_once 'view/project_view.php';
}

function create_project_page(){
    include_once 'public/includes/create_project_script.php';
    // include database and object files
    include_once "classes/project_content.php";
    include_once "config/database.php";
    // instantiate database and objects
    $database = new Database("portfolio_database");
    $db = $database->get_connection();
    $project_content = new Project_content($db);
    // view page
    include_once 'view/create_project_view.php';
}


function wproject_view(){
    include_once 'public/includes/comment_script.php';
    // include database and object files
    include_once "classes/comments.php";
    include_once "config/database.php";

    // instantiate database and objects
    $database = new Database("portfolio_database");
    $db = $database->get_connection();
    $comments = new Comments($db);

    $slug = $_GET['project'];
    /*
    $base_url = "/decouvrir/projet/";
    $current_url = $_SERVER['REQUEST_URI'];
    $slug = str_replace($base_url, '', $current_url);
    */
    
    $projects = json_decode(file_get_contents('data/projects.json'), true);
    $project_content = null;
    foreach ($projects as $project) {
        if ($project['slug'] === $slug) {
            $project_content = (object) $project;
            break;
        }
    }
    if (!$project_content) {
        header('Location: /decouvrir');
        exit();
    }

    $stmt_comments = $comments->select_all_comments($project["id"]);
    
    include_once 'view/wproject_view.php';
}


function contact_page(){
    include_once 'public/includes/contact_script.php';
    // view page 
    include_once 'view/contact_view.php';
}

function about_page(){
    // view page 
    include_once 'view/about_view.php';
}

function pricing_page(){
    // view page 
    include_once 'view/pricing_view.php';
}

function error404_page(){
    // view page 
    include_once 'view/404_view.php';
}