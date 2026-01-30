<?php 

class Model {

protected $db;

public function __construct()
{
   $database = Database::getInstance();
   $this->db = $database->conn;
}


}