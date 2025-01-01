<?php
require 'controller/controller.php';

if (isset($_GET['action'])){
    switch ($_GET['action']) {
        case 'home':
            home_page();
            break;
            
        case 'discover':
            discover_page();
            break;

        case 'project':
            project_view();
            break;

        case 'contact':
            contact_page();
            break;

        case 'about':
            about_page();
            break;

        case 'pricing':
            pricing_page();
            break;

        case 'hiddenProjects':
            hidden_projects_page();
            break;

        case 'hiddenProject':
            hidden_project_page();
            break;
        
        case 'error404':
            error404_page();
            break;
    }
}
else{
    home_page();
}