<?php
class Comments{
    // database connection and table name
    private $conn;
    private $table_name = "comments";
    // object properties
    public $id;
    public $id_project;
    public $id_image;
    public $username;
    public $comment;
    public $timestamp;

    public function __construct($db){
        $this->conn = $db;
    }

    function insert_comment(){
        $query = "INSERT INTO
                    " . $this->table_name . "
                SET
                    id_project=:id_project, id_image=:id_image, username=:username, comment=:comment";
        $stmt = $this->conn->prepare($query);
        // bind parameters
        $stmt->bindParam(':id_project', $this->id_project);
        $stmt->bindParam(':id_image', $this->id_image);
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':comment', $this->comment);
        // execute the query
        if($stmt->execute()){
            return true;
        }
        return false;
    }

    function select_all_comments_snkrsb(){
        $query = "SELECT
                    id, id_project, id_image, username, comment, timestamp
                FROM
                    " . $this->table_name . "
                WHERE
                    id_project = 1";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt;
    }

    function select_all_comments_sumexp(){
        $query = "SELECT
                    id, id_project, id_image, username, comment, timestamp
                FROM
                    " . $this->table_name . "
                WHERE
                    id_project = 2";
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
        return $stmt;
    }

    function select_all_comments($id_project){
        $query = "SELECT
                    id, id_project, id_image, username, comment, timestamp
                FROM
                    " . $this->table_name . "
                WHERE
                    id_project = :id_project";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(':id_project', $id_project);
        $stmt->execute();
        return $stmt;
    }
}