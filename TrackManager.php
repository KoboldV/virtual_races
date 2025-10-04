<?php

require_once 'CRUDInterface.php';
require_once 'config.php';


class TrackManager implements CRUDInterface {
    private $conn;


    public function __construct($conn){
        $this->conn = $conn;
    }

    public function create($data) {
        $sql = "INSERT INTO tracks(track_name, track_difficulty, track_duration)
                VALUES ('".$data['track_name']."','".$data['track_difficulty']."','".$data['track_duration']."')";
        return $this->conn->query($sql);
    }


    public function read($id=null){
        $sql = "SELECT * FROM tracks";
        $result = $this->conn->query($sql);
        $tracks = [];
        while($row = $result->fetch_assoc()) {
            $tracks[] = $row;
        }
        return $tracks;
    }


     public function update($id, $data) {
  

     }


     public function delete($id) {
        $sql = "DELETE FROM tracks WHERE id=".$id;
        return $this->conn->query($sql);
    }


 public function deleteAll(){
        $sql="DELETE FROM tracks";

        return $this->conn->query($sql);
    }

    

}