<?php
// User.php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $first_name;
    public $last_name;
    public $email;
    public $password;
    public $phone;
    public $registration_date;
    public $addresses = [];

    public function __construct($db) {
        $this->conn = $db;
    }

    // Регистрация пользователя
    public function register() {
        $query = "INSERT INTO " . $this->table_name . " 
                SET first_name=:first_name, last_name=:last_name, email=:email, password=:password";

        $stmt = $this->conn->prepare($query);

        // Очистка данных
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->password = htmlspecialchars(strip_tags($this->password));

        // Хеширование пароля
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);

        // Привязка значений
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Вход пользователя
    public function login() {
        $query = "SELECT id, first_name, last_name, email, password, phone 
                FROM " . $this->table_name . " 
                WHERE email = ? 
                LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if(password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->first_name = $row['first_name'];
                $this->last_name = $row['last_name'];
                $this->email = $row['email'];
                $this->phone = $row['phone'];
                
                // Получить адреса пользователя
                $this->getAddresses();
                
                return true;
            }
        }

        return false;
    }

    // Проверить, существует ли email
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // Получить адреса пользователя
    private function getAddresses() {
        $query = "SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $this->addresses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Обновить профиль пользователя
    public function updateProfile() {
        $query = "UPDATE " . $this->table_name . " 
                SET first_name=:first_name, last_name=:last_name, email=:email, phone=:phone
                WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Очистка данных
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));

        // Привязка значений
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }
}
?>