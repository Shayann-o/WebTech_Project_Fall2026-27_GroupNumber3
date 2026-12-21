<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "executive";
    private $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database Connection failed: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function userExist($studentId, $clubMemberId, $email) {
        if ($studentId != "") {
            $sql = "SELECT id FROM executives WHERE studentId = ? LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $studentId);
        } elseif ($clubMemberId != "") {
            $sql = "SELECT id FROM executives WHERE clubMemberId = ? LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $clubMemberId);
        } else {
            $sql = "SELECT id FROM executives WHERE email = ? LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $email);
        }

        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function createUser($fullName, $studentId, $clubMemberId, $email, $phone, $department, $semester, $club, $currentRole, $applyingRole, $statement, $password) {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO executives (fullName, studentId, clubMemberId, email, phone, department, semester, club, currentRole, applyingRole, statement, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssisssss", $fullName, $studentId, $clubMemberId, $email, $phone, $department, $semester, $club, $currentRole, $applyingRole, $statement, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
}
?>