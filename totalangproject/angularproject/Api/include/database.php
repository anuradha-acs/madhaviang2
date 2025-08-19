
<?php
class Database {
    private $host = DB_HOST;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $database = DB_NAME;
    private $connection;
    private $query;
    private $result;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        try {
            $this->connection = new PDO("mysql:host={$this->host};dbname={$this->database}", $this->username, $this->password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function setQuery($query) {
        $this->query = $query;
    }

    public function executeQuery() {
        try {
            $this->result = $this->connection->prepare($this->query);
            return $this->result->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function loadResultList() {
        try {
            $stmt = $this->connection->prepare($this->query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return array();
        }
    }

    public function loadSingleResult() {
        try {
            $stmt = $this->connection->prepare($this->query);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function escape_value($value) {
        return $this->connection->quote($value);
    }

    public function getConnection() {
        return $this->connection;
    }
}
?>
