<?php
class Project_content{
    // database connection and table name
    private $conn;
    private $table_name = "project_content";
    // object properties
    public $id;
    public $url_project_name;
    public $hero_h2_title;
    public $hero_text;
    public $project_illustration;
    public $project_illustration_2;
    public $project_illustration_3;
    public $project_illustration_4;
    public $project_illustration_5;
    public $project_illustration_6;
    public $project_illustration_7;
    public $project_illustration_8;
    public $project_illustration_9;
    public $project_illustration_10;
    public $objectives_text;
    public $project_name;
    public $project_introduction;
    public $project_status;
    public $project_link;
    public $description_text;
    public $parallax_section_class;
    public $parallax_picture;
    public $technical_features;

    public function __construct($db){
        $this->conn = $db;
    }

    function create_project_content(){
        $query = "INSERT INTO
                    " . $this->table_name . "
                SET
                    url_project_name=:url_project_name, hero_h2_title=:hero_h2_title, hero_text=:hero_text, project_illustration=:project_illustration, objectives_text=:objectives_text, project_name=:project_name, project_introduction=:project_introduction, project_status=:project_status, project_link=:project_link, description_text=:description_text, parallax_section_class=:parallax_section_class, parallax_picture=:parallax_picture, technical_features=:technical_features";
        $stmt = $this->conn->prepare($query);
        // foreach for sanitize
        foreach ($this as $key => $value) {
            $this->$key=htmlspecialchars(strip_tags($value));
        }

        // foreach for bind values
        foreach ($this as $key => $value) {
            $stmt->bindParam(":$key", $this->$key);
        }
        // execute query
        if($stmt->execute()){
            return true;
        }
        return false;
    }
    
    
    function select_project_content($url_project_name){
        $query = "SELECT
                    id, url_project_name, hero_h2_title, hero_text, project_illustration, project_illustration_2, project_illustration_3, project_illustration_4, project_illustration_5, project_illustration_6, project_illustration_7, project_illustration_8, project_illustration_9, project_illustration_10, objectives_text, project_name, project_introduction, project_status, project_link, description_text, parallax_section_class, parallax_picture, technical_features
                FROM
                    " . $this->table_name . "
                WHERE
                    url_project_name = ?";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $url_project_name);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        foreach ($row as $key => $value) {
            $this->$key = $value;
        }
    }
}