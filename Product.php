<?php
// Product.php
class Product {
    private $conn;
    private $table_name = "products";

    public $id;
    public $name;
    public $description;
    public $price;
    public $brand_id;
    public $category_id;
    public $gender;
    public $featured;
    public $in_stock;
    public $created_at;
    public $images = [];
    public $sizes = [];

    public function __construct($db) {
        $this->conn = $db;
    }

    // Получить все продукты
    public function read() {
        $query = "SELECT 
                    p.*, 
                    b.name as brand_name,
                    c.name as category_name
                FROM " . $this->table_name . " p
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN categories c ON p.category_id = c.id
                ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Получить один продукт
    public function readOne() {
        $query = "SELECT 
                    p.*, 
                    b.name as brand_name,
                    c.name as category_name
                FROM " . $this->table_name . " p
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.id = ?
                LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->brand_id = $row['brand_id'];
            $this->category_id = $row['category_id'];
            $this->gender = $row['gender'];
            $this->featured = $row['featured'];
            $this->in_stock = $row['in_stock'];
            $this->created_at = $row['created_at'];
            $this->brand_name = $row['brand_name'];
            $this->category_name = $row['category_name'];

            // Получить изображения
            $this->getImages();
            // Получить размеры
            $this->getSizes();

            return true;
        }

        return false;
    }

    // Получить изображения продукта
    private function getImages() {
        $query = "SELECT image_url, is_main FROM product_images WHERE product_id = ? ORDER BY is_main DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $this->images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Получить размеры продукта
    private function getSizes() {
        $query = "SELECT size, quantity FROM product_sizes WHERE product_id = ? AND quantity > 0 ORDER BY size";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $this->sizes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Получить популярные продукты
    public function getFeatured() {
        $query = "SELECT 
                    p.*, 
                    b.name as brand_name,
                    c.name as category_name
                FROM " . $this->table_name . " p
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.featured = 1 AND p.in_stock = 1
                ORDER BY p.created_at DESC
                LIMIT 6";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Поиск продуктов
    public function search($keywords) {
        $query = "SELECT 
                    p.*, 
                    b.name as brand_name,
                    c.name as category_name
                FROM " . $this->table_name . " p
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.name LIKE ? OR p.description LIKE ? OR b.name LIKE ?
                ORDER BY p.created_at DESC";

        $keywords = "%{$keywords}%";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);
        $stmt->execute();

        return $stmt;
    }
}
?>