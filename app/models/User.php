<?php
class User
{
    private $conn;
    private $table = "users";

    // public function __construct($db) {
    //     $this->conn = $db;
    // }

    private $users = [
        'jesus' => '12345', // 👈 cambiar por password_hash() en producción
    ];

    public function checkCredentials($username, $password)
    {

        if (isset($this->users[$username]) && $this->users[$username] === $password) {
            return true;
        }
        return false;
    }

    public function getAll()
    {
        // $query = "SELECT * FROM " . $this->table;
        // $stmt = $this->conn->prepare($query);
        // $stmt->execute();
        // return $stmt->fetchAll(PDO::FETCH_ASSOC);
        return ['user' => 'juan'];
    }
}
