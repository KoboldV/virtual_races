<?php
require_once 'CRUDInterface.php';
require_once 'config.php';

class ResultsManager implements CRUDInterface {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function create($data) {
    $sql = "INSERT INTO results (user_id, track_id, finish_time, position)
            VALUES ('".$data['user_id']."', '".$data['track_id']."', '".$data['finish_time']."', '".$data['position']."')";
    return $this->conn->query($sql);
}

    public function read($id = null) {
        $sql = "SELECT * FROM results";
        $result = $this->conn->query($sql);
        $results = [];
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
        return $results;
    }

    public function update($id, $data) {

    }

    public function delete($id) {
        $sql = "DELETE FROM results WHERE id=$id";
        return $this->conn->query($sql);
    }


    public function deleteAll(){
        $sql="DELETE FROM results";

        return $this->conn->query($sql);
    }
}
?>