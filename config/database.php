<?php
class Database{
   
    // specify your own database credentials
    private $host = "localhost";
    private $db_name;
    private $username = "*****";
    private $password = "***SUPPRIME***";
    private $conn;
   
    public function __construct($db_name){
        $this->db_name = $db_name;
    }

    // get the database connection
    public function get_connection(){
   
        $this->conn = null;
   
        try{
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
        }catch(PDOException $exception){
            echo "Connection error: " . $exception->getMessage();
        }
   
        return $this->conn;
    }
}
?>