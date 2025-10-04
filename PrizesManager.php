<?php
require_once 'config.php';
require_once 'CRUDInterface.php';

class PrizesManager implements CRUDInterface {
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function create($data) {
        $sql = "INSERT INTO prizes (track_id, first_place, second_place, third_place)
                VALUES ('".$data['track_id']."', '".$data['first_place']."', '".$data['second_place']."', '".$data['third_place']."')";
        return $this->conn->query($sql);
    }

    public function read($id = null) {
        $sql = "SELECT * FROM prizes";
        if ($id !== null) {
            $sql .= " WHERE id = " . intval($id);
        }
        $result = $this->conn->query($sql);
        $prizes = [];
        while ($row = $result->fetch_assoc()) {
            $prizes[] = $row;
        }
        return $prizes;
    }

    public function update($id, $data) {

    }

    public function delete($id) {
        $sql = "DELETE FROM prizes WHERE id=".intval($id);
        return $this->conn->query($sql);
    }
}
?>