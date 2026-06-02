<?php
class Database {
    private static $instance = null;
    private $connection;

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        if ($this->connection->connect_error) {
            die("Erreur: " . $this->connection->connect_error);
        }
        $this->connection->set_charset("utf8mb4");
    }

    public function select($query, $params = []) {
        $stmt = $this->connection->prepare($query);
        if (!empty($params)) {
            $types = $this->getTypes($params);
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }

    public function selectOne($query, $params = []) {
        $results = $this->select($query, $params);
        return !empty($results) ? $results[0] : null;
    }

    public function insert($table, $data) {
        $columns = array_keys($data);
        $values = array_values($data);
        $placeholders = array_fill(0, count($values), '?');
        $query = "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $stmt = $this->connection->prepare($query);
        $types = $this->getTypes($values);
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
        $lastId = $this->connection->insert_id;
        $stmt->close();
        return $lastId;
    }

    private function getTypes($params) {
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) $types .= 'i';
            elseif (is_float($param)) $types .= 'd';
            else $types .= 's';
        }
        return $types;
    }

    private function __clone() {}
    private function __wakeup() {}
}
?>
