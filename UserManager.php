
<?php

require_once 'CRUDInterface.php';
require_once 'config.php';

class UserManager implements CRUDInterface{
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }


    public function create($data) {
        $sql = "INSERT INTO  users( username, email, password) VALUES ('".$data['username']."' , '".$data['email']."' , '".$data['password']."')";
        return $this->conn->query($sql);
    }


    public function read($id=null){
        $sql = "SELECT * FROM users";
        $result = $this->conn->query($sql);
        $users= [];
        while ($row=$result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    public function update ($id,$data){

    }

    public function delete($id) {

        $sql = "DELETE FROM users WHERE id=" . $id;

        return $this->conn->query($sql);
    }

    public function deleteAll(){
        $sql="DELETE FROM users";

        return $this->conn->query($sql);
    }



}