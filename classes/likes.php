<?php
class Likes{
    // database connection and table name
    private $conn;
    private $table_name = "likes";
    // object properties
    public $id;
    public $id_project;
    public $count;

    public function __construct($db){
        $this->conn = $db;
    }
    function insert_likes(){
        $query = "INSERT INTO
                    " . $this->table_name . "
                SET
                    id_project = :id_project,
                    count = 1
                ON DUPLICATE KEY UPDATE
                    count = count + 1";
        $stmt = $this->conn->prepare($query);
        // bind parameters
        $stmt->bindParam(':id_project', $this->id_project);
        // execute the query
        if($stmt->execute()){
            return true;
        }
        return false;
    }

    function update_likes(){
        $query = "UPDATE
                    " . $this->table_name . "
                SET
                    count = count + 1
                WHERE
                    id_project = :id_project";
        $stmt = $this->conn->prepare($query);
        // bind parameters
        $stmt->bindParam(':id_project', $this->id_project);
        // execute the query
        if($stmt->execute()){
            return true;
        }
        return false;
    }

    function get_likes(){
        $query = "SELECT
                    count
                FROM
                    " . $this->table_name . "
                WHERE
                    id_project = :id_project";
        $stmt = $this->conn->prepare($query);
        // bind parameters
        $stmt->bindParam(':id_project', $this->id_project);
        // execute the query
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->count = $row['count'];
    }

    function delete_likes(){
        $query = "UPDATE
                    " . $this->table_name . "
                SET
                    count = count - 1
                WHERE
                    id_project = :id_project";
        $stmt = $this->conn->prepare($query);
        // bind parameters
        $stmt->bindParam(':id_project', $this->id_project);
        // execute the query
        if($stmt->execute()){
            return true;
        }
        return false;
    }
}